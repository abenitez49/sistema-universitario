<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
            $materias = Materia::orderBy('nombre')->get();
        }

        $materiaSeleccionada = null;
        $alumnos = collect();
        $fecha = $request->get('fecha', date('Y-m-d'));
        $turno = $request->get('turno', 'mañana');
        $asistenciasExistentes = collect();

        if ($request->filled('materia_id')) {
            $materiaSeleccionada = Materia::findOrFail($request->materia_id);

            $alumnos = $materiaSeleccionada->alumnos()
                ->wherePivot('turno', $turno)
                ->with('persona')
                ->get();

            $asistenciasExistentes = Asistencia::where('materia_id', $materiaSeleccionada->id)
                ->where('fecha', $fecha)
                ->get()
                ->keyBy('alumno_id');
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
        Log::info('=== INICIO ASISTENCIA STORE ===', [
            'all_input' => $request->all(),
            'asistencia_raw' => $request->input('asistencia'),
        ]);

        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'fecha'      => 'required|date',
            'turno'      => 'required|in:mañana,tarde,noche',
            'asistencia' => 'nullable|array',
            'asistencia.*.hora_1' => 'required|in:presente,ausente,justificado',
            'asistencia.*.hora_2' => 'required|in:presente,ausente,justificado',
            'asistencia.*.hora_3' => 'required|in:presente,ausente,justificado',
            'asistencia.*.hora_4' => 'required|in:presente,ausente,justificado',
        ]);

        $materiaId = $request->materia_id;
        $fecha = $request->fecha;
        $turno = $request->turno;
        $datosAlumnos = $request->input('asistencia', []);

        $materia = Materia::findOrFail($materiaId);
        $alumnosIds = $materia->alumnos()
            ->wherePivot('turno', $turno)
            ->pluck('alumnos.id');

        Log::info('Datos resueltos en store', [
            'materia_id' => $materiaId,
            'fecha' => $fecha,
            'turno' => $turno,
            'alumnos_ids_pivot' => $alumnosIds->toArray(),
            'keys_datos_alumnos' => array_keys($datosAlumnos),
        ]);

        foreach ($alumnosIds as $alumnoId) {
            $horasAlumno = $datosAlumnos[$alumnoId] ?? null;

            Log::debug("Procesando alumno_id={$alumnoId}", [
                'encontrado_en_request' => !is_null($horasAlumno),
                'horasAlumno' => $horasAlumno,
            ]);

            $h1 = $horasAlumno['hora_1'] ?? 'presente';
            $h2 = $horasAlumno['hora_2'] ?? 'presente';
            $h3 = $horasAlumno['hora_3'] ?? 'presente';
            $h4 = $horasAlumno['hora_4'] ?? 'presente';

            $validas = collect([$h1, $h2, $h3, $h4])
                ->filter(fn ($estado) => in_array($estado, ['presente', 'justificado']))
                ->count();

            $porcentaje = ($validas / 4) * 100;

            $registro = Asistencia::updateOrCreate(
                [
                    'materia_id' => $materiaId,
                    'alumno_id'  => $alumnoId,
                    'fecha'      => $fecha,
                ],
                [
                    'turno'      => $turno,
                    'hora_1'     => $h1,
                    'hora_2'     => $h2,
                    'hora_3'     => $h3,
                    'hora_4'     => $h4,
                    'porcentaje' => $porcentaje,
                ]
            );

            Log::info("Guardado alumno_id={$alumnoId}", [
                'id' => $registro->id,
                'hora_1' => $registro->hora_1,
                'hora_2' => $registro->hora_2,
                'hora_3' => $registro->hora_3,
                'hora_4' => $registro->hora_4,
                'porcentaje' => $registro->porcentaje,
            ]);
        }

        Log::info('=== FIN ASISTENCIA STORE ===');

        return redirect()->route('asistencias.index', [
            'materia_id' => $materiaId,
            'fecha'      => $fecha,
            'turno'      => $turno,
        ])->with('success', 'Asistencias guardadas exitosamente.');
    }
}