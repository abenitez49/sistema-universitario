<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Asistencia;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Vista para Alumnos
        if ($user->hasRole('alumno') || $user->hasRole('Alumno')) {
            $alumno = $user->persona->alumno ?? null;
            $asistencias = collect();
            $materias = collect();

            if ($alumno) {
                $materias = $alumno->materias;
                $asistencias = Asistencia::with('materia')
                    ->where('alumno_id', $alumno->id)
                    ->orderBy('fecha', 'desc')
                    ->get();
            }

            return view('asistencias.alumno', compact('alumno', 'materias', 'asistencias'));
        }

        // 2. Vista para Profesores / Administradores
        $profesor = $user->persona->profesor ?? null;

        if ($user->hasRole('Profesor') || $user->hasRole('profesor')) {
            $materias = $profesor ? $profesor->materias : collect();
        } else {
            // Administrador ve todas las materias
            $materias = Materia::orderBy('nombre')->get();
        }

        $materiaSeleccionada = null;
        $alumnos = collect();
        $fecha = $request->get('fecha', date('Y-m-d'));
        $turno = $request->get('turno', 'mañana');
        $asistenciasExistentes = [];

        if ($request->filled('materia_id')) {
            $materiaSeleccionada = Materia::findOrFail($request->materia_id);
            
            // Traer únicamente alumnos asignados a esa materia y a ese turno
            $alumnos = $materiaSeleccionada->alumnos()
                ->wherePivot('turno', $turno)
                ->with('persona')
                ->get();

            // Mapear asistencias ya registradas ese día en esa materia y turno
            $asistenciasExistentes = Asistencia::where('materia_id', $materiaSeleccionada->id)
                ->where('fecha', $fecha)
                ->where('turno', $turno)
                ->pluck('asistio', 'alumno_id')
                ->toArray();
        }

        return view('asistencias.index', compact(
            'materias',
            'materiaSeleccionada',
            'alumnos',
            'fecha',
            'turno',
            'asistenciasExistentes'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'fecha'      => 'required|date',
            'turno'      => 'required|in:mañana,tarde,noche',
            'asistencias'=> 'nullable|array',
        ]);

        $materiaId = $request->materia_id;
        $fecha = $request->fecha;
        $turno = $request->turno;
        $checks = $request->input('asistencias', []);

        // Obtener todos los alumnos que debían estar presentes en ese turno
        $materia = Materia::findOrFail($materiaId);
        $alumnosIds = $materia->alumnos()
            ->wherePivot('turno', $turno)
            ->pluck('alumnos.id');

        foreach ($alumnosIds as $alumnoId) {
            $asistio = isset($checks[$alumnoId]) ? 1 : 0;

            Asistencia::updateOrCreate(
                [
                    'alumno_id'  => $alumnoId,
                    'materia_id' => $materiaId,
                    'fecha'      => $fecha,
                    'turno'      => $turno,
                ],
                [
                    'asistio'    => $asistio,
                ]
            );
        }

        return redirect()->route('asistencias.index', [
            'materia_id' => $materiaId,
            'fecha'      => $fecha,
            'turno'      => $turno,
        ])->with('success', 'Asistencias guardadas exitosamente.');
    }
}
