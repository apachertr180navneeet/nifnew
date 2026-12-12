@extends('admin.layouts.app')

@section('title', 'Partners & Exposure – NIF Global Ghatkopar Admin')
@section('page_title', 'Partners & Global Exposure')

@section('content')
@php
    $exposureText = implode("\n", $partnerSetting?->exposure_items ?? [
        'NEW YORK FASHION WEEK',
        'LONDON FASHION WEEK',
        'DUBAI FASHION WEEK',
        'LAKMÉ FASHION WEEK',
    ]);
    $partners = $partnerSetting?->partners_items ?? [
        ['title' => 'NSDC & Govt. of Maharashtra', 'subtitle' => 'Skill India Approved & Affiliated'],
        ['title' => 'LST', 'subtitle' => 'London School of Trends'],
        ['title' => 'NYFW', 'subtitle' => 'Global Showcase'],
        ['title' => 'LFW', 'subtitle' => 'London Fashion Week'],
        ['title' => 'DFW', 'subtitle' => 'Dubai Fashion Week'],
        ['title' => 'Lakmé', 'subtitle' => 'Fashion Week'],
        ['title' => 'NIF Global', 'subtitle' => 'Academic Network'],
    ];
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.partners.update') }}" class="adm-form">
    @csrf
    @method('PUT')

    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Global Fashion Weeks Exposure Bar</h3>
                <p>Home page par burgundy bar me dikhne wala tagline aur Fashion Weeks list manage karein.</p>
            </div>
            <a href="{{ url('/#exposure') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View on Home</a>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="exposure_tagline">Tagline (Left Side)</label>
                <textarea id="exposure_tagline" name="exposure_tagline" rows="3" required>{{ old('exposure_tagline', $partnerSetting?->exposure_tagline ?? "Be a part of the world of\ndesign, fashion & creativity") }}</textarea>
            </div>
            <div class="adm-field">
                <label for="exposure_lines">Fashion Weeks (1 per line)</label>
                <textarea id="exposure_lines" name="exposure_lines" rows="4">{{ old('exposure_lines', $exposureText) }}</textarea>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Our Partners &amp; Associations</h3>
                <p>Home page par dikhne wale partner cards add, edit ya remove karein.</p>
            </div>
            <button type="button" id="addPartnerRowBtn" class="adm-btn adm-btn-sm">+ Add Partner</button>
        </div>

        <div class="adm-form-grid" style="margin-bottom: 16px;">
            <div class="adm-field adm-col-2">
                <label for="partners_heading">Section Heading</label>
                <input id="partners_heading" type="text" name="partners_heading" value="{{ old('partners_heading', $partnerSetting?->partners_heading ?? 'Our Partners & Associations') }}" required>
            </div>
        </div>

        <div id="partnerRowsWrap" style="display: grid; gap: 12px;">
            @foreach($partners as $i => $partner)
                <div class="adm-form-grid partner-row-card" style="padding: 14px; border: 1px solid #ecd9d4; border-radius: 10px; background: #fffaf8; align-items: end;">
                    <div class="adm-field">
                        <label>Partner Title</label>
                        <input type="text" name="partner_titles[]" value="{{ old('partner_titles.' . $i, $partner['title'] ?? '') }}" placeholder="e.g. NSDC & Govt. of Maharashtra">
                    </div>
                    <div class="adm-field">
                        <label>Partner Subtitle</label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="text" name="partner_subtitles[]" value="{{ old('partner_subtitles.' . $i, $partner['subtitle'] ?? '') }}" placeholder="e.g. Skill India Approved & Affiliated">
                            <button type="button" class="adm-btn-danger remove-partner-row">Remove</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save Partners &amp; Exposure</button>
        </div>
    </div>
</form>

<script>
(function () {
    var wrap = document.getElementById('partnerRowsWrap');
    var addBtn = document.getElementById('addPartnerRowBtn');
    if (!wrap || !addBtn) return;

    function bindRemove(btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('.partner-row-card');
            if (row) row.remove();
        });
    }

    wrap.querySelectorAll('.remove-partner-row').forEach(bindRemove);

    addBtn.addEventListener('click', function () {
        var row = document.createElement('div');
        row.className = 'adm-form-grid partner-row-card';
        row.style.cssText = 'padding: 14px; border: 1px solid #ecd9d4; border-radius: 10px; background: #fffaf8; align-items: end;';
        row.innerHTML =
            '<div class="adm-field">' +
                '<label>Partner Title</label>' +
                '<input type="text" name="partner_titles[]" placeholder="e.g. DFW">' +
            '</div>' +
            '<div class="adm-field">' +
                '<label>Partner Subtitle</label>' +
                '<div style="display:flex;gap:8px;align-items:center;">' +
                    '<input type="text" name="partner_subtitles[]" placeholder="e.g. Dubai Fashion Week">' +
                    '<button type="button" class="adm-btn-danger remove-partner-row">Remove</button>' +
                '</div>' +
            '</div>';
        wrap.appendChild(row);
        bindRemove(row.querySelector('.remove-partner-row'));
    });
})();
</script>
@endsection
