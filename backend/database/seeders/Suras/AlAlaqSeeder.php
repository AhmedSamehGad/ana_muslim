<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlAlaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "ٱقۡرَأۡ بِٱسۡمِ رَبِّكَ ٱلَّذِي خَلَقَ"
            ],
            [
                "ayah_number" => 2,
                "text" => "خَلَقَ ٱلۡإِنس_ٰنَ مِنۡ عَلَقٍ"
            ],
            [
                "ayah_number" => 3,
                "text" => "ٱقۡرَأۡ وَرَبُّكَ ٱلۡأَكۡرَمُ"
            ],
            [
                "ayah_number" => 4,
                "text" => "ٱلَّذِي عَلَّمَ بِٱلۡقَلَمِ"
            ],
            [
                "ayah_number" => 5,
                "text" => "عَلَّمَ ٱلۡإِنس_ٰنَ مَا لَمۡ يَعۡلَمۡ"
            ],
            [
                "ayah_number" => 6,
                "text" => "كَلَّآ إِنَّ ٱلۡإِنس_ٰنَ لَيَطۡغَىٰٓ"
            ],
            [
                "ayah_number" => 7,
                "text" => "أَن رَّءَاهُ ٱسۡتَغۡنَىٰٓ"
            ],
            [
                "ayah_number" => 8,
                "text" => "إِنَّ إِلَىٰ رَبِّكَ ٱلرُّجۡعَىٰٓ"
            ],
            [
                "ayah_number" => 9,
                "text" => "أَرَءَيۡتَ ٱلَّذِي يَنۡهَىٰ"
            ],
            [
                "ayah_number" => 10,
                "text" => "عَبۡدًا إِذَا صَلَّىٰٓ"
            ],
            [
                "ayah_number" => 11,
                "text" => "أَرَءَيۡتَ إِن كَانَ عَلَى ٱلۡهُدَىٰٓ"
            ],
            [
                "ayah_number" => 12,
                "text" => "أَوۡ أَمَرَ بِٱلتَّقۡوَىٰٓ"
            ],
            [
                "ayah_number" => 13,
                "text" => "أَرَءَيۡتَ إِن كَذَّبَ وَتَوَلَّىٰٓ"
            ],
            [
                "ayah_number" => 14,
                "text" => "أَلَمۡ يَعۡلَم بِأَنَّ ٱللَّهَ يَرَىٰ"
            ],
            [
                "ayah_number" => 15,
                "text" => "كَلَّا لَئِن لَّمۡ يَنتَهِ لَنَسۡفَعَۢا بِٱلنَّاصِيَةِ"
            ],
            [
                "ayah_number" => 16,
                "text" => "نَاصِيَةٖ ك_ٰذِبَةٍ خ_ٰطِئَةٖ"
            ],
            [
                "ayah_number" => 17,
                "text" => "فَلۡيَدۡعُ ن_ٰدِيَهُۥ"
            ],
            [
                "ayah_number" => 18,
                "text" => "سَنَدۡعُ ٱلزَّبَانِيَةَ"
            ],
            [
                "ayah_number" => 19,
                "text" => "كَلَّا لَا تُطِعۡهُ وَٱسۡجُدۡۤ وَٱقۡتَرِب۩"
            ]
        ];

        $globalAyahNumber = 6148; // Adjust this based on the global ayah count
        $suraId = 96; // Surah Al-'Alaq is the 96th Surah in the Quran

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