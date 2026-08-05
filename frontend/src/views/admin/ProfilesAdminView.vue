<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api';

interface Module {
  id: number;
  name: string;
  description: string;
  pivot?: {
    can_read: boolean;
    can_create: boolean;
    can_edit: boolean;
    can_delete: boolean;
  };
}

interface Profile {
  id: number;
  name: string;
  keyname: string;
  modules: Module[];
}

const profiles = ref<Profile[]>([]);
const availableModules = ref<Module[]>([]);
const isLoading = ref(false);
const showModal = ref(false);
const isEditing = ref(false);

const form = ref({
  id: 0,
  name: '',
  keyname: '',
  selectedModules: [] as number[],
  permissions: {} as Record<number, any>
});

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
    const [profilesRes, modulesRes] = await Promise.all([
      axios.get(`${API_URL}/profiles`),
      axios.get(`${API_URL}/modules`)
    ]);
    profiles.value = profilesRes.data;
    availableModules.value = modulesRes.data;
  } catch (error) {
    console.error("Error fetching data", error);
  } finally {
    isLoading.value = false;
  }
};

const openModal = (profile?: Profile) => {
  errorMsg.value = '';
  if (profile) {
    isEditing.value = true;
    const selected: number[] = [];
    const perms: Record<number, any> = {};
    profile.modules.forEach(m => {
      selected.push(m.id);
      perms[m.id] = {
        can_read: m.pivot ? Boolean(m.pivot.can_read) : true,
        can_create: m.pivot ? Boolean(m.pivot.can_create) : false,
        can_edit: m.pivot ? Boolean(m.pivot.can_edit) : false,
        can_delete: m.pivot ? Boolean(m.pivot.can_delete) : false,
      };
    });
    form.value = {
      id: profile.id,
      name: profile.name,
      keyname: profile.keyname,
      selectedModules: selected,
      permissions: perms
    };
  } else {
    isEditing.value = false;
    form.value = { id: 0, name: '', keyname: '', selectedModules: [], permissions: {} };
  }
  showModal.value = true;
};

const toggleModule = (modId: number) => {
  if (form.value.selectedModules.includes(modId)) {
    if (!form.value.permissions[modId]) {
      form.value.permissions[modId] = { can_read: true, can_create: false, can_edit: false, can_delete: false };
    }
  }
};

const saveProfile = async () => {
  errorMsg.value = '';
  try {
    const payload = {
      name: form.value.name,
      keyname: form.value.keyname,
      modules: form.value.selectedModules.map(id => ({
        id: id,
        can_read: form.value.permissions[id]?.can_read ?? true,
        can_create: form.value.permissions[id]?.can_create ?? false,
        can_edit: form.value.permissions[id]?.can_edit ?? false,
        can_delete: form.value.permissions[id]?.can_delete ?? false,
      }))
    };

    if (isEditing.value) {
      await axios.put(`${API_URL}/profiles/${form.value.id}`, payload);
    } else {
      await axios.post(`${API_URL}/profiles`, payload);
    }
    showModal.value = false;
    fetchData();
  } catch (error: any) {
    errorMsg.value = error.response?.data?.message || 'Error al guardar el perfil.';
  }
};

