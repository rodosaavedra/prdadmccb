<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Madep extends Model
{
    use HasFactory;
    protected $fillable = [
        'maDepCdep',
        'maDepNdep',
        'maDepFini',
        'maDepCant',
        'maDepObs',
        'maDepTdep',
        'maDepLun',
        'maDepMar',
        'maDepMie',
        'maDepJue',
        'maDepVie',
        'maDepSab',
        'maDepDom',
        'maDepDiar',
        'maDepedu',
        'maDepbaja'

];
protected $primaryKey = 'maDepCdep';
    public $timestamps = false;
}
