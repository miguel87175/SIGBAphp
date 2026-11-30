<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Aprendiz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistroController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombres'         => 'required|string|max:120',
            'apellidos'       => 'required|string|max:120',
            'numdocumento'    => 'required|integer|unique:usuario,numdocumento',
            'correo'          => 'required|email|max:150|unique:usuario,correo',
            'telefono'        => 'nullable|integer',
            'usuario'         => 'required|string|max:100|unique:usuario,usuario',
            'contraseña'      => 'required|string|min:6',
            'rol'             => 'nullable|string|max:40',
            // Campos específicos de aprendiz (ajusta según tu formulario)
            'ficha_idFicha'   => 'nullable|integer|exists:ficha,idFicha',
            'fechanacimiento' => 'nullable|string|max:40',
            'edad'            => 'nullable|integer',
        ]);

        DB::transaction(function () use ($datos) {
            $rol = $datos['rol'] ?? 'aprendiz';

            $user = User::create([
                'nombres'      => $datos['nombres'],
                'apellidos'    => $datos['apellidos'],
                'numdocumento' => $datos['numdocumento'],
                'correo'       => $datos['correo'],
                'telefono'     => $datos['telefono'] ?? null,
                'usuario'      => $datos['usuario'],
                'contraseña'   => Hash::make($datos['contraseña']),
                'rol'          => $rol,
            ]);

            if ($rol === 'aprendiz') {
                Aprendiz::create([
                    'usuario_id'      => $user->id,
                    'ficha_idFicha'   => $datos['ficha_idFicha'] ?? null,
                    'fechanacimiento' => $datos['fechanacimiento'] ?? null,
                    'edad'            => $datos['edad'] ?? null,
                ]);
            }
        });

        return redirect()->route('login')->with('success', 'Registro exitoso.');
    }
}