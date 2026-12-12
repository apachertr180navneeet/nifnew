@extends('admin.layouts.app')

@section('title', 'Why Choose / Why Us – NIF Global Ghatkopar Admin')
@section('page_title', 'Why Choose & Why Us')

@section('content')
@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

<div class="adm-tabs" id="wuTabs" role="tablist">
    <button type="button" class="adm-tab-btn is-active" data-tab="highlights" role="tab" aria-selected="true">
        Key Highlights <span class="adm-tab-count">{{ $highlights->count() }}</span>
    </button>
    <button type="button" class="adm-tab-btn" data-tab="home-wc" role="tab" aria-selected="false">
        Home Why Choose
    </button>
    <button type="button" class="adm-tab-btn" data-tab="page-content" role="tab" aria-selected="false">
        Why Us Page &amp; FAQs
    </button>
    <button type="button" class="adm-tab-btn" data-tab="seo" role="tab" aria-selected="false">
        SEO &amp; Page URL
    </button>
</div>

<div class="adm-tab-pane is-active" id="tab-highlights">
    <div class="adm-panel">
        <div class="adm-panel-head adm-panel-head-row">
            <div>
                <h3>Why Us — Key Highlights ({{ $highlights->count() }})</h3>
                <p>Why Us page par dikhne wale highlight cards add, edit ya delete karein.</p>
            </div>
            <a href="{{ route('admin.why-us.highlights.create') }}" class="adm-btn adm-btn-sm">+ Add Highlight</a>
        </div>

        @if($highlights->isEmpty())
            <p class="adm-empty">No highlight cards added yet.</p>
        @else
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="adm-th-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($highlights as $item)
                            <tr>
                                <td><img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="adm-table-thumb"></td>
                                <td><strong>{{ $item->title }}</strong></td>
                                <td>{{ $item->sort_order }}</td>
                                <td>
                                    <span class="adm-badge {{ $item->is_active ? 'is-live' : '' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.why-us.highlights.edit', $item) }}" class="adm-btn-outline">Edit</a>
                                        <form method="POST" action="{{ route('admin.why-us.highlights.destroy', $item) }}" onsubmit="return confirm('Delete this highlight?');">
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

