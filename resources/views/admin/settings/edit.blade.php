@extends('admin.layouts.app')

@section('title', 'Site Settings – NIF Global Ghatkopar Admin')
@section('page_title', 'Site Settings')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" class="adm-form">
    @csrf
    @method('PUT')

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
</form>
@endsection
