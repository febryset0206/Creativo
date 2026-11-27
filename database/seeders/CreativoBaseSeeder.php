<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreativoBaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Foto',
                'slug' => 'foto',
                'color' => '#D97706',
                'sort_order' => 1,
                'subs' => [
                    ['name' => 'Fotografi', 'slug' => 'fotografi'],
                    ['name' => 'Panorama', 'slug' => 'panorama'],
                    ['name' => 'Retouch/Editing Foto', 'slug' => 'retouch-editing-foto'],
                    ['name' => 'Foto Produk', 'slug' => 'foto-produk'],
                    ['name' => 'Potret', 'slug' => 'potret'],
                ],
            ],
            [
                'name' => 'Gambar',
                'slug' => 'gambar',
                'color' => '#8B5CF6',
                'sort_order' => 2,
                'subs' => [
                    ['name' => 'Ilustrasi', 'slug' => 'ilustrasi'],
                    ['name' => 'Design', 'slug' => 'design'],
                    ['name' => 'Character Design', 'slug' => 'character-design'],
                    ['name' => 'Concept Art', 'slug' => 'concept-art'],
                    ['name' => 'Logo', 'slug' => 'logo'],
                ],
            ],
            [
                'name' => 'Video',
                'slug' => 'video',
                'color' => '#EC4899',
                'sort_order' => 3,
                'subs' => [
                    ['name' => 'Editing', 'slug' => 'editing'],
                    ['name' => 'Videografi', 'slug' => 'videografi'],
                    ['name' => 'Highlight/Montage', 'slug' => 'highlight-montage'],
                ],
            ],
            [
                'name' => 'Animasi',
                'slug' => 'animasi',
                'color' => '#06B6D4',
                'sort_order' => 4,
                'subs' => [
                    ['name' => '2D', 'slug' => '2d'],
                    ['name' => '3D', 'slug' => '3d'],
                    ['name' => 'Motion Graphic', 'slug' => 'motion-graphic'],
                    ['name' => 'Rigging/Live2D', 'slug' => 'rigging-live2d'],
                    ['name' => 'Pixel Animation', 'slug' => 'pixel-animation'],
                ],
            ],
            [
                'name' => 'Audio',
                'slug' => 'audio',
                'color' => '#3B82F6',
                'sort_order' => 5,
                'subs' => [
                    ['name' => 'Voice Over', 'slug' => 'voice-over'],
                    ['name' => 'Sound Design', 'slug' => 'sound-design'],
                    ['name' => 'Mixing & Mastering', 'slug' => 'mixing-mastering'],
                    ['name' => 'Podcast Editing', 'slug' => 'podcast-editing'],
                ],
            ],
            [
                'name' => 'Musik',
                'slug' => 'musik',
                'color' => '#10B981',
                'sort_order' => 6,
                'subs' => [
                    ['name' => 'Komposisi', 'slug' => 'komposisi'],
                    ['name' => 'Aransemen', 'slug' => 'aransemen'],
                    ['name' => 'Cover', 'slug' => 'cover'],
                    ['name' => 'BGM/Jingle', 'slug' => 'bgm-jingle'],
                ],
            ],
        ];

        foreach ($categories as $category) {
            DB::table('main_categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'color' => $category['color'],
                    'sort_order' => $category['sort_order'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $mainId = DB::table('main_categories')
                ->where('slug', $category['slug'])
                ->value('id');

            foreach ($category['subs'] as $index => $sub) {
                DB::table('sub_categories')->updateOrInsert(
                    ['slug' => $sub['slug']],
                    [
                        'main_category_id' => $mainId,
                        'name' => $sub['name'],
                        'sort_order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
