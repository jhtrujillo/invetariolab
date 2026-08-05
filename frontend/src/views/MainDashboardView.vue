<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api'
const router = useRouter()

const user = ref<any>(null)
const userModules = ref<any[]>([])
const isAdmin = ref(false)
const isLoading = ref(true)

const fetchUserData = async () => {
  try {
    const token = localStorage.getItem('auth_token')
    if (token) {
      axios.defaults.headers.common['Authorization'] = 'Bearer ' + token
    } else {
      router.push('/login')
      return
    }

    const response = await axios.get(`${API_URL}/me`)
    user.value = response.data
    
    // Process modules from profiles
    let modulesMap = new Map()
    if (user.value.profiles) {
      user.value.profiles.forEach((profile: any) => {
        if (profile.keyname === 'admin_maestro') {
          isAdmin.value = true
        }
        if (profile.modules) {
          profile.modules.forEach((mod: any) => {
            modulesMap.set(mod.id, mod)
          })
        }
      })
    }
    
    userModules.value = Array.from(modulesMap.values())
  } catch (error) {
    console.error("Error fetching user data", error)
    if (error.response?.status === 401) {
      handleLogout()
    }
  } finally {
    isLoading.value = false
  }
}

onMounted(() => {
  fetchUserData()
})

const handleLogout = async () => {
  try {
    await axios.post(`${API_URL}/logout`)
  } catch (e) { }
  localStorage.removeItem('auth_token')
  localStorage.removeItem('user_email')
  router.push('/login')
}
</script>

<template>
  <div class="min-h-screen flex flex-col bg-slate-50 antialiased">
    <!-- Encabezado Global -->
    <div class="w-full max-w-[98%] mx-auto px-4 pt-6">
      <div class="flex justify-between items-center bg-white border border-slate-100 rounded-xl p-4 shadow-sm">
        <div class="flex items-center space-x-3">
          <h1 class="text-xl font-bold text-slate-800 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            Panel Principal
          </h1>
        </div>
        <div class="flex items-center space-x-4">
          <span v-if="user" class="text-sm text-slate-500 font-medium mr-4">Hola, {{ user.name }}</span>

          <!-- Cerrar Sesión -->
          <button
            @click="handleLogout"
            class="flex items-center text-slate-500 hover:text-red-600 transition-colors group cursor-pointer border-none bg-transparent ml-4"
          >
            <span class="font-semibold text-sm mr-2">Cerrar Sesión</span>
            <div class="p-2 bg-slate-50 group-hover:bg-red-50 rounded-lg transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </div>
          </button>
        </div>
      </div>
    </div>

    <!-- Contenido Centrado Vertical y Horizontalmente -->
    <div class="flex-1 flex flex-col items-center justify-center px-4 py-12">
      <div class="text-center mb-10">
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Portal de Biotecnología</h2>
        <p class="text-slate-500 text-sm mt-2">Seleccione el módulo al que desea ingresar</p>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="flex flex-col items-center justify-center space-y-4">
        <div class="w-10 h-10 border-4 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
        <span class="text-slate-500 text-sm">Cargando módulos...</span>
      </div>

      <!-- Grid de Módulos Dinámico -->
      <div v-else class="flex flex-wrap gap-6 justify-center items-stretch w-full max-w-5xl">
        
        <!-- Renderizar módulos desde la DB -->
        <router-link
          v-for="mod in userModules" 
          :key="mod.id"
          class="group relative flex flex-col bg-white border border-slate-100 hover:border-emerald-200 rounded-2xl p-8 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden w-full sm:w-80 min-h-[240px]"
          :to="mod.relative_ur"
        >
          <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-teal-600 transform origin-left transition-transform duration-300"></div>
          
          <div class="flex flex-col h-full text-left">
            <div class="w-12 h-12 flex items-center justify-center bg-emerald-50 rounded-xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 mb-5 shadow-sm">
              <svg v-if="mod.relative_ur.includes('admin')" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform duration-500 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform duration-500 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-emerald-700 transition-colors">{{ mod.name }}</h3>
            <p class="text-slate-500 text-xs leading-relaxed mb-6 flex-1">{{ mod.description }}</p>
            
            <span class="inline-flex items-center text-xs font-semibold text-emerald-600 mt-auto group-hover:text-emerald-800">
              Abrir Módulo
              <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1 transform transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
              </svg>
            </span>
          </div>
        </router-link>

        <!-- Mensaje si no tiene módulos -->
        <div v-if="userModules.length === 0" class="flex flex-col items-center justify-center border-2 border-dashed border-red-200 rounded-2xl p-8 text-red-400 bg-red-50/50 w-full sm:w-80 min-h-[240px]">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <span class="text-sm font-medium text-center">No tienes módulos asignados. Contacta al administrador.</span>
        </div>

      </div>
    </div>
  </div>
</template>
