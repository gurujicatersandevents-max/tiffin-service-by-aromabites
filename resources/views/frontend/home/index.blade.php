@extends('layouts.frontend', [
    'isHome' => true,
    'solidHeader' => false,
    'company' => $company,
    'seo' => $seo,
])

@section('preloader')
    @include('frontend.components.preloader', ['company' => $company])
@endsection

@section('content')
    <main>
        @if (empty($activeSectionKeys) || in_array('hero', $activeSectionKeys))
            @include('frontend.home.sections.hero')
        @endif

        @if (empty($activeSectionKeys) || in_array('delivery_areas', $activeSectionKeys) || in_array('locations', $activeSectionKeys))
            @include('frontend.home.sections.delivery-areas')
        @endif

        @if (empty($activeSectionKeys) || in_array('about', $activeSectionKeys))
            @include('frontend.home.sections.about')
        @endif

        @if (empty($activeSectionKeys) || in_array('why_switch', $activeSectionKeys))
            @include('frontend.home.sections.why-switch')
        @endif

        @if (empty($activeSectionKeys) || in_array('trust_stats', $activeSectionKeys) || in_array('trust_statistics', $activeSectionKeys))
            @include('frontend.home.sections.trust-stats')
        @endif

        @if (empty($activeSectionKeys) || in_array('who_we_serve', $activeSectionKeys))
            @include('frontend.home.sections.who-we-serve')
        @endif

        @if (empty($activeSectionKeys) || in_array('comparison', $activeSectionKeys) || in_array('struggles', $activeSectionKeys))
            @include('frontend.home.sections.struggles')
        @endif

        @if (empty($activeSectionKeys) || in_array('plans', $activeSectionKeys))
            @include('frontend.home.sections.meal-plans')
        @endif

        @if (empty($activeSectionKeys) || in_array('reviews', $activeSectionKeys) || in_array('testimonials', $activeSectionKeys))
            @include('frontend.home.sections.reviews')
        @endif

        @if (empty($activeSectionKeys) || in_array('faqs', $activeSectionKeys))
            @include('frontend.home.sections.faqs')
        @endif
    </main>
@endsection

@section('modals')
    @include('frontend.components.video-modal')
    @include('frontend.components.plan-modal')
@endsection
