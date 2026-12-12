<header class="@yield('header_class')">
    <div class="topbar">
        <div class="wrap tb">
            <a href="https://maps.google.com/?q=Sanghvi+Square+Ghatkopar+West+Mumbai" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                Sanghvi Square, Ghatkopar West, Mumbai
            </a>
            <a href="tel:+918433777788">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.3 1l-2.2 2.2z"/></svg>
                +91 8433-7777-88 / +91 9326-5733-53
            </a>
            <a href="mailto:nifghatkopar6@gmail.com">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm9 7.2L4.5 7h15L12 12.2zM4 8.7l7 4.8 7-4.8V17H4V8.7z"/></svg>
                nifghatkopar6@gmail.com
            </a>
        </div>
    </div>
    <div class="wrap navpad">
        <nav class="nav" aria-label="Primary navigation">
            <ul>
                <li><a class="{{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="has-drop">
                    <a class="{{ request()->routeIs('about','why-us','blogs') ? 'on' : '' }}" href="{{ route('about') }}">Who We Are <svg class="nav-chev" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a>
                    <ul class="drop-menu">
                        <li><a class="{{ request()->routeIs('about') ? 'on' : '' }}" href="{{ route('about') }}">About Us</a></li>
                        <li><a class="{{ request()->routeIs('why-us') ? 'on' : '' }}" href="{{ route('why-us') }}">Why Us</a></li>
                        <li><a class="{{ request()->routeIs('blogs') ? 'on' : '' }}" href="{{ route('blogs') }}">Blogs</a></li>
                    </ul>
                </li>
                <li class="has-drop">
                    <a class="{{ request()->routeIs('programmes*') ? 'on' : '' }}" href="{{ route('programmes') }}">Programs <svg class="nav-chev" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a>
                    <ul class="drop-menu">
                        <li><a class="{{ request()->routeIs('programmes.fashion') ? 'on' : '' }}" href="{{ route('programmes.fashion') }}">{{ $navSpecialisations['fashion']->menu_label ?? 'Best Fashion Design Institute in Mumbai – NIF Global' }}</a></li>
                        <li><a class="{{ request()->routeIs('programmes.interior') ? 'on' : '' }}" href="{{ route('programmes.interior') }}">{{ $navSpecialisations['interior']->menu_label ?? 'Interior Design Institute in Mumbai – NIF Global' }}</a></li>
                    </ul>
                </li>
            </ul>
            <a class="logo" href="{{ route('home') }}">
                <img class="logo-img" src="{{ asset($siteSettings['site_logo'] ?? 'images/nif-logo.jpg') }}" alt="NIF Global Mumbai Ghatkopar">
            </a>
            <ul>
                <li><a class="{{ request()->routeIs('gallery') ? 'on' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                <li><a class="{{ request()->routeIs('contact') ? 'on' : '' }}" href="{{ route('contact') }}">Contact-us</a></li>
            </ul>
            <div class="nav-actions">
                <a class="btn nav-cta" href="{{ route('contact') }}">
                    <span>Apply Now</span>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
                </a>
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileNav">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </nav>
        <div class="mobile-nav" id="mobileNav" hidden>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li class="mobile-has-sub">
                    <div class="mobile-acc-row">
                        <a href="{{ route('about') }}">Who We Are</a>
                        <button type="button" class="mobile-sub-toggle" aria-expanded="false" aria-label="Toggle Who We Are submenu">▾</button>
                    </div>
                    <ul class="mobile-sub">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('why-us') }}">Why Us</a></li>
                        <li><a href="{{ route('blogs') }}">Blogs</a></li>
                    </ul>
                </li>
                <li class="mobile-has-sub">
                    <div class="mobile-acc-row">
                        <a href="{{ route('programmes') }}">Programs</a>
                        <button type="button" class="mobile-sub-toggle" aria-expanded="false" aria-label="Toggle Programs submenu">▾</button>
                    </div>
                    <ul class="mobile-sub">
                        <li><a href="{{ route('programmes.fashion') }}">{{ $navSpecialisations['fashion']->menu_label ?? 'Best Fashion Design Institute in Mumbai – NIF Global' }}</a></li>
                        <li><a href="{{ route('programmes.interior') }}">{{ $navSpecialisations['interior']->menu_label ?? 'Interior Design Institute in Mumbai – NIF Global' }}</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('gallery') }}">Gallery</a></li>
                <li><a href="{{ route('contact') }}">Contact-us</a></li>
            </ul>
            <a class="btn mobile-cta" href="{{ route('contact') }}">Apply Now</a>
        </div>
    </div>
</header>
