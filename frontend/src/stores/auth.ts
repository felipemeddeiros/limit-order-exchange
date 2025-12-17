import { defineStore } from 'pinia'
import api from '@/lib/axios'
import router from '@/router'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as null | { user_id: number; email: string },
    loading: false,
    error: null as null | string,
  }),

  actions: {
    async fetchUser() {
      this.loading = true
      try {
        const { data } = await api.get('/api/profile')
        this.user = data
      } catch {
        this.user = null
      } finally {
        this.loading = false
      }
    },

    async register(name: string, email: string, password: string) {
      this.loading = true
      this.error = null
      try {
        await api.get('/sanctum/csrf-cookie') // important for cookies
        await api.post('/register', { name, email, password, password_confirmation: password })
        await this.fetchUser()
        router.push('/dashboard')
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Registration failed'
      } finally {
        this.loading = false
      }
    },

    async login(email: string, password: string) {
      this.loading = true
      this.error = null
      try {
        await api.get('/sanctum/csrf-cookie') // important for cookies
        await api.post('/login', { email, password })
        await this.fetchUser()
        router.push('/dashboard')
      } catch (err: any) {
        this.error = err.response?.data?.message || 'Login failed'
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        await api.post('/logout')
        this.user = null
        router.push('/login')
      } catch {}
    },
  },
})
