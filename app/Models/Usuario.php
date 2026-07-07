<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'contrasena',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    // Laravel usa 'password' internamente para auth; aquí lo mapeamos
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    public function codigosRecuperacion()
    {
        return $this->hasMany(CodigoRecuperacion::class);
    }
}
