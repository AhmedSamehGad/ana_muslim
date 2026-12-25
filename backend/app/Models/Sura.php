<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sura extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'place',
        'order',
        'total_ayahs',
        'juz_id',
    ];

    /**
     * The place of revelation is stored in the `place` column as Mecca or
     * Medina. revelation_type is derived from it rather than stored twice.
     */
    public function getRevelationTypeAttribute()
    {
        $place = strtolower(trim((string) $this->place));

        if (in_array($place, ['mecca', 'meccan', 'makkah', 'makki'], true)) {
            return 'Meccan';
        }

        if (in_array($place, ['medina', 'medinan', 'madinah', 'madani'], true)) {
            return 'Medinan';
        }

        return $this->place ?: null;
    }

    public function ayahs()
    {
        return $this->hasMany(Ayah::class, 'sura_id');
    }

    public function juz()
    {
        return $this->belongsTo(Juz::class, 'juz_id');
    }
}
