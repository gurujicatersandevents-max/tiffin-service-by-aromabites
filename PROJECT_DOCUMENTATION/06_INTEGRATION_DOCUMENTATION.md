# 06. Integration Documentation — Frontend ↔ Backend Matrix

## 1. Complete Integration Matrix

| Frontend Page / Component | Service / Call Site | API Endpoint | Backend Route & Controller | DB Tables | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `/` (`page.tsx`) | `homeService.getHomePage()` | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_sections`, `homepage_content`, `homepage_cards`, `subscription_plans`, `subscription_plan_features`, `delivery_areas`, `testimonials`, `faqs`, `seo_settings`, `company_profiles` | Connected ✅ |
| `/` Lead Modal (`page.tsx`) | `leadService.submitLead()` | `POST /api/v1/leads` | `PublicApiController::submitLead` | `leads` | Connected ✅ |
| `/` Lead Modal (`page.tsx`) | Direct `fetch(...)` | `POST https://formsubmit.co/ajax/leads@aromabites.in` | External 3rd-party | None | Connected (Dual-submit) ⚠️ |
| `/contact/` (`contact/page.tsx`) | Direct `fetch(...)` | `POST https://formsubmit.co/ajax/leads@aromabites.in` | External 3rd-party | **None** | **Gap**: Bypasses Laravel `POST /api/v1/leads` ❌ |
| `HeroSection` | `cmsContent` prop (Section 1) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_content` | Connected ✅ |
| `DeliveryAreasSection` | `cmsAreas` + `cmsContent` (Section 2) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `delivery_areas`, `homepage_content` | Connected ✅ |
| `AboutSection` | `cmsContent` (Section 3) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_content` | Connected ✅ |
| `WhySwitch` | `cmsContent` (Section 4) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_content` | Connected ✅ |
| `TrustStatistics` | `cmsContent` (Section 5) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_content` | Connected ✅ |
| `WhoWeServe` | `cmsContent` (Section 6) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_content` | Connected ✅ |
| `StrugglesComparison` | `cmsContent` (Section 7) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `homepage_content` | Connected ✅ |
| `MealPlansSection` | `cmsPlans` + `cmsContent` (Section 8) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `subscription_plans`, `subscription_plan_features`, `homepage_content` | Partial: Breakfast/Lunch/Dinner tabs use static arrays ⚠️ |
| `CustomerReviews` | `cmsTestimonials` + `cmsContent` (Section 9) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `testimonials`, `homepage_content` | Connected ✅ |
| `FaqSection` | `cmsFaqs` + `cmsContent` (Section 10) | `GET /api/v1/home` | `PublicApiController::getHomeData` | `faqs`, `homepage_content` | Connected ✅ |
| `Footer` | Static props | None | None | None | Static (not hydrated from `company_profiles`) ⚠️ |

---

## 2. Unused Frontend Services & Backend Endpoints
- **Unused Frontend Services** (ready for modular calls if needed, currently superseded by `/home` bundle): `company.service.ts`, `deliveryArea.service.ts`, `faq.service.ts`, `plan.service.ts`.
- **Unused Backend Endpoints**:
  - `/api/public/*` legacy aliases.
  - `/api/admin/*` Sanctum endpoints (the Blade admin panel uses `/admin/*` web routes instead).

---

## 3. Payload & Rendering Mismatches
1. **Lead `pinCode` Field**: `page.tsx` collects `pinCode` in the modal form and includes it in the FormSubmit email, but `leadService.submitLead()` does not send `pinCode` to `/api/v1/leads` (and `leads` table has no `pin_code` column).
2. **Meal Slot Tabs vs CMS Plans**: `MealPlansSection.tsx` switches to hardcoded `breakfastPlans`, `lunchPlans`, and `dinnerPlans` when `"Breakfast"`, `"Lunch"`, or `"Dinner"` is selected, which overrides `cmsPlans` from `/api/v1/home`.
3. **Dynamic Section Ordering**: `page.tsx` renders sections in a fixed JSX order rather than dynamically iterating `cmsData.sections` by `display_order` and `is_active`.
4. **SEO on Static Export**: Because `output: "export"` is enabled, SEO meta tags from `cmsData.seo` are injected client-side via `document.title` and `document.head` in `useEffect` rather than server-side `generateMetadata`.
