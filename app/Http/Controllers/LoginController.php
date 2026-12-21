<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(Auth::check()) {
            $this->setSessions();

            //if(session('id_rol'))
            return view('dash.index');
        }
        return redirect()->route('auth.login');
    }
    public function showLoginForm()
    {
       //return view('auth.login');
       if(Auth::check()) {
        $this->setSessions();

        //if(session('id_rol'))
        return view('auth.login');
        }
        return redirect()->route('dash.index');
    }
    public function setSessions()
    {
        $user = Auth::user();
       // dd($user);
        $rol_usuario = RolUsuario::where("id_usuario", "=", (int)$user->id)->first();
        //dd($rol_usuario);
        $modulos = RolModulo::select('rol_modulos.id AS id_rol_modulo', 'rol_modulos.id_rol', 'rol_modulos.is_writer', 'rol_modulos.state', 'modulos.id AS id_modulo', 'modulos.nombre')
                ->join('modulos', 'modulos.id', 'rol_modulos.id_modulo')
                ->where("rol_modulos.id_rol", $rol_usuario->id_rol)
                ->where("rol_modulos.state", 1)
                ->get();
//dd($modulos);
        session();
        session(['id_rol' => $rol_usuario->id_rol]);
        session(['modulos' => $modulos]);
    }
}
