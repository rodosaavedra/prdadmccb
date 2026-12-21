<?php

namespace App\Http\Controllers;

//use auth;
use Cron\MonthField;
use App\Models\Macar;
use App\Models\Macat;
use App\Models\Madep;
use App\Models\Mdfam;
use App\Models\Mdlid;
use App\Models\Mdmie;
use App\Models\Mggrp;
use App\Models\Diezmo;
use App\Models\Matlid;
use App\Models\Matmie;
use App\Models\Profes;
use App\Models\Mdmiedep;
use App\Models\Mggrpmie;
use App\Models\Apgestion;
use App\Exports\FamExport;
use App\Exports\MdmieExport;
use App\Imports\MdmieImport;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use JeroenNoten\LaravelAdminLte\Components\Form\Select;

class MdmieController extends Controller
{
    //
    public $fecha_inicio = "";
    public $fecha_fin = "";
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
        $modulos = session('modulos');
        //  dd($modulos);
        $cont = $modulos->where('nombre', 'FAMILIAS')->count();

        if ($cont > 0 && Auth::check()) {
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::where('mdfams.mdFamBaja', '=', '0')
                ->orderBy('mdfams.mdFamDfam', 'asc')
                ->get()
        );
        // $mdmies = Mdmie::all();
        $mdmies = Mdmie::where('mdmies.mdMieBaja', 0)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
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
                'mdmies.imagen',
                'mdmies.mdMieParen',
                'macats.maCatNcat as clasificacion',
                'mdfams.mdFamDfam as familia'
            )
            ->get();
        return view('mdmie.index', $data)->with('mdmies', $mdmies);
    } else {
        $modulo = "GESTION DE MEMBRESIA";
        return redirect()->route('seguridad.acceso', $modulo);
    }
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::all(),
            'profes' => Profes::all(),
            'codmie' => Mdmie::max('mdMieCmie'),
            'deptos' => Madep::where('madeps.maDepBaja', '=', 0)->get(),
            'cargosgrp' => Macar::where('macars.maCarCdep', 18)->get(),
            'clasifica' => Matmie::all(),
            'profes' => Profes::all(),
            'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'tlideres' => Matlid::all(),
            'gestion' => Apgestion::where('apgestions.estado', '=', 1)->get(),
            'grupos' => Mggrp::where('mggrps.mgGrpStatus', '=', 1)
                ->orderBy('mggrps.mgGrpId', 'ASC')->get()

        );

        return view('mdmie.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'mdMieNmie' => 'required',
            'mdMieEciv' => 'required',
            'mdMieClas' => 'required',
            'mdMieCfam' => 'required',
            'mdMieParen' => 'required',
        ]);

        if (Auth::check()) {
            $mdmies = new Mdmie();
            /**prepara almacenamienot de la imagen */
            /*=============================================
				VALIDAR IMAGEN
				=============================================*/

            $ruta = "vistas/img/productos/default/anonymous.png";

            if ($request->hasFile('nuevaImagen')) {
                $nuevaImagen = $request->file('nuevaImagen');
                list($ancho, $alto) = getimagesize($nuevaImagen->getPathname());

                $nuevoAncho = 500;
                $nuevoAlto = 500;

                /*=============================================
                    CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
                    =============================================*/

                $directorio = "vistas/img/productos/" . $request->input("mdMieCmie");

                if (!file_exists($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                /*=============================================
                    DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
                    =============================================*/

                if ($nuevaImagen->getClientOriginalExtension() == "jpg" || $nuevaImagen->getClientOriginalExtension() == "jpeg") {

                    /*=============================================
                        GUARDAMOS LA IMAGEN EN EL DIRECTORIO
                        =============================================*/

                    $aleatorio = mt_rand(100, 999);

                    $ruta = "vistas/img/productos/" . $request->input("mdMieCmie") . "/" . $aleatorio . ".jpg";

                    $origen = imagecreatefromjpeg($nuevaImagen->getPathname());

                    $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

                    imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

                    imagejpeg($destino, $ruta);
                }

                if ($nuevaImagen->getClientOriginalExtension() == "png") {

                    /*=============================================
                        GUARDAMOS LA IMAGEN EN EL DIRECTORIO
                        =============================================*/

                    $aleatorio = mt_rand(100, 999);

                    $ruta = "vistas/img/productos/" . $request->input("mdMieCmie") . "/" . $aleatorio . ".png";

                    $origen = imagecreatefrompng($nuevaImagen->getPathname());

                    $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

                    imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

                    imagepng($destino, $ruta);
                }
            }
            $mdmies->imagen = $ruta; //guadda la direccion de la imagen
            $mdmies->mdMieCmie = $request->get('mdMieCmie');
            $mdmies->mdMieNmie = strtoupper(trim($request->mdMieNmie));

            if ($request->mdMieEciv) {
                $mdmies->mdMieEciv = $request->mdMieEciv;
            }

            //  $mdmies->mdMieCPer = $request->get('mdMieCPer');

            if ($request->mdMieClas) {
                $mdmies->mdMieClas = $request->mdMieClas;
            }
            if ($request->mdMieCfam) {
                $mdmies->mdMieCfam = $request->mdMieCfam;
            }
            if ($request->mdMieParen) {
                $mdmies->mdMieParen = strtoupper(trim($request->mdMieParen));
            }
            if ($request->mdMieDir) {
                $mdmies->mdMieDir = strtoupper(trim($request->mdMieDir));
            }
            if ($request->mdMieTelf) {
                $mdmies->mdMieTelf = $request->mdMieTelf;
            }
            if ($request->mdMieSexo) {
                $mdmies->mdMieSexo = $request->mdMieSexo;
            }
            if ($request->mdMieCI) {
                $mdmies->mdMieCI = $request->mdMieCI;
            }
            if ($request->mdMieFnac) {
                $mdmies->mdMieFnac = $request->mdMieFnac;
            }
            if ($request->mdMieLnac) {
                $mdmies->mdMieLnac = strtoupper(trim($request->mdMieLnac));
            }
            if ($request->mdMieFConv) {
                $mdmies->mdMieFConv = $request->mdMieFConv;
            }
            if ($request->mdMieLConv) {
                $mdmies->mdMieLConv = strtoupper(trim($request->mdMieLConv));
            }
            if ($request->mdMieFBau) {
                $mdmies->mdMieFBau = $request->mdMieFBau;
            }
            if ($request->mdMieLBau) {
                $mdmies->mdMieLBau = strtoupper(trim($request->mdMieLBau));
            }
            if ($request->mdMieObs) {
                $mdmies->mdMieObs = strtoupper(trim($request->mdMieObs));
            }
            if ($request->mdMieEmail) {
                $mdmies->mdMieEmail = $request->mdMieEmail;
            }

            $mdmies->mdMieBauAgua = $request->mdMieBauAgua;
            $mdmies->mdMieBauES = $request->mdMieBauES;
            $mdmies->mdMieHabLen = $request->mdMieHabLen;
            if ($request->mdMieTipocasa) {
                $mdmies->mdMieTipocasa = $request->mdMieTipocasa;
            }


            if ($request->mdMieExt) {
                $mdmies->mdMieExt = $request->mdMieExt;
            }

            if ($request->mdMieConyu) {
                $mdmies->mdMieConyu = strtoupper(trim($request->mdMieConyu));
            }

            if ($request->mdMieEdad) {
                $mdmies->mdMieEdad = $request->mdMieEdad;
            }
            /*** */
            if ($request->mdMieNivel) {
                $mdmies->mdMieNivel = $request->mdMieNivel;
            }

            if ($request->mdMieProf) {
                $mdmies->mdMieProf = $request->mdMieProf;
            }

            if ($request->mdMieOcup) {
                $mdmies->mdMieOcup = strtoupper(trim($request->mdMieOcup));
            }

            if ($request->mdMieFini) {
                $mdmies->mdMieFini = $request->mdMieFini;
            }
            if ($request->mdMieProce) {
                $mdmies->mdMieProce = strtoupper(trim($request->mdMieProce));
            }
            $carta = (isset($mdMieCarta)) ? 1 : 0;
            $mdmies->mdMieCarta = $carta;

            if ($request->mdMieRetiant) {
                $mdmies->mdMieRetiant = strtoupper(trim($request->mdMieRetiant));
            }
            if ($request->mdMieRecom) {
                $mdmies->mdMieRecom = strtoupper(trim($request->mdMieRecom));
            }
            if ($request->mdMieOtros) {
                $mdmies->mdMieOtros = strtoupper(trim($request->mdMieOtros));
            }
            //$mdmies->mdMieLBau = $request->get('mdMieLBau');
            $mdmies->mdMieBaja = 0;
            $mdmies->save();
            //**actualizar el ultimo registro en la  tabla en la columan id */
            $idcmie = $mdmies->mdMieCmie;
            $mdpers1 = Mdmie::find($idcmie);
            $mdpers1->id = $idcmie;
            $mdpers1->save();
            //debe iralasecciondegruposfamiliarparaveracual pertenece
            // return redirect('/mdmie')->with('created', 'ok');
            // return redirect()->route('logistica.edit', $cartaporte);
            return redirect()->route('mdmie.index')->with('created', 'ok');
        }
    }

    public function storefam(Request $request)
    {
        $estadoBaja = $request->get('mdFamBaja');
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $idmie = $request->get('mdMieCmie');
        $mdfams = new MdFam();

        //  $mdfams->MdFamCfam = $request->get('MdFamCfam');
        $mdfams->mdFamDfam = $request->get('mdFamDfam');
        $mdfams->mdFamPadre = $request->get('mdFamPadre');
        $mdfams->mdFamMadre = $request->get('mdFamMadre');
        $mdfams->mdFamDir = $request->get('mdFamDir');
        $mdfams->mdFamTelf = $request->get('mdFamTelf');
        $mdfams->mdFamNotas = $request->get('mdFamNotas');
        $mdfams->mdFamBaja = $estado;
        $mdfams->save();
        //**actualizar el ultimo registro en la  tabla en la columan id */
        $idcmie = $mdfams->mdFamCfam;
        $mdpers1 = Mdfam::find($idcmie);
        $mdpers1->id = $idcmie;
        $mdpers1->save();
        //return redirect('/mdfam');
        return redirect('/mdmie/' . $idmie . '/edit')->with('creado', 'ok');
        //return response()->json(['success' => true]);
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
        return redirect('/mdmie/' . $iddep . '/edit')->with('createdcar', 'ok');
        //return redirect('/mdmiedep')->with('created', 'ok');
    }
    public function storedep(Request $request)
    {

        $estado =  0;
        $iddep = $request->get('mdMieDepCmie');
        $mdmiedeps = new Mdmiedep();

        $mdmiedeps->mdMieDepCdep = $request->get('mdMieDepCdep');
        $mdmiedeps->mdMieDepCmie = $request->get('mdMieDepCmie');
        $mdmiedeps->mdMieDepTmie = $request->get('mdMieDepTmie');
        $mdmiedeps->mdMieDepNotas = $request->get('mdMieDepNotas');
        $mdmiedeps->mdMieDepBaja = $estado;

        $mdmiedeps->save();
        return redirect('/mdmie/' . $iddep . '/edit')->with('createdcar', 'ok');
        //return redirect('/mdmiedep')->with('created', 'ok');
    }
    public function storegrp(Request $request)
    {
        $estadoBaja = $request->get('mgGrpMieBaja');
        $estadoBauES = $request->get('mgGrpMieBauES');
        $estadoBauAgua = $request->get('mgGrpMieBauAgua');
        $estadoBa = (isset($estadoBauAgua)) ? 1 : 0;
        $estadoBe = (isset($estadoBauES)) ? 1 : 0;
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $idgrp = $request->get('mgGrpMieCmie');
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
        return redirect('/mdmie/' . $idgrp . '/edit')->with('createdcar', 'ok');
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
    public function edit(Mdmie $mdmie)
    {
        $ldata = Apgestion::where('apgestions.estado', '=', 1)->first();
        //'deptos' => Madep::where('madeps.maDepCdep', '=', $id)->get(),
        $gestion = $ldata->id;
        // $ldmie = Mdmie::where('mdmies.mdMieCmie', '=', $id)->first();
        // $ldmie = Mdmie::find($mdmie->mdMieCmie);
        //$idpari = $ldmie->mdMieCfam;
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::where('mdfams.mdFamBaja', '=', '0')
                ->orderBy('mdfams.mdFamDfam', 'asc')
                ->get(),
            'mggrpmies' => Mggrpmie::where('mggrpmies.mgGrpMieBaja', '=', 0)
                ->join('mggrps', 'mggrpmies.mgGrpMieCgrp', '=', 'mggrps.mgGrpId')
                ->where('mggrpmies.mgGrpMieCmie', '=', $mdmie->mdMieCmie)
                ->select(
                    'mggrps.mgGrpId',
                    'mggrps.mgGrpNomb',
                    'mggrpmies.mgGrpMieCargo',
                    'mggrpmies.mgGrpMieClas',
                    'mggrpmies.id'
                )->get(),
            'deptos' => Madep::where('madeps.maDepBaja', '=', 0)->get(),
            'cargos' => Macar::where('macars.maCarCdep', $mdmie->mdMieCmie),
            'cargosgrp' => Macar::where('macars.maCarCdep', 18)->get(),
            'clasifica' => Matmie::all(),
            'profes' => Profes::all(),
            'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'tlideres' => Matlid::all(),
            'gestion' => Apgestion::where('apgestions.estado', '=', 1)->get(),
            'datosparen' => Mdmie::where('mdMieCfam', '=', $mdmie->mdMieCfam)
                ->select(
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'mdmies.mdMieEciv',
                    'mdmies.mdMieParen',
                    'mdmies.imagen'
                )->get(),
            'datalids' => Mdlid::where('mdlids.mdLidGst', $gestion)
                ->where('mdlids.mdLidCmie', '=', $mdmie->mdMieCmie)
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
                    'madeps.maDepCdep',
                    'mdmies.mdMieNmie as lider',
                    'macars.maCarNom as cargo',
                    'madeps.maDepNdep as depto'
                )
                ->get(),
            'mdmiedep' => Mdmiedep::where('mdmiedeps.mdMieDepCmie', $mdmie->mdMieCmie)->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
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
        $mdmie = Mdmie::where('mdmies.mdMieCmie', $mdmie->mdMieCmie)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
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
                'mdmies.imagen',
                'mdmies.mdMieParen',
                'macats.maCatNcat as clasificacion',
                'mdfams.mdFamDfam as familia'
            )
            ->first();

        return view('mdmie.edit', $data)->with('mdmie', $mdmie);
    }
    public function editmie(Request $request)
    {
        //dd($request->id);
        $mdmie = Mdmie::where('mdmies.mdMieCmie', $request->id)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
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
        return response()->json($mdmie);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Mdmie $mdmie)

    {
        $request->validate([
            'mdMieNmie' => 'required',
            'mdMieEciv' => 'required',
            'mdMieClas' => 'required',
            'mdMieCfam' => 'required',
            'mdMieParen' => 'required',
        ]);
        if (Auth::check()) {
            $estadoBaja = $request->mdMieBaja;
            $estadob = (isset($estadoBaja)) ? 1 : 0;
            /*  $estadoHL = $request->mdMieHabLen;
            $estadohl = (isset($estadoHL)) ? 1 : 0;
            $estadoBES = $request->mdMieBauES;
            $estadobes = (isset($estadoBES)) ? 1 : 0; */
            $estadoBA = $request->mdMieBauAgua;
            $estadoba = (isset($estadoBA)) ? 1 : 0;
            $idmie = $request->mdMieCmie;
            $mdmies = Mdmie::find($request->mdMieCmie);
            // $mdmie->mdMieCmie = $request->get('mdMieCmie');
            /*=============================================
				VALIDAR IMAGEN
				=============================================*/

            $ruta = $request->input('imagenActual');

            if ($request->hasFile('nuevaImagen')) {
                $nuevaImagen = $request->file('nuevaImagen');

                list($ancho, $alto) = getimagesize($nuevaImagen->getPathname());

                $nuevoAncho = 500;
                $nuevoAlto = 500;

                // Crear el directorio donde se guardará la foto del usuario
                $directorio = "vistas/img/productos/" . $request->input('mdMieCmie');

                // Verificar si existe otra imagen en la base de datos
                /*   if (!empty($ruta) && $ruta != "vistas/img/productos/default/anonymous.png") {
                        unlink($ruta);
                    } else {
                        mkdir($directorio, 0755, true);
                    }
 */
                if (!File::exists($directorio)) {
                    // Si el directorio no existe, intentar crearlo
                    if (File::makeDirectory($directorio, 0755, true)) {
                        // El directorio se creó con éxito
                        // Puedes realizar otras acciones aquí si es necesario
                    } else {
                        // Hubo un problema al intentar crear el directorio
                        // Maneja el error según tus necesidades
                        return response()->json(['error' => 'No se pudo crear el directorio'], 500);
                    }
                }

                // Verificar si existe otra imagen en la base de datos
                if (!empty($ruta) && $ruta != "vistas/img/productos/default/anonymous.png") {
                    // Si existe, elimina la imagen
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                    //unlink($ruta);
                }
                // De acuerdo al tipo de imagen, aplicar las funciones correspondientes de PHP
                if ($nuevaImagen->getClientOriginalExtension() == "jpg" || $nuevaImagen->getClientOriginalExtension() == "jpeg") {
                    // Guardar la imagen en el directorio
                    $aleatorio = mt_rand(100, 999);
                    $ruta = "vistas/img/productos/" . $request->input('mdMieCmie') . "/" . $aleatorio . ".jpg";

                    $origen = imagecreatefromjpeg($nuevaImagen->getPathname());
                    $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                    imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                    imagejpeg($destino, $ruta);
                }

                if ($nuevaImagen->getClientOriginalExtension() == "png") {
                    // Guardar la imagen en el directorio
                    $aleatorio = mt_rand(100, 999);
                    $ruta = "vistas/img/productos/" . $request->input('mdMieCmie') . "/" . $aleatorio . ".png";

                    $origen = imagecreatefrompng($nuevaImagen->getPathname());
                    $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                    imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                    imagepng($destino, $ruta);
                }
            }
            $mdmies->imagen = $ruta; //guadda la direccion de la imagen
            // $mdmies->mdMieCmie = $request->get('mdMieCmie');
            $mdmies->mdMieNmie = strtoupper(trim($request->mdMieNmie));
            $mdmies->mdMieEciv = $request->mdMieEciv;
            //  $mdmies->mdMieCPer = $request->get('mdMieCPer');
            $mdmies->mdMieClas = $request->mdMieClas;
            $mdmies->mdMieCfam = $request->mdMieCfam;
            $mdmies->mdMieParen = strtoupper(trim($request->mdMieParen));

            if ($request->mdMieDir) {
                $mdmies->mdMieDir = strtoupper(trim($request->mdMieDir));
            }
            if ($request->mdMieTelf) {
                $mdmies->mdMieTelf = $request->mdMieTelf;
            }
            if ($request->mdMieSexo) {
                $mdmies->mdMieSexo = $request->mdMieSexo;
            }
            if ($request->mdMieCI) {
                $mdmies->mdMieCI = $request->mdMieCI;
            }
            if ($request->mdMieFnac) {
                $mdmies->mdMieFnac = $request->mdMieFnac;
            }
            if ($request->mdMieLnac) {
                $mdmies->mdMieLnac = strtoupper(trim($request->mdMieLnac));
            }
            if ($request->mdMieFConv) {
                $mdmies->mdMieFConv = $request->mdMieFConv;
            }
            if ($request->mdMieLConv) {
                $mdmies->mdMieLConv = strtoupper(trim($request->mdMieLConv));
            }
            if ($request->mdMieFBau) {
                $mdmies->mdMieFBau = $request->mdMieFBau;
            }
            if ($request->mdMieLBau) {
                $mdmies->mdMieLBau = strtoupper(trim($request->mdMieLBau));
            }
            if ($request->mdMieObs) {
                $mdmies->mdMieObs = strtoupper(trim($request->mdMieObs));
            }
            if ($request->mdMieEmail) {
                $mdmies->mdMieEmail = $request->mdMieEmail;
            }

            $mdmies->mdMieBauAgua = $estadoba;
            $mdmies->mdMieBauES = $request->mdMieBauES;
            $mdmies->mdMieHabLen = $request->mdMieHabLen;
            $mdmies->mdMieTipocasa = $request->mdMieTipocasa;

            if ($request->mdMieExt) {
                $mdmies->mdMieExt = $request->mdMieExt;
            }

            if ($request->mdMieConyu) {
                $mdmies->mdMieConyu = strtoupper(trim($request->mdMieConyu));
            }

            if ($request->mdMieEdad) {
                $mdmies->mdMieEdad = $request->mdMieEdad;
            }
            /*** */
            if ($request->mdMieNivel) {
                $mdmies->mdMieNivel = $request->mdMieNivel;
            }

            if ($request->mdMieProf) {
                $mdmies->mdMieProf = $request->mdMieProf;
            }

            if ($request->mdMieOcup) {
                $mdmies->mdMieOcup = strtoupper(trim($request->mdMieOcup));
            }

            if ($request->mdMieFini) {
                $mdmies->mdMieFini = $request->mdMieFini;
            }
            if ($request->mdMieProce) {
                $mdmies->mdMieProce = strtoupper(trim($request->mdMieProce));
            }
            $carta = (isset($mdMieCarta)) ? 1 : 0;
            $mdmies->mdMieCarta = $carta;

            if ($request->mdMieRetiant) {
                $mdmies->mdMieRetiant = strtoupper(trim($request->mdMieRetiant));
            }
            if ($request->mdMieRecom) {
                $mdmies->mdMieRecom = strtoupper(trim($request->mdMieRecom));
            }
            if ($request->mdMieOtros) {
                $mdmies->mdMieOtros = strtoupper(trim($request->mdMieOtros));
            }
            //$mdmies->mdMieLBau = $request->get('mdMieLBau');
            $mdmies->mdMieBaja = $estadob;
            $mdmies->save();
            // return redirect('/mdlid/' . $mdMieCmie . '/edit')->with('update', 'ok');
            //return redirect()->route('mdmie.edit',$mdmie)->with('update', 'ok');
            return redirect()->route('mdmie.index')->with('update', 'ok');
            //return redirect('/mdmie/' . $idmie . '/edit')->with('update', 'ok');
        }
        return redirect()->route('login');
    }
    public function update2(Request $request, $mdMieCmie)
    {

        $estadoBaja = $request->get('mdMieBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoHL = $request->get('mdMieHabLen');
        $estadohl = (isset($estadoHL)) ? 1 : 0;
        $estadoBES = $request->get('mdMieBauES');
        $estadobes = (isset($estadoBES)) ? 1 : 0;
        $idmie = $request->get('mdMieCmie');
        $mdmie = Mdmie::find($request->get('mdMieCmie'));
        // $mdmie->mdMieCmie = $request->get('mdMieCmie');
        $mdmie->mdMieNmie = $request->get('mdMieNmie');
        $mdmie->mdMieDir = $request->get('mdMieDir');
        $mdmie->mdMieTelf = $request->get('mdMieTelf');
        // $mdmie->mdMieCPer = $request->get('mdMieCPer');
        $mdmie->mdMieCI = $request->get('mdMieCI');
        $mdmie->mdMieSexo = $request->get('mdMieSexo');
        $mdmie->mdMieFnac = $request->get('mdMieFnac');
        $mdmie->mdMieLnac = $request->get('mdMieLnac');
        $mdmie->mdMieFConv = $request->get('mdMieFConv');
        $mdmie->mdMieLConv = $request->get('mdMieLConv');
        $mdmie->mdMieFBau = $request->get('mdMieFBau');
        $mdmie->mdMieLBau = $request->get('mdMieLBau');
        $mdmie->mdMieClas = $request->get('mdMieClas');
        $mdmie->mdMieCfam = $request->get('mdMieCfam');
        $mdmie->mdMieObs = $request->get('mdMieObs');
        $mdmie->mdMieEmail = $request->get('mdMieEmail');
        $mdmie->mdMieParen = $request->get('mdMieParen');
        $mdmie->mdMieHabLen = $estadohl;
        $mdmie->mdMieBauES = $estadobes;
        $mdmie->mdMieBaja = $estadob;
        $mdmie->save();
        // return redirect('/mdlid/' . $mdMieCmie . '/edit')->with('update', 'ok');
        // return redirect()->route('logistica.listado');
        return redirect('/mdmie/' . $idmie . '/edit')->with('update', 'ok');
    }
    public function updateLine(Request $request, $mdMieCmie)
    {
        // dd($request->mdMieCmie);
        $estadoBaja = $request->get('mdMieBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $mdmie = Mdmie::find($request->get('mdMieCmie')); //mdFamDfam

        //$mdmie->mdMieCmie = $request->get('mdMieCmie');
        $mdmie->mdMieNmie = $request->get('mdMieNmie');
        $mdmie->mdMieDir = $request->get('mdMieDir');
        $mdmie->mdMieTelf = $request->get('mdMieTelf');
        $mdmie->mdMieCI = $request->get('mdMieCI');
        $mdmie->mdMieFnac = $request->get('mdMieFnac');
        $mdmie->mdMieFConv = $request->get('mdMieFConv');
        $mdmie->mdMieFBau = $request->get('mdMieFBau');
        $mdmie->mdMieClas = $request->get('mdMieClas');
        $mdmie->mdMieCfam = $request->get('mdMieCfam');
        $mdmie->mdMieParen = $request->get('mdMieParen');
        $mdmie->mdMieBaja = $estadob;
        $mdmie->save();

        return redirect('/mdmie')->with('updateLine', 'ok');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mdmie = Mdmie::find($id);
        $mdmie->delete();
        return redirect('/mdmie')->with('deleted', 'ok');
    }
    public function destroylid($id)
    {
        $data = Mdlid::where('mdLidClid', '=', $id)
            ->join('macars', 'mdlids.mdLidCcar', '=', 'macars.maCarCcar')->first();
        $idmie = $data->mdLidCmie;
        $mdlid = Mdlid::find($id);
        $mdlid->delete();
        return redirect('/mdmie/' . $idmie . '/edit')->with('deletedlid', 'ok');
    }
    public function destroydep($id)
    {
        $data = MdMieDep::where('id', '=', $id)->first();
        $idmie = $data->mdMieDepCmie;
        $mdlid = Mdmiedep::find($id);
        $mdlid->delete();
        return redirect('/mdmie/' . $idmie . '/edit')->with('deletedlid', 'ok');
    }
    public function destroygrp($id)
    {
        $data = Mggrpmie::where('id', '=', $id)->first();
        // echo ("<script>console.log('respuesta data: " . json_encode($data) . "');</script>");
        $idmie = $data->mgGrpMieCmie;
        $mdlid = Mggrpmie::find($id);
        $mdlid->delete();
        return redirect('/mdmie/' . $idmie . '/edit')->with('deletedlid', 'ok');
    }
    public function buscarFamilias(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Mdfam::select("mdFamCfam", "mdFamDfam")

                ->where('"mdFamDfam', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
    public function buscarParientes(Request $request)
    {
        $idfam = $request->post('data');
        $datosparen = Mdmie::where('mdMieCfam', '=', $idfam)
            ->select(
                'mdmies.imagen',
                'mdmies.mdMieNmie',
                'mdmies.mdMieEciv',
                'mdmies.mdMieParen',
                'mdmies.mdMieCmie'
            )->get();
        return response()->json($datosparen);
        //return datatables()->of($datosparen)->toJson();
    }
    public function repocumple()
    {

        return view('mdmie.repocumple');
    }
    public function getcumples(Request $request)
    {
        //echo ("<script>console.log('PHP en getcumples ');</script>");
        $mes = '01';
        $dedia = '20';
        $adia = '30';
        $cumples = Mdmie::where('mdMieBaja', 0)
            ->whereMonth('month(mdMieFnac)', $mes)
            ->whereDay('mdMieFnac', '<=', $dedia)
            ->whereDay('mdMieFnac', '>=', $adia)
            ->select('mdMieCmie', 'mdMieNmie', 'mdMieFnac')
            ->get();

        $cumples = Mdmie::where('mdMieBaja', 0);
        return datatables()->of($cumples)->toJson();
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
            // var_dump($mes . '-' . $dedia . '-' . $adia);
        }
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function mdmieImport(Request $request)
    {
        Excel::import(new MdmieImport, $request->file('file')->store('temp'));
        return back();
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function mdmieExport(Request $request, $tipo, $sexo, $clasif, $baja)
    {
        if ($baja == 'activo') {
            $lbaja = 0;
        } else {
            $lbaja = 0;
        }
        if ($request->isMethod('get')) {
            $data = array(
                'nBaja' => $lbaja,
                'tipo_mie' => $tipo,
                'sexo' => $sexo,
                'clasf' => $clasif

            );
            // echo("<script>console.log('datos de consulta mdmiecontroler: ".json_encode($data)."');</script>");
        }

        return (new MdmieExport($data))->download('membresiagral.xlsx');
        //return Excel::download(new MdmieExport, 'membresiagral.xlsx');
        //  return Excel::download(new MdmieExport($data), "membresiagral.xlsx");
    }
    public function famExport(Request $request, $tipo, $fam, $grupo)
    {
        if ($grupo == 'activo') {
            $lg = 0;
        } else {
            $lg = 0;
        }
        if ($request->isMethod('get')) {
            $data = array(
                'tipo_mie' => $tipo,
                'fam' => $fam,
                'grupo' => $lg

            );
            // echo("<script>console.log('datos de consulta mdmiecontroler: ".json_encode($data)."');</script>");
        }

        return (new FamExport($data))->download('membresiafam.xlsx');
    }

    public function get_mie()
    {

        if (request()->ajax()) {
            $term = request()->term;

            $check_enable_stock = true;
            if (isset(request()->check_enable_stock)) {
                $check_enable_stock = filter_var(request()->check_enable_stock, FILTER_VALIDATE_BOOLEAN);
            }

            if (empty($term)) {
                return json_encode([]);
            }

            // $business_id = request()->session()->get('user.id');

            $q = Mdmie::join('mdmies', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
                ->where(function ($query) use ($term) {
                    $query->where('nro_dzmo', 'like', '%' . $term . '%');
                    $query->orWhere('mdmies.mdMieNmie', 'like', '%' . $term . '%');
                    $query->orWhere('mdmies.mdMieCmie', 'like', '%' . $term . '%');
                })
                ->select(
                    'nro_dzmo',
                    'mdmies.mdMieCmie',
                    'mdmies.mdMieNmie',
                    'gestion',
                    'total',
                    'ene',
                    'feb',
                    'mar',
                    'abr',
                    'may',
                    'jun',
                    'jul',
                    'ago',
                    'sep',
                    'oct',
                    'nov',
                    'dic'
                );

            if ($check_enable_stock) {
                $q->where('estado', 1);
            }
            $mies = $q->get();

            $mies_array = [];
            foreach ($mies as $mie) {
                $mies_array[$mie->mdcmie]['mdMieCmie'] = $mie->mdMieCmie;
                $mies_array[$mie->mdcmie]['mdMieCmie'] = $mie->mdMieNmie;
                $mies_array[$mie->mdcmie]['nro_dzmo'] = $mie->nro_dzmo;
                $mies_array[$mie->mdcmie]['gestion'] = $mie->gestion;
                $mies_array[$mie->mdcmie]['total'] = 0;
            }

            $result = [];
            $i = 1;
            $no_of_records = $mies->count();
            if (!empty($mies_array)) {
                foreach ($mies_array as $key => $value) {
                    if ($no_of_records >= 1) {
                        $result[] = [
                            'id' => $i,
                            'mdMieNmie' => $value['mdMieNmie'],
                            'mdMieCmie' => $value['mdMieCmie'],
                            'nro_dzmo' => $value['nro_dzmo'],
                            'gestion' => $value['gestion']
                        ];
                    }

                    $i++;
                }
            }

            return json_encode($result);
        }
    }

    public function quickAdd()
    {
        /* if (!auth()->user()->can('mdmie.create')) {
            abort(403, 'Unauthorized action.');
        }*/

        $mdMieNmie = !empty(request()->input('mdMieNmie')) ? request()->input('mdMieNmie') : '';

        $mdMieCmie = !empty(request()->input('mdMieCmie')) ? request()->input('mdMieCmie') : null;


        $business_id = request()->session()->get('user.id');
        $clasificacion = Macat::all();
        $familia = Mdfam::all();
        $profes = Profes::all();
        $codmie = Mdmie::max('mdMieCmie');
        $deptos = Madep::where('madeps.maDepBaja', '=', 0)->get();
        $cargosgrp = Macar::where('macars.maCarCdep', 18)->get();
        $clasifica = Matmie::all();
        $profes = Profes::all();
        $lider = Mdmie::where('mdmies.mdMieBaja', '=', 0)
            ->orderBy('mdmies.mdMieNmie', 'asc')
            ->get();
        $tlideres = Matlid::all();
        $gestion = Apgestion::where('apgestions.estado', '=', 1)->get();
        $grupos = Mggrp::where('mggrps.mgGrpStatus', '=', 1)
            ->orderBy('mggrps.mgGrpId', 'ASC')->get();


        //$enable_expiry = request()->session()->get('business.enable_product_expiry');
        // $enable_lot = request()->session()->get('business.enable_lot_number');

        return view('mdmie.partials.quick_add_product')
            ->with(compact(
                'clasificacion',
                'faamilia',
                'profes',
                'codmie',
                'deptos',
                'cargosgrp',
                'clasifica',
                'profes',
                'lider',
                'tlideres',
                'gestion',
                'grupost'
            ));
    }
    public function autocomplete(Request $request)
    {
        $res = Mdmie::select("mdMieCmie,mdMieNmie")
            ->where('mdMieBaja',0)
            ->where("mdMieNmie", "LIKE", "%{$request->term}%")
            ->get();
        return $res;
    }
    public function autocompleteSearch(Request $request)
    {
        $term = $request->get('term');

           $gestion=Apgestion::where('estado',1)->where('estadotesoreria',1)->first();
           $filterResult = Mdmie::join('diezmos', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
           ->where('diezmos.estado',1)
           ->where('mdmies.mdMieNmie', 'LIKE', '%'. $term. '%')
           ->orWhere('mdmies.mdMieCmie', '=', $term)
           ->orWhere('diezmos.nro_dzmo', '=', $term)
            ->where('diezmos.gestion', $gestion->id)
                        ->get();

        $data = [];
        foreach ($filterResult as $query) {
            $data[] = [
                'label' => $query->mdMieNmie,
                'codigo'=>$query->mdMieCmie,
                'nro_dzmo'=>$query->nro_dzmo
            ];
        }
        return $data;
    }
    /****autocompletar membresia** */
public function llenarMembresia()
    {
        //$term = $request->get('term');

           $gestion=Apgestion::where('estado',1)->where('estadotesoreria',1)->first();
           $filterResult = Mdmie::join('diezmos', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
           ->where('diezmos.estado',1)
            ->where('diezmos.gestion', $gestion->id)
                        ->get();

        $data = [];
        foreach ($filterResult as $query) {
            $data[] = [
                'label' => $query->mdMieNmie,
                'codigo'=>$query->mdMieCmie,
                'nro_dzmo'=>$query->nro_dzmo
            ];
        }
        return $data;
    }
}
