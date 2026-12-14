@extends('admin.layouts.app')

@section('title', 'Blogs – NIF Global Ghatkopar Admin')
@section('page_title', 'Blogs & Design Journal')

@section('content')
@php
    $activeTab = request('tab', 'posts');
    if ($errors->any()) {
        $activeTab = old('active_tab', $activeTab);
    }
    if (!in_array($activeTab, ['posts', 'seo'], true)) {
        $activeTab = 'posts';
    }
    $currentSlug = $blogSetting?->slug ?: 'blogs';
@endphp

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="blogsTabs" role="tablist">
    <button type="button" class="adm-tab-btn {{ $activeTab === 'posts' ? 'is-active' : '' }}" data-tab="posts" role="tab">
        All Blogs <span class="adm-tab-count">{{ $totalBlogsCount ?? $blogs->count() }}</span>
    </button>
    <button type="button" class="adm-tab-btn {{ $activeTab === 'seo' ? 'is-active' : '' }}" data-tab="seo" role="tab">
        Page Content &amp; SEO
    </button>
</div>

<div class="adm-tab-pane {{ $activeTab === 'posts' ? 'is-active' : '' }}" id="tab-posts">
    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>All Blog Articles (<span id="blogVisibleCount">{{ $blogs->count() }}</span>)</h3>
                <p>Blog posts add, edit ya delete karein. Har post ka apna SEO-friendly URL aur CKEditor rich content hota hai.</p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="{{ url('/' . $currentSlug) }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View /{{ $currentSlug }}</a>
                <a href="{{ route('admin.blogs.create') }}" class="adm-btn adm-btn-sm">+ Add Blog</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.blogs.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
            <input type="hidden" name="tab" value="posts">
            <input
                type="search"
                id="blogSearchInput"
                name="q"
                value="{{ $search ?? '' }}"
                placeholder="Search by title or slug..."
                style="flex:1;min-width:220px;max-width:420px;height:42px;padding:0 14px;border:1px solid #dcc5c0;border-radius:10px;font:inherit;background:#fff;"
            >
            <button type="submit" class="adm-btn adm-btn-sm">Search</button>
            @if(!empty($search))
                <a href="{{ route('admin.blogs.index', ['tab' => 'posts']) }}" class="adm-btn-outline">Reset</a>
            @endif
        </form>

        @if($blogs->isEmpty())
            <p class="adm-empty">No blog posts found{{ !empty($search) ? ' matching "' . e($search) . '"' : '' }}.</p>
        @else
            <div class="adm-table-wrap">
                <table class="adm-table" id="blogsTable">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title &amp; SEO Slug</th>
                            <th>Category</th>
                            <th>Placement</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="adm-th-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                            <tr data-search="{{ strtolower($blog->title . ' ' . $blog->slug) }}">
                                <td><img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" class="adm-table-thumb"></td>
                                <td>
                                    <strong>{{ $blog->title }}</strong>
                                    <div style="color: var(--adm-mute); font-size: .78rem; margin-top: 2px;">/{{ $currentSlug }}/{{ $blog->slug }}</div>
                                </td>
                                <td>{{ $categories[$blog->category] ?? $blog->category_label }}</td>
                                <td>
                                    @if($blog->is_featured)
                                        <span class="adm-badge is-live">Featured</span>
                                    @endif
                                    @if($blog->show_on_home)
                                        <span class="adm-badge is-live">On Home</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">{{ $blog->published_at?->format('d M Y') ?? '—' }}</td>
                                <td>
                                    <span class="adm-badge {{ $blog->is_active ? 'is-live' : '' }}">
                                        {{ $blog->is_active ? 'Active' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="adm-btn-outline">Edit</a>
                                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete this blog post?');">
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

<form method="POST" action="{{ route('admin.blogs.settings') }}" enctype="multipart/form-data" class="adm-form">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" value="seo">

    <div class="adm-tab-pane {{ $activeTab === 'seo' ? 'is-active' : '' }}" id="tab-seo">
        <div class="adm-panel" style="margin-bottom: 18px;">
            <div class="adm-panel-head">
                <div>
                    <h3>Home Page — Blogs Section</h3>
                    <p>Home page ke "#blog" section ka heading aur button text manage karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="home_eyebrow">Home Eyebrow</label>
                    <input id="home_eyebrow" type="text" name="home_eyebrow" value="{{ old('home_eyebrow', $blogSetting?->home_eyebrow ?? 'OUR BLOGS') }}" required>
                </div>
                <div class="adm-field">
                    <label for="home_btn_text">Home Button Label</label>
                    <input id="home_btn_text" type="text" name="home_btn_text" value="{{ old('home_btn_text', $blogSetting?->home_btn_text ?? 'View All Blogs') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="home_title">Home Heading (supports &lt;em&gt;)</label>
                    <input id="home_title" type="text" name="home_title" value="{{ old('home_title', $blogSetting?->home_title ?? 'Latest Articles &amp; <em>Insights</em>') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="home_subtitle">Home Subtitle</label>
                    <textarea id="home_subtitle" name="home_subtitle" rows="2" required>{{ old('home_subtitle', $blogSetting?->home_subtitle ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Blogs Page Hero &amp; SEO</h3>
                    <p>Blogs listing page ka URL slug, Meta Title, Meta Description aur Hero text set karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="slug">Page URL Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $currentSlug) }}" required>
                    <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/' . $currentSlug) }}</small>
                </div>
                <div class="adm-field">
                    <label for="page_eyebrow">Page Hero Eyebrow</label>
                    <input id="page_eyebrow" type="text" name="page_eyebrow" value="{{ old('page_eyebrow', $blogSetting?->page_eyebrow ?? 'BLOGS') }}" required>
                </div>
                <div class="adm-field">
                    <label for="page_title">Page Hero Title</label>
                    <input id="page_title" type="text" name="page_title" value="{{ old('page_title', $blogSetting?->page_title ?? 'The Design<br><em>Journal</em>') }}" required>
                </div>
                <div class="adm-field">
                    <label for="page_subtitle">Page Hero Subtitle</label>
                    <input id="page_subtitle" type="text" name="page_subtitle" value="{{ old('page_subtitle', $blogSetting?->page_subtitle ?? '') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_title">SEO Meta Title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $blogSetting?->meta_title ?? '') }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_description">SEO Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $blogSetting?->meta_description ?? '') }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_keywords">SEO Meta Keywords</label>
                    <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $blogSetting?->meta_keywords ?? '') }}">
                </div>
                <div class="adm-field adm-col-2">
                    <label for="page_hero_image_file">Hero Background Image (Optional Upload)</label>
                    @if(!empty($blogSetting?->page_hero_image))
                        <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 300px;">
                            <img src="{{ asset($blogSetting->page_hero_image) }}" alt="Blogs Hero" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
                        </div>
                    @endif
                    <input id="page_hero_image_file" type="file" name="page_hero_image_file" accept="image/*">
                </div>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Blog Page &amp; SEO</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#blogsTabs .adm-tab-btn');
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

    var searchInput = document.getElementById('blogSearchInput');
    var tableRows = document.querySelectorAll('#blogsTable tbody tr[data-search]');
    var countEl = document.getElementById('blogVisibleCount');
    if (searchInput && tableRows.length) {
        searchInput.addEventListener('input', function () {
            var q = searchInput.value.trim().toLowerCase();
            var visible = 0;
            tableRows.forEach(function (row) {
                var hay = row.getAttribute('data-search') || '';
                var match = q === '' || hay.indexOf(q) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            if (countEl) countEl.textContent = visible;
        });
    }
})();
</script>
@endsection
