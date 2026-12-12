@extends('layouts.app')

@section('title', $siteSettings['home_meta_title'] ?? 'NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai')
@section('meta_description', $siteSettings['home_meta_description'] ?? 'NIF Global Ghatkopar – Premier Fashion Design, Interior Design, and Design & Retail Management Institute in Mumbai.')
@if(!empty($siteSettings['home_meta_keywords']))
    @section('meta_keywords', $siteSettings['home_meta_keywords'])
@endif

@section('content')
<section class="hero">
    <div class="wrap grid">
        <div>
            <p class="hk">{{ $hero?->eyebrow ?? 'Best Fashion & Interior Design Institute in Mumbai – NIF Global Ghatkopar' }}</p>
            <h1 class="hh">{{ $hero?->heading ?? 'Turn Your Creativity into a Powerful Career Path' }}</h1>
            <p>{{ $hero?->subtitle ?? 'Experience NIF Global Ghatkopar, where Interior & Fashion Design, Beauty, and Business Excellence meet.' }}</p>
            <div class="hero-cta">
                <a class="btn" href="{{ $hero?->primary_cta_url ?? '#contact' }}">{{ $hero?->primary_cta_text ?? 'Admission Open 2027 →' }}</a>
                <a class="btn ghost" href="{{ $hero?->secondary_cta_url ?? '#programmes' }}">{{ $hero?->secondary_cta_text ?? 'Explore Programs' }}</a>
            </div>
            <div class="hstats">
                <div>
                    <span class="hstats-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5M22 9v7"/></svg></span>
                    <b>{{ $siteSettings['stat1_value'] ?? '970+' }}</b><small>{{ $siteSettings['stat1_label'] ?? 'Students' }}</small>
                </div>
                <div>
                    <span class="hstats-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/></svg></span>
                    <b>{{ $siteSettings['stat2_value'] ?? '94%' }}</b><small>{{ $siteSettings['stat2_label'] ?? 'Placement' }}</small>
                </div>
                <div>
                    <span class="hstats-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span>
                    <b>{{ $siteSettings['stat3_value'] ?? '97%' }}</b><small>{{ $siteSettings['stat3_label'] ?? 'Satisfaction' }}</small>
                </div>
            </div>
        </div>
        <div class="slider">
            <div class="pyr" id="pyr" data-slides='@json($heroSlides ?? [])'></div>
            <div class="hdots" id="hDots"></div>
        </div>
    </div>
</section>

