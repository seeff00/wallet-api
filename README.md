# 💰 Laravel Wallet API

A Laravel-based wallet API that supports JWT authentication, wallet balance management, deposits, withdrawals, and
peer-to-peer transfers. Built with Docker, NGINX, and MariaDB.

---

## 🚀 Features

- User Registration & Login (JWT-based)
- Wallet management using [Laravel Wallet](https://github.com/bavix/laravel-wallet)
- API Documentation using Swagger (L5 Swagger)
- Containerized with Docker (PHP, NGINX, MariaDB)
- Windows-compatible setup

---

## 🛠️ Getting Started

### Prerequisites

- [Docker Desktop (Windows)](https://www.docker.com/products/docker-desktop/)
- Git / terminal access

---

### 🧱 Project Setup

```bash
# 1. Clone the project
git clone https://github.com/seeff00/wallet_api.git
cd wallet_api

# 2. Build and start the containers
docker compose up -d --build

# 3. Enter to subfolder 'src'
cd src

# 4. Install Laravel inside container
docker compose exec wallet_api composer install

# 5. Generate JWT secret key
docker compose exec wallet_api php artisan jwt:secret

# 6. Run migrations
docker compose exec wallet_api php artisan migrate

# 7. (Optional) Generate Swagger docs
docker compose exec wallet_api php artisan l5-swagger:generate
```

## 📋 API Endpoint Summary

| Method | URI                  | Description                | Auth Required |
|--------|----------------------|----------------------------|---------------|
| GET    | /api/documentation   | Swagger documentation      | ❌             |
| POST   | /api/register        | Register a new user        | ❌             |
| POST   | /api/login           | Authenticate and get token | ❌             |
| GET    | /api/wallet/balance  | Get wallet balance         | ✅             |
| POST   | /api/wallet/deposit  | Deposit money              | ✅             |
| POST   | /api/wallet/withdraw | Withdraw money             | ✅             |
| POST   | /api/wallet/transfer | Transfer to another user   | ✅             |
