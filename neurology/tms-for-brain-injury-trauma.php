<?php
$page_title = 'TMS Therapy for Brain Injury in Edison, NJ | Dr. Ritesh Amin';
$page_desc = 'What research shows about TMS for brain injury, which uses are FDA-cleared and which are still being studied. Dr. Amin, Edison NJ. Call 732-379-1797.';
$body_class = 'bg-beige font-sans';
$extra_css = '    .section-header.center { margin-bottom: 3rem; }
    .section-header .section-subtitle { margin-bottom: 0; }
    .bi-faq-header { background: none; border: 0; appearance: none; -webkit-appearance: none; font: inherit; color: inherit; }
    /* ══════════════════════════════════════════
       BRAIN INJURY & TRAUMA PAGE
       ══════════════════════════════════════════ */

    /* ── Hero ── */
    .bihero {
        position: relative;
        padding: 10rem 0 5rem;
        background: var(--color-midnight);
        overflow: hidden;
    }
    .bihero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px);
        background-size: 30px 30px;
        pointer-events: none;
    }
    .bihero::after {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%);
    }
    .bihero-orb-1 {
        position: absolute; top: -30%; right: -8%;
        width: 550px; height: 550px;
        background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%);
        border-radius: 50%; pointer-events: none;
    }
    .bihero-orb-2 {
        position: absolute; bottom: -35%; left: -6%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%);
        border-radius: 50%; pointer-events: none;
    }

    @keyframes bi-fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ── Testimonial Styles (Adapted from reviews.php) ── */
    .review-card {
        background: #fff;
        border-radius: 1rem;
        padding: 2rem;
        border: 1px solid rgba(37,111,168,0.06);
        box-shadow: 0 4px 20px rgba(11,25,44,0.04);
        transition: all 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .review-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(11,25,44,0.08);
        border-color: rgba(37,111,168,0.15);
    }
    .review-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, var(--color-gold), var(--color-gold-light), transparent);
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    .review-card:hover::before { opacity: 1; }
    .review-card.featured {
        background: var(--color-midnight);
        border-color: rgba(37,111,168,0.25);
    }
    .review-card.featured::before { opacity: 1; }
    .review-card.featured .review-name { color: #fff; }
    .review-card.featured .review-condition { color: rgba(255,255,255,0.45); }
    .review-card.featured .review-text { color: rgba(255,255,255,0.70); }
    .review-card.featured .review-stars { color: var(--color-gold-light); }
    .review-card.featured .review-avatar {
        background: rgba(37,111,168,0.25);
        border-color: rgba(37,111,168,0.4);
        color: var(--color-gold-light);
    }
    .review-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; }
    .review-avatar {
        width: 46px; height: 46px; min-width: 46px; border-radius: 50%;
        background: rgba(37,111,168,0.08); border: 2px solid rgba(37,111,168,0.15);
        color: var(--color-gold); display: flex; align-items: center; justify-content: center;
        font-family: var(--font-serif); font-weight: 700; font-size: 1.15rem;
    }
    .review-name { font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-midnight); margin: 0 0 0.15rem; font-weight: 700; }
    .review-condition { font-size: 0.8rem; color: rgba(11,25,44,0.6); display: block; font-weight: 500; }
    .review-stars { color: var(--color-gold); font-size: 1.1rem; letter-spacing: 2px; margin-left: auto; }
    .review-text { font-size: 0.95rem; color: #4b5563; line-height: 1.7; margin-bottom: 1.5rem; position: relative; z-index: 1; }
    .review-quote-icon {
        font-family: var(--font-serif); font-size: 3.5rem; color: rgba(37,111,168,0.08);
        position: absolute; top: -1.75rem; left: -0.5rem; z-index: -1; line-height: 1;
    }
    .review-verified {
        display: flex; align-items: center; gap: 0.35rem; font-size: 0.7rem; font-weight: 500; color: #22c55e;
    }
    .review-verified svg { width: 14px; height: 14px; }

    /* ── Condition Section ── */
    .bi-condition {
        position: relative;
        padding: 5rem 0;
    }
    .bi-condition:nth-child(even) { background: transparent; }
    .bi-condition:nth-child(odd) { background: transparent; }


    .bi-condition h2 {
        font-family: var(--font-serif);
        font-size: clamp(1.75rem, 3.2vw, 2.5rem);
        font-weight: 600;
        color: var(--color-midnight);
        margin-bottom: 1rem;
        line-height: 1.25;
    }
    .bi-condition .bi-condition-lead {
        font-size: 1.1rem;
        line-height: 1.7;
        color: var(--color-midnight-light);
        max-width: 650px;
         margin: 0 auto 3rem; }
    .bi-condition p {
        font-size: 0.95rem;
        line-height: 1.8;
        color: var(--color-text-light);
        margin-bottom: 1.25rem;
    }
    .bi-condition p:not(.bi-condition-lead):last-child { margin-bottom: 0; }
    .bi-condition a {
        color: var(--color-gold);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    /* ── Symptom / Benefit Cards ── */
    .bi-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-top: 0; align-items: stretch; }
    .bi-card {
        background: #fff;
        border: 1px solid rgba(37,111,168,0.08);
        border-radius: 1rem;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }
    .bi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(11,25,44,0.05);
        border-color: rgba(37,111,168,0.18);
    }
    .bi-card-icon {
        width: 2.75rem;
        height: 2.75rem;
        background: rgba(37,111,168,0.07);
        border: 1px solid rgba(37,111,168,0.15);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-gold);
        margin-bottom: 0.85rem;
    }
    .bi-card-icon svg {
        width: 1.15rem; height: 1.15rem;
    }
    .bi-card h4 {
        font-family: var(--font-sans);
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--color-midnight);
        margin: 0 0 0.35rem;
    }
    .bi-card p {
        font-size: 0.82rem;
        line-height: 1.6;
        color: var(--color-text-light);
        margin: 0;
    }

    /* ── Stats Row ── */
    .bi-stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        max-width: none;
         align-items: stretch; }
    .bi-stat {
        text-align: center;
        padding: 2rem 1rem;
        background: #fff;
        border: 1px solid rgba(37,111,168,0.08);
        border-radius: 1rem;
        transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center; min-height: 9rem; }
    .bi-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(11,25,44,0.05);
    }
    .bi-stat-num {
        font-family: var(--font-serif);
        font-size: clamp(1.6rem, 2.4vw, 2.5rem);
        font-weight: 700;
        color: var(--color-gold);
        line-height: 1.1;
        margin-bottom: 0.6rem; white-space: nowrap; }
    .bi-stat-label {
        font-family: var(--font-sans);
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--color-text-light);
    }

    /* ── TMS How-it-works row ── */
    .bi-how-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin: 3.5rem 0 0; align-items: stretch; }
    .bi-how-step {
        background: var(--color-midnight);
        border-radius: 1rem;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    .bi-how-step::before {
        content: "";
        position: absolute;
        top: 0; left: 1.5rem; right: 1.5rem;
        height: 2px;
        background: linear-gradient(90deg, var(--color-gold), transparent);
        border-radius: 1px;
    }
    .bi-how-num {
        font-family: var(--font-serif);
        font-size: 2rem;
        font-weight: 700;
        color: rgba(93,173,238,0.45);
        margin-bottom: 0.75rem;
        line-height: 1;
    }
    .bi-how-step h4 {
        font-family: var(--font-sans);
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
        margin: 0 0 0.5rem;
    }
    .bi-how-step p {
        font-size: 0.85rem;
        line-height: 1.6;
        color: rgba(255,255,255,0.55);
        margin: 0;
    }

    /* ── Highlight Callout ── */
    .bi-callout {
        background: rgba(37,111,168,0.04);
        border-left: 3px solid var(--color-gold);
        padding: 1.25rem 1.5rem;
        border-radius: 0 14px 14px 0;
        margin: 1.75rem 0 0;
    }
    .bi-callout p {
        color: var(--color-midnight);
        font-weight: 500;
        margin: 0 !important;
        font-size: 0.95rem;
    }

    /* ── Split layout ── */
    .bi-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3.5rem;
        align-items: start;
    }
    .bi-split-full {
        grid-column: 1 / -1;
    }

    .bi-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 0;
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(11,25,44,0.05);
        border: 1px solid rgba(11,25,44,0.05);
    }
    .bi-table th {
        background: var(--color-midnight);
        color: white;
        font-weight: 500;
        text-align: left;
        padding: 1.1rem 1.5rem;
        font-size: 0.9rem;
        letter-spacing: 0.04em;
        text-transform: uppercase; vertical-align: middle; }
    .bi-table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(11,25,44,0.05);
        color: var(--color-text);
        vertical-align: top;
    }
    .bi-table tr:last-child td { border-bottom: none; }
    .bi-table td:first-child { 
        font-weight: 600; 
        color: var(--color-midnight); 
        width: 40%;
    }

    /* ── Image Wrappers ── */
    .bi-image-wrapper {
        position: relative;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(11,25,44,0.1);
    }
    .bi-image-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.7s ease;
    }
    .bi-image-wrapper:hover img {
        transform: scale(1.05);
    }
    .bi-image-wrapper::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 1.5rem;
        border: 2px solid rgba(255,255,255,0.1);
        pointer-events: none;
    }
    .bi-image-wrapper.is-cover img { height: 100%; object-fit: cover; }
    .bi-image-wrapper.is-fill { height: 100%; min-height: 100%; }
    .bi-image-wrapper.is-fill img { height: 100%; object-fit: cover; }

    /* ── CTA Card ── */
    .bi-cta-card {
        background: var(--color-midnight);
        border-radius: 2rem;
        padding: 3.5rem;
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 3rem;
        align-items: center;
    }
    .bi-cta-card::before {
        content: "";
        position: absolute;
        top: -80px; right: -80px;
        width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(37,111,168,0.18) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .bi-cta-card::after {
        content: "";
        position: absolute;
        top: 0; left: 2rem; right: 2rem;
        height: 2px;
        background: linear-gradient(90deg, var(--color-gold), var(--color-gold-light), transparent);
        border-radius: 1px;
    }

    /* ── Responsive ── */
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; }
        .bi-cards-grid { grid-template-columns: repeat(2, 1fr); }
        .bi-how-grid { grid-template-columns: 1fr; }
        .bi-stats-row { grid-template-columns: repeat(2, 1fr); }
        .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; }
    }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bi-how-grid { margin-top: 2.5rem; }
        .bihero { padding: 8rem 0 3rem; }
        .bi-cards-grid { grid-template-columns: 1fr; }
        .bi-stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
        .bi-stat { padding: 1.25rem 0.75rem; }
        .bi-stat-num { font-size: 2rem; }
        .bi-cta-card { grid-template-columns: 1fr; padding: 2rem; text-align: center; }
        .bi-condition h2 { font-size: 1.75rem; }
        .bi-image-wrapper { margin: 1rem 0; border-radius: 1rem; }
    }
