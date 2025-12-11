@extends('layouts.base')

@section('contenido')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Inventario y Asignaciones</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('registro_equipo.create') }}" class="btn btn-sm btn-primary me-2">
            <i class="fas fa-plus me-1"></i>Agregar nuevo
        </a>
        <button class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#modalReportes">
            <i class="fas fa-file-export me-1"></i>Generar Reporte
        </button>
        <button class="btn btn-sm btn-outline-dark" type="button" data-bs-toggle="modal" data-bs-target="#qrScannerModal">
            <i class="fas fa-qrcode me-1"></i>Escanear QR
        </button>
    </div>
</div>

<!-- Barra de filtros -->
<div class="card shadow mb-4">
    <div class="card-header text-white bg-orange d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="fas fa-filter me-2"></i>Filtros de Inventario
        </h6>
        <a href="{{ route('inventario') }}" class="btn btn-sm btn-outline-light">
            <i class="fas fa-times me-1"></i>Limpiar filtros
        </a>
    </div>

    <div id="filtrosInventario">
        <div class="card-body">
            <form method="GET" action="{{ route('inventario') }}" id="formFiltros">
                <div class="row g-3 align-items-end">
                    <!-- Buscar -->
                    <div class="col-md-2">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="buscar" id="buscarInventario"
                               class="form-control form-control-sm"
                               placeholder="Buscar..."
                               value="{{ request('buscar') }}"
                               onkeypress="if(event.keyCode == 13) { this.form.submit(); }">
                    </div>

                    <!-- Categoría -->
                    <div class="col-md-2">
                        <label class="form-label">Categoría</label>
                        <select name="categoria" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="" {{ request('categoria') == '' ? 'selected' : '' }}>Todos</option>
                            <option value="Equipo" {{ request('categoria') == 'Equipo' ? 'selected' : '' }}>Equipo</option>
                            <option value="Insumo" {{ request('categoria') == 'Insumo' ? 'selected' : '' }}>Insumo</option>
                        </select>
                    </div>

                    <!-- Tipo -->
                    <div class="col-md-2">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @if(request('categoria') == 'Insumo')
                                @foreach($nombresInsumos as $nombre)
                                    <option value="{{ $nombre }}" {{ request('tipo') == $nombre ? 'selected' : '' }}>
                                        {{ $nombre }}
                                    </option>
                                @endforeach
                            @else
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo }}" {{ request('tipo') == $tipo ? 'selected' : '' }}>
                                        {{ $tipo }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Estado -->
                    <div class="col-md-2">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @foreach($estados as $estado)
                                <option value="{{ $estado->nombre }}" {{ request('estado') == $estado->nombre ? 'selected' : '' }}>
                                    {{ $estado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Usuario asignado -->
                    <div class="col-md-2">
                        <label class="form-label">Usuario asignado</label>
                        <select name="usuario" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <option value="Sin asignar" {{ request('usuario') == 'Sin asignar' ? 'selected' : '' }}>Sin asignar</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->nombre }}" {{ request('usuario') == $usuario->nombre ? 'selected' : '' }}>
                                    {{ $usuario->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Proveedor -->
                    <div class="col-md-2">
                        <label class="form-label">Proveedor</label>
                        <select name="proveedor" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->nombre }}" {{ request('proveedor') == $prov->nombre ? 'selected' : '' }}>
                                    {{ $prov->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sucursal -->
                    <div class="col-md-2">
                        <label class="form-label">Sucursal</label>
                        <select name="sucursal" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todas</option>
                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->nombre }}" {{ request('sucursal') == $sucursal->nombre ? 'selected' : '' }}>
                                    {{ $sucursal->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Precio mínimo -->
                    <div class="col-md-2">
                        <label class="form-label">Precio mínimo</label>
                        <input type="number" name="precio_min" class="form-control form-control-sm"
                               value="{{ request('precio_min') }}"
                               onchange="this.form.submit()"
                               onkeypress="if(event.keyCode == 13) { this.form.submit(); }">
                    </div>

                    <!-- Precio máximo -->
                    <div class="col-md-2">
                        <label class="form-label">Precio máximo</label>
                        <input type="number" name="precio_max" class="form-control form-control-sm"
                               value="{{ request('precio_max') }}"
                               onchange="this.form.submit()"
                               onkeypress="if(event.keyCode == 13) { this.form.submit(); }">
                    </div>

                    <!-- Filtrar por -->
                    <div class="col-md-2">
                        <label class="form-label">Filtrar por</label>
                        <select name="fecha_tipo" class="form-select form-select-sm" id="fechaTipo" onchange="cambiarTipoFecha(); this.form.submit();">
                            <option value="registro" {{ request('fecha_tipo') == 'registro' ? 'selected' : '' }}>Fecha de Registro</option>
                            <option value="compra" {{ request('fecha_tipo') == 'compra' ? 'selected' : '' }}>Fecha de Compra</option>
                            <option value="garantia" {{ request('fecha_tipo') == 'garantia' ? 'selected' : '' }}>Garantía</option>
                        </select>
                    </div>

                    <!-- Desde -->
                    <div class="col-md-2" id="fechaDesdeContainer">
                        <label class="form-label">Desde</label>
                        <input type="date" name="fecha_desde" class="form-control form-control-sm"
                               value="{{ request('fecha_desde') }}" onchange="this.form.submit()">
                    </div>

                    <!-- Hasta -->
                    <div class="col-md-2" id="fechaHastaContainer">
                        <label class="form-label">Hasta</label>
                        <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                               value="{{ request('fecha_hasta') }}" onchange="this.form.submit()">
                    </div>

                    <!-- Garantía mínima -->
                    <div class="col-md-2 d-none" id="garantiaMinContainer">
                        <label class="form-label">Mín. meses garantía</label>
                        <input type="number" name="garantia_min" class="form-control form-control-sm"
                               value="{{ request('garantia_min') }}" 
                               placeholder="0"
                               onchange="this.form.submit()"
                               onkeypress="if(event.keyCode == 13) { this.form.submit(); }">
                    </div>

                    <!-- Garantía máxima -->
                    <div class="col-md-2 d-none" id="garantiaMaxContainer">
                        <label class="form-label">Máx. meses garantía</label>
                        <input type="number" name="garantia_max" class="form-control form-control-sm"
                               value="{{ request('garantia_max') }}" 
                               placeholder="12"
                               onchange="this.form.submit()"
                               onkeypress="if(event.keyCode == 13) { this.form.submit(); }">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tabla de Inventario con asignaciones -->
<form method="POST" action="{{ route('inventario.asignaciones') }}" id="formAsignaciones">
    @csrf
    <div class="card shadow">
        <div class="card-header text-white bg-orange d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Inventario</h5>
            <div class="d-flex align-items-center">
                <select id="tipoAsignacion" name="tipo_asignacion" class="form-select me-2 w-auto">
                    <option value="usuario">Asignar a Usuario</option>
                    <option value="sucursal">Asignar a Sucursal</option>
                    <option value="ninguno">Quitar asignación</option>
                </select>
                <select id="selectorAsignacion" name="destino_id" class="form-select w-auto me-2"></select>
                
                <!-- Campo de cantidad para insumos -->
                <div id="cantidadContainer" class="d-none me-2" style="width: 120px;">
                    <input type="number" name="cantidad" id="cantidadAsignacion" 
                           class="form-control form-control-sm" 
                           placeholder="Cantidad" 
                           min="1">
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check me-2"></i>Aplicar a seleccionados
                </button>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle inventario-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>Categoría</th>
                        <th>Tipo / Nombre</th>

                        @if(request('categoria') == 'Equipo' || request('categoria') == '')
                            <th>Marca</th>
                            <th>Modelo</th>
                        @endif

                        @if(request('categoria') == 'Insumo' || request('categoria') == '')
                            <th>Cantidad</th>
                        @endif

                        <th>Precio</th>
                        <th>Sucursal</th>
                        <th>Estado</th>
                        <th>Usuario asignado</th>
                        <th>Proveedor</th>
                        <th>
                            @if(request('fecha_tipo') == 'compra')
                                Fecha de Compra
                            @elseif(request('fecha_tipo') == 'garantia')
                                Garantía
                            @else
                                Fecha de Registro
                            @endif
                        </th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Equipos --}}
                    @if(request('categoria') == 'Equipo' || request('categoria') == '')
                        @foreach($equipos as $equipo)
                            @if(request('estado') == 'Baja' || ($equipo->estadoEquipo->nombre != 'Baja'))
                                <tr onclick="window.location='{{ route('inventario.equipo', $equipo->id) }}'" style="cursor:pointer;">
                                    <td>
                                        <input type="checkbox" name="items[]" value="{{ $equipo->id }}" 
                                               class="item-checkbox"
                                               data-tipo="equipo"
                                               onclick="event.stopPropagation();">
                                    </td>
                                    <td><span class="badge bg-primary">Equipo</span></td>
                                    <td>{{ $equipo->tipoEquipo->nombre ?? '-' }}</td>

                                    @if(request('categoria') == 'Equipo' || request('categoria') == '')
                                        <td>{{ $equipo->marca }}</td>
                                        <td>{{ $equipo->modelo }}</td>
                                    @endif

                                    @if(request('categoria') == 'Insumo' || request('categoria') == '')
                                        <td>-</td>
                                    @endif

                                    <td>{{ number_format($equipo->precio, 0, ',', '.') }} CLP</td>
                                    <td>{{ $equipo->sucursal->nombre ?? '-' }}</td>
                                    <td>
                                        @php
                                            $estadoNombre = $equipo->estadoEquipo->nombre ?? 'Sin estado';
                                            $coloresEstadosEquipo = [
                                                'Disponible' => 'bg-success',
                                                'Asignado'   => 'bg-primary',
                                                'Mantención' => 'bg-warning',
                                                'Baja'       => 'bg-danger',
                                                'En tránsito'=> 'bg-secondary',
                                            ];
                                            $color = $coloresEstadosEquipo[$estadoNombre] ?? 'bg-info';
                                        @endphp
                                        <span class="badge {{ $color }}">{{ $estadoNombre }}</span>
                                    </td>
                                    <td>{{ $equipo->usuarioAsignado?->usuario?->nombre ?? '-' }}</td>
                                    <td>{{ $equipo->proveedor->nombre ?? 'N/A' }}</td>
                                    <td>
                                        @if(request('fecha_tipo') == 'compra')
                                            {{ $equipo->fecha_compra ? \Carbon\Carbon::parse($equipo->fecha_compra)->format('d-m-Y') : '-' }}
                                        @elseif(request('fecha_tipo') == 'garantia')
                                            @php
                                                $garantia = $equipo->documentos->where('tipo', 'garantia')->sortByDesc('tiempo_garantia_meses')->first();
                                            @endphp
                                            @if($garantia && $equipo->fecha_compra)
                                                @php
                                                    $fechaCompra = \Carbon\Carbon::parse($equipo->fecha_compra);
                                                    $duracionMeses = $garantia->tiempo_garantia_meses;
                                                    $textoGarantia = formatearDuracionGarantia($fechaCompra, $duracionMeses);
                                                    
                                                    // Determinar color basado en días restantes
                                                    $vence = $fechaCompra->copy()->addMonths($duracionMeses);
                                                    $diasRestantes = now()->diffInDays($vence, false);
                                                    
                                                    if ($diasRestantes < 0) {
                                                        $badgeColor = 'bg-secondary';
                                                    } elseif ($diasRestantes == 0) {
                                                        $badgeColor = 'bg-danger';
                                                    } elseif ($diasRestantes <= 7) {
                                                        $badgeColor = 'bg-warning';
                                                    } elseif ($diasRestantes <= 30) {
                                                        $badgeColor = 'bg-info';
                                                    } else {
                                                        $badgeColor = 'bg-success';
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeColor }}" 
                                                      title="{{ $duracionMeses }} meses de garantía"
                                                      data-bs-toggle="tooltip">
                                                    {{ $textoGarantia }}
                                                </span>
                                            @else
                                                <span class="badge bg-light text-dark">Sin garantía</span>
                                            @endif
                                        @else
                                            {{ \Carbon\Carbon::parse($equipo->fecha_registro)->format('d-m-Y') }}
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    @endif

                    {{-- Insumos --}}
                    @if(request('categoria') == 'Insumo' || request('categoria') == '')
                        @foreach($insumos as $insumo)
                            @if(request('estado') == 'Baja' || ($insumo->estadoEquipo->nombre != 'Baja'))
                                <tr onclick="window.location='{{ route('inventario.insumo', $insumo->id) }}'" style="cursor:pointer;">
                                    <td>
                                        <input type="checkbox" name="items[]" value="{{ $insumo->id }}"
                                               class="item-checkbox"
                                               data-tipo="insumo"
                                               data-cantidad="{{ $insumo->cantidad }}"
                                               onclick="event.stopPropagation();">
                                    </td>
                                    <td><span class="badge bg-success">Insumo</span></td>
                                    <td>{{ $insumo->nombre }}</td>

                                    @if(request('categoria') == 'Equipo' || request('categoria') == '')
                                        <td>-</td>
                                        <td>-</td>
                                    @endif

                                    @if(request('categoria') == 'Insumo' || request('categoria') == '')
                                        <td>{{ $insumo->cantidad }}</td>
                                    @endif

                                    <td>{{ number_format($insumo->precio, 0, ',', '.') }} CLP</td>
                                    <td>{{ $insumo->sucursal->nombre ?? '-' }}</td>
                                    <td>
                                        @php
                                            $estadoNombre = $insumo->estadoEquipo->nombre ?? 'Sin estado';
                                            $coloresEstadosInsumo = [
                                                'Disponible' => 'bg-success',
                                                'Asignado'   => 'bg-primary',
                                                'Mantención' => 'bg-warning',
                                                'Baja'       => 'bg-danger',
                                                'En tránsito'=> 'bg-secondary',
                                            ];
                                            $color = $coloresEstadosInsumo[$estadoNombre] ?? 'bg-info';
                                        @endphp
                                        <span class="badge {{ $color }}">{{ $estadoNombre }}</span>
                                    </td>
                                    <td>{{ $insumo->usuarioAsignado?->usuario?->nombre ?? '-' }}</td>
                                    <td>{{ $insumo->proveedor->nombre ?? 'N/A' }}</td>
                                    <td>
                                        @if(request('fecha_tipo') == 'compra')
                                            {{ $insumo->fecha_compra ? \Carbon\Carbon::parse($insumo->fecha_compra)->format('d-m-Y') : '-' }}
                                        @elseif(request('fecha_tipo') == 'garantia')
                                            @php
                                                $garantia = $insumo->documentos->where('tipo', 'garantia')->sortByDesc('tiempo_garantia_meses')->first();
                                            @endphp
                                            @if($garantia && $insumo->fecha_compra)
                                                @php
                                                    $fechaCompra = \Carbon\Carbon::parse($insumo->fecha_compra);
                                                    $duracionMeses = $garantia->tiempo_garantia_meses;
                                                    $textoGarantia = formatearDuracionGarantia($fechaCompra, $duracionMeses);
                                                    
                                                    // Determinar color basado en días restantes
                                                    $vence = $fechaCompra->copy()->addMonths($duracionMeses);
                                                    $diasRestantes = now()->diffInDays($vence, false);
                                                    
                                                    if ($diasRestantes < 0) {
                                                        $badgeColor = 'bg-secondary';
                                                    } elseif ($diasRestantes == 0) {
                                                        $badgeColor = 'bg-danger';
                                                    } elseif ($diasRestantes <= 7) {
                                                        $badgeColor = 'bg-warning';
                                                    } elseif ($diasRestantes <= 30) {
                                                        $badgeColor = 'bg-info';
                                                    } else {
                                                        $badgeColor = 'bg-success';
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeColor }}" 
                                                      title="{{ $duracionMeses }} meses de garantía"
                                                      data-bs-toggle="tooltip">
                                                    {{ $textoGarantia }}
                                                </span>
                                            @else
                                                <span class="badge bg-light text-dark">Sin garantía</span>
                                            @endif
                                        @else
                                            {{ \Carbon\Carbon::parse($insumo->fecha_registro)->format('d-m-Y') }}
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
            
            @if(count($equipos) == 0 && count($insumos) == 0)
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No se encontraron resultados</h5>
                    <p class="text-muted">Intenta con otros filtros de búsqueda</p>
                    <a href="{{ route('inventario') }}" class="btn btn-outline-primary">
                        <i class="fas fa-times me-1"></i>Limpiar filtros
                    </a>
                </div>
            @endif
        </div>
    </div>
