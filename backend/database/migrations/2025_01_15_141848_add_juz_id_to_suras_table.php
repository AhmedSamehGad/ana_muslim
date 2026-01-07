<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJuzIdToSurasTable extends Migration
{
    public function up()
    {
        Schema::table('suras', function (Blueprint $table) {
            $table->foreignId('juz_id')->nullable()->constrained('juz')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('suras', function (Blueprint $table) {
            $table->dropForeign(['juz_id']);
            $table->dropColumn('juz_id');
        });
    }
}
