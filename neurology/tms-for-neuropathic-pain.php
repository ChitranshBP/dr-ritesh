<?php
$page_title = 'TMS Therapy for Neuropathic Pain in NJ | Dr. Ritesh Amin, MD';
$page_desc = 'What research shows about TMS for neuropathic pain, which uses are FDA-cleared and which are still being studied. Dr. Ritesh Amin, Edison NJ. 732-379-1797.';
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
      "@id": "https://drriteshamin.com/neurology/tms-for-neuropathic-pain#webpage",
      "url": "https://drriteshamin.com/neurology/tms-for-neuropathic-pain",
      "name": "TMS Therapy for Neuropathic Pain | Dr. Ritesh Amin – Edison, NJ",
      "description": "Investigational, physician-evaluated TMS support for Huntington's Disease in New Jersey (rTMS is FDA-cleared for MDD and OCD).",
      "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "TMS for Centralized Pain Syndromes in Edison, NJ",
        "procedureType": "NoninvasiveProcedure",
        "description": "Investigational, physician-evaluated TMS support for Huntington's Disease in New Jersey (rTMS is FDA-cleared for MDD and OCD).",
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
        "@id": "https://drriteshamin.com/#clinic"
      },
      "about": {
        "@type": "Place",
        "name": "Edison, NJ & Central New Jersey"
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
          "name": "TMS for Centralized Pain Syndromes in Edison, NJ",
          "item": "https://drriteshamin.com/neurology/tms-for-neuropathic-pain"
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
                <span class="block font-sans text-sm font-semibold uppercase tracking-[2px] text-gold mb-4">Neurology &amp; Brain Stimulation</span>
                <h1 class="text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">
                    TMS for Centralized <span class="text-gold-light">Pain Syndromes</span> in Edison, NJ
                </h1>
                <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
                <p class="text-lg text-white/75 max-w-xl mx-auto leading-relaxed">
                    Addressing chronic pain at its source—the brain. Advanced neuromodulation to 'rewire' hyperactive pain networks for conditions like Fibromyalgia, CRPS, and Neuropathy.
                </p>
                <div class="flex flex-wrap justify-center gap-4 mt-10">
                    <a href="#consultation-form" class="btn btn-primary shadow-lg shadow-gold/20">Verify Insurance &amp; Book TMS Consultation</a>
                    <a href="#fibromyalgia" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all">Explore Pain Therapy</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="py-14 md:py-20 bg-beige-dark" id="stats">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="bi-stats-row reveal">
                <div class="bi-stat"><div class="bi-stat-num">Non-OP</div><div class="bi-stat-label">Non-Opioid Therapy</div></div>
                <div class="bi-stat"><div class="bi-stat-num">CNS</div><div class="bi-stat-label">Central System Focus</div></div>
                <div class="bi-stat"><div class="bi-stat-num">Dual</div><div class="bi-stat-label">Pain &amp; Mood Relief</div></div>
                <div class="bi-stat"><div class="bi-stat-num">Local</div><div class="bi-stat-label">Non-Systemic Profile</div></div>
            </div>
        </div>
    </section>

<?php
$ai_summary_eyebrow = 'Clinical Summary & Key Facts';
$ai_summary_title = 'Quick Clinical Answers: TMS for Centralized Pain Syndromes in Edison, NJ';
$ai_summary_answer = '<strong>TMS for Centralized Pain Syndromes in Edison, NJ</strong> is delivered by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> (ABPN Board-Certified) at our Edison and Kendall Park, NJ clinics. Physician-evaluated, investigational TMS support for Huntington\'s Disease symptoms alongside standard neurological care (rTMS is FDA-cleared for MDD and OCD).';
$ai_summary_facts = [
    'Treatment Focus' => 'TMS for Centralized Pain Syndromes in Edison, NJ',
    'Regulatory Status' => 'Off-label / investigational TMS protocol (rTMS is FDA-cleared for MDD & OCD)',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'Procedure Type' => 'Non-Invasive Outpatient Neuromodulation',
    'Session & Course' => '20-minute daily sessions • No anesthesia or downtime',
    'Insurance Coverage' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Free Benefit Verification',
];
include dirname(__DIR__) . '/_ai-summary-partial.php';
?>


    <!-- SECTION 1: Fibromyalgia -->
    <div class="bi-condition" id="fibromyalgia">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Fibromyalgia Syndrome (FMS)</h2>
                <p class="bi-condition-lead mx-auto">Addressing widespread musculoskeletal pain by targeting central sensitization.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 1.1fr 0.9fr; align-items: center;">
                <div>
                    <p>Fibromyalgia is now understood primarily as a disorder of **central sensitization**. This means the brain and spinal cord amplify pain signals, turning what should be a normal sensation into widespread, chronic pain. Patients often suffer from severe fatigue, "fibro fog," and poor sleep as a result.</p>
                    <p>TMS offers a way to directly influence this central amplification. By applying high-frequency magnetic pulses to the Primary Motor Cortex (M1), TMS stimulates descending pain inhibitory pathways in the spinal cord, effectively "dialing down" the volume of the pain signals traversing the body.</p>
                    <div class="bi-callout">
                        <p>Clinical studies show that M1 stimulation can provide significant, long-lasting relief from total body pain associated with Fibromyalgia, improving overall quality of life.</p>
                    </div>
                </div>
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/fibromyalgia-pain.png" alt="Patient seeking relief from fibromyalgia total body pain" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
            </div>

            <div class="reveal mt-12">
                <h3>Fibromyalgia Symptoms Addressed:</h3>
                <div class="bi-cards-grid">
                    <div class="bi-card">
                        <div class="bi-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
                        <h4>Widespread Pain</h4>
                        <p>Dialing back the hyper-reactivity of the central nervous system to reduce ongoing body aches.</p>
                    </div>
                    <div class="bi-card">
                        <div class="bi-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
                        <h4>Fibro Fog</h4>
                        <p>Improving executive function and mental clarity often clouded by chronic pain and poor sleep.</p>
                    </div>
                    <div class="bi-card">
                        <div class="bi-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
                        <h4>Chronic Fatigue</h4>
                        <p>Increasing energy levels indirectly as the exhausting burden of managing chronic pain is lifted.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: Neuropathy -->
    <div class="bi-condition bg-beige-dark" id="neuropathy">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Peripheral Neuropathic Pain</h2>
                <p class="bi-condition-lead mx-auto">When nerve damage sends continuous pain "static," TMS offers central relief.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 0.9fr 1.1fr; align-items: center;">
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/neuropathic-pain-nerve.png" alt="Illustration of inflamed peripheral nerve transitioning to central pain" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
                <div>
                    <p>Neuropathic pain originates from damaged peripheral nerves (such as in diabetic neuropathy, post-herpetic neuralgia, or spinal cord injury). However, over time, the brain "learns" this pain, creating persistent, agonizing sensations—like burning or electric shocks—even if the initial injury has healed.</p>
                    <p>While medications like Gabapentin attempt to dull the nerves systemically, bringing sedation and weight gain, TMS targets the brain's <strong>Pain Matrix</strong> (the thalamus, insula, and somatosensory cortex) via the Motor Cortex. This top-down neuromodulation interrupts the entrenched pain loops, providing relief without oral-medication systemic side effects.</p>
                </div>
            </div>

            <div class="bi-how-grid reveal">
                <div class="bi-how-step">
                    <div class="bi-how-num">01</div>
                    <h4>Mapping the Pain</h4>
                    <p>Precise mapping of the Motor Cortex ensures stimulation corresponds to the specific area of the body experiencing pain.</p>
                </div>
                <div class="bi-how-step">
                    <div class="bi-how-num">02</div>
                    <h4>Cortical Stimulation</h4>
                    <p>Magnetic pulses induce electrical currents that activate descending, pain-blocking neurotransmitter systems.</p>
                </div>
                <div class="bi-how-step">
                    <div class="bi-how-num">03</div>
                    <h4>Sustained Relief</h4>
                    <p>Repeated sessions induce neuroplastic changes, encouraging the brain to "forget" the chronic pain signal.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 3: CRPS -->
    <div class="bi-condition" id="crps">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Complex Regional Pain Syndrome (CRPS)</h2>
                <p class="bi-condition-lead mx-auto">A non-invasive alternative for one of the most agonizing neuropathic conditions.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 1.1fr 0.9fr; align-items: center;">
                <div>
                    <p>Complex Regional Pain Syndrome (CRPS) is a severe, debilitating condition usually affecting one limb after an injury. It involves profound autonomic dysfunction and extreme hyperalgesia (sensitivity to pain). Traditional treatment often involves heavy narcotics, nerve blocks, or surgically implanted spinal cord stimulators.</p>
                    <p>TMS offers a <strong>completely non-invasive alternative</strong> to spinal surgery. By applying high-frequency stimulation to the motor cortex representing the affected limb, TMS can modulate both the sensory pain pathways and the autonomic dysregulation driving the disorder. It is an excellent option for patients who are poor surgical candidates or wish to avoid implanted hardware.</p>
                </div>
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/crps-pain.png" alt="Patient with CRPS preparing for non-invasive TMS therapy" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
            </div>

            <div class="reveal mt-12">
                <table class="bi-table">
                    <thead><tr><th>Feature</th><th>Surgical Neurostimulator (SCS)</th><th>TMS Therapy</th></tr></thead>
                    <tbody>
                        <tr><td>Invasiveness</td><td>Surgical implantation into the spine.</td><td><strong>Completely non-invasive.</strong></td></tr>
                        <tr><td>Hardware</td><td>Requires internal battery and leads.</td><td>None. Delivered externally.</td></tr>
                        <tr><td>Target</td><td>Spinal cord dorsal columns.</td><td>The brain's central Pain Matrix.</td></tr>
                        <tr><td>Recovery</td><td>Surgical recovery required.</td><td>Zero downtime. Drive home same-day.</td></tr>
                    </tbody>
                </table>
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
                <span class="eyebrow">A Holistic Pain Strategy</span>
                <h2 class="section-title text-midnight font-serif font-bold">Treating Pain &amp; Mood Synergistically</h2>
                <p class="section-subtitle">Chronic pain and depression share the exact same neural pathways. We treat both.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal delay-1">
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Dual-Target Protocols</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">When necessary, we can stimulate the Motor Cortex (M1) for direct pain relief, and the Prefrontal Cortex (DLPFC) to address the debilitating anxiety and depression caused by living with chronic pain.</p>
                </div>
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Motor Threshold Precision</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">We find your exact "motor threshold"—the precise magnetic intensity needed to activate your neurons—ensuring the treatment is both effective and comfortable.</p>
                </div>
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Opioid Sparing</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">The ultimate goal of our TMS pain protocol is to provide enough central relief that patients can safely taper down their reliance on heavy opioid medications and gabapentinoids.</p>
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
                        Specialist in Neuropsychiatry &amp; Pain
                    </span>
                    <h2 class="text-[2rem] md:text-[2.5rem] leading-tight font-serif font-bold mb-6 text-white">Meet Dr. Ritesh Amin, MD</h2>
                    <h3 class="text-xl text-[#c1d9f8] mb-8 font-light border-b border-white/10 pb-6">Board Certified Psychiatrist &amp; TMS Specialist</h3>
                    <p class="text-lg text-white/80 leading-relaxed mb-6">
                        Dr. Amin recognizes that severe chronic pain is not just a physical sensation; it deteriorates a patient's entire emotional and mental well-being. By utilizing "off-label" TMS protocols supported by European and emerging US research, he offers hope to patients who have exhausted traditional pain management routes.
                    </p>
                    <a href="/dr-ritesh-amin" class="inline-flex items-center text-gold font-semibold hover:text-white transition-colors gap-2">
                        Read Full Biography <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

        
<?php include dirname(__DIR__) . '/_reviews-partial.php'; ?>

<?php
$form_eyebrow = 'Free Insurance Check & Scheduling';
$form_heading = 'Schedule Your TMS for Centralized Pain Syndromes in Edison, NJ Consultation';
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
                        <h3 class="text-lg font-bold text-midnight font-serif">How does TMS relieve chronic nerve pain?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Neuropathic pain is caused by damaged nerves sending continuous pain signals. TMS targets the motor cortex to suppress these pain signals and trigger the brain's natural pain-relieving neurotransmitters.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Can TMS treat diabetic neuropathy?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Yes, TMS is highly effective at reducing the burning, tingling, and sharp pain associated with peripheral neuropathies, including diabetic neuropathy and chemotherapy-induced neuropathy.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Is TMS better than gabapentin or opioids for nerve pain?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            TMS is a non-systemic, non-addictive alternative. It avoids the severe side effects of Gabapentin (brain fog, weight gain) and the dangerous dependency risks associated with opioids.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Where is the magnetic coil placed for pain treatment?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Unlike depression treatment (which targets the prefrontal cortex), TMS for neuropathic pain specifically targets the primary motor cortex (M1), which is deeply connected to pain processing networks.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">How many treatments are required to feel pain relief?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Patients typically require an acute phase of 10 to 15 daily sessions to initiate pain relief, often followed by a tapered maintenance schedule to keep the pain at bay over the long term.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-14 md:py-20 bg-beige-dark" id="get-evaluated">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bi-cta-card reveal">
                <div class="relative z-10">
                    <span class="block font-sans text-sm font-semibold uppercase tracking-[2px] text-gold-light mb-3">Break the Pain Cycle</span>
                    <h2 class="text-3xl md:text-4xl font-serif text-white mb-3 leading-tight">Living with Unrelenting Pain?</h2>
                    <p class="text-white/60 text-sm leading-relaxed max-w-md mb-0">If medications and conservative therapies haven't relieved your chronic pain, it's time to explore cortical neuromodulation with Dr. Amin.</p>
                </div>
                <div class="relative z-10 flex flex-col items-center gap-4">
                    <a href="#consultation-form" class="btn btn-primary py-4 px-8 text-base shadow-[0_8px_24px_rgba(37,111,168,0.4)]">
                        Schedule Evaluation
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5 ml-2 inline-block" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="tel:+17323791797" class="btn-call-solid py-3.5 px-7 text-sm bi-cta-card-call-added"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
        <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
            <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Reclaim Your Life</span>
            <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Target Pain at its Source</h2>
            <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Non-invasive. Non-systemic. Discover how TMS can 'rewire' your brain's pain matrix.</p>
            <div class="flex flex-wrap justify-center gap-4 mt-2">
                <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg mt-2">Book Your Consultation Today</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-8 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
            </div>
            <p class="text-sm text-white/50 mt-6">Also explore <a href="/neurology/tms-for-fibromyalgia" class="underline hover:text-white">TMS for Fibromyalgia</a> and <a href="/neurology/tms-for-migraine" class="underline hover:text-white">TMS for Migraines</a>.
        </div>
    </section>


<!-- Our Service Areas Section -->
<section class="py-14 md:py-20 bg-beige" id="service-areas">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10 text-center">
            <span class="eyebrow text-gold font-sans text-sm font-semibold uppercase tracking-[2px] block mb-2">Areas We Serve</span>
            <h2 class="section-title text-midnight font-serif font-bold text-3xl md:text-4xl mb-4">Our Service Areas for TMS for Neuropathic Pain</h2>
            <div class="w-16 h-1 bg-gold mb-6 mx-auto"></div>
            <p class="section-subtitle max-w-2xl mx-auto text-gray-600 leading-relaxed">
                Dr. Ritesh Amin provides specialized, evidence-based care for neuropathic pain, crps & nerve damage across Central New Jersey from our Kendall Park and Edison clinics. Select your community below to view local service and travel details:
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
                        <option value="/neurology/tms-for-neuropathic-pain-kendall-park-nj">TMS for Neuropathic Pain in Kendall Park, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-monmouth-junction-nj">TMS for Neuropathic Pain near Monmouth Junction, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-franklin-park-nj">TMS for Neuropathic Pain near Franklin Park, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-north-brunswick-nj">TMS for Neuropathic Pain near North Brunswick, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-south-brunswick-nj">TMS for Neuropathic Pain near South Brunswick, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-princeton-nj">TMS for Neuropathic Pain near Princeton, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-princeton-junction-nj">TMS for Neuropathic Pain near Princeton Junction, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-plainsboro-nj">TMS for Neuropathic Pain near Plainsboro, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-dayton-nj">TMS for Neuropathic Pain near Dayton, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-kingston-nj">TMS for Neuropathic Pain near Kingston, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-rocky-hill-nj">TMS for Neuropathic Pain near Rocky Hill, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-milltown-nj">TMS for Neuropathic Pain near Milltown, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-east-brunswick-nj">TMS for Neuropathic Pain near East Brunswick, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-somerset-nj">TMS for Neuropathic Pain near Somerset, NJ</option>
                        <option value="/neurology/tms-for-neuropathic-pain-new-brunswick-nj">TMS for Neuropathic Pain near New Brunswick, NJ</option>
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
            <a href="/neurology/tms-for-neuropathic-pain-kendall-park-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain in Kendall Park</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; In-Town Clinic Location (0-3 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-monmouth-junction-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Monmouth Junction</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 3 miles (5-7 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-franklin-park-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Franklin Park</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 2 miles (3-5 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-north-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near North Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 4-5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-south-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near South Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Local Township (2-8 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-princeton-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Princeton</span>
                        <span class="block text-xs text-gray-500">Mercer County &middot; Approx. 7 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-princeton-junction-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Princeton Junction</span>
                        <span class="block text-xs text-gray-500">Mercer County &middot; Approx. 6-7 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-plainsboro-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Plainsboro</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-dayton-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Dayton</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 3-4 miles (5-8 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-kingston-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Kingston</span>
                        <span class="block text-xs text-gray-500">Middlesex / Somerset County &middot; Approx. 2 miles (3-5 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-rocky-hill-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Rocky Hill</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 4-5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-milltown-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Milltown</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 7-8 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-east-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near East Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 8-10 miles (15-18 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-somerset-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near Somerset</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 5-7 miles (10-12 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-neuropathic-pain-new-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Neuropathic Pain near New Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 6 miles (10-12 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>
</section>

<section class="py-12 bg-beige" id="related-care" aria-label="Related care">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-2xl font-serif text-midnight font-bold mb-4">Related Care at Our NJ Clinics</h2>
        <ul class="grid sm:grid-cols-2 gap-3 text-base">
            <li><a href="/neuropathy-treatment-kendall-park-nj" class="text-gold font-semibold hover:underline">Neuropathy care in Kendall Park</a></li>
            <li><a href="/conditions" class="text-gold font-semibold hover:underline">All conditions we treat</a></li>
        </ul>
    </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>
