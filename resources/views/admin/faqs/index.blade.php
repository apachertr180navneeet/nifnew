@extends('admin.layouts.app')

@section('title', 'FAQs – NIF Global Ghatkopar Admin')
@section('page_title', 'FAQs')

@section('content')
@php
    $activeTab = request('tab', 'items');
    if ($errors->any()) {
        $activeTab = old('active_tab', $activeTab);
    }
    if (!in_array($activeTab, ['items', 'content'], true)) {
        $activeTab = 'items';
    }
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="faqTabs" role="tablist">
    <button type="button" class="adm-tab-btn {{ $activeTab === 'items' ? 'is-active' : '' }}" data-tab="items" role="tab" aria-selected="{{ $activeTab === 'items' ? 'true' : 'false' }}">
        All FAQs <span class="adm-tab-count">{{ $faqs->count() }}</span>
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'content' ? 'is-active' : '' }}" data-tab="content" role="tab" aria-selected="{{ $activeTab === 'content' ? 'true' : 'false' }}">
        Section Header
    </button>
</div>

<div class="adm-tab-pane {{ $activeTab === 'items' ? 'is-active' : '' }}" id="tab-items">
    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Frequently Asked Questions ({{ $faqs->count() }})</h3>
                <p>Home page ke "#faqs" section me dikhne wale saare questions &amp; answers yahan se add, edit ya delete karein.</p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="{{ url('/#faqs') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View on Home</a>
                <a href="{{ route('admin.faqs.create') }}" class="adm-btn adm-btn-sm">+ Add FAQ</a>
            </div>
        </div>

        @if($faqs->isEmpty())
            <p class="adm-empty">No FAQs added yet.</p>
        @else
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Question &amp; Answer</th>
                            <th>Status</th>
                            <th class="adm-th-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $faq)
                            <tr>
                                <td>{{ $faq->sort_order }}</td>
                                <td>
                                    <strong>{{ $faq->question }}</strong>
                                    <div style="color: var(--adm-mute); font-size: .82rem; margin-top: 3px; max-width: 580px;">
                                        {{ \Illuminate\Support\Str::limit($faq->answer, 140) }}
                                    </div>
                                </td>
                                <td>
                                    <span class="adm-badge {{ $faq->is_active ? 'is-live' : '' }}">
                                        {{ $faq->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="adm-btn-outline">Edit</a>
                                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Delete this FAQ?');">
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
</div>

<form method="POST" action="{{ route('admin.faqs.section') }}" class="adm-form">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" value="content">

    <div class="adm-tab-pane {{ $activeTab === 'content' ? 'is-active' : '' }}" id="tab-content">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>FAQ Section Heading</h3>
                    <p>Home page ke "#faqs" section ka eyebrow, heading aur subtitle manage karein.</p>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="faq_eyebrow">Eyebrow</label>
                    <input id="faq_eyebrow" type="text" name="faq_eyebrow" value="{{ old('faq_eyebrow', $settings['faq_eyebrow'] ?? 'FAQS') }}" required>
                </div>
                <div class="adm-field">
                    <label for="faq_heading">Heading (supports &lt;br&gt; &amp; &lt;em&gt;)</label>
                    <input id="faq_heading" type="text" name="faq_heading" value="{{ old('faq_heading', $settings['faq_heading'] ?? 'Frequently<br><em>Asked Questions</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="faq_subtitle">Subtitle</label>
                    <textarea id="faq_subtitle" name="faq_subtitle" rows="2" required>{{ old('faq_subtitle', $settings['faq_subtitle'] ?? 'Find quick answers to the most common questions about NIF Global, Ghatkopar.') }}</textarea>
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Section Header</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#faqTabs .adm-tab-btn');
    var panes = document.querySelectorAll('.adm-tab-pane');
    if (!tabs.length) return;

    function activate(name) {
        tabs.forEach(function (btn) {
            var active = btn.dataset.tab === name;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panes.forEach(function (pane) {
            pane.classList.toggle('is-active', pane.id === 'tab-' + name);
        });
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activate(btn.dataset.tab);
        });
    });
})();
</script>
@endsection