<section id="about" class="about-stage-sec">
    <div class="ab-wrap" id="abWrap">
        <div class="ab-stage" id="abStage">
            <div class="ab-frame ab-f-award"><div class="ab-pic" role="img" aria-label="Award ceremony at NIF" style="background-image: url('{{ asset($about?->home_award_image ?? 'images/about-award.jpg') }}')"></div></div>
            <div class="ab-frame ab-f-gov"><div class="ab-pic" role="img" aria-label="With the Governor of Maharashtra" style="background-image: url('{{ asset($about?->home_gov_image ?? 'images/about-governor.jpg') }}')"></div></div>
            <div class="ab-caption"><span>{{ $about?->home_caption ?? 'With Shri. Bhagat Singh Koshiyari (Governor of Maharashtra)' }}</span></div>

            <div class="ab-eyebrow">{{ $about?->home_eyebrow ?? 'ABOUT NIF GLOBAL, MUMBAI GHATKOPAR' }}</div>
            <h2 class="ab-title">{{ $about?->home_title ?? 'Best Fashion & Interior Design Institute in Mumbai' }}</h2>
            <p class="ab-lead">{{ $about?->home_lead ?? 'A premier design institute in Mumbai, Ghatkopar, empowering creative minds with industry-driven learning, expert mentorship and global exposure in Fashion and Interior Design.' }}</p>

            <div class="ab-items">
                <div class="ab-item ab-i1">
                    <div class="ab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5"/></svg></div>
                    <h3>{{ $about?->home_item1_title ?? 'Industry-Driven Curriculum' }}</h3>
                    <p>{{ $about?->home_item1_desc ?? 'Learn by doing with real-world projects' }}</p>
                </div>
                <div class="ab-item ab-i2">
                    <div class="ab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0111 0V20M1.5 18c0-2 1.5-3.5 3.5-3.5M22.5 18c0-2-1.5-3.5-3.5-3.5"/></svg></div>
                    <h3>{{ $about?->home_item2_title ?? 'Expert Mentorship' }}</h3>
                    <p>{{ $about?->home_item2_desc ?? 'Guidance from renowned industry leaders' }}</p>
                </div>
                <div class="ab-item ab-i3">
                    <div class="ab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18M5 7.5c4 2 10 2 14 0M5 16.5c4-2 10-2 14 0"/></svg></div>
                    <h3>{{ $about?->home_item3_title ?? 'Global Exposure' }}</h3>
                    <p>{{ $about?->home_item3_desc ?? 'Showcases, workshops & international platforms' }}</p>
                </div>
                <div class="ab-item ab-i4">
                    <div class="ab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21V9l5-3v15M8 21V8l6-3v16M14 21V11h6v10M2 21h20M10 11h2M10 14h2M10 17h2M16 14h2M16 17h2"/></svg></div>
                    <h3>{{ $about?->home_item4_title ?? 'Modern Design Infrastructure' }}</h3>
                    <p>{{ $about?->home_item4_desc ?? 'Well-equipped studios and creative spaces' }}</p>
                </div>
            </div>

            <a class="ab-cta" href="{{ route('about') }}">
                {{ $about?->home_cta_text ?? 'Know More About Us' }}
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18L18 6M8 6h10v10"/></svg>
            </a>
        </div>
    </div>
</section>

