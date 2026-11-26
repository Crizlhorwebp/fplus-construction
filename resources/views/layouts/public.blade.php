<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" href="{{ asset('uploads/2026/08/f.png') }}" />
    <link rel="author" href="{{ asset('llms.txt') }}" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="{{ $title }}" />
    <meta property="og:description" content="{{ $description }}" />
    <meta property="og:image" content="{{ asset('uploads/2026/09/WOWZ.jpg') }}" />
    <meta property="og:site_name" content="F+ CONSTRUCTION" />
    <meta property="og:locale" content="en_US" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $title }}" />
    <meta name="twitter:description" content="{{ $description }}" />
    <meta name="twitter:image" content="{{ asset('uploads/2026/09/WOWZ.jpg') }}" />

    <!-- Schema.org JSON-LD Structured Data -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'GeneralContractor',
        'name' => 'F+ CONSTRUCTION',
        'alternateName' => 'F+ Construction Design Build Supply',
        'description' => $description,
        'image' => asset('uploads/2026/09/WOWZ.jpg'),
        'logo' => asset('uploads/2026/08/f.png'),
        'url' => url('/'),
        'telephone' => '+63-908-782-7867',
        'email' => 'jcjamesula@gmail.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Barangay Ermita',
            'addressLocality' => 'Dumangas',
            'addressRegion' => 'Iloilo',
            'postalCode' => '5006',
            'addressCountry' => 'PH',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 10.8167,
            'longitude' => 122.7167,
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'opens' => '07:30',
            'closes' => '18:00',
        ],
        'priceRange' => '₱₱',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <!-- Base theme stylesheet + Google Fonts -->
    <link rel="stylesheet" href="{{ asset('gwapo/style.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Syne:wght@600;700;800&display=swap" rel="stylesheet" />

    <!-- FontAwesome & Final Checkpoint v2.4.0 Stylesheets -->
    <link rel="stylesheet" href="{{ asset('gwapo/fontawesome/css/all.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/css/gwapo-custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/css/gwapo-portal.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/css/gwapo-tracker.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/design/studio.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/design/frontpage.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/design/final.css') }}" />

    <style>
        /* Layout helpers matching WordPress block/WooCommerce structural defaults */
        .screen-reader-text { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .woocommerce .col2-set { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-bottom: 28px; }
        @media (max-width: 900px) { .woocommerce .col2-set { grid-template-columns: 1fr; } }
        .woocommerce form .form-row { margin-bottom: 16px; }
        .woocommerce form .form-row-first { float: left; width: 48%; }
        .woocommerce form .form-row-last { float: right; width: 48%; }
        .woocommerce form .form-row-wide { clear: both; width: 100%; }
        @media (max-width: 720px) { .woocommerce form .form-row-first, .woocommerce form .form-row-last { float: none; width: 100%; } }
        .woocommerce ul.woocommerce-order-overview { display: flex; flex-wrap: wrap; gap: 24px; list-style: none; padding: 20px 24px; margin: 0 0 28px; background: var(--gw-bg-card); border: 1px solid var(--gw-border-strong); border-radius: var(--gw-radius-md); }
        .woocommerce ul.woocommerce-order-overview li { border-right: 1px dashed var(--gw-border-strong); padding-right: 24px; font-size: 13px; color: var(--gw-text-muted); text-transform: uppercase; font-family: var(--gw-font-mono); }
        .woocommerce ul.woocommerce-order-overview li:last-child { border-right: none; padding-right: 0; }
        .woocommerce ul.woocommerce-order-overview li strong { display: block; margin-top: 6px; font-size: 16px; color: var(--gw-amber-bright); text-transform: none; }
        .woocommerce-product-gallery img { width: 100%; border-radius: var(--gw-radius-lg); border: 1px solid var(--gw-border-strong); }
    </style>
</head>
<body class="{{ trim($bodyClass) }}">
<div class="wp-site-blocks">
    <x-public.navbar />

    {{ $slot }}

    <x-public.footer :hide-dispatch="$hideDispatch" />
</div>

@php
    $isLoggedIn = auth()->check();
    $isAdmin = $isLoggedIn && auth()->user()->isAdmin();
    $cartCount = \App\Support\FplusCatalog::cartCount();
    $ajaxUrl = route('gwapo.ajax');
@endphp

<script>
    window.gwapoData = {
        homeUrl: @json(route('home')),
        shopUrl: @json(route('shop.index')),
        servicesUrl: @json(route('services.index')),
        cartUrl: @json(route('cart.index')),
        checkoutUrl: @json(route('checkout.index')),
        accountUrl: @json(route('portal')),
        serviceUrl: @json(route('services.index')),
        ajaxUrl: @json($ajaxUrl),
        cartCount: {{ $cartCount }},
        inquiryEmail: 'jcjamesula@gmail.com',
        inquiryPhone: '0908 782 7867',
        inquiryNonce: 'laravel-csrf',
        cartNonce: 'laravel-csrf',
        isAdmin: {{ $isAdmin ? 'true' : 'false' }},
    };

    window.gwapoPortalData = {
        ajaxUrl: @json($ajaxUrl),
        nonce: 'laravel-csrf',
        homeUrl: @json(route('home')),
        accountUrl: @json(route('portal')),
        isLoggedIn: {{ $isLoggedIn ? 'true' : 'false' }},
        isAdmin: {{ $isAdmin ? 'true' : 'false' }},
    };

    (function () {
        var origFetch = window.fetch;
        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        window.fetch = function (input, init) {
            init = init || {};
            var url = typeof input === 'string' ? input : (input && input.url ? input.url : '');
            if (url.indexOf('/ajax/gwapo') !== -1 && (init.method || 'GET').toUpperCase() === 'POST') {
                init.headers = Object.assign({ 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }, init.headers || {});
            }
            return origFetch.call(this, input, init);
        };
    })();
</script>

<script src="{{ asset('gwapo/js/gwapo-interactions.js') }}" defer></script>
<script src="{{ asset('gwapo/js/gwapo-tracker.js') }}" defer></script>
<script src="{{ asset('gwapo/js/gwapo-portal.js') }}" defer></script>
<script src="{{ asset('gwapo/design/experience-v2.js') }}" defer></script>
</body>
</html>
