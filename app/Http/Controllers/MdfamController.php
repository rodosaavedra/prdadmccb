<?php

namespace App\Http\Controllers;

use App\Models\Macar;
//use App\Models\MdFam;
use App\Models\Macat;
use App\Models\Madep;
use App\Models\Mdfam;
use App\Models\Mdmie;
use App\Models\Mggrp;
use App\Models\Matlid;
use App\Models\Matmie;
use App\Models\Profes;
use App\Models\Apgestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class MdfamController extends Controller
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
        $modulos = session('modulos');
        //  dd($modulos);
        $cont = $modulos->where('nombre', 'FAMILIAS')->count();

        if ($cont > 0 && Auth::check()) {
            $mdfams = Mdfam::all();
            return view('mdfam.index')->with('mdfams', $mdfams);
        } else {
            $modulo = "FAMILIAS";
            return redirect()->route('seguridad.acceso', $modulo);
        }
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();


        return view('mdfam.create');
    }
    public function createmie($MdFamCfam)
    {
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::where('mdfams.mdFamCfam', $MdFamCfam)
                ->orderBy('mdfams.mdFamDfam', 'asc')
                ->get(),
            'fam' => Mdfam::where('mdfams.mdFamCfam', "=", $MdFamCfam)
                ->first(),
            'profes' => Profes::all(),
            'codmie' => Mdmie::max('mdMieCmie'),
            'deptos' => Madep::where('madeps.maDepBaja', '=', 0)->get(),
            'cargosgrp' => Macar::where('macars.maCarCdep', 18)->get(),
            'clasifica' => Matmie::all(),
            'lider' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'tlideres' => Matlid::all(),
            'gestion' => Apgestion::where('apgestions.estado', '=', 1)->get(),
            'grupos' => Mggrp::where('mggrps.mgGrpStatus', '=', 1)
                ->orderBy('mggrps.mgGrpId', 'ASC')->get()

        );
        return view('mdfam.createmie', $data);
        //return response()->json($data);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $estadoBaja = $request->get('mdFamBaja');
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $mdfams = new MdFam();

        //  $mdfams->MdFamCfam = $request->get('MdFamCfam');
        $mdfams->mdFamDfam = $request->get('mdFamDfam');
        $mdfams->mdFamNInt = $request->get('mdFamNInt');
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
        return redirect('/mdfam/createmie/' . $idcmie)->with('created', 'ok');
    }
    public function storemie(Request $request)
    {
        $idfam = $request->get('mdMieCfam');
        if (!empty($request->get('mdMieCmie'))) {
            //dd($request->input("mdMieCmie"));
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
        } else {
            //dd($request->input("mgGrpMieCmie"));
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

            // **actualizar el ultimo registro en la  tabla en la columan id */
            $idcmie = $mdmies->mdMieCmie;
            $mdpers1 = Mdmie::find($idcmie);
            $mdpers1->id = $idcmie;
            $mdpers1->save();
        }
        return redirect('/mdfam/' . $idfam . '/edit')->with('createdmie', 'ok');
    }
    /*********copia gardar membresia de familia**********/
    public function storemiebk(Request $request)
    {
        $idfam = $request->get('mdMieCfam');
        if (!empty($request->get('mdMieCmie'))) {
            //dd($request->input("mdMieCmie"));
            $estadoBaja = $request->get('mdMieBaja');
            $estadob = (isset($estadoBaja)) ? 1 : 0;
            $estadoHL = $request->get('mdMieHabLen');
            $estadohl = (isset($estadoHL)) ? 1 : 0;
            $estadoBES = $request->get('mdMieBauES');
            $estadobes = (isset($estadoBES)) ? 1 : 0;
            $idfam = $request->get('mdMieCfam');
            $mdmie = Mdmie::find($request->input("mdMieCmie"));
            // $mdmie->mdMieCmie = $request->get('mdMieCmie');
            $mdmie->mdMieNmie = $request->get('mdMieNmie');
            $mdmie->mdMieDir = $request->get('mdMieDir');
            $mdmie->mdMieTelf = $request->get('mdMieTelf');
            $mdmie->mdMieCPer = $request->get('mdMieCPer');
            $mdmie->mdMieCI = $request->get('mdMieCI');
            $mdmie->mdMieSexo = $request->get('mdMieSexo');
            $mdmie->mdMieFnac = $request->get('mdMieFnac');
            $mdmie->mdMieLnac = $request->get('mdMieLnac');
            $mdmie->mdMieFConv = $request->get('mdMieFConv');
            $mdmie->mdMieLConv = $request->get('mdMieLConv');
            $mdmie->mdMieHabLen = $request->get('mdMieHabLen');
            $mdmie->mdMieBauES = $request->get('mdMieBauES');
            $mdmie->mdMieClas = $request->get('mdMieClas');
            $mdmie->mdMieCfam = $request->get('mdMieCfam');
            $mdmie->mdMieObs = $request->get('mdMieObs');
            $mdmie->mdMieEmail = $request->get('mdMieEmail');
            $mdmie->mdMieParen = $request->get('mdMieParen');
            $mdmie->mdMieHabLen = $estadohl;
            $mdmie->mdMieBauES = $estadobes;
            $mdmie->mdMieBaja = $estadob;
            $mdmie->save();
        } else {
            //dd($request->input("mgGrpMieCmie"));
            $mdmies = new Mdmie();

            $mdmies->mdMieNmie = $request->get('mdMieNmie');
            $mdmies->mdMieDir = $request->get('mdMieDir');
            $mdmies->mdMieTelf = $request->get('mdMieTelf');
            $mdmies->mdMieEciv = $request->get('mdMieEciv');
            $mdmies->mdMieCPer = $request->get('mdMieCPer');
            $mdmies->mdMieCI = $request->get('mdMieCI');
            $mdmies->mdMieSexo = $request->get('mdMieSexo');
            $mdmies->mdMieFnac = $request->get('mdMieFnac');
            $mdmies->mdMieLnac = $request->get('mdMieLnac');
            $mdmies->mdMieFConv = $request->get('mdMieFConv');
            $mdmies->mdMieLConv = $request->get('mdMieLConv');
            $mdmies->mdMieFBau = $request->get('mdMieFBau');
            $mdmies->mdMieLBau = $request->get('mdMieLBau');
            $mdmies->mdMieClas = $request->get('mdMieClas');
            $mdmies->mdMieCfam = $request->get('mdMieCfam');
            $mdmies->mdMieObs = $request->get('mdMieObs');
            $mdmies->mdMieEmail = $request->get('mdMieEmail');
            $mdmies->mdMieParen = $request->get('mdMieParen');
            $mdmies->mdMieFBau = $request->get('mdMieFBau');
            $mdmies->mdMieLBau = $request->get('mdMieLBau');
            $mdmies->mdMieBaja = $request->get('mdMieBaja');
            $mdmies->save();
            // **actualizar el ultimo registro en la  tabla en la columan id */
            $idcmie = $mdmies->mdMieCmie;
            $mdpers1 = Mdmie::find($idcmie);
            $mdpers1->id = $idcmie;
            $mdpers1->save();
        }
        return redirect('/mdfam/' . $idfam . '/edit')->with('createdmie', 'ok');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($MdFamCPer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($MdFamCfam)
    {

        $data = array(
            'clasificacion' => Macat::all(),
            'miembros' => Mdmie::where('mdmies.mdMieBaja', 0)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get(),
            'familia' => Mdfam::orderBy('mdfams.mdFamDfam', 'asc')
                ->get(),
            'fam' => Mdfam::where('mdfams.mdFamCfam', "=", $MdFamCfam)
                ->first(),
            'datamies' => Mdmie::where('mdmies.mdMieCfam', $MdFamCfam)
                ->orderBy('mdmies.mdMieNmie', 'asc')
                ->get()
        );

        $MdFam = MdFam::where('mdfams.MdFamCfam', $MdFamCfam)
            ->select(
                'mdfams.mdFamCfam',
                'mdfams.mdFamDfam',
                'mdfams.mdFamNInt',
                'mdfams.mdFamPadre',
                'mdfams.mdFamMadre',
                'mdfams.mdFamDir',
                'mdfams.mdFamTelf',
                'mdfams.mdFamNotas',
                'mdfams.mdFamBaja'
            )
            ->first();

        // echo ("<script>console.log('PHP array para dlle de mdmies: " . json_encode($datamies) . "');</script>");
        return view('mdfam.edit', $data)->with('mdfam', $MdFam);
    }
    public function editmiem($mdMieCmie)
    {
        // dd($mdMieCmie);
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::orderBy('mdfams.mdFamDfam', 'asc')
                ->get()

        );

        $mdmie = Mdmie::where('mdmies.mdMieCmie', $mdMieCmie)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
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

        return view('mdfam.editmie', $data)->with('mdmie', $mdmie);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $mdFamCfam)
    {

        $estadoBaja = $request->get('mdFamBaja');
        $estado = (isset($estadoBaja)) ? 1 : 0;

        $MdFam = MdFam::find($mdFamCfam);
        // $MdFam->MdFamCfam = $request->get('MdFamCfam');
        $MdFam->mdFamDfam = $request->get('mdFamDfam');
        $MdFam->mdFamDir = $request->get('mdFamDir');
        $MdFam->mdFamTelf = $request->get('mdFamTelf');
        $MdFam->mdFamNInt = $request->get('mdFamNInt');
        $MdFam->mdFamNotas = $request->get('mdFamNotas');
        $MdFam->mdFamPadre = $request->get('mdFamPadre');
        $MdFam->mdFamMadre = $request->get('mdFamMadre');
        $MdFam->mdFamBaja = $estado;
        $idfam = $mdFamCfam;
        $MdFam->save();

        return redirect('/mdfam/' . $idfam . '/edit')->with('update', 'ok');
    }
    public function updatemie(Request $request, $mdMieCmie)
    {
        //dd($request->input("mdmieCmie"));

        $estadoBaja = $request->get('lmdMieBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;
        $estadoHL = $request->get('lmdMieHabLen');
        $estadohl = (isset($estadoHL)) ? 1 : 0;
        $estadoBES = $request->get('lmdMieBauES');
        $estadobes = (isset($estadoBES)) ? 1 : 0;
        $idfam = $request->get('lmdMieCfam');
        $mdmie = Mdmie::find($request->get('lmdMieCmie'));
        // $mdmie->mdMieCmie = $request->get('mdMieCmie');
        $mdmie->mdMieNmie = $request->get('lmdMieNmie');
        $mdmie->mdMieDir = $request->get('lmdMieDir');
        $mdmie->mdMieTelf = $request->get('lmdMieTelf');
        $mdmie->mdMieCPer = $request->get('lmdMieCPer');
        $mdmie->mdMieCI = $request->get('lmdMieCI');
        $mdmie->mdMieSexo = $request->get('lmdMieSexo');
        $mdmie->mdMieFnac = $request->get('lmdMieFnac');
        $mdmie->mdMieLnac = $request->get('lmdMieLnac');
        $mdmie->mdMieFConv = $request->get('lmdMieFConv');
        $mdmie->mdMieLConv = $request->get('lmdMieLConv');
        $mdmie->mdMieHabLen = $request->get('lmdMieHabLen');
        $mdmie->mdMieBauES = $request->get('lmdMieBauES');
        $mdmie->mdMieClas = $request->get('lmdMieClas');
        $mdmie->mdMieCfam = $request->get('lmdMieCfam');
        $mdmie->mdMieObs = $request->get('lmdMieObs');
        $mdmie->mdMieEmail = $request->get('lmdMieEmail');
        $mdmie->mdMieParen = $request->get('lmdMieParen');
        $mdmie->mdMieHabLen = $estadohl;
        $mdmie->mdMieBauES = $estadobes;
        $mdmie->mdMieBaja = $estadob;
        $mdmie->save();

        return redirect('/mdfam/' . $idfam . '/edit')->with('updatemie', 'ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $Mdfam = Mdfam::find($id);
        $Mdfam->delete();
        return redirect('/mdfam')->with('deleted', 'ok');
    }
    public function destroymie($id)
    {
        $Mdmie = Mdmie::find($id);
        $idfam = $Mdmie->mdMieCfam;
        $Mdmie->delete();

        //return redirect('/mdfam')->with('deletedmie', 'ok');
        return redirect('/mdfam/' . $idfam . '/edit')->with('deletedmie', 'ok');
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
}
