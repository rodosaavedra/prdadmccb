<?php

namespace App\Http\Controllers;

use App\Models\Mafactf;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MafactfController extends Controller
{
    public function index()
    {
        $modulos = session('modulos');
        $cont = $modulos->where('nombre', 'ACTIVOS FIJOS')->count();

        if ($cont > 0 && Auth::check()) {
            // $this->setSessions();

            $mafactfs = Mafactf::select(
                'mafactfs.id',
                'mafactfs.mafActFId',
                'mafactfs.mafActFLoc',
                'mafactfs.mafActFIdArea',
                'mafactfs.mafActFIdTAF',
                'mafactfs.mafActFUsr',
                'mafactfs.mafActFDesc',
                'mafactfs.mafActFColor',
                'mafactfs.mafActFCant',
                'mafactfs.mafActFObser',
                'mafactfs.mafActFFecha',
                'mafactfs.mafActFMon',
                'mafactfs.mafActFTCam',
                'mafactfs.mafActFEstado',
                'mafactfs.mafActFVComp',
                'mafactfs.mafActFSit',
                'mafactfs.mafActFFeBaja',
                'mafactfs.mafActFIdProv',
                'mafactfs.mafActFResp',
                'mafactfs.mafActFValAjAcu',
                'mafactfs.mafActFDeprAcum',
                'mafactfs.mafActFVUtil',
                'mafactfs.mafActFDlle',
                'mafactfs.mafActFMarca',
                'mafactfs.mafActFModelo',
                'mafactfs.mafActFSerie',
                'mafactfs.mafActFNroCta',
                'mafactfs.mafActFNoAjus',
                'mafactfs.mafActFPiso',
                'mafactfs.mafActFBaja',
                'mafareas.mafAreaNomb as area',
                'maftafs.mafTAFNomb as tipoaf',
                'users.name as usuario'
            )
                ->join('users', 'mafactfs.mafActFUsr', '=', 'users.id')
                ->join('mafareas', 'mafactfs.mafActFIdArea', '=', 'mafareas.mafAreaId')
                ->join('maftafs', 'mafactfs.mafActFIdTAF', '=', 'maftafs.mafTAFId')
                ->orderBy('mafactfs.mafActFDesc', 'asc')
                ->get();

            //->paginate(10);
            //dd($mafactfs);
            //return view('mafactf.index', compact('mafactfs'));
            // $mafactfs = Mafactf::all();
            return view('mafactf.index')->with('mafactfs', $mafactfs);
        } else {
            $modulo = "Mafactf";
            return redirect()->route('seguridad.acceso', $modulo);
        }
    }

    /*     public function setSessions() {
        $user = Auth::user();
        $rol_usuario = RolUsuario::where("id_usuario", "=", (int)$user->id)->first();
        $modulos = RolModulo::select('rol_modulos.id AS id_rol_modulo', 'rol_modulos.id_rol', 'rol_modulos.is_writer', 'rol_modulos.state', 'modulos.id AS id_modulo', 'modulos.nombre')
                ->join('modulos', 'modulos.id', 'rol_modulos.id_modulo')
                ->where("rol_modulos.id_rol", $rol_usuario->id_rol)
                ->where("rol_modulos.state", 1)
                ->get();

        session();
        session(['id_rol' => $rol_usuario->id_rol]);
        session(['modulos' => $modulos]);
    } */

    public function create()
    {
        return view('mafactf.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mafActFLoc' => 'required',
            'mafActFIdArea' => 'required',
            'mafActFIdTAF' => 'required',
            'mafActFDesc' => 'required',
            'mafActFCant' => 'required',
            'mafActFId' => 'required',
            'mafActFResp' => 'required',
            'mafActFPiso' => 'required'
        ]);

        if (Auth::user()) {
            $user = Auth::user();
            //crea una factura nueva
            $mafactf = new Mafactf();
            $mafactf->mafActFId = strtoupper(trim($request->mafActFId));
            $mafactf->mafActFLoc = $request->mafActFLoc;
            $mafactf->mafActFIdArea = $request->mafActFIdArea;
            $mafactf->mafActFUsr = $user->id;
            $mafactf->mafActFIdTAF = $request->mafActFIdTAF;
            $mafactf->mafActFDesc = strtoupper(trim($request->mafActFDesc));

            $mafactf->mafActFColor = strtoupper(trim($request->mafActFColor));
            $mafactf->mafActFObser = strtoupper(trim($request->mafActFObser));
            $mafactf->mafActFCant = $request->mafActFCant;
            $mafactf->mafActFMarca = strtoupper(trim($request->mafActFMarca));
            $mafactf->mafActFModelo = strtolower(trim($request->mafActFModelo));
            $mafactf->mafActFSerie = strtolower(trim($request->mafActFSerie));
            $mafactf->mafActFDlle = strtolower(trim($request->mafActFDlle));
            $mafactf->mafActFFecha = $request->mafActFFecha;
            $mafactf->mafActFMon = $request->mafActFMon;
            $mafactf->mafActFTCam = $request->mafActFTCam;
            $mafactf->mafActFEstado = $request->mafActFEstado;
            $mafactf->mafActFVComp = $request->mafActFVComp;
            $mafactf->mafActFSit = $request->mafActFSit;
            $mafactf->mafActFFeBaja = $request->mafActFFeBaja;
            $mafactf->mafActFIdProv = $request->mafActFIdProv;
            $mafactf->mafActFResp = $request->mafActFResp;
            $mafactf->mafActFValAjAcu = $request->mafActFValAjAcu;
            $mafactf->mafActFDeprAcum = $request->mafActFDeprAcum;
            $mafactf->mafActFVUtil = $request->mafActFVUtil;
            $mafactf->mafActFNroCta = $request->mafActFNroCta;
            $mafactf->mafActFNoAjus = $request->mafActFNoAjus;
            $mafactf->mafActFPiso = $request->mafActFPiso;
            $mafactf->mafActFBaja = $request->mafActFBaja;

            $mafactf->save();
        }
        return redirect()->route('mafactf.show', $mafactf);
    }

    public function show(Mafactf $mafactf)
    {
        // dd($mafactf->id);
        $mafactf = Mafactf::select(
            'mafactfs.id',
            'mafactfs.mafActFId',
            'mafactfs.mafActFLoc',
            'mafactfs.mafActFIdArea',
            'mafactfs.mafActFIdTAF',
            'mafactfs.mafActFUsr',
            'mafactfs.mafActFDesc',
            'mafactfs.mafActFColor',
            'mafactfs.mafActFCant',
            'mafactfs.mafActFObser',
            'mafactfs.mafActFFecha',
            'mafactfs.mafActFMon',
            'mafactfs.mafActFTCam',
            'mafactfs.mafActFEstado',
            'mafactfs.mafActFVComp',
            'mafactfs.mafActFSit',
            'mafactfs.mafActFFeBaja',
            'mafactfs.mafActFIdProv',
            'mafactfs.mafActFResp',
            'mafactfs.mafActFValAjAcu',
            'mafactfs.mafActFDeprAcum',
            'mafactfs.mafActFVUtil',
            'mafactfs.mafActFDlle',
            'mafactfs.mafActFMarca',
            'mafactfs.mafActFModelo',
            'mafactfs.mafActFSerie',
            'mafactfs.mafActFNroCta',
            'mafactfs.mafActFNoAjus',
            'mafactfs.mafActFPiso',
            'mafactfs.mafActFBaja'
        )
            ->where('mafactfs.id', '=', $mafactf->id)
            ->first();
        // dd($mafactf);
        return view('mafactf.show', compact('mafactf'));
    }

    public function edit(Mafactf $mafactf)
    {

        $mafactf = Mafactf::select(
            'mafactfs.id',
            'mafactfs.mafActFId',
            'mafactfs.mafActFLoc',
            'mafactfs.mafActFIdArea',
            'mafactfs.mafActFIdTAF',
            'mafactfs.mafActFUsr',
            'mafactfs.mafActFDesc',
            'mafactfs.mafActFColor',
            'mafactfs.mafActFCant',
            'mafactfs.mafActFObser',
            'mafactfs.mafActFFecha',
            'mafactfs.mafActFMon',
            'mafactfs.mafActFTCam',
            'mafactfs.mafActFEstado',
            'mafactfs.mafActFVComp',
            'mafactfs.mafActFSit',
            'mafactfs.mafActFFeBaja',
            'mafactfs.mafActFIdProv',
            'mafactfs.mafActFResp',
            'mafactfs.mafActFValAjAcu',
            'mafactfs.mafActFDeprAcum',
            'mafactfs.mafActFVUtil',
            'mafactfs.mafActFDlle',
            'mafactfs.mafActFMarca',
            'mafactfs.mafActFModelo',
            'mafactfs.mafActFSerie',
            'mafactfs.mafActFNroCta',
            'mafactfs.mafActFNoAjus',
            'mafactfs.mafActFPiso',
            'mafactfs.mafActFBaja'
        )
            ->where('mafactfs.id', '=', $mafactf->id)
            ->first();
        // dd($mafactf);
        return view('mafactf.edit', compact('mafactf'));
    }

    public function update(Request $request, Mafactf $mafactf)
    {

        $request->validate([
            'mafActFLoc' => 'required',
            'mafActFIdArea' => 'required',
            'mafActFIdTAF' => 'required',
            'mafActFDesc' => 'required',
            'mafActFCant' => 'required',
            'mafActFId' => 'required',
            'mafActFResp' => 'required',
            'mafActFPiso' => 'required'
        ]);

        if (Auth::check()) {
            $user = Auth::user();
            // dd($user);
            //Actualiza Contabilidad
            $mafactf->mafActFId = strtoupper(trim($request->mafActFId));
            $mafactf->mafActFLoc = $request->mafActFLoc;
            $mafactf->mafActFIdArea = $request->mafActFIdArea;
            $mafactf->mafActFUsr = $user->id;
            $mafactf->mafActFIdTAF = $request->mafActFIdTAF;
            $mafactf->mafActFDesc = strtoupper(trim($request->mafActFDesc));
            $mafactf->mafActFColor = strtoupper(trim($request->mafActFColor));
            $mafactf->mafActFObser = strtoupper(trim($request->mafActFObser));
            $mafactf->mafActFCant = $request->mafActFCant;
            $mafactf->mafActFMarca = strtoupper(trim($request->mafActFMarca));
            $mafactf->mafActFModelo = strtolower(trim($request->mafActFModelo));
            $mafactf->mafActFSerie = strtolower(trim($request->mafActFSerie));
            $mafactf->mafActFDlle = strtolower(trim($request->mafActFDlle));
            $mafactf->mafActFFecha = $request->mafActFFecha;
            $mafactf->mafActFMon = $request->mafActFMon;
            $mafactf->mafActFTCam = $request->mafActFTCam;
            $mafactf->mafActFEstado = $request->mafActFEstado;
            $mafactf->mafActFVComp = $request->mafActFVComp;
            $mafactf->mafActFSit = $request->mafActFSit;
            $mafactf->mafActFFeBaja = $request->mafActFFeBaja;
            $mafactf->mafActFIdProv = $request->mafActFIdProv;
            $mafactf->mafActFResp = $request->mafActFResp;
            $mafactf->mafActFValAjAcu = $request->mafActFValAjAcu;
            $mafactf->mafActFDeprAcum = $request->mafActFDeprAcum;
            $mafactf->mafActFVUtil = $request->mafActFVUtil;
            $mafactf->mafActFNroCta = $request->mafActFNroCta;
            $mafactf->mafActFNoAjus = $request->mafActFNoAjus;
            $mafactf->mafActFPiso = $request->mafActFPiso;
            $mafactf->mafActFBaja = $request->mafActFBaja;

            $mafactf->save();
            return redirect()->route('mafactf.index', $mafactf);
        } else {
            $modulo = "Usuarios";
            return redirect()->route('seguridad.acceso', $modulo);
        }


        /* $cliente->update($request->all()); */
    }

    public function changeState(Mafactf $mafactf)
    {
        if (Auth::user()) {
            $mafactf = Mafactf::where('id', '=', $mafactf->id)->first();
            $mafactf->mafActFBaja = $mafactf->mafActFBaja == 1 ? 0 : 1;

            $mafactf->save();
            return redirect()->route('mafactf.index');
        }
    }
}
