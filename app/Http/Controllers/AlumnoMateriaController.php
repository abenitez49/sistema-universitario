<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Materia;
use Illuminate\Http\Request;

class AlumnoMateriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $alumnos = Alumno::with(['persona', 'materias'])
            ->when($buscar, function ($query, $buscar) {
                $query->where('legajo', 'like', "%{$buscar}%")
                    ->orWhereHas('persona', function ($q) use ($buscar) {
                        $q->where('nombres', 'like', "%{$buscar}%")
                          ->orWhere('apellidos', 'like', "%{$buscar}%")
                          ->orWhere('documento', 'like', "%{$buscar}%");
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $materias = Materia::orderBy('nombre')->get();

        return view('asignaciones.alumnos.index', compact('alumnos', 'materias'));
    }

    public function store(Request $request, Materia $materia)
    {
        $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            'turno'     => 'required|in:mañana,tarde,noche',
        ]);

        $alumno = Alumno::findOrFail($request->alumno_id);

        // Se asigna o actualiza el turno de la matriculación
        $alumno->materias()->syncWithoutDetaching([
            $materia->id => ['turno' => $request->turno]
        ]);

        return redirect()->route('matricular-alumnos.index')
            ->with('success', 'Alumno matriculado exitosamente en ' . $materia->nombre . ' (Turno: ' . ucfirst($request->turno) . ').');
    }

    public function destroy(Materia $materia, Alumno $alumno)
    {
        $tieneAsistencias = $materia->asistencias()
            ->where('alumno_id', $alumno->id)
            ->exists();

        if ($tieneAsistencias) {
            return redirect()->route('matricular-alumnos.index')
                ->with('error', 'No se puede quitar la matriculación porque el alumno ya tiene asistencias registradas en esta materia.');
        }

        $alumno->materias()->detach($materia->id);

        return redirect()->route('matricular-alumnos.index')
            ->with('success', 'Matriculación eliminada exitosamente.');
    }
}