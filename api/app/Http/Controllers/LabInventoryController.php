<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LabInventory;
use App\Models\LabInventoryAlertEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\LabInventoryAlert;

class LabInventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = LabInventory::with('projects');
        if ($request->has('area')) {
            $query->where('area', $request->area);
        }
        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function show($id)
    {
        return response()->json(LabInventory::with('projects')->findOrFail($id));
    }

    public function getAlertsSummary()
    {
        $agotados = LabInventory::where('cantidad_en_stock', '<=', 0)->count();
        
        $criticos = LabInventory::where('cantidad_en_stock', '>', 0)
                                ->whereColumn('cantidad_en_stock', '<=', 'cantidad_critica')
                                ->count();
        
        $fechaLimite = now()->addDays(30)->toDateString();
        $porVencer = LabInventory::whereNotNull('fecha_vencimiento')
                                 ->where('fecha_vencimiento', '<=', $fechaLimite)
                                 ->count();

        return response()->json([
            'agotados' => $agotados,
            'criticos' => $criticos,
            'por_vencer' => $porVencer
        ]);
    }

    private function checkAndSendAlerts($item, $stockAnterior, $stockNuevo, $userName)
    {
        $alertEmails = LabInventoryAlertEmail::where('activo', true)->pluck('email')->toArray();
        if (count($alertEmails) === 0) return;

        $alertType = null;
        $extraMessage = '';

        // Si pasó a estar agotado (<= 0)
        if ($stockAnterior > 0 && $stockNuevo <= 0) {
            $alertType = 'agotado';
            $extraMessage = "El stock del ítem ha llegado a cero (0). Acción realizada por: {$userName}.";
        } 
        // Si no está agotado, pero cruzó el umbral crítico hacia abajo
        elseif ($stockAnterior > $item->cantidad_critica && $stockNuevo <= $item->cantidad_critica && $stockNuevo > 0) {
            $alertType = 'critico';
            $extraMessage = "El stock ha caído a nivel crítico ({$stockNuevo} actual vs {$item->cantidad_critica} mínimo). Acción realizada por: {$userName}.";
        }

        if ($alertType) {
            try {
                Mail::to($alertEmails)->send(new LabInventoryAlert($item, $alertType, $extraMessage));
            } catch (\Exception $e) {
                Log::error('Error enviando alerta de inventario: ' . $e->getMessage());
            }
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area' => 'nullable|string|max:255',
            'consumible' => 'nullable|string|max:255',
            'actividad' => 'nullable|string|max:255',
            'codigo_cg1' => 'nullable|string|max:255|unique:lab_inventories,codigo_cg1',
            'descripcion_item' => 'nullable|string|max:255',
            'marca' => 'nullable|string|max:255',
            'unidad' => 'nullable|string|max:255',
            'cantidad_en_stock' => 'nullable|numeric',
            'cantidad_critica' => 'nullable|numeric',
            'ubicacion' => 'nullable|string|max:255',
            'solicitante' => 'nullable|string|max:255',
            'fecha_solicitud' => 'nullable|date',
            'fecha_ultima_revision' => 'nullable|date',
            'fecha_vencimiento' => 'nullable|date',
            'observaciones' => 'nullable|string',
            'projects' => 'nullable|array',
            'projects.*' => 'exists:projects,id'
        ]);

        $item = LabInventory::create($validated);
        
        if (isset($validated['projects'])) {
            $item->projects()->sync($validated['projects']);
        }

        $user = auth()->user();
        $userName = $user ? $user->name : 'Administrador';
        $this->checkAndSendAlerts($item, 999999, $item->cantidad_en_stock, $userName);
        
        return response()->json($item->load('projects'), 201);
    }

    public function update(Request $request, $id)
    {
        $item = LabInventory::findOrFail($id);
        $stockAnterior = $item->cantidad_en_stock;
        
        $validated = $request->validate([
            'area' => 'nullable|string|max:255',
            'consumible' => 'nullable|string|max:255',
            'actividad' => 'nullable|string|max:255',
            'codigo_cg1' => 'nullable|string|max:255|unique:lab_inventories,codigo_cg1,' . $item->id,
            'descripcion_item' => 'nullable|string|max:255',
            'marca' => 'nullable|string|max:255',
            'unidad' => 'nullable|string|max:255',
            'cantidad_en_stock' => 'nullable|numeric',
            'cantidad_critica' => 'nullable|numeric',
            'ubicacion' => 'nullable|string|max:255',
            'solicitante' => 'nullable|string|max:255',
            'fecha_solicitud' => 'nullable|date',
            'fecha_ultima_revision' => 'nullable|date',
            'fecha_vencimiento' => 'nullable|date',
            'observaciones' => 'nullable|string',
            'projects' => 'nullable|array',
            'projects.*' => 'exists:projects,id'
        ]);

        $item->update($validated);
        
        if (isset($validated['projects'])) {
            $item->projects()->sync($validated['projects']);
        } else {
            $item->projects()->sync([]);
        }

        $user = auth()->user();
        $userName = $user ? $user->name : 'Administrador';
        $this->checkAndSendAlerts($item, $stockAnterior, $item->cantidad_en_stock, $userName);
        
        return response()->json($item->load('projects'));
    }

    public function destroy($id)
    {
        $item = LabInventory::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Eliminado exitosamente']);
    }

    public function getMovements($id)
    {
        $item = LabInventory::findOrFail($id);
        return response()->json($item->movements()->orderBy('created_at', 'desc')->get());
    }

    public function storeMovement(Request $request, $id)
    {
        $item = LabInventory::findOrFail($id);
        
        $validated = $request->validate([
            'tipo_movimiento' => 'required|in:INGRESO,EGRESO',
            'cantidad' => 'required|numeric|min:0.01',
            'observaciones' => 'nullable|string'
        ]);

        $cantidad = (float) $validated['cantidad'];
        $stockAnterior = (float) $item->cantidad_en_stock;

        if ($validated['tipo_movimiento'] === 'EGRESO' && $cantidad > $stockAnterior) {
            return response()->json(['message' => 'La cantidad a retirar supera el stock actual disponible.'], 400);
        }

        $stockNuevo = $validated['tipo_movimiento'] === 'INGRESO' 
            ? $stockAnterior + $cantidad 
            : $stockAnterior - $cantidad;

        $user = auth()->user();
        $userName = $user ? $user->name : 'Usuario Desconocido';

        // Registrar movimiento
        $movement = $item->movements()->create([
            'tipo_movimiento' => $validated['tipo_movimiento'],
            'cantidad' => $cantidad,
            'stock_anterior' => $stockAnterior,
            'stock_nuevo' => $stockNuevo,
            'user_id' => $user ? $user->id : null,
            'user_name' => $userName,
            'observaciones' => $validated['observaciones'] ?? null,
        ]);

        // Actualizar inventario padre
        $item->update(['cantidad_en_stock' => $stockNuevo]);

        // Lógica de alerta por correo integrada
        $this->checkAndSendAlerts($item, $stockAnterior, $stockNuevo, $userName);

        return response()->json($movement, 201);
    }

    public function deleteMovements($id)
    {
        $item = LabInventory::findOrFail($id);
        $item->movements()->delete();
        return response()->json(['message' => 'Historial eliminado exitosamente']);
    }
}
