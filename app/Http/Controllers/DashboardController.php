<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\TipoEquipo;
use App\Models\EstadoEquipo;
use App\Models\Insumo;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\Usuario;
use App\Models\Asignacion;
use App\Models\AsignacionInsumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    /**
     * Muestra el dashboard principal con todos los KPIs, gráficos y estadísticas
     */
    public function index()
    {
        try {
            // Obtener el ID del estado "Baja"
            $estadoBajaId = EstadoEquipo::where('nombre', 'Baja')->value('id');

            // ========== KPIs PRINCIPALES ==========
            
            // Estadísticas de Equipos
            $totalEquipos = Equipo::where('estado_equipo_id', '!=', $estadoBajaId)->count();
            
            $enMantencion = Equipo::whereHas('estadoEquipo', function ($q) {
                $q->where('nombre', 'Mantención');
            })->where('estado_equipo_id', '!=', $estadoBajaId)->count();
            
            $disponibles = Equipo::whereHas('estadoEquipo', function ($q) {
                $q->where('nombre', 'Disponible');
            })->where('estado_equipo_id', '!=', $estadoBajaId)->count();
            
            $equiposAsignados = Equipo::whereHas('asignaciones', function ($q) {
                $q->whereNull('fecha_fin');
            })->where('estado_equipo_id', '!=', $estadoBajaId)->count();

            // Estadísticas de Insumos
            $totalInsumos = Insumo::where('estado_equipo_id', '!=', $estadoBajaId)->count();
            
            $insumosDisponibles = Insumo::where('cantidad', '>', 0)
                ->where('estado_equipo_id', '!=', $estadoBajaId)
                ->count();
            
            $insumosAsignados = DB::table('asignaciones_insumo')
                ->whereNull('fecha_fin')
                ->sum('cantidad');

            // Valor del Inventario
            $valorEquipos = Equipo::where('estado_equipo_id', '!=', $estadoBajaId)->sum('precio');
            $valorInsumos = Insumo::where('estado_equipo_id', '!=', $estadoBajaId)
                ->sum(DB::raw('precio * cantidad'));
            $valorTotal = $valorEquipos + $valorInsumos;

            // Actividad del Mes
            $equiposEsteMes = Equipo::where('estado_equipo_id', '!=', $estadoBajaId)
                ->whereMonth('fecha_registro', Carbon::now()->month)
                ->whereYear('fecha_registro', Carbon::now()->year)
                ->count();
            
            $insumosEsteMes = Insumo::where('estado_equipo_id', '!=', $estadoBajaId)
                ->whereMonth('fecha_registro', Carbon::now()->month)
                ->whereYear('fecha_registro', Carbon::now()->year)
                ->count();

            // ========== DATOS PARA GRÁFICOS ==========
            
            // Distribución de Equipos por Tipo (Top 10)
            $distribucionTipos = TipoEquipo::withCount(['equipos' => function($query) use ($estadoBajaId) {
                $query->where('estado_equipo_id', '!=', $estadoBajaId);
            }])
            ->having('equipos_count', '>', 0)
            ->orderBy('equipos_count', 'desc')
            ->limit(10)
            ->get();

            // Distribución de Equipos por Estado
            $distribucionEstados = EstadoEquipo::withCount(['equipos' => function($query) use ($estadoBajaId) {
                $query->where('estado_equipo_id', '!=', $estadoBajaId);
            }])
            ->orderBy('equipos_count', 'desc')
            ->get();

            // Distribución por Sucursal
            $equiposPorSucursal = Sucursal::withCount(['equipos' => function($query) use ($estadoBajaId) {
                $query->where('estado_equipo_id', '!=', $estadoBajaId);
            }])
            ->orderBy('equipos_count', 'desc')
            ->limit(6)
            ->get();

            $insumosPorSucursal = Sucursal::withCount(['insumos' => function($query) use ($estadoBajaId) {
                $query->where('estado_equipo_id', '!=', $estadoBajaId);
            }])
            ->orderBy('insumos_count', 'desc')
            ->limit(6)
            ->get();

            // ========== ACTIVIDAD RECIENTE ==========
            
            // Equipos recientemente agregados
            $equiposRecientes = Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal'])
                ->where('estado_equipo_id', '!=', $estadoBajaId)
                ->orderBy('fecha_registro', 'desc')
                ->take(8)
                ->get();

            // Insumos recientemente agregados
            $insumosRecientes = Insumo::with(['estadoEquipo', 'proveedor', 'sucursal'])
                ->where('estado_equipo_id', '!=', $estadoBajaId)
                ->orderBy('fecha_registro', 'desc')
                ->take(8)
                ->get();

            // Asignaciones recientes de equipos
            $asignacionesRecientesEquipos = Asignacion::with(['equipo.tipoEquipo', 'usuario'])
                ->whereNull('fecha_fin')
                ->orderBy('fecha_asignacion', 'desc')
                ->take(5)
                ->get();

            // Asignaciones recientes de insumos
            $asignacionesRecientesInsumos = AsignacionInsumo::with(['insumo', 'usuario'])
                ->whereNull('fecha_fin')
                ->orderBy('fecha_asignacion', 'desc')
                ->take(5)
                ->get();

            // ========== DATOS ADICIONALES ==========
            
            // Usuarios con más asignaciones
            $usuariosTop = Usuario::withCount(['asignaciones' => function($query) {
                $query->whereNull('fecha_fin');
            }])
            ->orderBy('asignaciones_count', 'desc')
            ->take(5)
            ->get();

            // Equipos con garantía activa
            $equiposConGarantia = $this->getEquiposConGarantiaActiva();

            // Conteo por tipos principales de equipos
            $tiposPrincipales = ['Notebook', 'PC Escritorio', 'Smartphone', 'Impresora', 'Monitor', 'Proyector'];
            $conteoTiposPrincipales = [];
            foreach ($tiposPrincipales as $tipo) {
                $conteoTiposPrincipales[$tipo] = Equipo::whereHas('tipoEquipo', function($q) use ($tipo) {
                    $q->where('nombre', $tipo);
                })->where('estado_equipo_id', '!=', $estadoBajaId)->count();
            }

            // Estadísticas por proveedor (top 5)
            $proveedoresTop = Proveedor::withCount(['equipos' => function($query) use ($estadoBajaId) {
                $query->where('estado_equipo_id', '!=', $estadoBajaId);
            }])
            ->orderBy('equipos_count', 'desc')
            ->take(5)
            ->get();

            return view('dashboard', compact(
                // KPIs principales
                'totalEquipos',
                'enMantencion',
                'disponibles',
                'equiposAsignados',
                'totalInsumos',
                'insumosDisponibles',
                'insumosAsignados',
                'valorTotal',
                'valorEquipos',
                'valorInsumos',
                'equiposEsteMes',
                'insumosEsteMes',
                
                // Datos para gráficos
                'distribucionTipos',
                'distribucionEstados',
                'equiposPorSucursal',
                'insumosPorSucursal',
                
                // Datos recientes
                'equiposRecientes',
                'insumosRecientes',
                'asignacionesRecientesEquipos',
                'asignacionesRecientesInsumos',
                
                // Datos adicionales
                'usuariosTop',
                'equiposConGarantia',
                'conteoTiposPrincipales',
                'proveedoresTop'
            ));

        } catch (\Exception $e) {
            Log::error('Error en DashboardController: ' . $e->getMessage());
            
            // En caso de error, retornar vista con datos básicos
            return view('dashboard', [
                'totalEquipos' => 0,
                'enMantencion' => 0,
                'disponibles' => 0,
                'equiposAsignados' => 0,
                'totalInsumos' => 0,
                'insumosDisponibles' => 0,
                'insumosAsignados' => 0,
                'valorTotal' => 0,
                'valorEquipos' => 0,
                'valorInsumos' => 0,
                'equiposEsteMes' => 0,
                'insumosEsteMes' => 0,
                'distribucionTipos' => collect(),
                'distribucionEstados' => collect(),
                'equiposPorSucursal' => collect(),
                'insumosPorSucursal' => collect(),
                'equiposRecientes' => collect(),
                'insumosRecientes' => collect(),
                'asignacionesRecientesEquipos' => collect(),
                'asignacionesRecientesInsumos' => collect(),
                'usuariosTop' => collect(),
                'equiposConGarantia' => 0,
                'conteoTiposPrincipales' => [],
                'proveedoresTop' => collect(),
            ])->with('error', 'Error al cargar los datos del dashboard.');
        }
    }

    /**
     * Obtiene el número de equipos con garantía activa
     */
    private function getEquiposConGarantiaActiva()
    {
        try {
            $estadoBajaId = EstadoEquipo::where('nombre', 'Baja')->value('id');
            
            $equipos = Equipo::with(['documentos' => function($query) {
                $query->where('tipo', 'garantia');
            }])
            ->whereHas('documentos', function($query) {
                $query->where('tipo', 'garantia');
            })
            ->where('estado_equipo_id', '!=', $estadoBajaId)
            ->whereNotNull('fecha_compra')
            ->get();

            $count = 0;
            foreach ($equipos as $equipo) {
                $garantia = $equipo->documentos->where('tipo', 'garantia')->first();
                if ($garantia && $equipo->fecha_compra) {
                    $fechaFin = Carbon::parse($equipo->fecha_compra)->addMonths($garantia->tiempo_garantia_meses);
                    if ($fechaFin->gt(Carbon::now())) {
                        $count++;
                    }
                }
            }

            return $count;
        } catch (\Exception $e) {
            Log::error('Error en getEquiposConGarantiaActiva: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Exporta datos del dashboard en diferentes formatos
     */
    public function exportar(Request $request)
    {
        try {
            $tipoReporte = $request->query('tipo', 'general');
            $formato = $request->query('formato', 'pdf');
            $estadoBajaId = EstadoEquipo::where('nombre', 'Baja')->value('id');

            // Datos comunes para todos los reportes
            $datosBase = [
                'metadata' => [
                    'titulo' => $this->getTituloReporte($tipoReporte),
                    'fecha_generacion' => now()->format('d/m/Y H:i:s'),
                    'usuario' => auth()->user()->nombre ?? 'Usuario',
                ]
            ];

            switch ($tipoReporte) {
                case 'equipos':
                    $datos = array_merge($datosBase, [
                        'equipos' => Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                        'total' => Equipo::where('estado_equipo_id', '!=', $estadoBajaId)->count(),
                        'total_valor' => Equipo::where('estado_equipo_id', '!=', $estadoBajaId)->sum('precio'),
                        'fechaTipo' => 'registro',
                    ]);
                    $vista = 'reportes.equipos_pdf';
                    break;

                case 'insumos':
                    $datos = array_merge($datosBase, [
                        'insumos' => Insumo::with(['estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                        'total' => Insumo::where('estado_equipo_id', '!=', $estadoBajaId)->count(),
                        'total_valor' => Insumo::where('estado_equipo_id', '!=', $estadoBajaId)
                            ->sum(DB::raw('precio * cantidad')),
                        'fechaTipo' => 'registro',
                    ]);
                    $vista = 'reportes.insumos_pdf';
                    break;

                case 'asignaciones':
                    $datos = array_merge($datosBase, [
                        'equipos' => Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal', 'asignaciones.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->has('asignaciones')
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                        'insumos' => Insumo::with(['estadoEquipo', 'proveedor', 'sucursal', 'asignaciones.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->has('asignaciones')
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                    ]);
                    $vista = 'reportes.asignaciones_pdf';
                    break;

                case 'sucursales':
                    $datos = array_merge($datosBase, [
                        'equipos' => Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('sucursal_id')
                            ->get(),
                        'insumos' => Insumo::with(['estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('sucursal_id')
                            ->get(),
                    ]);
                    $vista = 'reportes.sucursales_pdf';
                    break;

                case 'estadisticas':
                    $datos = array_merge($datosBase, [
                        'equipos' => Equipo::with(['tipoEquipo', 'estadoEquipo', 'sucursal'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->get(),
                        'insumos' => Insumo::with(['estadoEquipo', 'sucursal'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->get(),
                    ]);
                    $vista = 'reportes.estadisticas_pdf';
                    break;

                case 'mantencion':
                    $datos = array_merge($datosBase, [
                        'equipos' => Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->whereHas('estadoEquipo', function($q) {
                                $q->where('nombre', 'Mantención');
                            })
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                    ]);
                    $vista = 'reportes.mantenciones_pdf';
                    break;

                case 'general':
                default:
                    $datos = array_merge($datosBase, [
                        'equipos' => Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                        'insumos' => Insumo::with(['estadoEquipo', 'proveedor', 'sucursal', 'usuarioAsignado.usuario'])
                            ->where('estado_equipo_id', '!=', $estadoBajaId)
                            ->orderBy('fecha_registro', 'desc')
                            ->get(),
                    ]);
                    $vista = 'reportes.inventario_pdf';
                    break;
            }

            $filename = "reporte_" . strtolower(str_replace(' ', '_', $tipoReporte)) . "_" . now()->format('Ymd_His');

            if ($formato === 'pdf') {
                try {
                    // Usar la vista correcta según el tipo de reporte
                    $pdf = Pdf::loadView($vista, $datos)
                        ->setPaper('a4', 'landscape')
                        ->setOptions([
                            'defaultFont' => 'sans-serif',
                            'isHtml5ParserEnabled' => true,
                            'isRemoteEnabled' => true,
                            'chroot' => [public_path(), base_path('resources')],
                        ]);
                    
                    return $pdf->download($filename . '.pdf');
                } catch (\Exception $e) {
                    Log::error('Error generando PDF: ' . $e->getMessage());
                    return back()->with('error', 'Error al generar el reporte PDF: ' . $e->getMessage());
                }
            } elseif ($formato === 'excel' || $formato === 'csv') {
                return $this->exportarExcel($tipoReporte, $datos, $filename);
            } else {
                return back()->with('error', 'Formato de exportación no soportado.');
            }

        } catch (\Exception $e) {
            Log::error('Error en exportar reporte: ' . $e->getMessage());
            return back()->with('error', 'Error al generar el reporte: ' . $e->getMessage());
        }
    }

    /**
     * Obtiene el título del reporte según el tipo
     */
    private function getTituloReporte($tipo)
    {
        $titulos = [
            'general' => 'Reporte General de Inventario',
            'equipos' => 'Reporte de Equipos',
            'insumos' => 'Reporte de Insumos',
            'asignaciones' => 'Reporte de Asignaciones',
            'sucursales' => 'Reporte por Sucursales',
            'estadisticas' => 'Reporte de Estadísticas',
            'valor' => 'Reporte de Valor del Inventario',
            'mantencion' => 'Reporte de Equipos en Mantención',
        ];

        return $titulos[$tipo] ?? 'Reporte del Sistema';
    }

    /**
     * Exporta datos a formato Excel/CSV
     */
    private function exportarExcel($tipo, $datos, $filename)
    {
        try {
            $csvContent = '';
            
            switch ($tipo) {
                case 'equipos':
                    $csvContent = "ID,Tipo,Marca,Modelo,N° Serie,Precio,Estado,Sucursal,Usuario Asignado,Fecha Registro\n";
                    foreach ($datos['equipos'] as $equipo) {
                        $csvContent .= sprintf(
                            '%s,%s,%s,%s,%s,%s,%s,%s,%s,%s',
                            $equipo->id,
                            $equipo->tipoEquipo->nombre ?? 'N/A',
                            $equipo->marca,
                            $equipo->modelo,
                            $equipo->numero_serie,
                            number_format($equipo->precio, 0, ',', '.'),
                            $equipo->estadoEquipo->nombre ?? 'N/A',
                            $equipo->sucursal->nombre ?? 'N/A',
                            $equipo->usuarioAsignado?->usuario?->nombre ?? 'Sin asignar',
                            $equipo->fecha_registro
                        ) . "\n";
                    }
                    break;

                case 'insumos':
                    $csvContent = "ID,Nombre,Cantidad,Precio Unitario,Valor Total,Estado,Sucursal,Usuario Asignado,Fecha Registro\n";
                    foreach ($datos['insumos'] as $insumo) {
                        $valorTotal = $insumo->precio * $insumo->cantidad;
                        $csvContent .= sprintf(
                            '%s,%s,%s,%s,%s,%s,%s,%s,%s',
                            $insumo->id,
                            $insumo->nombre,
                            $insumo->cantidad,
                            number_format($insumo->precio, 0, ',', '.'),
                            number_format($valorTotal, 0, ',', '.'),
                            $insumo->estadoEquipo->nombre ?? 'N/A',
                            $insumo->sucursal->nombre ?? 'N/A',
                            $insumo->usuarioAsignado?->usuario?->nombre ?? 'Sin asignar',
                            $insumo->fecha_registro
                        ) . "\n";
                    }
                    break;

                case 'asignaciones':
                    $csvContent = "Tipo,Item,Usuario,Fecha Asignacion,Fecha Fin,Motivo,Estado\n";
                    
                    // Equipos
                    foreach ($datos['equipos'] as $equipo) {
                        foreach ($equipo->asignaciones as $asignacion) {
                            $csvContent .= sprintf(
                                'Equipo,%s %s,%s,%s,%s,%s,%s',
                                $equipo->marca,
                                $equipo->modelo,
                                $asignacion->usuario->nombre ?? 'N/A',
                                $asignacion->fecha_asignacion,
                                $asignacion->fecha_fin ?? 'ACTIVA',
                                $asignacion->motivo ?? 'Sin motivo',
                                $equipo->estadoEquipo->nombre ?? 'N/A'
                            ) . "\n";
                        }
                    }
                    
                    // Insumos
                    foreach ($datos['insumos'] as $insumo) {
                        foreach ($insumo->asignaciones as $asignacion) {
                            $csvContent .= sprintf(
                                'Insumo,%s (Cant: %s),%s,%s,%s,%s,%s',
                                $insumo->nombre,
                                $asignacion->cantidad,
                                $asignacion->usuario->nombre ?? 'N/A',
                                $asignacion->fecha_asignacion,
                                $asignacion->fecha_fin ?? 'ACTIVA',
                                $asignacion->motivo ?? 'Sin motivo',
                                $insumo->estadoEquipo->nombre ?? 'N/A'
                            ) . "\n";
                        }
                    }
                    break;

                case 'general':
                    $csvContent = "Categoria,ID,Nombre/Marca,Modelo/Cantidad,Precio,Estado,Sucursal,Fecha Registro\n";
                    
                    // Equipos
                    foreach ($datos['equipos'] as $equipo) {
                        $csvContent .= sprintf(
                            'Equipo,%s,%s,%s,%s,%s,%s,%s',
                            $equipo->id,
                            $equipo->marca,
                            $equipo->modelo,
                            number_format($equipo->precio, 0, ',', '.'),
                            $equipo->estadoEquipo->nombre ?? 'N/A',
                            $equipo->sucursal->nombre ?? 'N/A',
                            $equipo->fecha_registro
                        ) . "\n";
                    }
                    
                    // Insumos
                    foreach ($datos['insumos'] as $insumo) {
                        $csvContent .= sprintf(
                            'Insumo,%s,%s,%s,%s,%s,%s,%s',
                            $insumo->id,
                            $insumo->nombre,
                            $insumo->cantidad,
                            number_format($insumo->precio, 0, ',', '.'),
                            $insumo->estadoEquipo->nombre ?? 'N/A',
                            $insumo->sucursal->nombre ?? 'N/A',
                            $insumo->fecha_registro
                        ) . "\n";
                    }
                    break;

                case 'sucursales':
                    $csvContent = "Sucursal,Categoria,Item,Detalles,Estado,Usuario Asignado,Precio\n";
                    
                    // Combinar equipos e insumos
                    $inventory = $datos['equipos']->map(fn($e) => (object)[
                        'sucursal' => $e->sucursal->nombre ?? 'Sin Sucursal',
                        'categoria' => 'Equipo',
                        'item' => $e->marca . ' ' . $e->modelo,
                        'detalles' => 'S/N: ' . $e->numero_serie,
                        'estado' => $e->estadoEquipo->nombre ?? 'N/A',
                        'usuario' => $e->usuarioAsignado?->usuario?->nombre ?? 'Sin asignar',
                        'precio' => $e->precio,
                    ])->merge($datos['insumos']->map(fn($i) => (object)[
                        'sucursal' => $i->sucursal->nombre ?? 'Sin Sucursal',
                        'categoria' => 'Insumo',
                        'item' => $i->nombre,
                        'detalles' => 'Cantidad: ' . $i->cantidad,
                        'estado' => $i->estadoEquipo->nombre ?? 'N/A',
                        'usuario' => $i->usuarioAsignado?->usuario?->nombre ?? 'Sin asignar',
                        'precio' => $i->precio,
                    ]));
                    
                    foreach ($inventory as $item) {
                        $csvContent .= sprintf(
                            '%s,%s,%s,%s,%s,%s,%s',
                            $item->sucursal,
                            $item->categoria,
                            $item->item,
                            $item->detalles,
                            $item->estado,
                            $item->usuario,
                            number_format($item->precio, 0, ',', '.')
                        ) . "\n";
                    }
                    break;

                default:
                    $csvContent = "No hay datos para exportar en formato Excel.\n";
                    break;
            }

            $headers = [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ];

            return response($csvContent, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Error generando Excel: ' . $e->getMessage());
            
            // Retornar un CSV de error
            $errorContent = "Error al generar el reporte: " . $e->getMessage() . "\n";
            $headers = [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="error_' . $filename . '.csv"',
            ];
            
            return response($errorContent, 500, $headers);
        }
    }

    /**
     * API para obtener datos del dashboard (para AJAX)
     */
    public function apiDashboard(Request $request)
    {
        try {
            $estadoBajaId = EstadoEquipo::where('nombre', 'Baja')->value('id');
            
            $data = [
                'total_equipos' => Equipo::where('estado_equipo_id', '!=', $estadoBajaId)->count(),
                'total_insumos' => Insumo::where('estado_equipo_id', '!=', $estadoBajaId)->count(),
                'equipos_disponibles' => Equipo::whereHas('estadoEquipo', function ($q) {
                    $q->where('nombre', 'Disponible');
                })->where('estado_equipo_id', '!=', $estadoBajaId)->count(),
                'equipos_asignados' => Equipo::whereHas('asignaciones', function ($q) {
                    $q->whereNull('fecha_fin');
                })->where('estado_equipo_id', '!=', $estadoBajaId)->count(),
                'valor_total' => Equipo::where('estado_equipo_id', '!=', $estadoBajaId)->sum('precio') +
                    Insumo::where('estado_equipo_id', '!=', $estadoBajaId)
                        ->sum(DB::raw('precio * cantidad')),
                'timestamp' => now()->toISOString(),
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Error en apiDashboard: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos del dashboard'
            ], 500);
        }
    }

    /**
     * Obtiene datos filtrados para reportes avanzados
     */
    private function obtenerDatosFiltrados(Request $request)
    {
        try {
            $estadoBajaId = EstadoEquipo::where('nombre', 'Baja')->value('id');
            
            // Base queries
            $equiposQuery = Equipo::with(['tipoEquipo', 'estadoEquipo', 'proveedor', 'sucursal'])
                ->where('estado_equipo_id', '!=', $estadoBajaId);

            $insumosQuery = Insumo::with(['estadoEquipo', 'proveedor', 'sucursal'])
                ->where('estado_equipo_id', '!=', $estadoBajaId);

            // Aplicar filtros si existen
            if ($request->filled('tipo') && $request->tipo !== 'todos') {
                $equiposQuery->whereHas('tipoEquipo', function($q) use ($request) {
                    $q->where('nombre', $request->tipo);
                });
            }

            if ($request->filled('estado') && $request->estado !== 'todos') {
                $equiposQuery->whereHas('estadoEquipo', function($q) use ($request) {
                    $q->where('nombre', $request->estado);
                });
                $insumosQuery->whereHas('estadoEquipo', function($q) use ($request) {
                    $q->where('nombre', $request->estado);
                });
            }

            if ($request->filled('sucursal') && $request->sucursal !== 'todas') {
                $equiposQuery->whereHas('sucursal', function($q) use ($request) {
                    $q->where('nombre', $request->sucursal);
                });
                $insumosQuery->whereHas('sucursal', function($q) use ($request) {
                    $q->where('nombre', $request->sucursal);
                });
            }

            if ($request->filled('fecha_desde')) {
                $equiposQuery->whereDate('fecha_registro', '>=', $request->fecha_desde);
                $insumosQuery->whereDate('fecha_registro', '>=', $request->fecha_desde);
            }

            if ($request->filled('fecha_hasta')) {
                $equiposQuery->whereDate('fecha_registro', '<=', $request->fecha_hasta);
                $insumosQuery->whereDate('fecha_registro', '<=', $request->fecha_hasta);
            }

            return [
                'equipos' => $equiposQuery->get(),
                'insumos' => $insumosQuery->get(),
                'tipoReporte' => $request->get('tipo_reporte', 'general'),
                'fecha' => now()->format('d/m/Y H:i'),
                'filtros' => [
                    'tipo' => $request->tipo ?? 'todos',
                    'estado' => $request->estado ?? 'todos',
                    'sucursal' => $request->sucursal ?? 'todas',
                    'fecha_desde' => $request->fecha_desde ?? null,
                    'fecha_hasta' => $request->fecha_hasta ?? null,
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Error en obtenerDatosFiltrados: ' . $e->getMessage());
            return [
                'equipos' => collect(),
                'insumos' => collect(),
                'tipoReporte' => 'general',
                'fecha' => now()->format('d/m/Y H:i'),
                'filtros' => []
            ];
        }
    }
}