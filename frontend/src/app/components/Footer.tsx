import React from "react";
import Link from "next/link";
import { MapPin, Phone, Mail, Clock, CheckCircle2 } from "lucide-react";

interface FooterProps {
  onOpenPlan: () => void;
}

export default function Footer({ onOpenPlan }: FooterProps) {
  return (
    <footer className="bg-[#402000] text-white pt-16 pb-10 border-t border-white/10">
      <div className="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        {/* Main 5-Column Footer Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-[#76502A]">

          {/* Brand Column (4 cols) */}
          <div className="lg:col-span-4 space-y-4">
            <Link href="/" className="inline-block">
              <img
                src="/logo.png"
                alt="Aroma Bites Logo"
                className="h-12 sm:h-14 w-auto object-contain"
              />
            </Link>

            <div>
              <span className="inline-block bg-[#38864B] text-white font-poppins font-bold text-[10px] uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                PURE VEG TIFFIN SERVICES
              </span>
              <p className="font-poppins font-normal text-xs sm:text-sm text-[#D8D7C3] leading-relaxed">
                Your trusted destination for freshly prepared, home-style vegetarian meals in Delhi. Enjoy convenient breakfast, lunch and dinner subscriptions with regular and Satvik meal options.
              </p>
            </div>

            {/* Social Media Icons: WhatsApp, Instagram, Facebook */}
            <div className="flex items-center gap-3 pt-2">
              <a
                href="https://wa.me/919958585172"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="WhatsApp"
                className="w-9 h-9 rounded-full bg-white/10 hover:bg-[#38864B] text-white flex items-center justify-center transition-all hover:scale-110"
              >
                <svg className="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2m5.81 14.08c-.24.68-1.41 1.31-1.95 1.39-.5.07-1.15.1-1.85-.12-.43-.14-.98-.32-1.68-.62-2.94-1.27-4.86-4.24-5.01-4.44-.15-.2-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.45.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.58.83 2.02.9 2.17.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.38 1.47.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.01.96.3.15.5.22.57.34.07.12.07.7-.17 1.38z" />
                </svg>
              </a>
              <a
                href="https://www.instagram.com/"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Instagram"
                className="w-9 h-9 rounded-full bg-white/10 hover:bg-[#E87524] text-white flex items-center justify-center transition-all hover:scale-110"
              >
                <svg className="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z" />
                </svg>
              </a>
              <a
                href="https://www.facebook.com/"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Facebook"
                className="w-9 h-9 rounded-full bg-white/10 hover:bg-[#E87524] text-white flex items-center justify-center transition-all hover:scale-110"
              >
                <svg className="w-4 h-4 fill-current" viewBox="0 0 24 24">
                  <path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z" />
                </svg>
              </a>
            </div>
          </div>

          {/* Quick Links (2 cols) */}
          <div className="lg:col-span-2">
            <h4 className="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">
              Quick Links
            </h4>
            <ul className="space-y-2.5 text-xs text-[#D8D7C3] font-poppins">
              <li><Link href="/" className="hover:text-white transition-colors">Home</Link></li>
              <li><Link href="#about" className="hover:text-white transition-colors">About Us</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Explore Menu</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Subscription Plans</Link></li>
              <li><Link href="#about" className="hover:text-white transition-colors">How It Works</Link></li>
              <li><Link href="#faq" className="hover:text-white transition-colors">Frequently Asked Questions</Link></li>
              <li><Link href="/contact" className="hover:text-white transition-colors">Contact Us</Link></li>
            </ul>
          </div>

          {/* Customer Support (2 cols) */}
          <div className="lg:col-span-2">
            <h4 className="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">
              Customer Support
            </h4>
            <ul className="space-y-2.5 text-xs text-[#D8D7C3] font-poppins">
              <li><button onClick={onOpenPlan} className="hover:text-white transition-colors cursor-pointer">My Account</button></li>
              <li><button onClick={onOpenPlan} className="hover:text-white transition-colors cursor-pointer">Manage Subscription</button></li>
              <li><button onClick={onOpenPlan} className="hover:text-white transition-colors cursor-pointer">Pause Subscription</button></li>
              <li><Link href="#delivery-areas" className="hover:text-white transition-colors">Delivery Information</Link></li>
              <li><Link href="/refund-and-cancellation" className="hover:text-white transition-colors">Refund &amp; Cancellation</Link></li>
              <li><Link href="/contact" className="hover:text-white transition-colors">Help &amp; Support</Link></li>
            </ul>
          </div>

          {/* Our Tiffin Services (2 cols) */}
          <div className="lg:col-span-2">
            <h4 className="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">
              Our Tiffin Services
            </h4>
            <ul className="space-y-2.5 text-xs text-[#D8D7C3] font-poppins">
              <li><Link href="#pricing" className="hover:text-white transition-colors">Breakfast Tiffin</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Lunch Tiffin</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Dinner Tiffin</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Pure Veg Tiffin</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Satvik Tiffin</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Monthly Tiffin Plans</Link></li>
              <li><Link href="#pricing" className="hover:text-white transition-colors">Corporate Tiffin Services</Link></li>
            </ul>
          </div>

          {/* Contact Us (2 cols) */}
          <div className="lg:col-span-2">
            <h4 className="font-poppins font-bold text-sm text-[#FFC044] uppercase tracking-wider mb-4">
              Contact Us
            </h4>
            <ul className="space-y-3 text-xs text-[#D8D7C3] font-poppins">
              <li className="flex items-start gap-2">
                <MapPin className="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0 mt-0.5" />
                <span>Dilshad Garden, Delhi – 110095, India</span>
              </li>
              <li className="flex items-center gap-2">
                <Phone className="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0" />
                <a href="tel:+919958585172" className="hover:text-white transition-colors">+91 99585 85172</a>
              </li>
              <li className="flex items-center gap-2">
                <Mail className="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0" />
                <a href="mailto:Support@aromabites.in" className="hover:text-white transition-colors break-all">Support@aromabites.in</a>
              </li>
              <li className="flex items-start gap-2">
                <Clock className="w-3.5 h-3.5 text-[#F4B000] flex-shrink-0 mt-0.5" />
                <span>Mon – Sun: 6 AM – 8 PM</span>
              </li>
            </ul>
          </div>

        </div>

        {/* 4 Highlights Strip */}
        <div className="py-6 border-b border-[#76502A] grid grid-cols-2 md:grid-cols-4 gap-4 text-xs font-semibold text-[#D8D7C3]">
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-[#38864B] flex-shrink-0" />
            <span>100% Pure Vegetarian</span>
          </div>
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-[#F4B000] flex-shrink-0" />
            <span>Freshly Prepared Meals</span>
          </div>
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-[#38864B] flex-shrink-0" />
            <span>Free Delivery Within 3 km</span>
          </div>
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-[#F4B000] flex-shrink-0" />
            <span>Flexible Meal Subscriptions</span>
          </div>
        </div>

        {/* SEO Info Block: Pure Veg Tiffin Service in Delhi */}
        <div className="py-6 border-b border-[#76502A] space-y-2">
          <h5 className="font-poppins font-bold text-xs sm:text-sm text-[#FFC044]">
            Pure Veg Tiffin Service in Delhi
          </h5>
          <p className="font-poppins font-normal text-xs text-[#D8D7C3] leading-relaxed">
            Looking for a reliable tiffin service in Dilshad Garden? Aroma Bites offers freshly cooked vegetarian breakfast, lunch and dinner with convenient meal subscriptions, a 28-day rotating menu and regular and Satvik meal options.
          </p>
          <p className="font-poppins font-medium text-xs text-white/80">
            • Free delivery on eligible subscriptions within 3 km.
          </p>
        </div>

        {/* Bottom Legal & Navigation Row */}
        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-white/60 gap-4 font-poppins font-normal">
          <p>© {new Date().getFullYear()} Aroma Bites Tiffin Service. All rights reserved.</p>
          <div className="flex flex-wrap items-center justify-center gap-6">
            <Link href="/privacy-policy" className="hover:text-white transition-colors">
              Privacy Policy
            </Link>
            <Link href="/terms-of-service" className="hover:text-white transition-colors">
              Terms &amp; Conditions
            </Link>
            <Link href="/refund-and-cancellation" className="hover:text-white transition-colors">
              Refund &amp; Cancellation
            </Link>
            <Link href="/contact" className="hover:text-white transition-colors">
              Contact Support
            </Link>
          </div>
        </div>

      </div>
    </footer>
  );
}
