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
        <img src="{{ asset('images/why-choose/designer-desk.jpg') }}" alt="Fashion design student sketching at NIF Global Ghatkopar studio">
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
            <button type="button" data-f="campus" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Campus Life
            </button>
            <button type="button" data-f="exhibitions" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                Exhibitions
            </button>
        </div>

        <div class="gl-grid" id="glGrid">
            <article class="gl-card" data-cat="fashion">
                <img src="{{ asset('images/about-page/runway-hero.jpg') }}" alt="Fashion Show – NIF Design Showcase">
                <div class="gl-cap">
                    <h3>Fashion Show</h3>
                    <span>NIF Design Showcase</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops">
                <img src="{{ asset('images/nif-img-21.jpg') }}" alt="Workshops – Textile & Surface Exploration">
                <div class="gl-cap">
                    <h3>Workshops</h3>
                    <span>Textile &amp; Surface Exploration</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/nif-img-22.jpg') }}" alt="Industry Visit – Design Studio Experience">
                <div class="gl-cap">
                    <h3>Industry Visit</h3>
                    <span>Design Studio Experience</span>
                </div>
            </article>
            <article class="gl-card" data-cat="events">
                <img src="{{ asset('images/nif-img-24.jpg') }}" alt="Events – Industry Interaction Series">
                <div class="gl-cap">
                    <h3>Events</h3>
                    <span>Industry Interaction Series</span>
                </div>
            </article>
            <article class="gl-card" data-cat="exhibitions">
                <img src="{{ asset('images/why-choose/designer-mannequin.jpg') }}" alt="Exhibitions – Student Design Display">
                <div class="gl-cap">
                    <h3>Exhibitions</h3>
                    <span>Student Design Display</span>
                </div>
            </article>
            <article class="gl-card" data-cat="campus">
                <img src="{{ asset('images/nif-img-20.jpg') }}" alt="Campus Life – In the Design Studio">
                <div class="gl-cap">
                    <h3>Campus Life</h3>
                    <span>In the Design Studio</span>
                </div>
            </article>
            <article class="gl-card" data-cat="achievements">
                <img src="{{ asset('images/about-award.jpg') }}" alt="Achievements – Student Accolades">
                <div class="gl-cap">
                    <h3>Achievements</h3>
                    <span>Student Accolades</span>
                </div>
            </article>
            <article class="gl-card" data-cat="workshops campus">
                <img src="{{ asset('images/nif-img-23.jpg') }}" alt="Learning Experience – Design Critique & Mentorship">
                <div class="gl-cap">
                    <h3>Learning Experience</h3>
                    <span>Design Critique &amp; Mentorship</span>
                </div>
            </article>
            <article class="gl-card" data-cat="campus events">
                <img src="{{ asset('images/nif-img-25.jpg') }}" alt="Study Tour – Exploring Design Culture">
                <div class="gl-cap">
                    <h3>Study Tour</h3>
                    <span>Exploring Design Culture</span>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
