<?php

namespace App\Exports;

use App\Models\Mggrpmie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
//use PhpParser\Node\Expr\Cast\Array_;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
class MggrpmieExport implements FromQuery, WithHeadings
{
    use Exportable;
    protected $clasf;
    public function __construct(array $datos)
    {


        $this->clasf = $datos['id'];
       // echo("<script>alert('datos de consulta : ".$this->sexo."/".$this->clasf."');</script>");

    }
    public function query()
    {$mggrpid=$this->clasf;
        $miegen = Mggrpmie::where('mgGrpMieBaja', 0)
        ->where('mgGrpMieCgrp',"=",$mggrpid)
        ->orderBy('mgGrpMieNmie')
        ->select(
            'mgGrpMieCmie',
            'mgGrpMieNmie',
            'mgGrpMieCargo',
            'mgGrpMieDir',
            'mgGrpMieTelf',
            'mgGrpMieEciv',
            'mgGrpMieFnac',
            'mgGrpMieFConv',
            'mgGrpMieClas'
        );
        return $miegen;
    }

    public function headings(): array
    {
        return [
            'CODIGO',
            'NOMBRE',
            'CARGO',
            'DIRECCION',
            'TELEFONO',
            'ESTADO CIVIL',
            'FECHA NACIMIENTO',
            'FECHA CONVERCION',
            'CLASIFICACION'
        ];
    }
}