const deleteProfile = async (id: number) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este perfil?')) return;
  try {
    await axios.delete(`${API_URL}/profiles/${id}`);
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
        <h1 class="text-2xl font-bold text-slate-800">Perfiles y Permisos</h1>
      </div>

      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800">Perfiles Registrados</h2>
          <button @click="openModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nuevo Perfil
          </button>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                <th class="px-6 py-4 font-semibold">Perfil</th>
                <th class="px-6 py-4 font-semibold">Módulos Asignados</th>
                <th class="px-6 py-4 font-semibold text-right">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              <tr v-if="isLoading" class="animate-pulse bg-slate-50">
                <td colspan="3" class="px-6 py-8 text-center text-slate-400">Cargando perfiles...</td>
              </tr>
              <tr v-else-if="profiles.length === 0">
                <td colspan="3" class="px-6 py-8 text-center text-slate-400">No hay perfiles registrados.</td>
              </tr>
              <tr v-for="profile in profiles" :key="profile.id" class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4">
                  <div class="font-medium text-slate-800">{{ profile.name }}</div>
                  <div class="text-xs text-slate-400 font-mono mt-1">{{ profile.keyname }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex flex-col gap-3">
                    <div v-for="mod in profile.modules" :key="mod.id" class="flex flex-col bg-slate-50 p-2 rounded border border-slate-100">
                      <span class="inline-flex items-center text-sm font-semibold text-emerald-800 mb-1">
                        {{ mod.name }}
                      </span>
                      <div class="flex flex-wrap gap-2 text-[10px] uppercase font-bold tracking-wider" v-if="mod.pivot">
                        <span :class="mod.pivot.can_read ? 'text-blue-600 bg-blue-50 border border-blue-200' : 'text-slate-400 bg-slate-100 border border-slate-200'" class="px-2 py-0.5 rounded">Leer</span>
                        <span :class="mod.pivot.can_create ? 'text-green-600 bg-green-50 border border-green-200' : 'text-slate-400 bg-slate-100 border border-slate-200'" class="px-2 py-0.5 rounded">Crear</span>
                        <span :class="mod.pivot.can_edit ? 'text-orange-600 bg-orange-50 border border-orange-200' : 'text-slate-400 bg-slate-100 border border-slate-200'" class="px-2 py-0.5 rounded">Editar</span>
                        <span :class="mod.pivot.can_delete ? 'text-red-600 bg-red-50 border border-red-200' : 'text-slate-400 bg-slate-100 border border-slate-200'" class="px-2 py-0.5 rounded">Eliminar</span>
                      </div>
                    </div>
                    <span v-if="profile.modules.length === 0" class="text-slate-400 text-sm italic">Ninguno</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-right space-x-3 align-top">
                  <button @click="openModal(profile)" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Editar</button>
                  <button @click="deleteProfile(profile.id)" class="text-red-600 hover:text-red-800 font-medium text-sm" :disabled="profile.keyname === 'admin_maestro'" :class="{'opacity-50 cursor-not-allowed': profile.keyname === 'admin_maestro'}">Eliminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <!-- MODAL -->
    <div v-if="showModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
          <h3 class="text-lg font-bold text-slate-800">{{ isEditing ? 'Editar Perfil' : 'Nuevo Perfil' }}</h3>
          <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <form @submit.prevent="saveProfile" class="p-6 overflow-y-auto flex-1">
          <div v-if="errorMsg" class="mb-4 p-3 bg-red-50 text-red-700 text-sm rounded-lg border border-red-100">
            {{ errorMsg }}
          </div>
          
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre del Perfil</label>
              <input v-model="form.name" required type="text" placeholder="Ej. Auxiliar de Laboratorio" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none" />
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Keyname (Identificador único)</label>
              <input v-model="form.keyname" required type="text" placeholder="Ej. auxiliar_lab" :disabled="isEditing && form.keyname === 'admin_maestro'" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none disabled:bg-slate-100 disabled:text-slate-500" />
              <p class="text-xs text-slate-500 mt-1">Sin espacios, en minúsculas (ej. coordinador_lab).</p>
            </div>
            
            <div class="pt-4 border-t border-slate-100">
              <label class="block text-sm font-bold text-slate-800 mb-3">Módulos y Permisos Permitidos</label>
              
              <div v-if="isEditing && form.keyname === 'admin_maestro'" class="mb-4 p-3 bg-blue-50 text-blue-700 text-xs rounded border border-blue-100">
                El Administrador Maestro tiene acceso total por defecto ignorando estos checkboxes, pero puedes configurarlos como referencia.
              </div>

              <div class="space-y-4">
                <div v-for="mod in availableModules" :key="mod.id" class="border border-slate-200 rounded-lg overflow-hidden">
                  <!-- Módulo Header -->
                  <div class="bg-slate-50 px-4 py-3 flex items-center">
                    <input 
                      type="checkbox" 
                      :value="mod.id" 
                      v-model="form.selectedModules"
                      @change="toggleModule(mod.id)"
                      class="w-4 h-4 text-emerald-600 bg-white border-slate-300 rounded focus:ring-emerald-500 cursor-pointer" 
                    />
                    <div class="ml-3">
                      <span class="font-medium text-slate-700">{{ mod.name }}</span>
                    </div>
                  </div>
                  
                  <!-- Permisos Granulares (solo si está seleccionado) -->
                  <div v-if="form.selectedModules.includes(mod.id) && form.permissions[mod.id]" class="px-4 py-3 bg-white border-t border-slate-100">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">Permisos Específicos</p>
                    <div class="grid grid-cols-2 gap-3">
                      <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" v-model="form.permissions[mod.id].can_read" class="text-emerald-600 rounded" />
                        <span class="text-sm text-slate-700">Leer (Ver)</span>
                      </label>
                      <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" v-model="form.permissions[mod.id].can_create" class="text-emerald-600 rounded" />
                        <span class="text-sm text-slate-700">Crear (Añadir)</span>
                      </label>
                      <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" v-model="form.permissions[mod.id].can_edit" class="text-emerald-600 rounded" />
                        <span class="text-sm text-slate-700">Editar (Modificar)</span>
                      </label>
                      <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" v-model="form.permissions[mod.id].can_delete" class="text-red-500 rounded focus:ring-red-500" />
                        <span class="text-sm text-slate-700">Eliminar (Borrar)</span>
                      </label>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 mt-8 pt-4 border-t border-slate-100 shrink-0">
            <button type="button" @click="showModal = false" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
              Cancelar
            </button>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm transition-colors">
              Guardar Perfil
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
