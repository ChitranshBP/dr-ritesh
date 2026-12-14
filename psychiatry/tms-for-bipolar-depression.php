<?php
$page_title = 'TMS Therapy for Bipolar Depression in Edison, NJ | Dr. Amin';
$page_desc = 'What research shows about TMS for bipolar depression, which uses are FDA-cleared and which are still being studied. Dr. Amin, Edison NJ. 732-379-1797.';
$body_class = 'bg-beige font-sans';
$extra_css  = '    .section-header.center { margin-bottom: 3rem; }
    .section-header .section-subtitle { margin-bottom: 0; }
    .bi-faq-header { background: none; border: 0; appearance: none; -webkit-appearance: none; font: inherit; color: inherit; }
    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    @keyframes bi-fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .review-card { background: #fff; border-radius: 1rem; padding: 2rem; border: 1px solid rgba(37,111,168,0.06); box-shadow: 0 4px 20px rgba(11,25,44,0.04); transition: all 0.35s ease; position: relative; overflow: hidden; }
    .review-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(11,25,44,0.08); }
    .review-card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--color-gold), var(--color-gold-light), transparent); opacity: 0; transition: opacity 0.35s ease; }
    .review-card:hover::before { opacity: 1; }
    .review-card.featured { background: var(--color-midnight); border-color: rgba(37,111,168,0.25); } .review-card.featured::before { opacity: 1; }
    .review-card.featured .review-name { color: #fff; } .review-card.featured .review-condition { color: rgba(255,255,255,0.45); } .review-card.featured .review-text { color: rgba(255,255,255,0.70); } .review-card.featured .review-stars { color: var(--color-gold-light); }
    .review-card.featured .review-avatar { background: rgba(37,111,168,0.25); border-color: rgba(37,111,168,0.4); color: var(--color-gold-light); }
    .review-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; }
    .review-avatar { width: 46px; height: 46px; min-width: 46px; border-radius: 50%; background: rgba(37,111,168,0.08); border: 2px solid rgba(37,111,168,0.15); color: var(--color-gold); display: flex; align-items: center; justify-content: center; font-family: var(--font-serif); font-weight: 700; font-size: 1.15rem; }
    .review-name { font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-midnight); margin: 0 0 0.15rem; font-weight: 700; } .review-condition { font-size: 0.8rem; color: rgba(11,25,44,0.6); display: block; font-weight: 500; } .review-stars { color: var(--color-gold); font-size: 1.1rem; letter-spacing: 2px; margin-left: auto; }
    .review-text { font-size: 0.95rem; color: #4b5563; line-height: 1.7; margin-bottom: 1.5rem; position: relative; z-index: 1; }
    .review-quote-icon { font-family: var(--font-serif); font-size: 3.5rem; color: rgba(37,111,168,0.08); position: absolute; top: -1.75rem; left: -0.5rem; z-index: -1; line-height: 1; }
    .review-verified { display: flex; align-items: center; gap: 0.35rem; font-size: 0.7rem; font-weight: 500; color: #22c55e; } .review-verified svg { width: 14px; height: 14px; }
    .bi-condition { scroll-margin-top: 6.5rem; position: relative; padding: 5rem 0; }
    .bi-condition h2 { font-family: var(--font-serif); font-size: clamp(1.75rem, 3.2vw, 2.5rem); font-weight: 600; color: var(--color-midnight); margin-bottom: 1rem; line-height: 1.25; }
    .bi-condition .bi-condition-lead { font-size: 1.1rem; line-height: 1.7; color: var(--color-midnight-light); max-width: 650px;  margin: 0 auto 3rem; }
    .bi-condition p { font-size: 0.95rem; line-height: 1.8; color: var(--color-text-light); margin-bottom: 1.25rem; }
    .bi-condition p:not(.bi-condition-lead):last-child { margin-bottom: 0; }
    .bi-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 0; align-items: stretch; }
    .bi-card { background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; padding: 1.5rem; transition: all 0.3s ease; }
    .bi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(11,25,44,0.05); border-color: rgba(37,111,168,0.18); }
    .bi-card-icon { width: 2.75rem; height: 2.75rem; background: rgba(37,111,168,0.07); border: 1px solid rgba(37,111,168,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--color-gold); margin-bottom: 0.85rem; }
    .bi-card-icon svg { width: 1.15rem; height: 1.15rem; }
    .bi-card h4 { font-family: var(--font-sans); font-size: 0.92rem; font-weight: 700; color: var(--color-midnight); margin: 0 0 0.35rem; }
    .bi-card p { font-size: 0.82rem; line-height: 1.6; color: var(--color-text-light); margin: 0; }
    .bi-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; max-width: none;  align-items: stretch; }
    .bi-stat { text-align: center; padding: 2rem 1rem; background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center; min-height: 9rem; }
    .bi-stat:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(11,25,44,0.05); }
    .bi-stat-num { font-family: var(--font-serif); font-size: clamp(1.6rem, 2.4vw, 2.5rem); font-weight: 700; color: var(--color-gold); line-height: 1.1; margin-bottom: 0.6rem; white-space: nowrap; }
    .bi-stat-label { font-family: var(--font-sans); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-light); }
    .bi-how-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin: 3.5rem 0 0; align-items: stretch; }
    .bi-how-step { background: var(--color-midnight); border-radius: 1rem; padding: 2rem; position: relative; overflow: hidden; }
    .bi-how-step::before { content: ""; position: absolute; top: 0; left: 1.5rem; right: 1.5rem; height: 2px; background: linear-gradient(90deg, var(--color-gold), transparent); border-radius: 1px; }
    .bi-how-num { font-family: var(--font-serif); font-size: 2rem; font-weight: 700; color: rgba(93,173,238,0.45); margin-bottom: 0.75rem; line-height: 1; }
    .bi-how-step h4 { font-family: var(--font-sans); font-size: 1rem; font-weight: 700; color: #fff; margin: 0 0 0.5rem; }
    .bi-how-step p { font-size: 0.85rem; line-height: 1.6; color: rgba(255,255,255,0.55); margin: 0; }
    .bi-callout { background: rgba(37,111,168,0.04); border-left: 3px solid var(--color-gold); padding: 1.25rem 1.5rem; border-radius: 0 14px 14px 0; margin: 1.75rem 0 0; }
    .bi-callout p { color: var(--color-midnight); font-weight: 500; margin: 0 !important; font-size: 0.95rem; }
    .bi-split { display: grid; grid-template-columns: 1fr 1fr; gap: 3.5rem; align-items: start; }
    .bi-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 0; background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(11,25,44,0.05); border: 1px solid rgba(11,25,44,0.05); }
    .bi-table th { background: var(--color-midnight); color: white; font-weight: 500; text-align: left; padding: 1.1rem 1.5rem; font-size: 0.9rem; text-transform: uppercase; vertical-align: middle; letter-spacing: 0.04em; }
    .bi-table td { padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(11,25,44,0.05); color: var(--color-text); vertical-align: top; }
    .bi-table tr:last-child td { border-bottom: none; } .bi-table td:first-child { font-weight: 600; color: var(--color-midnight); width: 40%; }
    .bi-image-wrapper { position: relative; border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(11,25,44,0.1); }
    .bi-image-wrapper img { width: 100%; height: auto; display: block; transition: transform 0.7s ease; }
    .bi-image-wrapper:hover img { transform: scale(1.05); }
    .bi-image-wrapper::after { content: ""; position: absolute; inset: 0; border-radius: 1.5rem; border: 2px solid rgba(255,255,255,0.1); pointer-events: none; }
    .bi-image-wrapper.is-cover img { height: 100%; object-fit: cover; }
    .bi-image-wrapper.is-fill { height: 100%; min-height: 100%; }
    .bi-image-wrapper.is-fill img { height: 100%; object-fit: cover; }
    .bi-cta-card { background: var(--color-midnight); border-radius: 2rem; padding: 3.5rem; position: relative; overflow: hidden; display: grid; grid-template-columns: 1fr auto; gap: 3rem; align-items: center; }
    .bi-cta-card::before { content: ""; position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(37,111,168,0.18) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bi-cta-card::after { content: ""; position: absolute; top: 0; left: 2rem; right: 2rem; height: 2px; background: linear-gradient(90deg, var(--color-gold), var(--color-gold-light), transparent); border-radius: 1px; }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-cards-grid { grid-template-columns: repeat(2, 1fr); } .bi-how-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bi-how-grid { margin-top: 2.5rem; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; } .bi-stat-num { font-size: 2rem; } .bi-cta-card { grid-template-columns: 1fr; padding: 2rem; text-align: center; } .bi-condition h2 { font-size: 1.75rem; } }
