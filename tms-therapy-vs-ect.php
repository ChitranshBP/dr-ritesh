<?php
$page_title = 'TMS Therapy vs. ECT: Safety, Memory & Results in NJ';
$page_desc = "Compare TMS therapy vs. ECT for depression in NJ: memory safety, zero anesthesia, outpatient recovery, results, and insurance coverage. Call (732) 379-1797.";
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://drriteshamin.com/tms-therapy-vs-ect#webpage",
      "url": "https://drriteshamin.com/tms-therapy-vs-ect",
      "name": "TMS Therapy vs. ECT: Safety, Memory & Results in NJ",
      "description": "Compare TMS therapy vs. ECT for depression in NJ: memory safety, zero anesthesia, outpatient recovery, results, and insurance coverage. Call (732) 379-1797.",
      "dateModified": "2026-12-08",
      "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "Transcranial Magnetic Stimulation (TMS)",
        "procedureType": "NoninvasiveProcedure",
        "description": "Outpatient non-invasive magnetic neuromodulation for treatment-resistant depression performed without anesthesia, seizures, or memory loss.",
        "howPerformed": "Pulsed magnetic fields stimulate underactive neurons in the left dorsolateral prefrontal cortex to restore balanced mood regulation."
      },
      "author": {
        "@type": "Physician",
        "name": "Dr. Ritesh Amin, MD",
        "url": "https://drriteshamin.com/dr-ritesh-amin",
        "medicalSpecialty": [
          "Psychiatry",
          "Neurology",
          "Neuromodulation"
        ],
        "telephone": "+1-732-379-1797",
        "areaServed": "New Jersey"
      },
      "reviewedBy": {
        "@type": "Physician",
        "name": "Dr. Ritesh Amin, MD"
      },
      "provider": {
        "@id": "https://drriteshamin.com/#clinic"
      },
      "about": [
        { "@type": "MedicalCondition", "name": "Major Depressive Disorder" },
        { "@type": "MedicalProcedure", "name": "Transcranial Magnetic Stimulation" },
        { "@type": "MedicalProcedure", "name": "Electroconvulsive Therapy" }
      ]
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
          "name": "TMS Therapy vs. ECT",
          "item": "https://drriteshamin.com/tms-therapy-vs-ect"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Why do patients choose TMS therapy over ECT?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Patients frequently choose TMS therapy over ECT because TMS treats treatment-resistant depression without general anesthesia, induced seizures, memory loss, or hospital recovery downtime, allowing you to drive yourself home after each 20-minute visit."
          }
        },
        {
          "@type": "Question",
          "name": "Does TMS cause memory loss like ECT?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. While ECT can cause short-term retrograde or anterograde memory impairment and post-anesthesia confusion, TMS delivers localized magnetic pulses solely to mood circuitry and carries zero risk of memory loss or cognitive decline."
          }
        },
        {
          "@type": "Question",
          "name": "When is ECT recommended instead of TMS therapy?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hospital-based ECT is typically reserved for urgent psychiatric emergencies such as severe catatonia, psychotic depression, or acute life-threatening refusal to eat or drink. For most adults with outpatient treatment-resistant depression, FDA-cleared TMS is preferred first."
          }
        },
        {
          "@type": "Question",
          "name": "Can I try TMS if I previously had ECT without lasting success?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Many patients who discontinued ECT due to memory side effects or relapse respond well to a structured course of outpatient TMS therapy."
          }
        },
        {
          "@type": "Question",
          "name": "Is TMS therapy covered by insurance as an alternative to ECT?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Medicare and major commercial health insurers cover TMS therapy for treatment-resistant Major Depressive Disorder when prior antidepressant and therapy criteria are documented."
          }
        }
      ]
    }
  ]
}
SCHEMA;
$extra_css = '
    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    @media (max-width: 640px) { .bihero { padding: 8rem 0 3rem; } }
