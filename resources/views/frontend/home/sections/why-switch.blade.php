@php
    $sid = $sectionsByKey['why_switch']->id ?? 4;
    $eyebrow = \App\Services\CmsService::field($content, $sid, 'eyebrow', 'A BETTER WAY TO EAT EVERY DAY');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'WHY SWITCH TO AROMA BITES?');
    $subheading = \App\Services\CmsService::field($content, $sid, 'subheading', 'From Everyday Food Struggles to Better Everyday Meals.');
    $description = \App\Services\CmsService::field($content, $sid, 'description', 'Tired of unpredictable food quality, repetitive meals and expensive daily ordering? Aroma Bites brings you freshly prepared tiffin meals, convenient subscriptions and flexible meal plans. Enjoy delicious everyday food without the stress of planning and ordering every day.');
    $ctaTitle = \App\Services\CmsService::field($content, $sid, 'cta_title', 'Make the Switch to Better Everyday Eating.');
    $ctaDesc = \App\Services\CmsService::field($content, $sid, 'cta_desc', 'Start your journey with fresh, personalised tiffin subscriptions right at your doorstep.');
    $ctaBtn = \App\Services\CmsService::field($content, $sid, 'cta_btn', 'BOOK NOW →');
@endphp

<section
    class="relative min-h-[85vh] lg:min-h-[90vh] flex items-center py-20 lg:py-28 bg-[#FFFDF7] bg-cover bg-center bg-no-repeat text-[#402000] border-b border-[#F0E5CF]"
    style="background-image: url('{{ asset('assets/images/why-switch-aroma-bites.png') }}')"
>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 w-full">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">

            <!-- Part 1 (Left: Headline & Description) -->
            <div class="lg:col-span-5 flex flex-col justify-between text-center">
                <div class="flex flex-col items-center">
                    <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3.5 shadow-xs">
                        {{ $eyebrow }}
                    </span>
                    <h2 class="font-poppins font-extrabold text-3xl sm:text-4xl text-[#402000] tracking-tight leading-tight mb-2">
                        {{ $heading }}
                    </h2>
                    <p class="font-poppins font-semibold text-base sm:text-lg text-[#E87524] mb-4">
                        {{ $subheading }}
                    </p>
                    <p class="font-poppins font-normal text-sm sm:text-base text-[#000000] leading-relaxed mb-6">
                        {{ $description }}
                    </p>
                </div>

                <div class="pt-5 border-t border-[#F0E5CF]/80">
                    <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2.5 text-xs sm:text-sm font-bold text-[#402000]">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[#38864B] font-bold">✓</span>
                            <span>Zero Commitment</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[#38864B] font-bold">✓</span>
                            <span>Pause Anytime</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[#38864B] font-bold">✓</span>
                            <span>Easy Cancellation</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Part 2 (Middle: 4 Feature Cards) -->
            <div class="lg:col-span-4 flex flex-col justify-between gap-3 sm:gap-3.5">
                <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-sm hover:border-[#F4B000]/60 transition-all flex items-center gap-4 flex-1">
                    <div class="w-11 h-11 rounded-xl bg-[#FFF9EB] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-[#38864B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.912 5.813a2 2 0 001.275 1.275L21 12l-5.813 1.912a2 2 0 00-1.275 1.275L12 21l-1.912-5.813a2 2 0 00-1.275-1.275L3 12l5.813-1.912a2 2 0 001.275-1.275L12 3z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-poppins font-bold text-sm sm:text-[15px] md:text-base text-[#402000] leading-snug">
                            Farm-Fresh Quality Ingredients
                        </h4>
                    </div>
                </div>

                <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-sm hover:border-[#F4B000]/60 transition-all flex items-center gap-4 flex-1">
                    <div class="w-11 h-11 rounded-xl bg-[#FFF9EB] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-[#E87524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2M7 2v20m14-14v12m0-12a4 4 0 00-4 4v4a2 2 0 002 2h2"/></svg>
                    </div>
                    <div>
                        <h4 class="font-poppins font-bold text-sm sm:text-[15px] md:text-base text-[#402000] leading-snug">
                            Chef-Crafted, Nutrition-Conscious Meals
                        </h4>
                    </div>
                </div>

                <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-sm hover:border-[#F4B000]/60 transition-all flex items-center gap-4 flex-1">
                    <div class="w-11 h-11 rounded-xl bg-[#FFF9EB] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-[#38864B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <div>
                        <h4 class="font-poppins font-bold text-sm sm:text-[15px] md:text-base text-[#402000] leading-snug">
                            Fresh &amp; Secure Food Packaging
                        </h4>
                    </div>
                </div>

                <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-sm hover:border-[#F4B000]/60 transition-all flex items-center gap-4 flex-1">
                    <div class="w-11 h-11 rounded-xl bg-[#FFF9EB] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-[#E87524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <h4 class="font-poppins font-bold text-sm sm:text-[15px] md:text-base text-[#402000] leading-snug">
                            Flexible Meal Subscriptions
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Part 3 (Right: Orange CTA Box) -->
            <div class="lg:col-span-3 flex">
                <div class="w-full bg-gradient-to-br from-[#E87524] to-[#d96214] text-white rounded-[32px] p-6 sm:p-8 flex flex-col justify-between text-center border-2 border-[#F4B000] ring-4 ring-[#FBE4AC]/60 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>

                    <div class="relative z-10 space-y-4 flex flex-col items-center">
                        <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg">✨</div>
                        <h3 class="font-poppins font-extrabold text-xl sm:text-2xl text-white leading-tight">{{ $ctaTitle }}</h3>
                        <p class="font-poppins font-normal text-xs sm:text-sm text-white/90 leading-relaxed">{{ $ctaDesc }}</p>
                    </div>

                    <div class="pt-6 relative z-10">
                        <button
                            type="button"
                            data-open-plan
                            class="w-full inline-flex items-center justify-center gap-2 bg-[#F4B000] hover:bg-[#ffbd14] text-[#402000] font-poppins font-bold text-xs sm:text-sm uppercase tracking-wider py-4 px-5 rounded-full shadow-md transition-all cursor-pointer"
                        >
                            <span>{{ $ctaBtn }}</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
