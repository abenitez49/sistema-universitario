<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $usuarios = User::with(['persona', 'roles'])
            ->when($buscar, function ($query, $buscar) {
                $query->where('email', 'like', "%{$buscar}%")
                    ->orWhereHas('persona', function ($q) use ($buscar) {
                        $q->where('nombres', 'like', "%{$buscar}%")
                          ->orWhere('apellidos', 'like', "%{$buscar}%");
                    });
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::all();

        return view('usuarios.index', compact('usuarios', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $usuario->syncRoles([$request->role]);

        return redirect()->route('usuarios.index')->with('success', 'Rol actualizado con éxito.');
    }

    public function destroy(User $usuario)
    {
        if (auth()->id() === $usuario->id) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario mientras tienes sesión activa.');
        }

        if ($usuario->email === 'admin@admin.com' || $usuario->hasRole('Administrador') || $usuario->hasRole('administrador')) {
            return redirect()->route('usuarios.index')
                ->with('error', 'El usuario Administrador no puede ser eliminado del sistema.');
        }

        $persona = $usuario->persona;

        if ($persona) {
            $dependencias = [];

            if ($persona->alumno()->exists()) {
                $dependencias[] = 'un registro de alumno';
            }

            if ($persona->profesor()->exists()) {
                $dependencias[] = 'un registro de profesor';
            }

            if (!empty($dependencias)) {
                return redirect()->route('usuarios.index')
                    ->with('error', 'No se puede eliminar el usuario porque está vinculado a ' . implode(' y ', $dependencias) . '.');
            }
        }

        DB::transaction(function () use ($usuario, $persona) {
            $usuario->delete();

            if ($persona) {
                $persona->delete();
            }
        });

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado exitosamente.');
    }
}