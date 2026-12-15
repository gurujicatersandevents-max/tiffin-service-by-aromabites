# Aroma Bites — Unified Laravel Monolithic Migration Report

**Migration Date**: 2026-12-16  
**Target Stack**: PHP 8.2, Laravel 8.83.27, MySQL (`aroma_b_tiffin`), Laravel Blade, Tailwind CSS, Vanilla JavaScript  
**Deployment Scope**: Local workspace only (no remote pushes or production deployments performed)

---

## 1. Final Directory Architecture

The repository root is now a single unified Laravel 8 application. Both legacy `frontend/` (Next.js) and `backend/` (standalone Laravel directory) have been consolidated and removed.

```text
tiffin-service-by-aromabites/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   └── AdminViewController.php
│   │   │   ├── Api/                     # Preserved compatibility API endpoints
│   │   │   ├── Frontend/
│   │   │   │   ├── HomeController.php   # Public homepage + Personal Plan PRG submit
│   │   │   │   └── PageController.php   # Contact, Privacy, Refund, Terms pages
│   │   │   └── Controller.php
│   │   ├── Middleware/
│   │   │   ├── AdminAuthMiddleware.php  # 15-min inactivity timeout + session guard
│   │   │   └── VerifyCsrfToken.php      # Enabled on 'web' middleware group
│   │   ├── Requests/
│   │   │   ├── StoreContactLeadRequest.php
│   │   │   └── StorePlanLeadRequest.php
│   │   └── Kernel.php
│   ├── Models/
│   │   ├── CompanyProfile.php
│   │   ├── DeliveryArea.php
│   │   ├── Faq.php
│   │   ├── Lead.php
│   │   ├── LeadActivity.php
│   │   ├── LeadNote.php
│   │   ├── SeoSetting.php
│   │   ├── SubscriptionPlan.php
│   │   ├── SubscriptionPlanFeature.php
│   │   ├── Testimonial.php
│   │   └── User.php
│   ├── Providers/
│   └── Services/
│       ├── CmsService.php               # Direct MySQL CMS queries + asset resolver
│       └── LeadService.php              # Deduplication + Lead & LeadActivity creation
├── bootstrap/
├── config/
├── database/
│   └── migrations/
│       ├── 2024_01_01_000000_create_aromabites_cms_tables.php
│       └── 2026_12_16_000001_add_monolith_columns_and_sync_schema.php
├── public/
│   ├── assets/
│   │   ├── css/app.css
│   │   ├── js/app.js
│   │   ├── images/                      # Brand images, location-icons/, who-we-serve/
│   │   └── videos/hero-bg.mov
│   ├── uploads/                         # Admin uploaded images & testimonial videos
│   ├── favicon.ico
│   └── robots.txt
├── resources/views/
│   ├── layouts/
│   │   ├── frontend.blade.php
│   │   └── admin.blade.php
│   ├── frontend/
│   │   ├── components/
│   │   │   ├── preloader.blade.php
│   │   │   ├── header.blade.php
│   │   │   ├── footer.blade.php
│   │   │   ├── whatsapp-float.blade.php
│   │   │   ├── plan-modal.blade.php
│   │   │   └── video-modal.blade.php
│   │   ├── home/
│   │   │   ├── index.blade.php
│   │   │   └── sections/
│   │   │       ├── hero.blade.php
│   │   │       ├── delivery-areas.blade.php
│   │   │       ├── about.blade.php
│   │   │       ├── why-switch.blade.php
│   │   │       ├── trust-stats.blade.php
│   │   │       ├── who-we-serve.blade.php
│   │   │       ├── struggles.blade.php
│   │   │       ├── meal-plans.blade.php
│   │   │       ├── reviews.blade.php
│   │   │       └── faqs.blade.php
│   │   └── pages/
│   │       ├── contact.blade.php
│   │       ├── privacy-policy.blade.php
│   │       ├── refund-and-cancellation.blade.php
│   │       └── terms-of-service.blade.php
│   └── admin/                           # All preserved Blade CMS views
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── storage/
├── tests/
├── vendor/
├── artisan
├── composer.json
├── composer.lock
├── .env
├── .env.example
├── .gitignore
└── README.md
```

---

## 2. Migrated Public & Admin Routes

