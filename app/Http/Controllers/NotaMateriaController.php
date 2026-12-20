<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Materia;
use App\Models\NotaMateria;
use App\Models\Profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotaMateriaController extends Controller
{
    public function index(Request $request)
    {
        $materiaId = $request->get('materia_id');
        $buscar = $request->get('buscar');
        $user = $request->user();

        $esAdmin = $this->tieneRol($user, 'Administrador');
        $esProfesor = $this->tieneRol($user, 'profesor');
        $esAlumno = $this->tieneRol($user, 'alumno');

        $alumnoAuth = $this->resolverAlumno($user);
        $profesorAuth = $this->resolverProfesor($user);

        $materiaIdsProfesor = ($esProfesor && $profesorAuth)
            ? $profesorAuth->materias()->pluck('materias.id')
            : collect();

        $notas = NotaMateria::with(['alumno.persona', 'materia', 'profesor.persona'])
            ->when($esAdmin, function ($q) {
                // Ve todas las notas
            })
            ->when(!$esAdmin && $esProfesor, function ($q) use ($materiaIdsProfesor) {
                $q->whereIn('materia_id', $materiaIdsProfesor);
            })
            ->when(!$esAdmin && !$esProfesor && $esAlumno, function ($q) use ($alumnoAuth) {
                if ($alumnoAuth) {
                    $q->where('alumno_id', $alumnoAuth->id);
                } else {
                    $q->whereRaw('1 = 0');
                }
            })
            ->when(!$esAdmin && !$esProfesor && !$esAlumno, function ($q) {
                $q->whereRaw('1 = 0');
            })
            ->when($materiaId, function ($q) use ($materiaId, $esAdmin, $esProfesor, $materiaIdsProfesor) {
                if ($esProfesor && !$esAdmin && !$materiaIdsProfesor->contains((int) $materiaId)) {
                    $q->whereRaw('1 = 0');
                    return;
                }
                $q->where('materia_id', $materiaId);
            })
            ->when($buscar && !$esAlumno, function ($q) use ($buscar) {
                $q->whereHas('alumno', function ($sub) use ($buscar) {
                    $sub->where('legajo', 'like', "%{$buscar}%")
                        ->orWhereHas('persona', function ($p) use ($buscar) {
                            $p->where('nombres', 'like', "%{$buscar}%")
                              ->orWhere('apellidos', 'like', "%{$buscar}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        if ($esAdmin) {
            $materias = Materia::orderBy('nombre')->get();
        } elseif ($esProfesor && $profesorAuth) {
            $materias = $profesorAuth->materias()->orderBy('nombre')->get();
        } elseif ($esAlumno && $alumnoAuth) {
            $materias = Materia::whereIn(
                'id',
                NotaMateria::where('alumno_id', $alumnoAuth->id)->pluck('materia_id')
            )->orderBy('nombre')->get();
        } else {
            $materias = collect();
        }

        $alumnos = Alumno::with('persona')->orderBy('legajo')->get();

        Log::info('DEBUG_NOTAS_INDEX', [
            'user_id'           => $user?->id,
            'user_persona_id'   => $user?->persona_id ?? null,
            'roles'             => $user && method_exists($user, 'getRoleNames') ? $user->getRoleNames()->toArray() : [],
            'esAdmin'           => $esAdmin,
            'esProfesor'        => $esProfesor,
            'esAlumno'          => $esAlumno,
            'filtro_materia_id' => $materiaId,
            'alumno_resuelto'   => $alumnoAuth?->id,
            'profesor_resuelto' => $profesorAuth?->id,
            'notas_alumno_ids'  => NotaMateria::pluck('alumno_id')->unique()->values()->toArray(),
            'notas_count_final' => $notas->total(),
        ]);

        return view('notas.index', compact(
            'notas',
            'materias',
            'alumnos',
            'alumnoAuth',
            'profesorAuth',
            'esAdmin',
            'esProfesor',
            'esAlumno'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $esAdmin = $this->tieneRol($user, 'Administrador');
        $esProfesor = $this->tieneRol($user, 'profesor');
        $profesorAuth = $this->resolverProfesor($user);

        if (!$esAdmin && !$esProfesor) {
            abort(403, 'No tenés permisos para cargar o modificar notas.');
        }

        $data = $request->validate([
            'alumno_id'            => 'required|exists:alumnos,id',
            'materia_id'           => 'required|exists:materias,id',
            'parcial_1'            => 'nullable|numeric|min:0|max:100',
            'rec_parcial_1'        => 'nullable|numeric|min:0|max:100',
            'parcial_2'            => 'nullable|numeric|min:0|max:100',
            'rec_parcial_2'        => 'nullable|numeric|min:0|max:100',
            'trabajo_practico'     => 'nullable|numeric|min:0|max:100',
            'rec_trabajo_practico' => 'nullable|numeric|min:0|max:100',
            'examen_final'         => 'nullable|numeric|min:0|max:100',
            'rec_examen_final'     => 'nullable|numeric|min:0|max:100',
            'observaciones'        => 'nullable|string|max:255',
        ]);

        if ($esProfesor && !$esAdmin) {
            if (!$profesorAuth) {
                abort(403, 'Tu usuario no tiene un perfil de profesor asociado.');
            }

            $tieneMateria = $profesorAuth->materias()
                ->where('materias.id', $data['materia_id'])
                ->exists();

            if (!$tieneMateria) {
                return back()
                    ->withErrors(['materia_id' => 'No tenés asignada esa materia.'])
                    ->withInput();
            }
        }

        NotaMateria::updateOrCreate(
            [
                'alumno_id'  => $data['alumno_id'],
                'materia_id' => $data['materia_id'],
            ],
            array_merge($data, ['profesor_id' => $profesorAuth?->id])
        );

        return redirect()->route('notas.index', [
            'materia_id' => $request->input('filtro_materia_id'),
            'buscar'     => $request->input('filtro_buscar'),
        ])->with('success', 'Notas guardadas correctamente.');
    }

    public function destroy(Request $request, NotaMateria $notaMateria)
    {
        $user = $request->user();
        $esAdmin = $this->tieneRol($user, 'Administrador');
        $esProfesor = $this->tieneRol($user, 'profesor');
        $profesorAuth = $this->resolverProfesor($user);

        if (!$esAdmin && !$esProfesor) {
            abort(403);
        }

        if ($esProfesor && !$esAdmin) {
            $tieneMateria = $profesorAuth?->materias()
                ->where('materias.id', $notaMateria->materia_id)
                ->exists();

            if (!$tieneMateria) {
                abort(403, 'No podés borrar notas de una materia que no dictás.');
            }
        }

        $notaMateria->delete();

        return redirect()->route('notas.index')
            ->with('success', 'Registro de notas eliminado.');
    }

    private function tieneRol($user, string $rol): bool
    {
        if (!$user) {
            return false;
        }

        if (method_exists($user, 'hasRole')) {
            return $user->hasRole($rol);
        }

        return ($user->rol ?? $user->role ?? null) === $rol;
    }

    private function resolverAlumno($user): ?Alumno
    {
        if (!$user) {
            return null;
        }

        if (method_exists($user, 'alumno') && $user->alumno) {
            return $user->alumno;
        }

        if (!empty($user->persona_id)) {
            $alumno = Alumno::where('persona_id', $user->persona_id)->first();
            if ($alumno) {
                return $alumno;
            }
        }

        if (method_exists($user, 'persona') && $user->persona?->alumno) {
            return $user->persona->alumno;
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('alumnos', 'user_id')) {
            return Alumno::where('user_id', $user->id)->first();
        }

        return null;
    }

    private function resolverProfesor($user): ?Profesor
    {
        if (!$user) {
            return null;
        }

        if (method_exists($user, 'profesor') && $user->profesor) {
            return $user->profesor;
        }

        if (!empty($user->persona_id)) {
            $profesor = Profesor::where('persona_id', $user->persona_id)->first();
            if ($profesor) {
                return $profesor;
            }
        }

        if (method_exists($user, 'persona') && $user->persona?->profesor) {
            return $user->persona->profesor;
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('profesores', 'user_id')) {
            return Profesor::where('user_id', $user->id)->first();
        }

        return null;
    }
}