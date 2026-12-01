<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar que los campos no vengan vacíos
        $request->validate([
            'loginUsuario' => 'required|string',
            'loginPassword' => 'required|string',
        ]);

        $loginInput = $request->input('loginUsuario');
        $passwordInput = $request->input('loginPassword');

        // 2. Buscar al usuario por correo o por nombre de usuario
        $usuario = Usuario::where('correo', $loginInput)
                          ->orWhere('usuario', $loginInput)
                          ->first();

        // 3. Verificar si existe y si la contraseña es correcta
        // OJO: Como tu columna se llama 'contraseña', se la pasamos a Hash::check
        if (!$usuario || !Hash::check($passwordInput, $usuario->contraseña)) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Usuario o contraseña incorrectos'
            ], 401); // 401 significa No Autorizado
        }

        // 4. (Opcional) Verificar el rol si es que lo envías desde el frontend
        $rolSeleccionado = strtolower($request->input('rolSeleccionado', 'aprendiz'));
        $rolReal = strtolower($usuario->rol);

        if ($rolSeleccionado === 'profesional' && $rolReal !== 'profesional') {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Tu cuenta no tiene rol de Profesional'
            ], 403); // 403 significa Prohibido
        }

        // 5. Si todo está bien, devolvemos éxito y los datos del usuario
        return response()->json([
            'ok' => true,
            'mensaje' => '¡Bienvenido, ' . $usuario->nombres . '!',
            'usuario' => [
                'id' => $usuario->id,
                'nombres' => $usuario->nombres,
                'correo' => $usuario->correo,
                'rol' => $usuario->rol
            ]
        ], 200);
    }
}