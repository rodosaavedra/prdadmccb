<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mdmiedep;
use App\Models\Mdmie;
use App\Models\Madep;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MdmiedepExport;
use Illuminate\Support\Facades\DB;

class MdmiedepController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $madeps = Madep::where('maDepbaja', '=', 0)
            ->where('maDepTdep', '=', 'MINISTERIO')->ORwhere('maDepTdep', '=', 'EDUCACION')
            ->get();
        return view('mdmiedep.index')->with('madeps', $madeps);
    }

    public function create()
    {

        $data = array(
            'miembros' => Mdmie::all(),
            'deptos' => Madep::all(),

        );
        return view('mdmiedep.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $estadoBaja = $request->get('mdMieDepBaja');
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $iddep = $request->get('mdMieDepCdep');
        $mdmiedeps = new Mdmiedep();

        $mdmiedeps->mdMieDepCdep = $request->get('mdMieDepCdep');
        $mdmiedeps->mdMieDepCmie = $request->get('mdMieDepCmie');
        $mdmiedeps->mdMieDepTmie = $request->get('mdMieDepTmie');
        $mdmiedeps->mdMieDepNotas = $request->get('mdMieDepNotas');
        $mdmiedeps->mdMieDepBaja = $estado;

        $mdmiedeps->save();
        return redirect('/mdmiedep/' . $iddep . '/edit')->with('created', 'ok');
        //return redirect('/mdmiedep')->with('created', 'ok');
    }
    public function storemie(Request $request)
    {
        $estado = 0;
        $iddep = $request->get('mdMieCdep');
        $mdmiedeps = new Mdmiedep();
        $mdmiedeps->mdMieDepCdep = $request->get('mdMieCdep');
        $mdmiedeps->mdMieDepCmie = $request->get('mdMieCmie');
        $mdmiedeps->mdMieDepTmie = $request->get('mdMieTmie');
        $mdmiedeps->mdMieDepNotas = $request->get('mdMieNotas');
        $mdmiedeps->mdMieDepBaja = $estado;

        $mdmiedeps->save();
        return redirect('/mdmiedep/' . $iddep . '/edit')->with('created', 'ok');
        //return redirect('/mdmiedep')->with('created', 'ok');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($mdMieCPer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = array(
            'miembros' => Mdmie::where('mdmies.mdMieBaja', '=', 0)
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('mdmiedeps')
                        ->whereColumn('mdmiedeps.mdMieDepCmie', 'mdmies.mdMieCmie');
                })->orderBy('mdmies.mdMieNmie', 'ASC')->get(),
            'miembros2' => Mdmie::where('mdmies.mdMieBaja', '=', 0)->orderBy('mdmies.mdMieNmie', 'ASC')->get(),
            'madeps' => Madep::where('madeps.maDepCdep', '=', $id)->get(),
            'deptos' => Madep::where('madeps.maDepCdep', '=', $id)->get(),
            'mdmiedep' => Mdmiedep::where('mdmiedeps.mdMieDepCdep', $id)->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
                ->join('madeps', 'mdmiedeps.mdMieDepCdep', '=', 'madeps.maDepCdep')
                ->orderBy('mdmies.mdMieNmie', 'ASC')
                ->select(
                    'mdmiedeps.id',
                    'mdmiedeps.mdMieDepCdep',
                    'mdmiedeps.mdMieDepCmie',
                    'mdmiedeps.mdMieDepTmie',
                    'mdmiedeps.mdMieDepNotas',
                    'mdmiedeps.mdMieDepBaja',
                    'mdmies.mdMieNmie as persona',
                    'madeps.maDepNdep as depto'
                )
                ->get()
        );

        $madep = Madep::where('madeps.maDepCdep', $id)
            ->select(
                'madeps.maDepCdep',
                'madeps.maDepNdep',
                'madeps.maDepFini',
                'madeps.maDepCant',
                'madeps.maDepObs',
                'madeps.maDepTdep',
                'madeps.maDepLun',
                'madeps.maDepMar',
                'madeps.maDepMie',
                'madeps.maDepJue',
                'madeps.maDepVie',
                'madeps.maDepSab',
                'madeps.maDepDom',
                'madeps.maDepDiar',
                'madeps.maDepedu',
                'madeps.maDepbaja'
            )
            ->first();
        return view('mdmiedep.edit', $data)->with('madep', $madep);
    }
    public function editmie(Request $request)
    {
        //dd($request->id);
        $macar = Mdmiedep::where('mdmiedeps.id', $request->id)->join('mdmies', 'mdmiedeps.mdMieDepCmie', '=', 'mdmies.mdMieCmie')
            ->join('madeps', 'mdmiedeps.mdMieDepCdep', '=', 'madeps.maDepCdep')
            ->select(
                'mdmiedeps.id',
                'mdmiedeps.mdMieDepCdep',
                'mdmiedeps.mdMieDepCmie',
                'mdmiedeps.mdMieDepTmie',
                'mdmiedeps.mdMieDepNotas',
                'mdmiedeps.mdMieDepBaja',
                'mdmies.mdMieNmie as persona',
                'madeps.maDepNdep as depto'
            )
            ->first();

        return response()->json($macar);
        //return view('madep.editmie', $data)->with('mdmie', $mdmie);

    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $maDepCdep)
    {
        //dd($maDepCdep);

        $iddep = $request->get('maDepCdep');
        $madeps = Madep::find($maDepCdep);
        $madeps->maDepNdep = $request->get('maDepNdep');
        $madeps->maDepCant = $request->get('maDepCant');
        $madeps->maDepObs = $request->get('maDepObs');
        $madeps->maDepTdep = $request->get('maDepTdep');
        $madeps->save();
        return redirect('/mdmiedep/' . $iddep . '/edit')->with('update', 'ok');
    }
    public function updatemie(Request $request, $maDepCdep)
    {
        //  dd($request->get('lid'));
        $estadoBaja = $request->get('lmdMieDepBaja');
        $estado = (isset($estadoBaja)) ? 1 : 0;
        $iddep = $request->get('lmdMieDepCdep');
        $mdmiedeps = Mdmiedep::find($request->get('lid'));

        $mdmiedeps->mdMieDepCdep = $request->get('lmdMieDepCdep');
        $mdmiedeps->mdMieDepCmie = $request->get('lmdMieDepCmie');
        $mdmiedeps->mdMieDepTmie = $request->get('lmdMieDepTmie');
        $mdmiedeps->mdMieDepNotas = $request->get('lmdMieDepNotas');
        $mdmiedeps->mdMieDepBaja =  $estado;

        $mdmiedeps->save();
        /****actualizar totales membresia * departamentos** */
        // $madeps=MaDep::find($iddep);
        // $madeps->maDepCant = $madeps->maDepCant + 1;
        // $madeps->save();
        return redirect('/mdmiedep/' . $iddep . '/edit')->with('updatecar', 'ok');
        //return redirect('/mdmiedep')->with('update', 'ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroymie($id)
    {
        $mdmiedep = Mdmiedep::find($id);
        $iddep = $mdmiedep->mdMieDepCdep;
        $mdmiedep->delete();
        return redirect('/mdmiedep/' . $iddep . '/edit')->with('deleted', 'ok');
    }

    public function buscarMembresias(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Mdmie::select("mdMieCmie", "mdMieNmie")

                ->where('"mdMieNmie', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
    public function mdmiedepExport(Request $request, $id)
    {

        if ($request->isMethod('get')) {
            $data = array(
                'id' => $id

            );
            // echo("<script>console.log('datos de consulta mdmiecontroler: ".json_encode($data)."');</script>");
        }

        return (new MdmiedepExport($data))->download('membresiadep.xlsx');
    }
    public function estadoMadepbaja(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("idLider");
            $mggrps = Mdmiedep::find($id);
            $mggrps->mdLidBaja = $request->input('estadoBaja');
            $mggrps->save();
            $id = $mggrps->mdLidCmie;
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/mdmie/' . $id . '/edit')->with('update', 'ok');
    }
}
