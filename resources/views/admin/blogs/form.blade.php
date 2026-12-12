@extends('admin.layouts.app')

@section('title', ($blog->exists ? 'Edit Blog' : 'Add Blog') . ' – NIF Global Ghatkopar Admin')
@section('page_title', $blog->exists ? 'Edit Blog Post' : 'Add Blog Post')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST"
      action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
      enctype="multipart/form-data"
      class="adm-form">
    @csrf
    @if($blog->exists)
        @method('PUT')
    @endif

    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>{{ $blog->exists ? 'Edit Blog: ' . $blog->title : 'Add New Blog Post' }}</h3>
                <p>Blog title, SEO URL slug, CKEditor rich content aur SEO meta details set karein.</p>
            </div>
            <a href="{{ route('admin.blogs.index', ['tab' => 'posts']) }}" class="adm-btn-outline">&larr; Back to Blogs</a>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="blogTitle">Blog Title</label>
                <input id="blogTitle" type="text" name="title" value="{{ old('title', $blog->title) }}" placeholder="e.g. Top Fashion Design Colleges in Mumbai" required>
            </div>
            <div class="adm-field">
                <label for="blogSlug">SEO URL Slug</label>
                <input id="blogSlug" type="text" name="slug" value="{{ old('slug', $blog->slug) }}" placeholder="auto-generated-from-title" required>
            </div>
            <div class="adm-field">
                <label for="category">Category</label>
                <select id="category" name="category" required style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dcc5c0; border-radius: 10px; font: inherit;">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" @selected(old('category', $blog->category) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field">
                <label for="category_label">Display Tag Label (Optional)</label>
                <input id="category_label" type="text" name="category_label" value="{{ old('category_label', $blog->category_label) }}" placeholder="e.g. FASHION DESIGN">
            </div>
            <div class="adm-field">
                <label for="published_at">Publish Date</label>
                <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $blog->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $blog->sort_order) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="excerpt">Short Excerpt (Summary)</label>
                <textarea id="excerpt" name="excerpt" rows="2" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="blogContentEditor">Article Content (CKEditor)</label>
                <textarea id="blogContentEditor" name="content" rows="10">{{ old('content', $blog->content) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="image_file">{{ $blog->exists ? 'Replace Cover Image (Optional)' : 'Upload Cover Image' }}</label>
                @if($blog->exists && $blog->image_path)
                    <div class="adm-preview-box" style="margin-bottom: 10px; max-width: 280px;">
                        <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
                    </div>
                @endif
                <input id="image_file" type="file" name="image_file" accept="image/*" {{ $blog->exists ? '' : 'required' }}>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Article SEO Settings</h3>
                <p>Google search results me dikhne wala Meta Title, Meta Description aur Keywords.</p>
            </div>
        </div>
        <div class="adm-form-grid">
            <div class="adm-field adm-col-2">
                <label for="meta_title">SEO Meta Title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}" placeholder="Defaults to Blog Title">
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_description">SEO Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" placeholder="Defaults to Excerpt">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_keywords">SEO Meta Keywords</label>
                <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}" placeholder="e.g. fashion design colleges mumbai, nif global">
            </div>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center;">
                <label class="adm-check">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $blog->is_featured))>
                    <span>Featured Post</span>
                </label>
                <label class="adm-check">
                    <input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $blog->show_on_home))>
                    <span>Show on Home Page</span>
                </label>
                <label class="adm-check">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $blog->exists ? $blog->is_active : true))>
                    <span>Active (Published)</span>
                </label>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.blogs.index', ['tab' => 'posts']) }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $blog->exists ? 'Update Blog' : 'Publish Blog' }}</button>
            </div>
        </div>
    </div>
</form>

<style>
.ck-editor__editable_inline {
    min-height: 280px;
}
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
(function () {
    var titleEl = document.getElementById('blogTitle');
    var slugEl = document.getElementById('blogSlug');
    var slugManuallyEdited = {{ $blog->exists ? 'true' : 'false' }};

    if (slugEl) {
        slugEl.addEventListener('input', function () {
            slugManuallyEdited = slugEl.value.trim().length > 0;
        });
    }
    if (titleEl && slugEl) {
        titleEl.addEventListener('input', function () {
            if (!slugManuallyEdited) {
                slugEl.value = titleEl.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
        });
    }

    var editorEl = document.getElementById('blogContentEditor');
    if (editorEl && window.ClassicEditor) {
        ClassicEditor.create(editorEl, {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|',
                'insertTable', 'undo', 'redo'
            ]
        }).catch(function (err) {
            console.error(err);
        });
    }
})();
</script>
@endsection
