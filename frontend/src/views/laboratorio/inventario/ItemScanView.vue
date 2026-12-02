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
  tipo.value = t
  cantidad.value = null
  observaciones.value = ''
  formError.value = ''
  successMsg.value = ''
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
            <span v-if="estado" :class="['text-xs font-semibold px-2 py-1 rounded-full border whitespace-nowrap', estado.cls]">{{ estado.label }}</span>
          </div>

          <div class="mt-5 text-center bg-slate-50 rounded-xl py-4 border border-slate-100">
            <p class="text-xs uppercase tracking-wide text-slate-500">Stock actual</p>
            <p class="text-4xl font-bold text-slate-800">{{ item.cantidad_en_stock }}</p>
            <p class="text-sm text-slate-500">{{ item.unidad }} · mínimo {{ item.cantidad_critica }}</p>
          </div>

          <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
            <div><dt class="text-slate-500">Ubicación</dt><dd class="font-medium text-slate-700">{{ item.ubicacion || '-' }}</dd></div>
            <div><dt class="text-slate-500">Área</dt><dd class="font-medium text-slate-700">{{ item.area || '-' }}</dd></div>
            <div><dt class="text-slate-500">Vencimiento</dt><dd class="font-medium text-slate-700">{{ item.fecha_vencimiento || '-' }}</dd></div>
            <div><dt class="text-slate-500">Consumible</dt><dd class="font-medium text-slate-700">{{ item.consumible || '-' }}</dd></div>
          </dl>
        </section>

        <div v-if="successMsg" class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-center font-medium">
          ✓ {{ successMsg }}
        </div>

        <!-- Botones de acción -->
        <section v-if="!tipo" class="grid grid-cols-2 gap-3">
          <button @click="selectTipo('INGRESO')" class="bg-emerald-600 active:bg-emerald-700 text-white rounded-2xl py-6 text-lg font-bold shadow">
            + Ingreso
          </button>
          <button @click="selectTipo('EGRESO')" :disabled="Number(item.cantidad_en_stock) <= 0" class="bg-orange-500 active:bg-orange-600 disabled:opacity-40 text-white rounded-2xl py-6 text-lg font-bold shadow">
            − Retiro
          </button>
        </section>

        <!-- Formulario -->
        <section v-else class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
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
