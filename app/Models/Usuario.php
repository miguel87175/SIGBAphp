<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    public $timestamps = false;

    protected $fillable = [
        'nombres',
        'apellidos',
        'numdocumento',
        'correo',
        'telefono',
        'usuario',
        'contraseña',
        'rol',
    ];

    protected $hidden = [
        'contraseña',
    ];
}