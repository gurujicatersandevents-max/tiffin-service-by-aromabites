@php
    $sid = $sectionsByKey['trust_stats']->id ?? ($sectionsByKey['trust_statistics']->id ?? 5);
    $eyebrow = \App\Services\CmsService::field($content, $sid, 'eyebrow', 'TRUSTED BY OUR CUSTOMERS');
    $mainStatNumber = \App\Services\CmsService::field($content, $sid, 'main_stat_number', '2,576');
    $mainStatLabel = \App\Services\CmsService::field($content, $sid, 'main_stat_label', 'MEALS SERVED');
    $supportingText = \App\Services\CmsService::field($content, $sid, 'supporting_text', 'Freshness You Can Count On.');
    $ctaBtn = \App\Services\CmsService::field($content, $sid, 'cta_btn', 'Subscribe to Our Homely meals.');
@endphp

<section
    class="relative min-h-[85vh] lg:min-h-[90vh] flex items-center py-20 lg:py-24 bg-[#FFF9EB] bg-cover bg-center bg-no-repeat text-[#402000] border-b border-[#F0E5CF] text-center"
    style="background-image: url('{{ asset('assets/images/meals-served.png') }}')"
>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 w-full">

        <!-- Eyebrow -->
        <div class="flex justify-center mb-4">
            <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full shadow-xs">
                {{ $eyebrow }}
            </span>
        </div>

        <!-- Main Prominent Statistic -->
        <div class="my-3">
            <h2 class="font-poppins font-extrabold text-6xl sm:text-7xl md:text-8xl tracking-tight text-[#402000] leading-none">
                {{ rtrim($mainStatNumber, '+') }}<span class="text-[#E87524]">+</span>
            </h2>
            <p class="font-poppins font-bold text-xl sm:text-2xl md:text-3xl uppercase tracking-wider text-[#402000] mt-3">
                {{ $mainStatLabel }}
            </p>
            <p class="font-poppins font-semibold text-base sm:text-lg text-[#E87524] mt-1">
                {{ $supportingText }}
            </p>
        </div>

        <!-- 4 Supporting Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 mt-12 pt-10 border-t border-[#F0E5CF]">
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-[#F0E5CF] shadow-xs flex flex-col items-center justify-center group hover:border-[#E87524]/50 hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                <div class="w-10 h-10 rounded-xl bg-[#FFF9EB] text-[#E87524] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                </div>
                <div class="font-poppins font-extrabold text-2xl sm:text-3xl text-[#402000]">99.4%</div>
                <p class="font-poppins font-medium text-xs sm:text-sm text-[#806F5C] mt-1.5 leading-snug">On-Time Lunch Dispatch</p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-[#F0E5CF] shadow-xs flex flex-col items-center justify-center group hover:border-[#E87524]/50 hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                <div class="w-10 h-10 rounded-xl bg-[#FFF9EB] text-[#E87524] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path stroke-linecap="round" stroke-linejoin="round" d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
                <div class="font-poppins font-extrabold text-2xl sm:text-3xl text-[#402000]">100%</div>
                <p class="font-poppins font-medium text-xs sm:text-sm text-[#806F5C] mt-1.5 leading-snug">Fresh Daily Preparation</p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-[#F0E5CF] shadow-xs flex flex-col items-center justify-center group hover:border-[#E87524]/50 hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                <div class="w-10 h-10 rounded-xl bg-[#FFF9EB] text-[#E87524] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <div class="font-poppins font-extrabold text-2xl sm:text-3xl text-[#402000]">4.9/5</div>
                <p class="font-poppins font-medium text-xs sm:text-sm text-[#806F5C] mt-1.5 leading-snug">Average Customer Rating</p>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-[#F0E5CF] shadow-xs flex flex-col items-center justify-center group hover:border-[#E87524]/50 hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                <div class="w-10 h-10 rounded-xl bg-[#FFF9EB] text-[#E87524] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                </div>
                <div class="font-poppins font-extrabold text-2xl sm:text-3xl text-[#402000]">ZERO</div>
                <p class="font-poppins font-medium text-xs sm:text-sm text-[#806F5C] mt-1.5 leading-snug">Added Preservatives</p>
            </div>
        </div>

        <p class="font-poppins font-normal text-xs sm:text-sm text-[#806F5C] mt-10">
            Proudly serving fresh, delicious everyday meals since August 2023.
        </p>

        <div class="mt-6 flex justify-center">
            <button
                type="button"
                data-open-plan
                class="inline-flex items-center gap-2.5 bg-[#E87524] hover:bg-[#d66518] text-white font-poppins font-semibold text-sm sm:text-base px-8 py-4 rounded-full shadow-lg shadow-[#E87524]/20 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer"
            >
                <span>{{ $ctaBtn }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
            </button>
        </div>

    </div>
</section>