<section id="programmes" class="programmes-reference">
    <img class="programme-silk-left" src="{{ asset('images/nif-img-03.png') }}" alt="" aria-hidden="true">
    <img class="programme-silk-right" src="{{ asset('images/nif-img-04.png') }}" alt="" aria-hidden="true">
    <img class="programme-silk-bottom" src="{{ asset('images/nif-img-05.png') }}" alt="" aria-hidden="true">
    <div class="wrap">
        <div class="programme-top">
            <div class="programme-intro">
                <div class="eyebrow">Explore Our</div>
                <h2>Programmes</h2>
                <p>Industry-relevant programmes in Fashion, Interior Design and Design Management.</p>
                <a href="#programme-details" class="btn">Explore All Programmes</a>
            </div>
            <div class="programme-cards">
                <article class="programme-card">
                    <img class="programme-photo" src="{{ asset('images/nif-img-06.jpg') }}" alt="Fashion Design">
                    <div class="programme-card-copy">
                        <h3>
                            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg></span>
                            Fashion<br>Design
                        </h3>
                        <div class="programme-card-bottom">
                            <p>From concept to collection — learn fashion with a global perspective.</p>
                            <a href="#programme-details" class="programme-arrow" aria-label="Explore Fashion Design"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                        </div>
                    </div>
                </article>
                <article class="programme-card">
                    <img class="programme-photo" src="{{ asset('images/nif-img-07.jpg') }}" alt="Interior Design">
                    <div class="programme-card-copy">
                        <h3>
                            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12V7a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v5M5 11H3v8h18v-8h-2M5 15h14M6 19v3m12-3v3"/></svg></span>
                            Interior<br>Design
                        </h3>
                        <div class="programme-card-bottom">
                            <p>Design functional, aesthetic and modern spaces for real-world needs.</p>
                            <a href="#programme-details" class="programme-arrow" aria-label="Explore Interior Design"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                        </div>
                    </div>
                </article>
                <article class="programme-card">
                    <img class="programme-photo" src="{{ asset('images/nif-img-08.jpg') }}" alt="Design and Retail Management">
                    <div class="programme-card-copy">
                        <h3>
                            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 7 9-4 9 4-9 4-9-4Zm0 5 9 4 9-4M3 17l9 4 9-4"/></svg></span>
                            Design &amp; Retail<br>Management
                        </h3>
                        <div class="programme-card-bottom">
                            <p>Blend creativity with business and build a career in the design industry.</p>
                            <a href="#programme-details" class="programme-arrow" aria-label="Explore Design and Retail Management"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                        </div>
                    </div>
                </article>
                <article class="programme-card">
                    <img class="programme-photo" src="{{ asset('images/programmes/school-of-beauty.jpg') }}" alt="School of Beauty">
                    <div class="programme-card-copy">
                        <h3>
                            <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 4.2L18 9l-4.2 1.8L12 15l-1.8-4.2L6 9l4.2-1.8L12 3zM5 17l.9 2.1L8 20l-2.1.9L5 23l-.9-2.1L2 20l2.1-.9L5 17zm14-1l.9 2.1L22 19l-2.1.9L19 22l-.9-2.1L16 19l2.1-.9L19 16z"/></svg></span>
                            School of<br>Beauty
                        </h3>
                        <div class="programme-card-bottom">
                            <p>Master makeup artistry, hair design and beauty management with hands-on studio training.</p>
                            <a href="#programme-details" class="programme-arrow" aria-label="Explore School of Beauty"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div id="programme-details" class="programme-details">
            <aside class="programme-sidebar">
                <h3>Our <br>Programmes <br>In Detail</h3>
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
                            <tr class="programme-group-row">
                                <th colspan="2" class="programme-group-th">
                                    <span class="programme-group-title">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8.5" r="5.5"/><path d="M8.5 13.5 7 22l5-2.8L17 22l-1.5-8.5"/></svg>
                                        Certificate Programmes
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tbCert"></tbody>
                    </table>
                </div>
                <div class="programme-table-scroll programme-table-gap">
                    <table>
                        <thead>
                            <tr class="programme-group-row">
                                <th colspan="2" class="programme-group-th">
                                    <span class="programme-group-title">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5-10-5Z"/><path d="M6 11v5c3 2.2 9 2.2 12 0v-5"/><path d="M22 9v6"/></svg>
                                        Degree Programmes
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tbDeg"></tbody>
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

<section id="why-choose" class="why-choose-sec">
    <div class="wc-wrap" id="wcWrap">
        <div class="wc-stage" id="wcStage">
            <svg class="wc-panel" viewBox="0 0 1100 680" aria-hidden="true">
                <path d="M0 0H1045C920 0 850 115 850 320V530C850 598 825 650 810 680H0Z"/>
            </svg>

            <div class="wc-img wc-img-1" role="img" aria-label="Designer draping a red dress on a mannequin"></div>
            <div class="wc-img wc-img-2" role="img" aria-label="Gown sketch with paint palette"></div>
            <div class="wc-img wc-img-3" role="img" aria-label="Designer sketching at a desk"></div>

            <div class="wc-eyebrow">WHY CHOOSE</div>
            <h2 class="wc-title">Why Choose <br>NIF Global, <br><em>Ghatkopar?</em></h2>
            <p class="wc-lead">A premier design institute shaping the future of Fashion, Interior, and Beauty Design with industry exposure, expert mentorship and career-focused learning.</p>

            <div class="wc-cards">
                <article class="wc-card wc-c1">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5"/></svg>
                    <h3>Hands-on <br>Learning</h3>
                    <p>Real-world projects, live assignments and expert mentorship.</p>
                </article>
                <article class="wc-card wc-c2">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V8l5-3v16M9 21V10h8v11M3 21h18M12 13h2M12 16h2"/></svg>
                    <h3>State-of-the-Art <br>Infrastructure</h3>
                    <p>Modern design labs with latest tools and software for fashion, interior and beauty design.</p>
                </article>
                <article class="wc-card wc-c3">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 13h18"/></svg>
                    <h3>Career-Oriented <br>Focus</h3>
                    <p>Resume-building, placement support and guidance for a successful career.</p>
                </article>
                <article class="wc-card wc-c4">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
                    <h3>Global <br>Exposure</h3>
                    <p>International industry visits, internships and networking opportunities.</p>
                </article>
                <article class="wc-card wc-c5">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="9" cy="7" rx="6" ry="2.5"/><path d="M3 7v4c0 1.4 2.7 2.5 6 2.5s6-1.1 6-2.5V7M3 11v4c0 1.4 2.7 2.5 6 2.5M15 12c3 0 6 1 6 2.5v4c0 1.4-2.7 2.5-6 2.5s-6-1.1-6-2.5v-4"/></svg>
                    <h3>Flexible <br>Payment Options</h3>
                    <p>Easy EMI and 0% interest plans for hassle-free learning.</p>
                </article>
                <article class="wc-card wc-c6">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="6"/><path d="M8.5 14.5L7 22l5-3 5 3-1.5-7.5"/></svg>
                    <h3>Proven <br>Success Record</h3>
                    <p>Our alumni work with top design houses, leading architecture firms and renowned beauty brands.</p>
                </article>
            </div>

            <a class="wc-cta" href="{{ route('contact') }}">
                Explore More Reasons
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M8 7h9v9"/></svg>
            </a>
        </div>
    </div>
