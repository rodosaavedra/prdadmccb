<?php

namespace App\Http\Controllers;

use App\Models\Macar;
use Illuminate\Http\Request;

use App\Models\Macat;
use App\Models\Madep;
use App\Models\Matlid;
use App\Models\Mdmie;

class MadepController extends Controller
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
        $madeps = Madep::where('maDepbaja', '=',0)
        ->get();
        return view('madep.index')->with('madeps', $madeps);
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();

        return view('madep.create');
    }
    public function createcar($maCarCcar)
    {
        $data = array(
            'tlideres' => Matlid::all(),
            'deptos' => Madep::where('madeps.maDepCdep', $maCarCcar)
            ->get(),
            'fam' => Madep::where('madeps.maDepCdep', "=", $maCarCcar)
            ->first()

        );
        return view('madep.createcar', $data);
        //return response()->json($data);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $madeps = new Madep();
        // $madeps->maDepCdep = $request->get('maDepCdep');
        $madeps->maDepNdep = $request->get('maDepNdep');
        $madeps->maDepFini = $request->get('maDepFini');
        $madeps->maDepCant = $request->get('maDepCant');
        $madeps->maDepObs = $request->get('maDepObs');
        $madeps->maDepTdep = $request->get('maDepTdep');
        $madeps->maDepLun = $request->get('maDepLun');
        $madeps->maDepMar = $request->get('maDepMar');
        $madeps->maDepMie = $request->get('maDepMie');
        $madeps->maDepJue = $request->get('maDepJue');
        $madeps->maDepVie = $request->get('maDepVie');
        $madeps->maDepSab = $request->get('maDepSab');
        $madeps->maDepDom = $request->get('maDepDom');
        $madeps->maDepDiar = $request->get('maDepDiar');
        $madeps->maDepedu = $request->get('maDepedu');
        $madeps->maDepbaja = $request->get('maDepbaja');
        $madeps->save();
        //**actualizar el ultimo registro en la  tabla en la columan id */
        $idcmie = $madeps->maDepCdep;
        $mdpers1 = Madep::find($idcmie);
        $mdpers1->id = $idcmie;
        $mdpers1->save();
        //return redirect('/madep')->with('created', 'ok');
        return redirect('/madep/createcar/' . $idcmie)->with('created', 'ok');
    }
    public function storecar(Request $request)
    {
        $macars = new Macar();

        //  $macars->maCarCcar = $request->get('maCarCcar');
        $macars->maCarCdep = $request->get('maCarCdep');
        $macars->maCarNom = $request->get('maCarNom');
        $macars->maCarDesc = $request->get('maCarDesc');
        $macars->maCarAct = $request->get('maCarAct');
        $macars->maCarBaja = $request->get('maCarBaja');
        $iddep = $request->get('maCarCdep');
        $macars->save();
        $idcmie = $macars->maCarCcar;
        $mdpers1 = Macar::find($idcmie);
        $mdpers1->id = $idcmie;
        $mdpers1->save();
        return redirect('/madep/' . $iddep . '/edit')->with('createdcar', 'ok');
        // return redirect('/macar')->with('created','ok');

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
    public function edit($maDepCdep)
    {
        $data = array(
            'lideres' => Mdmie::where('mdmies.mdMieBaja','=',0)->get(),
            'deptos' => Madep::where('madeps.maDepCdep','=',$maDepCdep)->get(),
            'tlideres' => Matlid::all(),
            'datacars' => Macar::where('macars.maCarCdep', $maDepCdep)
                ->get()
        );
        $madep = Madep::where('madeps.maDepCdep', $maDepCdep)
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

        return view('madep.edit', $data)->with('madep', $madep);
    }
    public function editcar(Request $request)
    {

        $macar = Macar::where('macars.maCarCcar', $request->id)->join('madeps', 'macars.maCarCdep', '=', 'madeps.maDepCdep')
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
        $lun = $request->get('maDepLun');
        $mar = $request->get('maDepMar');
        $mie = $request->get('maDepMie');
        $jue = $request->get('maDepJue');
        $vie = $request->get('maDepVie');
        $sab = $request->get('maDepSab');
        $dom = $request->get('maDepDom');
        $diar = $request->get('maDepDiar');
        $edu = $request->get('maDepedu');
        $baja = $request->get('maDepbaja');
        $estadolun = (isset($lun)) ? 1 : 0;
        $estadomar = (isset($mar)) ? 1 : 0;
        $estadomie = (isset($mie)) ? 1 : 0;
        $estadojue = (isset($jue)) ? 1 : 0;
        $estadovie = (isset($vie)) ? 1 : 0;
        $estadosab = (isset($sab)) ? 1 : 0;
        $estadodom = (isset($dom)) ? 1 : 0;
        $estadodiar = (isset($diar)) ? 1 : 0;
        $estadoedu = (isset($edu)) ? 1 : 0;
        $estadobaja = (isset($baja)) ? 1 : 0;
        $iddep = $request->get('maDepCdep');
        $madeps = Madep::find($maDepCdep);
        $madeps->maDepNdep = $request->get('maDepNdep');
        $madeps->maDepFini = $request->get('maDepFini');
        $madeps->maDepCant = $request->get('maDepCant');
        $madeps->maDepObs = $request->get('maDepObs');
        $madeps->maDepTdep = $request->get('maDepTdep');
        $madeps->maDepLun = $estadolun;
        $madeps->maDepMar = $estadomar;
        $madeps->maDepMie = $estadomie;
        $madeps->maDepJue = $estadojue;
        $madeps->maDepVie = $estadovie;
        $madeps->maDepSab = $estadosab;
        $madeps->maDepDom = $estadodom;
        $madeps->maDepDiar = $estadodiar;
        $madeps->maDepedu = $estadoedu;
        $madeps->maDepbaja = $estadobaja;
        $madeps->save();
        return redirect('/madep/' . $iddep . '/edit')->with('update', 'ok');
        // return redirect('/madep')->with('update', 'ok');
    }
    public function updatecar(Request $request, $maCarCcar)
    {
        //dd($request->input("lmaCarCcar"));

        $estadoBaja = $request->get('lmaCarBaja');
        $estadob = (isset($estadoBaja)) ? 1 : 0;

        $iddep = $request->get('lmaCarCdep');
        $macar = Macar::find($request->input("lmaCarCcar"));
        // $macar->mdMieCmie = $request->get('mdMieCmie');
        $macar->maCarCdep = $request->get('lmaCarCdep');
        $macar->maCarNom = $request->get('lmaCarNom');
        $macar->maCarDesc = $request->get('lmaCarDesc');
        $macar->maCarAct = $request->get('lmaCarAct');

        $macar->maCarBaja = $estadob;
        $macar->save();

        return redirect('/madep/' . $iddep . '/edit')->with('updatecar', 'ok');
    }
    public function estadoMadep(Request $request)
    {

        if ($request->isMethod('post')) {
            $id = $request->input("id");
            $madeps = Madep::find($id);
            $madeps->maDepbaja = $request->input('estado');
            $madeps->save();
            //  var_dump($nombre);
        }
        // $id = $request->get("idLocal");
        return redirect('/madep')->with('update', 'ok');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $madep = Madep::find($id);
        $madep->delete();
        return redirect('/madep')->with('deleted', 'ok');
    }
    public function destroycar($id)
    {
        $Mdmie = Macar::find($id);
        $iddep = $Mdmie->maCarCdep;
        $Mdmie->delete();
        //return redirect('/mdcar/')->with('deletedcar','ok');
        return redirect('/madep/' . $iddep . '/edit')->with('deletedcar', 'ok');
    }
    public function buscarFamilias(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Madep::select("mdFamCfam", "mdFamDfam")

                ->where('"mdFamDfam', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
}
