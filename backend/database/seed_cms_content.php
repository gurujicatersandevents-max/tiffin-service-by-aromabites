<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// 1. Seed SEO settings if empty
if (DB::table("seo_settings")->count() == 0) {
    DB::table("seo_settings")->insert([
        [
            "page_route" => "home",
            "meta_title" => "Aroma Bites | Fresh, Healthy & Homestyle Daily Tiffin Subscriptions in Delhi NCR",
            "meta_description" => "Experience wholesome, hygienic daily lunch and dinner tiffin services delivered fresh across Delhi NCR. Flexible subscription plans starting at ₹119/meal.",
            "meta_keywords" => "tiffin service delhi, daily meal delivery, healthy tiffin east delhi, aromabites, ghar jaisa khana, office lunch subscription",
            "og_image" => "/logo.png",
            "created_at" => now(),
            "updated_at" => now(),
        ],
        [
            "page_route" => "contact",
            "meta_title" => "Contact Us - Aroma Bites Tiffin Service",
            "meta_description" => "Get in touch with Aroma Bites for daily tiffin meal delivery inquiries across Delhi NCR.",
            "meta_keywords" => "contact aromabites, tiffin service helpline, tiffin near me",
            "og_image" => "/logo.png",
            "created_at" => now(),
            "updated_at" => now(),
        ]
    ]);
    echo "SEO seeded successfully.\n";
}

// 2. Seed Testimonials if empty
if (DB::table("testimonials")->count() == 0) {
    $reviews = [
        [
            "customer_name" => "Neha Sharma",
            "customer_role" => "Software Engineer",
            "locality" => "Dilshad Garden, East Delhi",
            "category" => "Everyday Tiffin Experience",
            "rating" => 5,
            "review_text" => "Aroma Bites has made my daily office routine hassle-free. The food is light, never overly oily, and tastes just like home. Love the prompt delivery every single day!",
            "avatar_url" => "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80",
            "is_verified" => 1,
            "is_active" => 1,
            "sort_order" => 1,
            "created_at" => now(),
            "updated_at" => now(),
        ],
        [
            "customer_name" => "Rohan Verma",
            "customer_role" => "Product Manager",
            "locality" => "Shalimar Garden, Ghaziabad",
            "category" => "Everyday Tiffin Experience",
            "rating" => 5,
            "review_text" => "Switched from restaurant ordering to Aroma Bites 3 months ago. Huge difference in energy levels and health. The packaging is spill-proof and meals always arrive piping hot.",
            "avatar_url" => "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80",
            "is_verified" => 1,
            "is_active" => 1,
            "sort_order" => 2,
            "created_at" => now(),
            "updated_at" => now(),
        ],
        [
            "customer_name" => "Pooja Malhotra",
            "customer_role" => "Banking Consultant",
            "locality" => "Vivek Vihar, East Delhi",
            "category" => "Everyday Tiffin Experience",
            "rating" => 5,
            "review_text" => "Clean, nutritious meals with good variety through the week. The flexibility to pause when traveling makes it the most convenient tiffin service in Delhi NCR.",
            "avatar_url" => "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80",
            "is_verified" => 1,
            "is_active" => 1,
            "sort_order" => 3,
            "created_at" => now(),
            "updated_at" => now(),
        ]
    ];
    DB::table("testimonials")->insert($reviews);
    echo "Testimonials seeded successfully.\n";
}

