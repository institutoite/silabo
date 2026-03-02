<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Silabo - Plataforma de Lectura Guiada</title>
    <style>
        :root {
            --primary: #26baa5;
            --primary-700: #1d9483;
            --secondary: #375f7a;
            --secondary-800: #2a4a60;
            --bg: #f2f6f7;
            --surface: #ffffff;
            --ink: #111827;
            --muted: #4b5563;
            --line: #d1d5db;
            --highlight: #f8f4e8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 12% 6%, rgba(38,186,165,0.18) 0%, transparent 28%),
                radial-gradient(circle at 92% 18%, rgba(55,95,122,0.16) 0%, transparent 24%),
                linear-gradient(170deg, #f7fafb 0%, var(--bg) 45%, #ecf2f4 100%);
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 18px 16px 42px;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
        }

        .brand {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--secondary-800);
            letter-spacing: 0.03em;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border-radius: 10px;
            padding: 10px 14px;
            text-decoration: none;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .btn-outline {
            color: var(--secondary);
            border-color: rgba(55,95,122,0.35);
            background: #fff;
        }

        .btn-main {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .hero {
            margin-top: 14px;
            background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(245,255,252,0.95));
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 26px;
            box-shadow: 0 16px 38px rgba(55,95,122,0.14);
        }

        .hero-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: 1fr;
        }

        .kicker {
            display: inline-block;
            background: rgba(38,186,165,0.15);
            color: var(--primary-700);
            border: 1px solid rgba(38,186,165,0.35);
            border-radius: 999px;
            padding: 6px 11px;
            font-size: 0.84rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        h1, h2, h3 {
            margin: 0 0 10px;
            color: var(--secondary-800);
        }

        h1 {
            font-size: clamp(2rem, 5vw, 3rem);
            line-height: 1.08;
        }

        p {
            margin: 0 0 12px;
            color: var(--muted);
            line-height: 1.55;
        }

        .hero-points {
            margin: 14px 0 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 8px;
        }

        .hero-points li {
            background: #fff;
            border: 1px solid rgba(55,95,122,0.22);
            border-radius: 10px;
            padding: 9px 11px;
            font-weight: 700;
            color: var(--secondary);
        }

        .hero-card {
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 16px;
            background: var(--highlight);
        }

        .mini-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .mini {
            border: 1px solid rgba(55,95,122,0.2);
            border-radius: 10px;
            background: #fff;
            padding: 10px;
        }

        .mini strong {
            display: block;
            color: var(--secondary-800);
            margin-bottom: 2px;
        }

        .section {
            margin-top: 24px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 8px 24px rgba(55,95,122,0.08);
        }

        .cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 12px;
        }

        .card {
            border: 1px solid rgba(55,95,122,0.24);
            border-radius: 14px;
            padding: 14px;
            background: #fff;
        }

        .card h3 {
            margin-bottom: 6px;
            font-size: 1.05rem;
        }

        .process {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            margin-top: 10px;
        }

        .step {
            border: 1px solid rgba(55,95,122,0.22);
            border-radius: 12px;
            background: #fff;
            padding: 11px;
        }

        .step strong {
            color: var(--secondary-800);
        }

        .cta {
            margin-top: 24px;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 22px;
            background: linear-gradient(135deg, rgba(38,186,165,0.14), rgba(55,95,122,0.15));
            text-align: center;
        }

        .cta p {
            max-width: 640px;
            margin: 0 auto 14px;
        }

        .cta .actions {
            justify-content: center;
        }

        @media (min-width: 900px) {
            .hero-grid {
                grid-template-columns: 1.35fr 1fr;
                align-items: center;
            }

            .cards {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .process {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body>
<div class="container">
    <header class="nav">
        <div class="brand">SILABO</div>
        <div class="actions">
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
            <a href="{{ route('register') }}" class="btn btn-main">Registrarse</a>
        </div>
    </header>

    <section class="hero">
        <div class="hero-grid">
            <div>
                <span class="kicker">Lectura guiada por niveles</span>
                <h1>Fortalece la lectura desde silabas hasta oraciones</h1>
                <p>Silabo es una plataforma para practicar lectura de forma progresiva. Permite registrar intentos correctos e incorrectos, mostrar apoyo visual y dar seguimiento del avance por cada elemento.</p>
                <div class="actions">
                    <a href="{{ route('register') }}" class="btn btn-main">Comenzar ahora</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Ya tengo cuenta</a>
                </div>
                <ul class="hero-points">
                    <li>Progreso escalonado: silabas -> palabras -> oraciones.</li>
                    <li>Registro de intentos por usuario para medir desempeno real.</li>
                    <li>Interfaz simple para practica diaria y seguimiento continuo.</li>
                </ul>
            </div>
            <aside class="hero-card">
                <h2>Que incluye la plataforma</h2>
                <p>Disenada para contextos educativos donde se requiere reforzar fluidez lectora con datos concretos y contenido editable.</p>
                <div class="mini-grid">
                    <div class="mini">
                        <strong>Practica</strong>
                        Sesiones interactivas con botones de resultado y avance inmediato.
                    </div>
                    <div class="mini">
                        <strong>Contenido</strong>
                        Administracion de silabas, palabras y oraciones desde un CRUD.
                    </div>
                    <div class="mini">
                        <strong>Estadisticas</strong>
                        Conteo de aciertos y errores por elemento y por usuario.
                    </div>
                    <div class="mini">
                        <strong>Acceso</strong>
                        Autenticacion con registro e inicio de sesion para cada cuenta.
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="section">
        <h2>Modulos principales</h2>
        <div class="cards">
            <article class="card">
                <h3>1. Practica</h3>
                <p>El usuario trabaja en modo silabas, palabras u oraciones, registra resultado por intento y pasa al siguiente elemento de manera fluida.</p>
            </article>
            <article class="card">
                <h3>2. Gestion de contenido</h3>
                <p>Permite crear, editar y organizar material didactico con orden de visualizacion, estado activo y relaciones entre niveles.</p>
            </article>
            <article class="card">
                <h3>3. Seguimiento</h3>
                <p>Consolida informacion de lectura para identificar fortalezas y puntos de refuerzo en cada etapa del aprendizaje.</p>
            </article>
        </div>
    </section>

    <section class="section">
        <h2>Como funciona</h2>
        <div class="process">
            <div class="step"><strong>Paso 1:</strong> crea una cuenta o inicia sesion.</div>
            <div class="step"><strong>Paso 2:</strong> configura y organiza contenido de lectura.</div>
            <div class="step"><strong>Paso 3:</strong> realiza la practica por niveles.</div>
            <div class="step"><strong>Paso 4:</strong> revisa resultados y continua el refuerzo.</div>
        </div>
    </section>

    <section class="cta">
        <h2>Listo para empezar con Silabo?</h2>
        <p>Accede ahora para iniciar la practica de lectura o crear una nueva cuenta para tu equipo educativo.</p>
        <div class="actions">
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
            <a href="{{ route('register') }}" class="btn btn-main">Registrarse</a>
        </div>
    </section>
</div>
</body>
</html>
