@extends('layouts.base')

@section('titulo', 'Ajustes del Sistema')

@section('contenido')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-cog me-2"></i>Ajustes del Sistema
    </h1>
</div>

<div class="row">
    <!-- Tarjeta de Preferencias de Visualización -->
    <div class="col-lg-6 col-md-8 col-12 mb-4">
        <div class="card shadow">
            <div class="card-header bg-orange text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-palette me-2"></i>Preferencias de Visualización
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label fw-bold">
                        <i class="fas fa-moon me-2"></i>Modo de Tema
                    </label>
                    <div class="d-flex gap-3">
                        <!-- Botón Modo Claro -->
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="themeMode" id="lightMode"
                                   value="light" checked>
                            <label class="form-check-label" for="lightMode">
                                <i class="fas fa-sun me-1"></i>Modo Claro
                            </label>
                        </div>

                        <!-- Botón Modo Oscuro -->
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="themeMode" id="darkMode"
                                   value="dark">
                            <label class="form-check-label" for="darkMode">
                                <i class="fas fa-moon me-1"></i>Modo Oscuro
                            </label>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Tu preferencia se guardará automáticamente en tu navegador.
                    </small>
                </div>

                <!-- Vista previa del tema -->
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Vista previa:</strong> El cambio de tema se aplicará inmediatamente en toda la aplicación.
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de Información -->
    <div class="col-lg-6 col-md-4 col-12 mb-4">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Información del Sistema
                </h5>
            </div>
            <div class="card-body">
                <h6 class="fw-bold text-primary">Sistema de Inventario TI</h6>
                <p class="text-muted mb-3">
                    <i class="fas fa-building me-1"></i> Grupo Coyahue
                </p>

                <hr class="my-3">

                <div class="mb-2">
                    <small class="text-muted">
                        <i class="fas fa-code me-2"></i>Versión: 1.0.0
                    </small>
                </div>
                <div class="mb-2">
                    <small class="text-muted">
                        <i class="fas fa-user me-2"></i>Usuario: {{ Auth::user()->nombre ?? 'Invitado' }}
                    </small>
                </div>
                <div class="mb-2">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-2"></i>Rol: {{ Auth::user()->rol->nombre ?? 'N/A' }}
                    </small>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt me-2"></i>Sesión iniciada: {{ now()->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Gestión del modo oscuro - COMPATIBLE CON base.blade.php
    document.addEventListener('DOMContentLoaded', function() {
        const lightModeRadio = document.getElementById('lightMode');
        const darkModeRadio = document.getElementById('darkMode');
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        // Cargar preferencia guardada al cargar la página
        function loadThemePreference() {
            const savedTheme = localStorage.getItem('themeMode') || 'light';
            if (savedTheme === 'dark') {
                darkModeRadio.checked = true;
                document.body.classList.add('dark-mode');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            } else {
                lightModeRadio.checked = true;
                document.body.classList.remove('dark-mode');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                }
            }
        }

        // Guardar y aplicar preferencia de tema
        function setTheme(theme) {
            localStorage.setItem('themeMode', theme);
            if (theme === 'dark') {
                document.body.classList.add('dark-mode');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            } else {
                document.body.classList.remove('dark-mode');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                }
            }
        }

        // Event listeners para los radio buttons
        if (lightModeRadio) {
            lightModeRadio.addEventListener('change', function () {
                if (this.checked) {
                    setTheme('light');
                }
            });
        }

        if (darkModeRadio) {
            darkModeRadio.addEventListener('change', function () {
                if (this.checked) {
                    setTheme('dark');
                }
            });
        }

        // Sincronizar con el botón de tema del navbar (si existe)
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const isDarkMode = document.body.classList.contains('dark-mode');
                if (isDarkMode) {
                    setTheme('light');
                    if (lightModeRadio) lightModeRadio.checked = true;
                } else {
                    setTheme('dark');
                    if (darkModeRadio) darkModeRadio.checked = true;
                }
            });
        }

        // Inicializar tema al cargar la página
        loadThemePreference();
    });
</script>
@endpush