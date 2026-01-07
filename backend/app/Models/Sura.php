<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sura extends Model
{
    use HasFactory;

    protected $fillable = [
        'sura_name',
        'place',
        'number_of_ayahs',
        'revelation_place'
    ];

    public function ayahs()
    {
        return $this->hasMany(Ayah::class, 'sura_id');
    }

    public function juz()
    {
        return $this->belongsTo(Juz::class, 'juz_id');
    }
}
