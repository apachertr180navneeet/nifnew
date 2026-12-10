@extends('layouts.app')

@section('title', 'Best Interior Design Institute in Mumbai – NIF Global Ghatkopar')
@section('meta_description', 'Best Interior Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Interior Design courses with practical studio training.')
@section('header_class', 'header-dark')

@section('content')
<section class="fd-hero-strip" aria-label="Interior Design Studio">
    <img src="{{ asset('images/programmes/interior-hero-wide.jpg') }}" alt="Interior design perspective sketch, material swatches, architectural ruler and brass dividers">
    <svg class="fd-arc-bl" viewBox="0 0 240 150" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 0 C25 75 95 130 240 150 L0 150 Z" fill="#8e0d2b"/>
        <path d="M0 34 C22 94 78 134 195 150 L0 150 Z" fill="#59081d"/>
    </svg>
    <svg class="fd-arc-tr" viewBox="0 0 240 150" preserveAspectRatio="none" aria-hidden="true">
        <path d="M240 150 C215 75 145 20 0 0 L240 0 Z" fill="#8e0d2b"/>
        <path d="M240 116 C218 56 162 16 45 0 L240 0 Z" fill="#59081d"/>
    </svg>
</section>

<section class="fd-main">
    <div class="wrap">
        <div class="fd-head">
            <h1>Best Interior Design Institute in<br><em>Mumbai</em></h1>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-banner">
            <div class="fd-banner-copy">
                <h2>Interior Design Courses Tailored for Creativity &amp; Industry Needs</h2>
                <p>At NIF Global Ghatkopar, we offer industry-relevant Interior Design programmes that blend spatial aesthetics with practical engineering. Our curriculum covers AutoCAD, 3D visualization, lighting, material sourcing, and live site execution for residential and commercial spaces.</p>
            </div>
            <div class="fd-banner-media">
                <img src="{{ asset('images/programmes/interior-studio-drafting.jpg') }}" alt="Interior designer drafting architectural floor plan with material swatches">
            </div>
        </div>

        <div class="fd-head fd-head-sub">
            <h2>Our Curriculum | Practical Learning |<br><em>Real-World Projects</em></h2>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-pathways">
            <div class="fd-path-item">
                <span>4 Years B.Des</span>
                <b>in Interior Design</b>
            </div>
            <div class="fd-path-item">
                <span>3 Years BVoc</span>
                <b>in Interior Design</b>
            </div>
            <div class="fd-path-item">
                <span>4 Years Super Specialization</span>
                <b>in Interior Design</b>
            </div>
            <div class="fd-path-item">
                <span>3 Years Specialization Certificate</span>
                <b>in Interior Design</b>
            </div>
            <div class="fd-path-item">
                <span>2 Years Advanced Certificate</span>
                <b>in Interior Design</b>
            </div>
            <div class="fd-path-item">
                <span>1 Year Foundation Certificate</span>
                <b>in Interior Design</b>
            </div>
        </div>

        <div class="fd-pillars">
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l5-3v15M8 21V8l6-3v16M14 21V11h6v10M2 21h20"/></svg>
                <span>Live Site<br>Visits</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                <span>CAD &amp; 3D<br>Studio Labs</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                <span>Expert<br>Mentorship</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/></svg>
                <span>Placement<br>Support</span>
            </div>
        </div>

        <div class="fd-head fd-head-sub">
            <h2>International <em>Certification</em> Programs</h2>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-cert-grid">
            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/programmes/interior-studio-drafting.jpg') }}" alt="One-Year Foundation Program">
                </div>
                <div class="fd-cert-body">
                    <h3>One-Year<br>Foundation Program</h3>
                    <p>Build a strong base in spatial planning, drafting, colour theory and interior materials.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>

            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/nif-img-07.jpg') }}" alt="Two-Years Advanced Program">
                </div>
                <div class="fd-cert-body">
                    <h3>Two-Years<br>Advanced Program</h3>
                    <p>Deepen your skills with AutoCAD, 3D rendering, lighting design and live studio projects.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>

            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/nif-img-08.jpg') }}" alt="3 Years Specialization Certificate">
                </div>
                <div class="fd-cert-body">
                    <h3>3 Years Specialization<br>Certificate</h3>
                    <p>Comprehensive residential and commercial design training with internships and client briefs.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>

            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/why-choose/designer-desk.jpg') }}" alt="Eight Semester 4 Years Super Specialization">
                </div>
                <div class="fd-cert-body">
                    <h3>Eight Semester<br>4 Years Super Specialization</h3>
                    <p>An industry-aligned program for in-depth architectural, technical and professional mastery.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>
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
                <summary>What software and technical skills are taught in Interior Design?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Students master architectural drafting, AutoCAD, 3ds Max, SketchUp, V-Ray rendering, lighting design, furniture detailing, and BOQ estimation alongside hands-on material workshops.</p>
            </details>
            <details class="wu-fq">
                <summary>Are your Interior Design courses government-recognised?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Yes. All our programmes are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra, alongside NIF Global and London School of Trends (LST) certifications.</p>
            </details>
            <details class="wu-fq">
                <summary>Do students get live site visits and practical exposure?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Yes. Regular site visits, vendor &amp; material market tours, and real client studio simulations are built into every semester.</p>
            </details>
            <details class="wu-fq">
                <summary>What support do students receive for job placements?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Our placement cell provides portfolio curation, resume-building, mock interviews, architecture firm internships, and direct recruiter connections.</p>
            </details>
            <details class="wu-fq">
                <summary>How convenient is the institute's location for daily commuting?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Located at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro Station for effortless daily commuting.</p>
            </details>
        </div>
    </div>
</section>
@endsection
