@extends('layouts.app')

@section('title', 'Programmes – NIF Global Ghatkopar')
@section('meta_description', 'Explore Fashion Design, Interior Design, and Design & Retail Management programmes at NIF Global Ghatkopar — certificate, diploma, B.Des, B.Voc, and M.Voc.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Programmes',
    'heading' => 'Our Design <em>Programmes</em>',
    'subtitle' => 'Industry-relevant certificate, diploma, undergraduate, and postgraduate programmes in Fashion, Interior Design, and Design Management.'
])

<section class="inner-sec">
    <div class="wrap">
        <div class="eyebrow">Core Specialisations</div>
        <h2>Choose Your Creative <em>Path</em></h2>
        <div class="inner-cards-3">
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-06.jpg') }}" alt="Fashion Design">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Fashion</span>
                    <h3>Fashion Design</h3>
                    <p>Master illustration, pattern making, draping, textile science, garment construction, and runway collection development.</p>
                    <a class="btn" href="#programme-details">View Eligibility →</a>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-07.jpg') }}" alt="Interior Design">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Interior</span>
                    <h3>Interior Design</h3>
                    <p>Learn spatial planning, AutoCAD, 3D visualization, lighting, materials, and residential &amp; commercial interior execution.</p>
                    <a class="btn" href="#programme-details">View Eligibility →</a>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-08.jpg') }}" alt="Design & Retail Management">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Management</span>
                    <h3>Design &amp; Retail Management</h3>
                    <p>Combine creative direction with luxury retail, visual merchandising, fashion marketing, and brand strategy.</p>
                    <a class="btn" href="{{ route('contact') }}">Enquire Now →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="programmes" class="programmes-reference">
    <div class="wrap">
        <div id="programme-details" class="programme-details">
            <aside class="programme-sidebar">
                <h3>Our<br>Programmes<br>In Detail</h3>
                <img src="{{ asset('images/nif-img-09.png') }}" alt="Fashion illustration of a flowing red gown">
            </aside>
            <div class="programme-table-area">
                <div class="tabs" role="tablist" aria-label="Programme category">
                    <button class="tab on" data-t="f" role="tab" aria-selected="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>
                        Fashion Design
                    </button>
                    <button class="tab" data-t="i" role="tab" aria-selected="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12V7a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v5M5 11H3v8h18v-8h-2M5 15h14M6 19v3m12-3v3"/></svg>
                        Interior Design
                    </button>
                </div>
                <div class="programme-table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Programme</th>
                                <th>Eligibility</th>
                            </tr>
                        </thead>
                        <tbody id="tb"></tbody>
                    </table>
                </div>
                <div class="programme-note">
                    <span class="programme-seal">♙</span>
                    <b>All courses are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra.</b>
                    <span>In addition to the above, the student will continue to get NIF Global / LST Certificates.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="cta-strip">
            <div>
                <h2>Need Help Selecting the Right Course?</h2>
                <p>Speak with our academic counsellors for personalised guidance on fees, EMI options, and 2027 admissions.</p>
            </div>
            <a class="btn" href="{{ route('contact') }}">Book Counselling ↗</a>
        </div>
    </div>
</section>
@endsection
