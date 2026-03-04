<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de pagos - Silabo</title>
    <style>
        :root {
            --primary: #26baa5;
            --secondary: #375f7a;
            --line: #d1d5db;
            --ink: #111827;
            --muted: #4b5563;
            --bg: #f5f7fb;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Trebuchet MS", "Segoe UI", sans-serif; background: var(--bg); color: var(--ink); }
        .wrap { max-width: 1200px; margin: 0 auto; padding: 16px; }
        .topbar { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .topbar a { text-decoration: none; color: var(--secondary); font-weight: 700; }
        .card { margin-top: 14px; background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 12px; }
        .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; }
        .btn { border: 1px solid transparent; border-radius: 8px; padding: 8px 10px; cursor: pointer; font-weight: 700; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; }
        .btn-light { background: #fff; border-color: var(--line); color: var(--secondary); text-decoration: none; display: inline-block; }
        .btn-danger { background: rgba(239, 68, 68, 0.12); border-color: rgba(239, 68, 68, 0.45); color: #991b1b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-top: 1px solid var(--line); padding: 8px; text-align: left; vertical-align: top; font-size: 0.9rem; }
        .pill { display: inline-block; border-radius: 999px; border: 1px solid var(--line); padding: 2px 8px; font-size: 0.78rem; }
        .st-submitted { background: rgba(251, 191, 36, 0.14); border-color: rgba(251, 191, 36, 0.4); color: #92400e; }
        .st-approved { background: rgba(16, 185, 129, 0.14); border-color: rgba(16, 185, 129, 0.4); color: #065f46; }
        .st-rejected { background: rgba(239, 68, 68, 0.14); border-color: rgba(239, 68, 68, 0.4); color: #991b1b; }
        .proof-image { width: 120px; border: 1px solid var(--line); border-radius: 8px; display: block; margin-top: 6px; }
        textarea { width: 100%; border: 1px solid var(--line); border-radius: 8px; min-height: 58px; padding: 6px; }
        .actions { display: grid; gap: 6px; min-width: 230px; }
        .flash { margin-bottom: 10px; color: #065f46; font-weight: 700; }
        .error { margin-bottom: 10px; color: #991b1b; font-weight: 700; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <div>
            <strong>Panel de administracion de pagos</strong>
            <div style="color: var(--muted);">Verificacion manual de comprobantes QR</div>
        </div>
        <a href="{{ route('practice.index') }}">Volver a practica</a>
    </div>

    <section class="card">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <div class="filters">
            <a class="btn btn-light" href="{{ route('admin.payments.index') }}">Todos</a>
            <a class="btn btn-light" href="{{ route('admin.payments.index', ['status' => 'pending']) }}">Pendientes</a>
            <a class="btn btn-light" href="{{ route('admin.payments.index', ['status' => 'submitted']) }}">Con comprobante</a>
            <a class="btn btn-light" href="{{ route('admin.payments.index', ['status' => 'approved']) }}">Aprobados</a>
            <a class="btn btn-light" href="{{ route('admin.payments.index', ['status' => 'rejected']) }}">Rechazados</a>
        </div>

        <table>
            <thead>
            <tr>
                <th>Referencia</th>
                <th>Usuario</th>
                <th>Plan</th>
                <th>Monto</th>
                <th>Estado</th>
                <th>Comprobante</th>
                <th>Revision</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($payments as $payment)
                @php
                    $statusClass = match ($payment->status) {
                        'submitted' => 'st-submitted',
                        'approved' => 'st-approved',
                        'rejected' => 'st-rejected',
                        default => '',
                    };
                    $proofUrl = $payment->proof_path ? asset(ltrim($payment->proof_path, '/')) : null;
                    $ext = $payment->proof_path ? strtolower(pathinfo($payment->proof_path, PATHINFO_EXTENSION)) : '';
                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
                @endphp
                <tr>
                    <td>
                        <strong>{{ $payment->reference }}</strong><br>
                        <span style="color: var(--muted);">{{ $payment->created_at?->format('d/m/Y H:i') }}</span>
                    </td>
                    <td>
                        {{ $payment->user?->name }}<br>
                        <span style="color: var(--muted);">{{ $payment->user?->email }}</span>
                    </td>
                    <td>{{ $payment->plan_type === 'yearly' ? 'Anual' : 'Mensual' }}</td>
                    <td>Bs {{ number_format((float) $payment->amount, 2) }}</td>
                    <td><span class="pill {{ $statusClass }}">{{ $payment->status }}</span></td>
                    <td>
                        @if ($proofUrl)
                            <a class="btn btn-light" href="{{ $proofUrl }}" target="_blank" rel="noopener">Abrir</a>
                            @if ($isImage)
                                <img src="{{ $proofUrl }}" alt="comprobante" class="proof-image">
                            @endif
                        @else
                            <span style="color: var(--muted);">Sin comprobante</span>
                        @endif
                    </td>
                    <td>
                        @if ($payment->reviewed_at)
                            <div>{{ $payment->reviewed_at->format('d/m/Y H:i') }}</div>
                            <div style="color: var(--muted);">Por: {{ $payment->reviewer?->name ?? '-' }}</div>
                        @endif
                        @if ($payment->review_notes)
                            <div style="margin-top:4px;"><strong>Nota:</strong> {{ $payment->review_notes }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                                @csrf
                                <textarea name="review_notes" placeholder="Nota opcional de aprobacion"></textarea>
                                <button class="btn btn-primary" type="submit" {{ $payment->status === 'approved' ? 'disabled' : '' }}>Aprobar</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                                @csrf
                                <textarea name="review_notes" placeholder="Motivo del rechazo (obligatorio)" required></textarea>
                                <button class="btn btn-danger" type="submit">Rechazar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay pagos para el filtro seleccionado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</div>
</body>
</html>
