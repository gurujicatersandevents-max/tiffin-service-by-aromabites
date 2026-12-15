@php
    $sid = $sectionsByKey['comparison']->id ?? ($sectionsByKey['struggles']->id ?? 7);
    $badge = \App\Services\CmsService::field($content, $sid, 'badge', 'COMPARISON');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'A BETTER WAY TO EAT EVERY DAY');
    $subheading = \App\Services\CmsService::field($content, $sid, 'subheading', 'See how Aroma Bites transforms your daily meal routine from a hassle into a delightful experience.');

    $struggles = [
        [
            'num' => '1.',
            'title' => 'Oily & Unbalanced Meals',
            'desc' => "Regular food options may contain excess oil and lack the meal balance you're looking for.",
        ],
        [
            'num' => '2.',
            'title' => 'Inconsistent Food Quality',
            'desc' => 'Different cooks, changing ingredients and unpredictable taste make everyday meals frustrating.',
        ],
        [
            'num' => '3.',
            'title' => 'Expensive Daily Food Ordering',
            'desc' => 'Repeated individual food orders, delivery charges and additional fees can increase monthly food expenses.',
        ],
        [
            'num' => '4.',
            'title' => 'Missing the Taste of Ghar Ka Khana',
            'desc' => 'Craving simple, comforting everyday meals like dal, roti, rice and seasonal sabzi.',
        ],
    ];

    $differences = [
        [
            'num' => '1.',
            'title' => 'Quality Ingredients & Thoughtful Cooking',
            'desc' => 'Carefully selected ingredients, freshly prepared vegetables and thoughtfully crafted everyday meals.',
        ],
        [
            'num' => '2.',
            'title' => 'Freshly Prepared Daily Meals',
            'desc' => 'Enjoy freshly cooked Indian and Continental meals prepared for your selected lunch or dinner schedule.',
        ],
        [
            'num' => '3.',
            'title' => 'Affordable Meal Subscriptions',
            'desc' => 'Choose convenient 7, 15 or 30-day plans designed to offer better value for everyday eating.',
        ],
        [
            'num' => '4.',
            'title' => 'Convenient Local Delivery',
            'desc' => 'Get your daily tiffin delivered across our serviceable locations in East Delhi and Ghaziabad.',
        ],
    ];
@endphp

<section class="py-20 lg:py-28 bg-[#FFFDF7] text-[#402000] border-b border-[#F0E5CF]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Heading -->
        <div class="text-center max-w-5xl mx-auto mb-16">
            <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3.5 shadow-xs">
                {{ $badge }}
            </span>
            <h2 class="font-poppins font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-[48px] text-[#402000] tracking-tight uppercase lg:whitespace-nowrap">
                {{ $heading }}
            </h2>
            <p class="font-poppins font-normal text-sm sm:text-base text-[#806F5C] mt-3 max-w-2xl mx-auto">
                {{ $subheading }}
            </p>
        </div>

        <!-- Two-Column Comparison Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

            <!-- LEFT SIDE — EVERYDAY FOOD STRUGGLES -->
            <div class="bg-[#FCE4DD] rounded-3xl p-6 sm:p-8 md:p-10 border border-[#F3BEB0] shadow-sm flex flex-col justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 bg-[#FCE2DB] text-[#C0392B] px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-8">
                        <svg class="w-4 h-4 text-[#C0392B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 16s-1.5-2-4-2-4 2-4 2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                        <span>THE DAILY FOOD STRUGGLE</span>
                    </div>

                    <div class="space-y-6">
                        @foreach ($struggles as $item)
                            <div class="flex items-start gap-4">
                                <div class="w-9 h-9 rounded-xl bg-[#F8D5CB] text-[#C0392B] flex items-center justify-center shrink-0 font-bold text-sm">
                                    {{ $item['num'] }}
                                </div>
                                <div>
                                    <h4 class="font-poppins font-bold text-base text-[#402000] mb-1">{{ $item['title'] }}</h4>
                                    <p class="font-poppins font-normal text-xs sm:text-sm text-[#806F5C] leading-relaxed">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE — THE AROMA BITES DIFFERENCE -->
            <div class="bg-[#E2F2E7] rounded-3xl p-6 sm:p-8 md:p-10 border border-[#B8DEC4] shadow-sm flex flex-col justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 bg-[#DDF0E3] text-[#38864B] px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-8">
                        <svg class="w-4 h-4 text-[#38864B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.912 5.813a2 2 0 001.275 1.275L21 12l-5.813 1.912a2 2 0 00-1.275 1.275L12 21l-1.912-5.813a2 2 0 00-1.275-1.275L3 12l5.813-1.912a2 2 0 001.275-1.275L12 3z"/></svg>
                        <span>EAT FRESH. EVERY DAY.</span>
                    </div>

                    <div class="space-y-6">
                        @foreach ($differences as $item)
                            <div class="flex items-start gap-4">
                                <div class="w-9 h-9 rounded-xl bg-[#D3E9D9] text-[#38864B] flex items-center justify-center shrink-0 font-bold text-sm">
                                    {{ $item['num'] }}
                                </div>
                                <div>
                                    <h4 class="font-poppins font-bold text-base text-[#402000] mb-1">{{ $item['title'] }}</h4>
                                    <p class="font-poppins font-normal text-xs sm:text-sm text-[#806F5C] leading-relaxed">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
