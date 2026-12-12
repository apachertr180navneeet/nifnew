@extends('admin.layouts.app')

@section('title', 'About & SEO – NIF Global Ghatkopar Admin')
@section('page_title', 'About Page & Home Section')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>SEO &amp; Page URL Settings</h3>
                <p>About page ka SEO-friendly URL slug, Meta Title aur Meta Description set karein.</p>
            </div>
        </div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="slug">Page URL Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $about?->slug ?? 'about') }}" placeholder="about" required>
                <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/'.($about?->slug ?? 'about')) }}</small>
            </div>
            <div class="adm-field">
                <label for="meta_title">SEO Meta Title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $about?->meta_title) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="meta_description">SEO Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $about?->meta_description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Home Page — About Section</h3>
                <p>Home page ke "#about" section ka content, 4 feature cards aur 2 photos yahan se update karein.</p>
            </div>
        </div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="home_eyebrow">Eyebrow</label>
                <input id="home_eyebrow" type="text" name="home_eyebrow" value="{{ old('home_eyebrow', $about?->home_eyebrow) }}" required>
            </div>
            <div class="adm-field">
                <label for="home_cta_text">Button Text</label>
                <input id="home_cta_text" type="text" name="home_cta_text" value="{{ old('home_cta_text', $about?->home_cta_text) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="home_title">Heading</label>
                <input id="home_title" type="text" name="home_title" value="{{ old('home_title', $about?->home_title) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="home_lead">Lead Paragraph</label>
                <textarea id="home_lead" name="home_lead" rows="2" required>{{ old('home_lead', $about?->home_lead) }}</textarea>
            </div>
            <div class="adm-field adm-col-2">
                <label for="home_caption">Photo Caption</label>
                <input id="home_caption" type="text" name="home_caption" value="{{ old('home_caption', $about?->home_caption) }}" required>
            </div>

            <div class="adm-field">
                <label for="home_award_image_file">Award Photo (optional replace)</label>
                <input id="home_award_image_file" type="file" name="home_award_image_file" accept="image/*" class="adm-file-input">
                @if($about?->home_award_image)
                    <small style="color: var(--adm-mute); font-size: .76rem;">Current: {{ $about->home_award_image }}</small>
                @endif
            </div>
            <div class="adm-field">
                <label for="home_gov_image_file">Governor Photo (optional replace)</label>
                <input id="home_gov_image_file" type="file" name="home_gov_image_file" accept="image/*" class="adm-file-input">
                @if($about?->home_gov_image)
                    <small style="color: var(--adm-mute); font-size: .76rem;">Current: {{ $about->home_gov_image }}</small>
                @endif
            </div>

            <div class="adm-field">
                <label>Feature 1 Title</label>
                <input type="text" name="home_item1_title" value="{{ old('home_item1_title', $about?->home_item1_title) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 1 Description</label>
                <input type="text" name="home_item1_desc" value="{{ old('home_item1_desc', $about?->home_item1_desc) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 2 Title</label>
                <input type="text" name="home_item2_title" value="{{ old('home_item2_title', $about?->home_item2_title) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 2 Description</label>
                <input type="text" name="home_item2_desc" value="{{ old('home_item2_desc', $about?->home_item2_desc) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 3 Title</label>
                <input type="text" name="home_item3_title" value="{{ old('home_item3_title', $about?->home_item3_title) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 3 Description</label>
                <input type="text" name="home_item3_desc" value="{{ old('home_item3_desc', $about?->home_item3_desc) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 4 Title</label>
                <input type="text" name="home_item4_title" value="{{ old('home_item4_title', $about?->home_item4_title) }}" required>
            </div>
            <div class="adm-field">
                <label>Feature 4 Description</label>
                <input type="text" name="home_item4_desc" value="{{ old('home_item4_desc', $about?->home_item4_desc) }}" required>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>About Page — Hero, Journey, Mission &amp; Vision</h3>
                <p>Dedicated About page ke sabhi sections ka content aur images yahan se edit karein.</p>
            </div>
        </div>
        <div class="adm-form-grid">
            <div class="adm-field">
                <label for="page_eyebrow">Hero Eyebrow</label>
                <input id="page_eyebrow" type="text" name="page_eyebrow" value="{{ old('page_eyebrow', $about?->page_eyebrow) }}" required>
            </div>
            <div class="adm-field">
                <label for="page_title">Hero Title</label>
                <input id="page_title" type="text" name="page_title" value="{{ old('page_title', $about?->page_title) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="page_subtitle">Hero Subtitle</label>
                <input id="page_subtitle" type="text" name="page_subtitle" value="{{ old('page_subtitle', $about?->page_subtitle) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="page_description">Hero Description</label>
                <textarea id="page_description" name="page_description" rows="3" required>{{ old('page_description', $about?->page_description) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="page_cta_text">Hero CTA Text</label>
                <input id="page_cta_text" type="text" name="page_cta_text" value="{{ old('page_cta_text', $about?->page_cta_text) }}" required>
            </div>
            <div class="adm-field">
                <label for="page_cta_url">Hero CTA URL</label>
                <input id="page_cta_url" type="text" name="page_cta_url" value="{{ old('page_cta_url', $about?->page_cta_url) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="page_hero_image_file">Hero Photo (optional replace)</label>
                <input id="page_hero_image_file" type="file" name="page_hero_image_file" accept="image/*" class="adm-file-input">
                @if($about?->page_hero_image)
                    <small style="color: var(--adm-mute); font-size: .76rem;">Current: {{ $about->page_hero_image }}</small>
                @endif
            </div>

            <div class="adm-field">
                <label for="journey_title">Journey Title</label>
                <input id="journey_title" type="text" name="journey_title" value="{{ old('journey_title', $about?->journey_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="journey_subtitle">Journey Subtitle</label>
                <input id="journey_subtitle" type="text" name="journey_subtitle" value="{{ old('journey_subtitle', $about?->journey_subtitle) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label>Journey Timeline Milestones</label>
                <div style="display: grid; gap: 8px;">
                    @php($milestones = $about?->journey_items ?? [])
                    @for($i = 0; $i < max(5, count($milestones)); $i++)
                        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 10px;">
                            <input type="text" name="journey_years[]" value="{{ old('journey_years.'.$i, $milestones[$i]['year'] ?? '') }}" placeholder="Year">
                            <input type="text" name="journey_texts[]" value="{{ old('journey_texts.'.$i, $milestones[$i]['text'] ?? '') }}" placeholder="Milestone description">
                        </div>
                    @endfor
                </div>
            </div>

            <div class="adm-field">
                <label for="mv_title">Mission &amp; Vision Title</label>
                <input id="mv_title" type="text" name="mv_title" value="{{ old('mv_title', $about?->mv_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="mv_image_file">Mission &amp; Vision Photo (optional replace)</label>
                <input id="mv_image_file" type="file" name="mv_image_file" accept="image/*" class="adm-file-input">
            </div>

            <div class="adm-field">
                <label for="mission_title">Mission Heading</label>
                <input id="mission_title" type="text" name="mission_title" value="{{ old('mission_title', $about?->mission_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="vision_title">Vision Heading</label>
                <input id="vision_title" type="text" name="vision_title" value="{{ old('vision_title', $about?->vision_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="mission_text">Mission Text</label>
                <textarea id="mission_text" name="mission_text" rows="3" required>{{ old('mission_text', $about?->mission_text) }}</textarea>
            </div>
            <div class="adm-field">
                <label for="vision_text">Vision Text</label>
                <textarea id="vision_text" name="vision_text" rows="3" required>{{ old('vision_text', $about?->vision_text) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="diversity_title">Diversity Band Title</label>
                <input id="diversity_title" type="text" name="diversity_title" value="{{ old('diversity_title', $about?->diversity_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="diversity_image_file">Diversity Photo (optional replace)</label>
                <input id="diversity_image_file" type="file" name="diversity_image_file" accept="image/*" class="adm-file-input">
            </div>
            <div class="adm-field adm-col-2">
                <label for="diversity_text">Diversity Band Description</label>
                <textarea id="diversity_text" name="diversity_text" rows="2" required>{{ old('diversity_text', $about?->diversity_text) }}</textarea>
            </div>

            <div class="adm-field adm-col-2">
                <label for="collab_title">Collaborations Heading</label>
                <input id="collab_title" type="text" name="collab_title" value="{{ old('collab_title', $about?->collab_title) }}" required>
            </div>
            <div class="adm-field adm-col-2">
                <label for="collab_points_text">Collaborations Bullet Points (one per line)</label>
                <textarea id="collab_points_text" name="collab_points_text" rows="4">{{ old('collab_points_text', implode("\n", $about?->collab_points ?? [])) }}</textarea>
            </div>
        </div>

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save About &amp; SEO Settings</button>
        </div>
    </div>
</form>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Directors ({{ $directors->count() }})</h3>
            <p>Director’s Message cards yahan se add, edit ya delete karein.</p>
        </div>
        <a href="{{ route('admin.about.directors.create') }}" class="adm-btn adm-btn-sm">+ Add Director</a>
    </div>

    @if($directors->isEmpty())
        <p class="adm-empty">No directors added yet.</p>
    @else
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="adm-th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($directors as $director)
                        <tr>
                            <td><img src="{{ asset($director->image_path) }}" alt="{{ $director->name }}" class="adm-table-thumb"></td>
                            <td><strong>{{ $director->name }}</strong></td>
                            <td>{{ $director->role }}</td>
                            <td>{{ $director->sort_order }}</td>
                            <td>
                                <span class="adm-badge {{ $director->is_active ? 'is-live' : '' }}">
                                    {{ $director->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <a href="{{ route('admin.about.directors.edit', $director) }}" class="adm-btn-outline">Edit</a>
                                    <form method="POST" action="{{ route('admin.about.directors.destroy', $director) }}" onsubmit="return confirm('Delete this director?');">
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
