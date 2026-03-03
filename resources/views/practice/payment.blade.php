<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pago de plan - Silabo</title>
    <style>
        :root {
            --primary: #26baa5;
            --secondary: #375f7a;
            --line: #d1d5db;
            --ink: #111827;
            --muted: #4b5563;
            --bg: #f6f8fb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: var(--ink);
            background: var(--bg);
        }
        .wrap {
            max-width: 760px;
            margin: 0 auto;
            padding: 20px 16px 32px;
        }
        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 10px 24px rgba(55,95,122,0.12);
        }
        h1 { margin: 0 0 10px; color: var(--secondary); }
        .meta { margin: 0 0 3px; color: var(--muted); }
        .amount { font-size: 1.7rem; font-weight: 800; margin: 8px 0 12px; }
        .qr {
            width: 280px;
            max-width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            display: block;
            margin: 10px auto;
            background: #fff;
        }
        .field { margin-bottom: 10px; }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 700;
            color: var(--secondary);
        }
        input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px;
            font-size: 1rem;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }
        .btn {
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
        }
        .btn-light {
            background: #fff;
            border-color: var(--line);
            color: var(--secondary);
        }
        @media (max-width: 640px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <section class="card">
        <h1>Checkout del plan</h1>
        <p class="meta">{{ $planLabel }}</p>
        <p class="meta">Referencia: <strong>{{ $payment->reference }}</strong></p>
        <p class="amount">Bs {{ number_format((float) $payment->amount, 2) }}</p>

        @if ($payment->payment_method === 'qr')
            <p class="meta">Escanea el QR y completa la transferencia. Luego confirma el pago para activar tu plan.</p>
            <img class="qr" src="{{ $qrImageUrl }}" alt="QR de pago">
        @else
            <p class="meta">Pago con tarjeta de debito.</p>
            <div class="field">
                <label for="cardNumber">Numero de tarjeta</label>
                <input id="cardNumber" type="text" value="" placeholder="0000 0000 0000 0000" autocomplete="off">
            </div>
            <div class="grid">
                <div class="field">
                    <label for="cardExpiry">Vencimiento</label>
                    <input id="cardExpiry" type="text" value="" placeholder="MM/AA" autocomplete="off">
                </div>
                <div class="field">
                    <label for="cardCvv">CVV</label>
                    <input id="cardCvv" type="password" value="" placeholder="***" autocomplete="off">
                </div>
            </div>
        @endif

        <div class="actions">
            <form method="POST" action="{{ route('practice.payment.confirm', $payment) }}">
                @csrf
                <button class="btn btn-primary" type="submit">Confirmar pago y activar plan</button>
            </form>
            <a class="btn btn-light" href="{{ route('practice.index') }}">Volver a practica</a>
        </div>
    </section>
</div>
</body>
</html>
