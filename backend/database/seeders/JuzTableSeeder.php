<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JuzTableSeeder extends Seeder
{
    public function run()
    {
        // Define the starting and ending Ayah IDs for each Juz
        $juzData = [
            ['juz_number' => 1,  'start_ayah_id' => 1,   'end_ayah_id' => 141],
            ['juz_number' => 2,  'start_ayah_id' => 142, 'end_ayah_id' => 252],
            ['juz_number' => 3,  'start_ayah_id' => 253, 'end_ayah_id' => 385],
            ['juz_number' => 4,  'start_ayah_id' => 386, 'end_ayah_id' => 515],
            ['juz_number' => 5,  'start_ayah_id' => 516, 'end_ayah_id' => 636],
            ['juz_number' => 6,  'start_ayah_id' => 637, 'end_ayah_id' => 759],
            ['juz_number' => 7,  'start_ayah_id' => 760, 'end_ayah_id' => 935],
            ['juz_number' => 8,  'start_ayah_id' => 936, 'end_ayah_id' => 1106],
            ['juz_number' => 9,  'start_ayah_id' => 1107, 'end_ayah_id' => 1278],
            ['juz_number' => 10, 'start_ayah_id' => 1279, 'end_ayah_id' => 1448],
            ['juz_number' => 11, 'start_ayah_id' => 1449, 'end_ayah_id' => 1609],
            ['juz_number' => 12, 'start_ayah_id' => 1610, 'end_ayah_id' => 1774],
            ['juz_number' => 13, 'start_ayah_id' => 1775, 'end_ayah_id' => 1935],
            ['juz_number' => 14, 'start_ayah_id' => 1936, 'end_ayah_id' => 2101],
            ['juz_number' => 15, 'start_ayah_id' => 2102, 'end_ayah_id' => 2272],
            ['juz_number' => 16, 'start_ayah_id' => 2273, 'end_ayah_id' => 2482],
            ['juz_number' => 17, 'start_ayah_id' => 2483, 'end_ayah_id' => 2674],
            ['juz_number' => 18, 'start_ayah_id' => 2675, 'end_ayah_id' => 2875],
            ['juz_number' => 19, 'start_ayah_id' => 2876, 'end_ayah_id' => 3054],
            ['juz_number' => 20, 'start_ayah_id' => 3055, 'end_ayah_id' => 3241],
            ['juz_number' => 21, 'start_ayah_id' => 3242, 'end_ayah_id' => 3440],
            ['juz_number' => 22, 'start_ayah_id' => 3441, 'end_ayah_id' => 3632],
            ['juz_number' => 23, 'start_ayah_id' => 3633, 'end_ayah_id' => 3834],
            ['juz_number' => 24, 'start_ayah_id' => 3835, 'end_ayah_id' => 4046],
            ['juz_number' => 25, 'start_ayah_id' => 4047, 'end_ayah_id' => 4245],
            ['juz_number' => 26, 'start_ayah_id' => 4246, 'end_ayah_id' => 4448],
            ['juz_number' => 27, 'start_ayah_id' => 4449, 'end_ayah_id' => 4674],
            ['juz_number' => 28, 'start_ayah_id' => 4675, 'end_ayah_id' => 4885],
            ['juz_number' => 29, 'start_ayah_id' => 4886, 'end_ayah_id' => 5094],
            ['juz_number' => 30, 'start_ayah_id' => 5095, 'end_ayah_id' => 6236],
        ];

        // Insert data into the juz table
        foreach ($juzData as $juz) {
            DB::table('juz')->insert([
                'juz_number' => $juz['juz_number'],
                'start_ayah_id' => $juz['start_ayah_id'],
                'end_ayah_id' => $juz['end_ayah_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