';
$page_schema_json = <<<'SCHEMA'
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://drriteshamin.com/neurology/tms-for-brain-injury-trauma#webpage",
      "url": "https://drriteshamin.com/neurology/tms-for-brain-injury-trauma",
      "name": "TMS for Brain Injury & Trauma | Dr. Ritesh Amin – Edison, NJ",
      "description": "Advanced TMS therapy for brain injuries and trauma in Edison, NJ. Treating Traumatic Brain Injury (TBI), concussions, post-concussion syndrome, and head trauma with precision neuromodulation.",
      "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "TMS for Brain Injury & Trauma in Edison, NJ",
        "procedureType": "NoninvasiveProcedure",
        "description": "Advanced TMS therapy for brain injuries and trauma in Edison, NJ. Treating Traumatic Brain Injury (TBI), concussions, post-concussion syndrome, and head trauma with precision neuromodulation.",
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
          "name": "TMS for Brain Injury & Trauma in Edison, NJ",
          "item": "https://drriteshamin.com/neurology/tms-for-brain-injury-trauma"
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
                <span class="block font-sans text-sm font-semibold uppercase tracking-[2px] text-gold mb-4">Neurology & Brain Stimulation</span>
                <h1 class="text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">
                    TMS for Brain Injury <span class="text-gold-light">& Trauma</span> in Edison, NJ
                </h1>
                <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
                <p class="text-lg text-white/75 max-w-xl mx-auto leading-relaxed">
                    Harnessing precision neuromodulation to promote recovery, restore neural function, and accelerate healing after brain injuries and trauma.
                </p>
                <div class="flex flex-wrap justify-center gap-4 mt-10">
                    <a href="#consultation-form" class="btn btn-primary shadow-lg shadow-gold/20">Verify Insurance &amp; Book TMS Consultation</a>
                    <a href="#tbi" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all">Explore Conditions</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="py-14 md:py-20 bg-beige-dark" id="stats">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="bi-stats-row reveal">
                <div class="bi-stat">
                    <div class="bi-stat-num">2.8M</div>
                    <div class="bi-stat-label">TBIs Annually in the US</div>
                </div>
                <div class="bi-stat">
                    <div class="bi-stat-num">30%</div>
                    <div class="bi-stat-label">Experience Persistent Symptoms</div>
                </div>
                <div class="bi-stat">
                    <div class="bi-stat-num">FDA</div>
                    <div class="bi-stat-label">Cleared Technology</div>
                </div>
                <div class="bi-stat">
                    <div class="bi-stat-num">0</div>
                    <div class="bi-stat-label">Systemic Side Effects</div>
                </div>
            </div>
        </div>
    </section>

