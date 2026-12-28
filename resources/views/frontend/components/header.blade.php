@php
    $isSolid = $solidHeader ?? false;
    $homePrefix = ($isHome ?? false) ? '' : url('/');
    $navLinks = [
        ['label' => 'Home', 'href' => ($isHome ?? false) ? '#' : route('home')],
        ['label' => 'About', 'href' => $homePrefix . '#about'],
        ['label' => 'Meal Plans', 'href' => $homePrefix . '#pricing'],
        ['label' => 'Delivery Areas', 'href' => $homePrefix . '#delivery-areas'],
        ['label' => 'Reviews', 'href' => $homePrefix . '#reviews'],
        ['label' => 'FAQ', 'href' => $homePrefix . '#faq'],
    ];
    $logoSrc = asset(\App\Services\CmsService::resolveAsset($company->logo_url ?? '/logo.png', '/assets/images/logo.png'));
@endphp

<header
    id="site-header"
    data-solid="{{ $isSolid ? 'true' : 'false' }}"
    class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 {{ $isSolid ? 'bg-[#FFF9EB]/95 backdrop-blur-md border-b border-[#F0E5CF] shadow-sm' : 'bg-transparent border-b border-transparent' }}"
>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <!-- Left: Logo -->
        <div class="flex items-center">
            <a href="{{ route('home') }}" class="flex items-center group">
                <img
                    src="{{ $logoSrc }}"
                    alt="Aroma Bites Logo"
                    width="90"
                    height="52"
                    fetchpriority="high"
                    class="h-11 sm:h-13 w-auto object-contain transition-transform group-hover:scale-105"
                >
            </a>
        </div>

        <!-- Center Navigation Links (Desktop) -->
        <nav class="hidden lg:flex items-center gap-7" aria-label="Main Navigation">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="font-poppins font-medium text-sm text-[#402000] hover:text-[#E87524] transition-colors relative py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-[#E87524] hover:after:w-full after:transition-all after:duration-300"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <!-- Right: Primary CTA & Mobile Toggle -->
        <div class="flex items-center gap-3">
            @if ($isHome ?? false)
                <button
                    type="button"
                    data-open-plan
                    class="hidden sm:inline-flex items-center gap-2 bg-[#E87524] hover:bg-[#d66518] text-white font-poppins font-semibold text-xs sm:text-sm px-6 py-3 rounded-full shadow-md shadow-[#E87524]/20 hover:scale-105 active:scale-95 transition-all cursor-pointer"
                >
                    <span>Select your Meal Plan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                </button>
            @else
                <a
                    href="{{ route('home') }}#pricing"
                    class="hidden sm:inline-flex items-center gap-2 bg-[#E87524] hover:bg-[#d66518] text-white font-poppins font-semibold text-xs sm:text-sm px-6 py-3 rounded-full shadow-md shadow-[#E87524]/20 hover:scale-105 active:scale-95 transition-all"
                >
                    <span>Select your Meal Plan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                </a>
            @endif

            <!-- Mobile Menu Button -->
            <button
                type="button"
                id="mobile-menu-toggle"
                class="lg:hidden p-2 text-[#402000] hover:bg-[#FBE4AC]/40 rounded-xl transition-colors cursor-pointer"
                aria-label="Toggle Menu"
                aria-expanded="false"
            >
                <svg id="mobile-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg id="mobile-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div id="mobile-drawer" class="hidden lg:hidden bg-[#FFF9EB] border-b border-[#F0E5CF] px-5 py-6 space-y-4 shadow-xl">
        <nav class="flex flex-col space-y-3">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="font-poppins font-medium text-base text-[#402000] hover:text-[#E87524] py-1 transition-colors"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="pt-3 border-t border-[#F0E5CF]">
            @if ($isHome ?? false)
                <button
                    type="button"
                    data-open-plan
                    class="w-full inline-flex items-center justify-center gap-2 bg-[#E87524] text-white font-poppins font-semibold text-sm py-3.5 px-6 rounded-full shadow-md"
                >
                    <span>Select your Meal Plan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                </button>
            @else
                <a
                    href="{{ route('home') }}#pricing"
                    class="w-full inline-flex items-center justify-center gap-2 bg-[#E87524] text-white font-poppins font-semibold text-sm py-3.5 px-6 rounded-full shadow-md"
                >
                    <span>Select your Meal Plan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                </a>
            @endif
        </div>
    </div>
</header>