### Public Website Routes (`routes/web.php`)
| Method | URI | Controller / Action | Name |
| --- | --- | --- | --- |
| `GET` | `/` | `Frontend\HomeController@index` | `home` |
| `POST` | `/enquiry/plan` | `Frontend\HomeController@submitPlanEnquiry` | `enquiry.plan.submit` |
| `GET` | `/contact` | `Frontend\PageController@contact` | `contact` |
| `POST` | `/contact/submit` | `Frontend\PageController@submitContact` | `contact.submit` |
| `GET` | `/privacy-policy` | `Frontend\PageController@privacyPolicy` | `privacy` |
| `GET` | `/refund-and-cancellation` | `Frontend\PageController@refundAndCancellation` | `refund` |
| `GET` | `/terms-of-service` | `Frontend\PageController@termsOfService` | `terms` |

### Admin CMS Routes (`/admin/*`)
- Auth: `GET /admin/login` (`admin.login`), `POST /admin/login` (`admin.login.post`), `POST /admin/logout` (`admin.logout`)
- Dashboard: `GET /admin` (`admin.dashboard`), `GET /admin/dashboard`
- Leads: `GET /admin/leads` (`admin.leads`), `POST /admin/leads/status` (`admin.leads.status`), `POST /admin/leads/note` (`admin.leads.note`)
- Website CMS: `GET /admin/website`, sections update, content fields save/add/delete
- SEO: `GET /admin/seo`, `POST /admin/seo/save`, `DELETE /admin/seo/{id}`
- Delivery Areas: `GET /admin/delivery-areas`, `POST /admin/delivery-areas/save`, `DELETE /admin/delivery-areas/{id}`
- Testimonials: `GET /admin/testimonials`, `POST /admin/testimonials/save`, `DELETE /admin/testimonials/{id}`
- Plans: `GET /admin/plans`, `POST /admin/plans`, `DELETE /admin/plans/{id}`
- FAQs: `GET /admin/faqs`, `POST /admin/faqs`, `DELETE /admin/faqs/{id}`
- Company Profile: `GET /admin/company-profile`, `POST /admin/company-profile`
- Media: `GET /admin/media`, `POST /admin/media/upload`, `DELETE /admin/media/{id}`

---

## 3. Migrated UI Components & Interactivity

All Next.js UI sections, colors (`#FFF9EB`, `#FFFDF7`, `#402000`, `#321900`, `#E87524`, `#F4B000`, `#38864B`, `#FBE4AC`), `Poppins` typography, responsive grids, and interactive behaviours were converted to native Blade + `public/assets/css/app.css` + `public/assets/js/app.js`:

- **Preloader**: Sunburst / striped progress curtain (`preloader.blade.php`), automatically skipped when returning with form validation errors or flash success messages.
- **Sticky Navigation**: Transparent header over full-height video hero transitioning cleanly to `#FFF9EB/95` on scroll, plus responsive mobile menu drawer (`header.blade.php`).
- **Meal Plan Switcher**: Interactive `Breakfast Subscription`, `Lunch Subscription`, and `Dinner Subscription` tabs switching `Classic ₹99`, `Balanced ₹119`, and `Premium ₹139` cards (`meal-plans.blade.php`).
- **Personal Plan Modal**: Native `<form method="POST" action="/enquiry/plan">` with `@csrf`, dynamic combo filtering matching the selected `Breakfast`/`Lunch`/`Dinner` package, category tier auto-selection when launched from a plan card, and automatic modal re-open on validation errors (`plan-modal.blade.php`).
- **Reviews & Video Modal**: Hover-to-preview testimonial videos with prev/next pagination, popup video modal, and auto-advancing written testimonial carousel hydrated from MySQL (`reviews.blade.php`, `video-modal.blade.php`).
- **FAQs**: Single-open accordion synced from MySQL `faqs` with initial 5 items + `View More Questions` toggle (`faqs.blade.php`).

---

## 4. Database Changes & Non-Destructive Migration

Created safe schema synchronization migration:
- `database/migrations/2026_12_16_000001_add_monolith_columns_and_sync_schema.php`
- Checks `Schema::hasColumn` before altering existing tables (zero `migrate:fresh` / `db:wipe` / truncation):
  - `leads`: added nullable `pin_code` (`VARCHAR(20)`), `category` (`VARCHAR(100)`), `combo` (`VARCHAR(150)`), `source_page` (`VARCHAR(100)`).
  - `testimonials`: ensured `video_url`, `video_title`, `is_video` exist.
  - `delivery_areas`: ensured `icon` column length supports `/location-icons/*.png` asset paths (`VARCHAR(255)`).
- Updated `LeadService` so both Homepage Modal (`home_plan_modal`) and Contact Form (`contact_page`) save all fields cleanly and record `lead_activities` audit logs.

