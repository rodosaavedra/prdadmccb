<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mdlid extends Model
{
    use HasFactory;
protected $fillable = [
    'mdLidClid',
    'mdLidCmie',
    'mdLidCcar',
    'mdLidGst',
    'mdLidCurGrp',
    'mdLidNotas',
    'mdLidBaja',
    'mdLidActi'
];
protected $primaryKey = 'mdLidClid';
public $timestamps = false;
}
