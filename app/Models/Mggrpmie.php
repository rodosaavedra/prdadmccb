<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mggrpmie extends Model
{
    use HasFactory;
    protected $fillable = [
        'mgGrpMieCgrp',
        'mgGrpMieCmie',
        'mgGrpMieCargo',
        'mgGrpMieNmie',
        'mgGrpMieDir',
        'mgGrpMieTelf',
        'mgGrpMieFconv',
        'mgGrpMieFnac',
        'mgGrpMieBauAgua',
        'mgGrpMieBauES',
        'mgGrpMieEciv',
        'mgGrpMieClas',
        'mgGrpMieNotas',
        'mgGrpMieBaja'
];
public $timestamps = false;
}
