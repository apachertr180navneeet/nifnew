@extends('admin.layouts.app')

@section('title', ($director ? 'Edit Director' : 'Add Director').' – NIF Global Ghatkopar Admin')
@section('page_title', $director ? 'Edit Director' : 'Add New Director')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST"
      action="{{ $director ? route('admin.about.directors.update', $director) : route('admin.about.directors.store') }}"
      enctype="multipart/form-data"
      class="adm-form">
    @csrf
    @if($director)
        @method('PUT')
    @endif

    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>{{ $director ? 'Edit Director: '.$director->name : 'Add New Director' }}</h3>
                <p>{{ $director ? 'Director profile, detail page URL slug, message aur photo update karein.' : 'About page aur detail page ke liye naya director profile add karein.' }}</p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                @if($director && $director->slug)
                    <a href="{{ route('directors.show', $director->slug) }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View /{{ $director->slug }}</a>
                @endif
                <a href="{{ route('admin.about.edit') }}" class="adm-btn-outline">&larr; Back to About</a>
            </div>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="directorName">Full Name</label>
                <input id="directorName" type="text" name="name" value="{{ old('name', $director?->name) }}" placeholder="e.g. Ashok Daryani" required>
            </div>
            <div class="adm-field">
                <label for="directorSlug">Detail Page URL Slug</label>
                <input id="directorSlug" type="text" name="slug" value="{{ old('slug', $director?->slug) }}" placeholder="e.g. ashok-daryani" required>
                <small style="color: var(--adm-mute); font-size: .78rem;">Live URL: <span id="dirSlugPreview">{{ url('/'.($director?->slug ?: 'director-name')) }}</span></small>
            </div>
            <div class="adm-field">
                <label for="role">Role / Designation</label>
                <input id="role" type="text" name="role" value="{{ old('role', $director?->role ?? 'Director') }}" placeholder="e.g. Director" required>
            </div>
            <div class="adm-field">
                <label for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0">
            </div>
            <div class="adm-field adm-col-2">
                <label for="bio">Short Message / Bio (About Page Card)</label>
                <textarea id="bio" name="bio" rows="3" required placeholder="Short intro shown on the About page card...">{{ old('bio', $director?->bio) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="directorFullMessage">Full Message (Detail Page — CKEditor, optional)</label>
                <textarea id="directorFullMessage" name="full_message" rows="8">{{ old('full_message', $director?->full_message) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="image">{{ $director ? 'Replace Photo (Optional)' : 'Upload Photo' }}</label>
                <input id="image" type="file" name="image" accept="image/*" {{ $director ? '' : 'required' }} class="adm-file-input">
                <small style="color: var(--adm-mute); font-size: .78rem;">Recommended: Square/portrait photo (JPG/PNG/WebP, max 4MB).</small>
            </div>
            <div class="adm-field">
                <label>Photo Preview</label>
                <div class="adm-preview-box" style="max-width: 180px; min-height: 150px; display: flex; align-items: center; justify-content: center; background: #faf4f2; border: 1px dashed #dcc5c0; border-radius: 12px; padding: 6px;">
                    @if($director && $director->image_path)
                        <img src="{{ asset($director->image_path) }}" alt="{{ $director->name }}" id="dirPreviewImg" style="width: 100%; height: 150px; object-fit: cover; object-position: top; border-radius: 8px; display: block;">
                    @else
                        <img src="" alt="Preview" id="dirPreviewImg" style="width: 100%; height: 150px; object-fit: cover; object-position: top; border-radius: 8px; display: none;">
                        <span id="dirPreviewEmpty" style="color: var(--adm-mute); font-size: .8rem;">No image selected</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Detail Page SEO Settings</h3>
                <p>Google search results me dikhne wala Meta Title, Meta Description aur Keywords set karein.</p>
            </div>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field adm-col-2">
                <label for="meta_title">SEO Meta Title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $director?->meta_title) }}" placeholder="Defaults to Name – Role | NIF Global Ghatkopar">
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_description">SEO Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" placeholder="Defaults to Short Bio">{{ old('meta_description', $director?->meta_description) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_keywords">SEO Meta Keywords</label>
                <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $director?->meta_keywords) }}" placeholder="e.g. Ashok Daryani, NIF Global Ghatkopar Director">
            </div>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $director ? $director->is_active : true) ? 'checked' : '' }}>
                <span>Active (Visible on Website)</span>
            </label>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.about.edit') }}" class="adm-btn-outline" style="height: 44px; padding: 0 18px;">Cancel</a>
                <button type="submit" class="adm-btn">{{ $director ? 'Update Director' : 'Add Director' }}</button>
            </div>
        </div>
    </div>
</form>

<style>
.ck-editor__editable_inline {
    min-height: 220px;
}
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
(function () {
    var baseUrl = @json(rtrim(url('/'), '/'));
    var nameEl = document.getElementById('directorName');
    var slugEl = document.getElementById('directorSlug');
    var slugPreview = document.getElementById('dirSlugPreview');
    var manuallyEdited = {{ ($director && $director->slug) ? 'true' : 'false' }};

    function updateSlugPreview() {
        if (slugPreview && slugEl) {
            slugPreview.textContent = baseUrl + '/' + (slugEl.value.trim() || 'director-name');
        }
    }

    if (slugEl) {
        slugEl.addEventListener('input', function () {
            manuallyEdited = slugEl.value.trim().length > 0;
            updateSlugPreview();
        });
    }
    if (nameEl && slugEl) {
        nameEl.addEventListener('input', function () {
            if (!manuallyEdited) {
                slugEl.value = nameEl.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                updateSlugPreview();
            }
        });
    }

    var fileInput = document.getElementById('image');
    var previewImg = document.getElementById('dirPreviewImg');
    var previewEmpty = document.getElementById('dirPreviewEmpty');
    if (fileInput && previewImg) {
        fileInput.addEventListener('change', function () {
            var file = fileInput.files && fileInput.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                if (previewEmpty) previewEmpty.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    }

    var editorEl = document.getElementById('directorFullMessage');
    if (editorEl && window.ClassicEditor) {
        ClassicEditor.create(editorEl, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
        }).catch(function (err) { console.error(err); });
    }
})();
</script>
@endsection
