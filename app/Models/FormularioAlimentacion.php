<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormularioAlimentacion extends Model
{
    use HasFactory;

    // Como el nombre de la tabla no sigue la regla estándar (plural en inglés), se la indicamos:
    protected $table = 'formulario_alimentacion';

    protected $fillable = [
        'usuario_id', 'nombre', 'documento', 'correo', 'telefono',
        'programa', 'ficha', 'jornada', 'centro',
        'estado_formacion', 'condicionamiento', 'apoyo_sostenimiento', 'registro_socioeconomico',
        'situacion', 'personas', 'ingresos', 'estrato', 'justificacion'
    ];
}