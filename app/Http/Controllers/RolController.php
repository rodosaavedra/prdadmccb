<?php

namespace App\Http\Controllers;

use App\Models\Modulo;
use App\Models\Rol;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RolController extends Controller
{
    public function index(Request $request){
        $modulos = session('modulos');
        $cont = $modulos->where('nombre', 'ROLES')->count();

        if($cont > 0 && Auth::check())
        {
            $this->setSessions();
            $rol = trim($request->get('rol'));
            $buscado = $rol;
            if(!empty($rol)){
                $roles = Rol::select('rols.id', 'rols.nombre', 'rols.id_usuario_creado', 'rols.created_at', 'rols.updated_at', 'users.name AS usuario')
                        ->join('users', 'rols.id_usuario_creado', '=', 'users.id')
                        ->where('rols.nombre', 'LIKE', '%'. $rol .'%')
                        ->orderBy('nombre', 'asc')
                        ->paginate(10);
            }
            else {
                $roles = Rol::select('rols.id', 'rols.nombre', 'rols.id_usuario_creado', 'rols.created_at', 'rols.updated_at', 'users.name AS usuario')
                        ->join('users', 'rols.id_usuario_creado', '=', 'users.id')
                        ->orderBy('nombre', 'asc')
                        ->paginate(10);
            }
            return view('roles.index', compact('roles', 'buscado'));
        }
        else {
            $modulo = "Roles";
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
        $submenus = RolModulo::select('rol_modulos.id AS id_rol_modulo', 'rol_modulos.id_rol', 'rol_modulos.is_writer', 'rol_modulos.state', 'modulos.id AS id_modulo', 'submenus.nombre')
                ->join('modulos', 'modulos.id', '=', 'rol_modulos.id_modulo')
                ->join('submenus', 'modulos.id', '=', 'submenus.id_modulo')
                ->where('rol_modulos.id_rol', $rol_usuario->id_rol)
                ->where('rol_modulos.state', 1)
                ->get();
        session();
        session(['id_rol' => $rol_usuario->id_rol]);
        session(['modulos' => $modulos]);
        session(['submenus' => $submenus]);
    }

    public function create(){
        return view('roles.create');
    }

    public function store(Request $request){
        $request->validate([
            'nombre' => 'required'
        ]);

        if(Auth::user()){
            $user = Auth::user();
            $rol = new Rol();
            $rol->nombre  = strtoupper(trim($request->nombre));
            $rol->id_usuario_creado = $user->id;
            $rol->created_at = Carbon::now();
            $rol->updated_at = null;
            $rol->save();
            $aux_rol = Rol::latest()->value('id');

            $modulos = Modulo::select('id')->get();

            // Insertar los modulos al usuario
            foreach($modulos as $modulo) {
                $rolmodulo = new RolModulo();
                $rolmodulo->id_rol = $aux_rol;
                $rolmodulo->id_modulo = $modulo->id;
                $rolmodulo->id_usuario_creado = $user->id;
                $rolmodulo->is_writer = 0;
                $rolmodulo->state = 0;
                $rolmodulo->save();
            }
            return redirect()->route('roles.index');
        }
    }

    public function edit(Rol $rol){
        return view('roles.edit', compact('rol'));
    }

    public function update(Request $request, Rol $rol){
        $request->validate([
            'nombre' => 'required'
        ]);

        if(Auth::user()){
            $rol->nombre  = strtoupper(trim($request->nombre));

            $rol->updated_at = Carbon::now();
            $rol->save();
            return redirect()->route('roles.index');
        }
    }

    public function modulosAsignados(Rol $rol){
        $modulos = Modulo::select('modulos.id AS id_modulo', 'modulos.nombre', 'rol_modulos.id', 'rol_modulos.id_rol', 'rol_modulos.is_writer', 'rol_modulos.state')
                ->join('rol_modulos', function($join) use ($rol)
                {
                    $join->on('rol_modulos.id_modulo', '=', 'modulos.id');
                    $join->on('rol_modulos.id_rol', '=', Modulo::raw((int)$rol->id));
                })
                ->orderBy('nombre', 'asc')
                ->paginate(20);
        $rol = $rol->find((int)$rol->id);
        return view('roles.modulos-asignados', compact('modulos', 'rol'));
    }

    public function updateRolModulo(Request $request){
        if(Auth::user()){
            $user = Auth::user();
            $rolmodulo = RolModulo::find($request->id_rol_modulo);
            //$rolmodulo->is_writer = 0; //$request->;
            $rolmodulo->state = $rolmodulo->state == 1 ? 0 : 1;
            $rolmodulo->save();

            $rol = Rol::where('id', '=', $request->id_rol)->first();
            return redirect()->route('roles.modulos_asignados', $rol);
        }
    }

    public function updateWriterRolModulo(Request $request){
        if(Auth::user()){
            $user = Auth::user();
            $rolmodulo = RolModulo::find($request->id_rol_modulo);
            //$rolmodulo->is_writer = 0; //$request->;
            $rolmodulo->is_writer = $rolmodulo->is_writer == 1 ? 0 : 1;
            $rolmodulo->save();

            $rol = Rol::where('id', '=', $request->id_rol)->first();
            return redirect()->route('roles.modulos_asignados', $rol);
        }
    }
}
