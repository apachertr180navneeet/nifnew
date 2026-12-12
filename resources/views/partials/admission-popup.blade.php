<div class="admission-popup" id="admissionPopup" role="dialog" aria-modal="true" aria-label="Admission Open 2027" aria-hidden="true">
    <div class="admission-popup-backdrop" data-popup-close></div>
    <div class="admission-popup-card">
        <button type="button" class="admission-popup-close" data-popup-close aria-label="Close admission popup">&times;</button>
        <div class="admission-popup-media">
            <img src="{{ asset('images/admission-popup-2027.jpg') }}?v={{ filemtime(public_path('images/admission-popup-2027.jpg')) }}" alt="NIF Global Mumbai Ghatkopar – Admission Open 2027 Fashion and Interior Design Degree Programs">
        </div>
        <div class="admission-popup-actions">
            <a class="btn admission-popup-call" href="tel:+918433777788">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                <span>Call Now</span>
            </a>
            <a class="btn admission-popup-apply" href="{{ route('contact') }}">
                <span>Apply Now</span>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</div>