<?php
$ai_summary_eyebrow = 'Clinical Summary & Key Facts';
$ai_summary_title = 'Quick Clinical Answers: TMS for Brain Injury & Trauma in Edison, NJ';
$ai_summary_answer = '<strong>TMS for Brain Injury & Trauma in Edison, NJ</strong> is delivered by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> (ABPN Board-Certified) at our Edison and Kendall Park, NJ clinics. Advanced TMS therapy for brain injuries and trauma in Edison, NJ. Treating Traumatic Brain Injury (TBI), concussions, post-concussion syndrome, and head trauma with precision neuromodulation.';
$ai_summary_facts = [
    'Treatment Focus' => 'TMS for Brain Injury & Trauma in Edison, NJ',
    'Regulatory Status' => 'Off-label / investigational TMS protocol (rTMS is FDA-cleared for MDD & OCD)',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'Procedure Type' => 'Non-Invasive Outpatient Neuromodulation',
    'Session & Course' => '20-minute daily sessions • No anesthesia or downtime',
    'Insurance Coverage' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Free Benefit Verification',
];
include dirname(__DIR__) . '/_ai-summary-partial.php';
?>


    <!-- ═══════════════════════════════════════
         SECTION 1: Traumatic Brain Injury (TBI)
         ═══════════════════════════════════════ -->
    <div class="bi-condition" id="tbi">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Traumatic Brain Injury (TBI)</h2>
                <p class="bi-condition-lead mx-auto">A groundbreaking, non-invasive approach to stimulating damaged neural pathways and accelerating recovery after TBI.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 1.1fr 0.9fr; align-items: center;">
                <div>
                    <p>Traumatic Brain Injury affects millions of Americans each year, ranging from mild concussions to severe brain damage. Traditional treatments often plateau, leaving patients with persistent cognitive, emotional, and physical challenges.</p>
                    <p>TMS therapy works by delivering precise magnetic pulses to the affected cortical regions, promoting <strong>neuroplasticity</strong> — the brain's natural ability to rewire and heal itself. Research demonstrates that TMS can reactivate dormant neural circuits, improve blood flow to injured areas, and reduce neuroinflammation.</p>
                    <div class="bi-callout">
                        <p>Dr. Amin uses advanced MRI-guided neuronavigation to map the precise areas of injury, ensuring each TMS pulse reaches exactly where it's needed most.</p>
                    </div>
                </div>
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/tbi.png" alt="3D rendering of glowing neural networks representing neuroplasticity and brain recovery" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
            </div>
            
            <div class="reveal mt-12">
                <h3>Symptoms TMS can address after TBI include:</h3>
                <table class="bi-table">
                    <thead>
                        <tr>
                            <th>Symptom Category</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Cognitive Impairment</td>
                            <td>Difficulty with memory, concentration, processing speed, and executive function</td>
                        </tr>
                        <tr>
                            <td>Mood Dysregulation</td>
                            <td>Depression, anxiety, irritability, and emotional lability following brain injury</td>
                        </tr>
                        <tr>
                            <td>Chronic Headaches & Pain</td>
                            <td>Persistent post-traumatic headaches and neuropathic pain syndromes</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════
         SECTION 2: Brain Injury (General)
         ═══════════════════════════════════════ -->
    <div class="bi-condition bg-beige-dark" id="brain-injury">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Brain Injury Recovery</h2>
                <p class="bi-condition-lead mx-auto">Whether caused by accidents, falls, sports injuries, or surgical complications, brain injuries require specialized neural rehabilitation.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 0.9fr 1.1fr; align-items: center;">
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/recovery.png" alt="Patient experiencing peaceful recovery and mental clarity after brain injury treatment" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
                <div>
                    <p>Brain injuries can be acquired (from external forces) or non-traumatic (from oxygen deprivation, infections, or tumors). Regardless of cause, the result is disrupted neural connectivity that affects cognition, motor function, speech, and emotional regulation.</p>
                    <p>TMS provides a unique advantage in brain injury recovery: it works at the <strong>circuit level</strong>, not the chemical level. By stimulating specific cortical networks, TMS can help rebuild the neural highways that were damaged, complementing traditional physical and occupational therapy.</p>
                </div>
            </div>

            <!-- How TMS Works for BI -->
            <div class="bi-how-grid reveal">
                <div class="bi-how-step">
                    <div class="bi-how-num">01</div>
                    <h4>Mapping & Assessment</h4>
                    <p>Dr. Amin conducts a thorough neurological evaluation to identify damaged brain regions and create a personalized treatment map.</p>
                </div>
                <div class="bi-how-step">
                    <div class="bi-how-num">02</div>
                    <h4>Targeted Stimulation</h4>
                    <p>Precise magnetic pulses are delivered to the affected cortical areas, promoting synaptic strengthening and neural circuit repair.</p>
                </div>
                <div class="bi-how-step">
                    <div class="bi-how-num">03</div>
                    <h4>Progressive Recovery</h4>
                    <p>Over the treatment course, patients experience measurable improvements in cognition, mood, and functional abilities.</p>
                </div>
            </div>

            <div class="bi-callout reveal">
                <p>TMS is most effective when combined with concurrent rehabilitation therapies. It "primes" the brain to be more receptive to physical, occupational, and speech therapy interventions.</p>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════
         SECTION 3: Concussion
         ═══════════════════════════════════════ -->
    <div class="bi-condition" id="concussion">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Concussion Recovery</h2>
                <p class="bi-condition-lead mx-auto">Accelerating recovery from concussion with targeted brain stimulation — no medications, no side effects, no downtime.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 1.1fr 0.9fr; align-items: center;">
                <div>
                    <p>Concussions are classified as mild traumatic brain injuries, but the term "mild" can be misleading. Even a single concussion can disrupt the brain's delicate electrochemical balance, causing symptoms that persist for weeks, months, or longer.</p>
                    <p>While rest and gradual return to activity remain the foundation of concussion management, TMS offers an additional tool to <strong>accelerate neural recovery</strong>. By targeting the prefrontal cortex and other affected regions, TMS can help restore normal brain signaling patterns and reduce inflammation.</p>
                    <p>This is especially valuable for athletes, military personnel, accident victims, and anyone whose recovery is stalling despite conventional management.</p>
                </div>
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/athlete.png" alt="Athlete looking determined, representing dedicated concussion recovery and brain restoration" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
            </div>
            
            <div class="reveal mt-12">
                <h3>Common concussion symptoms TMS helps address:</h3>
                <table class="bi-table">
                    <thead>
                        <tr>
                            <th>Symptom Category</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Brain Fog</td>
                            <td>Difficulty thinking clearly and processing information</td>
                        </tr>
                        <tr>
                            <td>Headaches</td>
                            <td>Persistent post-concussive headaches and migraines</td>
                        </tr>
                        <tr>
                            <td>Mood Changes</td>
                            <td>Anxiety, depression, and irritability</td>
                        </tr>
                        <tr>
                            <td>Light Sensitivity</td>
                            <td>Photophobia and visual processing difficulties</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════
         SECTION 4: Post-Concussion Syndrome
         ═══════════════════════════════════════ -->
    <div class="bi-condition bg-beige-dark" id="post-concussion">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Post-Concussion Syndrome</h2>
                <p class="bi-condition-lead mx-auto">When concussion symptoms persist beyond the expected recovery window, TMS offers a targeted path to relief.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 0.9fr 1.1fr; align-items: center;">
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/post-concussion.png" alt="Patient demonstrating clear cognitive function and relief from post-concussion syndrome" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
                <div>
                    <p>Post-Concussion Syndrome (PCS) is diagnosed when concussion symptoms persist for <strong>weeks, months, or even years</strong> after the initial injury. Up to 30% of concussion patients develop PCS, experiencing a debilitating cycle of headaches, cognitive impairment, dizziness, sleep disturbances, and emotional changes that significantly impact quality of life.</p>
                    <p>Traditional treatments for PCS are limited — medications address individual symptoms (pain, sleep, mood) but don't address the underlying neural disruption. TMS directly targets the dysfunctional brain circuits responsible for persistent symptoms.</p>
                </div>
            </div>
            
            <div class="reveal mt-12">
                <h3>Symptoms frequently treated by TMS:</h3>
                <table class="bi-table">
                    <thead>
                        <tr>
                            <th>Symptom Category</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Chronic Headaches</td>
                            <td>TMS targets the pain networks and cortical spreading depression patterns that sustain chronic post-traumatic headaches.</td>
                        </tr>
                        <tr>
                            <td>Cognitive Dysfunction</td>
                            <td>Stimulation of the dorsolateral prefrontal cortex improves attention, working memory, and processing speed.</td>
                        </tr>
                        <tr>
                            <td>Depression & Anxiety</td>
                            <td>TMS addresses the mood disruption and emotional dysregulation that develops after prolonged recovery periods.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bi-callout reveal" style="margin-top: 2rem;">
                <p>Research published in <em>Brain Stimulation</em> and <em>Neurology</em> journals has demonstrated that repetitive TMS (rTMS) can significantly reduce PCS symptom severity in patients who haven't responded to conventional treatments.</p>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════
         SECTION 5: Head Trauma
         ═══════════════════════════════════════ -->
    <div class="bi-condition" id="head-trauma">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="reveal text-center">
                <h2>TMS for Head Trauma Recovery</h2>
                <p class="bi-condition-lead mx-auto">Supporting the brain's healing process after physical head trauma with advanced, non-invasive neurostimulation.</p>
            </div>

            <div class="bi-split reveal" style="grid-template-columns: 1.1fr 0.9fr; align-items: center;">
                <div>
                    <p>Head trauma encompasses a broad spectrum of injuries — from falls in the elderly to sports injuries, motor vehicle accidents, and workplace incidents. Even when imaging appears normal, the brain may sustain diffuse axonal injury that disrupts the coordinated firing of neural networks.</p>
                    <p>TMS offers a unique modality for head trauma recovery because it works at the <strong>network level</strong>. Rather than addressing a single neurotransmitter imbalance, TMS enhances the connectivity and communication between brain regions that were disrupted by the traumatic force.</p>
                    <p>This makes TMS particularly effective for patients who:</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="display: flex; align-items: center; gap: 0.65rem; padding: 0.4rem 0; font-size: 0.95rem; color: var(--color-text-light);"><svg viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2" style="width:16px;height:16px;min-width:16px;"><path d="M9 12l2 2 4-4"/></svg> Have "normal" CT/MRI results but persistent symptoms</li>
                        <li style="display: flex; align-items: center; gap: 0.65rem; padding: 0.4rem 0; font-size: 0.95rem; color: var(--color-text-light);"><svg viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2" style="width:16px;height:16px;min-width:16px;"><path d="M9 12l2 2 4-4"/></svg> Have plateaued in traditional rehabilitation</li>
                        <li style="display: flex; align-items: center; gap: 0.65rem; padding: 0.4rem 0; font-size: 0.95rem; color: var(--color-text-light);"><svg viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2" style="width:16px;height:16px;min-width:16px;"><path d="M9 12l2 2 4-4"/></svg> Want to avoid long-term medication use</li>
                        <li style="display: flex; align-items: center; gap: 0.65rem; padding: 0.4rem 0; font-size: 0.95rem; color: var(--color-text-light);"><svg viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2" style="width:16px;height:16px;min-width:16px;"><path d="M9 12l2 2 4-4"/></svg> Need to return to work, sports, or daily life faster</li>
                    </ul>
                </div>
                <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center"><img src="/assets/neurology-tms/head-trauma.png" alt="3D brain render showing healing neural pathways from head trauma" class="bi-overview-img" width="640" height="640" loading="lazy"></div>
            </div>

            <div class="reveal mt-12">
                <table class="bi-table">
                    <thead>
                        <tr>
                            <th>Patient Group</th>
                            <th>Benefits of TMS Therapy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sports-Related Injuries</td>
                            <td>TMS accelerates recovery for contact sport athletes with repetitive head impacts or diagnosed concussions.</td>
                        </tr>
                        <tr>
                            <td>Fall & Accident Recovery</td>
                            <td>Elderly patients and accident victims benefit from TMS-enhanced neural rehabilitation programs.</td>
                        </tr>
                        <tr>
                            <td>Military & Veterans</td>
                            <td>Blast-induced TBI and combat-related head injuries respond well to targeted TMS protocols.</td>
                        </tr>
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
                <span class="eyebrow">Our Philosophy</span>
                <h2 class="section-title text-midnight font-serif font-bold">A Comprehensive Approach to Neural Healing</h2>
                <p class="section-subtitle text-gray-600">We go beyond symptom management to address the structural and functional disruptions caused by brain trauma.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal delay-1">
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Advanced Diagnostics</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Using state-of-the-art qEEG mapping to identify precisely which cortical networks are underactive or hyperactive following an injury.</p>
                </div>
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Targeted Stimulation</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Delivering highly specific MRI-guided magnetic pulses to the identified regions of dysfunction, prompting the brain to build new neural pathways.</p>
                </div>
                <div class="bg-beige-dark border border-gold/10 p-8 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-gold/10 rounded-2xl flex items-center justify-center text-gold mb-5">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-midnight mb-3 font-serif">Holistic Integration</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Combining exact TMS therapy with neurological support, mapping progress over time to ensure total, sustainable recovery.</p>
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
                        Leading the Field in Neuromodulation
                    </span>
                    <h2 class="text-[2rem] md:text-[2.5rem] leading-tight font-serif font-bold mb-6 text-white">Meet Dr. Ritesh Amin, MD</h2>
                    <h3 class="text-xl text-[#c1d9f8] mb-8 font-light border-b border-white/10 pb-6">Board Certified Psychiatrist & TMS Specialist</h3>
                    
                    <p class="text-lg text-white/80 leading-relaxed mb-6">
                        With over 15 years of clinical excellence, Dr. Amin is dedicated to utilizing the most advanced mental health technologies to help patients achieve deep, lasting remission from complex emotional and neurological conditions, including Traumatic Brain Injuries.
                    </p>
                    <p class="text-lg text-white/80 leading-relaxed mb-10">
                        His clinic stands as a premier center for FDA-cleared Transcranial Magnetic Stimulation (TMS), providing highly targeted protocols that map specifically to an individual's brain topology and injury profile.
                    </p>
                    
                    <a href="/dr-ritesh-amin" class="inline-flex items-center text-gold font-semibold hover:text-white transition-colors gap-2">
                        Read Full Biography <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Patient Stories Section -->
        <?php include dirname(__DIR__) . '/_reviews-partial.php'; ?>

