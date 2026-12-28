# 05. Database Documentation — MySQL Schema

- **Engine**: MySQL (`DB_CONNECTION=mysql`)
- **Migration File**: `backend/database/migrations/2024_01_01_000000_create_aromabites_cms_tables.php`
- **Seeders**: `backend/database/seeders/DatabaseSeeder.php` & `backend/database/seed_cms_content.php`

---

## 1. Table Inventory (19 Custom Tables + Laravel System Tables)

| # | Table Name | Primary Key | Foreign Keys / Constraints | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `users` | `id` | `email` (unique) | Admin & editor accounts (`name`, `email`, `password`, `role`). |
| 2 | `leads` | `id` | — | Website enquiry & plan leads (`name`, `contact_no`, `email`, `street_address`, `city`, `district`, `state`, `country`, `package_selection`, `tasting_slot`, `description_allergies`, `status`). |
| 3 | `lead_notes` | `id` | `lead_id -> leads(id)` CASCADE; `user_id -> users(id)` SET NULL | Internal admin notes on leads. |
| 4 | `lead_activities` | `id` | `lead_id -> leads(id)` CASCADE; `user_id -> users(id)` SET NULL | Audit trail of lead status changes and outreach. |
| 5 | `homepage_sections` | `id` | `section_key` (unique) | Registry of 11 homepage sections (`display_order`, `is_active`, `is_published`). |
| 6 | `homepage_content` | `id` | `section_id -> homepage_sections(id)` CASCADE | Key-value CMS fields (`field_key`, `field_value`, `state`: `draft`/`published`). |
| 7 | `homepage_cards` | `id` | `section_id -> homepage_sections(id)` CASCADE | Repeatable cards (`card_type`, `title`, `description`, `icon`, `badge`, `image_url`, `sort_order`). |
| 8 | `delivery_areas` | `id` | — | Serviceable Delhi NCR hubs (`name`, `zone`, `detail`, `icon` altered to `VARCHAR(255)`, `is_active`, `sort_order`). |
| 9 | `subscription_plans` | `id` | — | Meal plans (`name`, `tagline`, `badge`, `price_per_meal`, `original_price_per_meal`, `highlight_label`, `is_popular`, `is_active`, `sort_order`). |
| 10 | `subscription_plan_features` | `id` | `plan_id -> subscription_plans(id)` CASCADE | Line-item features per plan (`feature_text`, `is_included`, `sort_order`). |
| 11 | `testimonial_categories` | `id` | `name` (unique) | Categories for customer reviews. |
| 12 | `testimonials` | `id` | — | Customer written & video reviews (`customer_name`, `customer_role`, `locality`, `category`, `rating`, `review_text`, `avatar_url`, plus runtime-added `video_url`, `video_title`, `is_video`). |
| 13 | `faqs` | `id` | — | Frequently asked questions (`category`, `question`, `answer`, `sort_order`, `is_active`). |
| 14 | `navigation_items` | `id` | — | Header navigation items (`label`, `url`, `sort_order`, `is_active`). |
| 15 | `footer_links` | `id` | — | Footer link entries (`column_name`, `label`, `url`, `sort_order`). |
| 16 | `media` | `id` | — | Uploaded media library records (`filename`, `original_name`, `mime_type`, `path`, `size_bytes`, `alt_text`). |
| 17 | `company_profiles` | `id` | — | Singleton brand & contact record (`company_name`, `tagline`, `phone`, `whatsapp`, `email`, `leads_email`, `address`, `working_hours`, `logo_url`, social URLs). |
| 18 | `seo_settings` | `id` | — | Page-level SEO (`page_route`, `meta_title`, `meta_description`, `meta_keywords`, `og_image`). |
| 19 | `activity_logs` | `id` | `user_id -> users(id)` SET NULL | Admin action logs (`action`, `module`, `description`, `ip_address`). |

*(Plus Laravel's `migrations` and `personal_access_tokens` tables.)*

---

## 2. Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ lead_notes : writes
    users ||--o{ lead_activities : logs
    users ||--o{ activity_logs : performs
    leads ||--o{ lead_notes : has
    leads ||--o{ lead_activities : tracks
    homepage_sections ||--o{ homepage_content : contains
    homepage_sections ||--o{ homepage_cards : contains
    subscription_plans ||--o{ subscription_plan_features : includes
```

---

## 3. Notable Schema Drift / Observations
- `testimonials` had `video_url`, `video_title`, and `is_video` added via runtime `Schema::table(...)` scripts rather than a dedicated migration file.
- `delivery_areas.icon` was originally `VARCHAR(50)` in the migration and altered at runtime to `VARCHAR(255)` to fit `/location-icons/*.png` paths.
- `leads` table does not yet have dedicated `pin_code`, `category`, or `combo` columns; the frontend currently packs `category` + `combo` into `packageSelection` and `pinCode` into the email payload.
