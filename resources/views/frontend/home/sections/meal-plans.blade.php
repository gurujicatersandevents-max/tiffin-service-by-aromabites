@php
    $sid = $sectionsByKey['plans']->id ?? 8;
    $badge = \App\Services\CmsService::field($content, $sid, 'badge', 'FLEXIBLE DAILY MEAL SUBSCRIPTIONS');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'FIND YOUR PERFECT MEAL PLAN');
    $description = \App\Services\CmsService::field($content, $sid, 'description', 'Explore affordable and personalised tiffin subscription plans from Aroma Bites. Whether you need breakfast, lunch or dinner, choose a meal plan that fits your taste, routine and nutrition goals.');

    $slotGroups = [
        'Breakfast' => [
            [
                'name' => 'Classic Breakfast',
                'tagline' => 'Simple & Satisfying',
                'price_per_meal' => 99,
                'original_price_per_meal' => null,
                'badge' => 'Everyday',
                'is_popular' => false,
                'highlight_label' => 'Ideal for everyday breakfast needs.',
                'features' => ['✓ Main Breakfast Dish', '✓ Chutney / Pickle / Accompaniment', '✕ Additional Nutritious Side', '✕ Premium Side Dish'],
            ],
            [
                'name' => 'Balanced Breakfast',
                'tagline' => 'Extra Goodness',
                'price_per_meal' => 119,
                'original_price_per_meal' => null,
                'badge' => 'Most Popular',
                'is_popular' => true,
                'highlight_label' => 'Ideal for an active and busy lifestyle.',
                'features' => ['✓ Main Breakfast Dish', '✓ Chutney / Pickle / Accompaniment', '✓ Additional Nutritious Side', '✕ Premium Side Dish'],
            ],
            [
                'name' => 'Premium Breakfast',
                'tagline' => 'Wholesome & Fulfilling',
                'price_per_meal' => 139,
                'original_price_per_meal' => null,
                'badge' => 'Chef Special',
                'is_popular' => false,
                'highlight_label' => 'Ideal for a more elaborate breakfast experience.',
                'features' => ['✓ Main Breakfast Dish', '✓ Chutney / Pickle / Accompaniment', '✓ Additional Nutritious Side', '✓ Premium Side Dish'],
            ],
        ],
        'Lunch' => [
            [
                'name' => 'Classic Lunch',
                'tagline' => 'Everyday Ghar Ka Khana',
                'price_per_meal' => 99,
                'original_price_per_meal' => null,
                'badge' => 'Everyday',
                'is_popular' => false,
                'highlight_label' => 'Simple, wholesome everyday lunch.',
                'features' => ['✓ 1 Sabji – 200 g', '✓ 4 Tawa Roti', '✓ Fresh Salad', '✓ Pickle', '✕ Dal & Rice', '✕ Sweet', '✕ Curd / Raita'],
            ],
            [
                'name' => 'Balanced Lunch',
                'tagline' => 'More Variety, More Goodness',
                'price_per_meal' => 119,
                'original_price_per_meal' => null,
                'badge' => 'Most Popular',
                'is_popular' => true,
                'highlight_label' => 'Ideal for daily office & home lunch.',
                'features' => ['✓ 1 Sabji – 180 g', '✓ 4 Tawa Roti', '✓ Fresh Salad', '✓ Pickle', '✓ Dal & Rice', '✓ Sunday Special Sweet', '✕ Curd / Raita'],
            ],
            [
                'name' => 'Premium Lunch',
                'tagline' => 'The Complete Thali Experience',
                'price_per_meal' => 139,
                'original_price_per_meal' => null,
                'badge' => 'Chef Special',
                'is_popular' => false,
                'highlight_label' => 'Complete thali with sweet & curd.',
                'features' => ['✓ 1 Sabji – 180 g', '✓ 4 Tawa Roti', '✓ Fresh Salad', '✓ Pickle', '✓ Dal & Rice', '✓ Daily In-house Sweet', '✓ Thick Curd / Raita'],
            ],
        ],
        'Dinner' => [
            [
                'name' => 'Classic Dinner',
                'tagline' => 'Simple & Comforting',
                'price_per_meal' => 99,
                'original_price_per_meal' => null,
                'badge' => 'Everyday',
                'is_popular' => false,
                'highlight_label' => 'Light, comforting homestyle dinner.',
                'features' => ['✓ 1 Sabji – 200 g', '✓ 4 Tawa Roti', '✓ Fresh Salad', '✓ Pickle', '✕ Dal & Rice', '✕ Sweet', '✕ Curd / Raita'],
            ],
            [
                'name' => 'Balanced Dinner',
                'tagline' => 'Wholesome Evening Meal',
                'price_per_meal' => 119,
                'original_price_per_meal' => null,
                'badge' => 'Most Popular',
                'is_popular' => true,
                'highlight_label' => 'Balanced nutrition for your evening.',
                'features' => ['✓ 1 Sabji – 180 g', '✓ 4 Tawa Roti', '✓ Fresh Salad', '✓ Pickle', '✓ Dal & Rice', '✓ Sunday Special Sweet', '✕ Curd / Raita'],
            ],
            [
                'name' => 'Premium Dinner',
                'tagline' => 'A Delightful End to Your Day',
                'price_per_meal' => 139,
                'original_price_per_meal' => null,
                'badge' => 'Chef Special',
                'is_popular' => false,
                'highlight_label' => 'Complete dinner thali with sweet & curd.',
                'features' => ['✓ 1 Sabji – 180 g', '✓ 4 Tawa Roti', '✓ Fresh Salad', '✓ Pickle', '✓ Dal & Rice', '✓ Daily In-house Sweet', '✓ Thick Curd / Raita'],
            ],
        ],
    ];
