# 04. API Documentation — Laravel REST API

Base URL (Local): `http://127.0.0.1:8001/api/v1` (or `http://localhost:8000/api/v1`)  
Base URL (Production): `https://admin.aromabites.in/api/v1`

---

## 1. Public Endpoints (`/api/v1/*` & Legacy `/api/public/*`)

All public endpoints are unauthenticated and throttled by Laravel's `api` middleware group.

| Method | Endpoint | Controller Method | Tables Accessed | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/home` | `PublicApiController::getHomeData` | `homepage_sections`, `homepage_content`, `homepage_cards`, `subscription_plans`, `subscription_plan_features`, `delivery_areas`, `faqs`, `testimonials`, `seo_settings`, `company_profiles` | Returns complete published homepage payload bundle. |
| `GET` | `/api/v1/company-profile` | `PublicApiController::getCompanyProfile` | `company_profiles` | Returns company contact & brand details. |
| `GET` | `/api/v1/meal-plans` | `PublicApiController::getMealPlans` | `subscription_plans`, `subscription_plan_features` | Returns active plans with included features. |
| `GET` | `/api/v1/faqs` | `PublicApiController::getFaqs` | `faqs` | Returns active FAQs ordered by `sort_order`. |
| `GET` | `/api/v1/testimonials` | `PublicApiController::getTestimonials` | `testimonials` | Returns active customer reviews. |
| `GET` | `/api/v1/delivery-areas` | `PublicApiController::getDeliveryAreas` | `delivery_areas` | Returns active delivery locations. |
| `POST` | `/api/v1/leads` | `PublicApiController::submitLead` | `leads` | Validates and stores a new customer lead. |

*(Legacy aliases exist under `/api/public/home`, `/api/public/company-profile`, `/api/public/meal-plans`, `/api/public/faqs`, `/api/public/testimonials`, `/api/public/delivery-areas`, and `/api/public/leads/submit`.)*

### `GET /api/v1/home` Response Structure
```json
{
  "status": "success",
  "data": {
    "company": { "id": 1, "company_name": "Aroma Bites", "..." : "..." },
    "seo": { "page_route": "home", "meta_title": "...", "meta_description": "...", "meta_keywords": "...", "og_image": "/logo.png" },
    "sections": [ { "id": 1, "section_key": "hero", "section_name": "Hero Section", "display_order": 1, "is_active": 1, "is_published": 1 } ],
    "section_content": {
      "1": [ { "id": 1, "section_id": 1, "field_key": "eyebrow", "field_value": "HEALTHY TIFFIN", "state": "published" } ]
    },
    "section_cards": { "3": [ "..." ] },
    "meal_plans": [ { "id": 1, "name": "...", "price_per_meal": "119.00", "features": ["..."] } ],
    "delivery_areas": [ { "id": 1, "name": "Dilshad Garden", "icon": "/location-icons/dilshad-garden.png" } ],
    "testimonials": [ { "id": 1, "customer_name": "Neha Sharma", "rating": 5, "review_text": "..." } ],
    "faqs": [ { "id": 1, "question": "...", "answer": "..." } ]
  }
}
```

### `POST /api/v1/leads` Request & Validation
- **Validation Rules** (`PublicApiController::submitLead`):
  - `name`: `required|string|max:150`
  - `contactNo`: `required|string|max:30`
  - `email`: `nullable|email|max:150`
  - `streetAddress`: `nullable|string`
  - `packageSelection`: `nullable|string|max:100`
  - `tastingSlot`: `nullable|string|max:100`
- **Optional Fields Stored**: `city`, `district`, `state`, `country`, `descriptionAllergies`.
- **Error Response (`422`)**: `{ "status": "error", "errors": { ... } }`

---

## 2. Admin REST Endpoints (`/api/admin/*`)

| Method | Endpoint | Controller Method | Auth |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/admin/login` | `AdminAuthController::login` | Public |
| `POST` | `/api/admin/logout` | `AdminAuthController::logout` | `auth:sanctum` |
| `GET` | `/api/admin/me` | `AdminAuthController::me` | `auth:sanctum` |
| `GET` | `/api/admin/dashboard` | `AdminDashboardController::index` | `auth:sanctum` |
| `GET` | `/api/admin/dashboard/analytics` | `AdminDashboardController::analytics` | `auth:sanctum` |
| `GET` | `/api/admin/leads` | `AdminLeadController::index` | `auth:sanctum` |
| `POST` | `/api/admin/leads` | `AdminLeadController::store` | `auth:sanctum` |
| `GET` | `/api/admin/leads/{id}` | `AdminLeadController::show` | `auth:sanctum` |
| `PUT` | `/api/admin/leads/{id}` | `AdminLeadController::update` | `auth:sanctum` |
| `DELETE` | `/api/admin/leads/{id}` | `AdminLeadController::destroy` | `auth:sanctum` |
| `PATCH` | `/api/admin/leads/{id}/status` | `AdminLeadController::updateStatus` | `auth:sanctum` |
| `GET` | `/api/admin/website/home` | `AdminWebsiteController::getHomeContent` | `auth:sanctum` |
| `PUT` | `/api/admin/website/home` | `AdminWebsiteController::updateHomeContent` | `auth:sanctum` |
| `GET` | `/api/admin/website/sections` | `AdminWebsiteController::getSections` | `auth:sanctum` |
| `PUT` | `/api/admin/website/sections/{id}` | `AdminWebsiteController::updateSection` | `auth:sanctum` |
| `POST` | `/api/admin/website/sections/{id}/publish` | `AdminWebsiteController::publishSection` | `auth:sanctum` |
| `GET/POST` | `/api/admin/website/plans` | `AdminPlanController::index` / `store` | `auth:sanctum` |
| `PUT/DELETE` | `/api/admin/website/plans/{id}` | `AdminPlanController::update` / `destroy` | `auth:sanctum` |
| `GET/POST` | `/api/admin/website/faqs` | `AdminFaqController::index` / `store` | `auth:sanctum` |
| `PUT/DELETE` | `/api/admin/website/faqs/{id}` | `AdminFaqController::update` / `destroy` | `auth:sanctum` |
| `GET/PUT` | `/api/admin/company-profile` | `AdminCompanyProfileController::show` / `update` | `auth:sanctum` |
| `GET/POST` | `/api/admin/media` | `AdminMediaController::index` / `store` | `auth:sanctum` |
| `DELETE` | `/api/admin/media/{id}` | `AdminMediaController::destroy` | `auth:sanctum` |
