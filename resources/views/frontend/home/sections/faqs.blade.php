@php
    $sid = $sectionsByKey['faqs']->id ?? 10;
    $badge = \App\Services\CmsService::field($content, $sid, 'badge', 'GOT QUESTIONS?');
    $heading = \App\Services\CmsService::field($content, $sid, 'heading', 'Frequently Asked Questions');
    $description = \App\Services\CmsService::field($content, $sid, 'description', 'Everything you need to know about our daily meal delivery, ingredients, subscription management and packaging.');

    $defaultFaqs = [
        (object) [
            'question' => 'What is Aroma Bites?',
            'answer' => 'Aroma Bites is a daily tiffin delivery and personalised meal subscription service offering freshly prepared, chef-crafted meals. We provide convenient breakfast, lunch and dinner options designed around your taste preferences, lifestyle and nutritional goals.',
        ],
        (object) [
            'question' => 'Why should I choose Aroma Bites over regular tiffin services?',
            'answer' => 'Unlike conventional tiffin services, Aroma Bites focuses on fresh daily cooking, quality ingredients, flexible subscriptions and personalized meal options. We use Soyabean Refined Oil, Desi Ghee, freshly prepared food and carefully planned meal combinations to make everyday eating more convenient and enjoyable.',
        ],
        (object) [
            'question' => 'How does the Aroma Bites meal subscription work?',
            'answer' => 'Getting started is simple. Choose your preferred meal slot, select a suitable subscription plan, customise your food preferences and complete your subscription. Your meals will then be prepared and delivered according to your selected schedule and delivery availability.',
        ],
        (object) [
            'question' => 'Does Aroma Bites provide home delivery?',
            'answer' => 'Yes! Aroma Bites provides freshly prepared tiffin and meal delivery to customers in its serviceable locations across East Delhi and selected nearby areas of Ghaziabad. Delivery availability depends on your exact location.',
        ],
        (object) [
            'question' => 'How can I place an order or start a meal subscription?',
            'answer' => 'Visit the Aroma Bites website, select Create My Personal Plan, choose your preferred meal slot and subscription package, enter your delivery details and complete the booking process. You can also contact our team for assistance with choosing the right meal plan.',
        ],
    ];

    $faqsList = (isset($faqs) && $faqs->count() > 0) ? $faqs->values() : collect($defaultFaqs);
@endphp

<section
    id="faq"
    class="relative min-h-[85vh] lg:min-h-[90vh] flex items-center py-20 lg:py-28 bg-[#FFF9EB] bg-cover bg-center bg-no-repeat text-[#402000] border-b border-[#F0E5CF]"
    style="background-image: url('{{ asset('assets/images/faq.jpeg') }}')"
>
    <div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-14">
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

        <!-- FAQs Accordion List -->
        <div class="space-y-3.5 mb-10">
            @foreach ($faqsList as $idx => $faq)
                @php
                    $isOpen = ($idx === 0);
                    $isExtra = ($idx >= 5);
                @endphp
                <div
                    data-faq-item
                    @if ($isExtra) data-faq-extra @endif
                    class="rounded-2xl border-2 overflow-hidden transition-all bg-white {{ $isOpen ? 'border-[#E87524]/60 shadow-md' : 'border-[#F0E5CF] shadow-2xs hover:border-[#F4B000]/60' }} {{ $isExtra ? 'hidden' : '' }}"
                >
                    <button
                        type="button"
                        data-faq-btn
                        aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                        class="w-full text-left p-5 sm:p-6 flex items-center justify-between gap-4 cursor-pointer"
                    >
                        <span class="font-poppins font-bold text-sm sm:text-base text-[#402000] leading-snug">
                            Q{{ $idx + 1 }}. {{ $faq->question }}
                        </span>
                        <div
                            data-faq-icon-wrap
                            class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 transition-colors {{ $isOpen ? 'bg-[#E87524] text-white' : 'bg-[#FFF9EB] text-[#402000]' }}"
                        >
                            <svg data-faq-minus class="w-4 h-4 {{ $isOpen ? '' : 'hidden' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <svg data-faq-plus class="w-4 h-4 {{ $isOpen ? 'hidden' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </div>
                    </button>

                    <div
                        data-faq-answer
                        class="px-5 sm:px-6 pb-6 pt-1 text-xs sm:text-sm font-poppins font-normal text-[#806F5C] leading-relaxed border-t border-[#F0E5CF]/40 {{ $isOpen ? '' : 'hidden' }}"
                    >
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View More / View Less Expand Button -->
        @if ($faqsList->count() > 5)
            <div class="text-center pt-2">
                <button
                    type="button"
                    id="faq-toggle-all"
                    class="inline-flex items-center gap-2 bg-white hover:bg-[#FFFDF7] text-[#402000] hover:text-[#E87524] border border-[#F0E5CF] hover:border-[#F4B000] font-poppins font-bold text-xs sm:text-sm px-7 py-3.5 rounded-full shadow-sm hover:shadow-md transition-all cursor-pointer"
                >
                    <span data-faq-toggle-label>View More Questions</span>
                    <svg data-faq-chevron-down class="w-4 h-4 text-[#E87524]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    <svg data-faq-chevron-up class="w-4 h-4 text-[#E87524] hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m18 15-6-6-6 6"/></svg>
                </button>
            </div>
        @endif

    </div>
</section>
