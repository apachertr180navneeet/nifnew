@extends('admin.layouts.app')

@section('title', 'Mentors – NIF Global Ghatkopar Admin')
@section('page_title', 'Mentors')

@section('content')
@php
    $activeTab = request('tab', 'mentors');
    if ($errors->any()) {
        $activeTab = old('active_tab', $activeTab);
    }
    if (!in_array($activeTab, ['mentors', 'content'], true)) {
        $activeTab = 'mentors';
    }
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="mentorsTabs" role="tablist">
    <button type="button" class="adm-tab-btn {{ $activeTab === 'mentors' ? 'is-active' : '' }}" data-tab="mentors" role="tab" aria-selected="{{ $activeTab === 'mentors' ? 'true' : 'false' }}">
        Mentor Cards <span class="adm-tab-count">{{ $mentors->count() }}</span>
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'content' ? 'is-active' : '' }}" data-tab="content" role="tab" aria-selected="{{ $activeTab === 'content' ? 'true' : 'false' }}">
        Section Content
    </button>
</div>

<div class="adm-tab-pane {{ $activeTab === 'mentors' ? 'is-active' : '' }}" id="tab-mentors">
    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Home Page — Mentors ({{ $mentors->count() }})</h3>
                <p>Home page par dikhne wale celebrity &amp; industry mentors add, edit ya delete karein.</p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="{{ url('/#mentors') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View on Home</a>
                <a href="{{ route('admin.mentors.create') }}" class="adm-btn adm-btn-sm">+ Add Mentor</a>
            </div>
        </div>

        @if($mentors->isEmpty())
            <p class="adm-empty">No mentors added yet.</p>
        @else
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Role / Designation</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="adm-th-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mentors as $mentor)
                            <tr>
                                <td><img src="{{ asset($mentor->image_path) }}" alt="{{ $mentor->name }}" class="adm-table-thumb"></td>
                                <td><strong>{{ $mentor->name }}</strong></td>
                                <td>{{ $mentor->role }}</td>
                                <td>{{ $mentor->sort_order }}</td>
                                <td>
                                    <span class="adm-badge {{ $mentor->is_active ? 'is-live' : '' }}">
                                        {{ $mentor->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.mentors.items.edit', $mentor) }}" class="adm-btn-outline">Edit</a>
                                        <form method="POST" action="{{ route('admin.mentors.items.destroy', $mentor) }}" onsubmit="return confirm('Delete this mentor?');">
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

<form method="POST" action="{{ route('admin.mentors.update') }}" class="adm-form">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" value="content">

    <div class="adm-tab-pane {{ $activeTab === 'content' ? 'is-active' : '' }}" id="tab-content">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Mentors Section — Intro &amp; Highlights</h3>
                    <p>Home page ke "#mentors" section ka eyebrow, heading, description, 3 icons text aur button manage karein.</p>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="eyebrow">Eyebrow</label>
                    <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $mentorSetting?->eyebrow ?? 'Our Mentors') }}" required>
                </div>
                <div class="adm-field">
                    <label for="heading">Heading (supports &lt;br&gt; &amp; &lt;em&gt;)</label>
                    <input id="heading" type="text" name="heading" value="{{ old('heading', $mentorSetting?->heading ?? 'Mentors At <br>NIF Global <br><em>Ghatkopar</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" required>{{ old('description', $mentorSetting?->description ?? '') }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="highlight_1">Highlight 1</label>
                    <input id="highlight_1" type="text" name="highlight_1" value="{{ old('highlight_1', $mentorSetting?->highlight_1 ?? 'Industry Experts') }}" required>
                </div>
                <div class="adm-field">
                    <label for="highlight_2">Highlight 2</label>
                    <input id="highlight_2" type="text" name="highlight_2" value="{{ old('highlight_2', $mentorSetting?->highlight_2 ?? 'Creative Leadership') }}" required>
                </div>
                <div class="adm-field">
                    <label for="highlight_3">Highlight 3</label>
                    <input id="highlight_3" type="text" name="highlight_3" value="{{ old('highlight_3', $mentorSetting?->highlight_3 ?? 'Global Exposure') }}" required>
                </div>
                <div class="adm-field">
                    <label for="cta_text">CTA Button Label</label>
                    <input id="cta_text" type="text" name="cta_text" value="{{ old('cta_text', $mentorSetting?->cta_text ?? 'Meet Our Mentors') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="cta_url">CTA Button Link</label>
                    <input id="cta_url" type="text" name="cta_url" value="{{ old('cta_url', $mentorSetting?->cta_url ?? '#mentor-portraits') }}" required>
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Section Content</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#mentorsTabs .adm-tab-btn');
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
