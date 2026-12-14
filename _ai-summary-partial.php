<?php
/**
 * Shared AI-Citable Clinical Summary & Key Facts Partial (GEO / AEO)
 * Expected optional variables:
 *   $ai_summary_eyebrow  - e.g. 'Clinical Quick Summary'
 *   $ai_summary_title    - e.g. 'Key Facts: TMS Therapy in Edison, NJ'
 *   $ai_summary_answer   - Direct, authoritative 40-75 word summary paragraph
 *   $ai_summary_facts    - Associative array of [ 'Label' => 'Value', ... ]
 *   $ai_summary_cta_text - Primary CTA button label (default: 'Verify Insurance & Book Consultation')
 */
$ai_summary_eyebrow  = $ai_summary_eyebrow ?? 'Clinical Summary & Key Facts';
$ai_summary_title    = $ai_summary_title ?? 'At-a-Glance Treatment Overview';
$ai_summary_answer   = $ai_summary_answer ?? '';
$ai_summary_facts    = $ai_summary_facts ?? [];
$ai_summary_cta_text = $ai_summary_cta_text ?? 'Verify Insurance &amp; Book Consultation';
?>
<section class="py-12 bg-white border-b border-slate-100" id="clinical-summary" aria-label="Clinical Summary and Key Facts">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bg-beige-dark rounded-3xl p-6 sm:p-8 md:p-10 border border-gold/20 shadow-sm reveal">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 pb-6 mb-6 border-b border-gold/15">
                <div class="flex-1 min-w-0">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[2px] text-gold mb-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <?= htmlspecialchars($ai_summary_eyebrow) ?>
                    </span>
                    <h2 class="text-2xl md:text-3xl font-serif font-bold text-midnight m-0 break-words"><?= htmlspecialchars($ai_summary_title) ?></h2>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6 shadow-md"><?= $ai_summary_cta_text ?></a>
                    <a href="tel:+17323791797" class="inline-flex items-center gap-1.5 text-sm font-bold text-midnight hover:text-gold transition-colors px-3 py-2">
                        <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        (732) 379-1797
                    </a>
                </div>
            </div>

            <?php if (!empty($ai_summary_answer)): ?>
            <p class="text-base md:text-lg text-midnight/90 leading-relaxed mb-6 font-normal"><?= $ai_summary_answer ?></p>
            <?php endif; ?>

            <?php if (!empty($ai_summary_facts) && is_array($ai_summary_facts)): ?>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 m-0">
                <?php foreach ($ai_summary_facts as $fact_label => $fact_val): ?>
                <div class="bg-white rounded-xl p-4 border border-gold/10">
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-gold mb-1"><?= htmlspecialchars($fact_label) ?></dt>
                    <dd class="text-sm font-semibold text-midnight m-0 leading-snug"><?= htmlspecialchars($fact_val) ?></dd>
                </div>
                <?php endforeach; ?>
            </dl>
            <?php endif; ?>

            <div class="mt-6 pt-4 border-t border-gold/15 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-600">
                <span><strong>Medically Reviewed By:</strong> <a href="/dr-ritesh-amin" class="text-gold font-semibold hover:underline">Dr. Ritesh Amin, MD</a> — ABPN Board-Certified Psychiatrist &middot; Updated <time datetime="2026-12-14">Dec 2026</time></span>
                <span><strong>Clinics:</strong> Edison, NJ (08820) &amp; Kendall Park, NJ (08824)</span>
            </div>
            <p class="mt-2.5 text-[11px] text-gray-500 leading-relaxed m-0"><strong>Clinical Transparency:</strong> FDA-cleared rTMS indications include Major Depressive Disorder (MDD), Anxious Depression, and OCD; Spravato&reg; is FDA-approved for TRD/MDSI. Non-FDA-cleared or off-label neuromodulation protocols are offered only after individual physician evaluation and discussion of clinical evidence. Educational information only &mdash; not a substitute for personal medical advice.</p>
        </div>
    </div>
</section>
