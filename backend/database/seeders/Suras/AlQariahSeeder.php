<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlQariahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "ٱلۡقَارِعَةُ"
            ],
            [
                "ayah_number" => 2,
                "text" => "مَا ٱلۡقَارِعَةُ"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَمَآ أَدۡرَىٰكَ مَا ٱلۡقَارِعَةُ"
            ],
            [
                "ayah_number" => 4,
                "text" => "يَوۡمَ يَكُونُ ٱلنَّاسُ كَٱلۡفَرَاشِ ٱلۡمَبۡثُوثِ"
            ],
            [
                "ayah_number" => 5,
                "text" => "وَتَكُونُ ٱلۡجِبَالُ كَٱلۡعِهۡنِ ٱلۡمَنفُوشِ"
            ],
            [
                "ayah_number" => 6,
                "text" => "فَأَمَّا مَن ثَقُلَتۡ مَوَٰزِينُهُۥ"
            ],
            [
                "ayah_number" => 7,
                "text" => "فَهُوَ فِي عِيشَةٖ رَّاضِيَةٖ"
            ],
            [
                "ayah_number" => 8,
                "text" => "وَأَمَّا مَنۡ خَفَّتۡ مَوَٰزِينُهُۥ"
            ],
            [
                "ayah_number" => 9,
                "text" => "فَأُمُّهُۥ هَاوِيَةٞ"
            ],
            [
                "ayah_number" => 10,
                "text" => "وَمَآ أَدۡرَىٰكَ مَا هِيَهۡ"
            ],
            [
                "ayah_number" => 11,
                "text" => "نَارٌ حَامِيَةُۢ"
            ]
        ];

        $globalAyahNumber = 6096; // Adjust this based on the global ayah count
        $suraId = 101; // Surah Al-Qari'ah is the 101st Surah in the Quran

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