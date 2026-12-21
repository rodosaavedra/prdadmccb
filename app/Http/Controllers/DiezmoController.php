<?php

namespace App\Http\Controllers;

use App\Models\Mdmie;
use App\Models\Diezmo;
use App\Models\Moneda;
use App\Models\Liqdzmo;
use App\Models\Dliqdzmo;
use App\Models\Apgestion;
use App\Models\Comprobante;
use App\Models\Dlle_diezmo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class DiezmoController extends Controller
{
    public function index(){
        $gestion = Apgestion::where('estado', 1)->where('estadotesoreria', 1)->first();

        $diezmos = Liqdzmo::join('comprobantes', 'comprobantes.NumeroComprobante', '=', 'liqdzmos.NumeroComprobante')
        ->where('liqdzmos.gestion',$gestion->id)
        ->select(
            'comprobantes.id AS nrocomp',
            'liqdzmos.NumeroComprobante',
            'liqdzmos.id',
            'liqdzmos.Monto',
            'liqdzmos.Fecha',
            'liqdzmos.Gestion',
            'liqdzmos.RecicbiDe',
            'liqdzmos.PorConceptoDe',
            'liqdzmos.IdUsuarioCreado',
            'liqdzmos.created_at',
            'liqdzmos.updated_at'
        )->get();

        return view('diezmo.index', compact('diezmos'));
    }
    public function create(){
        $monedas = Moneda::all();
        $gestion=Apgestion::where('estado',1)->where('estadotesoreria',1)->first();
        $mbros = Mdmie::join('diezmos', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
        ->where('diezmos.estado',1)
         ->where('diezmos.gestion', $gestion->id)
         ->select('mdmies.mdMieCmie','mdmies.mdMieNmie','diezmos.nro_dzmo','diezmos.gestion')
         ->get();
        return view('diezmo.create', compact('mbros','monedas','gestion'));
    }
    public function store(Request $request){
        //dd($request);

       if (Auth::user()) {
        $user = Auth::user();
        $FechaReg = date('Y-m-d', strtotime($request->Fecha)); // Formatea la fecha en 'Y-m-d'
        $gestion=Apgestion::where('estado',1)->where('estadotesoreria',1)->first();
        $diezmos = new Liqdzmo();
        $diezmos->NumeroComprobante= $request->NumeroComprobante;
        $diezmos->Monto = $request->Monto;
        $diezmos->Fecha = $FechaReg;
        $diezmos->Gestion = $gestion->id;
        $diezmos->RecicbiDe = $request->RecibiDe;
        $diezmos->PorConceptoDe = $request->PorConceptoDe;
        $diezmos->IdUsuarioCreado = $user->id;
        $diezmos->save();
        $ultimoId = Liqdzmo::latest('id')->first()->id;
        $data = json_decode($request->input('tabla-data'));

        foreach ($data as $row) {
            $GDest = Diezmo::where('gestion',$gestion->id)
            ->where('estado',1)
            ->where('nro_dzmo','=',$row->{'Nro'})->first();

            $id_mie= $GDest->id_mie;
            $id_dzmo2=$GDest->id;

            $dlledzmo = Dlle_diezmo::where('estado',1)
                                    ->where('mes',$request->mes)
                                    ->where('id_dzmo', $id_dzmo2)->first();


            $iddom=$row->{'Nro domingo'};
            //dd($iddom);
            switch($iddom){
                case 1:  $dlledzmo->pri=$row->{'Importe'};  break;
                case 2:  $dlledzmo->sec=$row->{'Importe'};  break;
                case 3:  $dlledzmo->ter=$row->{'Importe'};  break;
                case 4:  $dlledzmo->cua=$row->{'Importe'};  break;
                case 5:  $dlledzmo->qui=$row->{'Importe'};  break;
            }
            $dlledzmo->total = $dlledzmo->total + $row->{'Importe'};
            $dlledzmo->save(); //guarda el monto en la tarjeta de diezmo

            $ndom = substr($iddom, 0, 1);
           // dd($ndom);
            Dliqdzmo::create([
                'id_liqdzmo' => $ultimoId, //codigo liq
                'id_dzmo' => $id_dzmo2, //codigo interno diezmo
                'codmbro' => $id_mie,  //codigo membresia
                'mes' => $request->mes,
                'nrodom' => $ndom,
                'importe' => $row->{'Importe'},
            ]);
        }
            $comprobante = new Comprobante();
            $comprobante->NumeroComprobante = $request->NumeroComprobante != null ? trim($request->NumeroComprobante):null;
            $comprobante->TipoComprobante = trim($request->TipoComprobante);
            $comprobante->Monto = trim($request->Monto);
            $comprobante->Fecha = trim($request->Fecha);
            $comprobante->IdMoneda = trim($request->IdMoneda);
            $comprobante->RecicbiDe = strtoupper(trim($request->RecibiDe));
            $comprobante->PorConceptoDe = strtoupper(trim($request->PorConceptoDe));
            $comprobante->TipoPago = trim($request->TipoPago);
            $comprobante->NumeroBanco = strtoupper(trim($request->NumeroBanco));
            $comprobante->NombreBanco = strtoupper(trim($request->NombreBanco));
            $comprobante->IdUsuarioCreado = $user->id;
            $comprobante->save();
        // Redirigir al índice
        return Redirect::route('diezmo.index')
            ->with('ultimoId', $ultimoId);
    }
    }
    public function show(){

    }

    public function obtenernro(Request $request)
    {   //dd($request->nombre);
        //$proveedor = GuiaFlete::where('RemitenteNombre', 'LIKE', "%$request->nombre%")->get();
        $nro=$request->id;$mes=$request->mes;
        $items = Diezmo::select(
            'diezmos.nro_dzmo',
            'diezmos.id_mie',
            'mdmies.mdMieNmie',
            'diezmos.gestion',
            'dlle_diezmos.mes',
            'dlle_diezmos.pri',
            'dlle_diezmos.sec',
            'dlle_diezmos.ter',
            'dlle_diezmos.cua',
            'dlle_diezmos.qui',
            'dlle_diezmos.total'
        )
        ->join('dlle_diezmos', 'diezmos.id', '=', 'dlle_diezmos.id_dzmo')
        ->join('mdmies', 'mdmies.mdMieCmie', '=', 'diezmos.id_mie')
        ->where('diezmos.estado', '=', 1)
        ->where('diezmos.nro_dzmo', '=', $nro)
        ->where('dlle_diezmos.mes', '=', $mes)
        ->get();
        //dd($proveedor);
        //   echo ("<script>console.log('datos guia fletes: " . json_encode($proveedor) . "');</script>");
        return response(json_decode($items), 200)->header('Content-type', 'text/plain');
    }
    public function mostrarDlle(Request $request){
        $nro=$request->id;
        $items = Liqdzmo::join('dliqdzmos', 'liqdzmos.id', '=', 'dliqdzmos.id_liqdzmo')
            ->join('mdmies', 'mdmies.mdMieCmie', '=', 'dliqdzmos.codmbro')
            ->where('liqdzmos.id', '=', $nro)
            ->select(
                'liqdzmos.Fecha',
                'dliqdzmos.id_dzmo',
                'dliqdzmos.codmbro',
                'mdmies.mdMieNmie',
                'dliqdzmos.mes',
                'dliqdzmos.nrodom',
                'dliqdzmos.importe',
                'liqdzmos.NumeroComprobante',
                'liqdzmos.id',
                'liqdzmos.Gestion',
                'liqdzmos.Monto',
                'liqdzmos.RecicbiDe',
                'liqdzmos.PorConceptoDe'
            )
            ->get();

        // Ahora $resultado contiene los resultados de la consulta

        //dd($proveedor);
        //   echo ("<script>console.log('datos guia fletes: " . json_encode($proveedor) . "');</script>");
        return response(json_decode($items), 200)->header('Content-type', 'text/plain');
    }
}
