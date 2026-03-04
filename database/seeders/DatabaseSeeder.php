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
        User::query()->updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => 'password',
            'is_admin' => false,
        ]);

        User::query()->updateOrCreate([
            'email' => 'ite.innova@gmail.com',
        ], [
            'name' => 'Ite Innova',
            'password' => '123456',
            'is_admin' => true,
        ]);

        $vowels = ['a', 'e', 'i', 'o', 'u'];
        $syllableFamilies = [
            'm', 'p', 'l', 's', 't', 'n', 'd', 'f',
            'b', 'v', 'r', 'j', 'h', 'y', 'w', 'z', 'k', 'x',
        ];

        $syllables = [];
        $displayOrder = 1;

        foreach ($syllableFamilies as $family) {
            foreach ($vowels as $vowel) {
                $slug = $family.$vowel;
                $syllables[] = [
                    'slug' => $slug,
                    'text' => $slug,
                    'image_url' => '/images/syllables/'.$slug.'.svg',
                    'display_order' => $displayOrder++,
                ];
            }
        }

        // Familias frecuentes que no siguen solo consonante + vocal simple.
        $extraSyllables = [
            'ca', 'co', 'cu', 'ce', 'ci',
            'ga', 'go', 'gu', 'ge', 'gi',
            'cha', 'che', 'chi', 'cho', 'chu',
            'lla', 'lle', 'lli', 'llo', 'llu',
            'que', 'qui', 'gue', 'gui',
        ];

        foreach ($extraSyllables as $slug) {
            $syllables[] = [
                'slug' => $slug,
                'text' => $slug,
                'image_url' => '/images/syllables/'.$slug.'.svg',
                'display_order' => $displayOrder++,
            ];
        }

        foreach ($syllables as $payload) {
            Syllable::query()->updateOrCreate(
                ['slug' => $payload['slug']],
                array_merge($payload, ['audio_url' => null, 'is_active' => true])
            );
        }

        $wordSeedData = [
            ['slug' => 'mama', 'text' => 'mama', 'image_url' => '/images/words/mapa.svg', 'syllables' => ['ma', 'ma']],
            ['slug' => 'mapa', 'text' => 'mapa', 'image_url' => '/images/words/mapa.svg', 'syllables' => ['ma', 'pa']],
            ['slug' => 'mano', 'text' => 'mano', 'syllables' => ['ma', 'no']],
            ['slug' => 'mesa', 'text' => 'mesa', 'syllables' => ['me', 'sa']],
            ['slug' => 'misa', 'text' => 'misa', 'syllables' => ['mi', 'sa']],
            ['slug' => 'moto', 'text' => 'moto', 'syllables' => ['mo', 'to']],
            ['slug' => 'mula', 'text' => 'mula', 'image_url' => '/images/words/puma.svg', 'syllables' => ['mu', 'la']],
            ['slug' => 'papa', 'text' => 'papa', 'syllables' => ['pa', 'pa']],
            ['slug' => 'pato', 'text' => 'pato', 'syllables' => ['pa', 'to']],
            ['slug' => 'pelo', 'text' => 'pelo', 'syllables' => ['pe', 'lo']],
            ['slug' => 'pila', 'text' => 'pila', 'syllables' => ['pi', 'la']],
            ['slug' => 'pino', 'text' => 'pino', 'syllables' => ['pi', 'no']],
            ['slug' => 'puma', 'text' => 'puma', 'image_url' => '/images/words/puma.svg', 'syllables' => ['pu', 'ma']],
            ['slug' => 'lama', 'text' => 'lama', 'image_url' => '/images/words/mopa.svg', 'syllables' => ['la', 'ma']],
            ['slug' => 'lata', 'text' => 'lata', 'syllables' => ['la', 'ta']],
            ['slug' => 'lima', 'text' => 'lima', 'syllables' => ['li', 'ma']],
            ['slug' => 'loma', 'text' => 'loma', 'image_url' => '/images/words/mopa.svg', 'syllables' => ['lo', 'ma']],
            ['slug' => 'loro', 'text' => 'loro', 'syllables' => ['lo', 'ro']],
            ['slug' => 'luna', 'text' => 'luna', 'syllables' => ['lu', 'na']],
            ['slug' => 'sapo', 'text' => 'sapo', 'syllables' => ['sa', 'po']],
            ['slug' => 'sello', 'text' => 'sello', 'syllables' => ['se', 'llo']],
            ['slug' => 'silla', 'text' => 'silla', 'syllables' => ['si', 'lla']],
            ['slug' => 'soda', 'text' => 'soda', 'syllables' => ['so', 'da']],
            ['slug' => 'suma', 'text' => 'suma', 'syllables' => ['su', 'ma']],
            ['slug' => 'taza', 'text' => 'taza', 'syllables' => ['ta', 'za']],
            ['slug' => 'tela', 'text' => 'tela', 'syllables' => ['te', 'la']],
            ['slug' => 'tina', 'text' => 'tina', 'syllables' => ['ti', 'na']],
            ['slug' => 'toro', 'text' => 'toro', 'syllables' => ['to', 'ro']],
            ['slug' => 'tuna', 'text' => 'tuna', 'syllables' => ['tu', 'na']],
            ['slug' => 'nave', 'text' => 'nave', 'syllables' => ['na', 've']],
            ['slug' => 'nido', 'text' => 'nido', 'syllables' => ['ni', 'do']],
            ['slug' => 'nube', 'text' => 'nube', 'syllables' => ['nu', 'be']],
            ['slug' => 'dado', 'text' => 'dado', 'syllables' => ['da', 'do']],
            ['slug' => 'dedo', 'text' => 'dedo', 'syllables' => ['de', 'do']],
            ['slug' => 'dina', 'text' => 'dina', 'syllables' => ['di', 'na']],
            ['slug' => 'dona', 'text' => 'dona', 'syllables' => ['do', 'na']],
            ['slug' => 'duna', 'text' => 'duna', 'syllables' => ['du', 'na']],
            ['slug' => 'fama', 'text' => 'fama', 'syllables' => ['fa', 'ma']],
            ['slug' => 'feto', 'text' => 'feto', 'syllables' => ['fe', 'to']],
            ['slug' => 'fila', 'text' => 'fila', 'syllables' => ['fi', 'la']],
            ['slug' => 'foco', 'text' => 'foco', 'syllables' => ['fo', 'co']],
            ['slug' => 'fuma', 'text' => 'fuma', 'syllables' => ['fu', 'ma']],
            ['slug' => 'bata', 'text' => 'bata', 'syllables' => ['ba', 'ta']],
            ['slug' => 'bebe', 'text' => 'bebe', 'syllables' => ['be', 'be']],
            ['slug' => 'bicho', 'text' => 'bicho', 'syllables' => ['bi', 'cho']],
            ['slug' => 'boca', 'text' => 'boca', 'syllables' => ['bo', 'ca']],
            ['slug' => 'buda', 'text' => 'buda', 'syllables' => ['bu', 'da']],
            ['slug' => 'vaca', 'text' => 'vaca', 'syllables' => ['va', 'ca']],
            ['slug' => 'vela', 'text' => 'vela', 'syllables' => ['ve', 'la']],
            ['slug' => 'vino', 'text' => 'vino', 'syllables' => ['vi', 'no']],
            ['slug' => 'voto', 'text' => 'voto', 'syllables' => ['vo', 'to']],
            ['slug' => 'vudu', 'text' => 'vudu', 'syllables' => ['vu', 'du']],
            ['slug' => 'rama', 'text' => 'rama', 'syllables' => ['ra', 'ma']],
            ['slug' => 'remo', 'text' => 'remo', 'syllables' => ['re', 'mo']],
            ['slug' => 'risa', 'text' => 'risa', 'syllables' => ['ri', 'sa']],
            ['slug' => 'ropa', 'text' => 'ropa', 'syllables' => ['ro', 'pa']],
            ['slug' => 'ruta', 'text' => 'ruta', 'syllables' => ['ru', 'ta']],
            ['slug' => 'jaba', 'text' => 'jaba', 'syllables' => ['ja', 'ba']],
            ['slug' => 'jefe', 'text' => 'jefe', 'syllables' => ['je', 'fe']],
            ['slug' => 'jira', 'text' => 'jira', 'syllables' => ['ji', 'ra']],
            ['slug' => 'jota', 'text' => 'jota', 'syllables' => ['jo', 'ta']],
            ['slug' => 'jugo', 'text' => 'jugo', 'syllables' => ['ju', 'go']],
            ['slug' => 'hacha', 'text' => 'hacha', 'syllables' => ['ha', 'cha']],
            ['slug' => 'hela', 'text' => 'hela', 'syllables' => ['he', 'la']],
            ['slug' => 'hilo', 'text' => 'hilo', 'syllables' => ['hi', 'lo']],
            ['slug' => 'hoyo', 'text' => 'hoyo', 'syllables' => ['ho', 'yo']],
            ['slug' => 'humo', 'text' => 'humo', 'syllables' => ['hu', 'mo']],
            ['slug' => 'yema', 'text' => 'yema', 'syllables' => ['ye', 'ma']],
            ['slug' => 'yodo', 'text' => 'yodo', 'syllables' => ['yo', 'do']],
            ['slug' => 'yuca', 'text' => 'yuca', 'syllables' => ['yu', 'ca']],
            ['slug' => 'wasi', 'text' => 'wasi', 'syllables' => ['wa', 'si']],
            ['slug' => 'wifi', 'text' => 'wifi', 'syllables' => ['wi', 'fi']],
            ['slug' => 'zeta', 'text' => 'zeta', 'syllables' => ['ze', 'ta']],
            ['slug' => 'zona', 'text' => 'zona', 'syllables' => ['zo', 'na']],
            ['slug' => 'zumo', 'text' => 'zumo', 'syllables' => ['zu', 'mo']],
            ['slug' => 'kilo', 'text' => 'kilo', 'syllables' => ['ki', 'lo']],
            ['slug' => 'keko', 'text' => 'keko', 'syllables' => ['ke', 'ko']],
            ['slug' => 'kuna', 'text' => 'kuna', 'syllables' => ['ku', 'na']],
            ['slug' => 'xeno', 'text' => 'xeno', 'syllables' => ['xe', 'no']],
            ['slug' => 'xilofono', 'text' => 'xilofono', 'syllables' => ['xi', 'lo', 'fo', 'no']],
            ['slug' => 'caqui', 'text' => 'caqui', 'syllables' => ['ca', 'qui']],
            ['slug' => 'casa', 'text' => 'casa', 'syllables' => ['ca', 'sa']],
            ['slug' => 'coco', 'text' => 'coco', 'syllables' => ['co', 'co']],
            ['slug' => 'cupo', 'text' => 'cupo', 'syllables' => ['cu', 'po']],
            ['slug' => 'cera', 'text' => 'cera', 'syllables' => ['ce', 'ra']],
            ['slug' => 'cima', 'text' => 'cima', 'syllables' => ['ci', 'ma']],
            ['slug' => 'gato', 'text' => 'gato', 'syllables' => ['ga', 'to']],
            ['slug' => 'goma', 'text' => 'goma', 'syllables' => ['go', 'ma']],
            ['slug' => 'guita', 'text' => 'guita', 'syllables' => ['gui', 'ta']],
            ['slug' => 'gueto', 'text' => 'gueto', 'syllables' => ['gue', 'to']],
            ['slug' => 'chaco', 'text' => 'chaco', 'syllables' => ['cha', 'co']],
            ['slug' => 'chile', 'text' => 'chile', 'syllables' => ['chi', 'le']],
            ['slug' => 'cholo', 'text' => 'cholo', 'syllables' => ['cho', 'lo']],
            ['slug' => 'chupa', 'text' => 'chupa', 'syllables' => ['chu', 'pa']],
            ['slug' => 'llama', 'text' => 'llama', 'syllables' => ['lla', 'ma']],
            ['slug' => 'lleno', 'text' => 'lleno', 'syllables' => ['lle', 'no']],
            ['slug' => 'lloro', 'text' => 'lloro', 'syllables' => ['llo', 'ro']],
            ['slug' => 'queso', 'text' => 'queso', 'syllables' => ['que', 'so']],
            ['slug' => 'quita', 'text' => 'quita', 'syllables' => ['qui', 'ta']],
        ];

        $words = [];
        $wordDisplayOrder = 1;
        foreach ($wordSeedData as $entry) {
            $words[] = [
                'slug' => $entry['slug'],
                'text' => $entry['text'],
                'image_url' => $entry['image_url'] ?? null,
                'display_order' => $wordDisplayOrder++,
                'syllables' => $entry['syllables'],
            ];
        }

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
