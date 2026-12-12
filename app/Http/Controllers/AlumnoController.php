<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AlumnoController extends Controller
{
    private function generarProximaMatricula(): string
    {
        $anio = date('Y');
        $ultimoAlumno = Alumno::latest('id')->first();
        $siguienteNumero = $ultimoAlumno ? ($ultimoAlumno->id + 1) : 1;
        return sprintf('ALU-%s-%04d', $anio, $siguienteNumero);
    }

    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $alumnos = Alumno::with(['persona.user'])
            ->when($buscar, function ($query, $buscar) {
                $query->where('legajo', 'like', "%{$buscar}%")
                    ->orWhereHas('persona', function ($q) use ($buscar) {
                        $q->where('nombres', 'like', "%{$buscar}%")
                          ->orWhere('apellidos', 'like', "%{$buscar}%")
                          ->orWhere('documento', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('persona.user', function ($q) use ($buscar) {
                        $q->where('username', 'like', "%{$buscar}%")
                          ->orWhere('email', 'like', "%{$buscar}%");
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $proximaMatricula = $this->generarProximaMatricula();

        return view('alumnos.index', compact('alumnos', 'proximaMatricula'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'documento'        => 'required|string|max:20|unique:personas,documento',
            'nombres'          => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'username'         => 'required|string|max:50|alpha_dash|unique:users,username',
            'email'            => 'required|email|max:255|unique:users,email',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        $matricula = $this->generarProximaMatricula();

        DB::transaction(function () use ($request, $matricula) {
            $persona = Persona::create([
                'documento'        => $request->documento,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);

            Alumno::create([
                'persona_id' => $persona->id,
                'legajo'     => $matricula,
            ]);

            $user = User::create([
                'persona_id' => $persona->id,
                'username'   => strtolower($request->username),
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
            ]);

            $rolAlumno = Role::firstOrCreate(['name' => 'alumno']);
            $user->assignRole($rolAlumno);
        });

        return redirect()->route('alumnos.index')->with('success', 'Alumno matriculado con éxito (Matrícula: ' . $matricula . ').');
    }

    public function update(Request $request, Alumno $alumno)
    {
        $request->validate([
            'documento'        => 'required|string|max:20|unique:personas,documento,' . $alumno->persona_id,
            'nombres'          => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $alumno) {
            $alumno->persona->update([
                'documento'        => $request->documento,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);
        });

        return redirect()->route('alumnos.index')->with('success', 'Datos del alumno actualizados exitosamente.');
    }

    public function destroy(Alumno $alumno)
    {
        $motivos = [];

        if ($alumno->materias()->exists()) {
            $motivos[] = 'materias matriculadas';
        }

        if ($alumno->asistencias()->exists()) {
            $motivos[] = 'registros de asistencia';
        }

        if (!empty($motivos)) {
            return redirect()->route('alumnos.index')
                ->with('error', 'No se puede eliminar el alumno porque tiene ' . implode(', ', $motivos) . '.');
        }

        DB::transaction(function () use ($alumno) {
            $persona = $alumno->persona;

            $alumno->delete();

            if ($persona) {
                if ($persona->user) {
                    $persona->user->delete();
                }
                $persona->delete();
            }
        });

        return redirect()->route('alumnos.index')
            ->with('success', 'Alumno y cuenta eliminados exitosamente.');
    }
}