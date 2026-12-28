@extends('layouts.frontend', [
    'isHome' => false,
    'solidHeader' => true,
    'company' => $company,
    'seo' => $seo,
])

@section('content')
@php
    $phone = $company->phone ?? '+91 99585 85172';
    $email = $company->email ?? 'Support@aromabites.in';
    $address = $company->address ?? 'Dilshad Garden, Delhi – 110095, India.';
@endphp

<div class="min-h-screen bg-[#FAF6ED] text-[#2E1B0A] font-sans">
    <!-- Hero Header -->
    <div class="pt-28 pb-14 bg-[#2E1B0A] text-white border-b border-white/10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block bg-[#F5B318]/20 text-[#F5B318] border border-[#F5B318]/40 text-xs font-black uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">
                LEGAL &amp; DATA PROTECTION
            </span>
            <h1 class="text-4xl sm:text-5xl font-black font-serif uppercase tracking-tight mb-4">
                Privacy Policy
            </h1>
            <p class="text-sm text-white/75 max-w-xl mx-auto">
                Aroma Bites — Pure Veg Tiffin Services, Dilshad Garden, Delhi. Last Updated: {{ date('F Y') }}
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white rounded-3xl p-6 sm:p-10 md:p-12 shadow-xl border border-[#2E1B0A]/10 space-y-8 text-sm sm:text-base text-[#3E2511]/90 leading-relaxed">

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">1. Introduction</h2>
                <p>Welcome to <strong>Aroma Bites</strong> (&quot;we&quot;, &quot;our&quot;, &quot;us&quot;). We respect your privacy and are committed to safeguarding your personal information when you browse our website or subscribe to our daily breakfast, lunch, and dinner tiffin services across Delhi NCR.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">2. Information We Collect</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Personal &amp; Contact Information:</strong> Full name, mobile/WhatsApp number, email address, and emergency contact details when you submit an enquiry or plan request.</li>
                    <li><strong>Delivery Details:</strong> Street address, apartment/house number, city, district, state, PIN code, and delivery instructions needed for accurate doorstep delivery.</li>
                    <li><strong>Dietary &amp; Meal Preferences:</strong> Meal slots (Breakfast, Lunch, Dinner), plan tiers, spice/oil preferences, Satvik meal choices, and food allergy notes.</li>
                    <li><strong>Technical Information:</strong> Basic server logs, browser session cookies required for form security (CSRF), and troubleshooting diagnostics.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">3. How We Use Your Information</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Prepare, customise, and deliver your daily vegetarian tiffin meals accurately.</li>
                    <li>Verify delivery feasibility in East Delhi, Dilshad Garden, Ghaziabad, and surrounding service hubs.</li>
                    <li>Send subscription confirmations, schedule changes, pause updates, and customer support responses.</li>
                    <li>Maintain FSSAI food hygiene compliance and improve kitchen recipes and service reliability.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">4. Sharing &amp; Disclosure of Information</h2>
                <p>We do <strong>not</strong> sell, rent, or trade your personal information to third-party marketers. Data is shared strictly on a need-to-know basis with internal kitchen staff, delivery riders assigned to your route, or regulatory authorities where legally mandated under Indian law.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">5. Data Security &amp; Retention</h2>
                <p>We implement reasonable administrative, technical, and server-side safeguards (including encrypted HTTPS transport and access-controlled databases) to protect subscriber records. Enquiry and subscription details are retained only as long as necessary to fulfil service obligations and tax/compliance rules.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">6. Cookies &amp; Session Management</h2>
                <p>Our website uses essential first-party session and CSRF security cookies to protect enquiry forms against automated abuse. We do not use intrusive third-party advertising trackers.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">7. Your Rights &amp; Updates</h2>
                <p>You may request access to, correction of, or deletion of your contact and delivery information at any time by writing to our support team. We will process verified requests promptly.</p>
            </section>

            <section class="space-y-3 pt-4 border-t border-[#F0E5CF]">
                <h2 class="text-xl font-bold text-[#2E1B0A]">8. Contact &amp; Grievance Redressal</h2>
                <p>If you have any questions regarding this Privacy Policy, please reach us at:</p>
                <div class="bg-[#FAF6ED] p-5 rounded-2xl border border-[#F0E5CF] text-sm space-y-1">
                    <p><strong>Aroma Bites</strong></p>
                    <p>Address: {{ $address }}</p>
                    <p>Phone: <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="text-[#E87524] font-semibold">{{ $phone }}</a></p>
                    <p>Email: <a href="mailto:{{ $email }}" class="text-[#E87524] font-semibold">{{ $email }}</a></p>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection
