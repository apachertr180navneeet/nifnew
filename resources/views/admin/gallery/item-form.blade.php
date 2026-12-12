@extends('admin.layouts.app')

@section('title', ($item->exists ? 'Edit Gallery Photo' : 'Add Gallery Photo') . ' – NIF Global Ghatkopar Admin')
@section('page_title', $item->exists ? 'Edit Gallery Photo' : 'Add Gallery Photo')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $item->exists ? 'Edit Photo: ' . $item->title : 'Add New Gallery Photo' }}</h3>
            <p>Campus photo upload karein, category select karein aur Home showcase toggle set karein.</p>
        </div>
        <a href="{{ route('admin.gallery.edit', ['tab' => 'items']) }}" class="adm-btn-outline">&larr; Back to Gallery</a>
    </div>

    <form method="POST"
          action="{{ $item->exists ? route('admin.gallery.items.update', $item) : route('admin.gallery.items.store') }}"
          enctype="multipart/form-data"
          class="adm-form">
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="category">Category</label>
                <select id="category" name="category" required style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dcc5c0; border-radius: 10px; font: inherit;">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', $item->category) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $item->sort_order) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="title">Photo Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" placeholder="e.g. Fashion Showcase" required>
            </div>
            <div class="adm-field">
                <label for="subtitle">Subtitle / Caption</label>
                <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $item->subtitle) }}" placeholder="e.g. Runway &amp; Design Presentation">
            </div>
            <div class="adm-field">
                <label for="alt_text">Image Alt Text (SEO)</label>
                <input id="alt_text" type="text" name="alt_text" value="{{ old('alt_text', $item->alt_text) }}" placeholder="Defaults to Photo Title">
            </div>
            <div class="adm-field adm-col-2">
                <label for="image_file">{{ $item->exists ? 'Replace Photo (Optional)' : 'Upload Photo' }}</label>
                @if($item->exists && $item->image_path)
                    <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 260px;">
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
                    </div>
                @endif
                <input id="image_file" type="file" name="image_file" accept="image/*" {{ $item->exists ? '' : 'required' }}>
            </div>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center;">
                <label class="adm-check">
                    <input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $item->show_on_home))>
                    <span>Feature on Home Page</span>
                </label>
                <label class="adm-check">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))>
                    <span>Active</span>
                </label>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.gallery.edit', ['tab' => 'items']) }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $item->exists ? 'Update Photo' : 'Add Photo' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
