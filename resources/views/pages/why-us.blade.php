@extends('layouts.app')

@section('title', 'Why Us – NIF Global Ghatkopar')
@section('meta_description', 'Why Choose NIF Global Ghatkopar? Explore our key highlights: Fashion Weeks, Govt. Recognised courses, 100% Placement Assistance, World Class Infrastructure, and Industry Collaborations.')
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">WHY US</div>
            <h1>Why Choose<br>NIF Global<br><em>Ghatkopar?</em></h1>
            <p>A premier design institute in Mumbai, empowering creative minds with industry-driven learning, expert mentorship and global exposure in Fashion, Interior and Design Management.</p>
            <a class="wu-btn" href="{{ route('programmes') }}">
                Explore Programmes
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>
    <div class="wu-hero-media">
        <img src="{{ asset('images/why-choose/wu-hero-studio.jpg') }}" alt="Fashion mannequin draped in crimson silk in a design studio">
    </div>
</section>

<section class="wu-highlights">
    <div class="wrap">
        <div class="wu-sec-head">
            <span></span>
            <h2>Our Key <em>Highlights</em></h2>
            <span></span>
        </div>

        <div class="wu-cards">
            <article class="wu-card">
                <div class="wu-card-copy">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>
                    <h3>Fashion Weeks</h3>
                    <p>Opportunities to participate in leading fashion weeks and industry showcases.</p>
                </div>
                <div class="wu-card-img">
                    <img src="{{ asset('images/about-page/runway-hero.jpg') }}" alt="Fashion Weeks">
                </div>
            </article>

            <article class="wu-card">
                <div class="wu-card-copy">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/></svg>
                    <h3>Govt. Recognised</h3>
                    <p>Programmes aligned with national standards and industry needs.</p>
                </div>
                <div class="wu-card-img">
                    <img src="{{ asset('images/about-award.jpg') }}" alt="Government Recognised Certifications">
                </div>
            </article>

            <article class="wu-card">
                <div class="wu-card-copy">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                    <h3>100% Placement Asst.</h3>
                    <p>Dedicated support for internships, live projects and final placements.</p>
                </div>
                <div class="wu-card-img">
                    <img src="{{ asset('images/nif-img-21.jpg') }}" alt="Placement Assistance">
                </div>
            </article>

            <article class="wu-card">
                <div class="wu-card-copy">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    <h3>Centrally Located</h3>
                    <p>Conveniently situated in the heart of Ghatkopar with excellent connectivity.</p>
                </div>
                <div class="wu-card-img">
                    <img src="{{ asset('images/nif-img-31.jpg') }}" alt="NIF Global Ghatkopar Campus">
                </div>
            </article>

            <article class="wu-card">
                <div class="wu-card-copy">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l5-3v15M8 21V8l6-3v16M14 21V11h6v10M2 21h20"/></svg>
                    <h3>World Class Infra</h3>
                    <p>Modern studios, design labs and industry-grade resources for a hands-on learning experience.</p>
                </div>
                <div class="wu-card-img">
                    <img src="{{ asset('images/nif-img-20.jpg') }}" alt="World Class Design Infrastructure">
                </div>
            </article>

            <article class="wu-card">
                <div class="wu-card-copy">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 0 0 1.4 0l4.6-4.6a2 2 0 0 0 0-2.8l-2.6-2.6a2 2 0 0 0-2.8 0L12 10.6"/><path d="m7 11 4-4a2 2 0 0 1 2.8 0l.7.7"/></svg>
                    <h3>Industry Collaborations</h3>
                    <p>Regular interactions, workshops and live projects with leading brands and professionals.</p>
                </div>
                <div class="wu-card-img">
                    <img src="{{ asset('images/why-choose/sketch-gown.jpg') }}" alt="Industry Collaborations">
                </div>
            </article>
        </div>
    </div>
</section>

<section class="wu-stats-band">
    <div class="wu-stats-inner">
        <div class="wu-stats-media">
            <img src="{{ asset('images/why-choose/designer-desk.jpg') }}" alt="Designer sketching fashion illustrations">
        </div>
        <div class="wu-stats-title">
            <h2>A Design Institute<br>That Prepares You<br>for the <em>Real World</em></h2>
        </div>
        <div class="wu-stats-list">
            <div class="wu-stat-row">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>
                <div><b>20+</b><span>Years of Design Education</span></div>
            </div>
            <div class="wu-stat-row">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                <div><b>5000+</b><span>Alumni in the Industry</span></div>
            </div>
            <div class="wu-stat-row">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l5-3v15M8 21V8l6-3v16M14 21V11h6v10M2 21h20"/></svg>
                <div><b>100+</b><span>Industry Partnerships</span></div>
            </div>
        </div>
    </div>
</section>

<section class="wu-faq-sec">
    <div class="wrap">
        <div class="wu-sec-head">
            <span></span>
            <h2>FAQs</h2>
            <span></span>
        </div>

        <div class="wu-faq-list">
            <details class="wu-fq" open>
                <summary>What kind of fashion events can students participate in?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Our students get exclusive opportunities to participate in prestigious events such as Lakmé Fashion Week, London Fashion Week, New York Fashion Week and Dubai Fashion Week. These platforms allow students to present their designs, network with professionals, and gain real-world industry exposure.</p>
            </details>
            <details class="wu-fq">
                <summary>Are your courses government-recognised?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Yes. All our programmes are approved by NSDC / Skill India alongside NIF Global and London School of Trends (LST) certifications.</p>
            </details>
            <details class="wu-fq">
                <summary>Do you offer flexible learning options?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>We offer 1-year certificate, 3-year B.Voc, 4-year B.Des, and 2-year M.Voc pathways with easy EMI and 0% interest fee plans.</p>
            </details>
            <details class="wu-fq">
                <summary>What support do students receive for job placements?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Our placement cell provides portfolio curation, resume-building, mock interviews, live internships, and direct recruiter connections.</p>
            </details>
            <details class="wu-fq">
                <summary>How convenient is the institute's location for daily commuting?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Located at Sanghvi Square, Ghatkopar West, Mumbai — just minutes from Ghatkopar Metro and Railway Stations for effortless daily commuting.</p>
            </details>
        </div>
    </div>
    <img class="bl-silk" src="{{ asset('images/nif-img-29.jpg') }}" alt="" aria-hidden="true">
</section>
@endsection
