@extends('layouts.app')

@section('title', 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar')
@section('meta_description', 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Fashion Design courses with celebrity mentorship.')
@section('header_class', 'header-dark')

@section('content')
<section class="fd-hero-strip" aria-label="Fashion Design Studio">
    <img src="{{ asset('images/programmes/fashion-hero-flatlay.jpg') }}" alt="Fashion design sketches, burgundy fabric swatches, measuring tape and scissors">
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
            <h1>Best Fashion Design Institute in<br><em>Mumbai</em></h1>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-banner">
            <div class="fd-banner-copy">
                <h2>Fashion Design Courses Tailored for Creativity &amp; Industry Needs</h2>
                <p>At NIF Global Ghatkopar, we offer industry-relevant Fashion Design programmes that blend creative exploration with practical learning. Our curriculum is designed to nurture original thinking, build technical expertise and prepare students for diverse career opportunities in the fashion industry.</p>
            </div>
            <div class="fd-banner-media">
                <img src="{{ asset('images/why-choose/designer-desk.jpg') }}" alt="Fashion designer sketching garment illustration at studio desk">
            </div>
        </div>

        <div class="fd-head fd-head-sub">
            <h2>Our Curriculum | Practical Learning |<br><em>Real-World Projects</em></h2>
            <div class="fd-div"><span></span><i></i><span></span></div>
        </div>

        <div class="fd-pathways">
            <div class="fd-path-item">
                <span>4 Years B.Des</span>
                <b>in Fashion Design</b>
            </div>
            <div class="fd-path-item">
                <span>3 Years BVoc</span>
                <b>in Fashion Design</b>
            </div>
            <div class="fd-path-item">
                <span>4 Years Super Specialization</span>
                <b>in Fashion Design</b>
            </div>
            <div class="fd-path-item">
                <span>3 Years Specialization Certificate</span>
                <b>in Fashion Design</b>
            </div>
            <div class="fd-path-item">
                <span>2 Years Advanced Certificate</span>
                <b>in Fashion Design</b>
            </div>
            <div class="fd-path-item">
                <span>1 Year Foundation Certificate</span>
                <b>in Fashion Design</b>
            </div>
        </div>

        <div class="fd-pillars">
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>
                <span>Industry<br>Exposure</span>
            </div>
            <div class="fd-pillar">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                <span>Hands-on<br>Training</span>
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
                    <img src="{{ asset('images/programmes/cert-1yr-embroidery.jpg') }}" alt="One-Year Foundation Program">
                </div>
                <div class="fd-cert-body">
                    <h3>One-Year<br>Foundation Program</h3>
                    <p>Build a strong base in fashion design, textiles and garment construction.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>

            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/why-choose/sketch-gown.jpg') }}" alt="Two-Years Advanced Program">
                </div>
                <div class="fd-cert-body">
                    <h3>Two-Years<br>Advanced Program</h3>
                    <p>Deepen your design skills with specialized learning and industry projects.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>

            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/programmes/cert-3yr-sewing.jpg') }}" alt="3 Years Specialization Certificate">
                </div>
                <div class="fd-cert-body">
                    <h3>3 Years Specialization<br>Certificate</h3>
                    <p>A comprehensive program with advanced training, internships and a final collection.</p>
                    <a class="fd-know-btn" href="{{ route('programmes') }}#programme-details">Know More →</a>
                </div>
            </article>

            <article class="fd-cert-card">
                <div class="fd-cert-img">
                    <img src="{{ asset('images/why-choose/designer-mannequin.jpg') }}" alt="Eight Semester 4 Years Super Specialization">
                </div>
                <div class="fd-cert-body">
                    <h3>Eight Semester<br>4 Years Super Specialization</h3>
                    <p>An industry-aligned program for in-depth creative, technical and professional development.</p>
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
                <summary>What kind of fashion events can students participate in?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Our students get exclusive opportunities to participate in prestigious events such as Lakmé Fashion Week, London Fashion Week, New York Fashion Week and Dubai Fashion Week. These platforms allow students to present their designs, network with professionals, and gain real-world industry exposure.</p>
            </details>
            <details class="wu-fq">
                <summary>Are your courses government-recognised?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Yes. All our programmes are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra, alongside NIF Global and London School of Trends (LST) certifications.</p>
            </details>
            <details class="wu-fq">
                <summary>Do you offer flexible learning options?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Yes, we offer 1-year certificate, 3-year B.Voc, 4-year B.Des, and 2-year M.Voc pathways with easy EMI and 0% interest fee plans.</p>
            </details>
            <details class="wu-fq">
                <summary>What support do students receive for job placements?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Our placement cell provides portfolio curation, resume-building, mock interviews, live internships, and direct recruiter connections.</p>
            </details>
            <details class="wu-fq">
                <summary>How convenient is the institute's location for daily commuting?<span class="wu-fq-ic" aria-hidden="true"></span></summary>
                <p>Located at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro Station for effortless daily commuting.</p>
            </details>
        </div>
    </div>
</section>
@endsection
