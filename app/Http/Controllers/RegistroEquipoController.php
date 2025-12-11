<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EspecificacionTecnica;
use App\Models\TipoEquipo;
use App\Models\Proveedor;
use App\Models\EstadoEquipo;
use App\Models\Documento;
use App\Models\DocumentoEquipo;
use App\Models\Insumo;
use App\Models\Sucursal;
use App\Models\Usuario;
use App\Models\Asignacion;
use App\Models\AsignacionInsumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Log;

class RegistroEquipoController extends Controller
{
    /* ================================================
     *                 MÉTODOS AUXILIARES
     * ================================================ */

    public function autocompleteInsumos(Request $request)
    {
        $termino = $request->get('term');

        $resultados = Insumo::where('nombre', 'LIKE', '%' . $termino . '%')
            ->select('nombre')
            ->distinct()
            ->take(10)
            ->get()
            ->pluck('nombre');

        return response()->json($resultados);
    }

    public function create()
    {
        $tipos             = TipoEquipo::all();
        $proveedores       = Proveedor::all();
        $estados           = EstadoEquipo::all();
        $facturas          = Documento::where('tipo', 'factura')->get();
        $garantias         = Documento::where('tipo', 'garantia')->get();
        $insumosExistentes = Insumo::select('nombre')->distinct()->get();
        $sucursales        = Sucursal::all();
        $usuarios          = Usuario::all();

        return view('registro_equipo', compact(
            'tipos',
            'proveedores',
            'estados',
            'facturas',
            'garantias',
            'insumosExistentes',
            'sucursales',
            'usuarios'
        ));
    }

    public function edit($id)
    {
        $equipo = Equipo::with(['tipoEquipo', 'proveedor', 'estadoEquipo', 'sucursal', 'especificacionesTecnicas', 'documentos'])
                       ->findOrFail($id);

        $tipos       = TipoEquipo::all();
        $proveedores = Proveedor::all();
        $estados     = EstadoEquipo::all();
        $sucursales  = Sucursal::all();
        $usuarios    = Usuario::all();
        
        $documentosAsociados = $equipo->documentos;

        return view('editar_equipo', compact(
            'equipo',
            'tipos',
            'proveedores',
            'estados',
            'sucursales',
            'usuarios',
            'documentosAsociados'
        ));
    }

