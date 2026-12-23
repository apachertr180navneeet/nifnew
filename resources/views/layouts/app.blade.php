<!DOCTYPE html>
<html lang="@yield('html_lang', str_replace('_', '-', app()->getLocale()))">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai')</title>
    <meta name="description" content="@yield('meta_description', 'NIF Global Ghatkopar – Premier Fashion Design, Interior Design, and Design & Retail Management Institute in Mumbai.')">
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai')">
    <meta property="og:description" content="@yield('meta_description', 'NIF Global Ghatkopar – Premier Fashion Design, Interior Design, and Design & Retail Management Institute in Mumbai.')">
    <meta property="og:url" content="{{ $seoPageRule?->canonical_url ?: url()->current() }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @else
        <meta property="og:image" content="{{ asset('images/nif-logo.jpg') }}">
    @endif
    <link rel="canonical" href="{{ $seoPageRule?->canonical_url ?: url()->current() }}">
    @if ($seoPageRule && ! $seoPageRule->is_indexable)
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    @endif
    @php
        $siteFavicon = $siteSettings['site_favicon'] ?? 'images/favicon.png';
        $siteFaviconFull = public_path($siteFavicon);
        $siteFaviconVer = file_exists($siteFaviconFull) ? '?v=' . filemtime($siteFaviconFull) : '';
    @endphp
    <link rel="icon" type="image/png" href="{{ asset($siteFavicon) }}{{ $siteFaviconVer }}">
    <link rel="apple-touch-icon" href="{{ asset($siteFavicon) }}{{ $siteFaviconVer }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    @stack('styles')
</head>
<body>
    <div class="page-loader" id="pageLoader" aria-hidden="true">
        <div class="loader-mark">
            <b>#nif</b>
            <span>MUMBAI GHATKOPAR</span>
            <i></i>
        </div>
    </div>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @if(request()->routeIs('home'))
        @include('partials.admission-popup')
    @endif

    @include('partials.sticky-cta')

    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
