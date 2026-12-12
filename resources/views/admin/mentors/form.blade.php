@extends('admin.layouts.app')

@section('title', ($mentor->exists ? 'Edit Mentor' : 'Add Mentor') . ' – NIF Global Ghatkopar Admin')
@section('page_title', $mentor->exists ? 'Edit Mentor' : 'Add Mentor')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $mentor->exists ? 'Edit Mentor: ' . $mentor->name : 'Add New Mentor' }}</h3>
            <p>Mentor ka naam, role aur portrait image upload karein.</p>
        </div>
        <a href="{{ route('admin.mentors.edit', ['tab' => 'mentors']) }}" class="adm-btn-outline">&larr; Back to Mentors</a>
    </div>

    <form method="POST"
          action="{{ $mentor->exists ? route('admin.mentors.items.update', $mentor) : route('admin.mentors.store') }}"
          enctype="multipart/form-data"
          class="adm-form">
        @csrf
        @if($mentor->exists)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="name">Mentor Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $mentor->name) }}" placeholder="e.g. Manish Malhotra" required>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $mentor->sort_order) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="role">Role / Designation</label>
                <input id="role" type="text" name="role" value="{{ old('role', $mentor->role) }}" placeholder="e.g. Fashion Designer & Couturier" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="image_file">{{ $mentor->exists ? 'Replace Portrait (Optional)' : 'Upload Portrait' }}</label>
                @if($mentor->exists && $mentor->image_path)
                    <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 240px;">
                        <img src="{{ asset($mentor->image_path) }}" alt="{{ $mentor->name }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
                    </div>
                @endif
                <input id="image_file" type="file" name="image_file" accept="image/*" {{ $mentor->exists ? '' : 'required' }}>
            </div>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $mentor->exists ? $mentor->is_active : true))>
                <span>Active</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.mentors.edit', ['tab' => 'mentors']) }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $mentor->exists ? 'Update Mentor' : 'Add Mentor' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