</section>

<div id="exposure" class="fwk">
    <div class="wrap">
        <div class="fbar">
            <p>Be a part of the world of<br>design, fashion &amp; creativity</p>
            <span>NEW YORK<br>FASHION<br>WEEK</span>
            <span>LONDON<br>FASHION<br>WEEK</span>
            <span>DUBAI<br>FASHION<br>WEEK</span>
            <span>LAKMÉ<br>FASHION<br>WEEK</span>
        </div>
    </div>
</div>

<section id="partners" class="partners-sec" aria-label="Our Partners">
    <div class="wrap">
        <div class="partners-head">
            <span></span>
            <h3>Our Partners &amp; Associations</h3>
            <span></span>
        </div>
        <div class="partners-grid">
            <div class="partner-pill"><b>NSDC &amp; Govt. of Maharashtra</b><small>Skill India Approved &amp; Affiliated</small></div>
            <div class="partner-pill"><b>LST</b><small>London School of Trends</small></div>
            <div class="partner-pill"><b>NYFW</b><small>Global Showcase</small></div>
            <div class="partner-pill"><b>LFW</b><small>London Fashion Week</small></div>
            <div class="partner-pill"><b>DFW</b><small>Dubai Fashion Week</small></div>
            <div class="partner-pill"><b>Lakmé</b><small>Fashion Week</small></div>
            <div class="partner-pill"><b>NIF Global</b><small>Academic Network</small></div>
        </div>
    </div>
</section>

