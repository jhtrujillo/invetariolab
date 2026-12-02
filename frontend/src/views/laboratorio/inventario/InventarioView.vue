<template>
  <div class="space-y-6 w-full max-w-[98%] mx-auto px-4 pt-6 pb-12">
    
    <div class="flex justify-between items-center bg-white border border-slate-100 rounded-xl p-4 shadow-sm">
      <div class="flex items-center space-x-3">
        <router-link
          to="/"
          class="flex items-center text-slate-500 hover:text-emerald-700 transition-colors group border-none bg-transparent"
        >
          <div class="p-2 bg-slate-50 group-hover:bg-emerald-50 rounded-lg mr-2 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </div>
          <span class="font-semibold text-sm">Volver al Panel Principal</span>
        </router-link>
      </div>

      <div class="flex items-center space-x-4">
        <!-- Título -->
        <h1 class="text-xl font-bold text-slate-800 flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
          </svg>
          Inventario
        </h1>
      </div>
    </div>

    <!-- Banner de Alertas -->
    <div v-if="alertsSummary.agotados > 0 || alertsSummary.criticos > 0 || alertsSummary.por_vencer > 0" class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Atención: Hay ítems que requieren revisión</h3>
          <div class="mt-2 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
              <li v-if="alertsSummary.agotados > 0">Tienes <span class="font-bold">{{ alertsSummary.agotados }}</span> ítem(s) totalmente agotado(s).</li>
              <li v-if="alertsSummary.criticos > 0">Tienes <span class="font-bold">{{ alertsSummary.criticos }}</span> ítem(s) en nivel crítico.</li>
              <li v-if="alertsSummary.por_vencer > 0">Tienes <span class="font-bold">{{ alertsSummary.por_vencer }}</span> ítem(s) próximos a vencer (30 días o menos).</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Filtros y Botón Crear -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-4 flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3">
      <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 flex-1">
        <div class="relative flex-1 min-w-[220px] max-w-md">
          <input v-model="searchQuery" type="text" placeholder="Buscar por nombre, código CG1, marca o ubicación..." class="w-full bg-slate-50 border border-slate-200 rounded-xl text-sm pl-10 pr-4 py-2.5 text-slate-700 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition-all">
          <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>

        <select v-model="selectedArea" class="bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 px-3.5 py-2.5 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition-all">
          <option value="">Todas las Áreas</option>
          <option value="Equipo agua">Equipo agua</option>
          <option value="Cultivo in vitro">Cultivo in vitro</option>
          <option value="Molecular">Molecular</option>
          <option value="Genómica">Genómica</option>
          <option value="Transformación">Transformación</option>
          <option value="Edición">Edición</option>
          <option value="Otra">Otra</option>
        </select>

        <select v-model="selectedStatus" class="bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 px-3.5 py-2.5 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition-all">
          <option value="">Todos los Estados</option>
          <option value="agotado">Agotado (Rojo)</option>
          <option value="critico">Crítico (Amarillo)</option>
          <option value="normal">Normal (Verde)</option>
        </select>
      </div>

      <div class="flex items-center gap-2.5 justify-end">
        <button @click="exportExcelWithQr()" :disabled="printingLabels" class="bg-white hover:bg-slate-50 disabled:opacity-50 text-slate-700 border border-slate-200 px-4 py-2.5 rounded-xl font-medium shadow-xs transition-all text-sm whitespace-nowrap flex items-center gap-2" title="Descarga un archivo Excel con los ítems filtrados y la columna QR">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
          {{ printingLabels ? 'Exportando...' : 'Exportar Excel + QR' }}
        </button>
        <button @click="openModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-semibold shadow-xs transition-all text-sm whitespace-nowrap">
          + Nuevo Registro
        </button>
      </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
      <div class="overflow-x-auto max-h-[70vh]">
        <table class="w-full text-left text-[13.5px] text-slate-600 border-collapse">
          <thead class="bg-slate-50/95 backdrop-blur sticky top-0 z-10 text-slate-600 text-xs uppercase tracking-wider font-semibold border-b border-slate-200 select-none">
            <tr>
              <th class="py-3.5 px-4 cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('descripcion_item')">Ítem / Descripción <span v-if="invSortKey === 'descripcion_item'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4 text-center cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('area')">Área <span v-if="invSortKey === 'area'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4">Proyectos</th>
              <th class="py-3.5 px-4 text-right cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('cantidad_en_stock')">Stock <span v-if="invSortKey === 'cantidad_en_stock'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4 text-right cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('cantidad_critica')">Mínimo <span v-if="invSortKey === 'cantidad_critica'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4 text-center cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('condicion')">Estado <span v-if="invSortKey === 'condicion'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4 cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('ubicacion')">Ubicación <span v-if="invSortKey === 'ubicacion'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4 cursor-pointer hover:text-slate-900 transition-colors" @click="invToggleSort('fecha_vencimiento')">Vencimiento <span v-if="invSortKey === 'fecha_vencimiento'">{{ invSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3.5 px-4 text-right">Acciones</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="isLoading">
              <td colspan="9" class="py-12 text-center text-slate-400">Cargando inventario...</td>
            </tr>
            <tr v-else-if="invPaginatedData.length === 0">
              <td colspan="9" class="py-12 text-center text-slate-400">No se encontraron resultados.</td>
            </tr>
            <tr v-for="item in invPaginatedData" :key="item.id" 
                @click="selectedRowId = selectedRowId === item.id ? null : item.id"
                class="transition-colors cursor-pointer"
                :class="selectedRowId === item.id
                  ? 'bg-sky-50 ring-2 ring-inset ring-sky-400'
                  : (item.cantidad_en_stock <= 0 ? 'bg-red-50/70 hover:bg-red-50' : (item.cantidad_en_stock <= item.cantidad_critica ? 'bg-amber-50/60 hover:bg-amber-50' : 'hover:bg-slate-50/90'))">
              <td class="py-3.5 px-4">
                <div class="font-semibold text-slate-800 leading-snug">{{ item.descripcion_item }}</div>
                <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-400">
                  <span v-if="item.codigo_cg1" class="font-mono text-slate-500">{{ item.codigo_cg1 }}</span>
                  <span v-if="item.codigo_cg1 && item.marca">·</span>
                  <span v-if="item.marca">{{ item.marca }}</span>
                </div>
              </td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md text-xs font-medium">{{ item.area }}</span>
              </td>
              <td class="py-3.5 px-4">
                <div class="flex flex-wrap gap-1">
                  <span v-for="proj in item.projects" :key="proj.id" class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 rounded-md text-[11px] font-medium">
                    {{ proj.name }}
                  </span>
                  <span v-if="!item.projects || item.projects.length === 0" class="text-xs text-slate-300">—</span>
                </div>
              </td>
              <td class="py-3.5 px-4 text-right font-mono font-semibold whitespace-nowrap" :class="item.cantidad_en_stock <= 0 ? 'text-red-600' : (item.cantidad_en_stock <= item.cantidad_critica ? 'text-amber-600' : 'text-slate-800')">
                {{ item.cantidad_en_stock }} <span class="font-sans text-xs font-normal text-slate-400">{{ item.unidad }}</span>
              </td>
              <td class="py-3.5 px-4 text-right font-mono text-slate-400 whitespace-nowrap">{{ item.cantidad_critica }}</td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold" 
                      :class="item.cantidad_en_stock <= 0 ? 'bg-red-100 text-red-700' : (item.cantidad_en_stock <= item.cantidad_critica ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')">
                  {{ item.cantidad_en_stock <= 0 ? 'Agotado' : (item.cantidad_en_stock <= item.cantidad_critica ? 'Crítico' : 'Normal') }}
                </span>
              </td>
              <td class="py-3.5 px-4 truncate max-w-[160px] text-slate-600" :title="item.ubicacion">{{ item.ubicacion || '—' }}</td>
              <td class="py-3.5 px-4 font-mono text-slate-500 text-xs whitespace-nowrap">{{ item.fecha_vencimiento || '—' }}</td>
              <td class="py-3.5 px-4" @click.stop>
                <div class="flex items-center justify-end gap-1.5">
                  <button @click="openMovementModal(item, 'INGRESO')" class="relative group text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 p-2 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 px-2 py-1 text-[11px] font-medium text-white bg-slate-800 rounded-md whitespace-nowrap shadow-md z-20">Ingresar stock</span>
                  </button>
                  <button @click="openMovementModal(item, 'EGRESO')" class="relative group text-orange-600 hover:text-orange-800 bg-orange-50 hover:bg-orange-100 p-2 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                    <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 px-2 py-1 text-[11px] font-medium text-white bg-slate-800 rounded-md whitespace-nowrap shadow-md z-20">Retirar stock</span>
                  </button>
                  <button @click="openQrModal(item)" class="relative group text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 p-2 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h2v2h-2v-2zm4 0h2v2h-2v-2zm-4 4h2v2h-2v-2zm4 0h2v2h-2v-2z" /></svg>
                    <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 px-2 py-1 text-[11px] font-medium text-white bg-slate-800 rounded-md whitespace-nowrap shadow-md z-20">Código QR</span>
                  </button>
                  <button @click="openHistoryModal(item)" class="relative group text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 px-2 py-1 text-[11px] font-medium text-white bg-slate-800 rounded-md whitespace-nowrap shadow-md z-20">Historial</span>
                  </button>
                  <div class="w-px h-5 bg-slate-200 mx-0.5"></div>
                  <button @click="openModal(item)" class="relative group text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 px-2 py-1 text-[11px] font-medium text-white bg-slate-800 rounded-md whitespace-nowrap shadow-md z-20">Editar ítem</span>
                  </button>
                  <button @click="deleteItem(item.id)" class="relative group text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span class="pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute bottom-full right-0 mb-1.5 px-2 py-1 text-[11px] font-medium text-white bg-slate-800 rounded-md whitespace-nowrap shadow-md z-20">Borrar ítem</span>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <!-- Paginación Inventario -->
      <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50">
        <div class="text-sm text-slate-500">
          Mostrando {{ (invCurrentPage - 1) * invItemsPerPage + 1 }} a {{ Math.min(invCurrentPage * invItemsPerPage, invTotalItems) }} de {{ invTotalItems }} registros
        </div>
        <div class="flex items-center space-x-4">
          <select v-model="invItemsPerPage" class="text-sm border-slate-200 rounded-md py-1 px-2 focus:ring-emerald-500">
            <option :value="10">10 por página</option>
            <option :value="20">20 por página</option>
            <option :value="50">50 por página</option>
          </select>
          <div class="flex space-x-1">
            <button @click="invPrevPage" :disabled="invCurrentPage === 1" class="px-3 py-1 rounded border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-50 transition-colors">Anterior</button>
            <span class="px-3 py-1 text-sm font-medium text-slate-700 bg-slate-200 rounded">{{ invCurrentPage }} / {{ invTotalPages }}</span>
            <button @click="invNextPage" :disabled="invCurrentPage === invTotalPages" class="px-3 py-1 rounded border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-50 transition-colors">Siguiente</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Formulario -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 pt-10 pb-10">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl flex flex-col max-h-full overflow-hidden">
        
        <!-- Header del Modal -->
        <div class="px-4 sm:px-8 py-4 sm:py-5 border-b border-slate-200 flex justify-between items-center bg-white shrink-0">
          <div class="flex items-center space-x-3">
            <div class="p-2 bg-emerald-100 text-emerald-600 rounded-lg">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-bold text-slate-800 tracking-tight">{{ isEditing ? 'Editar Registro de Inventario' : 'Nuevo Registro de Inventario' }}</h2>
              <p class="text-sm text-slate-500">{{ isEditing ? 'Modifica los detalles del ítem seleccionado.' : 'Completa el formulario para agregar un nuevo ítem.' }}</p>
            </div>
          </div>
          <button @click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Cuerpo del Formulario -->
        <form @submit.prevent="saveItem" class="flex-1 overflow-y-auto bg-slate-50/50">
          <div class="p-4 sm:p-8 space-y-6 sm:space-y-8">
            
            <!-- SECCIÓN: Información General -->
            <div class="bg-white p-4 sm:p-6 rounded-xl border border-slate-200 shadow-sm">
              <h3 class="text-sm font-bold text-emerald-700 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Información General</h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-2">
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Descripción del Item <span class="text-red-500">*</span></label>
                  <input v-model="form.descripcion_item" type="text" required placeholder="Ej. Pipeta Pasteur" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Área <span class="text-red-500">*</span></label>
                  <select v-model="form.area" required class="w-full border-slate-300 rounded-none shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="Equipo agua">Equipo agua</option>
                    <option value="Cultivo in vitro">Cultivo in vitro</option>
                    <option value="Molecular">Molecular</option>
                    <option value="Genómica">Genómica</option>
                    <option value="Transformación">Transformación</option>
                    <option value="Edición">Edición</option>
                    <option value="Otra">Otra</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Código CG1</label>
                  <input v-model="form.codigo_cg1" type="text" placeholder="Ej. CG-10293" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Consumible / Tipo</label>
                  <input v-model="form.consumible" type="text" placeholder="Ej. Reactivo" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Marca</label>
                  <input v-model="form.marca" type="text" placeholder="Ej. Thermo Fisher" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                
                <div class="md:col-span-3">
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Actividad</label>
                  <input v-model="form.actividad" type="text" placeholder="¿Para qué actividad se utiliza?" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
              <!-- SECCIÓN: Stock y Ubicación -->
              <div class="bg-white p-4 sm:p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Stock y Ubicación</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mb-5">
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stock Actual <span class="text-red-500">*</span></label>
                    <div class="relative">
                      <input v-model="form.cantidad_en_stock" type="number" step="0.01" required class="w-full border-slate-300 rounded-none shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono text-lg text-blue-700">
                    </div>
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nivel Crítico <span class="text-red-500">*</span></label>
                    <input v-model="form.cantidad_critica" type="number" step="0.01" required class="w-full border-slate-300 rounded-none shadow-sm focus:ring-orange-500 focus:border-orange-500 font-mono text-lg text-orange-600">
                    <p class="text-xs text-slate-400 mt-1">Alerta si baja de este número</p>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Unidad de Medida</label>
                    <input v-model="form.unidad" type="text" placeholder="Ej. L, ml, kg, Und" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-blue-500 focus:border-blue-500">
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ubicación Física</label>
                    <input v-model="form.ubicacion" type="text" placeholder="Ej. Estante A2, Nevera 1" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-blue-500 focus:border-blue-500">
                  </div>
                </div>
              </div>

              <!-- SECCIÓN: Trazabilidad -->
              <div class="bg-white p-4 sm:p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-indigo-700 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Trazabilidad</h3>
                
                <div class="grid grid-cols-1 gap-5">
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Solicitante Original</label>
                    <input v-model="form.solicitante" type="text" placeholder="Nombre de quien solicitó la compra" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                  </div>
                  
                  <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="flex flex-col justify-end">
                      <label class="block text-sm font-semibold text-slate-700 mb-1.5">Fecha de Solicitud</label>
                      <input v-model="form.fecha_solicitud" type="date" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="flex flex-col justify-end">
                      <label class="block text-sm font-semibold text-slate-700 mb-1.5">Última Revisión</label>
                      <input v-model="form.fecha_ultima_revision" type="date" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="flex flex-col justify-end">
                      <label class="block text-sm font-semibold text-slate-700 mb-1.5">Fecha Vencimiento</label>
                      <input v-model="form.fecha_vencimiento" type="date" class="w-full border-slate-300 rounded-none shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- SECCIÓN: Proyectos y Observaciones -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
              
              <div class="lg:col-span-1 bg-white p-4 sm:p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col">
                <h3 class="text-sm font-bold text-violet-700 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Proyectos Asociados</h3>
                <div class="flex-1 bg-slate-50 p-4 rounded-none border border-slate-200 max-h-48 overflow-y-auto">
                  <div class="space-y-3">
                    <label v-for="proj in availableProjects" :key="proj.id" class="flex items-center space-x-3 cursor-pointer p-1 hover:bg-slate-100 rounded transition-colors">
                      <input type="checkbox" :value="proj.id" v-model="form.projects" class="w-4 h-4 text-violet-600 border-slate-300 rounded focus:ring-violet-500 cursor-pointer">
                      <span class="text-sm font-medium text-slate-700">{{ proj.name }}</span>
                    </label>
                    <div v-if="availableProjects.length === 0" class="text-sm text-slate-500 text-center py-4">No hay proyectos registrados.</div>
                  </div>
                </div>
              </div>

              <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col">
                <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Observaciones</h3>
                <textarea v-model="form.observaciones" class="w-full flex-1 min-h-[120px] border-slate-300 rounded-none shadow-sm focus:ring-slate-500 focus:border-slate-500 resize-none p-3 text-sm" placeholder="Añade notas importantes, advertencias de manejo o cualquier información extra relevante..."></textarea>
              </div>

            </div>

          </div>

          <!-- Footer del Modal -->
          <div class="px-4 sm:px-8 py-4 sm:py-5 bg-white border-t border-slate-200 flex justify-end items-center space-x-4 sticky bottom-0 z-10 shrink-0 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <button type="button" @click="closeModal" class="px-6 py-2.5 text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-800 rounded-none font-semibold transition-all">Cancelar</button>
            <button type="submit" :disabled="isSaving" class="px-8 py-2.5 bg-emerald-600 text-white rounded-none font-bold hover:bg-emerald-700 shadow-md hover:shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
              <svg v-if="isSaving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ isSaving ? 'Guardando Registro...' : 'Guardar Registro' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Registro Movimiento -->
    <div v-if="showMovementModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900 bg-opacity-50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
          <h2 class="text-lg font-bold text-slate-800">
            {{ movementForm.tipo_movimiento === 'INGRESO' ? 'Ingresar Stock' : 'Retirar Stock' }}
          </h2>
          <button @click="closeMovementModal" class="text-slate-400 hover:text-slate-600">Cerrar</button>
        </div>
        
        <form @submit.prevent="saveMovement" class="p-6 space-y-4">
          <div>
            <p class="text-sm text-slate-600 mb-4">
              Item: <span class="font-bold text-slate-800">{{ selectedItem?.descripcion_item }}</span><br>
              Stock actual: <span class="font-bold text-blue-600">{{ selectedItem?.cantidad_en_stock }} {{ selectedItem?.unidad }}</span>
            </p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Cantidad a {{ movementForm.tipo_movimiento === 'INGRESO' ? 'ingresar' : 'retirar' }} *</label>
            <input v-model="movementForm.cantidad" type="number" step="0.01" min="0.01" required class="w-full border-slate-300 rounded-lg shadow-sm focus:ring-emerald-500">
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Observaciones</label>
            <textarea v-model="movementForm.observaciones" rows="2" class="w-full border-slate-300 rounded-lg shadow-sm focus:ring-emerald-500" placeholder="Opcional..."></textarea>
          </div>

          <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100">
            <button type="button" @click="closeMovementModal" class="px-4 py-2 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg font-medium transition-colors">Cancelar</button>
            <button type="submit" :disabled="isSavingMovement" 
              class="px-6 py-2 text-white rounded-lg font-medium shadow-sm transition-colors disabled:opacity-50"
              :class="movementForm.tipo_movimiento === 'INGRESO' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-orange-600 hover:bg-orange-700'"
            >
              {{ isSavingMovement ? 'Guardando...' : (movementForm.tipo_movimiento === 'INGRESO' ? 'Ingresar' : 'Retirar') }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Código QR -->
    <div v-if="qrItem" class="fixed inset-0 bg-slate-900/50 flex items-center justify-center z-50 p-4" @click.self="qrItem = null">
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
        <p class="text-xs font-mono text-slate-500">{{ qrItem.codigo_cg1 || 'Sin código' }}</p>
        <h3 class="text-lg font-bold text-slate-800 mt-1">{{ qrItem.descripcion_item }}</h3>
        <p class="text-sm text-slate-500">{{ qrItem.ubicacion || '' }}</p>
        <img v-if="qrDataUrl" :src="qrDataUrl" alt="Código QR" class="mx-auto my-4 w-56 h-56" />
        <p class="text-xs text-slate-400 break-all mb-4">{{ itemUrl(qrItem) }}</p>
        <div class="grid grid-cols-3 gap-2">
          <button @click="downloadQr" class="py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">Descargar</button>
          <button @click="printLabels([qrItem])" class="py-2 rounded-lg bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium">Imprimir</button>
          <button @click="qrItem = null" class="py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium">Cerrar</button>
        </div>
      </div>
    </div>

    <!-- Modal Historial Movimientos -->
    <div v-if="showHistoryModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900 bg-opacity-50 backdrop-blur-sm p-4 overflow-y-auto">
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl overflow-hidden my-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
          <h2 class="text-lg font-bold text-slate-800">Historial de Movimientos</h2>
          <div class="space-x-3">
            <button @click="clearHistory" class="text-red-500 hover:text-red-700 font-medium text-sm">Borrar Historial</button>
            <button @click="closeHistoryModal" class="text-slate-400 hover:text-slate-600">Cerrar</button>
          </div>
        </div>
        
        <div class="p-6">
          <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-800">{{ selectedItem?.descripcion_item }}</h3>
            <div class="relative w-64">
              <input v-model="histSearchQuery" type="text" placeholder="Buscar historial..." class="w-full border-slate-200 rounded-lg text-sm shadow-sm px-3 py-1">
            </div>
          </div>
          
          <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 select-none">
                <tr>
                  <th class="py-3 px-4 cursor-pointer hover:bg-slate-100" @click="histToggleSort('created_at')">Fecha y Hora <span v-if="histSortKey === 'created_at'">{{ histSortAsc ? '↑' : '↓' }}</span></th>
                  <th class="py-3 px-4 cursor-pointer hover:bg-slate-100" @click="histToggleSort('user_name')">Usuario <span v-if="histSortKey === 'user_name'">{{ histSortAsc ? '↑' : '↓' }}</span></th>
                  <th class="py-3 px-4 cursor-pointer hover:bg-slate-100" @click="histToggleSort('tipo_movimiento')">Tipo <span v-if="histSortKey === 'tipo_movimiento'">{{ histSortAsc ? '↑' : '↓' }}</span></th>
                  <th class="py-3 px-4 text-right cursor-pointer hover:bg-slate-100" @click="histToggleSort('cantidad')">Cantidad <span v-if="histSortKey === 'cantidad'">{{ histSortAsc ? '↑' : '↓' }}</span></th>
                  <th class="py-3 px-4 text-right cursor-pointer hover:bg-slate-100" @click="histToggleSort('stock_nuevo')">Stock Final <span v-if="histSortKey === 'stock_nuevo'">{{ histSortAsc ? '↑' : '↓' }}</span></th>
                  <th class="py-3 px-4">Observaciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="isLoadingHistory" class="border-b border-slate-100">
                  <td colspan="6" class="py-8 text-center text-slate-500">Cargando historial...</td>
                </tr>
                <tr v-else-if="histPaginatedData.length === 0" class="border-b border-slate-100">
                  <td colspan="6" class="py-8 text-center text-slate-500">No hay movimientos registrados.</td>
                </tr>
                <tr v-for="mov in histPaginatedData" :key="mov.id" class="border-b border-slate-100">
                  <td class="py-3 px-4">{{ new Date(mov.created_at).toLocaleString() }}</td>
                  <td class="py-3 px-4">{{ mov.user_name || 'N/A' }}</td>
                  <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded-full text-xs font-bold"
                          :class="mov.tipo_movimiento === 'INGRESO' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700'">
                      {{ mov.tipo_movimiento }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-right font-mono font-bold"
                      :class="mov.tipo_movimiento === 'INGRESO' ? 'text-emerald-600' : 'text-orange-600'">
                    {{ mov.tipo_movimiento === 'INGRESO' ? '+' : '-' }}{{ mov.cantidad }}
                  </td>
                  <td class="py-3 px-4 text-right font-mono">{{ mov.stock_nuevo }}</td>
                  <td class="py-3 px-4 truncate max-w-xs" :title="mov.observaciones">{{ mov.observaciones || '-' }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          
          <!-- Paginación Historial -->
          <div class="mt-4 flex justify-between items-center text-sm">
            <div class="text-slate-500">
              Total: {{ histTotalItems }}
            </div>
            <div class="flex items-center space-x-2">
              <select v-model="histItemsPerPage" class="border-slate-200 rounded py-1 px-2 text-xs">
                <option :value="5">5</option>
                <option :value="10">10</option>
                <option :value="20">20</option>
              </select>
              <button @click="histPrevPage" :disabled="histCurrentPage === 1" class="px-2 py-1 rounded bg-slate-100 disabled:opacity-50">‹</button>
              <span class="px-2">{{ histCurrentPage }} / {{ histTotalPages }}</span>
              <button @click="histNextPage" :disabled="histCurrentPage === histTotalPages" class="px-2 py-1 rounded bg-slate-100 disabled:opacity-50">›</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue';
import axios from 'axios';
import QRCode from 'qrcode';
import * as XLSX from 'xlsx';
import { useRouter } from 'vue-router';

const router = useRouter();

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

interface InventoryItem {
  id?: number;
  area: string;
  consumible: string;
  actividad: string;
  codigo_cg1: string;
  descripcion_item: string;
  marca: string;
  unidad: string;
  cantidad_en_stock: number;
  cantidad_critica: number;
  condicion?: number;
  ubicacion: string;
  solicitante: string;
  fecha_solicitud: string | null;
  fecha_ultima_revision: string | null;
  fecha_vencimiento: string | null;
  observaciones: string;
  projects?: { id: number; name: string }[];
}

const items = ref<InventoryItem[]>([]);
const isLoading = ref(false);
const isSaving = ref(false);
const showModal = ref(false);
const isEditing = ref(false);
const searchQuery = ref('');
const selectedArea = ref('');
const selectedStatus = ref('');
const availableProjects = ref<{id: number; name: string}[]>([]);

const showMovementModal = ref(false);
const showHistoryModal = ref(false);
const isSavingMovement = ref(false);
const isLoadingHistory = ref(false);
const selectedItem = ref<InventoryItem | null>(null);
const itemHistory = ref<any[]>([]);
const movementForm = ref({
  tipo_movimiento: 'INGRESO',
  cantidad: 0,
  observaciones: ''
});
const alertsSummary = ref({ agotados: 0, criticos: 0, por_vencer: 0 });

// Auth token logic
const setAxiosHeaders = () => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
  }
};

const form = ref<InventoryItem>({
  area: 'Molecular',
  consumible: '',
  actividad: '',
  codigo_cg1: '',
  descripcion_item: '',
  marca: '',
  unidad: 'Unidad',
  cantidad_en_stock: 0,
  cantidad_critica: 0,
  ubicacion: '',
  solicitante: '',
  fecha_solicitud: null,
  fecha_ultima_revision: null,
  fecha_vencimiento: null,
  observaciones: '',
  projects: [] as number[]
});

import { useRoute } from 'vue-router';
import { useDataTable } from '../../../composables/useDataTable';

const isAdmin = computed(() => {
  return localStorage.getItem('user_email') === 'jhtrujillo@cenicana.org';
});

// Búsqueda y Filtros pre-DataTable para Inventario
const baseFilteredItems = computed(() => {
  let result = items.value;
  
  if (selectedArea.value) {
    result = result.filter(item => item.area === selectedArea.value);
  }
  
  if (selectedStatus.value) {
    if (selectedStatus.value === 'agotado') {
      result = result.filter(item => item.cantidad_en_stock <= 0);
    } else if (selectedStatus.value === 'critico') {
      result = result.filter(item => item.cantidad_en_stock > 0 && item.cantidad_en_stock <= item.cantidad_critica);
    } else if (selectedStatus.value === 'normal') {
      result = result.filter(item => item.cantidad_en_stock > item.cantidad_critica);
    }
  }
  
  return result;
});

// DataTable: Inventario
const {
  searchQuery: invSearchQuery,
  sortKey: invSortKey,
  sortAsc: invSortAsc,
  currentPage: invCurrentPage,
  itemsPerPage: invItemsPerPage,
  paginatedData: invPaginatedData,
  totalPages: invTotalPages,
  totalItems: invTotalItems,
  toggleSort: invToggleSort,
  nextPage: invNextPage,
  prevPage: invPrevPage,
  setPage: invSetPage
} = useDataTable(baseFilteredItems, ['descripcion_item', 'consumible', 'codigo_cg1', 'marca', 'ubicacion', 'area']);

// Sincronizar el input de búsqueda existente con el del composable
watch(searchQuery, (newVal) => {
  invSearchQuery.value = newVal;
});

// ===== Códigos QR =====
// URL pública de la app (la que debe abrir el celular). En producción se define en .env.production.
const PUBLIC_URL = (import.meta.env.VITE_PUBLIC_URL || (window.location.origin + import.meta.env.BASE_URL)).replace(/\/$/, '');
const itemUrl = (item: any) => `${PUBLIC_URL}/item/${item.id}`;

const qrItem = ref<any>(null);
const selectedRowId = ref<number | null>(null);
const qrDataUrl = ref('');
const printingLabels = ref(false);

const openQrModal = async (item: any) => {
  qrItem.value = item;
  qrDataUrl.value = await QRCode.toDataURL(itemUrl(item), { width: 512, margin: 2, errorCorrectionLevel: 'M' });
};

const downloadQr = () => {
  if (!qrItem.value) return;
  const a = document.createElement('a');
  a.href = qrDataUrl.value;
  a.download = `QR_${qrItem.value.codigo_cg1 || qrItem.value.id}.png`;
  a.click();
};

const escapeHtml = (s: any) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c] as string));

