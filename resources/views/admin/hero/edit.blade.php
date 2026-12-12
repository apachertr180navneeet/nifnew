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
            <h3>Hero Content &amp; CTAs</h3>
            <p>Home page ke top hero banner ka text aur buttons yahan se update karein. Stats <a href="{{ route('admin.settings.edit') }}" style="color: var(--adm-red); font-weight: 600;">Site Settings</a> se manage hote hain.</p>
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

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save Hero Content</button>
        </div>
    </form>
</div>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Hero Slides ({{ $slides->count() }})</h3>
            <p>Slider cards list — naya slide add karne ke liye "+ Add Slide" par click karein, ya kisi slide ko edit/delete karein.</p>
        </div>
        <a href="{{ route('admin.hero.slides.create') }}" class="adm-btn adm-btn-sm">+ Add New Slide</a>
    </div>

    @if($slides->isEmpty())
        <p class="adm-empty">No hero slides added yet.</p>
    @else
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Role / Subtitle</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="adm-th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slides as $slide)
                        <tr>
                            <td>
                                <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->name }}" class="adm-table-thumb">
                            </td>
                            <td><strong>{{ $slide->name }}</strong></td>
                            <td>{{ $slide->role }}</td>
                            <td>{{ $slide->sort_order }}</td>
                            <td>
                                <span class="adm-badge {{ $slide->is_active ? 'is-live' : '' }}">
                                    {{ $slide->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <a href="{{ route('admin.hero.slides.edit', $slide) }}" class="adm-btn-outline">Edit</a>
                                    <form method="POST" action="{{ route('admin.hero.slides.destroy', $slide) }}" onsubmit="return confirm('Delete this slide?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
