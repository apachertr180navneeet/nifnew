@extends('layouts.app')

@section('title', 'The Design Journal – Blogs | NIF Global Ghatkopar')
@section('meta_description', 'Insights, trends, tips and stories from the world of Fashion, Interior and Design at NIF Global Ghatkopar.')
@section('header_class', 'header-dark')

@section('content')
<section class="wu-hero ct-hero blp-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">BLOGS</div>
            <h1>The Design<br><em>Journal</em></h1>
            <p>Insights, trends, tips and stories from the world of Fashion, Interior and Design.</p>
        </div>
    </div>
    <div class="wu-hero-media">
        <img src="{{ asset('images/programmes/fashion-hero-flatlay.jpg') }}" alt="Fashion design journal sketches, burgundy velvet swatches and measuring tape">
    </div>
</section>

<section class="blp-main">
    <div class="wrap">
        <article class="blp-featured">
            <div class="blp-feat-img">
                <span class="blp-feat-badge">FEATURED</span>
                <img src="{{ asset('images/why-choose/wu-hero-studio.jpg') }}" alt="Top Fashion Design Colleges in Mumbai">
            </div>
            <div class="blp-feat-body">
                <span class="blp-cat">FASHION DESIGN</span>
                <h2>Top Fashion Design Colleges in Mumbai:<br><em>Courses, Fees &amp; Placements</em></h2>
                <p>Explore the best fashion design colleges in Mumbai, including course options, fee structure, admission process and placement opportunities to kickstart your creative career.</p>
                <a class="blp-feat-btn" href="{{ route('programmes.fashion') }}">Read Full Article →</a>
            </div>
        </article>

        <div class="gl-tabs blp-tabs" id="blpTabs" role="tablist" aria-label="Blog categories">
            <button type="button" class="on" data-f="all" role="tab" aria-selected="true">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                All Posts
            </button>
            <button type="button" data-f="fashion" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Z"/></svg>
                Fashion Design
            </button>
            <button type="button" data-f="interior" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 11V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/><path d="M2 12a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5H2z"/></svg>
                Interior Design
            </button>
            <button type="button" data-f="retail" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5"/></svg>
                Design &amp; Retail
            </button>
            <button type="button" data-f="career" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l2 2"/></svg>
                Career &amp; Industry
            </button>
            <button type="button" data-f="student" role="tab" aria-selected="false">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Student Life
            </button>
        </div>

        <div class="blp-grid" id="blpGrid">
            <article class="blp-card" data-cat="fashion">
                <div class="blp-card-img">
                    <img src="{{ asset('images/why-choose/designer-desk.jpg') }}" alt="How to Build a Fashion Design Portfolio That Stands Out">
                </div>
                <div class="blp-card-body">
                    <span class="blp-cat">FASHION DESIGN</span>
                    <h3>How to Build a Fashion Design Portfolio That Stands Out</h3>
                    <p>A step-by-step guide to creating a strong industry-ready fashion design portfolio.</p>
                    <div class="blp-card-foot">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            Jan 18, 2025
                        </span>
                        <a href="{{ route('programmes.fashion') }}">Read More →</a>
                    </div>
                </div>
            </article>

            <article class="blp-card" data-cat="interior">
                <div class="blp-card-img">
                    <img src="{{ asset('images/nif-img-07.jpg') }}" alt="Top Interior Design Trends for Modern Homes in 2025">
                </div>
                <div class="blp-card-body">
                    <span class="blp-cat">INTERIOR DESIGN</span>
                    <h3>Top Interior Design Trends for Modern Homes in 2025</h3>
                    <p>Discover the latest interior design trends, colour palettes and space ideas for 2025.</p>
                    <div class="blp-card-foot">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            Jan 10, 2025
                        </span>
                        <a href="{{ route('programmes.interior') }}">Read More →</a>
                    </div>
                </div>
            </article>

            <article class="blp-card" data-cat="career fashion">
                <div class="blp-card-img">
                    <img src="{{ asset('images/about-page/runway-hero.jpg') }}" alt="Exploring Career Opportunities in Fashion Design">
                </div>
                <div class="blp-card-body">
                    <span class="blp-cat">CAREER &amp; INDUSTRY</span>
                    <h3>Exploring Career Opportunities in Fashion Design</h3>
                    <p>From apparel and styling to merchandising and design management — discover diverse career paths in fashion.</p>
                    <div class="blp-card-foot">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            Jan 05, 2025
                        </span>
                        <a href="{{ route('programmes.fashion') }}">Read More →</a>
                    </div>
                </div>
            </article>

            <article class="blp-card" data-cat="retail">
                <div class="blp-card-img">
                    <img src="{{ asset('images/nif-img-08.jpg') }}" alt="The Growing Scope of Design & Retail Management">
                </div>
                <div class="blp-card-body">
                    <span class="blp-cat">DESIGN &amp; RETAIL</span>
                    <h3>The Growing Scope of Design &amp; Retail Management</h3>
                    <p>Learn how design and retail management bridges creativity and business in today’s fashion and lifestyle industry.</p>
                    <div class="blp-card-foot">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            Dec 28, 2024
                        </span>
                        <a href="{{ route('programmes') }}">Read More →</a>
                    </div>
                </div>
            </article>

            <article class="blp-card" data-cat="student">
                <div class="blp-card-img">
                    <img src="{{ asset('images/nif-img-22.jpg') }}" alt="A Day in the Life of a Design Student at NIF Global, Ghatkopar">
                </div>
                <div class="blp-card-body">
                    <span class="blp-cat">STUDENT LIFE</span>
                    <h3>A Day in the Life of a Design Student at NIF Global, Ghatkopar</h3>
                    <p>Get a glimpse of the learning, creativity and hands-on experiences at our Mumbai campus.</p>
                    <div class="blp-card-foot">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            Dec 20, 2024
                        </span>
                        <a href="{{ route('gallery') }}">Read More →</a>
                    </div>
                </div>
            </article>

            <article class="blp-card" data-cat="career student">
                <div class="blp-card-img">
                    <img src="{{ asset('images/programmes/interior-studio-drafting.jpg') }}" alt="How to Prepare for a Successful Design Career">
                </div>
                <div class="blp-card-body">
                    <span class="blp-cat">TIPS &amp; GUIDES</span>
                    <h3>How to Prepare for a Successful Design Career</h3>
                    <p>Essential skills, tools and mindset tips to help you build a rewarding career in design.</p>
                    <div class="blp-card-foot">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            Dec 12, 2024
                        </span>
                        <a href="{{ route('contact') }}">Read More →</a>
                    </div>
                </div>
            </article>
        </div>

        <nav class="blp-pages" aria-label="Blog pagination">
            <span class="blp-pg-arr" aria-hidden="true">‹</span>
            <span class="blp-pg on">1</span>
            <a class="blp-pg" href="#blpGrid">2</a>
            <a class="blp-pg" href="#blpGrid">3</a>
            <span class="blp-pg-dots">…</span>
            <a class="blp-pg" href="#blpGrid">5</a>
            <a class="blp-pg-arr" href="#blpGrid" aria-label="Next page">›</a>
        </nav>

        <div class="blp-news">
            <div class="blp-news-title">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <h2>Stay Updated</h2>
            </div>
            <p>Subscribe to our blog and get the latest updates on design trends, career tips and student stories.</p>
            <form class="blp-news-form" onsubmit="event.preventDefault();alert('Thank you for subscribing to The Design Journal!');this.reset()">
                <input type="email" required placeholder="Enter your email address">
                <button type="submit" aria-label="Subscribe">→</button>
            </form>
        </div>
    </div>
</section>
@endsection
