# Laravel Backend Project (Dockerized)

This project is a Docker-based Laravel backend application using **Laravel 12**, **PHP 8.4**, **MySQL**, **Redis**, **Nginx**, and **Node.js**.

---

## Requirements

Make sure you have the following installed on your system:

- Docker
- Docker Compose
- Git

---

## Services Overview

The project uses the following services:

- **Nginx** – Web server (port `8080`)
- **PHP-FPM (8.4)** – Application runtime
- **MySQL** – Database (port `3307`)
- **phpMyAdmin** – Database management UI (port `8082`)
- **Redis** – Cache & queue backend (port `6379`)
- **Node.js 24** – Frontend asset building (Vite)
- **Laravel Artisan** – CLI commands container

---

## Ports

| Service       | Port |
|--------------|------|
| Nginx        | 8080 |
| MySQL        | 3307 |
| phpMyAdmin   | 8082 |
| Vite Dev     | 5173 |
| Redis        | 6379 |

---

## Environment Setup

1. Copy environment file:
```bash
cp .env.example .env.docker

Build & Run the Project
1. Build containers

docker compose build

2. Start containers

docker compose up -d

Application Setup
Install PHP dependencies

docker compose exec app composer install

Generate application key

docker compose exec app php artisan key:generate

Run migrations

docker-compose exec app php artisan migrate

Frontend Assets

Frontend dependencies and build process are already handled in the Dockerfile:

npm install
npm run build

For development with Vite:

docker-compose exec app npm run dev

Artisan Commands

You can run Artisan commands using the dedicated container:

docker-compose run --rm artisan migrate
docker-compose run --rm artisan optimize
docker-compose run --rm artisan queue:work

phpMyAdmin Access

Open your browser and go to:

http://localhost:8082

Redis

Redis is available at:

redis:6379


Used for cache, sessions, and queues.

File Permissions

Storage and cache permissions are handled automatically in the Dockerfile:

storage/
bootstrap/cache/

Stop Containers
docker-compose down


To remove volumes as well:

docker-compose down -v

Tech Stack

Laravel 12

PHP 8.4 (FPM)

MySQL

Redis

Nginx

Docker & Docker Compose

Node.js 24

Vite

Inertia.js
