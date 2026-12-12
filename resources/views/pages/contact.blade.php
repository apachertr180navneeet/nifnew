@extends('layouts.app')

@section('title', $siteSettings['contact_meta_title'] ?? 'Contact Us – NIF Global Ghatkopar')
@section('meta_description', $siteSettings['contact_meta_description'] ?? 'Get in touch with NIF Global Ghatkopar, Mumbai for Fashion Design, Interior Design & Design Management admissions and campus visits.')
@if (!empty($siteSettings['contact_meta_keywords']))
    @section('meta_keywords', $siteSettings['contact_meta_keywords'])
@endif
@section('header_class', 'header-dark')

@section('content')
@php
    $contactAddress = $siteSettings['contact_address'] ?? "311, 311A, 312, Sanghvi Square,\n3rd floor, M.G. Road, Near Metro Railway Station, Above HDFC Bank, Ghatkopar West, Mumbai, Maharashtra 400086.";
    $phone1 = $siteSettings['contact_phone_1'] ?? '+91 8433-7777-88';
    $phone2 = $siteSettings['contact_phone_2'] ?? '+91 9326-5733-53';
    $contactEmail = $siteSettings['contact_email'] ?? 'nifghatkopar6@gmail.com';
    $contactHours = $siteSettings['contact_hours'] ?? 'Monday – Saturday, 9:00 AM – 6:00 PM';
    $contactMapUrl = $siteSettings['contact_map_url'] ?? 'https://maps.google.com/maps?q=NIF%20Global%20Ghatkopar%20Mumbai&z=15&output=embed';
@endphp
<section class="wu-hero ct-hero">
    <div class="wu-hero-inner">
        <div class="wu-hero-copy">
            <div class="eyebrow">{{ $siteSettings['contact_eyebrow'] ?? 'CONTACT US' }}</div>
            <h1>{!! $siteSettings['contact_title'] ?? '<em>Let’s Connect</em>' !!}</h1>
            <p>{{ $siteSettings['contact_subtitle'] ?? 'Have a question, need guidance, or want to know more about our programmes? We’re here to help.' }}</p>
        </div>
    </div>
    <div class="wu-hero-media">
        <img src="{{ asset('images/programmes/fashion-hero-flatlay.jpg') }}" alt="Fashion design sketches, burgundy velvet, thread spools and measuring tape">
    </div>
</section>

<section class="ct-main">
    <div class="wrap">
        <div class="ct-top-grid">
            <div class="ct-card" id="contactForm">
                <h2>Get in <em>Touch</em></h2>
                <p class="ct-sub">Fill in the details below and our team will get back to you soon.</p>
                @if (session('contact_success'))
                    <div style="margin-bottom:14px;padding:12px 14px;border-radius:10px;background:#ecfdf3;border:1px solid #86efac;color:#166534;font-size:.9rem;">
                        {{ session('contact_success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div style="margin-bottom:14px;padding:12px 14px;border-radius:10px;background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;font-size:.9rem;">
                        {{ $errors->first() }}
                    </div>
                @endif
                <form class="ct-form-grid" method="POST" action="{{ route('enquiries.store') }}">
                    @csrf
                    <input type="hidden" name="source" value="contact">
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Full Name *">
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email Address *">
                    <div class="ct-phone-field">
                        <span>
                            <svg viewBox="0 0 21 15" width="18" height="13" aria-hidden="true"><rect width="21" height="5" fill="#FF9933"/><rect y="5" width="21" height="5" fill="#fff"/><rect y="10" width="21" height="5" fill="#138808"/><circle cx="10.5" cy="7.5" r="1.7" fill="none" stroke="#000080" stroke-width=".7"/></svg>
                            +91
                        </span>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="Phone Number *">
                    </div>
                    <select name="course" required>
                        <option value="">Course of Interest *</option>
                        <option value="Fashion Design" @selected(old('course') === 'Fashion Design')>Fashion Design</option>
                        <option value="Interior Design" @selected(old('course') === 'Interior Design')>Interior Design</option>
                        <option value="Design & Retail Management" @selected(old('course') === 'Design & Retail Management')>Design &amp; Retail Management</option>
                    </select>
                    <textarea name="message" rows="4" placeholder="Your Message">{{ old('message') }}</textarea>
                    <button type="submit" class="ct-submit">Submit Inquiry →</button>
                </form>
            </div>

            <div class="ct-info-col">
                <h2>Contact <em>Information</em></h2>
                <div class="ct-info-list">
                    <div class="ct-info-item">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                        <div>
                            <b>Our Address</b>
                            <span>{!! nl2br(e($contactAddress)) !!}</span>
                        </div>
                    </div>
                    <div class="ct-info-item">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                        <div>
                            <b>Call Us</b>
                            <span>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone1) }}">{{ $phone1 }}</a>
                                @if (!empty($phone2))
                                    <br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone2) }}">{{ $phone2 }}</a>
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="ct-info-item">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <div>
                            <b>Email Us</b>
                            <span><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></span>
                        </div>
                    </div>
                    <div class="ct-info-item">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <div>
                            <b>Working Hours</b>
                            <span>{{ $contactHours }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ct-campus-grid">
            <div class="ct-campus-photo">
                <img src="{{ asset('images/contact-campus.jpg') }}" alt="NIF Global Ghatkopar Campus Reception">
            </div>
            <div class="ct-campus-map">
                <iframe title="NIF Global Ghatkopar Location Map" loading="lazy" src="{{ $contactMapUrl }}"></iframe>
            </div>
        </div>

        <div class="ct-visit-band">
            <h2>Visit Our<br><em>Ghatkopar Campus</em></h2>
            <p>Experience our creative spaces, interact with faculty, and get a feel for life at NIF Global.</p>
            <a class="ct-visit-btn" href="#contactForm">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                Schedule a Campus Visit →
            </a>
        </div>

        <div class="ct-ways">
            <div class="gl-head-row">
                <span></span>
                <h2>Other Ways to <em>Connect</em></h2>
                <span></span>
            </div>
            <div class="ct-ways-grid">
                <article class="ct-way-card">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    <h3>Course Enquiry</h3>
                    <p>Know more about our programmes</p>
                </article>
                <article class="ct-way-card">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.5-1.5 1.8-2 3-2s2.5.5 3 2M15 10h3M15 14h3"/></svg>
                    <h3>Admission Support</h3>
                    <p>Get guidance on the application process</p>
                </article>
                <article class="ct-way-card">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    <h3>Career Guidance</h3>
                    <p>Discuss career paths and industry opportunities</p>
                </article>
                <article class="ct-way-card">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                    <h3>General Queries</h3>
                    <p>For any other information or assistance</p>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
