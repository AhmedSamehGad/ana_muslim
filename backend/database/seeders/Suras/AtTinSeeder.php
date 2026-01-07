<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtTinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "وَٱلتِّينِ وَٱلزَّيۡتُونِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "وَطُورِ سِينِينَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَهَٰذَا ٱلۡبَلَدِ ٱلۡأَمِينِ"
            ],
            [
                "ayah_number" => 4,
                "text" => "لَقَدۡ خَلَقۡنَا ٱلۡإِنسَٰنَ فِيٓ أَحۡسَنِ تَقۡوِيمٖ"
            ],
            [
                "ayah_number" => 5,
                "text" => "ثُمَّ رَدَدۡنَٰهُ أَسۡفَلَ س_ٰفِلِينَ"
            ],
            [
                "ayah_number" => 6,
                "text" => "إِلَّا ٱلَّذِينَ ءَامَنُواْ وَعَمِلُواْ ٱلصَّـٰلِحَٰتِ فَلَهُمۡ أَجۡرٌ غَيۡرُ مَمۡنُونٖ"
            ],
            [
                "ayah_number" => 7,
                "text" => "فَمَا يُكَذِّبُكَ بَعۡدُ بِٱلدِّينِ"
            ],
            [
                "ayah_number" => 8,
                "text" => "أَلَيۡسَ ٱللَّهُ بِأَحۡكَمِ ٱلۡح_ٰكِمِينَ"
            ]
        ];

        $globalAyahNumber = 6140; // Adjust this based on the global ayah count
        $suraId = 95; // Surah At-Tin is the 95th Surah in the Quran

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