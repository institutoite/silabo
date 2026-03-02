<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contenido - Silabo</title>
    <style>
        :root {
            --primary: #26baa5;
            --secondary: #375f7a;
            --bg: #f4f6f8;
            --card: #ffffff;
            --line: #d1d5db;
            --ink: #111827;
            --muted: #4b5563;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Trebuchet MS", "Segoe UI", sans-serif; background: linear-gradient(145deg, rgba(38,186,165,0.14), rgba(55,95,122,0.16)); color: var(--ink); }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 16px; }
        .topbar { background: linear-gradient(120deg, var(--secondary), #2a4a60); color: #fff; border-radius: 14px; padding: 14px; display: flex; justify-content: space-between; gap: 10px; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; font-weight: 700; }
        .grid { display: grid; gap: 14px; margin-top: 14px; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 14px; box-shadow: 0 8px 20px rgba(55,95,122,0.12); }
        h2 { margin: 0 0 10px; color: var(--secondary); }
        .muted { color: var(--muted); }
        .form-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 8px; margin-bottom: 10px; }
        .form-grid > * { min-width: 0; }
        input[type="text"], input[type="number"], textarea, select { width: 100%; border: 1px solid rgba(55,95,122,0.35); border-radius: 8px; padding: 8px; font: inherit; }
        textarea { min-height: 76px; resize: vertical; }
        .checks { border: 1px solid rgba(55,95,122,0.25); border-radius: 8px; padding: 8px; max-height: 120px; overflow: auto; grid-column: span 2; }
        .checks label { display: block; font-size: 0.9rem; margin: 2px 0; }
        .btn { border: 1px solid transparent; border-radius: 8px; padding: 8px 10px; cursor: pointer; font-weight: 700; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-secondary { background: rgba(55,95,122,0.15); color: var(--secondary); border-color: rgba(55,95,122,0.4); }
        .btn-danger { background: rgba(55,95,122,0.18); color: #111827; border-color: rgba(55,95,122,0.35); }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-top: 1px solid var(--line); padding: 8px; vertical-align: top; text-align: left; font-size: 0.92rem; }
        .inline { display: inline; }
        details { margin-top: 6px; }
        details summary { cursor: pointer; color: var(--secondary); font-weight: 700; }
        .mini-form { margin-top: 6px; display: grid; gap: 6px; }
        .mini-form input[type="text"], .mini-form input[type="number"], .mini-form textarea { font-size: 0.85rem; padding: 6px; }
        .mini-form .checks { max-height: 100px; }
        .pill { display: inline-block; border-radius: 999px; background: rgba(38,186,165,0.14); border: 1px solid rgba(38,186,165,0.3); color: #1d9483; padding: 2px 7px; margin: 2px 3px 2px 0; font-size: 0.8rem; }
        .errors { background: rgba(55,95,122,0.12); border: 1px solid rgba(55,95,122,0.3); border-radius: 10px; padding: 10px; margin-top: 10px; }
        @media (max-width: 900px) {
            .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .checks { grid-column: span 2; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <div>
            <strong>CRUD de Contenido</strong>
            <div class="muted" style="color: rgba(255,255,255,0.82)">Administra silabas, palabras y oraciones.</div>
        </div>
        <a href="{{ route('practice.index') }}">Volver a Practica</a>
    </div>

    @if ($errors->any())
        <div class="errors">
            <strong>Corrige los campos:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid">
        <section class="card">
            <h2>Silabas</h2>
            <form method="POST" action="{{ route('content.syllables.store') }}" class="form-grid">
                @csrf
                <input type="text" name="slug" placeholder="slug (ma)" required>
                <input type="text" name="text" placeholder="texto (ma)" required>
                <input type="text" name="image_url" placeholder="/images/syllables/ma.svg">
                <input type="text" name="audio_url" placeholder="/audio/syllables/ma.mp3">
                <input type="number" name="display_order" min="0" value="0">
                <label><input type="checkbox" name="is_active" value="1" checked> activo</label>
                <button class="btn btn-primary" type="submit">Agregar silaba</button>
            </form>

            <table>
                <thead>
                    <tr><th>Slug</th><th>Texto</th><th>Imagen</th><th>Audio</th><th>Orden</th><th>Activo</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                @foreach ($syllables as $syllable)
                    <tr>
                        <td>{{ $syllable->slug }}</td>
                        <td>{{ $syllable->text }}</td>
                        <td>{{ $syllable->image_url }}</td>
                        <td>{{ $syllable->audio_url }}</td>
                        <td>{{ $syllable->display_order }}</td>
                        <td>{{ $syllable->is_active ? 'si' : 'no' }}</td>
                        <td>
                            <details>
                                <summary>Editar</summary>
                                <form method="POST" action="{{ route('content.syllables.update', $syllable) }}" class="mini-form">
                                    @csrf @method('PUT')
                                    <input type="text" name="slug" value="{{ $syllable->slug }}" required>
                                    <input type="text" name="text" value="{{ $syllable->text }}" required>
                                    <input type="text" name="image_url" value="{{ $syllable->image_url }}">
                                    <input type="text" name="audio_url" value="{{ $syllable->audio_url }}">
                                    <input type="number" name="display_order" min="0" value="{{ $syllable->display_order }}">
                                    <label><input type="checkbox" name="is_active" value="1" {{ $syllable->is_active ? 'checked' : '' }}> activo</label>
                                    <button class="btn btn-primary" type="submit">Guardar</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('content.syllables.update', $syllable) }}" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="slug" value="{{ $syllable->slug }}">
                                <input type="hidden" name="text" value="{{ $syllable->text }}">
                                <input type="hidden" name="image_url" value="{{ $syllable->image_url }}">
                                <input type="hidden" name="audio_url" value="{{ $syllable->audio_url }}">
                                <input type="hidden" name="display_order" value="{{ $syllable->display_order }}">
                                <input type="hidden" name="is_active" value="{{ $syllable->is_active ? 0 : 1 }}">
                                <button class="btn btn-secondary" type="submit">{{ $syllable->is_active ? 'Desactivar' : 'Activar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('content.syllables.destroy', $syllable) }}" class="inline" onsubmit="return confirm('Eliminar silaba?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Palabras</h2>
            <form method="POST" action="{{ route('content.words.store') }}" class="form-grid">
                @csrf
                <input type="text" name="slug" placeholder="slug (mama)" required>
                <input type="text" name="text" placeholder="texto (mama)" required>
                <input type="text" name="image_url" placeholder="/images/words/mama.svg">
                <input type="text" name="audio_url" placeholder="/audio/words/mama.mp3">
                <input type="number" name="display_order" min="0" value="0">
                <label><input type="checkbox" name="is_active" value="1" checked> activo</label>
                <div class="checks">
                    @foreach ($syllables as $syllable)
                        <label><input type="checkbox" name="syllables[]" value="{{ $syllable->id }}"> {{ $syllable->text }}</label>
                    @endforeach
                </div>
                <button class="btn btn-primary" type="submit">Agregar palabra</button>
            </form>

            <table>
                <thead>
                    <tr><th>Slug</th><th>Texto</th><th>Silabas</th><th>Audio</th><th>Orden</th><th>Activo</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                @foreach ($words as $word)
                    <tr>
                        <td>{{ $word->slug }}</td>
                        <td>{{ $word->text }}</td>
                        <td>
                            @foreach ($word->syllables as $syllable)
                                <span class="pill">{{ $syllable->text }}</span>
                            @endforeach
                        </td>
                        <td>{{ $word->audio_url }}</td>
                        <td>{{ $word->display_order }}</td>
                        <td>{{ $word->is_active ? 'si' : 'no' }}</td>
                        <td>
                            <details>
                                <summary>Editar</summary>
                                <form method="POST" action="{{ route('content.words.update', $word) }}" class="mini-form">
                                    @csrf @method('PUT')
                                    <input type="text" name="slug" value="{{ $word->slug }}" required>
                                    <input type="text" name="text" value="{{ $word->text }}" required>
                                    <input type="text" name="image_url" value="{{ $word->image_url }}">
                                    <input type="text" name="audio_url" value="{{ $word->audio_url }}">
                                    <input type="number" name="display_order" min="0" value="{{ $word->display_order }}">
                                    <label><input type="checkbox" name="is_active" value="1" {{ $word->is_active ? 'checked' : '' }}> activo</label>
                                    <div class="checks">
                                        @foreach ($syllables as $syllable)
                                            <label>
                                                <input type="checkbox" name="syllables[]" value="{{ $syllable->id }}"
                                                    {{ $word->syllables->contains('id', $syllable->id) ? 'checked' : '' }}>
                                                {{ $syllable->text }}
                                            </label>
                                        @endforeach
                                    </div>
                                    <button class="btn btn-primary" type="submit">Guardar</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('content.words.update', $word) }}" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="slug" value="{{ $word->slug }}">
                                <input type="hidden" name="text" value="{{ $word->text }}">
                                <input type="hidden" name="image_url" value="{{ $word->image_url }}">
                                <input type="hidden" name="audio_url" value="{{ $word->audio_url }}">
                                <input type="hidden" name="display_order" value="{{ $word->display_order }}">
                                <input type="hidden" name="is_active" value="{{ $word->is_active ? 0 : 1 }}">
                                @foreach ($word->syllables as $syllable)
                                    <input type="hidden" name="syllables[]" value="{{ $syllable->id }}">
                                @endforeach
                                <button class="btn btn-secondary" type="submit">{{ $word->is_active ? 'Desactivar' : 'Activar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('content.words.destroy', $word) }}" class="inline" onsubmit="return confirm('Eliminar palabra?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Oraciones</h2>
            <form method="POST" action="{{ route('content.sentences.store') }}" class="form-grid">
                @csrf
                <input type="text" name="slug" placeholder="slug (s1)" required>
                <textarea name="text" placeholder="texto de la oracion" required></textarea>
                <input type="text" name="image_url" placeholder="/images/sentences/s1.svg">
                <input type="text" name="audio_url" placeholder="/audio/sentences/s1.mp3">
                <input type="number" name="display_order" min="0" value="0">
                <label><input type="checkbox" name="is_active" value="1" checked> activo</label>
                <div class="checks">
                    @foreach ($words as $word)
                        <label><input type="checkbox" name="words[]" value="{{ $word->id }}"> {{ $word->text }}</label>
                    @endforeach
                </div>
                <button class="btn btn-primary" type="submit">Agregar oracion</button>
            </form>

            <table>
                <thead>
                    <tr><th>Slug</th><th>Texto</th><th>Palabras</th><th>Audio</th><th>Orden</th><th>Activo</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                @foreach ($sentences as $sentence)
                    <tr>
                        <td>{{ $sentence->slug }}</td>
                        <td>{{ $sentence->text }}</td>
                        <td>
                            @foreach ($sentence->words as $word)
                                <span class="pill">{{ $word->text }}</span>
                            @endforeach
                        </td>
                        <td>{{ $sentence->audio_url }}</td>
                        <td>{{ $sentence->display_order }}</td>
                        <td>{{ $sentence->is_active ? 'si' : 'no' }}</td>
                        <td>
                            <details>
                                <summary>Editar</summary>
                                <form method="POST" action="{{ route('content.sentences.update', $sentence) }}" class="mini-form">
                                    @csrf @method('PUT')
                                    <input type="text" name="slug" value="{{ $sentence->slug }}" required>
                                    <textarea name="text" required>{{ $sentence->text }}</textarea>
                                    <input type="text" name="image_url" value="{{ $sentence->image_url }}">
                                    <input type="text" name="audio_url" value="{{ $sentence->audio_url }}">
                                    <input type="number" name="display_order" min="0" value="{{ $sentence->display_order }}">
                                    <label><input type="checkbox" name="is_active" value="1" {{ $sentence->is_active ? 'checked' : '' }}> activo</label>
                                    <div class="checks">
                                        @foreach ($words as $word)
                                            <label>
                                                <input type="checkbox" name="words[]" value="{{ $word->id }}"
                                                    {{ $sentence->words->contains('id', $word->id) ? 'checked' : '' }}>
                                                {{ $word->text }}
                                            </label>
                                        @endforeach
                                    </div>
                                    <button class="btn btn-primary" type="submit">Guardar</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('content.sentences.update', $sentence) }}" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="slug" value="{{ $sentence->slug }}">
                                <input type="hidden" name="text" value="{{ $sentence->text }}">
                                <input type="hidden" name="image_url" value="{{ $sentence->image_url }}">
                                <input type="hidden" name="audio_url" value="{{ $sentence->audio_url }}">
                                <input type="hidden" name="display_order" value="{{ $sentence->display_order }}">
                                <input type="hidden" name="is_active" value="{{ $sentence->is_active ? 0 : 1 }}">
                                @foreach ($sentence->words as $word)
                                    <input type="hidden" name="words[]" value="{{ $word->id }}">
                                @endforeach
                                <button class="btn btn-secondary" type="submit">{{ $sentence->is_active ? 'Desactivar' : 'Activar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('content.sentences.destroy', $sentence) }}" class="inline" onsubmit="return confirm('Eliminar oracion?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    </div>
</div>
</body>
</html>