';
$page_schema_json = <<<'SCHEMA'
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://drriteshamin.com/psychiatry/tms-for-bipolar-depression#webpage",
      "url": "https://drriteshamin.com/psychiatry/tms-for-bipolar-depression",
      "name": "TMS for Bipolar Depression in Edison, NJ | Dr. Ritesh Amin",
      "description": "Non-invasive TMS for the depressive phase of Bipolar Disorder at 35-37 Progress St in Edison, NJ. Low mania risk, drug-free support. Call (732) 379-1797.",
      "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "TMS for Bipolar Depression in Edison, NJ",
        "procedureType": "NoninvasiveProcedure",
        "description": "Non-invasive TMS for the depressive phase of Bipolar Disorder at 35-37 Progress St in Edison, NJ. Low mania risk, drug-free support. Call (732) 379-1797.",
        "howPerformed": "Physician-supervised clinical evaluation and individualized treatment delivered by ABPN board-certified specialist Dr. Ritesh Amin, MD."
      },
      "author": {
        "@type": "Physician",
        "name": "Dr. Ritesh Amin, MD",
        "medicalSpecialty": [
          "Psychiatry",
          "Neurology",
          "Neuromodulation"
        ],
        "telephone": "+1-732-379-1797",
        "areaServed": "Edison, NJ & Central New Jersey"
      },
      "reviewedBy": {
        "@type": "Physician",
        "name": "Dr. Ritesh Amin, MD"
      },
      "provider": {
        "@id": "https://drriteshamin.com/#clinic-edison"
      },
      "about": {
        "@type": "Place",
        "name": "Edison, NJ & Central New Jersey"
      }
    },
    {
      "@type": "MedicalClinic",
      "@id": "https://drriteshamin.com/#clinic-edison",
      "name": "Dr. Ritesh Amin, MD — TMS Therapy & Psychiatry (Edison)",
      "telephone": "+1-732-379-1797",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "35-37 Progress St, Suite AA5",
        "addressLocality": "Edison",
        "addressRegion": "NJ",
        "postalCode": "08820",
        "addressCountry": "US"
      }
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://drriteshamin.com/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Psychiatry TMS",
          "item": "https://drriteshamin.com/psychiatry-tms-therapy"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "TMS for Bipolar Depression in Edison, NJ",
          "item": "https://drriteshamin.com/psychiatry/tms-for-bipolar-depression"
        }
      ]
    }
  ]
}
SCHEMA;
include __DIR__ . '/../header.php';
?>

    <!-- Hero -->
    <section class="bihero" id="bi-hero">
        <div class="bihero-orb-1"></div>
        <div class="bihero-orb-2"></div>
        <div class="container mx-auto px-4 max-w-6xl relative z-10">
            <div class="max-w-3xl mx-auto text-center reveal">
                <span class="block font-sans text-sm font-semibold uppercase tracking-[2px] text-gold mb-4">Psychiatry &amp; Neuromodulation</span>
                <h1 class="text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">
                    TMS for <span class="text-gold-light">Bipolar Depression</span> in Edison, NJ
                </h1>
                <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
                <p class="text-lg text-white/75 max-w-xl mx-auto leading-relaxed">
                    Safely lifting the crushing weight of bipolar depression through targeted magnetic stimulation, carefully mapped to avoid triggering manic episodes.
                </p>
                <div class="flex flex-wrap justify-center gap-4 mt-10">
                    <a href="#consultation-form" class="btn btn-primary shadow-lg shadow-gold/20">Verify Insurance &amp; Book TMS Consultation</a>
                    <a href="#bipolar-brain" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all">Explore Therapy</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="py-14 md:py-20 bg-beige-dark" id="stats">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="bi-stats-row reveal">
                <div class="bi-stat"><div class="bi-stat-num">Bio</div><div class="bi-stat-label">Physical Treatment</div></div>
                <div class="bi-stat"><div class="bi-stat-num">Safe</div><div class="bi-stat-label">Low Mania Risk</div></div>
                <div class="bi-stat"><div class="bi-stat-num">Deep</div><div class="bi-stat-label">Cortical Reach</div></div>
                <div class="bi-stat"><div class="bi-stat-num">Adj.</div><div class="bi-stat-label">Adjunct Therapy</div></div>
            </div>
        </div>
    </section>

