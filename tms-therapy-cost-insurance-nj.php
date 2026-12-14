<?php
$page_title = 'TMS Cost & Insurance NJ | Horizon BCBS, Aetna & Medicare';
$page_desc = 'Check NJ TMS therapy costs, CPT codes (90867-90869) & Horizon BCBS, Aetna, Cigna & Medicare criteria. Free 24-hr benefit check in Edison. (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://drriteshamin.com/tms-therapy-cost-insurance-nj#webpage",
      "url": "https://drriteshamin.com/tms-therapy-cost-insurance-nj",
      "name": "TMS Therapy Cost & Insurance Coverage in NJ | Dr. Ritesh Amin",
      "description": "Understand TMS therapy costs and insurance coverage in New Jersey. Medicare, Horizon BCBS, Aetna, Cigna & UnitedHealthcare accepted. Call (732) 379-1797.",
      "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "Transcranial Magnetic Stimulation (TMS)",
        "procedureType": "NoninvasiveProcedure",
        "description": "Understand TMS therapy costs and insurance coverage in New Jersey. Medicare, Horizon BCBS, Aetna, Cigna & UnitedHealthcare accepted. Call (732) 379-1797.",
        "howPerformed": "Pulsed magnetic fields stimulate underactive neurons in the prefrontal cortex to restore balanced mood regulation."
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
        "areaServed": "New Jersey"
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
        "name": "New Jersey"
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
          "name": "Transcranial Magnetic Stimulation (TMS)",
          "item": "https://drriteshamin.com/tms-therapy-cost-insurance-nj"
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
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Insurance & Billing Guide</span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">TMS Therapy Cost & Insurance Coverage in New Jersey</h1>
                <p class="text-lg sm:text-xl text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">Transparent pricing, comprehensive insurance navigation, and flexible payment options.</p>
                <div class="flex flex-wrap justify-center gap-4 mb-10">
                    <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base">Verify Insurance &amp; Book TMS Consultation</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-4 text-xs font-medium text-white/75">
                    <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>FDA-Cleared Technology</span>
                    <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Medicare &amp; Commercial Insurance Accepted</span>
                    <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Non-Systemic Localized Profile</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Metrics Ribbon -->
    <section class="py-12 bg-white border-b border-slate-100">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-3xl lg:text-4xl font-serif font-bold text-gold mb-1">24 Hr</div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-slate-500">Benefit Verification</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-3xl lg:text-4xl font-serif font-bold text-gold mb-1">Local</div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-slate-500">Non-Systemic Profile</div>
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
$ai_summary_title = 'Quick Clinical Answers: TMS Therapy Cost & Insurance Coverage in New Jersey';
$ai_summary_answer = '<strong>TMS Therapy Cost & Insurance Coverage in New Jersey</strong> is offered by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> (ABPN Board-Certified Psychiatrist) at our Edison and Kendall Park, NJ clinics. Understand TMS therapy costs and insurance coverage in New Jersey. Medicare, Horizon BCBS, Aetna, Cigna & UnitedHealthcare accepted. Call (732) 379-1797.';
$ai_summary_facts = [
    'Clinical Focus' => 'TMS Therapy Cost & Insurance Coverage in New Jersey',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'Typical Session' => '20-minute outpatient TMS session',
    'Clinic Locations' => 'Edison, NJ (08820) & Kendall Park, NJ (08824)',
    'Insurance Accepted' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Same-Week Consultations',
];
include __DIR__ . '/_ai-summary-partial.php';
?>
    <!-- Overview Section -->
    <section class="py-16 md:py-24 bg-slate-50">
        <div class="container mx-auto px-4 max-w-5xl">
            <div class="bg-white rounded-2xl p-8 md:p-12 shadow-sm border border-slate-100">
                <span class="text-xs font-bold uppercase tracking-widest text-gold mb-3 block">Clinical Overview</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-6 leading-tight">How Much Does TMS Therapy Cost with Insurance in NJ?</h2>
                <div class="prose max-w-none text-slate-700 text-base md:text-lg leading-relaxed space-y-5">
                    <p>Navigating medical expenses should never stand between you and life-changing mental health recovery. In New Jersey, Transcranial Magnetic Stimulation (TMS) therapy is widely recognized by Medicare and commercial health insurers as an established, evidence-based treatment for Major Depressive Disorder and OCD.</p>
                    <p>For most insured patients, the out-of-pocket cost for TMS therapy is limited to standard specialist copayments or coinsurance, depending on your annual deductible. Because TMS is an in-network covered medical procedure, patients do not pay the full retail cost of treatment out of pocket. Our dedicated insurance verification team conducts a complimentary, full-benefit review prior to your initial session so you know your exact out-of-pocket obligation with zero surprises.</p>
                </div>

                <!-- NJ Payer & CPT Coverage Matrix (Information Gain for Search & AI Overview) -->
                <div class="mt-10 pt-8 border-t border-slate-200">
                    <h3 class="text-2xl font-serif font-bold text-midnight mb-3">2026 New Jersey TMS Insurance &amp; CPT Coverage Overview</h3>
                    <p class="text-sm text-slate-600 mb-5">Most New Jersey insurers cover TMS therapy for adults with Major Depressive Disorder under medical necessity policies billed using standard AMA CPT codes <strong>90867</strong> (initial motor threshold mapping), <strong>90868</strong> (daily treatment delivery), and <strong>90869</strong> (subsequent re-mapping).</p>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-midnight text-white">
                                <tr>
                                    <th class="p-3.5 font-semibold">NJ Insurance Plan</th>
                                    <th class="p-3.5 font-semibold">Primary Covered Diagnosis</th>
                                    <th class="p-3.5 font-semibold">Typical Medical Necessity Review</th>
                                    <th class="p-3.5 font-semibold">Patient Cost Structure</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                <tr>
                                    <td class="p-3.5 font-semibold text-midnight">Medicare Part B (NJ)</td>
                                    <td class="p-3.5 text-slate-700">Major Depressive Disorder (MDD)</td>
                                    <td class="p-3.5 text-slate-600">Prior antidepressant trial failure/intolerance documented per Novitas LCD criteria</td>
                                    <td class="p-3.5 text-slate-600">Part B coinsurance (often \$0 with Medigap secondary)</td>
                                </tr>
                                <tr>
                                    <td class="p-3.5 font-semibold text-midnight">Horizon BCBS NJ</td>
                                    <td class="p-3.5 text-slate-700">MDD &amp; Deep TMS for OCD (plan dependent)</td>
                                    <td class="p-3.5 text-slate-600">Typically 2–4 medication trials from distinct classes + psychotherapy trial</td>
                                    <td class="p-3.5 text-slate-600">In-network copay / coinsurance after deductible</td>
                                </tr>
                                <tr>
                                    <td class="p-3.5 font-semibold text-midnight">Aetna</td>
                                    <td class="p-3.5 text-slate-700">Moderate-to-Severe MDD</td>
                                    <td class="p-3.5 text-slate-600">Clinical Policy Bulletin: prior antidepressant history + PHQ-9 severity documentation</td>
                                    <td class="p-3.5 text-slate-600">Specialist copay / coinsurance; prior auth required</td>
                                </tr>
                                <tr>
                                    <td class="p-3.5 font-semibold text-midnight">UnitedHealthcare / Optum</td>
                                    <td class="p-3.5 text-slate-700">Treatment-Resistant MDD</td>
                                    <td class="p-3.5 text-slate-600">Optum medical necessity review confirming medication resistance/intolerance</td>
                                    <td class="p-3.5 text-slate-600">In-network or out-of-network benefits verified upfront</td>
                                </tr>
                                <tr>
                                    <td class="p-3.5 font-semibold text-midnight">Cigna &amp; Oxford</td>
                                    <td class="p-3.5 text-slate-700">Major Depressive Disorder</td>
                                    <td class="p-3.5 text-slate-600">Documented medication trials + baseline rating scale assessment</td>
                                    <td class="p-3.5 text-slate-600">Per-plan deductible/copay; full prior auth support</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">Also exploring <a href="/spravato-cost-insurance-nj" class="text-gold font-semibold underline">Spravato&reg; cost &amp; insurance in NJ</a> or comparing <a href="/tms-vs-spravato" class="text-gold font-semibold underline">TMS vs. Spravato</a>? See our full <a href="/insurance" class="text-gold font-semibold underline">accepted insurance plans directory</a>.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- In-Depth Neuromodulation Science -->
    <section class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
                <div class="md:col-span-7">
                    <span class="text-xs font-bold uppercase tracking-widest text-gold mb-3 block">Mechanism of Action</span>
                    <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-6 leading-tight">Insurance Pre-Authorization Assistance</h2>
                    <p class="text-slate-700 text-base md:text-lg leading-relaxed mb-6">Insurance providers generally require documentation that a patient has tried at least 2 to 4 antidepressant medications from different classes without achieving adequate symptom remission, or could not tolerate medication side effects. Dr. Ritesh Amin and our administrative team handle 100% of the prior authorization and appeal paperwork on your behalf to secure prompt coverage approval.</p>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <p class="text-slate-700 text-sm md:text-base font-medium">Reactivates dormant neural circuits in the prefrontal cortex.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <p class="text-slate-700 text-sm md:text-base font-medium">Promotes enduring synaptic neuroplasticity without chemical tolerance.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <p class="text-slate-700 text-sm md:text-base font-medium">Zero anesthesia, zero memory loss, and no post-session recovery downtime.</p>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-5 bg-midnight text-white p-8 rounded-2xl shadow-xl">
                    <h3 class="text-2xl font-serif font-bold text-gold-light mb-4">Board-Certified Care</h3>
                    <p class="text-white/80 text-sm leading-relaxed mb-6">Under the direct leadership of Dr. Ritesh Amin, MD, every treatment protocol is individualized to your anatomical mapping and diagnostic history.</p>
                    <div class="border-t border-white/10 pt-6 space-y-3 text-xs text-white/70">
                        <p>📍 Edison Medical Center, Edison, NJ</p>
                        <p>📞 Phone: <a href="tel:+17323791797" class="text-gold-light font-semibold hover:underline">(732) 379-1797</a></p>
                        <p>🕒 Mon - Fri: 9:00 AM – 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/_tms-cta-banner.php'; ?>

