<?php
$page_title = 'PTSD Treatment in Edison, NJ | Psychiatrist Dr. Ritesh Amin';
$page_desc = 'PTSD treatment in Edison, NJ: trauma-informed evaluation, medication management and TMS options with Dr. Amin. Most insurance accepted. 732-379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/ptsd-treatment-edison-nj#webpage",
            "url": "https://drriteshamin.com/ptsd-treatment-edison-nj",
            "name": "PTSD Treatment & Counseling in Edison, NJ | Trauma Recovery Care",
            "description": "Break free from trauma with advanced PTSD treatment and counseling in Edison, NJ. Board-certified Dr. Ritesh Amin offers compassionate, non-invasive brain care.",
            "about": {
                "@type": "MedicalCondition",
                "name": "Post-Traumatic Stress Disorder & Complex Trauma"
            },
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD"
            },
            "provider": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "medicalSpecialty": ["Psychiatry", "Neuromodulation"],
                "telephone": "+1-732-379-1797",
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Edison",
                    "addressRegion": "NJ",
                    "addressCountry": "US"
                }
            }
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/ptsd-treatment-edison-nj#faq",
            "mainEntity": [
        {
            "@type": "Question",
            "name": "Do I have to describe my traumatic memories during TMS treatment?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Unlike traditional exposure therapies, TMS acts directly on the neurobiological fear circuits of the brain. You do not need to recount or relive traumatic memories during sessions."
            }
        },
        {
            "@type": "Question",
            "name": "Is TMS effective for veterans and first responders?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Extensive clinical trials and military healthcare studies demonstrate that TMS provides significant, lasting relief for combat veterans, first responders, and assault survivors."
            }
        },
        {
            "@type": "Question",
            "name": "Does insurance cover PTSD treatment in Edison, NJ?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "When PTSD is accompanied by major depression (which occurs in over 60% of cases), TMS is fully covered by Medicare and commercial insurance plans. Our clinic handles all prior authorizations."
            }
        },
        {
            "@type": "Question",
            "name": "Can TMS be combined with my current trauma therapy?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Absolutely. TMS works synergistically with EMDR, cognitive processing therapy (CPT), and psychiatric medications, often unlocking progress when therapy has stalled."
            }
        }
            ]
        }
    ]
}
SCHEMA;
$extra_css  = '    .section-header.center { margin-bottom: 3rem; }
    .section-header .section-subtitle { margin-bottom: 0; }
    .bi-faq-header { background: none; border: 0; appearance: none; -webkit-appearance: none; font: inherit; color: inherit; }
    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bi-condition { scroll-margin-top: 6.5rem; position: relative; padding: 5rem 0; }
    .bi-condition h2 { font-family: var(--font-serif); font-size: clamp(1.75rem, 3.2vw, 2.5rem); font-weight: 600; color: var(--color-midnight); margin-bottom: 1rem; line-height: 1.25; }
    .bi-condition .bi-condition-lead { font-size: 1.1rem; line-height: 1.7; color: var(--color-midnight-light); max-width: 650px; margin: 0 auto 3rem; }
    .bi-condition p { font-size: 0.95rem; line-height: 1.8; color: var(--color-text-light); margin-bottom: 1.25rem; }
    .bi-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 0; align-items: stretch; }
    .bi-card { background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; padding: 1.5rem; transition: all 0.3s ease; }
    .bi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(11,25,44,0.05); border-color: rgba(37,111,168,0.18); }
    .bi-card-icon { width: 2.75rem; height: 2.75rem; background: rgba(37,111,168,0.07); border: 1px solid rgba(37,111,168,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--color-gold); margin-bottom: 0.85rem; }
    .bi-card-icon svg { width: 1.15rem; height: 1.15rem; }
    .bi-card h4 { font-family: var(--font-sans); font-size: 0.92rem; font-weight: 700; color: var(--color-midnight); margin: 0 0 0.35rem; }
    .bi-card p { font-size: 0.82rem; line-height: 1.6; color: var(--color-text-light); margin: 0; }
    .bi-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; align-items: stretch; }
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
    .bi-split { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 3.5rem; align-items: center; }
    .bi-image-wrapper { position: relative; border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(11,25,44,0.1); }
    .bi-image-wrapper img { width: 100%; height: auto; max-height: 480px; object-fit: cover; display: block; transition: transform 0.7s ease; border-radius: 1.5rem; }
    .bi-image-wrapper:hover img { transform: scale(1.04); }
    .btn-call-outline { display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0.5rem !important; padding: 0.75rem 1.5rem !important; border-radius: 50px !important; font-family: var(--font-sans) !important; font-weight: 600 !important; font-size: 0.875rem !important; text-align: center !important; cursor: pointer !important; background-color: #ffffff !important; color: var(--color-gold) !important; border: 2px solid var(--color-gold) !important; box-shadow: 0 2px 8px rgba(37,111,168,0.12); transition: all 0.3s ease; }
    .btn-call-outline:hover { background-color: var(--color-gold) !important; color: #ffffff !important; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(37,111,168,0.28); }
    .btn-call-outline svg { color: var(--color-gold); transition: color 0.3s ease; }
    .btn-call-outline:hover svg { color: #ffffff !important; }
    .form-embed-card { background: #ffffff; border-radius: 2rem; padding: 2.5rem; border: 1px solid rgba(37,111,168,0.15); box-shadow: 0 20px 50px rgba(11,25,44,0.08); }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-cards-grid { grid-template-columns: repeat(2, 1fr); } .bi-how-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bi-how-grid { margin-top: 2.5rem; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; } .bi-stat-num { font-size: 2rem; } .bi-condition h2 { font-size: 1.75rem; } .form-embed-card { padding: 1.5rem; } }
';
include __DIR__ . '/header.php';
?>

<!-- Hero Section -->
<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Trauma & PTSD Recovery</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Specialized PTSD Treatment & Counseling in Edison, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Trauma changes the physical wiring of the brain. Board-certified physician <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light  ">Dr. Ritesh Amin, MD</a> delivers cutting-edge PTSD treatment in Edison, NJ, helping veterans, first responders, and trauma survivors reclaim peace of mind.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Verify Insurance &amp; Book TMS Consultation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>FDA-Cleared Interventions</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Medicare &amp; Major Insurances Accepted</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Zero Downtime Outpatient Care</span>
            </div>
        </div>
    </div>
</section>

<!-- Stats Ribbon -->
<section class="py-12 md:py-16 bg-beige-dark" id="stats">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">78%</div><div class="bi-stat-label">PTSD Symptom Reduction</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Zero</div><div class="bi-stat-label">Reliving Trauma Required</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Military & Civilian</div><div class="bi-stat-label">Protocols Tailored for All</div></div>
            <div class="bi-stat"><div class="bi-stat-num">In-Network</div><div class="bi-stat-label">Insurance Assistance Provided</div></div>
        </div>
    </div>
</section>

<?php
$ai_summary_eyebrow = 'Clinical Summary & Key Facts';
$ai_summary_title = 'Quick Clinical Answers: Specialized PTSD Treatment & Counseling in Edison, NJ';
$ai_summary_answer = '<strong>Specialized PTSD Treatment & Counseling in Edison, NJ</strong> is provided by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a>, an ABPN board-certified psychiatrist and neuromodulation specialist serving Edison and Central New Jersey. Break free from trauma with advanced PTSD treatment and counseling in Edison, NJ. Board-certified Dr. Ritesh Amin offers compassionate, non-invasive brain care.';
$ai_summary_facts = [
    'Specialty & Focus' => 'Specialized PTSD Treatment & Counseling in Edison, NJ',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'FDA & Clinical Status' => 'FDA-Cleared & Evidence-Based Protocols',
    'Clinic Locations' => 'Edison, NJ (08820) & Kendall Park, NJ (08824)',
    'Insurance Accepted' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Free Benefit Verification',
];
include __DIR__ . '/_ai-summary-partial.php';
?>
<!-- Clinical Overview -->
<div class="bi-condition" id="overview">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Clinical Excellence</span>
            <h2>Restoring Safety and Prefrontal Control Over Trauma Memory Loops</h2>
            <p class="bi-condition-lead mx-auto">Providing evidence-based outpatient care for patients in Edison, NJ and throughout Central New Jersey.</p>
        </div>
        <div class="bi-split reveal">
            <div>
                <p>Post-Traumatic Stress Disorder (PTSD) traps the nervous system in a perpetual state of emergency. Traumatic memories fail to properly consolidate, leading to intrusive flashbacks, night terrors, extreme hypervigilance, and emotional numbing. Standard talk therapy alone can sometimes be re-traumatizing, while medications often only dull the sensations without addressing underlying circuit dysfunction.</p>
                <p>At our Edison clinic, Dr. Ritesh Amin combines empathetic trauma-informed psychiatric care with targeted Transcranial Magnetic Stimulation. By stimulating prefrontal inhibitory circuits that govern the amygdala, TMS helps the brain process trauma memories as past events rather than immediate threats—without requiring you to repeatedly recount traumatic details.</p>
                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-4 items-center">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                    <a href="tel:+17323791797" class="btn-call-outline">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>
            </div>
            <div class="bi-image-wrapper flex items-center justify-center">
                <img src="/assets/images/blog-does-ptsd-cause-memory-loss.jpg" alt="PTSD treatment and trauma counseling in Edison NJ" width="640" height="480" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- Core Treatment Cards -->
<div class="bi-condition bg-beige-dark" id="benefits">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Key Advantages</span>
            <h2>Why Choose Dr. Ritesh Amin in Edison</h2>
            <p class="bi-condition-lead mx-auto">Individualized protocols focused on long-term symptom relief, safety, and vitality.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h4>Subdues Extreme Hypervigilance</h4>
                <p>Dials back exaggerated startle responses, chronic physical scanning, and feelings of constant imminent danger.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h4>Restores Restful, Nightmare-Free Sleep</h4>
                <p>Normalizes nighttime sympathetic nervous system surges, allowing for natural REM sleep and emotional processing.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h4>Overcomes Emotional Numbing & Isolation</h4>
                <p>Re-engages fronto-limbic connectivity, enabling renewed intimacy, emotional warmth, and presence with loved ones.</p>
            </div>
        </div>
    </div>
</div>

<!-- 3-Phase Care Protocol -->
<div class="bi-condition" id="protocol">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Structured Care Path</span>
            <h2>Our 3-Phase Treatment Process</h2>
            <p class="bi-condition-lead mx-auto">Step-by-step clinical guidance ensuring optimal outcomes and patient comfort.</p>
        </div>
        <div class="bi-how-grid reveal">
            <div class="bi-how-step">
                <div class="bi-how-num">01</div>
                <h4>Trauma-Informed Assessment</h4>
                <p>A compassionate, non-invasive diagnostic evaluation assessing PCL-5 scores, sleep disturbances, and autonomic reactivity.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">02</div>
                <h4>Prefrontal Cortical Neuromodulation</h4>
                <p>Precise magnetic pulses strengthen inhibitory regulation over fear centers, calming automatic fight-or-flight surges.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">03</div>
                <h4>Reconnection & Reclaiming Life</h4>
                <p>Patients report feeling grounded in the present, restored emotional resilience, and the ability to engage fully in daily activities.</p>
            </div>
        </div>
    </div>
</div>

<!-- EMBEDDED HIGH-CONVERTING CONSULTATION FORM -->
<section class="py-16 md:py-24 bg-beige-dark relative" id="consultation-form">
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left Info Column -->
            <div class="lg:col-span-5 reveal">
                <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-3 block">Direct Clinical Access</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight font-bold mb-4">Schedule Your Consultation in Edison, NJ</h2>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Take the first step toward lasting relief. Complete this confidential form to request an appointment with board-certified specialist Dr. Ritesh Amin, or check your insurance coverage.
                </p>

                <div class="space-y-4 mb-8">
                    <div class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <div>
                            <div class="text-xs uppercase font-semibold text-gray-500">Direct Phone Inquiries</div>
                            <a href="tel:+17323791797" class="text-base font-bold text-midnight hover:text-gold transition-colors">(732) 379-1797</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </span>
                        <div>
                            <div class="text-xs uppercase font-semibold text-gray-500">Clinic Location</div>
                            <div class="text-sm font-bold text-midnight">Edison, NJ (Middlesex County)</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        <div>
                            <div class="text-xs uppercase font-semibold text-gray-500">Office Hours</div>
                            <div class="text-sm font-bold text-midnight">Monday – Friday: 9:00 AM – 5:00 PM</div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-white/80 rounded-2xl border border-gold/20">
                    <div class="text-xs font-bold text-midnight uppercase tracking-wider mb-1">Insurance &amp; Payment Options</div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        In-network with Medicare and major commercial insurers including Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, and Oxford. We handle all prior authorizations directly.
                    </p>
                </div>
            </div>

            <!-- Right Form Column with Embedded Iframe -->
            <div class="lg:col-span-7 reveal delay-1">
                <div class="form-embed-card">
                    <div class="text-center mb-6">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider text-gold bg-gold/10 mb-2">Confidential Inquiry &bull; 24/7 Request</span>
                        <h3 class="text-2xl font-serif font-bold text-midnight">Request an Appointment</h3>
                        <p class="text-gray-500 text-xs">Our clinical coordinator responds within 24 hours.</p>
                    </div>
                    <iframe src="https://us.makeforms.co/wfidshz" style="width: 100%; height: 530px; border: none; border-radius: 12px;" frameborder="0" loading="lazy" title="Consultation Form"></iframe>
                    <p class="mt-2.5 text-[11px] text-gray-500 leading-relaxed m-0"><strong>Privacy Notice:</strong> Please submit scheduling info only &mdash; avoid sharing medical records or SSNs here. Call <a href="tel:+17323791797" class="text-gold font-semibold underline">(732) 379-1797</a> for confidential clinical intake.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Reviews Partial -->
<?php include __DIR__ . '/_tms-cta-banner.php'; ?>

<?php include __DIR__ . '/_reviews-partial.php'; ?>

<!-- Patient FAQs Section -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow text-gold font-sans text-xs font-bold uppercase tracking-[2px] block mb-2">Got Questions?</span>
            <h2 class="section-title text-midnight font-serif font-bold">Frequently Asked Questions</h2>
            <p class="section-subtitle max-w-xl mx-auto text-gray-600 leading-relaxed text-sm">Helpful information about our services, insurance coverage, candidate qualification, and what to expect.</p>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Do I have to describe my traumatic memories during TMS treatment?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        No. Unlike traditional exposure therapies, TMS acts directly on the neurobiological fear circuits of the brain. You do not need to recount or relive traumatic memories during sessions.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Is TMS effective for veterans and first responders?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        Yes. Extensive clinical trials and military healthcare studies demonstrate that TMS provides significant, lasting relief for combat veterans, first responders, and assault survivors.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Does insurance cover PTSD treatment in Edison, NJ?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        When PTSD is accompanied by major depression (which occurs in over 60% of cases), TMS is fully covered by Medicare and commercial insurance plans. Our clinic handles all prior authorizations.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Can TMS be combined with my current trauma therapy?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        Absolutely. TMS works synergistically with EMDR, cognitive processing therapy (CPT), and psychiatric medications, often unlocking progress when therapy has stalled.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Closing CTA -->
<section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
    <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Begin Your Care</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Experience Expert Psychiatric &amp; Neuromodulation Care</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">
            Contact Dr. Ritesh Amin's dedicated clinical team in Edison, NJ today to schedule your comprehensive consultation.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Book Your TMS Consultation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php
$page_sources = [
    'https://www.nimh.nih.gov/health/topics/post-traumatic-stress-disorder-ptsd' => 'National Institute of Mental Health: Post-Traumatic Stress Disorder',
    'https://www.ptsd.va.gov/understand/what/index.asp' => 'U.S. Department of Veterans Affairs, National Center for PTSD: What Is PTSD?',
    'https://medlineplus.gov/posttraumaticstressdisorder.html' => 'MedlinePlus: Post-Traumatic Stress Disorder',
];
include __DIR__ . '/_sources-partial.php';
?>
<?php include __DIR__ . '/footer.php'; ?>
