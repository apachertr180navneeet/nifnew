@extends('layouts.app')

@section('html_lang', 'en-IN')
@section('title', $spec?->meta_title ?: 'Interior Design Institute in Mumbai | Courses in Ghatkopar')
@section('meta_description', $spec?->meta_description ?: 'Interior design courses in Ghatkopar: certificate, diploma, B.Voc and B.Des at NIF Global. AutoCAD, 3D rendering, studio and site work. Enquire today.')
@section('meta_robots', 'index, follow')
@section('og_image', asset($spec?->banner_image ?: 'images/programmes/interior-studio-drafting.jpg'))
@if(!empty($spec?->meta_keywords))
    @section('meta_keywords', $spec->meta_keywords)
@endif
@section('header_class', 'header-dark')

@push('styles')
<style>
.id-hero {
    background: linear-gradient(135deg, #2b0510 0%, #52091d 55%, #340613 100%);
    color: #fff;
    padding: clamp(112px, 12vw, 152px) 0 clamp(44px, 6vw, 72px);
}
.id-hero-grid {
    display: grid;
    grid-template-columns: 1.15fr .95fr;
    gap: clamp(24px, 4vw, 48px);
    align-items: center;
}
.id-eyebrow {
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #f3c4b8;
    margin-bottom: 10px;
}
.id-hero h1 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(2rem, 3.8vw, 3.1rem);
    line-height: 1.15;
    margin: 0 0 14px;
    color: #fff;
}
.id-hero-line {
    font-size: clamp(1rem, 1.5vw, 1.16rem);
    color: rgba(255, 240, 236, .92);
    margin: 0 0 14px;
}
.id-intro {
    font-size: .98rem;
    line-height: 1.7;
    color: rgba(255, 240, 236, .86);
    margin: 0 0 22px;
}
.id-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 26px;
    border-radius: 999px;
    background: #fff;
    color: #5b0920;
    font-weight: 700;
    text-decoration: none;
    font-size: .95rem;
}
.id-hero-btn:hover {
    background: #fcebe7;
}
.id-hero-media img {
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, .18);
    display: block;
}
.id-sec {
    padding: clamp(34px, 5vw, 56px) 0;
    background: #fcf6f4;
}
.id-sec-alt {
    background: #fff;
}
.id-sec h2 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(1.55rem, 2.7vw, 2.2rem);
    color: #2e0914;
    margin: 0 0 10px;
    line-height: 1.22;
}
.id-sec h3 {
    font-family: 'DM Serif Display', serif;
    font-size: clamp(1.18rem, 1.8vw, 1.4rem);
    color: #4f0a1d;
    margin: 22px 0 8px;
}
.id-short {
    background: #fff;
    border-left: 4px solid #8b0d29;
    padding: 12px 16px;
    border-radius: 0 10px 10px 0;
    color: #361b23;
    font-size: .98rem;
    line-height: 1.65;
    margin: 0 0 18px;
}
.id-sec-alt .id-short {
    background: #fcf6f4;
}
.id-table-wrap {
    width: 100%;
    overflow-x: auto;
    background: #fff;
    border: 1px solid #eadcd8;
    border-radius: 14px;
    margin-top: 14px;
}
.id-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 480px;
    text-align: left;
    font-size: .95rem;
}
.id-table caption {
    padding: 14px 16px 8px;
    text-align: left;
    font-weight: 700;
    color: #2e0914;
    font-size: .95rem;
}
.id-table th,
.id-table td {
    padding: 12px 16px;
    border-top: 1px solid #f0e3df;
    color: #361b23;
}
.id-table thead th {
    background: #3a0615;
    color: #fff;
    font-weight: 600;
    border-top: none;
}
.id-list {
    margin: 12px 0 16px;
    padding-left: 20px;
    color: #361b23;
    line-height: 1.75;
}
.id-list li {
    margin-bottom: 8px;
}
.id-list a,
.id-link {
    color: #8b0d29;
    font-weight: 600;
    text-decoration: underline;
}
.id-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
    margin-top: 18px;
}
.id-fig {
    margin: 0;
    background: #fff;
    border: 1px solid #eadcd8;
    border-radius: 14px;
    overflow: hidden;
}
.id-fig img {
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    display: block;
}
.id-fig figcaption {
    padding: 12px 14px;
    font-size: .88rem;
    color: #4b2630;
}
.id-loc-grid {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    gap: 24px;
    align-items: start;
    margin-top: 16px;
}
.id-address {
    font-style: normal;
    background: #fcf6f4;
    border: 1px solid #eadcd8;
    border-radius: 14px;
    padding: 18px;
    line-height: 1.75;
    color: #361b23;
}
.id-map iframe {
    width: 100%;
    height: 280px;
    border: 1px solid #eadcd8;
    border-radius: 14px;
    display: block;
}
.id-faq-item {
    background: #fff;
    border: 1px solid #eadcd8;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 14px;
}
.id-faq-item h3 {
    margin: 0 0 8px;
}
.id-faq-item p {
    margin: 0 0 8px;
    color: #361b23;
    line-height: 1.7;
}
.id-faq-item p:last-child {
    margin-bottom: 0;
}
.id-updated {
    font-size: .86rem;
    color: #6b4952;
    margin: 0 0 8px;
}
@media (max-width: 860px) {
    .id-hero-grid,
    .id-grid-2,
    .id-loc-grid {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 480px) {
    .id-hero-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@section('content')
@php
    $heroImage = $spec?->banner_image ?: 'images/programmes/interior-studio-drafting.jpg';
    $lastUpdatedIso = '2026-12-21';
    $lastUpdatedLabel = 'December 21, 2026';
    $pageUrl = $seoPageRule?->canonical_url ?: url('/interior-design-institute-in-mumbai');
    $faqItems = [
        [
            'q' => 'Which interior designing course is best after 12th?',
            'short' => 'It depends on whether you want a degree or a shorter practical certificate. Compare the programme table in Section 3.',
            'a' => 'It depends on whether you want a degree or a shorter practical certificate. Compare the programme table above.',
        ],
        [
            'q' => 'How long is the interior design course in Ghatkopar?',
            'short' => 'From one year (Foundation Certificate) to four years (B.Des and Super Specialisation).',
            'a' => 'From one year (Foundation Certificate) to four years (B.Des and Super Specialisation).',
        ],
        [
            'q' => 'Are there site visits and live projects?',
            'short' => 'Yes. Site visits, material market tours and client studio simulations are part of the semesters.',
            'a' => 'Yes. Site visits, material market tours and client studio simulations are part of the semesters.',
        ],
    ];
@endphp

<section class="id-hero">
    <div class="wrap id-hero-grid">
        <div>
            <div class="id-eyebrow">INTERIOR DESIGN • GHATKOPAR WEST, MUMBAI</div>
            <h1>{{ $spec?->main_heading ?: 'Interior Design Institute in Mumbai: Courses in Ghatkopar' }}</h1>
            <p class="id-hero-line">Practical interior design training at Sanghvi Square, Ghatkopar West.</p>
            <p class="id-intro">
                NIF Global Ghatkopar is an interior design institute in Mumbai, located at Sanghvi Square, Ghatkopar West.
                We offer interior designing courses from one-year certificates to four-year B.Des degrees.
                Each programme covers drafting, AutoCAD, 3D rendering and material study, with studio work and site visits.
            </p>
            <a class="id-hero-btn" href="{{ route('contact') }}">Apply now &rarr;</a>
        </div>
        <div class="id-hero-media">
            <img src="{{ asset($heroImage) }}"
                 width="1200"
                 height="750"
                 alt="Interior design students drafting in AutoCAD at NIF Global Ghatkopar studio">
        </div>
    </div>
</section>

<section class="id-sec id-sec-alt" aria-labelledby="courses-offered">
    <div class="wrap">
        <h2 id="courses-offered">Interior design courses in Mumbai and Ghatkopar</h2>
        <p class="id-short"><strong>Short answer:</strong> NIF Global Ghatkopar offers six interior design programmes, from a one-year Foundation Certificate to a four-year B.Des or Super Specialisation.</p>

        <div class="id-table-wrap">
            <table class="id-table">
                <caption>Interior design courses at NIF Global Ghatkopar</caption>
                <thead>
                    <tr>
                        <th scope="col">Programme</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Award</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Foundation Certificate in Interior Design</td>
                        <td>1 year</td>
                        <td>Certificate</td>
                    </tr>
                    <tr>
                        <td>Advanced Certificate in Interior Design</td>
                        <td>2 years</td>
                        <td>Advanced Certificate</td>
                    </tr>
                    <tr>
                        <td>Specialisation Certificate in Interior Design</td>
                        <td>3 years</td>
                        <td>Specialisation Certificate</td>
                    </tr>
                    <tr>
                        <td>B.Voc in Interior Design</td>
                        <td>3 years</td>
                        <td>B.Voc</td>
                    </tr>
                    <tr>
                        <td>B.Des in Interior Design</td>
                        <td>4 years</td>
                        <td>B.Des</td>
                    </tr>
                    <tr>
                        <td>Super Specialisation in Interior Design</td>
                        <td>4 years (8 semesters)</td>
                        <td>Super Specialisation</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="id-sec" aria-labelledby="right-course">
    <div class="wrap">
        <h2 id="right-course">Which interior design course in Ghatkopar is right for you?</h2>
        <p class="id-short"><strong>Short answer:</strong> Choose a B.Des or B.Voc degree for a longer academic route, or a certificate for a shorter, practical start.</p>

        <h3>After 12th: which interior design course should I pick?</h3>
        <p>A Foundation Certificate or a B.Des or B.Voc degree are the main starting points. Choose a degree for a longer academic route, or a certificate for a shorter, practical start.</p>

        <h3>After graduation: how can I upskill in interior design?</h3>
        <p>An Advanced or Specialisation Certificate adds focused interior design skills without repeating a full degree.</p>

        <h3>Working professionals: can I explore flexible study options?</h3>
        <p>Speak with our admissions team at <a class="id-link" href="{{ route('contact') }}">the campus contact page</a> to review available batch timings and schedules.</p>
    </div>
</section>

<section class="id-sec id-sec-alt" aria-labelledby="compare-colleges">
    <div class="wrap">
        <h2 id="compare-colleges">What should I compare when choosing interior design colleges in Mumbai?</h2>
        <p class="id-short"><strong>Short answer:</strong> Compare curriculum, studio hours, site exposure, faculty, recognition, location and transparency of fees and intake dates.</p>
        <p>When comparing interior design colleges in Mumbai, check these points:</p>
        <ul class="id-list">
            <li><strong>Curriculum:</strong> Current software (AutoCAD, 3ds Max, SketchUp, V-Ray) and material knowledge</li>
            <li><strong>Studio hours:</strong> How much time is spent on live projects</li>
            <li><strong>Site exposure:</strong> Regular site visits and material market tours</li>
            <li><strong>Faculty:</strong> Teachers with industry experience</li>
            <li><strong>Recognition:</strong> Documents for approvals and affiliations</li>
            <li><strong>Location:</strong> Commute from your home</li>
            <li><strong>Transparency:</strong> Published fees, eligibility and intake dates</li>
        </ul>
    </div>
</section>

<section class="id-sec" aria-labelledby="what-you-learn">
    <div class="wrap">
        <h2 id="what-you-learn">What you will learn</h2>
        <ul class="id-list">
            <li><strong>Drafting and CAD:</strong> Floor plans, elevations and working drawings in AutoCAD</li>
            <li><strong>3D visualisation and rendering:</strong> Realistic interiors in 3ds Max, SketchUp and V-Ray</li>
            <li><strong>Materials, colour and lighting:</strong> Material samples, colour theory and lighting design</li>
        </ul>
        <p>
            See the full <a class="id-link" href="{{ route('programmes') }}">design and retail programmes</a> list,
            or read <a class="id-link" href="{{ route('why-us') }}">why students choose NIF Global</a>.
        </p>
    </div>
</section>

<section class="id-sec id-sec-alt" aria-labelledby="studio-practice">
    <div class="wrap">
        <h2 id="studio-practice">Studio and site practice</h2>
        <ul class="id-list">
            <li><strong>Site visits:</strong> Guided architectural and interior site visits across Mumbai</li>
            <li><strong>Material market tours:</strong> Vendor and market visits to see materials in use</li>
            <li><strong>Client studio simulations:</strong> Projects based on client-style briefs</li>
        </ul>
        <p>See studio work and projects in the <a class="id-link" href="{{ route('gallery') }}">gallery</a>.</p>

        <div class="id-grid-2">
            <figure class="id-fig">
                <img src="{{ asset('images/gallery/workshop-04.jpg') }}"
                     width="800"
                     height="500"
                     loading="lazy"
                     alt="Interior design students reviewing floor plans and material samples in workshop">
                <figcaption>Interior design studio workshop and material study at NIF Global Ghatkopar</figcaption>
            </figure>
            <figure class="id-fig">
                <img src="{{ asset('images/gallery/workshop-02.jpg') }}"
                     width="800"
                     height="500"
                     loading="lazy"
                     alt="Site visit and practical project presentation by NIF Global students">
                <figcaption>Client studio simulation and practical project presentation, Mumbai</figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="id-sec" aria-labelledby="campus-location">
    <div class="wrap">
        <h2 id="campus-location">Campus and location</h2>
        <p>
            Our campus is at Sanghvi Square, Ghatkopar West, Mumbai, about two minutes’ walk from Ghatkopar West Metro and the local train station.
            For more on studying here, read our <a class="id-link" href="{{ url('/blogs/interior-design-course-in-ghatkopar') }}">guide to interior design courses in Ghatkopar</a>.
        </p>
        <div class="id-loc-grid">
            <address class="id-address">
                <strong>NIF Global, Ghatkopar</strong><br>
                {{ $siteSettings['contact_address'] ?? '311, 311A, 312, Sanghvi Square, 3rd floor, M.G. Road, Near Metro Railway Station, Above HDFC Bank, Ghatkopar West, Mumbai, Maharashtra 400086.' }}<br>
                Phone: <a class="id-link" href="tel:+918433777788">{{ $siteSettings['contact_phone_1'] ?? '+91 8433-7777-88' }}</a><br>
                Email: <a class="id-link" href="mailto:{{ $siteSettings['contact_email'] ?? 'nifghatkopar6@gmail.com' }}">{{ $siteSettings['contact_email'] ?? 'nifghatkopar6@gmail.com' }}</a>
            </address>
            <div class="id-map">
                <iframe title="NIF Global Ghatkopar Campus Location Map"
                        loading="lazy"
                        src="{{ $siteSettings['contact_map_url'] ?? 'https://maps.google.com/maps?q=NIF%20Global%20Ghatkopar%20Mumbai&z=15&output=embed' }}"></iframe>
            </div>
        </div>
    </div>
</section>

<section class="id-sec id-sec-alt" aria-labelledby="placement-recognition">
    <div class="wrap id-grid-2" style="margin-top:0;">
        <div>
            <h2 id="placement-recognition">Placement support</h2>
            <ul class="id-list">
                <li>Portfolio curation</li>
                <li>Résumé building</li>
                <li>Mock interviews</li>
                <li>Internships at architecture firms</li>
                <li>Connections with recruiters</li>
            </ul>
        </div>
        <div>
            <h2>Recognition and certifications</h2>
            <ul class="id-list">
                <li><strong>NSDC / Skill India approval:</strong> Skill-focused design training aligned with industry standards</li>
                <li><strong>Government of Maharashtra affiliation:</strong> Recognised academic pathway</li>
                <li><strong>NIF Global and London School of Trends certifications:</strong> Dual industry certification across programmes</li>
            </ul>
        </div>
    </div>
</section>

<section class="id-sec" aria-labelledby="eligibility-admission">
    <div class="wrap">
        <h2 id="eligibility-admission">Eligibility, intake and admission</h2>
        <p class="id-updated">Last updated: <time datetime="{{ $lastUpdatedIso }}">{{ $lastUpdatedLabel }}</time></p>
        <div class="id-table-wrap">
            <table class="id-table">
                <caption>Eligibility and admission overview at NIF Global Ghatkopar</caption>
                <thead>
                    <tr>
                        <th scope="col">Item</th>
                        <th scope="col">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Eligibility</th>
                        <td>Class 10th or 12th equivalent (programme-dependent; graduates welcome for Advanced / Specialisation certificates)</td>
                    </tr>
                    <tr>
                        <th scope="row">Next intake</th>
                        <td>2027 admissions open — contact the Ghatkopar campus for batch start dates</td>
                    </tr>
                    <tr>
                        <th scope="row">Application</th>
                        <td>Apply through our <a class="id-link" href="{{ route('admission-2027') }}">2027 admissions page</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="id-sec id-sec-alt" aria-labelledby="interior-faqs">
    <div class="wrap">
        <h2 id="interior-faqs">Frequently asked questions</h2>

        @foreach($faqItems as $idx => $faq)
            <article class="id-faq-item">
                <h3>{{ $faq['q'] }}</h3>
                <p><strong>Short answer:</strong> {{ $faq['short'] }}</p>
                <p>
                    {{ $faq['a'] }}
                    @if($idx === 0)
                        For a deeper comparison, read <a class="id-link" href="{{ url('/blogs/best-interior-design-course-ghatkopar-diploma-vs-degree') }}">diploma vs degree in interior design</a>.
                    @endif
                </p>
            </article>
        @endforeach

        <p class="id-updated" style="margin-top:18px;">Page last modified: <time datetime="{{ $lastUpdatedIso }}">{{ $lastUpdatedLabel }}</time></p>
    </div>
</section>

@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'EducationalOrganization',
                'name' => 'NIF Global Ghatkopar',
                'url' => url('/'),
                'telephone' => $siteSettings['contact_phone_1'] ?? '+91 8433-7777-88',
                'email' => $siteSettings['contact_email'] ?? 'nifghatkopar6@gmail.com',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '311, 311A, 312, Sanghvi Square, 3rd floor, M.G. Road, Ghatkopar West',
                    'addressLocality' => 'Mumbai',
                    'addressRegion' => 'Maharashtra',
                    'postalCode' => '400086',
                    'addressCountry' => 'IN',
                ],
            ],
            [
                '@type' => 'WebPage',
                'name' => 'Interior Design Institute in Mumbai | Courses in Ghatkopar',
                'url' => $pageUrl,
                'inLanguage' => 'en-IN',
                'dateModified' => $lastUpdatedIso,
            ],
            [
                '@type' => 'Course',
                'name' => 'Interior Design Courses at NIF Global Ghatkopar',
                'description' => 'Certificate, Diploma, B.Voc and B.Des interior design programmes covering AutoCAD, 3D rendering, studio work and site visits.',
                'provider' => [
                    '@type' => 'EducationalOrganization',
                    'name' => 'NIF Global Ghatkopar',
                    'url' => url('/'),
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['a'],
                    ],
                ], $faqItems),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endsection
