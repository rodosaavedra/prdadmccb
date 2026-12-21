<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matmie;
use App\Models\Mdmiedep;
use App\Models\Mgarea;
use App\Models\Mggrp;
use App\Models\Mgzona;
use App\Models\Mgsec;

class MggrpController extends Controller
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
        //$mggrps = Mggrp::all();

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
        return view('mggrp.index')->with('mggrps', $mggrps);
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'areas' => Mgarea::all(),
            'seccion' => Mgsec::all(),
            'zonas' => Mgzona::all(),
            'clasificacion' => Matmie::all()
        );

        return view('mggrp.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $mggrps = new Mggrp();

        // $mggrps->mgGrpId = $request->get('mgGrpId');
        $mggrps->mgGrpIdZona = $request->get('mgGrpIdZona');
        $mggrps->mgGrpNomb = $request->get('mgGrpNomb');
        $mggrps->mgGrpLider = $request->get('mgGrpLider');
        $mggrps->mgGrpAnf = $request->get('mgGrpAnf');
        $mggrps->mgGrpDir = $request->get('mgGrpDir');
        $mggrps->mgGrpTelf = $request->get('mgGrpTelf');
        $mggrps->mgGrpMetas = $request->get('mgGrpMetas');
        $mggrps->mgGrpFeini = $request->get('mgGrpFeini');
        $mggrps->mgGrpGrpMadre = $request->get('mgGrpGrpMadre');
        $mggrps->mgGrpDiasReu = $request->get('mgGrpDiasReu');
        $mggrps->mgGrpHrasReu = $request->get('mgGrpHrasReu');
        $mggrps->mgGrpFreReu = $request->get('mgGrpFreReu');
        $mggrps->mgGrpTiGrp = $request->get('mgGrpTiGrp');
        $mggrps->mgGrpStatus = $request->get('mgGrpStatus');
        $mggrps->mgGrpMieMay = $request->get('mgGrpMieMay');
        $mggrps->mgGrpMieJov = $request->get('mgGrpMieJov');
        $mggrps->mgGrpMieAdo = $request->get('mgGrpMieAdo');
        $mggrps->mgGrpMieNi = $request->get('mgGrpMieNi');
        $mggrps->mgGrpMieTotal = $request->get('mgGrpMieTotal');

        $mggrps->save();
        //**actualizar el ultimo registro en la  tabla en la columan id */
        $idcmie = $mggrps->mgGrpId;
        $mdpers1 = Mggrp::find($idcmie);
        $mdpers1->id = $idcmie;
        $mdpers1->save();
        //debe iralasecciondegruposfamiliarparaveracual pertenece

        return redirect('/mggrp')->with('created', 'ok');
    }
    public function estadoMggrp(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("idLocal");
            $mggrps = Mggrp::find($id);
            $mggrps->mgGrpStatus = $request->input('estadoLocal');
            $mggrps->save();
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/mggrp')->with('update', 'ok');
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
    public function edit($mgGrpId)
    {
        $data = array(
            'areas' => Mgarea::all(),
            'seccion' => Mgsec::all(),
            'zonas' => Mgzona::all(),
            'clasificacion' => Matmie::all()
        );

        $mggrp = Mggrp::where('mggrps.mgGrpId', $mgGrpId)->join('mgzonas', 'mggrps.mgGrpIdZona', '=', 'mgzonas.mgZonaId')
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

        return view('mggrp.edit', $data)->with('mggrp', $mggrp);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $mdMieCmie)
    {
        $estadoBaja = $request->get('mgGrpStatus');
        $estado = (isset($estadoBaja)) ? 1 : 0;

        $mggrps = Mggrp::find($mdMieCmie);
        //  $mggrps->mgGrpId = $request->get('mgGrpId');
        $mggrps->mgGrpIdZona = $request->get('mgGrpIdZona');
        $mggrps->mgGrpNomb = $request->get('mgGrpNomb');
        $mggrps->mgGrpLider = $request->get('mgGrpLider');
        $mggrps->mgGrpAnf = $request->get('mgGrpAnf');
        $mggrps->mgGrpDir = $request->get('mgGrpDir');
        $mggrps->mgGrpTelf = $request->get('mgGrpTelf');
        $mggrps->mgGrpMetas = $request->get('mgGrpMetas');
        $mggrps->mgGrpFeini = $request->get('mgGrpFeini');
        $mggrps->mgGrpGrpMadre = $request->get('mgGrpGrpMadre');
        $mggrps->mgGrpDiasReu = $request->get('mgGrpDiasReu');
        $mggrps->mgGrpHrasReu = $request->get('mgGrpHrasReu');
        $mggrps->mgGrpFreReu = $request->get('mgGrpFreReu');
        $mggrps->mgGrpTiGrp = $request->get('mgGrpTiGrp');
        $mggrps->mgGrpStatus = $estado;
        $mggrps->mgGrpMieMay = $request->get('mgGrpMieMay');
        $mggrps->mgGrpMieJov = $request->get('mgGrpMieJov');
        $mggrps->mgGrpMieAdo = $request->get('mgGrpMieAdo');
        $mggrps->mgGrpMieNi = $request->get('mgGrpMieNi');
        $mggrps->mgGrpMieTotal = $request->get('mgGrpMieTotal');
        $mggrps->save();

        return redirect('/mggrp')->with('update', 'ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mggrp = Mggrp::find($id);
        $mggrp->delete();
        return redirect('/mggrp')->with('deleted', 'ok');
    }

    public function buscarZonas(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Mgzona::select("mgZonaId", "mgZonaNomb")

                ->where('"mgZonaNomb', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
    public function estadoMggrpbaja(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("idLider");
            $mggrps = Mdmiedep::find($id);
            $mggrps->mdLidBaja = $request->input('estadoBaja');
            $mggrps->save();
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/mdlid')->with('update', 'ok');
    }
}
