@extends('admin.layouts.app')

@section('title', ($highlight ? 'Edit Highlight' : 'Add Highlight').' – NIF Global Ghatkopar Admin')
@section('page_title', $highlight ? 'Edit Highlight Card' : 'Add Highlight Card')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $highlight ? 'Edit Highlight: '.$highlight->title : 'Add New Highlight' }}</h3>
            <p>Why Us page ke Key Highlights section me card manage karein.</p>
        </div>
        <a href="{{ route('admin.why-us.edit') }}" class="adm-btn-outline">&larr; Back to Why Choose</a>
    </div>

    <form method="POST" action="{{ $highlight ? route('admin.why-us.highlights.update', $highlight) : route('admin.why-us.highlights.store') }}" enctype="multipart/form-data" class="adm-form">
        @csrf
        @if($highlight)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $highlight?->title) }}" required>
            </div>
            <div class="adm-field">
                <label for="icon_key">Icon</label>
                <select id="icon_key" name="icon_key" style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dcc5c0; border-radius: 10px; font: inherit;">
                    @foreach(['fashion' => 'Fashion Weeks', 'award' => 'Award / Govt', 'placement' => 'Placement', 'location' => 'Location', 'infra' => 'Infrastructure', 'collab' => 'Collaborations'] as $k => $label)
                        <option value="{{ $k }}" {{ old('icon_key', $highlight?->icon_key ?? 'fashion') === $k ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field adm-col-2">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="2" required>{{ old('description', $highlight?->description) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0">
            </div>
            <div class="adm-field">
                <label for="image">{{ $highlight ? 'Replace Image (optional)' : 'Card Image' }}</label>
                <input id="image" type="file" name="image" accept="image/*" {{ $highlight ? '' : 'required' }} class="adm-file-input">
            </div>

            @if($highlight)
                <div class="adm-field adm-col-2">
                    <label>Current Image</label>
                    <div class="adm-preview-box">
                        <img src="{{ asset($highlight->image_path) }}" alt="{{ $highlight->title }}">
                    </div>
                </div>
            @endif
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $highlight ? $highlight->is_active : true) ? 'checked' : '' }}>
                <span>Active</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.why-us.edit') }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $highlight ? 'Update Highlight' : 'Add Highlight' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
