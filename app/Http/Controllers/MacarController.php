<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Macar;
use App\Models\Madep;
use App\Models\Macat;
use App\Models\Matlid;
class MacarController extends Controller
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
        //
       // $macars = Macar::all();
        $macars = Macar::join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')
        ->join('matlids', 'macars.maCarAct', '=', 'matlids.maTlidCod')
        ->select(
                'macars.maCarCcar',
                'macars.maCarCdep',
                'macars.maCarNom',
                'macars.maCarDesc',
                'macars.maCarAct',
                'macars.maCarBaja',
                'madeps.maDepNdep as depto',
                'matlids.maTlidNom as tlideres'

            )
            ->get();
        return view('macar.index')->with('macars', $macars);
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'tlideres' => Matlid::all(),
            'deptos' => Madep::all()

        );

        return view('macar.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $macars = new Macar();

      //  $macars->maCarCcar = $request->get('maCarCcar');
        $macars->maCarCdep = $request->get('maCarCdep');
        $macars->maCarNom = $request->get('maCarNom');
        $macars->maCarDesc = $request->get('maCarDesc');
        $macars->maCarAct = $request->get('maCarAct');
        $macars->maCarBaja = $request->get('maCarBaja');

        $macars->save();
        $idcmie = $macars->maCarCcar;
        $mdpers1 = Macar::find($idcmie);
        $mdpers1->id= $idcmie;
        $mdpers1->save();
        return redirect('/macar')->with('created','ok');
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
    public function edit($maCarCcar)
    {
        $data = array(
            'tlideres' => Matlid::all(),
            'deptos' => Madep::all()

        );

        $macar = Macar::where('macars.maCarCcar', $maCarCcar)->join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')
        ->join('matlids', 'macars.maCarAct', '=', 'matlids.maTlidCod')
        ->select(
                'macars.maCarCcar',
                'macars.maCarCdep',
                'macars.maCarNom',
                'macars.maCarDesc',
                'macars.maCarAct',
                'macars.maCarBaja',
                'madeps.maDepNdep as depto',
                'matlids.maTlidNom as tlideres'

            )
            ->first();

        return view('macar.edit', $data)->with('macar', $macar);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $maCarCcar)
    {
        $baja = $request->get('maCarBaja');
        $estado = (isset($baja)) ? 1 : 0;
        $macar = Macar::find($maCarCcar);
        //$macar->maCarCcar = $request->get('maCarCcar');
        $macar->maCarCdep = $request->get('maCarCdep');
        $macar->maCarNom = $request->get('maCarNom');
        $macar->maCarDesc = $request->get('maCarDesc');
        $macar->maCarAct = $request->get('maCarAct');
        $macar->maCarBaja = $estado;

        $macar->save();

        return redirect('/macar')->with('update','ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $macar = Macar::find($id);
        $macar->delete();
        return redirect('/macar')->with('deleted','ok');
    }

    public function buscarDeptos(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Madep::select("maDepCdep", "maDepNdep")

                ->where('"maDepNdep', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
}
