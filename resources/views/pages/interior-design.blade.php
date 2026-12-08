@extends('layouts.app')

@section('title', 'Interior Design Institute in Mumbai – NIF Global Ghatkopar')
@section('meta_description', 'Interior Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Interior Design courses with practical studio training.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Interior Design',
    'heading' => 'Interior Design Institute <em>in Mumbai</em>',
    'subtitle' => 'Design functional, aesthetic, and sustainable residential & commercial spaces with hands-on CAD, 3D visualization, and site training.'
])

<section class="inner-sec">
    <div class="wrap inner-grid">
        <div class="inner-copy">
            <div class="eyebrow">Interior Design Programme</div>
            <h2>Transform Spaces Into <em>Timeless Experiences</em></h2>
            <p>Our Interior Design programme equips students with architectural drafting, AutoCAD, 3D rendering, lighting design, material sourcing, and real-world project execution skills.</p>
            <ul class="inner-points">
                <li><div><b>Certificate, Diploma, B.Des, B.Voc &amp; M.Voc</b><span>Structured programmes for 10th, 12th, and Graduate students approved by NSDC / Skill India.</span></div></li>
                <li><div><b>Guidance From Industry Leaders</b><span>Learn spatial storytelling and luxury interiors inspired by mentors like Gauri Khan and Twinkle Khanna.</span></div></li>
                <li><div><b>Live Site Visits &amp; Studio Labs</b><span>Hands-on material workshops, client brief simulations, and architecture firm internships.</span></div></li>
            </ul>
            <a class="btn" href="{{ route('contact') }}">Apply for Interior Design ↗</a>
        </div>
        <div class="inner-media">
            <img src="{{ asset('images/nif-img-07.jpg') }}" alt="Interior Design at NIF Global Ghatkopar">
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="cta-strip">
            <div>
                <h2>Compare Interior Design Courses</h2>
                <p>Check full eligibility criteria and speak with our Ghatkopar admissions desk for 2027 batches.</p>
            </div>
            <a class="btn" href="{{ route('programmes') }}#programme-details">View Eligibility Table ↗</a>
        </div>
    </div>
</section>
@endsection
