<?php

namespace App\Http\Controllers;

use App\Mail\EliminarRutaMail;
use Illuminate\Http\Request;
use App\Models\Rutas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Vehiculos;
use App\Mail\RegistroRutasMail;
use App\Mail\EliminarRuta;
use App\Models\Reserva;
use App\Mail\ConfirmarReservaMail;

class RutasController extends Controller
{
   
    public function index()
    {
        $rutas = Rutas::with('DatosVehiculo')->get();

         $misVehiculos = Auth::user()->vehiculos;

        return view('rutas', compact('rutas','misVehiculos'));
    }

    public function introducir_ruta(Request $request)
    {
        $validateData = $request->validate([
        'dia'     => 'required|date',
        'hora' => 'required|date_format:H:i',
        'origen'  => 'required|string|max:255',
        'desti'   => 'required|string|max:255',
        'vehiculo' => 'required|string|max:255', // matrícula 
        'places'  => 'required|integer|min:1',
        'price'   => 'required|numeric|min:0',
        'descripcion' => 'required|string|max:255',
    ]);

    // CREAR RUTA
    $ruta = new Rutas();
    $ruta->dia     = $request->dia;
    $ruta->hora = $request->hora;
    $ruta->origen  = $request->origen;
    $ruta->desti   = $request->desti;
    $ruta->vehiculo = $request->vehiculo;
    $ruta->places  = $request->places;
    $ruta->price   = $request->price;
    $ruta->descripcion = $request->descripcion;

    $ruta->save(); // GUARDAR EN BD

      $vehiculo = Vehiculos::where('matricula', $request->vehiculo)->first();

     if (!$vehiculo) {
        return redirect()->back()->with('error', 'Vehículo no encontrado.');
    }

    $usuario = $vehiculo->vehiculoPropietario;

    if (!$usuario) {
        return redirect()->back()->with('error', 'Propietario no encontrado.');
    }

    
    Mail::to($usuario->email)->send(new RegistroRutasMail($ruta));
    

    return redirect('/rutas')->with('success', 'Ruta añadida correctamente.');
    }

   public function mis_rutas()
    {
        // rutas creadas por el usuario actual
        $misRutas = Rutas::whereHas('DatosVehiculo', function ($query) {
            $query->where('propietario', Auth::user()->email);
        })->get();

        $misReservas = Reserva::where('email', Auth::user()->email)
        ->with('ruta')
        ->get();

        return view('mis_rutas', compact('misRutas','misReservas'));
    }

    public function eliminar_ruta($id)
    {
        $ruta = Rutas::find($id);

        if (!$ruta) {
            return redirect()->back()->with('error', 'Ruta no encontrada.');
        }

        // Cargar relación
        $ruta->load('DatosVehiculo');

        $vehiculo = $ruta->DatosVehiculo;
        $usuario = $vehiculo->vehiculoPropietario;

        // Validación de seguridad
        if ($vehiculo->propietario !== Auth::user()->email) {
            return redirect()->back()->with('error', 'No puedes eliminar esta ruta.');
        }

        // COPIA COMPLETA DE LA RUTA ANTES DE BORRAR
        $rutaData = $ruta->replicate();

        // Enviar correo con la copia (todos los datos intactos)
        Mail::to($usuario->email)->send(new EliminarRutaMail($rutaData));

        
        $ruta->delete();

        return redirect('/mis-rutas')->with('success', 'Ruta eliminada correctamente.');
    }

    public function rutas_reservar(Request $request)
    {
        $rutas = Rutas::whereHas('DatosVehiculo', function ($query) {
            $query->where('propietario', '!=', Auth::user()->email);
        });

        if($request->filled('origen'))
        {
            $rutas->where('origen','like','%' . $request->origen . '%');
        }

        if ($request->filled('desti')) {
            $rutas->where('desti', 'like', '%' . $request->desti . '%');
        }

        $rutas = $rutas->get();


        return view('rutas_reservar', compact('rutas'));
    }

    public function reservar(Request $request)
    {
        $request->validate([
            'id_ruta' => 'required|integer',
            'plazas' => 'required|integer|min:1'
        ]);

        $ruta = Rutas::find($request->id_ruta);

        if (!$ruta) {
            return back()->with('error', 'Ruta no encontrada');
        }

        if ($request->plazas > $ruta->places) {
            return back()->with('error', 'No hay suficientes plazas disponibles.');
        }

        // Crear la reserva
        $reserva = Reserva::create([
            'email' => Auth::user()->email,
            'id_ruta' => $ruta->id,
            'asientos_reservados' => $request->plazas,
            'estatus' => true
        ]);

        // Actualizar plazas restantes
        $ruta->places -= $request->plazas;
        $ruta->save();

        // Enviar correo de confirmación
        Mail::to(Auth::user()->email)->send(new ConfirmarReservaMail($reserva, $ruta));

        return back()->with('success', 'Reserva realizada con éxito. Se ha enviado un correo de confirmación.');
    }

    public function editar_ruta($id)
    {
        $ruta = Rutas::find($id);

        if(!$ruta)
        {
            return redirect()->back()->with('error','Ruta no encontrada');
        }

        $ruta->load('DatosVehiculo');

        if($ruta->DatosVehiculo->propietario !== Auth::user()->email)
        {
            return redirect()->back()->with('error', 'No puedes editar esta ruta.');
        }

        return view('editar_ruta',compact('ruta'));
    }

    public function actualizar_ruta(Request $request, $id)
    {
        $ruta = Rutas::find($id);

        if (!$ruta) {
            return redirect()->back()->with('error', 'Ruta no encontrada.');
        }

        $ruta->load('DatosVehiculo');

        // Seguridad
        if ($ruta->DatosVehiculo->propietario !== Auth::user()->email) {
            return redirect()->back()->with('error', value: 'No puedes actualizar esta ruta.');
        }

        // Validación
        $request->validate([
            'dia' => 'required|date',
            'hora' => 'required',
            'origen' => 'required|string',
            'desti' => 'required|string',
            'places' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'descripcion' => 'required|string'
        ]);

        // Guardar cambios
        $ruta->update([
            'dia' => $request->dia,
            'hora' => $request->hora,
            'origen' => $request->origen,
            'desti' => $request->desti,
            'places' => $request->places,
            'price' => $request->price,
            'descripcion' => $request->descripcion
        ]);

        return redirect('/mis-rutas')->with('success', 'Ruta actualizada correctamente.');
    }

    
}
