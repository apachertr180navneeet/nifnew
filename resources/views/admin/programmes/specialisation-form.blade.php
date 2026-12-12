@extends('admin.layouts.app')

@section('title', 'Edit '.ucfirst($specialisation->key).' Page – NIF Global Ghatkopar Admin')
@section('page_title', 'Edit '.ucfirst($specialisation->key).' Design Page')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.programmes.specialisations.update', $specialisation) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Menu Label, SEO &amp; Page URL</h3>
                <p>Header "Programs" dropdown label, page URL slug aur SEO metadata update karein.</p>
            </div>
            <a href="{{ route('admin.programmes.edit') }}" class="adm-btn-outline">&larr; Back to Programmes</a>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field adm-col-2">
                <label for="menu_label">Menu Dropdown Label</label>
                <input id="menu_label" type="text" name="menu_label" value="{{ old('menu_label', $specialisation->menu_label) }}" required>
            </div>

            <div class="adm-field">
                <label for="slug">Page URL Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $specialisation->slug) }}" required>
                <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/'.$specialisation->slug) }}</small>
            </div>

            <div class="adm-field">
                <label for="meta_title">SEO Meta Title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $specialisation->meta_title) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label for="meta_description">SEO Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $specialisation->meta_description) }}</textarea>
            </div>

            <div class="adm-field adm-col-2">
                <label for="meta_keywords">SEO Meta Keywords</label>
                <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $specialisation->meta_keywords) }}" placeholder="e.g. Best Fashion Design Institute Mumbai">
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel-head">
            <div>
                <h3>Page Content &amp; Images</h3>
                <p>Hero collage image, headings, banner text aur pathways manage karein.</p>
            </div>
        </div>

        <div class="adm-form-grid">
            <div class="adm-field adm-col-2">
                <label for="main_heading">Main Heading (H1)</label>
                <input id="main_heading" type="text" name="main_heading" value="{{ old('main_heading', $specialisation->main_heading) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label for="banner_heading">Banner Heading (H2)</label>
                <input id="banner_heading" type="text" name="banner_heading" value="{{ old('banner_heading', $specialisation->banner_heading) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label for="banner_text">Banner Description</label>
                <textarea id="banner_text" name="banner_text" rows="3" required>{{ old('banner_text', $specialisation->banner_text) }}</textarea>
            </div>

            <div class="adm-field">
                <label for="hero_image_file">Hero Collage Image (optional replace)</label>
                <input id="hero_image_file" type="file" name="hero_image_file" accept="image/*" class="adm-file-input">
                <small style="color: var(--adm-mute); font-size: .76rem;">Current: {{ $specialisation->hero_image }}</small>
            </div>

            <div class="adm-field">
                <label for="banner_image_file">Banner Studio Photo (optional replace)</label>
                <input id="banner_image_file" type="file" name="banner_image_file" accept="image/*" class="adm-file-input">
                <small style="color: var(--adm-mute); font-size: .76rem;">Current: {{ $specialisation->banner_image }}</small>
            </div>

            <div class="adm-field">
                <label for="sub_heading">Pathways Section Heading</label>
                <input id="sub_heading" type="text" name="sub_heading" value="{{ old('sub_heading', $specialisation->sub_heading) }}" required>
            </div>

            <div class="adm-field">
                <label for="cert_heading">Certification Section Heading</label>
                <input id="cert_heading" type="text" name="cert_heading" value="{{ old('cert_heading', $specialisation->cert_heading) }}" required>
            </div>

            <div class="adm-field adm-col-2">
                <label>Pathway Cards (6 items)</label>
                <div style="display: grid; gap: 8px;">
                    @php($pathways = $specialisation->pathways ?? [])
                    @for($i = 0; $i < max(6, count($pathways)); $i++)
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <input type="text" name="pathway_labels[]" value="{{ old('pathway_labels.'.$i, $pathways[$i]['label'] ?? '') }}" placeholder="e.g. 4 Years B.Des">
                            <input type="text" name="pathway_bolds[]" value="{{ old('pathway_bolds.'.$i, $pathways[$i]['bold'] ?? '') }}" placeholder="e.g. in Fashion Design">
                        </div>
                    @endfor
                </div>
            </div>

            <div class="adm-field adm-col-2">
                <label>FAQs</label>
                <div style="display: grid; gap: 10px;">
                    @php($faqs = $specialisation->faqs ?? [])
                    @for($i = 0; $i < max(5, count($faqs)); $i++)
                        <div style="display: grid; gap: 6px; padding: 10px; border: 1px solid var(--adm-border); border-radius: 10px; background: var(--adm-cream);">
                            <input type="text" name="faq_questions[]" value="{{ old('faq_questions.'.$i, $faqs[$i]['q'] ?? '') }}" placeholder="Question">
                            <textarea name="faq_answers[]" rows="2" placeholder="Answer">{{ old('faq_answers.'.$i, $faqs[$i]['a'] ?? '') }}</textarea>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <div class="adm-form-actions">
            <button type="submit" class="adm-btn">Save {{ ucfirst($specialisation->key) }} Page</button>
        </div>
    </div>
</form>
@endsection
