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
                TERMS &amp; CONDITIONS
            </span>
            <h1 class="text-4xl sm:text-5xl font-black font-serif uppercase tracking-tight mb-4">
                Terms of Service
            </h1>
            <p class="text-sm text-white/75 max-w-xl mx-auto">
                Governing the use of Aroma Bites tiffin subscription services across Delhi NCR.
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white rounded-3xl p-6 sm:p-10 md:p-12 shadow-xl border border-[#2E1B0A]/10 space-y-8 text-sm sm:text-base text-[#3E2511]/90 leading-relaxed">

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">1. Acceptance of Terms</h2>
                <p>By accessing this website, submitting an enquiry, or subscribing to <strong>Aroma Bites</strong> daily meal plans, you agree to be bound by these Terms of Service and all applicable policies.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">2. Scope of Tiffin Services</h2>
                <p>Aroma Bites provides 100% pure vegetarian home-style meals (including regular and Satvik/Vrat options) across breakfast, lunch, and dinner slots within serviceable localities in East Delhi, Dilshad Garden, Shahdara, Vivek Vihar, Shalimar Garden, and nearby hubs.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">3. Subscription Plans &amp; Customisations</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Customers may opt for weekly, 15-day, or monthly subscriptions across Economy, Balanced/Premium, and Luxury tiers.</li>
                    <li>Menu rotations and seasonal vegetable substitutions occur naturally based on market freshness while maintaining promised nutritional quality.</li>
                    <li>Dietary allergies or exclusions must be clearly declared during onboarding; while we take strict kitchen care, meals are prepared in a common vegetarian facility.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">4. Delivery Windows &amp; Customer Availability</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Accurate building numbers, floor details, gate codes, and reachable phone numbers must be provided by the subscriber.</li>
                    <li>If a delivery partner is unable to reach the customer or hand over the tiffin within reasonable waiting time due to incorrect address or unreachable phone, the meal shall be left with security/reception as instructed or deemed delivered.</li>
                    <li>Free delivery applies within eligible 3 km subscription zones unless otherwise specified for extended areas.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">5. Pricing &amp; Payments</h2>
                <p>All subscription charges are payable in advance prior to activation unless an approved trial arrangement applies. Aroma Bites reserves the right to revise future subscription pricing with advance notice prior to renewal.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">6. Intellectual Property &amp; Acceptable Use</h2>
                <p>All brand assets, logos, menu photography, copy, and software remain the property of Aroma Bites and may not be copied, scraped, or commercially redistributed without written consent.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">7. Governing Law &amp; Jurisdiction</h2>
                <p>These Terms of Service are governed by the laws of India. Any disputes arising shall be subject to the exclusive jurisdiction of competent courts in <strong>Delhi, India</strong>.</p>
            </section>

            <section class="space-y-3 pt-4 border-t border-[#F0E5CF]">
                <h2 class="text-xl font-bold text-[#2E1B0A]">8. Contact Us</h2>
                <div class="bg-[#FAF6ED] p-5 rounded-2xl border border-[#F0E5CF] text-sm space-y-1">
                    <p><strong>Aroma Bites</strong> — {{ $address }}</p>
                    <p>Phone: <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="text-[#E87524] font-semibold">{{ $phone }}</a></p>
                    <p>Email: <a href="mailto:{{ $email }}" class="text-[#E87524] font-semibold">{{ $email }}</a></p>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection
