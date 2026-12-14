<?php
$page_title = 'TMS Therapy in Edison, NJ | FDA-Cleared | Dr. Ritesh Amin';
$page_desc = 'TMS therapy at our Edison, NJ clinic on Progress St: FDA-cleared for depression and OCD, daily sessions, no anesthesia. Free insurance check: 732-379-1797.';
$body_class = 'bg-beige font-sans';
$extra_css = '
    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    @media (max-width: 640px) { .bihero { padding: 8rem 0 3rem; } }
';
$page_schema_json = <<<'SCHEMA'
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://drriteshamin.com/areas-we-serve/tms-therapy-edison-nj#webpage",
      "url": "https://drriteshamin.com/areas-we-serve/tms-therapy-edison-nj",
      "name": "TMS Therapy in Edison, NJ | FDA-Cleared Care | Dr. Ritesh Amin",
      "description": "FDA-cleared TMS therapy in Edison, NJ at 35-37 Progress St. Depression, OCD, and anxiety care by Dr. Ritesh Amin, MD. Insurance accepted. Call (732) 379-1797.",
      "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "Transcranial Magnetic Stimulation (TMS) Therapy in Edison, NJ",
        "procedureType": "NoninvasiveProcedure",
        "description": "FDA-cleared Deep TMS and standard rTMS therapy for depression, OCD, anxiety, PTSD, and select neurological conditions at our Edison, NJ clinic.",
        "howPerformed": "Physician-supervised brain mapping and 20-to-40-minute outpatient magnetic pulse sessions led by ABPN board-certified psychiatrist Dr. Ritesh Amin, MD."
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
        "areaServed": "Edison, NJ"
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
        "name": "Edison, NJ"
      }
    },
    {
      "@type": "MedicalClinic",
      "@id": "https://drriteshamin.com/#clinic-edison",
      "name": "Dr. Ritesh Amin, MD — TMS Therapy & Psychiatry (Edison)",
      "url": "https://drriteshamin.com/areas-we-serve/tms-therapy-edison-nj",
      "telephone": "+1-732-379-1797",
      "medicalSpecialty": [
        "Psychiatry",
        "Neurology"
      ],
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "35-37 Progress St, Suite AA5",
        "addressLocality": "Edison",
        "addressRegion": "NJ",
        "postalCode": "08820",
        "addressCountry": "US"
      },
      "openingHoursSpecification": [
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday"
          ],
          "opens": "09:00",
          "closes": "17:00"
        }
      ],
      "areaServed": [
        "Edison, NJ",
        "Metuchen, NJ",
        "Highland Park, NJ",
        "Iselin, NJ",
        "Woodbridge, NJ",
        "Middlesex County, NJ"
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
          "name": "TMS Therapy NJ",
          "item": "https://drriteshamin.com/tms-therapy-nj"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "TMS Therapy in Edison, NJ",
          "item": "https://drriteshamin.com/areas-we-serve/tms-therapy-edison-nj"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://drriteshamin.com/areas-we-serve/tms-therapy-edison-nj#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Where is your TMS clinic located in Edison, NJ?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our Edison clinic is located at 35-37 Progress St, Suite AA5, Edison, NJ 08820, with easy access from Route 1, Route 27, I-287, and the Garden State Parkway, plus free step-free parking outside."
          }
        },
        {
          "@type": "Question",
          "name": "What does a TMS session feel like?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Patients feel a light, rhythmic tapping sensation on the scalp along with a mild clicking sound. There is no anesthesia or downtime, and most patients read, listen to audiobooks, or watch TV during the 20-to-40-minute visit."
          }
        },
        {
          "@type": "Question",
          "name": "Does TMS therapy in Edison require a referral?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A physician referral can help streamline records, but it is not required. You can self-refer by calling (732) 379-1797 or requesting an evaluation directly with Dr. Ritesh Amin's Edison office."
          }
        },
        {
          "@type": "Question",
          "name": "Is TMS therapy covered by insurance at your Edison clinic?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. TMS therapy for major depressive disorder and OCD is covered by Medicare and major commercial plans including Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, and Oxford. Our Edison team verifies benefits and handles prior authorizations upfront."
          }
        },
        {
          "@type": "Question",
          "name": "How many TMS sessions are needed?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A standard FDA-cleared TMS course typically consists of 30 to 36 outpatient sessions administered 5 days per week over 6 to 7 weeks, followed by a brief taper."
          }
        },
        {
          "@type": "Question",
          "name": "Does TMS help both psychiatric and neurological conditions?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. TMS is FDA-cleared for major depression, anxious depression, and OCD, and is also utilized in evidence-based neuromodulation protocols for PTSD, chronic migraine, stroke recovery, Parkinson's symptoms, and neuropathic pain under Dr. Amin's dual psychiatry and neurology supervision."
          }
        }
      ]
    }
  ]
}
SCHEMA;
include __DIR__ . '/../header.php';
include __DIR__ . '/../_locations-tab.php';
?>

    <!-- Hero -->
    <section class="bihero" id="hero">
        <div class="bihero-orb-1"></div>
        <div class="bihero-orb-2"></div>
        <div class="container mx-auto px-4 max-w-7xl relative z-10">
            <div class="max-w-5xl mx-auto text-center reveal">
                <h1 class="text-4xl lg:text-5xl font-serif text-white leading-tight mb-4">TMS Therapy in Edison, NJ</h1>
                <h2 class="text-lg lg:text-xl font-sans text-white/80 font-medium tracking-wide mb-6">
                    FDA-cleared brain stimulation <span class="text-gold-light">and board-certified psychiatric &amp; neurological care right in Edison.</span>
                </h2>
                <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
                <p class="text-lg text-white/75 max-w-xl mx-auto leading-relaxed mb-8">
                    Residents of Edison, NJ have access to advanced, FDA-cleared Transcranial Magnetic Stimulation (TMS) therapy with <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin</a>. Conveniently located near Edison, our practice provides personalized, non-invasive, medication-free treatment for depression, anxiety, OCD, and select neurological conditions. Our goal is to help patients achieve lasting symptom relief and improve their overall quality of life.
                </p>
                <div class="flex flex-wrap justify-center gap-4 mb-8">
                    <a href="#consultation-form" class="btn btn-primary shadow-lg shadow-gold/20">Verify Insurance &amp; Book TMS Consultation</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><span>Call (732) 379-1797</span></a>
                </div>
                <div class="flex flex-wrap justify-center gap-3">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-white/80 border border-white/20 bg-white/5"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>FDA-Cleared</span>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-white/80 border border-white/20 bg-white/5"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Insurance Accepted</span>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium text-white/80 border border-white/20 bg-white/5"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Personalized Care</span>
                </div>
            </div>
        </div>
    </section>

    <?php
