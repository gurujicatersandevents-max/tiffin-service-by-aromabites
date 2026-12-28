<!DOCTYPE html>
<html lang="en" class="antialiased scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seo->meta_title ?? 'Aroma Bites | Fresh, Healthy & Homestyle Daily Tiffin Subscriptions in Delhi NCR' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? 'Fresh, chef-crafted daily tiffin meal plans delivered across Delhi NCR.' }}">
    <meta name="keywords" content="{{ $seo->meta_keywords ?? 'tiffin service delhi, pure veg tiffin, dilshad garden tiffin, aromabites' }}">
    <meta name="robots" content="{{ $seo->robots ?? 'index, follow' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon_io/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon_io/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon_io/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('assets/images/favicon_io/site.webmanifest') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seo->meta_title ?? 'Aroma Bites | Pure Veg Tiffin Service in Delhi NCR' }}">
    <meta property="og:description" content="{{ $seo->meta_description ?? 'Fresh, nutritious daily meals delivered right to your doorstep.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset(\App\Services\CmsService::resolveAsset($seo->og_image ?? '/assets/images/logo.png')) }}">

    <!-- Google Fonts (non-render-blocking) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>

    <!-- Tailwind CSS CDN (preserves exact utility styling natively in Blade) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        script: ['Caveat', 'cursive'],
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-KGCQKPT6"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>

    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NZC5FTBX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>
</head>
<body class="min-h-screen bg-[#FFF9EB] text-[#402000] font-poppins selection:bg-[#F4B000] selection:text-[#402000] overflow-x-clip">
    @yield('preloader')

    @include('frontend.components.header', [
        'company' => $company ?? null,
        'solidHeader' => $solidHeader ?? false,
        'isHome' => $isHome ?? false,
    ])

    @yield('content')

    @include('frontend.components.footer', [
        'company' => $company ?? null,
        'isHome' => $isHome ?? false,
    ])

    @include('frontend.components.whatsapp-float', [
        'company' => $company ?? null,
    ])

    @yield('modals')

    <script src="{{ asset('assets/js/app.js') }}" defer></script>
</body>
</html>
