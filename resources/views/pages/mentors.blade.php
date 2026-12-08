@extends('layouts.app')

@section('title', 'Mentors – NIF Global Ghatkopar')
@section('meta_description', 'Meet the celebrity designers, interior architects, and industry mentors guiding students at NIF Global Ghatkopar.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Mentors',
    'heading' => 'Mentors At <em>NIF Global Ghatkopar</em>',
    'subtitle' => 'Learn directly from India’s most celebrated fashion designers, interior entrepreneurs, and creative directors.'
])

<section class="inner-sec">
    <div class="wrap">
        <div class="eyebrow">Industry Panel</div>
        <h2>Guided By Creative <em>Icons</em></h2>
        <div class="mentor-detail-grid">
            <article class="mentor-detail-card">
                <img src="{{ asset('images/nif-img-12.jpg') }}" alt="Ananya Panday">
                <div class="mentor-detail-body">
                    <h3>Ananya Panday</h3>
                    <div class="mentor-detail-role">Actor &amp; Style Influencer</div>
                    <p>Inspiring young designers on contemporary youth styling, red-carpet trends, and personal brand expression.</p>
                </div>
            </article>
            <article class="mentor-detail-card">
                <img src="{{ asset('images/nif-img-13.jpg') }}" alt="Gauri Khan">
                <div class="mentor-detail-body">
                    <h3>Gauri Khan</h3>
                    <div class="mentor-detail-role">Interior Designer &amp; Creative Entrepreneur</div>
                    <p>Guiding interior design students on luxury spatial storytelling, materiality, and bespoke residential design.</p>
                </div>
            </article>
            <article class="mentor-detail-card">
                <img src="{{ asset('images/nif-img-14.jpg') }}" alt="Manish Malhotra">
                <div class="mentor-detail-body">
                    <h3>Manish Malhotra</h3>
                    <div class="mentor-detail-role">Fashion Designer &amp; Couturier</div>
                    <p>Sharing decades of couture craftsmanship, bridal innovation, costume design, and global fashion house leadership.</p>
                </div>
            </article>
            <article class="mentor-detail-card">
                <img src="{{ asset('images/nif-img-15.jpg') }}" alt="Twinkle Khanna">
                <div class="mentor-detail-body">
                    <h3>Twinkle Khanna</h3>
                    <div class="mentor-detail-role">Author, Designer &amp; Creative Entrepreneur</div>
                    <p>Mentoring aspiring creatives on multidisciplinary design thinking, entrepreneurship, and aesthetic originality.</p>
                </div>
            </article>
            <article class="mentor-detail-card">
                <img src="{{ asset('images/nif-img-16.jpg') }}" alt="Ashley Rebello">
                <div class="mentor-detail-body">
                    <h3>Ashley Rebello</h3>
                    <div class="mentor-detail-role">Renowned Costume Designer</div>
                    <p>Bringing deep expertise in film styling, character costume development, and commercial fashion direction.</p>
                </div>
            </article>
            <article class="mentor-detail-card">
                <img src="{{ asset('images/nif-img-17.jpg') }}" alt="Bharat Dorris">
                <div class="mentor-detail-body">
                    <h3>Bharat &amp; Dorris</h3>
                    <div class="mentor-detail-role">Fashion Designer &amp; Creative Director</div>
                    <p>Training students in editorial beauty, runway presentation, and complete visual look creation.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="cta-strip">
            <div>
                <h2>Learn With Industry Leaders</h2>
                <p>Join the upcoming batch at NIF Global Ghatkopar and build your portfolio under expert mentorship.</p>
            </div>
            <a class="btn" href="{{ route('contact') }}">Apply Now ↗</a>
        </div>
    </div>
</section>
@endsection
