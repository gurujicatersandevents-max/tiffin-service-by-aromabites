@php
    $sid = $sectionsByKey['delivery_areas']->id ?? ($sectionsByKey['locations']->id ?? 2);
    $badge = \App\Services\CmsService::field($content, $sid, 'badge', 'TIFFIN & MEAL DELIVERY AREAS');
    $headingNormal = \App\Services\CmsService::field($content, $sid, 'heading_normal', 'ACROSS');
    $headingHighlight = \App\Services\CmsService::field($content, $sid, 'heading_highlight', 'DELHI NCR');
    $description = \App\Services\CmsService::field($content, $sid, 'description', 'Looking for fresh, healthy and personalised tiffin services near you? Explore our delivery locations across East Delhi, Ghaziabad, Noida and Gurugram. Find your area and discover convenient daily meal subscriptions delivered to your doorstep.');
    $noticeText = \App\Services\CmsService::field($content, $sid, 'notice_text', "Don't see your area listed? We are rapidly expanding our delivery fleet across Delhi NCR!");
    $ctaBtnText = \App\Services\CmsService::field($content, $sid, 'cta_btn_text', 'Check My Location Availability');

    $locationIconMap = [
        'dilshad garden' => '/assets/images/location-icons/dilshad-garden.png',
        'dilshad colony' => '/assets/images/location-icons/dilshad-colony.png',
        'new seemapuri' => '/assets/images/location-icons/new-seemapuri.png',
        'shalimar garden' => '/assets/images/location-icons/shalimar-garden-extension-1-and-2.png',
        'vivek vihar' => '/assets/images/location-icons/vivek-vihar-phase-1-and-2.png',
        'jhilmil colony' => '/assets/images/location-icons/jhilmil-colony.png',
        'jhilmil ind. area' => '/assets/images/location-icons/jhilmil-industrial-area.png',
        'jhilmil industrial area' => '/assets/images/location-icons/jhilmil-industrial-area.png',
        'tahirpur' => '/assets/images/location-icons/tahirpur.png',
        'gtb enclave' => '/assets/images/location-icons/gtb-enclave.png',
        'sunder nagri' => '/assets/images/location-icons/sunder-nagri.png',
        'harsh vihar' => '/assets/images/location-icons/harsh-vihar.png',
        'surajmal vihar' => '/assets/images/location-icons/surajmal-vihar.png',
        'mansarovar park' => '/assets/images/location-icons/mansarovar-park.png',
        'shahdara' => '/assets/images/location-icons/shahdara.png',
        'krishna nagar' => '/assets/images/location-icons/krishna-nagar.png',
    ];

    $defaultHubs = collect([
        (object) ['name' => 'Dilshad Garden', 'detail' => 'East Delhi Hub', 'icon' => '/assets/images/location-icons/dilshad-garden.png'],
        (object) ['name' => 'Dilshad Colony', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/dilshad-colony.png'],
        (object) ['name' => 'New Seemapuri', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/new-seemapuri.png'],
        (object) ['name' => 'Shalimar Garden', 'detail' => 'Ext 1 & 2, Ghaziabad', 'icon' => '/assets/images/location-icons/shalimar-garden-extension-1-and-2.png'],
        (object) ['name' => 'Vivek Vihar', 'detail' => 'Phase 1 & 2', 'icon' => '/assets/images/location-icons/vivek-vihar-phase-1-and-2.png'],
        (object) ['name' => 'Jhilmil Colony', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/jhilmil-colony.png'],
        (object) ['name' => 'Jhilmil Ind. Area', 'detail' => 'Industrial Cluster', 'icon' => '/assets/images/location-icons/jhilmil-industrial-area.png'],
        (object) ['name' => 'Tahirpur', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/tahirpur.png'],
        (object) ['name' => 'GTB Enclave', 'detail' => 'Hospital Zone', 'icon' => '/assets/images/location-icons/gtb-enclave.png'],
        (object) ['name' => 'Sunder Nagri', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/sunder-nagri.png'],
        (object) ['name' => 'Harsh Vihar', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/harsh-vihar.png'],
        (object) ['name' => 'Surajmal Vihar', 'detail' => 'Prime East', 'icon' => '/assets/images/location-icons/surajmal-vihar.png'],
        (object) ['name' => 'Mansarovar Park', 'detail' => 'East Delhi', 'icon' => '/assets/images/location-icons/mansarovar-park.png'],
        (object) ['name' => 'Shahdara', 'detail' => 'Central East Hub', 'icon' => '/assets/images/location-icons/shahdara.png'],
        (object) ['name' => 'Krishna Nagar', 'detail' => 'Retail & Residential', 'icon' => '/assets/images/location-icons/krishna-nagar.png'],
    ]);

    $hubs = (isset($deliveryAreas) && $deliveryAreas->count() > 0) ? $deliveryAreas : $defaultHubs;
@endphp

<section
    id="delivery-areas"
    class="relative py-20 lg:py-24 bg-[#FFFDF7] bg-cover bg-center bg-no-repeat text-[#402000] border-b border-[#F0E5CF]"
    style="background-image: url('{{ asset('assets/images/location-bg.png') }}')"
>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3 shadow-xs">
                {{ $badge }}
            </span>
            <h2 class="font-poppins font-bold text-3xl sm:text-4xl md:text-5xl text-[#402000] tracking-tight uppercase mb-3">
                {{ $headingNormal }} <span class="text-[#E87524]">{{ $headingHighlight }}</span>
            </h2>
            <p class="font-poppins font-normal text-sm sm:text-base text-[#806F5C] leading-relaxed">
                {{ $description }}
            </p>
        </div>

        <!-- 15 Hubs Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3.5 sm:gap-4">
            @foreach ($hubs as $hub)
                @php
                    $lowerName = strtolower(trim((string) $hub->name));
                    $mappedIcon = $locationIconMap[$lowerName] ?? null;
                    $iconPath = $mappedIcon ?: (str_starts_with((string) ($hub->icon ?? ''), '/') ? \App\Services\CmsService::resolveAsset($hub->icon) : null);
                @endphp
                <div
                    data-open-plan
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-lg hover:-translate-y-1 hover:border-[#E87524]/50 transition-all duration-200 flex items-center justify-center sm:justify-start gap-3 group cursor-pointer"
                >
                    <div class="hidden sm:flex w-12 h-12 sm:w-14 sm:h-14 items-center justify-center flex-shrink-0 overflow-hidden">
                        @if ($iconPath)
                            <img
                                src="{{ asset(ltrim($iconPath, '/')) }}"
                                alt="{{ $hub->name }}"
                                width="56"
                                height="56"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-contain scale-[1.48]"
                            >
                        @else
                            <span class="text-lg sm:text-xl">{{ $hub->icon ?? '📍' }}</span>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1 text-center sm:text-left">
                        <h4 class="font-poppins font-bold text-xs sm:text-sm text-[#402000] group-hover:text-[#E87524] transition-colors leading-tight sm:truncate">
                            {{ $hub->name }}
                        </h4>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Bottom CTA Strip -->
        <div class="mt-12 text-center">
            <p class="font-poppins font-medium text-xs sm:text-sm text-[#806F5C] mb-4">
                {{ $noticeText }}
            </p>
            <button
                type="button"
                data-open-plan
                class="inline-flex items-center gap-2 bg-white hover:bg-[#FFF9EB] text-[#402000] hover:text-[#E87524] border border-[#F0E5CF] hover:border-[#F4B000] font-poppins font-semibold text-xs sm:text-sm px-6 py-3 rounded-full shadow-2xs hover:shadow-sm transition-all cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 text-[#E87524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/><circle cx="12" cy="11" r="2.5"/></svg>
                <span>{{ $ctaBtnText }}</span>
            </button>
        </div>

    </div>
</section>
