<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api'
const router = useRouter()
const route = useRoute()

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
  <div class="min-h-screen bg-slate-50 flex">
    
    <!-- Sidebar -->
    <div class="w-64 bg-white border-r border-slate-200 flex flex-col shadow-sm">
      <div class="p-6 border-b border-slate-100 flex items-center">
        <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center mr-3 shadow-md">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <h2 class="text-lg font-bold text-slate-800">Admin</h2>
      </div>

      <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
        <router-link 
          to="/admin/usuarios" 
          class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors"
          :class="route.path.includes('/usuarios') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100'"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          Usuarios
        </router-link>

        <router-link 
          to="/admin/perfiles" 
          class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors"
          :class="route.path.includes('/perfiles') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100'"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
          </svg>
          Perfiles y Permisos
        </router-link>

        <router-link 
          to="/admin/proyectos" 
          class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors"
          :class="route.path.includes('/proyectos') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100'"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
          </svg>
          Proyectos
        </router-link>

        <router-link 
          to="/admin/alertas" 
          class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors"
          :class="route.path.includes('/alertas') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100'"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
          </svg>
          Alertas de Inventario
        </router-link>
      </div>
      
      <div class="p-4 border-t border-slate-100">
        <button
          @click="router.push('/')"
          class="flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors mb-3"
        >
          Volver al Portal
        </button>
        <button
          @click="handleLogout"
          class="flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors"
        >
          Cerrar Sesión
        </button>
      </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto">
      <router-view />
    </div>

  </div>
</template>
