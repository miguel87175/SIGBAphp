<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aprendiz extends Model
{
    protected $table = 'aprendiz';
    protected $primaryKey = 'idaprendiz';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'ficha_idFicha',
        'acudiente_idAcudiente',
        'fechanacimiento',
        'edad',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}