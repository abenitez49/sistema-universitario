<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\Profesor;
use Illuminate\Http\Request;

class MateriaProfesorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $profesores = Profesor::with(['persona', 'materias'])
            ->when($buscar, function ($query, $buscar) {
                $query->whereHas('persona', function ($q) use ($buscar) {
                    $q->where('nombres', 'like', "%{$buscar}%")
                      ->orWhere('apellidos', 'like', "%{$buscar}%")
                      ->orWhere('documento', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $materias = Materia::orderBy('nombre')->get();

        return view('asignaciones.profesores.index', compact('profesores', 'materias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Materia $materia)
    {
        $request->validate([
            'profesor_id' => 'required|exists:profesores,id',
        ]);

        $profesor = Profesor::findOrFail($request->profesor_id);
        $profesor->materias()->syncWithoutDetaching([$materia->id]);

        return redirect()->route('asignar-profesores.index')
            ->with('success', 'Materia asignada al profesor correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materia $materia, Profesor $profesor)
    {
        $profesor->materias()->detach($materia->id);

        return redirect()->route('asignar-profesores.index')
            ->with('success', 'Asignación eliminada exitosamente.');
    }
}