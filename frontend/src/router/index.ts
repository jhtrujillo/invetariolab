import { createRouter, createWebHistory } from 'vue-router'
import InventarioView from '../views/laboratorio/inventario/InventarioView.vue'
import LoginView from '../views/auth/LoginView.vue'
import UsersAdminView from '../views/admin/UsersAdminView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginView
    },
    {
      path: '/',
      name: 'inventario',
      component: InventarioView,
      meta: { requiresAuth: true }
    },
    {
      path: '/usuarios',
      name: 'usuarios',
      component: UsersAdminView,
      meta: { requiresAuth: true }
    }
  ]
})

router.beforeEach((to, _from, next) => {
  const token = localStorage.getItem('auth_token')
  const userEmail = localStorage.getItem('user_email')
  
  if (to.meta.requiresAuth && !token) {
    next('/login')
  } else if (to.path === '/usuarios' && userEmail !== 'jhtrujillo@cenicana.org') {
    next('/')
  } else if (to.name === 'login' && token) {
    next({ name: 'inventario' })
  } else {
    next()
  }
})

export default router
