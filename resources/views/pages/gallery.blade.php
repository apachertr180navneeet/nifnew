@extends('layouts.app')

@section('title', 'Gallery – NIF Global Ghatkopar')
@section('meta_description', 'A glimpse into life at NIF Global Ghatkopar — fashion shows, workshops, industry visits, exhibitions, campus life, and student achievements.')
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero gl-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">GALLERY</div>
            <h1>A Glimpse into<br>Life at NIF Global<br><em>Ghatkopar</em></h1>
            <p>Moments of creativity, learning and industry exposure — from fashion showcases and workshops to campus life and student achievements.</p>
        </div>
    </div>
    <div class="wu-hero-media">
        @php($galleryCollagePath = public_path('images/gallery/gallery-hero-collage.png'))
        <img src="{{ asset('images/gallery/gallery-hero-collage.png') }}{{ file_exists($galleryCollagePath) ? '?v=' . filemtime($galleryCollagePath) : '' }}" alt="NIF Global Ghatkopar campus life and student design collage">
    </div>
</section>

<section class="gl-sec">
    <div class="wrap">
        <div class="gl-head">
            <div class="gl-head-row">
                <span></span>
                <h2>Capturing Moments of Creativity at<br>NIF Global, <em>Ghatkopar</em></h2>
                <span></span>
            </div>
            <p>A visual journey through our campus — showcasing student work, fashion shows, expert workshops, industry interactions, events and everyday learning experiences.</p>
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
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-01.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Student Design Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-02.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Editorial Styling</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-03.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Runway &amp; Studio Shoot</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-04.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Garment Construction</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-05.jpg') }}" alt="Handcrafted Jewellery Showcase – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Jewellery Design</h3>
                    <span>Handcrafted Ring Collection</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-06.jpg') }}" alt="Pearl &amp; Kundan Choker – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Jewellery Design</h3>
                    <span>Pearl &amp; Kundan Choker</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-07.jpg') }}" alt="Bridal Jewellery Set – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Jewellery Design</h3>
                    <span>Bridal Jewellery Display</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-08.jpg') }}" alt="Traditional Choker &amp; Jhumka Set – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Jewellery Design</h3>
                    <span>Traditional Choker Set</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-09.jpg') }}" alt="Layered Necklace Collection – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Jewellery Design</h3>
                    <span>Layered Statement Set</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-10.jpg') }}" alt="Kundan &amp; Meenakari Jewellery – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Jewellery Design</h3>
                    <span>Meenakari &amp; Kundan Set</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-11.jpg') }}" alt="Handcrafted Mirror-Work Bangles – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Accessory Design</h3>
                    <span>Mirror-Work Bangles</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-12.jpg') }}" alt="Student Editorial Group Shoot – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Editorial Group Shoot</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-13.jpg') }}" alt="Contemporary Styling Shoot – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Contemporary Styling</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-14.jpg') }}" alt="Monochrome Editorial Shoot – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Fashion Portfolio</h3>
                    <span>Studio Portrait Series</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-15.jpg') }}" alt="Couture Evening Gown Display – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Couture Design</h3>
                    <span>Tulle Evening Gown</span>
                </div>
            </article>
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/gallery/fashion-16.jpg') }}" alt="Draped Couture Gown – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Couture Design</h3>
                    <span>Floral Appliqué Gown</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-01.jpg') }}" alt="Interior Decor Fountain Workshop – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Tabletop Fountain Craft</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-02.jpg') }}" alt="Student Presenting Workshop Creation – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Student Decor Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-03.jpg') }}" alt="Floral Water Feature Craft – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Floral Water Feature</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-04.jpg') }}" alt="Interior Design Students Workshop – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Campus Group Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-05.jpg') }}" alt="Faculty &amp; Students Workshop Display – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Studio Craft Session</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-06.jpg') }}" alt="Hands-On Interior Workshop – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Creative Decor Lab</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/gallery/workshop-07.jpg') }}" alt="Mirror-Work Pot Fountain – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Design Workshop</h3>
                    <span>Handcrafted Table Accent</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-01.jpg') }}" alt="Campus Event Judging – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Campus Events</h3>
                    <span>Competition Judging</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-02.jpg') }}" alt="Rangoli Competition – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Festive Celebration</h3>
                    <span>Rangoli Art Competition</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-03.jpg') }}" alt="Diya Painting Competition – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Festive Celebration</h3>
                    <span>Diya Painting Activity</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-04.jpg') }}" alt="Mehndi Art Competition – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Campus Events</h3>
                    <span>Mehndi Art Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-05.jpg') }}" alt="Creative Diya &amp; Craft Event – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Festive Celebration</h3>
                    <span>Craft &amp; Colour Session</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-06.jpg') }}" alt="Peacock Craft Painting – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Campus Events</h3>
                    <span>Decorative Art Session</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-07.jpg') }}" alt="Students at Festive Event – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Campus Events</h3>
                    <span>Student Art Activity</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-08.jpg') }}" alt="Rangoli Making at Sanghvi Square Campus – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Festive Celebration</h3>
                    <span>Campus Rangoli Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-09.jpg') }}" alt="Mehndi Competition Participants – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Campus Events</h3>
                    <span>Mehndi Competition</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/gallery/event-10.jpg') }}" alt="Rangoli Art Display – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Festive Celebration</h3>
                    <span>Traditional Art Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="achievements">
                <img src="{{ asset('images/gallery/achievement-01.jpg') }}" alt="Khadi &amp; Upcycling Seminar Certificate Recognition – NIF Global" loading="lazy">
                <div class="gl-cap">
                    <h3>Achievements</h3>
                    <span>Khadi &amp; Upcycling Recognition</span>
                </div>
            </article>
            <article class="gl-card" data-cat="achievements">
                <img src="{{ asset('images/gallery/achievement-02.jpg') }}" alt="Bombay Couture Week Award Presentation – NIF Global Ghatkopar" loading="lazy">
                <div class="gl-cap">
                    <h3>Achievements</h3>
                    <span>Bombay Couture Week Honour</span>
                </div>
            </article>
            <article class="gl-card" data-cat="achievements">
                <img src="{{ asset('images/gallery/achievement-03.jpg') }}" alt="Bombay Couture Week Recognition – NIF Global Ghatkopar" loading="lazy">
                <div class="gl-cap">
                    <h3>Achievements</h3>
                    <span>Bombay Couture Week Recognition</span>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
