<?php

namespace App\Exports;

use App\Models\Macar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;

class MdlidExport implements FromQuery, WithHeadings
{
    use Exportable;
    protected $depto;
    protected $gestion;
    protected $solodepto;
    protected $orden;
    protected $opc;

    public function __construct(array $datos)
    {

        $this->depto = $datos['depto'];
        $this->gestion = $datos['gestion'];
        $this->cdep = $datos['cdep'];
        $this->orden = $datos['orden'];
        $this->opc = $datos['opc'];
       // echo("<script>alert('datos de consulta : ".$this->sexo."/".$this->clasf."');</script>");

    }
    public function query()
    {

            $depto = $this->depto;
            $gestion = $this->gestion;
            $cdep = $this->cdep;
            $orden =  $this->orden;
            $opc = $this->opc;

            if($orden=="deptos" && $depto > 0){
                $miegen = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                ->join('madeps','macars.maCarCdep','madeps.maDepCdep')
                ->join('mdmies','mdlids.mdLidCmie','mdmies.mdMieCmie')
                ->where('mdlids.mdLidGst',$gestion)
                ->where('mdlids.mdLidBaja',0)
                ->where('macars.maCarCdep',$depto)
                ->orderBy('madeps.maDepNdep','asc')
                ->orderBy('mdmies.mdMieNmie','asc')
                ->select( 'mdLidClid', 'mdLidCmie','mdmies.mdMieNmie as lider','madeps.maDepNdep as depto',
                'macars.maCarNom as cargo','mdLidGst','mdLidCurGrp','mdLidNotas');
            }else{
                $miegen = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                ->join('madeps','macars.maCarCdep','madeps.maDepCdep')
                ->join('mdmies','mdlids.mdLidCmie','mdmies.mdMieCmie')
                ->where('mdlids.mdLidGst',$gestion)
                ->where('mdlids.mdLidBaja',0)

                ->orderBy('madeps.maDepNdep','asc')
                ->orderBy('mdmies.mdMieNmie','asc')
                ->select( 'mdLidClid', 'mdLidCmie','mdmies.mdMieNmie as lider','madeps.maDepNdep as depto',
                'macars.maCarNom as cargo','mdLidGst','mdLidCurGrp','mdLidNotas');
            }
//  ->whereIn('macars.maCarAct', [$opc])
            if($orden=="lideres"){
                $miegen = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                ->join('madeps','macars.maCarCdep','madeps.maDepCdep')
                ->join('mdmies','mdlids.mdLidCmie','mdmies.mdMieCmie')
                ->where('mdlids.mdLidGst',$gestion)
                ->where('mdlids.mdLidBaja',0)

                ->orderBy('mdmies.mdMieNmie','asc')
                ->select( 'mdLidClid', 'mdLidCmie','mdMieNmie','maDepNdep','maCarNom','mdLidGst',
                 'mdLidCurGrp','mdLidNotas');
            }
//   ->whereIn('macars.maCarAct', [$opc])
            return $miegen;

    }
    public function headings(): array
    {
        return [
            'CODIGO LIDERES',
            'CODIGO MIEMBRO',
            'LIDER',
            'DEPARTAMENTO',
            'CARGO',
            'GESTION',
            'GRUPO/CURSO',
            'NOTAS'
        ];
    }
}
