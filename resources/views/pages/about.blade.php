@extends('layouts.app')

@section('title', 'About Us – NIF Global Ghatkopar')
@section('meta_description', 'Learn about NIF Global Ghatkopar, a premier Fashion & Interior Design institute in Mumbai offering industry-driven curriculum, expert mentorship, and global exposure.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'About Us',
    'heading' => 'About NIF Global, <em>Mumbai Ghatkopar</em>',
    'subtitle' => 'Empowering creative minds with industry-driven learning, celebrity mentorship, and global design exposure in the heart of Mumbai.'
])

<section class="inner-sec">
    <div class="wrap inner-grid">
        <div class="inner-copy">
            <div class="eyebrow">Our Legacy &amp; Vision</div>
            <h2>Best Fashion &amp; Interior Design Institute <em>in Mumbai</em></h2>
            <p>NIF Global, Ghatkopar is a premier centre for Fashion Design, Interior Design, Beauty, and Design &amp; Retail Management. Located at Sanghvi Square in Ghatkopar West, our campus is built to nurture creative talent into confident industry professionals.</p>
            <p>From hands-on studio projects and pattern-making labs to CAD studios and live industry briefs, students gain practical mastery alongside recognised certifications.</p>
            <ul class="inner-points">
                <li><div><b>Industry-Driven Curriculum</b><span>Learn by doing with real-world design projects, studio workshops, and portfolio building.</span></div></li>
                <li><div><b>NSDC / Skill India Approved</b><span>Structured certification alongside NIF Global &amp; LST credentials.</span></div></li>
                <li><div><b>94% Placement Support</b><span>Dedicated career guidance, resume building, and connections with top design houses.</span></div></li>
            </ul>
            <a class="btn" href="{{ route('programmes') }}">Explore Our Programmes ↗</a>
        </div>
        <div class="inner-media">
            <img src="{{ asset('images/nif-img-02.jpg') }}" alt="NIF Global Ghatkopar award ceremony and studio">
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="eyebrow">Why NIF Global Ghatkopar</div>
        <h2>What Sets Our Campus <em>Apart</em></h2>
        <div class="inner-cards-3">
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-06.jpg') }}" alt="Fashion Design Studio">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Infrastructure</span>
                    <h3>Modern Design Studios</h3>
                    <p>Well-equipped garment construction, draping, interior drafting, and digital CAD labs built for hands-on creativity.</p>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-14.jpg') }}" alt="Celebrity Mentorship">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Mentorship</span>
                    <h3>Learn From Icons</h3>
                    <p>Guidance and masterclasses from celebrated designers and industry leaders including Manish Malhotra, Gauri Khan, and Twinkle Khanna.</p>
                </div>
            </article>
            <article class="inner-card">
                <img src="{{ asset('images/nif-img-21.jpg') }}" alt="Global Runways">
                <div class="inner-card-body">
                    <span class="inner-card-tag">Global Stage</span>
                    <h3>International Exposure</h3>
                    <p>Opportunities to showcase talent at New York, London, Dubai, and Lakmé Fashion Weeks.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="inner-sec">
    <div class="wrap">
        <div class="cta-strip">
            <div>
                <h2>Ready to Begin Your Design Career?</h2>
                <p>Book a free counselling session with our admissions team at Ghatkopar West, Mumbai.</p>
            </div>
            <a class="btn" href="{{ route('contact') }}">Apply Now ↗</a>
        </div>
    </div>
</section>
@endsection
