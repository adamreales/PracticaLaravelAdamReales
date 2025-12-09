<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculos; // IMPORTANTE

class VehiculoController extends Controller
{
    public function store(Request $request)
    {
        // Validar los datos
        $validatedData = $request->validate([
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'matricula' => 'required|string|max:20|unique:vehiculos,matricula',
            'any' => 'required|integer|min:1900|max:' . date('Y'),
            'foto' => 'nullable|image|max:2048',
        ]);

        // Crear nuevo vehículo
        $vehiculo = new Vehiculos();
        $vehiculo->marca = $validatedData['marca'];
        $vehiculo->modelo = $validatedData['modelo'];
        $vehiculo->matricula = $validatedData['matricula'];
        $vehiculo->any = $validatedData['any'];

        // Guardar el id del usuario autenticado
        $vehiculo->propietario = auth()->user()->email;

        // Guardar foto si existe
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('vehiculos', 'public');
            $vehiculo->foto = $path; // almacena la ruta completa
        }

        // Guardar en DB
        $vehiculo->save();

        return redirect('/home')->with('success', 'Vehículo agregado correctamente.');
    }

    public function eliminar_vehiculo($matricula)
    {
        $vehiculo = Vehiculos::where('matricula',$matricula)->first();

        if($vehiculo->propietario !== auth()->user()->email)
        {
             return redirect()->back()->with('error', 'No tienes permiso para eliminar este vehículo.');
        }

        $vehiculo->delete();//Borra el coche
        return redirect('/mis-vehiculos')->with('succees','Vehiculo eliminado correctamente.');
    }
}
