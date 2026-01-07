<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateGlobalAyahNumberSeeder extends Seeder
{
    public function run()
    {
        DB::table('ayahs')
            ->orderBy('id') // Necessary for chunking
            ->chunk(100, function ($ayahs) {
                foreach ($ayahs as $ayah) {
                    DB::table('ayahs')
                        ->where('id', $ayah->id)
                        ->update(['global_ayah_number' => $ayah->id]);
                }
            });
    }
}
