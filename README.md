# Aroma Bites — Unified Laravel Monolithic Application

Unified **PHP 8.2 / Laravel 8.83.27 / MySQL** monolithic application combining the public Aroma Bites Tiffin Service website (Laravel Blade + Tailwind CSS + lightweight Vanilla JS) and the Admin CMS panel (`/admin`) into a single codebase.

## Tech Stack

- **Backend & Server-Side Rendering**: PHP 8.2, Laravel Framework 8.83.27
- **Database**: MySQL (`aroma_b_tiffin`)
- **Public Frontend**: Laravel Blade views (`resources/views/frontend/`), Tailwind CSS, Poppins / Caveat / Playfair Display typography, Vanilla JS (`public/assets/js/app.js`)
- **Admin CMS**: Session-authenticated Laravel Blade CMS (`resources/views/admin/`) with 15-minute inactivity timeout, CSRF protection, rate-limited login, and validated media uploads
- **Backward Compatibility**: Existing Sanctum / REST API routes in `routes/api.php` remain available for external integrations

## Public Routes

- `GET /` — Complete 10-section landing page + Preloader + Personal Plan Enquiry Modal + Video Modal
- `POST /enquiry/plan` — Native form submission saving plan leads directly to MySQL `leads`
- `GET /contact` — Contact Us, Customer Assistance cards, Grievance Redressal & Enquiry Form
- `POST /contact/submit` — Native form submission saving contact leads directly to MySQL `leads`
- `GET /privacy-policy` — Privacy Policy
- `GET /refund-and-cancellation` — Refund & Cancellation Policy
- `GET /terms-of-service` — Terms of Service

## Local Development Setup

```bash
# 1. Configure environment
cp .env.example .env
# Update DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env

# 2. Install PHP dependencies (if vendor/ is not present)
composer install

# 3. Run pending schema-sync migrations (non-destructive)
php artisan migrate

# 4. Clear caches and start the Laravel development server
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan serve --host=127.0.0.1 --port=8000
```

Visit:
- Public Website: `http://127.0.0.1:8000/`
- Admin CMS: `http://127.0.0.1:8000/admin/login`
