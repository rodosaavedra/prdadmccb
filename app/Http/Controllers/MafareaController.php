<?php

namespace App\Http\Controllers;

use App\Models\Mafarea;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MafareaController extends Controller
{
    public function index(Request $request){
        $modulos = session('modulos');
        $cont = $modulos->where('nombre', 'ACTIVOS FIJOS')->count();

        if($cont > 0 && Auth::check())
        {
            $this->setSessions();
            $personal = trim($request->get('personal'));
            $buscado = $personal;
            if(!empty($personal)){
                $mafareas = Mafarea::select('mafareas.mafAreaId as id', 'mafareas.mafAreaNomb as Nombres',
                            'mafareas.created_at as creado', 'users.name as usuario')
                            ->join('users', 'mafareas.IdUsuarioCreado', '=', 'users.id')
                            ->where('mafareas.mafAreaNomb', 'LIKE', '%'. $personal .'%')
                            ->orderBy('Nombres', 'asc')
                            ->get();
            }

            else {
                $mafareas = Mafarea::select('mafareas.mafAreaId as id', 'mafareas.mafAreaNomb as Nombres',
                            'mafareas.created_at as creado', 'users.name as usuario')
                            ->join('users', 'mafareas.IdUsuarioCreado', '=', 'users.id')
                            ->orderBy('Nombres', 'asc')
                            ->get();
            }
            return view('mafarea.index', compact('mafareas', 'buscado'));
        }
        else {
            $modulo = "Personal";
            return redirect()->route('seguridad.acceso', $modulo);
        }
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
        return view('mafarea.create');
    }

    public function store(Request $request){
        $request->validate([
            'Nombres' => 'required',
            'ApPaterno' => 'required',
            'ApMaterno' => 'required',
            'Cargo' => 'required',
            'DocumentoIdentidad' => 'required',
            'Direccion' => 'required',
            'Email' => 'required',
            'Celular' => 'required',
            'Telefono' => 'required'
        ]);

        if(Auth::user()){
            $user = Auth::user();
            //crea una factura nueva
            $mafarea = new Mafarea();
            $mafarea->Nombres = strtoupper(trim($request->Nombres));
            $mafarea->ApPaterno = strtoupper(trim($request->ApPaterno));
            $mafarea->ApMaterno = strtoupper(trim($request->ApMaterno));
            $mafarea->Cargo = strtoupper(trim($request->Cargo));
            $mafarea->DocumentoIdentidad = $request->DocumentoIdentidad;
            $mafarea->Direccion = strtoupper(trim($request->Direccion));
            $mafarea->Email = strtolower(trim($request->Email));
            $mafarea->Celular = $request->Celular;
            $mafarea->Telefono = $request->Telefono;
            $mafarea->IdUsuarioCreado = $user->id;
            $mafarea->save();
        }
        return redirect()->route('mafarea.show', $mafarea);
    }

    public function show(Mafarea $mafarea){
        $mafarea = Mafarea::select('mafareas.id as id', 'mafareas.Nombres as Nombres', 'mafareas.ApPaterno as ApPaterno', 'mafareas.ApMaterno as ApMaterno', 'mafareas.Cargo as Cargo', 'mafareas.DocumentoIdentidad as DocumentoIdentidad', 'mafareas.Direccion as Direccion', 'mafareas.Email as Email', 'mafareas.Celular as Celular', 'mafareas.Telefono as Telefono', 'mafareas.created_at as creado', 'mafareas.Estado as Estado', 'users.name as usuario')
        ->join('users', 'mafareas.IdUsuarioCreado', '=', 'users.id')
        ->where('mafareas.id' , '=', $mafarea->id)
        ->first();
        return view('mafarea.show', compact('mafarea'));
    }

    public function edit(Mafarea $mafarea){

        return view('mafarea.edit', compact('mafarea'));
    }

    public function update(Request $request, Mafarea $mafarea){

        $request->validate([
            'Nombres' => 'required',
            'ApPaterno' => 'required',
            'ApMaterno' => 'required',
            'Cargo' => 'required',
            'DocumentoIdentidad' => 'required',
            'Direccion' => 'required',
            'Email' => 'required',
            'Celular' => 'required',
            'Telefono' => 'required'
        ]);

        if(Auth::check()){
            $user = Auth::user();
            //Actualiza Contabilidad
            $mafarea->Nombres = strtoupper(trim($request->Nombres));
            $mafarea->ApPaterno = strtoupper(trim($request->ApPaterno));
            $mafarea->ApMaterno = strtoupper(trim($request->ApMaterno));
            $mafarea->Cargo = strtoupper(trim($request->Cargo));
            $mafarea->DocumentoIdentidad = $request->DocumentoIdentidad;
            $mafarea->Direccion = strtoupper(trim($request->Direccion));
            $mafarea->Email = strtolower(trim($request->Email));
            $mafarea->Celular = $request->Celular;
            $mafarea->Telefono = $request->Telefono;
            $mafarea->IdUsuarioCreado = $user->id;
            $mafarea->save();
            return redirect()->route('mafarea.show', $mafarea);
        }else{
            $mafareas = Mafarea::orderBy('id', 'desc')->paginate();
            return view('mafarea.index', compact('mafareas'));
        }
        /* $cliente->update($request->all()); */

    }

    public function changeState(Mafarea $mafarea){
        if(Auth::user()) {
            $mafarea = Mafarea::where('id', '=', $mafarea->id)->first();
            $mafarea->Estado = $mafarea->Estado == 1 ? 0 : 1;

            $mafarea->save();
            return redirect()->route('mafarea.index');
        }
    }
}
