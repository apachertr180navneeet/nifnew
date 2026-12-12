@extends('admin.layouts.app')

@section('title', ($director ? 'Edit Director' : 'Add Director').' – NIF Global Ghatkopar Admin')
@section('page_title', $director ? 'Edit Director' : 'Add New Director')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $director ? 'Edit Director: '.$director->name : 'Add New Director' }}</h3>
            <p>{{ $director ? 'Director details ya photo update karein.' : 'About page ke liye naya director card add karein.' }}</p>
        </div>
        <a href="{{ route('admin.about.edit') }}" class="adm-btn-outline">&larr; Back to About</a>
    </div>

    <form method="POST" action="{{ $director ? route('admin.about.directors.update', $director) : route('admin.about.directors.store') }}" enctype="multipart/form-data" class="adm-form">
        @csrf
        @if($director)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $director?->name) }}" required>
            </div>
            <div class="adm-field">
                <label for="role">Role</label>
                <input id="role" type="text" name="role" value="{{ old('role', $director?->role ?? 'Director') }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="bio">Message / Bio</label>
                <textarea id="bio" name="bio" rows="3" required>{{ old('bio', $director?->bio) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0">
            </div>
            <div class="adm-field">
                <label for="image">{{ $director ? 'Replace Photo (optional)' : 'Photo' }}</label>
                <input id="image" type="file" name="image" accept="image/*" {{ $director ? '' : 'required' }} class="adm-file-input">
            </div>

            @if($director)
                <div class="adm-field adm-col-2">
                    <label>Current Photo</label>
                    <div class="adm-preview-box">
                        <img src="{{ asset($director->image_path) }}" alt="{{ $director->name }}" id="dirPreviewImg">
                    </div>
                </div>
            @endif
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $director ? $director->is_active : true) ? 'checked' : '' }}>
                <span>Active</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.about.edit') }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $director ? 'Update Director' : 'Add Director' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
