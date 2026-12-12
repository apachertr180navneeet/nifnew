@extends('layouts.app')

@section('title', $blog->meta_title ?: ($blog->title . ' | NIF Global Ghatkopar'))
@section('meta_description', $blog->meta_description ?: $blog->excerpt)
@if (!empty($blog->meta_keywords))
    @section('meta_keywords', $blog->meta_keywords)
@endif
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero ct-hero blp-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">{{ $blog->category_label }}</div>
            <h1>{{ $blog->title }}</h1>
            <p>{{ $blog->published_at?->format('M d, Y') ?? $blog->created_at?->format('M d, Y') }} &bull; NIF Global Ghatkopar</p>
        </div>
    </div>
    <div class="wu-hero-media">
        <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}">
    </div>
</section>

<section class="blp-main">
    <div class="wrap" style="max-width: 920px;">
        <article style="background:#fff;border:1px solid #eadcd8;border-radius:18px;padding:clamp(22px,4vw,42px);box-shadow:0 14px 36px rgba(45,10,20,.06);">
            <div style="margin-bottom:18px;">
                <a href="{{ route('blogs') }}" style="color:#8b0d29;font-weight:600;text-decoration:none;font-size:.92rem;">&larr; Back to All Blogs</a>
            </div>
            <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" style="width:100%;max-height:420px;object-fit:cover;border-radius:14px;margin-bottom:24px;">
            <div class="blog-rich-body" style="color:#361b23;line-height:1.8;font-size:1.02rem;">
                {!! $blog->content !!}
            </div>
        </article>

        @if(($relatedBlogs ?? collect())->isNotEmpty())
            <div style="margin-top:44px;">
                <h2 style="font-family:'DM Serif Display',serif;font-size:1.8rem;color:#2e0914;margin-bottom:18px;">Related Articles</h2>
                <div class="blp-grid">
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
