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
            min-height: clamp(220px, 42vh, 360px);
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
            object-fit: cover;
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
            <a href="{{ route('content.index') }}" class="top-link">Editar contenido</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Cerrar sesion</button>
            </form>
        </div>
    </div>

    <section class="card">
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
    };

    function listForMode(mode) {
        return curriculum[mode] || [];
    }

    function currentItem() {
        const list = listForMode(state.mode);
        if (!list || list.length === 0) return null;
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
        const item = currentItem();
        const hasItems = item !== null;
        const current = hasItems ? statsFor(state.mode, item.key) : { correct: 0, incorrect: 0 };

        refs.modeLabel.textContent = modeLabels[state.mode];
        refs.itemText.textContent = hasItems ? item.text : "Sin elementos habilitados en este modo";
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
        });
    }

    function clearAutoNext() {
        if (!autoNextTimer) return;
        clearTimeout(autoNextTimer);
        autoNextTimer = null;
    }

    function goNext() {
        clearAutoNext();
        const list = listForMode(state.mode);
        if (!list || list.length === 0) return;
        state.indexByMode[state.mode] = (state.indexByMode[state.mode] + 1) % list.length;
        state.imageVisible = false;
        render();
    }

    async function sendAttempt(result) {
        clearAutoNext();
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

        if (!response.ok) return;

        const data = await response.json();
        const key = statKey(data.item.type, data.item.item_key);
        state.stats[key] = {
            correct: data.item.correct,
            incorrect: data.item.incorrect,
        };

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

    render();
</script>
</body>
</html>
