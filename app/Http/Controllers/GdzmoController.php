<?php

namespace App\Http\Controllers;

use App\Models\Mdmie;
use App\Models\Diezmo;
use App\Models\Moneda;
use App\Models\Liqdzmo;
use App\Models\Dliqdzmo;
use App\Models\Apgestion;
use App\Models\Gdzmo;
use App\Models\Dlle_diezmo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class GdzmoController extends Controller
{
    public function index()
    {
        $gestiones = Apgestion::where('estado', '=', 1)->where('estadotesoreria', '=', 1)->first();
        $gst = $gestiones->id;

        $miembros = Mdmie::where('mdmies.mdMieBaja', '=', 0)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('diezmos')
                    ->whereColumn('diezmos.id_mie', 'mdmies.mdMieCmie')->where('diezmos.estado', '=', 1);
            })->orderBy('mdmies.mdMieNmie', 'ASC')->get();
        //dd($miembros);


        $diezmos = Diezmo::select(
                'diezmos.id',
                'diezmos.gestion',
                'diezmos.notas',
                'diezmos.estado',
                'mdmies.mdMieCmie as id_mie',
                'mdmies.mdMieNmie as persona',
                'diezmos.nro_dzmo',
                DB::raw('SUM(dlle_diezmos.total) AS total')
            )
            ->join('dlle_diezmos', 'dlle_diezmos.id_dzmo', '=', 'diezmos.id')
            ->join('mdmies', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
            ->where('diezmos.gestion', '=', $gst)
            ->groupBy(
                'diezmos.id',
                'diezmos.gestion',
                'diezmos.notas',
                'diezmos.estado',
                'mdmies.mdMieCmie',
                'mdmies.mdMieNmie',
                'diezmos.nro_dzmo'
            )
            ->get();

        // $resultados ahora contiene los resultados de la consulta
        /*
        $diezmos = Diezmo::join('dlle_diezmos', 'dlle_diezmos.id_dzmo', '=', 'diezmos.id')
        ->join('mdmies', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
        ->select('diezmos.id', 'diezmos.gestion', 'diezmos.notas', 'diezmos.estado',
        'mdmies.mdMieCmie  as id_mie', 'mdmies.mdMieNmie as persona','diezmos.nro_dzmo',
         DB::raw('SUM(dlle_diezmos.total) AS total'))
        ->where('diezmos.gestion', $gst)
       
        ->groupBy('dlle_diezmos.id_dzmo')
        ->get();*/
        /*
        $diezmos = Diezmo::where('diezmos.gestion', $gst)
            ->join('mdmies', 'diezmos.id_mie', '=', 'mdmies.mdMieCmie')
            ->orderBy('mdmies.mdMieNmie', 'ASC')
            ->select(
                'diezmos.id',
                'diezmos.nro_dzmo',
                'diezmos.id_mie',
                'diezmos.gestion',
                'diezmos.notas',
                'diezmos.estado',
                'mdmies.mdMieNmie as persona'
            )
            ->get();*/
        $gestion = Apgestion::where('estado', '=', 1)->where('estadotesoreria', '=', 1)->get();
        return view('gdzmo.index', compact('diezmos', 'miembros', 'gestion'));
    }
    public function create()
    {
        $mbros = Mdmie::where('mdmies.mdMieBaja', '=', 0)->orderBy('mdmies.mdMieNmie', 'asc')
            ->get();
        $gestion = Apgestion::where('estado', '=', 1)->where('estadotesoreria', '=', 1)->get();
        return view('gdzmo.create', compact('gestion', 'mbros'));
    }
    public function store(Request $request)
    {

        if (Auth::user()) {
            $user = Auth::user();
            // $FechaReg = date('Y-m-d', strtotime($request->Fecha)); // Formatea la fecha en 'Y-m-d'
            $gestion = Apgestion::where('estado', 1)->where('estadotesoreria', 1)->first();
            $diezmos = new Diezmo();
            $diezmos->nro_dzmo = $request->nrodzmra;
            $diezmos->gestion = $gestion->id;
            $diezmos->id_mie = $request->mdMieCmie;
            $diezmos->notas = $request->notas;
            $diezmos->IdUsuarioCreado = $user->id;
            $diezmos->estado = 1;
            $diezmos->save();

            // Redirigir al índice
            return Redirect::route('gdzmo.index')
                ->with('create', 'ok');
        }
    }
    public function storedlle(Request $request)
    {

        if (Auth::user()) {
            //  $user = Auth::user();
            // $FechaReg = date('Y-m-d', strtotime($request->Fecha)); // Formatea la fecha en 'Y-m-d'
            $gestion = Apgestion::where('estado', 1)->where('estadotesoreria', 1)->first();

            $dzmo = Diezmo::where('diezmos.estado', '=', 1)->where('diezmos.gestion', $gestion->id)
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))/*  */
                        ->from('dlle_diezmos')
                        ->whereColumn('dlle_diezmos.id_dzmo', 'diezmos.id')->where('dlle_diezmos.estado', '=', 1);
                })->orderBy('diezmos.nro_dzmo', 'ASC')->get();
            foreach ($dzmo as $d) {
                for ($i = 1; $i <= 12; $i++) {
                    $c = new Dlle_diezmo();
                    $c->id_dzmo = $d->id;
                    $c->nro_dzmo = $d->nro_dzmo;
                    $c->mes = $i;
                    $c->pri = 0;
                    $c->sec = 0;
                    $c->ter = 0;
                    $c->cua = 0;
                    $c->qui = 0;
                    $c->total = 0;
                    $c->estado=1;
                    $c->save();
                }
            }
            // Redirigir al índice
            return Redirect::route('gdzmo.index')
                ->with('create', 'ok');
        }
    }
    public function show()
    {
    }
    public function edit(Diezmo $diezmo)
    {
        $data = Diezmo::where('id', $diezmo->id)->first();

        return view('gdzmo.edit', $data);
    }
    public function editdzmo(Request $request)
    {
        $data = Diezmo::where('id', $request->id)->first();
        return response()->json(['diezmo' => $data]);
    }
    public function editddzmo(Request $request)
    {
       //dd($request->id_dzmo);
        $ddzmos= Dlle_diezmo::where('id_dzmo', $request->id_dzmo)->get();
       $nro_dzmo=$request->id_dzmo;

       $cod_dzmo = Diezmo::where('id', $request->id_dzmo)->first()->nro_dzmo;

        return view('gdzmo.editddzmo',compact('ddzmos','nro_dzmo','cod_dzmo') );
       // return response()->json(['ddiezmo' => $data]);
    }
    public function update(Request $request)
    {

        if (Auth::user()) {
            $user = Auth::user();
            $estado = (isset($request->lestado)) ? 1 : 0;
            // $FechaReg = date('Y-m-d', strtotime($request->Fecha)); // Formatea la fecha en 'Y-m-d'
            //$gestion=Apgestion::where('estado',1)->where('estadotesoreria',1)->first();
            dd($request);
            $diezmos = Diezmo::find($request->lid);
            $diezmos->nro_dzmo = $request->lnro_dzmo;
            $diezmos->notas = $request->lnotas;
            $diezmos->IdUsuarioCreado = $user->id;
            $diezmos->estado = $estado;
            $diezmos->save();

            // Redirigir al índice
            return Redirect::route('gdzmo.index')
                ->with('create', 'ok');
        }
    }
    public function updatemie(Request $request, $maDepCdep)
    {
        //  dd($request->get('lid'));
        $estadoBaja = $request->get('lestado');
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $mdmiedeps = Diezmo::find($request->get('lid'));
        $mdmiedeps->nro_dzmo = $request->get('lnro_dzmo');
        $mdmiedeps->notas = $request->get('lnotas');
        $mdmiedeps->estado =  $estado;
        $mdmiedeps->save();
        /****actualizar totales membresia * departamentos** */
        return Redirect::route('gdzmo.index')
            ->with('update', 'ok');

    }
    public function storedd(Request $request)
    {

        if (Auth::user()) {

           /*  $dzmo = Diezmo::where('diezmos.estado', '=', 1)->where('diezmos.gestion', $gestion->id)
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('dlle_diezmos')
                        ->whereColumn('dlle_diezmos.id_dzmo', 'diezmos.id')->where('dlle_diezmos.estado', '=', 1);
                })->orderBy('diezmos.nro_dzmo', 'ASC')->get(); */
               // $estadoBaja = $request->get('mdFamBaja');
                $id_dzmo= $request->get('id_dzmo');
                $nro_dzmo= $request->get('nro_dzmo');

                if ($request->has('ene')) { $this->addmes(1,$id_dzmo,$nro_dzmo);}
                if ($request->has('feb')) { $this->addmes(2,$id_dzmo,$nro_dzmo);}
                if ($request->has('mar')) { $this->addmes(3,$id_dzmo,$nro_dzmo);}
                if ($request->has('abr')) { $this->addmes(4,$id_dzmo,$nro_dzmo);}
                if ($request->has('may')) { $this->addmes(5,$id_dzmo,$nro_dzmo);}
                if ($request->has('jun')) { $this->addmes(6,$id_dzmo,$nro_dzmo);}
                if ($request->has('jul')) { $this->addmes(7,$id_dzmo,$nro_dzmo);}
                if ($request->has('ago')) { $this->addmes(8,$id_dzmo,$nro_dzmo);}
                if ($request->has('sep')) { $this->addmes(9,$id_dzmo,$nro_dzmo);}
                if ($request->has('oct')) { $this->addmes(10,$id_dzmo,$nro_dzmo);}
                if ($request->has('nov')) { $this->addmes(11,$id_dzmo,$nro_dzmo);}
                if ($request->has('dic')) { $this->addmes(12,$id_dzmo,$nro_dzmo);}

            // Redirigir al índice
            return Redirect::route('gdzmo.index')
                ->with('create', 'ok');
        }
    }
    public function addmes($i,$id_dzmo,$nro_dzmo){
            $c = new Dlle_diezmo();
            $c->id_dzmo = $id_dzmo;
            $c->nro_dzmo = $nro_dzmo;
            $c->mes = $i;
            $c->pri = 0;
            $c->sec = 0;
            $c->ter = 0;
            $c->cua = 0;
            $c->qui = 0;
            $c->total = 0;
            $c->estado=1;
            $c->save();
    }
    public function totalDzmo($id_dzmo){
        $resTotal = Dlle_diezmo::where('id_dzmo', $id_dzmo)
        ->select('id_dzmo', DB::raw('SUM(total) AS total'))
        ->groupBy('id_dzmo')
        ->first();
        return $resTotal->total;
    }

    public function estadoDiezmo(Request $request)
    {
       // dd($request);
        if ($request->isMethod('post')) {
            $id = $request->input("idLocal");
           // $estado = (isset($request->input('estadoLocal'))) ? 1 : 0;
          // dd($request->input('estadoLocal'));
            $mggrps = Diezmo::find($id);
            $mggrps->estado = $request->input('estadoLocal');
            $mggrps->save();
            //  var_dump($nombre);
        }
        return Redirect::route('gdzmo.index')
            ->with('update', 'ok');

    }
}
