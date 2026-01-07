<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Seeder;
use App\Models\Sura;
use App\Models\Ayah;

class AlFatihaSeeder extends Seeder
{
    public function run()
    {
        // Create Surah Al-Fatiha in Arabic
        $sura = Sura::firstOrCreate(['name' => 'الفاتحة']); // Surah name in Arabic

        // Define the Ayahs for Surah Al-Fatiha
        $ayahs = [
            ['ayah_number' => 1, 'global_ayah_number' => 1, 'text' => 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ'],
            ['ayah_number' => 2, 'global_ayah_number' => 2, 'text' => 'الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ'],
            ['ayah_number' => 3, 'global_ayah_number' => 3, 'text' => 'الرَّحْمَنِ الرَّحِيمِ'],
            ['ayah_number' => 4, 'global_ayah_number' => 4, 'text' => 'مَالِكِ يَوْمِ الدِّينِ'],
            ['ayah_number' => 5, 'global_ayah_number' => 5, 'text' => 'إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ'],
            ['ayah_number' => 6, 'global_ayah_number' => 6, 'text' => 'اهْدِنَا الصِّرَاطَ الْمُسْتَقِيمَ'],
            ['ayah_number' => 7, 'global_ayah_number' => 7, 'text' => 'صِرَاطَ الَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ الْمَغْضُوبِ عَلَيْهِمْ وَلاَ الضَّالِّينَ'],
        ];

        // Insert each Ayah into the 'ayahs' table
        foreach ($ayahs as $ayah) {
            Ayah::create([
                'sura_id' => 1,
                'ayah_number' => $ayah['ayah_number'],
                'global_ayah_number' => $ayah['global_ayah_number'],
                'text' => $ayah['text'],
            ]);
        }
    }
}
