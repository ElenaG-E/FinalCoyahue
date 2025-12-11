<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Sistema Inventario TI - Grupo Coyahue')</title>

    <!-- Bootstrap y FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- jQuery UI Autocomplete -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- Ícono -->
    <link rel="icon" href="{{ asset('images/logo-coyahue.png') }}" type="image/png">

    <!-- Estilos personalizados con Vite -->
    @vite(['resources/css/base.css', 'resources/css/dark-mode.css', 'resources/css/app.css'])

    <!-- Librería QR -->
    <script src="https://unpkg.com/html5-qrcode"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="min-vh-100">

{{-- =============================================== --}}
{{-- CONTENIDO PARA USUARIOS AUTENTICADOS --}}
{{-- =============================================== --}}
@auth
<div class="container-fluid p-0">
    <div class="layout-wrapper d-flex min-vh-100">

        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar">
            <div class="position-sticky pt-4">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('registro_equipo.create') ? 'active' : '' }}" 
                           href="{{ route('registro_equipo.create') }}">
                            <i class="fas fa-plus-circle me-2"></i>Registros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inventario') ? 'active' : '' }}" 
                           href="{{ route('inventario') }}">
                            <i class="fas fa-laptop me-2"></i>Inventario
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gestion_proveedores') ? 'active' : '' }}" 
                           href="{{ route('gestion_proveedores') }}">
                            <i class="fas fa-truck me-2"></i>Proveedores
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gestion_usuarios') ? 'active' : '' }}" 
                           href="{{ route('gestion_usuarios') }}">
                            <i class="fas fa-users me-2"></i>Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gestion_sucursales') ? 'active' : '' }}" 
                           href="{{ route('gestion_sucursales') }}">
                            <i class="fas fa-building me-2"></i>Sucursales
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ajustes') ? 'active' : '' }}" 
                           href="{{ route('ajustes') }}">
                            <i class="fas fa-cog me-2"></i>Ajustes
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Contenido principal -->
        <main id="mainContent" class="main-content transition-all">

            <!-- Header -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <button id="sidebarToggle" class="btn btn-sm btn-outline-secondary me-2">
                        <i id="sidebarIcon" class="fas fa-angle-double-left"></i>
                    </button>

                    <!-- Botón para móviles -->
                    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#mobileSidebar" aria-label="Toggle navigation">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Logo -->
                    <div class="navbar-brand d-flex align-items-center">
                        <img src="{{ asset('images/logo-coyahue.png') }}" alt="Grupo Coyahue" class="logo-header">
                    </div>

                    <div class="d-flex align-items-center">
                        <!-- Notificaciones -->
                        <div class="dropdown">
                            <a href="#" class="nav-link dropdown-toggle position-relative" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                @if(isset($notificaciones_count) && $notificaciones_count > 0)
                                    <span class="badge bg-danger">{{ $notificaciones_count }}</span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" style="min-width: 400px; max-height: 500px; overflow-y: auto;">
                                <div class="dropdown-header d-flex justify-content-between align-items-center">
                                    <strong>Notificaciones 
                                        @if(isset($notificaciones_count) && $notificaciones_count > 0)
                                            <span class="badge bg-danger ms-1">{{ $notificaciones_count }}</span>
                                        @endif
                                    </strong>
                                    @if(isset($notificaciones_count) && $notificaciones_count > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0" 
                                                onclick="limpiarTodasNotificaciones()">
                                            <small>Limpiar</small>
                                        </button>
                                    @endif
                                </div>
                                <div class="dropdown-divider"></div>
                                
                                @if(isset($notificaciones) && count($notificaciones) > 0)
                                    @foreach($notificaciones as $notif)
                                        <div class="dropdown-item p-3 border-start 
                                            @if($notif['prioridad'] == 'urgente') border-danger
                                            @elseif($notif['prioridad'] == 'alta') border-warning  
                                            @elseif($notif['prioridad'] == 'media') border-info
                                            @else border-secondary @endif border-3"
                                            data-notificacion-id="{{ $notif['identificador'] ?? '' }}"
                                            style="cursor: pointer;">
                                            
                                            <div class="d-flex align-items-start">
                                                <i class="fas 
                                                    @if($notif['prioridad'] == 'urgente') fa-exclamation-triangle text-danger
                                                    @elseif($notif['prioridad'] == 'alta') fa-exclamation-circle text-warning
                                                    @elseif(str_contains($notif['mensaje'], 'ASIGNACIÓN') || str_contains($notif['mensaje'], '✅')) fa-users text-success
                                                    @elseif(str_contains($notif['mensaje'], 'SUCURSAL') || str_contains($notif['mensaje'], '🏢')) fa-building text-primary
                                                    @elseif(str_contains($notif['mensaje'], 'DESASIGNACIÓN') || str_contains($notif['mensaje'], '❌')) fa-times-circle text-secondary
                                                    @else fa-info-circle text-info @endif 
                                                    mt-1 me-2"></i>
                                                
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <p class="mb-1 small">
                                                            @if(isset($notif['url']))
                                                                <a href="{{ $notif['url'] }}" class="text-decoration-none text-dark" onclick="event.stopPropagation();">
                                                                    {{ $notif['mensaje'] }}
                                                                </a>
                                                            @else
                                                                {{ $notif['mensaje'] }}
                                                            @endif
                                                        </p>
                                                        <button class="btn btn-sm btn-link text-muted p-0 ms-2 btn-marcar-leida" 
                                                                data-notificacion-id="{{ $notif['identificador'] ?? '' }}"
                                                                title="Marcar como leída"
                                                                onclick="event.stopPropagation(); marcarNotificacionLeida('{{ $notif['identificador'] ?? '' }}');">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                    <small class="text-muted">{{ $notif['fecha'] ?? now()->format('d/m/Y H:i') }}</small>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        
                                        @if(!$loop->last)
                                            <div class="dropdown-divider"></div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="dropdown-item text-center py-4 text-muted">
                                        <i class="fas fa-bell-slash fa-2x mb-2"></i>
                                        <p class="mb-0">No hay notificaciones</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Usuario -->
                        <div class="dropdown ms-3">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ explode(' ', Auth::user()->nombre ?? 'Usuario')[0] }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user me-2"></i>Perfil
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Sidebar móvil -->
            <div class="collapse d-lg-none" id="mobileSidebar">
                <div class="bg-orange text-white p-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('registro_equipo.create') }}">
                                <i class="fas fa-plus-circle me-2"></i>Registros
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('inventario') }}">
                                <i class="fas fa-laptop me-2"></i>Inventario
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('gestion_proveedores') }}">
                                <i class="fas fa-truck me-2"></i>Proveedores
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('gestion_usuarios') }}">
                                <i class="fas fa-users me-2"></i>Usuarios
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('gestion_sucursales') }}">
                                <i class="fas fa-building me-2"></i>Sucursales
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('ajustes') }}">
                                <i class="fas fa-cog me-2"></i>Ajustes
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contenido de la página -->
            <div class="container-fluid py-4">
                @yield('contenido')
            </div>

        </main>
    </div>
