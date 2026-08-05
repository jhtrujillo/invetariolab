<template>
  <div class="space-y-6 w-full max-w-5xl mx-auto px-4 pt-6 pb-12">
    <!-- Encabezado -->
    <div class="flex justify-between items-center bg-white border border-slate-100 rounded-xl p-4 shadow-sm">
      <div class="flex items-center space-x-4">
        <h1 class="text-xl font-bold text-slate-800 flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
          </svg>
          Destinatarios de Alertas de Inventario
        </h1>
      </div>
    </div>

    <!-- Contenido principal -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden p-6">
      <p class="text-sm text-slate-600 mb-6">Agrega los correos electrónicos que recibirán una notificación cuando el stock de un ítem llegue a su nivel crítico o esté próximo a vencer.</p>
      
      <form @submit.prevent="saveAlertEmail" class="flex flex-col sm:flex-row gap-3 mb-8">
        <input v-model="alertForm.nombre" type="text" placeholder="Nombre (Ej. Juan Perez)" required class="flex-1 border-slate-300 rounded-lg shadow-sm focus:ring-emerald-500 px-4 py-2">
        <input v-model="alertForm.email" type="email" placeholder="Correo electrónico" required class="flex-1 border-slate-300 rounded-lg shadow-sm focus:ring-emerald-500 px-4 py-2">
        <button type="submit" :disabled="isSavingAlert" class="px-6 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 shadow-sm transition-colors disabled:opacity-50">
          {{ isSavingAlert ? 'Agregando...' : 'Agregar Destinatario' }}
        </button>
      </form>
      
      <div class="flex justify-between items-end mb-4">
        <h3 class="font-bold text-slate-700 text-lg">Correos Registrados</h3>
        <div class="relative w-64">
          <input v-model="alertSearchQuery" type="text" placeholder="Buscar correo..." class="w-full border-slate-200 rounded-lg text-sm shadow-sm px-4 py-2 pl-10">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
      </div>
      
      <div class="overflow-x-auto border border-slate-200 rounded-lg">
        <table class="w-full text-left text-sm text-slate-600">
          <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 select-none">
            <tr>
              <th class="py-3 px-4 cursor-pointer hover:bg-slate-100" @click="alertToggleSort('nombre')">Nombre <span v-if="alertSortKey === 'nombre'">{{ alertSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3 px-4 cursor-pointer hover:bg-slate-100" @click="alertToggleSort('email')">Correo <span v-if="alertSortKey === 'email'">{{ alertSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3 px-4 text-center cursor-pointer hover:bg-slate-100" @click="alertToggleSort('activo')">Recibe Alertas <span v-if="alertSortKey === 'activo'">{{ alertSortAsc ? '↑' : '↓' }}</span></th>
              <th class="py-3 px-4 text-right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="isLoadingAlerts" class="border-b border-slate-100">
              <td colspan="4" class="py-6 text-center text-slate-500">Cargando correos...</td>
            </tr>
            <tr v-else-if="alertPaginatedData.length === 0" class="border-b border-slate-100">
              <td colspan="4" class="py-6 text-center text-slate-500">No hay correos registrados.</td>
            </tr>
            <tr v-for="email in alertPaginatedData" :key="email.id" class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
              <td class="py-3 px-4 font-medium">{{ email.nombre }}</td>
              <td class="py-3 px-4">{{ email.email }}</td>
              <td class="py-3 px-4 text-center">
                <input type="checkbox" :checked="email.activo" @change="toggleAlertEmailStatus(email)" class="rounded text-emerald-600 focus:ring-emerald-500 cursor-pointer h-5 w-5">
              </td>
              <td class="py-3 px-4 text-right">
                <button @click="deleteAlertEmail(email.id)" class="text-red-500 hover:text-red-700 font-medium px-3 py-1 border border-red-100 hover:bg-red-50 rounded transition-colors">Eliminar</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <!-- Paginación Alertas -->
      <div class="mt-4 flex justify-between items-center text-sm">
        <div class="text-slate-500">
          Mostrando {{ (alertCurrentPage - 1) * alertItemsPerPage + 1 }} a {{ Math.min(alertCurrentPage * alertItemsPerPage, alertTotalItems) }} de {{ alertTotalItems }} correos
        </div>
        <div class="flex items-center space-x-2">
          <button @click="alertPrevPage" :disabled="alertCurrentPage === 1" class="px-3 py-1.5 rounded border bg-white hover:bg-slate-50 disabled:opacity-50 transition-colors">Anterior</button>
          <span class="px-3 font-medium">{{ alertCurrentPage }} / {{ alertTotalPages }}</span>
          <button @click="alertNextPage" :disabled="alertCurrentPage === alertTotalPages" class="px-3 py-1.5 rounded border bg-white hover:bg-slate-50 disabled:opacity-50 transition-colors">Siguiente</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useDataTable } from '../../composables/useDataTable';

const API_URL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

const setAxiosHeaders = () => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
  }
};

const isLoadingAlerts = ref(false);
const isSavingAlert = ref(false);
const alertEmails = ref<any[]>([]);

const alertForm = ref({
  nombre: '',
  email: ''
});

// DataTable: Alertas
const {
  searchQuery: alertSearchQuery,
  sortKey: alertSortKey,
  sortAsc: alertSortAsc,
  currentPage: alertCurrentPage,
  itemsPerPage: alertItemsPerPage,
  paginatedData: alertPaginatedData,
  totalPages: alertTotalPages,
  totalItems: alertTotalItems,
  toggleSort: alertToggleSort,
  nextPage: alertNextPage,
  prevPage: alertPrevPage,
} = useDataTable(alertEmails, ['nombre', 'email']);

const fetchAlertEmails = async () => {
  isLoadingAlerts.value = true;
  try {
    setAxiosHeaders();
    const res = await axios.get(`${API_URL}/lab/inventory-alerts`);
    alertEmails.value = res.data;
  } catch (error) {
    console.error("Error loading alert emails", error);
  } finally {
    isLoadingAlerts.value = false;
  }
};

const saveAlertEmail = async () => {
  if (!alertForm.value.nombre || !alertForm.value.email) return;
  isSavingAlert.value = true;
  try {
    setAxiosHeaders();
    await axios.post(`${API_URL}/lab/inventory-alerts`, alertForm.value);
    alertForm.value = { nombre: '', email: '' };
    await fetchAlertEmails();
  } catch (error) {
    console.error("Error saving alert email", error);
    alert('Error al guardar el correo.');
  } finally {
    isSavingAlert.value = false;
  }
};

const toggleAlertEmailStatus = async (email: any) => {
  try {
    setAxiosHeaders();
    await axios.put(`${API_URL}/lab/inventory-alerts/${email.id}`, {
      nombre: email.nombre,
      email: email.email,
      activo: !email.activo
    });
    await fetchAlertEmails();
  } catch (error) {
    console.error("Error updating alert email", error);
    alert('Error al actualizar el estado.');
  }
};

const deleteAlertEmail = async (id: number) => {
  if (!confirm('¿Estás seguro de que quieres eliminar este correo de las alertas?')) return;
  try {
    setAxiosHeaders();
    await axios.delete(`${API_URL}/lab/inventory-alerts/${id}`);
    await fetchAlertEmails();
  } catch (error) {
    console.error("Error deleting alert email", error);
    alert('Error al eliminar el correo.');
  }
};

onMounted(() => {
  fetchAlertEmails();
});
</script>
