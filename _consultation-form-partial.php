<?php
/**
 * Shared High-Converting Consultation & Insurance Verification Partial
 * Optional variables:
 *   $form_eyebrow  - Small uppercase eyebrow
 *   $form_heading  - Section H2 heading
 *   $form_subtext  - Descriptive lead paragraph
 *   $form_badge    - Top pill text inside form card
 */
$form_eyebrow = $form_eyebrow ?? 'Free Insurance Check & Clinical Intake';
$form_heading = $form_heading ?? 'Schedule Your Consultation with Dr. Ritesh Amin';
$form_subtext = $form_subtext ?? 'Take the first step toward lasting relief. Request an appointment with ABPN board-certified specialist Dr. Ritesh Amin, MD, and receive complimentary insurance benefit verification within 24 hours.';
$form_badge = $form_badge ?? 'Confidential Inquiry • 24/7 Online Request • 1-Business-Day Reply';
?>
<!-- Embedded High-Converting Consultation Form -->
<section class="py-16 md:py-24 bg-beige-dark relative" id="consultation-form" aria-label="Schedule a Consultation">
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Left Conversion & Trust Column -->
            <div class="lg:col-span-5 min-w-0 reveal">
                <span
                    class="text-gold font-bold tracking-[2px] uppercase text-xs mb-3 block"><?= htmlspecialchars($form_eyebrow) ?></span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight font-bold mb-4 leading-tight">
                    <?= htmlspecialchars($form_heading) ?></h2>
                <p class="text-gray-600 leading-relaxed mb-6"><?= htmlspecialchars($form_subtext) ?></p>

                <!-- Key Conversion Reassurances -->
                <ul class="space-y-3 mb-7">
                    <li class="flex items-start gap-3">
                        <span
                            class="w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-sm text-midnight font-medium">Free insurance benefit &amp; prior authorization
                            check before treatment</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-sm text-midnight font-medium">Same-week evaluations in Edison, Kendall Park,
                            or NJ Telehealth</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-sm text-midnight font-medium">No physician referral required for most
                            plans</span>
                    </li>
                </ul>

                <div class="space-y-3.5 mb-6">
                    <a href="tel:+17323791797"
                        class="flex items-center gap-3.5 p-4 bg-white rounded-xl border border-gold/20 shadow-sm hover:border-gold hover:shadow-md transition-all group">
                        <span
                            class="w-11 h-11 rounded-full bg-gold text-white flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </span>
                        <div>
                            <div class="text-[11px] uppercase font-bold tracking-wider text-gold">Call Now for Immediate
                                Scheduling</div>
                            <div class="text-lg font-bold text-midnight group-hover:text-gold transition-colors">(732)
                                379-1797</div>
                        </div>
                    </a>

                    <div class="flex items-start gap-3.5 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span
                            class="w-11 h-11 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <div class="text-xs text-gray-600 leading-relaxed">
                            <div class="text-[11px] uppercase font-bold tracking-wider text-gray-500 mb-0.5">Central NJ
                                Clinic Locations</div>
                            <div><strong class="text-midnight">Edison:</strong> 35-37 Progress St, Suite AA5, Edison, NJ
                                08820</div>
                            <div><strong class="text-midnight">Kendall Park:</strong> 3086 NJ-27 #10, Kendall Park, NJ
                                08824</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span
                            class="w-11 h-11 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <div class="text-[11px] uppercase font-bold tracking-wider text-gray-500">Office Hours &amp;
                                After-Hours Requests</div>
                            <div class="text-sm font-bold text-midnight">Mon – Fri: 9:00 AM – 5:00 PM</div>
                            <div class="text-xs text-gray-600 mt-0.5">Evening/weekend hours by appointment • 24/7 online
                                form &amp; voicemail callback</div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-white/90 rounded-2xl border border-gold/20">
                    <div class="text-xs font-bold text-midnight uppercase tracking-wider mb-2">Accepted Insurance Plans
                    </div>
                    <div class="flex flex-wrap gap-1.5 mb-2">
                        <span
                            class="px-2.5 py-1 bg-beige-dark text-midnight text-[11px] font-semibold rounded-full border border-gold/15">Medicare</span>
                        <span
                            class="px-2.5 py-1 bg-beige-dark text-midnight text-[11px] font-semibold rounded-full border border-gold/15">Horizon
                            BCBS</span>
                        <span
                            class="px-2.5 py-1 bg-beige-dark text-midnight text-[11px] font-semibold rounded-full border border-gold/15">Aetna</span>
                        <span
                            class="px-2.5 py-1 bg-beige-dark text-midnight text-[11px] font-semibold rounded-full border border-gold/15">Cigna</span>
                        <span
                            class="px-2.5 py-1 bg-beige-dark text-midnight text-[11px] font-semibold rounded-full border border-gold/15">UnitedHealthcare</span>
                        <span
                            class="px-2.5 py-1 bg-beige-dark text-midnight text-[11px] font-semibold rounded-full border border-gold/15">Oxford</span>
                    </div>
                    <p class="text-[11px] text-gray-500 leading-relaxed m-0">Our team handles 100% of prior
                        authorization paperwork on your behalf.</p>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="lg:col-span-7 min-w-0 reveal delay-1">
                <div
                    class="bg-white rounded-[2rem] p-6 sm:p-8 border border-gold/20 shadow-[0_20px_50px_rgba(11,25,44,0.09)]">
                    <div class="text-center mb-5">
                        <span
                            class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider text-gold bg-gold/10 mb-2.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <?= htmlspecialchars($form_badge) ?>
                        </span>
                        <h3 class="text-2xl font-serif font-bold text-midnight mb-1">Request Your Consultation &amp;
                            Insurance Check</h3>
                        <p class="text-gray-500 text-xs m-0">Takes 60 seconds • Our clinical coordinator responds within
                            1 business day.</p>
                    </div>

                    <!-- Interactive 60-Second TMS & Insurance Pre-Screener -->
                    <div id="tmsPreScreener" class="mb-5 rounded-2xl border border-gold/25 bg-beige-dark p-4 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-midnight">60-Second Eligibility &amp; Insurance Pre-Check</span>
                            <span class="text-[11px] font-semibold text-gold bg-gold/10 px-2.5 py-0.5 rounded-full">Instant Guidance</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wide text-gray-600 mb-1.5">1. Primary Treatment Focus</span>
                                <div class="flex flex-wrap gap-1.5" role="group" aria-label="Treatment focus">
                                    <button type="button" data-screener-focus="tms" class="screener-focus-btn px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-gold/30 bg-white text-midnight hover:border-gold transition-colors cursor-pointer">Depression / TRD</button>
                                    <button type="button" data-screener-focus="ocd" class="screener-focus-btn px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-gold/30 bg-white text-midnight hover:border-gold transition-colors cursor-pointer">OCD / Anxiety</button>
                                    <button type="button" data-screener-focus="spravato" class="screener-focus-btn px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-gold/30 bg-white text-midnight hover:border-gold transition-colors cursor-pointer">Spravato / Ketamine</button>
                                    <button type="button" data-screener-focus="eval" class="screener-focus-btn px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-gold/30 bg-white text-midnight hover:border-gold transition-colors cursor-pointer">General Eval</button>
                                </div>
                            </div>
                            <div>
                                <label for="screenerInsurance" class="block text-[11px] font-bold uppercase tracking-wide text-gray-600 mb-1.5">2. Your NJ Health Insurance</label>
                                <select id="screenerInsurance" class="w-full rounded-lg border border-gold/30 bg-white px-3 py-2 text-xs font-semibold text-midnight focus:border-gold focus:outline-none">
                                    <option value="">Select insurance plan...</option>
                                    <option value="Horizon BCBS NJ">Horizon Blue Cross Blue Shield NJ</option>
                                    <option value="Medicare">Medicare Part B (Traditional / Railroad)</option>
                                    <option value="Aetna">Aetna</option>
                                    <option value="UnitedHealthcare">UnitedHealthcare / Optum</option>
                                    <option value="Cigna">Cigna / Evernorth</option>
                                    <option value="AmeriHealth">AmeriHealth NJ</option>
                                    <option value="Self-Pay">Self-Pay / Out-of-Network / Uninsured</option>
                                </select>
                            </div>
                        </div>
                        <div id="screenerResult" class="hidden rounded-xl bg-white border border-gold/25 p-3 text-xs text-midnight leading-relaxed"></div>
                    </div>
                    <script>
                        (function () {
                            var box = document.getElementById('tmsPreScreener');
                            if (!box || box.dataset.bound) return;
                            box.dataset.bound = '1';
                            var selectedFocus = '';
                            var selIns = document.getElementById('screenerInsurance');
                            var out = document.getElementById('screenerResult');
                            var btns = box.querySelectorAll('.screener-focus-btn');

                            function renderResult() {
                                if (!selectedFocus && !selIns.value) {
                                    out.classList.add('hidden');
                                    return;
                                }
                                var focusLabel = selectedFocus === 'tms' ? 'TMS Therapy for Depression'
                                    : selectedFocus === 'ocd' ? 'Deep TMS / OCD & Anxiety Care'
                                    : selectedFocus === 'spravato' ? 'Spravato (Esketamine) / Ketamine'
                                    : selectedFocus === 'eval' ? 'Psychiatric Evaluation'
                                    : 'TMS / Interventional Psychiatry';
                                var ins = selIns.value || 'Major NJ Plans';
                                var msg = '';
                                if (ins === 'Self-Pay') {
                                    msg = '<strong>' + focusLabel + ' (Self-Pay):</strong> Direct transparent pricing and accelerated schedules are available in Edison &amp; Kendall Park. Complete the form below for an individualized estimate.';
                                } else if (selectedFocus === 'spravato') {
                                    msg = '<strong>' + focusLabel + ' + ' + ins + ':</strong> FDA-approved Spravato typically requires 2+ prior antidepressant trials. Our Edison &amp; Kendall Park REMS team handles prior authorization &amp; commercial copay card enrollment within 24 hours.';
                                } else if (selectedFocus === 'ocd') {
                                    msg = '<strong>' + focusLabel + ' + ' + ins + ':</strong> FDA-cleared Deep TMS is evaluated case-by-case following medication/therapy trials. Submit below for a free benefit check.';
                                } else {
                                    msg = '<strong>' + focusLabel + ' + ' + ins + ':</strong> Likely eligible for in-network or medical-necessity TMS coverage when 2+ antidepressants did not provide full relief. Submit below for a free 24-hour verification.';
                                }
                                out.innerHTML = msg;
                                out.classList.remove('hidden');

                                if (selectedFocus && selIns.value) {
                                    window.dataLayer = window.dataLayer || [];
                                    window.dataLayer.push({
                                        event: 'screener_completed',
                                        treatment_focus: selectedFocus,
                                        insurance_plan: selIns.value
                                    });
                                    if (typeof window.gtag === 'function') {
                                        window.gtag('event', 'screener_completed', {
                                            treatment_focus: selectedFocus,
                                            insurance_plan: selIns.value
                                        });
                                    }
                                }
                            }

                            btns.forEach(function (btn) {
                                btn.addEventListener('click', function () {
                                    selectedFocus = btn.getAttribute('data-screener-focus') || '';
                                    btns.forEach(function (b) {
                                        var active = b === btn;
                                        b.classList.toggle('bg-midnight', active);
                                        b.classList.toggle('text-white', active);
                                        b.classList.toggle('border-midnight', active);
                                        b.classList.toggle('bg-white', !active);
                                        b.classList.toggle('text-midnight', !active);
                                    });
                                    renderResult();
                                });
                            });
                            if (selIns) {
                                selIns.addEventListener('change', renderResult);
                            }
                        })();
                    </script>

                    <iframe id="consultationMakeFormsFrame" src="https://us.makeforms.co/wfidshz"
                        style="width: 100%; height: 530px; border: none; border-radius: 12px;" frameborder="0"
                        loading="lazy" title="Consultation Request Form - Dr. Ritesh Amin"></iframe>
                    <p class="mt-2.5 text-[11px] text-gray-500 leading-relaxed m-0"><strong>Privacy Notice:</strong>
                        Please submit basic scheduling details only — do not include sensitive clinical records,
                        diagnoses, or SSNs in web inquiries. Call <a href="tel:+17323791797"
                            class="text-gold font-semibold underline">(732) 379-1797</a> for confidential clinical
                        intake.</p>
                    <div
                        class="mt-3 pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs text-gray-500">
                        <span>Prefer to speak directly with our coordinator?</span>
                        <a href="tel:+17323791797"
                            class="inline-flex items-center gap-1.5 font-bold text-gold hover:text-midnight transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            Call (732) 379-1797
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>