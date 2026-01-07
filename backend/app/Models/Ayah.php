<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\CssSelector\Node\FunctionNode;

class Ayah extends Model
{
    use HasFactory;

    protected $fillable = [
        'sura_id',
        'global_ayah_number',
        'juz_id',
        'ayah_number',
        'text',
    ];

    public function sura()
    {
        return $this->belongsTo(Sura::class, 'sura_id');
    }
}
