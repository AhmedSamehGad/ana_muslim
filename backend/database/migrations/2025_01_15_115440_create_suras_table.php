<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSurasTable extends Migration
{
    public function up()
    {
        Schema::create('suras', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('place');
            $table->integer('order')->unique(); // Order of the Surah
            $table->integer('total_ayahs');    // Total number of Ayahs in the Surah
            
        });
    }

    public function down()
    {
        Schema::dropIfExists('suras');
    }
}
