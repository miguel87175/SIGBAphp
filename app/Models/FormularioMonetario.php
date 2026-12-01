<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormularioMonetario extends Model
{
    use HasFactory;

    protected $table = 'formulario_monetario';

    protected $fillable = [
        'usuario_id', 'nombre', 'documento', 'correo', 'telefono',
        'programa', 'ficha', 'jornada', 'centro', 'estado_formacion', 'tipo_oferta',
        'matricula', 'estrato', 'salud', 'contrato', 'laboral', 'beneficiario_previo', 'condicionamiento',
        'situacion', 'ingresos', 'dependientes', 'cabeza_hogar', 'victima', 'discapacidad', 'vivienda', 'zona', 'distancia',
        'justificacion'
    ];
}