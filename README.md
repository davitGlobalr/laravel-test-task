# Laravel Test Task

Ticket CRM: Ticket widget, API, and admin panel.

## Requirements

- Docker and Docker Compose
- Node.js 18+ and PHP 8.4 — for running without Docker

---

## Running with Docker Compose

### 1. Init containers

```bash
# Build and start all services
docker compose up -d --build
```

Services:

| Service       | Port  | Description                 |
|---------------|-------|-----------------------------|
| **nginx**     | 8097  | Web server (application)    |
| **app**       | —     | PHP-FPM (internal)          |
| **db**        | 33308 | MySQL 8.0                   |
| **redis**     | 16380 | Redis                       |
| **phpmyadmin**| 8098  | phpMyAdmin                  |
| **node**      | 5173  | Vite (frontend, hot reload)  |

### 2. Environment variables

```bash
cp .env.example .env
```

Check in `.env`:
 
### 3. Composer

```bash
# PHP dependencies
docker compose exec app composer install

# Application key (if not set yet)
docker compose exec app php artisan key:generate
```

### 4. Migrations and seeders

```bash
# Migrations
docker compose exec app php artisan migrate

# Seeders
docker compose exec app php artisan db:seed
```

Credentials after seeding:

- **Admin:** `admin@example.com` / `password`
- **Manager:** `manager@example.com` / `password`

### 5. Queue workers

```bash
# In background
docker compose exec -d app php artisan queue:work

# Or in a separate terminal
docker compose exec app php artisan queue:work
```

Restart workers:

```bash
docker compose exec app php artisan queue:restart
```

### 6. Node (Vite) — styles and scripts

**Via Docker** (the `node` service is already in compose):

**Local/Dev**:

```bash
docker compose exec node npm run dev
```

Production build:

```bash
docker compose exec node npm run build
```

### 7. Storage link (files, media)

```bash
docker compose exec app php artisan storage:link
```

### 8. Config cache

```bash
docker compose exec app php artisan optimize
```

---

## URLs

| What        | URL                                                    |
|-------------|--------------------------------------------------------|
| Site        | http://localhost:8097                                  |
| Widget      | http://localhost:8097/widget                           |
| Login       | http://localhost:8097/login                            |
| Admin       | http://localhost:8097/admin/dashboard                 |
| API: create ticket | `POST http://localhost:8097/api/tickets/store`  |
| API: statistics    | `GET http://localhost:8097/api/tickets/statistics` |
| Swagger (if enabled) | http://localhost:8097/api/documentation          |
| phpMyAdmin  | http://localhost:8098                                 |

---

## Embedding the widget (iframe)

Embed the ticket form on any page by using an iframe. Replace the `src` URL with your deployment URL (e.g. `https://your-domain.com/widget`).

```html
<iframe
    src="http://localhost:8097/widget"
    sandbox="allow-same-origin allow-scripts allow-forms"
    title="Ticket form"
    frameborder="0"
    style="border: 1px solid #e5e7eb; border-radius: 0.5rem; height: 900px; min-width: 550px;"
></iframe>
```

- **sandbox:** `allow-same-origin allow-scripts allow-forms` — allows the form to run scripts and submit; adjust if your CSP or security policy requires it.
- **title** — set for accessibility.
- **src** — use your app’s widget URL (e.g. `https://your-domain.com/widget` in production).

---

## Tests

```bash
# With testing environment
docker compose exec app php artisan test --env=testing
```

Before running tests:

```bash
docker compose exec app php artisan migrate --env=testing
```
---

## Stopping

```bash
docker compose down
```

With database volumes removed:

```bash
docker compose down -v
```
