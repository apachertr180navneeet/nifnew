@extends('admin.layouts.app')

@section('title', 'SEO Settings – NIF Global Ghatkopar Admin')
@section('page_title', 'SEO Settings')

@section('content')
@include('admin.seo._nav')

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.seo.settings.update') }}" class="adm-form">
    @csrf
    @method('PUT')

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Global Sitemap &amp; Discovery Settings</h3>
                <p>Configure default priority, change frequency, automatic refresh, and excluded paths.</p>
            </div>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="default_priority">Default URL Priority</label>
                <select id="default_priority" name="default_priority" style="width:100%;height:44px;padding:0 14px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
                    @foreach(['1.0','0.9','0.8','0.7','0.6','0.5','0.4','0.3'] as $p)
                        <option value="{{ $p }}" @selected(number_format($settings->default_priority, 1) === $p)>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field">
                <label for="default_changefreq">Default Change Frequency</label>
                <select id="default_changefreq" name="default_changefreq" style="width:100%;height:44px;padding:0 14px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
                    @foreach(['always','hourly','daily','weekly','monthly','yearly','never'] as $freq)
                        <option value="{{ $freq }}" @selected($settings->default_changefreq === $freq)>{{ ucfirst($freq) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="adm-field adm-col-2">
                <label>Sitemap Automation &amp; Content Sources</label>
                <div style="display:flex;gap:18px;flex-wrap:wrap;padding:12px 14px;border:1px solid #ecd9d4;border-radius:10px;background:#fffaf8;">
                    <label class="adm-check"><input type="checkbox" name="sitemap_enabled" value="1" @checked($settings->sitemap_enabled)><span>Enable Public /sitemap.xml</span></label>
                    <label class="adm-check"><input type="checkbox" name="auto_refresh" value="1" @checked($settings->auto_refresh)><span>Auto-refresh on content changes</span></label>
                    <label class="adm-check"><input type="checkbox" name="include_static_pages" value="1" @checked($settings->include_static_pages)><span>Static &amp; CMS Pages</span></label>
                    <label class="adm-check"><input type="checkbox" name="include_programmes" value="1" @checked($settings->include_programmes)><span>Programmes &amp; Courses</span></label>
                    <label class="adm-check"><input type="checkbox" name="include_blogs" value="1" @checked($settings->include_blogs)><span>Blog Posts</span></label>
                    <label class="adm-check"><input type="checkbox" name="include_directors" value="1" @checked($settings->include_directors)><span>Director Profiles</span></label>
                </div>
            </div>

            <div class="adm-field adm-col-2">
                <label for="excluded_paths_text">Excluded Paths (1 path per line, e.g. /landing)</label>
                <textarea id="excluded_paths_text" name="excluded_paths_text" rows="5" placeholder="/landing">{{ old('excluded_paths_text', $excludedText) }}</textarea>
            </div>
        </div>

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save SEO Settings &amp; Refresh Sitemap</button>
        </div>
    </div>
</form>
@endsection