$ai_summary_eyebrow = 'Local Clinic Guide · Edison, NJ';
$ai_summary_title = 'Quick Facts: TMS Therapy Serving Edison, NJ';
$ai_summary_answer = 'Residents of <strong>Edison, NJ</strong> have direct access to FDA-cleared TMS therapy, Deep TMS, Spravato®, and psychiatric &amp; neurological care with <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> (ABPN Board-Certified) at our Edison (08820) and Kendall Park (08824) offices.';
$ai_summary_facts = [
    'Edison Office Address' => '35-37 Progress St, Suite AA5, Edison, NJ 08820',
    'Treatments Offered' => 'BrainsWay® Deep TMS, Magstim® rTMS, Spravato®, Ketamine, Med Mgmt',
    'Conditions Treated' => 'Depression, Anxiety, OCD, PTSD, Migraine, Stroke, ADHD',
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'Insurance Accepted' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Direct Scheduling' => '(732) 379-1797 • Free Benefit Verification',
];
include dirname(__DIR__) . '/_ai-summary-partial.php';
?>
    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container services-container">
            <div class="services-header reveal">
                <div class="services-title-wrapper">
                    <span class="eyebrow">Our Services</span>
                    <h2 class="section-title">TMS Services We Offer in Edison, NJ</h2>
                    <p class="services-header-desc">Comprehensive brain stimulation and psychiatric care tailored to your unique needs.</p>
                </div>
            </div>

            <div class="trust-grid reveal delay-1">
                <!-- Psychiatry TMS -->
                <div class="trust-card">
                    <span class="trust-card-num">01</span>
                    <div class="trust-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                    </div>
                    <h3>Psychiatry TMS</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Major Depression</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Treatment-Resistant Depression</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Generalized Anxiety Disorder</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>OCD &amp; PTSD</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Panic Disorder &amp; Bipolar Depression</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>ADHD</li>
                    </ul>
                </div>

                <!-- Neurology TMS -->
                <div class="trust-card">
                    <span class="trust-card-num">02</span>
                    <div class="trust-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <h3>Neurology TMS</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Brain Injury &amp; Trauma</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Stroke Recovery</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Parkinson's Disease</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Alzheimer's &amp; Dementia</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Chronic Migraine &amp; Neuropathic Pain</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Fibromyalgia &amp; Huntington's</li>
                    </ul>
                </div>

                <!-- Other Treatments -->
                <div class="trust-card">
                    <span class="trust-card-num">03</span>
                    <div class="trust-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                    </div>
                    <h3>Other Treatments</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg><a href="/what-is-spravato">Spravato</a>&reg; (Esketamine) Therapy</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Ketamine Infusion Therapy</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Medication Management</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>Pharmacogenetic Testing</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-gold mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>General Psychiatric Consultation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Conditions Section -->
    <section class="specialties-section bg-beige-dark" id="conditions">
        <div class="container">
            <div class="section-header center reveal">
                <span class="eyebrow">Conditions We Treat</span>
                <h2 class="section-title">Conditions We Treat in Edison, NJ</h2>
                <p class="section-subtitle">Dr. Amin specializes in treating a wide spectrum of psychiatric and neurological conditions using advanced TMS technology.</p>
            </div>

            <div class="silo-container">
                <!-- Mental Health -->
                <div class="silo-block reveal">
                    <div class="silo-header">
                        <span class="silo-num">01</span>
                        <div class="silo-title-group">
                            <div class="silo-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </div>
                            <h3>Mental Health</h3>
                        </div>
                    </div>
                    <div class="silo-chips">
                        <a href="/psychiatry/tms-for-major-depression" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 17.58A5 5 0 0 0 18 8h-1.26A8 8 0 1 0 4 15.25"/><line x1="8" y1="19" x2="8" y2="21"/><line x1="8" y1="13" x2="8" y2="15"/><line x1="16" y1="19" x2="16" y2="21"/><line x1="16" y1="13" x2="16" y2="15"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="12" y1="15" x2="12" y2="17"/></svg></span>Depression <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/psychiatry/tms-for-generalized-anxiety" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"/></svg></span>Anxiety <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/psychiatry/tms-for-ocd" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg></span>OCD <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/psychiatry/tms-for-ptsd" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>PTSD <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <div class="basis-full h-0"></div>
                        <a href="/psychiatry/tms-for-adhd" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span>ADHD <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/psychiatry/tms-for-bipolar-depression" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg></span>Bipolar Disorder <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                    </div>
                </div>

                <!-- Neurological -->
                <div class="silo-block reveal delay-1">
                    <div class="silo-header">
                        <span class="silo-num">02</span>
                        <div class="silo-title-group">
                            <div class="silo-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                            </div>
                            <h3>Neurological</h3>
                        </div>
                    </div>
                    <div class="silo-chips">
                        <a href="/neurology/tms-for-parkinsons-symptoms" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0"/><path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2"/><path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"/><path d="M6 14v0a4 4 0 0 0 4 4h4a4 4 0 0 0 4-4v-2.5"/></svg></span>Parkinson's Disease <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/neurology/tms-for-stroke-recovery" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg></span>Stroke Recovery <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/neurology/tms-for-alzheimers-dementia" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="6" height="6"/><path d="M15 9V7a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v2"/><path d="M9 15v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2"/><line x1="20" y1="13" x2="22" y2="13"/><line x1="2" y1="13" x2="4" y2="13"/><line x1="13" y1="2" x2="13" y2="4"/><line x1="13" y1="20" x2="13" y2="22"/></svg></span>Alzheimer's Disease <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/neurology/tms-for-migraine" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></span>Chronic Migraine <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/neurology/tms-for-neuropathic-pain" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg></span>Neuropathy <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                        <a href="/neurology/tms-for-movement-disorders" class="condition-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="5 9 2 12 5 15"/><polyline points="9 5 12 2 15 5"/><polyline points="15 19 12 22 9 19"/><polyline points="19 9 22 12 19 15"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="12" y1="2" x2="12" y2="22"/></svg></span>Movement Disorders <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="trust-section" id="why-choose">
        <div class="container">
            <div class="section-header center reveal">
                <span class="eyebrow">Why Choose Us</span>
                <h2 class="section-title">Why Choose Dr. Ritesh Amin?</h2>
                <p class="section-subtitle">Experience the difference of expert-led, personalized TMS therapy.</p>
            </div>

            <div class="trust-stats reveal delay-1">
                <div class="trust-stat">
                    <span class="trust-stat-num">500<span class="trust-stat-sym">+</span></span>
                    <span class="trust-stat-label">Patients Treated</span>
                </div>
                <div class="trust-stat-divider"></div>
                <div class="trust-stat">
                    <span class="trust-stat-num">15<span class="trust-stat-sym">+</span></span>
                    <span class="trust-stat-label">Years Experience</span>
                </div>
                <div class="trust-stat-divider"></div>
                <div class="trust-stat">
                    <span class="trust-stat-num">4.9<span class="trust-stat-sym">★</span></span>
                    <span class="trust-stat-label">Patient Rating</span>
                </div>
                <div class="trust-stat-divider"></div>
                <div class="trust-stat">
                    <span class="trust-stat-num">FDA</span>
                    <span class="trust-stat-label">Cleared Treatment</span>
                </div>
            </div>

            <div class="trust-grid reveal delay-1">
                <div class="trust-card">
                    <span class="trust-card-num">01</span>
                    <div class="trust-icon"><span class="material-icons" style="font-size:2rem; color:var(--color-gold);">health_and_safety</span></div>
                    <h3>ABPN Board-Certified Psychiatrist</h3>
                    <p>Dr. Amin is board-certified by the American Board of Psychiatry and Neurology with specialized training in neuromodulation.</p>
                </div>
                <div class="trust-card">
                    <span class="trust-card-num">02</span>
                    <div class="trust-icon"><span class="material-icons" style="font-size:2rem; color:var(--color-gold);">bolt</span></div>
                    <h3>FDA-Cleared TMS Technology</h3>
                    <p>We use the latest FDA-cleared TMS devices to ensure safe, effective, and precise brain stimulation treatments.</p>
                </div>
                <div class="trust-card">
                    <span class="trust-card-num">03</span>
                    <div class="trust-icon"><span class="material-icons" style="font-size:2rem; color:var(--color-gold);">tune</span></div>
                    <h3>Personalized Treatment Plans</h3>
                    <p>Every treatment plan is customized based on your unique brain activity, symptoms, and health goals.</p>
                </div>
                <div class="trust-card">
                    <span class="trust-card-num">04</span>
                    <div class="trust-icon"><span class="material-icons" style="font-size:2rem; color:var(--color-gold);">favorite_border</span></div>
                    <h3>Dual Expertise: Psychiatry &amp; Neurology</h3>
                    <p>Dr. Amin brings a comprehensive understanding of both psychiatric and neurological conditions for integrated care.</p>
                </div>
                <div class="trust-card">
                    <span class="trust-card-num">05</span>
                    <div class="trust-icon"><span class="material-icons" style="font-size:2rem; color:var(--color-gold);">location_on</span></div>
                    <h3>Edison Office &amp; Free Parking</h3>
                    <p>Located at 35-37 Progress St, Suite AA5, Edison, NJ 08820—minutes from Route 1, Route 27, I-287, and the Garden State Parkway with step-free parking.</p>
                </div>
                <div class="trust-card">
                    <span class="trust-card-num">06</span>
                    <div class="trust-icon"><span class="material-icons" style="font-size:2rem; color:var(--color-gold);">verified</span></div>
                    <h3>In-Network NJ Insurance Support</h3>
                    <p>In-network with Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, and Oxford. Our Edison team handles benefit checks and prior authorizations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Treatment Process -->
    <section class="journey-section bg-beige-dark" id="process">
        <div class="container">
            <div class="section-header center reveal">
                <span class="eyebrow">Your Path to Wellness</span>
                <h2 class="section-title">Your TMS Treatment Journey</h2>
                <p class="section-subtitle">A clear, supportive path from your first call to lasting relief.</p>
            </div>
            <div class="journey-steps-grid reveal delay-1">
                <div class="journey-step-card">
                    <div class="journey-step-num">01</div>
                    <div class="journey-step-connector"></div>
                    <h3>Consultation &amp; Evaluation</h3>
                    <p>A comprehensive assessment of your medical history, symptoms, and treatment goals to determine if TMS is right for you.</p>
                </div>
                <div class="journey-step-card">
                    <div class="journey-step-num">02</div>
                    <div class="journey-step-connector"></div>
                    <h3>Personalized Treatment Plan</h3>
                    <p>Dr. Amin designs a tailored TMS protocol targeting the specific brain regions involved in your condition.</p>
                </div>
                <div class="journey-step-card">
                    <div class="journey-step-num">03</div>
                    <div class="journey-step-connector"></div>
                    <h3>TMS Therapy Sessions</h3>
                    <p>Daily outpatient sessions lasting 20-40 minutes. No anesthesia, no downtime — return to your routine immediately.</p>
                </div>
                <div class="journey-step-card">
                    <div class="journey-step-num">04</div>
                    <div class="journey-step-connector"></div>
                    <h3>Progress Monitoring &amp; Follow-Up</h3>
                    <p>Regular assessments to track improvement, adjust protocols as needed, and ensure lasting results.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Dr. Amin -->
    <section class="about-section about-section-light" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image reveal">
                    <div class="about-img-frame">
                        <img src="/assets/images/dr-ritesh-hero.webp" alt="Dr. Ritesh Amin Providing Care" class="portrait-img">
                    </div>
                </div>
                <div class="about-content reveal delay-1">
                    <span class="eyebrow">Meet Your Doctor</span>
                    <h2 class="section-title">Dr. Ritesh Amin, MD</h2>
                    <div class="about-title-rule"></div>
                    <div class="about-cred-tags">
                        <span class="about-cred-tag">ABPN Certified</span>
                        <span class="about-cred-tag">TMS Specialist</span>
                        <span class="about-cred-tag">NJ Licensed</span>
                    </div>
                    <p class="lead-text">Board-Certified Psychiatrist specializing in Treatment-Resistant Depression and Advanced TMS Therapy.</p>
                    <p>Recognized for his compassionate care in Edison, Dr. Amin integrates the latest advancements in TMS therapy with a holistic understanding of mental health. He empowers his patients to regain control of their lives through innovative, evidence-based treatment strategies.</p>
                    <p>With extensive clinical experience, Dr. Amin is dedicated to providing compassionate, evidence-based care to patients in Edison and throughout central New Jersey. His personal philosophy centers around treating the whole person, not just the symptoms, ensuring each patient receives a tailored approach to their mental wellness.</p>
                    <ul class="credentials-list">
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Diplomate, American Board of Psychiatry and Neurology (ABPN)</li>
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Board Certified by the ABPN</li>
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Specialized expertise in Neuromodulation</li>
                    </ul>
                    <a href="#consultation-form" class="btn btn-primary mt-6">Verify Insurance &amp; Book TMS Consultation</a>
                </div>
            </div>
        </div>
    </section>

    <?php include dirname(__DIR__) . '/_tms-cta-banner.php'; ?>