@endphp

<section
    id="pricing"
    class="relative min-h-[85vh] lg:min-h-[90vh] flex items-center py-20 lg:py-28 bg-[#FFFDF7] bg-cover bg-center bg-no-repeat text-[#402000] border-b border-[#F0E5CF]"
    style="background-image: url('{{ asset('assets/images/meal-plan-subscription.png') }}')"
>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 w-full">

        <!-- Section Heading -->
        <div class="text-center max-w-5xl mx-auto mb-12">
            <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3 shadow-xs">
                {{ $badge }}
            </span>
            <h2 class="font-poppins font-bold text-3xl sm:text-4xl md:text-5xl text-[#402000] tracking-tight uppercase mb-2">
                {{ $heading }}
            </h2>
            <p class="font-poppins font-normal text-sm sm:text-base text-[#806F5C] leading-relaxed max-w-4xl mx-auto">
                {{ $description }}
            </p>
        </div>

        <!-- Interactive Meal-Slot Selector -->
        <div class="flex justify-center mb-14">
            <div class="inline-flex items-center gap-2 bg-[#FFF9EB] p-1.5 rounded-full border border-[#F0E5CF] shadow-xs">
                @foreach (['Breakfast', 'Lunch', 'Dinner'] as $slot)
                    <button
                        type="button"
                        data-meal-tab="{{ $slot }}"
                        aria-pressed="{{ $slot === 'Breakfast' ? 'true' : 'false' }}"
                        class="font-poppins font-semibold text-xs sm:text-sm px-5 sm:px-7 py-2.5 rounded-full transition-all cursor-pointer {{ $slot === 'Breakfast' ? 'bg-[#E87524] text-white shadow-md scale-100' : 'text-[#806F5C] hover:text-[#402000] hover:bg-white/60' }}"
                    >
                        {{ $slot }} Subscription
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Subscription Plan Cards Grids -->
        @foreach ($slotGroups as $slotName => $slotPlans)
            <div
                data-meal-grid="{{ $slotName }}"
                class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 items-stretch {{ $slotName !== 'Breakfast' ? 'hidden' : '' }}"
            >
                @foreach ($slotPlans as $plan)
                    @php $isFeatured = !empty($plan['is_popular']); @endphp
                    <div
                        class="rounded-[28px] p-7 sm:p-9 flex flex-col justify-between transition-all duration-300 relative {{ $isFeatured ? 'bg-[#321900] text-white shadow-2xl border-2 border-[#F4B000]' : 'bg-white text-[#402000] border border-[#F0E5CF] shadow-sm hover:shadow-xl hover:border-[#F4B000]/60' }}"
                    >
                        @if (!empty($plan['badge']))
                            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                                <span class="font-poppins font-bold text-[11px] uppercase tracking-wider px-4 py-1.5 rounded-full shadow-sm {{ $isFeatured ? 'bg-[#F4B000] text-[#402000]' : 'bg-[#FFF9EB] text-[#E87524] border border-[#F4B000]/40' }}">
                                    {{ $plan['badge'] }}
                                </span>
                            </div>
                        @endif

                        <div>
                            <h3 class="font-poppins font-extrabold text-xl sm:text-2xl mb-1 {{ $isFeatured ? 'text-white' : 'text-[#402000]' }}">
                                {{ $plan['name'] }}
                            </h3>
                            <p class="font-poppins font-normal text-xs mb-6 {{ $isFeatured ? 'text-[#F0E5CF]' : 'text-[#806F5C]' }}">
                                {{ $plan['tagline'] }}
                            </p>

                            <div class="mb-6 pb-6 border-b border-current/15">
                                <div class="flex items-baseline gap-2">
                                    <span class="font-poppins font-black text-4xl sm:text-5xl text-[#E87524]">
                                        ₹{{ $plan['price_per_meal'] }}
                                    </span>
                                    <span class="text-xs font-semibold {{ $isFeatured ? 'text-[#F0E5CF]' : 'text-[#806F5C]' }}">
                                        / meal
                                    </span>
                                    @if (!empty($plan['original_price_per_meal']))
                                        <span class="text-xs line-through text-gray-400 ml-1">
                                            ₹{{ $plan['original_price_per_meal'] }}
                                        </span>
                                    @endif
                                </div>
                                @if (!empty($plan['highlight_label']))
                                    <p class="text-[11px] font-medium mt-1 {{ $isFeatured ? 'text-[#F4B000]' : 'text-[#38864B]' }}">
                                        {{ $plan['highlight_label'] }}
                                    </p>
                                @endif
                            </div>

                            <div class="space-y-3 mb-8">
                                <p class="font-poppins font-bold text-xs uppercase tracking-wider {{ $isFeatured ? 'text-[#F4B000]' : 'text-[#402000]' }}">
                                    What's Included:
                                </p>
                                <ul class="space-y-2.5">
                                    @foreach ($plan['features'] as $feature)
                                        @php
                                            $isExcluded = str_starts_with($feature, '✕');
                                            $cleanText = preg_replace('/^[✓✕]\s*/u', '', $feature);
                                        @endphp
                                        <li class="flex items-start gap-2.5 text-xs sm:text-sm">
                                            @if ($isExcluded)
                                                <svg class="w-4 h-4 flex-shrink-0 mt-0.5 {{ $isFeatured ? 'text-white/35' : 'text-gray-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m15 9-6 6m0-6 6 6"/></svg>
                                            @else
                                                <svg class="w-4 h-4 flex-shrink-0 mt-0.5 {{ $isFeatured ? 'text-[#F4B000]' : 'text-[#38864B]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                                            @endif
                                            <span class="{{ $isExcluded ? ($isFeatured ? 'text-white/40' : 'text-gray-400') : ($isFeatured ? 'text-white/95 font-medium' : 'text-[#402000] font-medium') }}">
                                                {{ $cleanText }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <button
                            type="button"
                            data-open-plan
                            data-plan-combo="{{ $plan['name'] }}"
                            data-plan-slot="{{ $slotName }}"
                            class="w-full py-4 rounded-full font-poppins font-bold text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-md transition-all cursor-pointer {{ $isFeatured ? 'bg-[#E87524] hover:bg-[#cf6217] text-white' : 'bg-[#FFF9EB] hover:bg-[#E87524] text-[#402000] hover:text-white border border-[#F0E5CF] hover:border-[#E87524]' }}"
                        >
                            <span>Select {{ $plan['name'] }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        @endforeach

    </div>
</section>
