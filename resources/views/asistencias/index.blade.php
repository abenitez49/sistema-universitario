<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; border-bottom-color: #f0f0f0; }
        .table th { color: #6c757d; font-weight: 500; font-size: 0.9rem; }
        .btn-listar { background-color: #2563eb; border: none; }
        .btn-listar:hover { background-color: #1d4ed8; }
        .btn-guardar { background-color: #059669; border: none; }
        .btn-guardar:hover { background-color: #047857; }
    </style>

    <div class="min-vh-100 bg-panel py-5">
        <div class="container-fluid px-4" style="max-width: 1200px;">
            
            <h2 class="fw-bold mb-4" style="color: #0f172a;">Registro de Asistencia</h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Filtros: Materia, Fecha, Turno y Botón Listar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('asistencias.index') }}" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-medium text-secondary">Materia <span class="text-danger">*</span></label>
                            <select name="materia_id" class="form-select" required>
                                <option value="">-- Seleccionar Materia --</option>
                                @foreach($materias as $m)
                                    <option value="{{ $m->id }}" {{ request('materia_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium text-secondary">Fecha de Clase <span class="text-danger">*</span></label>
                            <input type="date" name="fecha" class="form-control" value="{{ $fecha }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium text-secondary">Turno <span class="text-danger">*</span></label>
                            <select name="turno" class="form-select" required>
                                <option value="mañana" {{ $turno == 'mañana' ? 'selected' : '' }}>Mañana</option>
                                <option value="tarde" {{ $turno == 'tarde' ? 'selected' : '' }}>Tarde</option>
                                <option value="noche" {{ $turno == 'noche' ? 'selected' : '' }}>Noche</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-listar text-white fw-medium w-100 py-2">
                                LISTAR
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Listado de Alumnos para Tomar Asistencia -->
            @if($materiaSeleccionada)
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">
                                    Alumnos en {{ $materiaSeleccionada->nombre }}
                                </h5>
                                <span class="text-muted">Fecha: {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }} | Turno: {{ ucfirst($turno) }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('asistencias.store') }}">
                            @csrf
                            <input type="hidden" name="materia_id" value="{{ $materiaSeleccionada->id }}">
                            <input type="hidden" name="fecha" value="{{ $fecha }}">
                            <input type="hidden" name="turno" value="{{ $turno }}">

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 15%;">Matrícula</th>
                                            <th scope="col" style="width: 20%;">Documento</th>
                                            <th scope="col" style="width: 45%;">Nombre Completo</th>
                                            <th scope="col" class="text-center" style="width: 20%;">¿Asistió?</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($alumnos as $alumno)
                                            <tr>
                                                <td class="text-primary fw-bold">{{ $alumno->legajo }}</td>
                                                <td class="text-secondary">{{ $alumno->persona->documento ?? 'S/D' }}</td>
                                                <td class="fw-medium" style="color: #1e293b;">
                                                    {{ $alumno->persona->nombres ?? '' }} {{ $alumno->persona->apellidos ?? '' }}
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" 
                                                           name="asistencias[{{ $alumno->id }}]" 
                                                           value="1" 
                                                           class="form-check-input fs-5"
                                                           {{ isset($asistenciasExistentes[$alumno->id]) && $asistenciasExistentes[$alumno->id] ? 'checked' : '' }}>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">
                                                    No hay alumnos matriculados en esta materia para el turno {{ $turno }}.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if($alumnos->isNotEmpty())
                                <div class="mt-4 pt-3 border-top text-end">
                                    <button type="submit" class="btn btn-guardar text-white fw-bold px-5 py-2 rounded-3">
                                        GUARDAR ASISTENCIAS
                                    </button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>