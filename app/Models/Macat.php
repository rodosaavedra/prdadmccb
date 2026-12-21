<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Macat extends Model
{
    use HasFactory;
    protected $fillable = [
        'maCatCcat',
        'maCatClas',
        'maCatNcat',
        'maCatEdad',
        'maCatCant',
        'maCatTmie',
        'maCatSexo',
        'maCatActi'
];
protected $primaryKey = 'maCatCcat';
    public $timestamps = false;
}
