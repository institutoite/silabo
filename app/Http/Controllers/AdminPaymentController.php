<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $allowed = ['pending', 'submitted', 'approved', 'rejected'];
        if (! in_array($status, $allowed, true)) {
            $status = '';
        }

        $payments = SubscriptionPayment::query()
            ->with(['user', 'reviewer'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByRaw("CASE status WHEN 'submitted' THEN 0 WHEN 'pending' THEN 1 WHEN 'rejected' THEN 2 WHEN 'approved' THEN 3 ELSE 4 END")
            ->orderByDesc('created_at')
            ->get();

        return view('admin.payments.index', [
            'payments' => $payments,
            'statusFilter' => $status,
        ]);
    }

    public function approve(Request $request, SubscriptionPayment $payment): RedirectResponse
    {
        $data = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $payment->proof_path) {
            return back()->withErrors([
                'payment' => 'No se puede aprobar: el usuario aun no subio comprobante.',
            ]);
        }

        if ($payment->status === 'approved') {
            return back()->with('status', 'El pago ya estaba aprobado.');
        }

        $payment->forceFill([
            'status' => 'approved',
            'paid_at' => now(),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $data['review_notes'] ?? null,
        ])->save();

        $this->activatePlan($payment->user, $payment->plan_type);

        return back()->with('status', 'Pago '.$payment->reference.' aprobado y plan activado.');
    }

    public function reject(Request $request, SubscriptionPayment $payment): RedirectResponse
    {
        $data = $request->validate([
            'review_notes' => ['required', 'string', 'max:1000'],
        ]);

        $payment->forceFill([
            'status' => 'rejected',
            'paid_at' => null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $data['review_notes'],
        ])->save();

        return back()->with('status', 'Pago '.$payment->reference.' rechazado.');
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
}
