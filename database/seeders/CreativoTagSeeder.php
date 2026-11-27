<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreativoTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            // DO
            ['Chibi', 'do'],
            ['Giant', 'do'],
            ['Semi-Realistis', 'do'],
            ['Mascot', 'do'],
            ['Fanart', 'do'],
            ['Original Character', 'do'],
            ['Minimalis', 'do'],
            ['Cinematic', 'do'],
            ['VTuber Asset', 'do'],
            ['Lo-Fi & Synth', 'do'],
            ['Katalog UMKM', 'do'],
            ['Narasi Iklan', 'do'],

            // WON'T DO
            ['NSFW', 'wont_do'],
            ['Gore', 'wont_do'],
            ['Mecha Berat', 'wont_do'],
            ['Politik/SARA', 'wont_do'],
            ['Crypto/NFT', 'wont_do'],
            ['AI Tracing', 'wont_do'],
        ];

        foreach ($tags as [$name, $type]) {
            DB::table('tags')->updateOrInsert(
                [
                    'name' => $name,
                    'type' => $type,
                ],
                [
                    'is_system' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
