# FleetTrack — Driver Tracking Management System
### Laravel 12 + Leaflet.js + Laravel Reverb + Tailwind CSS 4

---

## 🚀 Quick Start (Laragon / Laravel Herd)

### Step 1 — Create Laravel Project

Open a terminal in `c:\laragon\www\Test map` and run:

```bash
composer create-project laravel/laravel . --prefer-dist
```

> All source files from this repo will be merged over the Laravel skeleton automatically.

---

### Step 2 — Install PHP Packages

```bash
composer require laravel/sanctum laravel/reverb
```

---

### Step 3 — Install Reverb

```bash
php artisan reverb:install
```

When prompted, select defaults. This publishes `config/reverb.php`.

---

### Step 4 — Install Frontend Packages

```bash
npm install
```

> `package.json` already includes: Alpine.js, Laravel Echo, Pusher-JS, Tailwind CSS 4, Vite.

---

### Step 5 — Create the Database

Open **phpMyAdmin** at `http://localhost/phpmyadmin` and create a database:

```sql
CREATE DATABASE driver_tracking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### Step 6 — Configure Environment

Copy `.env.example` to `.env`:

```bash
copy .env.example .env
php artisan key:generate
```

Edit `.env` if needed — defaults are already set for Laragon:

```
DB_DATABASE=driver_tracking
DB_USERNAME=root
DB_PASSWORD=           ← leave blank for Laragon default
```

---

### Step 7 — Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This creates all 6 tables and seeds:
- ✅ 1 Admin account
- ✅ 5 Driver accounts
- ✅ 2 sample Geofences

---

### Step 8 — Queue Table

```bash
php artisan queue:table
php artisan migrate
```

---

### Step 9 — Build Frontend

Development (with hot reload):
```bash
npm run dev
```

---

### Step 10 — Start Reverb WebSocket Server

Open a **second terminal** tab:

```bash
php artisan reverb:start --debug
```

Reverb will run on `ws://localhost:8080`

---

### Step 11 — Start Queue Worker

Open a **third terminal** tab:

```bash
php artisan queue:work --tries=3
```

---

### Step 12 — Serve via Laragon

Laragon automatically serves the project at:
```
http://driver-tracking.test
```

> Make sure the virtual host is set to point to `c:\laragon\www\Test map\public`

Or use the built-in PHP server:
```bash
php artisan serve
```
Then visit: `http://localhost:8000`

---

## 🔐 Login Credentials

| Role   | Email                              | Password   |
|--------|------------------------------------|------------|
| Admin  | admin@driver-tracking.test         | admin123   |
| Driver | juan@driver-tracking.test          | driver123  |
| Driver | maria@driver-tracking.test         | driver123  |
| Driver | pedro@driver-tracking.test         | driver123  |
| Driver | ana@driver-tracking.test           | driver123  |
| Driver | carlos@driver-tracking.test        | driver123  |

---

## 📁 Project Structure

```
app/
├── Events/
│   ├── LocationUpdated.php         ← Broadcasts GPS update via WebSocket
│   └── DriverStatusChanged.php     ← Broadcasts status changes
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── DriverController.php
│   │   │   ├── MapController.php
│   │   │   ├── ReportController.php
│   │   │   └── GeofenceController.php
│   │   ├── Driver/
│   │   │   └── DriverDashboardController.php
│   │   └── Api/
│   │       ├── ApiAuthController.php  ← Sanctum token auth
│   │       ├── LocationController.php ← GPS push endpoint
│   │       └── DriverApiController.php
│   └── Middleware/
│       ├── EnsureIsAdmin.php
│       └── EnsureIsDriver.php
├── Jobs/
│   └── ProcessLocationUpdate.php   ← Queued GPS processor
├── Models/
│   ├── User.php
│   ├── Driver.php                  ← Haversine distance calc
│   ├── Location.php
│   ├── Trip.php
│   ├── Geofence.php
│   └── ActivityLog.php
└── Notifications/
    ├── DriverOfflineNotification.php
    ├── SOSAlertNotification.php
    └── GeofenceViolationNotification.php

resources/views/
├── layouts/
│   ├── app.blade.php              ← Base layout (dark mode, toast)
│   ├── admin.blade.php            ← Admin sidebar layout
│   └── driver.blade.php           ← Mobile driver layout + bottom nav
├── auth/
│   └── login.blade.php            ← Glassmorphism login page
├── admin/
│   ├── dashboard.blade.php        ← Stats + driver list + activity feed
│   ├── map.blade.php              ← Live Leaflet map + route playback
│   ├── drivers/
│   │   ├── index.blade.php
│   │   ├── show.blade.php
│   │   └── create.blade.php
│   ├── reports/
│   │   └── index.blade.php
│   └── geofences/
│       └── index.blade.php
└── driver/
    ├── map.blade.php              ← GPS tracking + SOS modal
    ├── profile.blade.php
    └── trips.blade.php
```

