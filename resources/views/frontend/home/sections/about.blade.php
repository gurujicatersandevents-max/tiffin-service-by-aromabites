@php
    $sid = $sectionsByKey['about']->id ?? 3;
    $eyebrow = \App\Services\CmsService::field($content, $sid, 'eyebrow', 'ABOUT AROMA BITES');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'Good Food,');
    $subheading = \App\Services\CmsService::field($content, $sid, 'subheading', 'thoughtfully crafted.');
    $descriptionP1 = \App\Services\CmsService::field($content, $sid, 'description_p1', 'At Aroma Bites, we believe healthy eating should be delicious, convenient and made around you. We bring together freshly prepared meals, quality ingredients and personalised meal plans to make everyday eating easier and more enjoyable.');
    $descriptionP2 = \App\Services\CmsService::field($content, $sid, 'description_p2', 'From comforting Indian favourites to flavourful Continental dishes, every meal is thoughtfully prepared with a focus on freshness, taste and your everyday food preferences. Our goal is to bring the warmth of ghar-jaisa swaad with the convenience of a daily meal subscription.');

    $qualityFeatures = [
        ['title' => 'Farm-Fresh Quality Ingredients', 'icon' => '🌱'],
        ['title' => 'Chef-Crafted, Nutrition-Conscious Meals', 'icon' => '👨‍🍳'],
        ['title' => 'Fresh & Secure Food Packaging', 'icon' => '📦'],
        ['title' => 'Flexible Meal Subscriptions', 'icon' => '📅'],
    ];

    $promiseStats = [
        ['label' => 'Daily Kitchen Hygiene', 'detail' => '100%'],
        ['label' => 'Fresh Vegetable Batches', 'detail' => 'Every Morning'],
        ['label' => 'Customer Satisfaction', 'detail' => '4.9/5 Rating'],
    ];
@endphp

<section id="about" class="py-20 lg:py-28 bg-[#FFF9EB] text-[#402000] border-b border-[#F0E5CF]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-stretch">

            <!-- Left Column (7 cols): Story, Typography & 4 Feature Tiles -->
            <div class="lg:col-span-7 flex flex-col justify-start gap-6">
                <div class="text-center flex flex-col items-center">
                    <div class="inline-flex items-center gap-2 bg-[#FBE4AC] text-[#402000] border border-[#F4B000]/50 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6 shadow-xs">
                        <svg class="w-3.5 h-3.5 text-[#E87524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.912 5.813a2 2 0 001.275 1.275L21 12l-5.813 1.912a2 2 0 00-1.275 1.275L12 21l-1.912-5.813a2 2 0 00-1.275-1.275L3 12l5.813-1.912a2 2 0 001.275-1.275L12 3z"/></svg>
                        <span>{{ $eyebrow }}</span>
                    </div>

                    <h2 class="font-poppins font-black text-3xl sm:text-4xl md:text-5xl lg:text-5xl tracking-tight text-[#402000] uppercase leading-[1.1] mb-2">
                        {{ $heading }} <br>
                        <span class="text-[#38864B] font-bold lowercase italic">{{ $subheading }}</span>
                    </h2>

                    <p class="font-poppins font-bold text-base sm:text-lg text-[#E87524] mb-6">
                        Freshness in Every Bite. Care in Every Meal.
                    </p>

                    <div class="space-y-4 font-poppins font-normal text-sm sm:text-base text-[#000000] leading-relaxed mb-2">
                        <p>{{ $descriptionP1 }}</p>
                        <p>{{ $descriptionP2 }}</p>
                        <p class="font-['Caveat',cursive] text-2xl text-[#E87524] font-bold pt-1">
                            — Crafted daily with care, Team Aroma Bites
                        </p>
                    </div>
                </div>

                <!-- 4 Feature Tiles (2x2 Grid) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach ($qualityFeatures as $feat)
                        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-md hover:-translate-y-0.5 hover:border-[#E87524]/50 transition-all flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-[#FFF9EB] flex items-center justify-center text-xl flex-shrink-0">
                                {{ $feat['icon'] }}
                            </div>
                            <div>
                                <h4 class="font-poppins font-bold text-xs sm:text-sm text-[#402000] leading-snug">
                                    {{ $feat['title'] }}
                                </h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Column (5 cols): Dark Brown Promise Card -->
            <div class="lg:col-span-5 flex">
                <div class="w-full bg-[#321900] text-white rounded-[32px] sm:rounded-[36px] p-8 sm:p-10 flex flex-col justify-between shadow-2xl border-4 border-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-[#E87524]/20 to-transparent rounded-full blur-2xl pointer-events-none"></div>

                    <div class="relative z-10 space-y-6">
                        <span class="inline-block bg-[#F4B000] text-[#402000] font-poppins font-extrabold text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow-xs">
                            OUR PROMISE
                        </span>

                        <h3 class="font-poppins font-extrabold text-2xl sm:text-3xl text-white leading-tight">
                            Pure Ingredients. <br>
                            Zero Shortcuts. <br>
                            Real Nutrition.
                        </h3>

                        <p class="font-poppins font-normal text-xs sm:text-sm text-white/80 leading-relaxed">
                            We care about what goes into your meals. From carefully selected ingredients and freshly prepared vegetables to thoughtfully planned recipes, we pay attention to the details that make everyday food better.
                        </p>

                        <div class="space-y-3 pt-2">
                            @foreach ($promiseStats as $stat)
                                <div class="bg-white/5 border border-white/10 rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 backdrop-blur-xs">
                                    <span class="font-poppins font-medium text-xs sm:text-sm text-white/90">{{ $stat['label'] }}</span>
                                    <span class="font-poppins font-bold text-xs sm:text-sm text-[#F4B000] whitespace-nowrap">{{ $stat['detail'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-8 relative z-10">
                        <button
                            type="button"
                            data-open-plan
                            class="w-full inline-flex items-center justify-center gap-2 bg-[#F4B000] hover:bg-[#ffbd14] text-[#402000] font-poppins font-bold text-xs sm:text-sm uppercase tracking-wider py-4 px-6 rounded-full shadow-lg transition-all cursor-pointer"
                        >
                            <span>Book your Tasting meal</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
