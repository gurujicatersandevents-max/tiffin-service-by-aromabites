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
                SUBSCRIPTION POLICIES
            </span>
            <h1 class="text-4xl sm:text-5xl font-black font-serif uppercase tracking-tight mb-4">
                Refund &amp; Cancellation Policy
            </h1>
            <p class="text-sm text-white/75 max-w-xl mx-auto">
                Clear, fair rules for pausing, modifying, cancelling, and claiming credits or refunds at Aroma Bites.
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white rounded-3xl p-6 sm:p-10 md:p-12 shadow-xl border border-[#2E1B0A]/10 space-y-8 text-sm sm:text-base text-[#3E2511]/90 leading-relaxed">

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">1. Freshly Prepared Daily Model</h2>
                <p>At <strong>Aroma Bites</strong>, every breakfast, lunch, and dinner tiffin is freshly sourced and cooked each day based on active subscriber schedules. Accordingly, pauses, reschedules, and cancellations follow a strict preparation cut-off so fresh ingredients are never wasted.</p>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">2. Subscription Pause Policy</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Subscribers can pause upcoming meals when travelling or unavailable at <strong>zero penalty</strong>.</li>
                    <li>Pause requests must be submitted at least <strong>24 hours prior</strong> to the scheduled meal dispatch time via WhatsApp or Customer Support.</li>
                    <li>Paused meal days are automatically extended/carried forward to the end of your active subscription cycle.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">3. Meal Cancellation Rules</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Same-day cancellations</strong> cannot be accommodated once kitchen preparation and morning vegetable batch prep has started.</li>
                    <li>Cancellations requested with at least 24 hours&apos; notice are credited in full toward future meals or eligible subscription adjustments.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">4. Full Subscription Cancellation &amp; Refunds</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>If you wish to discontinue an active multi-day plan midway, remaining unused meals (excluding promotional trial packs and meals already prepared/dispatched) are eligible for a prorated refund calculated at the standard per-meal rate.</li>
                    <li>Approved refunds are initiated within <strong>5–7 business days</strong> to the original payment method.</li>
                </ul>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold text-[#2E1B0A]">5. Service Issues &amp; Quality Concerns</h2>
                <p>If a meal arrives damaged, spilled, missing an item, or fails quality expectations, please notify us within <strong>2 hours of delivery</strong> along with a photo over WhatsApp or email. Verified cases receive an immediate replacement meal credit or full meal-value adjustment.</p>
            </section>

            <section class="space-y-3 pt-4 border-t border-[#F0E5CF]">
                <h2 class="text-xl font-bold text-[#2E1B0A]">6. Contact Support for Cancellations</h2>
                <div class="bg-[#FAF6ED] p-5 rounded-2xl border border-[#F0E5CF] text-sm space-y-1">
                    <p><strong>Aroma Bites Support Desk</strong> ({{ $address }})</p>
                    <p>Phone / WhatsApp: <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="text-[#E87524] font-semibold">{{ $phone }}</a></p>
                    <p>Email: <a href="mailto:{{ $email }}" class="text-[#E87524] font-semibold">{{ $email }}</a></p>
                    <p>Hours: Mon – Sat, 6:00 AM – 6:00 PM</p>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection
