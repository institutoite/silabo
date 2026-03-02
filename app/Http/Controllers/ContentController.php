<?php

namespace App\Http\Controllers;

use App\Models\Sentence;
use App\Models\Syllable;
use App\Models\Word;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        return view('content.index', [
            'syllables' => Syllable::query()->orderBy('display_order')->orderBy('id')->get(),
            'words' => Word::query()->with('syllables')->orderBy('display_order')->orderBy('id')->get(),
            'sentences' => Sentence::query()->with('words')->orderBy('display_order')->orderBy('id')->get(),
        ]);
    }

    public function storeSyllable(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:syllables,slug'],
            'text' => ['required', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Syllable::query()->create([
            'slug' => $data['slug'],
            'text' => $data['text'],
            'image_url' => $data['image_url'] ?? null,
            'audio_url' => $data['audio_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return back();
    }

    public function updateSyllable(Request $request, Syllable $syllable): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:syllables,slug,'.$syllable->id],
            'text' => ['required', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $syllable->update([
            'slug' => $data['slug'],
            'text' => $data['text'],
            'image_url' => $data['image_url'] ?? null,
            'audio_url' => $data['audio_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return back();
    }

    public function destroySyllable(Syllable $syllable): RedirectResponse
    {
        $syllable->delete();
        return back();
    }

    public function storeWord(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:words,slug'],
            'text' => ['required', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'syllables' => ['array'],
            'syllables.*' => ['integer', 'exists:syllables,id'],
        ]);

        $word = Word::query()->create([
            'slug' => $data['slug'],
            'text' => $data['text'],
            'image_url' => $data['image_url'] ?? null,
            'audio_url' => $data['audio_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        $word->syllables()->sync($this->syncPayload($data['syllables'] ?? []));

        return back();
    }

    public function updateWord(Request $request, Word $word): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:words,slug,'.$word->id],
            'text' => ['required', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'syllables' => ['array'],
            'syllables.*' => ['integer', 'exists:syllables,id'],
        ]);

        $word->update([
            'slug' => $data['slug'],
            'text' => $data['text'],
            'image_url' => $data['image_url'] ?? null,
            'audio_url' => $data['audio_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        $word->syllables()->sync($this->syncPayload($data['syllables'] ?? []));

        return back();
    }

    public function destroyWord(Word $word): RedirectResponse
    {
        $word->delete();
        return back();
    }

    public function storeSentence(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:sentences,slug'],
            'text' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'words' => ['array'],
            'words.*' => ['integer', 'exists:words,id'],
        ]);

        $sentence = Sentence::query()->create([
            'slug' => $data['slug'],
            'text' => $data['text'],
            'image_url' => $data['image_url'] ?? null,
            'audio_url' => $data['audio_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        $sentence->words()->sync($this->syncPayload($data['words'] ?? []));

        return back();
    }

    public function updateSentence(Request $request, Sentence $sentence): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:sentences,slug,'.$sentence->id],
            'text' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'words' => ['array'],
            'words.*' => ['integer', 'exists:words,id'],
        ]);

        $sentence->update([
            'slug' => $data['slug'],
            'text' => $data['text'],
            'image_url' => $data['image_url'] ?? null,
            'audio_url' => $data['audio_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        $sentence->words()->sync($this->syncPayload($data['words'] ?? []));

        return back();
    }

    public function destroySentence(Sentence $sentence): RedirectResponse
    {
        $sentence->delete();
        return back();
    }

    /**
     * @param list<int|string> $ids
     * @return array<int, array{position:int}>
     */
    private function syncPayload(array $ids): array
    {
        $sync = [];

        foreach (array_values($ids) as $position => $id) {
            $sync[(int) $id] = ['position' => $position + 1];
        }

        return $sync;
    }
}
