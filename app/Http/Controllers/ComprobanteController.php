<?php

namespace App\Http\Controllers;

use App\Models\Archivocomprobante;
use App\Models\Comprobante;
use App\Models\Moneda;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComprobanteController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    public function validaPermisos($modulo) {
        $modulos = session('modulos');
        $modulo_rol = $modulos->where('nombre', $modulo);
        if($modulo_rol->count() > 0) {
            $this->permisos = 1;
            return true;
        }
        else {
            $this->permisos = 0;
            return false;
        }
    }

    public function validaSesion() {
        if(Auth::check()) { return true; }
        else { return false; }
    }

    public function index(Request $request){
        //return $request;
        $this->setSessions();
        $OrdenNum = trim($request->get('Orden'));//1, 2, 3
        $Orden = "NumeroComprobante";
        switch ($OrdenNum) {
            case '1': $Orden = "TipoComprobante"; break;
            case '2': $Orden = "NumeroComprobante"; break;
            case '3': $Orden = "Fecha"; break;

            default: break;
        }


        $Ascendente = !empty($request->get('Ascendente')) ? trim($request->get('Ascendente')) : "DESC";
        $TipoComprobante = trim($request->get('TipoComprobante'));
        $FechaIni = trim($request->get('FechaIni'));
        $FechaFin = trim($request->get('FechaFin'));
        $NumeroComprobante = trim($request->get('NumeroComprobante'));
        $items = Comprobante::orderBy($Orden, $Ascendente)
                    ->TipoComprobante($TipoComprobante)
                    ->Fecha($FechaIni, $FechaFin)
                    ->NumeroComprobante($NumeroComprobante)
                    ->paginate(10);

        return view('comprobante.index', compact('items', 'TipoComprobante', 'FechaIni', 'FechaFin', 'NumeroComprobante', 'OrdenNum', 'Ascendente'));
    }

    public function setSessions() {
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
    }

    public function create(){
        //$monedas = Moneda::where('Sigla', '!=', 'COP')->get();
        $monedas = Moneda::all();
        return view('comprobante.create', compact('monedas'));
    }

    public function store(Request $request){
        //return $request;
        $request->validate([
            'TipoComprobante' => 'required|not_in:0',
            'Fecha' => 'required',
            'Monto' => 'required',
            'IdMoneda' => 'required|not_in:0',
            'RecicbiDe' => 'required',
            'PorConceptoDe' => 'required',
            'TipoPago' => 'required|not_in:0'
        ]);
        if(Auth::user()){
            $user = Auth::user();
            $comprobante = new Comprobante();

            $comprobante->NumeroComprobante = trim($request->NumeroComprobante);
            $comprobante->TipoComprobante = trim($request->TipoComprobante);
            $comprobante->Monto = trim($request->Monto);
            $comprobante->Fecha = trim($request->Fecha);
            $comprobante->IdMoneda = trim($request->IdMoneda1);
            $comprobante->RecicbiDe = strtoupper(trim($request->RecicbiDe));
            $comprobante->PorConceptoDe = strtoupper(trim($request->PorConceptoDe));
            $comprobante->TipoPago = trim($request->TipoPago);
            $comprobante->NumeroBanco = strtoupper(trim($request->NumeroBanco));
            $comprobante->NombreBanco = strtoupper(trim($request->NombreBanco));
            $comprobante->IdUsuarioCreado = $user->id;

            $comprobante->save();

            $idComprobanteUltimo = Comprobante::latest()->value('id');

            //Insertar Archivo
            $archivo = new Archivocomprobante();
            $archivo->IdComprobante = $idComprobanteUltimo;
            $archivo->IdUsuarioCreado = $user->id;
            $archivo->save();

            return redirect()->route('comprobante.index');
        }
    }

    public function show(Comprobante $item) {
        //$comprobante = Comprobante::find($comprobante->id);
        $moneda = Moneda::find($item->id);
        $tipoComprobante = $item->TipoComprobante == 1 ? "INGRESO" : "EGRESO";
        $tipoPago = $item->TipoPago == 1 ? "EFECTIVO" : "CHEQUE";
        $usuario = User::find($item->IdUsuarioCreado)->name;
        return view('comprobante.show', Compact('item', 'tipoComprobante', 'moneda', 'tipoPago', 'usuario'));
    }

    public function edit(Comprobante $item) {
        //$monedass = Moneda::where('Sigla', '!=', 'COP')->get();
        $monedass = Moneda::all();
        $monedas = Moneda::find($item->IdMoneda);
        $archivo = Archivocomprobante::where('IdComprobante', $item->id)->first();
        return view('comprobante.edit', compact('item', 'monedass', 'monedas', 'archivo'));
    }

    public function update(Request $request, Comprobante $item){
        $request->validate([
            'TipoComprobante' => 'required|not_in:0',
            'Fecha' => 'required',
            'Monto' => 'required',
            'IdMoneda' => 'required|not_in:0',
            'RecicbiDe' => 'required',
            'PorConceptoDe' => 'required',
            'TipoPago' => 'required|not_in:0'
        ]);
        if(Auth::user()){
            $item->NumeroComprobante = trim($request->NumeroComprobante);
            $item->TipoComprobante = trim($request->TipoComprobante);
            $item->Monto = trim($request->Monto);
            $item->Fecha = trim($request->Fecha);
            $item->IdMoneda = trim($request->IdMoneda);
            $item->RecicbiDe = strtoupper(trim($request->RecicbiDe));
            $item->PorConceptoDe = strtoupper(trim($request->PorConceptoDe));
            $item->TipoPago = trim($request->TipoPago);
            $item->NumeroBanco = strtoupper(trim($request->NumeroBanco));
            $item->NombreBanco = strtoupper(trim($request->NombreBanco));

            $item->save();
            return redirect()->route('comprobante.index');
        }
    }

    public function uploadPdf(Request $request){
        $request->validate([
            'urlpdf' => 'required',
            'Descripcion' => 'required'
        ]);
        if ($request->Nombre != null || $request->Descripcion != null) {
            if($request->hasFile("urlpdf")){
                $file = $request->file("urlpdf");
                $nombre = $request->idArchivo."_".date("YmdHis").".".$file->guessExtension();

                $ruta=$_SERVER['DOCUMENT_ROOT']."/pdf/comprobantes/".$nombre;

                if($file->guessExtension()=="pdf" || $file->guessExtension()=="jpg" || $file->guessExtension()=="jpeg" || $file->guessExtension()=="png"){
                    $archivo = Archivocomprobante::find($request->idArchivo);
                    // elimina archivo anterior
                    if (!empty($archivo->Nombre)) {
                        $rutaeliminar = $_SERVER['DOCUMENT_ROOT']."/pdf/comprobantes/" . $archivo->Nombre;
                        unlink($rutaeliminar);
                    }
                    copy($file, $ruta);
                    $user = Auth::user();
                    $archivo->Nombre = $nombre;
                    $archivo->Descripcion = $request->Descripcion;
                    $archivo->IdUsuarioCreado = $user->id;
                    $archivo->save();

                    $comprobante = Comprobante::find($request->IdComprobante);
                    return redirect()->route('comprobante.index', $comprobante);
                } else{
                    dd("No se admite ningun otro tipo de Archivo que no sea PDF, jpg, jpeg o png");
                }
            }
        } else {
            $comprobante = Comprobante::find($request->IdComprobante);
            return $request;
        }
    }
}
