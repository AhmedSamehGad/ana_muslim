<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnNaziatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ayahs = [
            ['ayah_number' => 1, 'text' => 'وَٱلنَّـٰزِع_ٰتِ غَرۡقٗا'],
            ['ayah_number' => 2, 'text' => 'وَٱلنَّـٰشِط_ٰتِ نَشۡطٗا'],
            ['ayah_number' => 3, 'text' => 'وَٱلسَّـٰبِح_ٰتِ سَبۡحٗا'],
            ['ayah_number' => 4, 'text' => 'ف_ٱلسَّـٰبِق_ٰتِ سَبۡقٗا'],
            ['ayah_number' => 5, 'text' => 'ف_ٱلۡمُدَبِّر_ٰتِ أَمۡرٗا'],
            ['ayah_number' => 6, 'text' => 'يَوۡمَ تَرۡجُفُ ٱلرَّاجِفَةُ'],
            ['ayah_number' => 7, 'text' => 'تَتۡبَعُهَا ٱلرَّادِفَةُ'],
            ['ayah_number' => 8, 'text' => 'قُلُوبٞ يَوۡمَئِذٖ وَاجِفَةٌ'],
            ['ayah_number' => 9, 'text' => 'أَبۡص_ٰرُهَا خ_ٰشِعَةٞ'],
            ['ayah_number' => 10, 'text' => 'يَقُولُونَ أ_ءِنَّا لَمَرۡدُودُونَ فِي ٱلۡح_افِرَةِ'],
            ['ayah_number' => 11, 'text' => 'أ_ءِذَا كُنَّا عِظ_ٰمٗا نَّخِرَةٗا'],
            ['ayah_number' => 12, 'text' => 'قَالُواْ تِلۡكَ إِذٗا كَرَّةٌ خ_اسِرَةٞ'],
            ['ayah_number' => 13, 'text' => 'ف_إِنَّمَا هِيَ زَجۡرَةٞ وَٰحِدَةٞ'],
            ['ayah_number' => 14, 'text' => 'ف_إِذَا هُم بِٱلسَّاهِرَةِ'],
            ['ayah_number' => 15, 'text' => 'هَلۡ أَتَىٰكَ حَدِيثُ مُوسَىٰٓ'],
            ['ayah_number' => 16, 'text' => 'إِذۡ نَادَىٰهُ رَبُّهُۥ بِٱلۡوَادِ ٱلۡمُقَدَّسِ طُوًى'],
            ['ayah_number' => 17, 'text' => 'ٱذۡهَبۡ إِلَىٰ فِرۡعَوۡنَ إِنَّهُۥ طَغَىٰ'],
            ['ayah_number' => 18, 'text' => 'ف_قُلۡ هَل لَّكَ إِلَىٰٓ أَن ت_زَكَّىٰ'],
            ['ayah_number' => 19, 'text' => 'وَأَهۡدِيَكَ إِلَىٰ رَبِّكَ ف_تَخۡشَىٰ'],
            ['ayah_number' => 20, 'text' => 'ف_أَرَىٰهُ ٱلۡأٓيَةَ ٱلۡكُبۡرَىٰ'],
            ['ayah_number' => 21, 'text' => 'فَكَذَّبَ وَعَصَىٰ'],
            ['ayah_number' => 22, 'text' => 'ثُمَّ أَدۡبَرَ يَسۡعَىٰ'],
            ['ayah_number' => 23, 'text' => 'فَحَشَرَ فَنَادَىٰ'],
            ['ayah_number' => 24, 'text' => 'فَقَالَ أَنَا۠ رَبُّكُمُ ٱلۡأَعۡلَىٰ'],
            ['ayah_number' => 25, 'text' => 'ف_أَخَذَهُ ٱللَّهُ نَكَالَ ٱلۡأٓخِرَةِ وَٱلۡأُولَىٰٓ'],
            ['ayah_number' => 26, 'text' => 'إِنَّ فِي ذ_ٰلِكَ لَعِبۡرَةٗ لِّمَن ي_خۡشَىٰٓ'],
            ['ayah_number' => 27, 'text' => 'ءَأَنتُمۡ أَشَدُّ خَلۡقًا أَمِ ٱلسَّمَآءُۚ بَنَىٰهَا'],
            ['ayah_number' => 28, 'text' => 'رَفَعَ سَمۡكَهَا فَسَوَّىٰهَا'],
            ['ayah_number' => 29, 'text' => 'وَأَغۡطَشَ لَيۡلَهَا وَأَخۡرَجَ ضُحَىٰهَا'],
            ['ayah_number' => 30, 'text' => 'وَٱلۡأَرۡضَ بَعۡدَ ذ_ٰلِكَ دَحَىٰهَآ'],
            ['ayah_number' => 31, 'text' => 'أَخۡرَجَ مِنۡهَا مَآءَهَا وَمَرۡعَىٰهَا'],
            ['ayah_number' => 32, 'text' => 'وَٱلۡجِبَالَ أَرۡسَىٰهَا'],
            ['ayah_number' => 33, 'text' => 'مَتَٰعٗا لَّكُمۡ وَلِأَنۡع_ٰمِكُمۡ'],
            ['ayah_number' => 34, 'text' => 'ف_إِذَا جَآءَتِ ٱلطَّآمَّةُ ٱلۡكُبۡرَىٰ'],
            ['ayah_number' => 35, 'text' => 'يَوۡمَ ي_تَذَكَّرُ ٱلۡإِنس_ٰنُ مَا سَعَىٰ'],
            ['ayah_number' => 36, 'text' => 'وَبُرِّزَتِ ٱلۡجَحِيمُ لِمَن يَرَىٰ'],
            ['ayah_number' => 37, 'text' => 'ف_أَمَّا مَن طَغَىٰ'],
            ['ayah_number' => 38, 'text' => 'وَء_اثَرَ ٱلۡحَيَوٰةَ ٱلۡدُّنۡيَا'],
            ['ayah_number' => 39, 'text' => 'ف_إِنَّ ٱلۡجَحِيمَ هِيَ ٱلۡمَأۡوَىٰ'],
            ['ayah_number' => 40, 'text' => 'وَأَمَّا مَنۡ خ_افَ مَقَامَ رَبِّهِۦ وَنَهَى ٱلنَّفۡسَ عَنِ ٱلۡهَوَىٰ'],
            ['ayah_number' => 41, 'text' => 'ف_إِنَّ ٱلۡجَنَّةَ هِيَ ٱلۡمَأۡوَىٰ'],
            ['ayah_number' => 42, 'text' => 'يَسۡـَٔلُونَكَ عَنِ ٱلسَّاعَةِ أَيَّانَ مُرۡسَىٰهَا'],
            ['ayah_number' => 43, 'text' => 'فِيمَ أَنتَ مِن ذِكۡرَىٰهَآ'],
            ['ayah_number' => 44, 'text' => 'إِلَىٰ رَبِّكَ مُنتَهَىٰهَآ'],
            ['ayah_number' => 45, 'text' => 'إِنَّمَآ أَنتَ مُنذِرُ مَن ي_خۡشَىٰهَا'],
            ['ayah_number' => 46, 'text' => 'كَأَنَّهُمۡ يَوۡمَ يَرَوۡنَهَا لَمۡ يَلۡبَثُوٓاْ إِلَّا عَشِيَّةً أَوۡ ضُحَىٰهَا'],
        ];

        $globalAyahNumber = 1;
        $suraId = 79;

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