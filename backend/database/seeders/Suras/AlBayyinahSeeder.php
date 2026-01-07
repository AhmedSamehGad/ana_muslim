<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlBayyinahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "لَمۡ يَكُنِ ٱلَّذِينَ كَفَرُواْ مِنۡ أَهۡلِ ٱلۡكِتَ_ٰبِ وَٱلۡمُشۡرِكِينَ مُنفَكِّينَ حَتَّىٰ تَأۡتِيَهُمُ ٱلۡبَيِّنَةُ"
            ],
            [
                "ayah_number" => 2,
                "text" => "رَسُولٞ مِّنَ ٱللَّهِ يَتۡلُواْ صُحُفٗا مُّطَهَّرَةٗ"
            ],
            [
                "ayah_number" => 3,
                "text" => "فِيهَا كُتُبٞ قَيِّمَةٞ"
            ],
            [
                "ayah_number" => 4,
                "text" => "وَمَا تَفَرَّقَ ٱلَّذِينَ أُوتُواْ ٱلۡكِتَ_ٰبَ إِلَّا مِنۢ بَعۡدِ مَا جَآءَتۡهُمُ ٱلۡبَيِّنَةُ"
            ],
            [
                "ayah_number" => 5,
                "text" => "وَمَآ أُمِرُوٓاْ إِلَّا لِيَعۡبُدُواْ ٱللَّهَ مُخۡلِصِينَ لَهُ ٱلدِّينَ حُنَفَآءَ وَيُقِيمُواْ ٱلصَّلَوٰةَ وَيُؤۡتُواْ ٱلزَّكَوٰةَۚ وَذ_ٰلِكَ دِينُ ٱلۡقَيِّمَةِ"
            ],
            [
                "ayah_number" => 6,
                "text" => "إِنَّ ٱلَّذِينَ كَفَرُواْ مِنۡ أَهۡلِ ٱلۡكِتَ_ٰبِ وَٱلۡمُشۡرِكِينَ فِي نَارِ جَهَنَّمَ خ_ٰلِدِينَ فِيهَآۚ أُوْل_ٰٓئِكَ هُمۡ شَرُّ ٱلۡبَرِيَّةِ"
            ],
            [
                "ayah_number" => 7,
                "text" => "إِنَّ ٱلَّذِينَ ءَامَنُواْ وَعَمِلُواْ ٱلصَّـٰلِح_ٰتِ أُوْل_ٰٓئِكَ هُمۡ خَيۡرُ ٱلۡبَرِيَّةِ"
            ],
            [
                "ayah_number" => 8,
                "text" => "جَزَآؤُهُمۡ عِندَ رَبِّهِمۡ جَنَّ_ٰتُ عَدۡنٖ تَجۡرِي مِن تَحۡتِهَا ٱلۡأَنۡه_ٰرُ خ_ٰلِدِينَ فِيهَآ أَبَدٗاۖ رَّضِيَ ٱللَّهُ عَنۡهُمۡ وَرَضُواْ عَنۡهُۚ ذ_ٰلِكَ لِمَنۡ خَشِيَ رَبَّهُۥ"
            ]
        ];

        $globalAyahNumber = 6172; // Adjust this based on the global ayah count
        $suraId = 98; // Surah Al-Bayyinah is the 98th Surah in the Quran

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