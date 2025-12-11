@extends('layouts.base')

@section('contenido')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center py-3">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-tachometer-alt me-2 text-orange"></i>Dashboard
            </h1>
            <p class="mb-0 text-muted">Resumen completo del sistema de inventario</p>
        </div>
        <div class="btn-toolbar">
            <div class="btn-group me-2">
                <button class="btn btn-sm btn-outline-secondary" onclick="location.reload()">
                    <i class="fas fa-sync-alt me-1"></i>Actualizar
                </button>
                <button class="btn btn-sm btn-outline-primary" onclick="exportDashboard()">
                    <i class="fas fa-download me-1"></i>Exportar
                </button>
            </div>
            <span class="text-muted small">
                <i class="fas fa-calendar me-1"></i>
                {{ now()->format('d/m/Y - H:i') }}
            </span>
        </div>
    </div>

    <!-- KPIs Principales -->
    <div class="row mb-4">
        <!-- Total Equipos -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Equipos
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalEquipos }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="text-success me-2">
                                    <i class="fas fa-check-circle me-1"></i>{{ $disponibles }} disp.
                                </span>
                                <span class="text-info me-2">
                                    <i class="fas fa-user-check me-1"></i>{{ $equiposAsignados }} asig.
                                </span>
                                <span class="text-warning">
                                    <i class="fas fa-tools me-1"></i>{{ $enMantencion }} mant.
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-laptop fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Insumos -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Total Insumos
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalInsumos }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="text-success me-2">
                                    <i class="fas fa-check me-1"></i>{{ $insumosDisponibles }} disp.
                                </span>
                                <span class="text-info">
                                    <i class="fas fa-user-check me-1"></i>{{ $insumosAsignados }} asig.
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Valor Total Inventario -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Valor del Inventario
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                ${{ number_format($valorTotal, 0, ',', '.') }}
                            </div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="text-primary me-2">
                                    <i class="fas fa-laptop me-1"></i>${{ number_format($valorEquipos, 0, ',', '.') }}
                                </span>
                                <span class="text-success">
                                    <i class="fas fa-box me-1"></i>${{ number_format($valorInsumos, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actividad del Mes -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Actividad {{ now()->format('F') }}
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $equiposEsteMes + $insumosEsteMes }}</div>
                            <div class="mt-2 mb-0 text-muted text-xs">
                                <span class="text-primary me-2">
                                    <i class="fas fa-laptop me-1"></i>{{ $equiposEsteMes }} equipos
                                </span>
                                <span class="text-success">
                                    <i class="fas fa-box me-1"></i>{{ $insumosEsteMes }} insumos
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos y Distribuciones -->
    <div class="row mb-4">
        <!-- Gráfico de Equipos por Tipo -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #ff6b35; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-chart-bar me-2"></i>Distribución de Equipos por Tipo
                    </h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v text-white"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow">
                            <a class="dropdown-item" href="{{ route('inventario') }}?categoria=Equipo">
                                <i class="fas fa-list me-2"></i>Ver todos los equipos
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-bar" style="height: 320px;">
                        <canvas id="equiposPorTipoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribución por Estado -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3" style="background: #2c3e50; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-chart-pie me-2"></i>Equipos por Estado
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2" style="height: 250px;">
                        <canvas id="equiposPorEstadoChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        @foreach($distribucionEstados as $estado)
                            @if($estado->equipos_count > 0)
                            <span class="me-3">
                                <i class="fas fa-circle text-{{ getEstadoColor($estado->nombre) }}"></i>
                                {{ $estado->nombre }}
                            </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribución por Sucursal -->
    <div class="row mb-4">
        <!-- Equipos por Sucursal -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3" style="background: #3498db; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-building me-2"></i>Equipos por Sucursal
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Sucursal</th>
                                    <th class="text-center">Equipos</th>
                                    <th class="text-center">Porcentaje</th>
                                    <th class="text-center">Distribución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($equiposPorSucursal as $sucursal)
                                    @if($sucursal->equipos_count > 0)
                                    <tr>
                                        <td>
                                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                            {{ $sucursal->nombre }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ $sucursal->equipos_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $porcentaje = $totalEquipos > 0 ? ($sucursal->equipos_count / $totalEquipos) * 100 : 0;
                                            @endphp
                                            <span class="fw-bold">{{ number_format($porcentaje, 1) }}%</span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-primary" 
                                                     role="progressbar" 
                                                     style="width: {{ $porcentaje }}%"
                                                     aria-valuenow="{{ $porcentaje }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Insumos por Sucursal -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3" style="background: #27ae60; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-warehouse me-2"></i>Insumos por Sucursal
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Sucursal</th>
                                    <th class="text-center">Insumos</th>
                                    <th class="text-center">Porcentaje</th>
                                    <th class="text-center">Distribución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($insumosPorSucursal as $sucursal)
                                    @if($sucursal->insumos_count > 0)
                                    <tr>
                                        <td>
                                            <i class="fas fa-map-marker-alt me-2 text-success"></i>
                                            {{ $sucursal->nombre }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ $sucursal->insumos_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $porcentaje = $totalInsumos > 0 ? ($sucursal->insumos_count / $totalInsumos) * 100 : 0;
                                            @endphp
                                            <span class="fw-bold">{{ number_format($porcentaje, 1) }}%</span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-success" 
                                                     role="progressbar" 
                                                     style="width: {{ $porcentaje }}%"
                                                     aria-valuenow="{{ $porcentaje }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actividad Reciente -->
    <div class="row mb-4">
        <!-- Equipos Recientes -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: #f39c12; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-laptop-medical me-2"></i>Equipos Recientemente Agregados
                    </h6>
                    <span class="badge bg-light text-dark">{{ count($equiposRecientes) }} nuevos</span>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse ($equiposRecientes as $equipo)
                        <a href="{{ route('inventario.equipo', $equipo->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $equipo->marca }} {{ $equipo->modelo }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-tag me-1"></i>{{ $equipo->tipoEquipo->nombre ?? 'Sin tipo' }} |
                                        <i class="fas fa-circle me-1 text-{{ getEstadoColor($equipo->estadoEquipo->nombre ?? '') }}"></i>{{ $equipo->estadoEquipo->nombre ?? 'Sin estado' }}
                                        @if($equipo->sucursal)
                                            | <i class="fas fa-building me-1"></i>{{ $equipo->sucursal->nombre }}
                                        @endif
                                    </small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($equipo->fecha_registro)->format('d/m/Y') }}
                                    </small>
                                    <span class="badge bg-primary">${{ number_format($equipo->precio, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="list-group-item text-center text-muted py-4">
                            <i class="fas fa-laptop fa-2x mb-3"></i>
                            <p class="mb-0">No hay equipos recientes</p>
                        </div>
                        @endforelse
                    </div>
                    @if(count($equiposRecientes) > 0)
                    <div class="text-center mt-3">
                        <a href="{{ route('inventario') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-list me-1"></i>Ver todos los equipos
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Insumos Recientes -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: #16a085; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-box-open me-2"></i>Insumos Recientemente Agregados
                    </h6>
                    <span class="badge bg-light text-dark">{{ count($insumosRecientes) }} nuevos</span>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse ($insumosRecientes as $insumo)
                        <a href="{{ route('inventario.insumo', $insumo->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $insumo->nombre }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-cube me-1"></i>{{ $insumo->cantidad }} unidades |
                                        <i class="fas fa-circle me-1 text-{{ getEstadoColor($insumo->estadoEquipo->nombre ?? '') }}"></i>
                                        @if($insumo->sucursal)
                                            | <i class="fas fa-building me-1"></i>{{ $insumo->sucursal->nombre }}
                                        @endif
                                    </small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($insumo->fecha_registro)->format('d/m/Y') }}
                                    </small>
                                    <span class="badge bg-success">${{ number_format($insumo->precio, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="list-group-item text-center text-muted py-4">
                            <i class="fas fa-box fa-2x mb-3"></i>
                            <p class="mb-0">No hay insumos recientes</p>
                        </div>
                        @endforelse
                    </div>
                    @if(count($insumosRecientes) > 0)
                    <div class="text-center mt-3">
                        <a href="{{ route('inventario') }}?categoria=Insumo" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-list me-1"></i>Ver todos los insumos
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3" style="background: #ff6b35; color: white;">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-bolt me-2"></i>Accesos Rápidos
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('registro_equipo.create') }}" class="btn btn-primary btn-lg w-100 py-3">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i><br>
                                <strong>Agregar Equipo</strong><br>
                                <small class="d-block mt-1">Registrar nuevo equipo</small>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <button type="button" class="btn btn-warning btn-lg w-100 py-3" data-bs-toggle="modal" data-bs-target="#qrScannerModal">
                                <i class="fas fa-qrcode fa-2x mb-2"></i><br>
                                <strong>Escanear QR</strong><br>
                                <small class="d-block mt-1">Buscar por código QR</small>
                            </button>
                        </div>
                        <div class="col-md-4 mb-3">
                            <button type="button" class="btn btn-success btn-lg w-100 py-3" data-bs-toggle="modal" data-bs-target="#modalReportes">
                                <i class="fas fa-file-export fa-2x mb-2"></i><br>
                                <strong>Generar Reporte</strong><br>
                                <small class="d-block mt-1">Exportar datos del sistema</small>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection

@push('styles')
<style>
    .card {
        border-radius: 10px;
        border: none;
    }
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }
    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
    .list-group-item {
        border-left: none;
        border-right: none;
        transition: all 0.3s;
    }
    .list-group-item:first-child {
        border-top: none;
    }
    .list-group-item:last-child {
        border-bottom: none;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    .btn-lg {
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-lg:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .badge {
        font-size: 0.75em;
        padding: 4px 8px;
    }
    .progress {
        border-radius: 3px;
    }
    .table th {
        border-top: none;
        font-weight: 600;
        color: #6c757d;
        font-size: 0.85rem;
    }
    .table td {
        vertical-align: middle;
    }
    #qr-reader video {
        border-radius: 8px;
        width: 100%;
        height: auto;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
// Variables globales
let html5QrcodeScanner = null;

// Helper para obtener colores según estado
function getEstadoColor(estado) {
    const colores = {
        'Disponible': 'success',
        'Asignado': 'primary',
        'Mantención': 'warning',
        'Baja': 'danger',
        'En tránsito': 'info',
        'default': 'secondary'
    };
    return colores[estado] || colores['default'];
}

// Inicializar gráficos y configurar eventos
document.addEventListener("DOMContentLoaded", function () {
    // Datos para el gráfico de equipos por tipo
    const tiposData = @json($distribucionTipos);
    const labelsTipos = tiposData.map(item => item.nombre);
    const dataTipos = tiposData.map(item => item.equipos_count);

    // Colores para el gráfico de barras
    const backgroundColors = [
        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
        '#6f42c1', '#fd7e14', '#20c997', '#5a5c69', '#858796'
    ];

    // Gráfico de barras - Equipos por tipo
    const ctxBarras = document.getElementById('equiposPorTipoChart');
    if (ctxBarras) {
        new Chart(ctxBarras.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labelsTipos,
                datasets: [{
                    label: 'Cantidad de Equipos',
                    data: dataTipos,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(color => color.replace('0.8', '1')),
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)',
                        },
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                if (Number.isInteger(value)) {
                                    return value;
                                }
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45
                        }
                    }
                }
            }
        });
    }

    // Gráfico de donut - Equipos por estado
    const estadosData = @json($distribucionEstados);
    const labelsEstados = estadosData.filter(e => e.equipos_count > 0).map(item => item.nombre);
    const dataEstados = estadosData.filter(e => e.equipos_count > 0).map(item => item.equipos_count);
    
    const estadoColors = labelsEstados.map(estado => {
        const colorMap = {
            'Disponible': '#1cc88a',
            'Asignado': '#4e73df',
            'Mantención': '#f6c23e',
            'Baja': '#e74a3b',
            'En tránsito': '#36b9cc'
        };
        return colorMap[estado] || '#858796';
    });

    const ctxDonut = document.getElementById('equiposPorEstadoChart');
    if (ctxDonut) {
        new Chart(ctxDonut.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labelsEstados,
                datasets: [{
                    data: dataEstados,
                    backgroundColor: estadoColors,
                    borderColor: '#fff',
                    borderWidth: 2,
                    hoverBorderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // Configurar eventos del modal de QR
    const qrModal = document.getElementById('qrScannerModal');
    if (qrModal) {
        qrModal.addEventListener('shown.bs.modal', function () {
            iniciarScannerQR();
        });

        qrModal.addEventListener('hidden.bs.modal', function () {
            detenerScannerQR();
        });
    }

    // Configurar eventos del botón de reportes
    const btnGenerarReporte = document.getElementById('btnGenerarReporte');
    const reporteTipoSelect = document.getElementById('reporteTipo');
    const reporteFormatoSelect = document.getElementById('reporteFormato');

    if (btnGenerarReporte) {
        btnGenerarReporte.addEventListener('click', function(e) {
            e.preventDefault();
            const tipo = reporteTipoSelect.value;
            const formato = reporteFormatoSelect.value;

            if (tipo) {
                const url = `{{ route('dashboard.exportar') }}?tipo=${tipo}&formato=${formato}`;
                
                // Cerrar modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalReportes'));
                if (modal) modal.hide();

                // Abrir en nueva pestaña
                window.open(url, '_blank');
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tipo requerido',
                    text: 'Por favor, selecciona un tipo de reporte.',
                    confirmButtonColor: '#ff6b35'
                });
            }
        });
    }
});

// ==========================================================
// FUNCIONES DEL ESCÁNER QR
// ==========================================================
function iniciarScannerQR() {
    console.log("Iniciando scanner QR...");
    
    // Limpiar scanner previo si existe
    if (html5QrcodeScanner) {
        detenerScannerQR();
    }
    
    const qrReader = document.getElementById('qr-reader');
    const qrResult = document.getElementById('qr-result');
    
    if (!qrReader) return;
    
    // Limpiar resultados anteriores
    qrResult.innerHTML = '<div class="alert alert-info">Apunte la cámara hacia un código QR...</div>';
    
    try {
        html5QrcodeScanner = new Html5Qrcode("qr-reader");
        
        html5QrcodeScanner.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            (decodedText, decodedResult) => {
                console.log("Código QR detectado:", decodedText);
                
                qrResult.innerHTML = `
                    <div class="alert alert-success animate__animated animate__fadeIn">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>¡Código detectado!</strong><br>
                        <small>${decodedText}</small>
                    </div>
                `;
                
                // Buscar después de 1 segundo
                setTimeout(() => {
                    buscarPorQR(decodedText);
                }, 1000);
            },
            (errorMessage) => {
                // Solo mostrar errores importantes
                if (!errorMessage.includes("No MultiFormat Readers")) {
                    console.log("Info de escaneo:", errorMessage);
                }
            }
        ).catch((err) => {
            console.error("Error al iniciar cámara:", err);
            qrResult.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al acceder a la cámara: ${err.message || err}
                    <br><small>Asegúrate de permitir el acceso a la cámara</small>
                </div>
            `;
        });
        
    } catch (err) {
        console.error("Error creando scanner:", err);
        qrResult.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error: ${err.message || err}
            </div>
        `;
    }
}

function detenerScannerQR() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.stop().then(() => {
            console.log("Escáner QR detenido");
            html5QrcodeScanner = null;
        }).catch((err) => {
            console.error("Error deteniendo escáner:", err);
        });
    }
}

