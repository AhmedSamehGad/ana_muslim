<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnNasSeeder extends Seeder
{
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "قُلۡ أَعُوذُ بِرَبِّ ٱلنَّاسِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "مَلِكِ ٱلنَّاسِ"
            ],
            [
                "ayah_number" => 3,
                "text" => "إِلَٰهِ ٱلنَّاسِ"
            ],
            [
                "ayah_number" => 4,
                "text" => "مِن شَرِّ ٱلۡوَسۡوَاسِ ٱلۡخَنَّاسِ"
            ],
            [
                "ayah_number" => 5,
                "text" => "ٱلَّذِي يُوَسۡوِسُ فِي صُدُورِ ٱلنَّاسِ"
            ],
            [
                "ayah_number" => 6,
                "text" => "مِنَ ٱلۡجِنَّةِ وَٱلنَّاسِ"
            ]
        ];

        $globalAyahNumber = 8;
        $suraId = 114;

        foreach ($ayahs as $ayah) {
            DB::table('ayahs')->insert([
                'sura_id' => $suraId,
                'ayah_number' => $ayah['ayah_number'],
                'global_ayah_number' => $globalAyahNumber++,
                'text' => $ayah['text'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}