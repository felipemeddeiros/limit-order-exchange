// src/router/index.ts
import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

import Login from '@/views/Login.vue'
import Register from '@/views/Register.vue'
import Dashboard from '@/views/Dashboard.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: Login,
      meta: { guest: true },
    },
    {
      path: '/register',
      name: 'register',
      component: Register,
      meta: { guest: true },
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: Dashboard,
      meta: { requiresAuth: true },
    },
    {
      path: '/',
      redirect: '/dashboard',
    },
  ],
})

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  /**
   * If auth is still being resolved (page refresh),
   * wait until it finishes
   */
  if (auth.loading) {
    const unwatch = auth.$subscribe(() => {
      unwatch()
      next(to)
    })
    return
  }

  // 🔒 Protected route
  if (to.meta.requiresAuth && !auth.user) {
    return next('/login')
  }

  // 🚫 Guest-only route
  if (to.meta.guest && auth.user) {
    return next('/dashboard')
  }

  next()
})

export default router
