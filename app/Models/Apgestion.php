<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apgestion extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'estado',
        'estadolideres',
        'estadocursos',
        'estadotesoreria'
];
protected $primaryKey = 'id';
    public $timestamps = false;
}
