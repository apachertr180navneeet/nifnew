@extends('layouts.app')

@section('title', $about?->meta_title ?? 'About Us – NIF Global Ghatkopar')
@section('meta_description', $about?->meta_description ?? 'About NIF Global Ghatkopar – Premier Institute for Fashion & Interior Design in Mumbai. Explore our journey, directors message, mission, vision, and industry collaborations.')
@section('header_class', 'header-dark')

@section('content')
<section class="abp-hero">
    <div class="abp-hero-inner">
        <div class="abp-hero-copy">
            <div class="eyebrow">{{ $about?->page_eyebrow ?? 'ABOUT US' }}</div>
            <h1>{{ $about?->page_title ?? 'About NIF Global Ghatkopar' }}</h1>
            <p class="abp-hero-sub">{{ $about?->page_subtitle ?? 'Premier Institute for Fashion & Interior Design in Mumbai' }}</p>
            <p class="abp-hero-desc">{{ $about?->page_description ?? 'At NIF Global Ghatkopar, we believe in shaping creative talent for the ever-evolving world of design. We offer industry-relevant education in Fashion Design, Interior Design and Design Management, combining creativity, practical learning and global exposure to build successful careers.' }}</p>
            <a class="abp-btn" href="{{ $about?->page_cta_url ?? route('programmes') }}">
                {{ $about?->page_cta_text ?? 'Our Programmes' }}
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
        <div class="abp-hero-media">
            <img src="{{ asset($about?->page_hero_image ?? 'images/about-page/about-group.jpg') }}" alt="NIF Global Ghatkopar students and faculty at Lakme Fashion Week">
        </div>
    </div>
</section>