</form>

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
// ==================== VARIABLES GLOBALES ====================
let html5QrcodeScanner = null;
let usuarios = @json($usuarios->map(function($user) { return ['id' => $user->id, 'nombre' => $user->nombre]; }));
let sucursales = @json($sucursales->map(function($suc) { return ['id' => $suc->id, 'nombre' => $suc->nombre]; }));

// ==================== FUNCIONES DE QR ====================
function abrirScannerQR() {
    console.log("Abriendo escáner QR...");
    
    // Limpiar el scanner previo si existe
    if (html5QrcodeScanner) {
        detenerScanner();
    }
    
    const modal = new bootstrap.Modal(document.getElementById('qrScannerModal'));
    modal.show();
    
    // Configurar evento para cuando el modal se muestre
    const qrModal = document.getElementById('qrScannerModal');
    const showHandler = function() {
        console.log("Modal mostrado, iniciando scanner...");
        
        if (!html5QrcodeScanner) {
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
                        document.getElementById('qr-reader-results').innerHTML = 
                            `<div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>Código detectado: <strong>${decodedText}</strong>
                            </div>`;
                        
                        setTimeout(() => {
                            detenerScanner();
                            buscarPorQR(decodedText);
                        }, 1000);
                    },
                    (errorMessage) => {
                        console.log("Error de escaneo:", errorMessage);
                    }
                ).catch((err) => {
                    console.error("Error al iniciar cámara:", err);
                    document.getElementById('qr-reader-error').innerHTML = 
                        `<i class="fas fa-exclamation-triangle me-2"></i>Error al iniciar cámara: ${err.message || err}`;
                });
            } catch (err) {
                console.error("Error creando scanner:", err);
            }
        }
        
        // Remover el event listener para que no se ejecute múltiples veces
        qrModal.removeEventListener('shown.bs.modal', showHandler);
    };
    
    qrModal.addEventListener('shown.bs.modal', showHandler);
}

function detenerScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.stop().then(() => {
            console.log("Escáner detenido");
            html5QrcodeScanner = null;
            document.getElementById('qr-reader-results').innerHTML = 
                '<div class="alert alert-info mb-0">' +
                '<i class="fas fa-info-circle me-2"></i>' +
                'Escanea un código QR para buscar automáticamente en el inventario' +
                '</div>';
            document.getElementById('qr-reader-error').textContent = '';
            
            // Forzar cierre del modal usando Bootstrap
            const modal = bootstrap.Modal.getInstance(document.getElementById('qrScannerModal'));
            if (modal) {
                modal.hide();
            }
            
            // Remover manualmente el backdrop si se queda
            setTimeout(() => {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => {
                    backdrop.remove();
                });
                
                // Remover clase modal-open del body
                document.body.classList.remove('modal-open');
                document.body.style.overflow = 'auto';
                document.body.style.paddingRight = '0';
            }, 100);
            
        }).catch((err) => {
            console.error('Error al detener escáner:', err);
            // Aún así, intentar limpiar
            html5QrcodeScanner = null;
        });
    } else {
        // Si no hay scanner, limpiar el backdrop manualmente
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.remove();
        });
        document.body.classList.remove('modal-open');
        document.body.style.overflow = 'auto';
        document.body.style.paddingRight = '0';
    }
}

