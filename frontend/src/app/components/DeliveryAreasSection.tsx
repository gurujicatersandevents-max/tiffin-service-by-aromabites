import React from "react";
import { ArrowRight, MapPin } from "lucide-react";
import { DeliveryArea } from "../../types/cms";

interface DeliveryAreasSectionProps {
  onCheckArea: () => void;
  cmsAreas?: DeliveryArea[];
  cmsContent?: Record<string, string>;
}

export default function DeliveryAreasSection({
  onCheckArea,
  cmsAreas,
  cmsContent,
}: DeliveryAreasSectionProps) {
  // Map location names to custom PNG icons in /public/location-icons/
  const locationIconMap: Record<string, string> = {
    "dilshad garden": "/location-icons/dilshad-garden.png",
    "dilshad colony": "/location-icons/dilshad-colony.png",
    "new seemapuri": "/location-icons/new-seemapuri.png",
    "shalimar garden": "/location-icons/shalimar-garden-extension-1-and-2.png",
    "vivek vihar": "/location-icons/vivek-vihar-phase-1-and-2.png",
    "jhilmil colony": "/location-icons/jhilmil-colony.png",
    "jhilmil ind. area": "/location-icons/jhilmil-industrial-area.png",
    "jhilmil industrial area": "/location-icons/jhilmil-industrial-area.png",
    "tahirpur": "/location-icons/tahirpur.png",
    "gtb enclave": "/location-icons/gtb-enclave.png",
    "sunder nagri": "/location-icons/sunder-nagri.png",
    "harsh vihar": "/location-icons/harsh-vihar.png",
    "surajmal vihar": "/location-icons/surajmal-vihar.png",
    "mansarovar park": "/location-icons/mansarovar-park.png",
    "shahdara": "/location-icons/shahdara.png",
    "krishna nagar": "/location-icons/krishna-nagar.png",
  };

  // Default 15 hubs fallback
  const defaultHubs = [
    { name: "Dilshad Garden", detail: "East Delhi Hub", icon: "/location-icons/dilshad-garden.png" },
    { name: "Dilshad Colony", detail: "East Delhi", icon: "/location-icons/dilshad-colony.png" },
    { name: "New Seemapuri", detail: "East Delhi", icon: "/location-icons/new-seemapuri.png" },
    { name: "Shalimar Garden", detail: "Ext 1 & 2, Ghaziabad", icon: "/location-icons/shalimar-garden-extension-1-and-2.png" },
    { name: "Vivek Vihar", detail: "Phase 1 & 2", icon: "/location-icons/vivek-vihar-phase-1-and-2.png" },
    { name: "Jhilmil Colony", detail: "East Delhi", icon: "/location-icons/jhilmil-colony.png" },
    { name: "Jhilmil Ind. Area", detail: "Industrial Cluster", icon: "/location-icons/jhilmil-industrial-area.png" },
    { name: "Tahirpur", detail: "East Delhi", icon: "/location-icons/tahirpur.png" },
    { name: "GTB Enclave", detail: "Hospital Zone", icon: "/location-icons/gtb-enclave.png" },
    { name: "Sunder Nagri", detail: "East Delhi", icon: "/location-icons/sunder-nagri.png" },
    { name: "Harsh Vihar", detail: "East Delhi", icon: "/location-icons/harsh-vihar.png" },
    { name: "Surajmal Vihar", detail: "Prime East", icon: "/location-icons/surajmal-vihar.png" },
    { name: "Mansarovar Park", detail: "East Delhi", icon: "/location-icons/mansarovar-park.png" },
    { name: "Shahdara", detail: "Central East Hub", icon: "/location-icons/shahdara.png" },
    { name: "Krishna Nagar", detail: "Retail & Residential", icon: "/location-icons/krishna-nagar.png" },
  ];

  const hubsToRender = (cmsAreas && cmsAreas.length > 0) ? cmsAreas : defaultHubs;

  const badge = cmsContent?.badge || "TIFFIN & MEAL DELIVERY AREAS";
  const headingNormal = cmsContent?.heading_normal || "Across";
  const headingHighlight = cmsContent?.heading_highlight || "Delhi NCR";
  const description =
    cmsContent?.description ||
    "Looking for fresh, healthy and personalised tiffin services near you? Explore our delivery locations across East Delhi, Ghaziabad, Noida and Gurugram. Find your area and discover convenient daily meal subscriptions delivered to your doorstep.";
  const noticeText =
    cmsContent?.notice_text ||
    "Don't see your area listed? We are rapidly expanding our delivery fleet across Delhi NCR!";
  const ctaBtnText = cmsContent?.cta_btn_text || "Check My Location Availability";

  return (
    <section
      id="delivery-areas"
      className="relative py-20 lg:py-24 bg-[#FFFDF7] bg-cover bg-center bg-no-repeat text-[#402000] border-b border-[#F0E5CF]"
      style={{ backgroundImage: "url('/location-bg.png')" }}
    >
      <div className="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        {/* Section Header */}
        <div className="text-center max-w-3xl mx-auto mb-14">
          <span className="inline-block bg-[#FBE4AC] border border-[#F4B000]/50 text-[#402000] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3 shadow-xs">
            {badge}
          </span>
          <h2 className="font-poppins font-bold text-3xl sm:text-4xl md:text-5xl text-[#402000] tracking-tight uppercase mb-3">
            {headingNormal} <span className="text-[#E87524]">{headingHighlight}</span>
          </h2>
          <p className="font-poppins font-normal text-sm sm:text-base text-[#806F5C] leading-relaxed">
            {description}
          </p>
        </div>

        {/* 15 Hubs Grid (5 Columns per Row on Desktop) in Premium Light Theme Cards */}
        <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3.5 sm:gap-4">
          {hubsToRender.map((hub, idx) => (
            <div
              key={idx}
              className="bg-white p-4 sm:p-5 rounded-2xl border border-[#F0E5CF] shadow-2xs hover:shadow-lg hover:-translate-y-1 hover:border-[#E87524]/50 transition-all duration-200 flex items-center gap-3 group cursor-pointer"
              onClick={onCheckArea}
            >
              <div className="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center flex-shrink-0 overflow-hidden">
                {(() => {
                  const mappedIcon = locationIconMap[hub.name.toLowerCase().trim()];
                  const iconSrc = mappedIcon || (hub.icon?.startsWith("/") ? hub.icon : null);
                  return iconSrc ? (
                    <img
                      src={iconSrc}
                      alt={hub.name}
                      className="w-full h-full object-contain scale-[1.48]"
                    />
                  ) : (
                    <span className="text-lg sm:text-xl">{hub.icon}</span>
                  );
                })()}
              </div>
              <div className="min-w-0 flex-1">
                <h4 className="font-poppins font-bold text-xs sm:text-sm text-[#402000] group-hover:text-[#E87524] transition-colors leading-tight truncate">
                  {hub.name}
                </h4>
              </div>
            </div>
          ))}
        </div>

        {/* Bottom CTA Strip */}
        <div className="mt-12 text-center">
          <p className="font-poppins font-medium text-xs sm:text-sm text-[#806F5C] mb-4">
            {noticeText}
          </p>
          <button
            onClick={onCheckArea}
            className="inline-flex items-center gap-2 bg-white hover:bg-[#FFF9EB] text-[#402000] hover:text-[#E87524] border border-[#F0E5CF] hover:border-[#F4B000] font-poppins font-semibold text-xs sm:text-sm px-6 py-3 rounded-full shadow-2xs hover:shadow-sm transition-all cursor-pointer"
          >
            <MapPin className="w-3.5 h-3.5 text-[#E87524]" />
            <span>{ctaBtnText}</span>
          </button>
        </div>

      </div>
    </section>
  );
}
