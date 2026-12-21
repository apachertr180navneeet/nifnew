<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard – NIF Global Ghatkopar')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="adm-shell">
    <aside class="adm-sidebar" id="admSidebar">
        <a href="{{ route('admin.dashboard') }}" class="adm-side-logo">
            <div>
                <b>#nif</b>
                <span>Admin Panel</span>
            </div>
        </a>

        <nav class="adm-nav" aria-label="Admin Navigation">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.hero.edit') }}" class="{{ request()->routeIs('admin.hero.*') ? 'is-active' : '' }}">
                <span>Hero Section</span>
            </a>
            <a href="{{ route('admin.about.edit') }}" class="{{ request()->routeIs('admin.about.*') ? 'is-active' : '' }}">
                <span>About &amp; SEO</span>
            </a>
            <a href="{{ route('admin.programmes.edit') }}" class="{{ request()->routeIs('admin.programmes.*') ? 'is-active' : '' }}">
                <span>Programmes</span>
            </a>
            <a href="{{ route('admin.why-us.edit') }}" class="{{ request()->routeIs('admin.why-us.*') ? 'is-active' : '' }}">
                <span>Why Choose</span>
            </a>
            <a href="{{ route('admin.partners.edit') }}" class="{{ request()->routeIs('admin.partners.*') ? 'is-active' : '' }}">
                <span>Partners</span>
            </a>
            <a href="{{ route('admin.mentors.edit') }}" class="{{ request()->routeIs('admin.mentors.*') ? 'is-active' : '' }}">
                <span>Mentors</span>
            </a>
            <a href="{{ route('admin.gallery.edit') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'is-active' : '' }}">
                <span>Gallery</span>
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'is-active' : '' }}">
                <span>Blogs</span>
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="{{ request()->routeIs('admin.faqs.*') ? 'is-active' : '' }}">
                <span>FAQs</span>
            </a>
            <a href="{{ route('admin.landing.edit') }}" class="{{ request()->routeIs('admin.landing.*') ? 'is-active' : '' }}">
                <span>Landing Page</span>
            </a>
            <a href="{{ route('admin.enquiries.index') }}" class="{{ request()->routeIs('admin.enquiries.*') ? 'is-active' : '' }}">
                <span>Enquiries</span>
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                <span>Site Settings</span>
            </a>
            <div style="margin:12px 10px 4px;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.48);">
                SEO Management
            </div>
            <a href="{{ route('admin.seo.dashboard') }}" class="{{ request()->routeIs('admin.seo.dashboard') ? 'is-active' : '' }}">
                <span>SEO Dashboard</span>
            </a>
            <a href="{{ route('admin.seo.sitemap') }}" class="{{ request()->routeIs('admin.seo.sitemap') ? 'is-active' : '' }}">
                <span>XML Sitemap Manager</span>
            </a>
            <a href="{{ route('admin.seo.robots') }}" class="{{ request()->routeIs('admin.seo.robots*') ? 'is-active' : '' }}">
                <span>Robots.txt Manager</span>
            </a>
            <a href="{{ route('admin.seo.llms') }}" class="{{ request()->routeIs('admin.seo.llms*') ? 'is-active' : '' }}">
                <span>LLMs.txt Manager</span>
            </a>
            <a href="{{ route('admin.seo.urls') }}" class="{{ request()->routeIs('admin.seo.urls*') ? 'is-active' : '' }}">
                <span>URL Management</span>
            </a>
            <a href="{{ route('admin.seo.settings') }}" class="{{ request()->routeIs('admin.seo.settings*') ? 'is-active' : '' }}">
                <span>SEO Settings</span>
            </a>
        </nav>
    </aside>

    <div class="adm-main">
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button type="button" class="adm-menu-btn" id="admMenuBtn" aria-label="Toggle sidebar">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h2>@yield('page_title', 'Dashboard')</h2>
            </div>
            <div class="adm-topbar-right">
                <span class="adm-user-pill">Signed in as <b>{{ auth()->user()->name }}</b></span>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View Site</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="adm-btn-outline">Logout</button>
                </form>
            </div>
        </header>

        <main class="adm-content">
            @if(session('status'))
                <div class="adm-alert adm-alert-success">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
(function () {
    var btn = document.getElementById('admMenuBtn');
    var side = document.getElementById('admSidebar');
    if (!btn || !side) return;
    btn.addEventListener('click', function () {
        side.classList.toggle('is-open');
    });
    document.addEventListener('click', function (e) {
        if (window.innerWidth <= 760 && side.classList.contains('is-open') && !side.contains(e.target) && !btn.contains(e.target)) {
            side.classList.remove('is-open');
        }
    });
})();
</script>
</body>
</html>
