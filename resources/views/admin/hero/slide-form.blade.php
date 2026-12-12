@extends('admin.layouts.app')

@section('title', ($slide ? 'Edit Hero Slide' : 'Add Hero Slide').' – NIF Global Ghatkopar Admin')
@section('page_title', $slide ? 'Edit Hero Slide' : 'Add New Hero Slide')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $slide ? 'Edit Slide: '.$slide->name : 'Create New Hero Slide' }}</h3>
            <p>{{ $slide ? 'Slide details ya image update karein.' : 'Hero slider ke liye naya card add karein.' }}</p>
        </div>
        <a href="{{ route('admin.hero.edit') }}" class="adm-btn-outline">&larr; Back to Hero</a>
    </div>

    <form method="POST" action="{{ $slide ? route('admin.hero.slides.update', $slide) : route('admin.hero.slides.store') }}" enctype="multipart/form-data" class="adm-form">
        @csrf
        @if($slide)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $slide?->name) }}" placeholder="e.g. Manish Malhotra" required>
            </div>

            <div class="adm-field">
                <label for="role">Role / Subtitle</label>
                <input id="role" type="text" name="role" value="{{ old('role', $slide?->role) }}" placeholder="e.g. Fashion Designer & Couturier" required>
            </div>

            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0">
            </div>

            <div class="adm-field">
                <label for="image">{{ $slide ? 'Replace Image (optional)' : 'Slide Image' }}</label>
                <input id="image" type="file" name="image" accept="image/*" {{ $slide ? '' : 'required' }} class="adm-file-input">
            </div>

            @if($slide)
                <div class="adm-field adm-col-2">
                    <label>Current Image</label>
                    <div class="adm-preview-box">
                        <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->name }}" id="slidePreviewImg">
                    </div>
                </div>
            @else
                <div class="adm-field adm-col-2" id="slidePreviewWrap" style="display: none;">
                    <label>Preview</label>
                    <div class="adm-preview-box">
                        <img src="" alt="Preview" id="slidePreviewImg">
                    </div>
                </div>
            @endif
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slide ? $slide->is_active : true) ? 'checked' : '' }}>
                <span>Active (Show on Home Page)</span>
            </label>

            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.hero.edit') }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $slide ? 'Update Slide' : 'Add Slide' }}</button>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    var input = document.getElementById('image');
    var img = document.getElementById('slidePreviewImg');
    var wrap = document.getElementById('slidePreviewWrap');
    if (!input || !img) return;
    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) return;
        img.src = URL.createObjectURL(file);
        if (wrap) wrap.style.display = 'block';
    });
})();
</script>
@endsection
