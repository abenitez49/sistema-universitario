<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('alumno_materia')) {
            Schema::table('alumno_materia', function (Blueprint $table) {
                if (!Schema::hasColumn('alumno_materia', 'turno')) {
                    $table->enum('turno', ['mañana', 'tarde', 'noche'])->default('mañana')->after('materia_id');
                }
            });
        }

        if (Schema::hasTable('asistencias')) {
            Schema::table('asistencias', function (Blueprint $table) {
                if (!Schema::hasColumn('asistencias', 'turno')) {
                    $table->enum('turno', ['mañana', 'tarde', 'noche'])->default('mañana')->after('fecha');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('alumno_materia')) {
            Schema::table('alumno_materia', function (Blueprint $table) {
                if (Schema::hasColumn('alumno_materia', 'turno')) {
                    $table->dropColumn('turno');
                }
            });
        }

        if (Schema::hasTable('asistencias')) {
            Schema::table('asistencias', function (Blueprint $table) {
                if (Schema::hasColumn('asistencias', 'turno')) {
                    $table->dropColumn('turno');
                }
            });
        }
    }
};