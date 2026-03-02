<?php

namespace Database\Seeders;

use App\Models\Sentence;
use App\Models\Syllable;
use App\Models\User;
use App\Models\Word;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => 'password',
        ]);

        $syllables = [
            ['slug' => 'ma', 'text' => 'ma', 'image_url' => '/images/syllables/ma.svg', 'display_order' => 1],
            ['slug' => 'me', 'text' => 'me', 'image_url' => '/images/syllables/me.svg', 'display_order' => 2],
            ['slug' => 'mi', 'text' => 'mi', 'image_url' => '/images/syllables/mi.svg', 'display_order' => 3],
            ['slug' => 'mo', 'text' => 'mo', 'image_url' => '/images/syllables/mo.svg', 'display_order' => 4],
            ['slug' => 'mu', 'text' => 'mu', 'image_url' => '/images/syllables/mu.svg', 'display_order' => 5],
            ['slug' => 'la', 'text' => 'la', 'image_url' => '/images/syllables/la.svg', 'display_order' => 6],
            ['slug' => 'le', 'text' => 'le', 'image_url' => '/images/syllables/le.svg', 'display_order' => 7],
            ['slug' => 'li', 'text' => 'li', 'image_url' => '/images/syllables/li.svg', 'display_order' => 8],
            ['slug' => 'lo', 'text' => 'lo', 'image_url' => '/images/syllables/lo.svg', 'display_order' => 9],
            ['slug' => 'lu', 'text' => 'lu', 'image_url' => '/images/syllables/lu.svg', 'display_order' => 10],
        ];

        foreach ($syllables as $payload) {
            Syllable::query()->updateOrCreate(
                ['slug' => $payload['slug']],
                array_merge($payload, ['audio_url' => null, 'is_active' => true])
            );
        }

        $words = [
            [
                'slug' => 'mama',
                'text' => 'mama',
                'image_url' => '/images/words/mapa.svg',
                'display_order' => 1,
                'syllables' => ['ma', 'ma'],
            ],
            [
                'slug' => 'mimo',
                'text' => 'mimo',
                'image_url' => '/images/words/mimo.svg',
                'display_order' => 2,
                'syllables' => ['mi', 'mo'],
            ],
            [
                'slug' => 'mula',
                'text' => 'mula',
                'image_url' => '/images/words/puma.svg',
                'display_order' => 3,
                'syllables' => ['mu', 'la'],
            ],
            [
                'slug' => 'lama',
                'text' => 'lama',
                'image_url' => '/images/words/mopa.svg',
                'display_order' => 4,
                'syllables' => ['la', 'ma'],
            ],
            [
                'slug' => 'loma',
                'text' => 'loma',
                'image_url' => '/images/words/mopa.svg',
                'display_order' => 5,
                'syllables' => ['lo', 'ma'],
            ],
            [
                'slug' => 'malo',
                'text' => 'malo',
                'image_url' => '/images/words/mapa.svg',
                'display_order' => 6,
                'syllables' => ['ma', 'lo'],
            ],
        ];

        foreach ($words as $payload) {
            $word = Word::query()->updateOrCreate(
                ['slug' => $payload['slug']],
                [
                    'text' => $payload['text'],
                    'image_url' => $payload['image_url'],
                    'audio_url' => null,
                    'display_order' => $payload['display_order'],
                    'is_active' => true,
                ]
            );

            $sync = [];
            foreach ($payload['syllables'] as $position => $syllableSlug) {
                $syllable = Syllable::query()->where('slug', $syllableSlug)->first();
                if ($syllable) {
                    $sync[$syllable->id] = ['position' => $position + 1];
                }
            }
            $word->syllables()->sync($sync);
        }

        $sentences = [
            [
                'slug' => 's1',
                'text' => 'Mama mira la loma.',
                'image_url' => '/images/sentences/s1.svg',
                'display_order' => 1,
                'words' => ['mama', 'loma'],
            ],
            [
                'slug' => 's2',
                'text' => 'La mula y la lama.',
                'image_url' => '/images/sentences/s2.svg',
                'display_order' => 2,
                'words' => ['mula', 'lama'],
            ],
        ];

        foreach ($sentences as $payload) {
            $sentence = Sentence::query()->updateOrCreate(
                ['slug' => $payload['slug']],
                [
                    'text' => $payload['text'],
                    'image_url' => $payload['image_url'],
                    'audio_url' => null,
                    'display_order' => $payload['display_order'],
                    'is_active' => true,
                ]
            );

            $sync = [];
            foreach ($payload['words'] as $position => $wordSlug) {
                $word = Word::query()->where('slug', $wordSlug)->first();
                if ($word) {
                    $sync[$word->id] = ['position' => $position + 1];
                }
            }
            $sentence->words()->sync($sync);
        }
    }
}
