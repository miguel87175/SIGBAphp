<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormularioMonetario;

class FormularioMonetarioController extends Controller
{
    public function store(Request $request)
    {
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
            'tipo_oferta' => 'required|string',
            'matricula' => 'required|string',
            'estrato' => 'required|string',
            'salud' => 'required|string',
            'contrato' => 'required|string',
            'laboral' => 'required|string',
            'beneficiario_previo' => 'required|string',
            'condicionamiento' => 'required|string',
            'situacion' => 'required|string',
            'ingresos' => 'required|string',
            'dependientes' => 'required|string',
            'cabeza_hogar' => 'required|string',
            'victima' => 'required|string',
            'discapacidad' => 'required|string',
            'vivienda' => 'required|string',
            'zona' => 'required|string',
            'distancia' => 'required|string',
            'justificacion' => 'required|string|min:20|max:1500',
            'declaracion' => 'accepted'
        ]);

        $usuario_id = $request->input('usuario_id', 1); 

        FormularioMonetario::create([
            'usuario_id' => $usuario_id,
            'nombre' => $validated['nombre'],
            'documento' => $validated['documento'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'],
            'programa' => $validated['programa'],
            'ficha' => $validated['ficha'],
            'jornada' => $validated['jornada'],
            'centro' => $validated['centro'],
            'estado_formacion' => $validated['estado_formacion'],
            'tipo_oferta' => $validated['tipo_oferta'],
            'matricula' => $validated['matricula'],
            'estrato' => $validated['estrato'],
            'salud' => $validated['salud'],
            'contrato' => $validated['contrato'],
            'laboral' => $validated['laboral'],
            'beneficiario_previo' => $validated['beneficiario_previo'],
            'condicionamiento' => $validated['condicionamiento'],
            'situacion' => $validated['situacion'],
            'ingresos' => $validated['ingresos'],
            'dependientes' => $validated['dependientes'],
            'cabeza_hogar' => $validated['cabeza_hogar'],
            'victima' => $validated['victima'],
            'discapacidad' => $validated['discapacidad'],
            'vivienda' => $validated['vivienda'],
            'zona' => $validated['zona'],
            'distancia' => $validated['distancia'],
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