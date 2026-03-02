<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro - Silabo</title>
    <style>
        :root {
            --primary: #26baa5;
            --primary-700: #1d9483;
            --secondary: #375f7a;
            --secondary-800: #2a4a60;
            --bg: #f5f7f8;
            --surface: #ffffff;
            --ink: #111827;
            --muted: #4b5563;
            --line: #d1d5db;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            background: linear-gradient(145deg, rgba(55,95,122,0.2), rgba(38,186,165,0.18));
            color: var(--ink);
        }
        .wrap { min-height: 100vh; display: grid; place-items: center; padding: 20px; }
        .card {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 10px 30px rgba(55,95,122,0.18);
        }
        h1 { margin: 0 0 6px; color: var(--secondary); }
        p { margin: 0 0 16px; color: var(--muted); }
        label { display: block; font-weight: 700; margin: 12px 0 6px; color: var(--secondary); }
        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid rgba(55,95,122,0.35);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
        }
        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(38,186,165,0.2);
        }
        .row { margin-top: 14px; }
        button {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 11px 12px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            cursor: pointer;
        }
        button:hover { filter: brightness(0.97); }
        .error {
            margin-top: 12px;
            padding: 9px 10px;
            background: rgba(55,95,122,0.12);
            color: var(--secondary-800);
            border: 1px solid rgba(55,95,122,0.35);
            border-radius: 10px;
            font-size: 0.9rem;
        }
        .foot { margin-top: 14px; font-size: 0.95rem; color: var(--muted); }
        a { color: var(--primary-700); text-decoration: none; font-weight: 700; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="wrap">
    <form class="card" method="POST" action="{{ route('register.store') }}">
        @csrf
        <h1>Registro</h1>
        <p>Crea una cuenta para iniciar practica.</p>

        <label for="name">Nombre</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Contrasena</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Confirmar contrasena</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <div class="row">
            <button type="submit">Crear cuenta</button>
        </div>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <div class="foot">
            Ya tienes cuenta? <a href="{{ route('login') }}">Iniciar sesion</a>
        </div>
    </form>
</div>
</body>
</html>
