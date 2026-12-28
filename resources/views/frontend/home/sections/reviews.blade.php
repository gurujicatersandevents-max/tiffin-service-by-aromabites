@php
    $sid = $sectionsByKey['reviews']->id ?? ($sectionsByKey['testimonials']->id ?? 9);
    $badge = \App\Services\CmsService::field($content, $sid, 'badge', 'LOVED BY CUSTOMERS');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'Real Stories, Real Flavours');
    $description = \App\Services\CmsService::field($content, $sid, 'description', 'Read what working professionals, students and families across Delhi NCR say about our daily tiffins.');

    $defaultVideoCards = [
        [
            'title' => 'Daily Healthy Living',
            'customer' => 'Sneha Kapur, Dilshad Garden',
            'tag' => 'Working Professional',
            'image' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80',
            'videoUrl' => asset('assets/videos/hero-bg.mov'),
        ],
        [
            'title' => 'Clean Corporate Lunches',
            'customer' => 'Vikram Malhotra, Preet Vihar',
            'tag' => 'Office Subscription',
            'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
            'videoUrl' => asset('assets/videos/hero-bg.mov'),
        ],
        [
            'title' => 'Homestyle Family Dining',
            'customer' => 'Dr. Ananya & Rajiv Sharma',
            'tag' => 'Family Meal Plan',
            'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
            'videoUrl' => asset('assets/videos/hero-bg.mov'),
        ],
        [
            'title' => 'Student Hostel Favourite',
            'customer' => 'Aarav Mehta, Vivek Vihar',
            'tag' => 'Student Plan',
            'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80',
            'videoUrl' => asset('assets/videos/hero-bg.mov'),
        ],
        [
            'title' => 'Zero-Oil Homestyle Taste',
            'customer' => 'Meera Nair, Shahdara',
            'tag' => 'Senior Citizen Plan',
            'image' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80',
            'videoUrl' => asset('assets/videos/hero-bg.mov'),
        ],
        [
            'title' => 'High-Protein Fitness Meals',
            'customer' => 'Karan Gill, Krishna Nagar',
            'tag' => 'Fitness & Gym',
            'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&q=80',
            'videoUrl' => asset('assets/videos/hero-bg.mov'),
        ],
    ];

    $cmsVideoCards = isset($testimonials)
        ? $testimonials->filter(fn ($t) => !empty($t->is_video) && !empty($t->video_url))->map(function ($t) {
            return [
                'title' => $t->video_title ?: ($t->customer_name . ' Story'),
                'customer' => trim(implode(', ', array_filter([$t->customer_name, $t->locality]))),
                'tag' => $t->category ?: 'Customer Story',
                'image' => \App\Services\CmsService::resolveAsset($t->avatar_url ?? '', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80'),
                'videoUrl' => asset(ltrim(\App\Services\CmsService::resolveAsset($t->video_url, '/assets/videos/hero-bg.mov'), '/')),
            ];
        })->values()->all()
        : [];

    $videoPages = array_chunk(count($cmsVideoCards) > 0 ? $cmsVideoCards : $defaultVideoCards, 3);

    $defaultReviews = [
        (object) [
            'review_text' => 'Aroma Bites has made my daily office routine hassle-free. The food is light, never overly oily, and tastes just like home. Love the prompt delivery every single day!',
            'customer_name' => 'Neha Sharma',
            'customer_role' => 'Software Engineer',
            'locality' => 'Dilshad Garden, East Delhi',
            'rating' => 5,
            'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
        ],
        (object) [
            'review_text' => 'Switched from restaurant ordering to Aroma Bites 3 months ago. Huge difference in energy levels and health. The packaging is spill-proof and meals always arrive piping hot.',
            'customer_name' => 'Rohan Verma',
            'customer_role' => 'Product Manager',
            'locality' => 'Shalimar Garden, Ghaziabad',
            'rating' => 5,
            'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
        ],
        (object) [
            'review_text' => 'Clean, nutritious meals with good variety through the week. The flexibility to pause when traveling makes it the most convenient tiffin service in Delhi NCR.',
            'customer_name' => 'Pooja Malhotra',
            'customer_role' => 'Banking Consultant',
            'locality' => 'Vivek Vihar, East Delhi',
            'rating' => 5,
            'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
        ],
    ];

    $writtenReviews = (isset($testimonials) && $testimonials->count() > 0)
        ? $testimonials->values()
        : collect($defaultReviews);

    $statistics = [
        ['stat' => '200+', 'label' => "Daily Active Tiffin's"],
        ['stat' => '1800+', 'label' => 'Happy Subscribers'],
        ['stat' => '98%', 'label' => 'Customer Satisfaction'],
        ['stat' => '80%', 'label' => 'Repeat Subscription Renewals'],
    ];
@endphp

<section id="reviews" class="py-20 lg:py-28 bg-[#FFF9EB] text-[#402000] border-b border-[#F0E5CF]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3 shadow-xs">
                {{ $badge }}
            </span>
            <h2 class="font-poppins font-extrabold text-3xl sm:text-4xl md:text-5xl text-[#402000] tracking-tight mb-3">
                {{ $heading }}
            </h2>
            <p class="font-poppins font-normal text-sm sm:text-base text-[#806F5C]">
                {{ $description }}
            </p>
        </div>

        <!-- Video Testimonials Strip -->
        <div class="mb-14">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-poppins font-bold text-lg sm:text-xl text-[#402000]">
                    🎥 Video Reviews &amp; Daily Experience
                </h3>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-[#806F5C] hidden sm:inline mr-2">
                        Hover to preview • Watch more
                    </span>
                    <button
                        type="button"
                        id="video-prev-btn"
                        aria-label="Previous video testimonials"
                        class="w-8 h-8 rounded-full border border-[#F0E5CF] bg-white hover:border-[#E87524] text-[#402000] hover:text-[#E87524] flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button
                        type="button"
                        id="video-next-btn"
                        aria-label="Next video testimonials"
                        class="w-8 h-8 rounded-full border border-[#F0E5CF] bg-white hover:border-[#E87524] text-[#402000] hover:text-[#E87524] flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>

            @foreach ($videoPages as $pageIdx => $pageItems)
                <div data-video-page="{{ $pageIdx }}" class="grid grid-cols-1 md:grid-cols-3 gap-6 {{ $pageIdx !== 0 ? 'hidden' : '' }}">
                    @foreach ($pageItems as $v)
                        <div
                            data-video-card
                            data-open-video
                            data-video-src="{{ $v['videoUrl'] }}"
                            class="group relative rounded-3xl overflow-hidden aspect-[16/10] bg-[#402000] cursor-pointer shadow-md hover:shadow-2xl hover:-translate-y-1.5 hover:scale-[1.02] hover:ring-2 hover:ring-[#E87524]/70 transition-all duration-300"
                        >
                            <img
                                src="{{ $v['image'] }}"
                                alt="{{ $v['title'] }}"
                                class="w-full h-full object-cover group-hover:opacity-0 transition-opacity duration-300 opacity-85"
                            >
                            <video
                                src="{{ $v['videoUrl'] }}"
                                muted
                                loop
                                playsinline
                                preload="none"
                                aria-hidden="true"
                                class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                            ></video>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none group-hover:opacity-0 transition-opacity duration-200">
                                <div class="w-12 h-12 rounded-full bg-[#E87524] text-white flex items-center justify-center shadow-lg">
                                    <svg class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 text-white pointer-events-none">
                                <span class="text-[10px] font-bold uppercase tracking-wider bg-[#F4B000] text-[#402000] px-2 py-0.5 rounded-md inline-block mb-1">
                                    {{ $v['tag'] }}
                                </span>
                                <h4 class="font-bold text-sm sm:text-base leading-tight">{{ $v['title'] }}</h4>
                                <p class="text-xs text-white/80">{{ $v['customer'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Written Review Carousel Card -->
        <div
            id="review-carousel-box"
            class="bg-gradient-to-br from-[#FFFDF7] via-[#FBE4AC]/35 to-[#FFFDF7] rounded-[32px] p-8 sm:p-12 border border-[#F4B000]/40 shadow-md mb-16 relative overflow-hidden"
        >
            <span class="absolute top-4 left-8 font-serif text-7xl sm:text-8xl text-[#E87524]/15 select-none pointer-events-none leading-none">
                “
            </span>

            @foreach ($writtenReviews as $rIdx => $rev)
                @php
                    $rating = max(1, min(5, (int) ($rev->rating ?? 5)));
                    $avatar = \App\Services\CmsService::resolveAsset($rev->avatar_url ?? '', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80');
                    if (str_starts_with($avatar, '/')) {
                        $avatar = asset(ltrim($avatar, '/'));
                    }
                @endphp
                <div
                    data-review-slide="{{ $rIdx }}"
                    class="max-w-3xl mx-auto text-center space-y-6 relative z-10 {{ $rIdx !== 0 ? 'hidden' : 'animate-fadeIn' }}"
                >
                    <div class="flex items-center justify-center gap-1.5 text-[#F4B000]">
                        @for ($s = 0; $s < $rating; $s++)
                            <svg class="w-10 h-10 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        @endfor
                    </div>

                    <p class="font-poppins font-normal text-base sm:text-xl text-[#402000] leading-relaxed italic">
                        “{{ $rev->review_text }}”
                    </p>

                    <div class="flex items-center justify-center gap-3 pt-2">
                        <img
                            src="{{ $avatar }}"
                            alt="{{ $rev->customer_name }}"
                            class="w-12 h-12 rounded-full object-cover border-2 border-[#E87524]"
                        >
                        <div class="text-left">
                            <h4 class="font-poppins font-bold text-sm sm:text-base text-[#402000]">
                                {{ $rev->customer_name }}
                            </h4>
                            <p class="text-xs text-[#806F5C]">
                                {{ $rev->customer_role ?? 'Subscriber' }} • {{ $rev->locality ?? 'Delhi NCR' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Navigation Dots & Arrows -->
            <div class="flex items-center justify-center gap-4 pt-6 relative z-10">
                <button
                    type="button"
                    id="review-prev-btn"
                    aria-label="Previous Review"
                    class="w-10 h-10 rounded-full border border-[#F0E5CF] hover:border-[#E87524] text-[#402000] hover:text-[#E87524] flex items-center justify-center transition-colors cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                </button>
                <div class="flex items-center gap-2">
                    @foreach ($writtenReviews as $rIdx => $rev)
                        <button
                            type="button"
                            data-review-dot="{{ $rIdx }}"
                            aria-label="Show Review {{ $rIdx + 1 }}"
                            class="h-2 rounded-full transition-all cursor-pointer {{ $rIdx === 0 ? 'w-6 bg-[#E87524]' : 'w-2 bg-[#F0E5CF]' }}"
                        ></button>
                    @endforeach
                </div>
                <button
                    type="button"
                    id="review-next-btn"
                    aria-label="Next Review"
                    class="w-10 h-10 rounded-full border border-[#F0E5CF] hover:border-[#E87524] text-[#402000] hover:text-[#E87524] flex items-center justify-center transition-colors cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>

        <!-- Trust Stats Bar -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($statistics as $s)
                <div class="bg-[#321900] p-5 rounded-2xl border border-[#F4B000]/30 text-center shadow-sm hover:-translate-y-1 transition-transform">
                    <div class="font-poppins font-black text-2xl sm:text-3xl text-[#F4B000] mb-1">
                        {{ $s['stat'] }}
                    </div>
                    <p class="font-poppins font-medium text-xs text-white/85">
                        {{ $s['label'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>
