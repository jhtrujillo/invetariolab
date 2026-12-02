import { createRouter, createWebHistory } from 'vue-router'
import MainDashboardView from '../views/MainDashboardView.vue'
import LoginView from '../views/auth/LoginView.vue'
import InventarioView from '../views/laboratorio/inventario/InventarioView.vue'
import AdminLayout from '../layouts/AdminLayout.vue'
import UsersAdminView from '../views/admin/UsersAdminView.vue'
import ProfilesAdminView from '../views/admin/ProfilesAdminView.vue'
import ProjectsAdminView from '../views/admin/ProjectsAdminView.vue'

import AlertsAdminView from '../views/admin/AlertsAdminView.vue'
import ItemScanView from '../views/laboratorio/inventario/ItemScanView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginView,
    },
    {
      path: '/',
      name: 'dashboard',
      component: MainDashboardView,
      meta: { requiresAuth: true }
    },
    {
      path: '/laboratorio/inventario',
      name: 'laboratorio.inventario',
      component: InventarioView,
      meta: { requiresAuth: true }
    },
    {
      path: '/item/:id',
      name: 'laboratorio.item',
      component: ItemScanView,
      meta: { requiresAuth: true }
    },
    {
      path: '/admin',
      component: AdminLayout,
      meta: { requiresAuth: true },
      children: [
        { path: '', redirect: '/admin/usuarios' },
        { path: 'usuarios', name: 'admin.usuarios', component: UsersAdminView },
        { path: 'perfiles', name: 'admin.perfiles', component: ProfilesAdminView },
        { path: 'proyectos', name: 'admin.proyectos', component: ProjectsAdminView },
        { path: 'alertas', name: 'admin.alertas', component: AlertsAdminView },
      ]
    },
  ],
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('auth_token')
  if (to.meta.requiresAuth && !token) {
    next({ name: 'login', query: to.fullPath !== '/' ? { redirect: to.fullPath } : {} })
  } else if (to.name === 'login' && token) {
    next({ name: 'dashboard' })
  } else {
    next()
  }
})

export default router