// 3. Ensure all section contents exist
$sectionContents = [
    // 1. Hero
    [
        "section_id" => 1,
        "field_key" => "handwritten_note",
        "field_value" => "“Ghar jaisa swaad, har roz fresh & garam”",
    ],
    [
        "section_id" => 1,
        "field_key" => "bg_video_url",
        "field_value" => "/hero-bg.mov",
    ],
    [
        "section_id" => 1,
        "field_key" => "trust_1",
        "field_value" => "FSSAI Certified Kitchen",
    ],
    [
        "section_id" => 1,
        "field_key" => "trust_2",
        "field_value" => "Zero Artificial Preservatives",
    ],
    [
        "section_id" => 1,
        "field_key" => "trust_3",
        "field_value" => "Thermal Spill-Proof Packaging",
    ],

    // 2. Locations
    [
        "section_id" => 2,
        "field_key" => "badge",
        "field_value" => "TIFFIN & MEAL DELIVERY AREAS",
    ],
    [
        "section_id" => 2,
        "field_key" => "heading_normal",
        "field_value" => "ACROSS",
    ],
    [
        "section_id" => 2,
        "field_key" => "heading_highlight",
        "field_value" => "DELHI NCR",
    ],
    [
        "section_id" => 2,
        "field_key" => "description",
        "field_value" => "Looking for fresh, healthy and personalised tiffin services near you? Explore our delivery locations across East Delhi, Ghaziabad, Noida and Gurugram. Find your area and discover convenient daily meal subscriptions delivered to your doorstep.",
    ],
    [
        "section_id" => 2,
        "field_key" => "notice_text",
        "field_value" => "Don't see your area listed? We are rapidly expanding our delivery fleet across Delhi NCR!",
    ],
    [
        "section_id" => 2,
        "field_key" => "cta_btn_text",
        "field_value" => "Check My Location Availability",
    ],

    // 5. Trust Statistics
    [
        "section_id" => 5,
        "field_key" => "eyebrow",
        "field_value" => "TRUSTED BY OUR CUSTOMERS",
    ],
    [
        "section_id" => 5,
        "field_key" => "main_stat_number",
        "field_value" => "2,576",
    ],
    [
        "section_id" => 5,
        "field_key" => "main_stat_label",
        "field_value" => "MEALS SERVED",
    ],
    [
        "section_id" => 5,
        "field_key" => "supporting_text",
        "field_value" => "Freshness You Can Count On.",
    ],
    [
        "section_id" => 5,
        "field_key" => "cta_btn",
        "field_value" => "Subscribe to Our Homely meals.",
    ],

    // 6. Who we serve
    [
        "section_id" => 6,
        "field_key" => "badge",
        "field_value" => "MEALS FOR EVERY LIFESTYLE",
    ],
    [
        "section_id" => 6,
        "field_key" => "heading",
        "field_value" => "Good Food for Every Kind of Day.",
    ],
    [
        "section_id" => 6,
        "field_key" => "description",
        "field_value" => "Whether you're a student living away from home, a busy professional, a growing family or someone who enjoys premium everyday meals, Aroma Bites has meal options designed around your lifestyle. Enjoy freshly prepared food, convenient tiffin delivery and flexible meal subscriptions across our serviceable locations in Delhi NCR.",
    ],

    // 7. Struggles vs Aroma Bites
    [
        "section_id" => 7,
        "field_key" => "badge",
        "field_value" => "COMPARISON",
    ],
    [
        "section_id" => 7,
        "field_key" => "heading",
        "field_value" => "A BETTER WAY TO EAT EVERY DAY",
    ],
    [
        "section_id" => 7,
        "field_key" => "subheading",
        "field_value" => "See how Aroma Bites transforms your daily meal routine from a hassle into a delightful experience.",
    ],

    // 8. Plans section
    [
        "section_id" => 8,
        "field_key" => "badge",
        "field_value" => "FLEXIBLE MEAL SUBSCRIPTIONS",
    ],
    [
        "section_id" => 8,
        "field_key" => "heading",
        "field_value" => "Choose Your Ideal Meal Plan",
    ],
    [
        "section_id" => 8,
        "field_key" => "description",
        "field_value" => "Wholesome, balanced and freshly prepared homestyle meals with zero preservatives. Pause or modify anytime.",
    ],

    // 9. Reviews section
    [
        "section_id" => 9,
        "field_key" => "badge",
        "field_value" => "LOVED BY CUSTOMERS",
    ],
    [
        "section_id" => 9,
        "field_key" => "heading",
        "field_value" => "Real Stories, Real Flavours",
    ],
    [
        "section_id" => 9,
        "field_key" => "description",
        "field_value" => "Read what working professionals, students and families across Delhi NCR say about our daily tiffins.",
    ],

    // 10. FAQs section
    [
        "section_id" => 10,
        "field_key" => "badge",
        "field_value" => "GOT QUESTIONS?",
    ],
    [
        "section_id" => 10,
        "field_key" => "heading",
        "field_value" => "Frequently Asked Questions",
    ],
    [
        "section_id" => 10,
        "field_key" => "description",
        "field_value" => "Everything you need to know about our daily meal delivery, ingredients, subscription management and packaging.",
    ],
];

foreach ($sectionContents as $sc) {
    DB::table("homepage_content")->updateOrInsert(
        ["section_id" => $sc["section_id"], "field_key" => $sc["field_key"]],
        ["field_value" => $sc["field_value"], "state" => "published", "updated_at" => now()]
    );
}

// 4. Update delivery areas if needed: ensure 15 areas (Old Seemapuri removed) & sync custom icons
DB::table("delivery_areas")->where("name", "like", "%Old Seemapuri%")->delete();

$areaIcons = [
    "Dilshad Garden" => "/location-icons/dilshad-garden.png",
    "Dilshad Colony" => "/location-icons/dilshad-colony.png",
    "New Seemapuri" => "/location-icons/new-seemapuri.png",
    "Shalimar Garden" => "/location-icons/shalimar-garden-extension-1-and-2.png",
    "Vivek Vihar" => "/location-icons/vivek-vihar-phase-1-and-2.png",
    "Jhilmil Colony" => "/location-icons/jhilmil-colony.png",
    "Jhilmil Ind. Area" => "/location-icons/jhilmil-industrial-area.png",
    "Jhilmil Industrial Area" => "/location-icons/jhilmil-industrial-area.png",
    "Tahirpur" => "/location-icons/tahirpur.png",
    "GTB Enclave" => "/location-icons/gtb-enclave.png",
    "Sunder Nagri" => "/location-icons/sunder-nagri.png",
    "Harsh Vihar" => "/location-icons/harsh-vihar.png",
    "Surajmal Vihar" => "/location-icons/surajmal-vihar.png",
    "Mansarovar Park" => "/location-icons/mansarovar-park.png",
    "Shahdara" => "/location-icons/shahdara.png",
    "Krishna Nagar" => "/location-icons/krishna-nagar.png",
];
foreach ($areaIcons as $name => $iconPath) {
    DB::table("delivery_areas")->where("name", "like", "%{$name}%")->update(["icon" => $iconPath, "updated_at" => now()]);
}

// 5. Sync Hero CTA text & disable Final CTA section
DB::table("homepage_content")
    ->where("section_id", 1)
    ->where("field_key", "cta_primary_text")
    ->update(["field_value" => "Select your Meal Plan", "updated_at" => now()]);

DB::table("homepage_sections")
    ->where("section_key", "final_cta")
    ->update(["is_active" => 0, "updated_at" => now()]);

// 6. Sync Why Switch CTA button
DB::table("homepage_content")->updateOrInsert(
    ["section_id" => 4, "field_key" => "cta_btn"],
    ["field_value" => "BOOK NOW →", "state" => "published", "updated_at" => now()]
);

// 7. Sync Company Profile working hours
DB::table("company_profiles")->where("id", 1)->update([
    "working_hours" => "Mon – Sun: 6 AM – 8 PM",
    "updated_at" => now(),
]);

echo "Database successfully enriched and synced with latest UI.\n";
