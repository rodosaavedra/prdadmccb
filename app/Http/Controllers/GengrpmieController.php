<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Mggrpmie;
use App\Models\Matmie;
use App\Models\Mdmie;
use App\Models\Macar;
use App\Models\Macat;

class GengrpmieController extends Controller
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
        $mggrpmie = Mggrpmie::join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mgGrpId')

            ->select(
                'mggrpmies.mgGrpMieCgrp',
                'mggrpmies.mgGrpMieCmie',
                'mggrpmies.mgGrpMieCargo',
                'mggrpmies.mgGrpMieNmie',
                'mggrpmies.mgGrpMieDir',
                'mggrpmies.mgGrpMieTelf',
                'mggrps.mgGrpNomb as grupo'

            )
            ->get();

        return view('mggrpmie.index')->with('mggrpmies', $mggrpmie);
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'clasificacion' => Matmie::all(),
            'categorias' => Macat::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all()

        );
        return view('gengrpmie.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $mggrpmies = new Mggrpmie();

        $mggrpmies->mgGrpMieCgrp = $request->get('mgGrpMieCgrp');
        $mggrpmies->mgGrpMieCmie = $request->get('mgGrpMieCmie');
        $mggrpmies->mgGrpMieCargo = $request->get('mgGrpMieCargo');
        $mggrpmies->mgGrpMieNmie = $request->get('mgGrpMieNmie');
        $mggrpmies->mgGrpMieDir = $request->get('mgGrpMieDir');
        $mggrpmies->mgGrpMieTelf = $request->get('mgGrpMieTelf');
        $mggrpmies->mgGrpMieFconv = $request->get('mgGrpMieFconv');
        $mggrpmies->mgGrpMieFnac = $request->get('mgGrpMieFnac');
        $mggrpmies->mgGrpMieBauAgua = $request->get('mgGrpMieBauAgua');
        $mggrpmies->mgGrpMieBauES = $request->get('mgGrpMieBauES');
        $mggrpmies->mgGrpMieEciv = $request->get('mgGrpMieEciv');
        $mggrpmies->mgGrpMieClas = $request->get('mgGrpMieClas');
        $mggrpmies->mgGrpMieNotas = $request->get('mgGrpMieNotas');
        $mggrpmies->mgGrpMieBaja = $request->get('mgGrpMieBaja');

        $mggrpmies->save();
        //debe iralasecciondegruposfamiliarparaveracual pertenece

        return redirect('/mggrpmie');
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
            'clasificacion' => Matmie::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all()

        );
        // $mggrpmie = Mggrpmie::find($mdMieCmie);
        // $clas=$mggrpmie['mdMieClas'];
        // $desc = Mggrpmie::find($clas);
        // return view('mggrpmie.edit',compact('clasificacion','desc'))->with('mggrpmie',$mggrpmie);

        $mggrpmie = Mggrpmie::where('mggrpmies.mgGrpMieCmie', $id)->join('mdmies', 'mggrpmies.mgGrpMieCmie', '=', 'mdmies.mdMieCmie')
            ->join('matmies', 'mggrpmies.mgGrpMieClas', '=', 'matmies.maTMieNomTM')
            ->select(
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

        return view('mggrpmie.edit', $data)->with('mggrpmie', $mggrpmie);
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
        $mggrpmies = Mggrpmie::find($mdMieCmie);

        $mggrpmies->mgGrpMieCgrp = $request->get('mgGrpMieCgrp');
        $mggrpmies->mgGrpMieCmie = $request->get('mgGrpMieCmie');
        $mggrpmies->mgGrpMieCargo = $request->get('mgGrpMieCargo');
        $mggrpmies->mgGrpMieNmie = $request->get('mgGrpMieNmie');
        $mggrpmies->mgGrpMieDir = $request->get('mgGrpMieDir');
        $mggrpmies->mgGrpMieTelf = $request->get('mgGrpMieTelf');
        $mggrpmies->mgGrpMieFconv = $request->get('mgGrpMieFconv');
        $mggrpmies->mgGrpMieFnac = $request->get('mgGrpMieFnac');
        $mggrpmies->mgGrpMieBauAgua = $request->get('mgGrpMieBauAgua');
        $mggrpmies->mgGrpMieBauES = $request->get('mgGrpMieBauES');
        $mggrpmies->mgGrpMieEciv = $request->get('mgGrpMieEciv');
        $mggrpmies->mgGrpMieClas = $request->get('mgGrpMieClas');
        $mggrpmies->mgGrpMieNotas = $request->get('mgGrpMieNotas');
        $mggrpmies->mgGrpMieBaja = $request->get('mgGrpMieBaja');

        $mggrpmies->save();

        return redirect('/mggrpmie');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mggrpmie = Mggrpmie::find($id);
        $mggrpmie->delete();
        return redirect('/mggrpmie');
    }

    public function generarmie()
    {
        dd("hola a todos");
        $data = array(
            'clasificacion' => Matmie::all(),
            'cargos' => Macar::where('macars.maCarCdep', 18)->get(),
            'miembro' => Mdmie::all()

        );
        return view('mggrpmie.create', $data);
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
}
