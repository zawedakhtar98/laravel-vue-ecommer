import { createRouter, createWebHistory } from 'vue-router'
import customerRoutes from '@/customer/routes'
import { useAuthStore } from '@/customer/stores/auth'

const routes = [...customerRoutes]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to) => {
  const authStore = useAuthStore()
  const isAuthenticated = await authStore.checkAuth()

  if (to.meta.requiresAuth && !isAuthenticated) {
    return { path: '/login' }
  }

  if (to.meta.guestOnly && isAuthenticated) {
    return { path: '/' }
  }
  if (to.meta.requiresAuth && isAuthenticated && to.name === 'login') {
    return { path: '/' }
  }
})

export default router
