<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admissions Open | NIF Global Ghatkopar – Fashion &amp; Interior Design Institute in Mumbai</title>
    <meta name="description" content="Build a creative career in Fashion Design, Interior Design, Beauty &amp; Design Management at NIF Global Ghatkopar, Mumbai. Enquire now for 2027 admissions.">
    @php
        $siteFavicon = $siteSettings['site_favicon'] ?? 'images/favicon.png';
        $siteFaviconFull = public_path($siteFavicon);
        $siteFaviconVer = file_exists($siteFaviconFull) ? '?v=' . filemtime($siteFaviconFull) : '';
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
        <a class="lp-call" href="tel:+918433777788">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/></svg>
            <span>+91 8433777788</span>
        </a>
    </div>
</header>
<main>
<section class="lp-hero">
    <img class="lp-hero-bg" src="{{ asset('images/why-choose/wu-hero-studio.jpg') }}" alt="Fashion design student sketching at NIF Global Ghatkopar studio">
    <div class="lp-hero-overlay"></div>
    <div class="wrap lp-hero-grid">
        <div class="lp-hero-copy">
            <span class="lp-eyebrow">FASHION DESIGN &nbsp;|&nbsp; INTERIOR DESIGN</span>
            <h1>Build a<br>Creative Career<br>in Design</h1>
            <p>Industry-relevant programs, expert mentoring and a vibrant campus at NIF Global, Ghatkopar.</p>
            <a class="btn lp-hero-btn" href="#lp-programmes">Explore Programmes &rarr;</a>
        </div>

        <div class="lp-enquire-card">
            <h2>Enquire Now</h2>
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

<section class="lp-highlights">
    <div class="wrap lp-hl-grid">
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/></svg>
            <span>Govt.-Recognised Programs</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 12c2.5 0 4.5-2 4.5-4.5S14.5 3 12 3 7.5 5 7.5 7.5 9.5 12 12 12Z"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg>
            <span>100% Placement Assistance</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5.5" cy="10" r="2"/><circle cx="18.5" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
            <span>Mentorship from Industry Experts &amp; Celebrities</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>
            <span>Hands-on Studio Practice &amp; Live Projects</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>
            <span>Easy EMI Options with 0% Interest</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
            <span>2 Min Walk from Ghatkopar West Metro &amp; Local Train Station</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>
            <span>Participation in Global Design Events</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>
            <span>Courses for Beginners &amp; Advanced Learners</span>
        </div>
    </div>
</section>

<section id="lp-programmes" class="lp-programmes">
    <div class="wrap">
        <div class="lp-prog-head">
            <h2>Programmes <em>at NIF</em></h2>
            <p>Choose from a range of industry-focused programmes in Fashion, Interior Design &amp; Beauty.</p>
        </div>

        <div class="lp-prog-grid">
            <a class="lp-prog-card" href="{{ route('programmes.fashion') }}">
                <span class="lp-prog-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Z"/></svg>
                </span>
                <div>
                    <h3>Design Programme</h3>
                    <p>Duration: 1 Year | 2 Years | 3 Years | 4 Years</p>
                </div>
                <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
            </a>

            <a class="lp-prog-card" href="{{ route('programmes.fashion') }}">
                <span class="lp-prog-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>
                </span>
                <div>
                    <h3>B.Des Programme</h3>
                    <p>Duration: 4 Years | Undergraduate</p>
                </div>
                <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
            </a>

            <a class="lp-prog-card" href="{{ route('programmes.interior') }}">
                <span class="lp-prog-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg>
                </span>
                <div>
                    <h3>M.Voc Programme</h3>
                    <p>Duration: 2 Years | Postgraduate</p>
                </div>
                <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
            </a>

            <a class="lp-prog-card" href="{{ route('programmes.interior') }}">
                <span class="lp-prog-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>
                </span>
                <div>
                    <h3>B.Voc Programme</h3>
                    <p>Duration: 3 Years | Undergraduate</p>
                </div>
                <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
            </a>

            <a class="lp-prog-card" href="{{ route('programmes') }}">
                <span class="lp-prog-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </span>
                <div>
                    <h3>BBA Programme (Design Management)</h3>
                    <p>Duration: 3 Years | Undergraduate</p>
                </div>
                <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
            </a>

            <a class="lp-prog-card" href="{{ route('programmes') }}">
                <span class="lp-prog-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                </span>
                <div>
                    <h3>BBA Programme (Retail Management)</h3>
                    <p>Duration: 3 Years | Undergraduate</p>
                </div>
                <span class="lp-prog-arr" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

