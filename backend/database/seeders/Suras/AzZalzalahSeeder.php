<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AzZalzalahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "إِذَا زُلۡزِلَتِ ٱلۡأَرۡضُ زِلۡزَالَهَا"
            ],
            [
                "ayah_number" => 2,
                "text" => "وَأَخۡرَجَتِ ٱلۡأَرۡضُ أَثۡقَالَهَا"
            ],
            [
                "ayah_number" => 3,
                "text" => "وَقَالَ ٱلۡإِنس_ٰنُ مَا لَهَا"
            ],
            [
                "ayah_number" => 4,
                "text" => "يَوۡمَئِذٖ تُحَدِّثُ أَخۡبَارَهَا"
            ],
            [
                "ayah_number" => 5,
                "text" => "بِأَنَّ رَبَّكَ أَوۡحَىٰ لَهَا"
            ],
            [
                "ayah_number" => 6,
                "text" => "يَوۡمَئِذٖ يَصۡدُرُ ٱلنَّاسُ أَشۡتَاتٗا لِّيُرَوۡاْ أَعۡم_ٰلَهُمۡ"
            ],
            [
                "ayah_number" => 7,
                "text" => "فَمَن يَعۡمَلۡ مِثۡقَالَ ذَرَّةٍ خَيۡرٗا يَرَهُۥ"
            ],
            [
                "ayah_number" => 8,
                "text" => "وَمَن يَعۡمَلۡ مِثۡقَالَ ذَرَّةٖ شَرّٗا يَرَهُۥ"
            ]
        ];

        $globalAyahNumber = 6180; // Adjust this based on the global ayah count
        $suraId = 99; // Surah Az-Zalzalah is the 99th Surah in the Quran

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