</div>
@endauth

{{-- =============================================== --}}
{{-- CONTENIDO PARA USUARIOS NO AUTENTICADOS --}}
{{-- =============================================== --}}
@guest
    @yield('content')
@endguest

<!-- Popup QR global -->
<div id="popupQR" class="position-fixed top-0 start-0 w-100 h-100 d-none" 
     style="background: rgba(0,0,0,0.6); z-index: 1050;">
    <div class="d-flex justify-content-center align-items-center h-100">
        <div class="card shadow mb-4" style="width: 90%; max-width: 500px;">
            <div class="card-header bg-orange text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Escanear Código QR</h5>
                <button id="cerrarQR" class="btn btn-sm text-white" style="font-size: 1.5rem; line-height: 1;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="card-body text-center">
                <div id="qr-reader" style="width: 100%;"></div>
                <div id="qr-result" class="mt-3 text-muted text-center"></div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Scripts del sidebar y funcionalidades -->
<script>
    // Sidebar toggle con localStorage
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebarIcon = document.getElementById('sidebarIcon');

    // Restaurar estado desde localStorage
    const estadoGuardado = localStorage.getItem('sidebarEstado');
    if (estadoGuardado === 'collapsed') {
        sidebar?.classList.add('collapsed');
        main?.classList.add('expanded');
        sidebarIcon?.classList.remove('fa-angle-double-left');
        sidebarIcon?.classList.add('fa-angle-double-right');
    }

    // Alternar y guardar estado
    toggleBtn?.addEventListener('click', () => {
        const estaColapsado = sidebar.classList.toggle('collapsed');
        if (estaColapsado) {
            main.classList.add('expanded');
            sidebarIcon.classList.remove('fa-angle-double-left');
            sidebarIcon.classList.add('fa-angle-double-right');
            localStorage.setItem('sidebarEstado', 'collapsed');
        } else {
            main.classList.remove('expanded');
            sidebarIcon.classList.remove('fa-angle-double-right');
            sidebarIcon.classList.add('fa-angle-double-left');
            localStorage.setItem('sidebarEstado', 'expanded');
        }
    });

    // Cerrar popup QR
    document.getElementById('cerrarQR')?.addEventListener('click', () => {
        document.getElementById('popupQR')?.classList.add('d-none');
    });

    // Sistema de tema oscuro MEJORADO
    const body = document.body;

    // Cargar preferencia de tema al cargar la página
    (function loadThemeOnPageLoad() {
        const savedTheme = localStorage.getItem('themeMode') || 'light';
        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
        } else {
            body.classList.remove('dark-mode');
        }
    })();

    // ==================== SISTEMA DE NOTIFICACIONES ====================
    
    // Función para limpiar todas las notificaciones vía AJAX
    function limpiarTodasNotificaciones() {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¿Deseas limpiar todas las notificaciones? Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, limpiar todo',
            cancelButtonText: 'Cancelar',
            showLoaderOnConfirm: true,
            preConfirm: async () => {
                try {
                    const response = await fetch('{{ route("notificaciones.limpiar.todas") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ tipo: 'todas' })
                    });
                    
                    if (!response.ok) throw new Error('Error en la respuesta');
                    return await response.json();
                } catch (error) {
                    Swal.showValidationMessage(`Error: ${error.message}`);
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                if (result.value.success) {
                    // Actualizar UI sin recargar la página
                    actualizarNotificacionesUI();
                    
                    Swal.fire({
                        title: '¡Listo!',
                        text: result.value.message,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire(
                        'Error',
                        result.value.message || 'Error al limpiar notificaciones',
                        'error'
                    );
                }
            }
        });
    }

    // Función para marcar notificación individual como leída
    function marcarNotificacionLeida(identificador) {
        if (!identificador) return;
        
        fetch('{{ route("notificaciones.limpiar.todas") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                notificacion_id: identificador 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remover la notificación visualmente
                const notificacionElement = document.querySelector(`[data-notificacion-id="${identificador}"]`);
                if (notificacionElement) {
                    notificacionElement.style.opacity = '0.5';
                    setTimeout(() => {
                        notificacionElement.remove();
                        actualizarContadorNotificaciones();
                    }, 300);
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Función para actualizar la UI de notificaciones
    function actualizarNotificacionesUI() {
        // Actualizar badge de notificaciones
        const badge = document.querySelector('.navbar .fa-bell + .badge');
        if (badge) {
            badge.remove();
        }
        
        // Actualizar dropdown de notificaciones
        const dropdownContent = document.querySelector('.dropdown-menu .dropdown-header');
        if (dropdownContent) {
            // Buscar el contenedor padre
            const dropdownMenu = dropdownContent.closest('.dropdown-menu');
            if (dropdownMenu) {
                // Crear contenido vacío
                const emptyContent = `
                    <div class="dropdown-header d-flex justify-content-between align-items-center">
                        <strong>Notificaciones</strong>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-item text-center py-4 text-muted">
                        <i class="fas fa-bell-slash fa-2x mb-2"></i>
                        <p class="mb-0">No hay notificaciones</p>
                    </div>
                `;
                dropdownMenu.innerHTML = emptyContent;
            }
        }
    }

    // Función para actualizar contador
    function actualizarContadorNotificaciones() {
        const notificacionesRestantes = document.querySelectorAll('.dropdown-item[data-notificacion-id]');
        const badge = document.querySelector('.navbar .fa-bell + .badge');
        const headerBadge = document.querySelector('.dropdown-header .badge');
        
        if (notificacionesRestantes.length === 0) {
            // Si no quedan notificaciones, mostrar mensaje vacío
            const dropdownMenu = document.querySelector('.dropdown-menu');
            if (dropdownMenu) {
                dropdownMenu.innerHTML = `
                    <div class="dropdown-header d-flex justify-content-between align-items-center">
                        <strong>Notificaciones</strong>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-item text-center py-4 text-muted">
                        <i class="fas fa-bell-slash fa-2x mb-2"></i>
                        <p class="mb-0">No hay notificaciones</p>
                    </div>
                `;
            }
            
            if (badge) badge.remove();
            if (headerBadge) headerBadge.remove();
        } else {
            // Actualizar contador
            const count = notificacionesRestantes.length;
            
            // Actualizar badge del navbar
            if (badge) {
                badge.textContent = count;
            } else {
                // Crear badge si no existe
                const bellIcon = document.querySelector('.navbar .fa-bell');
                if (bellIcon) {
                    const newBadge = document.createElement('span');
                    newBadge.className = 'badge bg-danger';
                    newBadge.textContent = count;
                    bellIcon.parentNode.insertBefore(newBadge, bellIcon.nextSibling);
                }
            }
            
            // Actualizar badge del header
            if (headerBadge) {
                headerBadge.textContent = count;
            } else {
                const headerStrong = document.querySelector('.dropdown-header strong');
                if (headerStrong) {
                    const newHeaderBadge = document.createElement('span');
                    newHeaderBadge.className = 'badge bg-danger ms-1';
                    newHeaderBadge.textContent = count;
                    headerStrong.appendChild(newHeaderBadge);
                }
            }
        }
    }

    // Agregar event listener para las notificaciones individuales
    document.addEventListener('click', function(e) {
        // Si se hace clic en el botón de marcar como leída
        if (e.target.closest('.btn-marcar-leida')) {
            e.preventDefault();
            e.stopPropagation();
            const notificacionId = e.target.closest('.btn-marcar-leida').getAttribute('data-notificacion-id');
            if (notificacionId) {
                marcarNotificacionLeida(notificacionId);
            }
        }
        
        // Si se hace clic en el enlace de la notificación (excepto en el botón de cerrar)
        if (e.target.closest('.dropdown-item[data-notificacion-id]') && !e.target.closest('.btn-marcar-leida')) {
            const notificacionElement = e.target.closest('.dropdown-item[data-notificacion-id]');
            const link = notificacionElement.querySelector('a');
            if (link) {
                window.location.href = link.href;
            }
        }
    });
</script>

@stack('scripts')
</body>
</html>