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

            <h2 class="fw-bold mb-4" style="color: #0f172a;">Gestión de Profesores</h2>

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
                        <button class="btn btn-nuevo text-white fw-medium px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#crearProfesorModal">
                            Nuevo Profesor
                        </button>

                        <div style="max-width: 350px; width: 100%;">
                            <form action="{{ route('profesores.index') }}" method="GET" class="d-flex">
                                <input type="text"
                                    name="buscar"
                                    class="form-control form-control-lg fs-6"
                                    placeholder="Buscar por nombre, CI o usuario..."
                                    value="{{ request('buscar') }}">
                                <button class="btn btn-secondary ms-2" type="submit">Buscar</button>
                                @if(request('buscar'))
                                    <a href="{{ route('profesores.index') }}" class="btn btn-outline-danger ms-1" title="Limpiar">X</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Código Docente</th>
                                    <th scope="col">Documento</th>
                                    <th scope="col">Nombre Completo</th>
                                    <th scope="col">Usuario</th>
                                    <th scope="col">Correo Electrónico</th>
                                    <th scope="col" class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($profesores as $profesor)
                                    <tr>
                                        <td class="text-primary fw-bold">
                                            DOC-{{ date('Y') }}-{{ sprintf('%04d', $profesor->id) }}
                                        </td>
                                        <td class="text-secondary">{{ $profesor->persona->documento ?? 'S/D' }}</td>
                                        <td class="fw-medium" style="color: #1e293b;">
                                            {{ $profesor->persona->nombres ?? '' }} {{ $profesor->persona->apellidos ?? '' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-primary border">
                                                {{ $profesor->persona->user->username ?? 'Sin usuario' }}
                                            </span>
                                        </td>
                                        <td class="text-secondary">{{ $profesor->persona->user->email ?? 'Sin correo' }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-editar btn-sm fw-medium px-3 py-1 me-2 rounded-3"
                                                    data-bs-toggle="modal" data-bs-target="#editarProfesorModal{{ $profesor->id }}">
                                                Editar
                                            </button>
                                            <form action="{{ route('profesores.destroy', $profesor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este profesor?');">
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
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            No hay registros de profesores.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-4">
                        {{ $profesores->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Profesor -->
    <div class="modal fade" id="crearProfesorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4">
                <form method="POST" action="{{ route('profesores.store') }}">
                    @csrf
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Nuevo Profesor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Código Docente (Automático)</label>
                                <input type="text" class="form-control bg-light text-primary fw-bold" value="{{ $proximoCodigo }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Documento de Identidad <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="documento" value="{{ old('documento') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Nombres <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nombres" value="{{ old('nombres') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="apellidos" value="{{ old('apellidos') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary">Fecha de Nacimiento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                        </div>

                        <hr class="my-4 text-muted">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h6 class="fw-bold text-primary mb-0">Datos de Cuenta de Acceso</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-medium" onclick="generarPasswordProfesor()">
                                Generar contraseña segura (10 caracteres)
                            </button>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Usuario <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" value="{{ old('username') }}" required>
                                <small class="text-muted">Se utilizará para iniciar sesión.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Contraseña <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" id="profesor_password" class="form-control" name="password" required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordProfesor()" title="Mostrar/Ocultar">
                                        Ver
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="btnCopiarPasswordProfesor" onclick="copiarPasswordProfesor()" title="Copiar contraseña">
                                        Copiar
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-medium text-secondary">Confirmar Contraseña <span class="text-danger">*</span></label>
                                <input type="password" id="profesor_password_confirmation" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>

                        <div id="alertaPasswordProfesor" class="alert alert-warning border-warning-subtle d-none mb-0 py-2 px-3 small" role="alert">
                            <strong>Importante:</strong> Memoriza esta contraseña o guárdala en un lugar seguro antes de registrar al profesor, ya que no volverá a mostrarse en pantalla.
                        </div>

                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4 bg-white">
                        <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-nuevo text-white fw-medium px-4">Guardar Profesor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modales Editar Profesor -->
    @foreach ($profesores as $profesor)
        <div class="modal fade" id="editarProfesorModal{{ $profesor->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form method="POST" action="{{ route('profesores.update', $profesor->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold">Editar Profesor</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-4">
                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Documento de Identidad <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="documento" value="{{ old('documento', $profesor->persona->documento ?? '') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Nombres <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nombres" value="{{ old('nombres', $profesor->persona->nombres ?? '') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="apellidos" value="{{ old('apellidos', $profesor->persona->apellidos ?? '') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-secondary">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $profesor->persona->fecha_nacimiento ?? '') }}" required>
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

    <script>
        function randomIntProfesor(max) {
            const array = new Uint32Array(1);
            window.crypto.getRandomValues(array);
            return array[0] % max;
        }

        function generarPasswordProfesor() {
            const mayusculas = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
            const minusculas = 'abcdefghijkmnopqrstuvwxyz';
            const numeros    = '23456789';
            const especiales = '@#$%&*!?+-';
            const todos      = mayusculas + minusculas + numeros + especiales;

            const chars = [
                mayusculas[randomIntProfesor(mayusculas.length)],
                minusculas[randomIntProfesor(minusculas.length)],
                numeros[randomIntProfesor(numeros.length)],
                especiales[randomIntProfesor(especiales.length)],
            ];

            for (let i = chars.length; i < 10; i++) {
                chars.push(todos[randomIntProfesor(todos.length)]);
            }

            for (let i = chars.length - 1; i > 0; i--) {
                const j = randomIntProfesor(i + 1);
                [chars[i], chars[j]] = [chars[j], chars[i]];
            }

            const password = chars.join('');
            const inputPass = document.getElementById('profesor_password');
            const inputConf = document.getElementById('profesor_password_confirmation');

            inputPass.value = password;
            inputConf.value = password;

            inputPass.type = 'text';
            inputConf.type = 'text';

            document.getElementById('alertaPasswordProfesor').classList.remove('d-none');
        }

        function togglePasswordProfesor() {
            const inputPass = document.getElementById('profesor_password');
            const inputConf = document.getElementById('profesor_password_confirmation');
            const nuevoTipo = inputPass.type === 'password' ? 'text' : 'password';
            inputPass.type = nuevoTipo;
            inputConf.type = nuevoTipo;
        }

        function copiarPasswordProfesor() {
            const inputPass = document.getElementById('profesor_password');
            if (!inputPass.value) return;

            navigator.clipboard.writeText(inputPass.value).then(() => {
                const btn = document.getElementById('btnCopiarPasswordProfesor');
                const textoOriginal = btn.textContent;
                btn.textContent = '¡Copiado!';
                setTimeout(() => btn.textContent = textoOriginal, 1800);
            });
        }
    </script>
</x-app-layout>