<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitud_apoyo', function (Blueprint $table) {
            // 1. Agregamos la columna para saber a qué formulario pertenece (Alimentación, Transporte, etc.)
            $table->string('tipo_apoyo', 50)->after('idsolicitudapoyo'); // Ej: 'Alimentacion', 'Transporte', 'Monetario'
            
            // 2. Agregamos el ID de la tabla específica (formulario_alimentacion, formulario_transporte, etc.)
            $table->unsignedBigInteger('formulario_id')->nullable()->after('tipo_apoyo');

            // 3. Nos aseguramos de que el estado tenga un valor por defecto
            $table->string('estado', 60)->default('En Espera')->change();
        });
    }

    public function down(): void
    {
        Schema::table('solicitud_apoyo', function (Blueprint $table) {
            $table->dropColumn(['tipo_apoyo', 'formulario_id']);
        });
    }
};