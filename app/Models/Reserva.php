<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{


    protected $table = 'reservas';

    protected $fillable = [
        'email',
        'id_ruta',
        'asientos_reservados',
        'estatus'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class,'email','email');
    }

    public function ruta()
    {
        return $this->belongsTo(Rutas::class,'id_ruta','id');
    }
}
