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

    /**
     * Ayahs belonging to this juz.
     *
     * The ayahs table has no juz_id column: a juz is defined by the range of
     * ayah ids it spans, so the relation is keyed on the ayah id and bounded by
     * this juz's start and end ayah.
     */
    public function ayahs()
    {
        return $this->hasMany(Ayah::class, 'id')
            ->whereBetween('id', [$this->start_ayah_id, $this->end_ayah_id]);
    }
}
