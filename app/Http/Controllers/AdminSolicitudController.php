<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SolicitudApoyo;
use App\Models\FormularioAlimentacion;
use App\Models\FormularioTransporte;
use App\Models\FormularioMonetario;

class AdminSolicitudController extends Controller
{
    // Mostrar el panel con las solicitudes
    public function index()
    {
        // Traemos solo las que están En Espera
        $solicitudesPendientes = SolicitudApoyo::where('estado', 'En Espera')->orderBy('fechaSolicitud', 'desc')->get();
        
        // Llenar los datos del aprendiz dependiendo del tipo de formulario
        foreach($solicitudesPendientes as $solicitud) {
            if($solicitud->tipo_apoyo == 'Alimentacion') {
                $form = FormularioAlimentacion::find($solicitud->formulario_id);
            } elseif($solicitud->tipo_apoyo == 'Transporte') {
                $form = FormularioTransporte::find($solicitud->formulario_id);
            } elseif($solicitud->tipo_apoyo == 'Monetario') {
                $form = FormularioMonetario::find($solicitud->formulario_id);
            } else {
                $form = null;
            }

            // Le pasamos el nombre y la ficha a la vista
            if($form) {
                $solicitud->nombre = $form->nombre;
                $solicitud->ficha = $form->ficha;
            } else {
                $solicitud->nombre = 'Desconocido';
                $solicitud->ficha = 'N/A';
            }
        }

        // Retorna tu misma vista 'pagina' enviándole las solicitudes
        return view('pagina', compact('solicitudesPendientes'));
    }

    // Cambiar el estado (Aprobado / Denegado)
    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:En Espera,Aprobado,Denegado'
        ]);

        $solicitud = SolicitudApoyo::findOrFail($id);
        $solicitud->estado = $request->estado;
        $solicitud->save();

        return back()->with('success', 'Estado actualizado a: ' . $solicitud->estado);
    }
}