@extends('layouts.base')

@section('contenido')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detalle del Equipo - EQ{{ $equipo->id }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('inventario') }}" class="btn btn-sm btn-outline-success me-2">
            <i class="fas fa-arrow-left me-1"></i>Volver al Inventario
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Información del Equipo -->
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-orange">
                <h5 class="card-title mb-0">
                    <i class="fas fa-desktop me-2"></i>{{ $equipo->marca }} {{ $equipo->modelo }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tipo:</strong> {{ $equipo->tipoEquipo->nombre ?? 'N/A' }}</p>
                        <p><strong>Marca:</strong> {{ $equipo->marca }}</p>
                        <p><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
                        <p><strong>N° Serie:</strong> {{ $equipo->numero_serie }}</p>
                        <p><strong>Precio:</strong> {{ number_format($equipo->precio, 0, ',', '.') }} CLP</p>
                        <p><strong>Fecha de Compra:</strong> {{ $equipo->fecha_compra ? \Carbon\Carbon::parse($equipo->fecha_compra)->format('d/m/Y') : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Estado:</strong>
                            <span class="badge bg-{{ match($equipo->estadoEquipo->nombre) {
                                'Disponible' => 'success',
                                'Asignado' => 'primary',
                                'Mantención' => 'warning',
                                'Baja' => 'danger',
                                'En tránsito' => 'secondary',
                                default => 'info',
                            } }}">
                                {{ $equipo->estadoEquipo->nombre }}
                            </span>
                        </p>
                        <p><strong>Proveedor:</strong> {{ $equipo->proveedor->nombre ?? 'N/A' }}</p>
                        <p><strong>Usuario Asignado:</strong> {{ $equipo->usuarioAsignado?->usuario?->nombre ?? 'Sin asignar' }}</p>
                        <p><strong>Sucursal:</strong> {{ $equipo->sucursal->nombre ?? '-' }}</p>
                        <p><strong>Fecha de Registro:</strong> {{ \Carbon\Carbon::parse($equipo->fecha_registro)->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Especificaciones Técnicas (Si existen) -->
        @if($equipo->especificacionesTecnicas)
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-dark">
                <h5 class="card-title mb-0"><i class="fas fa-cogs me-2"></i>Especificaciones Técnicas</h5>
            </div>
            <div class="card-body small">
                @if($equipo->especificacionesTecnicas->resumen_ia)
                    <p class="mb-2">
                        <strong>Resumen IA/Clave:</strong> 
                        <em class="text-info">{{ $equipo->especificacionesTecnicas->resumen_ia }}</em>
                    </p>
                    <hr>
                @endif

                <div class="row">
                    @if($equipo->especificacionesTecnicas->procesador)
                        <div class="col-md-4"><strong>Procesador:</strong> {{ $equipo->especificacionesTecnicas->procesador }}</div>
                        <div class="col-md-4"><strong>RAM:</strong> {{ $equipo->especificacionesTecnicas->ram_gb }} GB</div>
                        <div class="col-md-4"><strong>Almacenamiento:</strong> {{ $equipo->especificacionesTecnicas->almacenamiento_gb }} GB ({{ $equipo->especificacionesTecnicas->tipo_almacenamiento }})</div>
                    @endif

                    @if($equipo->especificacionesTecnicas->pantalla_pulgadas)
                        <div class="col-md-4 mt-2"><strong>Pantalla:</strong> {{ $equipo->especificacionesTecnicas->pantalla_pulgadas }}"</div>
                        <div class="col-md-4 mt-2"><strong>Resolución:</strong> {{ $equipo->especificacionesTecnicas->resolucion_pantalla }}</div>
                        <div class="col-md-4 mt-2"><strong>Panel:</strong> {{ $equipo->especificacionesTecnicas->tipo_panel }}</div>
                    @endif

                    @if($equipo->especificacionesTecnicas->otros_datos)
                        <div class="col-12 mt-3">
                            <strong>Otros Detalles:</strong> {{ $equipo->especificacionesTecnicas->otros_datos }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Garantía -->
        @php
            $garantia = $equipo->documentos->where('tipo', 'garantia')->sortByDesc('tiempo_garantia_meses')->first();
        @endphp

        @if($garantia)
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-orange">
                <h5 class="card-title mb-0"><i class="fas fa-shield-alt me-2"></i>Garantía</h5>
            </div>
            <div class="card-body">
                <p><strong>Duración:</strong> {{ $garantia->tiempo_garantia_meses }} meses</p>
                <p><strong>Vence:</strong>
                    {{ formatearDuracionGarantia(\Carbon\Carbon::parse($equipo->fecha_compra), $garantia->tiempo_garantia_meses) }}
                </p>
            </div>
        </div>
        @endif

        <!-- Documentos Asociados -->
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-info">
                <h5 class="card-title mb-0"><i class="fas fa-file-alt me-2"></i>Documentos Asociados</h5>
            </div>
            <div class="card-body">
                @forelse($equipo->documentos as $documento)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <i class="fas fa-file-{{ $documento->tipo == 'factura' ? 'invoice' : 'shield' }} me-2 text-{{ $documento->tipo == 'factura' ? 'primary' : 'success' }}"></i>
                            <strong>{{ ucfirst($documento->tipo) }}:</strong> {{ $documento->nombre_archivo }}
                            
                            @if($documento->tipo == 'garantia' && $documento->tiempo_garantia_meses)
                                <span class="badge bg-success ms-2">
                                    Vigencia: {{ $documento->tiempo_garantia_meses }} meses
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('documento.descargar', $documento->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank" title="Descargar {{ $documento->nombre_archivo }}">
                            <i class="fas fa-download"></i> Descargar
                        </a>
                    </div>
                @empty
                    <p class="text-muted">No hay documentos (facturas o garantías) asociados a este equipo.</p>
                @endforelse
            </div>
        </div>

        <!-- Historial de Movimientos -->
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-orange">
                <h5 class="card-title mb-0"><i class="fas fa-route me-2"></i>Historial de Movimientos</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <div class="timeline">
                    @forelse($equipo->movimientos as $mov)
                        <div class="timeline-item mb-3">
                            <div class="d-flex">
                                <div class="timeline-marker bg-primary rounded-circle me-3"
                                    style="width: 12px; height: 12px; margin-top: 5px;"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ $mov->tipo_movimiento }}</h6>
                                    <p class="text-muted mb-1">
                                        {{ \Carbon\Carbon::parse($mov->fecha_movimiento)->format('d/m/Y - h:i A') }}
                                    </p>
                                    @if($mov->comentario)
                                        <p class="mb-0"><em>{{ $mov->comentario }}</em></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No hay movimientos registrados.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Historial de Usuarios Asignados -->
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-secondary">
                <h5 class="card-title mb-0"><i class="fas fa-user-clock me-2"></i>Historial de Usuarios Asignados</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <ul class="list-group">
                    @forelse($equipo->asignaciones->sortByDesc('fecha_asignacion') as $asignacion)
                        <li class="list-group-item">
                            <strong>{{ $asignacion->usuario->nombre ?? 'Usuario desconocido' }}</strong><br>
                            <small class="text-muted">
                                Desde {{ \Carbon\Carbon::parse($asignacion->fecha_asignacion)->format('d/m/Y') }}
                                @if($asignacion->fecha_fin)
                                    hasta {{ \Carbon\Carbon::parse($asignacion->fecha_fin)->format('d/m/Y') }}
                                @else
                                    (actual)
                                @endif
                            </small>
                            @if($asignacion->motivo)
                                <p class="mb-0 mt-1"><em>{{ $asignacion->motivo }}</em></p>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No hay asignaciones registradas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Código QR + Acciones -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header text-white bg-orange">
                <h5 class="card-title mb-0"><i class="fas fa-qrcode me-2"></i>Código QR</h5>
            </div>
            <div class="card-body text-center">
                @php
                    $qrUrl = route('inventario.equipo', $equipo->id);
                    
                    // Intentar usar el QR guardado en la base de datos
                    if (!empty($equipo->qr_imagen)) {
                        // Verificar si es base64
                        if (str_starts_with($equipo->qr_imagen, 'data:image')) {
                            $qrSrc = $equipo->qr_imagen;
                        } else {
                            // Asumir que es base64 puro
                            $qrSrc = 'data:image/png;base64,' . $equipo->qr_imagen;
                        }
                    } else {
                        // Si no hay QR guardado, generar uno nuevo
                        try {
                            $qrCode = QrCode::format('png')
                                ->size(250)
                                ->margin(2)
                                ->errorCorrection('H')
                                ->generate($qrUrl);
                            
                            $qrBase64 = base64_encode($qrCode);
                            $qrSrc = 'data:image/png;base64,' . $qrBase64;
                            
                            // Guardar el QR generado en la base de datos
                            $equipo->update(['qr_imagen' => $qrBase64]);
                        } catch (\Exception $e) {
                            // Fallback a API pública
                            $qrSrc = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qrUrl) . "&format=png&margin=10";
                        }
                    }
                    
                    $modeloSlug = \Illuminate\Support\Str::slug($equipo->modelo);
                @endphp

                <p class="text-muted small">Escanea para ver la información del equipo</p>

                <img id="qrImageDetail"
                    src="{{ $qrSrc }}"
                    alt="QR {{ $equipo->modelo }}"
                    class="img-fluid mx-auto d-block mb-3"
                    style="max-width: 250px; height: 250px; object-fit: contain;">

                <div class="d-grid gap-2">
                    <button onclick="imprimirQR()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Imprimir QR
                    </button>
                    <button onclick="descargarQR('QR_EQ{{ $equipo->id }}_{{ $modeloSlug }}.png')" class="btn btn-outline-primary">
                        <i class="fas fa-download"></i> Descargar QR
                    </button>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header text-white bg-orange">
                <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalGestionEquipo">
                        <i class="fas fa-edit me-2"></i>Editar / Asignar
                    </button>
                    
                    <!-- Botón simple para generar reporte PDF -->
                    <a href="{{ route('equipo.reporte', ['id' => $equipo->id, 'formato' => 'pdf']) }}" 
                       class="btn btn-outline-info" 
                       target="_blank">
                        <i class="fas fa-file-pdf me-2"></i>Generar Reporte PDF
                    </a>
                    
                    <!-- Dar de Baja -->
                    <form method="POST" action="{{ route('equipo.update', $equipo->id) }}"
                        onsubmit="return confirm('¿Estás seguro de que deseas dar de baja este equipo? Esto cambiará su estado a \"Baja\".');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="categoria" value="equipo">
                        <input type="hidden" name="estado_equipo_id" value="4"> <!-- 4 = Baja -->
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fas fa-trash me-2"></i>Dar de Baja
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@include('partials.modal-gestion-equipo', [
    'equipo' => $equipo,
    'estados' => $estados,
    'usuarios' => $usuarios,
    'sucursales' => $sucursales,
    'proveedores' => $proveedores
])

@push('scripts')
<script>
// Variables para el QR
const EQUIPO_TITULO = @json($equipo->marca . ' ' . $equipo->modelo);
const EQUIPO_SERIE = @json($equipo->numero_serie);
const EQUIPO_ID = {{ $equipo->id }};

function imprimirQR() {
    const qrImage = document.getElementById('qrImageDetail');
    if (!qrImage) {
        alert('No se pudo cargar la imagen QR');
        return;
    }
    
    // Crear ventana de impresión
    const ventana = window.open('', '_blank', 'width=400,height=550');
    
    ventana.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Imprimir QR - EQ${EQUIPO_ID}</title>
            <style>
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    margin: 0;
                    padding: 20px;
                    background: white;
                    color: #333;
                }
                .container {
                    max-width: 350px;
                    margin: 0 auto;
                    text-align: center;
                }
                .header {
                    margin-bottom: 20px;
                    border-bottom: 2px solid #ff6b35;
                    padding-bottom: 10px;
                }
                .header h1 {
                    font-size: 18px;
                    color: #333;
                    margin: 0 0 5px 0;
                }
                .qr-container {
                    padding: 15px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    margin: 20px 0;
                    background: #f8f9fa;
                }
                .qr-container img {
                    width: 250px;
                    height: 250px;
                    display: block;
                    margin: 0 auto;
                }
                .info {
                    text-align: left;
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 5px;
                    margin-top: 20px;
                    font-size: 12px;
                }
                .info p {
                    margin: 5px 0;
                }
                .footer {
                    margin-top: 20px;
                    font-size: 10px;
                    color: #666;
                    border-top: 1px solid #eee;
                    padding-top: 10px;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Código QR del Equipo</h1>
                    <p>Sistema de Inventario - Grupo Coyahue</p>
                </div>
                
                <div class="qr-container">
                    <img src="${qrImage.src}" alt="QR Code del Equipo">
                </div>
                
                <div class="info">
                    <p><strong>Equipo:</strong> ${EQUIPO_TITULO}</p>
                    <p><strong>N° Serie:</strong> ${EQUIPO_SERIE || 'No especificado'}</p>
                    <p><strong>ID del Equipo:</strong> EQ${EQUIPO_ID}</p>
                    <p><strong>Fecha de impresión:</strong> ${new Date().toLocaleDateString('es-ES')}</p>
                </div>
                
                <div class="footer">
                    <p>Este código QR contiene el enlace al detalle completo del equipo en el sistema de inventario.</p>
                </div>
            </div>
        </body>
        </html>
    `);
    
    ventana.document.close();
    
    // Esperar a que se cargue la imagen
    ventana.onload = function() {
        setTimeout(() => {
            ventana.print();
            setTimeout(() => ventana.close(), 500);
        }, 500);
    };
}

function descargarQR(filename) {
    const qrImage = document.getElementById('qrImageDetail');
    if (!qrImage) {
        alert('No se pudo cargar la imagen QR para descargar');
        return;
    }
    
    const link = document.createElement('a');
    link.download = filename;
    
    // Si la imagen es base64 (data URL)
    if (qrImage.src.startsWith('data:image')) {
        link.href = qrImage.src;
    } else {
        // Para URLs externas, crear un canvas para asegurar la descarga
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const img = new Image();
        
        img.crossOrigin = 'anonymous';
        img.onload = function() {
            canvas.width = img.width;
            canvas.height = img.height;
            ctx.drawImage(img, 0, 0);
            
            // Convertir a data URL
            link.href = canvas.toDataURL('image/png');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        };
        
        img.onerror = function() {
            // Si falla el canvas, usar el enlace directo
            link.href = qrImage.src;
            link.target = '_blank';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        };
        
        img.src = qrImage.src;
        return;
    }
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
@endpush