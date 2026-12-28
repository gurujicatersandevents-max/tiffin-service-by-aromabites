# 09. Complete Project Map

## 1. Repository Directory Tree

```text
tiffin-service-by-aromabites/
├── .gitignore
├── README.md
├── package-lock.json
├── PROJECT_DOCUMENTATION/                # Generated technical documentation (01–10)
│
├── frontend/                             # Next.js 16 Static-Exported Application
│   ├── .env.example
│   ├── .env.local
│   ├── next.config.ts
│   ├── package.json
│   ├── tsconfig.json
│   ├── eslint.config.mjs
│   ├── postcss.config.mjs
│   ├── public/
│   │   ├── hero-bg.mov
│   │   ├── location-bg.jpg
│   │   ├── why-switch-aroma-bites.png
│   │   ├── meals-served.png
│   │   ├── meal-plan-subscription.png
│   │   ├── faq.png
│   │   ├── logo.png
│   │   ├── location-icons/               # 16 custom area PNG icons
│   │   ├── who-we-serve/                 # 6 lifestyle JPG images
│   │   └── api/submit-lead.php           # Legacy static PHP endpoint
│   └── src/
│       ├── types/cms.ts                  # Shared TypeScript CMS & API interfaces
│       ├── lib/
│       │   ├── api/
│       │   │   ├── config.ts
│       │   │   ├── endpoints.ts
│       │   │   └── client.ts
│       │   └── services/
│       │       ├── index.ts
│       │       ├── home.service.ts
│       │       ├── lead.service.ts
│       │       ├── plan.service.ts
│       │       ├── faq.service.ts
│       │       ├── deliveryArea.service.ts
│       │       └── company.service.ts
│       └── app/
│           ├── layout.tsx
│           ├── globals.css
│           ├── page.tsx                  # Home route (/)
│           ├── contact/page.tsx          # /contact/
│           ├── privacy-policy/page.tsx   # /privacy-policy/
│           ├── refund-and-cancellation/page.tsx
│           ├── terms-of-service/page.tsx
│           └── components/               # 15 React UI & section components
│
└── backend/                              # Laravel 8 PHP REST API & Blade Admin CMS
    ├── .htaccess                         # Rewrites root requests to public/
    ├── .env / .env.example
    ├── artisan
    ├── composer.json / composer.lock
    ├── server.php
    ├── app/
    │   ├── Console/Kernel.php
    │   ├── Exceptions/Handler.php
    │   ├── Http/
    │   │   ├── Kernel.php
    │   │   ├── Middleware/AdminAuthMiddleware.php
    │   │   └── Controllers/
    │   │       ├── Controller.php
    │   │       ├── Admin/AdminViewController.php
    │       │       └── Api/
    │       │           ├── PublicApiController.php
    │       │           ├── AdminAuthController.php
    │       │           ├── AdminDashboardController.php
    │       │           ├── AdminLeadController.php
    │       │           ├── AdminWebsiteController.php
    │       │           ├── AdminPlanController.php
    │       │           ├── AdminFaqController.php
    │       │           ├── AdminCompanyProfileController.php
    │       │           └── AdminMediaController.php
    │   ├── Models/
    │   │   ├── User.php
    │   │   ├── Lead.php
    │   │   ├── SubscriptionPlan.php
    │   │   ├── Faq.php
    │   │   └── CompanyProfile.php
    │   └── Providers/                    # App, Auth, Broadcast, Event, Route
    ├── config/                           # app, auth, cache, cors, database, filesystems, logging, sanctum, session, view
    ├── database/
    │   ├── migrations/2024_01_01_000000_create_aromabites_cms_tables.php
    │   ├── seeders/DatabaseSeeder.php
    │   └── seed_cms_content.php
    ├── public/
    │   ├── index.php
    │   └── uploads/                      # testimonials/, videos/
    ├── resources/views/
    │   ├── layouts/admin.blade.php
    │   └── admin/                        # login, dashboard, leads, website, seo, plans, delivery_areas, testimonials, faqs, profile, media
    └── routes/
        ├── api.php
        ├── web.php
        └── console.php
```
