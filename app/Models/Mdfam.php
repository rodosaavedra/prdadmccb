<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mdfam extends Model
{
    use HasFactory;
    protected $fillable = [
        'mdFamCfam',
        'mdFamDfam',
        'mdFamNInt',
        'mdFamPadre',
        'mdFamMadre',
        'mdFamDir',
        'mdFamTelf',
        'mdFamNotas'
];
protected $primaryKey = 'mdFamCfam';
public $timestamps = false;
}
