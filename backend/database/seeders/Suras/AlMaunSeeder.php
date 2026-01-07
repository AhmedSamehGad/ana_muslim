<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlMaunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "أَرَءَيۡتَ ٱلَّذِي يُكَذِّبُ بِٱلدِّينِ"
            ],
            [
                "ayah_number" => 2,
                "text" => "فَذَٰلِكَ ٱلَّذِي يَدُعُّ ٱلۡيَتِيمَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَلَا يَحُضُّ عَلَىٰ طَعَامِ ٱلۡمِسۡكِينِ"
            ],
            [
                "ayah_number" => 4,
                "text" => "فَوَيۡلٞ لِّلۡمُصَلِّينَ"
            ],
            [
                "ayah_number" => 5,
                "text" => "ٱلَّذِينَ هُمۡ عَن صَلَاتِهِمۡ سَاهُونَ"
            ],
            [
                "ayah_number" => 6,
                "text" => "ٱلَّذِينَ هُمۡ يُرَآءُونَ"
            ],
            [
                "ayah_number" => 7,
                "text" => "وَيَمۡنَعُونَ ٱلۡمَاعُونَ"
            ]
        ];

        $globalAyahNumber = 6105; // Adjust this based on the global ayah count
        $suraId = 107; // Surah Al-Ma'un is the 107th Surah in the Quran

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