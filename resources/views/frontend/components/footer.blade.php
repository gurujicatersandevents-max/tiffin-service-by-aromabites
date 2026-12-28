@php
    $homePrefix = ($isHome ?? false) ? '' : url('/');
    $logoSrc = asset(\App\Services\CmsService::resolveAsset($company->logo_url ?? '/logo.png', '/assets/images/logo.png'));
    $whatsappRaw = preg_replace('/\D+/', '', (string) ($company->whatsapp ?? '919958585172')) ?: '919958585172';
    $phone = $company->phone ?? '+91 99585 85172';
    $email = $company->email ?? 'Support@aromabites.in';
    $address = $company->address ?? 'Dilshad Garden, Delhi – 110095, India';
    $workingHours = $company->working_hours ?? 'Mon – Sun: 6 AM – 8 PM';
    $instagram = $company->instagram_url ?? 'https://www.instagram.com/tiffinservices_by_aromabites/';
    $facebook = $company->facebook_url ?? 'https://www.facebook.com/profile.php?id=61596361636639';
@endphp

<footer class="bg-[#402000] text-white pt-16 pb-10 border-t border-white/10">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Main 5-Column Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-[#76502A]">

            <!-- Brand Column (4 cols) -->
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ route('home') }}" class="inline-block">
                    <img
                        src="{{ $logoSrc }}"
                        alt="Aroma Bites Logo"
                        width="166"
                        height="96"
                        loading="lazy"
                        decoding="async"
                        class="h-20 sm:h-24 w-auto object-contain"
                    >
                </a>

                <div>
                    <p class="font-poppins font-normal text-sm text-white leading-relaxed">
                        Your trusted destination for freshly prepared, home-style vegetarian meals in Delhi. Enjoy convenient breakfast, lunch and dinner subscriptions with regular and Satvik meal options.
                    </p>
                </div>

                <!-- Social Media Icons: WhatsApp, Instagram, Facebook -->
                <div class="flex items-center gap-3 pt-2">
                    <a
                        href="https://wa.me/{{ $whatsappRaw }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#38864B] text-white flex items-center justify-center transition-all hover:scale-110"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2m5.81 14.08c-.24.68-1.41 1.31-1.95 1.39-.5.07-1.15.1-1.85-.12-.43-.14-.98-.32-1.68-.62-2.94-1.27-4.86-4.24-5.01-4.44-.15-.2-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.45.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.58.83 2.02.9 2.17.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.38 1.47.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.01.96.3.15.5.22.57.34.07.12.07.7-.17 1.38z" />
                        </svg>
                    </a>
                    <a
                        href="{{ $instagram }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#E87524] text-white flex items-center justify-center transition-all hover:scale-110"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z" />
                        </svg>
                    </a>
                    <a
                        href="{{ $facebook }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#E87524] text-white flex items-center justify-center transition-all hover:scale-110"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links (2 cols) -->
            <div class="lg:col-span-2">
                <h4 class="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">Quick Links</h4>
                <ul class="space-y-2.5 text-sm text-white font-poppins">
                    <li><a href="{{ route('home') }}" class="hover:text-[#FFC044] transition-colors">Home</a></li>
                    <li><a href="{{ $homePrefix }}#about" class="hover:text-[#FFC044] transition-colors">About Us</a></li>
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Meal Plans</a></li>
                    <li><a href="{{ $homePrefix }}#about" class="hover:text-[#FFC044] transition-colors">Blogs</a></li>
                    <li><a href="{{ $homePrefix }}#reviews" class="hover:text-[#FFC044] transition-colors">Reviews</a></li>
                    <li><a href="{{ $homePrefix }}#faq" class="hover:text-[#FFC044] transition-colors">FAQ's</a></li>
                </ul>
            </div>

            <!-- Customer Support (2 cols) -->
            <div class="lg:col-span-2">
                <h4 class="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">Customer Support</h4>
                <ul class="space-y-2.5 text-sm text-white font-poppins">
                    <li>
                        @if ($isHome ?? false)
                            <button type="button" data-open-plan class="hover:text-[#FFC044] transition-colors cursor-pointer">My Account</button>
                        @else
                            <a href="{{ route('home') }}#pricing" class="hover:text-[#FFC044] transition-colors">My Account</a>
                        @endif
                    </li>
                    <li>
                        @if ($isHome ?? false)
                            <button type="button" data-open-plan class="hover:text-[#FFC044] transition-colors cursor-pointer">Manage Subscription</button>
                        @else
                            <a href="{{ route('home') }}#pricing" class="hover:text-[#FFC044] transition-colors">Manage Subscription</a>
                        @endif
                    </li>
                    <li>
                        @if ($isHome ?? false)
                            <button type="button" data-open-plan class="hover:text-[#FFC044] transition-colors cursor-pointer">Pause Subscription</button>
                        @else
                            <a href="{{ route('home') }}#pricing" class="hover:text-[#FFC044] transition-colors">Pause Subscription</a>
                        @endif
                    </li>
                    <li><a href="{{ $homePrefix }}#delivery-areas" class="hover:text-[#FFC044] transition-colors">Serviceable Areas</a></li>
                    <li><a href="{{ route('refund') }}" class="hover:text-[#FFC044] transition-colors">Refund &amp; Cancellation</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-[#FFC044] transition-colors">Help &amp; Support</a></li>
                </ul>
            </div>

            <!-- Our Tiffin Services (2 cols) -->
            <div class="lg:col-span-2">
                <h4 class="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">Our Tiffin Services</h4>
                <ul class="space-y-2.5 text-sm text-white font-poppins">
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Breakfast Tiffin</a></li>
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Lunch Tiffin</a></li>
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Dinner Tiffin</a></li>
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Pure Veg Tiffin</a></li>
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Vrat Meals</a></li>
                    <li><a href="{{ $homePrefix }}#pricing" class="hover:text-[#FFC044] transition-colors">Corporate Tiffin Services</a></li>
                </ul>
            </div>

            <!-- Contact Us (2 cols) -->
            <div class="lg:col-span-2">
                <h4 class="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">Contact Us</h4>
                <ul class="space-y-3 text-sm text-white font-poppins">
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/><circle cx="12" cy="11" r="2.5"/></svg>
                        <span>{{ $address }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="hover:text-[#FFC044] transition-colors">{{ $phone }}</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <a href="mailto:{{ $email }}" class="hover:text-[#FFC044] transition-colors break-all">{{ $email }}</a>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                        <span>{{ $workingHours }}</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- 4 Highlights Strip -->
        <div class="py-6 border-b border-[#76502A] grid grid-cols-2 md:flex md:items-center md:justify-between gap-4 text-sm sm:text-base font-semibold text-white">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#38864B] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                <span>100% Pure Vegetarian</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#F4B000] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                <span>Freshly Prepared Meals</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#38864B] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                <span>Free Delivery Within 3 km</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#F4B000] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                <span>Flexible Meal Subscriptions</span>
            </div>
        </div>

        <!-- Bottom Legal & Navigation Row -->
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-sm text-white gap-4 font-poppins font-normal">
            <p>© {{ date('Y') }} Aroma Bites Tiffin Service. All rights reserved.</p>
            <div class="flex flex-wrap items-center justify-center gap-6">
                <a href="{{ route('privacy') }}" class="hover:text-[#FFC044] transition-colors">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-[#FFC044] transition-colors">Terms &amp; Conditions</a>
                <a href="{{ route('refund') }}" class="hover:text-[#FFC044] transition-colors">Refund &amp; Cancellation</a>
                <a href="{{ route('contact') }}" class="hover:text-[#FFC044] transition-colors">Contact Support</a>
            </div>
        </div>

    </div>
</footer>
