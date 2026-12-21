<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mdper extends Model
{
    use HasFactory;
    protected $fillable = [
        'mdPerCPer',
        'mdPerClasf',
        'mdPerNomb',
        'mdPerAPat',
        'mdPerAMat',
        'mdPerACas',
        'mdPerCI',
        'mdPerFnac',
        'mdPerLnac',
        'mdPerSexo'
];
protected $primaryKey = 'mdPerCPer';
    public $timestamps = false;
}
