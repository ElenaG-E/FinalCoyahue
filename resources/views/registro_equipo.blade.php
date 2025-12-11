@extends('layouts.base')

@section('contenido')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registro de Inventario</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('inventario') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Volver al Inventario
            </a>
        </div>
    </div>

    {{-- Mensajes de éxito y error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Errores encontrados:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header text-white" style="background: #ff6b35;">
                    <h5 class="card-title mb-0"><i class="fas fa-box-open me-2"></i> Formulario de Registro</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('registro_equipo.store') }}" enctype="multipart/form-data" id="registroForm" novalidate>
                        @csrf

                        {{-- ====== Categoría ====== --}}
                        <div class="mb-3">
                            <label for="categoria" class="form-label"><strong>Categoría *</strong></label>
                            <select name="categoria" id="categoria" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="equipo" {{ old('categoria') == 'equipo' ? 'selected' : '' }}>Equipo</option>
                                <option value="insumo" {{ old('categoria') == 'insumo' ? 'selected' : '' }}>Insumo</option>
                            </select>
                            @error('categoria') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        {{-- ====== Bloque Tipo (solo para equipos) ====== --}}
                        <div class="mb-3" id="bloqueTipo" style="display:none;">
                            <label for="tipo_equipo_id" class="form-label"><strong>Tipo de Equipo *</strong></label>
                            <select name="tipo_equipo_id" id="tipo_equipo_id" class="form-select">
                                <option value="">Seleccionar...</option>
                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}" 
                                            data-categoria="{{ strtolower($tipo->categoria) }}"
                                            {{ old('tipo_equipo_id') == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_equipo_id') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        {{-- ====== Campos Equipo ====== --}}
                        <div id="camposEquipo" style="display:none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="marca" class="form-label">Marca</label>
                                    <input type="text" name="marca" id="marca" class="form-control" value="{{ old('marca') }}" placeholder="Ej: Dell, HP, Lenovo">
                                    @error('marca') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="modelo" class="form-label">Modelo</label>
                                    <input type="text" name="modelo" id="modelo" class="form-control" value="{{ old('modelo') }}" placeholder="Ej: Latitude 5420">
                                    @error('modelo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="numero_serie" class="form-label">Número de serie</label>
                                    <input type="text" name="numero_serie" id="numero_serie" class="form-control" value="{{ old('numero_serie') }}" placeholder="Ej: ABC123456">
                                    @error('numero_serie') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="precio_equipo" class="form-label">Precio</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" name="precio_equipo" id="precio_equipo" class="form-control" value="{{ old('precio_equipo') }}" placeholder="0.00">
                                    </div>
                                    @error('precio_equipo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Asignación para equipo --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="usuario_id_equipo" class="form-label">Asignar a usuario</label>
                                    <select name="usuario_id_equipo" id="usuario_id_equipo" class="form-select">
                                        <option value="">Sin asignar</option>
                                        @foreach ($usuarios as $usuario)
                                            <option value="{{ $usuario->id }}" {{ old('usuario_id_equipo') == $usuario->id ? 'selected' : '' }}>
                                                {{ $usuario->nombre }} ({{ $usuario->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('usuario_id_equipo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="motivo_equipo" class="form-label">Motivo de asignación</label>
                                    <input type="text" name="motivo_equipo" id="motivo_equipo" class="form-control" value="{{ old('motivo_equipo') }}" placeholder="Opcional">
                                    @error('motivo_equipo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- ====== Campos Insumo ====== --}}
                        <div id="camposInsumo" style="display:none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre_insumo" class="form-label"><strong>Nombre del insumo *</strong></label>
                                    <input type="text" id="nombre_insumo" name="nombre_insumo" class="form-control"
                                        value="{{ old('nombre_insumo') }}" placeholder="Ej: Tóner, Cable HDMI, Memoria USB">
                                    @error('nombre_insumo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="cantidad" class="form-label"><strong>Cantidad *</strong></label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control" value="{{ old('cantidad') }}" min="1">
                                    @error('cantidad') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="precio" class="form-label">Precio</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="precio" id="precio" class="form-control" value="{{ old('precio') }}" min="0" step="0.01">
                                    </div>
                                    @error('precio') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="cantidad_asignada" class="form-label">Asignar cantidad</label>
                                    <input type="number" name="cantidad_asignada" id="cantidad_asignada" class="form-control" value="{{ old('cantidad_asignada') }}" min="1" placeholder="Cantidad a asignar">
                                    @error('cantidad_asignada') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Asignación para insumo --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="usuario_id_insumo" class="form-label">Asignar a usuario</label>
                                    <select name="usuario_id_insumo" id="usuario_id_insumo" class="form-select">
                                        <option value="">Sin asignar</option>
                                        @foreach ($usuarios as $usuario)
                                            <option value="{{ $usuario->id }}" {{ old('usuario_id_insumo') == $usuario->id ? 'selected' : '' }}>
                                                {{ $usuario->nombre }} ({{ $usuario->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('usuario_id_insumo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="motivo_insumo" class="form-label">Motivo de asignación</label>
                                    <input type="text" name="motivo_insumo" id="motivo_insumo" class="form-control" value="{{ old('motivo_insumo') }}" placeholder="Opcional">
                                    @error('motivo_insumo') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- ====== Especificaciones técnicas dinámicas ====== --}}
                        <div id="especificacionesTecnicas" style="display:none;">
                            {{-- Notebook / PC / Servidor --}}
                            <div id="bloqueNotebook" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Computador / Servidor</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Procesador</label>
                                        <input type="text" name="procesador" class="form-control" value="{{ old('procesador') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">RAM (GB)</label>
                                        <input type="number" name="ram_gb" class="form-control" min="0" value="{{ old('ram_gb') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Almacenamiento (GB)</label>
                                        <input type="number" name="almacenamiento_gb" class="form-control" min="0" value="{{ old('almacenamiento_gb') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tipo de almacenamiento</label>
                                        <input type="text" name="tipo_almacenamiento" class="form-control" value="{{ old('tipo_almacenamiento') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tarjeta gráfica</label>
                                        <input type="text" name="tarjeta_grafica" class="form-control" value="{{ old('tarjeta_grafica') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Sistema operativo</label>
                                        <input type="text" name="sistema_operativo" class="form-control" value="{{ old('sistema_operativo') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Smartphone / Tablet --}}
                            <div id="bloqueSmartphone" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Dispositivo Móvil</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Pantalla (pulgadas)</label>
                                        <input type="text" name="pantalla_pulgadas" class="form-control" value="{{ old('pantalla_pulgadas') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Resolución pantalla</label>
                                        <input type="text" name="resolucion_pantalla" class="form-control" value="{{ old('resolucion_pantalla') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tipo de panel</label>
                                        <input type="text" name="tipo_panel" class="form-control" value="{{ old('tipo_panel') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Frecuencia (Hz)</label>
                                        <input type="number" name="frecuencia_hz" class="form-control" min="0" value="{{ old('frecuencia_hz') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Batería (mAh)</label>
                                        <input type="number" name="bateria_mah" class="form-control" min="0" value="{{ old('bateria_mah') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Cámara frontal (MP)</label>
                                        <input type="number" name="camara_frontal_mp" class="form-control" min="0" value="{{ old('camara_frontal_mp') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Monitor --}}
                            <div id="bloqueMonitor" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Monitor</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Puertos monitor</label>
                                        <input type="text" name="puertos_monitor" class="form-control" value="{{ old('puertos_monitor') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Resolución pantalla</label>
                                        <input type="text" name="resolucion_pantalla" class="form-control" value="{{ old('resolucion_pantalla') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tipo de panel</label>
                                        <input type="text" name="tipo_panel" class="form-control" value="{{ old('tipo_panel') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Frecuencia (Hz)</label>
                                        <input type="number" name="frecuencia_hz" class="form-control" min="0" value="{{ old('frecuencia_hz') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Proyector --}}
                            <div id="bloqueProyector" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Proyector</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Lúmenes</label>
                                        <input type="number" name="lumenes" class="form-control" min="0" value="{{ old('lumenes') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Resolución nativa</label>
                                        <input type="text" name="resolucion_nativa" class="form-control" value="{{ old('resolucion_nativa') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tecnología proyector</label>
                                        <input type="text" name="tecnologia_proyector" class="form-control" value="{{ old('tecnologia_proyector') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Entradas de video</label>
                                        <input type="text" name="entradas_video" class="form-control" value="{{ old('entradas_video') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Impresora --}}
                            <div id="bloqueImpresora" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Impresora</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tecnología de impresión</label>
                                        <input type="text" name="tecnologia_impresion" class="form-control" value="{{ old('tecnologia_impresion') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Color de impresión</label>
                                        <input type="text" name="color_impresion" class="form-control" value="{{ old('color_impresion') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Resolución (DPI)</label>
                                        <input type="number" name="resolucion_dpi" class="form-control" min="0" value="{{ old('resolucion_dpi') }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tipo de tinta</label>
                                        <input type="text" name="tipo_tinta" class="form-control" value="{{ old('tipo_tinta') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Conectividad</label>
                                        <input type="text" name="conectividad" class="form-control" value="{{ old('conectividad') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Router / Switch / Access Point --}}
                            <div id="bloqueRed" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Equipo de Red</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Puertos de red</label>
                                        <input type="text" name="puertos_red" class="form-control" value="{{ old('puertos_red') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Bandas</label>
                                        <input type="text" name="bandas" class="form-control" value="{{ old('bandas') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tipo de switch</label>
                                        <input type="text" name="tipo_switch" class="form-control" value="{{ old('tipo_switch') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Cámara Web --}}
                            <div id="bloqueCamara" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Detalles de Cámara Web</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Cámara frontal (MP)</label>
                                        <input type="number" name="camara_frontal_mp" class="form-control" min="0" value="{{ old('camara_frontal_mp') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Almacenamiento expansible</label>
                                        <input type="text" name="almacenamiento_expansible" class="form-control" value="{{ old('almacenamiento_expansible') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Otros siempre visible --}}
                            <div id="bloqueOtros" class="bloque-especificaciones" style="display:none;">
                                <h6 class="mt-3 mb-3 text-primary">Otros Datos</h6>
                                <div class="mb-3">
                                    <label class="form-label">Otros datos</label>
                                    <textarea name="otros_datos" class="form-control" rows="2">{{ old('otros_datos') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- ====== Campos comunes ====== --}}
                        <div class="row mt-4">
                            <div class="col-md-4 mb-3">
                                <label for="sucursal_id" class="form-label">Sucursal</label>
                                <select name="sucursal_id" id="sucursal_id" class="form-select">
                                    <option value="">Seleccionar...</option>
                                    @foreach ($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}" {{ old('sucursal_id') == $sucursal->id ? 'selected' : '' }}>
                                            {{ $sucursal->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sucursal_id') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="estado_equipo_id" class="form-label">Estado</label>
                                <select name="estado_equipo_id" id="estado_equipo_id" class="form-select">
                                    <option value="">Seleccionar...</option>
                                    @foreach ($estados as $estado)
                                        <option value="{{ $estado->id }}" {{ old('estado_equipo_id') == $estado->id ? 'selected' : '' }}>
                                            {{ $estado->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('estado_equipo_id') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="proveedor_id" class="form-label">Proveedor</label>
                                <select name="proveedor_id" id="proveedor_id" class="form-select">
                                    <option value="">Seleccionar...</option>
                                    @foreach ($proveedores as $proveedor)
                                        <option value="{{ $proveedor->id }}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                            {{ $proveedor->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('proveedor_id') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label for="fecha_compra" class="form-label">Fecha de compra</label>
                                <input type="date" name="fecha_compra" id="fecha_compra" class="form-control" value="{{ old('fecha_compra') }}">
                                @error('fecha_compra') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fecha_registro" class="form-label">Fecha de registro</label>
                                <input type="date" name="fecha_registro" id="fecha_registro" class="form-control" value="{{ old('fecha_registro', now()->format('Y-m-d')) }}">
                                @error('fecha_registro') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- ====== Documentos ====== --}}
                        <h5 class="mt-4 mb-3">Documentación</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-primary mb-4">
                                    <div class="card-header bg-primary text-white fw-bold">
                                        <i class="fas fa-file-invoice me-2"></i>Subir facturas
                                    </div>
                                    <div class="card-body">
                                        <input type="file" name="documentos_factura[]" class="form-control file-input" multiple accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="text-muted">Formatos aceptados: PDF, JPG, JPEG, PNG (máx. 5MB cada uno)</small>
                                        @error('documentos_factura.*') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-success mb-4">
                                    <div class="card-header bg-success text-white fw-bold">
                                        <i class="fas fa-file-contract me-2"></i>Subir garantías
                                    </div>
                                    <div class="card-body">
                                        <input type="file" name="documentos_garantia[]" class="form-control file-input" multiple accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="mt-3">
                                            <label for="tiempo_garantia_meses" class="form-label">Duración de la garantía (meses)</label>
                                            <input type="number" name="tiempo_garantia_meses" id="tiempo_garantia_meses" class="form-control" min="0" value="{{ old('tiempo_garantia_meses') }}">
                                        </div>
                                        <small class="text-muted">Formatos aceptados: PDF, JPG, JPEG, PNG (máx. 5MB cada uno)</small>
                                        @error('documentos_garantia.*') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ====== Asociar documentos existentes ====== --}}
                        <div class="card border-secondary mb-4">
                            <div class="card-header bg-light fw-bold">
                                <i class="fas fa-link me-2"></i>Asociar documentos existentes
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="toggleFacturas">
                                    <label class="form-check-label" for="toggleFacturas">Mostrar facturas disponibles</label>
                                </div>
                                <div id="listaFacturas" class="mb-3" style="display:none;">
                                    <select name="factura_ids[]" class="form-select" multiple style="height: 140px;">
                                        @foreach ($facturas as $factura)
                                            <option value="{{ $factura->id }}" {{ in_array($factura->id, old('factura_ids', [])) ? 'selected' : '' }}>
                                                {{ $factura->nombre_archivo }}
                                                @php
                                                    try {
                                                        $fecha = \Carbon\Carbon::parse($factura->fecha_subida);
                                                        echo ' (' . $fecha->format('d/m/Y') . ')';
                                                    } catch (\Exception $e) {
                                                        echo ' (Fecha no disponible)';
                                                    }
                                                @endphp
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Mantén Ctrl para seleccionar múltiples</small>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="toggleGarantias">
                                    <label class="form-check-label" for="toggleGarantias">Mostrar garantías disponibles</label>
                                </div>
                                <div id="listaGarantias" class="mb-3" style="display:none;">
                                    <select name="garantia_ids[]" class="form-select" multiple style="height: 140px;">
                                        @foreach ($garantias as $garantia)
                                            <option value="{{ $garantia->id }}" {{ in_array($garantia->id, old('garantia_ids', [])) ? 'selected' : '' }}>
                                                {{ $garantia->nombre_archivo }} - {{ $garantia->tiempo_garantia_meses ?? 'N/A' }} meses
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Mantén Ctrl para seleccionar múltiples</small>
                                </div>
                            </div>
                        </div>

                        {{-- ====== Botones ====== --}}
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <button type="reset" class="btn btn-outline-secondary w-100" onclick="resetForm()">
                                    <i class="fas fa-eraser me-2"></i>Limpiar
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-save me-2"></i>Registrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ====== Popup QR SIMPLIFICADO ====== --}}
@if(session('qr_generado') && session('equipo_id'))
<div id="qrPopupOverlay" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; display:flex; justify-content:center; align-items:center;">
    <div style="background:white; padding:20px; border-radius:10px; width:90%; max-width:500px; box-shadow:0 5px 15px rgba(0,0,0,0.3);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; padding-bottom:10px; border-bottom:1px solid #ddd;">
            <h4 style="margin:0; color:#28a745;">
                <i class="fas fa-check-circle"></i> Equipo Registrado
            </h4>
            <button onclick="cerrarQRPopup()" style="background:none; border:none; font-size:24px; cursor:pointer; color:#666;">
                &times;
            </button>
        </div>
        
        <div style="text-align:center;">
            <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px;">
                <i class="fas fa-check"></i> <strong>¡Éxito!</strong> El equipo EQ{{ session('equipo_id') }} ha sido registrado.
            </div>
            
            @if(session('qr_imagen'))
                <div style="margin:20px 0;">
                    <p><strong>Código QR del equipo:</strong></p>
                    <img src="{{ session('qr_imagen') }}" 
                         alt="QR Code" 
                         style="width:250px; height:250px; border:1px solid #ddd; padding:10px;">
                </div>
                
                <div style="margin:15px 0; font-size:14px;">
                    <p><strong>URL del equipo:</strong></p>
                    <div style="background:#f8f9fa; padding:8px; border-radius:4px; word-break:break-all;">
                        <a href="{{ session('qr_url') }}" target="_blank" style="color:#007bff;">
                            {{ session('qr_url') }}
                        </a>
                    </div>
                </div>
            @endif
            
            <div style="margin-top:20px; display:flex; gap:10px; justify-content:center;">
                <button onclick="imprimirQR()" style="background:#007bff; color:white; border:none; padding:10px 15px; border-radius:5px; cursor:pointer;">
                    <i class="fas fa-print"></i> Imprimir QR
                </button>
                <a href="{{ session('qr_url') }}" target="_blank" style="background:#28a745; color:white; text-decoration:none; padding:10px 15px; border-radius:5px;">
                    <i class="fas fa-external-link-alt"></i> Ver Equipo
                </a>
                <button onclick="cerrarQRPopup()" style="background:#6c757d; color:white; border:none; padding:10px 15px; border-radius:5px; cursor:pointer;">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Forzar que el popup se muestre
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('qrPopupOverlay');
    if (popup) {
        console.log('Popup QR detectado');
        console.log('Imagen QR:', "{{ session('qr_imagen') }}");
        console.log('URL:', "{{ session('qr_url') }}");
    }
});

function cerrarQRPopup() {
    const popup = document.getElementById('qrPopupOverlay');
    if (popup) {
        popup.style.display = 'none';
    }
}

function imprimirQR() {
    const qrImage = document.querySelector('#qrPopupOverlay img');
    if (!qrImage) {
        alert('No hay imagen QR disponible');
        return;
    }
    
    const ventana = window.open('', '_blank', 'width=500,height=600');
    const equipoId = {{ session('equipo_id') }};
    
    ventana.document.write(`
        <html>
        <head>
            <title>Imprimir QR - EQ${equipoId}</title>
            <style>
                body { font-family: Arial; padding: 20px; }
                .container { max-width: 400px; margin: 0 auto; text-align: center; }
                h2 { color: #333; }
                .qr-box { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
                .info { font-size: 12px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>QR del Equipo EQ${equipoId}</h2>
                <div class="qr-box">
                    <img src="${qrImage.src}" style="width: 250px; height: 250px;">
                </div>
                <p><strong>ID:</strong> EQ${equipoId}</p>
                <p><strong>Fecha:</strong> ${new Date().toLocaleDateString('es-ES')}</p>
                <div class="info">
                    Sistema de Inventario - Grupo Coyahue
                </div>
            </div>
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(() => window.close(), 1000);
                }
            <\/script>
        </body>
        </html>
    `);
    ventana.document.close();
}

// Cerrar con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarQRPopup();
});

// Cerrar al hacer clic fuera
document.getElementById('qrPopupOverlay').addEventListener('click', function(e) {
    if (e.target.id === 'qrPopupOverlay') cerrarQRPopup();
});
</script>
@endif
@endsection

@push('styles')
<style>
    .animate__animated {
        animation-duration: 0.3s;
    }
    .bloque-especificaciones {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
        border-left: 4px solid #007bff;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script>
    $(document).ready(function () {
        // Inicializar autocompletado para insumos
        @if($insumosExistentes->isNotEmpty())
            const insumos = @json($insumosExistentes->pluck('nombre'));
            $('#nombre_insumo').autocomplete({
                source: insumos,
                minLength: 1
            });
        @endif

        // Mostrar/ocultar listas de documentos existentes
        $('#toggleFacturas').on('change', function () {
            $('#listaFacturas').toggle(this.checked);
        });

        $('#toggleGarantias').on('change', function () {
            $('#listaGarantias').toggle(this.checked);
        });

        // Restaurar estado del formulario si hay valores antiguos
        const categoria = "{{ old('categoria') }}";
        if (categoria) {
            $('#categoria').val(categoria);
            setTimeout(filtrarTipos, 100);
            
            if (categoria === 'equipo') {
                const tipoEquipoId = "{{ old('tipo_equipo_id') }}";
                if (tipoEquipoId) {
                    setTimeout(() => {
                        $('#tipo_equipo_id').val(tipoEquipoId);
                        mostrarEspecificaciones();
                    }, 200);
                }
            }
        }

        // Evento change para la categoría
        $('#categoria').on('change', function() {
            filtrarTipos();
        });

        // Evento change para el tipo de equipo
        $('#tipo_equipo_id').on('change', function() {
            mostrarEspecificaciones();
        });
    });

    function filtrarTipos() {
        const categoria = document.getElementById('categoria').value;
        const tipoSelect = document.getElementById('tipo_equipo_id');
        const bloqueTipo = document.getElementById('bloqueTipo');
        const camposEquipo = document.getElementById('camposEquipo');
        const camposInsumo = document.getElementById('camposInsumo');
        const especificacionesContainer = document.getElementById('especificacionesTecnicas');
        
        // Ocultar todos los bloques primero
        bloqueTipo.style.display = 'none';
        camposEquipo.style.display = 'none';
        camposInsumo.style.display = 'none';
        especificacionesContainer.style.display = 'none';
        
        // Remover atributos required de todos los campos
        document.querySelectorAll('input[required], select[required]').forEach(field => {
            if (field.id !== 'categoria') {
                field.removeAttribute('required');
            }
        });

        if (categoria === 'equipo') {
            bloqueTipo.style.display = 'block';
            camposEquipo.style.display = 'block';
            
            // Agregar required al tipo de equipo
            if (tipoSelect) {
                tipoSelect.setAttribute('required', 'required');
            }
            
            // Filtrar tipos por categoría
            if (tipoSelect) {
                Array.from(tipoSelect.options).forEach(opt => {
                    if (!opt.value) return;
                    const optCategoria = opt.dataset.categoria || '';
                    opt.style.display = (optCategoria === categoria || optCategoria === '') ? 'block' : 'none';
                });
                
                // Resetear el valor
                tipoSelect.value = '';
            }
            
        } else if (categoria === 'insumo') {
            camposInsumo.style.display = 'block';
            
            // Agregar required solo a los campos de insumo
            document.getElementById('nombre_insumo').setAttribute('required', 'required');
            document.getElementById('cantidad').setAttribute('required', 'required');
        }
        
        // Llamar a mostrarEspecificaciones si ya hay un tipo seleccionado
        if (categoria === 'equipo' && tipoSelect && tipoSelect.value) {
            mostrarEspecificaciones();
        }
    }

    function mostrarEspecificaciones() {
        const tipoSelect = document.getElementById('tipo_equipo_id');
        if (!tipoSelect) return;
        
        const selectedOption = tipoSelect.options[tipoSelect.selectedIndex];
        const tipoNombre = selectedOption?.text || '';
        
        // Ocultar todos los bloques
        document.querySelectorAll('.bloque-especificaciones').forEach(div => div.style.display = 'none');
        
        // Mostrar bloque según tipo
        if (['Notebook','PC Escritorio','Servidor'].includes(tipoNombre)) {
            document.getElementById('bloqueNotebook').style.display = 'block';
        } else if (['Smartphone','Tablet'].includes(tipoNombre)) {
            document.getElementById('bloqueSmartphone').style.display = 'block';
        } else if (tipoNombre === 'Monitor') {
            document.getElementById('bloqueMonitor').style.display = 'block';
        } else if (tipoNombre === 'Proyector') {
            document.getElementById('bloqueProyector').style.display = 'block';
        } else if (tipoNombre === 'Impresora') {
            document.getElementById('bloqueImpresora').style.display = 'block';
        } else if (['Router','Switch','Access Point'].includes(tipoNombre)) {
            document.getElementById('bloqueRed').style.display = 'block';
        } else if (tipoNombre === 'Cámara Web') {
            document.getElementById('bloqueCamara').style.display = 'block';
        }

        // Siempre mostrar bloque de otros
        document.getElementById('bloqueOtros').style.display = 'block';
        document.getElementById('especificacionesTecnicas').style.display = 'block';
    }

    function resetForm() {
        // Ocultar todos los bloques dinámicos
        document.getElementById('camposEquipo').style.display = 'none';
        document.getElementById('camposInsumo').style.display = 'none';
        document.getElementById('bloqueTipo').style.display = 'none';
        document.getElementById('especificacionesTecnicas').style.display = 'none';
        
        // Restablecer checkboxes
        $('#toggleFacturas').prop('checked', false);
        $('#toggleGarantias').prop('checked', false);
        $('#listaFacturas').hide();
        $('#listaGarantias').hide();
        
        // Remover todos los atributos required excepto categoría
        document.querySelectorAll('input[required], select[required]').forEach(field => {
            if (field.id !== 'categoria') {
                field.removeAttribute('required');
            }
        });
    }

    // Llamar a filtrarTipos al cargar la página si hay valores antiguos
    document.addEventListener('DOMContentLoaded', function() {
        const categoria = "{{ old('categoria') }}";
        if (categoria) {
            filtrarTipos();
        }
    });
</script>
@endpush