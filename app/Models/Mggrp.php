<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mggrp extends Model
{
    use HasFactory;
    protected $fillable = [
        'mgGrpId',
        'mgGrpIdZona',
        'mgGrpNomb',
        'mgGrpLider',
        'mgGrpAnf',
        'mgGrpDir',
        'mgGrpTelf',
        'mgGrpMetas',
        'mgGrpFeini',
        'mgGrpGrpMadre',
        'mgGrpDiasReu',
        'mgGrpHrasReu',
        'mgGrpFreReu',
        'mgGrpTiGrp',
        'mgGrpStatus',
        'mgGrpMieMay',
        'mgGrpMieJov',
        'mgGrpMieAdo',
        'mgGrpMieNi',
        'mgGrpMieTotal'
];
//Para indicar que la tabla del modelo no usará los campos created_at y updated_at
public $timestamps = false;
//Indicar que la clave de la tabla no es id sino id_role
protected $primary_key = 'mgGrpId';
}
