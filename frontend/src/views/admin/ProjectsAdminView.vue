<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api';

interface Project {
  id: number;
  name: string;
  description: string;
}

const projects = ref<Project[]>([]);
const isLoading = ref(false);
const showModal = ref(false);
const isEditing = ref(false);

const form = ref({
  id: 0,
  name: '',
  description: ''
});

const errorMsg = ref('');

const setAxiosHeaders = () => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
  }
};

const fetchProjects = async () => {
  isLoading.value = true;
  try {
    const response = await axios.get(`${API_URL}/projects`);
    projects.value = response.data;
  } catch (error) {
    console.error("Error fetching projects", error);
  } finally {
    isLoading.value = false;
  }
};

const openModal = (project?: Project) => {
  errorMsg.value = '';
  if (project) {
    isEditing.value = true;
    form.value = { ...project };
  } else {
    isEditing.value = false;
    form.value = { id: 0, name: '', description: '' };
  }
  showModal.value = true;
};

const saveProject = async () => {
  errorMsg.value = '';
  try {
    if (isEditing.value) {
      await axios.put(`${API_URL}/projects/${form.value.id}`, form.value);
    } else {
      await axios.post(`${API_URL}/projects`, form.value);
    }
    showModal.value = false;
    fetchProjects();
  } catch (error: any) {
    errorMsg.value = error.response?.data?.message || 'Error al guardar el proyecto.';
  }
};

const deleteProject = async (id: number) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este proyecto?')) return;
  try {
    await axios.delete(`${API_URL}/projects/${id}`);
    fetchProjects();
  } catch (error: any) {
    alert(error.response?.data?.message || 'Error al eliminar');
  }
};

onMounted(() => {
  setAxiosHeaders();
  fetchProjects();
});
</script>

<template>
  <div class="p-8">
    <div class="max-w-7xl mx-auto">
      
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Proyectos</h1>
      </div>

      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800">Directorio de Proyectos</h2>
          <button @click="openModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nuevo Proyecto
          </button>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                <th class="px-6 py-4 font-semibold w-16">ID</th>
                <th class="px-6 py-4 font-semibold w-64">Nombre</th>
                <th class="px-6 py-4 font-semibold">Descripción</th>
                <th class="px-6 py-4 font-semibold text-right w-32">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              <tr v-if="isLoading" class="animate-pulse bg-slate-50">
                <td colspan="4" class="px-6 py-8 text-center text-slate-400">Cargando proyectos...</td>
              </tr>
              <tr v-else-if="projects.length === 0">
                <td colspan="4" class="px-6 py-8 text-center text-slate-400">No hay proyectos registrados.</td>
              </tr>
              <tr v-for="project in projects" :key="project.id" class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4 text-slate-500 text-sm">#{{ project.id }}</td>
                <td class="px-6 py-4 font-medium text-slate-800">{{ project.name }}</td>
                <td class="px-6 py-4 text-slate-500 text-sm">{{ project.description || 'Sin descripción' }}</td>
                <td class="px-6 py-4 text-right space-x-3">
                  <button @click="openModal(project)" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Editar</button>
                  <button @click="deleteProject(project.id)" class="text-red-600 hover:text-red-800 font-medium text-sm">Eliminar</button>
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
          <h3 class="text-lg font-bold text-slate-800">{{ isEditing ? 'Editar Proyecto' : 'Nuevo Proyecto' }}</h3>
          <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <form @submit.prevent="saveProject" class="p-6">
          <div v-if="errorMsg" class="mb-4 p-3 bg-red-50 text-red-700 text-sm rounded-lg border border-red-100">
            {{ errorMsg }}
          </div>
          
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Nombre del Proyecto</label>
              <input v-model="form.name" required type="text" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none" />
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Descripción</label>
              <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none resize-none"></textarea>
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 mt-6">
            <button type="button" @click="showModal = false" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
              Cancelar
            </button>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm transition-colors">
              Guardar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
