# 02. Frontend Documentation — Next.js Application

## 1. Architecture & Build Mode
- **Router**: Next.js **App Router** (`frontend/src/app/`).
- **Build Mode**: Static Site Export (`output: "export"`, `trailingSlash: true`, `images: { unoptimized: true }`) configured in `frontend/next.config.ts`.
- **Rendering Strategy**:
  - `layout.tsx` is a Server Component defining global `<head>` fonts, metadata, and `<body>` theme classes.
  - All 5 page routes (`page.tsx`, `contact/page.tsx`, `privacy-policy/page.tsx`, `refund-and-cancellation/page.tsx`, `terms-of-service/page.tsx`) use `"use client"` so interactivity, Framer Motion animations, and live CMS fetching run in the browser.

---

## 2. Complete Page & Route Inventory

| Route URL | File Path | Auth | API / Data Dependencies | Key Interactions |
| :--- | :--- | :--- | :--- | :--- |
| `/` | `frontend/src/app/page.tsx` | Public | `homeService.getHomePage()`, `leadService.submitLead()`, `formsubmit.co` | Preloader, CMS hydration, dynamic SEO injection, Breakfast/Lunch/Dinner plan tabs, FAQ accordion, Video modal, Personal Plan lead modal. |
| `/contact/` | `frontend/src/app/contact/page.tsx` | Public | `https://formsubmit.co/ajax/leads@aromabites.in` | Contact & support form, delivery location selector, FAQ accordion. |
| `/privacy-policy/` | `frontend/src/app/privacy-policy/page.tsx` | Public | Static content | Legal policy sections + shared `Footer`. |
| `/refund-and-cancellation/` | `frontend/src/app/refund-and-cancellation/page.tsx` | Public | Static content | Refund & cancellation rules + shared `Footer`. |
| `/terms-of-service/` | `frontend/src/app/terms-of-service/page.tsx` | Public | Static content | Terms & conditions + shared `Footer`. |

---

## 3. Component Architecture (`frontend/src/app/components/`)

| Component | Category | Used In | Responsibility |
| :--- | :--- | :--- | :--- |
| `HeaderNavigation.tsx` | Navigation | `page.tsx` | Fixed top navbar; transparent at `scrollY <= 20`, cream backdrop-blur on scroll; mobile drawer + `Select your Meal Plan` CTA. |
| `HeroSection.tsx` | Page Section | `page.tsx` | `100vh` hero with `/hero-bg.mov` video background, CMS-driven headline/note/trust badges, and primary CTA. |
| `DeliveryAreasSection.tsx` | Page Section | `page.tsx` | 5-column grid of 15 Delhi NCR hubs with custom `/location-icons/*.png` badges and `/location-bg.jpg` background. |
| `AboutSection.tsx` | Page Section | `page.tsx` | Brand story, 4 feature tiles, and dark brown Promise card (`Daily Kitchen Hygiene`, `Fresh Vegetable Batches`, `Customer Satisfaction`). |
| `WhySwitch.tsx` | Page Section | `page.tsx` | 3-column layout with `/why-switch-aroma-bites.png` background, 4 feature cards, and orange `BOOK NOW →` CTA box. |
| `TrustStatistics.tsx` | Page Section | `page.tsx` | `2,576+ MEALS SERVED` hero stat + 4 metric cards with `/meals-served.png` background. |
| `WhoWeServe.tsx` | Page Section | `page.tsx` | 6 lifestyle cards with `/who-we-serve/*.jpg` images. |
| `StrugglesComparison.tsx` | Page Section | `page.tsx` | Two-column comparison: *The Daily Food Struggle* (`#FCE4DD`) vs *Eat Fresh. Every Day.* (`#E2F2E7`). |
| `MealPlansSection.tsx` | Page Section | `page.tsx` | Breakfast / Lunch / Dinner slot selector with Classic (₹99), Balanced (₹119), and Premium (₹139) cards + `/meal-plan-subscription.png` background. |
| `CustomerReviews.tsx` | Page Section | `page.tsx` | Hover-to-play video testimonials with Prev/Next pagination + auto-sliding written review carousel + 4 dark brown stat cards. |
| `FaqSection.tsx` | Page Section | `page.tsx` | Single-open FAQ accordion (`bg-white`, `border-2`), shows initial 5 FAQs with `View More Questions` toggle + `/faq.png` background. |
| `Footer.tsx` | Layout | All 5 pages | Dark brown (`#402000`) footer with logo, WhatsApp/Instagram/Facebook icons, Quick Links, Our Tiffin Services, Contact Us, and 4-point highlights strip. |
| `FinalCtaSection.tsx` | Unused | — | Removed from `page.tsx` render tree per user request; file retained in `components/`. |
| `FloatingChatbot.tsx` | Disabled | `page.tsx` (commented) | Floating AI chat widget currently commented out in `page.tsx`. |
| `QualityFeatures.tsx` | Unused | — | Legacy feature strip component not rendered in `page.tsx`. |

---

## 4. Centralized API Layer (`frontend/src/lib/`)

```
frontend/src/lib/
├── api/
│   ├── config.ts       # Reads NEXT_PUBLIC_API_BASE_URL (fallback: http://localhost:8000/api/v1)
│   ├── endpoints.ts    # Centralized API_ENDPOINTS constant map
│   └── client.ts       # Fetch wrapper (GET, POST, PUT, PATCH, DELETE) + ApiError class
└── services/
    ├── index.ts        # Barrel export
    ├── home.service.ts # homeService.getHomePage() -> GET /home
    ├── lead.service.ts # leadService.submitLead(payload) -> POST /leads
    ├── plan.service.ts
    ├── faq.service.ts
    ├── deliveryArea.service.ts
    └── company.service.ts
```

### Data Flow Example (Home Page)
```mermaid
sequenceDiagram
    participant Page as page.tsx (useEffect)
    participant Svc as homeService
    participant Client as apiClient (client.ts)
    participant API as Laravel GET /api/v1/home
    Page->>Svc: getHomePage()
    Svc->>Client: apiClient.get("/home")
    Client->>API: fetch(API_BASE_URL + "/home")
    API-->>Client: JSON { status, data }
    Client-->>Page: HomePageResponse
    Page->>Page: setCmsData(res.data) & update document.title/meta
    Page-->>Page: Render Sections 1–10 with CMS props + baked fallbacks
```

---

## 5. Theme & Design System (`globals.css` & `layout.tsx`)
- **Fonts** (Google Fonts in `layout.tsx`): `Poppins` (primary), `Caveat` (handwritten accents), `Playfair Display`, `Plus Jakarta Sans`.
- **Brand Palette**:
  - Cream Canvas: `#FFF9EB`, `#FFFDF7`
  - Dark Chocolate Brown: `#402000`, `#321900`
  - Vibrant Orange Accent: `#E87524`, `#E58A32`
  - Golden Yellow: `#F4B000`, `#FFC044`, `#FBE4AC`
  - Fresh Green: `#38864B`
  - Borders: `#F0E5CF`, `#76502A`
