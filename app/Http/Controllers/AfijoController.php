<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AfijoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        return view('afijo.index');
    }
    public function create(){

    }
    public function show(){

    }
}
