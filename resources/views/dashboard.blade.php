<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .card-curso {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            background-color: #ffffff;
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .card-curso:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.1), 0 6px 12px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }
        .banner-curso {
            height: 130px;
            position: relative;
            background-size: cover;
            background-position: center;
        }
        .btn-ver-alumnos {
            background-color: #0f172a;
            color: #ffffff;
            border: none;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-ver-alumnos:hover {
            background-color: #1e293b;
            color: #ffffff;
        }
        .btn-tomar-asistencia {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-tomar-asistencia:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }
    </style>

    <div class="py-5 bg-[#e5edf5] min-vh-100">
        <div class="container-fluid px-4" style="max-width: 1280px;">

            @hasanyrole('Profesor|profesor')
                <!-- VISTA EXCLUSIVA PARA PROFESORES -->
                <div class="mb-4">
                    <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 1.85rem;">Menú Principal</h2>
                    <p class="text-secondary mb-0">Bienvenido/a al portal docente, Profesor/a {{ Auth::user()->persona->nombres ?? Auth::user()->username }}.</p>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">Mis Cátedras Asignadas</h5>
                                <p class="text-muted small mb-0">Gestión de materias y nómina de estudiantes a tu cargo.</p>
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-medium">
                                {{ $materiasProfesor->count() }} {{ $materiasProfesor->count() === 1 ? 'Materia asignada' : 'Materias asignadas' }}
                            </span>
                        </div>

                        @if($materiasProfesor->isNotEmpty())
                            @php
                                $gradientesProfesor = [
                                    'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                                    'linear-gradient(135deg, #065f46 0%, #10b981 100%)',
                                    'linear-gradient(135deg, #4c1d95 0%, #8b5cf6 100%)',
                                    'linear-gradient(135deg, #831843 0%, #ec4899 100%)',
                                    'linear-gradient(135deg, #7c2d12 0%, #f97316 100%)',
                                    'linear-gradient(135deg, #1e293b 0%, #64748b 100%)',
                                ];
                            @endphp

                            <div class="row g-4">
                                @foreach($materiasProfesor as $index => $materia)
                                    @php
                                        $gradiente = $gradientesProfesor[$index % count($gradientesProfesor)];
                                        $cantAlumnos = $materia->alumnos->count();
                                    @endphp
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="card-curso shadow-sm">
                                            <!-- Banner superior con estilo docente -->
                                            <div class="banner-curso p-3 d-flex flex-column justify-content-between" style="background: {{ $gradiente }};">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-black bg-opacity-25 text-white border border-white border-opacity-25 fw-normal">
                                                        {{ $materia->codigo ?? 'S/C' }}
                                                    </span>
                                                    <span class="badge bg-white text-dark fw-semibold">
                                                        {{ $materia->anio ?? 1 }}° Año
                                                    </span>
                                                </div>
                                                <div class="text-white small fw-medium">
                                                    Docente Titular
                                                </div>
                                            </div>

                                            <!-- Información y Botón de Alumnos -->
                                            <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                                                <div>
                                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 1.1rem; line-height: 1.35;">
                                                        {{ $materia->nombre }}
                                                    </h6>
                                                    <div class="d-flex align-items-center text-muted small mt-2">
                                                        <svg class="me-1 text-secondary" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                        <span><strong>{{ $cantAlumnos }}</strong> {{ $cantAlumnos === 1 ? 'alumno matriculado' : 'alumnos matriculados' }}</span>
                                                    </div>
                                                </div>

                                                <div class="mt-4 pt-3 border-top d-flex gap-2">
                                                    <button type="button" class="btn-ver-alumnos flex-fill" data-bs-toggle="modal" data-bs-target="#modalAlumnos{{ $materia->id }}">
                                                        Ver Alumnos
                                                    </button>
                                                    <a href="{{ route('asistencias.index', ['materia_id' => $materia->id]) }}" class="btn-tomar-asistencia text-center">
                                                        Asistencia
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL DE LISTA DE ALUMNOS DE ESTA MATERIA -->
                                    <div class="modal fade" id="modalAlumnos{{ $materia->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content border-0 shadow rounded-4">
                                                <div class="modal-header border-0 pt-4 px-4 pb-0">
                                                    <div>
                                                        <h5 class="modal-title fw-bold text-dark">Alumnos Matriculados</h5>
                                                        <p class="text-muted small mb-0">{{ $materia->nombre }} ({{ $materia->codigo }})</p>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body px-4 py-4">
                                                    @if($materia->alumnos->isNotEmpty())
                                                        <div class="table-responsive">
                                                            <table class="table table-hover align-middle mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th scope="col" style="font-size: 0.85rem;">Matrícula</th>
                                                                        <th scope="col" style="font-size: 0.85rem;">Nombre Completo</th>
                                                                        <th scope="col" style="font-size: 0.85rem;">Documento</th>
                                                                        <th scope="col" style="font-size: 0.85rem;">Turno</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($materia->alumnos as $alumno)
                                                                        <tr>
                                                                            <td class="text-primary fw-bold" style="font-size: 0.88rem;">{{ $alumno->legajo }}</td>
                                                                            <td class="fw-medium text-dark" style="font-size: 0.88rem;">
                                                                                {{ $alumno->persona->nombres ?? '' }} {{ $alumno->persona->apellidos ?? '' }}
                                                                            </td>
                                                                            <td class="text-secondary" style="font-size: 0.88rem;">{{ $alumno->persona->documento ?? 'S/D' }}</td>
                                                                            <td>
                                                                                <span class="badge bg-light text-dark border text-capitalize">
                                                                                    {{ $alumno->pivot->turno ?? 'Mañana' }}
                                                                                </span>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-center py-4 text-muted">
                                                            No hay alumnos matriculados todavía en esta materia.
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer border-0 pt-0 px-4 pb-4 bg-white">
                                                    <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5 my-4">
                                <div class="mb-3 d-inline-flex p-3 rounded-circle" style="background-color: #f1f5f9;">
                                    <svg class="text-secondary" style="width: 44px; height: 44px; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <h5 class="fw-normal mb-1" style="color: #94a3b8; font-size: 1.25rem;">
                                    Todavía no tienes cátedras asignadas.
                                </h5>
                                <p class="text-muted small mb-0">Cuando la administración te asigne materias en Docencia, aparecerán aquí.</p>
                            </div>
                        @endif
                    </div>
                </div>

            @elserole('Alumno|alumno')
                <!-- VISTA EXCLUSIVA PARA ALUMNOS -->
                <div class="mb-4">
                    <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 1.85rem;">Menú Principal</h2>
                    <p class="text-secondary mb-0">Bienvenido/a a tu campus virtual, {{ Auth::user()->persona->nombres ?? Auth::user()->username }}.</p>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        @if($materiasAlumno->isNotEmpty())
                            @php
                                $gradientes = [
                                    'linear-gradient(135deg, #7ee8fa 0%, #80ff72 100%)',
                                    'linear-gradient(135deg, #48c6ef 0%, #6f86d6 100%)',
                                    'linear-gradient(135deg, #c471ed 0%, #f64f59 100%)',
                                    'linear-gradient(135deg, #13547a 0%, #80d0c7 100%)',
                                    'linear-gradient(135deg, #00b09b 0%, #96c93d 100%)',
                                    'linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%)',
                                    'linear-gradient(135deg, #ee9ca7 0%, #ffdde1 100%)'
                                ];
                            @endphp

                            <div class="row g-4">
                                @foreach($materiasAlumno as $index => $materia)
                                    @php
                                        $gradiente = $gradientes[$index % count($gradientes)];
                                    @endphp
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="card-curso shadow-sm">
                                            <div class="banner-curso" style="background: {{ $gradiente }};">
                                                <svg width="100%" height="100%" opacity="0.18">
                                                    <defs>
                                                        <pattern id="pattern-{{ $materia->id }}" width="24" height="24" patternUnits="userSpaceOnUse">
                                                            <circle cx="12" cy="12" r="3" fill="#ffffff" />
                                                            <rect x="0" y="0" width="12" height="12" fill="none" stroke="#ffffff" stroke-width="0.5"/>
                                                        </pattern>
                                                    </defs>
                                                    <rect width="100%" height="100%" fill="url(#pattern-{{ $materia->id }})" />
                                                </svg>
                                            </div>

                                            <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                                                <div>
                                                    <div class="text-uppercase fw-semibold text-secondary" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                                        {{ $materia->nombre }} - Turno {{ ucfirst($materia->pivot->turno ?? 'Mañana') }}
                                                    </div>
                                                    <h6 class="fw-bold text-dark mt-2 mb-0" style="font-size: 1.05rem; line-height: 1.35;">
                                                        {{ $materia->nombre }}
                                                    </h6>
                                                </div>
                                                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.8rem;">
                                                    <span>{{ $materia->codigo ?? 'S/C' }}</span>
                                                    <span>{{ $materia->anio ?? 1 }}° Año</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5 my-4">
                                <div class="mb-3 d-inline-flex p-3 rounded-circle" style="background-color: #f1f5f9;">
                                    <svg class="text-secondary" style="width: 44px; height: 44px; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <h5 class="fw-normal mb-1" style="color: #94a3b8; font-size: 1.25rem;">
                                    Todavía no tienes cursos.
                                </h5>
                                <p class="text-muted small mb-0">Cuando te matriculen en una materia, aparecerá reflejada aquí.</p>
                            </div>
                        @endif
                    </div>
                </div>

            @else
                <!-- VISTA EXCLUSIVA PARA ADMINISTRADORES GENERALES -->
                <div class="mb-4">
                    <h2 class="fw-bold mb-1" style="color: #0f172a; font-size: 1.85rem;">
                        ¡Hola, {{ Auth::user()->persona->nombres ?? Auth::user()->username }}!
                    </h2>
                    <p class="text-secondary mb-0">Bienvenido al portal administrativo universitario.</p>
                </div>

                <h5 class="fw-bold mb-3" style="color: #1e293b;">Resumen General</h5>

                <div class="row g-4">
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fw-medium small">Total Alumnos</span>
                                <div class="p-2 rounded-3" style="background-color: #eff6ff;">
                                    <svg class="w-6 h-6 text-primary" style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-dark mb-0">{{ $totales['alumnos'] ?? 0 }}</h2>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fw-medium small">Total Materias</span>
                                <div class="p-2 rounded-3" style="background-color: #f0fdf4;">
                                    <svg class="w-6 h-6 text-success" style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-dark mb-0">{{ $totales['materias'] ?? 0 }}</h2>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fw-medium small">Total Profesores</span>
                                <div class="p-2 rounded-3" style="background-color: #fef2f2;">
                                    <svg class="w-6 h-6 text-danger" style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-dark mb-0">{{ $totales['profesores'] ?? 0 }}</h2>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fw-medium small">Total Usuarios</span>
                                <div class="p-2 rounded-3" style="background-color: #fefce8;">
                                    <svg class="w-6 h-6 text-warning" style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-dark mb-0">{{ $totales['usuarios'] ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
            @endhasanyrole

        </div>
    </div>
</x-app-layout>