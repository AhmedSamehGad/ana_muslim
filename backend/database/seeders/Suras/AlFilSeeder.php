<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlFilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "أَلَمۡ تَرَ كَيۡفَ فَعَلَ رَبُّكَ بِأَصۡحَٰبِ ٱلۡفِيلِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "أَلَمۡ يَجۡعَلۡ كَيۡدَهُمۡ فِي تَضۡلِيلٖ"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَأَرۡسَلَ عَلَيۡهِمۡ طَيۡرًا أَبَابِيلَ"
            ],
            [
                "ayah_number" => 4,
                "text" => "تَرۡمِيهِم بِحِجَارَةٖ مِّن سِجِّيلٖ"
            ],
            [
                "ayah_number" => 5,
                "text" => "فَجَعَلَهُمۡ كَعَصۡفٖ مَّأۡكُولِۭ"
            ]
        ];

        $globalAyahNumber = 6096; // Adjust this based on the global ayah count
        $suraId = 105; // Surah Al-Fil is the 105th Surah in the Quran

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