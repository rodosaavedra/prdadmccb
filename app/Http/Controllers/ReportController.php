<?php

namespace App\Http\Controllers;

use PDF;
use Carbon\Carbon;
use Cron\MonthField;
use NumerosEnLetras;
use App\Models\Macar;
use App\Models\Macat;
use App\Models\Madep;
use App\Models\Mdfam;
use App\Models\Mdlid;
use App\Models\Mdmie;
use App\Models\Mggrp;
use App\Models\Matlid;
use App\Models\Matmie;
use App\Models\Moneda;
use App\Models\Liqdzmo;
use App\Models\Dliqdzmo;
use App\Models\Mdmiedep;
use App\Models\Mggrpmie;
use App\Models\Apgestion;
//use Barryvdh\DomPDF\Facade as PDF;
use App\Models\Comprobante;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use JeroenNoten\LaravelAdminLte\Components\Form\Select;

class ReportController extends Controller
{
    //
    public function getrptcumple()
    {
        return view('reports.rptcumple');
    }
    public function getrptlistagen()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'clasificacion' => Matmie::all(),
            'categorias' => Macat::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all()

        );
        return view('reports.rptlistagen', $data);
    }
    public function getrptlistaxfam()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'clasificacion' => Matmie::all(),
            'categorias' => Macat::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all()

        );
        return view('reports.rptlistaxfam', $data);
    }
    public function getrptlistalideres()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'deptos' => Madep::where('madeps.maDepBaja', 0)->get(),
            'cargos' => Macar::all(),
            'cargosgrupo' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all(),
            'lideres' => Mdlid::all(),
            'gestion' => Apgestion::all(), //where('apgestions.estado', 1)->get()
            'tipolid' => Matlid::all()
        );
        return view('reports.rptlistalideres', $data);
    }
    public function getrptlistamgf()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'grupos' => Mggrp::all(),
            'miegrp' => Mggrpmie::all(),
            'cargosgrupo' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all(),
            'lideres' => Mdlid::all(),
            'gestion' => Apgestion::all(), //where('apgestions.estado', 1)->get()
            'tipolid' => Matlid::all()
        );
        return view('reports.rptlistamgf', $data);
    }
    public function getrptlistamd()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'deptos' => Madep::where('madeps.maDepBaja', 0)->get(),
            'lideres' => Mdlid::all(),
        );
        return view('reports.rptlistamd', $data);
    }
    public function accionlistagen(Request $request)
    {
        //dd($request->input("tipo_mie"));
        //dd($request->input("clasif"));
        // dd($request->input("sexo"));

        if ($request->isMethod('post')) {
            $nBaja = $request->input("baja");
            $tipo_mie = $request->input("tipo_mie");
            $sexo = $request->input("sexo");
            $clasf = $request->input("clasif");
            /****CLASIFICA POR MAY JOV ADO NIÑOS SEXO Y PASIVO ACTIVO* */
            if ($clasf != "TODOS" && $tipo_mie > 0 && $sexo != "TODOS" && $nBaja == 'activo') {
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
            else if ($tipo_mie > 0 && $sexo != "TODOS" && $clasf == "TODOS" && $nBaja == 'activo') {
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
            else if ($clasf == "TODOS" && $tipo_mie > 0 && $sexo == "TODOS" && $nBaja == 'activo') {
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
            /*
            if ($tipo_mie > 0 && $clasf != null) {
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
            } */

            return response()->json($miegen);
        }
    }
    public function accionlistaxfam(Request $request)
    {
        //dd($request->input("familia"));
        //dd($request->input("grupo"));
        // dd($request->input("tipo_mie"));

        if ($request->isMethod('post')) {
            $grupo = $request->input("grupo");
            $tipo_mie = $request->input("tipo_mie");
            $familia = $request->input("familia");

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
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieParen',
                        'mdMieEciv',
                        'mdMieFConv',
                        'mdMieLConv',
                        'mdMieFBau',
                        'mdMieLBau',
                        'mdMieClas',
                        'mdMieCfam',
                        'mdFamDfam'
                    )
                    ->get();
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
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieEciv',
                        'mdMieFConv',
                        'mdMieLConv',
                        'mdMieFBau',
                        'mdMieLBau',
                        'mdMieClas',
                        'mdMieCfam',
                        'mdFamDfam'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'macats.maCatNcat',
                        'macats.maCatTmie',
                        'mggrps.mgGrpNomb',
                        'mggrps.mgGrpDiasReu',
                        'mggrpmies.mgGrpMieCargo'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'macats.maCatNcat',
                        'macats.maCatTmie'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'macats.maCatNcat',
                        'macats.maCatTmie',
                        'mggrps.mgGrpNomb',
                        'mggrps.mgGrpDiasReu',
                        'mggrpmies.mgGrpMieCargo'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'macats.maCatNcat',
                        'macats.maCatTmie'
                    )
                    ->get();
            }
            // else {
            //     $miegen = Mdmie::where('mdMieBaja', 0)
            //     ->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            //     ->orderBy('mdmies.mdMieNmie')
            //     ->select('mdMieCmie','mdMieNmie','mdMieCI','mdMieDir','mdMieTelf','mdMieFnac','mdMieLnac',
            //         'mdMieEciv','mdMieFConv','mdMieLConv','mdMieFBau','mdMieLBau','mdMieClas'
            //         )
            //     ->get();
            // }
            //  $pdf = PDF::loadView('reports.pdflistaxfam', compact('familias'));
            // return $pdf->stream('pdfcumple.pdf');
            return response()->json($familias);
        }
    }
    public function accionlistalideres(Request $request)
    {
        //dd($request->input("orden"));
        //dd($request->input("clasif"));
        // dd($request->input("sexo"));

        if ($request->isMethod('post')) {
            $depto = $request->input("depto");
            $gestion = $request->input("gestion");
            $solodepto = $request->input("solodepto");
            $orden = $request->input("orden");
            $opc = $request->input("opc");
            $estado = (isset($solodepto)) ? 1 : 0;
            if ($estado == 'on') {
                $cdep = $depto;
            } else {
                $cdep = 0;
            }

            //if($cdep=="deptos" && $depto > 0){
            if ($orden == "deptos" && $depto > 0) {
                $miegen = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                    ->join('madeps', 'macars.maCarCdep', 'madeps.maDepCdep')
                    ->join('mdmies', 'mdlids.mdLidCmie', 'mdmies.mdMieCmie')
                    ->where('mdlids.mdLidGst', $gestion)
                    ->where('mdlids.mdLidBaja', 0)
                    ->where('macars.maCarCdep', $depto)
                    ->orderBy('madeps.maDepNdep', 'asc')
                    ->orderBy('mdmies.mdMieNmie', 'asc')
                    ->select(
                        'mdLidClid',
                        'mdLidCmie',
                        'mdLidCcar',
                        'maCarNom',
                        'maDepNdep',
                        'mdMieNmie',
                        'mdLidGst',
                        'mdLidCurGrp',
                        'mdLidNotas',
                        'mdLidBaja',
                        'mdmies.mdMieFnac',
                        'mdmies.mdMieLnac',
                        'madeps.maDepNdep',
                        'madeps.maDepCdep'
                    )
                    ->get();
            } else {
                $miegen = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                    ->join('madeps', 'macars.maCarCdep', 'madeps.maDepCdep')
                    ->join('mdmies', 'mdlids.mdLidCmie', 'mdmies.mdMieCmie')
                    ->where('mdlids.mdLidGst', $gestion)
                    ->where('mdlids.mdLidBaja', 0)

                    ->orderBy('madeps.maDepNdep', 'asc')
                    ->orderBy('mdmies.mdMieNmie', 'asc')
                    ->select(
                        'mdLidClid',
                        'mdLidCmie',
                        'mdLidCcar',
                        'maCarNom',
                        'maDepNdep',
                        'mdMieNmie',
                        'mdLidGst',
                        'mdLidCurGrp',
                        'mdLidNotas',
                        'mdLidBaja',
                        'mdmies.mdMieFnac',
                        'mdmies.mdMieLnac',
                        'madeps.maDepNdep',
                        'madeps.maDepCdep',
                        'mdmies.mdMieNmie as lider',
                        'macars.maCarNom as cargo',
                        'madeps.maDepNdep as depto'
                    )
                    ->get();
            }
            //->whereIn('macars.maCarAct', [$opc])
            if ($orden == "lideres") {
                $miegen = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                    ->join('madeps', 'macars.maCarCdep', 'madeps.maDepCdep')
                    ->join('mdmies', 'mdlids.mdLidCmie', 'mdmies.mdMieCmie')
                    ->where('mdlids.mdLidGst', $gestion)
                    ->where('mdlids.mdLidBaja', 0)

                    ->orderBy('mdmies.mdMieNmie', 'asc')
                    ->select(
                        'mdLidClid',
                        'mdLidCmie',
                        'mdLidCcar',
                        'maCarNom',
                        'maDepNdep',
                        'mdMieNmie',
                        'mdLidGst',
                        'mdLidCurGrp',
                        'mdLidNotas',
                        'mdLidBaja'
                    )
                    ->get();
            }
            //   ->whereIn('macars.maCarAct', [$opc])
            return response()->json($miegen);
        }
    }
    public function accionlistamgf(Request $request)
    {
        //dd($request->input("mggrpid"));
        //dd($request->input("clasif"));
        // dd($request->input("sexo"));

        if ($request->isMethod('post')) {
            $mggrpid = $request->input("mggrpid");

            $miegen = Mggrpmie::where('mgGrpMieBaja', 0)
                ->where('mgGrpMieCgrp', "=", $mggrpid)
                ->orderBy('mgGrpMieNmie')
                ->get();

            return response()->json($miegen);
        }
    }
    public function accionlistamd(Request $request)
    {
        //dd($request->input("mggrpid"));
        //dd($request->input("clasif"));
        // dd($request->input("sexo"));

        if ($request->isMethod('post')) {
            $id = $request->input("id");

            $miegen = Mdmiedep::where('mdMieDepBaja', 0)
                ->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
                ->where('mdMieDepCdep', "=", $id)
                ->get();

            return response()->json($miegen);
        }
    }
    public function accion(Request $request)
    {
        if ($request->isMethod('post')) {
            $defecha = $request->input("nombre");
            $afecha = $request->input("nombre2");
            $mes = date("m", strtotime($defecha));
            $dedia = date("d", strtotime($defecha));
            $adia =  date("d", strtotime($afecha));
            $cumples = Mdmie::where('mdMieBaja', 0)
                ->whereMonth('mdMieFnac', '=', $mes)
                ->whereBetween(DB::raw('DAY(mdMieFnac)'), [$dedia, $adia])
                ->select('mdMieCmie', 'mdMieNmie', 'mdMieFnac', DB::raw('DAY(mdMieFnac) as dia'))
                ->get();
            return response()->json($cumples);
        }
    }

    public function generar()
    {
        //return view('reporte');
        $gestion = Apgestion::where('apgestions.estado', 1)->get();
        // $gestid = $gestion->id;
        if (!empty($gestion)) {
            foreach ($gestion as $category) {
                $activo = $category->id;
            }
        }
        $lideres = Mdlid::where('mdlids.mdLidGst', $activo)->join('mdmies', 'mdlids.mdLidCmie', '=', 'mdmies.mdMieCmie')
            ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')
            ->join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')
            ->select(
                'mdlids.mdLidClid',
                'mdlids.mdLidCmie',
                'mdlids.mdLidCcar',
                'mdlids.mdLidGst',
                'mdlids.mdLidCurGrp',
                'mdlids.mdLidNotas',
                'mdlids.mdLidBaja',
                'mdlids.mdLidActi',
                'mdmies.mdMieNmie as lider',
                'macars.maCarNom as cargo',
                'madeps.maDepNdep as depto'
            )
            ->orderBy('lider', 'asc')
            ->get();
        // dd($lideres);
        $view = \View::make('reports.reporte', compact('lideres'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream('informe' . 'pdf');
    }

    public function PDFCumple(Request $request)
    {
        //dd($request->input("defecha"));
        //$productos = Mdmie::all();
        if ($request->isMethod('get')) {
            $defecha = $request->input("defecha");
            $afecha = $request->input("afecha");
            $mes = date("m", strtotime($defecha));
            $dedia = date("d", strtotime($defecha));
            $adia =  date("d", strtotime($afecha));

            $cumples = Mdmie::where('mdMieBaja', 0)
                ->whereMonth('mdMieFnac', '=', $mes)
                ->whereBetween(DB::raw('DAY(mdMieFnac)'), [$dedia, $adia])
                ->select('mdMieCmie', 'mdMieNmie', 'mdMieFnac', DB::raw('DAY(mdMieFnac) as dia'))
                ->get();
            //     return response()->json($cumples);

        }
        // $pdf = PDF::loadView('reports.pdfcumple', compact('productos'));
        // return $pdf->stream('pdfcumple.pdf');
        $view = \View::make('reports.pdfcumple', compact('cumples'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream('informe' . 'pdf');
    }
    public function PDFListagen(Request $request)
    {
        //dd($request->input("tipo"));
        //$productos = Mdmie::all();
        if ($request->isMethod('get')) {
            $nBaja = $request->input("baja");
            $tipo_mie = $request->input("tipo");
            $sexo = $request->input("sexo");
            $clasf = $request->input("clasif");

            /****CLASIFICA POR MAY JOV ADO NIÑOS SEXO Y PASIVO ACTIVO* */
            if ($clasf != "TODOS" && $tipo_mie > 0 && $sexo != "TODOS" && $nBaja == 'activo') {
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
            else if ($tipo_mie > 0 && $sexo != "TODOS" && $clasf == "TODOS" && $nBaja == 'activo') {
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
            else if ($clasf == "TODOS" && $tipo_mie > 0 && $sexo == "TODOS" && $nBaja == 'activo') {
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
            $dTipo = Matmie::where('matmies.maTMieCodTM', $tipo_mie)->first();
            $tipo_mie = $dTipo->maTMieNomTM;
            $dClas = Macat::where('macats.maCatClas', $clasf)->first();
            $clasf = $dClas->maCatNcat;
        }
        // $pdf = PDF::loadView('reports.pdfcumple', compact('productos'));
        // return $pdf->stream('pdfcumple.pdf');

        $view = \View::make('reports.pdflistagen', compact('miegen', 'tipo_mie', 'sexo', 'clasf', 'nBaja'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);


        return $pdf->stream('informe' . 'pdf');
    }
    public function PDFListaxfam(Request $request)
    {
        //dd($request->input("defecha"));
        //$productos = Mdmie::all();
        if ($request->isMethod('get')) {
            $grupo = $request->input("grupo");
            $tipo_mie = $request->input("tipo_mie");
            $familia = $request->input("familia");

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
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieParen',
                        'mdMieEciv',
                        'mdMieFConv',
                        'mdMieLConv',
                        'mdMieFBau',
                        'mdMieLBau',
                        'mdMieClas',
                        'mdMieCfam',
                        'mdFamDfam'
                    )
                    ->get();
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
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieCI',
                        'mdMieFConv',
                        'mdMieLConv',
                        'mdMieFBau',
                        'mdMieLBau',
                        'mdMieClas',
                        'mdMieCfam',
                        'mdFamDfam'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieCI',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'macats.maCatNcat',
                        'macats.maCatTmie',
                        'mggrps.mgGrpNomb',
                        'mggrps.mgGrpDiasReu',
                        'mggrpmies.mgGrpMieCargo'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieCI',
                        'macats.maCatNcat',
                        'macats.maCatTmie'
                    )
                    ->get();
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieCI',
                        'macats.maCatNcat',
                        'macats.maCatTmie',
                        'mggrps.mgGrpNomb',
                        'mggrps.mgGrpDiasReu',
                        'mggrpmies.mgGrpMieCargo'
                    )
                    ->get();
            } else {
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
                        'mdmies.mdMieDir',
                        'mdmies.mdMieTelf',
                        'macats.maCatClas',
                        'mdMieFnac',
                        'mdMieLnac',
                        'mdMieCI',
                        'macats.maCatNcat',
                        'macats.maCatTmie'
                    )
                    ->get();
            }
        }
        //   echo("<script>console.log('datos de familias: ".json_encode($familias)."');</script>");
        // $pdf = PDF::loadView('reports.pdflistaxfam', compact('familias'));
        // return $pdf->stream('pdfcumple.pdf');
        if ($familia == "familia") {
            $view = \View::make('reports.pdflistaxfam', compact('familias'))->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        } elseif ($grupo == "congrupo") {
            $grupo = "CON GRUPOS FAMILIARES";
            $view = \View::make('reports.pdflistaxgrupo', ['familias' => $familias, 'grupo' => $grupo])->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        } elseif ($grupo == "singrupo") {
            $grupo = "SIN GRUPOS FAMILIARES";
            $view = \View::make('reports.pdflistaxgrupo', compact('familias', 'grupo'))->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        } else {
            $grupo = "EN GENERAL";
            $view = \View::make('reports.pdflistaxgrupo', compact('familias', 'grupo'))->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        }

        return $pdf->stream('informe' . 'pdf');
    }
    public function PDFListalideres(Request $request)
    {
        //dd($request->input("orden"));
        //$productos = Mdmie::all();
        if ($request->isMethod('get')) {
            $depto = $request->input("depto");
            $gestion = $request->input("gestion");
            $solodepto = $request->input("solodepto");
            $orden = $request->input("orden");
            $opc = $request->input("opc");
            $estado = (isset($solodepto)) ? 1 : 0;
            if ($estado == 'on') {
                $cdep = $depto;
            } else {
                $cdep = 0;
            }

            if ($orden == "deptos" && $depto > 0) {
                $lideres = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                    ->join('madeps', 'macars.maCarCdep', 'madeps.maDepCdep')
                    ->join('mdmies', 'mdlids.mdLidCmie', 'mdmies.mdMieCmie')
                    ->where('mdlids.mdLidGst', $gestion)
                    ->where('mdlids.mdLidBaja', 0)
                    ->where('macars.maCarCdep', $depto)
                    ->orderBy('madeps.maDepNdep', 'asc')
                    ->orderBy('mdmies.mdMieNmie', 'asc')
                    ->select(
                        'mdLidClid',
                        'mdLidCmie',
                        'mdLidCcar',
                        'maCarNom',
                        'maDepNdep',
                        'mdMieNmie',
                        'mdLidGst',
                        'mdLidCurGrp',
                        'mdLidNotas',
                        'mdLidBaja',
                        'mdmies.mdMieFnac',
                        'mdmies.mdMieLnac',
                        'madeps.maDepNdep',
                        'madeps.maDepCdep'
                    )
                    ->get();
            } else {
                $lideres = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                    ->join('madeps', 'macars.maCarCdep', 'madeps.maDepCdep')
                    ->join('mdmies', 'mdlids.mdLidCmie', 'mdmies.mdMieCmie')
                    ->where('mdlids.mdLidGst', $gestion)
                    ->where('mdlids.mdLidBaja', 0)

                    ->orderBy('madeps.maDepNdep', 'asc')
                    ->orderBy('mdmies.mdMieNmie', 'asc')
                    ->select(
                        'mdLidClid',
                        'mdLidCmie',
                        'mdLidCcar',
                        'maCarNom',
                        'maDepNdep',
                        'mdMieNmie',
                        'mdLidGst',
                        'mdLidCurGrp',
                        'mdLidNotas',
                        'mdLidBaja',
                        'mdmies.mdMieFnac',
                        'mdmies.mdMieLnac',
                        'madeps.maDepNdep',
                        'madeps.maDepCdep',
                        'mdmies.mdMieNmie as lider',
                        'macars.maCarNom as cargo',
                        'madeps.maDepNdep as depto'
                    )
                    ->get();
            }
            //   ->whereIn('macars.maCarAct', [$opc])
            if ($orden == "lideres") {
                $lideres = Macar::join('mdlids', 'macars.maCarCcar', '=', 'mdlids.mdLidCcar')
                    ->join('madeps', 'macars.maCarCdep', 'madeps.maDepCdep')
                    ->join('mdmies', 'mdlids.mdLidCmie', 'mdmies.mdMieCmie')
                    ->where('mdlids.mdLidGst', $gestion)
                    ->where('mdlids.mdLidBaja', 0)

                    ->orderBy('mdmies.mdMieNmie', 'asc')
                    ->select(
                        'mdLidClid',
                        'mdLidCmie',
                        'mdLidCcar',
                        'maCarNom',
                        'maDepNdep',
                        'mdMieNmie',
                        'mdLidGst',
                        'mdLidCurGrp',
                        'mdLidNotas',
                        'mdLidBaja',
                        'mdmies.mdMieFnac',
                        'mdmies.mdMieLnac',
                        'madeps.maDepNdep',
                        'madeps.maDepCdep'
                    )
                    ->get();
            }
            //   ->whereIn('macars.maCarAct', [$opc])
        }
        // $pdf = PDF::loadView('reports.pdfcumple', compact('productos'));
        // return $pdf->stream('pdfcumple.pdf');
        if ($orden == "deptos" && $depto > 0) {
            $view = \View::make('reports.pdflideresxdep', compact('lideres'))->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        } else {
            $view = \View::make('reports.pdflideresxdep', compact('lideres'))->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        }
        if ($orden == "lideres") {
            $view = \View::make('reports.pdflistalideres', compact('lideres'))->render();
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($view);
        }
        return $pdf->stream('informe' . 'pdf');
    }
    public function PDFListamgf(Request $request)
    {
        //dd($request->input("orden"));
        //$productos = Mdmie::all();
        if ($request->isMethod('get')) {
            $mggrpid = $request->input("mggrpid");

            $miegrp = Mggrpmie::where('mgGrpMieBaja', 0)
                ->where('mgGrpMieCgrp', "=", $mggrpid)
                ->orderBy('mgGrpMieNmie')
                ->get();
        }
        // $pdf = PDF::loadView('reports.pdfcumple', compact('productos'));
        // return $pdf->stream('pdfcumple.pdf');

        $view = \View::make('reports.pdflistamgf', compact('miegrp', 'mggrpid'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);

        return $pdf->stream('informe' . 'pdf');
    }
    public function PDFListamd(Request $request)
    {
        //dd($request->input("orden"));
        //$productos = Mdmie::all();
        if ($request->isMethod('get')) {
            $id = $request->input("id");
            $dep = Madep::where("maDepCdep", "=", $id)
                ->first();

            $miegrp = Mdmiedep::where('mdMieDepBaja', 0)
                ->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
                ->where('mdMieDepCdep', "=", $id)
                ->get();
        }
        // $pdf = PDF::loadView('reports.pdfcumple', compact('productos'));
        // return $pdf->stream('pdfcumple.pdf');

        $view = \View::make('reports.pdflistamd', compact('miegrp', 'dep'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);

        return $pdf->stream('informe' . 'pdf');
    }

    public function getComprobante($IdComprobante)
    {
        $comprobante = Comprobante::find($IdComprobante);
        if (empty($comprobante))
            return "no hay comprobante";
        else {
            $monedas = Moneda::find($comprobante->IdMoneda);
            $tipoComprobante = $comprobante->TipoComprobante == 1 ? "INGRESO" : "EGRESO";
            $tipoPago = $comprobante->TipoPago == 1 ? "EFECTIVO" : "CHEQUE";

            $numeral = !empty($comprobante->Monto) ? $comprobante->Monto : 0;
            $entero = floor($numeral);
            $fraccion = floor(($numeral - $entero) * 100);
            $literal = strtoupper(NumerosEnLetras::convertir($entero)) . " CON " . $fraccion . "/100 " . $monedas->Moneda;

            /*return view('archivopdf.comprobantepdf',
                compact('comprobante', 'monedas', 'tipoComprobante', 'tipoPago', 'literal'));*/

            $pdf = app('dompdf.wrapper');
            $pdf->loadView('reports.comprobantepdf', compact(
                'comprobante',
                'monedas',
                'tipoComprobante',
                'tipoPago',
                'literal'
            ));

            $pdf->setPaper('letter', 'portrait');

            /*$fontDirectory = $_SERVER['DOCUMENT_ROOT'].'/fonts';

            $options = new Options();
            $options->setChroot($fontDirectory);
            $pdf->setOptions($options);
            $pdf->getFontMetrics()->registerFont(
                ['family' => 'BebasNeue', 'style' => 'normal', 'weight' => 'normal'],
                $fontDirectory . '/BebasNeue.ttf'
            );*/

            $nro_ncob = "Comprobante" . $comprobante->NroNotaCobranza . ".pdf";
            return $pdf->stream($nro_ncob, array("Attachment" => 0));
        }
    }
    public function getDllediezmos($IdDiezmo)
    {
        //dd($IdDiezmo);
        $fechaActual = Carbon::now()->format('d-m-Y');
        $horaActual = Carbon::now()->format('H:i:s');
        $items = Liqdzmo::join('users', 'users.id', '=', 'liqdzmos.IdUsuarioCreado')
            ->where('liqdzmos.id', '=', $IdDiezmo)
            ->select(
                'liqdzmos.id',
                'liqdzmos.Fecha',
                'liqdzmos.NumeroComprobante',
                'liqdzmos.id',
                'liqdzmos.Gestion',
                'liqdzmos.Monto',
                'liqdzmos.RecicbiDe',
                'liqdzmos.PorConceptoDe',
                'users.name as usuario'
            )
            ->first();
        if (empty($items))
            return "no hay diezmos";
        else {
            $nroliq = $items->id;
            $cliente = $items->RecicbiDe;
            $glosa = $items->PorConceptoDe;
            $fecha = $items->Fecha;
            $usuario = $items->usuario;
            $comprobante = Comprobante::where('NumeroComprobante', '=', $items->NumeroComprobante)->first();
            // dd($comp);
            $monedas = Moneda::find($comprobante->IdMoneda);
            $user = Auth::user();
            $email = $user->email;
            $emailParts = explode('@', $email);
            $nusr = $emailParts[0];

            $diezmos = Dliqdzmo::join('mdmies', 'mdmies.mdMieCmie', '=', 'dliqdzmos.codmbro')

                ->where('dliqdzmos.id_liqdzmo', $IdDiezmo)
                ->select(
                    'dliqdzmos.id_dzmo',
                    'dliqdzmos.codmbro',
                    'mdmies.mdMieNmie',
                    'dliqdzmos.mes',
                    'dliqdzmos.nrodom',
                    'dliqdzmos.importe'
                )
                ->get();

            // $monedas = Moneda::find($diezmos->IdMoneda);
            // $tipoComprobante = $diezmo->TipoComprobante == 1 ? "INGRESO" : "EGRESO";
            // $tipoPago = $diezmo->TipoPago == 1 ? "EFECTIVO" : "CHEQUE";

            $numeral = !empty($items->Monto) ? $items->Monto : 0;
            $entero = floor($numeral);
            $fraccion = floor(($numeral - $entero) * 100);
            $literal = strtoupper(NumerosEnLetras::convertir($entero)) . " CON " . $fraccion . "/100 " . $monedas->Moneda;

            /*return view('archivopdf.comprobantepdf',
                compact('diezmo', 'monedas', 'tipoComprobante', 'tipoPago', 'literal'));*/

            $pdf = app('dompdf.wrapper');
            $pdf->loadView('reports.listadzmos', compact(
                'diezmos',
                'monedas',
                'items',
                'fechaActual',
                'horaActual',
                'nusr',
                'literal',
                'nroliq',
                'cliente',
                'fecha',
                'glosa',
                'usuario'
            ));

            $pdf->setPaper('letter', 'portrait');

            /*$fontDirectory = $_SERVER['DOCUMENT_ROOT'].'/fonts';

            $options = new Options();
            $options->setChroot($fontDirectory);
            $pdf->setOptions($options);
            $pdf->getFontMetrics()->registerFont(
                ['family' => 'BebasNeue', 'style' => 'normal', 'weight' => 'normal'],
                $fontDirectory . '/BebasNeue.ttf'
            );*/

            $nro_ncob = "Comprobante" . $items->NumeroComprobante . ".pdf";
            return $pdf->stream($nro_ncob, array("Attachment" => 0));
        }
    }
}