// Ítems visibles según filtros + búsqueda (sin paginación)
const labelItems = computed(() => {
  const q = (searchQuery.value || '').toLowerCase().trim();
  if (!q) return baseFilteredItems.value;
  const keys = ['descripcion_item', 'consumible', 'codigo_cg1', 'marca', 'ubicacion', 'area'];
  return baseFilteredItems.value.filter((it: any) => keys.some(k => String(it[k] ?? '').toLowerCase().includes(q)));
});

const exportExcelWithQr = () => {
  const target = labelItems.value;
  if (!target.length) {
    alert('No hay ítems para exportar con los filtros actuales.');
    return;
  }
  printingLabels.value = true;
  try {
    const rows = target.map((it: any) => ({
      'Descripción': it.descripcion_item || '',
      'Código CG1': it.codigo_cg1 || '',
      'Marca': it.marca || '',
      'Área': it.area || '',
      'Proyectos': (it.projects || []).map((p: any) => p.name).join(', '),
      'Stock': Number(it.cantidad_en_stock ?? 0),
      'Unidad': it.unidad || '',
      'Mínimo': Number(it.cantidad_critica ?? 0),
      'Estado': Number(it.cantidad_en_stock) <= 0 ? 'Agotado' : (Number(it.cantidad_en_stock) <= Number(it.cantidad_critica) ? 'Crítico' : 'Normal'),
      'Ubicación': it.ubicacion || '',
      'Vencimiento': it.fecha_vencimiento || '',
      'QR': itemUrl(it)
    }));
    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Inventario');
    const fecha = new Date().toISOString().slice(0, 10);
    XLSX.writeFile(wb, `Inventario_QR_${fecha}.xlsx`);
  } finally {
    printingLabels.value = false;
  }
};

