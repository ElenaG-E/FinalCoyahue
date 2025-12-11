<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotificacionController;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Compartir notificaciones con todas las vistas
        view()->composer('*', function ($view) {
            if (Auth::check()) {
                try {
                    // Usar el método del controlador
                    $notificacionesController = new NotificacionController();
                    $notificaciones = $notificacionesController->obtenerTodasLasNotificaciones();
                    
                    $view->with('notificaciones', $notificaciones);
                    $view->with('notificaciones_count', count($notificaciones));
                } catch (\Exception $e) {
                    \Log::error('Error en View Composer de notificaciones: ' . $e->getMessage());
                    $view->with('notificaciones', []);
                    $view->with('notificaciones_count', 0);
                }
            }
        });
    }
    
    public function register()
    {
        // Registrar helper global para garantías
        if (!function_exists('formatearDuracionGarantia')) {
            function formatearDuracionGarantia($fechaCompra, $mesesGarantia) {
                try {
                    $fechaCompra = \Carbon\Carbon::parse($fechaCompra);
                    $vence = $fechaCompra->copy()->addMonths($mesesGarantia);
                    $diasRestantes = now()->diffInDays($vence, false);
                    
                    if ($diasRestantes < 0) {
                        return 'Vencida';
                    } elseif ($diasRestantes == 0) {
                        return 'Vence hoy';
                    } elseif ($diasRestantes <= 7) {
                        return "Vence en {$diasRestantes} día" . ($diasRestantes > 1 ? 's' : '');
                    } elseif ($diasRestantes <= 30) {
                        $semanas = ceil($diasRestantes / 7);
                        return "Vence en {$semanas} semana" . ($semanas > 1 ? 's' : '');
                    } else {
                        $meses = floor($diasRestantes / 30);
                        return "Vence en {$meses} mes" . ($meses > 1 ? 'es' : '');
                    }
                } catch (\Exception $e) {
                    return 'Error cálculo';
                }
            }
        }
    }
}