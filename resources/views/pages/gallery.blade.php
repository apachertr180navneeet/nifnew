@extends('layouts.app')

@section('title', 'Student Life & Gallery – NIF Global Ghatkopar')
@section('meta_description', 'Explore campus life, fashion & interior studios, workshops, and student events at NIF Global Ghatkopar.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Student Life',
    'heading' => 'Student Life &amp; <em>Campus Gallery</em>',
    'subtitle' => 'Experiential learning, studio workshops, and vibrant student culture at NIF Global Ghatkopar.'
])

<section id="gallery" class="gal-ref">
    <img class="gal-tr" src="{{ asset('images/nif-img-18.jpg') }}" alt="" aria-hidden="true">
    <img class="gal-bl" src="{{ asset('images/nif-img-19.jpg') }}" alt="" aria-hidden="true">
    <div class="wrap">
        <div class="gal-eyebrow"><span></span>GALLERY<span></span></div>
        <h2 class="gal-title">A Glimpse Into <em>Campus Life</em></h2>
        <p class="gal-sub">Experiential learning, creative exploration and vibrant student life—<br>see what makes NIF Global, Ghatkopar a hub for design talent.</p>
        <div class="gal-filters">
            <button class="on" data-f="all">All</button>
            <button data-f="fashion">👗 Fashion Design</button>
            <button data-f="interior">🛋 Interior Design</button>
            <button data-f="beauty">🖌 Beauty Design</button>
            <button data-f="campus">👥 Campus Life</button>
            <button data-f="events">☆ Events &amp; Workshops</button>
        </div>
        <div class="gal-view">
            <button class="gal-arr l" aria-label="Previous">‹</button>
            <div class="gal-clip">
                <div class="gal-track">
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/nif-img-20.jpg') }}" alt="Student stitching at a sewing machine"></figure>
                    <figure class="gal-item" data-cat="fashion events"><img src="{{ asset('images/nif-img-21.jpg') }}" alt="Student hand-finishing a garment"></figure>
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/nif-img-22.jpg') }}" alt="Student working on fabric in the studio"></figure>
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/nif-img-23.jpg') }}" alt="Student stitching at a sewing machine"></figure>
                    <figure class="gal-item" data-cat="fashion events"><img src="{{ asset('images/nif-img-24.jpg') }}" alt="Student hand-finishing a garment"></figure>
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/nif-img-25.jpg') }}" alt="Student working on fabric in the studio"></figure>
                </div>
                <p class="gal-empty">Photos coming soon.</p>
            </div>
            <button class="gal-arr r" aria-label="Next">›</button>
        </div>
        <div class="gal-dots"></div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="eyebrow">Campus Highlights</div>
        <h2>Life Beyond The <em>Classroom</em></h2>
        <div class="inner-cards-3">
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-20.jpg') }}" alt="Design Labs">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Studios</span>
                    <h3>Hands-On Pattern &amp; Sewing Labs</h3>
                    <p>Dedicated workstations for pattern drafting, draping, tailoring, and surface ornamentation.</p>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-22.jpg') }}" alt="Creative Exploration">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Culture</span>
                    <h3>Collaborative Design Community</h3>
                    <p>Peer critiques, mood-board sessions, and team exhibitions that build real studio confidence.</p>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-31.jpg') }}" alt="Student Workshops">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Events</span>
                    <h3>Annual Shows &amp; Competitions</h3>
                    <p>Showcase original garments and interior concepts before industry jurors and guests.</p>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