<?php
$ai_summary_eyebrow = 'Clinical Summary & Key Facts';
$ai_summary_title = 'Quick Clinical Answers: TMS for Bipolar Depression in Edison, NJ';
$ai_summary_answer = '<strong>TMS for Bipolar Depression in Edison, NJ</strong> is delivered by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> (ABPN Board-Certified) at our Edison and Kendall Park, NJ clinics. Advanced neuromodulation for the depressive phase of Bipolar Disorder in Edison, NJ. Safely lifting mood without triggering mania.';
$ai_summary_facts = [
    'Treatment Focus' => 'TMS for Bipolar Depression in Edison, NJ',
    'Regulatory Status' => 'Off-label / investigational TMS protocol (rTMS is FDA-cleared for MDD & OCD)',
    'Edison Office' => '35-37 Progress St, Suite AA5, Edison, NJ 08820',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'Procedure Type' => 'Non-Invasive Outpatient Neuromodulation',
    'Session & Course' => '20-minute daily sessions • No anesthesia or downtime',
    'Insurance Coverage' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Free Benefit Verification',
];
include dirname(__DIR__) . '/_ai-summary-partial.php';
?>


    <!-- SECTION 1: Bipolar Brain -->
    <div class="bi-condition" id="bipolar-brain">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>The Complexity of Bipolar Depression</h2>
                <p class="bi-condition-lead mx-auto">A fundamentally different neurological landscape than standard Major Depressive Disorder.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 1.1fr 0.9fr; align-items: center;">
                <div>
                    <p>Bipolar disorder relies on a delicate balance. Patients cycle between extreme highs (mania or hypomania) and crushing lows (depression). For many patients, the depressive phase is far longer, more frequent, and more treatment-resistant than the manic phase.</p>
                    <p>When in the depressive state, brain activity in the left prefrontal cortex dramatically drops, creating severe lethargy, anhedonia, and cognitive slowing. However, trying to "wake up" this area must be done with extreme precision to avoid overshooting into mania.</p>
                    <div class="bi-callout">
                        <p>Most patients with bipolar disorder spend up to 3x more time in the depressive phase than the manic phase, making effective depressive treatments critical for quality of life.</p>
                    </div>
                </div>
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/depression-brain-activity.png" alt="Brain mapping of bipolar depression" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: TMS Safety & Antidepressants -->
    <div class="bi-condition bg-beige-dark" id="tms-safety">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>A Controlled Ascent</h2>
                <p class="bi-condition-lead mx-auto">Why physical modulation is safer than systemic chemical flooding.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 0.9fr 1.1fr; align-items: center;">
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/tms-device-patient.png" alt="Patient receiving TMS therapy" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
                <div>
                    <p>Standard SSRI antidepressants are notoriously risky for bipolar patients. Because they systemically flood the brain with serotonin, they frequently trigger "affective switching"—throwing the patient violently from depression directly into a manic or hypomanic episode.</p>
                    <p>TMS is non-systemic. It uses focal magnetic pulses targeted only at the specific sluggish regions of the prefrontal cortex while the patient remains on their mood stabilizers. <a href="/psychiatry/tms-for-major-depression" class="text-gold underline">This localized approach</a> allows Dr. Amin to gently elevate the depression without destabilizing the patient's entire neurochemistry.</p>
                </div>
            </div>

            <div class="bi-how-grid reveal">
                <div class="bi-how-step">
                    <div class="bi-how-num">01</div>
                    <h4>Localized Activation</h4>
                    <p>Stimulating only the left DLPFC to lift depression without flooding limbic (mood) centers.</p>
                </div>
                <div class="bi-how-step">
                    <div class="bi-how-num">02</div>
                    <h4>Maintained Stability</h4>
                    <p>Patients continue to take their prescribed mood stabilizers (like Lithium or Lamictal) during TMS to ensure a "ceiling" remains on their mood.</p>
                </div>
                <div class="bi-how-step">
                    <div class="bi-how-num">03</div>
                    <h4>Close Monitoring</h4>
                    <p>As an expert psychiatrist, Dr. Amin monitors patients closely for any signs of hypomanic switching, allowing for instant protocol adjustments.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 3: Symptoms -->
    <div class="bi-condition" id="symptoms">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>Symptoms Relieved by TMS</h2>
                <p class="bi-condition-lead mx-auto">Targeting the unique presentation of the bipolar 'low'.</p>
            </div>

            <div class="reveal mt-8">
                <div class="bi-cards-grid">
                    <div class="bi-card">
                        <div class="bi-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                        <h4>Profound Lethargy</h4>
                        <p>Combating the "leaden paralysis" and extreme physical exhaustion that often characterize bipolar lows.</p>
                    </div>
                    <div class="bi-card">
                        <div class="bi-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 12l-4-4-4 4M12 8v8"/></svg></div>
                        <h4>Hypersomnia</h4>
                        <p>Helping patients who find themselves sleeping 12-14 hours a day to regulate their circadian rhythms and energy levels.</p>
                    </div>
                    <div class="bi-card">
                        <div class="bi-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                        <h4>Cognitive Slowing</h4>
                        <p>Lifting the intense brain fog and inability to concentrate or make decisions during the depressive phase.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Clinic Tour -->
    <section class="py-14 md:py-20 bg-beige-dark" id="clinic-tour">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="section-header center reveal mb-12">
                <span class="eyebrow">Your Comfort Matters</span>
                <h2 class="section-title text-midnight font-serif font-bold">Experience Our Healing Environment</h2>
                <p class="section-subtitle">Take a look at our state-of-the-art TMS treatment rooms designed for your relaxation.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch reveal delay-1">
                <div class="bi-image-wrapper is-fill shadow-lg">
                    <img src="/assets/images/clinic-img-4.jpg" alt="TMS Treatment Room at Dr. Ritesh Amin's Clinic" width="4032" height="3024" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bi-image-wrapper is-cover aspect-square shadow-sm">
                        <img src="/assets/images/clinic-img-3.jpg" alt="TMS Therapy Room" width="740" height="1600" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="bi-image-wrapper is-cover aspect-square shadow-sm">
                        <img src="/assets/images/clinic-img-1.jpg" alt="TMS Equipment" width="1024" height="768" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="bi-image-wrapper is-cover aspect-[2/1] col-span-2 shadow-sm">
                        <img src="/assets/images/clinic-img-2.jpg" alt="Relaxing Patient Experience" width="768" height="1024" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
            </div>
            
            <div class="max-w-3xl mx-auto text-center reveal mt-10">
                <p class="text-gray-600 leading-relaxed text-lg">During your daily sessions, you will relax in our comfortable treatment chair. You can watch TV, listen to music, read a book, or simply close your eyes. The treatment is completely non-invasive, and our dedicated team is always present to ensure your utmost comfort.</p>
            </div>
        </div>
    </section>
    <!-- Our Approach -->
    <section class="py-14 md:py-20 bg-white" id="approach">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="section-header center reveal mb-12">
                <span class="eyebrow">The Benefits of Non-Systemic Care</span>
                <h2 class="section-title text-midnight font-serif font-bold">Why the Right Provider Matters</h2>
                <p class="section-subtitle">Treating Bipolar Depression with TMS requires psychiatric expertise, not just a technician.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal delay-1">
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Comprehensive Drug Management</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">TMS for Bipolar must be an adjunct therapy. Dr. Amin manages your mood stabilizers and antipsychotics alongside your TMS to ensure a chemically safe environment.</p>
                </div>
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Deep TMS Options</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Utilizing advanced, modern coils allows for broader activation of the prefrontal cortex, which studies show to be highly effective for severe, rigid depressive episodes.</p>
                </div>
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Mitigating Side Effects</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Bipolar patients are incredibly vulnerable to medication side effects like weight gain and tremors. TMS relieves depression without adding a new medication to the mix.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Dr Amin -->
    <section class="py-14 md:py-20 bg-midnight" id="about-doctor">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-5/12 reveal shrink-0">
                    <div class="relative rounded-3xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-white/10 p-2 bg-[#0d1a2d]">
                        <img src="/assets/images/dr-ritesh-hero.webp" alt="Dr. Ritesh Amin" width="480" height="600" loading="lazy" class="w-full h-auto aspect-[4/5] object-cover rounded-2xl">
                    </div>
                </div>
                <div class="lg:w-7/12 reveal delay-1">
                    <span class="text-gold font-bold tracking-[2px] uppercase text-sm mb-4 block flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-gold block"></span>
                        Expertise in Interventional Psychiatry
                    </span>
                    <h2 class="text-[2rem] md:text-[2.5rem] leading-tight font-serif font-bold mb-6 text-white">Meet Dr. Ritesh Amin, MD</h2>
                    <h3 class="text-xl text-[#c1d9f8] mb-8 font-light border-b border-white/10 pb-6">Board Certified Psychiatrist</h3>
                    <p class="text-lg text-white/80 leading-relaxed mb-6">
                        Bipolar Depression requires a cautious, masterful hand. As an expert in Interventional Psychiatry, Dr. Amin uses TMS not as a blunt instrument, but as a precise tool to lift the depressive fog while strictly maintaining mood stability—giving bipolar patients an alternative when the standard drug-roulette fails.
                    </p>
                    <a href="/dr-ritesh-amin" class="inline-flex items-center text-gold font-semibold hover:text-white transition-colors gap-2">
                        Read Full Biography <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    
