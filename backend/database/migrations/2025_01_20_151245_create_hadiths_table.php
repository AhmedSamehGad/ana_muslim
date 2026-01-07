<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHadithsTable extends Migration
{
    public function up()
    {
        Schema::create('hadiths', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('collection_id')->constrained()->onDelete('cascade'); // Foreign key to collections
            
            // Fields that match your JSON exactly
            $table->longText('hadith'); // The hadith text (matches JSON key 'hadith')
            $table->longText('description'); // Detailed explanation/description
            
            // You can keep additional fields if needed, but they should be nullable
            $table->string('reference')->nullable(); // Reference (book, chapter, number)
            $table->string('narrator')->nullable(); // Narrator of the hadith
            $table->timestamps(); // created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('hadiths');
    }
}