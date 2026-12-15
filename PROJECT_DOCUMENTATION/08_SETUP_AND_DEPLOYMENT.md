# 08. Setup and Deployment Documentation

## 1. Independent Deployment Capability
Both applications are **fully decoupled** and can be deployed independently:
- **Frontend (`frontend/`)**: Static-exported (`output: "export"`) into `frontend/out/`, deployable to any static host, Hostinger `public_html`, Vercel, or CDN.
- **Backend (`backend/`)**: Standard Laravel 8 PHP application deployable to Hostinger PHP Cloud/Shared hosting (`public_html/admin/`), VPS, or Apache/Nginx + PHP-FPM.

---

## 2. Environment Variables (Names & Purposes Only)

### Frontend (`frontend/.env.local` / `.env.example`)
| Variable Name | Purpose |
| :--- | :--- |
| `NEXT_PUBLIC_API_BASE_URL` | Base URL of the Laravel REST API (e.g. `http://127.0.0.1:8001/api/v1` locally or `https://admin.aromabites.in/api/v1` in production). |

### Backend (`backend/.env` / `.env.example`)
| Variable Name | Purpose |
| :--- | :--- |
| `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL` | Laravel application identity, environment mode, encryption key, debug toggle, and base URL. |
| `LOG_CHANNEL`, `LOG_DEPRECATIONS_CHANNEL`, `LOG_LEVEL` | Logging driver and severity level. |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | MySQL connection parameters. |
| `BROADCAST_DRIVER`, `CACHE_DRIVER`, `FILESYSTEM_DRIVER`, `QUEUE_CONNECTION` | Runtime drivers (`file`, `local`, `sync`). |
| `SESSION_DRIVER`, `SESSION_LIFETIME` | File-based sessions; `SESSION_LIFETIME=15` (15 minutes). |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Outbound SMTP mail settings. |
| `SANCTUM_STATEFUL_DOMAINS`, `SESSION_DOMAIN`, `CORS_ALLOWED_ORIGINS` | Allowed domains for Sanctum, session cookies, and CORS. |

---

## 3. Local Development Commands

### Backend (Laravel 8 + PHP 8.2 + MySQL)
```bash
cd backend
composer install
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php database/seed_cms_content.php
php artisan serve --port=8001
```

### Frontend (Next.js 16)
```bash
cd frontend
npm install
npm run dev        # Runs on http://localhost:3000
npm run build      # Generates static export in frontend/out/
npm run lint       # Runs ESLint
```

---

## 4. Production Deployment (Hostinger)
- **Backend (`admin.aromabites.in`)**:
  - Uploaded to `public_html/admin/` with `backend/.htaccess` routing requests into `public/index.php` (or subdomain document root set to `public_html/admin/public`).
  - Writable permissions (`775`) required on `storage/`, `bootstrap/cache/`, and `public/uploads/`.
  - Clear/refresh caches after `.env` changes: `php artisan config:clear && php artisan route:clear`.
- **Frontend (`aromabites.in`)**:
  - Set `NEXT_PUBLIC_API_BASE_URL=https://admin.aromabites.in/api/v1` before running `npm run build`, then upload `frontend/out/` contents to `public_html/`.
