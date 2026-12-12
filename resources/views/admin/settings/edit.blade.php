@extends('admin.layouts.app')

@section('title', 'Site Settings – NIF Global Ghatkopar Admin')
@section('page_title', 'Site Settings')

@section('content')
@php
    $activeTab = request('tab', 'general');
    if ($errors->any()) {
        $activeTab = old('active_tab', $activeTab);
    }
    if (!in_array($activeTab, ['general', 'contact-details', 'contact-seo'], true)) {
        $activeTab = 'general';
    }
    $contactSlug = $settings['contact_slug'] ?? 'contact';
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="settingsTabs" role="tablist">
    <button type="button" class="adm-tab-btn {{ $activeTab === 'general' ? 'is-active' : '' }}" data-tab="general" role="tab" aria-selected="{{ $activeTab === 'general' ? 'true' : 'false' }}">
        Branding, Stats &amp; Home SEO
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'contact-details' ? 'is-active' : '' }}" data-tab="contact-details" role="tab" aria-selected="{{ $activeTab === 'contact-details' ? 'true' : 'false' }}">
        Contact Details
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'contact-seo' ? 'is-active' : '' }}" data-tab="contact-seo" role="tab" aria-selected="{{ $activeTab === 'contact-seo' ? 'true' : 'false' }}">
        Contact Page &amp; SEO
    </button>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="adm-form">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" id="settingsActiveTabInput" value="{{ $activeTab }}">

    <div class="adm-tab-pane {{ $activeTab === 'general' ? 'is-active' : '' }}" id="tab-general">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Website Logo &amp; Favicon</h3>
                    <p>Header, Footer, Landing page aur Browser tab par dikhne wala Logo aur Favicon yahan se update karein.</p>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="site_logo_file">Website Logo</label>
                    <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 240px;">
                        <img src="{{ asset($settings['site_logo'] ?? 'images/nif-logo.jpg') }}" alt="Current Site Logo" style="height: 64px; width: auto; object-fit: contain;">
                    </div>
                    <input id="site_logo_file" type="file" name="site_logo_file" accept="image/*">
                </div>
                <div class="adm-field">
                    <label for="site_favicon_file">Favicon Icon</label>
                    <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 140px;">
                        <img src="{{ asset($settings['site_favicon'] ?? 'images/favicon.png') }}" alt="Current Favicon" style="height: 48px; width: 48px; object-fit: contain;">
                    </div>
                    <input id="site_favicon_file" type="file" name="site_favicon_file" accept=".png,.jpg,.jpeg,.webp,.ico,.svg,image/*">
                </div>
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Key Institute Stats (Global)</h3>
                    <p>Ye stats multiple pages par reuse ho sakte hain (Home, About, Why Us, Landing).</p>
                </div>
            </div>

            <div class="adm-stats-inputs">
                <div class="adm-field">
                    <label for="stat1_value">Stat 1 Value</label>
                    <input id="stat1_value" type="text" name="stat1_value" value="{{ old('stat1_value', $settings['stat1_value'] ?? '970+') }}" required>
                </div>
                <div class="adm-field">
                    <label for="stat1_label">Stat 1 Label</label>
                    <input id="stat1_label" type="text" name="stat1_label" value="{{ old('stat1_label', $settings['stat1_label'] ?? 'Students') }}" required>
                </div>
                <div class="adm-field">
                    <label for="stat2_value">Stat 2 Value</label>
                    <input id="stat2_value" type="text" name="stat2_value" value="{{ old('stat2_value', $settings['stat2_value'] ?? '94%') }}" required>
                </div>
                <div class="adm-field">
                    <label for="stat2_label">Stat 2 Label</label>
                    <input id="stat2_label" type="text" name="stat2_label" value="{{ old('stat2_label', $settings['stat2_label'] ?? 'Placement') }}" required>
                </div>
                <div class="adm-field">
                    <label for="stat3_value">Stat 3 Value</label>
                    <input id="stat3_value" type="text" name="stat3_value" value="{{ old('stat3_value', $settings['stat3_value'] ?? '97%') }}" required>
                </div>
                <div class="adm-field">
                    <label for="stat3_label">Stat 3 Label</label>
                    <input id="stat3_label" type="text" name="stat3_label" value="{{ old('stat3_label', $settings['stat3_label'] ?? 'Satisfaction') }}" required>
                </div>
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Home Page SEO</h3>
                    <p>Home page ka Meta Title, Meta Description aur Meta Keywords yahan se manage karein.</p>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field adm-col-2">
                    <label for="home_meta_title">Home Meta Title</label>
                    <input id="home_meta_title" type="text" name="home_meta_title" value="{{ old('home_meta_title', $settings['home_meta_title'] ?? 'NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai') }}" required>
                </div>

                <div class="adm-field adm-col-2">
                    <label for="home_meta_description">Home Meta Description</label>
                    <textarea id="home_meta_description" name="home_meta_description" rows="2" required>{{ old('home_meta_description', $settings['home_meta_description'] ?? 'NIF Global Ghatkopar – Premier Fashion Design, Interior Design, and Design & Retail Management Institute in Mumbai.') }}</textarea>
                </div>

                <div class="adm-field adm-col-2">
                    <label for="home_meta_keywords">Home Meta Keywords</label>
                    <input id="home_meta_keywords" type="text" name="home_meta_keywords" value="{{ old('home_meta_keywords', $settings['home_meta_keywords'] ?? '') }}" placeholder="e.g. Fashion Design Mumbai, Interior Design Mumbai">
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Settings</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'contact-details' ? 'is-active' : '' }}" id="tab-contact-details">
        <div class="adm-panel">
            <div class="adm-panel-head adm-panel-head-row">
                <div>
                    <h3>Campus Contact Details</h3>
                    <p>Contact page par dikhne wala Address, Phone Numbers, Email, Working Hours aur Google Map URL yahan update karein.</p>
                </div>
                <a href="{{ url('/' . $contactSlug) }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View /{{ $contactSlug }}</a>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field adm-col-2">
                    <label for="contact_address">Campus Address</label>
                    <textarea id="contact_address" name="contact_address" rows="3" required>{{ old('contact_address', $settings['contact_address'] ?? "311, 311A, 312, Sanghvi Square,\n3rd floor, M.G. Road, Near Metro Railway Station, Above HDFC Bank, Ghatkopar West, Mumbai, Maharashtra 400086.") }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="contact_phone_1">Primary Phone</label>
                    <input id="contact_phone_1" type="text" name="contact_phone_1" value="{{ old('contact_phone_1', $settings['contact_phone_1'] ?? '+91 8433-7777-88') }}" required>
                </div>
                <div class="adm-field">
                    <label for="contact_phone_2">Secondary Phone (Optional)</label>
                    <input id="contact_phone_2" type="text" name="contact_phone_2" value="{{ old('contact_phone_2', $settings['contact_phone_2'] ?? '+91 9326-5733-53') }}">
                </div>
                <div class="adm-field">
                    <label for="contact_email">Email Address</label>
                    <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? 'nifghatkopar6@gmail.com') }}" required>
                </div>
                <div class="adm-field">
                    <label for="contact_hours">Working Hours</label>
                    <input id="contact_hours" type="text" name="contact_hours" value="{{ old('contact_hours', $settings['contact_hours'] ?? 'Monday – Saturday, 9:00 AM – 6:00 PM') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="contact_map_url">Google Map Embed URL</label>
                    <input id="contact_map_url" type="text" name="contact_map_url" value="{{ old('contact_map_url', $settings['contact_map_url'] ?? 'https://maps.google.com/maps?q=NIF%20Global%20Ghatkopar%20Mumbai&z=15&output=embed') }}" required>
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Contact Details</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'contact-seo' ? 'is-active' : '' }}" id="tab-contact-seo">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Contact Page Content &amp; SEO</h3>
                    <p>Contact page ka URL slug, Meta Title, Meta Description, Keywords aur Hero text manage karein.</p>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="contact_slug">Contact Page URL Slug</label>
                    <input id="contact_slug" type="text" name="contact_slug" value="{{ old('contact_slug', $contactSlug) }}" required>
                    <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/' . $contactSlug) }}</small>
                </div>
                <div class="adm-field">
                    <label for="contact_eyebrow">Hero Eyebrow</label>
                    <input id="contact_eyebrow" type="text" name="contact_eyebrow" value="{{ old('contact_eyebrow', $settings['contact_eyebrow'] ?? 'CONTACT US') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="contact_title">Hero Heading (supports &lt;em&gt;)</label>
                    <input id="contact_title" type="text" name="contact_title" value="{{ old('contact_title', $settings['contact_title'] ?? '<em>Let’s Connect</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="contact_subtitle">Hero Subtitle</label>
                    <textarea id="contact_subtitle" name="contact_subtitle" rows="2" required>{{ old('contact_subtitle', $settings['contact_subtitle'] ?? 'Have a question, need guidance, or want to know more about our programmes? We’re here to help.') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="contact_meta_title">SEO Meta Title</label>
                    <input id="contact_meta_title" type="text" name="contact_meta_title" value="{{ old('contact_meta_title', $settings['contact_meta_title'] ?? 'Contact Us – NIF Global Ghatkopar') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="contact_meta_description">SEO Meta Description</label>
                    <textarea id="contact_meta_description" name="contact_meta_description" rows="2" required>{{ old('contact_meta_description', $settings['contact_meta_description'] ?? 'Get in touch with NIF Global Ghatkopar, Mumbai for Fashion Design, Interior Design & Design Management admissions and campus visits.') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="contact_meta_keywords">SEO Meta Keywords</label>
                    <input id="contact_meta_keywords" type="text" name="contact_meta_keywords" value="{{ old('contact_meta_keywords', $settings['contact_meta_keywords'] ?? '') }}" placeholder="e.g. Contact NIF Global Ghatkopar, Fashion Design Admission Mumbai">
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Contact SEO</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#settingsTabs .adm-tab-btn');
    var panes = document.querySelectorAll('.adm-tab-pane');
    var hiddenTab = document.getElementById('settingsActiveTabInput');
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
