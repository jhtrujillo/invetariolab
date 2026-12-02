<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api'

const route = useRoute()
const router = useRouter()

const item = ref<any>(null)
const movements = ref<any[]>([])
const loading = ref(true)
const errorMsg = ref('')

const tipo = ref<'INGRESO' | 'EGRESO' | null>(null)
const cantidad = ref<number | null>(null)
const observaciones = ref('')
const saving = ref(false)
const formError = ref('')
const successMsg = ref('')

const editing = ref(false)
const editForm = ref<any>({})
const savingEdit = ref(false)
const editError = ref('')

const itemId = computed(() => route.params.id as string)

const estado = computed(() => {
  if (!item.value) return null
  const stock = Number(item.value.cantidad_en_stock)
  const critico = Number(item.value.cantidad_critica)
  if (stock <= 0) return { label: 'Agotado', cls: 'bg-red-100 text-red-700 border-red-200' }
  if (stock <= critico) return { label: 'Stock crítico', cls: 'bg-amber-100 text-amber-700 border-amber-200' }
  return { label: 'Disponible', cls: 'bg-emerald-100 text-emerald-700 border-emerald-200' }
})

const setAuth = () => {
  const token = localStorage.getItem('auth_token')
  if (token) axios.defaults.headers.common['Authorization'] = 'Bearer ' + token
}

const handleError = (e: any) => {
  const status = e.response?.status
  if (status === 401) {
    localStorage.removeItem('auth_token')
    router.push({ name: 'login', query: { redirect: route.fullPath } })
    return 'Tu sesión expiró. Inicia sesión de nuevo.'
  }
  if (status === 403) return 'No tienes permiso para realizar esta acción.'
  if (status === 404) return 'El ítem no existe o fue eliminado.'
  return e.response?.data?.message || 'Ocurrió un error. Verifica tu conexión e intenta de nuevo.'
}

const fetchData = async () => {
  try {
    const [itemRes, movRes] = await Promise.all([
      axios.get(`${API_URL}/lab/inventory/${itemId.value}`),
      axios.get(`${API_URL}/lab/inventory/${itemId.value}/movements`)
    ])
    item.value = itemRes.data
    movements.value = (movRes.data || []).slice(0, 5)
  } catch (e: any) {
    errorMsg.value = handleError(e)
  } finally {
    loading.value = false
  }
}

const selectTipo = (t: 'INGRESO' | 'EGRESO') => {
  editing.value = false
  tipo.value = t
  cantidad.value = null
  observaciones.value = ''
  formError.value = ''
  successMsg.value = ''
}

const startEdit = () => {
  tipo.value = null
  successMsg.value = ''
  editError.value = ''
  const it = item.value
  editForm.value = {
    area: it.area || '',
    consumible: it.consumible || '',
    actividad: it.actividad || '',
    codigo_cg1: it.codigo_cg1 || '',
    descripcion_item: it.descripcion_item || '',
    marca: it.marca || '',
    unidad: it.unidad || '',
    cantidad_en_stock: it.cantidad_en_stock ?? 0,
    cantidad_critica: it.cantidad_critica ?? 0,
    ubicacion: it.ubicacion || '',
    solicitante: it.solicitante || '',
    fecha_solicitud: it.fecha_solicitud || '',
    fecha_ultima_revision: it.fecha_ultima_revision || '',
    fecha_vencimiento: it.fecha_vencimiento || '',
    observaciones: it.observaciones || ''
  }
  editing.value = true
}

const saveEdit = async () => {
  editError.value = ''
  savingEdit.value = true
  try {
    const payload = { ...editForm.value }
    for (const k of ['fecha_solicitud', 'fecha_ultima_revision', 'fecha_vencimiento', 'codigo_cg1']) {
      if (payload[k] === '') payload[k] = null
    }
    await axios.put(`${API_URL}/lab/inventory/${itemId.value}`, payload)
    editing.value = false
    successMsg.value = 'Datos del ítem actualizados en la base de datos.'
    await fetchData()
  } catch (e: any) {
    editError.value = handleError(e)
  } finally {
    savingEdit.value = false
  }
}

const submit = async () => {
  formError.value = ''
  if (!tipo.value) return
  if (!cantidad.value || cantidad.value <= 0) {
    formError.value = 'Ingresa una cantidad mayor a 0.'
    return
  }
  if (tipo.value === 'EGRESO' && cantidad.value > Number(item.value.cantidad_en_stock)) {
    formError.value = 'La cantidad a retirar supera el stock disponible.'
    return
  }
  saving.value = true
  try {
    await axios.post(`${API_URL}/lab/inventory/${itemId.value}/movements`, {
      tipo_movimiento: tipo.value,
      cantidad: cantidad.value,
      observaciones: observaciones.value || null
    })
    successMsg.value = `${tipo.value === 'INGRESO' ? 'Ingreso' : 'Retiro'} de ${cantidad.value} ${item.value.unidad || ''} registrado.`
    tipo.value = null
    await fetchData()
  } catch (e: any) {
    formError.value = handleError(e)
  } finally {
    saving.value = false
  }
}

