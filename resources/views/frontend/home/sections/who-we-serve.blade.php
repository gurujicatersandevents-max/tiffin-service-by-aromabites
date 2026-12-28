@php
    $sid = $sectionsByKey['who_we_serve']->id ?? 6;
    $badge = \App\Services\CmsService::field($content, $sid, 'badge', 'MEALS FOR EVERY LIFESTYLE');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'Good Food for Every Kind of Day.');
    $description = \App\Services\CmsService::field($content, $sid, 'description', "Whether you're a student living away from home, a busy professional, a growing family or someone who enjoys premium everyday meals, Aroma Bites has meal options designed around your lifestyle. Enjoy freshly prepared food, convenient tiffin delivery and flexible meal subscriptions across our serviceable locations in Delhi NCR.");

    $cardsList = [
        [
            'title' => 'School & College Students',
            'desc' => 'Affordable, freshly prepared daily meals for students who need convenient, wholesome food between classes, studies and campus life.',
            'image' => 'assets/images/who-we-serve/college-school.jpg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 10v6M2 10l10-5 10 5-10 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
        ],
        [
            'title' => 'Small Family Meals',
            'desc' => 'Delicious everyday meals for small families looking for convenient, freshly prepared food without the daily cooking hassle.',
            'image' => 'assets/images/who-we-serve/small-family-meals.jpg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        ],
        [
            'title' => 'Working Professionals',
            'desc' => 'Save time with convenient daily lunch and dinner subscriptions designed to fit around busy office schedules and work routines.',
            'image' => 'assets/images/who-we-serve/working-professional.jpg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
        ],
        [
            'title' => 'Bachelors & PG Residents',
            'desc' => 'Enjoy convenient, hygienic and delicious everyday meals without worrying about grocery shopping, cooking or daily food arrangements.',
            'image' => 'assets/images/who-we-serve/pg-hostel.jpg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.912 5.813a2 2 0 001.275 1.275L21 12l-5.813 1.912a2 2 0 00-1.275 1.275L12 21l-1.912-5.813a2 2 0 00-1.275-1.275L3 12l5.813-1.912a2 2 0 001.275-1.275L12 3z"/></svg>',
        ],
        [
            'title' => 'Corporate Tiffin Services',
            'desc' => 'Convenient office meal solutions for teams and workplaces looking for organised daily lunch delivery and reliable food arrangements.',
            'image' => 'assets/images/who-we-serve/corporate-tiffin-services.jpg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2M10 6h4M10 10h4M10 14h4M10 18h4"/></svg>',
        ],
        [
            'title' => 'Premium Meal Plans',
            'desc' => 'For those who appreciate elevated everyday dining, enjoy thoughtfully curated meals featuring quality ingredients, delicious combinations and a premium food experience.',
            'image' => 'assets/images/who-we-serve/premium-meal-plans.jpg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14"/></svg>',
        ],
    ];
@endphp

<section class="py-20 lg:py-28 bg-[#FFF9EB] text-[#402000] border-b border-[#F0E5CF]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3 shadow-xs">
                {{ $badge }}
            </span>
            <p class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-[#806F5C]">
                WHO WE SERVE
            </p>
            <h2 class="font-poppins font-bold text-3xl sm:text-4xl md:text-5xl text-[#402000] tracking-tight mt-2 mb-4">
                {{ $heading }}
            </h2>
            <p class="font-poppins font-normal text-sm sm:text-base text-[#806F5C] leading-relaxed">
                {{ $description }}
            </p>
        </div>

        <!-- 6 Image-Based Lifestyle Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach ($cardsList as $card)
                <div
                    data-open-plan
                    class="bg-white rounded-3xl overflow-hidden border border-[#F0E5CF] shadow-sm hover:shadow-2xl hover:-translate-y-1.5 hover:border-[#E87524]/50 transition-all duration-300 flex flex-col group cursor-pointer"
                >
                    <div class="relative aspect-[16/10] overflow-hidden bg-[#FAF6ED]">
                        <img
                            src="{{ asset($card['image']) }}"
                            alt="{{ $card['title'] }}"
                            width="600"
                            height="375"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <div class="absolute top-4 left-4 w-10 h-10 rounded-2xl bg-white/90 backdrop-blur-md text-[#E87524] flex items-center justify-center shadow-md">
                            {!! $card['icon'] !!}
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-poppins font-semibold text-lg sm:text-xl text-[#402000] mb-2.5 group-hover:text-[#E87524] transition-colors">
                                {{ $card['title'] }}
                            </h3>
                            <p class="font-poppins font-normal text-xs sm:text-sm text-[#806F5C] leading-relaxed">
                                {{ $card['desc'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Closing Tagline & CTA -->
        <div class="mt-16 text-center">
            <p class="font-poppins font-semibold text-base sm:text-lg text-[#402000] mb-4">
                Whatever Your Lifestyle, There&apos;s an Aroma Bites Meal for You.
            </p>
            <button
                type="button"
                data-open-plan
                class="inline-flex items-center gap-2 bg-[#E87524] hover:bg-[#d66518] text-white font-poppins font-semibold text-sm px-8 py-3.5 rounded-full shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer"
            >
                <span>EXPLORE YOUR MEAL PLAN</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
            </button>
        </div>

    </div>
</section>