    /* ================================================
     *                 ELIMINACIÓN
     * ================================================ */

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'password_confirm' => 'required|string',
        ]);

        if (!Hash::check($request->password_confirm, auth()->user()->password)) {
            return redirect()->route('inventario')
                ->withErrors(['password_confirm' => 'La contraseña ingresada no es correcta']);
        }

        $model = Equipo::find($id) ?? Insumo::find($id);

        if (!$model) {
            return redirect()->route('inventario')->with('error', 'Item no encontrado.');
        }

        $model->delete();

        return redirect()->route('inventario')->with('success', 'Item eliminado correctamente.');
    }

    /* ================================================
     *                 ACTUALIZACIÓN
     * ================================================ */

    public function update(Request $request, $id)
    {
        if ($request->categoria === 'insumo') {
            return $this->updateInsumo($request, $id);
        } else {
            return $this->updateEquipo($request, $id);
        }
    }

    private function updateInsumo(Request $request, $id)
    {
        $insumo = Insumo::findOrFail($id);
        $oldSucursal = $insumo->sucursal_id;

        $request->validate([
            'nombre'            => 'nullable|string|max:255',
            'cantidad'          => 'nullable|integer|min:0',
            'estado_equipo_id'  => 'nullable|exists:estados_equipo,id',
            'proveedor_id'      => 'nullable|exists:proveedores,id',
            'sucursal_id'       => 'nullable|exists:sucursales,id',
            'precio'            => 'nullable|numeric|min:0',
            'usuario_id'        => 'nullable|exists:usuarios,id',
            'cantidad_asignada' => 'nullable|integer|min:1',
            'motivo'            => 'nullable|string|max:255',
        ]);

        $insumo->update($request->only([
            'nombre',
            'cantidad',
            'estado_equipo_id',
            'proveedor_id',
            'sucursal_id',
            'precio',
        ]));

        if ($request->filled('sucursal_id') && $oldSucursal != $request->sucursal_id) {
            $sucursalNombre = Sucursal::find($request->sucursal_id)?->nombre ?? 'N/A';
            $insumo->registrarMovimiento('Cambio de Sucursal', 'Sucursal cambiada a: ' . $sucursalNombre);
        }

        if ($request->filled('usuario_id')) {
            AsignacionInsumo::where('insumo_id', $insumo->id)->whereNull('fecha_fin')->update(['fecha_fin' => now()]);

            AsignacionInsumo::create([
                'insumo_id'        => $insumo->id,
                'usuario_id'       => $request->usuario_id,
                'cantidad'         => $request->cantidad_asignada ?? 1,
                'fecha_asignacion' => now(),
                'motivo'           => $request->motivo ?? 'Cambio de Usuario',
            ]);
        } else {
            AsignacionInsumo::where('insumo_id', $insumo->id)
                ->whereNull('fecha_fin')
                ->update([
                    'fecha_fin' => now(),
                    'motivo'    => $request->motivo ?? 'Desasignación de usuario'
                ]);
        }

        return redirect()->route('inventario.insumo', $insumo->id)
                         ->with('success', 'Insumo actualizado correctamente.');
    }

    private function updateEquipo(Request $request, $id)
    {
        $equipo = Equipo::findOrFail($id);
        $oldSucursal = $equipo->sucursal_id;

        $request->validate([
            'marca'            => 'nullable|string|max:100',
            'modelo'           => 'nullable|string|max:100',
            'numero_serie'     => 'nullable|string|max:100|unique:equipos,numero_serie,' . $equipo->id,
            'estado_equipo_id' => 'nullable|exists:estados_equipo,id',
            'proveedor_id'     => 'nullable|exists:proveedores,id',
            'sucursal_id'      => 'nullable|exists:sucursales,id',
            'precio'           => 'nullable|numeric|min:0',
            'usuario_id'       => 'nullable|exists:usuarios,id',
            'motivo'           => 'nullable|string|max:255',
        ]);

        $equipo->update($request->only([
            'marca',
            'modelo',
            'numero_serie',
            'estado_equipo_id',
            'proveedor_id',
            'sucursal_id',
            'precio',
        ]));

        if ($request->filled('sucursal_id') && $oldSucursal != $request->sucursal_id) {
            $sucursalNombre = Sucursal::find($request->sucursal_id)?->nombre ?? 'N/A';
            $equipo->registrarMovimiento('Cambio de Sucursal', 'Sucursal cambiada a: ' . $sucursalNombre);
        }

        if ($request->estado_equipo_id == 4) {
            $equipo->registrarMovimiento('Baja', 'Equipo dado de baja');
        }

        if ($request->filled('usuario_id')) {
            Asignacion::where('equipo_id', $equipo->id)->whereNull('fecha_fin')->update(['fecha_fin' => now()]);

            Asignacion::create([
                'equipo_id'        => $equipo->id,
                'usuario_id'       => $request->usuario_id,
                'fecha_asignacion' => now(),
                'motivo'           => $request->motivo ?? 'Cambio de Usuario',
            ]);
        } else {
            Asignacion::where('equipo_id', $equipo->id)
                ->whereNull('fecha_fin')
                ->update([
                    'fecha_fin' => now(),
                    'motivo'    => $request->motivo ?? 'Desasignación de usuario'
                ]);
        }

        return redirect()->route('inventario.equipo', $equipo->id)
                         ->with('success', 'Equipo actualizado correctamente.');
    }

    /* ================================================
     *                 REGISTRO (STORE)
     * ================================================ */

    public function store(Request $request)
    {
        Log::info('=== INICIO REGISTRO ===');
        Log::info('Categoría seleccionada: ' . $request->categoria);

        if ($request->categoria === 'equipo') {
            return $this->storeEquipo($request);
        } elseif ($request->categoria === 'insumo') {
            return $this->storeInsumo($request);
        }
        
        return redirect()->route('registro_equipo.create')->with('error', 'Debe seleccionar una categoría válida.');
    }

    public function storeInsumo(Request $request)
    {
        return $this->storeInsumoData($request);
    }

    private function storeEquipo(Request $request)
    {
        Log::info('=== REGISTRO DE EQUIPO ===');
        Log::info('Datos recibidos:', $request->all());

        $validated = $request->validate([
            'tipo_equipo_id'    => 'required|exists:tipos_equipo,id',
            'proveedor_id'      => 'nullable|exists:proveedores,id',
            'estado_equipo_id'  => 'nullable|exists:estados_equipo,id',
            'sucursal_id'       => 'nullable|exists:sucursales,id',
            'marca'             => 'nullable|string|max:100',
            'modelo'            => 'nullable|string|max:100',
            'numero_serie'      => 'nullable|string|max:100|unique:equipos,numero_serie',
            'precio_equipo'     => 'nullable|numeric|min:0',
            'fecha_compra'      => 'nullable|date',
            'fecha_registro'    => 'nullable|date',
            'usuario_id_equipo' => 'nullable|exists:usuarios,id',
            'motivo_equipo'     => 'nullable|string|max:255',
            'documentos_factura.*'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'documentos_garantia.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $estadoDisponibleId = EstadoEquipo::where('nombre','Disponible')->first()->id ?? 1;

        $equipo = Equipo::create([
            'tipo_equipo_id'   => $validated['tipo_equipo_id'],
            'proveedor_id'     => $validated['proveedor_id'] ?? null,
            'estado_equipo_id' => $validated['estado_equipo_id'] ?? $estadoDisponibleId,
            'sucursal_id'      => $validated['sucursal_id'] ?? null,
            'marca'            => $validated['marca'] ?? null,
            'modelo'           => $validated['modelo'] ?? null,
            'numero_serie'     => $validated['numero_serie'] ?? null,
            'precio'           => $request->precio_equipo ?? 0,
            'fecha_compra'     => $validated['fecha_compra'] ?? null,
            'fecha_registro'   => $validated['fecha_registro'] ?? now(),
            'qr_code'          => null,
            'qr_imagen'        => null,
        ]);

        Log::info('Equipo creado con ID: ' . $equipo->id);
        Log::info('Usuario ID a asignar (equipo): ' . $request->usuario_id_equipo);

        // ✅ Generar QR
        $qrUrl = route('inventario.equipo', $equipo->id);
        $qrImageSrc = $this->generarYGuardarQR($equipo, $qrUrl);
        
        // ✅ Registrar movimiento
        $equipo->registrarMovimiento('Registro de Equipo', 'Equipo creado en el sistema');

        // ✅ Asignar usuario si existe
        if ($request->filled('usuario_id_equipo') && $request->usuario_id_equipo != '') {
            Log::info('Creando asignación para usuario ID: ' . $request->usuario_id_equipo);
            
            Asignacion::create([
                'equipo_id'        => $equipo->id,
                'usuario_id'       => $request->usuario_id_equipo,
                'fecha_asignacion' => now(),
                'motivo'           => $request->motivo_equipo ?? 'Asignación inicial',
            ]);
            
            Log::info('Asignación creada exitosamente');
        } else {
            Log::info('No se asignó usuario al equipo');
        }

        // ✅ Especificaciones técnicas
        $this->guardarEspecificacionesTecnicas($request, $equipo);

        // ✅ Documentos
        $this->procesarDocumentos($request, $equipo, 'equipo');

        Log::info('=== FIN REGISTRO DE EQUIPO ===');

        return redirect()->route('registro_equipo.create')
                         ->with('success', 'Equipo registrado correctamente.')
                         ->with('equipo_id', $equipo->id)
                         ->with('qr_url', $qrUrl)
                         ->with('qr_imagen', $qrImageSrc)
                         ->with('qr_generado', true);
    }

    private function storeInsumoData(Request $request)
    {
        Log::info('=== REGISTRO DE INSUMO ===');

        $request->validate([
            'nombre_insumo'     => 'required|string|max:255',
            'cantidad'          => 'required|integer|min:1',
            'estado_equipo_id'  => 'nullable|exists:estados_equipo,id',
            'proveedor_id'      => 'nullable|exists:proveedores,id',
            'sucursal_id'       => 'nullable|exists:sucursales,id',
            'precio'            => 'nullable|numeric|min:0',
            'fecha_compra'      => 'nullable|date',
            'fecha_registro'    => 'nullable|date',
            'usuario_id_insumo' => 'nullable|exists:usuarios,id',
            'cantidad_asignada' => 'nullable|integer|min:1',
            'motivo_insumo'     => 'nullable|string|max:255',
            'documentos_factura.*'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'documentos_garantia.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $estadoDisponibleId = EstadoEquipo::where('nombre','Disponible')->first()->id ?? 1;

        $insumo = Insumo::create([
            'nombre'           => $request->nombre_insumo,
            'cantidad'         => $request->cantidad,
            'estado_equipo_id' => $request->estado_equipo_id ?? $estadoDisponibleId,
            'proveedor_id'     => $request->proveedor_id,
            'sucursal_id'      => $request->sucursal_id,
            'precio'           => $request->precio ?? 0,
            'fecha_compra'     => $request->fecha_compra,
            'fecha_registro'   => $request->fecha_registro ?? now(),
        ]);

        Log::info('Insumo creado con ID: ' . $insumo->id);
        Log::info('Usuario ID a asignar (insumo): ' . $request->usuario_id_insumo);

        $insumo->registrarMovimiento('Registro de Insumo', 'Insumo creado en el sistema');

        if ($request->filled('usuario_id_insumo') && $request->usuario_id_insumo != '') {
            Log::info('Creando asignación de insumo para usuario ID: ' . $request->usuario_id_insumo);
            
            AsignacionInsumo::create([
                'insumo_id'        => $insumo->id,
                'usuario_id'       => $request->usuario_id_insumo,
                'cantidad'         => $request->cantidad_asignada ?? 1,
                'fecha_asignacion' => now(),
                'motivo'           => $request->motivo_insumo ?? 'Asignación inicial',
            ]);
        }

        $this->procesarDocumentos($request, $insumo, 'insumo');

        return redirect()->route('registro_equipo.create')
                         ->with('success', 'Insumo registrado correctamente.');
    }

    /* ================================================
     *                 MÉTODOS PRIVADOS AUXILIARES
     * ================================================ */

    private function generarYGuardarQR($equipo, $qrUrl)
{
    try {
        // Generar QR como base64
        $qrCode = QrCode::format('png')
            ->size(250)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($qrUrl);
        
        // Convertir a base64
        $qrBase64 = base64_encode($qrCode);
        
        // Guardar en la base de datos
        $equipo->update([
            'qr_code' => $qrUrl,
            'qr_imagen' => $qrBase64
        ]);
        
        // Retornar la URL base64 para mostrar inmediatamente
        return 'data:image/png;base64,' . $qrBase64;
        
        Log::info('QR generado exitosamente para equipo ID: ' . $equipo->id);
        
    } catch (\Exception $e) {
        Log::error("Error generando QR para equipo {$equipo->id}: " . $e->getMessage());
        
        // Fallback simple
        $equipo->update(['qr_code' => $qrUrl]);
        return "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qrUrl) . "&format=png&margin=10";
    }
}

    private function guardarEspecificacionesTecnicas(Request $request, $equipo)
    {
        $especificacionesData = [];
        $campos = (new EspecificacionTecnica)->getFillable();
        
        foreach ($campos as $campo) {
            if ($campo !== 'equipo_id' && $request->has($campo) && !empty($request->$campo)) {
                $especificacionesData[$campo] = $request->$campo;
            }
        }
        
        if (!empty($especificacionesData)) {
            $especificacionesData['equipo_id'] = $equipo->id;
            EspecificacionTecnica::create($especificacionesData);
        }
    }

    protected function procesarDocumentos(Request $request, $model, $tipoModelo)
    {
        // Procesar facturas subidas
        if ($request->hasFile('documentos_factura')) {
            foreach ($request->file('documentos_factura') as $archivo) {
                if ($archivo->isValid()) {
                    $nombreArchivo = $archivo->getClientOriginalName();
                    $ruta = $archivo->store('documentos', 'public');
                    
                    $documento = Documento::create([
                        'nombre_archivo'    => $nombreArchivo,
                        'ruta_s3'           => $ruta,
                        'clave_s3'          => basename($ruta),
                        'tipo'              => 'factura',
                        'mime_type'         => $archivo->getMimeType(),
                        'tamaño_bytes'      => $archivo->getSize(),
                        'fecha_subida'      => now(),
                        'usuario_id'        => auth()->id(),
                    ]);

                    DocumentoEquipo::create([
                        'documento_id' => $documento->id,
                        'equipo_id'    => $tipoModelo === 'equipo' ? $model->id : null,
                        'insumo_id'    => $tipoModelo === 'insumo' ? $model->id : null,
                    ]);
                }
            }
        }

        // Procesar garantías subidas
        if ($request->hasFile('documentos_garantia')) {
            foreach ($request->file('documentos_garantia') as $archivo) {
                if ($archivo->isValid()) {
                    $nombreArchivo = $archivo->getClientOriginalName();
                    $ruta = $archivo->store('documentos', 'public');

                    $documento = Documento::create([
                        'nombre_archivo'    => $nombreArchivo,
                        'ruta_s3'           => $ruta,
                        'clave_s3'          => basename($ruta),
                        'tipo'              => 'garantia',
                        'mime_type'         => $archivo->getMimeType(),
                        'tamaño_bytes'      => $archivo->getSize(),
                        'fecha_subida'      => now(),
                        'usuario_id'        => auth()->id(),
                        'tiempo_garantia_meses' => $request->tiempo_garantia_meses ?? null,
                    ]);

                    DocumentoEquipo::create([
                        'documento_id' => $documento->id,
                        'equipo_id'    => $tipoModelo === 'equipo' ? $model->id : null,
                        'insumo_id'    => $tipoModelo === 'insumo' ? $model->id : null,
                    ]);
                }
            }
        }

        // Asociar documentos existentes
        if ($request->filled('factura_ids')) {
            foreach ($request->factura_ids as $documentoId) {
                DocumentoEquipo::create([
                    'documento_id' => $documentoId,
                    'equipo_id'    => $tipoModelo === 'equipo' ? $model->id : null,
                    'insumo_id'    => $tipoModelo === 'insumo' ? $model->id : null,
                ]);
            }
        }

        if ($request->filled('garantia_ids')) {
            foreach ($request->garantia_ids as $documentoId) {
                DocumentoEquipo::create([
                    'documento_id' => $documentoId,
                    'equipo_id'    => $tipoModelo === 'equipo' ? $model->id : null,
                    'insumo_id'    => $tipoModelo === 'insumo' ? $model->id : null,
                ]);
            }
        }
    }

    /* ================================================
     *                 MÉTODOS ADICIONALES
     * ================================================ */

    public function descargarDocumento($id)
    {
        $documento = Documento::findOrFail($id);
        
        if (!Storage::disk('public')->exists($documento->ruta_s3)) {
            return back()->with('error', 'El archivo no se encontró en el servidor.');
        }
        
        $nombreDescarga = $documento->tipo . '-' . $documento->nombre_archivo;

        return Storage::disk('public')->download($documento->ruta_s3, $nombreDescarga);
    }

    public function regenerarQRs()
    {
        $equipos = Equipo::all();
        $actualizados = 0;
        $errores = [];
        
        foreach ($equipos as $equipo) {
            try {
                $qrUrl = route('inventario.equipo', $equipo->id);
                
                $qrCode = QrCode::format('png')
                    ->size(250)
                    ->margin(2)
                    ->errorCorrection('H')
                    ->generate($qrUrl);
                
                $qrBase64 = base64_encode($qrCode);
                
                $equipo->update([
                    'qr_code' => $qrUrl,
                    'qr_imagen' => $qrBase64
                ]);
                
                $actualizados++;
            } catch (\Exception $e) {
                $errores[] = "Equipo ID {$equipo->id}: {$e->getMessage()}";
                Log::error("Error generando QR para equipo {$equipo->id}: " . $e->getMessage());
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Se regeneraron {$actualizados} códigos QR correctamente",
            'total' => $equipos->count(),
            'actualizados' => $actualizados,
            'errores' => $errores
        ]);
    }
}