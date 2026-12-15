# 01. Project Overview — Aroma Bites Tiffin Service Platform

## 1. Executive Introduction
The **Aroma Bites Tiffin Service Platform** (`tiffin-service-by-aromabites`) is a decoupled full-stack web application consisting of:
1. **Frontend Application (`frontend/`)**: A static-exported **Next.js 16.4.6** + **React 19.3.0** + **TypeScript 5** public marketing and lead-capture website styled with **Tailwind CSS 4**.
2. **Backend Application (`backend/`)**: A **Laravel 8.83.27** (**PHP 8.2**) REST API and server-rendered **Blade Admin CMS** backed by **MySQL**.

The public website presents Aroma Bites' pure-vegetarian daily tiffin subscription services (Breakfast, Lunch, Dinner) across Delhi NCR, captures customer tasting/subscription leads, and dynamically hydrates section content, SEO metadata, delivery areas, meal plans, testimonials, and FAQs from the Laravel REST API (`/api/v1/home`).

---

## 2. Technology Stack Summary

### Frontend (`frontend/`)
| Layer | Technology / Package | Version |
| :--- | :--- | :--- |
| Framework | Next.js (`output: "export"`, Webpack) | `16.4.6` |
| UI Library | React & React DOM | `19.3.0` |
| Language | TypeScript | `^5` |
| Styling | Tailwind CSS + `@tailwindcss/postcss` | `4.3.3` / `^4.0.0` |
| Animations | Framer Motion | `^14.14.0` |
| Icons | Lucide React | `^1.73.0` |
| Linting | ESLint + `eslint-config-next` | `^9` / `16.4.6` |
| Package Manager | npm | `package-lock.json` |

### Backend (`backend/`)
| Layer | Technology / Package | Version |
| :--- | :--- | :--- |
| Language | PHP | `^8.2` |
| Framework | Laravel Framework | `^8.83.27` |
| API Auth | Laravel Sanctum | `^2.15` |
| CORS | `fruitcake/laravel-cors` | `^2.0.5` |
| Admin UI | Laravel Blade + Tailwind CSS (CDN) | Server-rendered (`/admin/*`) |
| Database | MySQL | `127.0.0.1:3306` / `localhost` |
| Package Manager | Composer | `composer.lock` |

---

## 3. High-Level Architecture

```mermaid
flowchart LR
    User["Public Visitor Browser"] -->|"Static HTML/JS/CSS"| Next["Next.js Static Frontend\n(frontend/out/)"]
    Next -->|"GET /api/v1/home\nPOST /api/v1/leads"| API["Laravel 8 REST API\n(backend/routes/api.php)"]
    Next -.->|"Direct Email Fallback\n(page.tsx & contact/page.tsx)"| FormSubmit["FormSubmit.co"]
    Admin["CMS Administrator"] -->|"Session + AdminAuthMiddleware"| Blade["Blade Admin CMS\n(/admin/*)"]
    API --> DB[("MySQL Database\n19 CMS & Lead Tables")]
    Blade --> DB
    Blade -->|"File Uploads"| Storage["backend/public/uploads/"]
```

---

## 4. Root Repository Structure

| Path | Responsibility |
| :--- | :--- |
| `frontend/` | Next.js 16 public website, centralized API client/services, Tailwind CSS, static assets (`public/`), and static export output (`out/`). |
| `backend/` | Laravel 8 REST API (`/api/v1/*`, `/api/public/*`, `/api/admin/*`), Blade Admin CMS (`/admin/*`), Eloquent models, migrations, and seeders. |
| `.gitignore` | Ignores `node_modules/`, `.next/`, `out/`, `*/out/`, `.env*`, `vendor/`, Python caches, and OS artifacts. |
| `README.md` | Root repository README. |
| `package-lock.json` | Stray root lockfile (triggers Next.js multiple-lockfile warning during builds). |

### Legacy / Non-Active Artifacts Observed
- `backend/app/main.py`, `backend/requirements.txt`, `backend/venv/`: Legacy Python/FastAPI scaffolding not invoked by the active Laravel runtime.
- `frontend/public/api/submit-lead.php`: Legacy standalone PHP lead handler in static public assets.
