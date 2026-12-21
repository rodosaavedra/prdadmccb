<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marigle extends Model
{
    protected $primaryKey = 'maRIgleCod';
    use HasFactory;
    protected $fillable = [
        'maRIgleCod',
        'maRIgleNomb',
        'maRIgleDir',
        'maRIgleCiu',
        'maRIgleProv',
        'maRIglePais',
        'maRIgleTelf',
        'maRIgleReGov',
        'maRIgleCodPos',
        'maRIgleFax',
        'maRIgleEmail',
        'maRIgleWeb',
        'maRIgleInfoAdi',
        'maRIgleRegIgle',
        'maRIgleNombCorto'
];

public $timestamps = false;
}
