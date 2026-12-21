<?php

namespace App\Http\Controllers;

use App\Models\Profes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);
        if(Auth::user()){
            $user = Auth::user();
            //crea una origen nuevo

            $origen = new Profes();
            $origen->nombre = strtoupper(trim($request->input('name')));
            $origen->save();
            $profes = Profes::all();
            return response()->json(['success' => true, 'profes' => $profes]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Profes  $profes
     * @return \Illuminate\Http\Response
     */
    public function show(Profes $profes)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Profes  $profes
     * @return \Illuminate\Http\Response
     */
    public function edit(Profes $profes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Profes  $profes
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Profes $profes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Profes  $profes
     * @return \Illuminate\Http\Response
     */
    public function destroy(Profes $profes)
    {
        //
    }
}
