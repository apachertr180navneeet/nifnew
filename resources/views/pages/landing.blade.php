<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $landing?->meta_title ?? 'Admissions Open | NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai' }}</title>
    <meta name="description" content="{{ $landing?->meta_description ?? 'Build a creative career in Fashion Design, Interior Design, Beauty & Design Management at NIF Global Ghatkopar, Mumbai. Enquire now for 2027 admissions.' }}">
    @if(!empty($landing?->meta_keywords))
        <meta name="keywords" content="{{ $landing->meta_keywords }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    @php
        $siteFavicon = $siteSettings['site_favicon'] ?? 'images/favicon.png';
        $siteFaviconFull = public_path($siteFavicon);
        $siteFaviconVer = file_exists($siteFaviconFull) ? '?v=' . filemtime($siteFaviconFull) : '';
        $callNumber = $landing?->call_number ?? '+91 8433777788';
        $callHref = 'tel:' . preg_replace('/[^0-9+]/', '', $callNumber);
        $exposureItems = $landing?->exposure_items ?? ['NEW YORK FASHION WEEK', 'LONDON FASHION WEEK', 'DUBAI FASHION WEEK', 'LAKMÉ FASHION WEEK'];
        $partnerItems = $landing?->partners_items ?? [
            ['title' => 'NSDC & Govt. of Maharashtra', 'subtitle' => 'Skill India Approved & Affiliated'],
            ['title' => 'LST', 'subtitle' => 'London School of Trends'],
            ['title' => 'NYFW', 'subtitle' => 'Global Showcase'],
            ['title' => 'LFW', 'subtitle' => 'London Fashion Week'],
            ['title' => 'DFW', 'subtitle' => 'Dubai Fashion Week'],
            ['title' => 'Lakmé', 'subtitle' => 'Fashion Week'],
            ['title' => 'NIF Global', 'subtitle' => 'Academic Network'],
        ];
        $highlightItems = $landing?->highlights_items ?? [
            'Govt.-Recognised Programs',
            '100% Placement Assistance',
            'Mentorship from Industry Experts & Celebrities',
            'Hands-on Studio Practice & Live Projects',
            'Easy EMI Options with 0% Interest',
            '2 Min Walk from Ghatkopar West Metro & Local Train Station',
            'Participation in Global Design Events',
            'Courses for Beginners & Advanced Learners',
        ];
        $programmeItems = $landing?->programmes_items ?? [
            ['title' => 'Design Programme', 'duration' => 'Duration: 1 Year | 2 Years | 3 Years | 4 Years', 'url' => '/best-fashion-design-institute-in-mumbai'],
            ['title' => 'B.Des Programme', 'duration' => 'Duration: 4 Years | Undergraduate', 'url' => '/best-fashion-design-institute-in-mumbai'],
            ['title' => 'M.Voc Programme', 'duration' => 'Duration: 2 Years | Postgraduate', 'url' => '/interior-design-institute-in-mumbai'],
            ['title' => 'B.Voc Programme', 'duration' => 'Duration: 3 Years | Undergraduate', 'url' => '/interior-design-institute-in-mumbai'],
            ['title' => 'BBA Programme (Design Management)', 'duration' => 'Duration: 3 Years | Undergraduate', 'url' => '/programmes'],
            ['title' => 'BBA Programme (Retail Management)', 'duration' => 'Duration: 3 Years | Undergraduate', 'url' => '/programmes'],
        ];
        $mentorItems = $landing?->mentors_items ?? [
            ['name' => 'Ananya Panday', 'role' => '(Style Icon)', 'image' => 'images/mentors/ananya-panday.jpg'],
            ['name' => 'Manish Malhotra', 'role' => '(Fashion Designer)', 'image' => 'images/mentors/manish-malhotra.jpg'],
            ['name' => 'Gauri Khan', 'role' => '(Interior Designer)', 'image' => 'images/mentors/gauri-khan.jpg'],
            ['name' => 'Twinkle Khanna', 'role' => '(Interior Designer)', 'image' => 'images/mentors/twinkle-khanna.jpg'],
            ['name' => 'Ashley Rebello', 'role' => '(Fashion Designer)', 'image' => 'images/mentors/ashley-rebello.jpg'],
            ['name' => 'Bharat Dorris', 'role' => '(Celebrity Makeup & Hair)', 'image' => 'images/mentors/bharat-dorris.jpg'],
        ];
    @endphp
    <link rel="icon" type="image/png" href="{{ asset($siteFavicon) }}{{ $siteFaviconVer }}">
    <link rel="apple-touch-icon" href="{{ asset($siteFavicon) }}{{ $siteFaviconVer }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>
