<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class NotificacionController extends Controller
{
    /**
     * Limpiar todas las notificaciones (versión corregida)
     */
    public function limpiarTodasNotificaciones(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no autenticado'
            ], 401);
        }

        try {
            $tipo = $request->get('tipo', 'todas');
            $notificacionId = $request->get('notificacion_id');
            
            Log::info('Limpiando notificaciones', [
                'tipo' => $tipo,
                'notificacion_id' => $notificacionId,
                'usuario' => Auth::id()
            ]);
            
            // Si se envía un ID específico, marcar solo esa notificación
            if ($notificacionId) {
                Log::info('Marcando notificación específica como leída: ' . $notificacionId);
                
                if (str_starts_with($notificacionId, 'garantia_')) {
                    $garantiasLeidas = Session::get('garantias_leidas', []);
                    if (!in_array($notificacionId, $garantiasLeidas)) {
                        $garantiasLeidas[] = $notificacionId;
                        Session::put('garantias_leidas', $garantiasLeidas);
                        Log::info('Garantía marcada como leída: ' . $notificacionId);
                    }
                } elseif (str_starts_with($notificacionId, 'mantencion_')) {
                    $mantencionesLeidas = Session::get('mantenciones_leidas', []);
                    if (!in_array($notificacionId, $mantencionesLeidas)) {
                        $mantencionesLeidas[] = $notificacionId;
                        Session::put('mantenciones_leidas', $mantencionesLeidas);
                        Log::info('Mantención marcada como leída: ' . $notificacionId);
                    }
                }
                
                Session::save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Notificación marcada como leída',
                    'notificacion_id' => $notificacionId
                ]);
            }
            
            // Limpiar TODAS las notificaciones
            if ($tipo === 'todas') {
                Log::info('Limpiando TODAS las notificaciones');
                
                // 1. Obtener todas las garantías actuales y marcarlas como leídas
                $garantias = $this->obtenerTodasLasGarantias();
                $garantiasIds = [];
                foreach ($garantias as $garantia) {
                    if (isset($garantia['identificador'])) {
                        $garantiasIds[] = $garantia['identificador'];
                    }
                }
                
                // 2. Obtener todas las mantenciónes actuales y marcarlas como leídas
                $mantenciones = $this->obtenerTodasLasMantenciones();
                $mantencionesIds = [];
                foreach ($mantenciones as $mantencion) {
                    if (isset($mantencion['identificador'])) {
                        $mantencionesIds[] = $mantencion['identificador'];
                    }
                }
                
                // 3. Guardar en sesión
                if (!empty($garantiasIds)) {
                    Session::put('garantias_leidas', array_unique($garantiasIds));
                    Log::info('Garantías marcadas como leídas: ' . count($garantiasIds));
                }
                
                if (!empty($mantencionesIds)) {
                    Session::put('mantenciones_leidas', array_unique($mantencionesIds));
                    Log::info('Mantenciones marcadas como leídas: ' . count($mantencionesIds));
                }
                
                // 4. Limpiar notificaciones de sesión
                Session::forget('notificaciones');
                Session::forget('notificaciones_asignaciones');
                
                Session::save();
                
                Log::info('Todas las notificaciones limpiadas correctamente');
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Notificaciones limpiadas correctamente',
                'tipo' => $tipo
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error limpiando notificaciones: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al limpiar notificaciones: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Obtener todas las garantías (sin filtrar por leídas)
     */
    private function obtenerTodasLasGarantias()
    {
        try {
            $notificaciones = [];
            $hoy = Carbon::now();
            
            $equipos = Equipo::with(['documentos' => function($query) {
                $query->where('tipo', 'garantia');
            }])
            ->whereNotNull('fecha_compra')
            ->whereHas('documentos', function($query) {
                $query->where('tipo', 'garantia');
            })
            ->get();
            
            foreach ($equipos as $equipo) {
                $garantia = $equipo->documentos->where('tipo', 'garantia')->first();
                if ($garantia && $equipo->fecha_compra) {
                    $fechaFin = Carbon::parse($equipo->fecha_compra)->addMonths($garantia->tiempo_garantia_meses);
                    $diasRestantes = $hoy->diffInDays($fechaFin, false);
                    
                    if ($diasRestantes >= 0 && $diasRestantes <= 30) {
                        $diasEnteros = (int) floor($diasRestantes);
                        
                        $notificaciones[] = [
                            'mensaje' => "⚠️ La garantía del equipo {$equipo->marca} {$equipo->modelo} (EQ{$equipo->id}) vence en {$diasEnteros} días",
                            'prioridad' => $diasEnteros <= 7 ? 'alta' : 'media',
                            'url' => route('inventario.equipo', $equipo->id),
                            'tipo' => 'garantia',
                            'equipo_id' => $equipo->id,
                            'fecha' => $fechaFin->format('d/m/Y'),
                            'fecha_timestamp' => $fechaFin->toDateTimeString(),
                            'dias_restantes' => $diasEnteros,
                            'identificador' => 'garantia_' . $equipo->id . '_' . $fechaFin->format('Ymd'),
                        ];
                    }
                }
            }
            
            return $notificaciones;
            
        } catch (\Exception $e) {
            Log::error('Error obteniendo todas las garantías: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtener todas las mantenciónes (sin filtrar por leídas)
     */
    private function obtenerTodasLasMantenciones()
    {
        try {
            $equipos = Equipo::with(['tipoEquipo', 'estadoEquipo'])
                ->whereHas('estadoEquipo', function($query) {
                    $query->where('nombre', 'Mantención');
                })
                ->get();
            
            $notificaciones = [];
            foreach ($equipos as $equipo) {
                $notificaciones[] = [
                    'mensaje' => "🔧 Equipo {$equipo->marca} {$equipo->modelo} (EQ{$equipo->id}) está en mantención",
                    'prioridad' => 'media',
                    'url' => route('inventario.equipo', $equipo->id),
                    'tipo' => 'mantencion',
                    'equipo_id' => $equipo->id,
                    'fecha' => now()->format('d/m/Y'),
                    'fecha_timestamp' => now()->toDateTimeString(),
                    'identificador' => 'mantencion_' . $equipo->id,
                ];
            }
            
            return $notificaciones;
            
        } catch (\Exception $e) {
            Log::error('Error obteniendo todas las mantenciónes: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Método para que AppServiceProvider obtenga notificaciones
     */
    public function obtenerTodasLasNotificaciones()
    {
        $notificaciones = [];
        
        try {
            // 1. Notificaciones de sesión
            $notificacionesSesion = Session::get('notificaciones', []);
            $notificacionesAsignaciones = Session::get('notificaciones_asignaciones', []);
            
            foreach ($notificacionesAsignaciones as $notif) {
                if (!isset($notif['identificador'])) {
                    $notif['identificador'] = 'asignacion_' . md5($notif['mensaje'] . ($notif['fecha'] ?? ''));
                }
                $notificacionesSesion[] = $notif;
            }
            
            $notificaciones = array_merge($notificaciones, $notificacionesSesion);
            
            // 2. Garantías por vencer (filtrar las leídas)
            $garantias = $this->obtenerTodasLasGarantias();
            $garantiasLeidas = Session::get('garantias_leidas', []);
            
            $garantiasFiltradas = array_filter($garantias, function($garantia) use ($garantiasLeidas) {
                $idGarantia = $garantia['identificador'] ?? '';
                return !in_array($idGarantia, $garantiasLeidas);
            });
            
            $notificaciones = array_merge($notificaciones, $garantiasFiltradas);
            
            // 3. Equipos en mantención (filtrar las leídas)
            $mantenciones = $this->obtenerTodasLasMantenciones();
            $mantencionesLeidas = Session::get('mantenciones_leidas', []);
            
            $mantencionesFiltradas = array_filter($mantenciones, function($mant) use ($mantencionesLeidas) {
                $idMantencion = $mant['identificador'] ?? '';
                return !in_array($idMantencion, $mantencionesLeidas);
            });
            
            $notificaciones = array_merge($notificaciones, $mantencionesFiltradas);
            
            // Ordenar
            usort($notificaciones, function($a, $b) {
                $prioridades = ['urgente' => 4, 'alta' => 3, 'media' => 2, 'baja' => 1];
                $prioA = $prioridades[$a['prioridad'] ?? 'baja'] ?? 0;
                $prioB = $prioridades[$b['prioridad'] ?? 'baja'] ?? 0;
                
                if ($prioA !== $prioB) {
                    return $prioB - $prioA;
                }
                
                $fechaA = strtotime($a['fecha_timestamp'] ?? 0);
                $fechaB = strtotime($b['fecha_timestamp'] ?? 0);
                return $fechaB - $fechaA;
            });
            
        } catch (\Exception $e) {
            Log::error('Error obteniendo notificaciones: ' . $e->getMessage());
        }
        
        return $notificaciones;
    }
}