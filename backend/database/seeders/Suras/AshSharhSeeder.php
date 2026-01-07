<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AshSharhSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "أَلَمۡ نَشۡرَحۡ لَكَ صَدۡرَكَ"
            ],
            [
                "ayah_number" => 2,
                "text" => "وَوَضَعۡنَا عَنكَ وِزۡرَكَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "ٱلَّذِيٓ أَنقَضَ ظَهۡرَكَ"
            ],
            [
                "ayah_number" => 4,
                "text" => "وَرَفَعۡنَا لَكَ ذِكۡرَكَ"
            ],
            [
                "ayah_number" => 5,
                "text" => "فَإِنَّ مَعَ ٱلۡعُسۡرِ يُسۡرًا"
            ],
            [
                "ayah_number" => 6,
                "text" => "إِنَّ مَعَ ٱلۡعُسۡرِ يُسۡرٗا"
            ],
            [
                "ayah_number" => 7,
                "text" => "ف_إِذَا فَرَغۡتَ ف_ٱنصَبۡ"
            ],
            [
                "ayah_number" => 8,
                "text" => "وَإِلَىٰ رَبِّكَ ف_ٱرۡغَب"
            ]
        ];

        $globalAyahNumber = 6132; // Adjust this based on the global ayah count
        $suraId = 94; // Surah Ash-Sharh is the 94th Surah in the Quran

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