<section id="mentors" class="mentors-reference">
    <img class="mentor-backdrop" src="{{ asset('images/nif-img-11.jpg') }}" alt="" aria-hidden="true">
    <div class="wrap mentor-layout">
        <div class="mentor-intro">
            <div class="eyebrow">Our Mentors</div>
            <h2>Mentors At <br>NIF Global <br><em>Ghatkopar</em></h2>
            <p>Learn from a distinguished panel of industry leaders, designers and creative experts who bring real-world insights, global exposure and hands-on guidance to your journey in Fashion and Interior Design.</p>
            <div class="mentor-highlights">
                <div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 8 10-5 10 5-10 5L2 8Zm5 3v7c3 2 7 2 10 0v-7M22 8v9"/></svg>
                    <span>Industry<br>Experts</span>
                </div>
                <div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="6" r="3"/><path d="M7 21v-6a5 5 0 0 1 10 0v6M4 7a3 3 0 0 0 0 6m16-6a3 3 0 0 1 0 6M2 21v-5m20 5v-5"/></svg>
                    <span>Creative<br>Leadership</span>
                </div>
                <div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18M5 6h14M5 18h14"/></svg>
                    <span>Global<br>Exposure</span>
                </div>
            </div>
            <a class="btn mentor-meet" href="#mentor-portraits">Meet Our Mentors</a>
        </div>
        <div class="mentor-portraits" id="mentor-portraits">
            <figure class="mentor-portrait">
                <img src="{{ asset('images/nif-img-12.jpg') }}" alt="Ananya Panday — Actor &amp; Style Influencer" loading="eager">
                <figcaption class="mentor-caption">Ananya Panday — Actor &amp; Style Influencer</figcaption>
            </figure>
            <figure class="mentor-portrait">
                <img src="{{ asset('images/nif-img-13.jpg') }}" alt="Gauri Khan — Interior Designer &amp; Creative Entrepreneur" loading="eager">
                <figcaption class="mentor-caption">Gauri Khan — Interior Designer &amp; Creative Entrepreneur</figcaption>
            </figure>
            <figure class="mentor-portrait">
                <img src="{{ asset('images/nif-img-14.jpg') }}" alt="Manish Malhotra — Fashion Designer &amp; Couturier" loading="eager">
                <figcaption class="mentor-caption">Manish Malhotra — Fashion Designer &amp; Couturier</figcaption>
            </figure>
            <figure class="mentor-portrait">
                <img src="{{ asset('images/nif-img-15.jpg') }}" alt="Twinkle Khanna — Author, Designer &amp; Creative Entrepreneur" loading="eager">
                <figcaption class="mentor-caption">Twinkle Khanna — Author, Designer &amp; Creative Entrepreneur</figcaption>
            </figure>
            <figure class="mentor-portrait">
                <img src="{{ asset('images/nif-img-16.jpg') }}" alt="Ashley Rebello — Renowned Costume Designer" loading="eager">
                <figcaption class="mentor-caption">Ashley Rebello — Renowned Costume Designer</figcaption>
            </figure>
            <figure class="mentor-portrait mentor-portrait--card">
                <div class="mentor-card-text">
                    <strong>BHARAT<br>DORRIS</strong>
                    <i></i>
                    <span>Celebrity Hair &amp; Makeup Artists</span>
                </div>
                <img src="{{ asset('images/mentors/bharat-dorris.jpg') }}" alt="Bharat Dorris — Celebrity Hair &amp; Makeup Artists" loading="eager">
            </figure>
        </div>
    </div>
</section>

<section id="gallery" class="gal-ref">
    <img class="gal-tr" src="{{ asset('images/nif-img-18.jpg') }}" alt="" aria-hidden="true">
    <img class="gal-bl" src="{{ asset('images/nif-img-19.jpg') }}" alt="" aria-hidden="true">
    <div class="wrap">
        <div class="gal-eyebrow"><span></span>GALLERY<span></span></div>
        <h2 class="gal-title">A Glimpse Into <em>Campus Life</em></h2>
        <p class="gal-sub">Experiential learning, creative exploration and vibrant student life—<br>see what makes NIF Global, Ghatkopar a hub for design talent.</p>
        <div class="gal-view">
            <button class="gal-arr l" aria-label="Previous">‹</button>
            <div class="gal-clip">
                <div class="gal-track">
                    <figure class="gal-item" data-cat="fashion events"><img src="{{ asset('images/gallery/gallery-01.jpg') }}" alt="NIF Global student design showcase"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/gallery-03.jpg') }}" alt="Traditional jewellery and saree styling showcase"></figure>
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/gallery/gallery-04.jpg') }}" alt="NIF Global student designers and models"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/gallery-05.jpg') }}" alt="Fashion design presentation at NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/gallery-06.jpg') }}" alt="Editorial styling shoot at NIF Global"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/gallery-07.jpg') }}" alt="Couture gown display at NIF Global"></figure>
                    <figure class="gal-item" data-cat="campus"><img src="{{ asset('images/gallery/gallery-08.jpg') }}" alt="NIF Global fashion students group portrait"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/gallery-09.jpg') }}" alt="Handcrafted pearl and kundan bangle design"></figure>
                </div>
                <p class="gal-empty">Photos coming soon.</p>
            </div>
            <button class="gal-arr r" aria-label="Next">›</button>
        </div>
        <div class="gal-dots"></div>
        <a href="{{ route('gallery') }}" class="gal-btn">View Full Gallery</a>
    </div>
