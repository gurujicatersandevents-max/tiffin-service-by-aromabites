<div
    id="video-modal"
    class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md hidden items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div class="relative w-full max-w-4xl bg-[#402000] text-white rounded-3xl overflow-hidden shadow-2xl border-2 border-white/20 animate-fadeIn">
        <div class="flex items-center justify-between p-4 bg-[#2e1700] text-white">
            <span class="text-sm font-bold flex items-center gap-2">
                <svg class="w-4 h-4 text-[#F4B000] fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                How Aroma Bites Works
            </span>
            <button
                type="button"
                data-close-video
                aria-label="Close Video"
                class="p-1.5 hover:bg-white/10 rounded-full text-white/80 hover:text-white cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="aspect-video bg-black flex items-center justify-center">
            <video
                id="modal-video-player"
                src="{{ asset('assets/videos/hero-bg.mov') }}"
                controls
                playsinline
                class="w-full h-full object-contain"
            ></video>
        </div>
    </div>
</div>
