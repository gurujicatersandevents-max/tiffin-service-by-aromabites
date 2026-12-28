@extends('layouts.frontend', [
    'isHome' => false,
    'solidHeader' => true,
    'company' => $company,
    'seo' => $seo,
])

@section('content')
@php
    $phone = $company->phone ?? '+91 99585 85172';
    $whatsappRaw = preg_replace('/\D+/', '', (string) ($company->whatsapp ?? '919958585172')) ?: '919958585172';
    $email = $company->email ?? 'Support@aromabites.in';
    $address = $company->address ?? 'Dilshad Garden, Delhi – 110095, India.';
@endphp

<div class="min-h-screen bg-[#FAF6ED] text-[#2E1B0A] font-sans">
    <!-- Hero Header -->
    <div class="pt-28 pb-14 bg-[#2E1B0A] text-white border-b border-white/10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block bg-[#F5B318]/20 text-[#F5B318] border border-[#F5B318]/40 text-xs font-black uppercase tracking-widest px-4 py-1.5 rounded-full mb-4">
                GET IN TOUCH
            </span>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-black font-serif uppercase tracking-tight mb-4">
                Contact Aroma Bites
            </h1>
            <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                Have questions about our daily tiffin plans, personalised meal subscriptions or delivery locations? We&apos;re here to help you every step of the way.
            </p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 pb-20 space-y-12">

        <!-- 1. Quick Contact Cards (4 Cards Grid) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Phone & Email Card -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl shadow-xl border border-[#2E1B0A]/10 flex flex-col justify-between hover:border-[#F5B318] transition-all">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#2E1B0A] text-[#F5B318] flex items-center justify-center mb-4 shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#2E1B0A]">Call &amp; Email</h3>
                    <p class="text-xs text-[#3E2511]/70 mt-1">Direct Customer Desk</p>
                    <div class="mt-4 space-y-2 text-sm font-semibold text-[#2E1B0A]">
                        <p><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="hover:text-[#E86E37] transition-colors">{{ $phone }}</a></p>
                        <p><a href="mailto:{{ $email }}" class="hover:text-[#E86E37] transition-colors break-all">{{ $email }}</a></p>
                    </div>
                </div>
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="mt-6 inline-flex items-center justify-center gap-2 bg-[#F5B318] hover:bg-[#FFC83B] text-[#2E1B0A] text-xs font-black py-2.5 px-4 rounded-xl shadow-md transition-all">
                    <span>Call Now</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                </a>
            </div>

            <!-- WhatsApp Card -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl shadow-xl border border-[#2E1B0A]/10 flex flex-col justify-between hover:border-[#F5B318] transition-all">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#38864B] text-white flex items-center justify-center mb-4 shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#2E1B0A]">WhatsApp Chat</h3>
                    <p class="text-xs text-[#3E2511]/70 mt-1">Instant Plan Support</p>
                    <p class="mt-4 text-sm font-medium text-[#3E2511]/80 leading-relaxed">
                        Message us directly on WhatsApp for quick responses on daily menu &amp; trial orders.
                    </p>
                </div>
                <a href="https://wa.me/{{ $whatsappRaw }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center justify-center gap-2 bg-[#2E1B0A] hover:bg-[#3E2511] text-[#F5B318] text-xs font-black py-2.5 px-4 rounded-xl shadow-md transition-all">
                    <span>Chat on WhatsApp</span>
                </a>
            </div>

            <!-- Business Address Card -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl shadow-xl border border-[#2E1B0A]/10 flex flex-col justify-between hover:border-[#F5B318] transition-all">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#2E1B0A] text-[#F5B318] flex items-center justify-center mb-4 shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/><circle cx="12" cy="11" r="2.5"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#2E1B0A]">Business Address</h3>
                    <p class="text-xs text-[#3E2511]/70 mt-1">Headquarters &amp; Kitchen Hub</p>
                    <div class="mt-4 text-sm font-semibold text-[#2E1B0A] leading-relaxed">
                        <p>Aroma Bites</p>
                        <p>{{ $address }}</p>
                    </div>
                </div>
                <div class="mt-6 text-xs text-[#3E2511]/60 font-medium">
                    Centrally located to serve East Delhi &amp; Ghaziabad daily.
                </div>
            </div>

            <!-- Support Hours Card -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl shadow-xl border border-[#2E1B0A]/10 flex flex-col justify-between hover:border-[#F5B318] transition-all">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#2E1B0A] text-[#F5B318] flex items-center justify-center mb-4 shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#2E1B0A]">Support Hours</h3>
                    <p class="text-xs text-[#3E2511]/70 mt-1">Operations &amp; Dispatch Support</p>
                    <div class="mt-4 text-sm font-semibold text-[#2E1B0A] space-y-1">
                        <p class="font-bold text-base">Monday to Saturday</p>
                        <p class="text-[#E86E37] font-black text-lg">6:00 AM – 6:00 PM</p>
                        <p class="text-xs text-[#3E2511]/60 font-medium mt-1">Sunday: Limited dispatch support</p>
                    </div>
                </div>
                <div class="mt-6 text-xs text-[#2E1B0A] bg-[#FAF6ED] p-2.5 rounded-xl border border-[#2E1B0A]/10 text-center font-bold">
                    ⚡ 24-hr cut-off for pauses &amp; cancels
                </div>
            </div>
        </div>

        <!-- 2. How Can We Help You (5 Cards) -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-[#2E1B0A]/10">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-black uppercase tracking-widest text-[#2E1B0A] bg-[#F5B318] px-3.5 py-1 rounded-full shadow-xs">
                    CUSTOMER ASSISTANCE
                </span>
                <h2 class="text-2xl sm:text-4xl font-black font-serif uppercase tracking-tight text-[#2E1B0A] mt-3">
                    How Can We Help You?
                </h2>
                <p class="text-xs sm:text-sm text-[#3E2511]/75 mt-1">
                    Select any of the areas below to get tailored assistance from our team.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-[#FAF6ED] p-6 rounded-2xl border border-[#2E1B0A]/10 hover:border-[#2E1B0A]/30 transition-all">
                    <h3 class="font-bold text-[#2E1B0A] text-base mb-2">1. Meal Subscription Enquiries</h3>
                    <p class="text-xs sm:text-sm text-[#3E2511]/80 leading-relaxed">
                        Explore our Breakfast, Lunch and Dinner meal plans and find a suitable subscription for your daily routine.
                    </p>
                </div>

                <div class="bg-[#FAF6ED] p-6 rounded-2xl border border-[#2E1B0A]/10 hover:border-[#2E1B0A]/30 transition-all">
                    <h3 class="font-bold text-[#2E1B0A] text-base mb-2">2. Tiffin Delivery Enquiries</h3>
                    <p class="text-xs sm:text-sm text-[#3E2511]/80 leading-relaxed">
                        Check delivery availability in your locality and explore our breakfast, lunch and dinner options.
                    </p>
                </div>

                <div class="bg-[#FAF6ED] p-6 rounded-2xl border border-[#2E1B0A]/10 hover:border-[#2E1B0A]/30 transition-all">
                    <h3 class="font-bold text-[#2E1B0A] text-base mb-2">3. Personalised Meal Plans</h3>
                    <p class="text-xs sm:text-sm text-[#3E2511]/80 leading-relaxed">
                        Tell us about your food preferences, dietary requirements and nutrition goals so our team can help you choose a suitable meal plan.
                    </p>
                </div>

                <div class="bg-[#FAF6ED] p-6 rounded-2xl border border-[#2E1B0A]/10 hover:border-[#2E1B0A]/30 transition-all">
                    <h3 class="font-bold text-[#2E1B0A] text-base mb-2">4. Existing Orders &amp; Subscriptions</h3>
                    <p class="text-xs sm:text-sm text-[#3E2511]/80 leading-relaxed">
                        Need help with a scheduled delivery, subscription pause, meal modification or cancellation? Our support team is ready to assist.
                    </p>
                </div>

                <div class="bg-[#FAF6ED] p-6 rounded-2xl border border-[#2E1B0A]/10 hover:border-[#2E1B0A]/30 transition-all md:col-span-2 lg:col-span-2">
                    <h3 class="font-bold text-[#2E1B0A] text-base mb-2">5. Feedback and Complaints</h3>
                    <p class="text-xs sm:text-sm text-[#3E2511]/80 leading-relaxed">
                        Your feedback helps us improve our food quality, packaging, delivery experience and customer service. Every voice matters to our kitchen team.
                    </p>
                </div>
            </div>
        </div>

        <!-- 3. Send Us an Enquiry Form (Native Laravel POST with PRG) -->
        <div id="enquiry-form" class="bg-[#2E1B0A] text-white rounded-3xl p-6 sm:p-12 shadow-2xl relative overflow-hidden border border-white/10">
            <div class="max-w-2xl mx-auto relative z-10">
                <div class="text-center mb-8">
                    <span class="text-xs font-black uppercase tracking-widest text-[#2E1B0A] bg-[#F5B318] px-3.5 py-1 rounded-full shadow-xs inline-block mb-3">
                        DIRECT ENQUIRY FORM
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-black font-serif uppercase tracking-tight text-white">
                        Send Us an Enquiry
                    </h2>
                    <p class="text-xs sm:text-sm text-white/70 mt-2">
                        For subscription enquiries, delivery assistance or general questions, please fill out the form below.
                    </p>
                </div>

                @if (session('contact_success'))
                    <div class="bg-white/10 border border-[#F5B318] p-8 rounded-2xl text-center backdrop-blur-md animate-fadeIn">
                        <svg class="w-12 h-12 text-[#F5B318] mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                        <h3 class="text-xl font-bold text-white">Thank You for Reaching Out!</h3>
                        <p class="text-xs sm:text-sm text-white/80 mt-2 leading-relaxed">
                            {{ session('contact_success') }}
                        </p>
                    </div>
                @else
                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                        @if ($errors->any())
                            <div class="p-4 rounded-xl bg-red-500/20 border border-red-400/40 text-red-100 text-xs space-y-1">
                                @foreach ($errors->all() as $error)
                                    <p>• {{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Full Name *</label>
                                <input
                                    type="text"
                                    name="fullName"
                                    required
                                    placeholder="e.g. Rahul Sharma"
                                    value="{{ old('fullName') }}"
                                    class="w-full bg-[#1F1206] border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#F5B318] placeholder-white/40"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Mobile Number *</label>
                                <input
                                    type="tel"
                                    name="mobileNumber"
                                    required
                                    placeholder="10-digit mobile number"
                                    value="{{ old('mobileNumber') }}"
                                    class="w-full bg-[#1F1206] border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#F5B318] placeholder-white/40"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Email Address</label>
                                <input
                                    type="email"
                                    name="emailAddress"
                                    placeholder="e.g. rahul@example.com"
                                    value="{{ old('emailAddress') }}"
                                    class="w-full bg-[#1F1206] border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#F5B318] placeholder-white/40"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Delivery Location</label>
                                <input
                                    type="text"
                                    name="deliveryLocation"
                                    placeholder="e.g. Dilshad Garden, Delhi"
                                    value="{{ old('deliveryLocation') }}"
                                    class="w-full bg-[#1F1206] border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#F5B318] placeholder-white/40"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Enquiry Type</label>
                            <select
                                name="enquiryType"
                                class="w-full bg-[#1F1206] border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#F5B318]"
                            >
                                <option value="Meal Subscription Enquiry" {{ old('enquiryType') === 'Meal Subscription Enquiry' ? 'selected' : '' }}>1. Meal Subscription Enquiry (Breakfast, Lunch, Dinner)</option>
                                <option value="Tiffin Delivery Location Check" {{ old('enquiryType') === 'Tiffin Delivery Location Check' ? 'selected' : '' }}>2. Tiffin Delivery Location Check</option>
                                <option value="Personalised Diet / Macros" {{ old('enquiryType') === 'Personalised Diet / Macros' ? 'selected' : '' }}>3. Personalised Meal Plan Consultation</option>
                                <option value="Existing Order / Pause / Cancel" {{ old('enquiryType') === 'Existing Order / Pause / Cancel' ? 'selected' : '' }}>4. Existing Order / Pause / Cancellation</option>
                                <option value="Corporate / Team Meals" {{ old('enquiryType') === 'Corporate / Team Meals' ? 'selected' : '' }}>5. Corporate / Bulk Office Catering</option>
                                <option value="Feedback / Complaint" {{ old('enquiryType') === 'Feedback / Complaint' ? 'selected' : '' }}>6. Feedback / Food Quality Complaint</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Message / Requirements</label>
                            <textarea
                                name="message"
                                rows="4"
                                placeholder="Share any dietary preferences, delivery instructions or questions..."
                                class="w-full bg-[#1F1206] border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-[#F5B318] placeholder-white/40 resize-none"
                            >{{ old('message') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-[#F5B318] hover:bg-[#FFC83B] text-[#2E1B0A] font-black text-sm uppercase tracking-wider py-4 rounded-xl shadow-lg hover:scale-[1.01] transition-all cursor-pointer flex items-center justify-center gap-2"
                        >
                            <span>SUBMIT ENQUIRY</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- 4. Grievance Redressal Officer Box -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-md border border-[#2E1B0A]/10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-[#E86E37]">GRIEVANCE REDRESSAL</span>
                <h3 class="text-xl font-black text-[#2E1B0A] mt-1">Need Escalated Assistance?</h3>
                <p class="text-xs sm:text-sm text-[#3E2511]/80 mt-1 max-w-xl">
                    If an issue remains unresolved after contacting regular support, please reach out to our Grievance Officer at <strong>{{ $email }}</strong> or call <strong>{{ $phone }}</strong> (Mon–Sat, 9 AM – 6 PM). We resolve escalations within 24–48 business hours.
                </p>
            </div>
            <a href="mailto:{{ $email }}" class="shrink-0 bg-[#2E1B0A] hover:bg-[#3E2511] text-[#F5B318] text-xs font-black uppercase tracking-wider px-6 py-3.5 rounded-xl transition-all">
                Email Support Desk
            </a>
        </div>

    </div>
</div>
@endsection
