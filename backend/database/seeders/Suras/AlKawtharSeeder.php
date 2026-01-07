<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlKawtharSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "إِنَّآ أَعۡطَيۡنَٰكَ ٱلۡكَوۡثَرَ"
            ],
            [
                "ayah_number" => 2,
                "text" => "فَصَلِّ لِرَبِّكَ وَٱنۡحَرۡ"
            ],
            [
                "ayah_number" => 3,
                "text" => "إِنَّ شَانِئَكَ هُوَ ٱلۡأَبۡتَرُ"
            ]
        ];

        $globalAyahNumber = 6112; // Adjust this based on the global ayah count
        $suraId = 108; // Surah Al-Kawthar is the 108th Surah in the Quran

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