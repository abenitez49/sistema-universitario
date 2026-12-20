<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 0.85rem 0.5rem; border-bottom-color: #f0f0f0; font-size: 0.88rem; }
        .table th { color: #6c757d; font-weight: 600; font-size: 0.8rem; white-space: nowrap; }
        .btn-editar { background-color: #e2e8f0; color: #334155; border: none; }
        .btn-editar:hover { background-color: #cbd5e1; color: #0f172a; }
        .btn-eliminar { background-color: #ef4444; color: white; border: none; }
        .btn-eliminar:hover { background-color: #dc2626; color: white; }
        .btn-nuevo { background-color: #2563eb; border: none; }
        .btn-nuevo:hover { background-color: #1d4ed8; }
    </style>

    <div class="min-vh-100 bg-panel py-5">
        <div class="container-fluid px-4" style="max-width: 1320px;">

            <h2 class="fw-bold mb-4" style="color: #0f172a;">Gestión de Notas</h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
                        @if($esAdmin || $profesorAuth)
                            <button class="btn btn-nuevo text-white fw-medium px-4 py-2 rounded-3"
                                    data-bs-toggle="modal" data-bs-target="#notaModal"
                                    onclick="limpiarModalNota()">
                                Cargar / Editar Notas
                            </button>
                        @else
                            <div class="text-muted small">Vista de consulta del alumno</div>
                        @endif

                        <form action="{{ route('notas.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                            <select name="materia_id" class="form-select" style="width: 220px;">
                                <option value="">Todas las materias</option>
                                @foreach($materias as $materia)
                                    <option value="{{ $materia->id }}" {{ request('materia_id') == $materia->id ? 'selected' : '' }}>
                                        {{ $materia->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @unless($alumnoAuth)
                                <input type="text" name="buscar" class="form-control" style="width: 220px;"
                                       placeholder="Legajo, nombre o apellido..." value="{{ request('buscar') }}">
                            @endunless

                            <button class="btn btn-secondary" type="submit">Filtrar</button>
                            @if(request('materia_id') || request('buscar'))
                                <a href="{{ route('notas.index') }}" class="btn btn-outline-danger">Limpiar</a>
                            @endif
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Alumno</th>
                                    <th>Materia</th>
                                    <th>1° Parcial (Rec.)</th>
                                    <th>2° Parcial (Rec.)</th>
                                    <th>TP (Rec.)</th>
                                    <th>Final (Rec.)</th>
                                    <th>Total</th>
                                    @unless($alumnoAuth)
                                        <th class="text-end">Acciones</th>
                                    @endunless
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($notas as $nota)
                                    @php
                                        $p1 = !is_null($nota->rec_parcial_1) ? $nota->rec_parcial_1 : $nota->parcial_1;
                                        $p2 = !is_null($nota->rec_parcial_2) ? $nota->rec_parcial_2 : $nota->parcial_2;
                                        $tp = !is_null($nota->rec_trabajo_practico) ? $nota->rec_trabajo_practico : $nota->trabajo_practico;
                                        $fn = !is_null($nota->rec_examen_final) ? $nota->rec_examen_final : $nota->examen_final;

                                        $valores = collect([$p1, $p2, $tp, $fn])->filter(fn($v) => !is_null($v) && $v !== '');
                                        $total = $valores->isNotEmpty() ? round($valores->sum(), 2) : null;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $nota->alumno->persona->apellidos ?? '' }}, {{ $nota->alumno->persona->nombres ?? '' }}</div>
                                            <small class="text-muted">Legajo: {{ $nota->alumno->legajo ?? '-' }}</small>
                                        </td>
                                        <td class="fw-medium text-primary">{{ $nota->materia->nombre }}</td>
                                        <td>
                                            {{ $nota->parcial_1 ?? '-' }}
                                            @if(!is_null($nota->rec_parcial_1))
                                                <span class="badge bg-warning-subtle text-dark border">R: {{ $nota->rec_parcial_1 }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $nota->parcial_2 ?? '-' }}
                                            @if(!is_null($nota->rec_parcial_2))
                                                <span class="badge bg-warning-subtle text-dark border">R: {{ $nota->rec_parcial_2 }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $nota->trabajo_practico ?? 'N/A' }}
                                            @if(!is_null($nota->rec_trabajo_practico))
                                                <span class="badge bg-warning-subtle text-dark border">R: {{ $nota->rec_trabajo_practico }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $nota->examen_final ?? '-' }}
                                            @if(!is_null($nota->rec_examen_final))
                                                <span class="badge bg-warning-subtle text-dark border">R: {{ $nota->rec_examen_final }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!is_null($total))
                                                <span class="badge bg-primary-subtle text-primary border fw-semibold">
                                                    {{ $total }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        @unless($alumnoAuth)
                                            <td class="text-end text-nowrap">
                                                <button type="button" class="btn btn-editar btn-sm px-3 rounded-3 me-1"
                                                        data-bs-toggle="modal" data-bs-target="#notaModal"
                                                        onclick='cargarModalNota(@json($nota))'>
                                                    Editar
                                                </button>
                                                <form action="{{ route('notas.destroy', $nota->id) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('¿Eliminar este registro de notas?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-eliminar btn-sm px-3 rounded-3">Borrar</button>
                                                </form>
                                            </td>
                                        @endunless
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">No hay notas cargadas todavía.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-3">
                        {{ $notas->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @unless($alumnoAuth)
        <div class="modal fade" id="notaModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form method="POST" action="{{ route('notas.store') }}">
                        @csrf
                        <input type="hidden" name="filtro_materia_id" value="{{ request('materia_id') }}">
                        <input type="hidden" name="filtro_buscar" value="{{ request('buscar') }}">

                        <div class="modal-header border-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold">Cargar / Actualizar Notas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body px-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Alumno *</label>
                                    <select name="alumno_id" id="alumno_id" class="form-select" required>
                                        <option value="">Seleccionar...</option>
                                        @foreach($alumnos as $alumno)
                                            <option value="{{ $alumno->id }}">
                                                {{ $alumno->legajo }} - {{ $alumno->persona->apellidos ?? '' }}, {{ $alumno->persona->nombres ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Materia *</label>
                                    <select name="materia_id" id="materia_id" class="form-select" required>
                                        <option value="">Seleccionar...</option>
                                        @foreach($materias as $materia)
                                            <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">1° Parcial</label>
                                    <input type="number" step="0.01" name="parcial_1" id="parcial_1" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">Rec. 1° Parcial</label>
                                    <input type="number" step="0.01" name="rec_parcial_1" id="rec_parcial_1" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">2° Parcial</label>
                                    <input type="number" step="0.01" name="parcial_2" id="parcial_2" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">Rec. 2° Parcial</label>
                                    <input type="number" step="0.01" name="rec_parcial_2" id="rec_parcial_2" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">TP (Opcional)</label>
                                    <input type="number" step="0.01" name="trabajo_practico" id="trabajo_practico" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">Rec. TP</label>
                                    <input type="number" step="0.01" name="rec_trabajo_practico" id="rec_trabajo_practico" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">Examen Final</label>
                                    <input type="number" step="0.01" name="examen_final" id="examen_final" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-medium">Rec. Final</label>
                                    <input type="number" step="0.01" name="rec_examen_final" id="rec_examen_final" class="form-control">
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center bg-light border rounded-3 px-3 py-2">
                                        <span class="small fw-semibold text-secondary">Total acumulado (notas cargadas)</span>
                                        <span id="total_preview" class="badge bg-primary fs-6">0</span>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-medium">Observaciones</label>
                                    <input type="text" name="observaciones" id="observaciones" class="form-control" maxlength="255">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer border-0 px-4 pb-4">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-nuevo text-white px-4">Guardar Notas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            const camposNota = [
                'alumno_id', 'materia_id', 'parcial_1', 'rec_parcial_1',
                'parcial_2', 'rec_parcial_2', 'trabajo_practico', 'rec_trabajo_practico',
                'examen_final', 'rec_examen_final', 'observaciones'
            ];

            const paresNota = [
                ['parcial_1', 'rec_parcial_1'],
                ['parcial_2', 'rec_parcial_2'],
                ['trabajo_practico', 'rec_trabajo_practico'],
                ['examen_final', 'rec_examen_final'],
            ];

            function calcularTotalModal() {
                let total = 0;

                paresNota.forEach(([baseId, recId]) => {
                    const baseVal = document.getElementById(baseId)?.value;
                    const recVal = document.getElementById(recId)?.value;

                    const tieneRec = recVal !== '' && recVal !== null && !isNaN(parseFloat(recVal));
                    const tieneBase = baseVal !== '' && baseVal !== null && !isNaN(parseFloat(baseVal));

                    if (tieneRec) {
                        total += parseFloat(recVal);
                    } else if (tieneBase) {
                        total += parseFloat(baseVal);
                    }
                });

                const badge = document.getElementById('total_preview');
                if (badge) {
                    badge.textContent = Number.isInteger(total) ? total : total.toFixed(2);
                }
            }

            function limpiarModalNota() {
                camposNota.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                calcularTotalModal();
            }

            function cargarModalNota(nota) {
                camposNota.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = nota[id] ?? '';
                });
                calcularTotalModal();
            }

            document.addEventListener('DOMContentLoaded', () => {
                paresNota.flat().forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.addEventListener('input', calcularTotalModal);
                });
            });
        </script>
    @endunless
</x-app-layout>