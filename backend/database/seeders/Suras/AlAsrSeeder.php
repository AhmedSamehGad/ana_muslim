<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlAsrSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "وَٱلۡعَصۡرِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "إِنَّ ٱلۡإِنسَٰنَ لَفِي خُسۡرٍ"
            ],
            [
                "ayah_number" => 3,
                "text" => "إِلَّا ٱلَّذِينَ ءَامَنُواْ وَعَمِلُواْ ٱلصَّـٰلِحَٰتِ وَتَوَاصَوۡاْ بِٱلۡحَقِّ وَتَوَاصَوۡاْ بِٱلصَّبۡرِ"
            ]
        ];

        $globalAyahNumber = 6115; // Adjust this based on the global ayah count
        $suraId = 103; // Surah Al-'Asr is the 103rd Surah in the Quran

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