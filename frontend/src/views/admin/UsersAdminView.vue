<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api';
const router = useRouter();

interface User {
  id: number;
  name: string;
  email: string;
}

const users = ref<User[]>([]);
const isLoading = ref(false);
const showModal = ref(false);
const isEditing = ref(false);
const form = ref({ id: 0, name: '', email: '', password: '' });
const errorMsg = ref('');

// Auth token logic
const setAxiosHeaders = () => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
  }
};

const handleLogout = async () => {
  try {
    await axios.post(`${API_URL}/logout`);
  } catch (e) { }
  localStorage.removeItem('auth_token');
  router.push('/login');
};

const fetchUsers = async () => {
  isLoading.value = true;
  try {
    const response = await axios.get(`${API_URL}/users`);
    users.value = response.data;
  } catch (error) {
    console.error("Error fetching users", error);
  } finally {
    isLoading.value = false;
  }
};

const openModal = (user?: User) => {
  errorMsg.value = '';
  if (user) {
    isEditing.value = true;
    form.value = { id: user.id, name: user.name, email: user.email, password: '' };
  } else {
    isEditing.value = false;
    form.value = { id: 0, name: '', email: '', password: '' };
  }
  showModal.value = true;
};

const saveUser = async () => {
  errorMsg.value = '';
  try {
    if (isEditing.value) {
      await axios.put(`${API_URL}/users/${form.value.id}`, form.value);
    } else {
      await axios.post(`${API_URL}/users`, form.value);
    }
    showModal.value = false;
    fetchUsers();
  } catch (error: any) {
    errorMsg.value = error.response?.data?.message || 'Error al guardar el usuario.';
  }
};

const deleteUser = async (id: number) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este usuario?')) return;
  try {
    await axios.delete(`${API_URL}/users/${id}`);
    fetchUsers();
  } catch (error: any) {
    alert(error.response?.data?.message || 'Error al eliminar');
  }
};

onMounted(() => {
  setAxiosHeaders();
  fetchUsers();
});
</script>

<template>
  <div class="min-h-screen bg-slate-50 p-8">
    <div class="max-w-7xl mx-auto">
      
      <!-- HEADER COMPARTIDO -->
      <div class="flex justify-between items-center bg-white border border-slate-100 rounded-xl p-4 shadow-sm mb-6">
        <div class="flex items-center space-x-3">
          <button
            @click="router.push('/')"
            class="flex items-center text-slate-500 hover:text-fuchsia-700 transition-colors group cursor-pointer border-none bg-transparent"
          >
            <div class="p-2 bg-slate-50 group-hover:bg-fuchsia-50 rounded-lg mr-2 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
            </div>
            <span class="font-semibold text-sm">Volver al Inventario</span>
          </button>
        </div>
        
        <h1 class="text-xl font-bold text-slate-800 flex items-center">
          Administración de Usuarios
        </h1>
        
        <button
          @click="handleLogout"
          class="flex items-center text-slate-500 hover:text-red-600 transition-colors group cursor-pointer border-none bg-transparent"
        >
          <span class="font-semibold text-sm mr-2">Cerrar Sesión</span>
          <div class="p-2 bg-slate-50 group-hover:bg-red-50 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
          </div>
        </button>
      </div>

      <!-- PANEL PRINCIPAL -->
      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800">Usuarios del Sistema</h2>
          <button @click="openModal()" class="bg-fuchsia-600 hover:bg-fuchsia-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center shadow-sm hover:shadow">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nuevo Usuario
          </button>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                <th class="px-6 py-4 font-semibold">ID</th>
                <th class="px-6 py-4 font-semibold">Nombre</th>
                <th class="px-6 py-4 font-semibold">Correo Electrónico</th>
                <th class="px-6 py-4 font-semibold text-right">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              <tr v-if="isLoading" class="animate-pulse bg-slate-50">
                <td colspan="4" class="px-6 py-8 text-center text-slate-400">Cargando usuarios...</td>
              </tr>
              <tr v-else-if="users.length === 0">
                <td colspan="4" class="px-6 py-8 text-center text-slate-400">No hay usuarios registrados.</td>
              </tr>
              <tr v-for="user in users" :key="user.id" class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4 text-slate-500 text-sm">#{{ user.id }}</td>
                <td class="px-6 py-4 font-medium text-slate-800">{{ user.name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ user.email }}</td>
                <td class="px-6 py-4 text-right space-x-3">
                  <button @click="openModal(user)" class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">Editar</button>
                  <button @click="deleteUser(user.id)" class="text-red-600 hover:text-red-800 font-medium text-sm transition-colors">Eliminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
    
    <!-- MODAL -->
    <div v-if="showModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
          <h3 class="text-lg font-bold text-slate-800">{{ isEditing ? 'Editar Usuario' : 'Nuevo Usuario' }}</h3>
          <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <form @submit.prevent="saveUser" class="p-6">
          <div v-if="errorMsg" class="mb-4 p-3 bg-red-50 text-red-700 text-sm rounded-lg border border-red-100">
            {{ errorMsg }}
          </div>
          
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre</label>
              <input v-model="form.name" required type="text" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 outline-none transition-all" />
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Correo Electrónico</label>
              <input 
                v-model="form.email" 
                required 
                type="email" 
                :disabled="isEditing && form.email === 'jhtrujillo@cenicana.org'"
                :class="isEditing && form.email === 'jhtrujillo@cenicana.org' ? 'bg-slate-100 cursor-not-allowed text-slate-500' : ''"
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 outline-none transition-all" 
              />
              <p v-if="isEditing && form.email === 'jhtrujillo@cenicana.org'" class="text-xs text-fuchsia-600 mt-1">
                El correo del administrador principal no se puede cambiar para no perder el acceso.
              </p>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Contraseña {{ isEditing ? '(dejar en blanco para no cambiar)' : '' }}</label>
              <input v-model="form.password" :required="!isEditing" type="password" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-fuchsia-500 focus:border-fuchsia-500 outline-none transition-all" />
            </div>
          </div>
          
          <div class="mt-8 flex justify-end space-x-3">
            <button type="button" @click="showModal = false" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
              Cancelar
            </button>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-fuchsia-600 rounded-lg hover:bg-fuchsia-700 shadow-sm transition-colors">
              Guardar Usuario
            </button>
          </div>
        </form>
      </div>
    </div>
    
  </div>
</template>
