<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProfesorController extends Controller
{
    private function generarProximoCodigoDocente(): string
    {
        $anio = date('Y');
        $ultimoProfesor = Profesor::latest('id')->first();
        $siguienteNumero = $ultimoProfesor ? ($ultimoProfesor->id + 1) : 1;
        return sprintf('DOC-%s-%04d', $anio, $siguienteNumero);
    }

    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $profesores = Profesor::with(['persona.user'])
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

        $proximoCodigo = $this->generarProximoCodigoDocente();

        return view('profesores.index', compact('profesores', 'proximoCodigo'));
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

        $codigoDocente = $this->generarProximoCodigoDocente();

        DB::transaction(function () use ($request) {
            $persona = Persona::create([
                'documento'        => $request->documento,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);

            Profesor::create([
                'persona_id' => $persona->id,
            ]);

            $user = User::create([
                'persona_id' => $persona->id,
                'username'   => strtolower($request->username),
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
            ]);

            $rolProfesor = Role::firstOrCreate(['name' => 'profesor']);
            $user->assignRole($rolProfesor);
        });

        return redirect()->route('profesores.index')->with('success', 'Profesor registrado con éxito (Código: ' . $codigoDocente . ').');
    }

    public function update(Request $request, $id)
    {
        $profesor = Profesor::findOrFail($id);

        $request->validate([
            'documento'        => 'required|string|max:20|unique:personas,documento,' . $profesor->persona_id,
            'nombres'          => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $profesor) {
            $profesor->persona->update([
                'documento'        => $request->documento,
                'nombres'          => $request->nombres,
                'apellidos'        => $request->apellidos,
                'fecha_nacimiento' => $request->fecha_nacimiento,
            ]);
        });

        return redirect()->route('profesores.index')->with('success', 'Datos del profesor actualizados exitosamente.');
    }

    public function destroy($id)
    {
        $profesor = Profesor::with(['persona.user', 'materias'])->findOrFail($id);

        if ($profesor->materias()->exists()) {
            return redirect()->route('profesores.index')
                ->with('error', 'No se puede eliminar el profesor porque tiene materias asignadas. Primero desvincúlalas.');
        }

        DB::transaction(function () use ($profesor) {
            $persona = $profesor->persona;

            $profesor->delete();

            if ($persona) {
                if ($persona->user) {
                    $persona->user->delete();
                }
                $persona->delete();
            }
        });

        return redirect()->route('profesores.index')
            ->with('success', 'Profesor y cuenta eliminados exitosamente.');
    }
}