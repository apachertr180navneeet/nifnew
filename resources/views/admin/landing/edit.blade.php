@extends('admin.layouts.app')

@section('title', 'Landing Page – NIF Global Ghatkopar Admin')
@section('page_title', 'Landing Page')

@section('content')
@php
    $activeTab = request('tab', 'hero');
    if ($errors->any()) {
        $activeTab = old('active_tab', $activeTab);
    }
    if (!in_array($activeTab, ['hero', 'partners', 'programmes', 'mentors', 'seo'], true)) {
        $activeTab = 'hero';
    }
    $currentSlug = $landing?->slug ?: 'landing';
    $exposureText = implode("\n", $landing?->exposure_items ?? ['NEW YORK FASHION WEEK', 'LONDON FASHION WEEK', 'DUBAI FASHION WEEK', 'LAKMÉ FASHION WEEK']);
    $highlightsText = implode("\n", $landing?->highlights_items ?? []);
    $partners = $landing?->partners_items ?? [];
    $programmes = $landing?->programmes_items ?? [];
    $mentors = $landing?->mentors_items ?? [];
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="landingTabs" role="tablist">
    <button type="button" class="adm-tab-btn {{ $activeTab === 'hero' ? 'is-active' : '' }}" data-tab="hero" role="tab">
        Hero &amp; Enquiry Form
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'partners' ? 'is-active' : '' }}" data-tab="partners" role="tab">
        Partners &amp; Highlights
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'programmes' ? 'is-active' : '' }}" data-tab="programmes" role="tab">
        Programmes
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'mentors' ? 'is-active' : '' }}" data-tab="mentors" role="tab">
        Mentors
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'seo' ? 'is-active' : '' }}" data-tab="seo" role="tab">
        SEO &amp; Page URL
    </button>
</div>

