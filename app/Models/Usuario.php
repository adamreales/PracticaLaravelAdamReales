<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Nette\Schema\Elements\Base;

class Usuario extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;
    protected $fillable = [
        'nombre',
        'edad',
        'telefono',
        'foto_perfil',
        'email',
        'password'
    ];

    public function username()
    {
        return 'email';
    }

    public function vehiculos()
    {
        return $this->hasMany(Vehiculos::class, 'propietario', 'email');
    }

}
