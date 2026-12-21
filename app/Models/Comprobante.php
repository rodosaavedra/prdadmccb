<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comprobante extends Model
{
    use HasFactory;

    public function scopeNumeroComprobante($query, $numero) {
        if($numero) 
            return $query->where('NumeroComprobante', $numero);
    }

    public function scopeTipoComprobante($query, $tipo) {
        if($tipo>0) 
            return $query->where('TipoComprobante', $tipo);
    }

    public function scopeFecha($query, $fechaIni, $fechaFin) {
        if($fechaIni && $fechaFin) 
            return $query->whereBetween('Fecha', [date_format(date_create($fechaIni),"Y-m-d"), date_format(date_create($fechaFin),"Y-m-d")]);//date_format(date_create($FechaI),"Y-m-d")
        if(!empty($fechaIni) && empty($fechaFin))
            return $query->where('Fecha', date_format(date_create($fechaIni),"Y-m-d"));
    }
}
