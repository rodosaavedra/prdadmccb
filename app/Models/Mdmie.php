<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mdmie extends Model
{
    protected $primaryKey = 'mdMieCmie';
    public $timestamps = false;
    use HasFactory;
    protected $fillable = [
            'mdMieCmie',
            'mdMieCPer',
            'mdMieNmie',
            'mdMieEciv',
            'mdMieDir',
            'mdMieTelf',
            'mdMieCI',
            'mdMieSexo',
            'mdMieFnac',
            'mdMieLnac',
            'mdMieFConv',
            'mdMieLConv',
            'mdMieFBau',
            'mdMieLBau',
            'mdMieHabLen',
            'mdMieBauES',
            'mdMieClas',
            'mdMieObs',
            'mdMieBaja',
            'mdMieEmail',
            'mdMieParen',
            'mdMieCfam'
    ];
    public function familia()
    {
        return $this->belongsTo(Mdfam::class);
    }
}