';
include __DIR__ . '/header.php';
?>

    <!-- Hero Section -->
    <section class="bihero" id="hero">
        <div class="bihero-orb-1"></div>
        <div class="bihero-orb-2"></div>
        <div class="container mx-auto px-4 max-w-6xl relative z-10">
            <div class="max-w-4xl mx-auto text-center reveal">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Treatment Comparison</span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">TMS Therapy vs. ECT: Key Differences in Depression Treatment</h1>
                <p class="text-lg sm:text-xl text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">Compare safety, memory preservation, anesthesia requirements, and daily recovery between Transcranial Magnetic Stimulation and Electroconvulsive Therapy.</p>
                <div class="flex flex-wrap justify-center gap-4 mb-10">
                    <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base">Verify Insurance &amp; Book TMS Consultation</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-4 text-xs font-medium text-white/75">
                    <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>FDA-Cleared Technology</span>
                    <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Medicare &amp; Commercial Insurance Accepted</span>
                    <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Zero Systemic Side Effects</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Metrics Ribbon -->
    <section class="py-12 bg-white border-b border-slate-100">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-3xl lg:text-4xl font-serif font-bold text-gold mb-1">83%</div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-slate-500">Clinical Response Rate</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-3xl lg:text-4xl font-serif font-bold text-gold mb-1">0</div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-slate-500">Systemic Drug Side Effects</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-3xl lg:text-4xl font-serif font-bold text-gold mb-1">20 Min</div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-slate-500">Daily Outpatient Sessions</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-3xl lg:text-4xl font-serif font-bold text-gold mb-1">100%</div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-slate-500">Insurance Navigation</div>
                </div>
            </div>
        </div>
    </section>

    <?php
