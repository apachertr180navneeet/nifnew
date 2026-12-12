@extends('admin.layouts.app')

@section('title', 'Site Settings – NIF Global Ghatkopar Admin')
@section('page_title', 'Site Settings')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Key Institute Stats (Global)</h3>
            <p>Ye stats multiple pages par reuse ho sakte hain (Home, About, Why Us, Landing).</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="adm-form">
        @csrf
        @method('PUT')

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

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save Settings</button>
        </div>
    </form>
</div>
@endsection
