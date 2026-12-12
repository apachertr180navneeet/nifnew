@extends('layouts.app')

@section('title', 'About Us – NIF Global Ghatkopar')
@section('meta_description', 'About NIF Global Ghatkopar – Premier Institute for Fashion & Interior Design in Mumbai. Explore our journey, directors message, mission, vision, and industry collaborations.')
@section('header_class', 'header-dark')

@section('content')
<section class="abp-hero">
    <div class="abp-hero-inner">
        <div class="abp-hero-copy">
            <div class="eyebrow">ABOUT US</div>
            <h1>About <br>NIF Global <br><em>Ghatkopar</em></h1>
            <p class="abp-hero-sub">Premier Institute for Fashion &amp;<br>Interior Design in Mumbai</p>
            <p class="abp-hero-desc">At NIF Global Ghatkopar, we believe in shaping creative talent for the ever-evolving world of design. We offer industry-relevant education in Fashion Design, Interior Design and Design Management, combining creativity, practical learning and global exposure to build successful careers.</p>
            <a class="abp-btn" href="{{ route('programmes') }}">
                Our Programmes
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
        <div class="abp-hero-media">
            <img src="{{ asset('images/about-page/about-group.jpg') }}" alt="NIF Global Ghatkopar students and faculty at Lakme Fashion Week">
        </div>
    </div>
</section>

<section class="abp-journey-sec">
    <div class="wrap abp-journey-grid">
        <div class="abp-journey-col">
            <div class="abp-journey-head">
                <h2>Our<br><em>Journey</em></h2>
                <p>A legacy of design education, growing with the industry.</p>
            </div>
            <ol class="abp-timeline">
                <li>
                    <span class="abp-year">2003</span>
                    <span class="abp-text">Foundation of NIF Global Ghatkopar</span>
                </li>
                <li>
                    <span class="abp-year">2010</span>
                    <span class="abp-text">Expansion of design programmes in Fashion &amp; Interior Design</span>
                </li>
                <li>
                    <span class="abp-year">2016</span>
                    <span class="abp-text">Industry collaborations and global exposure initiatives</span>
                </li>
                <li>
                    <span class="abp-year">2020</span>
                    <span class="abp-text">Strengthened placements and student success stories</span>
                </li>
                <li>
                    <span class="abp-year">Today</span>
                    <span class="abp-text">Continuing to empower future design leaders</span>
                </li>
            </ol>
        </div>

        <div class="abp-directors-col">
            <h2>Director’s <em>Message</em></h2>
            <div class="abp-directors-grid">
                <article class="abp-director-card">
                    <img src="{{ asset('images/about-page/director-1.webp') }}" alt="Ashok Daryani — Director">
                    <h3>Ashok Daryani</h3>
                    <span class="abp-role">Director</span>
                    <p>We are one of the few fashion &amp; interior design institutes in India to have been organised, with a global outlook.</p>
                </article>
                <article class="abp-director-card">
                    <img src="{{ asset('images/about-page/director-2.webp') }}" alt="Rittika Singh — Director">
                    <h3>Rittika Singh</h3>
                    <span class="abp-role">Director</span>
                    <p>NIF Ghatkopar is not only a leading academic institution for fashion and interior design but also an incubator of new ideas, creative thinking and entrepreneurial talent.</p>
                </article>
                <article class="abp-director-card">
                    <img src="{{ asset('images/about-page/director-3.webp') }}" alt="Raghvendra Singh — Director">
                    <h3>Raghvendra Singh</h3>
                    <span class="abp-role">Director</span>
                    <p>NIF Ghatkopar has a proven academic track record of shaping skilled professionals, many of whom have made a mark in leading fashion &amp; interior organisations.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="abp-mv-sec">
    <div class="wrap abp-mv-grid">
        <div class="abp-mv-photo">
            <img src="{{ asset('images/about-page/mission-vision-session.jpg') }}" alt="NIF Global Ghatkopar design session">
        </div>
        <div class="abp-mv-title">
            <h2>Our <br>Mission &amp; <br><em>Vision</em></h2>
        </div>
        <div class="abp-mv-items">
            <div class="abp-mv-item">
                <span class="abp-mv-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/><path d="M16 8l4-4"/></svg>
                </span>
                <h3>Mission</h3>
                <p>To nurture well-trained and industry-conscious talent and present a highly skilled professional resource to meet the industry’s need in fashion, interior design and design management.</p>
            </div>
            <div class="abp-mv-item">
                <span class="abp-mv-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
                <h3>Vision</h3>
                <p>To emerge as a top institute in the area of professional education in fashion, interior design and design management through industry exposure and creative learning.</p>
            </div>
        </div>
    </div>
</section>

<section class="abp-div-band">
    <div class="wrap abp-div-grid">
        <h2>Diversity of<br><em>Programmes</em></h2>
        <p>We offer a diverse range of design programmes tailored to meet industry demands, from foundational to advanced levels, in Fashion Design, Interior Design and Design Management.</p>
        <div class="abp-div-media">
            <img src="{{ asset('images/why-choose/sketch-gown.jpg') }}" alt="Fashion design fabric swatches and sketches">
        </div>
    </div>
</section>

<section id="testimonials" class="abp-collab-sec">
    <div class="wrap abp-collab-grid">
        <div class="abp-collab-copy">
            <h2>Our Mission, Vision &amp;<br><em>Industry Collaborations</em></h2>
            <ul class="abp-checks">
                <li>
                    <span class="abp-chk" aria-hidden="true">✓</span>
                    <span>Collaborations and exposure to leading national and international design platforms.</span>
                </li>
                <li>
                    <span class="abp-chk" aria-hidden="true">✓</span>
                    <span>Opportunities for students to participate in fashion events, design shows and industry projects.</span>
                </li>
                <li>
                    <span class="abp-chk" aria-hidden="true">✓</span>
                    <span>Regular workshops, masterclasses and guest sessions by industry experts.</span>
                </li>
                <li>
                    <span class="abp-chk" aria-hidden="true">✓</span>
                    <span>A strong network that connects learning with real-world industry experiences.</span>
                </li>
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