<section class="abp-journey-sec">
    <div class="wrap abp-journey-grid">
        <div class="abp-journey-col">
            <div class="abp-journey-head">
                <h2>{{ $about?->journey_title ?? 'Our Journey' }}</h2>
                <p>{{ $about?->journey_subtitle ?? 'A legacy of design education, growing with the industry.' }}</p>
            </div>
            <ol class="abp-timeline">
                @foreach(($about?->journey_items ?? []) as $item)
                    <li>
                        <span class="abp-year">{{ $item['year'] ?? '' }}</span>
                        <span class="abp-text">{{ $item['text'] ?? '' }}</span>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="abp-directors-col">
            <h2>Director’s <em>Message</em></h2>
            <div class="abp-directors-grid">
                @foreach($directors as $director)
                    <article class="abp-director-card">
                        @if(!empty($director->slug))
                            <a href="{{ route('directors.show', $director->slug) }}" style="display:block;color:inherit;text-decoration:none;">
                                <img src="{{ asset($director->image_path) }}" alt="{{ $director->name }} — {{ $director->role }}">
                                <h3>{{ $director->name }}</h3>
                                <span class="abp-role">{{ $director->role }}</span>
                                <p>{{ $director->bio }}</p>
                                <span style="display:inline-block;margin-top:8px;color:#8b0d29;font-size:.86rem;font-weight:600;">Read More &rarr;</span>
                            </a>
                        @else
                            <img src="{{ asset($director->image_path) }}" alt="{{ $director->name }} — {{ $director->role }}">
                            <h3>{{ $director->name }}</h3>
                            <span class="abp-role">{{ $director->role }}</span>
                            <p>{{ $director->bio }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="abp-mv-sec">
    <div class="wrap abp-mv-grid">
        <div class="abp-mv-photo">
            <img src="{{ asset($about?->mv_image ?? 'images/about-page/mission-vision-session.jpg') }}" alt="NIF Global Ghatkopar design session">
        </div>
        <div class="abp-mv-title">
            <h2>{{ $about?->mv_title ?? 'Our Mission & Vision' }}</h2>
        </div>
        <div class="abp-mv-items">
            <div class="abp-mv-item">
                <span class="abp-mv-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/><path d="M16 8l4-4"/></svg>
                </span>
                <h3>{{ $about?->mission_title ?? 'Mission' }}</h3>
                <p>{{ $about?->mission_text ?? '' }}</p>
            </div>
            <div class="abp-mv-item">
                <span class="abp-mv-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
                <h3>{{ $about?->vision_title ?? 'Vision' }}</h3>
                <p>{{ $about?->vision_text ?? '' }}</p>
            </div>
        </div>
    </div>
</section>

<section class="abp-div-band">
    <div class="wrap abp-div-grid">
        <h2>{{ $about?->diversity_title ?? 'Diversity of Programmes' }}</h2>
        <p>{{ $about?->diversity_text ?? '' }}</p>
        <div class="abp-div-media">
            <img src="{{ asset($about?->diversity_image ?? 'images/why-choose/sketch-gown.jpg') }}" alt="Fashion design fabric swatches and sketches">
        </div>
    </div>
</section>

<section id="testimonials" class="abp-collab-sec">
    <div class="wrap abp-collab-grid">
        <div class="abp-collab-copy">
            <h2>{{ $about?->collab_title ?? 'Our Mission, Vision & Industry Collaborations' }}</h2>
            <ul class="abp-checks">
                @foreach(($about?->collab_points ?? []) as $point)
                    <li>
                        <span class="abp-chk" aria-hidden="true">✓</span>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="abp-testi-wrap">
            <div class="abp-testi-card">
                <div class="abp-testi-quote">
                    <span class="abp-qmark" aria-hidden="true">“</span>
                    <blockquote id="abpQuoteText">“Attending NIF’s fashion designing classes was transformative. The curriculum blended theory with practical skills, and the supportive instructors shaped my passion for design. Participating in New York Fashion Week as a dress designer was exhilarating.”</blockquote>
                    <cite id="abpQuoteAuthor">VANSHIKA BHANUSHALI — Fashion Design</cite>
                </div>
                <div class="abp-testi-photo">
                    <img id="abpQuoteImg" data-base="{{ asset('images/testimonials') }}" src="{{ asset('images/testimonials/vanshika.webp') }}" alt="Vanshika Bhanushali — NIF Global Ghatkopar">
                </div>
            </div>
            <div class="abp-testi-dots" id="abpTestiDots" role="tablist" aria-label="Student testimonials">
                <button type="button" class="on" data-idx="0" aria-label="Testimonial 1"></button>
                <button type="button" data-idx="1" aria-label="Testimonial 2"></button>
                <button type="button" data-idx="2" aria-label="Testimonial 3"></button>
                <button type="button" data-idx="3" aria-label="Testimonial 4"></button>
                <button type="button" data-idx="4" aria-label="Testimonial 5"></button>
                <button type="button" data-idx="5" aria-label="Testimonial 6"></button>
                <button type="button" data-idx="6" aria-label="Testimonial 7"></button>
            </div>
        </div>
    </div>
</section>

<section class="abp-why-strip">
    <div class="wrap abp-why-grid">
        <h2>Why<br><em>Choose Us</em></h2>
        <div class="abp-why-items">
            <div class="abp-why-item">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>
                <span>Expert Faculty<br>with Industry<br>Backgrounds</span>
            </div>
            <div class="abp-why-item">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                <span>Focused<br>Learning<br>Environment</span>
            </div>
            <div class="abp-why-item">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span>Industry-Ready<br>Curriculum</span>
            </div>
            <div class="abp-why-item">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.7.6 1 1.4 1 2.3h6c0-.9.3-1.7 1-2.3A7 7 0 0 0 12 2z"/></svg>
                <span>Design Thinking<br>&amp; Innovation</span>
            </div>
            <div class="abp-why-item">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 0 0 1.4 0l4.6-4.6a2 2 0 0 0 0-2.8l-2.6-2.6a2 2 0 0 0-2.8 0L12 10.6"/><path d="m7 11 4-4a2 2 0 0 1 2.8 0l.7.7"/><path d="M3 12l4 4 2-2"/></svg>
                <span>Placement &amp;<br>Career Guidance</span>
            </div>
        </div>
    </div>
    <img class="bl-silk" src="{{ asset('images/nif-img-29.jpg') }}" alt="" aria-hidden="true">
</section>
@endsection
