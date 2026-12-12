<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 0.85rem 0.5rem; border-bottom-color: #f0f0f0; }
        .table th { color: #6c757d; font-weight: 500; font-size: 0.85rem; }
        .btn-listar { background-color: #2563eb; border: none; }
        .btn-listar:hover { background-color: #1d4ed8; }
        .btn-guardar { background-color: #059669; border: none; }
        .btn-guardar:hover { background-color: #047857; }
        .select-asistencia { font-size: 0.85rem; font-weight: 600; cursor: pointer; }
        .select-presente { color: #198754; background-color: #e8f5e9; border-color: #c8e6c9; }
        .select-ausente { color: #dc3545; background-color: #ffebee; border-color: #ffcdd2; }
        .select-justificado { color: #fd7e14; background-color: #fff3e0; border-color: #ffe0b2; }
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

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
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

            <!-- Listado de Alumnos con 4 Horarios -->
            @if($materiaSeleccionada)
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">
                                    Alumnos en {{ $materiaSeleccionada->nombre }}
                                </h5>
                                <span class="text-muted">
                                    Fecha: {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }} | Turno: {{ ucfirst($turno) }}
                                </span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('asistencias.store') }}">
                            @csrf
                            <input type="hidden" name="materia_id" value="{{ $materiaSeleccionada->id }}">
                            <input type="hidden" name="fecha" value="{{ $fecha }}">
                            <input type="hidden" name="turno" value="{{ $turno }}">

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 border">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" style="width: 12%;">Matrícula</th>
                                            <th scope="col" style="width: 14%;">Documento</th>
                                            <th scope="col" style="width: 26%;">Nombre Completo</th>
                                            <th scope="col" class="text-center" style="width: 9%;">1ra Hora</th>
                                            <th scope="col" class="text-center" style="width: 9%;">2da Hora</th>
                                            <th scope="col" class="text-center" style="width: 9%;">3ra Hora</th>
                                            <th scope="col" class="text-center" style="width: 9%;">4ta Hora</th>
                                            <th scope="col" class="text-center" style="width: 12%;">% Diario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($alumnos as $alumno)
                                            @php
                                                $registro = $asistenciasExistentes[$alumno->id] ?? null;
                                                $horas = [
                                                    'hora_1' => old("asistencia.{$alumno->id}.hora_1", $registro->hora_1 ?? 'presente'),
                                                    'hora_2' => old("asistencia.{$alumno->id}.hora_2", $registro->hora_2 ?? 'presente'),
                                                    'hora_3' => old("asistencia.{$alumno->id}.hora_3", $registro->hora_3 ?? 'presente'),
                                                    'hora_4' => old("asistencia.{$alumno->id}.hora_4", $registro->hora_4 ?? 'presente'),
                                                ];
                                                $porcentaje = (float) ($registro->porcentaje ?? 100);
                                                $pctFormateado = rtrim(rtrim(number_format($porcentaje, 2, '.', ''), '0'), '.');
                                            @endphp
                                            <tr class="alumno-row">
                                                <td class="text-primary fw-bold">{{ $alumno->legajo }}</td>
                                                <td class="text-secondary">{{ $alumno->persona->documento ?? 'S/D' }}</td>
                                                <td class="fw-medium" style="color: #1e293b;">
                                                    {{ $alumno->persona->nombres ?? '' }} {{ $alumno->persona->apellidos ?? '' }}
                                                </td>

                                                @foreach($horas as $campo => $valor)
                                                    <td class="text-center">
                                                        <select name="asistencia[{{ $alumno->id }}][{{ $campo }}]"
                                                                class="form-select select-asistencia select-{{ $valor }} mx-auto"
                                                                style="width: 78px;"
                                                                onchange="updateRow(this)">
                                                            <option value="presente" {{ $valor == 'presente' ? 'selected' : '' }}>P</option>
                                                            <option value="ausente" {{ $valor == 'ausente' ? 'selected' : '' }}>A</option>
                                                            <option value="justificado" {{ $valor == 'justificado' ? 'selected' : '' }}>J</option>
                                                        </select>
                                                    </td>
                                                @endforeach

                                                <td class="text-center">
                                                    <span class="badge rounded-pill badge-porcentaje fs-6
                                                        {{ $porcentaje == 100 ? 'bg-success' : ($porcentaje >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                                        {{ $pctFormateado }}%
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-5 text-muted">
                                                    No hay alumnos matriculados en esta materia para el turno {{ $turno }}.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-2 small text-muted">
                                <strong>Referencias:</strong> P (Presente) | A (Ausente) | J (Justificado)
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

    <script>
        function updateRow(selectElement) {
            selectElement.classList.remove('select-presente', 'select-ausente', 'select-justificado');
            selectElement.classList.add('select-' + selectElement.value);

            const row = selectElement.closest('.alumno-row');
            const selects = row.querySelectorAll('.select-asistencia');
            let validas = 0;

            selects.forEach(s => {
                if (s.value === 'presente' || s.value === 'justificado') {
                    validas++;
                }
            });

            const porcentaje = (validas / 4) * 100;
            const badge = row.querySelector('.badge-porcentaje');
            badge.textContent = porcentaje + '%';

            badge.classList.remove('bg-success', 'bg-warning', 'bg-danger', 'text-dark');
            if (porcentaje === 100) {
                badge.classList.add('bg-success');
            } else if (porcentaje >= 50) {
                badge.classList.add('bg-warning', 'text-dark');
            } else {
                badge.classList.add('bg-danger');
            }
        }
    </script>
</x-app-layout>