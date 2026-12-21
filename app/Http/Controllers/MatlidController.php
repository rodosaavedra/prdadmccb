<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matlid;

class MatlidController extends Controller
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
        $matlids = Matlid::all();
        return view('matlid.index')->with('matlids', $matlids);
    }

    public function create()
    {

        return view('matlid.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $matlids = new Matlid();

        $matlids->maTlidCod = $request->get('maTlidCod');
        $matlids->maTlidNom = $request->get('maTlidNom');
        $matlids->maTlidDesc = $request->get('maTlidDesc');
        $matlids->maTlidBaja = $request->get('maTlidBaja');

        $matlids->save();

        return redirect('/matlid')->with('created','ok');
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
    public function edit($maTlidCod)
    {

        $matlid = Matlid::where('matlids.maTlidCod', $maTlidCod)
            ->select(
                'matlids.maTlidCod',
                'matlids.maTlidNom',
                'matlids.maTlidDesc',
                'matlids.maTlidBaja'
            )
            ->first();

        return view('matlid.edit')->with('matlid', $matlid);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $maTlidCod)
    {
        $matlid = Matlid::find($maTlidCod);

      //  $matlid->maTlidCod = $request->get('maTlidCod');
        $matlid->maTlidNom = $request->get('maTlidNom');
        $matlid->maTlidDesc = $request->get('maTlidDesc');
        $matlid->maTlidBaja = $request->get('maTlidBaja');

        $matlid->save();

        return redirect('/matlid')->with('update','ok');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $matlid = Matlid::find($id);
        $matlid->delete();
        return redirect('/matlid')->with('deleted','ok');
    }

}
