<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mdmie;
use App\Models\Macat;
use App\Models\Mdfam;
class MacatController extends Controller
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
        $mdmies = Mdmie::all();
        return view('mdmie.index')->with('mdmies', $mdmies);
    }

    public function create()
    {
        // $clasificacion = Macat::all();
        // $familia = MdFam::all();
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::all()

        );

        return view('mdmie.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $mdmies = new Mdmie();

        $mdmies->mdMieCmie = $request->get('mdMieCmie');
        $mdmies->mdMieNmie = $request->get('mdMieNmie');
        $mdmies->mdMieDir = $request->get('mdMieDir');
        $mdmies->mdMieTelf = $request->get('mdMieTelf');
        $mdmies->mdMieEciv = $request->get('mdMieEciv');
        $mdmies->mdMieCPer = $request->get('mdMieCPer');
        $mdmies->mdMieCI = $request->get('mdMieCI');
        $mdmies->mdMieSexo = $request->get('mdMieSexo');
        $mdmies->mdMieFnac = $request->get('mdMieFnac');
        $mdmies->mdMieLnac = $request->get('mdMieLnac');
        $mdmies->mdMieFConv = $request->get('mdMieFConv');
        $mdmies->mdMieLConv = $request->get('mdMieLConv');
        $mdmies->mdMieFBau = $request->get('mdMieFBau');
        $mdmies->mdMieLBau = $request->get('mdMieLBau');
        $mdmies->mdMieHabLen = $request->get('mdMieHabLen');
        $mdmies->mdMieBauES = $request->get('mdMieBauES');
        $mdmies->mdMieClas = $request->get('mdMieClas');
        $mdmies->mdMieCfam = $request->get('mdMieCfam');
        $mdmies->mdMieObs = $request->get('mdMieObs');
        $mdmies->mdMieBaja = $request->get('mdMieBaja');
        $mdmies->mdMieEmail = $request->get('mdMieEmail');
        $mdmies->mdMieParen = $request->get('mdMieParen');
        $mdmies->save();

        return redirect('/mdmie');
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
    public function edit($mdMieCmie)
    {
        $data = array(
            'clasificacion' => Macat::all(),
            'familia' => Mdfam::all()

        );
        // $mdmie = Mdmie::find($mdMieCmie);
        // $clas=$mdmie['mdMieClas'];
        // $desc = Mdmie::find($clas);
        // return view('mdmie.edit',compact('clasificacion','desc'))->with('mdmie',$mdmie);

        $mdmie = Mdmie::where('mdmies.mdMieCmie', $mdMieCmie)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->join('mdfams', 'mdmies.mdMieCfam', '=', 'mdfams.mdFamCfam')
            ->select(
                'mdmies.mdMieCmie',
                'mdmies.mdMieNmie',
                'mdmies.mdMieDir',
                'mdmies.mdMieTelf',
                'mdmies.mdMieEciv',
                'mdmies.mdMieCPer',
                'mdmies.mdMieCI',
                'mdmies.mdMieSexo',
                'mdmies.mdMieFnac',
                'mdmies.mdMieLnac',
                'mdmies.mdMieFConv',
                'mdmies.mdMieLConv',
                'mdmies.mdMieFBau',
                'mdmies.mdMieLBau',
                'mdmies.mdMieHabLen',
                'mdmies.mdMieBauES',
                'mdmies.mdMieClas',
                'mdmies.mdMieCfam',
                'mdmies.mdMieObs',
                'mdmies.mdMieBaja',
                'mdmies.mdMieEmail',
                'mdmies.mdMieParen',
                'macats.maCatNcat as clasificacion',
                'mdfams.mdFamDfam as familia'
            )
            ->first();

        return view('mdmie.edit', $data)->with('mdmie', $mdmie);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $mdMieCmie)
    {
        $mdmie = Mdmie::find($mdMieCmie);
        $mdmie->mdMieCmie = $request->get('mdMieCmie');
        $mdmie->mdMieNmie = $request->get('mdMieNmie');
        $mdmie->mdMieDir = $request->get('mdMieDir');
        $mdmie->mdMieTelf = $request->get('mdMieTelf');
        $mdmie->mdMieCPer = $request->get('mdMieCPer');
        $mdmie->mdMieCI = $request->get('mdMieCI');
        $mdmie->mdMieSexo = $request->get('mdMieSexo');
        $mdmie->mdMieFnac = $request->get('mdMieFnac');
        $mdmie->mdMieLnac = $request->get('mdMieLnac');
        $mdmie->mdMieFConv = $request->get('mdMieFConv');
        $mdmie->mdMieLConv = $request->get('mdMieLConv');
        $mdmie->mdMieFBau = $request->get('mdMieFBau');
        $mdmie->mdMieLBau = $request->get('mdMieLBau');
        $mdmie->mdMieHabLen = $request->get('mdMieHabLen');
        $mdmie->mdMieBauES = $request->get('mdMieBauES');
        $mdmie->mdMieClas = $request->get('mdMieClas');
        $mdmie->mdMieCfam = $request->get('mdMieCfam');
        $mdmie->mdMieObs = $request->get('mdMieObs');
        $mdmie->mdMieBaja = $request->get('mdMieBaja');
        $mdmie->mdMieEmail = $request->get('mdMieEmail');
        $mdmie->mdMieParen = $request->get('mdMieParen');
        $mdmie->save();

        return redirect('/mdmie');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mdmie = Mdmie::find($id);
        $mdmie->delete();
        return redirect('/mdmie');
    }

    public function buscarFamilias(Request $request)

    {

        $familias = [];


        if ($request->has('q')) {

            $search = $request->q;

            $familias = Mdfam::select("mdFamCfam", "mdFamDfam")

                ->where('"mdFamDfam', 'LIKE', "%$search%")

                ->get();
        }

        return response()->json($familias);
    }
}
