<?php

namespace Database\Seeders\Suras;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlMasadSeeder extends Seeder
{
    public function run(): void
    {
        
        $ayahs = [
            [
                "ayah_number" => 1,
                "text" => "تَبَّت يَدا أَبى لَهَبٍ وَتَبَّ"
            ],
            [
                "ayah_number" => 2,
                "text" => "ما أَغنىٰ عَنهُ مالُهُ وَما كَسَبَ"
            ],
            [
                "ayah_number" => 3,
                "text" => "سَيَصلىٰ نارًا ذاتَ لَهَبٍ"
            ],
            [
                "ayah_number" => 4,
                "text" => "وَامرَأَتُهُ حَمّالَةَ الحَطَبِ"
            ],
            [
                "ayah_number" => 5,
                "text" => "فى جيدِها حَبلٌ مِن مَسَدٍ"
            ]
        ];

        $globalAyahNumber = 6126; 
        $suraId = 111;

        // Insert ayahs into the 'ayahs' table
        foreach ($ayahs as $ayah) {
            DB::table('ayahs')->insert([
                'sura_id' => $suraId,
                'ayah_number' => $ayah['ayah_number'], // Use 'id' as 'ayah_number'
                'global_ayah_number' => $globalAyahNumber++,
                'text' => $ayah['text'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}