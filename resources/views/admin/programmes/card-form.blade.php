@extends('admin.layouts.app')

@section('title', ($card ? 'Edit Programme Card' : 'Add Programme Card').' – NIF Global Ghatkopar Admin')
@section('page_title', $card ? 'Edit Programme Card' : 'Add New Programme Card')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $card ? 'Edit Card: '.$card->title : 'Create Programme Card' }}</h3>
            <p>{{ $card ? 'Card details ya image update karein.' : 'Naya specialisation card add karein.' }}</p>
        </div>
        <a href="{{ route('admin.programmes.edit') }}" class="adm-btn-outline">&larr; Back to Programmes</a>
    </div>

    <form method="POST" action="{{ $card ? route('admin.programmes.cards.update', $card) : route('admin.programmes.cards.store') }}" enctype="multipart/form-data" class="adm-form">
        @csrf
        @if($card)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $card?->title) }}" required>
            </div>
            <div class="adm-field">
                <label for="tag">Tag (for Programmes page)</label>
                <input id="tag" type="text" name="tag" value="{{ old('tag', $card?->tag) }}" placeholder="e.g. Fashion">
            </div>
            <div class="adm-field adm-col-2">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="2" required>{{ old('description', $card?->description) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="link_url">Link URL</label>
                <input id="link_url" type="text" name="link_url" value="{{ old('link_url', $card?->link_url ?? '#programme-details') }}" required>
            </div>
            <div class="adm-field">
                <label for="icon_key">Icon</label>
                <select id="icon_key" name="icon_key" style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dcc5c0; border-radius: 10px; font: inherit;">
                    @foreach(['fashion' => 'Fashion', 'interior' => 'Interior', 'management' => 'Management', 'beauty' => 'Beauty'] as $k => $label)
                        <option value="{{ $k }}" {{ old('icon_key', $card?->icon_key ?? 'fashion') === $k ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0">
            </div>
            <div class="adm-field">
                <label for="image">{{ $card ? 'Replace Image (optional)' : 'Card Image' }}</label>
                <input id="image" type="file" name="image" accept="image/*" {{ $card ? '' : 'required' }} class="adm-file-input">
            </div>

            @if($card)
                <div class="adm-field adm-col-2">
                    <label>Current Image</label>
                    <div class="adm-preview-box">
                        <img src="{{ asset($card->image_path) }}" alt="{{ $card->title }}">
                    </div>
                </div>
            @endif
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $card ? $card->is_active : true) ? 'checked' : '' }}>
                <span>Active</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.programmes.edit') }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $card ? 'Update Card' : 'Add Card' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
