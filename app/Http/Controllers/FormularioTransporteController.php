<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormularioTransporte;

class FormularioTransporteController extends Controller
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
            'localidad' => 'required|string|max:80',
            'barrio' => 'nullable|string|max:80',
            'medio_transporte' => 'required|string',
            'transbordos' => 'required|string',
            'tiempo' => 'required|string',
            'costo_diario' => 'required|string',
            'frecuencia' => 'required|string',
            'dificultad_rutas' => 'required|string',
            'situacion' => 'required|string',
            'personas' => 'required|string',
            'ingresos' => 'required|string',
            'estrato' => 'nullable|string',
            'justificacion' => 'required|string|min:20|max:1500',
            'declaracion' => 'accepted'
        ]);

        // 2. Guardar en la base de datos
        $usuario_id = $request->input('usuario_id', 1); 

        FormularioTransporte::create([
            'usuario_id' => $usuario_id,
            'nombre' => $validated['nombre'],
            'documento' => $validated['documento'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'],
            'programa' => $validated['programa'],
            'ficha' => $validated['ficha'],
            'jornada' => $validated['jornada'],
            'centro' => $validated['centro'],
            'localidad' => $validated['localidad'],
            'barrio' => $validated['barrio'] ?? null,
            'medio_transporte' => $validated['medio_transporte'],
            'transbordos' => $validated['transbordos'],
            'tiempo' => $validated['tiempo'],
            'costo_diario' => $validated['costo_diario'],
            'frecuencia' => $validated['frecuencia'],
            'dificultad_rutas' => $validated['dificultad_rutas'],
            'situacion' => $validated['situacion'],
            'personas' => $validated['personas'],
            'ingresos' => $validated['ingresos'],
            'estrato' => $validated['estrato'] ?? 'No indicado',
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