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

    <!-- Google Fonts: Syne, Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Syne:wght@600;700;800&display=swap" rel="stylesheet" />

    <!-- FontAwesome & Final Checkpoint v2.4.0 Stylesheets -->
    <link rel="stylesheet" href="{{ asset('gwapo/fontawesome/css/all.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/css/gwapo-custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/css/gwapo-portal.css') }}" />
    <link rel="stylesheet" href="{{ asset('gwapo/css/gwapo-tracker.css') }}" />

    <style>
        /* Ensure responsive subpage forms & WooCommerce table compatibility without WP CSS */
        .gw-cart-table { width: 100%; border-collapse: collapse; }
        .gw-cart-table th, .gw-cart-table td { padding: 14px 16px; border-bottom: 1px solid var(--gw-border); text-align: left; }
        .gw-cart-table th { font-family: var(--gw-font-mono); font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--gw-text-muted); }
        .gw-qty-input { width: 76px; background: var(--gw-bg); border: 1px solid var(--gw-border-strong); color: #fff; border-radius: 8px; padding: 6px 10px; font-family: var(--gw-font-mono); text-align: center; }
        .gw-remove-btn { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; border: 1px solid rgba(239,68,68,0.35); color: #f87171; font-weight: 700; }
        .gw-remove-btn:hover { background: rgba(239,68,68,0.16); color: #fff; }
        .gw-cart-layout { display: grid; grid-template-columns: 1.7fr 1fr; gap: 28px; align-items: start; }
        @media (max-width: 960px) { .gw-cart-layout { grid-template-columns: 1fr; } }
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
</body>
</html>
