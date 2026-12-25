<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJuzTable extends Migration
{
    public function up()
    {
        Schema::create('juz', function (Blueprint $table) {
            $table->id();
            $table->foreignId('start_ayah_id')->constrained('ayahs')->onDelete('cascade'); // Foreign key to Ayahs table
            $table->foreignId('end_ayah_id')->constrained('ayahs')->onDelete('cascade');   // Foreign key to Ayahs table
            $table->integer('juz_number')->unique();  // Juz number
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('juz');
    }
}
