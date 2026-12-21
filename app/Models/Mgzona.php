<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mgzona extends Model
{
    use HasFactory;
    protected $fillable = [
        'mgZonaId',
        'mgZonaIdSec',
        'mgZonaNomb',
        'mgZonaCmie'
];
protected $primaryKey = 'mgZonaId';
    public $timestamps = false;
}