</section>

<section id="blog" class="bl-ref">
    <div class="bl-in">
        <div class="bl-head">
            <div>
                <div class="bl-eb">OUR BLOGS<span></span></div>
                <h2>Latest Articles &amp; <em>Insights</em></h2>
                <p>Explore design trends, career tips, admission guides and more from the world of Fashion, Interior and Design Management.</p>
            </div>
            <a class="bl-all" href="{{ route('blogs') }}">View All Blogs</a>
        </div>
        <div class="bl-grid">
            <article class="bl-card">
                <div class="bl-ph">
                    <img src="{{ asset('images/nif-img-26.jpg') }}" alt="Fashion Design">
                    <span class="bl-tag">FASHION DESIGN</span>
                </div>
                <div class="bl-body">
                    <h3>Top Fashion Design Colleges in Mumbai: Courses, Fees &amp; Admissions</h3>
                    <i></i>
                    <p>A complete guide to the top fashion design colleges in Mumbai, including NIF Global, courses offered, fees, placements and more.</p>
                    <a href="#blog">Read More →</a>
                </div>
            </article>
            <article class="bl-card">
                <div class="bl-ph">
                    <img src="{{ asset('images/nif-img-27.jpg') }}" alt="Interior Design">
                    <span class="bl-tag">INTERIOR DESIGN</span>
                </div>
                <div class="bl-body">
                    <h3>Best Interior Design Course in Ghatkopar: Diploma vs Degree</h3>
                    <i></i>
                    <p>Diploma or degree — which interior design course is right for you? Compare, explore and pick the best path for your career goals.</p>
                    <a href="#blog">Read More →</a>
                </div>
            </article>
            <article class="bl-card">
                <div class="bl-ph">
                    <img src="{{ asset('images/nif-img-28.jpg') }}" alt="Design Management">
                    <span class="bl-tag">DESIGN MANAGEMENT</span>
                </div>
                <div class="bl-body">
                    <h3>What is Design Management? Career Scope, Courses and Opportunities</h3>
                    <i></i>
                    <p>Discover how design management blends creativity with business, and explore the career opportunities it opens up in today’s design industry.</p>
                    <a href="#blog">Read More →</a>
                </div>
            </article>
        </div>
        <div class="bl-dots"><b class="on"></b><b></b><b></b></div>
    </div>
    <img class="bl-silk" src="{{ asset('images/nif-img-29.jpg') }}" alt="" aria-hidden="true">
</section>

<section id="faqs" class="faq-ref">
    <img class="faq-tr" src="{{ asset('images/nif-img-30.jpg') }}" alt="" aria-hidden="true">
    <div class="faq-in">
        <div class="faq-left">
            <div class="faq-eb">FAQS<span></span></div>
            <h2>Frequently<br><em>Asked Questions</em></h2>
            <p>Find quick answers to the most common questions about NIF Global, Ghatkopar.</p>
            <img class="faq-art" src="{{ asset('images/nif-img-31.jpg') }}" alt="NIF Global students at work">
        </div>
        <div class="faq-list">
            <details class="fq" open>
                <summary><span class="fq-ic"></span>Is NIF Global Ghatkopar a recognised design institute in Mumbai?</summary>
                <p>Yes. NIF Global Ghatkopar is part of the NIF Global network, approved by NSDC / Skill India and affiliated with Govt. of Maharashtra. The institute offers structured design education in Fashion and Interior Design. Our courses are designed to match industry requirements and prepare students for real-world careers.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>What design courses are offered at NIF Global, Ghatkopar?</summary>
                <p>We offer Fashion Design, Interior Design and Design &amp; Retail Management programmes — from 1-year foundation and diploma courses to B.Des, B.Voc and M.Voc degrees.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Is NIF Global among the top design colleges in Mumbai?</summary>
                <p>NIF Global is known for industry-focused learning, celebrity mentors, fashion week exposure and strong placement support, making it a preferred choice for design students in Mumbai.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Where is NIF Global, Ghatkopar located?</summary>
                <p>We are at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro and local train station.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Who can apply for design courses in Mumbai at NIF Global?</summary>
                <p>Students who have completed 10th or 12th (depending on the programme), graduates and working professionals with a passion for design can apply.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Why choose NIF Global for design education in Mumbai?</summary>
                <p>Hands-on learning, modern studios, industry mentors, fashion week exposure, flexible payment options and placement assistance.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Is this the official website of NIF Global, Ghatkopar?</summary>
                <p>Yes, this is the official website of NIF Global, Ghatkopar centre.</p>
            </details>
        </div>
    </div>
