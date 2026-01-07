<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlFalaqSeeder extends Seeder
{
    
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "قُلۡ أَعُوذُ بِرَبِّ ٱلۡفَلَقِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "مِن شَرِّ مَا خَلَقَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَمِن شَرِّ غَاسِقٍ إِذَا وَقَبَ"
            ],
            [
                "ayah_number" => 4,
                "text" => "وَمِن شَرِّ ٱلنَّفَّـٰثَٰتِ فِي ٱلۡعُقَدِ"
            ],
            [
                "ayah_number" => 5,
                "text" => "وَمِن شَرِّ حَاسِدٍ إِذَا حَسَدَ"
            ]
        ];

        $globalAyahNumber = 8;
        $suraId = 113;

        foreach ($ayahs as $ayah) {
            DB::table('ayahs')->insert([
                'sura_id' => $suraId,
                'ayah_number' => $ayah['ayah_number'], // Corrected to use 'id' as 'ayah_number'
                'global_ayah_number' => $globalAyahNumber++,
                'text' => $ayah['text'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}