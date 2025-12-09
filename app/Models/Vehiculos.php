<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class Vehiculos extends Model
{
    use HasFactory;

      protected $table = 'vehiculos';

    protected $primaryKey = 'matricula';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'marca',
        'modelo',
        'matricula',
        'any',
        'foto',
        'propietario'
    ];

    public function vehiculoPropietario()
    {
        return $this->belongsTo(Usuario::class, 'propietario', 'email');
    }

    public function rutas()
    {
        return $this->hasMany(Rutas::class,'vehiculo','matricula');
    }
}
