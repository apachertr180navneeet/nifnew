@extends('admin.layouts.app')

@section('title', ($faq->exists ? 'Edit FAQ' : 'Add FAQ') . ' – NIF Global Ghatkopar Admin')
@section('page_title', $faq->exists ? 'Edit FAQ' : 'Add FAQ')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel adm-panel-narrow">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>{{ $faq->exists ? 'Edit FAQ' : 'Add New FAQ' }}</h3>
            <p>Question, detailed answer aur display order set karein.</p>
        </div>
        <a href="{{ route('admin.faqs.index', ['tab' => 'items']) }}" class="adm-btn-outline">&larr; Back to FAQs</a>
    </div>

    <form method="POST"
          action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
          class="adm-form">
        @csrf
        @if($faq->exists)
            @method('PUT')
        @endif

        <div class="adm-form-grid">
            <div class="adm-field adm-col-2">
                <label for="question">Question</label>
                <input id="question" type="text" name="question" value="{{ old('question', $faq->question) }}" placeholder="e.g. Is NIF Global Ghatkopar a recognised design institute in Mumbai?" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" rows="4" required placeholder="Write clear, helpful answer...">{{ old('answer', $faq->answer) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $faq->sort_order) }}" required>
            </div>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->exists ? $faq->is_active : true))>
                <span>Active</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.faqs.index', ['tab' => 'items']) }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $faq->exists ? 'Update FAQ' : 'Add FAQ' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
