<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; border-bottom-color: #f0f0f0; }
        .table th { color: #6c757d; font-weight: 500; font-size: 0.9rem; }
        .btn-eliminar { background-color: #ef4444; color: white; border: none; }
        .btn-eliminar:hover { background-color: #dc2626; color: white; }
    </style>

    <div class="min-vh-100 bg-panel py-5">
        <div class="container-fluid px-4" style="max-width: 1200px;">
            
            <h2 class="fw-bold mb-4" style="color: #0f172a;">Gestión de Usuarios y Roles</h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-secondary">Cuentas Registradas</h5>
                        
                        <div style="max-width: 350px; width: 100%;">
                            <form action="{{ route('usuarios.index') }}" method="GET" class="d-flex">
                                <input type="text" 
                                    name="buscar" 
                                    class="form-control form-control-lg fs-6" 
                                    placeholder="Buscar por correo o nombre..." 
                                    value="{{ request('buscar') }}">
                                <button class="btn btn-secondary ms-2" type="submit">Buscar</button>
                                @if(request('buscar'))
                                    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-danger ms-1" title="Limpiar">X</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nombre Completo</th>
                                    <th scope="col">Correo (Usuario)</th>
                                    <th scope="col">Rol Asignado</th>
                                    <th scope="col" class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($usuarios as $usuario)
                                    <tr>
                                        <td class="text-secondary fw-bold">{{ $usuario->id }}</td>
                                        <td class="fw-medium" style="color: #1e293b;">
                                            {{ $usuario->persona->nombres ?? $usuario->name ?? 'Sin Asignar' }} {{ $usuario->persona->apellidos ?? '' }}
                                        </td>
                                        <td class="text-secondary">{{ $usuario->email }}</td>
                                        <td>
                                            @foreach($usuario->roles as $rol)
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                                    {{ ucfirst($rol->name) }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td class="text-end">
                                            @if($usuario->email === 'admin@admin.com' || $usuario->hasRole('Administrador') || $usuario->hasRole('administrador'))
                                                <span class="badge bg-light text-muted border px-2 py-1">Protegido</span>
                                            @else
                                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-eliminar btn-sm fw-medium px-3 py-1 rounded-3">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            No hay usuarios encontrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-4">
                        {{ $usuarios->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>