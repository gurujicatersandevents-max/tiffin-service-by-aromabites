@php
    $sid = $sectionsByKey['hero']->id ?? 1;
    $eyebrow = \App\Services\CmsService::field($content, $sid, 'eyebrow', 'HEALTHY TIFFIN');
    $heading1 = \App\Services\CmsService::field($content, $sid, 'heading_line1', 'PERSONALISED');
    $heading2 = \App\Services\CmsService::field($content, $sid, 'heading_line2', 'MEAL PLANS');
    $description = \App\Services\CmsService::field($content, $sid, 'description', 'Fresh, nutritious and chef-crafted meals tailored to your taste and everyday health goals.');
    $handwrittenNote = \App\Services\CmsService::field($content, $sid, 'handwritten_note', '“Ghar jaisa swaad, har roz fresh & garam”');
    $primaryCta = \App\Services\CmsService::field($content, $sid, 'cta_primary_text', 'Select your Meal Plan');
    $bgVideoUrl = asset(\App\Services\CmsService::resolveAsset(\App\Services\CmsService::field($content, $sid, 'bg_video_url', '/hero-bg.mov'), '/assets/videos/hero-bg.mov'));
    $trust1 = \App\Services\CmsService::field($content, $sid, 'trust_1', 'FSSAI Certified Kitchen');
    $trust2 = \App\Services\CmsService::field($content, $sid, 'trust_2', 'Zero Artificial Preservatives');
    $trust3 = \App\Services\CmsService::field($content, $sid, 'trust_3', 'Thermal Spill-Proof Packaging');
@endphp

<section class="relative bg-[#FFF9EB] text-[#402000] h-[95vh] lg:h-[100vh] flex items-center pt-20 pb-16 lg:pb-20 overflow-hidden border-b border-[#F0E5CF]">
    <!-- Background Video -->
    <video
        autoplay
        loop
        muted
        playsinline
        preload="metadata"
        aria-hidden="true"
        class="absolute inset-0 w-full h-[95vh] lg:h-[100vh] object-cover z-0 pointer-events-none"
    >
        <source src="{{ $bgVideoUrl }}" type="video/quicktime">
        <source src="{{ $bgVideoUrl }}" type="video/mp4">
    </video>

    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-6 sm:py-10">
        <div class="max-w-3xl flex flex-col items-start text-left">

            <!-- Eyebrow badge -->
            <div class="inline-flex items-center gap-2 bg-[#FBE4AC] text-[#402000] border border-[#F4B000]/50 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-5 shadow-xs">
                <svg class="w-3.5 h-3.5 text-[#E87524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.912 5.813a2 2 0 001.275 1.275L21 12l-5.813 1.912a2 2 0 00-1.275 1.275L12 21l-1.912-5.813a2 2 0 00-1.275-1.275L3 12l5.813-1.912a2 2 0 001.275-1.275L12 3z"/></svg>
                <span>{{ $eyebrow }}</span>
            </div>

            <!-- Main heading -->
            <h1 class="font-poppins font-extrabold text-4xl sm:text-5xl md:text-6xl lg:text-[64px] tracking-tight text-[#402000] uppercase leading-[1.08] mb-5">
                {{ $heading1 }} <br>
                <span class="text-[#E87524]">{{ $heading2 }}</span>
            </h1>

            <!-- Description -->
            <p class="font-poppins font-normal text-base sm:text-lg text-[#000000] max-w-xl leading-relaxed mb-4">
                {{ $description }}
            </p>
            <p class="font-['Caveat',cursive] text-2xl sm:text-[26px] text-[#38864B] font-bold mb-7">
                {{ $handwrittenNote }}
            </p>

            <!-- Primary CTA -->
            <div class="flex flex-wrap items-center gap-4 mb-10 w-full sm:w-auto">
                <button
                    type="button"
                    data-open-plan
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-[#E87524] hover:bg-[#d66518] text-white font-poppins font-semibold text-sm sm:text-base px-8 py-4 rounded-full shadow-lg shadow-[#E87524]/25 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer"
                >
                    <span>{{ $primaryCta }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                </button>
            </div>

            <!-- Trust highlights below CTA -->
            <div class="flex flex-wrap items-center gap-6 sm:gap-8 pt-4 border-t border-[#F0E5CF]/80 text-xs sm:text-sm font-semibold text-[#000000]">
                <div class="flex items-center gap-2">
                    <span class="text-[#38864B] font-bold text-base">✓</span>
                    <span>{{ $trust1 }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[#38864B] font-bold text-base">✓</span>
                    <span>{{ $trust2 }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[#38864B] font-bold text-base">✓</span>
                    <span>{{ $trust3 }}</span>
                </div>
            </div>

        </div>
    </div>
</section>
