@extends('layouts.app')

@section('title', $blogSetting?->meta_title ?: 'The Design Journal – Blogs | NIF Global Ghatkopar')
@section('meta_description', $blogSetting?->meta_description ?: 'Insights, trends, tips and stories from the world of Fashion, Interior and Design at NIF Global Ghatkopar.')
@if (!empty($blogSetting?->meta_keywords))
    @section('meta_keywords', $blogSetting->meta_keywords)
@endif
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero ct-hero blp-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">{{ $blogSetting?->page_eyebrow ?? 'BLOGS' }}</div>
            <h1>{!! $blogSetting?->page_title ?? 'The Design<br><em>Journal</em>' !!}</h1>
            <p>{{ $blogSetting?->page_subtitle ?? 'Insights, trends, tips and stories from the world of Fashion, Interior and Design.' }}</p>
        </div>
    </div>
    <div class="wu-hero-media">
        <img src="{{ asset($blogSetting?->page_hero_image ?? 'images/programmes/fashion-hero-flatlay.jpg') }}" alt="Fashion design journal sketches, burgundy velvet swatches and measuring tape">
    </div>
</section>

<section class="blp-main">
    <div class="wrap">
        @if($featuredBlog)
            <article class="blp-featured">
                <div class="blp-feat-img">
                    <span class="blp-feat-badge">FEATURED</span>
                    <img src="{{ asset($featuredBlog->image_path) }}" alt="{{ $featuredBlog->title }}">
                </div>
                <div class="blp-feat-body">
                    <span class="blp-cat">{{ $featuredBlog->category_label }}</span>
                    <h2>{{ $featuredBlog->title }}</h2>
                    <p>{{ $featuredBlog->excerpt }}</p>
                    <a class="blp-feat-btn" href="{{ route('blogs.show', $featuredBlog->slug) }}">Read Full Article →</a>
                </div>
            </article>
        @endif

        <div class="gl-tabs blp-tabs" id="blpTabs" role="tablist" aria-label="Blog categories">
            <button type="button" class="on" data-f="all" role="tab" aria-selected="true">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                All Posts
            </button>
            <button type="button" data-f="fashion" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Z"/></svg>
                Fashion Design
            </button>
            <button type="button" data-f="interior" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 11V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/><path d="M2 12a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5H2z"/></svg>
                Interior Design
            </button>
        </div>

        <div class="blp-grid" id="blpGrid">
            @forelse(($blogs ?? collect()) as $post)
                <article class="blp-card" data-cat="{{ $post->category }}">
                    <div class="blp-card-img">
                        <img src="{{ asset($post->image_path) }}" alt="{{ $post->title }}" loading="lazy">
                    </div>
                    <div class="blp-card-body">
                        <span class="blp-cat">{{ $post->category_label }}</span>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ $post->excerpt }}</p>
                        <div class="blp-card-foot">
                            <span>
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                {{ $post->published_at?->format('M d, Y') ?? $post->created_at?->format('M d, Y') }}
                            </span>
                            <a href="{{ route('blogs.show', $post->slug) }}">Read More →</a>
                        </div>
                    </div>
                </article>
            @empty
                <p style="grid-column:1/-1;text-align:center;padding:32px 0;color:#6c5c63;">Blog articles will appear here soon.</p>
            @endforelse
        </div>

        <div class="blp-news">
            <div class="blp-news-title">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <h2>Stay Updated</h2>
            </div>
            <p>Subscribe to our blog and get the latest updates on design trends, career tips and student stories.</p>
            <form class="blp-news-form" onsubmit="event.preventDefault();alert('Thank you for subscribing to The Design Journal!');this.reset()">
                <input type="email" required placeholder="Enter your email address">
                <button type="submit" aria-label="Subscribe">→</button>
            </form>
        </div>
    </div>
</section>
@endsection
