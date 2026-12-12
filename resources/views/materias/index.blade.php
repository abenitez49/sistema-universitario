<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; border-bottom-color: #f0f0f0; }
        .table th { color: #6c757d; font-weight: 500; font-size: 0.9rem; }
        .btn-editar { background-color: #e2e8f0; color: #334155; border: none; }
        .btn-editar:hover { background-color: #cbd5e1; color: #0f172a; }
        .btn-eliminar { background-color: #ef4444; color: white; border: none; }
        .btn-eliminar:hover { background-color: #dc2626; color: white; }
        .btn-nuevo { background-color: #2563eb; border: none; }
        .btn-nuevo:hover { background-color: #1d4ed8; }
    </style>

    <div class="min-vh-100 bg-panel py-5">
        <div class="container-fluid px-4" style="max-width: 1200px;">
            
            <h2 class="fw-bold mb-4" style="color: #0f172a;">Gestión de Materias</h2>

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
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                        <button class="btn btn-nuevo text-white fw-medium px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#crearMateriaModal">
                            Nueva Materia
                        </button>
                        
                        <div style="max-width: 350px; width: 100%;">
                            <form action="{{ route('materias.index') }}" method="GET" class="d-flex">
                                <input type="text" 
                                    name="buscar" 
                                    class="form-control form-control-lg fs-6" 
                                    placeholder="Buscar por código o nombre..." 
                                    value="{{ request('buscar') }}">
                                <button class="btn btn-secondary ms-2" type="submit">Buscar</button>
                                @if(request('buscar'))
                                    <a href="{{ route('materias.index') }}" class="btn btn-outline-danger ms-1" title="Limpiar">X</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Código</th>
                                    <th scope="col">Nombre de la Materia</th>
                                    <th scope="col">Año de Carrera</th>
                                    <th scope="col" class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($materias as $materia)
                                    <tr>
                                        <td class="text-primary fw-bold">{{ $materia->codigo ?? 'S/C' }}</td>
                                        <td class="fw-medium" style="color: #1e293b;">{{ $materia->nombre }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1">
                                                {{ $materia->anio ?? 1 }}° Año
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-editar btn-sm fw-medium px-3 py-1 me-2 rounded-3" 
                                                    data-bs-toggle="modal" data-bs-target="#editarMateriaModal{{ $materia->id }}">
                                                Editar
                                            </button>
                                            <form action="{{ route('materias.destroy', $materia) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta materia?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-eliminar btn-sm fw-medium px-3 py-1 rounded-3">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            No hay materias registradas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-4">
                        {{ $materias->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Materia -->
    <div class="modal fade" id="crearMateriaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form method="POST" action="{{ route('materias.store') }}">
                    @csrf
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Nueva Materia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Código (Automático)</label>
                            <input type="text" class="form-control bg-light text-primary fw-bold" value="{{ $proximoCodigo }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Nombre de la Materia <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Algoritmos y Estructuras de Datos" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Año que se Cursa <span class="text-danger">*</span></label>
                            <select name="anio" class="form-select" required>
                                <option value="1" {{ old('anio') == 1 ? 'selected' : '' }}>1° Año</option>
                                <option value="2" {{ old('anio') == 2 ? 'selected' : '' }}>2° Año</option>
                                <option value="3" {{ old('anio') == 3 ? 'selected' : '' }}>3° Año</option>
                                <option value="4" {{ old('anio') == 4 ? 'selected' : '' }}>4° Año</option>
                                <option value="5" {{ old('anio') == 5 ? 'selected' : '' }}>5° Año</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4 bg-white">
                        <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-nuevo text-white fw-medium px-4">Guardar Materia</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modales Editar Materia -->
    @foreach ($materias as $materia)
        <div class="modal fade" id="editarMateriaModal{{ $materia->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form method="POST" action="{{ route('materias.update', $materia) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold">Editar Materia</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-4">
                            
                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Código</label>
                                <input type="text" class="form-control bg-light text-primary fw-bold" value="{{ $materia->codigo }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Nombre de la Materia <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nombre" value="{{ old('nombre', $materia->nombre) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Año que se Cursa <span class="text-danger">*</span></label>
                                <select name="anio" class="form-select" required>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('anio', $materia->anio) == $i ? 'selected' : '' }}>
                                            {{ $i }}° Año
                                        </option>
                                    @endfor
                                </select>
                            </div>

                        </div>
                        <div class="modal-footer border-0 pt-0 px-4 pb-4 bg-white">
                            <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-nuevo text-white fw-medium px-4">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</x-app-layout>