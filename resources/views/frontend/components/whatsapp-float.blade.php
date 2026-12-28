@php
    $whatsappRaw = preg_replace('/\D+/', '', (string) ($company->whatsapp ?? '919958585172')) ?: '919958585172';
@endphp
<a
    href="https://wa.me/{{ $whatsappRaw }}?text=Hi%20Aroma%20Bites%2C%20I%20would%20like%20to%20know%20more%20about%20your%20tiffin%20plans."
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat on WhatsApp"
    class="fixed bottom-6 right-6 z-30 flex items-center gap-2.5 bg-[#38864B] hover:bg-[#2f733f] text-white px-4 py-3 rounded-full shadow-2xl shadow-[#38864B]/30 hover:scale-105 active:scale-95 transition-all"
>
    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2m5.81 14.08c-.24.68-1.41 1.31-1.95 1.39-.5.07-1.15.1-1.85-.12-.43-.14-.98-.32-1.68-.62-2.94-1.27-4.86-4.24-5.01-4.44-.15-.2-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.45.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.58.83 2.02.9 2.17.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.38 1.47.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.01.96.3.15.5.22.57.34.07.12.07.7-.17 1.38z" />
    </svg>
    <span class="hidden sm:inline font-poppins font-bold text-xs tracking-wide">Chat on WhatsApp</span>
</a>
