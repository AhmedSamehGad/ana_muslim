<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hadith extends Model
{
    use HasFactory;

    protected $fillable = [
        'collection_id',
        'hadith',
        'description',
        'reference',
        'narrator'
    ];

    // Optional: Define the table if it's different
    // protected $table = 'hadiths';
}