const formatDate = (d: string) => new Date(d).toLocaleString('es-CO', { dateStyle: 'short', timeStyle: 'short' })

onMounted(() => {
  setAuth()
  fetchData()
})
</script>

<template>
  <div class="min-h-screen bg-slate-100 pb-10">
    <header class="bg-slate-800 text-white px-4 py-3 flex items-center justify-between sticky top-0 z-10 shadow">
      <button @click="router.push('/laboratorio/inventario')" class="text-sm text-slate-300 hover:text-white">&larr; Inventario</button>
      <span class="font-semibold">Registro por QR</span>
      <span class="w-16"></span>
    </header>

    <main class="max-w-lg mx-auto p-4 space-y-4">
      <div v-if="loading" class="text-center text-slate-500 py-20">Cargando ítem...</div>

      <div v-else-if="errorMsg" class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-5 text-center">
        {{ errorMsg }}
      </div>

      <template v-else-if="item">
        <!-- Ficha del ítem -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-xs font-mono text-slate-500">{{ item.codigo_cg1 || 'Sin código' }}</p>
              <h1 class="text-xl font-bold text-slate-800 leading-tight mt-1">{{ item.descripcion_item }}</h1>
              <p class="text-sm text-slate-500 mt-1">{{ item.marca || '' }}</p>
            </div>
            <span v-if="estado" :class="['text-xs font-semibold px-2.5 py-1 rounded-full border whitespace-nowrap', estado.cls]">{{ estado.label }}</span>
          </div>

          <div class="mt-5 text-center bg-slate-50 rounded-xl py-4 border border-slate-100">
            <p class="text-xs uppercase tracking-wide text-slate-500">Stock actual</p>
            <p class="text-4xl font-bold font-mono text-slate-800">{{ item.cantidad_en_stock }}</p>
            <p class="text-sm text-slate-500">{{ item.unidad }} · mínimo {{ item.cantidad_critica }}</p>
          </div>

          <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
            <div><dt class="text-slate-400 text-xs">Ubicación</dt><dd class="font-medium text-slate-700">{{ item.ubicacion || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Área</dt><dd class="font-medium text-slate-700">{{ item.area || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Consumible</dt><dd class="font-medium text-slate-700">{{ item.consumible || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Actividad</dt><dd class="font-medium text-slate-700">{{ item.actividad || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Solicitante</dt><dd class="font-medium text-slate-700">{{ item.solicitante || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Fecha solicitud</dt><dd class="font-mono text-xs font-medium text-slate-700">{{ item.fecha_solicitud || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Última revisión</dt><dd class="font-mono text-xs font-medium text-slate-700">{{ item.fecha_ultima_revision || '—' }}</dd></div>
            <div><dt class="text-slate-400 text-xs">Vencimiento</dt><dd class="font-mono text-xs font-medium text-slate-700">{{ item.fecha_vencimiento || '—' }}</dd></div>
            <div class="col-span-2" v-if="item.observaciones"><dt class="text-slate-400 text-xs">Observaciones</dt><dd class="font-medium text-slate-700">{{ item.observaciones }}</dd></div>
          </dl>
        </section>

        <div v-if="successMsg" class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-center font-medium">
          ✓ {{ successMsg }}
        </div>

        <!-- Botones de acción -->
        <section v-if="!tipo && !editing" class="space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <button @click="selectTipo('INGRESO')" class="bg-emerald-600 active:bg-emerald-700 text-white rounded-2xl py-5 text-lg font-bold shadow">
              + Ingreso
            </button>
            <button @click="selectTipo('EGRESO')" :disabled="Number(item.cantidad_en_stock) <= 0" class="bg-orange-500 active:bg-orange-600 disabled:opacity-40 text-white rounded-2xl py-5 text-lg font-bold shadow">
              − Retiro
            </button>
          </div>
          <button @click="startEdit" class="w-full bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-2xl py-3.5 text-sm font-semibold shadow-xs">
            Editar datos del ítem
          </button>
        </section>

        <!-- Formulario Movimiento -->
        <section v-else-if="tipo" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
          <h2 :class="['text-lg font-bold', tipo === 'INGRESO' ? 'text-emerald-700' : 'text-orange-600']">
            {{ tipo === 'INGRESO' ? 'Registrar ingreso' : 'Registrar retiro' }}
          </h2>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Cantidad ({{ item.unidad }})</label>
            <input v-model.number="cantidad" type="number" inputmode="decimal" min="0" step="any" autofocus
              class="w-full text-2xl text-center border border-slate-300 rounded-xl py-3 focus:ring-2 focus:ring-slate-400 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Observaciones (opcional)</label>
            <textarea v-model="observaciones" rows="2" class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-slate-400 focus:outline-none"></textarea>
          </div>
          <p v-if="formError" class="text-sm text-red-600">{{ formError }}</p>
          <div class="grid grid-cols-2 gap-3">
            <button @click="tipo = null" class="py-3 rounded-xl border border-slate-300 text-slate-700 font-medium">Cancelar</button>
            <button @click="submit" :disabled="saving"
              :class="['py-3 rounded-xl text-white font-bold disabled:opacity-50', tipo === 'INGRESO' ? 'bg-emerald-600' : 'bg-orange-500']">
              {{ saving ? 'Guardando...' : 'Confirmar' }}
            </button>
          </div>
        </section>

        <!-- Formulario Edición Completa -->
        <section v-else-if="editing" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-3">
          <h2 class="text-lg font-bold text-slate-800">Editar datos del ítem</h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="sm:col-span-2">
              <label class="block text-xs font-medium text-slate-600 mb-1">Descripción</label>
              <input v-model="editForm.descripcion_item" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Código CG1</label>
              <input v-model="editForm.codigo_cg1" type="text" class="w-full font-mono border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Marca</label>
              <input v-model="editForm.marca" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Área</label>
              <select v-model="editForm.area" class="w-full border border-slate-300 rounded-xl px-3 py-2 bg-white">
                <option value="">Seleccionar</option>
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
              <label class="block text-xs font-medium text-slate-600 mb-1">Ubicación</label>
              <input v-model="editForm.ubicacion" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Stock actual</label>
              <input v-model.number="editForm.cantidad_en_stock" type="number" step="any" class="w-full font-mono border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Cantidad crítica</label>
              <input v-model.number="editForm.cantidad_critica" type="number" step="any" class="w-full font-mono border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Unidad</label>
              <input v-model="editForm.unidad" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Consumible</label>
              <input v-model="editForm.consumible" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Actividad</label>
              <input v-model="editForm.actividad" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Solicitante</label>
              <input v-model="editForm.solicitante" type="text" class="w-full border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Fecha solicitud</label>
              <input v-model="editForm.fecha_solicitud" type="date" class="w-full font-mono border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Última revisión</label>
              <input v-model="editForm.fecha_ultima_revision" type="date" class="w-full font-mono border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Fecha vencimiento</label>
              <input v-model="editForm.fecha_vencimiento" type="date" class="w-full font-mono border border-slate-300 rounded-xl px-3 py-2" />
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-medium text-slate-600 mb-1">Observaciones</label>
              <textarea v-model="editForm.observaciones" rows="2" class="w-full border border-slate-300 rounded-xl px-3 py-2"></textarea>
            </div>
          </div>

          <p v-if="editError" class="text-sm text-red-600">{{ editError }}</p>
          <div class="grid grid-cols-2 gap-3 pt-2">
            <button @click="editing = false" class="py-3 rounded-xl border border-slate-300 text-slate-700 font-medium">Cancelar</button>
            <button @click="saveEdit" :disabled="savingEdit" class="py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold disabled:opacity-50">
              {{ savingEdit ? 'Guardando...' : 'Guardar cambios' }}
            </button>
          </div>
        </section>

        <!-- Últimos movimientos -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
          <h2 class="font-semibold text-slate-700 mb-3">Últimos movimientos</h2>
          <p v-if="movements.length === 0" class="text-sm text-slate-500">Sin movimientos registrados.</p>
          <ul v-else class="divide-y divide-slate-100">
            <li v-for="m in movements" :key="m.id" class="py-2 flex items-center justify-between text-sm">
              <div>
                <span :class="m.tipo_movimiento === 'INGRESO' ? 'text-emerald-600' : 'text-orange-600'" class="font-semibold">
                  {{ m.tipo_movimiento === 'INGRESO' ? '+' : '−' }}{{ m.cantidad }}
                </span>
                <span class="text-slate-500 ml-2">{{ m.user_name }}</span>
              </div>
              <span class="text-slate-400 text-xs">{{ formatDate(m.created_at) }}</span>
            </li>
          </ul>
        </section>
      </template>
    </main>
  </div>
</template>