<?php
$form_eyebrow = 'Free Insurance Check & Scheduling';
$form_heading = 'Schedule Your TMS for Brain Injury & Trauma in Edison, NJ Consultation';
$form_subtext = 'Verify your insurance coverage and book an evaluation with ABPN board-certified specialist Dr. Ritesh Amin, MD.';
include dirname(__DIR__) . '/_consultation-form-partial.php';
?>


    <!-- FAQ Section -->
    <section class="py-14 md:py-20 bg-white" id="faq">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="section-header center reveal mb-12">
                <span class="eyebrow">Frequently Asked Questions</span>
                <h2 class="section-title text-midnight font-serif font-bold">TMS for Brain Injury FAQs</h2>
            </div>
            
            <div class="bi-faq-accordion reveal delay-1 space-y-3">
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">How does TMS assist in Traumatic Brain Injury (TBI) recovery?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            TMS promotes neuroplasticity, helping the brain "rewire" itself around damaged areas by strengthening alternative neural pathways, thereby accelerating recovery of motor and cognitive functions.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Can TMS treat the depression caused by a brain injury?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Absolutely. Post-concussive depression is incredibly common, and standard antidepressants are often poorly tolerated by TBI patients. TMS directly treats the depression safely and effectively.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">How soon after a head injury can I start TMS?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Timing depends on the severity of the injury and stabilization. Dr. Amin will conduct a thorough neurological evaluation to determine the optimal, safest time to begin neuromodulation therapy.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Does TMS help with post-concussion headaches?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            Yes, specific TMS protocols can modulate pain networks and reduce the frequency and intensity of chronic headaches and migraines that persist after a concussion.
                        </div>
                    </div>
                </div>
                <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">Is there a risk of seizures if I have a TBI?</h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            While TBI can increase baseline seizure risk, TMS is applied using strict, safe parameters. Dr. Amin carefully evaluates each patient's medical history to ensure TMS is administered with maximum safety.
                        </div>
                    </div>
                </div></div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-14 md:py-20 bg-beige-dark" id="get-evaluated">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bi-cta-card reveal">
                <div class="relative z-10">
                    <span class="block font-sans text-sm font-semibold uppercase tracking-[2px] text-gold-light mb-3">Take the First Step</span>
                    <h2 class="text-3xl md:text-4xl font-serif text-white mb-3 leading-tight">Is TMS Right for Your Brain Injury?</h2>
                    <p class="text-white/60 text-sm leading-relaxed max-w-md mb-0">Dr. Amin provides thorough neurological evaluations to determine if TMS therapy can benefit your specific injury and recovery goals.</p>
                </div>
                <div class="relative z-10 flex flex-col items-center gap-4">
                    <a href="#consultation-form" class="btn btn-primary py-4 px-8 text-base shadow-[0_8px_24px_rgba(37,111,168,0.4)]">
                        Schedule Evaluation
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5 ml-2 inline-block" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="tel:+17323791797" class="text-white/50 text-sm hover:text-gold-light transition-colors">or call (732) 379-1797</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
        <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
            <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Recovery Begins Here</span>
            <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Reclaim Your Life After Brain Injury</h2>
            <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Advanced TMS therapy can help you move past the plateau. Dr. Amin and our team are ready to guide your recovery.</p>
            <div class="flex flex-wrap justify-center gap-4 mt-2">
                <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg mt-2">Book Your Consultation Today</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-8 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
            </div>
            <p class="text-sm text-white/50 mt-6">Also explore <a href="/neurology/tms-for-stroke-recovery" class="underline hover:text-white">TMS for Stroke Recovery</a> and <a href="/neurology/tms-for-movement-disorders" class="underline hover:text-white">TMS for Movement Disorders</a>.
        </div>
    </section>