<header class="lp-header">
    <div class="wrap lp-header-inner">
        <a class="lp-logo" href="{{ route('home') }}" aria-label="NIF Global Ghatkopar">
            <img src="{{ asset($siteSettings['site_logo'] ?? 'images/nif-logo.jpg') }}" alt="NIF Global Mumbai Ghatkopar">
        </a>
        <a class="lp-call" href="{{ $callHref }}">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/></svg>
            <span>{{ $callNumber }}</span>
        </a>
    </div>
</header>
<main>
<section class="lp-hero">
    <img class="lp-hero-bg" src="{{ asset($landing?->hero_image ?? 'images/why-choose/wu-hero-studio.jpg') }}" alt="Fashion design student sketching at NIF Global Ghatkopar studio">
    <div class="lp-hero-overlay"></div>
    <div class="wrap lp-hero-grid">
        <div class="lp-hero-copy">
            <span class="lp-eyebrow">{{ $landing?->hero_eyebrow ?? 'FASHION DESIGN  |  INTERIOR DESIGN' }}</span>
            <h1>{!! $landing?->hero_title ?? 'Build a<br>Creative Career<br>in Design' !!}</h1>
            <p>{{ $landing?->hero_subtitle ?? 'Industry-relevant programs, expert mentoring and a vibrant campus at NIF Global, Ghatkopar.' }}</p>
            <a class="btn lp-hero-btn" href="{{ $landing?->hero_btn_url ?? '#lp-programmes' }}">{{ $landing?->hero_btn_text ?? 'Explore Programmes →' }}</a>
        </div>

        <div class="lp-enquire-card">
            <h2>{{ $landing?->form_title ?? 'Enquire Now' }}</h2>
            <form class="lp-enquire-form" id="lpEnquireForm">
                <div class="lp-field">
                    <input type="text" name="name" placeholder="Name" aria-label="Name" required>
                </div>
                <div class="lp-field">
                    <input type="email" name="email" placeholder="Email" aria-label="Email" required>
                </div>
                <div class="lp-field lp-phone-field">
                    <span class="lp-phone-prefix" aria-hidden="true">🇮🇳 ▾</span>
                    <input type="tel" name="phone" placeholder="Phone" aria-label="Phone" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <div class="lp-field">
                    <select name="course" aria-label="Select Course" required>
                        <option value="" selected disabled>Select Course</option>
                        <option value="Fashion Design">Fashion Design</option>
                        <option value="Interior Design">Interior Design</option>
                        <option value="School of Beauty">School of Beauty</option>
                        <option value="Design & Retail Management">Design &amp; Retail Management</option>
                        <option value="B.Des / B.Voc / M.Voc / BBA">B.Des / B.Voc / M.Voc / BBA</option>
                    </select>
                </div>
                <button type="submit" class="btn lp-submit-btn">Submit</button>
                <p class="lp-form-msg" id="lpFormMsg" hidden></p>
            </form>
        </div>
    </div>
</section>

<div id="exposure" class="fwk">
    <div class="wrap">
        <div class="fbar">
            <p>{!! nl2br(e($landing?->exposure_tagline ?? "Be a part of the world of\ndesign, fashion & creativity")) !!}</p>
            @foreach($exposureItems as $expItem)
                <span>{!! str_replace(' ', '<br>', e($expItem)) !!}</span>
            @endforeach
        </div>
    </div>
</div>

<section id="partners" class="partners-sec" aria-label="Our Partners">
    <div class="wrap">
        <div class="partners-head">
            <span></span>
            <h3>{{ $landing?->partners_heading ?? 'Our Partners & Associations' }}</h3>
            <span></span>
        </div>
        <div class="partners-grid">
            @foreach($partnerItems as $partner)
                <div class="partner-pill">
                    <b>{{ $partner['title'] ?? '' }}</b>
                    @if(!empty($partner['subtitle']))
                        <small>{{ $partner['subtitle'] }}</small>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="lp-highlights">
    <div class="wrap lp-hl-grid">
        @php
            $hlIcons = [
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 12c2.5 0 4.5-2 4.5-4.5S14.5 3 12 3 7.5 5 7.5 7.5 9.5 12 12 12Z"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5.5" cy="10" r="2"/><circle cx="18.5" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>',
            ];
        @endphp
        @foreach($highlightItems as $idx => $hlText)
            <div class="lp-hl-item">
                {!! $hlIcons[$idx % count($hlIcons)] !!}
                <span>{{ $hlText }}</span>
            </div>
        @endforeach
    </div>
</section>

