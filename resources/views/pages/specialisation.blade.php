@extends('layouts.app')

@section('title', $spec->meta_title)
@section('meta_description', $spec->meta_description)
@if(!empty($spec->meta_keywords))
    @section('meta_keywords', $spec->meta_keywords)
@endif
@section('header_class', 'header-dark')

@section('content')
@php($heroImgPath = public_path($spec->hero_image))
<section class="fd-hero-strip fd-hero-strip--collage" aria-label="{{ $spec->main_heading }}">
    <img src="{{ asset($spec->hero_image) }}{{ file_exists($heroImgPath) ? '?v='.filemtime($heroImgPath) : '' }}" alt="{{ $spec->main_heading }}">
</section>

<section class="fd-main">
    <div class="wrap">
        <div class="fd-head">
            <h1>{{ $spec->main_heading }}</h1>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-banner">
            <div class="fd-banner-copy">
                <h2>{{ $spec->banner_heading }}</h2>
                <p>{{ $spec->banner_text }}</p>
            </div>
            <div class="fd-banner-media">
                <img src="{{ asset($spec->banner_image) }}" alt="{{ $spec->banner_heading }}">
            </div>
        </div>

        <div class="fd-head fd-head-sub">
            <h2>{{ $spec->sub_heading }}</h2>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-pathways">
            @foreach(($spec->pathways ?? []) as $pathway)
                <div class="fd-path-item">
                    <span>{{ $pathway['label'] ?? '' }}</span>
                    <b>{{ $pathway['bold'] ?? '' }}</b>
                </div>
            @endforeach
        </div>

        <div class="fd-pillars">
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>
                <span>Industry<br>Exposure</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                <span>Hands-on<br>Training</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                <span>Expert<br>Mentorship</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/></svg>
                <span>Placement<br>Support</span>
            </div>
        </div>

        <div class="fd-head fd-head-sub">
            <h2>{{ $spec->cert_heading }}</h2>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-cert-grid">
            @foreach(($spec->cert_cards ?? []) as $card)
                <article class="fd-cert-card">
                    <div class="fd-cert-img">
                        <img src="{{ asset($card['image'] ?? 'images/nif-img-06.jpg') }}" alt="{{ $card['title'] ?? '' }}">
                    </div>
                    <div class="fd-cert-body">
                        <h3>{{ $card['title'] ?? '' }}</h3>
                        <p>{{ $card['desc'] ?? '' }}</p>
                        <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="wu-faq-sec">
    <div class="wrap">
        <div class="wu-sec-head">
            <span></span>
            <h2>FAQs</h2>
            <span></span>
        </div>

        <div class="wu-faq-list">
            @foreach(($spec->faqs ?? []) as $index => $faq)
                <details class="wu-fq" {{ $index === 0 ? 'open' : '' }}>
                    <summary>{{ $faq['q'] ?? '' }}<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                    <p>{{ $faq['a'] ?? '' }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
