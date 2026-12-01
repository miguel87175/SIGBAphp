<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formulario_alimentacion', function (Blueprint $table) {
            $table->id();
            // Relación con el usuario (Aprendiz)
            $table->foreignId('usuario_id')->constrained('usuario')->onDelete('cascade');
            
            // Sección 1
            $table->string('nombre', 100);
            $table->string('documento', 20);
            $table->string('correo', 120);
            $table->string('telefono', 20);

            // Sección 2
            $table->string('programa', 120);
            $table->string('ficha', 30);
            $table->string('jornada', 50);
            $table->string('centro', 120);

            // Sección 3
            $table->string('estado_formacion', 50);
            $table->string('condicionamiento', 50);
            $table->string('apoyo_sostenimiento', 50);
            $table->string('registro_socioeconomico', 50);

            // Sección 4
            $table->string('situacion', 100);
            $table->string('personas', 50);
            $table->string('ingresos', 100);
            $table->string('estrato', 50)->nullable();

            // Sección 5
            $table->text('justificacion');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulario_alimentacion');
    }
};