<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formulario_transporte', function (Blueprint $table) {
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

            // Sección 3: Desplazamiento
            $table->string('localidad', 80);
            $table->string('barrio', 80)->nullable();
            $table->string('medio_transporte', 100);
            $table->string('transbordos', 50);
            $table->string('tiempo', 50);
            $table->string('costo_diario', 50);
            $table->string('frecuencia', 50);
            $table->string('dificultad_rutas', 100);

            // Sección 4: Socioeconómico
            $table->string('situacion', 50);
            $table->string('personas', 50);
            $table->string('ingresos', 50);
            $table->string('estrato', 50)->nullable();

            // Sección 5: Justificación
            $table->text('justificacion');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulario_transporte');
    }
};