<!-- Our Service Areas Section -->
<section class="py-14 md:py-20 bg-beige" id="service-areas">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10 text-center">
            <span class="eyebrow text-gold font-sans text-sm font-semibold uppercase tracking-[2px] block mb-2">Areas We Serve</span>
            <h2 class="section-title text-midnight font-serif font-bold text-3xl md:text-4xl mb-4">Our Service Areas for TMS for Brain Injury & Trauma</h2>
            <div class="w-16 h-1 bg-gold mb-6 mx-auto"></div>
            <p class="section-subtitle max-w-2xl mx-auto text-gray-600 leading-relaxed">
                Dr. Ritesh Amin provides specialized, evidence-based care for traumatic brain injury & concussion across Central New Jersey from our Kendall Park and Edison clinics. Select your community below to view local service and travel details:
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
                        <option value="/neurology/tms-for-brain-injury-trauma-kendall-park-nj">TMS for Brain Injury & Trauma in Kendall Park, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-monmouth-junction-nj">TMS for Brain Injury & Trauma near Monmouth Junction, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-franklin-park-nj">TMS for Brain Injury & Trauma near Franklin Park, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-north-brunswick-nj">TMS for Brain Injury & Trauma near North Brunswick, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-south-brunswick-nj">TMS for Brain Injury & Trauma near South Brunswick, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-princeton-nj">TMS for Brain Injury & Trauma near Princeton, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-princeton-junction-nj">TMS for Brain Injury & Trauma near Princeton Junction, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-plainsboro-nj">TMS for Brain Injury & Trauma near Plainsboro, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-dayton-nj">TMS for Brain Injury & Trauma near Dayton, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-kingston-nj">TMS for Brain Injury & Trauma near Kingston, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-rocky-hill-nj">TMS for Brain Injury & Trauma near Rocky Hill, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-milltown-nj">TMS for Brain Injury & Trauma near Milltown, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-east-brunswick-nj">TMS for Brain Injury & Trauma near East Brunswick, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-somerset-nj">TMS for Brain Injury & Trauma near Somerset, NJ</option>
                        <option value="/neurology/tms-for-brain-injury-trauma-new-brunswick-nj">TMS for Brain Injury & Trauma near New Brunswick, NJ</option>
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
            <a href="/neurology/tms-for-brain-injury-trauma-kendall-park-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma in Kendall Park</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; In-Town Clinic Location (0-3 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-monmouth-junction-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Monmouth Junction</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 3 miles (5-7 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-franklin-park-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Franklin Park</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 2 miles (3-5 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-north-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near North Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 4-5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-south-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near South Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Local Township (2-8 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-princeton-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Princeton</span>
                        <span class="block text-xs text-gray-500">Mercer County &middot; Approx. 7 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-princeton-junction-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Princeton Junction</span>
                        <span class="block text-xs text-gray-500">Mercer County &middot; Approx. 6-7 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-plainsboro-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Plainsboro</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-dayton-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Dayton</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 3-4 miles (5-8 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-kingston-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Kingston</span>
                        <span class="block text-xs text-gray-500">Middlesex / Somerset County &middot; Approx. 2 miles (3-5 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-rocky-hill-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Rocky Hill</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 4-5 miles (8-10 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-milltown-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Milltown</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 7-8 miles (12-15 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-east-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near East Brunswick</span>
                        <span class="block text-xs text-gray-500">Middlesex County &middot; Approx. 8-10 miles (15-18 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-somerset-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near Somerset</span>
                        <span class="block text-xs text-gray-500">Somerset County &middot; Approx. 5-7 miles (10-12 mins)</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="/neurology/tms-for-brain-injury-trauma-new-brunswick-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">TMS for Brain Injury & Trauma near New Brunswick</span>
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
    'https://www.ninds.nih.gov/health-information/disorders/traumatic-brain-injury-tbi' => 'National Institute of Neurological Disorders and Stroke: Traumatic Brain Injury',
];
include __DIR__ . '/../_sources-partial.php';
?>
<?php include __DIR__ . '/../footer.php'; ?>