---

## 🔌 API Endpoints

| Method | URL                                      | Auth      | Description            |
|--------|------------------------------------------|-----------|------------------------|
| POST   | /api/auth/login                          | Public    | Get Sanctum token      |
| POST   | /api/auth/logout                         | Sanctum   | Revoke token           |
| GET    | /api/auth/me                             | Sanctum   | Current user           |
| POST   | /api/locations                           | Sanctum   | Push GPS update        |
| POST   | /api/driver/status                       | Sanctum   | Toggle online/offline  |
| POST   | /api/sos                                 | Sanctum   | Send SOS alert         |
| POST   | /api/sos/cancel                          | Sanctum   | Cancel SOS             |
| GET    | /api/drivers                             | Sanctum   | All drivers (admin)    |
| GET    | /api/drivers/{id}/locations              | Sanctum   | Location history       |
| GET    | /api/drivers/{id}/trips                  | Sanctum   | Trip list              |
| GET    | /api/drivers/{id}/trips/{tid}/path       | Sanctum   | GPS path for trip      |

---

## ⚡ WebSocket Channels

| Channel                  | Type     | Who can join         |
|--------------------------|----------|----------------------|
| `presence-drivers`       | Presence | Admin only           |
| `private-driver.{id}`    | Private  | Driver (own) + Admin |
| `App.Models.User.{id}`   | Private  | Notification channel |

### Events broadcast:
- `location.updated` — fires every GPS update
- `driver.status`    — fires on online/offline/SOS change

---

## 🏗️ Architecture Overview

```
Mobile Driver          Admin Browser
    │                       │
    │ POST /api/locations    │
    ▼                       │
[Laravel API]               │
    │                       │
    ▼                       │
[Queue Job]                 │
 ProcessLocationUpdate       │
    │                       │
    ├─ Save Location DB      │
    ├─ Update Driver DB      │
    ├─ Check Geofences       │
    └─ Broadcast Event ──────┤
                             │
                     [Reverb WS]
                             │
                    [Laravel Echo]
                             │
                    [Leaflet Map] ← Updates marker in real-time
```

---

## 🔧 Troubleshooting

**Reverb won't connect?**
- Make sure port 8080 is not blocked by firewall
- Check `.env`: `REVERB_HOST=localhost`, `REVERB_PORT=8080`
- Run: `php artisan reverb:start --debug`

**GPS not working on mobile?**
- Must be served over HTTPS for `navigator.geolocation` to work on real devices
- For local dev, use `localhost` — browsers allow GPS on localhost

**Queue jobs not processing?**
- Run `php artisan queue:work` in a separate terminal
- Check `QUEUE_CONNECTION=database` in `.env`

**Map tiles not loading?**
- OpenStreetMap requires internet access
- Tiles load from `tile.openstreetmap.org`

---

## 📦 All Commands Summary

```bash
# 1. Install project
composer create-project laravel/laravel . --prefer-dist

# 2. Install packages
composer require laravel/sanctum laravel/reverb
php artisan reverb:install
npm install

# 3. Setup database
php artisan key:generate
php artisan migrate --seed
php artisan queue:table && php artisan migrate

# 4. Start services (3 terminals)
npm run dev                    # Terminal 1: Vite frontend
php artisan reverb:start       # Terminal 2: WebSocket server
php artisan queue:work         # Terminal 3: Queue worker

# 5. Access
# Admin:  http://driver-tracking.test/admin/dashboard
# Driver: http://driver-tracking.test/driver/map
# Login:  http://driver-tracking.test/login
```
