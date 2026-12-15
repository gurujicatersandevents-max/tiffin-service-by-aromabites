# 07. Security and Code Quality Audit (Read-Only)

## 1. Security Audit Findings

| Severity | Area | Finding | Location |
| :--- | :--- | :--- | :--- |
| **Critical** | API Auth | `AdminAuthController::login()` returns a random hex string `'admin-token-' . bin2hex(...)` instead of a real Sanctum token (`$user->createToken()`). Consequently, `/api/admin/*` routes protected by `auth:sanctum` cannot authenticate with this token, and `logout()` does not revoke tokens. | `backend/app/Http/Controllers/Api/AdminAuthController.php` |
| **High** | CSRF Protection | `App\Http\Kernel::$middlewareGroups['web']` omits `VerifyCsrfToken`. Although Blade admin forms include `@csrf`, POST/DELETE routes under `/admin/*` are not protected by CSRF token verification at the middleware layer. | `backend/app/Http/Kernel.php` |
| **High** | CORS Policy | `backend/config/cors.php` sets `'allowed_origins' => ['*']` for `api/*`, allowing any origin to query public endpoints and attempt `/api/admin/*` requests regardless of `.env` `CORS_ALLOWED_ORIGINS`. | `backend/config/cors.php` |
| **Medium** | SEO / Indexing | `frontend/src/app/layout.tsx` hardcodes `robots: { index: false, follow: false }` and `<meta name="robots" content="noindex, nofollow..." />`, blocking search engine indexing in production. | `frontend/src/app/layout.tsx` |
| **Medium** | File Uploads | `AdminViewController::uploadMedia()` moves uploaded files directly to `public/uploads/` without `mimes` or `max` validation rules (unlike `saveTestimonial()` and `AdminMediaController::store()` which do validate `mimes` and `max`). | `backend/app/Http/Controllers/Admin/AdminViewController.php` |
| **Medium** | Rate Limiting | Public `POST /api/v1/leads` relies only on Laravel's default `throttle:api` (60 req/min per IP) with no CAPTCHA or honeypot spam protection. | `backend/routes/api.php` |
| **Low** | Legacy Endpoint | `frontend/public/api/submit-lead.php` exists as a static public PHP file inside the Next.js export directory. | `frontend/public/api/submit-lead.php` |
| **Good** | Admin Web Auth | `AdminAuthMiddleware` enforces session login + 15-minute (900s) inactivity timeout; `AdminViewController::handleLogin()` enforces `RateLimiter` (5 attempts / 15 min) and `session()->regenerate()`. | `backend/app/Http/Middleware/AdminAuthMiddleware.php`, `AdminViewController.php` |

---

## 2. Code Quality & Architecture Findings

| Severity | Finding | Location |
| :--- | :--- | :--- |
| **Medium** | **Scattered API Call on Contact Page**: `contact/page.tsx` calls `fetch("https://formsubmit.co/...")` directly instead of using `leadService.submitLead()`, bypassing the centralized API client and MySQL `leads` table. | `frontend/src/app/contact/page.tsx` |
| **Medium** | **Large Monolithic Page Component**: `frontend/src/app/page.tsx` (~640 lines) holds preloader animation, CMS fetching, SEO DOM mutation, modal state, and form submission logic in one file. | `frontend/src/app/page.tsx` |
| **Low** | **Unused Components & Services**: `FinalCtaSection.tsx`, `QualityFeatures.tsx`, `FloatingChatbot.tsx` (commented out), and 4 standalone service files (`plan`, `faq`, `deliveryArea`, `company`) are unused at runtime. | `frontend/src/app/components/`, `frontend/src/lib/services/` |
| **Low** | **Legacy Python Scaffolding in Backend**: `backend/app/main.py`, `backend/requirements.txt`, and `backend/venv/` remain in the Laravel repository root. | `backend/` |
| **Low** | **Stray Root Lockfile**: Root `package-lock.json` triggers Next.js multiple-lockfile workspace root inference warnings on every build. | `/package-lock.json` |
| **Low** | **Raw Query Builder Over Eloquent**: Controllers predominantly use `DB::table(...)` directly instead of Eloquent models/FormRequests/API Resources. | `backend/app/Http/Controllers/` |
