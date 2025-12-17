<template>
  <div class="p-6 max-w-screen-xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <!-- Top Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
      <!-- Wallet Card -->
      <div class="bg-white rounded-xl shadow border p-4 lg:col-span-2">
        <h2 class="text-lg font-semibold mb-4">Wallet</h2>

        <!-- USD -->
        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
          <div class="text-sm text-gray-500">USD Balance</div>
          <div class="text-xl font-bold">
            ${{ ordersStore.balances?.usd?.toFixed(2) ?? '0.00' }}
          </div>
        </div>

        <!-- Assets -->
        <div>
          <div class="text-sm font-medium text-gray-600 mb-2">Assets</div>

          <div
            v-if="ordersStore.balances?.assets && Object.keys(ordersStore.balances.assets).length"
            class="space-y-2"
          >
            <div
              v-for="(amount, symbol) in ordersStore.balances.assets"
              :key="symbol"
              class="flex justify-between items-center p-2 rounded-lg border"
            >
              <span class="font-medium">{{ symbol }}</span>
              <span class="text-sm text-gray-700">{{ amount?.toFixed(6) }}</span>
            </div>
          </div>

          <div v-else class="text-sm text-gray-500">
            No assets yet.
          </div>
        </div>
      </div>

      <!-- Place Order -->
      <div class="bg-white rounded-xl shadow border p-4 lg:col-span-3">
        <h2 class="text-lg font-semibold mb-4">Place Order</h2>
        <PlaceOrderForm />
      </div>

      <!-- Orders Section -->
      <div class="bg-white rounded-xl shadow border p-4 lg:col-span-7">
        <div class="flex justify-between items-center mb-4">
          <div class="flex border rounded-lg overflow-hidden">
            <button
              class="px-4 py-2 text-sm"
              :class="tab === 'orders' ? activeClass : inactiveClass"
              @click="tab = 'orders'"
            >
              Orders
            </button>
            <button
              class="px-4 py-2 text-sm"
              :class="tab === 'my' ? activeClass : inactiveClass"
              @click="tab = 'my'"
            >
              My Orders
            </button>
          </div>
        </div>

        <OrdersTable v-if="tab === 'orders'" />
        <MyOrdersTable v-else />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import { useOrdersStore } from '@/stores/orders'
import PlaceOrderForm from '@/components/PlaceOrderForm.vue'
import OrdersTable from '@/components/OrdersTable.vue'
import MyOrdersTable from '@/components/MyOrdersTable.vue'

const ordersStore = useOrdersStore()
const tab = ref<'orders' | 'my'>('orders')

const activeClass = 'bg-blue-600 text-white'
const inactiveClass = 'bg-gray-100 text-gray-700'

onMounted(async () => {
  await ordersStore.fetchProfile()
})
</script>
