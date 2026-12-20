<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notas_materia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->cascadeOnDelete();
            $table->foreignId('materia_id')->constrained('materias')->cascadeOnDelete();
            $table->foreignId('profesor_id')->nullable()->constrained('profesores')->nullOnDelete();

            // 1° y 2° parcial + recuperatorios
            $table->decimal('parcial_1', 5, 2)->nullable();
            $table->decimal('rec_parcial_1', 5, 2)->nullable();
            $table->decimal('parcial_2', 5, 2)->nullable();
            $table->decimal('rec_parcial_2', 5, 2)->nullable();

            // Trabajo práctico (opcional) + recuperatorio
            $table->decimal('trabajo_practico', 5, 2)->nullable();
            $table->decimal('rec_trabajo_practico', 5, 2)->nullable();

            // Examen final + recuperatorio
            $table->decimal('examen_final', 5, 2)->nullable();
            $table->decimal('rec_examen_final', 5, 2)->nullable();

            $table->string('observaciones', 255)->nullable();
            $table->timestamps();

            $table->unique(['alumno_id', 'materia_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas_materia');
    }
};