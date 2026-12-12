@extends('admin.layouts.app')

@section('title', 'Hero Section – NIF Global Ghatkopar Admin')
@section('page_title', 'Hero Section & Slider')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Hero Content, CTAs &amp; Stats</h3>
            <p>Home page ke top hero banner ka text, buttons aur 3 stats yahan se update karein.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.hero.update') }}" class="adm-form">
        @csrf
        @method('PUT')

        <div class="adm-form-grid">
            <div class="adm-field adm-col-2">
                <label for="eyebrow">Eyebrow Tag</label>
                <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $hero?->eyebrow) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label for="heading">Main Heading</label>
                <input id="heading" type="text" name="heading" value="{{ old('heading', $hero?->heading) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label for="subtitle">Subtitle</label>
                <textarea id="subtitle" name="subtitle" rows="2" required>{{ old('subtitle', $hero?->subtitle) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="primary_cta_text">Primary Button Text</label>
                <input id="primary_cta_text" type="text" name="primary_cta_text" value="{{ old('primary_cta_text', $hero?->primary_cta_text) }}" required>
            </div>

            <div class="adm-field">
                <label for="primary_cta_url">Primary Button URL</label>
                <input id="primary_cta_url" type="text" name="primary_cta_url" value="{{ old('primary_cta_url', $hero?->primary_cta_url) }}" required>
            </div>

            <div class="adm-field">
                <label for="secondary_cta_text">Secondary Button Text</label>
                <input id="secondary_cta_text" type="text" name="secondary_cta_text" value="{{ old('secondary_cta_text', $hero?->secondary_cta_text) }}" required>
            </div>

            <div class="adm-field">
                <label for="secondary_cta_url">Secondary Button URL</label>
                <input id="secondary_cta_url" type="text" name="secondary_cta_url" value="{{ old('secondary_cta_url', $hero?->secondary_cta_url) }}" required>
            </div>
        </div>

        <div class="adm-stats-inputs">
            <div class="adm-field">
                <label for="stat1_value">Stat 1 Value</label>
                <input id="stat1_value" type="text" name="stat1_value" value="{{ old('stat1_value', $hero?->stat1_value) }}" required>
            </div>
            <div class="adm-field">
                <label for="stat1_label">Stat 1 Label</label>
                <input id="stat1_label" type="text" name="stat1_label" value="{{ old('stat1_label', $hero?->stat1_label) }}" required>
            </div>
            <div class="adm-field">
                <label for="stat2_value">Stat 2 Value</label>
                <input id="stat2_value" type="text" name="stat2_value" value="{{ old('stat2_value', $hero?->stat2_value) }}" required>
            </div>
            <div class="adm-field">
                <label for="stat2_label">Stat 2 Label</label>
                <input id="stat2_label" type="text" name="stat2_label" value="{{ old('stat2_label', $hero?->stat2_label) }}" required>
            </div>
            <div class="adm-field">
                <label for="stat3_value">Stat 3 Value</label>
                <input id="stat3_value" type="text" name="stat3_value" value="{{ old('stat3_value', $hero?->stat3_value) }}" required>
            </div>
            <div class="adm-field">
                <label for="stat3_label">Stat 3 Label</label>
                <input id="stat3_label" type="text" name="stat3_label" value="{{ old('stat3_label', $hero?->stat3_label) }}" required>
            </div>
        </div>

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save Hero Content</button>
        </div>
    </form>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Add New Hero Slide</h3>
            <p>Hero slider me naya mentor / highlight card add karein.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.hero.slides.store') }}" enctype="multipart/form-data" class="adm-form">
        @csrf
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="new_name">Name</label>
                <input id="new_name" type="text" name="name" placeholder="e.g. Manish Malhotra" required>
            </div>
            <div class="adm-field">
                <label for="new_role">Subtitle / Role</label>
                <input id="new_role" type="text" name="role" placeholder="e.g. Fashion Designer & Couturier" required>
            </div>
            <div class="adm-field">
                <label for="new_image">Image</label>
                <input id="new_image" type="file" name="image" accept="image/*" required class="adm-file-input">
            </div>
            <div class="adm-field">
                <label for="new_order">Sort Order</label>
                <input id="new_order" type="number" name="sort_order" value="{{ ($slides->max('sort_order') ?? 0) + 1 }}" min="0">
            </div>
        </div>
        <div class="adm-form-actions">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Active</span>
            </label>
            <button type="submit" class="adm-btn">Add Slide</button>
        </div>
    </form>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Hero Slides ({{ $slides->count() }})</h3>
            <p>Existing slides edit, reorder, active/inactive ya delete karein.</p>
        </div>
    </div>

    <div class="adm-slides-list">
        @forelse($slides as $slide)
            <div class="adm-slide-row">
                <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->name }}" class="adm-slide-thumb">

                <form method="POST" action="{{ route('admin.hero.slides.update', $slide) }}" enctype="multipart/form-data" class="adm-slide-form">
                    @csrf
                    @method('PUT')
                    <div class="adm-field">
                        <label>Name</label>
                        <input type="text" name="name" value="{{ $slide->name }}" required>
                    </div>
                    <div class="adm-field">
                        <label>Role</label>
                        <input type="text" name="role" value="{{ $slide->role }}" required>
                    </div>
                    <div class="adm-field">
                        <label>Order</label>
                        <input type="number" name="sort_order" value="{{ $slide->sort_order }}" min="0">
                    </div>
                    <div class="adm-field">
                        <label>Replace Image (optional)</label>
                        <input type="file" name="image" accept="image/*" class="adm-file-input">
                    </div>
                    <div class="adm-slide-btns">
                        <label class="adm-check">
                            <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                            <span>Active</span>
                        </label>
                        <button type="submit" class="adm-btn adm-btn-sm">Update</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.hero.slides.destroy', $slide) }}" onsubmit="return confirm('Delete this slide?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn-danger">Delete</button>
                </form>
            </div>
        @empty
            <p class="adm-empty">No hero slides added yet.</p>
        @endforelse
    </div>
</div>
@endsection
