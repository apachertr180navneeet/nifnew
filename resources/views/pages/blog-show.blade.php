@extends('layouts.app')

@section('title', $blog->meta_title ?: ($blog->title . ' | NIF Global Ghatkopar'))
@section('meta_description', $blog->meta_description ?: $blog->excerpt)
@if (!empty($blog->meta_keywords))
    @section('meta_keywords', $blog->meta_keywords)
@endif
@section('header_class', 'header-dark')

@push('styles')
<style>
.bld-hero {
    min-height: 0 !important;
    padding: clamp(110px, 13vw, 150px) 0 clamp(44px, 6vw, 68px) !important;
}
.bld-hero .wu-hero-inner {
    grid-template-columns: 1fr !important;
    max-width: 960px;
}
.bld-hero .wu-hero-copy {
    max-width: 820px;
}
.bld-hero h1 {
    font-size: clamp(1.85rem, 3.8vw, 3rem) !important;
    line-height: 1.18 !important;
    margin-bottom: 14px !important;
}
.bld-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px 18px;
    color: rgba(255, 240, 236, .84);
    font-size: .92rem;
}
.bld-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.bld-main {
    padding: clamp(32px, 5vw, 64px) 0 clamp(48px, 6vw, 80px);
    background: #fcf6f4;
}
.bld-wrap {
    max-width: 920px;
    margin: 0 auto;
    padding: 0 18px;
}
.bld-card {
    background: #fff;
    border: 1px solid #eadcd8;
    border-radius: 20px;
    padding: clamp(18px, 4vw, 44px);
    box-shadow: 0 14px 36px rgba(45, 10, 20, .06);
}
.bld-top-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 20px;
}
.bld-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #8b0d29;
    font-weight: 600;
    text-decoration: none;
    font-size: .92rem;
}
.bld-back:hover {
    text-decoration: underline;
}
.bld-cat-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    background: #f8eaee;
    color: #8b0d29;
    font-size: .74rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
}
.bld-cover {
    width: 100%;
    max-height: 460px;
    object-fit: cover;
    border-radius: 14px;
    margin-bottom: clamp(20px, 3vw, 30px);
    display: block;
    background: #f3e8e5;
}
.blog-rich-body {
    color: #361b23;
    line-height: 1.82;
    font-size: clamp(.97rem, 1.3vw, 1.05rem);
    overflow-wrap: anywhere;
}
.blog-rich-body h2,
.blog-rich-body h3,
.blog-rich-body h4 {
    font-family: 'DM Serif Display', serif;
    color: #2e0914;
    line-height: 1.28;
    margin: 1.6em 0 .6em;
}
.blog-rich-body h2 { font-size: clamp(1.4rem, 2.4vw, 1.85rem); }
.blog-rich-body h3 { font-size: clamp(1.2rem, 2vw, 1.45rem); }
.blog-rich-body p {
    margin: 0 0 1.05em;
}
.blog-rich-body ul,
.blog-rich-body ol {
    margin: 0 0 1.2em;
    padding-left: 1.35em;
}
.blog-rich-body li {
    margin-bottom: .45em;
}
.blog-rich-body a {
    color: #8b0d29;
    text-decoration: underline;
}
.blog-rich-body blockquote {
    margin: 1.4em 0;
    padding: 14px 18px;
    border-left: 4px solid #8b0d29;
    background: #fdf6f4;
    border-radius: 0 10px 10px 0;
    color: #4f2530;
}
.blog-rich-body img,
.blog-rich-body figure,
.blog-rich-body video,
.blog-rich-body iframe {
    max-width: 100% !important;
    height: auto !important;
    border-radius: 12px;
    margin: 16px 0;
}
.blog-rich-body table {
    display: block;
    width: 100%;
    overflow-x: auto;
    border-collapse: collapse;
    margin: 18px 0;
    font-size: .92rem;
}
.blog-rich-body th,
.blog-rich-body td {
    border: 1px solid #eadcd8;
    padding: 10px 12px;
    text-align: left;
    min-width: 120px;
}
.blog-rich-body th {
    background: #fdf4f1;
    color: #2e0914;
    font-weight: 600;
}
.bld-cta-box {
    margin-top: 32px;
    padding: clamp(18px, 3vw, 28px);
    border-radius: 14px;
    background: linear-gradient(135deg, #3a0615 0%, #6d0b24 100%);
    color: #fff;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.bld-cta-box h3 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(1.25rem, 2.2vw, 1.55rem);
    margin: 0 0 4px;
}
.bld-cta-box p {
    margin: 0;
    color: rgba(255, 240, 236, .85);
    font-size: .92rem;
}
.bld-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 22px;
    border-radius: 999px;
    background: #fff;
    color: #6d0b24;
    font-weight: 700;
    text-decoration: none;
    font-size: .92rem;
    white-space: nowrap;
}
.bld-related {
    margin-top: clamp(36px, 5vw, 52px);
}
.bld-related h2 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(1.5rem, 2.6vw, 1.95rem);
    color: #2e0914;
    margin: 0 0 20px;
}
.bld-related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}
@media (max-width: 640px) {
    .bld-card {
        border-radius: 14px;
        padding: 16px;
    }
    .bld-cover {
        border-radius: 10px;
        max-height: 240px;
    }
    .bld-cta-btn {
        width: 100%;
    }
}
</style>
@endpush

