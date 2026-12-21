<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mdpas extends Model
{
    use HasFactory;
    protected $fillable = [
        'mdPasCpas',
        'mdPasCmie',
        'mdPasReg',
        'mdPasCargo',
        'mdPasFeIniAc',
        'mdPasNotas'
];
protected $primaryKey = 'mdPasCpas';
    public $timestamps = false;
}


