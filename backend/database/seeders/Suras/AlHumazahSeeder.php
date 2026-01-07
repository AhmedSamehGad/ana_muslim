<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlHumazahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "وَيۡلٞ لِّكُلِّ هُمَزَةٖ لُّمَزَةٍ"
            ],
            [
                "ayah_number" => 2,
                "text" => "ٱلَّذِي جَمَعَ مَالٗا وَعَدَّدَهُۥ"
            ],
            [
                "ayah_number" => 3,
                "text" => "يَحۡسَبُ أَنَّ مَالَهُۥٓ أَخۡلَدَهُۥ"
            ],
            [
                "ayah_number" => 4,
                "text" => "كَلَّاۖ لَيُنۢبَذَنَّ فِي ٱلۡحُطَمَةِ"
            ],
            [
                "ayah_number" => 5,
                "text" => "وَمَآ أَدۡرَىٰكَ مَا ٱلۡحُطَمَةُ"
            ],
            [
                "ayah_number" => 6,
                "text" => "نَارُ ٱللَّهِ ٱلۡمُوقَدَةُ"
            ],
            [
                "ayah_number" => 7,
                "text" => "ٱلَّتِي تَطَّلِعُ عَلَى ٱلۡأَفۡـِٔدَةِ"
            ],
            [
                "ayah_number" => 8,
                "text" => "إِنَّهَا عَلَيۡهِم مُّؤۡصَدَةٞ"
            ],
            [
                "ayah_number" => 9,
                "text" => "فِي عَمَدٖ مُّمَدَّدَةِۭ"
            ]
        ];

        $globalAyahNumber = 6118; // Adjust this based on the global ayah count
        $suraId = 104; // Surah Al-Humazah is the 104th Surah in the Quran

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