@extends('admin.layouts.app')

@section('title', 'Programmes – NIF Global Ghatkopar Admin')
@section('page_title', 'Programmes & Courses')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Programs Menu Dropdown Pages (Fashion &amp; Interior)</h3>
            <p>Header ke "Programs" dropdown me dikhne wale dono pages ke Menu Label, SEO URL Slug aur full content yahan se edit karein.</p>
        </div>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Menu Label</th>
                    <th>SEO URL Slug</th>
                    <th class="adm-th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($specialisations as $spec)
                    <tr>
                        <td><strong>{{ ucfirst($spec->key) }}</strong></td>
                        <td>{{ $spec->menu_label }}</td>
                        <td><code>/{{ $spec->slug }}</code></td>
                        <td>
                            <div class="adm-table-actions">
                                <a href="{{ url('/'.$spec->slug) }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">View</a>
                                <a href="{{ route('admin.programmes.specialisations.edit', $spec) }}" class="adm-btn adm-btn-sm">Edit Page</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<form method="POST" action="{{ route('admin.programmes.update') }}">
    @csrf
    @method('PUT')

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Programmes Page SEO &amp; URL</h3>
                <p>Programmes page ka SEO-friendly URL slug, Meta Title aur Meta Description set karein.</p>
            </div>
        </div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="slug">Page URL Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $setting?->slug ?? 'programmes') }}" required>
                <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/'.($setting?->slug ?? 'programmes')) }}</small>
            </div>
            <div class="adm-field">
                <label for="meta_title">SEO Meta Title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $setting?->meta_title) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_description">SEO Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $setting?->meta_description) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_keywords">SEO Meta Keywords</label>
                <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $setting?->meta_keywords) }}" placeholder="e.g. Fashion Design Courses, Interior Design Mumbai">
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Home &amp; Programmes Page Content</h3>
                <p>Home section intro, detail table note aur Programmes page headings yahan se update karein.</p>
            </div>
        </div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="home_eyebrow">Home Eyebrow</label>
                <input id="home_eyebrow" type="text" name="home_eyebrow" value="{{ old('home_eyebrow', $setting?->home_eyebrow) }}" required>
            </div>
            <div class="adm-field">
                <label for="home_heading">Home Heading</label>
                <input id="home_heading" type="text" name="home_heading" value="{{ old('home_heading', $setting?->home_heading) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="home_subtitle">Home Subtitle</label>
                <textarea id="home_subtitle" name="home_subtitle" rows="2" required>{{ old('home_subtitle', $setting?->home_subtitle) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="home_cta_text">Home Button Text</label>
                <input id="home_cta_text" type="text" name="home_cta_text" value="{{ old('home_cta_text', $setting?->home_cta_text) }}" required>
            </div>
            <div class="adm-field">
                <label for="home_cta_url">Home Button URL</label>
                <input id="home_cta_url" type="text" name="home_cta_url" value="{{ old('home_cta_url', $setting?->home_cta_url) }}" required>
            </div>
            <div class="adm-field">
                <label for="detail_title">Sidebar Title (In Detail)</label>
                <input id="detail_title" type="text" name="detail_title" value="{{ old('detail_title', $setting?->detail_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="page_breadcrumb">Page Breadcrumb</label>
                <input id="page_breadcrumb" type="text" name="page_breadcrumb" value="{{ old('page_breadcrumb', $setting?->page_breadcrumb) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="note_bold">Affiliation Note (Bold)</label>
                <input id="note_bold" type="text" name="note_bold" value="{{ old('note_bold', $setting?->note_bold) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="note_text">Affiliation Note (Subtext)</label>
                <input id="note_text" type="text" name="note_text" value="{{ old('note_text', $setting?->note_text) }}" required>
            </div>

            <div class="adm-field">
                <label for="page_heading">Programmes Page Hero Heading</label>
                <input id="page_heading" type="text" name="page_heading" value="{{ old('page_heading', $setting?->page_heading) }}" required>
            </div>
            <div class="adm-field">
                <label for="page_cards_eyebrow">Page Cards Eyebrow</label>
                <input id="page_cards_eyebrow" type="text" name="page_cards_eyebrow" value="{{ old('page_cards_eyebrow', $setting?->page_cards_eyebrow) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="page_subtitle">Programmes Page Hero Subtitle</label>
                <textarea id="page_subtitle" name="page_subtitle" rows="2" required>{{ old('page_subtitle', $setting?->page_subtitle) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="page_cards_heading">Page Cards Heading</label>
                <input id="page_cards_heading" type="text" name="page_cards_heading" value="{{ old('page_cards_heading', $setting?->page_cards_heading) }}" required>
            </div>
            <div class="adm-field">
                <label for="cta_heading">Bottom CTA Heading</label>
                <input id="cta_heading" type="text" name="cta_heading" value="{{ old('cta_heading', $setting?->cta_heading) }}" required>
            </div>
            <div class="adm-field">
                <label for="cta_btn_text">Bottom CTA Button Text</label>
                <input id="cta_btn_text" type="text" name="cta_btn_text" value="{{ old('cta_btn_text', $setting?->cta_btn_text) }}" required>
            </div>
            <div class="adm-field">
                <label for="cta_btn_url">Bottom CTA Button URL</label>
                <input id="cta_btn_url" type="text" name="cta_btn_url" value="{{ old('cta_btn_url', $setting?->cta_btn_url) }}" required>
            </div>
            <div class="adm-field">
                <label for="cta_text">Bottom CTA Description</label>
                <input id="cta_text" type="text" name="cta_text" value="{{ old('cta_text', $setting?->cta_text) }}" required>
            </div>
        </div>

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save Programmes Settings</button>
        </div>
    </div>
</form>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Programme Cards ({{ $cards->count() }})</h3>
            <p>Home page aur Programmes page par dikhne wale main specialisation cards.</p>
        </div>
        <a href="{{ route('admin.programmes.cards.create') }}" class="adm-btn adm-btn-sm">+ Add Card</a>
    </div>

    @if($cards->isEmpty())
        <p class="adm-empty">No programme cards added yet.</p>
    @else
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Tag</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="adm-th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cards as $card)
                        <tr>
                            <td><img src="{{ asset($card->image_path) }}" alt="{{ $card->title }}" class="adm-table-thumb"></td>
                            <td><strong>{{ $card->title }}</strong></td>
                            <td>{{ $card->tag ?: '—' }}</td>
                            <td>{{ $card->sort_order }}</td>
                            <td>
                                <span class="adm-badge {{ $card->is_active ? 'is-live' : '' }}">
                                    {{ $card->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <a href="{{ route('admin.programmes.cards.edit', $card) }}" class="adm-btn-outline">Edit</a>
                                    <form method="POST" action="{{ route('admin.programmes.cards.destroy', $card) }}" onsubmit="return confirm('Delete this card?');">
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

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Programme Courses &amp; Eligibility Table ({{ $courses->count() }})</h3>
            <p>Fashion Design aur Interior Design tabs ke andar dikhne wale Certificate &amp; Degree rows.</p>
        </div>
        <a href="{{ route('admin.programmes.courses.create') }}" class="adm-btn adm-btn-sm">+ Add Course</a>
    </div>

    @if($courses->isEmpty())
        <p class="adm-empty">No courses added yet.</p>
    @else
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Group</th>
                        <th>Programme Title</th>
                        <th>Eligibility</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="adm-th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                        <tr>
                            <td>{{ ucfirst($course->category) }}</td>
                            <td>{{ ucfirst($course->group_type) }}</td>
                            <td><strong>{{ $course->title }}</strong></td>
                            <td>{{ $course->eligibility }}</td>
                            <td>{{ $course->sort_order }}</td>
                            <td>
                                <span class="adm-badge {{ $course->is_active ? 'is-live' : '' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <a href="{{ route('admin.programmes.courses.edit', $course) }}" class="adm-btn-outline">Edit</a>
                                    <form method="POST" action="{{ route('admin.programmes.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?');">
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
@endsection
