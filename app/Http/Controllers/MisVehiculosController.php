<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class MisVehiculosController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        $vehiculos = $usuario->vehiculos; // Asumiendo que hay una relación definida en el modelo Usuario

        return view('MisVehiculos', compact('usuario', 'vehiculos'));
    }
}
