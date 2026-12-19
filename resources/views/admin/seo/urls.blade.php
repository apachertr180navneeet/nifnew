@extends('admin.layouts.app')

@section('title', 'URL Management – NIF Global Ghatkopar Admin')
@section('page_title', 'URL Management')

@section('content')
@include('admin.seo._nav')

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Add Custom URL</h3>
            <p>Manually add any extra public URL to the sitemap and manage its canonical &amp; indexing rules.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.seo.urls.store') }}" class="adm-form">
        @csrf
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="new_path">Relative Path</label>
                <input id="new_path" type="text" name="path" value="{{ old('path') }}" placeholder="/special-landing-page" required>
            </div>
            <div class="adm-field">
                <label for="new_title">Label / Title</label>
                <input id="new_title" type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Fashion Week Showcase">
            </div>
            <div class="adm-field">
                <label for="new_canonical">Canonical URL (Optional)</label>
                <input id="new_canonical" type="url" name="canonical_url" value="{{ old('canonical_url') }}" placeholder="https://nifglobalghatkopar.com/...">
            </div>
            <div class="adm-field">
                <label for="new_priority">Priority &amp; Change Frequency</label>
                <div style="display:flex;gap:8px;">
                    <select id="new_priority" name="priority" style="flex:1;height:44px;padding:0 12px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
                        @foreach(['1.0','0.9','0.8','0.7','0.6','0.5','0.4','0.3'] as $p)
                            <option value="{{ $p }}" @selected($p === '0.7')>{{ $p }}</option>
                        @endforeach
                    </select>
                    <select name="changefreq" style="flex:1;height:44px;padding:0 12px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
                        @foreach(['daily','weekly','monthly','yearly'] as $freq)
                            <option value="{{ $freq }}" @selected($freq === 'weekly')>{{ ucfirst($freq) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="adm-form-actions adm-form-actions-between">
            <div style="display:flex;gap:16px;flex-wrap:wrap;">
                <label class="adm-check">
                    <input type="checkbox" name="include_in_sitemap" value="1" checked>
                    <span>Include in Sitemap</span>
                </label>
                <label class="adm-check">
                    <input type="checkbox" name="is_indexable" value="1" checked>
                    <span>Indexable (Allow search engines)</span>
                </label>
            </div>
            <button type="submit" class="adm-btn adm-btn-sm">+ Add URL</button>
        </div>
    </form>
</div>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Discovered &amp; Custom URLs ({{ $urls->count() }})</h3>
            <p>Toggle sitemap inclusion, set priority, change frequency, or override canonical URL for any page.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.seo.urls') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search path or title..." style="flex:1;min-width:200px;max-width:320px;height:40px;padding:0 12px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
        <select name="type" style="height:40px;padding:0 12px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
            <option value="all" @selected($type === 'all')>All Types</option>
            <option value="static" @selected($type === 'static')>Static Pages</option>
            <option value="programme" @selected($type === 'programme')>Programmes</option>
            <option value="specialisation" @selected($type === 'specialisation')>Specialisations</option>
            <option value="blog" @selected($type === 'blog')>Blogs</option>
            <option value="director" @selected($type === 'director')>Directors</option>
            <option value="custom" @selected($type === 'custom')>Custom</option>
        </select>
        <select name="status" style="height:40px;padding:0 12px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;">
            <option value="all" @selected($status === 'all')>All Status</option>
            <option value="included" @selected($status === 'included')>In Sitemap</option>
            <option value="excluded" @selected($status === 'excluded')>Excluded</option>
            <option value="noindex" @selected($status === 'noindex')>Noindex</option>
        </select>
        <button type="submit" class="adm-btn adm-btn-sm">Filter</button>
        @if($q !== '' || $type !== 'all' || $status !== 'all')
            <a href="{{ route('admin.seo.urls') }}" class="adm-btn-outline">Reset</a>
        @endif
    </form>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Path &amp; Title</th>
                    <th>Canonical URL Override</th>
                    <th>Priority</th>
                    <th>Freq</th>
                    <th>Include / Index</th>
                    <th class="adm-th-actions">Save</th>
                </tr>
            </thead>
            <tbody>
                @foreach($urls as $url)
                    @php($formId = 'seo-url-form-' . $url->id)
                    <tr>
                        <td>
                            <strong>{{ $url->path }}</strong>
                            @if(in_array($url->path, $excludedPaths, true))
                                <span class="adm-badge">Global Excluded</span>
                            @endif
                            <div style="color: var(--adm-mute); font-size: .78rem;">{{ $url->title }} ({{ $url->source_type }})</div>
                        </td>
                        <td>
                            <input form="{{ $formId }}" type="url" name="canonical_url" value="{{ $url->canonical_url }}" placeholder="{{ url($url->path) }}" style="width:100%;min-width:190px;height:36px;padding:0 10px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;font-size:.82rem;">
                        </td>
                        <td>
                            <select form="{{ $formId }}" name="priority" style="height:36px;padding:0 8px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;font-size:.82rem;">
                                @foreach(['1.0','0.9','0.8','0.7','0.6','0.5','0.4','0.3'] as $p)
                                    <option value="{{ $p }}" @selected(number_format($url->priority, 1) === $p)>{{ $p }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select form="{{ $formId }}" name="changefreq" style="height:36px;padding:0 8px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;font-size:.82rem;">
                                @foreach(['always','hourly','daily','weekly','monthly','yearly','never'] as $freq)
                                    <option value="{{ $freq }}" @selected($url->changefreq === $freq)>{{ ucfirst($freq) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <div style="display:flex;flex-direction:column;gap:4px;">
                                <label class="adm-check" style="margin:0;font-size:.8rem;">
                                    <input form="{{ $formId }}" type="checkbox" name="include_in_sitemap" value="1" @checked($url->include_in_sitemap)>
                                    <span>Sitemap</span>
                                </label>
                                <label class="adm-check" style="margin:0;font-size:.8rem;">
                                    <input form="{{ $formId }}" type="checkbox" name="is_indexable" value="1" @checked($url->is_indexable)>
                                    <span>Indexable</span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <form id="{{ $formId }}" method="POST" action="{{ route('admin.seo.urls.update', $url) }}" style="display:inline-flex;gap:6px;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="adm-btn adm-btn-sm">Save</button>
                            </form>
                            @if($url->is_custom)
                                <form method="POST" action="{{ route('admin.seo.urls.destroy', $url) }}" style="display:inline-block;margin-left:4px;" onsubmit="return confirm('Delete this custom URL?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn-danger">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
