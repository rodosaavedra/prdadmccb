<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mdmiedep extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'mdMieDepCdep',
        'mdMieDepCmie',
        'mdMieDepTmie',
        'mdMieDepNotas',
        'mdMieDepBaja',
        'mdMieDepCreated',
        'mdMieDepUpdated'
];

}
