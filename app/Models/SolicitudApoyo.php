<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudApoyo extends Model
{
    use HasFactory;

    protected $table = 'solicitud_apoyo';
    protected $primaryKey = 'idsolicitudapoyo';

    protected $fillable = [
        'tipo_apoyo',
        'formulario_id',
        'estado',
        'observacion',
        'fechaSolicitud',
        'aprendiz_idaprendiz',
        'apoyo_idapoyo'
    ];
}