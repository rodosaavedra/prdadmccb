<?php

namespace App\Http\Controllers;

use App\Models\Mggrp;
use App\Models\Rol;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
        // public function __construct()
        // {
        //     $this->middleware('auth');
        // }

    public function index(Request $request){
        $modulos = session('modulos');
      //  dd($modulos);
        $cont = $modulos->where('nombre', 'ADMINISTRACION')->count();

        if($cont > 0 && Auth::check())
        {
            $this->setSessions();
            $usuario = trim($request->get('usuario'));
            $buscado = $usuario;
            if(!empty($usuario)){
                $usuarios = User::select('users.id','users.name', 'users.email', 'users.estado', 'users.created_at', 'users.updated_at', 'rols.nombre')
                            ->join('rol_usuarios', 'rol_usuarios.id_usuario', '=', 'users.id')
                            ->where('users.name', 'LIKE', '%'. $usuario .'%')
                            ->orWhere('users.email', 'LIKE', '%'. $usuario .'%')
                            ->join('rols', 'rols.id', '=', 'rol_usuarios.id_rol')
                            ->orderBy('name', 'asc')
                            ->paginate(10);
            }
            else {
                $usuarios = User::select('users.id','users.name', 'users.email', 'users.estado', 'users.created_at', 'users.updated_at', 'rols.nombre')
                        ->join('rol_usuarios', 'rol_usuarios.id_usuario', '=', 'users.id')
                        ->join('rols', 'rols.id', '=', 'rol_usuarios.id_rol')
                        ->orderBy('name', 'asc')
                        ->paginate(10);
            }
            return view('usuario.index', compact('usuarios', 'buscado'));
        }
        else {
            $modulo = "Usuarios";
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
        $roles = Rol::all();
        $regiones = Mggrp::all();
        return view('usuario.create', compact('roles','regiones'));
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'id_region' =>'required'
        ]);

        if(Auth::user()){
            $user = Auth::user();
            $usuario = new User();

            $usuario->name  = strtoupper(trim($request->name));
            $usuario->email = strtolower(trim($request->email));
            $usuario->password = bcrypt($request->password);
            $usuario->id_region = trim($request->id_region);
            $usuario->created_at = Carbon::now();
            $usuario->save();
            $aux_usuario = User::latest()->value('id');

            $rol_usuario = new RolUsuario();
            $rol_usuario->id_usuario = $aux_usuario;
            $rol_usuario->id_rol = (int)$request->id_rol;
            $rol_usuario->id_usuario_creado = $user->id;
            $rol_usuario->save();

            return redirect()->route('usuario.index');
        }
    }

    public function edit(User $user){
        $user->password = "";
        $roles = Rol::all();
        $regiones = Mggrp::all();
        $id_rol = 0;
        $id_reg=0;
        try {
            $id_rol = RolUsuario::where('id_usuario', '=', $user->id)->first()->id_rol;
        }
        catch (Throwable $e) {}

        if($id_rol != 0)
            $rolx = Rol::find($id_rol);
        else
            $rolx = null;

        try {
                $id_reg = User::where('id', '=', $user->id)->first()->id_region;

            }
        catch (Throwable $e) {}

            if($id_reg != 0)
                $regx = Mggrp::find($id_reg);
            else
                $regx = null;
//dd($regx);
        return view('usuario.edit', compact('user', 'roles', 'rolx','regiones','regx'));
    }

    public function update(Request $request, User $user){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'id_rol' => 'required',
            'id_region' => 'required'
        ]);

        if(Auth::user()){
            $user->name  = strtoupper(trim($request->name));
            $user->email = strtolower(trim($request->email));
            //if($user->password != Hash::check('plain-text', $request->password)) {
                $user->id_region = trim($request->id_region);
            if($request->password != "" || !empty($request->password)) {
                $user->password = bcrypt($request->password);
            }
            //$user->updated_at = Carbon::now();
            $user->save();

            $rol_usuario = RolUsuario::where('id_usuario', $user->id)->first();
            $rol_usuario = RolUsuario::find($rol_usuario->id);
            $rol_usuario->id_rol = (int)$request->id_rol;
            $rol_usuario->save();

            return redirect()->route('usuario.index');
        }
    }

    public function show(User $user){
        $usuario = User::where('id' , '=', $user->id)
        ->first();

        return view('usuario.show', Compact('usuario'));
    }

    public function changeState(User $user){
        if(Auth::user()){
            $usuario = User::find($user->id);
            $usuario->estado = $user->estado == 1 ? 0 : 1;
            $usuario->save();
            return redirect()->route('usuario.index');
        }
    }

    public function changePsw()
    {
        //dd("hola a todos");
        if (Auth::check()) {

            return view('usuario.chgpsw');
        } else {
            $modulo = "Usuarios";
            return redirect()->route('seguridad.acceso', $modulo);
        }
    }
    public function updcambio(Request $request)
    {

        $request->validate([
            'password' => 'required',
            'newpsw' => 'required',
        ]);
        $user1 = Auth::user();

        if (Hash::check($request->password, $user1->password)) {
            $user =User::find($user1->id);
            $user->password = Hash::make($request->newpsw);
            $user->save();

            return redirect()->route('home.index')->with('success', 'Contraseña actualizada con éxito.');
        }
        return redirect()->back()->with('error', 'La contraseña actual no es válida.');
    }
}
