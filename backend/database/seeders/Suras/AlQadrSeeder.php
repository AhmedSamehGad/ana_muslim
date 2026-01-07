<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlQadrSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "إِنَّآ أَنزَلۡن_ٰهُ فِي لَيۡلَةِ ٱلۡقَدۡرِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "وَمَآ أَدۡرَىٰكَ مَا لَيۡلَةُ ٱلۡقَدۡرِ"
            ],
            [
                "ayah_number" => 3,
                "text" => "لَيۡلَةُ ٱلۡقَدۡرِ خَيۡرٞ مِّنۡ أَلۡفِ شَهۡرٖ"
            ],
            [
                "ayah_number" => 4,
                "text" => "تَنَزَّلُ ٱلۡمَل_ٰٓئِكَةُ وَٱلرُّوحُ فِيهَا بِإِذۡنِ رَبِّهِم مِّن كُلِّ أَمۡرٖ"
            ],
            [
                "ayah_number" => 5,
                "text" => "سَل_ٰمٌ هِيَ حَتَّىٰ مَطۡلَعِ ٱلۡفَجۡرِ"
            ]
        ];

        $globalAyahNumber = 6167; // Adjust this based on the global ayah count
        $suraId = 97; // Surah Al-Qadr is the 97th Surah in the Quran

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