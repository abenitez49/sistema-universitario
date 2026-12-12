<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; border-bottom-color: #f0f0f0; }
        .table th { color: #6c757d; font-weight: 500; font-size: 0.9rem; }
        .btn-asignar { background-color: #2563eb; border: none; }
        .btn-asignar:hover { background-color: #1d4ed8; }
        .badge-materia { background-color: #ecfdf5; color: #047857; font-weight: 500; }
    </style>

    <div class="min-vh-100 bg-panel py-5">
        <div class="container-fluid px-4" style="max-width: 1200px;">
            
            <h2 class="fw-bold mb-4" style="color: #0f172a;">Matriculación de Alumnos a Materias</h2>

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

            <!-- Formulario de Matriculación -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-primary mb-3">Matricular Alumno en Materia</h5>
                    <form id="formMatricular" method="POST" action="" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-secondary">Seleccionar Materia <span class="text-danger">*</span></label>
                            <select id="selectMateria" name="materia_id" class="form-select" required onchange="actualizarActionForm(this.value)">
                                <option value="">-- Elija una materia --</option>
                                @foreach($materias as $materia)
                                    <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-secondary">Seleccionar Alumno <span class="text-danger">*</span></label>
                            <select name="alumno_id" class="form-select" required>
                                <option value="">-- Elija un alumno --</option>
                                @foreach($alumnos as $a)
                                    <option value="{{ $a->id }}">
                                        {{ $a->legajo }} - {{ $a->persona->nombres ?? '' }} {{ $a->persona->apellidos ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-medium text-secondary">Turno <span class="text-danger">*</span></label>
                            <select name="turno" class="form-select" required>
                                <option value="mañana">Mañana</option>
                                <option value="tarde">Tarde</option>
                                <option value="noche">Noche</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-asignar text-white fw-medium w-100 py-2">
                                Matricular
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de Alumnos y Materias -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                        <h5 class="fw-bold mb-0" style="color: #1e293b;">Alumnos y Materias Asignadas</h5>
                        
                        <div style="max-width: 350px; width: 100%;">
                            <form action="{{ route('matricular-alumnos.index') }}" method="GET" class="d-flex">
                                <input type="text" 
                                    name="buscar" 
                                    class="form-control form-control-lg fs-6" 
                                    placeholder="Buscar por matrícula o nombre..." 
                                    value="{{ request('buscar') }}">
                                <button class="btn btn-secondary ms-2" type="submit">Buscar</button>
                                @if(request('buscar'))
                                    <a href="{{ route('matricular-alumnos.index') }}" class="btn btn-outline-danger ms-1" title="Limpiar">X</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Matrícula</th>
                                    <th scope="col">Alumno</th>
                                    <th scope="col">Materias y Turnos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($alumnos as $alumno)
                                    <tr>
                                        <td class="text-primary fw-bold">{{ $alumno->legajo }}</td>
                                        <td class="fw-medium" style="color: #1e293b;">
                                            <div>{{ $alumno->persona->nombres ?? '' }} {{ $alumno->persona->apellidos ?? '' }}</div>
                                            <small class="text-muted">CI: {{ $alumno->persona->documento ?? 'S/D' }}</small>
                                        </td>
                                        <td>
                                            @if($alumno->materias->isNotEmpty())
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($alumno->materias as $materia)
                                                        <span class="badge badge-materia p-2 rounded-3 d-inline-flex align-items-center">
                                                            {{ $materia->nombre }} ({{ ucfirst($materia->pivot->turno ?? 'mañana') }})
                                                            <form action="{{ route('matricular-alumnos.destroy', [$materia->id, $alumno->id]) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('¿Remover matriculación de {{ $materia->nombre }}?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn-close" style="font-size: 0.65rem;" title="Eliminar"></button>
                                                            </form>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted fst-italic">Sin materias matriculadas</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            No hay registros de alumnos.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-4">
                        @if($alumnos instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            {{ $alumnos->links('pagination::bootstrap-5') }}
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function actualizarActionForm(materiaId) {
            const form = document.getElementById('formMatricular');
            if (materiaId) {
                form.action = "{{ url('matricular-alumnos') }}/" + materiaId;
            } else {
                form.action = "";
            }
        }
    </script>
</x-app-layout>