<section id="lp-programmes" class="lp-programmes">
    <div class="wrap">
        <div class="lp-prog-head">
            <h2>{!! $landing?->programmes_heading ?? 'Programmes <em>at NIF</em>' !!}</h2>
            <p>{{ $landing?->programmes_subtitle ?? 'Choose from a range of industry-focused programmes in Fashion, Interior Design & Beauty.' }}</p>
        </div>

        @php
            $progIcons = [
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Z"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
                '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>',
            ];
        @endphp
        <div class="lp-prog-grid">
            @foreach($programmeItems as $pIdx => $prog)
                <a class="lp-prog-card" href="{{ url($prog['url'] ?? '/programmes') }}">
                    <span class="lp-prog-ico" aria-hidden="true">
                        {!! $progIcons[$pIdx % count($progIcons)] !!}
                    </span>
                    <div>
                        <h3>{{ $prog['title'] ?? '' }}</h3>
                        <p>{{ $prog['duration'] ?? '' }}</p>
                    </div>
                    <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="lp-mentors">
    <div class="wrap lp-mentors-grid">
        <div class="lp-mentors-copy">
            <span class="lp-sec-tag">{{ $landing?->mentors_eyebrow ?? 'OUR CELEBRITY MENTORS' }}</span>
            <h2>{!! $landing?->mentors_heading ?? 'Learn from<br><em>Industry Experts</em>' !!}</h2>
            <p>{{ $landing?->mentors_subtitle ?? 'Gain real-world insights from leading professionals in Fashion, Interior Design, Management, Beauty, Make-up and Hairstyling.' }}</p>
        </div>

        <div class="lp-mentor-cards">
            @foreach($mentorItems as $mentor)
                <article class="lp-mentor-card">
                    <img src="{{ asset($mentor['image']) }}" alt="{{ $mentor['name'] }}">
                    <div class="lp-mentor-cap">
                        <strong>{{ $mentor['name'] }}</strong>
                        <span>{{ $mentor['role'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="gallery" class="gal-ref">
    <img class="gal-tr" src="{{ asset('images/nif-img-18.jpg') }}" alt="" aria-hidden="true">
    <img class="gal-bl" src="{{ asset('images/nif-img-19.jpg') }}" alt="" aria-hidden="true">
    <div class="wrap">
        <div class="gal-eyebrow"><span></span>{{ $gallerySetting?->home_eyebrow ?? 'GALLERY' }}<span></span></div>
        <h2 class="gal-title">{!! $gallerySetting?->home_title ?? 'A Glimpse Into <em>Campus Life</em>' !!}</h2>
        <p class="gal-sub">{!! nl2br(e($gallerySetting?->home_subtitle ?? "Experiential learning, creative exploration and vibrant student life—\nsee what makes NIF Global, Ghatkopar a hub for design talent.")) !!}</p>
        <div class="gal-view">
            <button class="gal-arr l" aria-label="Previous">‹</button>
            <div class="gal-clip">
                <div class="gal-track">
                    @forelse(($galleryItems ?? collect()) as $gItem)
                        <figure class="gal-item" data-cat="{{ $gItem->category }}"><img src="{{ asset($gItem->image_path) }}" alt="{{ $gItem->alt_text ?: $gItem->title }}"></figure>
                    @empty
                        <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/gallery/gallery-04.jpg') }}" alt="NIF Global student designers and models"></figure>
                        <figure class="gal-item" data-cat="campus"><img src="{{ asset('images/gallery/gallery-08.jpg') }}" alt="NIF Global fashion students group portrait"></figure>
                        <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/gallery/fashion-12.jpg') }}" alt="Student Editorial Group Shoot – NIF Global"></figure>
                        <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/fashion-01.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar"></figure>
                    @endforelse
                </div>
                <p class="gal-empty">Photos coming soon.</p>
            </div>
            <button class="gal-arr r" aria-label="Next">›</button>
        </div>
        <div class="gal-dots"></div>
    </div>
</section>
</main>

<footer class="lp-footer">
    <div class="wrap lp-footer-inner">
        <a class="lp-footer-logo" href="{{ route('home') }}" aria-label="NIF Global Ghatkopar">
            <img src="{{ asset($siteSettings['site_logo'] ?? 'images/nif-logo.jpg') }}" alt="NIF Global Mumbai Ghatkopar">
        </a>
        <nav class="lp-footer-links" aria-label="Legal">
            <a href="{{ route('contact') }}">Privacy Policy</a>
            <span aria-hidden="true">|</span>
            <a href="{{ route('contact') }}">Disclaimer</a>
            <span aria-hidden="true">|</span>
            <a href="{{ route('contact') }}">Term of Use</a>
        </nav>
    </div>
</footer>

@include('partials.sticky-cta')

<div class="admission-popup lp-enquire-popup" id="lpEnquirePopup" role="dialog" aria-modal="true" aria-label="{{ $landing?->form_title ?? 'Enquire Now' }}" aria-hidden="true">
    <div class="admission-popup-backdrop" data-lp-popup-close></div>
    <div class="lp-enquire-card lp-enquire-popup-card">
        <button type="button" class="admission-popup-close" data-lp-popup-close aria-label="Close enquire popup">&times;</button>
        <h2>{{ $landing?->form_title ?? 'Enquire Now' }}</h2>
        <form class="lp-enquire-form" id="lpPopupEnquireForm">
            <div class="lp-field">
                <input type="text" name="name" placeholder="Name" aria-label="Name" required>
            </div>
            <div class="lp-field">
                <input type="email" name="email" placeholder="Email" aria-label="Email" required>
            </div>
            <div class="lp-field lp-phone-field">
                <span class="lp-phone-prefix" aria-hidden="true">🇮🇳 ▾</span>
                <input type="tel" name="phone" placeholder="Phone" aria-label="Phone" pattern="[0-9]{10}" maxlength="10" required>
            </div>
            <div class="lp-field">
                <select name="course" aria-label="Select Course" required>
                    <option value="" selected disabled>Select Course</option>
                    <option value="Fashion Design">Fashion Design</option>
                    <option value="Interior Design">Interior Design</option>
                    <option value="School of Beauty">School of Beauty</option>
                    <option value="Design & Retail Management">Design &amp; Retail Management</option>
                    <option value="B.Des / B.Voc / M.Voc / BBA">B.Des / B.Voc / M.Voc / BBA</option>
                </select>
            </div>
            <button type="submit" class="btn lp-submit-btn">Submit</button>
            <p class="lp-form-msg" id="lpPopupFormMsg" hidden></p>
        </form>
    </div>
</div>

<script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
<script>
(function(){
    var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    var endpoint = "{{ route('enquiries.store') }}";

    function bindLandingForm(formEl, msgEl, source, onSuccess){
        if(!formEl || !msgEl) return;
        formEl.addEventListener('submit', function(e){
            e.preventDefault();
            var submitBtn = formEl.querySelector('button[type="submit"]');
            if(submitBtn) submitBtn.disabled = true;
            var payload = {
                source: source,
                name: formEl.querySelector('[name="name"]')?.value || '',
                email: formEl.querySelector('[name="email"]')?.value || '',
                phone: formEl.querySelector('[name="phone"]')?.value || '',
                course: formEl.querySelector('[name="course"]')?.value || ''
            };
            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            })
            .then(function(res){ return res.json().then(function(d){ return { ok: res.ok, data: d }; }); })
            .then(function(r){
                if(!r.ok) throw new Error(r.data?.message || 'Submission failed.');
                msgEl.textContent = r.data.message || 'Thank you! Our admissions counsellor will contact you shortly.';
                msgEl.hidden = false;
                formEl.reset();
                if(typeof onSuccess === 'function') onSuccess();
            })
            .catch(function(err){
                msgEl.textContent = err.message || 'Please check your details and try again.';
                msgEl.hidden = false;
            })
            .finally(function(){
                if(submitBtn) submitBtn.disabled = false;
            });
        });
    }

    bindLandingForm(document.getElementById('lpEnquireForm'), document.getElementById('lpFormMsg'), 'landing');

    var popup=document.getElementById('lpEnquirePopup');
    var pf=document.getElementById('lpPopupEnquireForm'),pmsg=document.getElementById('lpPopupFormMsg');
    if(popup){
        function openLpPopup(){
            popup.classList.add('is-open');
            popup.setAttribute('aria-hidden','false');
            document.body.classList.add('popup-open');
        }
        function closeLpPopup(){
            popup.classList.remove('is-open');
            popup.setAttribute('aria-hidden','true');
            document.body.classList.remove('popup-open');
        }
        popup.querySelectorAll('[data-lp-popup-close]').forEach(function(el){
            el.addEventListener('click',closeLpPopup);
        });
        document.addEventListener('keydown',function(e){
            if(e.key==='Escape'&&popup.classList.contains('is-open')){
                closeLpPopup();
            }
        });
        bindLandingForm(pf, pmsg, 'landing-popup', function(){
            setTimeout(closeLpPopup, 1800);
        });
        @if($landing?->popup_enabled ?? true)
        var delay=800;
        if(document.readyState==='complete'){setTimeout(openLpPopup,delay);}
        else{window.addEventListener('load',function(){setTimeout(openLpPopup,delay);});}
        @endif
    }
})();
</script>
</body>
</html>