<form method="POST" action="{{ route('admin.why-us.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="adm-tab-pane" id="tab-home-wc">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Home Page — Why Choose Section</h3>
                    <p>Home page ke "#why-choose" section ka heading, intro aur 6 cards manage karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="home_eyebrow">Home Eyebrow</label>
                    <input id="home_eyebrow" type="text" name="home_eyebrow" value="{{ old('home_eyebrow', $whyUs?->home_eyebrow) }}" required>
                </div>
                <div class="adm-field">
                    <label for="home_cta_text">Button Text</label>
                    <input id="home_cta_text" type="text" name="home_cta_text" value="{{ old('home_cta_text', $whyUs?->home_cta_text) }}" required>
                </div>
                <div class="adm-field">
                    <label for="home_title">Home Heading</label>
                    <input id="home_title" type="text" name="home_title" value="{{ old('home_title', $whyUs?->home_title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="home_cta_url">Button URL</label>
                    <input id="home_cta_url" type="text" name="home_cta_url" value="{{ old('home_cta_url', $whyUs?->home_cta_url) }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="home_lead">Lead Paragraph</label>
                    <textarea id="home_lead" name="home_lead" rows="2" required>{{ old('home_lead', $whyUs?->home_lead) }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label>Home Why Choose Cards (6 items)</label>
                    <div style="display: grid; gap: 10px;">
                        @php($homeCards = $whyUs?->home_cards ?? [])
                        @for($i = 0; $i < 6; $i++)
                            <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 10px;">
                                <input type="text" name="home_card_titles[]" value="{{ old('home_card_titles.'.$i, $homeCards[$i]['title'] ?? '') }}" placeholder="Card Title">
                                <input type="text" name="home_card_descs[]" value="{{ old('home_card_descs.'.$i, $homeCards[$i]['desc'] ?? '') }}" placeholder="Card Description">
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Why Choose Settings</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane" id="tab-page-content">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Why Us Page — Hero, Stats &amp; FAQs</h3>
                    <p>Why Us page ke Hero, Stats Band aur FAQs ko yahan se edit karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="page_eyebrow">Hero Eyebrow</label>
                    <input id="page_eyebrow" type="text" name="page_eyebrow" value="{{ old('page_eyebrow', $whyUs?->page_eyebrow) }}" required>
                </div>
                <div class="adm-field">
                    <label for="page_title">Hero Title</label>
                    <input id="page_title" type="text" name="page_title" value="{{ old('page_title', $whyUs?->page_title) }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="page_subtitle">Hero Subtitle</label>
                    <textarea id="page_subtitle" name="page_subtitle" rows="2" required>{{ old('page_subtitle', $whyUs?->page_subtitle) }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="page_cta_text">Hero Button Text</label>
                    <input id="page_cta_text" type="text" name="page_cta_text" value="{{ old('page_cta_text', $whyUs?->page_cta_text) }}" required>
                </div>
                <div class="adm-field">
                    <label for="page_cta_url">Hero Button URL</label>
                    <input id="page_cta_url" type="text" name="page_cta_url" value="{{ old('page_cta_url', $whyUs?->page_cta_url) }}" required>
                </div>
                <div class="adm-field">
                    <label for="page_hero_image_file">Hero Photo (optional replace)</label>
                    <input id="page_hero_image_file" type="file" name="page_hero_image_file" accept="image/*" class="adm-file-input">
                </div>
                <div class="adm-field">
                    <label for="highlights_heading">Highlights Heading</label>
                    <input id="highlights_heading" type="text" name="highlights_heading" value="{{ old('highlights_heading', $whyUs?->highlights_heading) }}" required>
                </div>
                <div class="adm-field">
                    <label for="stats_heading">Stats Band Heading</label>
                    <input id="stats_heading" type="text" name="stats_heading" value="{{ old('stats_heading', $whyUs?->stats_heading) }}" required>
                </div>
                <div class="adm-field">
                    <label for="stats_image_file">Stats Band Photo (optional replace)</label>
                    <input id="stats_image_file" type="file" name="stats_image_file" accept="image/*" class="adm-file-input">
                </div>
                <div class="adm-field adm-col-2">
                    <label>Stats Band Items (3 items)</label>
                    <div style="display: grid; gap: 8px;">
                        @php($statsItems = $whyUs?->stats_items ?? [])
                        @for($i = 0; $i < 3; $i++)
                            <div style="display: grid; grid-template-columns: 140px 1fr; gap: 10px;">
                                <input type="text" name="stat_values[]" value="{{ old('stat_values.'.$i, $statsItems[$i]['value'] ?? '') }}" placeholder="e.g. 20+">
                                <input type="text" name="stat_labels[]" value="{{ old('stat_labels.'.$i, $statsItems[$i]['label'] ?? '') }}" placeholder="Label">
                            </div>
                        @endfor
                    </div>
                </div>
                <div class="adm-field adm-col-2">
                    <label>Why Us FAQs</label>
                    <div style="display: grid; gap: 10px;">
                        @php($faqs = $whyUs?->faqs ?? [])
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
                <button type="submit" class="adm-btn">Save Why Choose Settings</button>
            </div>
        </div>
    </div>

    <div class="adm-tab-pane" id="tab-seo">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <div>
                    <h3>Why Us Page SEO &amp; URL</h3>
                    <p>Why Us page ka SEO-friendly URL slug, Meta Title, Meta Description aur Keywords set karein.</p>
                </div>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="slug">Page URL Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $whyUs?->slug ?? 'why-us') }}" required>
                    <small style="color: var(--adm-mute); font-size: .78rem;">Current URL: {{ url('/'.($whyUs?->slug ?? 'why-us')) }}</small>
                </div>
                <div class="adm-field">
                    <label for="meta_title">SEO Meta Title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $whyUs?->meta_title) }}" required>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_description">SEO Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" required>{{ old('meta_description', $whyUs?->meta_description) }}</textarea>
                </div>
                <div class="adm-field adm-col-2">
                    <label for="meta_keywords">SEO Meta Keywords</label>
                    <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $whyUs?->meta_keywords) }}" placeholder="e.g. Why Choose NIF Global, Design Institute Ghatkopar">
                </div>
            </div>
            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">Save Why Choose Settings</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var tabs = document.querySelectorAll('#wuTabs .adm-tab-btn');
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
        try { sessionStorage.setItem('adm_wu_tab', name); } catch (e) {}
    }

    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activate(btn.dataset.tab);
        });
    });

    try {
        var saved = sessionStorage.getItem('adm_wu_tab');
        if (saved && document.getElementById('tab-' + saved)) {
            activate(saved);
        }
    } catch (e) {}
})();
</script>
@endsection