</section>

<section id="contact" class="contact-ref">
    <div class="cr-wrap">
        <div class="cr-copy">
            <div class="cr-eye">GET IN TOUCH <span></span></div>
            <h2>Start Your<br><em>Design Journey</em><br>With Us</h2>
            <p>Have a question about our programmes, admissions or campus? Fill in the form and our team will get back to you shortly.</p>
            <ul>
                <li><i><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg></i>Course Guidance</li>
                <li><i><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></i>Admission Support</li>
                <li><i><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3" y="14" width="4" height="6" rx="1"/><rect x="17" y="14" width="4" height="6" rx="1"/></svg></i>Personalised Counselling</li>
            </ul>
        </div>
        <img class="cr-mannequin" src="{{ asset('images/contact-mannequin.png') }}" alt="" aria-hidden="true">
        <form class="cr-form" onsubmit="event.preventDefault();alert('Thank you! We will contact you shortly.');this.reset()">
            @csrf
            <label>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>
                <input name="name" required placeholder="Name *">
            </label>
            <label>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <input name="email" required type="email" placeholder="Email *">
            </label>
            <label>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                <input name="phone" required type="tel" placeholder="Phone *">
            </label>
            <label>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l4-1 11-11-3-3L5 16z"/></svg>
                <input name="subject" placeholder="Subject">
            </label>
            <label class="full">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/></svg>
                <select name="course" required>
                    <option value="">Course Interested In *</option>
                    <option value="Fashion Design">Fashion Design</option>
                    <option value="Interior Design">Interior Design</option>
                    <option value="Design & Retail Management">Design &amp; Retail Management</option>
                </select>
            </label>
            <label class="full ta">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#9e1b32" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg>
                <textarea name="message" rows="5" placeholder="Message"></textarea>
            </label>
            <button type="submit" class="full">SUBMIT ENQUIRY</button>
        </form>
    </div>
    <svg class="cr-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="crSilkMain" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#6e0a20"/>
                <stop offset="28%" stop-color="#9e1230"/>
                <stop offset="55%" stop-color="#4e0718"/>
                <stop offset="80%" stop-color="#a3122f"/>
                <stop offset="100%" stop-color="#3a0615"/>
            </linearGradient>
            <linearGradient id="crSilkSheen" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#d4a86a" stop-opacity=".45"/>
                <stop offset="45%" stop-color="#e0485e" stop-opacity=".35"/>
                <stop offset="100%" stop-color="#d4a86a" stop-opacity=".2"/>
            </linearGradient>
        </defs>
        <path d="M0,18 C220,55 420,96 680,76 C920,58 1060,24 1440,120 L0,120 Z" fill="url(#crSilkMain)"/>
        <path d="M0,18 C220,55 420,96 680,76 C920,58 1060,24 1440,120" fill="none" stroke="url(#crSilkSheen)" stroke-width="2.5"/>
    </svg>
</section>
@endsection
