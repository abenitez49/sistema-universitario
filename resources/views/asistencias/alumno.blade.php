<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .bg-panel { background-color: #f4f6f9; }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; border-bottom-color: #f0f0f0; }
        .table th { color: #6c757d; font-weight: 500; font-size: 0.9rem; }
    </style>

    @php
        $badgeHora = function ($estado) {
            return match ($estado) {
                'presente'    => ['bg-success-subtle text-success', 'P'],
                'justificado' => ['bg-warning-subtle text-warning', 'J'],
                default       => ['bg-danger-subtle text-danger', 'A'],
            };
        };
    @endphp

    <div class="min-vh-100 bg-panel py-5">
        <div class="container-fluid px-4" style="max-width: 1200px;">

            <h2 class="fw-bold mb-4" style="color: #0f172a;">Mis Asistencias y Materias</h2>

            <!-- Ficha del Estudiante -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-primary mb-2">
                        {{ Auth::user()->persona->nombres ?? '' }} {{ Auth::user()->persona->apellidos ?? '' }}
                    </h5>
                    <p class="mb-0 text-muted">
                        <strong>Matrícula:</strong> {{ $alumno->legajo ?? 'Sin matrícula' }} |
                        <strong>Documento:</strong> {{ Auth::user()->persona->documento ?? 'S/D' }}
                    </p>
                </div>
            </div>

            <!-- Historial de Asistencias -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4" style="color: #1e293b;">Historial de Asistencias a Clases</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Fecha de Clase</th>
                                    <th scope="col">Materia</th>
                                    <th scope="col">Turno</th>
                                    <th scope="col" class="text-center">1ra</th>
                                    <th scope="col" class="text-center">2da</th>
                                    <th scope="col" class="text-center">3ra</th>
                                    <th scope="col" class="text-center">4ta</th>
                                    <th scope="col" class="text-center">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($asistencias as $asistencia)
                                    @php
                                        $pct = (float) ($asistencia->porcentaje ?? 100);
                                        $pctFormateado = rtrim(rtrim(number_format($pct, 2, '.', ''), '0'), '.');
                                    @endphp
                                    <tr>
                                        <td class="fw-bold text-secondary">
                                            {{ \Carbon\Carbon::parse($asistencia->fecha)->format('d/m/Y') }}
                                        </td>
                                        <td class="fw-medium" style="color: #1e293b;">
                                            {{ $asistencia->materia->nombre ?? 'Materia no disponible' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ ucfirst($asistencia->turno ?? 'mañana') }}
                                            </span>
                                        </td>
                                        @foreach(['hora_1', 'hora_2', 'hora_3', 'hora_4'] as $h)
                                            @php [$clase, $letra] = $badgeHora($asistencia->{$h} ?? 'ausente'); @endphp
                                            <td class="text-center">
                                                <span class="badge {{ $clase }} px-2 py-1 rounded-pill fw-bold">{{ $letra }}</span>
                                            </td>
                                        @endforeach
                                        <td class="text-center fw-bold">
                                            {{ $pctFormateado }}%
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            Aún no tienes registros de asistencia cargados en el sistema.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>