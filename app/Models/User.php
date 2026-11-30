<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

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

    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    public function aprendiz()
    {
        return $this->hasOne(Aprendiz::class, 'usuario_id', 'id');
    }

    public function profesional()
    {
        return $this->hasOne(Profesional::class, 'usuario_id', 'id');
    }
}