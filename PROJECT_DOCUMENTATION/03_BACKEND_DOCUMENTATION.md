# 03. Backend Documentation — Laravel 8 PHP Application

## 1. Framework & Runtime Architecture
- **Framework**: Laravel `8.83.27` on PHP `^8.2`.
- **Entry Point**: `backend/public/index.php` (with root `backend/.htaccess` rewriting requests to `public/` for shared hosting).
- **Database Access**: Laravel Query Builder (`Illuminate\Support\Facades\DB`) and Eloquent Models (`User`, `Lead`, `SubscriptionPlan`, `Faq`, `CompanyProfile`).
- **Two Interfaces in One App**:
  1. **Versioned & Legacy REST API** (`backend/routes/api.php`) consumed by the Next.js frontend and external clients.
  2. **Server-Rendered Blade Admin CMS** (`backend/routes/web.php` -> `AdminViewController` + `backend/resources/views/admin/*.blade.php`).

---

## 2. Backend Directory Structure

| Path | Responsibility |
| :--- | :--- |
| `backend/app/Http/Kernel.php` | HTTP middleware stacks (`web`, `api`, and route middleware `admin.auth`). |
| `backend/app/Http/Middleware/AdminAuthMiddleware.php` | Protects `/admin/*` web routes and enforces a **15-minute (900s) inactivity session timeout**. |
| `backend/app/Http/Controllers/Api/PublicApiController.php` | Serves `/api/v1/*` and `/api/public/*` public CMS endpoints and lead submission. |
| `backend/app/Http/Controllers/Api/Admin*.php` | Sanctum-protected REST API controllers for Auth, Dashboard, Leads, Website, Plans, FAQs, Company Profile, and Media. |
| `backend/app/Http/Controllers/Admin/AdminViewController.php` | Handles Blade Admin CMS login/logout (with `RateLimiter`), dashboard, leads, website content, SEO, delivery areas, testimonials, plans, FAQs, profile, and media uploads. |
| `backend/app/Models/` | Eloquent models (`User`, `Lead`, `SubscriptionPlan`, `Faq`, `CompanyProfile`). |
| `backend/routes/api.php` | Defines `/api/v1/*`, `/api/public/*`, and `/api/admin/*` routes. |
| `backend/routes/web.php` | Defines `/admin/*` web CMS routes. |
| `backend/database/migrations/` | Single comprehensive migration creating all 19 CMS & lead tables. |
| `backend/database/seeders/` & `seed_cms_content.php` | Initial data seeder + idempotent UI-sync enrichment script. |
| `backend/resources/views/` | `layouts/admin.blade.php` + 11 Blade views under `admin/`. |

---

## 3. Request Lifecycle

```mermaid
flowchart TD
    Req["Incoming HTTP Request"] --> Htaccess["backend/.htaccess -> public/index.php"]
    Htaccess --> Kernel["App\\Http\\Kernel"]
    Kernel -->|"Path starts with /api/*"| ApiGroup["api middleware\n(HandleCors, ThrottleRequests:api, SubstituteBindings)"]
    Kernel -->|"Path starts with /admin/*"| WebGroup["web middleware\n(EncryptCookies, StartSession, ShareErrorsFromSession)"]
    ApiGroup --> PubApi["PublicApiController (/api/v1/*)"]
    ApiGroup --> Sanctum["auth:sanctum -> Admin*Controller (/api/admin/*)"]
    WebGroup -->|"/admin/login"| AdminLogin["AdminViewController::handleLogin\n(RateLimiter: 5 attempts / 15 min)"]
    WebGroup -->|"Protected /admin/*"| AdminAuth["AdminAuthMiddleware\n(Session check + 900s timeout)"]
    AdminAuth --> AdminViews["AdminViewController -> Blade Views"]
```

---

## 4. Authentication & Authorization

### A. Blade Admin Panel (`/admin/*`)
- **Login (`POST /admin/login`)**:
  - Validates `email` and `password`.
  - Uses Laravel `RateLimiter` keyed by `strtolower(email)|ip` (max **5 failed attempts**, **900-second / 15-minute** lockout).
  - Verifies password with `Hash::check()` against `users.password`.
  - Calls `$request->session()->regenerate()` and stores `admin_logged_in`, `admin_user`, `admin_email`, and `admin_last_activity = time()`.
- **Session Protection (`AdminAuthMiddleware`)**:
  - Redirects unauthenticated users to `/admin/login`.
  - Checks `(time() - admin_last_activity) > 900`; on expiry, clears session keys, invalidates session, regenerates CSRF token, and redirects to `/admin/login`.
- **Logout (`POST /admin/logout`)**:
  - Clears session keys, calls `invalidate()` and `regenerateToken()`.

### B. Admin REST API (`/api/admin/*`)
- Routes are wrapped in `auth:sanctum` (`routes/api.php`).
- **Important Gap**: `AdminAuthController::login()` currently returns `'token' => 'admin-token-' . bin2hex(random_bytes(16))` instead of issuing a real Sanctum token via `$user->createToken()`, and `logout()` does not revoke tokens.

---

## 5. Business Modules Implemented in `AdminViewController`
- **Dashboard**: Aggregates total leads, new leads, active plans, FAQs, testimonials, delivery areas, and latest 8 leads.
- **Leads Management**: Paginated lead list (20/page) with status filter and inline status updates (`new`, `contacted`, `trial_scheduled`, `converted`, `cancelled`).
- **Website & Sections CMS**: Toggle section visibility (`is_active`), publishing (`is_published`), `display_order`, and CRUD on `homepage_content` key-value fields.
- **SEO & Meta Tags Manager**: CRUD on `seo_settings` by `page_route` (`home`, `contact`, etc.).
- **Delivery Hubs**: CRUD on `delivery_areas` (`name`, `zone`, `detail`, `icon`, `sort_order`, `is_active`).
- **Testimonials**: CRUD on `testimonials` with image upload (`public/uploads/testimonials/`) and video upload (`public/uploads/videos/`).
- **Meal Plans**: CRUD on `subscription_plans` and line-by-line `subscription_plan_features` sync.
- **FAQs**: CRUD on `faqs` with category and sort order.
- **Company Profile**: Updates `company_profiles` (name, tagline, phone, WhatsApp, email, leads email, address, working hours, social links).
- **Media Library**: Uploads files to `public/uploads/` and tracks metadata in `media`.
