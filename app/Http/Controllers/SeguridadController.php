<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeguridadController extends Controller
{
    public function acceso($modulo) {
        $mensaje = "No tienes permisos para acceder a esta sección";
        return view('seguridad.acceso', compact('mensaje', 'modulo'));
    }
}
