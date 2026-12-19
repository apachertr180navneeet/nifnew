@extends('admin.layouts.app')

@section('title', 'XML Sitemap Manager – NIF Global Ghatkopar Admin')
@section('page_title', 'XML Sitemap Manager')

@section('content')
@include('admin.seo._nav')

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Dynamic XML Sitemap ({{ $eligibleUrls->count() }} URLs)</h3>
            <p>Public URL: <a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener noreferrer">{{ url('/sitemap.xml') }}</a> &bull; Last updated: {{ $settings->last_generated_at?->format('d M Y, h:i A') ?? '—' }}</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">Open /sitemap.xml</a>
            <form method="POST" action="{{ route('admin.seo.sitemap.regenerate') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-sm">Regenerate Sitemap</button>
            </form>
        </div>
    </div>

    <div class="adm-field">
        <label for="xmlPreview">Live XML Preview</label>
        <textarea id="xmlPreview" rows="14" readonly style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .82rem; background: #1c0b11; color: #f6e7e4; border-radius: 12px; padding: 14px;">{{ $xmlPreview }}</textarea>
    </div>
</div>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Included Sitemap URLs</h3>
            <p>Priority, change frequency, canonical URL, or inclusion manage karne ke liye URL Management tab use karein.</p>
        </div>
        <a href="{{ route('admin.seo.urls') }}" class="adm-btn-outline">Manage All URLs</a>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Location (&lt;loc&gt;)</th>
                    <th>Source</th>
                    <th>Priority</th>
                    <th>Frequency</th>
                    <th>Last Modified</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eligibleUrls as $url)
                    <tr>
                        <td>
                            <strong>{{ $url->resolvedUrl() }}</strong>
                            @if($url->title)
                                <div style="color: var(--adm-mute); font-size: .78rem;">{{ $url->title }}</div>
                            @endif
                        </td>
                        <td><span class="adm-badge">{{ ucfirst($url->source_type) }}</span></td>
                        <td>{{ number_format($url->priority, 1) }}</td>
                        <td>{{ ucfirst($url->changefreq) }}</td>
                        <td style="white-space:nowrap;">{{ ($url->last_modified_at ?? $url->updated_at)?->format('d M Y, h:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
