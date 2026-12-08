@extends('layouts.app')

@section('title', 'Industry Exposure – NIF Global Ghatkopar')
@section('meta_description', 'Global runway showcases, Lakme Fashion Week, New York, London & Dubai Fashion Weeks, workshops, and industry internships at NIF Global Ghatkopar.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Industry Exposure',
    'heading' => 'Global Platforms &amp; <em>Industry Exposure</em>',
    'subtitle' => 'Step beyond the classroom onto international fashion weeks, live design showcases, studio visits, and industry internships.'
])

<div class="fwk">
    <div class="wrap">
        <div class="fbar">
            <p>Be a part of the world of<br>design, fashion &amp; creativity</p>
            <span>NEW YORK<br>FASHION<br>WEEK</span>
            <span>LONDON<br>FASHION<br>WEEK</span>
            <span class="th">DUBAI<br>FASHION<br>WEEK</span>
            <span class="th">LAKMÉ<br>FASHION<br>WEEK</span>
        </div>
    </div>
</div>

<section class="inner-sec">
    <div class="wrap inner-grid">
        <div class="inner-media">
            <img src="{{ asset('images/nif-img-21.jpg') }}" alt="Students preparing garments for runway showcase">
        </div>
        <div class="inner-copy">
            <div class="eyebrow">Runway to Real World</div>
            <h2>Real Industry Experience <em>Before Graduation</em></h2>
            <p>At NIF Global Ghatkopar, learning extends far beyond textbooks. Students collaborate with stylists, backstage teams, textile houses, and interior studios to understand real production timelines and client expectations.</p>
            <ul class="inner-points">
                <li><div><b>International &amp; National Fashion Weeks</b><span>Backstage &amp; showcase opportunities across New York, London, Dubai, and Lakmé Fashion Week.</span></div></li>
                <li><div><b>Live Studio &amp; Site Visits</b><span>Regular visits to manufacturing units, export houses, interior sites, and trade exhibitions.</span></div></li>
                <li><div><b>Internships &amp; Placements</b><span>Guided internships with leading designers, architecture firms, and retail brands.</span></div></li>
            </ul>
            <a class="btn" href="{{ route('contact') }}">Apply for 2027 Batch ↗</a>
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="eyebrow">Experiential Learning</div>
        <h2>How Students Gain <em>Edge</em></h2>
        <div class="inner-cards-3">
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-20.jpg') }}" alt="Workshop and garment construction">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Workshops</span>
                    <h3>Masterclasses &amp; Juries</h3>
                    <p>Critiques and portfolio reviews conducted by practising designers, stylists, and interior architects.</p>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-22.jpg') }}" alt="Textile and material exploration">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Exhibitions</span>
                    <h3>Annual Design Showcases</h3>
                    <p>Present original collections and spatial concepts to industry guests, media, and recruiters.</p>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-24.jpg') }}" alt="Hand-finishing couture details">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Careers</span>
                    <h3>Placement Cell Support</h3>
                    <p>Dedicated mock interviews, portfolio curation, and direct recruiter connections across India.</p>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
