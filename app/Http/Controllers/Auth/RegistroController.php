<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistroController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar los datos
        $validated = $request->validate([
            'regUsuario'  => ['required', 'string', 'min:3', 'max:120'],
            'regEmail'    => ['required', 'email', 'max:150', 'unique:usuario,correo'],
            'regNumDoc'   => ['required', 'string', 'min:6', 'max:20', 'unique:usuario,numdocumento'],
            'regPassword' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        // 2. Tomar el nombre completo tal cual lo escribió el usuario
        $nombreCompleto = trim($validated['regUsuario']);

        // 3. Generar nombre de usuario único
        $baseUsuario = Str::slug($validated['regUsuario'], '');
        $baseUsuario = $baseUsuario !== '' ? substr($baseUsuario, 0, 80) : 'user';
        $nick = $baseUsuario . rand(10, 999);

        // 4. Asignar rol
        $rol = $request->boolean('esProfesional') ? 'Profesional' : 'Aprendiz';

        // 5. Crear el usuario en la base de datos (SIN 'apellidos')
        $usuarioCreado = Usuario::create([
            'nombres'      => $nombreCompleto, // Guardamos todo aquí
            'numdocumento' => $validated['regNumDoc'],
            'correo'       => strtolower(trim($validated['regEmail'])),
            'telefono'     => $request->filled('regTelAcudiente') ? $request->input('regTelAcudiente') : null,
            'usuario'      => $nick,
            'contraseña'   => Hash::make($validated['regPassword']),
            'rol'          => $rol,
        ]);

        // 6. Retornar respuesta exitosa
        return response()->json([
            'ok' => true,
            'mensaje' => '¡Registro exitoso!',
            'id' => $usuarioCreado->id,
        ], 201);
    }
}