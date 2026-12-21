<?php

namespace App\Http\Controllers;

use App\Models\Mdmie;
use App\Models\RolModulo;
use App\Models\RolUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function index()
    {
        if(Auth::check()) {
            $this->setSessions();

            //if(session('id_rol'))
            return view('index');
        }
        return redirect()->route('dash.index');
        /******* */
       // $data1 = $this->resumen1();
        // echo("<script>console.log('datos dlle de ventas: ".json_encode($data1)."');</script>");
       /* $datos = Mdmie::all();
        $data = array(
            'datos' => $datos,

        );

        return view('dash.index',$data);*/
    }
    public function setSessions()
    {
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
    public function resumen1()
    {

        $resu1 = Mdmie::join('maCats', 'mdMies.mdMieClas', '=', 'macats.maCatClas')
            ->join('maTmies', 'maTmies.maTmiecodtm', '=', 'maCats.maCatTmie')
            ->where('mdMies.mdMieBaja', '=', 0)
            ->select(
                'macats.maCatTmie',
                'matmies.matmienomtm',
                'macats.macatsexo',
                'mdMies.mdMieClas',
                'macats.macatncat',
                DB::raw('COUNT(mdmies.mdMieCmie) as cantidad')
            )
            ->groupBy('macats.macattmie')->groupBy('macats.macatsexo')->groupBy('mdmies.mdmieclas')
            ->get();
        return $resu1;
    }
}
