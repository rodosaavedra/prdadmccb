<?php

namespace App\Http\Controllers;

use App\Models\Macar;
use App\Models\Macat;
use App\Models\Madep;
use App\Models\Mdfam;
use App\Models\Mdlid;
use App\Models\Mdmie;
use App\Models\Mggrp;
use App\Models\Matlid;
use App\Models\Matmie;
use App\Models\Mdmiedep;
use App\Models\Mggrpmie;
use App\Models\Apgestion;
use App\Exports\mdlidExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class MdlidController extends Controller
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
    public function lidxdep()
    {
        $modulos = session('modulos');
        // dd($modulos);
        $cont = $modulos->where('nombre', 'LIDERES')->count();

        if ($cont > 0 && Auth::check()) {
            $gestion = Apgestion::where('apgestions.estado', 1)->get();
            // $gestid = $gestion->id;
            if (!empty($gestion)) {
                foreach ($gestion as $category) {
                    $activo = $category->id;
                }
            }
            $mdlids = Mdlid::where('mdlids.mdLidGst', $activo)->join('mdmies', 'mdlids.mdLidCmie', '=', 'mdmies.mdMieCmie')
                // ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')
                // ->join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')

                ->select(
                    'mdlids.mdLidCmie',
                    'mdmies.mdMieNmie as lider',
                    'mdlids.mdLidGst'
                )
                ->distinct('mdlids.mdLidCmie')
                // ->groupByRaw('mdlids.mdLidCmie, mdmies.mdMieNmie,mdlids.mdLidGst')
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get();
            return view('mdlid.index')->with('mdlids', $mdlids);
        } else {
            $modulo = "LIDERES";
            return redirect()->route('seguridad.acceso', $modulo);
        }
    }
    public function index()
    {
        //
        $modulos = session('modulos');
      //dd($modulos);
        $cont = $modulos->where('nombre', 'LIDERES')->count();

        if ($cont > 0 && Auth::check()) {
            $data = array(
                'deptos' => Madep::all(),
                'cargos' => Macar::all(),
                'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)->orderBy('mdmies.mdMieNmie', 'asc')
                    ->get(),
                'gestion' => Apgestion::where('apgestions.estado', 1)->get()
            );
            $madeps = Madep::where('maDepbaja', '=', 0)
                ->get();
            return view('mdlid.lidxdep', $data)->with('madeps', $madeps);
        } else {
            $modulo = "LIDERES";
            return redirect()->route('seguridad.acceso', $modulo);
        }
    }
    public function create($maDepCdep)
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'deptos' => Madep::where('madeps.maDepCdep', $maDepCdep)
                ->get(),
            'cargos' => Macar::all(),
            'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'gestion' => Apgestion::where('apgestions.estado', 1)->get(),
            'dep' => Madep::where('madeps.maDepCdep', "=", $maDepCdep)
                ->first()

        );

        return view('mdlid.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $iddep = $request->get('deptos');
        $estadoBaja = $request->get('mdLidBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoActi = $request->get('mdLidActi');
        $estadoa = (isset($estadoActi)) ? 1 : 0;
        $mdlids = new Mdlid();

        // $mdlids->mdLidClid = $request->get('mdLidClid');
        $mdlids->mdLidCmie = $request->get('mdLidCmie');
        $mdlids->mdLidCcar = $request->get('mdLidCcar');
        $mdlids->mdLidGst = $request->get('mdLidGst');
        $mdlids->mdLidCurGrp = $request->get('mdLidCurGrp');
        $mdlids->mdLidNotas = $request->get('mdLidNotas');
        // $mdlids->mdLidBaja = $request->get('mdLidBaja');
        // $mdlids->mdLidActi = $request->get('mdLidActi');
        $mdlids->mdLidBaja = $estadob;
        $mdlids->mdLidActi = $estadoa;

        $mdlids->save();
        //**actualizar el ultimo registro en la  tabla en la columan id */
        $idcmie = $mdlids->mdLidClid;
        $mdpers1 = Mdlid::find($idcmie);
        $mdpers1->id = $idcmie;
        $mdpers1->save();
        return redirect('/mdlid/' . $iddep . '/edit')->with('createdcar', 'ok');
        //return redirect('/mdlid')->with('created', 'ok');
    }
    public function storecar(Request $request)
    {
        $estado = 1;
        $iddep = $request->get('mdLidCmie');
        $mdlid = new Mdlid();
        $mdlid->mdLidCcar = $request->get('mdLidCcar');
        $mdlid->mdLidCmie = $request->get('mdLidCmie');
        $mdlid->mdLidGst = $request->get('mdLidGst');
        $mdlid->mdLidCurGrp = $request->get('mdLidCurGrp');
        $mdlid->mdLidNotas = $request->get('mdLidNotas');
        $mdlid->mdLidActi = $estado;

        $mdlid->save();
        return redirect('/edit_ld/' . $iddep)->with('createdLid', 'ok');
        //return redirect('/mdmiedep')->with('created', 'ok');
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
        $ldata = Apgestion::where('apgestions.estado', '=', 1)->first();
        //'deptos' => Madep::where('madeps.maDepCdep', '=', $id)->get(),
        $gestion = $ldata->id;
        $data = array(
            'deptos' => Madep::where('madeps.maDepBaja', '=', 0)->get(),
            'cargos' => Macar::where('macars.maCarCdep', $id),
            'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'tlideres' => Matlid::all(),
            'gestion' => Apgestion::where('apgestions.estado', '=', 1)->get(),
            'datalids' => Mdlid::where('mdlids.mdLidGst', $gestion)
                ->join('mdmies', 'mdlids.mdLidCmie', '=', 'mdmies.mdMieCmie')
                ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')
                ->join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')
                ->where('madeps.maDepCdep', '=', $id)
                ->orderBy('mdmies.mdMieNmie', 'asc')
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
                ->get()
        );

        $madep = Madep::where('madeps.maDepCdep', $id)
            ->select(
                'madeps.maDepCdep',
                'madeps.maDepNdep',
                'madeps.maDepFini',
                'madeps.maDepCant',
                'madeps.maDepObs',
                'madeps.maDepTdep',
                'madeps.maDepLun',
                'madeps.maDepMar',
                'madeps.maDepMie',
                'madeps.maDepJue',
                'madeps.maDepVie',
                'madeps.maDepSab',
                'madeps.maDepDom',
                'madeps.maDepDiar',
                'madeps.maDepedu',
                'madeps.maDepbaja'
            )
            ->first();

        return view('mdlid.edit', $data)->with('madep', $madep);
    }
    public function editlid(Request $request)
    {

        $macar = Mdlid::where('mdlids.mdLidClid', $request->id)
            ->join('mdmies', 'mdlids.mdLidCmie', '=', 'mdmies.mdMieCmie')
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
                'madeps.maDepCdep',
                'mdmies.mdMieNmie as lider',
                'macars.maCarNom as cargo',
                'madeps.maDepNdep as depto'
            )

            ->first();


        return response()->json($macar);
        //return view('madep.editmie', $data)->with('mdmie', $mdmie);

    }
    public function editld($id)
    {
        // dd($id);
        $ldmie = Mdmie::find($id);
        $idpari = $ldmie->mdMieCfam;
        $ldata = Apgestion::where('apgestions.estado', '=', 1)->first();
        //'deptos' => Madep::where('madeps.maDepCdep', '=', $id)->get(),
        $gestion = $ldata->id;
        $data = array(
            'familia' => Mdfam::where('mdfams.mdFamBaja', '=', 0)->get(),
            'mggrpmies' => Mggrpmie::where('mggrpmies.mgGrpMieBaja', '=', 0)
                ->join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mgGrpId')
                ->where('mggrpmies.mgGrpMieCmie', '=', $id)->get(),
            'clasificacion' => Macat::all(),
            'deptos' => Madep::where('madeps.maDepBaja', '=', 0)->get(),
            'cargos' => Macar::where('macars.maCarCdep', $id),
            'cargosgrp' => Macar::where('macars.maCarCdep', 18)->get(),
            'clasificacion' => Matmie::all(),
            'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'tlideres' => Matlid::all(),
            'gestion' => Apgestion::where('apgestions.estado', '=', 1)->get(),
            'datosparen' => Mdmie::where('mdMieCfam', '=', $idpari)
                ->select(
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'mdmies.mdMieEciv',
                    'mdmies.mdMieParen'
                )->get(),
            'datalids' => Mdlid::where('mdlids.mdLidGst', $gestion)
                ->where('mdlids.mdLidCmie', '=', $id)
                ->join('mdmies', 'mdlids.mdLidCmie', '=', 'mdmies.mdMieCmie')
                ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')
                ->join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')
                ->orderBy('madeps.maDepNdep', 'asc')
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
                ->get(),
            'mdmiedep' => Mdmiedep::where('mdmiedeps.mdMieDepCmie', $id)->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
                ->join('madeps', 'mdmiedeps.mdMieDepCdep', '=', 'madeps.maDepCdep')
                ->orderBy('mdmies.mdMieNmie', 'ASC')
                ->select(
                    'mdmiedeps.id',
                    'mdmiedeps.mdMieDepCdep',
                    'mdmiedeps.mdMieDepCmie',
                    'mdmiedeps.mdMieDepTmie',
                    'mdmiedeps.mdMieDepNotas',
                    'mdmiedeps.mdMieDepBaja',
                    'mdmies.mdMieNmie as persona',
                    'madeps.maDepNdep as depto'
                )
                ->get(),
            'grupos' => Mggrp::where('mggrps.mgGrpStatus', '=', 1)
                ->orderBy('mggrps.mgGrpId', 'ASC')->get()
        );

        $mdmies = Mdmie::where('mdmies.mdMieCmie', $id)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->join('mdfams', 'mdmies.mdMieCfam', '=', 'mdfams.mdFamCfam')
            ->select(
                'mdmies.mdMieCmie',
                'mdmies.mdMieNmie',
                'mdmies.mdMieDir',
                'mdmies.mdMieTelf',
                'mdmies.mdMieEciv',
                'mdmies.mdMieCPer',
                'mdmies.mdMieCI',
                'mdmies.mdMieSexo',
                'mdmies.mdMieFnac',
                'mdmies.mdMieLnac',
                'mdmies.mdMieFConv',
                'mdmies.mdMieLConv',
                'mdmies.mdMieFBau',
                'mdmies.mdMieLBau',
                'mdmies.mdMieHabLen',
                'mdmies.mdMieBauES',
                'mdmies.mdMieClas',
                'mdmies.mdMieCfam',
                'mdmies.mdMieObs',
                'mdmies.mdMieBaja',
                'mdmies.mdMieEmail',
                'mdmies.mdMieParen',
                'macats.maCatNcat as clasificacion',
                'mdfams.mdFamDfam as familia'
            )
            ->first();

        return view('mdlid.editld', $data)->with('mdmie', $mdmies);
        // return response()->json($macar);
        //return view('madep.editmie', $data)->with('mdmie', $mdmie);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $mdLidClid)
    {
        // dd($request->get('lmdLidClid'));
        $id = $request->get('lmdLidCmie'); //codigo mie
        $estadoBaja = $request->get('lmdLidBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoacti = $request->get('lmdLidActi');
        $estadoa = (isset($estadoacti)) ? 1 : 0;
        $mdlid = Mdlid::find($request->get('lmdLidClid'));

        $mdlid->mdLidCmie = $request->get('lmdLidCmie');
        $mdlid->mdLidCcar = $request->get('lmdLidCcar');
        $mdlid->mdLidGst = $request->get('lmdLidGst');
        $mdlid->mdLidCurGrp = $request->get('lmdLidCurGrp');
        $mdlid->mdLidNotas = $request->get('lmdLidNotas');
        $mdlid->mdLidBaja = $estadob;
        $mdlid->mdLidActi = $estadoa;

        $mdlid->save();
        return redirect('/edit_ld/' . $id)->with('updatecar', 'ok');
        //   return redirect('/mdlid')->with('update', 'ok');
    }
    public function updatelid(Request $request, $mdLidClid)
    {
        //dd($request->get('lmdLidClid'));
        $iddep = $request->get('ldeptos'); //codigodedepartamento
        $estadoBaja = $request->get('lmdLidBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoacti = $request->get('lmdLidActi');
        $estadoa = (isset($estadoacti)) ? 1 : 0;
        $mdlid = Mdlid::find($request->get('lmdLidClid'));

        $mdlid->mdLidCmie = $request->get('lmdLidCmie');
        $mdlid->mdLidCcar = $request->get('lmdLidCcar');
        $mdlid->mdLidGst = $request->get('lmdLidGst');
        $mdlid->mdLidCurGrp = $request->get('lmdLidCurGrp');
        $mdlid->mdLidNotas = $request->get('lmdLidNotas');
        $mdlid->mdLidBaja = $estadob;
        $mdlid->mdLidActi = $estadoa;

        $mdlid->save();

        return redirect('/mdlid/' . $iddep . '/edit')->with('updatecar', 'ok');
    }
    public function updatemie(Request $request, $mdMieCmie)
    {
        $estadoBaja = $request->get('lmdMieBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoHL = $request->get('lmdMieHabLen');
        $estadohl = (isset($estadoHL)) ? 1 : 0;
        $estadoBES = $request->get('lmdMieBauES');
        $estadobes = (isset($estadoBES)) ? 1 : 0;

        $mdmies = Mdmie::find($mdMieCmie);
        // $mdmie->mdMieCmie = $request->get('mdMieCmie');
        $mdmies->mdMieNmie = $request->get('lmdMieNmie');

        if ($request->get('lmdMieDir')) {
            $mdmies->mdMieDir = $request->get('lmdMieDir');
        }
        if ($request->get('lmdMieTelf')) {
            $mdmies->mdMieTelf = $request->get('lmdMieTelf');
        }
        // $mdmie->mdMieCPer = $request->get('mdMieCPer');
        if ($request->get('lmdMieCI')) {
            $mdmies->mdMieCI = $request->get('lmdMieCI');
        }
        if ($request->get('lmdMieSexo')) {
            $mdmies->mdMieSexo = $request->get('lmdMieSexo');
        }

        if ($request->get('lmdMieFnac')) {
            $mdmies->mdMieFnac = $request->get('lmdMieFnac');
        }
        if ($request->get('lmdMieLnac')) {
            $mdmies->mdMieLnac = $request->get('lmdMieLnac');
        }
        if ($request->get('lmdMieFConv')) {
            $mdmies->mdMieFConv = $request->get('lmdMieFConv');
        }
        if ($request->get('lmdMieFBau')) {
            $mdmies->mdMieLConv = $request->get('lmdMieLConv');
        }
        if ($request->get('lmdMieFBau')) {
            $mdmies->mdMieFBau = $request->get('lmdMieFBau');
        }
        if ($request->get('lmdMieLBau')) {
            $mdmies->mdMieLBau = $request->get('lmdMieLBau');
        }
        if ($request->get('lmdMieObs')) {
            $mdmies->mdMieObs = $request->get('lmdMieObs');
        }
        if ($request->get('lmdMieEmail')) {
            $mdmies->mdMieEmail = $request->get('lmdMieEmail');
        }
        $mdmies->mdMieClas = $request->get('lmdMieClas');
        $mdmies->mdMieCfam = $request->get('lmdMieCfam');
        $mdmies->mdMieParen = $request->get('lmdMieParen');
        $mdmies->mdMieHabLen = $estadohl;
        $mdmies->mdMieBauES = $estadobes;
        $mdmies->mdMieBaja = $estadob;
        $mdmies->save();
        return redirect('/edit_ld/' . $mdMieCmie)->with('updatecar', 'ok');
        //return redirect('/mdmie')->with('update', 'ok');
    }
    public function updatedep(Request $request, $maDepCdep)
    {
        // dd($maDepCdep);
        $lun = $request->get('maDepLun');
        $mar = $request->get('maDepMar');
        $mie = $request->get('maDepMie');
        $jue = $request->get('maDepJue');
        $vie = $request->get('maDepVie');
        $sab = $request->get('maDepSab');
        $dom = $request->get('maDepDom');
        $diar = $request->get('maDepDiar');
        $edu = $request->get('maDepedu');
        $baja = $request->get('maDepbaja');
        $estadolun = (isset($lun)) ? 1 : 0;
        $estadomar = (isset($mar)) ? 1 : 0;
        $estadomie = (isset($mie)) ? 1 : 0;
        $estadojue = (isset($jue)) ? 1 : 0;
        $estadovie = (isset($vie)) ? 1 : 0;
        $estadosab = (isset($sab)) ? 1 : 0;
        $estadodom = (isset($dom)) ? 1 : 0;
        $estadodiar = (isset($diar)) ? 1 : 0;
        $estadoedu = (isset($edu)) ? 1 : 0;
        $estadobaja = (isset($baja)) ? 1 : 0;
        $iddep = $request->get('maDepCdep');
        $madeps = Madep::find($maDepCdep);
        $madeps->maDepNdep = $request->get('maDepNdep');
        $madeps->maDepFini = $request->get('maDepFini');
        $madeps->maDepCant = $request->get('maDepCant');
        $madeps->maDepObs = $request->get('maDepObs');
        $madeps->maDepTdep = $request->get('maDepTdep');
        $madeps->maDepLun = $estadolun;
        $madeps->maDepMar = $estadomar;
        $madeps->maDepMie = $estadomie;
        $madeps->maDepJue = $estadojue;
        $madeps->maDepVie = $estadovie;
        $madeps->maDepSab = $estadosab;
        $madeps->maDepDom = $estadodom;
        $madeps->maDepDiar = $estadodiar;
        $madeps->maDepedu = $estadoedu;
        $madeps->maDepbaja = $estadobaja;
        $madeps->save();
        return redirect('/mdlid/' . $iddep . '/edit')->with('updatedep', 'ok');
        // return redirect('/madep/' . $iddep . '/edit')->with('update', 'ok');
        // return redirect('/madep')->with('update', 'ok');
    }
    public function updatelidxcar(Request $request, $mdLidClid)
    {
        //dd($request->get('lmdLidClid'));
        //  dd($mdLidClid);
        $id = $request->get('lmdLidCmie'); //codigodedepartamento
        $estadoBaja = $request->get('lmdLidBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoacti = $request->get('lmdLidActi');
        $estadoa = (isset($estadoacti)) ? 1 : 0;
        $mdlid = Mdlid::find($request->get('lmdLidClid'));

        $mdlid->mdLidCmie = $request->get('lmdLidCmie');
        $mdlid->mdLidCcar = $request->get('lmdLidCcar');
        $mdlid->mdLidGst = $request->get('lmdLidGst');
        $mdlid->mdLidCurGrp = $request->get('lmdLidCurGrp');
        $mdlid->mdLidNotas = $request->get('lmdLidNotas');
        $mdlid->mdLidBaja = $estadob;
        $mdlid->mdLidActi = $estadoa;

        $mdlid->save();

        return redirect('/edit_ld/' . $id)->with('updatecar', 'ok');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Mdlid::where('mdLidClid', '=', $id)
            ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')->first();
        $iddep = $data->maCarCdep;
        $mdlid = Mdlid::find($id);
        $mdlid->delete();
        return redirect('/mdlid/' . $iddep . '/edit')->with('deleted', 'ok');
    }
    public function destroylid($id)
    {
        $data = Mdlid::where('mdLidClid', '=', $id)
            ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')->first();
        $idmie = $data->mdLidCmie;
        $mdlid = Mdlid::find($id);
        $mdlid->delete();
        return redirect('/edit_ld/' . $idmie)->with('deleted', 'ok');
    }
    public function buscarLideres(Request $request)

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

    public function cargosAjax($id)
    {
        if ($id > 0) {
            $cargos = maCar::where("maCarCdep", $id)->get();
        } else {
            $cargos = maCar::All();
        }
        return $cargos;
    }
    public function mdlidExport(Request $request, $depto, $gestion, $opc, $solodepto, $orden)
    {

        $estado = (isset($solodepto)) ? 1 : 0;
        if ($estado == 'on') {
            $cdep = $depto;
        } else {
            $cdep = 0;
        }

        if ($request->isMethod('get')) {
            $data = array(
                'depto' => $depto,
                'gestion' => $gestion,
                'opc' => $opc,
                'cdep' => $cdep,
                'orden' => $orden
            );
            // echo("<script>console.log('datos de consulta mdmiecontroler: ".json_encode($data)."');</script>");
        }

        return (new MdlidExport($data))->download('lideres.xlsx');
    }

    public function estadoMdlidacti(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("idLider");
            $mggrps = Mdlid::find($id);
            $mggrps->mdLidActi = $request->input('estadoActivo');
            $mggrps->save();
            $id = $mggrps->mdLidCmie;
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/mdmie/' . $id . '/edit')->with('update', 'ok');
    }
    public function estadoMdlidbaja(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("idLider");
            $mggrps = Mdlid::find($id);
            $mggrps->mdLidBaja = $request->input('estadoBaja');
            $mggrps->save();
            $id = $mggrps->mdLidCmie;
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/mdmie/' . $id . '/edit')->with('update', 'ok');
    }
}
