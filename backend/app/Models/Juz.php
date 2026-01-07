<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Juz extends Model
{
    use HasFactory;

    protected $table = 'juz';

    protected $fillable = [
        'juz_number',
        'start_ayah_id',
        'end_ayah_id',
    ];

    public function suras()
    {
        return $this->hasMany(Sura::class, 'juz_id');
    }

    // Updated ayahs() relationship method
    public function ayahs()
    {
        return $this->hasMany(Ayah::class, 'id'); // Ensure the correct foreign key
    }
    
}
