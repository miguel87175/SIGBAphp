<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormularioTransporte extends Model
{
    use HasFactory;

    protected $table = 'formulario_transporte';

    protected $fillable = [
        'usuario_id', 'nombre', 'documento', 'correo', 'telefono',
        'programa', 'ficha', 'jornada', 'centro',
        'localidad', 'barrio', 'medio_transporte', 'transbordos', 'tiempo', 'costo_diario', 'frecuencia', 'dificultad_rutas',
        'situacion', 'personas', 'ingresos', 'estrato',
        'justificacion'
    ];
}