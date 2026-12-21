<div class="adm-tabs" role="navigation" aria-label="SEO Management Navigation">
    <a href="{{ route('admin.seo.dashboard') }}" class="adm-tab-btn {{ request()->routeIs('admin.seo.dashboard') ? 'is-active' : '' }}">
        SEO Dashboard
    </a>
    <a href="{{ route('admin.seo.sitemap') }}" class="adm-tab-btn {{ request()->routeIs('admin.seo.sitemap') ? 'is-active' : '' }}">
        XML Sitemap Manager
    </a>
    <a href="{{ route('admin.seo.robots') }}" class="adm-tab-btn {{ request()->routeIs('admin.seo.robots*') ? 'is-active' : '' }}">
        Robots.txt Manager
    </a>
    <a href="{{ route('admin.seo.llms') }}" class="adm-tab-btn {{ request()->routeIs('admin.seo.llms*') ? 'is-active' : '' }}">
        LLMs.txt Manager
    </a>
    <a href="{{ route('admin.seo.urls') }}" class="adm-tab-btn {{ request()->routeIs('admin.seo.urls*') ? 'is-active' : '' }}">
        URL Management
    </a>
    <a href="{{ route('admin.seo.settings') }}" class="adm-tab-btn {{ request()->routeIs('admin.seo.settings*') ? 'is-active' : '' }}">
        SEO Settings
    </a>
</div>
