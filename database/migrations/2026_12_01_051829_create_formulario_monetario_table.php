<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formulario_monetario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuario')->onDelete('cascade');
            
            // Sección 1: Info personal
            $table->string('nombre', 100);
            $table->string('documento', 20);
            $table->string('correo', 120);
            $table->string('telefono', 20);

            // Sección 2: Info académica
            $table->string('programa', 120);
            $table->string('ficha', 30);
            $table->string('jornada', 50);
            $table->string('centro', 120);
            $table->string('estado_formacion', 50);
            $table->string('tipo_oferta', 80);

            // Sección 3: Requisitos
            $table->string('matricula', 20);
            $table->string('estrato', 50);
            $table->string('salud', 50);
            $table->string('contrato', 20);
            $table->string('laboral', 20);
            $table->string('beneficiario_previo', 20);
            $table->string('condicionamiento', 20);

            // Sección 4: Socioeconómico
            $table->string('situacion', 50);
            $table->string('ingresos', 50);
            $table->string('dependientes', 20);
            $table->string('cabeza_hogar', 20);
            $table->string('victima', 20);
            $table->string('discapacidad', 20);
            $table->string('vivienda', 50);
            $table->string('zona', 20);
            $table->string('distancia', 50);

            // Sección 5: Justificación
            $table->text('justificacion');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulario_monetario');
    }
};