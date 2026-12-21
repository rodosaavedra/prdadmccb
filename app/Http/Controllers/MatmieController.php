<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matmie;

class MatmieController extends Controller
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
        $matmies = Matmie::all();
        return view('matmie.index')->with('matmies', $matmies);
    }

    public function create()
    {

        return view('matmie.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $matmies = new Matmie();

        $matmies->maTMieCodTM = $request->get('maTMieCodTM');
        $matmies->maTMieNomTM = $request->get('maTMieNomTM');

        $matmies->save();

        return redirect('/matmie')->with('created','ok');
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
    public function edit($maTMieCodTM)
    {

        $matmie = Matmie::where('matmies.maTMieCodTM', $maTMieCodTM)
            ->select(
                'matmies.maTMieCodTM',
                'matmies.maTMieNomTM'
            )
            ->first();

        return view('matmie.edit')->with('matmie', $matmie);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $maTMieCodTM)
    {
        $matmie = Matmie::find($maTMieCodTM);

        $matmie->maTMieNomTM = $request->get('maTMieNomTM');
        $matmie->save();

        return redirect('/matmie')->with('update','ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $matmie = Matmie::find($id);
        $matmie->delete();
        return redirect('/matmie')->with('deleted','ok');
    }

}
