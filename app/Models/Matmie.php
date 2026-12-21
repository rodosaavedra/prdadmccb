<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matmie extends Model
{
    use HasFactory;
    protected $fillable = [
        'maTMieCodTM',
        'maTMieNomTM'
    ];
    protected $primaryKey = 'maTMieCodTM';
    public $timestamps = false;
}