const printLabels = async (list?: any[]) => {
  const target = list ?? labelItems.value;
  if (!target.length) { alert('No hay ítems para imprimir con los filtros actuales.'); return; }
  if (!list && target.length > 50 && !confirm(`Se generarán ${target.length} etiquetas. ¿Continuar?`)) return;

  const win = window.open('', '_blank');
  if (!win) { alert('El navegador bloqueó la ventana emergente. Permite pop-ups para este sitio.'); return; }
  printingLabels.value = true;
  try {
    const labels = await Promise.all(target.map(async (it: any) => {
      const src = await QRCode.toDataURL(itemUrl(it), { width: 300, margin: 1, errorCorrectionLevel: 'M' });
      return `<div class="label">
        <img src="${src}" />
        <div class="info">
          <div class="code">${escapeHtml(it.codigo_cg1 || 'ID ' + it.id)}</div>
          <div class="name">${escapeHtml(it.descripcion_item)}</div>
          <div class="loc">${escapeHtml(it.ubicacion || '')}</div>
        </div>
      </div>`;
    }));
    win.document.write(`<!doctype html><html><head><meta charset="utf-8"><title>Etiquetas QR</title>
      <style>
        @page { size: letter; margin: 10mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 4mm; }
        .label { border: 1px dashed #bbb; padding: 3mm; display: flex; align-items: center; gap: 3mm; height: 30mm; page-break-inside: avoid; overflow: hidden; }
        .label img { width: 24mm; height: 24mm; flex-shrink: 0; }
        .info { min-width: 0; }
        .code { font-family: monospace; font-size: 9pt; font-weight: bold; }
        .name { font-size: 8pt; line-height: 1.15; max-height: 3.5em; overflow: hidden; margin-top: 1mm; }
        .loc { font-size: 7pt; color: #555; margin-top: 1mm; }
      </style></head><body><div class="grid">${labels.join('')}</div>
      <script>window.onload = () => { window.print(); }<\/script></body></html>`);
    win.document.close();
  } finally {
    printingLabels.value = false;
  }
};