function buscarPorQR(codigoQR) {
    console.log("Buscando por QR:", codigoQR);
    window.location.href = `{{ route('inventario') }}?buscar=${encodeURIComponent(codigoQR)}`;
}

// Función para forzar cierre completo del modal
function cerrarModalCompleto() {
    // Detener scanner primero
    detenerScanner();
    
    // Forzar cierre con Bootstrap
    const modalElement = document.getElementById('qrScannerModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        } else {
            // Si no hay instancia de Bootstrap, usar jQuery
            $(modalElement).modal('hide');
        }
    }
    
    // Limpiar backdrop después de un tiempo
    setTimeout(() => {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.remove();
        });
        document.body.classList.remove('modal-open');
        document.body.style.overflow = 'auto';
        document.body.style.paddingRight = '0';
    }, 300);
}

// ==================== FUNCIONES DE ASIGNACIÓN ====================
function cargarOpcionesAsignacion(tipo) {
    const selectorAsignacion = document.getElementById('selectorAsignacion');
    if (!selectorAsignacion) return;
    
    selectorAsignacion.innerHTML = '';
    
    if (tipo === 'ninguno') {
        let opt = document.createElement('option');
        opt.value = '';
        opt.textContent = 'Confirmar desasignación';
        selectorAsignacion.appendChild(opt);
        selectorAsignacion.disabled = false;
        return;
    }
    
    let opciones = tipo === 'usuario' ? usuarios : sucursales;
    
    let defaultOpt = document.createElement('option');
    defaultOpt.value = '';
    defaultOpt.textContent = tipo === 'usuario' ? 'Seleccionar usuario' : 'Seleccionar sucursal';
    selectorAsignacion.appendChild(defaultOpt);
    
    opciones.forEach(op => {
        let opt = document.createElement('option');
        opt.value = op.id;
        opt.textContent = op.nombre;
        selectorAsignacion.appendChild(opt);
    });
    
    selectorAsignacion.disabled = false;
}

