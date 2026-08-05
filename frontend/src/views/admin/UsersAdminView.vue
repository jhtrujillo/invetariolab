<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api';

interface Profile {
  id: number;
  name: string;
}

interface User {
  id: number;
  name: string;
  email: string;
  profiles: Profile[];
}

const users = ref<User[]>([]);
const availableProfiles = ref<Profile[]>([]);
const isLoading = ref(false);
const showModal = ref(false);
const isEditing = ref(false);
const form = ref({ id: 0, name: '', email: '', password: '', profile_id: null as number | null });
const errorMsg = ref('');

const setAxiosHeaders = () => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
  }
};

const fetchData = async () => {
  isLoading.value = true;
  try {
    const [usersRes, profilesRes] = await Promise.all([
      axios.get(`${API_URL}/users`),
      axios.get(`${API_URL}/profiles`)
    ]);
    users.value = usersRes.data;
    availableProfiles.value = profilesRes.data;
  } catch (error) {
    console.error("Error fetching data", error);
  } finally {
    isLoading.value = false;
  }
};

const openModal = (user?: User) => {
  errorMsg.value = '';
  if (user) {
    isEditing.value = true;
    form.value = { 
      id: user.id, 
      name: user.name, 
      email: user.email, 
      password: '',
      profile_id: user.profiles.length > 0 ? user.profiles[0].id : null
    };
  } else {
    isEditing.value = false;
    form.value = { id: 0, name: '', email: '', password: '', profile_id: null };
  }
  showModal.value = true;
};

const saveUser = async () => {
  errorMsg.value = '';
  try {
    const payload: any = { ...form.value };
    if (isEditing.value && !payload.password) {
      delete payload.password; // Don't send empty password if editing
    }

    if (isEditing.value) {
      await axios.put(`${API_URL}/users/${form.value.id}`, payload);
    } else {
      await axios.post(`${API_URL}/users`, payload);
    }
    showModal.value = false;
    fetchData();
  } catch (error: any) {
    errorMsg.value = error.response?.data?.message || 'Error al guardar el usuario.';
  }
};

const deleteUser = async (id: number) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este usuario?')) return;
  try {
    await axios.delete(`${API_URL}/users/${id}`);
    fetchData();
  } catch (error: any) {
    alert(error.response?.data?.message || 'Error al eliminar');
  }
};

onMounted(() => {
  setAxiosHeaders();
  fetchData();
});
</script>

<template>
  <div class="p-8">
    <div class="max-w-7xl mx-auto">

      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Usuarios del Sistema</h1>
      </div>

      <!-- PANEL PRINCIPAL -->
      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800">Directorio de Usuarios</h2>
          <button @click="openModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center shadow-sm hover:shadow">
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
                <th class="px-6 py-4 font-semibold w-16">ID</th>
                <th class="px-6 py-4 font-semibold">Nombre</th>
                <th class="px-6 py-4 font-semibold">Correo Electrónico</th>
                <th class="px-6 py-4 font-semibold">Perfil</th>
                <th class="px-6 py-4 font-semibold text-right">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              <tr v-if="isLoading" class="animate-pulse bg-slate-50">
                <td colspan="5" class="px-6 py-8 text-center text-slate-400">Cargando usuarios...</td>
              </tr>
              <tr v-else-if="users.length === 0">
                <td colspan="5" class="px-6 py-8 text-center text-slate-400">No hay usuarios registrados.</td>
              </tr>
              <tr v-for="user in users" :key="user.id" class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4 text-slate-500 text-sm">#{{ user.id }}</td>
                <td class="px-6 py-4 font-medium text-slate-800">{{ user.name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ user.email }}</td>
                <td class="px-6 py-4">
                  <span v-if="user.profiles && user.profiles.length > 0" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                    {{ user.profiles[0].name }}
                  </span>
                  <span v-else class="text-xs text-slate-400 italic">Sin Perfil</span>
                </td>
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
              <input v-model="form.name" required type="text" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" />
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Correo Electrónico</label>
              <input 
                v-model="form.email" 
                required 
                type="email" 
                :disabled="isEditing && form.email === 'jhtrujillo@cenicana.org'"
                :class="isEditing && form.email === 'jhtrujillo@cenicana.org' ? 'bg-slate-100 cursor-not-allowed text-slate-500' : ''"
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" 
              />
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Perfil (Rol)</label>
              <select 
                v-model="form.profile_id" 
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all bg-white"
                :disabled="isEditing && form.email === 'jhtrujillo@cenicana.org'"
              >
                <option :value="null">-- Seleccione un Perfil --</option>
                <option v-for="profile in availableProfiles" :key="profile.id" :value="profile.id">
                  {{ profile.name }}
                </option>
              </select>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
              <input v-model="form.password" :required="!isEditing" type="password" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" />
              <p v-if="isEditing" class="text-xs text-slate-500 mt-1">Déjalo en blanco para no cambiarla.</p>
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-slate-100">
            <button type="button" @click="showModal = false" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
              Cancelar
            </button>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm transition-colors">
              Guardar Usuario
            </button>
          </div>
        </form>
      </div>
    </div>
    
  </div>
</template>
