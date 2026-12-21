<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Macar extends Model
{
    use HasFactory;
    protected $fillable = [
        'maCarCcar',
        'maCarCdep',
        'maCarNom',
        'maCarDesc',
        'maCarAct',
        'maCarBaja'
];
protected $primaryKey = 'maCarCcar';
   public $timestamps = false;
}
