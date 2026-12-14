<?php
/**
 * Shared Formester consultation form: fields, styles, reCAPTCHA and lead tracking.
 * Include at most once per page, inside a white card. IDs are prefixed "cf-"
 * because some pages already use anchors such as #insurance.
 */
?>
<style>
    .consult-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0 0.85rem; }
    .consult-form-group { margin-bottom: 0.7rem; min-width: 0; }
    .consult-form-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--color-midnight);
        margin-bottom: 0.25rem;
    }
    .consult-form-group input,
    .consult-form-group select,
    .consult-form-group textarea {
        width: 100%;
        padding: 0.55rem 0.8rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.6rem;
        font-family: var(--font-sans);
        font-size: 0.88rem;
        color: var(--color-midnight);
        background: #f8fafc;
    }
    .consult-form-group textarea { display: block; min-height: 64px; resize: vertical; }
    .consult-form-group input:focus,
    .consult-form-group select:focus,
    .consult-form-group textarea:focus {
        outline: none;
        border-color: var(--color-gold);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,111,168,0.15);
    }
    .consult-form-consent { display: flex; align-items: flex-start; gap: 0.6rem; margin-bottom: 0.8rem; }
    .consult-form-consent input { width: 1rem; height: 1rem; margin-top: 0.15rem; flex-shrink: 0; accent-color: #256fa8; }
    .consult-form-consent label { font-size: 0.75rem; line-height: 1.5; color: #64748b; }
    .consult-form-consent a { color: var(--color-gold); text-decoration: underline; }
    .consult-form .g-recaptcha { min-height: 78px; margin-bottom: 0.8rem; }
    .consult-form button[type="submit"] { width: 100%; justify-content: center; text-align: center; }
    @media (max-width: 991px) {
        /* 16px stops iOS zooming the page when a field is focused */
        .consult-form-group input,
        .consult-form-group select,
        .consult-form-group textarea { font-size: 16px; }
    }
    @media (max-width: 480px) {
        .consult-form-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 360px) {
        .consult-form .g-recaptcha { transform: scale(0.82); transform-origin: 0 0; min-height: 64px; }
    }
</style>
<form class="consult-form" accept-charset="UTF-8"
    action="https://app.formester.com/forms/1vAuqpcLb/submissions" method="POST">
    <div class="consult-form-row">
        <div class="consult-form-group">
            <label for="cf-firstName">First Name *</label>
            <input type="text" id="cf-firstName" name="firstName" autocomplete="given-name" required>
        </div>
        <div class="consult-form-group">
            <label for="cf-lastName">Last Name *</label>
            <input type="text" id="cf-lastName" name="lastName" autocomplete="family-name" required>
        </div>
        <div class="consult-form-group">
            <label for="cf-email">Email Address *</label>
            <input type="email" id="cf-email" name="email" autocomplete="email" required>
        </div>
        <div class="consult-form-group">
            <label for="cf-phone">Phone Number</label>
            <input type="tel" id="cf-phone" name="phone" autocomplete="tel">
        </div>
        <div class="consult-form-group">
            <label for="cf-zip">ZIP Code *</label>
            <input type="text" id="cf-zip" name="zip" inputmode="numeric" autocomplete="postal-code"
                pattern="[0-9]{5}(-[0-9]{4})?" maxlength="10" title="5-digit ZIP code" required>
        </div>
        <div class="consult-form-group">
            <label for="cf-insurance">Insurance Provider *</label>
            <select id="cf-insurance" name="insurance" required>
                <option value="">Select insurance</option>
                <option value="cigna">Cigna</option>
                <option value="united-commercial">United Commercial</option>
                <option value="bcbs">Blue Cross Blue Shield</option>
                <option value="medicare">Medicare</option>
                <option value="aetna-nj-health">Aetna NJ Health</option>
                <option value="aetna-commercial">Aetna Commercial</option>
                <option value="other">Other / Not Sure</option>
            </select>
        </div>
    </div>
    <div class="consult-form-group">
        <label for="cf-service">Service of Interest</label>
        <select id="cf-service" name="service">
            <option value="">Select a service</option>
            <option value="tms-psychiatry">TMS Therapy (Psychiatry)</option>
            <option value="tms-neurology">TMS Therapy (Neurology)</option>
            <option value="spravato">Spravato&reg; (Esketamine)</option>
            <option value="ketamine">Ketamine IV Infusion</option>
            <option value="medication-management">Medication Management</option>
            <option value="nad-plus">NAD+ Therapy</option>
            <option value="general">General Psychiatric Consultation</option>
            <option value="other">Other / Not Sure</option>
        </select>
    </div>
    <div class="consult-form-group">
        <label for="cf-message">Your Message *</label>
        <textarea id="cf-message" name="message" rows="2"
            placeholder="How can we help? Please leave out detailed medical history." required></textarea>
    </div>
    <div class="consult-form-consent">
        <input type="checkbox" id="cf-hipaa" name="hipaa" required>
        <label for="cf-hipaa">I understand that this form is not a secure means of communication and that
            my information will be kept confidential per our <a href="/privacy-policy">Privacy
                Policy</a>.</label>
    </div>
    <div class="g-recaptcha" data-sitekey="6LfXFPItAAAAAJs8xRI3EpTqhL_Mohv5zEH-eJZw"
        data-action="CONTACT"></div>
    <button type="submit" class="btn btn-primary">Request a Consultation</button>
</form>
<script src="/js/recaptcha.js" defer></script>
<script>
(function () {
    var form = document.querySelector('.consult-form');

    function track(name, params) {
        params.page_path = window.location.pathname;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push(Object.assign({ event: name }, params));
        if (typeof window.gtag === 'function') window.gtag('event', name, params);
        if (name === 'generate_lead' && typeof window.fbq === 'function') window.fbq('track', 'Lead', params);
    }

    // Load reCAPTCHA only once the form is near the screen or in use
    var loaded = false;
    function loadRecaptcha() {
        if (loaded) return;
        loaded = true;
        var s = document.createElement('script');
        s.src = 'https://www.google.com/recaptcha/enterprise.js';
        s.async = true;
        document.head.appendChild(s);
    }
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries, obs) {
            if (entries.some(function (en) { return en.isIntersecting; })) { loadRecaptcha(); obs.disconnect(); }
        }, { rootMargin: '600px 0px' }).observe(form);
    } else {
        loadRecaptcha();
    }

    form.addEventListener('focusin', function () {
        loadRecaptcha();
        track('form_start', { form_provider: 'formester' });
    }, { once: true });

    // Runs only once the fields are valid and the reCAPTCHA guard has passed
    form.addEventListener('submit', function () {
        track('generate_lead', { lead_source: 'formester' });
    });
})();
</script>
