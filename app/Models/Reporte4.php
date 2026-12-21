<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte4 extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'clasif',
        'estado',
        'cant'
    ];
    public $timestamps = false;
}
