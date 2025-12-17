# 📊 Real-Time Trading Dashboard

A full-stack **real-time trading platform** built with **Laravel 12** and **Vue 3**, featuring authenticated users, live order updates, wallet balances, and WebSocket-powered broadcasting.

---

## ✨ Features

### 🔐 Authentication
- Secure login & registration using **Laravel Sanctum**
- Session-based authentication with CSRF protection

### 💼 Wallet & Balances
- Real-time USD balance updates
- Asset balances per symbol (BTC, ETH)
- Automatic balance refresh on order execution or cancellation

### 📈 Order Management
- Place limit **buy** and **sell** orders
- Cancel open orders
- Supports fractional amounts (e.g. `0.5`, `0.02`, `0.00002`)
- Order status tracking:
    - `1` — Open
    - `2` — Filled
    - `3` — Canceled

### 📊 Orders Dashboard
- Global order book (buy / sell)
- **My Orders** tab (user-specific orders)
- Symbol filter (BTC / ETH)
- Vertical scrolling tables with sticky headers

### ⚡ Real-Time Updates
- WebSocket broadcasting using **Laravel Echo + Pusher**
- Private user channels (`private-user.{id}`)
- Live updates for:
    - Order matched
    - Order canceled
    - Wallet balance changes

### 🧠 State Management
- Centralized state using **Pinia**
- Data refreshed automatically based on broadcast events

---

## 🛠 Tech Stack

### Backend
- **Laravel 12**
- **MySQL**
- **Laravel Sanctum**
- **Laravel Broadcasting**
- **Queues & Events**

### Frontend
- **Vue 3** (Composition API)
- **Pinia**
- **Axios**
- **Tailwind CSS**
- **Laravel Echo**
- **Pusher JS**

### Infrastructure
- **Docker & Docker Compose**
- Services:
    - App
    - Queue worker
    - Database

---

## 🧩 Architecture Overview

- Event-driven system (no polling)
- Secure private WebSocket channels
- Backend-driven filtering (by symbol & user)
- Modular frontend components:
    - Wallet
    - OrderBook
    - MyOrders
- Queue-based event processing for scalability

---

## ⚙️ Environment Setup

Create .env files for backend and frontend from the examples:
- /backend/.env.example
- /frontend/.env.example

Fill Pusher setup for backend:
```
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=your_cluster
````

Fill Pusher setup for frontend
```
VITE_PUSHER_APP_KEY=your_app_key
VITE_PUSHER_APP_CLUSTER=your_cluster
```

Run the command to get up the system
```sh 
docker-compose up
```

Run the command to install the dependencies:
```sh
docker container exec -it app composer install \
    && docker container exec -it app php artisan key:generate \
    && docker container exec -it app php artisan migrate \
    && docker container exec -it app php artisan db:seed
```

The system should be available on http://localhost:5173

### 👤 Seeded Users

| Name     | Email            | Password | USD Balance | BTC Balance | ETH Balance |
|----------|------------------|----------|-------------|-------------|-------------|
| Alice    | alice@test.com   | password | 10,000.00   | 1.25 BTC    | 10.50 ETH   |
| Bob      | bob@test.com     | password | 5,000.00    | 0.75 BTC    | 4.20 ETH    |
| Charlie  | charlie@test.com | password | 2,000.00    | 0.15 BTC    | 1.80 ETH    |

