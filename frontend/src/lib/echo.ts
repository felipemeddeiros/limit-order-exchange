import Echo from "laravel-echo";
import Pusher from "pusher-js";
import api from '@/lib/axios'

declare global {
  interface Window {
    Echo: Echo;
    Pusher: any;
  }
}

export function initEcho() {
  window.Pusher = Pusher;

  window.Echo = new Echo({
    broadcaster: "pusher",
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    encrypted: true,
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    authorizer: (channel, options) => {
      return {
        authorize: (socketId, callback) => {
          api.post('/api/broadcasting/auth', {
            socket_id: socketId,
            channel_name: channel.name
          })
            .then(response => {
              callback(false, response.data);
            })
            .catch(error => {
              callback(true, error);
            });
        }
      };
    },
  })
}

export function subscribeToUser(userId: number, callback: Function) {
  window.Echo.private(`user.${userId}`)
    .listen(".OrderCreated", (e: any) => { callback(e); })
    .listen(".OrderCanceled", (e: any) => { callback(e); })
    .listen(".OrderMatched", (e: any) => { callback(e); })
}

export function subscribeOrderBook(
  callback: (payload: any) => void
) {
  window.Echo
    .channel(`orderbook.list`)
    .listen('.OrderBookUpdated', callback)
}