// DataTable: Historial
const {
  searchQuery: histSearchQuery,
  sortKey: histSortKey,
  sortAsc: histSortAsc,
  currentPage: histCurrentPage,
  itemsPerPage: histItemsPerPage,
  paginatedData: histPaginatedData,
  totalPages: histTotalPages,
  totalItems: histTotalItems,
  toggleSort: histToggleSort,
  nextPage: histNextPage,
  prevPage: histPrevPage,
  setPage: histSetPage
} = useDataTable(itemHistory, ['user_name', 'tipo_movimiento', 'observaciones']);

const fetchItems = async () => {
  isLoading.value = true;
  try {
    setAxiosHeaders();
    const [itemsRes, projectsRes, summaryRes] = await Promise.all([
      axios.get(`${API_URL}/lab/inventory`),
      axios.get(`${API_URL}/lab/projects`),
      axios.get(`${API_URL}/lab/inventory/alerts/summary`)
    ]);
    items.value = itemsRes.data;
    availableProjects.value = projectsRes.data;
    alertsSummary.value = summaryRes.data;
  } catch (error) {
    console.error("Error loading inventory data", error);
  } finally {
    isLoading.value = false;
  }
};

const openModal = (item?: InventoryItem) => {
  if (item) {
    isEditing.value = true;
    form.value = { 
      ...item, 
      projects: item.projects ? item.projects.map(p => p.id) : [] 
    };
  } else {
    isEditing.value = false;
    form.value = {
      area: selectedArea.value || 'Molecular',
      consumible: '',
      actividad: '',
      codigo_cg1: '',
      descripcion_item: '',
      marca: '',
      unidad: 'Unidad',
      cantidad_en_stock: 0,
      cantidad_critica: 0,
      ubicacion: '',
      solicitante: '',
      fecha_solicitud: null,
      fecha_ultima_revision: null,
      fecha_vencimiento: null,
      observaciones: '',
      projects: []
    };
  }
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
};

