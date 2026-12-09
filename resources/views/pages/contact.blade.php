@extends('layouts.app')

@section('title', 'Contact & Admissions – NIF Global Ghatkopar')
@section('meta_description', 'Get in touch with NIF Global Ghatkopar, Mumbai for Fashion Design, Interior Design & Design Management admissions and campus visits.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Contact',
    'heading' => 'Start Your <em>Design Journey</em>',
    'subtitle' => 'Have a question about our programmes, 2027 admissions, or campus tours? Reach out to our Ghatkopar West counselling team.'
])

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
            <button type="submit" class="full">SUBMIT ENQUIRY <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></button>
        </form>
    </div>
    <svg class="cr-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="crSilkMainPage" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#6e0a20"/>
                <stop offset="28%" stop-color="#9e1230"/>
                <stop offset="55%" stop-color="#4e0718"/>
                <stop offset="80%" stop-color="#a3122f"/>
                <stop offset="100%" stop-color="#3a0615"/>
            </linearGradient>
            <linearGradient id="crSilkSheenPage" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#d4a86a" stop-opacity=".45"/>
                <stop offset="45%" stop-color="#e0485e" stop-opacity=".35"/>
                <stop offset="100%" stop-color="#d4a86a" stop-opacity=".2"/>
            </linearGradient>
        </defs>
        <path d="M0,18 C220,55 420,96 680,76 C920,58 1060,24 1440,120 L0,120 Z" fill="url(#crSilkMainPage)"/>
        <path d="M0,18 C220,55 420,96 680,76 C920,58 1060,24 1440,120" fill="none" stroke="url(#crSilkSheenPage)" stroke-width="2.5"/>
    </svg>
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
                <p>Yes. NIF Global Ghatkopar is part of the NIF Global network. The institute offers structured design education in Fashion and Interior Design. Our courses are designed to match industry requirements and prepare students for real-world careers.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>What design courses are offered at NIF Global, Ghatkopar?</summary>
                <p>We offer Fashion Design, Interior Design and Design &amp; Retail Management programmes — from 1-year foundation and diploma courses to B.Des, B.Voc and M.Voc degrees.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Where is NIF Global, Ghatkopar located?</summary>
                <p>We are at Sanghvi Square, Ghatkopar West, Mumbai — easily reachable by train and metro.</p>
            </details>
            <details class="fq">
                <summary><span class="fq-ic"></span>Who can apply for design courses in Mumbai at NIF Global?</summary>
                <p>Students who have completed 10th or 12th (depending on the programme), graduates and working professionals with a passion for design can apply.</p>
            </details>
        </div>
    </div>
</section>
@endsection
