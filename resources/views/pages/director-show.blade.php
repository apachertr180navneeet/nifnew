@extends('layouts.app')

@section('title', $director->meta_title ?: ($director->name . ' – ' . $director->role . ' | NIF Global Ghatkopar'))
@section('meta_description', $director->meta_description ?: \Illuminate\Support\Str::limit($director->bio, 155, ''))
@if (!empty($director->meta_keywords))
    @section('meta_keywords', $director->meta_keywords)
@endif
@section('header_class', 'header-dark')

@push('styles')
<style>
.dir-hero {
    min-height: 0 !important;
    padding: clamp(110px, 13vw, 150px) 0 clamp(44px, 6vw, 66px) !important;
}
.dir-hero .wu-hero-inner {
    grid-template-columns: 1fr !important;
    max-width: 980px;
}
.dir-main {
    padding: clamp(32px, 5vw, 64px) 0 clamp(48px, 6vw, 80px);
    background: #fcf6f4;
}
.dir-wrap {
    max-width: 980px;
    margin: 0 auto;
    padding: 0 18px;
}
.dir-card {
    background: #fff;
    border: 1px solid #eadcd8;
    border-radius: 20px;
    padding: clamp(20px, 4vw, 44px);
    box-shadow: 0 14px 36px rgba(45, 10, 20, .06);
}
.dir-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: clamp(22px, 4vw, 42px);
    align-items: start;
}
.dir-photo img {
    width: 100%;
    aspect-ratio: 4 / 4.2;
    object-fit: cover;
    object-position: top center;
    border-radius: 16px;
    border: 1px solid #eadcd8;
    display: block;
}
.dir-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #8b0d29;
    font-weight: 600;
    text-decoration: none;
    font-size: .92rem;
    margin-bottom: 20px;
}
.dir-back:hover { text-decoration: underline; }
.dir-role-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    background: #f8eaee;
    color: #8b0d29;
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.dir-copy h2 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(1.7rem, 3vw, 2.35rem);
    color: #2e0914;
    margin: 0 0 14px;
    line-height: 1.2;
}
.dir-bio {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #361b23;
}
.dir-bio p { margin: 0 0 1em; }
.dir-bio ul, .dir-bio ol { margin: 0 0 1.2em; padding-left: 1.35em; }
.dir-bio h2, .dir-bio h3, .dir-bio h4 {
    font-family: 'DM Serif Display', serif;
    color: #2e0914;
    margin: 1.4em 0 .5em;
}
.dir-other {
    margin-top: clamp(36px, 5vw, 52px);
}
.dir-other h2 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(1.45rem, 2.5vw, 1.9rem);
    color: #2e0914;
    margin: 0 0 18px;
}
.dir-other-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}
@media (max-width: 760px) {
    .dir-grid {
        grid-template-columns: 1fr;
    }
    .dir-photo {
        max-width: 300px;
        margin: 0 auto;
    }
    .dir-copy {
        text-align: center;
    }
}
</style>
@endpush

@section('content')
<section class="wu-hero ct-hero dir-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">DIRECTOR’S MESSAGE</div>
            <h1>{{ $director->name }}</h1>
            <p>{{ $director->role }} &bull; NIF Global Ghatkopar</p>
        </div>
    </div>
</section>

<section class="dir-main">
    <div class="dir-wrap">
        <article class="dir-card">
            <a href="{{ route('about') }}" class="dir-back">&larr; Back to About Us</a>
            <div class="dir-grid">
                <div class="dir-photo">
                    <img src="{{ asset($director->image_path) }}" alt="{{ $director->name }} — {{ $director->role }}">
                </div>
                <div class="dir-copy">
                    <span class="dir-role-pill">{{ $director->role }}</span>
                    <h2>{{ $director->name }}</h2>
                    <div class="dir-bio">
                        @if(!empty($director->full_message))
                            {!! $director->full_message !!}
                        @else
                            <p>{{ $director->bio }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </article>

        @if(($otherDirectors ?? collect())->isNotEmpty())
            <div class="dir-other">
                <h2>Meet Other <em>Directors</em></h2>
                <div class="dir-other-grid">
                    @foreach($otherDirectors as $other)
                        <article class="abp-director-card" style="background:#fff;border:1px solid #eadcd8;border-radius:16px;padding:16px;">
                            <a href="{{ route('directors.show', $other->slug) }}" style="display:block;color:inherit;text-decoration:none;">
                                <img src="{{ asset($other->image_path) }}" alt="{{ $other->name }} — {{ $other->role }}">
                                <h3>{{ $other->name }}</h3>
                                <span class="abp-role">{{ $other->role }}</span>
                                <p>{{ $other->bio }}</p>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
