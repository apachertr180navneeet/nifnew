@extends('admin.layouts.app')

@section('title', ($course ? 'Edit Course' : 'Add Course').' – NIF Global Ghatkopar Admin')
@section('page_title', $course ? 'Edit Programme Course' : 'Add Programme Course')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $course ? 'Edit Course: '.$course->title : 'Add New Course Row' }}</h3>
            <p>Programmes table me course aur eligibility row manage karein.</p>
        </div>
        <a href="{{ route('admin.programmes.edit') }}" class="adm-btn-outline">&larr; Back to Programmes</a>
    </div>

    <form method="POST" action="{{ $course ? route('admin.programmes.courses.update', $course) : route('admin.programmes.courses.store') }}" class="adm-form">
        @csrf
        @if($course)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="category">Category Tab</label>
                <select id="category" name="category" style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dcc5c0; border-radius: 10px; font: inherit;">
                    <option value="fashion" {{ old('category', $course?->category ?? 'fashion') === 'fashion' ? 'selected' : '' }}>Fashion Design</option>
                    <option value="interior" {{ old('category', $course?->category ?? 'fashion') === 'interior' ? 'selected' : '' }}>Interior Design</option>
                </select>
            </div>
            <div class="adm-field">
                <label for="group_type">Group</label>
                <select id="group_type" name="group_type" style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dcc5c0; border-radius: 10px; font: inherit;">
                    <option value="certificate" {{ old('group_type', $course?->group_type ?? 'certificate') === 'certificate' ? 'selected' : '' }}>Certificate Programmes</option>
                    <option value="degree" {{ old('group_type', $course?->group_type ?? 'certificate') === 'degree' ? 'selected' : '' }}>Degree Programmes</option>
                </select>
            </div>
            <div class="adm-field adm-col-2">
                <label for="title">Programme Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $course?->title) }}" placeholder="e.g. 4 Year Super Specialization Program" required>
            </div>
            <div class="adm-field">
                <label for="eligibility">Eligibility</label>
                <input id="eligibility" type="text" name="eligibility" value="{{ old('eligibility', $course?->eligibility ?? 'Class 10th or equivalent') }}" required>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0">
            </div>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $course ? $course->is_active : true) ? 'checked' : '' }}>
                <span>Active</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.programmes.edit') }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $course ? 'Update Course' : 'Add Course' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
