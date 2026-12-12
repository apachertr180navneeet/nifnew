<div class="sticky-cta-bar" id="stickyCtaBar" aria-label="Quick actions">
    <div class="sticky-cta-inner">
        <a class="btn admission-popup-call" href="tel:+918433777788">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
            <span>Call Now</span>
        </a>
        <a class="btn admission-popup-apply" href="{{ request()->routeIs('landing') ? '#lpEnquireForm' : route('contact') }}">
            <span>Apply Now</span>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
        </a>
    </div>
</div>
