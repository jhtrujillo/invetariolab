<x-mail::message>
# {{ $alertType === 'agotado' ? '🚨 Ítem Agotado' : ($alertType === 'critico' ? '⚠️ Stock Crítico' : '⏳ Ítem Próximo a Vencer') }}

Hola,

El sistema de inventario ha generado la siguiente alerta automática:

@if($extraMessage)
**Detalle:** {{ $extraMessage }}
@endif

<x-mail::panel>
**Ítem:** {{ $item->descripcion_item }}
**Área:** {{ $item->area }}
**Stock Actual:** {{ $item->cantidad_en_stock }} {{ $item->unidad }}
**Nivel Crítico:** {{ $item->cantidad_critica }} {{ $item->unidad }}
**Ubicación:** {{ $item->ubicacion ?: 'N/A' }}
**Fecha de Vencimiento:** {{ $item->fecha_vencimiento ?: 'N/A' }}
</x-mail::panel>

<x-mail::button :url="config('app.frontend_url', 'http://localhost:5173')">
Ir al Portal de Biotecnología
</x-mail::button>

Gracias,<br>
Portal de Biotecnología
</x-mail::message>
