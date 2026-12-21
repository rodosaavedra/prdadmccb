<?php

namespace App\Http\Controllers;

use App\Models\Maftaf;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaftafController extends Controller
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
                $maftafs = Maftaf::select('maftafs.mafTAFId as id', 'maftafs.mafTAFNomb as Nombres', 'maftafs.mafTAFDesc as Descrip', 'maftafs.mafTAFBaja', 'maftafs.created_at as creado', 'users.name as usuario')
                            ->join('users', 'maftafs.IdUsuarioCreado', '=', 'users.id')
                            ->where('maftafs.mafTAFNomb', 'LIKE', '%'. $personal .'%')
                            ->orWhere('maftafs.mafTAFDesc', 'LIKE', '%'. $personal .'%')

                            ->orWhere('users.name', 'LIKE', '%'. $personal .'%')
                            ->orderBy('Nombres', 'asc')
                            ->get();
            }
            else {
                $maftafs = Maftaf::select('maftafs.mafTAFId as id', 'maftafs.mafTAFNomb as Nombres', 'maftafs.mafTAFDesc as Descrip', 'maftafs.mafTAFBaja',  'maftafs.created_at as creado', 'users.name as usuario')
                            ->join('users', 'maftafs.IdUsuarioCreado', '=', 'users.id')
                            ->orderBy('Nombres', 'asc')
                            ->get();
            }
            return view('maftaf.index', compact('maftafs', 'buscado'));
        }
        else {
            $modulo = "Tipo de activo";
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
        return view('maftaf.create');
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
            $maftaf = new Maftaf();
            $maftaf->Nombres = strtoupper(trim($request->Nombres));
            $maftaf->ApPaterno = strtoupper(trim($request->ApPaterno));
            $maftaf->ApMaterno = strtoupper(trim($request->ApMaterno));
            $maftaf->Cargo = strtoupper(trim($request->Cargo));
            $maftaf->DocumentoIdentidad = $request->DocumentoIdentidad;
            $maftaf->Direccion = strtoupper(trim($request->Direccion));
            $maftaf->Email = strtolower(trim($request->Email));
            $maftaf->Celular = $request->Celular;
            $maftaf->Telefono = $request->Telefono;
            $maftaf->IdUsuarioCreado = $user->id;
            $maftaf->save();
        }
        return redirect()->route('maftaf.show', $maftaf);
    }

    public function show(Maftaf $maftaf){
      //  dd($maftaf);
        $maftaf = Maftaf::select('maftafs.mafTAFId as id', 'maftafs.mafTAFNomb as Nombres', 'maftafs.mafTAFDesc as Descrip', 'maftafs.mafTAFBaja', 'maftafs.created_at as creado', 'users.name as usuario')
        ->join('users', 'maftafs.IdUsuarioCreado', '=', 'users.id')
        ->where('maftafs.mafTAFId' , '=', $maftaf->mafTAFId)
        ->first();
        return view('maftaf.show', compact('maftaf'));
    }

    public function edit(Maftaf $maftaf){

        return view('maftaf.edit', compact('maftaf'));
    }

    public function update(Request $request, Maftaf $maftaf){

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
            $maftaf->Nombres = strtoupper(trim($request->Nombres));
            $maftaf->ApPaterno = strtoupper(trim($request->ApPaterno));
            $maftaf->ApMaterno = strtoupper(trim($request->ApMaterno));
            $maftaf->Cargo = strtoupper(trim($request->Cargo));
            $maftaf->DocumentoIdentidad = $request->DocumentoIdentidad;
            $maftaf->Direccion = strtoupper(trim($request->Direccion));
            $maftaf->Email = strtolower(trim($request->Email));
            $maftaf->Celular = $request->Celular;
            $maftaf->Telefono = $request->Telefono;
            $maftaf->IdUsuarioCreado = $user->id;
            $maftaf->save();
            return redirect()->route('maftaf.show', $maftaf);
        }else{
            $maftafs = Maftaf::orderBy('id', 'desc')->paginate();
            return view('maftaf.index', compact('maftafs'));
        }
        /* $cliente->update($request->all()); */

    }

    public function changeState(Maftaf $maftaf){
        if(Auth::user()) {
            $maftaf = Maftaf::where('mafTAFId', '=', $maftaf->id)->first();
            $maftaf->mafTAFBaja = $maftaf->mafTAFBaja == 1 ? 0 : 1;

            $maftaf->save();
            return redirect()->route('maftaf.index');
        }
    }
}
