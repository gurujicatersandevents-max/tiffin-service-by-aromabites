import React from "react";
import { ArrowRight, Play, Sparkles } from "lucide-react";

interface HeroSectionProps {
  onOpenPlan: () => void;
  onOpenVideo: () => void;
  cmsContent?: Record<string, string>;
}

export default function HeroSection({ onOpenPlan, onOpenVideo, cmsContent }: HeroSectionProps) {
  const eyebrow = cmsContent?.eyebrow || "HEALTHY TIFFIN";
  const heading1 = cmsContent?.heading_line1 || "PERSONALISED";
  const heading2 = cmsContent?.heading_line2 || "MEAL PLANS";
  const description =
    cmsContent?.description ||
    "Fresh, nutritious and chef-crafted meals tailored to your taste and everyday health goals.";
  const handwrittenNote =
    cmsContent?.handwritten_note ||
    "“Ghar jaisa swaad, har roz fresh & garam”";
  const primaryCta = cmsContent?.cta_primary_text || "Select your Meal Plan";
  const bgVideoUrl = cmsContent?.bg_video_url || "/hero-bg.mov";
  const trust1 = cmsContent?.trust_1 || "FSSAI Certified Kitchen";
  const trust2 = cmsContent?.trust_2 || "Zero Artificial Preservatives";
  const trust3 = cmsContent?.trust_3 || "Thermal Spill-Proof Packaging";

  return (
    <section className="relative bg-[#FFF9EB] text-[#402000] min-h-[85vh] lg:min-h-[90vh] flex items-center pt-8 sm:pt-12 pb-16 lg:pb-20 overflow-hidden border-b border-[#F0E5CF]">
      {/* Background Video */}
      <video
        autoPlay
        loop
        muted
        playsInline
        className="absolute inset-0 w-full h-full object-cover z-0 pointer-events-none"
      >
        <source src={bgVideoUrl} type="video/quicktime" />
        <source src={bgVideoUrl} type="video/mp4" />
      </video>

      {/* Soft warm overlay only on left side behind text */}
      <div className="absolute inset-y-0 left-0 w-full lg:w-[1%] bg-gradient-to-r from-[#FFF9EB]/95 via-[#FFF9EB]/75 to-transparent z-0 pointer-events-none" />

      <div className="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-6 sm:py-10">
        <div className="max-w-3xl flex flex-col items-start text-left">

            {/* Eyebrow badge */}
            <div className="inline-flex items-center gap-2 bg-[#FBE4AC] text-[#402000] border border-[#F4B000]/50 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-5 shadow-xs">
              <Sparkles className="w-3.5 h-3.5 text-[#E87524]" />
              <span>{eyebrow}</span>
            </div>

            {/* Main heading */}
            <h1 className="font-poppins font-extrabold text-4xl sm:text-5xl md:text-6xl lg:text-[64px] tracking-tight text-[#402000] uppercase leading-[1.08] mb-5">
              {heading1} <br />
              <span className="text-[#E87524]">{heading2}</span>
            </h1>

            {/* Description */}
            <p className="font-poppins font-normal text-base sm:text-lg text-[#5C4A38] max-w-xl leading-relaxed mb-4">
              {description}
            </p>
            <p className="font-['Caveat',cursive] text-2xl sm:text-[26px] text-[#38864B] font-bold mb-7">
              {handwrittenNote}
            </p>

            {/* Primary CTA */}
            <div className="flex flex-wrap items-center gap-4 mb-10 w-full sm:w-auto">
              <button
                onClick={onOpenPlan}
                className="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-[#E87524] hover:bg-[#d66518] text-white font-poppins font-semibold text-sm sm:text-base px-8 py-4 rounded-full shadow-lg shadow-[#E87524]/25 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer"
              >
                <span>{primaryCta}</span>
                <ArrowRight className="w-4 h-4" />
              </button>
            </div>

            {/* Trust highlights below CTAs */}
            <div className="flex flex-wrap items-center gap-6 sm:gap-8 pt-4 border-t border-[#F0E5CF]/80 text-xs sm:text-sm font-semibold text-[#000000]">
              <div className="flex items-center gap-2">
                <span className="text-[#38864B] font-bold text-base">✓</span>
                <span>{trust1}</span>
              </div>
              <div className="flex items-center gap-2">
                <span className="text-[#38864B] font-bold text-base">✓</span>
                <span>{trust2}</span>
              </div>
              <div className="flex items-center gap-2">
                <span className="text-[#38864B] font-bold text-base">✓</span>
                <span>{trust3}</span>
              </div>
            </div>

          </div>
      </div>
    </section>
  );
}
