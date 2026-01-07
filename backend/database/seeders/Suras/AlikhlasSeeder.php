<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlikhlasSeeder extends Seeder
{
    public function run(): void
    {
        $ayahs = [
            [
                'ayah_number' => 1,
                "text" => "قُل هُوَ اللَّهُ أَحَدٌ"
            ],
            [
                'ayah_number' => 2,
                "text" => "اللَّهُ الصَّمَدُ"
            ],
            [
                'ayah_number' => 3,
                "text" => "لَم يَلِد وَلَم يولَد"
            ],
            [
                'ayah_number' => 4,
                "text" => "وَلَم يَكُن لَهُ كُفُوًا أَحَدٌ"
            ]
        ];

        $globalAyahNumber = 8;
        $suraId = 112;

        foreach ($ayahs as $ayah) {
            DB::table('ayahs')->insert([
                'sura_id' => $suraId,
                'ayah_number' => $ayah['ayah_number'], // Corrected to use 'id' as 'ayah_number'
                'global_ayah_number' => $globalAyahNumber++,
                'text' => $ayah['text'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}