<?php
/**
 * Shared Solid Mid-Page TMS Conversion & Click-to-Call Banner
 * Optional variables:
 *   $mid_cta_eyebrow - Small uppercase eyebrow
 *   $mid_cta_title   - Main banner heading
 *   $mid_cta_desc    - Supporting copy
 *   $mid_cta_btn     - Primary solid CTA label
 */
$mid_cta_eyebrow = $mid_cta_eyebrow ?? 'FDA-Cleared TMS & Interventional Care';
$mid_cta_title   = $mid_cta_title   ?? 'Take the First Step Toward Lasting Relief Today';
$mid_cta_desc    = $mid_cta_desc    ?? 'Localized, non-systemic outpatient care (no anesthesia or oral medication side effects like weight gain) • Medicare &amp; major NJ insurance plans accepted with free 1-business-day benefit verification.';
$mid_cta_btn     = $mid_cta_btn     ?? 'Book Free TMS Evaluation';
?>
<section class="py-12 md:py-16 bg-beige" aria-label="TMS Consultation Call to Action">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bg-midnight rounded-3xl p-8 md:p-12 relative overflow-hidden shadow-2xl border border-gold/25 reveal">
            <div class="absolute top-0 left-8 right-8 h-[2px] bg-gradient-to-r from-gold via-gold-light to-transparent"></div>
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 relative z-10">
                <div class="flex-1 min-w-0 text-center lg:text-left">
                    <span class="inline-block text-xs font-bold uppercase tracking-[2px] text-gold-light mb-2"><?= htmlspecialchars($mid_cta_eyebrow) ?></span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-serif font-bold text-white mb-3 leading-tight"><?= htmlspecialchars($mid_cta_title) ?></h2>
                    <p class="text-white/85 text-sm sm:text-base leading-relaxed m-0"><?= htmlspecialchars($mid_cta_desc) ?></p>
                </div>
                <div class="flex flex-col sm:flex-row lg:flex-col gap-3.5 shrink-0 lg:w-72">
                    <a href="#consultation-form" class="btn btn-primary w-full py-4 px-6 text-sm sm:text-base font-bold text-center">
                        <?= htmlspecialchars($mid_cta_btn) ?>
                    </a>
                    <a href="tel:+17323791797" class="btn-call-solid w-full py-4 px-6 text-sm sm:text-base">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
