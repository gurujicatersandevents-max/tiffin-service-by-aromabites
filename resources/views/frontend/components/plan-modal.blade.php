@php
    $hasPlanSuccess = session('plan_success');
    $hasPlanErrors = $errors->any() && (old('packageSelection') !== null || old('pinCode') !== null || old('streetAddress') !== null);
@endphp

<div
    id="plan-modal"
    data-auto-open="{{ ($hasPlanSuccess || $hasPlanErrors) ? 'true' : 'false' }}"
    class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md hidden items-center justify-center p-4 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="plan-modal-title"
>
    <div class="relative w-full max-w-2xl bg-[#2E1B0A] text-white rounded-3xl overflow-hidden shadow-2xl border-2 border-white/20 my-8 animate-fadeIn">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 bg-[#1F1206] border-b border-white/10">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-0.5 rounded-full bg-[#F5B318]/15 text-[#F5B318] text-[11px] font-black uppercase tracking-wider mb-1">
                    <span>✦</span>
                    <span>Custom Nutrition Plan</span>
                </div>
                <h3 id="plan-modal-title" class="text-2xl font-serif font-black text-white">Create Your Personal Plan</h3>
            </div>
            <button
                type="button"
                data-close-plan
                aria-label="Close Plan Modal"
                class="p-2 hover:bg-white/10 rounded-full text-white/70 hover:text-white transition-colors cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        @if ($hasPlanSuccess)
            <div class="p-8 text-center py-16">
                <div class="w-16 h-16 bg-[#F5B318] text-[#2E1B0A] rounded-full flex items-center justify-center mx-auto mb-4 text-3xl font-black shadow-lg">
                    ✓
                </div>
                <h4 class="text-2xl font-serif font-black text-white mb-2">Enquiry Received!</h4>
                <p class="text-white/80 text-sm max-w-md mx-auto mb-6">
                    {{ $hasPlanSuccess }}
                </p>
                <button
                    type="button"
                    data-close-plan
                    class="inline-flex items-center gap-2 bg-[#F5B318] text-[#2E1B0A] font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-full hover:bg-[#FFC83B] transition-all cursor-pointer"
                >
                    Back to Website
                </button>
            </div>
        @else
            <form action="{{ route('enquiry.plan.submit') }}" method="POST" class="p-6 sm:p-8 space-y-5 max-h-[75vh] overflow-y-auto">
                @csrf

                <!-- Honeypot spam field -->
                <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <input type="hidden" name="tastingSlot" id="plan-tasting-slot" value="{{ old('tastingSlot', 'Breakfast - Slot') }}">
                <input type="hidden" name="country" value="{{ old('country', 'India') }}">

                @if ($hasPlanErrors)
                    <div class="p-3.5 rounded-xl bg-red-500/20 border border-red-400/40 text-red-100 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Name & Contact -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Full Name *</label>
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="e.g. Rahul Sharma"
                            value="{{ old('name') }}"
                            class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Contact No. *</label>
                        <input
                            type="tel"
                            name="contactNo"
                            required
                            placeholder="e.g. +91 98765 43210"
                            value="{{ old('contactNo') }}"
                            class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                        >
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Email ID</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="e.g. rahul@example.com"
                        value="{{ old('email') }}"
                        class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                    >
                </div>

                <!-- Complete Address -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Complete Address (Street Address) *</label>
                    <input
                        type="text"
                        name="streetAddress"
                        required
                        placeholder="Flat/House No., Building, Street Name"
                        value="{{ old('streetAddress') }}"
                        class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318] mb-2.5"
                    >
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <input
                            type="text"
                            name="city"
                            placeholder="City/Town"
                            value="{{ old('city', 'Delhi') }}"
                            class="bg-[#3E2511] border border-white/15 rounded-xl px-3 py-2 text-xs text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                        >
                        <input
                            type="text"
                            name="district"
                            placeholder="District"
                            value="{{ old('district', 'East Delhi') }}"
                            class="bg-[#3E2511] border border-white/15 rounded-xl px-3 py-2 text-xs text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                        >
                        <input
                            type="text"
                            name="state"
                            placeholder="State"
                            value="{{ old('state', 'Delhi') }}"
                            class="bg-[#3E2511] border border-white/15 rounded-xl px-3 py-2 text-xs text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                        >
                        <input
                            type="text"
                            name="pinCode"
                            required
                            placeholder="Pin Code *"
                            value="{{ old('pinCode') }}"
                            class="bg-[#3E2511] border border-white/15 rounded-xl px-3 py-2 text-xs text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318]"
                        >
                    </div>
                </div>

                <!-- Package Selection, Category & Combo -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Package Selection *</label>
                        <select
                            id="plan-package-select"
                            name="packageSelection"
                            data-old-combo="{{ old('combo', 'Breakfast') }}"
                            class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F5B318]"
                        >
                            <option value="Breakfast" {{ old('packageSelection', 'Breakfast') === 'Breakfast' ? 'selected' : '' }}>Breakfast</option>
                            <option value="Lunch" {{ old('packageSelection') === 'Lunch' ? 'selected' : '' }}>Lunch</option>
                            <option value="Dinner" {{ old('packageSelection') === 'Dinner' ? 'selected' : '' }}>Dinner</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Category *</label>
                        <select
                            id="plan-category-select"
                            name="category"
                            class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F5B318]"
                        >
                            <option value="Economy" {{ old('category', 'Economy') === 'Economy' ? 'selected' : '' }}>Economy</option>
                            <option value="Premium" {{ old('category') === 'Premium' ? 'selected' : '' }}>Premium</option>
                            <option value="Luxury" {{ old('category') === 'Luxury' ? 'selected' : '' }}>Luxury</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Combo *</label>
                        <select
                            id="plan-combo-select"
                            name="combo"
                            class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F5B318]"
                        >
                            <option value="Breakfast">Breakfast</option>
                            <option value="Breakfast + Lunch">Breakfast + Lunch</option>
                            <option value="Breakfast + Dinner">Breakfast + Dinner</option>
                            <option value="Breakfast + Lunch + Dinner">Breakfast + Lunch + Dinner</option>
                        </select>
                    </div>
                </div>

                <!-- Special Instructions -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-white/80 mb-1.5">Special Instructions</label>
                    <textarea
                        name="descriptionAllergies"
                        rows="3"
                        placeholder="Mention your preferences, Likes or Dislikes, Any Allergies, Oil Preference (Like Less Oil)"
                        class="w-full bg-[#3E2511] border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:border-[#F5B318] resize-none"
                    >{{ old('descriptionAllergies') }}</textarea>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full bg-[#F5B318] text-[#2E1B0A] hover:bg-[#FFC83B] py-3.5 px-6 rounded-full font-black text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer"
                    >
                        <span>SUBMIT</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                    </button>
                    <p class="text-[11px] text-white/60 text-center mt-2">
                        🔒 100% Satisfaction Guarantee • No advance payment required for tasting confirmation
                    </p>
                </div>
            </form>
        @endif
    </div>
</div>
