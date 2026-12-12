<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    private function generarProximoCodigoMateria(): string
    {
        $anio = date('Y');
        $ultimaMateria = Materia::latest('id')->first();
        $siguienteNumero = $ultimaMateria ? ($ultimaMateria->id + 1) : 1;
        return sprintf('MAT-%s-%04d', $anio, $siguienteNumero);
    }

    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $materias = Materia::when($buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                      ->orWhere('codigo', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $proximoCodigo = $this->generarProximoCodigoMateria();

        return view('materias.index', compact('materias', 'proximoCodigo'));
    }

    public function store(Request $request)
    {
        $codigoGenerado = $this->generarProximoCodigoMateria();

        $request->validate([
            'nombre' => 'required|string|max:150|unique:materias,nombre',
            'anio'   => 'required|integer|min:1|max:5',
        ]);

        Materia::create([
            'nombre' => $request->nombre,
            'codigo' => $codigoGenerado,
            'anio'   => $request->anio,
        ]);

        return redirect()->route('materias.index')
            ->with('success', 'Materia registrada exitosamente con código: ' . $codigoGenerado);
    }

    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'nombre' => 'required|string|max:150|unique:materias,nombre,' . $materia->id,
            'anio'   => 'required|integer|min:1|max:5',
        ]);

        $materia->update([
            'nombre' => $request->nombre,
            'anio'   => $request->anio,
        ]);

        return redirect()->route('materias.index')
            ->with('success', 'Materia actualizada correctamente.');
    }

    public function destroy(Materia $materia)
    {
        $motivos = [];

        if ($materia->alumnos()->exists()) {
            $motivos[] = 'alumnos matriculados';
        }

        if ($materia->profesores()->exists()) {
            $motivos[] = 'profesores asignados';
        }

        if ($materia->asistencias()->exists()) {
            $motivos[] = 'registros de asistencia';
        }

        if (!empty($motivos)) {
            return redirect()->route('materias.index')
                ->with('error', 'No se puede eliminar la materia porque tiene ' . implode(', ', $motivos) . '.');
        }

        $materia->delete();

        return redirect()->route('materias.index')
            ->with('success', 'Materia eliminada exitosamente.');
    }
}