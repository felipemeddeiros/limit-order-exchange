import { defineStore } from "pinia";
import api from "@/lib/axios";
import { subscribeToUser } from "@/lib/echo";
import { useAuthStore } from "./auth";
import { subscribeOrderBook } from "@/lib/echo"

export const useOrdersStore = defineStore("orders", {
  state: () => ({
    subscribed: false,
    orders: {
      buy: [] as any[],
      sell: [] as any[],
    },
    myOrders: [] as any[],
    balances: {
      usd: 0,
      assets: {} as Record<string, number>,
    },
    userId: null as number | null,
  }),

  actions: {
    async fetchProfile() {
      try {
        const { data } = await api.get("/api/profile");

        this.balances.usd = Number(data.balance);

        const assets: Record<string, number> = {};

        for (const asset of data.assets) {
          assets[asset.symbol] = Number(asset.amount);
        }

        this.balances.assets = assets;

        const auth = useAuthStore();
        this.userId = auth.user?.user_id || null;
      } catch (err) {
        console.error("Failed to fetch profile:", err);
      }
    },

    async fetchOrders(symbol: string) {
      try {
        const { data } = await api.get(`/api/orders?symbol=${symbol}`);
        this.orders.buy = data.filter(order => order.side === 'buy') || [];
        this.orders.sell = data.filter(order => order.side === 'sell') || [];
      } catch (err) {
        console.error("Failed to fetch orders:", err);
      }
    },

    async fetchMyOrders() {
      try {
        const { data } = await api.get('/api/my-orders')
        this.myOrders = data
      } catch (err) {
        console.error('Failed to fetch my orders:', err)
      }
    },

    async cancelOrder(orderId: number) {
      try {
        await api.post(`/api/orders/${orderId}/cancel`);
      } catch (err) {
        console.error("Failed to cancel order:", err);
      }
    },

    async placeOrder(side: "buy" | "sell", symbol: string, price: number, amount: number) {
      try {
        await api.post("/api/orders", { side, symbol, amount, price });
      } catch (err) {
        console.error("Failed to place order:", err);
      }
    },

    subscribeRealtime(userId: number) {
      if (!userId) {
        console.warn('[orders] subscribeRealtime called without userId')
        return
      }
      subscribeToUser(userId, (trade: any) => {
        this.fetchProfile();
        this.fetchMyOrders();
      });

      subscribeOrderBook(order => {
        this.fetchOrders(order.symbol);
      })
    },
  },
});