<?php include dirname(__DIR__) . '/_reviews-partial.php'; ?>

<?php
$form_eyebrow = 'Free Insurance Check & Scheduling';
$form_heading = 'Schedule Your TMS for Bipolar Depression in Edison, NJ Consultation';
$form_subtext = 'Verify your insurance coverage and book an evaluation with ABPN board-certified specialist Dr. Ritesh Amin, MD.';
include dirname(__DIR__) . '/_consultation-form-partial.php';
?>


    <!-- FAQ Section -->
    <section class="py-14 md:py-20 bg-white" id="faq">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="section-header center reveal mb-12">
                <span class="eyebrow">Frequently Asked Questions</span>
                <h2 class="section-title text-midnight font-serif font-bold">Treatment FAQs</h2>
            </div>
            <div class="bi-faq-accordion reveal delay-1 space-y-3">

                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Can TMS trigger mania in bipolar disorder?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            When administered correctly by a trained psychiatrist, TMS for bipolar depression uses specific protocols to safely lift depressive episodes while minimizing the risk of inducing hypomania or mania.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Do I need to stop my mood stabilizers during TMS?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            No. In fact, most patients continue their prescribed mood stabilizers (like Lithium or Lamictal) during TMS treatment to maintain a stable baseline while the TMS targets the depressive symptoms.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">How does TMS differ from standard antidepressants for bipolar disorder?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Standard antidepressants carry a known risk of triggering manic switching in bipolar patients. TMS is a localized, physical treatment that avoids introducing systemic chemicals, offering a safer profile for many bipolar patients.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Is TMS FDA-cleared for Bipolar Depression?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            While initially FDA-cleared for Major Depressive Disorder, advanced protocols are increasingly used off-label or under new clearances to safely treat the depressive phase of bipolar disorder with high efficacy.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">How quickly will I feel relief from bipolar depression with TMS?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Many patients notice a lifting of their depressive symptoms within 2 to 3 weeks of starting daily TMS sessions, with full benefits realized by the end of the 6-week course.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
        <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
            <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Safely Lift the Lows</span>
            <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">A Safer Path Out of Depression</h2>
            <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Discover how targeted magnetic stimulation can effectively treat bipolar depression without the systemic risks of traditional antidepressants.</p>
            <div class="flex flex-wrap justify-center gap-4 mt-2">
                <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg mt-2">Book Your Consultation Today</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-8 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
            </div>
            <p class="text-sm text-white/50 mt-6">Also explore our clinical guide on <a href="/blog/does-tms-therapy-work-for-bipolar-disorder" class="underline hover:text-white">Does TMS Therapy Work for Bipolar Disorder?</a>, <a href="/psychiatry/tms-for-major-depression" class="underline hover:text-white">TMS for Depression</a>, or <a href="/psychiatry/tms-for-generalized-anxiety" class="underline hover:text-white">TMS for Anxiety</a>.</p>
        </div>
    </section>


