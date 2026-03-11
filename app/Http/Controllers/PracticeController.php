<?php

namespace App\Http\Controllers;

use App\Models\DailyPracticeUsage;
use App\Models\ReadingStat;
use App\Models\Sentence;
use App\Models\SubscriptionPayment;
use App\Models\Syllable;
use App\Models\User;
use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PracticeController extends Controller
{
    private const MASTERY_MIN_ATTEMPTS = 5;
    private const MASTERY_MIN_ACCURACY = 0.8;
    private const FREE_DAILY_ATTEMPTS = 20;

    public function index(Request $request): View
    {
        $user = $request->user();
        [$curriculum, $stats] = $this->buildCurriculumForUser($user->id);

        return view('practice.index', [
            'curriculum' => $curriculum,
            'stats' => $stats,
            'userName' => $user->name,
            'canManagePayments' => (bool) $user->is_admin,
            'access' => $this->buildAccessState($user),
            'syllableFamilies' => $this->buildSyllableFamilies($curriculum['syllable']),
        ]);
    }

    public function attempt(Request $request): JsonResponse
    {
        $user = $request->user();
        $access = $this->buildAccessState($user);
        if (! $access['can_practice']) {
            return response()->json([
                'message' => 'Llegaste al limite gratis de hoy.',
                'access' => $access,
            ], 402);
        }

        $data = $request->validate([
            'type' => ['required', 'in:syllable,word,sentence'],
            'item_key' => ['required', 'string', 'max:100'],
            'result' => ['required', 'in:correct,incorrect'],
        ]);

        [$curriculum] = $this->buildCurriculumForUser($user->id);
        $isKnownItem = collect($curriculum[$data['type']])->contains(
            fn (array $entry): bool => $entry['key'] === $data['item_key']
        );

        if (! $isKnownItem) {
            return response()->json(['message' => 'Item invalido.'], 422);
        }

        $stat = ReadingStat::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'type' => $data['type'],
                'item_key' => $data['item_key'],
            ],
            [
                'correct_count' => 0,
                'incorrect_count' => 0,
            ]
        );

        if ($data['result'] === 'correct') {
            $stat->increment('correct_count');
        } else {
            $stat->increment('incorrect_count');
        }

        $stat->refresh();
        $this->consumeFreeAttempt($user);

        return response()->json([
            'item' => [
                'type' => $stat->type,
                'item_key' => $stat->item_key,
                'correct' => (int) $stat->correct_count,
                'incorrect' => (int) $stat->incorrect_count,
            ],
            'access' => $this->buildAccessState($user),
        ]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', 'in:monthly,yearly'],
            'payment_method' => ['required', 'in:qr'],
        ]);

        $user = $request->user();
        $payment = SubscriptionPayment::query()->create([
            'user_id' => $user->id,
            'plan_type' => $data['plan'],
            'payment_method' => $data['payment_method'],
            'amount' => $this->amountForPlan($data['plan']),
            'currency' => 'BOB',
            'reference' => strtoupper(Str::random(10)),
            'status' => 'pending',
            'metadata' => [
                'created_from' => 'practice_paywall',
            ],
        ]);

        return redirect()->route('practice.payment.show', $payment);
    }

    public function showPayment(Request $request, SubscriptionPayment $payment): View
    {
        abort_unless((int) $payment->user_id === (int) $request->user()->id, 403);

        $planLabel = $payment->plan_type === 'yearly' ? 'Plan anual' : 'Plan mensual';

        return view('practice.payment', [
            'payment' => $payment,
            'planLabel' => $planLabel,
            'proofUrl' => $payment->proof_path ? asset(ltrim($payment->proof_path, '/')) : null,
        ]);
    }

    public function submitPaymentProof(Request $request, SubscriptionPayment $payment): RedirectResponse
    {
        abort_unless((int) $payment->user_id === (int) $request->user()->id, 403);

        if ($payment->status === 'approved') {
            return back()->with('status', 'Este pago ya fue aprobado.');
        }

        $data = $request->validate([
            'proof_file' => ['required', 'file', 'max:8192', 'mimes:jpg,jpeg,png,webp,pdf'],
        ]);

        $directory = public_path('uploads/payment-proofs');
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $proofFile = $data['proof_file'];
        $filename = sprintf(
            'payment_%d_%s.%s',
            $payment->id,
            now()->format('YmdHis'),
            $proofFile->getClientOriginalExtension()
        );
        $proofFile->move($directory, $filename);
        $relativePath = '/uploads/payment-proofs/'.$filename;

        if ($payment->proof_path) {
            $oldPath = public_path(ltrim($payment->proof_path, '/'));
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $payment->forceFill([
            'proof_path' => $relativePath,
            'proof_uploaded_at' => now(),
            'status' => 'submitted',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'review_notes' => null,
            'paid_at' => null,
        ])->save();

        return redirect()
            ->route('practice.payment.show', $payment)
            ->with('status', 'Comprobante enviado. Espera la verificacion manual del administrador.');
    }

    /**
     * @return array{0: array<string, list<array<string, mixed>>>, 1: Collection<string, array{correct:int,incorrect:int}>}
     */
    private function buildCurriculumForUser(int $userId): array
    {
        $stats = ReadingStat::query()
            ->where('user_id', $userId)
            ->get();

        $statsMap = $stats->mapWithKeys(function (ReadingStat $row): array {
            return [
                $row->type.'.'.$row->item_key => [
                    'correct' => (int) $row->correct_count,
                    'incorrect' => (int) $row->incorrect_count,
                ],
            ];
        });

        $syllables = Syllable::query()
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        $masteredSyllables = $syllables->filter(function (Syllable $syllable) use ($statsMap): bool {
            return $this->isMastered($statsMap->get('syllable.'.$syllable->slug, ['correct' => 0, 'incorrect' => 0]));
        })->pluck('id')->all();

        $words = Word::query()
            ->with(['syllables' => function ($query): void {
                $query->where('is_active', true)->orderBy('word_syllable.position');
            }])
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->filter(function (Word $word) use ($masteredSyllables): bool {
                $required = $word->syllables->pluck('id')->all();
                if (count($required) === 0) {
                    return false;
                }

                return collect($required)->every(fn (int $id): bool => in_array($id, $masteredSyllables, true));
            })->values();

        $masteredWords = $words->filter(function (Word $word) use ($statsMap): bool {
            return $this->isMastered($statsMap->get('word.'.$word->slug, ['correct' => 0, 'incorrect' => 0]));
        })->pluck('id')->all();

        $sentences = Sentence::query()
            ->with(['words' => function ($query): void {
                $query->where('is_active', true)->orderBy('sentence_word.position');
            }])
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->filter(function (Sentence $sentence) use ($masteredWords): bool {
                $required = $sentence->words->pluck('id')->all();
                if (count($required) === 0) {
                    return false;
                }

                return collect($required)->every(fn (int $id): bool => in_array($id, $masteredWords, true));
            })->values();

        $curriculum = [
            'syllable' => $syllables->map(fn (Syllable $item): array => $this->mapItem($item))->values()->all(),
            'word' => $words->map(fn (Word $item): array => $this->mapItem($item))->values()->all(),
            'sentence' => $sentences->map(fn (Sentence $item): array => $this->mapItem($item))->values()->all(),
        ];

        return [$curriculum, $statsMap];
    }

    /**
     * @param array{correct:int,incorrect:int} $stat
     */
    private function isMastered(array $stat): bool
    {
        $total = $stat['correct'] + $stat['incorrect'];
        if ($total < self::MASTERY_MIN_ATTEMPTS) {
            return false;
        }

        return ($stat['correct'] / max($total, 1)) >= self::MASTERY_MIN_ACCURACY;
    }

    /**
     * @param Syllable|Word|Sentence $item
     * @return array{key:string,text:string,image:?string,audio:?string}
     */
    private function mapItem(Syllable|Word|Sentence $item): array
    {
        return [
            'key' => $item->slug,
            'text' => $item->text,
            'image' => $this->resolveMediaUrl($item->image_url),
            'audio' => $this->resolveMediaUrl($item->audio_url),
        ];
    }

    private function resolveMediaUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        // Keep remote URLs untouched.
        if (preg_match('/^https?:\\/\\//i', $url)) {
            return $url;
        }

        $relativePath = ltrim($url, '/');
        if (File::exists(public_path($relativePath))) {
            return $url;
        }

        $pngCandidate = preg_replace('/\\.[a-z0-9]+$/i', '.png', $relativePath);
        if ($pngCandidate && File::exists(public_path($pngCandidate))) {
            return '/'.$pngCandidate;
        }

        return $url;
    }

    /**
     * @return array{
     *  can_practice:bool,
     *  is_subscribed:bool,
     *  plan_type:?string,
     *  plan_ends_at:?string,
     *  daily_limit:int,
     *  attempts_used:int,
     *  attempts_remaining:?int,
     *  next_reset_at:string,
     *  plans:array<string,array{name:string,price:string,description:string}>
     * }
     */
    private function buildAccessState(User $user): array
    {
        $isSubscribed = $user->hasActiveSubscription();
        $used = 0;
        $remaining = null;

        if (! $isSubscribed) {
            $usage = $this->dailyUsageRecord($user);
            $used = (int) $usage->attempts_count;
            $remaining = max(self::FREE_DAILY_ATTEMPTS - $used, 0);
        }

        return [
            'can_practice' => $isSubscribed || ($remaining ?? 0) > 0,
            'is_subscribed' => $isSubscribed,
            'plan_type' => $isSubscribed ? $user->plan_type : null,
            'plan_ends_at' => $isSubscribed && $user->plan_ends_at ? $user->plan_ends_at->toIso8601String() : null,
            'daily_limit' => self::FREE_DAILY_ATTEMPTS,
            'attempts_used' => $used,
            'attempts_remaining' => $remaining,
            'next_reset_at' => now()->addDay()->startOfDay()->toIso8601String(),
            'plans' => [
                'monthly' => [
                    'name' => 'Plan mensual',
                    'price' => 'Bs 49 / mes',
                    'description' => 'Acceso ilimitado por 30 dias.',
                ],
                'yearly' => [
                    'name' => 'Plan anual',
                    'price' => 'Bs 399 / anio',
                    'description' => 'Acceso ilimitado por 12 meses.',
                ],
            ],
        ];
    }

    private function amountForPlan(string $plan): float
    {
        return $plan === 'yearly' ? 399.00 : 49.00;
    }

    private function activatePlan(User $user, string $plan): void
    {
        $startsAt = now();
        $endsAt = $plan === 'yearly'
            ? $startsAt->copy()->addYearNoOverflow()
            : $startsAt->copy()->addMonthNoOverflow();

        $user->forceFill([
            'plan_type' => $plan,
            'plan_ends_at' => $endsAt,
        ])->save();
    }

    private function consumeFreeAttempt(User $user): void
    {
        if ($user->hasActiveSubscription()) {
            return;
        }

        $usage = $this->dailyUsageRecord($user);
        $usage->increment('attempts_count');
    }

    private function dailyUsageRecord(User $user): DailyPracticeUsage
    {
        return DailyPracticeUsage::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'usage_date' => Carbon::today()->toDateString(),
            ],
            [
                'attempts_count' => 0,
            ]
        );
    }

    /**
     * @param list<array{key:string,text:string,image:?string,audio:?string}> $syllables
     * @return list<array{key:string,label:string,items:list<string>}>
     */
    private function buildSyllableFamilies(array $syllables): array
    {
        $grouped = [];

        foreach ($syllables as $syllable) {
            $familyKey = $this->familyKeyForSyllableText((string) $syllable['text']);
            if (! isset($grouped[$familyKey])) {
                $grouped[$familyKey] = [];
            }

            $grouped[$familyKey][] = (string) $syllable['text'];
        }

        ksort($grouped);

        $result = [];
        foreach ($grouped as $familyKey => $items) {
            $result[] = [
                'key' => $familyKey,
                'label' => $familyKey,
                'items' => $items,
            ];
        }

        return $result;
    }

    private function familyKeyForSyllableText(string $text): string
    {
        $normalized = trim($text);
        if ($normalized === '') {
            return '#';
        }

        return mb_strtoupper(mb_substr($normalized, 0, 1));
    }
}
