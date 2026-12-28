@php
    $skipPreloader = session('plan_success') || $errors->any();
@endphp
<div
    id="aroma-preloader"
    data-skip="{{ $skipPreloader ? 'true' : 'false' }}"
    class="fixed inset-0 z-50 flex items-center justify-center bg-[#FFF9EB] overflow-hidden select-none font-poppins transition-opacity duration-300"
>
    <!-- Background Organic Wave Accents on Corners -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-12 -left-12 w-64 h-64 sm:w-96 sm:h-96 rounded-full bg-[#F5E6CC]/40 blur-2xl"></div>
        <div class="absolute -bottom-16 -right-16 w-72 h-72 sm:w-[450px] sm:h-[450px] rounded-full bg-[#F3E2C4]/40 blur-2xl"></div>
        <div class="absolute top-0 right-0 w-48 h-48 sm:w-80 sm:h-80 bg-gradient-to-bl from-[#F6E9D2]/30 to-transparent pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 sm:w-80 sm:h-80 bg-gradient-to-tr from-[#F6E9D2]/30 to-transparent pointer-events-none"></div>
    </div>

    <div class="relative w-full max-w-5xl aspect-[16/9] min-h-[480px] max-h-[92vh] flex flex-col items-center justify-center px-4 sm:px-8">
        <div class="absolute inset-x-12 sm:inset-x-20 top-12 sm:top-14 bottom-14 sm:bottom-16 border-[1.5px] border-dashed border-[#F4B000]/35 rounded-[50%] pointer-events-none z-0"></div>

        <div class="relative z-20 flex flex-col items-center text-center max-w-xl mx-auto">
            <!-- Chef Hat + Badge -->
            <div class="flex flex-col items-center mb-3 sm:mb-4">
                <div class="flex items-center justify-center gap-1.5 mb-1.5">
                    <svg class="w-4 h-4 text-[#E87524]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="8" y1="12" x2="2" y2="10" />
                        <line x1="9" y1="7" x2="4" y2="4" />
                        <line x1="13" y1="5" x2="11" y2="1" />
                    </svg>
                    <div class="w-8 h-8 text-[#E87524] flex items-center justify-center">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7">
                            <path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z" />
                            <line x1="6" y1="17" x2="18" y2="17" />
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-[#E87524]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="16" y1="12" x2="22" y2="10" />
                        <line x1="15" y1="7" x2="20" y2="4" />
                        <line x1="11" y1="5" x2="13" y2="1" />
                    </svg>
                </div>

                <div class="bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] font-poppins font-black text-[11px] sm:text-xs md:text-sm uppercase tracking-[0.22em] px-6 sm:px-8 py-1.5 rounded-full shadow-[0_2px_8px_rgba(244,176,0,0.2)]">
                    FRESH | HEALTHY | DELICIOUS
                </div>
            </div>

            <!-- Logo -->
            <div class="my-1 sm:my-2 flex justify-center">
                <img
                    src="{{ asset(\App\Services\CmsService::resolveAsset($company->logo_url ?? '/logo.png', '/assets/images/logo.png')) }}"
                    alt="Tiffin Services By Aroma Bites"
                    class="h-20 sm:h-28 md:h-36 w-auto object-contain filter drop-shadow-[0_8px_16px_rgba(244,176,0,0.3)] transition-transform"
                >
            </div>

            <!-- Main Tagline -->
            <div class="relative my-2 sm:my-3">
                <h2 class="font-poppins font-extrabold text-2xl sm:text-3xl md:text-4xl tracking-tight leading-tight flex items-center justify-center gap-2">
                    <span class="text-[#402000]">Fresh Meals,</span>
                    <span class="text-[#E87524]">Happy Days.</span>
                    <span class="text-[#E87524] text-xs sm:text-sm font-black -mt-4 select-none">///</span>
                </h2>
                <div class="w-36 sm:w-56 h-[3px] bg-gradient-to-r from-transparent via-[#E87524] to-transparent rounded-full mx-auto mt-1 opacity-90"></div>
            </div>

            <!-- 3 Benefits Row -->
            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-4 md:gap-6 font-poppins font-semibold text-xs sm:text-sm text-[#402000] mt-2 sm:mt-3">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#E87524] fill-current" viewBox="0 0 24 24">
                        <path d="M12 4a1 1 0 0 1 1 1v.07A9.004 9.004 0 0 1 21 14v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-1a9.004 9.004 0 0 1 8-8.93V5a1 1 0 0 1 1-1zm-8 14h16a1 1 0 0 1 0 2H4a1 1 0 0 1 0-2z" />
                    </svg>
                    <span>Freshly Prepared</span>
                </div>
                <span class="text-[#F0E5CF] font-light select-none">|</span>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#E87524] fill-current" viewBox="0 0 24 24">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z" />
                    </svg>
                    <span>Wholesome Food</span>
                </div>
                <span class="text-[#F0E5CF] font-light select-none">|</span>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#E87524] fill-current" viewBox="0 0 24 24">
                        <path d="M19 13a4 4 0 1 1-4 4 4 4 0 0 1 4-4m-12 0a4 4 0 1 1-4 4 4 4 0 0 1 4-4m12 2a2 2 0 1 0 2 2 2 2 0 0 0-2-2m-12 0a2 2 0 1 0 2 2 2 2 0 0 0-2-2m7-5v3h3.5l1.6-3zm-2-2h-3v2h2.2l1.6 3H12v2h2a2 2 0 0 1 2 2h3a2 2 0 0 1 2-2v-1a2 2 0 0 0-2-2h-.6l-2-4A2 2 0 0 0 16.5 8H12m-6 2H3V8h3z" />
                    </svg>
                    <span>Delivered Daily</span>
                </div>
            </div>

            <!-- Progress Indicator -->
            <div class="w-full max-w-sm sm:max-w-md mt-4 sm:mt-5">
                <div class="w-full flex justify-end mb-1 pr-1">
                    <div id="preloader-pct" class="bg-[#FBE4AC] border border-[#F4B000]/40 text-[#402000] font-poppins font-black text-[10px] sm:text-xs px-2.5 py-0.5 rounded-md shadow-xs">
                        10%
                    </div>
                </div>
                <div class="w-full h-3.5 sm:h-4 bg-[#F0E5CF] rounded-full p-0.5 shadow-inner overflow-hidden border border-white">
                    <div id="preloader-bar" class="h-full rounded-full candy-stripe-progress shadow-sm transition-all duration-200 bg-[#E87524]" style="width: 10%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
