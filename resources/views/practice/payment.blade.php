<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pago de plan - Silabo</title>
    <style>
        :root {
            --primary: #16a394;
            --secondary: #1e3b4d;
            --ink: #0f172a;
            --muted: #516173;
            --line: #cad6e1;
            --bg: #dfe8f1;
            --panel: #eaf1f7;
            --card-main: #f6fbff;
            --card-side: #f2f6fb;
            --ok-bg: #ddf7eb;
            --ok-ink: #05603a;
            --warn-bg: #fff4dc;
            --warn-ink: #8d5b05;
            --bad-bg: #ffe3e3;
            --bad-ink: #9f1f1f;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 95% 0%, rgba(22,163,148,0.22), transparent 36%),
                radial-gradient(circle at 0% 100%, rgba(30,59,77,0.2), transparent 40%),
                linear-gradient(180deg, #eaf0f6 0%, #dfe8f1 100%),
                var(--bg);
        }

        .wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 20px 16px 36px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid #b9c9d7;
            background: linear-gradient(120deg, #21455a, #1b3445);
            box-shadow: 0 12px 28px rgba(16, 34, 47, 0.22);
        }

        .top h1 {
            margin: 0;
            color: #f3f8fc;
            letter-spacing: 0.2px;
        }

        .layout {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 14px;
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 12px 28px rgba(18, 37, 54, 0.14);
        }

        .card-main {
            background: linear-gradient(180deg, var(--card-main), #eef5fb);
            border-color: #bfd0de;
        }

        .card-side {
            background: linear-gradient(180deg, var(--card-side), #e9f0f7);
            border-color: #c4d2de;
        }

        .meta { margin: 0 0 5px; color: var(--muted); }
        .amount { margin: 8px 0 8px; font-size: 1.8rem; font-weight: 800; }

        .state-pill {
            display: inline-block;
            border-radius: 999px;
            border: 1px solid transparent;
            padding: 4px 11px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .state-pending { background: #edf2f7; color: #334155; border-color: #cbd5e1; }
        .state-submitted { background: var(--warn-bg); color: var(--warn-ink); border-color: #f1ce8a; }
        .state-approved { background: var(--ok-bg); color: var(--ok-ink); border-color: #86d8b2; }
        .state-rejected { background: var(--bad-bg); color: var(--bad-ink); border-color: #f3a8a8; }

        .notice {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 10px;
            background: #f0f5fa;
            color: #3f5061;
        }

        .notice.ok {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
            font-weight: 700;
        }

        .notice.err {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
            font-weight: 700;
        }

        .qr {
            width: 280px;
            max-width: 100%;
            border: 1px solid #bccddc;
            border-radius: 12px;
            background: #fff;
            display: block;
            margin: 12px auto;
            box-shadow: 0 10px 24px rgba(18, 37, 54, 0.14);
        }

        .stack { display: grid; gap: 8px; }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 700;
            color: var(--secondary);
        }

        input[type="file"] {
            width: 100%;
            border: 1px solid #b9c8d6;
            border-radius: 9px;
            background: #f9fcff;
            padding: 10px;
            font: inherit;
        }

        .btn {
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
        }

        .btn-light {
            background: #f0f6fb;
            border-color: #aec3d5;
            color: #12364b;
        }

        .btn-ghost {
            background: #e8f2fb;
            border-color: #abc2d7;
            color: #12364b;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .aside-title {
            margin: 0 0 8px;
            color: var(--secondary);
            font-size: 1.05rem;
        }

        .steps {
            margin: 0;
            padding-left: 18px;
            color: var(--muted);
            display: grid;
            gap: 6px;
        }

        .kpi {
            border: 1px solid #bdccda;
            border-radius: 10px;
            padding: 10px;
            background: linear-gradient(180deg, #f7fbff, #eef4fa);
        }

        @media (max-width: 840px) {
            .layout { grid-template-columns: 1fr; }
            .top { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
<div class="wrap">
    @php
        $status = $payment->status;
        $statusLabel = match ($status) {
            'submitted' => 'Comprobante enviado - En revision',
            'approved' => 'Pago aprobado',
            'rejected' => 'Pago rechazado',
            default => 'Pendiente de comprobante',
        };
        $statusClass = match ($status) {
            'submitted' => 'state-submitted',
            'approved' => 'state-approved',
            'rejected' => 'state-rejected',
            default => 'state-pending',
        };
    @endphp

    <div class="top">
        <div>
            <h1>Pago de suscripcion</h1>
            <div class="meta" style="color: rgba(236, 245, 252, 0.86); margin-top: 2px;">Completa tu pago y sube el comprobante para validacion manual.</div>
        </div>
        <a class="btn btn-light" href="{{ route('practice.index') }}">Volver a practica</a>
    </div>

    <div class="layout">
        <section class="card card-main">
            <div class="state-pill {{ $statusClass }}">{{ $statusLabel }}</div>
            <p class="meta">{{ $planLabel }}</p>
            <p class="meta">Referencia de pago: <strong>{{ $payment->reference }}</strong></p>
            <p class="amount">Bs {{ number_format((float) $payment->amount, 2) }}</p>

            @if (session('status'))
                <div class="notice ok">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="notice err">{{ $error }}</div>
                @endforeach
            @endif

            <div class="notice">
                Escanea el QR oficial desde tu app bancaria y realiza la transferencia. Luego sube tu comprobante para validacion manual.
            </div>

            <img class="qr" src="{{ asset('images/qr.png') }}" alt="QR oficial de cobro">

            <div class="actions">
                <a class="btn btn-ghost" href="{{ asset('images/qr.png') }}" download="qr-pago-silabo.png">Descargar QR</a>
                @if ($proofUrl)
                    <a class="btn btn-light" href="{{ $proofUrl }}" target="_blank" rel="noopener">Ver comprobante</a>
                    <a class="btn btn-ghost" href="{{ $proofUrl }}" download>Descargar comprobante</a>
                @endif
            </div>

            @if ($payment->status !== 'approved')
                <form method="POST" action="{{ route('practice.payment.proof', $payment) }}" enctype="multipart/form-data" style="margin-top:12px;">
                    @csrf
                    <div class="stack">
                        <div>
                            <label for="proof_file">Subir comprobante (JPG, PNG, WEBP o PDF, max 8MB)</label>
                            <input id="proof_file" type="file" name="proof_file" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                        </div>
                        <button class="btn btn-primary" type="submit">Enviar comprobante para revision</button>
                    </div>
                </form>
            @endif
        </section>

        <aside class="card card-side">
            <h2 class="aside-title">Guia rapida</h2>
            <ol class="steps">
                <li>Abre la app de tu banco y escanea el QR.</li>
                <li>Paga el monto exacto de este plan.</li>
                <li>Guarda o descarga el comprobante.</li>
                <li>Subelo en este formulario para validacion.</li>
            </ol>

            <div class="kpi" style="margin-top:10px;">
                <div class="meta">Metodo</div>
                <strong>QR bancario</strong>
            </div>
            <div class="kpi" style="margin-top:8px;">
                <div class="meta">Moneda</div>
                <strong>{{ $payment->currency }}</strong>
            </div>
            <div class="kpi" style="margin-top:8px;">
                <div class="meta">ID de operacion</div>
                <strong>{{ $payment->id }}</strong>
            </div>
        </aside>
    </div>
</div>
</body>
</html>
