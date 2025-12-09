<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rutas extends Model
{
    use HasFactory;
      protected $fillable = [
        'dia',
        'hora',
        'origen',
        'desti',
        'vehiculo',
        'places',
        'price',
        'descripcion'
    ];

    public function DatosVehiculo()
    {
        return $this->belongsTo(Vehiculos::class, 'vehiculo', 'matricula');
    }
}
