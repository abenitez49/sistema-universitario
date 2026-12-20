<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\MateriaProfesorController;
use App\Http\Controllers\AlumnoMateriaController;
use App\Http\Controllers\NotaMateriaController;
use App\Http\Controllers\AsistenciaController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Alumno;
use App\Models\Profesor;
use App\Models\Materia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD Y MENÚ PRINCIPAL
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $materiasAlumno = collect();
        $materiasProfesor = collect();

        // Si es Alumno
        if ($user && ($user->hasRole('alumno') || $user->hasRole('Alumno'))) {
            $alumno = $user->persona->alumno ?? null;
            if ($alumno) {
                $materiasAlumno = $alumno->materias()->withPivot('turno')->get();
            }
        }

        // Si es Profesor
        if ($user && ($user->hasRole('profesor') || $user->hasRole('Profesor'))) {
            $profesor = $user->persona->profesor ?? null;
            if ($profesor) {
                $materiasProfesor = $profesor->materias()
                    ->with(['alumnos.persona'])
                    ->get();
            }
        }

        $totales = [
            'usuarios' => User::count(),
            'alumnos' => Alumno::count(),
            'profesores' => Profesor::count(),
            'materias' => Materia::count(),
        ];

        return view('dashboard', compact('totales', 'materiasAlumno', 'materiasProfesor'));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // MÓDULOS EXCLUSIVOS (Administrador y Administrativo)
    Route::group(['middleware' => ['role:Administrador|Administrativo|administrador']], function () {
        Route::resource('materias', MateriaController::class);
        Route::resource('usuarios', UsuarioController::class);
        Route::resource('alumnos', AlumnoController::class);
        Route::resource('profesores', ProfesorController::class)->parameters(['profesores' => 'profesor']);

        Route::get('asignar-profesores', [MateriaProfesorController::class, 'index'])->name('asignar-profesores.index');
        Route::post('asignar-profesores/{materia}', [MateriaProfesorController::class, 'store'])->name('asignar-profesores.store');
        Route::delete('asignar-profesores/{materia}/{profesor}', [MateriaProfesorController::class, 'destroy'])->name('asignar-profesores.destroy');

        Route::get('matricular-alumnos', [AlumnoMateriaController::class, 'index'])->name('matricular-alumnos.index');
        Route::post('matricular-alumnos/{materia}', [AlumnoMateriaController::class, 'store'])->name('matricular-alumnos.store');
        Route::delete('matricular-alumnos/{materia}/{alumno}', [AlumnoMateriaController::class, 'destroy'])->name('matricular-alumnos.destroy');
    });

    // MÓDULOS DE ASISTENCIA
    Route::get('asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::post('asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');

    // MÓDULOS DE NOTAS
    Route::get('/notas', [NotaMateriaController::class, 'index'])->name('notas.index');
    Route::post('/notas', [NotaMateriaController::class, 'store'])->name('notas.store');
    Route::delete('/notas/{notaMateria}', [NotaMateriaController::class, 'destroy'])->name('notas.destroy');
    

});

require __DIR__.'/auth.php';