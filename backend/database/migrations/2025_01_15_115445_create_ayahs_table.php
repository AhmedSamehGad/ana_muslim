<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAyahsTable extends Migration
{
    public function up()
    {
        Schema::create('ayahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sura_id')->constrained('suras')->onDelete('cascade'); // Foreign key to Suras table
            $table->integer('ayah_number');    // Number of the Ayah in the Surah
            $table->integer('global_ayah_number'); // Global number of the Ayah in the Quran');
            $table->text('text');             // Ayah text
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ayahs');
    }
}