<form method="POST" action="{{ route('admin.landing.update') }}" enctype="multipart/form-data" class="adm-form">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" id="landingActiveTabInput" value="{{ $activeTab }}">

    <div class="adm-tab-pane {{ $activeTab === 'hero' ? 'is-active' : '' }}" id="tab-hero">
        <div class="adm-panel">
            <div class="adm-panel-head adm-panel-head-row">
                <div>
                    <h3>Landing Page Hero, Call Button &amp; Popup</h3>
                    <p>Landing page ka Hero text, Call Now number, Enquire Now form title aur auto-popup toggle manage karein.</p>
                </div>
                <a href="{{ url('/' . $currentSlug) }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View /{{ $currentSlug }}</a>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="call_number">Header Call Number</label>
                    <input id="call_number" type="text" name="call_number" value="{{ old('call_number', $landing?->call_number ?? '+91 8433777788') }}" required>
                </div>
                <div class="adm-field">
                    <label for="form_title">Enquiry Card Heading</label>
                    <input id="form_title" type="text" name="form_title" value="{{ old('form_title', $landing?->form_title ?? 'Enquire Now') }}" required>
                </div>
                <div class="adm-field">
                    <label for="hero_eyebrow">Hero Eyebrow</label>
                    <input id="hero_eyebrow" type="text" name="hero_eyebrow" value="{{ old('hero_eyebrow', $landing?->hero_eyebrow ?? 'FASHION DESIGN | INTERIOR DESIGN') }}" required>
                </div>
                <div class="adm-field">
                    <label for="hero_title">Hero Heading (supports &lt;br&gt;)</label>
                    <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', $landing?->hero_title ?? 'Build a<br>Creative Career<br>in Design') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="hero_subtitle">Hero Subtitle</label>
                    <textarea id="hero_subtitle" name="hero_subtitle" rows="2" required>{{ old('hero_subtitle', $landing?->hero_subtitle ?? '') }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="hero_btn_text">Hero CTA Label</label>
                    <input id="hero_btn_text" type="text" name="hero_btn_text" value="{{ old('hero_btn_text', $landing?->hero_btn_text ?? 'Explore Programmes →') }}" required>
                </div>
                <div class="adm-field">
                    <label for="hero_btn_url">Hero CTA Link</label>
                    <input id="hero_btn_url" type="text" name="hero_btn_url" value="{{ old('hero_btn_url', $landing?->hero_btn_url ?? '#lp-programmes') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="hero_image_file">Hero Background Image (Optional Upload)</label>
                    @if(!empty($landing?->hero_image))
                        <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 320px;">
                            <img src="{{ asset($landing->hero_image) }}" alt="Landing Hero" style="width: 100%; height: 140px; object-fit: cover; border-radius: 8px;">
                        </div>
                    @endif
                    <input id="hero_image_file" type="file" name="hero_image_file" accept="image/*">
                </div>
            </div>

            <div class="adm-form-actions adm-form-actions-between">
                <label class="adm-check">
                    <input type="checkbox" name="popup_enabled" value="1" @checked(old('popup_enabled', $landing?->popup_enabled ?? true))>
                    <span>Show Enquire Now Popup on Page Load</span>
                </label>
                <button type="submit" class="adm-btn">Save Landing Settings</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'partners' ? 'is-active' : '' }}" id="tab-partners">
        <div class="adm-panel" style="margin-bottom: 18px;">
            <div class="adm-panel-head">
                <div>
                    <h3>Global Exposure &amp; Partners</h3>
                    <p>Fashion Weeks strip aur Partners &amp; Associations badges manage karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="exposure_tagline">Exposure Strip Tagline</label>
                    <textarea id="exposure_tagline" name="exposure_tagline" rows="2" required>{{ old('exposure_tagline', $landing?->exposure_tagline ?? '') }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="exposure_lines">Fashion Weeks (1 per line)</label>
                    <textarea id="exposure_lines" name="exposure_lines" rows="4">{{ old('exposure_lines', $exposureText) }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="partners_heading">Partners Section Heading</label>
                    <input id="partners_heading" type="text" name="partners_heading" value="{{ old('partners_heading', $landing?->partners_heading ?? 'Our Partners & Associations') }}" required>
                </div>
            </div>
            <div class="adm-form-grid" style="margin-top: 12px;">
                @for($i = 0; $i < max(count($partners), 7); $i++)
                    <div class="adm-field">
                        <label>Partner {{ $i + 1 }} Title</label>
                        <input type="text" name="partner_titles[]" value="{{ old('partner_titles.' . $i, $partners[$i]['title'] ?? '') }}" placeholder="e.g. NSDC & Govt. of Maharashtra">
                    </div>
                    <div class="adm-field">
                        <label>Partner {{ $i + 1 }} Subtitle</label>
                        <input type="text" name="partner_subtitles[]" value="{{ old('partner_subtitles.' . $i, $partners[$i]['subtitle'] ?? '') }}" placeholder="e.g. Skill India Approved & Affiliated">
                    </div>
                @endfor
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Campus Highlights (8 Feature Strip)</h3>
                    <p>Har line ek highlight item banegi (e.g. 100% Placement Assistance).</p>
                </div>
            </div>
            <div class="adm-field">
                <label for="highlights_lines">Highlights (1 per line)</label>
                <textarea id="highlights_lines" name="highlights_lines" rows="8">{{ old('highlights_lines', $highlightsText) }}</textarea>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Partners &amp; Highlights</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'programmes' ? 'is-active' : '' }}" id="tab-programmes">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Programmes at NIF (Landing Cards)</h3>
                    <p>Landing page ke Programmes section heading aur cards manage karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="programmes_heading">Section Heading (supports &lt;em&gt;)</label>
                    <input id="programmes_heading" type="text" name="programmes_heading" value="{{ old('programmes_heading', $landing?->programmes_heading ?? 'Programmes <em>at NIF</em>') }}" required>
                </div>
                <div class="adm-field">
                    <label for="programmes_subtitle">Section Subtitle</label>
                    <input id="programmes_subtitle" type="text" name="programmes_subtitle" value="{{ old('programmes_subtitle', $landing?->programmes_subtitle ?? '') }}" required>
                </div>
            </div>

            <div style="margin-top: 16px; display: grid; gap: 14px;">
                @for($i = 0; $i < max(count($programmes), 6); $i++)
                    <div class="adm-form-grid" style="padding: 14px; border: 1px solid #ecd9d4; border-radius: 10px; background: #fffaf8;">
                        <div class="adm-field">
                            <label>Card {{ $i + 1 }} Title</label>
                            <input type="text" name="prog_titles[]" value="{{ old('prog_titles.' . $i, $programmes[$i]['title'] ?? '') }}" placeholder="e.g. Design Programme">
                        </div>
                        <div class="adm-field">
                            <label>Duration / Info</label>
                            <input type="text" name="prog_durations[]" value="{{ old('prog_durations.' . $i, $programmes[$i]['duration'] ?? '') }}" placeholder="e.g. Duration: 4 Years | Undergraduate">
                        </div>
                        <div class="adm-field adm-col-2">
                            <label>Link URL</label>
                            <input type="text" name="prog_urls[]" value="{{ old('prog_urls.' . $i, $programmes[$i]['url'] ?? '/programmes') }}" placeholder="/programmes">
                        </div>
                    </div>
                @endfor
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Programmes</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'mentors' ? 'is-active' : '' }}" id="tab-mentors">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Celebrity Mentors (Landing Section)</h3>
                    <p>Landing page par dikhne wale mentors aur unki photos yahan se update karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="mentors_eyebrow">Section Eyebrow</label>
                    <input id="mentors_eyebrow" type="text" name="mentors_eyebrow" value="{{ old('mentors_eyebrow', $landing?->mentors_eyebrow ?? 'OUR CELEBRITY MENTORS') }}" required>
                </div>
                <div class="adm-field">
                    <label for="mentors_heading">Section Heading (supports &lt;br&gt; &amp; &lt;em&gt;)</label>
                    <input id="mentors_heading" type="text" name="mentors_heading" value="{{ old('mentors_heading', $landing?->mentors_heading ?? 'Learn from<br><em>Industry Experts</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="mentors_subtitle">Section Subtitle</label>
                    <textarea id="mentors_subtitle" name="mentors_subtitle" rows="2" required>{{ old('mentors_subtitle', $landing?->mentors_subtitle ?? '') }}</textarea>
                </div>
            </div>

            <div style="margin-top: 16px; display: grid; gap: 14px;">
                @for($i = 0; $i < max(count($mentors), 6); $i++)
                    @php($mImg = $mentors[$i]['image'] ?? '')
                    <div class="adm-form-grid" style="padding: 14px; border: 1px solid #ecd9d4; border-radius: 10px; background: #fffaf8;">
                        <div class="adm-field">
                            <label>Mentor {{ $i + 1 }} Name</label>
                            <input type="text" name="mentor_names[]" value="{{ old('mentor_names.' . $i, $mentors[$i]['name'] ?? '') }}">
                        </div>
                        <div class="adm-field">
                            <label>Role</label>
                            <input type="text" name="mentor_roles[]" value="{{ old('mentor_roles.' . $i, $mentors[$i]['role'] ?? '') }}">
                        </div>
                        <div class="adm-field adm-col-2">
                            <label>Photo (Optional Upload)</label>
                            <input type="hidden" name="mentor_images[]" value="{{ $mImg }}">
                            @if($mImg)
                                <div style="margin-bottom: 8px;">
                                    <img src="{{ asset($mImg) }}" alt="{{ $mentors[$i]['name'] ?? 'Mentor' }}" class="adm-table-thumb">
                                </div>
                            @endif
                            <input type="file" name="mentor_files[{{ $i }}]" accept="image/*">
                        </div>
                    </div>
                @endfor
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Mentors</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'seo' ? 'is-active' : '' }}" id="tab-seo">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Landing Page SEO &amp; URL</h3>
                    <p>Landing page ka SEO-friendly URL slug, Meta Title, Meta Description aur Keywords set karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="slug">Page URL Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $currentSlug) }}" required>
                    <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/' . $currentSlug) }}</small>
                </div>
                <div class="adm-field">
                    <label for="meta_title">SEO Meta Title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $landing?->meta_title ?? '') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_description">SEO Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $landing?->meta_description ?? '') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_keywords">SEO Meta Keywords</label>
                    <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $landing?->meta_keywords ?? '') }}" placeholder="e.g. NIF Global Admissions, Fashion Design Mumbai">
                </div>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save SEO &amp; URL</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#landingTabs .adm-tab-btn');
    var panes = document.querySelectorAll('.adm-tab-pane');
    var hiddenTab = document.getElementById('landingActiveTabInput');
    if (!tabs.length) return;

    function activate(name) {
        tabs.forEach(function (btn) {
            var active = btn.dataset.tab === name;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panes.forEach(function (pane) {
            pane.classList.toggle('is-active', pane.id === 'tab-' + name);
        });
        if (hiddenTab) {
            hiddenTab.value = name;
        }
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activate(btn.dataset.tab);
        });
    });
})();
</script>
@endsection
