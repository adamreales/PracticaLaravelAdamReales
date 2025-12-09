<?php

namespace App\Http\Controllers;

use App\Mail\RegistroMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login'); // Muestra la vista de login
    }   

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Autenticación exitosa
            return redirect()->intended('/home'); // Redirige al home
        }

        // Autenticación fallida
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no son correctas.',
        ])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    public function registro(Request $request)
    {
       
        $request->validate([
            'nombre' => 'required|string|max:100',
            'edad' => 'required|integer|min:0',
            'telefono' => 'required|string|max:15',
            'foto_perfil' => 'nullable|image|max:2048',
            'email' => 'required|string|email|max:150|unique:usuarios',
            'password' => 'required|string|min:6|confirmed',
        ]);

        
        $usuario = new \App\Models\Usuario();
        $usuario->nombre = $request->input('nombre');
        $usuario->edad = $request->input('edad');
        $usuario->telefono = $request->input('telefono');

        if ($request->hasFile('foto_perfil')) {
            $path = $request->file('foto_perfil')->store('fotos', 'public');
            $usuario->foto_perfil = $path;
        }

        
        $usuario->email = $request->input('email');
        $usuario->password = bcrypt($request->input('password'));
        $usuario->save();

        Mail::to($usuario->email)->send(new RegistroMail($usuario));

        // Redirigir al login con un mensaje de éxito
        return redirect('/login')->with('success', 'Registro exitoso. Ahora puedes iniciar sesión.');

    }

    public function home()
    {
        $usuario = Auth::user();
        $vehiculos = $usuario->vehiculos; // Asumiendo que hay una relación definida en el modelo Usuario

        $rutas = \App\Models\Rutas::with('DatosVehiculo')->get();

        return view('home', compact('usuario', 'vehiculos','rutas'));
    }

    public function confirmar_email($email)
    {
        $usuario = \App\Models\Usuario::where('email', $email)->first();

        if(!$usuario)
        {
            return redirect('/login')->with('error','Usuario no encontrado.');
        }

        $usuario->email_verified = 1;
        $usuario->save();

        return redirect('/login')->with('success','Correo vertificado correctamente.');
    }


}