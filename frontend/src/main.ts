// src/main.ts
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'
import { initEcho } from './lib/echo'
import { useAuthStore } from './stores/auth'
import { useOrdersStore } from '@/stores/orders'

import './assets/main.css'

const app = createApp(App)
const pinia = createPinia()
app.use(pinia)

const auth = useAuthStore()
await auth.fetchUser()

initEcho()

if (auth.user) {
  const ordersStore = useOrdersStore()
  ordersStore.subscribeRealtime(auth.user.user_id)
}

app.use(router)
app.mount('#app')
