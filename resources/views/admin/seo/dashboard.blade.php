@extends('admin.layouts.app')

@section('title', 'SEO Dashboard – NIF Global Ghatkopar Admin')
@section('page_title', 'SEO Management')

@section('content')
@include('admin.seo._nav')

<div class="adm-stats">
    <div class="adm-stat">
        <span>Total Discovered URLs</span>
        <b>{{ $totalDiscovered }}</b>
    </div>
    <div class="adm-stat">
        <span>Sitemap URLs</span>
        <b>{{ $sitemapUrls }}</b>
    </div>
    <div class="adm-stat">
        <span>Index-Eligible URLs</span>
        <b>{{ $indexEligible }}</b>
    </div>
    <div class="adm-stat">
        <span>Excluded URLs</span>
        <b>{{ $excludedUrls }}</b>
    </div>
</div>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>SEO &amp; Sitemap Health</h3>
            <p>Live status of dynamic XML Sitemap, Robots.txt publishing, and automatic URL discovery.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View Sitemap</a>
            <form method="POST" action="{{ route('admin.seo.sitemap.regenerate') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-sm">Regenerate Sitemap</button>
            </form>
            <a href="{{ route('admin.seo.robots') }}" class="adm-btn-outline">Edit Robots.txt</a>
            <a href="{{ route('seo.robots') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">Preview Robots.txt</a>
            <a href="{{ route('admin.seo.llms') }}" class="adm-btn-outline">Edit LLMs.txt</a>
            <a href="{{ route('seo.llms') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">Preview LLMs.txt</a>
        </div>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <tbody>
                <tr>
                    <td><strong>Sitemap Accessibility</strong></td>
                    <td>
                        <span class="adm-badge {{ $settings->sitemap_enabled ? 'is-live' : '' }}">
                            {{ $settings->sitemap_enabled ? 'HTTP 200 Active' : 'Disabled' }}
                        </span>
                    </td>
                    <td><a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener noreferrer">{{ url('/sitemap.xml') }}</a></td>
                </tr>
                <tr>
                    <td><strong>Last Sitemap Update</strong></td>
                    <td>{{ $settings->last_generated_at?->format('d M Y, h:i A') ?? 'Not yet generated' }}</td>
                    <td>Last generation count: <strong>{{ $settings->last_generated_count }}</strong> URLs</td>
                </tr>
                <tr>
                    <td><strong>Robots.txt Status</strong></td>
                    <td>
                        <span class="adm-badge {{ $robotsSetting->is_active ? 'is-live' : '' }}">
                            {{ $robotsSetting->is_active ? 'Published' : 'Inactive' }}
                        </span>
                    </td>
                    <td>Last published: {{ $robotsSetting->published_at?->format('d M Y, h:i A') ?? '—' }} (<a href="{{ route('seo.robots') }}" target="_blank" rel="noopener noreferrer">/robots.txt</a>)</td>
                </tr>
                <tr>
                    <td><strong>LLMs.txt Status</strong></td>
                    <td>
                        <span class="adm-badge {{ $llmsSetting->is_active ? 'is-live' : '' }}">
                            {{ $llmsSetting->is_active ? 'Published' : 'Disabled' }}
                        </span>
                    </td>
                    <td>Last published: {{ $llmsSetting->published_at?->format('d M Y, h:i A') ?? '—' }} (<a href="{{ route('seo.llms') }}" target="_blank" rel="noopener noreferrer">/llms.txt</a>)</td>
                </tr>
                <tr>
                    <td><strong>SEO Configuration</strong></td>
                    <td>
                        <span class="adm-badge {{ $settings->auto_refresh ? 'is-live' : '' }}">
                            {{ $settings->auto_refresh ? 'Auto-Refresh On' : 'Manual Only' }}
                        </span>
                    </td>
                    <td>Default priority: <strong>{{ number_format($settings->default_priority, 1) }}</strong> &bull; Frequency: <strong>{{ ucfirst($settings->default_changefreq) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Recent SEO Audit Logs</h3>
            <p>Admin changes to Sitemap, URLs, Robots.txt, and global SEO settings.</p>
        </div>
    </div>

    @if($recentLogs->isEmpty())
        <p class="adm-empty">No SEO activity logged yet.</p>
    @else
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Summary</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                        <tr>
                            <td style="white-space:nowrap;">{{ $log->created_at?->format('d M Y, h:i A') }}</td>
                            <td>{{ $log->user_name }}</td>
                            <td><span class="adm-badge">{{ $log->action }}</span></td>
                            <td>{{ $log->summary }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