function buscarPorQR(codigoQR) {
    console.log("Buscando por QR:", codigoQR);
    
    // Extraer ID del equipo si es una URL completa
    let equipoId = codigoQR;
    if (codigoQR.includes('/inventario/equipo/')) {
        equipoId = codigoQR.split('/inventario/equipo/')[1];
    } else if (codigoQR.includes('equipo/')) {
        equipoId = codigoQR.split('equipo/')[1];
    }
    
    // Limpiar cualquier parámetro extra
    equipoId = equipoId.split('?')[0];
    
    const qrResult = document.getElementById('qr-result');
    
    // Mostrar mensaje de búsqueda
    qrResult.innerHTML = `
        <div class="alert alert-info">
            <i class="fas fa-search me-2"></i>
            Buscando equipo ID: <strong>${equipoId}</strong>...
        </div>
    `;
    
    // Cerrar modal después de 0.5 segundos
    setTimeout(() => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('qrScannerModal'));
        if (modal) modal.hide();
        
        // Redirigir a la página del equipo
        setTimeout(() => {
            window.location.href = `/inventario/equipo/${equipoId}`;
        }, 300);
    }, 500);
}

// Función para exportar dashboard
function exportDashboard() {
    Swal.fire({
        title: 'Exportar Dashboard',
        html: `
            <div class="text-start">
                <p>¿Qué deseas exportar?</p>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="exportType" id="exportPDF" value="pdf" checked>
                    <label class="form-check-label" for="exportPDF">
                        📊 Reporte PDF del dashboard
                    </label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="exportType" id="exportExcel" value="excel">
                    <label class="form-check-label" for="exportExcel">
                        📈 Datos en Excel (CSV)
                    </label>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Exportar',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        preConfirm: () => {
            const type = document.querySelector('input[name="exportType"]:checked').value;
            return { type };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const url = `{{ route('dashboard.exportar') }}?tipo=general&formato=${result.value.type}`;
            window.open(url, '_blank');
        }
    });
}
</script>
@endpush
<!-- Modal QR Scanner -->
<div class="modal fade" id="qrScannerModal" tabindex="-1" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="qrScannerModalLabel">
                    <i class="fas fa-qrcode me-2"></i>Escáner QR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="qr-reader" style="width: 100%; border-radius: 8px; overflow: hidden;"></div>
                <div id="qr-result" class="mt-3 text-muted">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Apunte la cámara hacia un código QR para escanear automáticamente
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="detenerScannerQR()">
                    <i class="fas fa-times me-1"></i>Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Reportes -->
<div class="modal fade" id="modalReportes" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-orange text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-export me-2"></i>Generar Reporte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="reporteTipo" class="form-label">Tipo de Reporte</label>
                    <select class="form-select" id="reporteTipo">
                        <option value="">Seleccionar tipo</option>
                        <option value="general">📊 Inventario General</option>
                        <option value="equipos">💻 Solo Equipos</option>
                        <option value="insumos">📦 Solo Insumos</option>
                        <option value="asignaciones">👥 Asignaciones</option>
                        <option value="valor">💰 Valor del Inventario</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="reporteFormato" class="form-label">Formato</label>
                    <select class="form-select" id="reporteFormato">
                        <option value="pdf">PDF (Recomendado)</option>
                        <option value="excel">Excel (CSV)</option>
                    </select>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    El reporte incluirá todos los datos mostrados en el dashboard.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnGenerarReporte">
                    <i class="fas fa-download me-2"></i>Generar
                </button>
            </div>
        </div>
    </div>
</div>