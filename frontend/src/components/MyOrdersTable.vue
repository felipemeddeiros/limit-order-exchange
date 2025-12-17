<template>
  <div class="overflow-x-auto">
    <table class="max-h-[400px] w-full text-sm border-collapse">
      <thead class="sticky top-0 bg-gray-100">
      <tr>
        <th class="px-3 py-2">Symbol</th>
        <th class="px-3 py-2">Side</th>
        <th class="px-3 py-2 text-right">Amount</th>
        <th class="px-3 py-2 text-right">Price</th>
        <th class="px-3 py-2 text-right">Status</th>
        <th class="px-3 py-2 text-right">Action</th>
      </tr>
      </thead>

      <tbody>
      <tr v-for="order in ordersStore.myOrders" :key="order.id">
        <td class="px-3 py-2">{{ order.symbol }}</td>
        <td class="px-3 py-2 capitalize" :class="order.side === 'buy' ? 'text-green-600' : 'text-red-600'">
          {{ order.side.toUpperCase() }}
        </td>
        <td class="px-3 py-2 text-right">
          {{ Number(order.amount).toFixed(6) }}
        </td>
        <td class="px-3 py-2 text-right">
          ${{ Number(order.price).toFixed(2) }}
        </td>
        <td class="px-3 py-2 text-right" :class="statusClass(order.status)">
          {{ statusLabel(order.status) }}
        </td>
        <td class="px-3 py-2 text-right">
          <button
            v-if="order.status === 1"
            @click="cancel(order.id)"
            class="px-2 py-1 text-xs bg-red-500 text-white rounded"
          >
            Cancel
          </button>
        </td>
      </tr>

      <tr v-if="!ordersStore.myOrders.length">
        <td colspan="5" class="text-center py-4 text-gray-500">
          No orders yet
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useOrdersStore } from '@/stores/orders'

const ordersStore = useOrdersStore()

onMounted(() => {
  ordersStore.fetchMyOrders()
})

async function cancel(id: number) {
  await ordersStore.cancelOrder(id)
}

function statusLabel(status: number) {
  switch (status) {
    case 1:
      return 'Open'
    case 2:
      return 'Filled'
    case 3:
      return 'Cancelled'
    default:
      return 'Unknown'
  }
}

function statusClass(status: number) {
  switch (status) {
    case 1:
      return 'text-blue-600'
    case 2:
      return 'text-green-600'
    case 3:
      return 'text-gray-500'
    default:
      return 'text-gray-400'
  }
}
</script>
