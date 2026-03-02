<?php

namespace App\Http\Controllers;

use App\Models\ReadingStat;
use App\Models\Sentence;
use App\Models\Syllable;
use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PracticeController extends Controller
{
    private const MASTERY_MIN_ATTEMPTS = 5;
    private const MASTERY_MIN_ACCURACY = 0.8;

    public function index(Request $request): View
    {
        [$curriculum, $stats] = $this->buildCurriculumForUser($request->user()->id);

        return view('practice.index', [
            'curriculum' => $curriculum,
            'stats' => $stats,
            'userName' => $request->user()->name,
        ]);
    }

    public function attempt(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:syllable,word,sentence'],
            'item_key' => ['required', 'string', 'max:100'],
            'result' => ['required', 'in:correct,incorrect'],
        ]);

        [$curriculum] = $this->buildCurriculumForUser($request->user()->id);
        $isKnownItem = collect($curriculum[$data['type']])->contains(
            fn (array $entry): bool => $entry['key'] === $data['item_key']
        );

        if (! $isKnownItem) {
            return response()->json(['message' => 'Item invalido.'], 422);
        }

        $stat = ReadingStat::query()->firstOrCreate(
            [
                'user_id' => $request->user()->id,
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

        return response()->json([
            'item' => [
                'type' => $stat->type,
                'item_key' => $stat->item_key,
                'correct' => (int) $stat->correct_count,
                'incorrect' => (int) $stat->incorrect_count,
            ],
        ]);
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
            'image' => $item->image_url ?: null,
            'audio' => $item->audio_url ?: null,
        ];
    }
}
