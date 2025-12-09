<?php

use App\Http\Controllers\MisVehiculosController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\RutasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirige a login
Route::get('/', function () {
    return redirect('/login');
});

// Mostrar el formulario de login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Procesar login
Route::post('/login', [AuthController::class, 'login']);

//Salir al Login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//////////////////////////////////////////////////////////

//Ruta para la página de HOME

Route::get('/home', [App\Http\Controllers\AuthController::class, 'home'])->middleware('auth');


////////////////////////
//Para confirmar el correo

Route::get('/confirmar-email/{email}',[AuthController::class,'confirmar_email']) ->name('confirmar.email');


////////////////////////////////////////////////////////

//Ruta para Registrarse 

Route::get('/registro', function(){
    return view('registro');
});

Route::post('/registro', [App\Http\Controllers\AuthController::class, 'registro']);


//////////////////////////////////////////////////////////
//Ruta para ver Mis Vehículos
Route::get('/mis-vehiculos', [MisVehiculosController::class, 'index'])
    ->name('vehiculos.index')->middleware('auth');

/////////////////////////////////////////////////////////
//Ruta para Añadir Vehículo
Route::post('/vehiculos/store', [VehiculoController::class, 'store'])->name('vehiculos.store');

///////////////////////////////////////////////////////
//Rutas para las rutas
Route::get('/rutas',[RutasController::class, 'index'])->name('rutas.index');

//crear ruta
Route::post('/rutas/crear', [RutasController::class, 'introducir_ruta'])
    ->name('rutas.crear')
    ->middleware('auth');

///////////////////////////////////////77
//Eliminar un vehiculo
Route::delete('/vehiculos/{matricula}',[VehiculoController::class,'eliminar_vehiculo'])
    ->name('vehiculos.eliminar')
    ->middleware('auth');

/////////////////////
//Mis rutas

Route::get('/mis-rutas', [RutasController::class, 'mis_rutas'])
    ->name('rutas.mias')
    ->middleware('auth');

//Actualizar una ruta
Route::get('/rutas/editar/{id}', [RutasController::class, 'editar_ruta'])
    ->middleware('auth')
    ->name('rutas.editar');

Route::post('/rutas/editar/{id}', [RutasController::class, 'actualizar_ruta'])
    ->middleware('auth')
    ->name('rutas.actualizar');

//Para eliminar una ruta
Route::delete('/rutas/eliminar/{id}', [RutasController::class, 'eliminar_ruta'])
    ->name('rutas.eliminar')
    ->middleware('auth');

////////////////////////////////
//Reservar Plaza
Route::get('/rutas/reservar', [RutasController::class, 'rutas_reservar'])->middleware('auth');
Route::post('/rutas/reservar', [RutasController::class, 'reservar'])->middleware('auth');


