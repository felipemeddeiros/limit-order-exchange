<template>
  <div class="p-4 border rounded mb-4 max-w-md">
    <h2 class="text-lg font-bold mb-2">Place Limit Order</h2>
    <form @submit.prevent="submit">
      <div class="mb-2">
        <label class="block mb-1">Symbol</label>
        <select v-model="symbol" class="w-full p-2 border rounded">
          <option value="BTC">BTC</option>
          <option value="ETH">ETH</option>
        </select>
      </div>

      <div class="mb-2">
        <label class="block mb-1">Side</label>
        <select v-model="side" class="w-full p-2 border rounded">
          <option value="buy">Buy</option>
          <option value="sell">Sell</option>
        </select>
      </div>

      <div class="mb-2">
        <label class="block mb-1">Price</label>
        <input
          v-model.number="price"
          type="number"
          min="0"
          step="0.00000001"
          class="w-full p-2 border rounded"
        />
      </div>

      <div class="mb-2">
        <label class="block mb-1">Amount</label>
        <input
          v-model.number="amount"
          type="number"
          min="0"
          step="0.00000001"
          class="w-full p-2 border rounded"
        />
      </div>

      <button type="submit" class="w-full bg-green-600 text-white p-2 rounded">
        Place Order
      </button>
    </form>
    <div v-if="error" class="text-red-600 mt-2">{{ error }}</div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useOrdersStore } from '@/stores/orders'

const ordersStore = useOrdersStore()
const symbol = ref('BTC')
const side = ref<'buy' | 'sell'>('buy')
const price = ref<number>(0)
const amount = ref<number>(0)
const error = ref('')

const submit = async () => {
  error.value = ''
  try {
    await ordersStore.placeOrder(side.value, symbol.value, price.value, amount.value)
    price.value = 0
    amount.value = 0
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Failed to place order'
  }
}
</script>
