<!-- Fondo oscuro para móviles cuando el menú está abierto -->
<div x-show="sidebarOpen" 
     x-transition.opacity.duration.300ms 
     @click="sidebarOpen = false" 
     class="fixed inset-0 z-40 bg-gray-900/40 lg:hidden" 
     style="display: none;"></div>

<!-- SIDEBAR -->
<aside :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full w-0 lg:w-[85px] lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 flex flex-col transition-all duration-300 ease-in-out bg-[#e5edf5] lg:static lg:flex-shrink-0 border-r border-gray-200 shadow-sm overflow-hidden select-none">
    
    <!-- HEADER DEL SIDEBAR -->
    <div class="flex items-center justify-between h-20 px-4 mt-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-decoration-none">
            <div class="flex-shrink-0 w-11 h-11 bg-white rounded-full shadow-sm flex items-center justify-center border border-gray-100">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
            </div>
        </a>
        
        <button type="button" @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex flex-shrink-0 p-1.5 rounded-lg bg-gray-200/50 hover:bg-gray-300/80 text-slate-600 transition-colors">
            <svg x-show="sidebarOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
            <svg x-show="!sidebarOpen" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
        </button>
    </div>

    <!-- LISTA DE ENLACES -->
    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto mt-2 pb-10">
        
        <div class="px-1 mt-2 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">
            {{ Auth::user()->hasAnyRole(['alumno', 'Alumno', 'profesor', 'Profesor']) ? 'Portal' : 'Principal' }}
        </div>
        
        <!-- Menú Principal / Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('dashboard') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
            <span class="whitespace-nowrap overflow-hidden text-ellipsis">
                {{ Auth::user()->hasAnyRole(['alumno', 'Alumno', 'profesor', 'Profesor']) ? 'Menú Principal' : 'Dashboard' }}
            </span>
        </a>

        <!-- MÓDULOS DE ADMINISTRADOR -->
        @hasanyrole('Administrador|administrador|Administrativo')
            <div class="px-1 mt-6 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">Académico</div>
            
            <a href="{{ route('alumnos.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('alumnos.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('alumnos.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Alumnos</span>
            </a>

            <a href="{{ route('profesores.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('profesores.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('profesores.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Profesores</span>
            </a>

            <a href="{{ route('materias.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('materias.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('materias.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Materias</span>
            </a>

            <a href="{{ route('asignar-profesores.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('asignar-profesores.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('asignar-profesores.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Docencia</span>
            </a>

            <a href="{{ route('matricular-alumnos.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('matricular-alumnos.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('matricular-alumnos.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Matriculaciones</span>
            </a>
        @endhasanyrole

        <!-- MÓDULOS DE AULA (Administradores y Docentes) -->
        @hasanyrole('Administrador|administrador|Administrativo|Profesor|profesor')
            <div class="px-1 mt-6 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">Aula</div>

            <a href="{{ route('asistencias.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('asistencias.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('asistencias.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Asistencia</span>
            </a>
        @endhasanyrole

        <!-- MÓDULO EXCLUSIVO PARA ALUMNO (Mis Asistencias) -->
        @hasanyrole('Alumno|alumno')
            <div class="px-1 mt-6 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">Aula</div>

            <a href="{{ route('asistencias.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('asistencias.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('asistencias.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Mis Asistencias</span>
            </a>
        @endhasanyrole

        <!-- APARTADOS ACADÉMICOS COMPARTIDOS (Alumno y Profesor) -->
        @hasanyrole('Alumno|alumno|Profesor|profesor')
            <div class="px-1 mt-6 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">Académico</div>

            <a href="{{ route('notas.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('notas.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('notas.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Notas</span>
            </a>

            <button type="button"
                    onclick="abrirModuloDemo('horarios')"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer text-slate-600 hover:bg-white hover:text-blue-600 text-left">
                <svg class="w-5 h-5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Horarios de Clase</span>
            </button>

            <button type="button"
                    onclick="abrirModuloDemo('calificaciones')"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer text-slate-600 hover:bg-white hover:text-blue-600 text-left">
                <svg class="w-5 h-5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Calificaciones</span>
            </button>

            <button type="button"
                    onclick="abrirModuloDemo('malla')"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer text-slate-600 hover:bg-white hover:text-blue-600 text-left">
                <svg class="w-5 h-5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Malla Curricular</span>
            </button>

            <div class="px-1 mt-6 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">Gestión</div>

            <button type="button"
                    onclick="abrirModuloDemo('solicitudes')"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer text-slate-600 hover:bg-white hover:text-blue-600 text-left">
                <svg class="w-5 h-5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Gestionar Solicitudes</span>
            </button>

            <button type="button"
                    onclick="abrirModuloDemo('reglamentos')"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer text-slate-600 hover:bg-white hover:text-blue-600 text-left">
                <svg class="w-5 h-5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Reglamentos</span>
            </button>
        @endhasanyrole

        <!-- MÓDULO DE CONFIGURACIÓN (Solo Administradores) -->
        @hasanyrole('Administrador|administrador|Administrativo')
            <div class="px-1 mt-6 mb-2 text-[11px] font-bold text-slate-400 uppercase tracking-widest overflow-hidden whitespace-nowrap">Configuración</div>

            <a href="{{ route('usuarios.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors cursor-pointer {{ request()->routeIs('usuarios.*') ? 'bg-white shadow-sm text-blue-700 font-bold' : 'text-slate-600 hover:bg-white hover:text-blue-600' }}">
                <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('usuarios.*') ? 'text-blue-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span class="whitespace-nowrap overflow-hidden text-ellipsis">Usuarios y Roles</span>
            </a>
        @endhasanyrole

    </nav>
</aside>

<!-- MODAL DEMO MÓDULOS EN CONSTRUCCIÓN -->
<div id="demoModuloModal"
     style="display:none; position:fixed; inset:0; z-index:2147483647; background:rgba(15,23,42,.65); backdrop-filter:blur(4px); align-items:center; justify-content:center; padding:16px;"
     onclick="if(event.target === this) cerrarModuloDemo()">
    <div style="width:100%; max-width:520px; background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,.35); font-family:system-ui,-apple-system,sans-serif;">
        <div id="demoModuloHeader" style="padding:22px 24px; color:#fff; background:linear-gradient(135deg,#2563eb,#4f46e5); position:relative;">
            <button type="button" onclick="cerrarModuloDemo()"
                    style="position:absolute; top:14px; right:14px; width:34px; height:34px; border-radius:999px; border:none; background:rgba(255,255,255,.2); color:#fff; font-weight:700; cursor:pointer;">✕</button>
            <div id="demoModuloBadge" style="display:inline-block; font-size:11px; font-weight:700; padding:4px 10px; border-radius:999px; background:rgba(255,255,255,.2); margin-bottom:8px;"></div>
            <h3 id="demoModuloTitulo" style="margin:0; font-size:20px; font-weight:700;"></h3>
            <p id="demoModuloSub" style="margin:4px 0 0; font-size:13px; opacity:.92;"></p>
        </div>

        <div style="padding:20px 24px;">
            <div id="demoModuloLista" style="border:1px solid #e2e8f0; border-radius:14px; background:#f8fafc; overflow:hidden;"></div>

            <div style="display:flex; align-items:center; justify-content:space-between; margin-top:18px; gap:12px;">
                <span style="font-size:12px; color:#64748b;">Vista previa ficticia · Proyecto universitario</span>
                <button type="button" onclick="cerrarModuloDemo()"
                        style="padding:9px 20px; border-radius:10px; border:none; background:#0f172a; color:#fff; font-size:13px; font-weight:600; cursor:pointer;">Entendido</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('demoModuloModal');
        if (modal && modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
    })();

    const MODULOS_DEMO = {
        horarios: {
            titulo: 'Horarios de Clase',
            sub: 'Módulo de Horarios en construcción.',
            badge: 'Vista previa ficticia · Turno Noche',
            bg: 'linear-gradient(135deg,#2563eb,#4f46e5)',
            filas: [
                ['Lun / Mié', '18:30 - 20:10', 'Algoritmos Cuánticos · Aula Nebula 4B'],
                ['Mar / Jue', '20:20 - 22:00', 'Arquitectura de Drones · Lab 09'],
                ['Vie', '19:00 - 20:40', 'Ética de Robots Mayordomos · Auditorio Cero']
            ]
        },
        calificaciones: {
            titulo: 'Calificaciones',
            sub: 'Módulo de Calificaciones en construcción.',
            badge: 'Simulador académico · Datos de prueba',
            bg: 'linear-gradient(135deg,#059669,#0d9488)',
            filas: [
                ['Promedio Galáctico', '96.4 / 100', 'Top 1% de la facultad'],
                ['Beca Café Infinito', 'Activa', 'Incluye recargas ilimitadas'],
                ['Créditos Extra', '+18 pts', 'Por domar una impresora rebelde']
            ]
        },
        malla: {
            titulo: 'Malla Curricular',
            sub: 'Malla Curricular en construcción.',
            badge: 'Plan 2099 · Borrador experimental',
            bg: 'linear-gradient(135deg,#7c3aed,#9333ea)',
            filas: [
                ['Semestre 01', 'Fundamentos de CSS Centrado', '4 Créditos'],
                ['Semestre 05', 'Depuración por Telepatía', '6 Créditos'],
                ['Semestre 10', 'Tesis: Cómo Cerrar 400 Pestañas', '12 Créditos']
            ]
        },
        solicitudes: {
            titulo: 'Gestionar Solicitudes',
            sub: 'Módulo de Gestión de Solicitudes en construcción.',
            badge: 'Mesa de ayuda · Estado ficticio',
            bg: 'linear-gradient(135deg,#d97706,#ea580c)',
            filas: [
                ['#SOL-404', 'Justificativo por abducción leve', 'En revisión'],
                ['#SOL-777', 'Cambio a pupitre ergonómico', 'Aprobado'],
                ['#SOL-909', 'Extensión de entrega (7 siglos)', 'Pendiente']
            ]
        },
        reglamentos: {
            titulo: 'Reglamentos',
            sub: 'Módulo de Reglamentos Institucionales en construcción.',
            badge: 'Normativa demo · No vinculante',
            bg: 'linear-gradient(135deg,#334155,#0f172a)',
            filas: [
                ['Art. 12', 'Prohibido compilar en producción un viernes', 'Vigente'],
                ['Art. 42', 'La siesta post-parcial es patrimonio', 'Recomendado'],
                ['Art. 108', 'Todo bug documentado pasa a ser feature', 'En debate']
            ]
        }
    };

    function abrirModuloDemo(key) {
        const modal = document.getElementById('demoModuloModal');
        if (!modal) return;

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        const m = MODULOS_DEMO[key] || MODULOS_DEMO.horarios;
        document.getElementById('demoModuloHeader').style.background = m.bg;
        document.getElementById('demoModuloBadge').textContent = m.badge;
        document.getElementById('demoModuloTitulo').textContent = m.titulo;
        document.getElementById('demoModuloSub').textContent = m.sub;

        document.getElementById('demoModuloLista').innerHTML = m.filas.map((f, i) => `
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;${i ? 'border-top:1px solid #e2e8f0;' : ''}">
                <div>
                    <div style="font-size:13px;font-weight:700;color:#0f172a;">${f[0]}</div>
                    <div style="font-size:12px;color:#64748b;">${f[2]}</div>
                </div>
                <span style="font-size:11px;font-weight:700;color:#334155;background:#fff;border:1px solid #cbd5e1;padding:4px 9px;border-radius:8px;white-space:nowrap;">${f[1]}</span>
            </div>
        `).join('');

        modal.style.display = 'flex';
    }

    function cerrarModuloDemo() {
        const modal = document.getElementById('demoModuloModal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') cerrarModuloDemo();
    });
</script>