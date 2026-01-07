<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlKafirunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "قُلۡ يَـٰٓأَيُّهَا ٱلۡكَٰفِرُونَ"
            ],
            [
                "ayah_number" => 2,
                "text" => "لَآ أَعۡبُدُ مَا تَعۡبُدُونَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَلَآ أَنتُمۡ عَٰبِدُونَ مَآ أَعۡبُدُ"
            ],
            [
                "ayah_number" => 4,
                "text" => "وَلَآ أَنَا۠ عَابِدٞ مَّا عَبَدتُّمۡ"
            ],
            [
                "ayah_number" => 5,
                "text" => "وَلَآ أَنتُمۡ عَٰبِدُونَ مَآ أَعۡبُدُ"
            ],
            [
                "ayah_number" => 6,
                "text" => "لَكُمۡ دِينُكُمۡ وَلِيَ دِينِ"
            ]
        ];

        $globalAyahNumber = 6115; // Adjust this based on the global ayah count
        $suraId = 109; // Surah Al-Kafirun is the 109th Surah in the Quran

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