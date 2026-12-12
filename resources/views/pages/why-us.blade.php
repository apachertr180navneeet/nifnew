@extends('layouts.app')

@section('title', $whyUs?->meta_title ?? 'Why Us – NIF Global Ghatkopar')
@section('meta_description', $whyUs?->meta_description ?? 'Why Choose NIF Global Ghatkopar? Explore our key highlights: Fashion Weeks, Govt. Recognised courses, 100% Placement Assistance, World Class Infrastructure, and Industry Collaborations.')
@if(!empty($whyUs?->meta_keywords))
    @section('meta_keywords', $whyUs->meta_keywords)
@endif
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">{{ $whyUs?->page_eyebrow ?? 'WHY US' }}</div>
            <h1>{{ $whyUs?->page_title ?? 'Why Choose NIF Global Ghatkopar?' }}</h1>
            <p>{{ $whyUs?->page_subtitle ?? 'A premier design institute in Mumbai, empowering creative minds with industry-driven learning, expert mentorship and global exposure in Fashion, Interior and Design Management.' }}</p>
            <a class="wu-btn" href="{{ $whyUs?->page_cta_url ?? route('programmes') }}">
                {{ $whyUs?->page_cta_text ?? 'Explore Programmes' }}
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>
    <div class="wu-hero-media">
        <img src="{{ asset($whyUs?->page_hero_image ?? 'images/why-choose/wu-campus-reception.jpg') }}" alt="NIF Global Ghatkopar campus reception and design studio">
    </div>
</section>

<section class="wu-highlights">
    <div class="wrap">
        <div class="wu-sec-head">
            <span></span>
            <h2>{{ $whyUs?->highlights_heading ?? 'Our Key Highlights' }}</h2>
            <span></span>
        </div>

        @php
            $hlIcons = [
                'fashion' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>',
                'award' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/></svg>',
                'placement' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>',
                'location' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>',
                'infra' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l5-3v15M8 21V8l6-3v16M14 21V11h6v10M2 21h20"/></svg>',
                'collab' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 0 0 1.4 0l4.6-4.6a2 2 0 0 0 0-2.8l-2.6-2.6a2 2 0 0 0-2.8 0L12 10.6"/><path d="m7 11 4-4a2 2 0 0 1 2.8 0l.7.7"/></svg>',
            ];
        @endphp

        <div class="wu-cards">
            @foreach(($highlights ?? []) as $item)
                <article class="wu-card">
                    <div class="wu-card-copy">
                        {!! $hlIcons[$item->icon_key] ?? $hlIcons['fashion'] !!}
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->description }}</p>
                    </div>
                    <div class="wu-card-img">
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}">
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="wu-stats-band">
    <div class="wu-stats-inner">
        <div class="wu-stats-media">
            <img src="{{ asset($whyUs?->stats_image ?? 'images/why-choose/designer-desk.jpg') }}" alt="Designer sketching fashion illustrations">
        </div>
        <div class="wu-stats-title">
            <h2>{{ $whyUs?->stats_heading ?? 'A Design Institute That Prepares You for the Real World' }}</h2>
        </div>
        <div class="wu-stats-list">
            @php
                $statIcons = [
                    '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>',
                    '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>',
                    '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l5-3v15M8 21V8l6-3v16M14 21V11h6v10M2 21h20"/></svg>',
                ];
            @endphp
            @foreach(($whyUs?->stats_items ?? []) as $i => $stat)
                <div class="wu-stat-row">
                    {!! $statIcons[$i] ?? $statIcons[0] !!}
                    <div><b>{{ $stat['value'] ?? '' }}</b><span>{{ $stat['label'] ?? '' }}</span></div>
                </div>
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
            @foreach(($whyUs?->faqs ?? []) as $index => $faq)
                <details class="wu-fq" {{ $index === 0 ? 'open' : '' }}>
                    <summary>{{ $faq['q'] ?? '' }}<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                    <p>{{ $faq['a'] ?? '' }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
