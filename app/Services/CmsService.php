<?php

namespace App\Services;

use App\Models\CompanyProfile;
use App\Models\DeliveryArea;
use App\Models\Faq;
use App\Models\SeoSetting;
use App\Models\SubscriptionPlan;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CmsService
{
    /**
     * Resolve legacy or CMS media path into a valid public URL.
     */
    public static function resolveAsset(?string $path, string $fallback = ''): string
    {
        $path = trim((string) ($path ?: $fallback));
        if ($path === '') {
            return '';
        }

        if (preg_match('#^(https?://|data:|//)#i', $path)) {
            return $path;
        }

        $normalized = '/' . ltrim($path, '/');

        if (str_starts_with($normalized, '/assets/') || str_starts_with($normalized, '/uploads/')) {
            return $normalized;
        }

        if (preg_match('#\.(mov|mp4|webm)$#i', $normalized)) {
            $videoRel = '/assets/videos/' . basename($normalized);
            if (file_exists(public_path(ltrim($videoRel, '/')))) {
                return $videoRel;
            }
        }

        $imageRel = '/assets/images' . $normalized;
        if (file_exists(public_path(ltrim($imageRel, '/')))) {
            return $imageRel;
        }

        if (file_exists(public_path(ltrim($normalized, '/')))) {
            return $normalized;
        }

        return $imageRel;
    }

    /**
     * Fetch the singleton company profile with resilient defaults.
     */
    public function getCompanyProfile(): object
    {
        $company = CompanyProfile::query()->first();

        if ($company) {
            return $company;
        }

        return (object) [
            'company_name' => 'Aroma Bites',
            'tagline' => 'PURE VEG TIFFIN SERVICES',
            'phone' => '+91 99585 85172',
            'whatsapp' => '919958585172',
            'email' => 'Support@aromabites.in',
            'leads_email' => 'Support@aromabites.in',
            'address' => 'Dilshad Garden, Delhi – 110095, India',
            'working_hours' => 'Mon – Sun: 6 AM – 8 PM',
            'logo_url' => '/assets/images/logo.png',
            'instagram_url' => 'https://www.instagram.com/aromabites',
            'facebook_url' => 'https://www.facebook.com/aromabites',
        ];
    }

    /**
     * Fetch SEO settings for a named page route with defaults.
     */
    public function getSeo(string $pageRoute, array $defaults = []): object
    {
        $seo = SeoSetting::query()->where('page_route', $pageRoute)->first();

        return (object) [
            'page_route' => $pageRoute,
            'meta_title' => $seo->meta_title ?? ($defaults['meta_title'] ?? 'Aroma Bites | Fresh, Healthy & Homestyle Daily Tiffin Subscriptions in Delhi NCR'),
            'meta_description' => $seo->meta_description ?? ($defaults['meta_description'] ?? 'Experience wholesome, hygienic daily breakfast, lunch and dinner tiffin services delivered fresh across Delhi NCR.'),
            'meta_keywords' => $seo->meta_keywords ?? ($defaults['meta_keywords'] ?? 'tiffin service delhi, pure veg tiffin, dilshad garden tiffin, aromabites'),
            'og_image' => self::resolveAsset($seo->og_image ?? ($defaults['og_image'] ?? '/assets/images/logo.png')),
            'robots' => $defaults['robots'] ?? 'index, follow',
        ];
    }

    /**
     * Fetch complete published homepage bundle directly from MySQL.
     */
    public function getHomeData(): array
    {
        $sections = DB::table('homepage_sections')
            ->where('is_active', true)
            ->where('is_published', true)
            ->orderBy('display_order', 'asc')
            ->get();

        $activeKeys = $sections->pluck('section_key')->all();
        $sectionsByKey = $sections->keyBy('section_key');

        $rawContent = DB::table('homepage_content')
            ->where('state', 'published')
            ->get();

        $contentBySectionId = [];
        foreach ($rawContent as $item) {
            $contentBySectionId[(int) $item->section_id][$item->field_key] = $item->field_value;
        }

        $cardsBySectionId = DB::table('homepage_cards')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->groupBy('section_id');

        $plans = SubscriptionPlan::query()
            ->with(['features' => function ($q) {
                $q->where('is_included', true)->orderBy('sort_order', 'asc');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $deliveryAreas = DeliveryArea::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $company = $this->getCompanyProfile();
        $seo = $this->getSeo('home');

        $hasNavigationTable = Schema::hasTable('navigation_items');
        $navItems = $hasNavigationTable
            ? DB::table('navigation_items')->where('is_active', true)->orderBy('sort_order', 'asc')->get()
            : collect();

        return [
            'company' => $company,
            'seo' => $seo,
            'sections' => $sections,
            'sectionsByKey' => $sectionsByKey,
            'activeSectionKeys' => $activeKeys,
            'content' => $contentBySectionId,
            'cards' => $cardsBySectionId,
            'plans' => $plans,
            'deliveryAreas' => $deliveryAreas,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'navItems' => $navItems,
        ];
    }

    /**
     * Get content value for a section ID or section key with fallback.
     */
    public static function field(array $content, $sectionId, string $key, string $default = ''): string
    {
        if (isset($content[(int) $sectionId][$key]) && trim((string) $content[(int) $sectionId][$key]) !== '') {
            return (string) $content[(int) $sectionId][$key];
        }

        return $default;
    }
}
