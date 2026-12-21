<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mdper;

class MdperController extends Controller
{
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
        $mdpers = Mdper::all();
        return view('mdper.index')->with('mdpers', $mdpers);
    }

    public function create()
    {
        return view('mdper.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $mdpers = new Mdper();
        // $mdpers->mdPerCPer = $request->get('mdPerCPer');
        if ($request->get('mdPerNomb')) {
            $mdpers->mdPerNomb = $request->get('mdPerNomb');
        }
        if ($request->get('mdPerAPat')) {
            $mdpers->mdPerAPat = $request->get('mdPerAPat');
        }
        if ($request->get('mdPerAMat')) {
            $mdpers->mdPerAMat = $request->get('mdPerAMat');
        }
        if ($request->get('mdPerACas')) {
            $mdpers->mdPerACas = $request->get('mdPerACas');
        }
        if ($request->get('mdPerCI')) {
            $mdpers->mdPerCI = $request->get('mdPerCI');
        }
        if ($request->get('mdPerFnac')) {
            $mdpers->mdPerFnac = $request->get('mdPerFnac');
        }
        if ($request->get('mdPerLnac')) {
            $mdpers->mdPerLnac = $request->get('mdPerLnac');
        }
        if ($request->get('mdPerSexo')) {
            $mdpers->mdPerSexo = $request->get('mdPerSexo');
        }


        //  $mdpers->id = $request->get('mdPerCPer');

        $mdpers->save();
        //**actualizar el ultimo registro en la  tabla en la columan id */
        $idcmie = $mdpers->mdPerCper;
        $mdpers1 = Mdper::find($idcmie);
        $mdpers1->id = $idcmie;
        $mdpers1->save();
        return redirect('/mdper')->with('created','ok');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($mdPerCPer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($mdPerCPer)
    {
        $mdper = Mdper::find($mdPerCPer);
        return view('mdper.edit')->with('mdper', $mdper);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $mdPerCPer)
    {
        $mdpers = Mdper::find($mdPerCPer);
        if ($request->get('mdPerNomb')) {
            $mdpers->mdPerNomb = $request->get('mdPerNomb');
        }
        if ($request->get('mdPerAPat')) {
            $mdpers->mdPerAPat = $request->get('mdPerAPat');
        }
        if ($request->get('mdPerAMat')) {
            $mdpers->mdPerAMat = $request->get('mdPerAMat');
        }
        if ($request->get('mdPerACas')) {
            $mdpers->mdPerACas = $request->get('mdPerACas');
        }
        if ($request->get('mdPerCI')) {
            $mdpers->mdPerCI = $request->get('mdPerCI');
        }
        if ($request->get('mdPerFnac')) {
            $mdpers->mdPerFnac = $request->get('mdPerFnac');
        }
        if ($request->get('mdPerLnac')) {
            $mdpers->mdPerLnac = $request->get('mdPerLnac');
        }
        if ($request->get('mdPerSexo')) {
            $mdpers->mdPerSexo = $request->get('mdPerSexo');
        }
        $mdpers->save();

        return redirect('/mdper')->with('update','ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mdper = Mdper::find($id);
        $mdper->delete();
        return redirect('/mdper')->with('deleted','ok');
    }
}
