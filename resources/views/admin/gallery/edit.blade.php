@extends('admin.layouts.app')

@section('title', 'Gallery – NIF Global Ghatkopar Admin')
@section('page_title', 'Gallery & Home Showcase')

@section('content')
@php
    $activeTab = request('tab', 'items');
    if ($errors->any()) {
        $activeTab = old('active_tab', $activeTab);
    }
    if (!in_array($activeTab, ['items', 'content', 'seo'], true)) {
        $activeTab = 'items';
    }
    $currentSlug = $gallery?->slug ?: 'gallery';
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="galleryTabs" role="tablist">
    <button type="button" class="adm-tab-btn {{ $activeTab === 'items' ? 'is-active' : '' }}" data-tab="items" role="tab" aria-selected="{{ $activeTab === 'items' ? 'true' : 'false' }}">
        Gallery Photos <span class="adm-tab-count">{{ $items->count() }}</span>
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'content' ? 'is-active' : '' }}" data-tab="content" role="tab" aria-selected="{{ $activeTab === 'content' ? 'true' : 'false' }}">
        Page Content &amp; Hero
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'seo' ? 'is-active' : '' }}" data-tab="seo" role="tab" aria-selected="{{ $activeTab === 'seo' ? 'true' : 'false' }}">
        SEO &amp; Page URL
    </button>
</div>

<div class="adm-tab-pane {{ $activeTab === 'items' ? 'is-active' : '' }}" id="tab-items">
    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Gallery Photos ({{ $items->count() }})</h3>
                <p>Photos marked "On Home" appear in the Home page gallery showcase. All active photos appear on /{{ $currentSlug }}.</p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="{{ url('/' . $currentSlug) }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View /{{ $currentSlug }}</a>
                <a href="{{ route('admin.gallery.items.create') }}" class="adm-btn adm-btn-sm">+ Add Photo</a>
            </div>
        </div>

        @if($items->isEmpty())
            <p class="adm-empty">No gallery photos found yet.</p>
        @else
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Title &amp; Subtitle</th>
                            <th>Category</th>
                            <th>Home Showcase</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="adm-th-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td><img src="{{ asset($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="adm-table-thumb"></td>
                                <td>
                                    <strong>{{ $item->title }}</strong>
                                    @if($item->subtitle)
                                        <div style="color: var(--adm-mute); font-size: .8rem; margin-top: 2px;">{{ $item->subtitle }}</div>
                                    @endif
                                </td>
                                <td>{{ $categories[$item->category] ?? ucfirst($item->category) }}</td>
                                <td>
                                    <span class="adm-badge {{ $item->show_on_home ? 'is-live' : '' }}">
                                        {{ $item->show_on_home ? 'On Home' : 'Gallery Only' }}
                                    </span>
                                </td>
                                <td>{{ $item->sort_order }}</td>
                                <td>
                                    <span class="adm-badge {{ $item->is_active ? 'is-live' : '' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.gallery.items.edit', $item) }}" class="adm-btn-outline">Edit</a>
                                        <form method="POST" action="{{ route('admin.gallery.items.destroy', $item) }}" onsubmit="return confirm('Delete this gallery photo?');">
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

<form method="POST" action="{{ route('admin.gallery.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" id="galleryActiveTabInput" value="{{ $activeTab }}">

    <div class="adm-tab-pane {{ $activeTab === 'content' ? 'is-active' : '' }}" id="tab-content">
        <div class="adm-panel" style="margin-bottom: 18px;">
            <div class="adm-panel-head">
                <div>
                    <h3>Home Page — Gallery Section</h3>
                    <p>Home page ke "#gallery" section ka eyebrow, heading, subtitle aur button label manage karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="home_eyebrow">Home Eyebrow</label>
                    <input id="home_eyebrow" type="text" name="home_eyebrow" value="{{ old('home_eyebrow', $gallery?->home_eyebrow ?? 'GALLERY') }}" required>
                </div>
                <div class="adm-field">
                    <label for="home_btn_text">Home Button Label</label>
                    <input id="home_btn_text" type="text" name="home_btn_text" value="{{ old('home_btn_text', $gallery?->home_btn_text ?? 'View Full Gallery') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="home_title">Home Heading (supports &lt;em&gt;)</label>
                    <input id="home_title" type="text" name="home_title" value="{{ old('home_title', $gallery?->home_title ?? 'A Glimpse Into <em>Campus Life</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="home_subtitle">Home Subtitle</label>
                    <textarea id="home_subtitle" name="home_subtitle" rows="2" required>{{ old('home_subtitle', $gallery?->home_subtitle ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Gallery Page — Hero &amp; Grid Heading</h3>
                    <p>Full Gallery page ka hero banner, heading aur collage image update karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="page_eyebrow">Page Hero Eyebrow</label>
                    <input id="page_eyebrow" type="text" name="page_eyebrow" value="{{ old('page_eyebrow', $gallery?->page_eyebrow ?? 'GALLERY') }}" required>
                </div>
                <div class="adm-field">
                    <label for="page_title">Page Hero Title (supports &lt;br&gt; &amp; &lt;em&gt;)</label>
                    <input id="page_title" type="text" name="page_title" value="{{ old('page_title', $gallery?->page_title ?? 'A Glimpse into<br>Life at NIF Global<br><em>Ghatkopar</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="page_subtitle">Page Hero Subtitle</label>
                    <textarea id="page_subtitle" name="page_subtitle" rows="2" required>{{ old('page_subtitle', $gallery?->page_subtitle ?? '') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="section_title">Gallery Grid Heading</label>
                    <input id="section_title" type="text" name="section_title" value="{{ old('section_title', $gallery?->section_title ?? '') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="section_subtitle">Gallery Grid Subtitle</label>
                    <textarea id="section_subtitle" name="section_subtitle" rows="2" required>{{ old('section_subtitle', $gallery?->section_subtitle ?? '') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="page_hero_image_file">Gallery Hero Image (Optional Upload)</label>
                    @if(!empty($gallery?->page_hero_image))
                        <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 340px;">
                            <img src="{{ asset($gallery->page_hero_image) }}" alt="Gallery Hero" style="width: 100%; height: 140px; object-fit: contain; border-radius: 8px; background: #1a0a10;">
                        </div>
                    @endif
                    <input id="page_hero_image_file" type="file" name="page_hero_image_file" accept="image/*">
                </div>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Gallery Content</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane {{ $activeTab === 'seo' ? 'is-active' : '' }}" id="tab-seo">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Gallery Page SEO &amp; URL</h3>
                    <p>Gallery page ka SEO-friendly URL slug, Meta Title, Meta Description aur Keywords set karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="slug">Page URL Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $currentSlug) }}" required>
                    <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/' . $currentSlug) }}</small>
                </div>
                <div class="adm-field">
                    <label for="meta_title">SEO Meta Title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $gallery?->meta_title ?? '') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_description">SEO Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $gallery?->meta_description ?? '') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_keywords">SEO Meta Keywords</label>
                    <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $gallery?->meta_keywords ?? '') }}" placeholder="e.g. NIF Global Gallery, Fashion Design Campus Ghatkopar">
                </div>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Gallery Settings</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#galleryTabs .adm-tab-btn');
    var panes = document.querySelectorAll('.adm-tab-pane');
    var hiddenTab = document.getElementById('galleryActiveTabInput');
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
        if (hiddenTab && (name === 'content' || name === 'seo')) {
            hiddenTab.value = name;
        }
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activate(btn.dataset.tab);
        });
    });
})();
</script>
@endsection
