@extends('layouts.app')

@section('title', $gallerySetting?->meta_title ?: 'Gallery – NIF Global Ghatkopar')
@section('meta_description', $gallerySetting?->meta_description ?: 'A glimpse into life at NIF Global Ghatkopar — fashion shows, workshops, industry visits, exhibitions, campus life, and student achievements.')
@if (!empty($gallerySetting?->meta_keywords))
    @section('meta_keywords', $gallerySetting->meta_keywords)
@endif
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero gl-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">{{ $gallerySetting?->page_eyebrow ?? 'GALLERY' }}</div>
            <h1>{!! $gallerySetting?->page_title ?? 'A Glimpse into<br>Life at NIF Global<br><em>Ghatkopar</em>' !!}</h1>
            <p>{{ $gallerySetting?->page_subtitle ?? 'Moments of creativity, learning and industry exposure — from fashion showcases and workshops to campus life and student achievements.' }}</p>
        </div>
    </div>
    <div class="wu-hero-media">
        @php
            $heroImg = $gallerySetting?->page_hero_image ?: 'images/gallery/gallery-hero-collage.png';
            $galleryCollagePath = public_path($heroImg);
        @endphp
        <img src="{{ asset($heroImg) }}{{ file_exists($galleryCollagePath) ? '?v=' . filemtime($galleryCollagePath) : '' }}" alt="NIF Global Ghatkopar campus life and student design collage">
    </div>
</section>

<section class="gl-sec">
    <div class="wrap">
        <div class="gl-head">
            <div class="gl-head-row">
                <span></span>
                <h2>{!! $gallerySetting?->section_title ?? 'Capturing Moments of Creativity at<br>NIF Global, <em>Ghatkopar</em>' !!}</h2>
                <span></span>
            </div>
            <p>{{ $gallerySetting?->section_subtitle ?? 'A visual journey through our campus — showcasing student work, fashion shows, expert workshops, industry interactions, events and everyday learning experiences.' }}</p>
        </div>

        <div class="gl-tabs" id="glTabs" role="tablist" aria-label="Gallery categories">
            <button type="button" class="on" data-f="all" role="tab" aria-selected="true">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                All
            </button>
            <button type="button" data-f="fashion" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Z"/></svg>
                Fashion Shows
            </button>
            <button type="button" data-f="workshops" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                Workshops
            </button>
            <button type="button" data-f="events" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                Events
            </button>
            <button type="button" data-f="achievements" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9H4a2 2 0 0 1-2-2V5h4M18 9h2a2 2 0 0 0 2-2V5h-4M6 5h12v5a6 6 0 0 1-12 0V5ZM12 16v4M8 20h8"/></svg>
                Achievements
            </button>
        </div>

        <div class="gl-grid" id="glGrid">
            @forelse (($galleryItems ?? collect()) as $item)
                <article class="gl-card" data-cat="{{ $item->category }}">
                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" loading="lazy">
                    <div class="gl-cap">
                        <h3>{{ $item->title }}</h3>
                        @if (!empty($item->subtitle))
                            <span>{{ $item->subtitle }}</span>
                        @endif
                    </div>
                </article>
            @empty
                <p style="grid-column:1/-1;text-align:center;padding:32px 0;color:#6c5c63;">Gallery photos will appear here soon.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
