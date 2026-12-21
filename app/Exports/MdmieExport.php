<?php

namespace App\Exports;

use App\Models\Mdmie;

// use Illuminate\Contracts\View\View;
// use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
//use PhpParser\Node\Expr\Cast\Array_;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
class MdmieExport implements FromQuery, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    use Exportable;
    protected $nBaja;
    protected $tipo_mie;
    protected $sexo;
    protected $clasf;
    public function __construct(array $datos)
    {

        $this->dbaja = $datos['nBaja'];
        $this->tipo_mie = $datos['tipo_mie'];
        $this->sexo = $datos['sexo'];
        $this->clasf = $datos['clasf'];
       // echo("<script>alert('datos de consulta : ".$this->sexo."/".$this->clasf."');</script>");

    }
    public function query()
    {
        $nBaja = $this->dbaja;
        $tipo_mie =  $this->tipo_mie;
        $sexo = $this->sexo;
        $clasf = $this->clasf;
      /****CLASIFICA POR MAY JOV ADO NIÑOS SEXO Y PASIVO ACTIVO* */
      if ($clasf !="TODOS" && $tipo_mie > 0 && $sexo != "TODOS" && $nBaja == 'activo') {
        $miegen = Mdmie::where('mdMieBaja', 0)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->where('macats.maCatTmie', $tipo_mie)
            ->where('macats.maCatSexo', $sexo)
            ->where('mdmies.mdMieClas', $clasf)
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }
    /******CALSIFICA POR MAY JOV ADO NIÑOS Y SEXO */
    else if ($tipo_mie > 0 && $sexo != "TODOS" && $clasf =="TODOS" && $nBaja == 'activo') {
        $miegen = Mdmie::where('mdMieBaja', 0)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->where('macats.maCatTmie', $tipo_mie)
            ->where('macats.maCatSexo', $sexo)
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }
    /******CLASIFICA POR MAY JOV ADO NIÑOS */
    else if ($clasf =="TODOS" && $tipo_mie > 0 && $sexo == "TODOS" && $nBaja == 'activo') {
        $miegen = Mdmie::where('mdMieBaja', 0)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->where('macats.maCatTmie', $tipo_mie)
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }
    /****SIN CLASIFICACION TODOS ACTIVOS */
    else if ($tipo_mie == 0 && $sexo == "TODOS" && $clasf == "TODOS" && $nBaja == 'activo') {
        $miegen = Mdmie::where('mdMieBaja', 0)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }
    /****CLASIFICA POR SEXO */
    else if ($tipo_mie == 0  && $sexo != "TODOS" && $clasf == "TODOS" && $nBaja == 'activo') {
        $miegen = Mdmie::where('mdMieBaja', 0)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->where('macats.maCatSexo', $sexo)
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }
    /*********bajas de membresia***** */
    else if ($nBaja == 'baja' && $tipo_mie == 0 && $sexo == "TODOS" && $clasf == "TODOS") {
        $miegen = Mdmie::where('mdMieBaja', 1)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }
    /***muestra bajas por tipo miembros** */
    else if ($tipo_mie > 0 && $clasf == "TODOS" && $sexo == "TODOS" && $nBaja == 'baja') {
        $miegen = Mdmie::where('mdMieBaja', 1)
            ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->where('macats.maCatTmie', $tipo_mie)
            ->orderBy('mdmies.mdMieNmie')
            ->select(
                'mdMieCmie',
                'mdMieNmie',
                'mdMieCI',
                'mdMieDir',
                'mdMieTelf',
                'mdMieFnac',
                'mdMieLnac',
                'mdMieEciv',
                'mdMieFConv',
                'mdMieLConv',
                'mdMieFBau',
                'mdMieLBau',
                'mdMieClas'
            )
            ->get();
    }


       return $miegen;

        // return view('mdmie.enviogenxls', ['rlistas' => $miegen]);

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
