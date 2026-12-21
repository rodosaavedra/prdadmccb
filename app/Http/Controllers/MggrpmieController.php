<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mggrpmie;
use App\Models\Matmie;
use App\Models\Mdmie;
use App\Models\Macar;
use App\Models\Macat;
use App\Models\Mggrp;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MggrpmieExport;
use Illuminate\Support\Facades\DB;

class MggrpmieController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        // $mggrpmie = Mggrpmie::all();
        // return view('mggrpmie.index')->with('mggrpmies', $mggrpmie);
        $mggrps = Mggrp::join('mgzonas', 'mggrps.mgGrpIdZona', '=', 'mgzonas.mgZonaId')
            ->select(

                'mggrps.mgGrpId',
                'mggrps.mgGrpIdZona',
                'mggrps.mgGrpNomb',
                'mggrps.mgGrpLider',
                'mggrps.mgGrpAnf',
                'mggrps.mgGrpDir',
                'mggrps.mgGrpTelf',
                'mggrps.mgGrpMetas',
                'mggrps.mgGrpFeini',
                'mggrps.mgGrpGrpMadre',
                'mggrps.mgGrpDiasReu',
                'mggrps.mgGrpHrasReu',
                'mggrps.mgGrpFreReu',
                'mggrps.mgGrpTiGrp',
                'mggrps.mgGrpStatus',
                'mggrps.mgGrpMieMay',
                'mggrps.mgGrpMieJov',
                'mggrps.mgGrpMieAdo',
                'mggrps.mgGrpMieNi',
                'mggrps.mgGrpMieTotal',
                'mgzonas.mgZonaNomb as zona'
            )
            ->get();

        return view('mggrpmie.index')->with('mggrps', $mggrps);
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'clasificacion' => Matmie::all(),
            'categorias' => Macat::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembros' => Mdmie::all(),
            'grupos' => Mggrp::all()
        );
        return view('mggrpmie.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $estadoBaja = $request->get('mgGrpMieBaja');
        $estadoBauES = $request->get('mgGrpMieBauES');
        $estadoBauAgua = $request->get('mgGrpMieBauAgua');
        $estadoBa = (isset($estadoBauAgua)) ? 1 : 0;
        $estadoBe = (isset($estadoBauES)) ? 1 : 0;
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $idgrp = $request->get('mgGrpMieCgrp');
        $mggrpmies = new Mggrpmie();

        $mggrpmies->mgGrpMieCgrp = $request->get('mgGrpMieCgrp');
        $mggrpmies->mgGrpMieCmie = $request->get('mgGrpMieCmie');
        $mggrpmies->mgGrpMieCargo = $request->get('mgGrpMieCargo');
        $mggrpmies->mgGrpMieNmie = $request->get('mgGrpMieNmie');
        $mggrpmies->mgGrpMieDir = $request->get('mgGrpMieDir');
        $mggrpmies->mgGrpMieTelf = $request->get('mgGrpMieTelf');
        $mggrpmies->mgGrpMieFconv = $request->get('mgGrpMieFconv');
        $mggrpmies->mgGrpMieFnac = $request->get('mgGrpMieFnac');
        $mggrpmies->mgGrpMieBauAgua = $estadoBa;
        $mggrpmies->mgGrpMieBauES = $estadoBe;
        $mggrpmies->mgGrpMieEciv = $request->get('mgGrpMieEciv');
        $mggrpmies->mgGrpMieClas = $request->get('mgGrpMieClas');
        $mggrpmies->mgGrpMieNotas = $request->get('mgGrpMieNotas');
        $mggrpmies->mgGrpMieBaja = $estado;

        $mggrpmies->save();
        //debe iralasecciondegruposfamiliarparaveracual pertenece
        return redirect('/mggrpmie/' . $idgrp . '/edit')->with('created', 'ok');
    }
    public function storemie(Request $request)
    {
        $estadoBaja = $request->get('mgGrpMieBaja');
        $estadoBauES = $request->get('mgGrpMieBauES');
        $estadoBauAgua = $request->get('mgGrpMieBauAgua');
        $estadoBa = (isset($estadoBauAgua)) ? 1 : 0;
        $estadoBe = (isset($estadoBauES)) ? 1 : 0;
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $idgrp = $request->get('mgGrpMieCgrp');
        $mggrpmies = new Mggrpmie();

        $mggrpmies->mgGrpMieCgrp = $request->get('mgGrpMieCgrp');
        $mggrpmies->mgGrpMieCmie = $request->get('mgGrpMieCmie');
        $mggrpmies->mgGrpMieCargo = $request->get('mgGrpMieCargo');
        $mggrpmies->mgGrpMieNmie = $request->get('mgGrpMieNmie');
        $mggrpmies->mgGrpMieDir = $request->get('mgGrpMieDir');
        $mggrpmies->mgGrpMieTelf = $request->get('mgGrpMieTelf');
        $mggrpmies->mgGrpMieFconv = $request->get('mgGrpMieFconv');
        $mggrpmies->mgGrpMieFnac = $request->get('mgGrpMieFnac');
        $mggrpmies->mgGrpMieBauAgua = $estadoBa;
        $mggrpmies->mgGrpMieBauES = $estadoBe;
        $mggrpmies->mgGrpMieEciv = $request->get('mgGrpMieEciv');
        $mggrpmies->mgGrpMieClas = $request->get('mgGrpMieClas');
        $mggrpmies->mgGrpMieNotas = $request->get('mgGrpMieNotas');
        $mggrpmies->mgGrpMieBaja = $estado;

        $mggrpmies->save();
        //debe iralasecciondegruposfamiliarparaveracual pertenece
        return redirect('/mggrpmie/' . $idgrp . '/edit')->with('created', 'ok');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($mdMieCPer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = array(
            'miembros' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('mggrpmies')
                        ->whereColumn('mggrpmies.mgGrpMieCmie', 'mdmies.mdMieCmie');
                })->orderBy('mdmies.mdMieNmie', 'ASC')->get(),
            'clasificacion' => Matmie::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'mggrps' => Mggrp::where('mggrps.mgGrpId', '=', $id)->get(),
            'grupos' => Mggrp::where('mggrps.mgGrpId', '=', $id)->get(),
            'mggrpmie' => Mggrpmie::where('mggrpmies.mgGrpMieCgrp', $id)->join('mdmies', 'mggrpmies.mgGrpMieCmie', '=', 'mdmies.mdMieCmie')
                ->join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mgGrpId')
                ->join('matmies', 'mggrpmies.mgGrpMieClas', '=', 'matmies.maTMieNomTM')
                ->orderBy('mdmies.mdMieNmie', 'ASC')
                ->select(
                    'mggrpmies.id',
                    'mggrpmies.mgGrpMieCgrp',
                    'mggrpmies.mgGrpMieCmie',
                    'mggrpmies.mgGrpMieCargo',
                    'mggrpmies.mgGrpMieNmie',
                    'mggrpmies.mgGrpMieDir',
                    'mggrpmies.mgGrpMieTelf',
                    'mggrpmies.mgGrpMieFconv',
                    'mggrpmies.mgGrpMieFnac',
                    'mggrpmies.mgGrpMieBauAgua',
                    'mggrpmies.mgGrpMieBauES',
                    'mggrpmies.mgGrpMieEciv',
                    'mggrpmies.mgGrpMieClas',
                    'mggrpmies.mgGrpMieNotas',
                    'mggrpmies.mgGrpMieBaja',
                    'mdmies.mdMieNmie as miembro',
                    'mggrps.mgGrpNomb as grupo',
                    'matmies.maTMieNomTM as clasificacion'
                )
                ->get()

        );

        $mggrp = Mggrp::where('mggrps.mgGrpId', $id)->join('mgzonas', 'mggrps.mgGrpIdZona', '=', 'mgzonas.mgZonaId')
            ->join('mgsecs', 'mgzonas.mgZonaIdSec', '=', 'mgsecs.mgSecId')
            ->join('mgareas', 'mgsecs.mgSecIdArea', '=', 'mgareas.mgAreaId')
            ->select(
                'mggrps.mgGrpId',
                'mggrps.mgGrpIdZona',
                'mggrps.mgGrpNomb',
                'mggrps.mgGrpLider',
                'mggrps.mgGrpAnf',
                'mggrps.mgGrpDir',
                'mggrps.mgGrpTelf',
                'mggrps.mgGrpMetas',
                'mggrps.mgGrpFeini',
                'mggrps.mgGrpGrpMadre',
                'mggrps.mgGrpDiasReu',
                'mggrps.mgGrpHrasReu',
                'mggrps.mgGrpFreReu',
                'mggrps.mgGrpTiGrp',
                'mggrps.mgGrpStatus',
                'mggrps.mgGrpMieMay',
                'mggrps.mgGrpMieJov',
                'mggrps.mgGrpMieAdo',
                'mggrps.mgGrpMieNi',
                'mggrps.mgGrpMieTotal',
                'mgzonas.mgZonaNomb as zona',
                'mgzonas.mgZonaId',
                'mgsecs.mgSecNomb as seccion',
                'mgsecs.mgSecId',
                'mgareas.mgAreaNomb as area',
                'mgareas.mgAreaId'
            )
            ->first();

        return view('mggrpmie.edit', $data)->with('mggrp', $mggrp);
    }
    public function editmie(Request $request)
    {
        $mggrpmie = Mggrpmie::where('mggrpmies.id', $request->id)->join('mdmies', 'mggrpmies.mgGrpMieCmie', '=', 'mdmies.mdMieCmie')
            ->join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mgGrpId')
            ->join('matmies', 'mggrpmies.mgGrpMieClas', '=', 'matmies.maTMieNomTM')
            ->select(
                'mggrpmies.id',
                'mggrpmies.mgGrpMieCgrp',
                'mggrpmies.mgGrpMieCmie',
                'mggrpmies.mgGrpMieCargo',
                'mggrpmies.mgGrpMieNmie',
                'mggrpmies.mgGrpMieDir',
                'mggrpmies.mgGrpMieTelf',
                'mggrpmies.mgGrpMieFconv',
                'mggrpmies.mgGrpMieFnac',
                'mggrpmies.mgGrpMieBauAgua',
                'mggrpmies.mgGrpMieBauES',
                'mggrpmies.mgGrpMieEciv',
                'mggrpmies.mgGrpMieClas',
                'mggrpmies.mgGrpMieNotas',
                'mggrpmies.mgGrpMieBaja',
                'mdmies.mdMieNmie as miembro',
                'matmies.maTMieNomTM as clasificacion'
            )
            ->first();

        return response()->json($mggrpmie);
        //return view('madep.editmie', $data)->with('mdmie', $mdmie);

    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $mgGrpId)
    {
        //dd($maDepCdep);
        $iddep = $request->get('mgGrpId');
        $estadoBaja = $request->get('mgGrpStatus');
        $estado = (isset($estadoBaja)) ? 1 : 0;

        $mggrps = Mggrp::find($mgGrpId);
        //  $mggrps->mgGrpId = $request->get('mgGrpId');
        // $mggrps->mgGrpIdZona = $request->get('mgGrpIdZona');
        $mggrps->mgGrpNomb = $request->get('mgGrpNomb');
        $mggrps->mgGrpLider = $request->get('mgGrpLider');
        $mggrps->mgGrpAnf = $request->get('mgGrpAnf');
        $mggrps->mgGrpDir = $request->get('mgGrpDir');
        //$mggrps->mgGrpTelf = $request->get('mgGrpTelf');
        // $mggrps->mgGrpMetas = $request->get('mgGrpMetas');
        //  $mggrps->mgGrpFeini = $request->get('mgGrpFeini');
        //  $mggrps->mgGrpGrpMadre = $request->get('mgGrpGrpMadre');
        $mggrps->mgGrpDiasReu = $request->get('mgGrpDiasReu');
        $mggrps->mgGrpHrasReu = $request->get('mgGrpHrasReu');
        $mggrps->mgGrpFreReu = $request->get('mgGrpFreReu');
        $mggrps->mgGrpTiGrp = $request->get('mgGrpTiGrp');
        $mggrps->mgGrpStatus = $estado;
        // $mggrps->mgGrpMieMay = $request->get('mgGrpMieMay');
        // $mggrps->mgGrpMieJov = $request->get('mgGrpMieJov');
        // $mggrps->mgGrpMieAdo = $request->get('mgGrpMieAdo');
        // $mggrps->mgGrpMieNi = $request->get('mgGrpMieNi');
        // $mggrps->mgGrpMieTotal = $request->get('mgGrpMieTotal');
        $mggrps->save();
        return redirect('/mggrpmie/' . $iddep . '/edit')->with('update', 'ok');
    }
    public function updatemie(Request $request, $id)
    {
        $estadoBaja = $request->get('lmgGrpMieBaja');
        $estadoBauES = $request->get('lmgGrpMieBauES');
        $estadoBauAgua = $request->get('lmgGrpMieBauAgua');
        $estadoBa = (isset($estadoBauAgua)) ? 1 : 0;
        $estadoBe = (isset($estadoBauES)) ? 1 : 0;
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $idgrp = $request->get('lmgGrpMieCgrp');
        $mggrpmies = Mggrpmie::find($request->get('lid'));

        $mggrpmies->mgGrpMieCgrp = $request->get('lmgGrpMieCgrp');
        $mggrpmies->mgGrpMieCmie = $request->get('lmgGrpMieCmie');
        $mggrpmies->mgGrpMieCargo = $request->get('lmgGrpMieCargo');
        $mggrpmies->mgGrpMieNmie = $request->get('lmgGrpMieNmie');
        $mggrpmies->mgGrpMieDir = $request->get('lmgGrpMieDir');
        $mggrpmies->mgGrpMieTelf = $request->get('lmgGrpMieTelf');
        $mggrpmies->mgGrpMieFconv = $request->get('lmgGrpMieFconv');
        $mggrpmies->mgGrpMieFnac = $request->get('lmgGrpMieFnac');
        $mggrpmies->mgGrpMieBauAgua =  $estadoBa;
        $mggrpmies->mgGrpMieBauES =  $estadoBe;
        $mggrpmies->mgGrpMieEciv = $request->get('lmgGrpMieEciv');
        $mggrpmies->mgGrpMieClas = $request->get('lmgGrpMieClas');
        $mggrpmies->mgGrpMieNotas = $request->get('lmgGrpMieNotas');
        $mggrpmies->mgGrpMieBaja = $estado;

        $mggrpmies->save();
        return redirect('/mggrpmie/' . $idgrp . '/edit')->with('updatecar', 'ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroymie($id)
    {
        $mggrpmie = Mggrpmie::find($id);

        $iddep = $mggrpmie->mgGrpMieCgrp;
        $mggrpmie->delete();
        return redirect('/mggrpmie/' . $iddep . '/edit')->with('deleted', 'ok');
    }

    public function generarmie()
    {
        dd("hola a todos");
    }
    public function buscarMiembro(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Mdmie::select("mdMieCmie", "mdMieNmie")

                ->where('"mdMieNmie', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
    public function mggrpmieExport(Request $request, $id)
    {

        if ($request->isMethod('get')) {
            $data = array(
                'id' => $id

            );
            // echo("<script>console.log('datos de consulta mdmiecontroler: ".json_encode($data)."');</script>");
        }

        return (new MggrpmieExport($data))->download('membresiagrp.xlsx');
    }
    public function estadoMggrpbaja(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("idLider");
            $mggrps = Mggrpmie::find($id);
            $mggrps->mgGrpMieBaja = $request->input('estadoBaja');
            $mggrps->save();
            $codgrp = $mggrps->mgGrpMieCmie;
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/mdmie/' . $codgrp . '/edit')->with('update', 'ok');
    }
}
