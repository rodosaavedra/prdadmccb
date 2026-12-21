<?php

namespace App\Exports;

use App\Models\Mdmiedep;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
//use PhpParser\Node\Expr\Cast\Array_;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
class MdmiedepExport implements FromQuery, WithHeadings
{
    use Exportable;
    protected $clasf;
    public function __construct(array $datos)
    {

        $this->clasf = $datos['id'];
       // echo("<script>alert('datos de consulta : ".$this->sexo."/".$this->clasf."');</script>");

    }
    public function query()
    {
        $id =  $this->clasf;

        $miegen = Mdmiedep::where('mdMieDepBaja', 0)
        ->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
        ->where('mdMieDepCdep',"=",$id)
        ->select(
            'mdMieCmie',
            'mdMieNmie',
            'mdMieCI',
            'mdMieDir',
            'mdMieTelf',
            'mdMieEciv',
            'mdMieFnac',
            'mdMieLnac',
            'mdMieFConv',
            'mdMieLConv',
            'mdMieFBau',
            'mdMieLBau',
            'mdMieClas'
        );
        return $miegen;
    }

    public function headings(): array
    {
        return [
            'CODIGO',
            'NOMBRE',
            'CEDULA IDENT.',
            'DIRECCION',
            'TELEFONO',
            'ESTADO CIVIL',
            'FECHA NACIMIENTO',
            'LUGAR NACIMEINTO',
            'FECHA CONVERCION',
            'LUGAR CONVERCION',
            'FECHA BAUTIZMO',
            'LUGAR BAUTIZMO',
            'CLASIFICACION'
        ];
    }
}