function toggleCantidadField() {
    const tipoAsignacion = document.getElementById('tipoAsignacion')?.value;
    const cantidadContainer = document.getElementById('cantidadContainer');
    const cantidadInput = document.getElementById('cantidadAsignacion');
    
    if (!cantidadContainer || !cantidadInput) return;
    
    if (tipoAsignacion === 'usuario') {
        const insumosSeleccionados = document.querySelectorAll('input.item-checkbox[data-tipo="insumo"]:checked');
        
        if (insumosSeleccionados.length > 0) {
            cantidadContainer.classList.remove('d-none');
            cantidadInput.required = true;
            
            if (insumosSeleccionados.length === 1) {
                const cantidadMaxima = insumosSeleccionados[0].getAttribute('data-cantidad');
                cantidadInput.setAttribute('max', cantidadMaxima);
                cantidadInput.setAttribute('placeholder', `Máx: ${cantidadMaxima}`);
            } else {
                cantidadInput.removeAttribute('max');
                cantidadInput.setAttribute('placeholder', 'Cantidad');
            }
        } else {
            cantidadContainer.classList.add('d-none');
            cantidadInput.required = false;
            cantidadInput.value = '';
        }
    } else {
        cantidadContainer.classList.add('d-none');
        cantidadInput.required = false;
        cantidadInput.value = '';
    }
}