<?php
$form_eyebrow = 'Free Insurance Check & Scheduling';
$form_heading = 'Schedule Your Consultation: TMS Therapy Cost & Insurance Coverage in New Jersey';
$form_subtext = 'Verify your insurance coverage and book an in-person or telehealth evaluation with board-certified specialist Dr. Ritesh Amin, MD.';
include __DIR__ . '/_consultation-form-partial.php';
?>
    <!-- FAQ Section with Schema -->
    <section class="py-16 md:py-24 bg-slate-50">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-gold mb-3 block">Got Questions?</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-4">Frequently Asked Questions</h2>
                <p class="text-slate-600 text-base max-w-xl mx-auto">Helpful information about TMS therapy, insurance coverage, candidate qualification, and what to expect.</p>
            </div>
            <div>
                
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">Which insurance plans cover TMS therapy at your NJ clinic?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        We work with Medicare, Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, Oxford, QualCare, and most major PPO networks.
                    </div>
                </div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">What if I don't have insurance or my claim is denied?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        We offer competitive self-pay package rates and flexible third-party healthcare financing options with low monthly installments.
                    </div>
                </div>
                <div class="border border-slate-200 rounded-xl overflow-hidden mb-4 bg-white shadow-sm">
                    <button class="w-full text-left p-5 font-semibold text-midnight flex justify-between items-center hover:text-gold transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="text-base md:text-lg">How long does insurance pre-authorization take for TMS?</span>
                        <svg class="w-5 h-5 text-gold transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="hidden px-5 pb-5 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100 pt-3">
                        Most pre-authorizations in New Jersey are completed within 5 to 10 business days once your medical history and clinical evaluation notes are submitted.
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
            <p class="text-white/75 text-base md:text-lg max-w-2xl mx-auto mb-8">You do not have to struggle in silence with treatment-resistant depression or anxiety. Dr. Ritesh Amin and our dedicated team are ready to help you recover.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#consultation-form" class="btn btn-primary py-4 px-10 text-base shadow-lg shadow-gold/20">Book TMS Consultation &amp; Verify Insurance</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
            </div>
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

<section class="py-12 bg-beige" id="related-care" aria-label="Related care">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-2xl font-serif text-midnight font-bold mb-4">Related Care at Our NJ Clinics</h2>
        <ul class="grid sm:grid-cols-2 gap-3 text-base">
            <li><a href="/spravato-cost-insurance-nj" class="text-gold font-semibold hover:underline">Spravato cost and insurance coverage in NJ</a></li>
            <li><a href="/tms-vs-spravato" class="text-gold font-semibold hover:underline">TMS vs Spravato: how to choose</a></li>
            <li><a href="/treatment-resistant-depression-nj" class="text-gold font-semibold hover:underline">Treatment-resistant depression options in NJ</a></li>
            <li><a href="/treatments" class="text-gold font-semibold hover:underline">All treatments we offer</a></li>
        </ul>
        <p class="mt-6 text-gray-600">Questions or ready to book? Call <a href="tel:+17323791797" class="text-gold font-semibold">(732) 379-1797</a> or use our <a href="/contact" class="text-gold font-semibold">contact form</a>.</p>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