const saveItem = async () => {
  isSaving.value = true;
  try {
    setAxiosHeaders();
    if (isEditing.value && form.value.id) {
      await axios.put(`${API_URL}/lab/inventory/${form.value.id}`, form.value);
    } else {
      await axios.post(`${API_URL}/lab/inventory`, form.value);
    }
    await fetchItems();
    closeModal();
  } catch (error: any) {
    console.error("Error saving item", error);
    if (error.response?.status === 422 && error.response?.data?.errors?.codigo_cg1) {
      alert("Error: El Código CG1 ingresado ya está asignado a otro ítem.");
    } else {
      alert("Hubo un error al guardar el registro.");
    }
  } finally {
    isSaving.value = false;
  }
};

const deleteItem = async (id: number | undefined) => {
  if (!id) return;
  if (confirm('¿Eliminar registro?')) {
    try {
      setAxiosHeaders();
      await axios.delete(`${API_URL}/lab/inventory/${id}`);
      await fetchItems();
    } catch (error) {
      console.error("Error deleting item", error);
    }
  }
};

const openMovementModal = (item: InventoryItem, tipo: string) => {
  selectedItem.value = item;
  movementForm.value = {
    tipo_movimiento: tipo,
    cantidad: 0,
    observaciones: ''
  };
  showMovementModal.value = true;
};

