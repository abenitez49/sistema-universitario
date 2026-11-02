<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistema Universitario - Iniciar Sesión</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            overflow: hidden;
            width: 100%;
            max-width: 1050px;
            margin: 1.5rem;
        }
        .btn-portal {
            background-color: #0d3b82;
            color: #ffffff;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: none;
            transition: all 0.2s ease-in-out;
        }
        .btn-portal:hover {
            background-color: #092c64;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(13, 59, 130, 0.25);
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: #0d3b82;
            box-shadow: 0 0 0 3px rgba(13, 59, 130, 0.15);
        }
        .illustration-bg {
            background: linear-gradient(135deg, #f0f7ff 0%, #e2eefb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="row g-0">
            <!-- Ilustración Universitaria -->
            <div class="col-lg-6 illustration-bg d-none d-lg-flex flex-column align-items-center justify-content-center text-center">
                <svg viewBox="0 0 500 400" width="100%" height="auto" class="img-fluid" style="max-height: 380px;">
                    <path d="M 80 280 Q 50 180 160 170 Q 220 100 320 150 Q 420 110 440 220 Q 470 310 380 320 Q 300 350 200 330 Z" fill="#dbeafe" opacity="0.6"/>
                    <circle cx="120" cy="140" r="15" fill="#bfdbfe" opacity="0.5"/>
                    <circle cx="390" cy="280" r="10" fill="#bfdbfe" opacity="0.5"/>

                    <rect x="230" y="80" width="70" height="48" rx="8" fill="#3b82f6"/>
                    <path d="M 245 128 L 240 140 L 255 128 Z" fill="#3b82f6"/>
                    <rect x="240" y="92" width="50" height="4" rx="2" fill="#ffffff"/>
                    <rect x="240" y="102" width="35" height="4" rx="2" fill="#ffffff"/>
                    <rect x="240" y="112" width="42" height="4" rx="2" fill="#ffffff"/>

                    <rect x="340" y="150" width="85" height="40" rx="8" fill="#1d4ed8"/>
                    <rect x="352" y="162" width="30" height="4" rx="2" fill="#93c5fd"/>
                    <rect x="352" y="172" width="22" height="4" rx="2" fill="#93c5fd"/>
                    <rect x="390" y="160" width="24" height="20" rx="3" fill="#ffffff" opacity="0.9"/>

                    <rect x="60" y="120" width="120" height="85" rx="8" fill="#ffffff" filter="drop-shadow(0 4px 6px rgba(0,0,0,0.06))"/>
                    <rect x="60" y="120" width="120" height="18" rx="8" fill="#93c5fd"/>
                    <circle cx="70" cy="129" r="2.5" fill="#ef4444"/>
                    <circle cx="77" cy="129" r="2.5" fill="#f59e0b"/>
                    <circle cx="84" cy="129" r="2.5" fill="#10b981"/>
                    <rect x="70" y="146" width="30" height="22" rx="3" fill="#bfdbfe"/>
                    <rect x="108" y="148" width="55" height="4" rx="2" fill="#cbd5e1"/>
                    <rect x="108" y="158" width="40" height="4" rx="2" fill="#cbd5e1"/>

                    <rect x="110" y="270" width="280" height="8" rx="4" fill="#64748b"/>
                    <rect x="245" y="278" width="10" height="85" fill="#94a3b8"/>
                    <rect x="200" y="360" width="100" height="6" rx="3" fill="#64748b"/>

                    <path d="M 140 270 L 143 252 L 157 252 L 160 270 Z" fill="#1d4ed8"/>
                    <circle cx="150" cy="246" r="6" fill="#10b981"/>
                    <circle cx="144" cy="242" r="5" fill="#34d399"/>
                    <circle cx="156" cy="242" r="5" fill="#34d399"/>

                    <polygon points="180,270 200,240 245,240 235,270" fill="#38bdf8"/>
                    <rect x="175" y="268" width="65" height="4" rx="2" fill="#cbd5e1"/>

                    <rect x="280" y="260" width="45" height="48" rx="6" fill="#e2e8f0"/>
                    <rect x="320" y="210" width="10" height="95" rx="5" fill="#cbd5e1"/>
                    <rect x="295" y="308" width="8" height="55" fill="#94a3b8"/>

                    <ellipse cx="270" cy="175" rx="14" ry="17" fill="#fcd34d"/>
                    <path d="M 260 170 Q 255 150 275 150 Q 295 150 285 180 Q 275 190 260 170 Z" fill="#1e1b4b"/>
                    <circle cx="280" cy="172" r="2" fill="#1e1b4b"/>
                    <path d="M 255 192 C 245 210, 245 240, 255 255 L 290 255 C 295 240, 290 210, 280 192 Z" fill="#2563eb"/>
                    <path d="M 260 255 L 255 315 L 225 325 L 222 360 L 235 360 L 238 335 L 268 322 L 275 255 Z" fill="#1e293b"/>
                    <path d="M 258 215 L 230 248 L 210 250" stroke="#fcd34d" stroke-width="7" stroke-linecap="round" fill="none"/>
                </svg>
                <div class="mt-3 text-slate-500 fw-medium small">
                    Plataforma Integral de Gestión Universitaria
                </div>
            </div>

            <!-- Formulario de Acceso -->
            <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
                <div class="px-md-3">
                    <h2 class="fw-bold text-dark mb-1" style="font-size: 1.75rem;">Sistema Universitario</h2>
                    <p class="text-secondary mb-4 small">Autentícate para continuar.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 py-2 px-3 mb-4 rounded-3 small" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" autocomplete="off">
                        @csrf

                        <!-- Campo Usuario: type="text" con name="username" -->
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold text-secondary small">Usuario</label>
                            <input id="username" 
                                   type="text" 
                                   class="form-control" 
                                   name="username" 
                                   value="{{ old('username') }}" 
                                   placeholder="Ingresá tu usuario" 
                                   required 
                                   autofocus>
                        </div>

                        <!-- Campo Contraseña -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-secondary small">Contraseña</label>
                            <input id="password" 
                                   type="password" 
                                   class="form-control" 
                                   name="password" 
                                   placeholder="Ingresá tu contraseña" 
                                   required 
                                   autocomplete="current-password">
                        </div>

                        <!-- Recordar sesión -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-secondary small" for="remember">
                                    Recordar sesión
                                </label>
                            </div>
                        </div>

                        <!-- Botón Entrar -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-portal">
                                Entrar
                            </button>
                        </div>
                    </form>

                    <div class="border-top pt-3 text-center">
                        <small class="text-muted" style="font-size: 0.78rem;">
                            Sistema Académico © {{ date('Y') }} - Acceso protegido para usuarios autorizados
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>