<!-- Our Service Areas Section -->
<section class="py-14 md:py-20 bg-beige" id="service-areas">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10 text-center">
            <span class="eyebrow text-gold font-sans text-sm font-semibold uppercase tracking-[2px] block mb-2">Areas We Serve</span>
            <h2 class="section-title text-midnight font-serif font-bold text-3xl md:text-4xl mb-4">Our Service Areas for TMS for Bipolar Depression</h2>
            <div class="w-16 h-1 bg-gold mb-6 mx-auto"></div>
            <p class="section-subtitle max-w-2xl mx-auto text-gray-600 leading-relaxed">
                Dr. Ritesh Amin provides specialized, evidence-based care for bipolar depression across Central New Jersey from our Kendall Park and Edison clinics. Select your community below to view local service and travel details:
            </p>
        </div>

        <!-- Interactive Service Areas Dropdown -->
        <div class="max-w-2xl mx-auto mb-12 reveal">
            <label for="service-location-select" class="block text-sm font-semibold text-midnight mb-2 text-center">
                Select Your Nearest Location:
            </label>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <select id="service-location-select" class="w-full bg-white border border-gold/40 rounded-xl px-4 py-3.5 text-midnight text-sm font-medium focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 appearance-none cursor-pointer pr-10 shadow-sm" onchange="if(this.value) window.location.href=this.value;">
                        <option value="">-- Choose a Service Location --</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-kendall-park-nj">TMS for Bipolar Depression in Kendall Park, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-monmouth-junction-nj">TMS for Bipolar Depression near Monmouth Junction, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-franklin-park-nj">TMS for Bipolar Depression near Franklin Park, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-north-brunswick-nj">TMS for Bipolar Depression near North Brunswick, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-south-brunswick-nj">TMS for Bipolar Depression near South Brunswick, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-princeton-nj">TMS for Bipolar Depression near Princeton, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-princeton-junction-nj">TMS for Bipolar Depression near Princeton Junction, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-plainsboro-nj">TMS for Bipolar Depression near Plainsboro, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-dayton-nj">TMS for Bipolar Depression near Dayton, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-kingston-nj">TMS for Bipolar Depression near Kingston, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-rocky-hill-nj">TMS for Bipolar Depression near Rocky Hill, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-milltown-nj">TMS for Bipolar Depression near Milltown, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-east-brunswick-nj">TMS for Bipolar Depression near East Brunswick, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-somerset-nj">TMS for Bipolar Depression near Somerset, NJ</option>
                        <option value="/psychiatry/tms-for-bipolar-depression-new-brunswick-nj">TMS for Bipolar Depression near New Brunswick, NJ</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-gold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <button onclick="var s = document.getElementById('service-location-select'); if(s.value) window.location.href=s.value;" class="btn btn-primary py-3.5 px-6 text-sm shrink-0 font-semibold shadow-md flex items-center justify-center gap-2">
                    <span>Visit Page</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </div>

        <!-- Rich Anchor Text Links Grid for All 15 Areas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 reveal">
            <a href="/psychiatry/tms-for-bipolar-depression-kendall-park-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression in Kendall Park</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; In-Town Clinic Location (0-3 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-monmouth-junction-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Monmouth Junction</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 3 miles (5-7 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-franklin-park-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Franklin Park</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 2 miles (3-5 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-north-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near North Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 4-5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-south-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near South Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Local Township (2-8 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-princeton-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Princeton</span>
                        <span class="block text-xs text-gray-500">Mercer County &middot; Approx. 7 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-princeton-junction-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Princeton Junction</span>
                        <span class="block text-xs text-gray-500">Mercer County &middot; Approx. 6-7 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-plainsboro-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Plainsboro</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-dayton-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Dayton</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 3-4 miles (5-8 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-kingston-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Kingston</span>
                        <span class="block text-xs text-gray-500">Middlesex / Somerset County &middot; Approx. 2 miles (3-5 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-rocky-hill-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Rocky Hill</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 4-5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-milltown-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Milltown</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 7-8 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-east-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near East Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 8-10 miles (15-18 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-somerset-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near Somerset</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 5-7 miles (10-12 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/psychiatry/tms-for-bipolar-depression-new-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Bipolar Depression near New Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 6 miles (10-12 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>
</section>

<?php
$page_sources = [
    'https://www.nimh.nih.gov/health/topics/bipolar-disorder' => 'National Institute of Mental Health: Bipolar Disorder',
    'https://medlineplus.gov/bipolardisorder.html' => 'MedlinePlus: Bipolar Disorder',
    'https://www.nimh.nih.gov/health/topics/brain-stimulation-therapies/brain-stimulation-therapies' => 'National Institute of Mental Health: Brain Stimulation Therapies',
];
include __DIR__ . '/../_sources-partial.php';
?>
<?php include __DIR__ . '/../footer.php'; ?>
