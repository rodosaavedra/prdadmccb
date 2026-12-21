<?php

namespace App\Exports;

use App\Models\Mdmie;
use App\Models\Mdfam;
//use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
//use PhpParser\Node\Expr\Cast\Array_;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;

class FamExport implements FromQuery, WithHeadings
{
    use Exportable;

    protected $tipo_mie;
    protected $familia;
    protected $grupo;

    public function __construct(array $datos)
    {

        $this->tipo_mie = $datos['tipo_mie'];
        $this->familia = $datos['fam'];
        $this->grupo = $datos['grupo'];
    }
    public function query()
    {

        $tipo_mie = $this->tipo_mie;
        $familia = $this->familia;
        $grupo = $this->grupo;

        if ($familia == "familia") {

            $familias = Mdfam::join('mdmies', 'mdfams.mdFamCfam', '=', 'mdmies.mdMieCfam')
                ->where('mdmies.mdMieBaja', 0)
                ->orderBy('mdfams.mdFamCfam')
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
                    'mdMieClas',
                    'mdMieParen',
                    'mdMieCfam',
                    'mdFamDfam'
                );
        } elseif ($tipo_mie > 0 && $grupo == "todos" && $familia == "general") {
            $familias = Mdmie::where('mdmies.mdMieBaja', 0)
                ->join('mdfams', 'mdmies.mdMieCfam', '=', 'mdfams.mdFamCfam')
                ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
                ->where('macats.maCatTmie', $tipo_mie)
                ->orderBy('mdmies.mdMieNmie')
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
                    'mdMieClas',
                    'mdMieParen',
                    'mdMieCfam',
                    'mdFamDfam'
                );
        } elseif ($tipo_mie > 0  && $grupo == "congrupo") {
            $familias = Mdmie::where('mdMieBaja', 0)
                ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
                ->join('mggrpmies', 'mdmies.mdMieCmie', '=', 'mggrpmies.mgGrpMieCmie')
                ->join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mggrpid')
                ->where('macats.maCatTmie', $tipo_mie)
                ->whereExists(function ($query) {
                    $query->select('mggrpmies.mgGrpMieCmie')->from('mggrpmies')
                        ->whereRaw('mggrpmies.mgGrpMieCmie = mdmies.mdMieCmie');
                })
                ->orderBy('mdmies.mdMieNmie')
                ->select(
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'mdmies.mdMieCI',
                    'mdmies.mdMieDir',
                    'mdmies.mdMieTelf',
                    'mdmies.mdMieEciv',
                    'mdmies.mdMieFnac',
                    'mdmies.mdMieLnac',
                    'mdmies.mdMieFConv',
                    'mdmies.mdMieLConv',
                    'mdmies.mdMieFBau',
                    'mdmies.mdMieLBau',
                    'mdmies.mdMieClas',
                    'mdmies.mdMieParen',
                    'macats.maCatClas',
                    'macats.maCatNcat',
                    'macats.maCatTmie',
                    'mggrps.mgGrpNomb',
                    'mggrps.mgGrpDiasReu',
                    'mggrpmies.mgGrpMieCargo'
                );
        } elseif ($tipo_mie > 0  && $grupo == "singrupo") {
            $familias = Mdmie::where('mdMieBaja', 0)
                ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
                ->where('macats.maCatTmie', $tipo_mie)
                ->whereNotExists(function ($query) {
                    $query->select('mggrpmies.mgGrpMieCmie')->from('mggrpmies')
                        ->whereRaw('mggrpmies.mgGrpMieCmie = mdmies.mdMieCmie');
                })
                ->orderBy('mdmies.mdMieNmie')
                ->select(
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'mdmies.mdMieCI',
                    'mdmies.mdMieDir',
                    'mdmies.mdMieTelf',
                    'mdmies.mdMieEciv',
                    'mdmies.mdMieFnac',
                    'mdmies.mdMieLnac',
                    'mdmies.mdMieFConv',
                    'mdmies.mdMieLConv',
                    'mdmies.mdMieFBau',
                    'mdmies.mdMieLBau',
                    'mdmies.mdMieClas',
                    'mdmies.mdMieParen',
                    'macats.maCatClas',
                    'macats.maCatNcat',
                    'macats.maCatTmie'
                );
        } elseif ($tipo_mie == 0  && $grupo == "congrupo" && $familia == "general") {
            $familias = Mdmie::where('mdMieBaja', 0)
                ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
                ->join('mggrpmies', 'mdmies.mdMieCmie', '=', 'mggrpmies.mgGrpMieCmie')
                ->join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mggrpid')
                ->whereExists(function ($query) {
                    $query->select('mggrpmies.mgGrpMieCmie')->from('mggrpmies')
                        ->whereRaw('mggrpmies.mgGrpMieCmie = mdmies.mdMieCmie');
                })
                ->orderBy('mdmies.mdMieNmie')
                ->select(
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'mdmies.mdMieCI',
                    'mdmies.mdMieDir',
                    'mdmies.mdMieTelf',
                    'mdmies.mdMieEciv',
                    'mdmies.mdMieFnac',
                    'mdmies.mdMieLnac',
                    'mdmies.mdMieFConv',
                    'mdmies.mdMieLConv',
                    'mdmies.mdMieFBau',
                    'mdmies.mdMieLBau',
                    'mdmies.mdMieClas',
                    'mdmies.mdMieParen',
                    'macats.maCatClas',
                    'macats.maCatNcat',
                    'macats.maCatTmie',
                    'mggrps.mgGrpNomb',
                    'mggrps.mgGrpDiasReu',
                    'mggrpmies.mgGrpMieCargo'
                );
        } elseif ($tipo_mie == 0  && $grupo == "singrupo" && $familia == "general") {
            $familias = Mdmie::where('mdMieBaja', 0)
                ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
                ->whereNotExists(function ($query) {
                    $query->select('mggrpmies.mgGrpMieCmie')->from('mggrpmies')
                        ->whereRaw('mggrpmies.mgGrpMieCmie = mdmies.mdMieCmie');
                })
                ->orderBy('mdmies.mdMieNmie')
                ->select(
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'mdmies.mdMieCI',
                    'mdmies.mdMieDir',
                    'mdmies.mdMieTelf',
                    'mdmies.mdMieEciv',
                    'mdmies.mdMieFnac',
                    'mdmies.mdMieLnac',
                    'mdmies.mdMieFConv',
                    'mdmies.mdMieLConv',
                    'mdmies.mdMieFBau',
                    'mdmies.mdMieLBau',
                    'mdmies.mdMieClas',
                    'mdmies.mdMieParen',
                    'macats.maCatClas',
                    'macats.maCatNcat',
                    'macats.maCatTmie'
                );
        }

        return $familias;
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
            'LUGAR NACIMIENTO',
            'FECHA CONVERCION',
            'LUGAR CONVERCION',
            'FECHA BAUTIZMO',
            'LUGAR BAUTIZMO',
            'CLASIFICACION',
            'PARENTEZCO',
            'COD FAMILIA',
            'FAMILIAS'
        ];
    }
}
