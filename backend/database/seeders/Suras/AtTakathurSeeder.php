<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtTakathurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "أَلۡهَىٰكُمُ ٱلتَّكَاثُرُ"
            ],
            [
                "ayah_number" => 2,
                "text" => "حَتَّىٰ زُرۡتُمُ ٱلۡمَقَابِرَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "كَلَّا سَوۡفَ تَعۡلَمُونَ"
            ],
            [
                "ayah_number" => 4,
                "text" => "ثُمَّ كَلَّا سَوۡفَ تَعۡلَمُونَ"
            ],
            [
                "ayah_number" => 5,
                "text" => "كَلَّا لَوۡ تَعۡلَمُونَ عِلۡمَ ٱلۡيَقِينِ"
            ],
            [
                "ayah_number" => 6,
                "text" => "لَتَرَوُنَّ ٱلۡجَحِيمَ"
            ],
            [
                "ayah_number" => 7,
                "text" => "ثُمَّ لَتَرَوُنَّهَا عَيۡنَ ٱلۡيَقِينِ"
            ],
            [
                "ayah_number" => 8,
                "text" => "ثُمَّ لَتُسۡـَٔلُنَّ يَوۡمَئِذٍ عَنِ ٱلنَّعِيمِ"
            ]
        ];

        $globalAyahNumber = 6107; // Adjust this based on the global ayah count
        $suraId = 102; // Surah At-Takathur is the 102nd Surah in the Quran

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