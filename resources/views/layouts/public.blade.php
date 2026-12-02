<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>
    // Theme before first paint: saved preference, else dark (design-system default).
    (function () {
        var saved = localStorage.getItem('theme');
        var dark = saved ? saved === 'dark' : true;
        document.documentElement.classList.toggle('dark', dark);
    })();
</script>
@guest
    <title>@yield('title', config('app.name')) — SaaS billing boilerplate</title>
    <meta name="description" content="@yield('meta_description', 'Launch your SaaS with multi-gateway billing, workspaces, entitlements and a mobile API. Powered by Stripe, Paddle and SSLCommerz.')">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', 'Multi-gateway SaaS billing boilerplate.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ config('public-branding.favicon') }}">
    <link rel="apple-touch-icon" href="{{ config('public-branding.apple_touch_icon') }}">
@endguest
@if(!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
    {{-- Public site styles are inlined per-page when Vite assets are absent --}}
@endif
@vite('resources/css/app.css')
</head>
<body>
<div class="wrap">
<nav class="pub-nav">
    <a class="pub-logo" href="{{ route('public.home') }}">
        @if(config('public-branding.logo'))
            <img src="{{ asset(config('public-branding.logo')) }}" alt="{{ config('public-branding.app_name', config('app.name')) }}" height="{{ config('public-branding.logo_height', '32px') }}" class="mr-2 inline-flex logo-light">
            @if(config('public-branding.logo_dark'))
                <img src="{{ asset(config('public-branding.logo_dark')) }}" alt="{{ config('public-branding.app_name', config('app.name')) }}" height="{{ config('public-branding.logo_height', '32px') }}" class="mr-2 inline-flex logo-dark" style="display:none">
            @endif
        @endif
        <span class="text-xl font-bold tracking-tight text-[var(--foreground)]">{{ config('public-branding.app_name', config('app.name')) }}<span class="text-[var(--primary)]">.</span></span>
    </a>
    <div class="pub-links">
        <a href="{{ route('public.pricing') }}">Pricing</a>
        <a href="{{ route('public.changelog') }}">Changelog</a>
        <a href="{{ route('public.contact') }}">Contact</a>
        <button type="button" class="theme-btn" id="theme-toggle" aria-label="Toggle theme">◐</button>
    </div>
    @guest
        <a class="btn btn-primary" style="padding:9px 18px;font-size:14px" href="{{ url('/register') }}">Sign up free</a>
    @else
        <a class="btn btn-primary" style="padding:9px 18px;font-size:14px" href="{{ url('/dashboard') }}">Dashboard</a>
    @endguest
</nav>

<main class="pub-main">
@yield('content')
</main>

<footer class="pub-footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. Multi-gateway SaaS boilerplate.</p>
</footer>
</div>
</body>
</html>