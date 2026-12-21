<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MafbajactController extends Controller
{
    public function index(Request $request){
        $modulos = session('modulos');
        $cont = $modulos->where('nombre', 'Personal')->count();

        if($cont > 0 && Auth::check())
        {
            $this->setSessions();
            $personal = trim($request->get('personal'));
            $buscado = $personal;
            if(!empty($personal)){
                $personas = Persona::select('personas.id as id', 'personas.Nombres as Nombres', 'personas.ApPaterno as ApPaterno', 'personas.ApMaterno as ApMaterno', 'personas.Cargo as Cargo', 'personas.DocumentoIdentidad as DocumentoIdentidad', 'personas.Direccion as Direccion', 'personas.Email as Email', 'personas.Celular as Celular', 'personas.Telefono as Telefono', 'personas.Estado as Estado', 'personas.created_at as creado', 'users.name as usuario')
                            ->join('users', 'personas.IdUsuarioCreado', '=', 'users.id')
                            ->where('personas.ApPaterno', 'LIKE', '%'. $personal .'%')
                            ->orWhere('personas.ApMaterno', 'LIKE', '%'. $personal .'%')
                            ->orWhere('personas.Cargo', 'LIKE', '%'. $personal .'%')
                            ->orWhere('personas.DocumentoIdentidad', 'LIKE', '%'. $personal .'%')
                            ->orWhere('personas.Email', 'LIKE', '%'. $personal .'%')
                            ->orderBy('Nombres', 'asc')
                            ->paginate(10);
            }
            else {
                $personas = Persona::select('personas.id as id', 'personas.Nombres as Nombres', 'personas.ApPaterno as ApPaterno', 'personas.ApMaterno as ApMaterno', 'personas.Cargo as Cargo', 'personas.DocumentoIdentidad as DocumentoIdentidad', 'personas.Direccion as Direccion', 'personas.Email as Email', 'personas.Celular as Celular', 'personas.Telefono as Telefono', 'personas.Estado as Estado', 'personas.created_at as creado', 'users.name as usuario')
                            ->join('users', 'personas.IdUsuarioCreado', '=', 'users.id')
                            ->orderBy('Nombres', 'asc')
                            ->paginate(10);
            }
            return view('persona.index', compact('personas', 'buscado'));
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
        return view('persona.create');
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
            $persona = new Persona();
            $persona->Nombres = strtoupper(trim($request->Nombres));
            $persona->ApPaterno = strtoupper(trim($request->ApPaterno));
            $persona->ApMaterno = strtoupper(trim($request->ApMaterno));
            $persona->Cargo = strtoupper(trim($request->Cargo));
            $persona->DocumentoIdentidad = $request->DocumentoIdentidad;
            $persona->Direccion = strtoupper(trim($request->Direccion));
            $persona->Email = strtolower(trim($request->Email));
            $persona->Celular = $request->Celular;
            $persona->Telefono = $request->Telefono;
            $persona->IdUsuarioCreado = $user->id;
            $persona->save();
        }
        return redirect()->route('persona.show', $persona);
    }

    public function show(Persona $persona){
        $persona = Persona::select('personas.id as id', 'personas.Nombres as Nombres', 'personas.ApPaterno as ApPaterno', 'personas.ApMaterno as ApMaterno', 'personas.Cargo as Cargo', 'personas.DocumentoIdentidad as DocumentoIdentidad', 'personas.Direccion as Direccion', 'personas.Email as Email', 'personas.Celular as Celular', 'personas.Telefono as Telefono', 'personas.created_at as creado', 'personas.Estado as Estado', 'users.name as usuario')
        ->join('users', 'personas.IdUsuarioCreado', '=', 'users.id')
        ->where('personas.id' , '=', $persona->id)
        ->first();
        return view('persona.show', compact('persona'));
    }

    public function edit(Persona $persona){

        return view('persona.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona){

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
            $persona->Nombres = strtoupper(trim($request->Nombres));
            $persona->ApPaterno = strtoupper(trim($request->ApPaterno));
            $persona->ApMaterno = strtoupper(trim($request->ApMaterno));
            $persona->Cargo = strtoupper(trim($request->Cargo));
            $persona->DocumentoIdentidad = $request->DocumentoIdentidad;
            $persona->Direccion = strtoupper(trim($request->Direccion));
            $persona->Email = strtolower(trim($request->Email));
            $persona->Celular = $request->Celular;
            $persona->Telefono = $request->Telefono;
            $persona->IdUsuarioCreado = $user->id;
            $persona->save();
            return redirect()->route('persona.show', $persona);
        }else{
            $personas = Persona::orderBy('id', 'desc')->paginate();
            return view('persona.index', compact('personas'));
        }
        /* $cliente->update($request->all()); */

    }

    public function changeState(Persona $persona){
        if(Auth::user()) {
            $persona = Persona::where('id', '=', $persona->id)->first();
            $persona->Estado = $persona->Estado == 1 ? 0 : 1;

            $persona->save();
            return redirect()->route('persona.index');
        }
    }
}
