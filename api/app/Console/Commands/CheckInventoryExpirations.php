<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LabInventory;
use App\Models\LabInventoryAlertEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\LabInventoryAlert;
use Carbon\Carbon;

class CheckInventoryExpirations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-expirations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica inventario próximo a vencer y envía alertas por correo';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $alertEmails = LabInventoryAlertEmail::where('activo', true)->pluck('email')->toArray();
        
        if (count($alertEmails) === 0) {
            $this->info('No hay correos de alerta configurados o activos.');
            return;
        }

        $items = LabInventory::whereNotNull('fecha_vencimiento')->get();
        $count = 0;

        foreach ($items as $item) {
            $fechaVencimiento = Carbon::parse($item->fecha_vencimiento)->startOfDay();
            $hoy = now()->startOfDay();
            
            $diffInDays = $hoy->diffInDays($fechaVencimiento, false);

            // Solo enviamos alerta en días clave para no hacer spam diario
            if (in_array($diffInDays, [30, 15, 7, 3, 1, 0, -1])) {
                if ($diffInDays > 0) {
                    $mensaje = "El ítem vence en {$diffInDays} días.";
                } elseif ($diffInDays === 0) {
                    $mensaje = "El ítem vence HOY.";
                } else {
                    $mensaje = "El ítem ya se encuentra vencido.";
                }

                try {
                    Mail::to($alertEmails)->send(new LabInventoryAlert($item, 'vencimiento', $mensaje));
                    $count++;
                } catch (\Exception $e) {
                    Log::error('Error enviando alerta de vencimiento: ' . $e->getMessage());
                }
            }
        }
        
        $this->info("Se enviaron {$count} alertas de vencimiento.");
    }
}