$ai_summary_eyebrow = 'Clinical Summary & Key Facts';
$ai_summary_title = 'Quick Answer: TMS Therapy vs. ECT for Depression';
$ai_summary_answer = 'Both <a href="/tms-for-depression" class="text-gold underline font-semibold">TMS therapy</a> and ECT treat severe depression, but TMS uses targeted outpatient magnetic pulses with zero anesthesia, zero seizures, and zero memory loss—while ECT requires hospital anesthesia and triggers a controlled seizure. Led by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> in Edison and Kendall Park, NJ.';
$ai_summary_facts = [
    'Clinical Focus' => 'TMS Therapy vs. ECT Comparison (Outpatient Neuromodulation)',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified Psychiatrist)',
    'TMS Advantage' => 'Zero anesthesia, zero seizures, zero memory loss; drive right home',
    'Clinic Locations' => 'Edison (35-37 Progress St) & Kendall Park (3086 NJ-27 #10)',
    'Insurance Accepted' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Same-Week Consultations',
];
include __DIR__ . '/_ai-summary-partial.php';
?>
    <!-- Overview & Comparison Table Section -->
    <section class="py-16 md:py-24 bg-slate-50">
        <div class="container mx-auto px-4 max-w-5xl">
            <div class="bg-white rounded-2xl p-8 md:p-12 shadow-sm border border-slate-100">
                <span class="text-xs font-bold uppercase tracking-widest text-gold mb-3 block">Clinical Overview</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-6 leading-tight">Mechanism &amp; Procedure: How TMS Differs from ECT</h2>
                <div class="prose max-w-none text-slate-700 text-base md:text-lg leading-relaxed space-y-5">
                    <p>When <a href="/psychiatry/tms-for-treatment-resistant-depression" class="text-gold underline font-medium">treatment-resistant depression</a> does not improve with oral antidepressants, patients and families frequently compare two brain-based treatments: Transcranial Magnetic Stimulation (TMS) and Electroconvulsive Therapy (ECT). Although both improve mood circuitry, how they work—and how they affect daily life—differs substantially.</p>
                    <p>ECT is a hospital or surgical-suite procedure performed under general anesthesia and muscle relaxants in which an electrical current triggers a brief, controlled seizure across the brain. By contrast, TMS is an awake outpatient treatment performed in a reclining chair: an MRI-strength magnetic coil gently stimulates the left dorsolateral prefrontal cortex (DLPFC) with zero sedation, zero seizures, and immediate return to work or driving.</p>
                </div>

                <h3 class="text-2xl font-serif text-midnight mt-10 mb-4">Side-by-Side Comparison: TMS Therapy vs. ECT</h3>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left border-collapse bg-white">
                        <thead>
                            <tr class="bg-midnight text-white">
                                <th class="p-4 text-xs sm:text-sm font-semibold uppercase tracking-wider">Treatment Factor</th>
                                <th class="p-4 text-xs sm:text-sm font-semibold uppercase tracking-wider">TMS Therapy</th>
                                <th class="p-4 text-xs sm:text-sm font-semibold uppercase tracking-wider">ECT (Electroconvulsive)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-sm text-slate-700">
                            <tr>
                                <td class="p-4 font-semibold text-midnight">Energy Used</td>
                                <td class="p-4">Targeted MRI-strength magnetic pulses</td>
                                <td class="p-4">Electrical current across the brain</td>
                            </tr>
                            <tr class="bg-slate-50/60">
                                <td class="p-4 font-semibold text-midnight">Anesthesia &amp; Setting</td>
                                <td class="p-4"><strong>None</strong> — awake in outpatient office chair</td>
                                <td class="p-4">General anesthesia in hospital/surgical suite</td>
                            </tr>
                            <tr>
                                <td class="p-4 font-semibold text-midnight">Induces a Seizure?</td>
                                <td class="p-4"><strong>No</strong></td>
                                <td class="p-4">Yes (controlled seizure required)</td>
                            </tr>
                            <tr class="bg-slate-50/60">
                                <td class="p-4 font-semibold text-midnight">Memory Loss Risk</td>
                                <td class="p-4"><strong>Zero memory loss</strong> or cognitive impairment</td>
                                <td class="p-4">Short-term retrograde/anterograde memory risk</td>
                            </tr>
                            <tr>
                                <td class="p-4 font-semibold text-midnight">Recovery &amp; Driving</td>
                                <td class="p-4">Drive yourself home immediately</td>
                                <td class="p-4">Post-anesthesia recovery + escort required</td>
                            </tr>
                            <tr class="bg-slate-50/60">
                                <td class="p-4 font-semibold text-midnight">Insurance Coverage</td>
                                <td class="p-4">Covered by Medicare &amp; major NJ plans for MDD</td>
                                <td class="p-4">Covered for severe/urgent psychiatric indications</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- In-Depth Neuromodulation Science -->
    <section class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
                <div class="md:col-span-7">
                    <span class="text-xs font-bold uppercase tracking-widest text-gold mb-3 block">Safety &amp; Candidacy</span>
                    <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-6 leading-tight">Memory Protection &amp; Choosing the Right Treatment</h2>
                    <p class="text-slate-700 text-base md:text-lg leading-relaxed mb-5">The main concern patients raise about ECT is retrograde and anterograde memory loss alongside post-anesthesia disorientation. TMS carries zero risk of memory loss and no cognitive downtime—most patients return to work, school, or family duties right after their 20-minute session. Review our guide on <a href="/blog/does-tms-cause-memory-loss" class="text-gold underline font-medium">whether TMS causes memory loss</a> and <a href="/blog/is-tms-therapy-covered-by-insurance" class="text-gold underline font-medium">TMS insurance coverage</a>.</p>
                    <p class="text-slate-700 text-sm md:text-base leading-relaxed mb-6">While hospital-based ECT remains vital for acute emergencies such as severe catatonia or psychotic depression, FDA-cleared outpatient TMS is generally preferred first for adults seeking effective relief without anesthesia or cognitive side effects.</p>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <p class="text-slate-700 text-sm md:text-base font-medium">Reactivates underactive mood circuits in the prefrontal cortex.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <p class="text-slate-700 text-sm md:text-base font-medium">Promotes enduring synaptic neuroplasticity without systemic side effects.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <p class="text-slate-700 text-sm md:text-base font-medium">Zero anesthesia, zero memory loss, and immediate return to driving.</p>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-5 bg-midnight text-white p-8 rounded-2xl shadow-xl">
                    <h3 class="text-2xl font-serif font-bold text-gold-light mb-4">Board-Certified NJ Care</h3>
                    <p class="text-white/80 text-sm leading-relaxed mb-6">Under <a href="/dr-ritesh-amin" class="text-gold-light underline">Dr. Ritesh Amin, MD</a>, every TMS protocol is customized to your cortical motor-threshold mapping and diagnostic history.</p>
                    <div class="border-t border-white/10 pt-6 space-y-3 text-xs text-white/75">
                        <p>📍 <a href="/areas-we-serve/tms-therapy-edison-nj" class="hover:text-white underline">Edison:</a> 35-37 Progress St, Suite B, Edison, NJ 08820</p>
                        <p>📍 <a href="/areas-we-serve/tms-therapy-kendall-park-nj" class="hover:text-white underline">Kendall Park:</a> 3086 NJ-27 #10, Kendall Park, NJ 08824</p>
                        <p>📞 Phone: <a href="tel:+17323791797" class="text-gold-light font-semibold hover:underline">(732) 379-1797</a></p>
                        <p>🕒 Mon – Fri: 9:00 AM – 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/_tms-cta-banner.php'; ?>