const closeMovementModal = () => {
  showMovementModal.value = false;
  selectedItem.value = null;
};

const saveMovement = async () => {
  if (!selectedItem.value?.id) return;
  
  isSavingMovement.value = true;
  try {
    setAxiosHeaders();
    await axios.post(`${API_URL}/lab/inventory/${selectedItem.value.id}/movements`, movementForm.value);
    await fetchItems();
    closeMovementModal();
  } catch (error: any) {
    console.error("Error saving movement", error);
    if (error.response?.data?.message) {
      alert(error.response.data.message);
    } else {
      alert("Hubo un error al registrar el movimiento.");
    }
  } finally {
    isSavingMovement.value = false;
  }
};

const openHistoryModal = async (item: InventoryItem) => {
  selectedItem.value = item;
  showHistoryModal.value = true;
  isLoadingHistory.value = true;
  itemHistory.value = [];
  
  try {
    setAxiosHeaders();
    const response = await axios.get(`${API_URL}/lab/inventory/${item.id}/movements`);
    itemHistory.value = response.data;
  } catch (error) {
    console.error("Error loading history", error);
  } finally {
    isLoadingHistory.value = false;
  }
};

const closeHistoryModal = () => {
  showHistoryModal.value = false;
  selectedItem.value = null;
};

const clearHistory = async () => {
  if (!selectedItem.value?.id) return;
  if (confirm('¿Estás seguro de que deseas eliminar permanentemente TODO el historial de este ítem? Esta acción no se puede deshacer.')) {
    try {
      setAxiosHeaders();
      await axios.delete(`${API_URL}/lab/inventory/${selectedItem.value.id}/movements`);
      itemHistory.value = [];
      alert("Historial eliminado correctamente.");
    } catch (error) {
      console.error("Error clearing history", error);
      alert("Hubo un error al eliminar el historial.");
    }
  }
};

onMounted(() => {
  fetchItems();
});
</script>
