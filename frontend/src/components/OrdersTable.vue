<template>
  <!-- Symbol selector -->
  <div class="flex justify-end mb-4">
    <select
      v-model="symbol"
      class="border p-2 rounded text-sm"
    >
      <option value="BTC">BTC</option>
      <option value="ETH">ETH</option>
    </select>
  </div>

  <div class="grid grid-cols-2 gap-4">
    <!-- Buy Orders -->
    <div>
      <h2 class="text-lg font-bold">Buy Orders</h2>

      <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-sm text-gray-600">
        <tr>
          <th class="text-left px-3 py-2">Name</th>
          <th class="text-right px-3 py-2">Amount</th>
          <th class="text-right px-3 py-2">Price</th>
          <th class="text-right px-3 py-2">Action</th>
        </tr>
        </thead>

        <tbody>
        <tr
          v-for="order in ordersStore.orders.buy"
          :key="order.id"
          class="border-t hover:bg-gray-50"
        >
          <td class="px-3 py-2">
            {{ order.user.name }}
          </td>

          <td class="px-3 py-2 text-right">
            {{ Number(order.amount).toFixed(6) }}
          </td>

          <td class="px-3 py-2 text-right">
            ${{ Number(order.price).toFixed(2) }}
          </td>

          <td class="px-3 py-2 text-right">
            <button
              v-if="order.user_id === ordersStore.userId && order.status === 1"
              @click="cancel(order.id)"
              class="px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600"
            >
              Cancel
            </button>
          </td>
        </tr>

        <tr v-if="!ordersStore.orders.buy.length">
          <td colspan="4" class="text-center text-sm text-gray-500 py-4">
            No buy orders
          </td>
        </tr>
        </tbody>
      </table>
    </div>

    <!-- Sell Orders -->
    <div>
      <h2 class="text-lg font-bold">Sell Orders</h2>
      <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-sm text-gray-600">
        <tr>
          <th class="text-left px-3 py-2">Name</th>
          <th class="text-right px-3 py-2">Amount</th>
          <th class="text-right px-3 py-2">Price</th>
          <th class="text-right px-3 py-2">Action</th>
        </tr>
        </thead>

        <tbody>
        <tr
          v-for="order in ordersStore.orders.sell"
          :key="order.id"
          class="border-t hover:bg-gray-50"
        >
          <td class="px-3 py-2">
            {{ order.user.name }}
          </td>

          <td class="px-3 py-2 text-right">
            {{ Number(order.amount).toFixed(6) }}
          </td>

          <td class="px-3 py-2 text-right">
            ${{ Number(order.price).toFixed(2) }}
          </td>

          <td class="px-3 py-2 text-right">
            <button
              v-if="order.user_id === ordersStore.userId && order.status === 1"
              @click="cancel(order.id)"
              class="px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600"
            >
              Cancel
            </button>
          </td>
        </tr>

        <tr v-if="!ordersStore.orders.sell.length">
          <td colspan="4" class="text-center text-sm text-gray-500 py-4">
            No sell orders
          </td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import { useOrdersStore } from '@/stores/orders'

const ordersStore = useOrdersStore()

const symbol = ref<'BTC' | 'ETH'>('BTC')

onMounted(async () => {
  await ordersStore.fetchOrders(symbol.value)
})

watch(symbol, async (newSymbol) => {
  await ordersStore.fetchOrders(newSymbol)
})

async function cancel(orderId: number) {
  await ordersStore.cancelOrder(orderId);
}
</script>