<?php
$form_eyebrow = 'Free Insurance Check & Scheduling';
$form_heading = 'Compare TMS Therapy vs. ECT With Dr. Ritesh Amin';
$form_subtext = 'Verify your insurance coverage and book an in-person or telehealth evaluation in Edison or Kendall Park, NJ.';
include __DIR__ . '/_consultation-form-partial.php';
?>
    <!-- FAQ Section with Schema -->
    <section class="py-16 md:py-24 bg-slate-50">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-gold mb-3 block">Got Questions?</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-4">Frequently Asked Questions</h2>
                <p class="text-slate-600 text-base max-w-xl mx-auto">Clear answers on memory safety, anesthesia, insurance approval, and choosing between TMS therapy and ECT.</p>
            </div>
            <div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">Why do patients choose TMS therapy over ECT?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        Patients frequently choose TMS therapy over ECT because TMS treats treatment-resistant depression without general anesthesia, induced seizures, memory loss, or hospital recovery downtime—allowing you to drive yourself home after each 20-minute visit.
                    </div>
                </div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">Does TMS cause memory loss like ECT?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        No. While ECT can cause short-term retrograde or anterograde memory impairment and post-anesthesia confusion, TMS delivers localized magnetic pulses solely to mood circuitry and carries zero risk of memory loss or cognitive decline.
                    </div>
                </div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">When is ECT recommended instead of TMS therapy?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        Hospital-based ECT is typically reserved for urgent psychiatric emergencies such as severe catatonia, psychotic depression, or acute life-threatening refusal to eat or drink. For most adults with outpatient treatment-resistant depression, FDA-cleared TMS is preferred first.
                    </div>
                </div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">Can I try TMS if I previously had ECT without lasting success?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        Yes. Many patients who discontinued ECT due to memory side effects or relapse respond well to a structured course of outpatient TMS therapy.
                    </div>
                </div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">Is TMS therapy covered by insurance as an alternative to ECT?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        Yes. Medicare and major commercial health insurers approve TMS therapy for treatment-resistant Major Depressive Disorder when prior antidepressant and therapy criteria are documented.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA Banner -->
    <section class="py-16 bg-midnight text-white text-center relative overflow-hidden">
        <div class="container mx-auto px-4 max-w-4xl relative z-10">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-light mb-3 block">Take the First Step</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif mb-6">Reclaim Your Mental Wellness</h2>
            <p class="text-white/75 text-base md:text-lg max-w-2xl mx-auto mb-8">You do not have to rely on hospital anesthesia or risk memory side effects to treat depression. Consult Dr. Ritesh Amin in Edison or Kendall Park, NJ.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#consultation-form" class="btn btn-primary py-4 px-10 text-base shadow-lg shadow-gold/20">Book TMS Consultation &amp; Verify Insurance</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
            </div>
            <p class="text-sm text-white/50 mt-6">Also read our clinical guides: <a href="/blog/does-tms-cause-memory-loss" class="underline hover:text-white">Does TMS Cause Memory Loss?</a> · <a href="/blog/is-tms-legitimate" class="underline hover:text-white">Is TMS Therapy Legitimate?</a></p>
        </div>
    </section>

    <script>
    function toggleFaq(btn) {
        const content = btn.nextElementSibling;
        const svg = btn.querySelector('svg');
        const isOpen = !content.classList.contains('hidden');
        if (isOpen) {
            content.classList.add('hidden');
            svg.classList.remove('rotate-180');
        } else {
            content.classList.remove('hidden');
            svg.classList.add('rotate-180');
        }
    }
    </script>

<?php include __DIR__ . '/footer.php'; ?>