function cambiarTipoFecha() {
    const fechaTipo = document.getElementById('fechaTipo')?.value || 'registro';
    const fechaDesdeContainer = document.getElementById('fechaDesdeContainer');
    const fechaHastaContainer = document.getElementById('fechaHastaContainer');
    const garantiaMinContainer = document.getElementById('garantiaMinContainer');
    const garantiaMaxContainer = document.getElementById('garantiaMaxContainer');
    
    if (fechaTipo === 'garantia') {
        if (fechaDesdeContainer) fechaDesdeContainer.classList.add('d-none');
        if (fechaHastaContainer) fechaHastaContainer.classList.add('d-none');
        if (garantiaMinContainer) garantiaMinContainer.classList.remove('d-none');
        if (garantiaMaxContainer) garantiaMaxContainer.classList.remove('d-none');
    } else {
        if (fechaDesdeContainer) fechaDesdeContainer.classList.remove('d-none');
        if (fechaHastaContainer) fechaHastaContainer.classList.remove('d-none');
        if (garantiaMinContainer) garantiaMinContainer.classList.add('d-none');
        if (garantiaMaxContainer) garantiaMaxContainer.classList.add('d-none');
    }
}

// ==================== DOCUMENT READY ====================
document.addEventListener('DOMContentLoaded', function () {
    // Inicializar tipo de fecha
    cambiarTipoFecha();
    
    // Configurar botón QR - usar evento directo
    const qrButton = document.querySelector('[data-bs-target="#qrScannerModal"]');
    if (qrButton) {
        qrButton.addEventListener('click', function(e) {
            e.preventDefault();
            abrirScannerQR();
        });
    }
    
    // Configurar botón de cerrar del modal
    const closeButton = document.querySelector('#qrScannerModal .btn-secondary');
    if (closeButton) {
        closeButton.addEventListener('click', function(e) {
            e.preventDefault();
            cerrarModalCompleto();
        });
    }
    
    // Configurar evento para cuando el modal se oculta
    const qrModal = document.getElementById('qrScannerModal');
    if (qrModal) {
        qrModal.addEventListener('hidden.bs.modal', function () {
            console.log("Modal ocultado, limpiando...");
            detenerScanner();
            
            // Limpiar backdrop
            setTimeout(() => {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => {
                    backdrop.remove();
                });
                document.body.classList.remove('modal-open');
                document.body.style.overflow = 'auto';
                document.body.style.paddingRight = '0';
            }, 100);
        });
    }

    // ==================== AUTOCOMPLETE ====================
    const $input = $('#buscarInventario');
    if ($input.length && typeof $.ui !== 'undefined') {
        $input.autocomplete({
            minLength: 2,
            delay: 300,
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('inventario.autocomplete') }}",
                    method: "GET",
                    dataType: "json",
                    data: { term: request.term },
                    success: function(data) {
                        response(data);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error en autocomplete:", error);
                        response([]);
                    }
                });
            },
            select: function(event, ui) {
                const campo = ui.item.campo;
                const valor = ui.item.value;
                
                if (campo === 'buscar') {
                    $input.val(valor);
                    $('#formFiltros').submit();
                } else {
                    $input.val('');
                    const $select = $(`select[name="${campo}"]`);
                    if ($select.length) {
                        $select.val(valor).trigger('change');
                    } else {
                        $('#formFiltros').submit();
                    }
                }
                
                return false;
            },
            focus: function(event, ui) {
                event.preventDefault();
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            const badgeColors = {
                'marca': 'bg-info',
                'modelo': 'bg-info',
                'insumo': 'bg-success', 
                'tipo': 'bg-primary',
                'estado': 'bg-warning text-dark',
                'proveedor': 'bg-secondary',
                'sucursal': 'bg-dark',
                'usuario': 'bg-purple'
            };
            
            const badgeColor = badgeColors[item.tipo] || 'bg-light text-dark';
            const iconos = {
                'marca': 'fa-tag',
                'modelo': 'fa-tag',
                'insumo': 'fa-box',
                'tipo': 'fa-laptop',
                'estado': 'fa-circle',
                'proveedor': 'fa-truck',
                'sucursal': 'fa-building',
                'usuario': 'fa-user'
            };
            
            const icono = iconos[item.tipo] || 'fa-search';
            
            return $("<li>")
                .append(`
                    <div class="d-flex align-items-center py-2 px-2">
                        <i class="fas ${icono} text-muted me-2" style="width: 16px;"></i>
                        <div class="flex-grow-1">
                            <div>${item.label}</div>
                        </div>
                        <span class="badge ${badgeColor} ms-2">${item.tipo}</span>
                    </div>
                `)
                .appendTo(ul);
        };
    }

    // ==================== SELECTOR ASIGNACIÓN DINÁMICO ====================
    const tipoAsignacion = document.getElementById('tipoAsignacion');
    const selectorAsignacion = document.getElementById('selectorAsignacion');
    
    if (tipoAsignacion && selectorAsignacion) {
        // Cargar opciones iniciales
        cargarOpcionesAsignacion(tipoAsignacion.value);
        
        // Cambiar cuando se selecciona otro tipo
        tipoAsignacion.addEventListener('change', e => {
            cargarOpcionesAsignacion(e.target.value);
            toggleCantidadField();
        });
    }

    // ==================== CAMPO CANTIDAD PARA INSUMOS ====================
    document.getElementById('tipoAsignacion')?.addEventListener('change', toggleCantidadField);

    document.addEventListener('change', function(e) {
        if (e.target.matches('input.item-checkbox')) {
            toggleCantidadField();
        }
    });

    // ==================== VALIDACIÓN FORMULARIO ASIGNACIONES ====================
    document.getElementById('formAsignaciones')?.addEventListener('submit', function(e) {
        const checkboxes = document.querySelectorAll('input.item-checkbox:checked');
        const tipo = document.getElementById('tipoAsignacion').value;
        const destino = document.getElementById('selectorAsignacion').value;
        const cantidadInput = document.getElementById('cantidadAsignacion');
        const cantidadContainer = document.getElementById('cantidadContainer');
        
        if (checkboxes.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Selección requerida',
                text: 'Por favor, selecciona al menos un elemento del inventario.',
                confirmButtonColor: '#ff6b35'
            });
            return;
        }
        
        if (tipo !== 'ninguno' && !destino) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Destino requerido',
                text: 'Por favor, selecciona un destino para la asignación.',
                confirmButtonColor: '#ff6b35'
            });
            return;
        }
        
        if (tipo === 'usuario' && cantidadContainer && !cantidadContainer.classList.contains('d-none')) {
            const cantidad = parseInt(cantidadInput.value);
            if (!cantidad || cantidad < 1) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Cantidad inválida',
                    text: 'Por favor, ingresa una cantidad válida para los insumos.',
                    confirmButtonColor: '#ff6b35'
                });
                return;
            }
            
            const insumosSeleccionados = document.querySelectorAll('input.item-checkbox[data-tipo="insumo"]:checked');
            if (insumosSeleccionados.length === 1) {
                const cantidadMaxima = parseInt(insumosSeleccionados[0].getAttribute('data-cantidad'));
                if (cantidad > cantidadMaxima) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Cantidad excedida',
                        text: `La cantidad ingresada (${cantidad}) excede el stock disponible (${cantidadMaxima}).`,
                        confirmButtonColor: '#ff6b35'
                    });
                    return;
                }
            }
        }
        
        const accion = tipo === 'usuario' ? 'asignar usuario' : 
                       tipo === 'sucursal' ? 'cambiar sucursal' : 'quitar asignación';
        
        e.preventDefault();
        Swal.fire({
            title: 'Confirmar acción',
            text: `¿Estás seguro de que deseas ${accion} para ${checkboxes.length} elementos seleccionados?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    // ==================== SELECT ALL ====================
    document.getElementById('selectAll')?.addEventListener('change', function(e) {
        document.querySelectorAll('input.item-checkbox').forEach(cb => {
            cb.checked = e.target.checked;
        });
        toggleCantidadField();
    });

    // ==================== TOOLTIPS ====================
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
    /* Estilos para autocomplete */
    .ui-autocomplete {
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        z-index: 1050 !important;
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .ui-menu-item {
        padding: 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .ui-menu-item:last-child {
        border-bottom: none;
    }
    
    .ui-menu-item div {
        padding: 0.5rem 0.75rem;
        cursor: pointer;
    }
    
    .ui-menu-item:hover div,
    .ui-state-focus div {
        background-color: #f8f9fa;
    }
    
    /* Badge personalizado */
    .bg-purple {
        background-color: #6f42c1 !important;
    }
    
    /* Estilos para el modal de exportación */
    .form-check-label .card {
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid #dee2e6;
    }
    
    .form-check-label .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .form-check-input:checked + .form-check-label .card {
        border-color: #0d6efd;
        background-color: #f8f9fa;
    }
    
    .form-check-input {
        display: none;
    }
    
    /* Estilos para la tabla */
    .inventario-table tbody tr:hover {
        background-color: rgba(255, 107, 53, 0.05) !important;
    }
    
    /* Estilos para QR Scanner */
    #qr-reader {
        border-radius: 8px;
        overflow: hidden;
    }
    
    #qr-reader video {
        border-radius: 8px;
    }
    
    /* Estilos para checkboxes */
    input[type="checkbox"] {
        cursor: pointer;
    }
    
    .item-checkbox {
        transform: scale(1.2);
    }
    
    /* Forzar eliminación del backdrop */
    .modal-backdrop.fade.show {
        z-index: 1040;
    }
</style>
@endpush
@endsection

<!-- Modal Scanner QR -->
<div class="modal fade" id="qrScannerModal" tabindex="-1" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-orange text-white">
                <h5 class="modal-title" id="qrScannerModalLabel">
                    <i class="fas fa-qrcode me-2"></i>Escáner QR
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="qr-reader" style="width: 100%; border-radius: 8px; overflow: hidden;"></div>
                <div id="qr-reader-results" class="mt-3 text-muted">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Escanea un código QR para buscar automáticamente en el inventario
                    </div>
                </div>
                <div id="qr-reader-error" class="text-danger mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="cerrarModalCompleto()">
                    <i class="fas fa-times me-1"></i>Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reportes -->
<div class="modal fade" id="modalReportes" tabindex="-1" aria-labelledby="modalReportesLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-orange text-white">
                <h5 class="modal-title" id="modalReportesLabel">
                    <i class="fas fa-file-export me-2"></i>Exportar Inventario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form method="GET" action="{{ route('inventario.exportar') }}" target="_blank" id="formExportar">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-filter me-1"></i>Tipo de Reporte
                        </label>
                        <select name="tipo_reporte" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            <option value="general">📊 Inventario Completo (Equipos + Insumos)</option>
                            <option value="equipos">💻 Solo Equipos</option>
                            <option value="insumos">📦 Solo Insumos</option>
                            <option value="asignaciones">👥 Asignaciones por Usuario</option>
                            <option value="sucursales">🏢 Inventario por Sucursal</option>
                            <option value="estadisticas">📈 Estadísticas Generales</option>
                        </select>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Se exportarán los datos según los filtros actuales aplicados
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-file-alt me-1"></i>Formato de Exportación
                        </label>
                        <div class="row g-2">
                            <div class="col-12">
                                <div class="form-check form-check-inline w-100">
                                    <input class="form-check-input" type="radio" name="formato" id="formatoPdf" value="pdf" required checked>
                                    <label class="form-check-label w-100" for="formatoPdf">
                                        <div class="card h-100">
                                            <div class="card-body text-center py-3">
                                                <i class="fas fa-file-pdf fa-2x text-danger mb-2"></i>
                                                <div class="fw-bold">PDF</div>
                                                <small class="text-muted">Documento imprimible</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pasar filtros actuales -->
                    <input type="hidden" name="filtro_categoria" value="{{ request('categoria') }}">
                    <input type="hidden" name="filtro_tipo" value="{{ request('tipo') }}">
                    <input type="hidden" name="filtro_estado" value="{{ request('estado') }}">
                    <input type="hidden" name="filtro_usuario" value="{{ request('usuario') }}">
                    <input type="hidden" name="filtro_proveedor" value="{{ request('proveedor') }}">
                    <input type="hidden" name="filtro_sucursal" value="{{ request('sucursal') }}">
                    <input type="hidden" name="filtro_precio_min" value="{{ request('precio_min') }}">
                    <input type="hidden" name="filtro_precio_max" value="{{ request('precio_max') }}">
                    <input type="hidden" name="filtro_fecha_tipo" value="{{ request('fecha_tipo') }}">
                    <input type="hidden" name="filtro_fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="filtro_fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="filtro_buscar" value="{{ request('buscar') }}">

                    <div class="alert alert-info mb-0">
                        <i class="fas fa-lightbulb me-2"></i>
                        <strong>Tip:</strong> Los filtros actualmente aplicados en la tabla se incluirán en la exportación.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <button type="submit" form="formExportar" class="btn btn-primary">
                    <i class="fas fa-download me-1"></i>Exportar
                </button>
            </div>
        </div>
    </div>
</div>