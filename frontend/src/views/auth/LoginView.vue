<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const email = ref('')
const password = ref('')
const errorMsg = ref('')
const loading = ref(false)

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api'

const handleLogin = async () => {
  loading.value = true
  errorMsg.value = ''
  
  try {
    const response = await axios.post(`${API_URL}/login`, {
      email: email.value,
      password: password.value
    })
    
    if (response.data.access_token) {
      localStorage.setItem('auth_token', response.data.access_token)
      localStorage.setItem('user_email', response.data.user.email)
      axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.access_token}`
      const redirect = router.currentRoute.value.query.redirect
      router.push(typeof redirect === 'string' && redirect.startsWith('/') ? redirect : '/')
    }
  } catch (error: any) {
    if (error.response?.data?.errors?.email) {
      errorMsg.value = error.response.data.errors.email[0]
    } else {
      errorMsg.value = 'Ocurrió un error al intentar iniciar sesión. Por favor, intenta de nuevo.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-100 p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border border-slate-200">
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Portal de Biotecnología</h1>
        <p class="text-slate-500 mt-2">Inicia sesión para acceder al sistema</p>
      </div>

      <div v-if="errorMsg" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
        {{ errorMsg }}
      </div>

      <form @submit.prevent="handleLogin" class="space-y-6">
        <div>
          <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Correo Electrónico</label>
          <input
            id="email"
            v-model="email"
            type="email"
            required
            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
            placeholder="admin@ejemplo.com"
          />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Contraseña</label>
          <input
            id="password"
            v-model="password"
            type="password"
            required
            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
            placeholder="••••••••"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors flex justify-center items-center"
          :class="{ 'opacity-70 cursor-not-allowed': loading }"
        >
          <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ loading ? 'Iniciando sesión...' : 'Ingresar' }}
        </button>
      </form>
    </div>
  </div>
</template>