---

## 5. Removed Dependencies & Architecture Decoupling

- **Removed completely**:
  - `frontend/` Next.js 16.4.6 application (`package.json`, `next`, `react`, `react-dom`, `framer-motion`, `lucide-react`, TypeScript build pipeline, `src/lib/api/client.ts`, `endpoints.ts`, and `*.service.ts` REST API clients).
  - `backend/` nested folder (promoted to repository root) and legacy `app/main.py` / `backend/requirements.txt` / `backend/venv`.
  - Root `package-lock.json`.
- **Retained Compatibility APIs**: `routes/api.php` (`/api/v1/*`, `/api/public/*`, `/api/admin/*`) remains intact so external consumers are unaffected, while the public website no longer makes client-side REST calls to render pages or submit forms.

---

## 6. Security & SEO Improvements Applied

1. **CSRF Protection Enabled**: Added `app/Http/Middleware/VerifyCsrfToken.php` to the `web` middleware group in `app/Http/Kernel.php` (verified missing `@csrf` tokens now return `419`).
2. **CORS Hardened**: Replaced wildcard `allowed_origins => ['*']` in `config/cors.php` with `explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:8000,http://127.0.0.1:8000'))`.
3. **Real Sanctum Token Issuance**: Replaced static placeholder token string in `Api\AdminAuthController` with `$user->createToken('admin-api-token')->plainTextToken` and token revocation on logout.
4. **Media Upload Validation**: Enforced MIME & file size limits (`mimes:jpg,jpeg,png,webp,svg,mp4,mov,webm,pdf|max:51200`) in `AdminViewController::uploadMedia()`.
5. **Removed Credential Leak & Dead Links**: Removed the hardcoded default admin password hint from `resources/views/admin/login.blade.php` and updated all `http://localhost:3000` links in Admin views to `route('home')`.
6. **Public Form Spam & Rate Protection**: Added honeypot field (`website_url`), `throttle:15,1` rate limiting on public POST routes, and 2-minute duplicate lead protection in `LeadService`.
7. **Session Cookie Portability**: Set `SESSION_DOMAIN=null` in `.env` and `.env.example` so sessions and CSRF cookies work seamlessly across `127.0.0.1`, `localhost`, and production domains.
8. **Production SEO Enabled**: Replaced hardcoded `noindex, nofollow` with dynamic `seo_settings` metadata, canonical URLs, Open Graph tags, and updated `public/robots.txt` (`Allow: /`, `Disallow: /admin/`).

---

## 7. Local Verification Results

Executed against local `php artisan serve --port=8009` connected to local MySQL `aroma_b_tiffin` after final edits:

- **PHP Lint (`php -l`)**: 0 syntax errors across all files in `app/`, `routes/`, `config/`, and `database/migrations/`.
- **Public GET Routes**: `/`, `/contact`, `/privacy-policy`, `/refund-and-cancellation`, `/terms-of-service` all returned `HTTP 200`, zero `noindex`, zero `localhost:3000`, zero `/api/v1/` or `/api/public/` dependencies.
- **Asset Integrity**: 20/20 asset URLs rendered on `/` verified present on disk under `public/`.
- **CSRF Check**: `POST /enquiry/plan` without `_token` returned `HTTP 419`.
- **Form Integration**:
  - `POST /enquiry/plan` with valid CSRF token redirected cleanly (`200` final), stored `pin_code`, `category`, `combo`, `source_page = home_plan_modal` + `lead_activities` record in MySQL.
  - `POST /contact/submit` with valid CSRF token redirected cleanly (`200` final), stored `source_page = contact_page` in MySQL.
  - Test lead records were deleted after verification.
- **Admin CMS**: Unauthenticated `GET /admin/dashboard` redirected to `/admin/login`; authenticated login succeeded and all 10 CMS views (`/admin/dashboard`, `/admin/leads`, `/admin/website`, `/admin/seo`, `/admin/delivery-areas`, `/admin/testimonials`, `/admin/plans`, `/admin/faqs`, `/admin/company-profile`, `/admin/media`) returned `HTTP 200`.
- **Compatibility API**: `GET /api/v1/home` returned `HTTP 200` JSON (`"status":"success"`).

---

## 8. Running Locally

```bash
cd /Users/deveshkumar/Downloads/Developement/tiffin-service-by-aromabites
php artisan config:clear
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

- **Public Website**: `http://127.0.0.1:8000/`
- **Admin Panel**: `http://127.0.0.1:8000/admin/login`
