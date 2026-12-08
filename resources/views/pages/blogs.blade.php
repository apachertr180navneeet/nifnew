@extends('layouts.app')

@section('title', 'Blogs & Insights – NIF Global Ghatkopar')
@section('meta_description', 'Read articles, career guides, and admission tips on Fashion Design, Interior Design, and Design Management in Mumbai.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Blogs',
    'heading' => 'Latest Articles &amp; <em>Insights</em>',
    'subtitle' => 'Explore design trends, career tips, course comparisons, and admission guides from NIF Global Ghatkopar.'
])

<section id="blog" class="inner-sec">
    <div class="wrap">
        <div class="eyebrow">Our Blogs</div>
        <h2>Featured Stories &amp; <em>Career Guides</em></h2>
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
                    <a href="{{ route('programmes') }}">Explore Fashion Programmes →</a>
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
                    <a href="{{ route('programmes') }}">Compare Interior Courses →</a>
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
                    <a href="{{ route('contact') }}">Talk to a Counsellor →</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="cta-strip">
            <div>
                <h2>Have Questions About Admissions 2027?</h2>
                <p>Get detailed brochure, fee structure, and eligibility guidance from our Ghatkopar admissions desk.</p>
            </div>
            <a class="btn" href="{{ route('contact') }}">Request Brochure ↗</a>
        </div>
    </div>
</section>
@endsection
