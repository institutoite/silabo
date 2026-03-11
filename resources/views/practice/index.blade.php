<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Practica - Silabo</title>
    <style>
        :root {
            --primary: #26baa5;
            --primary-800: #1d9483;
            --secondary: #375f7a;
            --secondary-800: #2a4a60;
            --card: #ffffff;
            --line: #d1d5db;
            --ink: #111827;
            --muted: #4b5563;
            --gray-soft: #f3f4f6;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            background: linear-gradient(145deg, rgba(38,186,165,0.14), rgba(55,95,122,0.16));
            color: var(--ink);
        }
        .wrap { max-width: 980px; margin: 0 auto; padding: 0 16px 36px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin: 0 -16px 18px;
            padding: 16px;
            background: linear-gradient(120deg, var(--secondary), var(--secondary-800));
            color: #fff;
        }
        .topbar h1 { margin: 0; font-size: 1.4rem; }
        .muted { color: var(--muted); }
        .topbar .muted { color: rgba(255,255,255,0.84); }
        .topbar-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .top-link {
            border: 1px solid rgba(255,255,255,0.32);
            border-radius: 10px;
            padding: 9px 12px;
            background: rgba(255,255,255,0.12);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
        }
        .top-link:hover { background: rgba(255,255,255,0.2); }
        .top-link-btn {
            cursor: pointer;
            font: inherit;
        }
        .logout-btn {
            border: 1px solid rgba(255,255,255,0.32);
            border-radius: 10px;
            padding: 9px 12px;
            background: rgba(255,255,255,0.12);
            color: #fff;
            cursor: pointer;
            font-weight: 700;
        }
        .logout-btn:hover { background: rgba(255,255,255,0.2); }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 10px 26px rgba(55,95,122,0.16);
        }
        .flash-ok {
            border: 1px solid rgba(22,163,74,0.42);
            background: rgba(22,163,74,0.14);
            color: #166534;
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .usage-banner {
            border: 1px solid #d5dde5;
            background: #f7fafc;
            color: var(--secondary-800);
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 12px;
        }
        .usage-row {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 800;
            color: #20364a;
        }
        .usage-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #16a34a;
            flex: 0 0 auto;
        }
        .usage-detail {
            margin-top: 6px;
            color: var(--muted);
            font-size: 0.94rem;
            line-height: 1.35;
        }
        .usage-banner.blocked {
            border-color: #f1c8c8;
            background: #fff6f6;
        }
        .usage-banner.blocked .usage-row {
            color: #991b1b;
        }
        .usage-banner.blocked .usage-dot {
            background: #dc2626;
        }
        .usage-banner.blocked .usage-detail {
            color: #7f1d1d;
        }
        .paywall {
            border: 1px solid #d8e0e8;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            background: linear-gradient(165deg, #ffffff 0%, #f7fbff 100%);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
        }
        .paywall h2 {
            margin: 0 0 4px;
            color: #162c3d;
            font-size: 1.14rem;
        }
        .paywall p {
            margin: 0 0 12px;
            color: #475569;
            font-size: 0.95rem;
        }
        .plan-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .plan-card {
            border: 1px solid #d8e0e8;
            border-radius: 14px;
            background: #fff;
            padding: 14px;
            box-shadow: 0 8px 22px rgba(37, 56, 74, 0.08);
            position: relative;
            overflow: hidden;
        }
        .plan-card::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        .plan-card.featured {
            border-color: #b7d4ec;
            background: linear-gradient(170deg, #ffffff, #f8fcff);
        }
        .plan-name {
            margin: 0 0 4px;
            color: #27445a;
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .plan-tag {
            display: inline-block;
            margin: 0 0 8px;
            padding: 4px 8px;
            border-radius: 999px;
            border: 1px solid #c6d7e6;
            background: #f5f9fd;
            color: #1f4c69;
            font-size: 0.74rem;
            font-weight: 700;
        }
        .plan-price {
            margin: 0;
            color: var(--ink);
            font-size: 1.4rem;
            font-weight: 800;
        }
        .plan-desc { margin: 6px 0 12px; color: var(--muted); font-size: 0.9rem; }
        .plan-btn {
            width: 100%;
            border: 1px solid #c1d6e9;
            border-radius: 10px;
            padding: 10px 12px;
            font-weight: 700;
            cursor: pointer;
            color: #123247;
            background: #eff6fc;
        }
        .plan-btn:hover {
            background: #e6f1fb;
            border-color: #a8c6de;
        }
        .family-filter {
            border: 1px solid rgba(55,95,122,0.25);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
            background: #fff;
        }
        .family-filter-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .family-filter-title {
            margin: 0;
            color: var(--secondary-800);
            font-size: 0.95rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .family-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .family-action-btn {
            border: 1px solid rgba(55,95,122,0.32);
            border-radius: 999px;
            padding: 5px 10px;
            background: #fff;
            color: var(--secondary);
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }
        .family-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .family-option {
            border: 1px solid rgba(55,95,122,0.32);
            border-radius: 999px;
            padding: 7px 11px;
            background: #fff;
            color: var(--secondary);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
        }
        .family-option.active {
            border-color: rgba(38,186,165,0.6);
            background: rgba(38,186,165,0.18);
            color: var(--primary-800);
        }
        .mode { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .mode button {
            border: 1px solid rgba(55,95,122,0.32);
            background: #fff;
            color: var(--secondary);
            border-radius: 999px;
            padding: 8px 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .mode .active {
            background: rgba(38,186,165,0.16);
            border-color: rgba(38,186,165,0.5);
            color: var(--primary-800);
        }

        .item-box {
            border: 1px solid rgba(55,95,122,0.25);
            border-radius: 14px;
            padding: 16px;
            background: linear-gradient(180deg, #ffffff, var(--gray-soft));
        }
        .item-label {
            font-size: 0.88rem;
            text-transform: uppercase;
            color: var(--secondary);
            letter-spacing: 0.05em;
            font-weight: 700;
            text-align: center;
        }
        .item-stage {
            position: relative;
            min-height: clamp(180px, 34vh, 300px);
            border: 1px solid rgba(55,95,122,0.25);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
            margin: 10px 0 12px;
        }
        .item-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            opacity: 0;
            transition: opacity 220ms ease;
            pointer-events: none;
        }
        .item-text {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            text-align: center;
            font-size: clamp(4.8rem, 22vw, 11rem);
            font-weight: 800;
            line-height: 0.95;
            color: var(--secondary-800);
            transition: all 220ms ease;
            padding: 0 16px;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .item-text.mode-word { font-size: clamp(3.8rem, 15vw, 8rem); }
        .item-text.mode-sentence {
            font-size: clamp(2.1rem, 8vw, 4.8rem);
            line-height: 1.08;
            padding: 0 14px;
        }
        .item-stage.show-image .item-image { opacity: 1; }
        .item-stage.show-image .item-text {
            inset: auto auto 12px 12px;
            width: auto;
            height: auto;
            max-width: calc(100% - 24px);
            font-size: clamp(1.1rem, 3.2vw, 1.7rem);
            line-height: 1.2;
            text-align: left;
            color: #fff;
            background: rgba(55,95,122,0.78);
            border: 1px solid rgba(255,255,255,0.35);
            border-radius: 10px;
            padding: 8px 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .item-stage.show-image .item-text.mode-sentence {
            font-size: clamp(1rem, 2.6vw, 1.35rem);
        }
        .audio-fab {
            position: absolute;
            right: 12px;
            bottom: 12px;
            width: 46px;
            height: 46px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.5);
            background: rgba(55,95,122,0.78);
            color: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(0,0,0,0.25);
            z-index: 3;
        }
        .audio-fab:hover { background: rgba(55,95,122,0.9); }
        .audio-fab:disabled { opacity: 0.45; cursor: not-allowed; }

        .item-counters {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 26px;
            margin: 2px 0 12px;
        }
        .counter {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 1.05rem;
            font-weight: 700;
        }
        .counter-icon {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            color: #fff;
        }
        .counter svg { width: 15px; height: 15px; fill: #fff; }
        .counter-ok { color: #16a34a; }
        .counter-ok .counter-icon { background: #16a34a; }
        .counter-bad { color: #dc2626; }
        .counter-bad .counter-icon { background: #dc2626; }

        .controls {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
        }
        .controls button {
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 11px 12px;
            cursor: pointer;
            font-weight: 700;
            min-height: 44px;
        }
        .ok-btn { background: var(--primary); color: #fff; }
        .ok-btn:hover { background: var(--primary-800); }
        .bad-btn {
            background: rgba(55,95,122,0.14);
            color: var(--secondary-800);
            border-color: rgba(55,95,122,0.34);
        }
        .bad-btn:hover { background: rgba(55,95,122,0.2); }
        .next-btn { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; }
        .controls button:disabled { opacity: 0.45; cursor: not-allowed; }

        @media (max-width: 640px) {
            .topbar { flex-direction: column; align-items: flex-start; }
            .item-text { font-size: clamp(4.2rem, 24vw, 8rem); }
            .item-text.mode-word { font-size: clamp(3.4rem, 17vw, 6.6rem); }
            .item-text.mode-sentence { font-size: clamp(1.8rem, 9vw, 3.2rem); }
            .controls { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .next-btn { grid-column: span 2; }
            .plan-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <div>
            <h1>Practica de lectura</h1>
            <div class="muted">Usuario: {{ $userName }}</div>
        </div>
        <div class="topbar-actions">
            @if ($canManagePayments)
                <a href="{{ route('admin.payments.index') }}" class="top-link">Panel pagos</a>
                <a href="{{ route('content.index') }}" class="top-link">Editar contenido</a>
            @else
                <button type="button" class="top-link top-link-btn" id="btnUpgradePlan">Mejorar plan</button>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Cerrar sesion</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="flash-ok">{{ session('status') }}</div>
    @endif

    <section class="card">
        <div class="usage-banner" id="usageBanner"></div>

        <section class="paywall" id="paywallPanel" hidden>
            <h2>Elige un plan para continuar ahora</h2>
            <p id="paywallMessage">Adquiere uno de nuestros planes y practica cuando quieras.</p>
            <div class="plan-grid">
                <article class="plan-card">
                    <h3 class="plan-name">{{ $access['plans']['monthly']['name'] }}</h3>
                    <div class="plan-tag">Flexible</div>
                    <p class="plan-price">{{ $access['plans']['monthly']['price'] }}</p>
                    <p class="plan-desc">{{ $access['plans']['monthly']['description'] }}</p>
                    <form method="POST" action="{{ route('practice.subscribe') }}">
                        @csrf
                        <input type="hidden" name="plan" value="monthly">
                        <input type="hidden" name="payment_method" value="qr">
                        <button class="plan-btn" type="submit">Pagar por QR y subir comprobante</button>
                    </form>
                </article>
                <article class="plan-card featured">
                    <h3 class="plan-name">{{ $access['plans']['yearly']['name'] }}</h3>
                    <div class="plan-tag">Mejor valor anual</div>
                    <p class="plan-price">{{ $access['plans']['yearly']['price'] }}</p>
                    <p class="plan-desc">{{ $access['plans']['yearly']['description'] }}</p>
                    <form method="POST" action="{{ route('practice.subscribe') }}">
                        @csrf
                        <input type="hidden" name="plan" value="yearly">
                        <input type="hidden" name="payment_method" value="qr">
                        <button class="plan-btn" type="submit">Pagar por QR y subir comprobante</button>
                    </form>
                </article>
            </div>
        </section>

        <section class="family-filter" id="familyFilter">
            <div class="family-filter-head">
                <h3 class="family-filter-title">Familias de silabas a practicar</h3>
                <div class="family-actions">
                    <button type="button" class="family-action-btn" id="btnFamiliesAll">Todas</button>
                    <button type="button" class="family-action-btn" id="btnFamiliesNone">Ninguna</button>
                </div>
            </div>
            <div class="family-options" id="familyOptions"></div>
        </section>

        <div class="mode">
            <button type="button" data-mode="syllable" class="active">Silabas</button>
            <button type="button" data-mode="word">Palabras</button>
            <button type="button" data-mode="sentence">Oraciones</button>
        </div>

        <div class="item-box">
            <div class="item-label" id="modeLabel">Silaba actual</div>
            <div class="item-stage" id="itemStage">
                <img id="itemImage" class="item-image" src="" alt="imagen de referencia">
                <div class="item-text" id="itemText"></div>
                <button type="button" class="audio-fab" id="btnAudio" aria-label="Reproducir audio" title="Reproducir audio">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                        <path fill="currentColor" d="M14 3.23v17.54a1 1 0 0 1-1.64.77l-6.12-5H3a1 1 0 0 1-1-1V8.46a1 1 0 0 1 1-1h3.24l6.12-5a1 1 0 0 1 1.64.77ZM17.5 8.5a1 1 0 0 1 1.41 0 5 5 0 0 1 0 7.07 1 1 0 1 1-1.41-1.41 3 3 0 0 0 0-4.25 1 1 0 0 1 0-1.41Zm2.83-2.83a1 1 0 0 1 1.41 0 9 9 0 0 1 0 12.73 1 1 0 1 1-1.41-1.41 7 7 0 0 0 0-9.91 1 1 0 0 1 0-1.41Z"/>
                    </svg>
                </button>
            </div>

            <div class="item-counters">
                <div class="counter counter-ok">
                    <span class="counter-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20"><path d="M7.6 14.2 3.8 10.4 2.4 11.8l5.2 5.2L17.6 7 16.2 5.6z"/></svg>
                    </span>
                    <span id="itemCorrect">0</span>
                </div>
                <div class="counter counter-bad">
                    <span class="counter-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20"><path d="M11.4 10 17 4.4 15.6 3 10 8.6 4.4 3 3 4.4 8.6 10 3 15.6 4.4 17 10 11.4 15.6 17 17 15.6z"/></svg>
                    </span>
                    <span id="itemIncorrect">0</span>
                </div>
            </div>

            <div class="controls">
                <button type="button" class="ok-btn" id="btnCorrect">Correcto</button>
                <button type="button" class="bad-btn" id="btnIncorrect">Incorrecto</button>
                <button type="button" class="next-btn" id="btnNext">Siguiente</button>
            </div>
        </div>
    </section>
</div>

<script>
    const curriculum = @json($curriculum);
    const initialStats = @json($stats);
    const initialAccess = @json($access);
    const initialSyllableFamilies = @json($syllableFamilies);

    const modeLabels = {
        syllable: "Silaba actual",
        word: "Palabra actual",
        sentence: "Oracion actual",
    };

    const state = {
        mode: "syllable",
        indexByMode: {
            syllable: 0,
            word: 0,
            sentence: 0,
            
        },
        stats: { ...initialStats },
        imageVisible: false,
        access: { ...initialAccess },
        selectedFamilyKeys: new Set(initialSyllableFamilies.map((family) => family.key)),
        syllableQueue: [],
        syllableQueuePosition: 0,
        currentSyllableKey: null,
    };

    let autoNextTimer = null;

    const refs = {
        modeButtons: Array.from(document.querySelectorAll("[data-mode]")),
        modeLabel: document.getElementById("modeLabel"),
        itemText: document.getElementById("itemText"),
        itemStage: document.getElementById("itemStage"),
        itemImage: document.getElementById("itemImage"),
        itemCorrect: document.getElementById("itemCorrect"),
        itemIncorrect: document.getElementById("itemIncorrect"),
        btnCorrect: document.getElementById("btnCorrect"),
        btnIncorrect: document.getElementById("btnIncorrect"),
        btnAudio: document.getElementById("btnAudio"),
        btnNext: document.getElementById("btnNext"),
        usageBanner: document.getElementById("usageBanner"),
        paywallPanel: document.getElementById("paywallPanel"),
        paywallMessage: document.getElementById("paywallMessage"),
        familyFilter: document.getElementById("familyFilter"),
        familyOptions: document.getElementById("familyOptions"),
        btnFamiliesAll: document.getElementById("btnFamiliesAll"),
        btnFamiliesNone: document.getElementById("btnFamiliesNone"),
        btnUpgradePlan: document.getElementById("btnUpgradePlan"),
    };

    function formatDate(isoString) {
        if (!isoString) return "";
        return new Date(isoString).toLocaleDateString("es-BO", {
            day: "2-digit",
            month: "2-digit",
            year: "numeric",
        });
    }

    function renderAccess() {
        const access = state.access;
        if (access.is_subscribed) {
            const plan = access.plan_type === "yearly" ? "anual" : "mensual";
            refs.usageBanner.classList.remove("blocked");
            refs.usageBanner.innerHTML = `
                <div class="usage-row"><span class="usage-dot"></span><span>Suscripcion ${plan} activa</span></div>
                <div class="usage-detail">Vigente hasta ${formatDate(access.plan_ends_at)}. Acceso ilimitado habilitado.</div>
            `;
            refs.paywallPanel.hidden = true;
            return;
        }

        if (access.can_practice) {
            refs.usageBanner.classList.remove("blocked");
            refs.usageBanner.innerHTML = `
                <div class="usage-row"><span class="usage-dot"></span><span>Plan gratuito activo</span></div>
                <div class="usage-detail">Intentos disponibles hoy: ${access.attempts_remaining} de ${access.daily_limit}.</div>
            `;
            refs.paywallPanel.hidden = true;
            return;
        }

        refs.usageBanner.classList.add("blocked");
        refs.usageBanner.innerHTML = `
            <div class="usage-row"><span class="usage-dot"></span><span>Llegaste al limite gratuito de hoy</span></div>
            <div class="usage-detail">Usaste ${access.daily_limit} de ${access.daily_limit} intentos. Se reinicia manana ${formatDate(access.next_reset_at)} o puedes activar un plan ahora.</div>
        `;
        refs.paywallMessage.textContent = "Desbloquea acceso inmediato con una suscripcion y practica sin limites.";
        refs.paywallPanel.hidden = false;
    }

    function syllableFamilyKeyForItem(item) {
        const text = (item?.text || "").trim();
        if (!text) return "#";
        return text.charAt(0).toUpperCase();
    }

    function filteredSyllablesByFamily() {
        const list = curriculum.syllable || [];
        if (state.selectedFamilyKeys.size === 0) return [];

        return list.filter((item) => state.selectedFamilyKeys.has(syllableFamilyKeyForItem(item)));
    }

    function listForMode(mode) {
        if (mode === "syllable") {
            return filteredSyllablesByFamily();
        }

        return curriculum[mode] || [];
    }

    function shuffleArray(array) {
        const copy = [...array];
        for (let i = copy.length - 1; i > 0; i -= 1) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    }

    function buildSyllableQueue(list) {
        const grouped = new Map();

        list.forEach((item) => {
            const familyKey = syllableFamilyKeyForItem(item);
            if (!grouped.has(familyKey)) {
                grouped.set(familyKey, []);
            }
            grouped.get(familyKey).push(item);
        });

        const orderedFamilies = initialSyllableFamilies
            .map((family) => family.key)
            .filter((familyKey) => grouped.has(familyKey));

        grouped.forEach((_, familyKey) => {
            if (!orderedFamilies.includes(familyKey)) {
                orderedFamilies.push(familyKey);
            }
        });

        const queue = [];
        orderedFamilies.forEach((familyKey) => {
            const shuffledFamily = shuffleArray(grouped.get(familyKey) || []);
            shuffledFamily.forEach((item) => queue.push(item.key));
        });

        return queue;
    }

    function syncSyllableIndexWithKey(list) {
        if (!list || list.length === 0) {
            state.indexByMode.syllable = 0;
            return;
        }

        const index = list.findIndex((item) => item.key === state.currentSyllableKey);
        state.indexByMode.syllable = index >= 0 ? index : 0;
    }

    function resetSyllableQueue(list) {
        if (!list || list.length === 0) {
            state.syllableQueue = [];
            state.syllableQueuePosition = 0;
            state.currentSyllableKey = null;
            state.indexByMode.syllable = 0;
            return;
        }

        state.syllableQueue = buildSyllableQueue(list);
        state.syllableQueuePosition = 0;
        state.currentSyllableKey = state.syllableQueue[0] || null;
        syncSyllableIndexWithKey(list);
    }

    function advanceSyllableQueue(list) {
        if (!list || list.length === 0) {
            resetSyllableQueue([]);
            return;
        }

        const currentStillVisible = state.currentSyllableKey
            && list.some((item) => item.key === state.currentSyllableKey);

        if (!currentStillVisible || state.syllableQueue.length === 0) {
            resetSyllableQueue(list);
            return;
        }

        let nextPosition = state.syllableQueuePosition + 1;

        if (nextPosition >= state.syllableQueue.length) {
            state.syllableQueue = buildSyllableQueue(list);
            nextPosition = 0;
        }

        state.syllableQueuePosition = nextPosition;
        state.currentSyllableKey = state.syllableQueue[nextPosition] || null;
        syncSyllableIndexWithKey(list);
    }

    function setInitialIndexForMode(mode) {
        const list = listForMode(mode);
        if (!list || list.length === 0) {
            state.indexByMode[mode] = 0;
            if (mode === "syllable") {
                state.syllableQueue = [];
                state.syllableQueuePosition = 0;
                state.currentSyllableKey = null;
            }
            return;
        }

        if (mode === "syllable") {
            resetSyllableQueue(list);
            return;
        }

        state.indexByMode[mode] = 0;
    }

    function nextIndexForMode(mode, list) {
        if (!list || list.length === 0) return 0;

        if (mode !== "syllable") {
            return (state.indexByMode[mode] + 1) % list.length;
        }

        if (list.length === 1) return 0;

        const current = state.indexByMode[mode] % list.length;
        let next = current;
        while (next === current) {
            next = Math.floor(Math.random() * list.length);
        }
        return next;
    }

    function currentItem() {
        const list = listForMode(state.mode);
        if (!list || list.length === 0) return null;

        if (state.mode === "syllable") {
            const current = list.find((item) => item.key === state.currentSyllableKey);
            if (current) {
                syncSyllableIndexWithKey(list);
                return current;
            }

            resetSyllableQueue(list);
            const fallback = list.find((item) => item.key === state.currentSyllableKey);
            if (fallback) {
                syncSyllableIndexWithKey(list);
                return fallback;
            }
            return null;
        }

        return list[state.indexByMode[state.mode] % list.length];
    }

    function statKey(mode, itemKey) {
        return `${mode}.${itemKey}`;
    }

    function statsFor(mode, itemKey) {
        const key = statKey(mode, itemKey);
        return state.stats[key] || { correct: 0, incorrect: 0 };
    }

    function render() {
        renderAccess();

        const item = currentItem();
        const canPractice = Boolean(state.access.can_practice);
        const hasItems = item !== null && canPractice;
        const current = hasItems ? statsFor(state.mode, item.key) : { correct: 0, incorrect: 0 };

        refs.modeLabel.textContent = modeLabels[state.mode];
        if (!canPractice) {
            refs.itemText.textContent = "Limite diario alcanzado";
        } else {
            refs.itemText.textContent = hasItems
                ? item.text
                : (state.mode === "syllable"
                    ? "No hay silabas en las familias seleccionadas"
                    : "Sin elementos habilitados en este modo");
        }
        refs.itemText.className = `item-text mode-${state.mode}`;
        refs.itemCorrect.textContent = current.correct;
        refs.itemIncorrect.textContent = current.incorrect;

        if (hasItems && state.imageVisible && item.image) {
            refs.itemImage.src = item.image;
            refs.itemStage.classList.add("show-image");
        } else {
            refs.itemImage.removeAttribute("src");
            refs.itemStage.classList.remove("show-image");
        }

        refs.btnCorrect.disabled = !hasItems;
        refs.btnIncorrect.disabled = !hasItems;
        refs.btnNext.disabled = !hasItems;
        refs.btnAudio.disabled = !hasItems;

        refs.modeButtons.forEach((button) => {
            button.classList.toggle("active", button.dataset.mode === state.mode);
            button.disabled = !canPractice;
        });

        renderFamilyFilter();
    }

    function renderFamilyFilter() {
        refs.familyFilter.hidden = initialSyllableFamilies.length === 0;
        refs.familyOptions.innerHTML = "";

        initialSyllableFamilies.forEach((family) => {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "family-option";
            if (state.selectedFamilyKeys.has(family.key)) {
                button.classList.add("active");
            }
            button.textContent = family.label;
            button.addEventListener("click", () => {
                if (state.selectedFamilyKeys.has(family.key)) {
                    state.selectedFamilyKeys.delete(family.key);
                } else {
                    state.selectedFamilyKeys.add(family.key);
                }
                setInitialIndexForMode("syllable");
                state.imageVisible = false;
                render();
            });
            refs.familyOptions.appendChild(button);
        });
    }

    function clearAutoNext() {
        if (!autoNextTimer) return;
        clearTimeout(autoNextTimer);
        autoNextTimer = null;
    }

    function goNext() {
        clearAutoNext();
        if (!state.access.can_practice) return;
        const list = listForMode(state.mode);
        if (!list || list.length === 0) return;
        if (state.mode === "syllable") {
            advanceSyllableQueue(list);
        } else {
            state.indexByMode[state.mode] = nextIndexForMode(state.mode, list);
        }
        state.imageVisible = false;
        render();
    }

    async function sendAttempt(result) {
        clearAutoNext();
        if (!state.access.can_practice) {
            render();
            return;
        }
        const item = currentItem();
        if (!item) return;

        const response = await fetch("{{ route('practice.attempt') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').content,
            },
            body: JSON.stringify({
                type: state.mode,
                item_key: item.key,
                result: result,
            }),
        });

        if (!response.ok) {
            try {
                const errorData = await response.json();
                if (errorData.access) {
                    state.access = errorData.access;
                    render();
                }
            } catch (_) {
            }
            return;
        }

        const data = await response.json();
        const key = statKey(data.item.type, data.item.item_key);
        state.stats[key] = {
            correct: data.item.correct,
            incorrect: data.item.incorrect,
        };
        if (data.access) {
            state.access = data.access;
        }

        state.imageVisible = true;
        render();

        autoNextTimer = setTimeout(() => {
            goNext();
        }, 2000);
    }

    function speakCurrent() {
        const item = currentItem();
        if (!item) return;

        if (item.audio) {
            const audio = new Audio(item.audio);
            audio.play().catch(() => {
                fallbackTts(item.text);
            });
            return;
        }

        fallbackTts(item.text);
    }

    function fallbackTts(text) {
        if (!("speechSynthesis" in window)) return;
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = "es-ES";
        utterance.rate = 0.85;
        window.speechSynthesis.speak(utterance);
    }

    refs.modeButtons.forEach((button) => {
        button.addEventListener("click", () => {
            clearAutoNext();
            state.mode = button.dataset.mode;
            state.imageVisible = false;
            render();
        });
    });

    refs.btnCorrect.addEventListener("click", () => sendAttempt("correct"));
    refs.btnIncorrect.addEventListener("click", () => sendAttempt("incorrect"));
    refs.btnAudio.addEventListener("click", speakCurrent);
    refs.btnNext.addEventListener("click", goNext);
    refs.btnFamiliesAll.addEventListener("click", () => {
        state.selectedFamilyKeys = new Set(initialSyllableFamilies.map((family) => family.key));
        setInitialIndexForMode("syllable");
        state.imageVisible = false;
        render();
    });
    refs.btnFamiliesNone.addEventListener("click", () => {
        state.selectedFamilyKeys = new Set();
        setInitialIndexForMode("syllable");
        state.imageVisible = false;
        render();
    });
    if (refs.btnUpgradePlan) {
        refs.btnUpgradePlan.addEventListener("click", () => {
            refs.paywallPanel.hidden = false;
            refs.paywallPanel.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    }

    setInitialIndexForMode("syllable");
    render();
</script>
</body>
</html>