@section('content')
<section class="wu-hero ct-hero bld-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">{{ $blog->category_label }}</div>
            <h1>{{ $blog->title }}</h1>
            <div class="bld-meta">
                <span>
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    {{ $blog->published_at?->format('M d, Y') ?? $blog->created_at?->format('M d, Y') }}
                </span>
                <span>&bull; NIF Global Ghatkopar</span>
            </div>
        </div>
    </div>
</section>

<section class="bld-main">
    <div class="bld-wrap">
        <article class="bld-card">
            <div class="bld-top-bar">
                <a href="{{ route('blogs') }}" class="bld-back">&larr; Back to All Blogs</a>
                <span class="bld-cat-pill">{{ $blog->category_label }}</span>
            </div>

            <img class="bld-cover" src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}">

            @php
                $cleanContent = preg_replace(
                    '/^\s*(?:<(?:figure|p|div)[^>]*>\s*(?:<a[^>]*>\s*)?<img\b[^>]*>(?:\s*<\/a>)?\s*(?:<figcaption[^>]*>.*?<\/figcaption>\s*)?<\/(?:figure|p|div)>|<img\b[^>]*>)\s*/is',
                    '',
                    (string) $blog->content,
                    1
                );
            @endphp
            <div class="blog-rich-body">
                {!! $cleanContent !!}
            </div>

            <div class="bld-cta-box">
                <div>
                    <h3>Ready to Start Your Design Career?</h3>
                    <p>Talk to our admissions counsellors at NIF Global Ghatkopar for 2027 batches.</p>
                </div>
                <a href="{{ route('contact') }}" class="bld-cta-btn">Enquire Now &rarr;</a>
            </div>
        </article>

        @if(($relatedBlogs ?? collect())->isNotEmpty())
            <div class="bld-related">
                <h2>Related Articles</h2>
                <div class="bld-related-grid">
                    @foreach($relatedBlogs as $rel)
                        <article class="blp-card">
                            <div class="blp-card-img">
                                <img src="{{ asset($rel->image_path) }}" alt="{{ $rel->title }}" loading="lazy">
                            </div>
                            <div class="blp-card-body">
                                <span class="blp-cat">{{ $rel->category_label }}</span>
                                <h3>{{ $rel->title }}</h3>
                                <p>{{ $rel->excerpt }}</p>
                                <div class="blp-card-foot">
                                    <span>{{ $rel->published_at?->format('M d, Y') }}</span>
                                    <a href="{{ route('blogs.show', $rel->slug) }}">Read More →</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
