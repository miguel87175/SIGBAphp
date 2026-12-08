<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormularioAlimentacion;
use Illuminate\Support\Facades\Auth; // Lo usamos por si tienes el login con sesiones

class FormularioAlimentacionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar los datos
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'documento' => 'required|string|max:20',
            'correo' => 'required|email|max:120',
            'telefono' => 'required|string|max:20',
            'programa' => 'required|string|max:120',
            'ficha' => 'required|string|max:30',
            'jornada' => 'required|string',
            'centro' => 'required|string|max:120',
            'estado_formacion' => 'required|string',
            'condicionamiento' => 'required|string',
            'apoyo_sostenimiento' => 'required|string',
            'registro_socioeconomico' => 'required|string',
            'situacion' => 'required|string',
            'personas' => 'required|string',
            'ingresos' => 'required|string',
            'estrato' => 'nullable|string',
            'justificacion' => 'required|string|max:1500',
            'declaracion' => 'accepted' // Obliga a que el checkbox esté marcado
        ]);

        // 2. Crear el registro
        // Nota: Como aún no has dicho cómo guardas la sesión del usuario, 
        // le pasaremos un ID temporal o el que tengas. 
        // Si usas el localStorage para la sesión, deberías enviar el 'usuario_id' desde el JS.
        // Por ahora, si no hay usuario, lo dejamos en null (o quitamos la regla foreign).
        
        $formulario = FormularioAlimentacion::create([
            'usuario_id' => $request->input('usuario_id', 1), // <-- Aquí deberías pasar el ID del usuario logueado
            'nombre' => $validated['nombre'],
            'documento' => $validated['documento'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'],
            'programa' => $validated['programa'],
            'ficha' => $validated['ficha'],
            'jornada' => $validated['jornada'],
            'centro' => $validated['centro'],
            'estado_formacion' => $validated['estado_formacion'],
            'condicionamiento' => $validated['condicionamiento'],
            'apoyo_sostenimiento' => $validated['apoyo_sostenimiento'],
            'registro_socioeconomico' => $validated['registro_socioeconomico'],
            'situacion' => $validated['situacion'],
            'personas' => $validated['personas'],
            'ingresos' => $validated['ingresos'],
            'estrato' => $validated['estrato'],
            'justificacion' => $validated['justificacion'],
        ]);

                // ... (código anterior donde guardas en FormularioAlimentacion) ...

        // CREAR LA SOLICITUD EN ESTADO EN ESPERA
                // CREAR LA SOLICITUD EN ESTADO EN ESPERA
        \App\Models\SolicitudApoyo::create([
            'tipo_apoyo' => 'Alimentacion', // <-- Cambia esto a 'Transporte' o 'Monetario'
            'formulario_id' => $formulario->id, // <-- Asegúrate de que tu variable se llame $formulario
            'estado' => 'En Espera',
            'fechaSolicitud' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'mensaje' => '¡Solicitud de alimentación enviada! Estado actual: En Espera.'
        ], 201);
    }
}