<section class="lp-mentors">
    <div class="wrap lp-mentors-grid">
        <div class="lp-mentors-copy">
            <span class="lp-sec-tag">OUR CELEBRITY MENTORS</span>
            <h2>Learn from<br><em>Industry Experts</em></h2>
            <p>Gain real-world insights from leading professionals in Fashion, Interior Design, Management, Beauty, Make-up and Hairstyling.</p>
        </div>

        <div class="lp-mentor-cards">
            <article class="lp-mentor-card">
                <img src="{{ asset('images/mentors/ananya-panday.jpg') }}" alt="Ananya Panday">
                <div class="lp-mentor-cap">
                    <strong>Ananya Panday</strong>
                    <span>(Style Icon)</span>
                </div>
            </article>
            <article class="lp-mentor-card">
                <img src="{{ asset('images/mentors/manish-malhotra.jpg') }}" alt="Manish Malhotra">
                <div class="lp-mentor-cap">
                    <strong>Manish Malhotra</strong>
                    <span>(Fashion Designer)</span>
                </div>
            </article>
            <article class="lp-mentor-card">
                <img src="{{ asset('images/mentors/gauri-khan.jpg') }}" alt="Gauri Khan">
                <div class="lp-mentor-cap">
                    <strong>Gauri Khan</strong>
                    <span>(Interior Designer)</span>
                </div>
            </article>
            <article class="lp-mentor-card">
                <img src="{{ asset('images/mentors/twinkle-khanna.jpg') }}" alt="Twinkle Khanna">
                <div class="lp-mentor-cap">
                    <strong>Twinkle Khanna</strong>
                    <span>(Interior Designer)</span>
                </div>
            </article>
            <article class="lp-mentor-card">
                <img src="{{ asset('images/mentors/ashley-rebello.jpg') }}" alt="Ashley Rebello">
                <div class="lp-mentor-cap">
                    <strong>Ashley Rebello</strong>
                    <span>(Fashion Designer)</span>
                </div>
            </article>
            <article class="lp-mentor-card">
                <img src="{{ asset('images/mentors/bharat-dorris.jpg') }}" alt="Bharat Dorris">
                <div class="lp-mentor-cap">
                    <strong>Bharat Dorris</strong>
                    <span>(Celebrity Makeup &amp; Hair)</span>
                </div>
            </article>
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
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/gallery/gallery-04.jpg') }}" alt="NIF Global student designers and models"></figure>
                    <figure class="gal-item" data-cat="campus"><img src="{{ asset('images/gallery/gallery-08.jpg') }}" alt="NIF Global fashion students group portrait"></figure>
                    <figure class="gal-item" data-cat="fashion campus"><img src="{{ asset('images/gallery/fashion-12.jpg') }}" alt="Student Editorial Group Shoot – NIF Global"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/fashion-01.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/fashion-02.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/fashion-03.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="fashion"><img src="{{ asset('images/gallery/fashion-04.jpg') }}" alt="Fashion Portfolio Shoot – NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/workshop-02.jpg') }}" alt="Student Presenting Workshop Creation – NIF Global"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/workshop-04.jpg') }}" alt="Interior Design Students Workshop – NIF Global"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/workshop-05.jpg') }}" alt="Faculty and Students Workshop Display – NIF Global"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/event-07.jpg') }}" alt="Students at Festive Event – NIF Global"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/achievement-01.jpg') }}" alt="Student Achievement at NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/achievement-02.jpg') }}" alt="Student Achievement at NIF Global Ghatkopar"></figure>
                    <figure class="gal-item" data-cat="campus events"><img src="{{ asset('images/gallery/achievement-03.jpg') }}" alt="Student Achievement at NIF Global Ghatkopar"></figure>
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
            <img src="{{ asset('images/nif-logo.jpg') }}" alt="NIF Global Mumbai Ghatkopar">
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

<div class="admission-popup lp-enquire-popup" id="lpEnquirePopup" role="dialog" aria-modal="true" aria-label="Enquire Now" aria-hidden="true">
    <div class="admission-popup-backdrop" data-lp-popup-close></div>
    <div class="lp-enquire-card lp-enquire-popup-card">
        <button type="button" class="admission-popup-close" data-lp-popup-close aria-label="Close enquire popup">&times;</button>
        <h2>Enquire Now</h2>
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
    var f=document.getElementById('lpEnquireForm'),msg=document.getElementById('lpFormMsg');
    if(f&&msg){
        f.addEventListener('submit',function(e){
            e.preventDefault();
            msg.textContent='Thank you! Our admissions counsellor will contact you shortly.';
            msg.hidden=false;
            f.reset();
        });
    }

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
        if(pf&&pmsg){
            pf.addEventListener('submit',function(e){
                e.preventDefault();
                pmsg.textContent='Thank you! Our admissions counsellor will contact you shortly.';
                pmsg.hidden=false;
                pf.reset();
                setTimeout(closeLpPopup,1800);
            });
        }
        var delay=800;
        if(document.readyState==='complete'){setTimeout(openLpPopup,delay);}
        else{window.addEventListener('load',function(){setTimeout(openLpPopup,delay);});}
    }
})();
</script>
</body>
</html>