<?php include dirname(__DIR__) . '/_reviews-partial.php'; ?>

<?php
$form_eyebrow = 'Edison Clinic · 35-37 Progress St · Free Insurance Check';
$form_heading = 'Schedule Your TMS Consultation in Edison, NJ';
$form_subtext = 'Verify your insurance benefits and book an evaluation with Dr. Ritesh Amin at our Edison office (08820).';
include dirname(__DIR__) . '/_consultation-form-partial.php';
?>
    <!-- FAQ Section -->
    <section class="tms-section bg-white" id="faq">
        <div class="container tms-container">
            <div class="tms-grid header-align-start items-start">
                <div class="tms-content reveal w-full lg:max-w-4xl mx-auto col-span-1 lg:col-span-2 text-center lg:text-left">
                    <span class="eyebrow mx-auto lg:mx-0">Got Questions?</span>
                    <h2 class="section-title text-center lg:text-left">Frequently Asked Questions</h2>
                    <p class="tms-para text-center lg:text-left max-w-2xl mx-auto lg:mx-0">Answers about TMS therapy, insurance coverage, and visiting our Edison, NJ clinic.</p>

                    <div class="tms-accordion mt-10 text-left">
                        <div class="accordion-item active">
                            <div class="accordion-header">
                                <h3>Where is your TMS clinic located in Edison, NJ?</h3>
                                <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                            </div>
                            <div class="accordion-body">
                                <p>Our Edison clinic is located at 35-37 Progress St, Suite AA5, Edison, NJ 08820, with easy access from Route 1, Route 27, I-287, and the Garden State Parkway, plus free step-free parking outside.</p>
                            </div>
                        </div>
                        <div class="accordion-item ">
                            <div class="accordion-header">
                                <h3>What does a TMS session feel like?</h3>
                                <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                            </div>
                            <div class="accordion-body">
                                <p>Patients feel a light, rhythmic tapping sensation on the scalp along with a mild clicking sound. There is no anesthesia or downtime, and most patients read, listen to audiobooks, or watch TV during the 20-to-40-minute visit.</p>
                            </div>
                        </div>
                        <div class="accordion-item ">
                            <div class="accordion-header">
                                <h3>Does TMS therapy in Edison require a referral?</h3>
                                <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                            </div>
                            <div class="accordion-body">
                                <p>A physician referral can help streamline records, but it is not required. You can self-refer by calling (732) 379-1797 or requesting an evaluation directly with Dr. Ritesh Amin's Edison office.</p>
                            </div>
                        </div>
                        <div class="accordion-item ">
                            <div class="accordion-header">
                                <h3>Is TMS therapy covered by insurance at your Edison clinic?</h3>
                                <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                            </div>
                            <div class="accordion-body">
                                <p>Yes. TMS therapy for major depressive disorder and OCD is covered by Medicare and major commercial plans including Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, and Oxford. Our Edison team verifies benefits and handles prior authorizations upfront.</p>
                            </div>
                        </div>
                        <div class="accordion-item ">
                            <div class="accordion-header">
                                <h3>How many TMS sessions are needed?</h3>
                                <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                            </div>
                            <div class="accordion-body">
                                <p>A standard FDA-cleared TMS course typically consists of 30 to 36 outpatient sessions administered 5 days per week over 6 to 7 weeks, followed by a brief taper.</p>
                            </div>
                        </div>
                        <div class="accordion-item ">
                            <div class="accordion-header">
                                <h3>Does TMS help both psychiatric and neurological conditions?</h3>
                                <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                            </div>
                            <div class="accordion-body">
                                <p>Yes. TMS is FDA-cleared for major depression, anxious depression, and OCD, and is also utilized in evidence-based neuromodulation protocols for PTSD, chronic migraine, stroke recovery, Parkinson's symptoms, and neuropathic pain under Dr. Amin's dual psychiatry and neurology supervision.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section class="closing-cta" id="take-action">
        <div class="container text-center reveal">
            <h2 class="section-title text-white">Ready to Start TMS Therapy in Edison?</h2>
            <p class="section-subtitle text-white/70 mb-8">Visit us at 35-37 Progress St, Suite AA5 in Edison or schedule your consultation today.</p>
            <div class="flex flex-wrap justify-center gap-4 mt-6">
                <a href="tel:+17323791797" class="btn btn-primary py-4 px-10 rounded-full text-lg shadow-[0_10px_30px_rgba(37,111,168,0.4)] hover:-translate-y-1 transition-transform">Call (732) 379-1797</a>
                <a href="#consultation-form" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all py-4 px-10 rounded-full text-lg">Verify Insurance &amp; Book TMS Consultation</a>
            </div>
        </div>
    </section>

<?php 
if ('{name}' === 'Kendall Park') {
    $custom_map_url = "https://maps.google.com/maps?q=Dr.+Ritesh+Amin,+3086+Route+27,+Kendall+Park,+NJ+08824&t=&z=14&ie=UTF8&iwloc=&output=embed";
}
include dirname(__DIR__) . '/_related-posts.php';
include __DIR__ . '/../footer.php'; 
?>