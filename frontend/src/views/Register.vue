<template>
  <div class="max-w-md mx-auto mt-20 p-6 border rounded">
    <h1 class="text-2xl font-bold mb-4">Register</h1>
    <form @submit.prevent="submit">
      <div class="mb-2">
        <input v-model="name" type="text" placeholder="Name" class="w-full border p-2 rounded" />
      </div>
      <div class="mb-2">
        <input v-model="email" type="email" placeholder="Email" class="w-full border p-2 rounded" />
      </div>
      <div class="mb-2">
        <input v-model="password" type="password" placeholder="Password" class="w-full border p-2 rounded" />
      </div>
      <button type="submit" class="w-full bg-green-500 text-white p-2 rounded" :disabled="auth.loading">
        Register
      </button>
    </form>
    <p v-if="auth.error" class="text-red-500 mt-2">{{ auth.error }}</p>
    <p class="mt-4 text-sm">
      Already have an account?
      <router-link to="/login" class="text-blue-500">Login</router-link>
    </p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const name = ref('')
const email = ref('')
const password = ref('')

const submit = () => {
  auth.register(name.value, email.value, password.value)
}
</script>
