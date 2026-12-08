<?php
// Meta Information
$page_title = 'What Is Spravato® (Esketamine)? NJ Coverage & Relief';
$page_desc = 'Learn what Spravato® (esketamine) nasal spray is, how it relieves treatment-resistant depression fast, REMS safety, and NJ insurance coverage. (732) 379-1797.';

// Structured Schema (MedicalWebPage + Drug/MedicalTherapy + BreadcrumbList + FAQPage)
$page_schema_json = <<<'SCHEMA'
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://drriteshamin.com/what-is-spravato#webpage",
      "url": "https://drriteshamin.com/what-is-spravato",
      "name": "What Is Spravato® (Esketamine)? NJ Coverage & Relief",
      "description": "Learn what Spravato® (esketamine) nasal spray is, how it relieves treatment-resistant depression fast, REMS safety, and NJ insurance coverage. (732) 379-1797.",
      "dateModified": "2026-12-08",
      "mainEntity": {
        "@type": "MedicalTherapy",
        "name": "Spravato® (Esketamine CIII) Nasal Spray Therapy",
        "description": "FDA-approved intranasal NMDA receptor antagonist administered in a REMS-certified outpatient clinic for treatment-resistant depression (TRD) and major depressive disorder with acute suicidal ideation."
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
        { "@type": "MedicalCondition", "name": "Treatment-Resistant Depression" },
        { "@type": "MedicalCondition", "name": "Major Depressive Disorder" },
        { "@type": "Drug", "name": "Esketamine Nasal Spray (Spravato)" }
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
          "name": "What Is Spravato® (Esketamine)?",
          "item": "https://drriteshamin.com/what-is-spravato"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is Spravato® and how does it work?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Spravato® (esketamine) is an FDA-approved prescription nasal spray for adults with treatment-resistant depression (TRD) and major depressive disorder with acute suicidal thoughts. Unlike oral SSRIs or SNRIs that act slowly on serotonin, esketamine targets NMDA glutamate receptors to promote rapid BDNF release and synaptic reconnection within hours to days."
          }
        },
        {
          "@type": "Question",
          "name": "Who qualifies as a good candidate for Spravato® in New Jersey?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Adults aged 18 and older diagnosed with Major Depressive Disorder who have not achieved adequate symptom relief after at least two oral antidepressants of adequate dose and duration—and who have no medical contraindications such as uncontrolled stage II hypertension, aneurysms, or active psychosis—are strong candidates for Spravato® evaluation."
          }
        },
        {
          "@type": "Question",
          "name": "Is Spravato® covered by health insurance and Medicare?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Because Spravato® is FDA-approved, it is widely covered by Medicare, Horizon BCBS of NJ, Aetna, Cigna, UnitedHealthcare, and commercial insurance plans once prior authorization criteria are met."
          }
        },
        {
          "@type": "Question",
          "name": "What happens during a two-hour Spravato® treatment session?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "After baseline blood-pressure checks, you self-administer the pre-measured nasal spray device in our private suite under clinical supervision. You then rest comfortably for a mandatory two-hour REMS observation period while our team monitors your vitals until any mild dissociation or dizziness subsides."
          }
        },
        {
          "@type": "Question",
          "name": "How is Spravato® different from IV ketamine therapy?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Spravato® uses the isolated S-enantiomer (esketamine) delivered via an FDA-approved nasal spray that is broadly covered by health insurance, whereas IV ketamine uses racemic ketamine delivered intravenously off-label and is usually self-pay."
          }
        },
        {
          "@type": "Question",
          "name": "Will I be able to drive myself home after a Spravato® session?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. Due to temporary sedation, slowed reaction times, or mild dissociation following dosing, federal REMS safety rules require a pre-arranged driver or rideshare home—you cannot drive until after a full night's sleep."
          }
        },
        {
          "@type": "Question",
          "name": "How many Spravato® sessions are needed?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A typical induction schedule begins with twice-weekly visits during weeks 1 to 4, steps down to once-weekly treatments during weeks 5 to 8, and continues with every-other-week or individualized maintenance dosing based on symptom response."
          }
        }
      ]
    }
  ]
}
SCHEMA;

// Hero Banner Data
$eyebrow = 'FDA-Approved Esketamine Nasal Spray · REMS-Certified Clinic';
$hero_title = 'FDA-Approved <span>Spravato® (Esketamine)</span> Therapy';
$hero_subtitle = 'Spravato® (esketamine) is an FDA-approved, insurance-covered nasal spray designed to lift treatment-resistant depression quickly when traditional daily antidepressants fall short.';
$hero_image = '/assets/images/spravato_hero.png';

// Introduction Section
$intro_title = 'Understanding Spravato® (Esketamine) &amp; How It Works';
$intro_paragraphs = [
    '<strong>Spravato® (esketamine CIII nasal spray)</strong> is the first FDA-approved prescription nasal spray specifically indicated for adults living with <strong>Treatment-Resistant Depression (TRD)</strong>—meaning depression that has not responded adequately to at least two oral antidepressants—and for depressive symptoms in adults with Major Depressive Disorder accompanied by acute suicidal ideation.',
    'Unlike standard daily pills that gradually adjust serotonin or norepinephrine over 4 to 8 weeks, Spravato® works directly on the brain\'s <strong>glutamate system (NMDA receptors)</strong>. This sparks a rapid surge of Brain-Derived Neurotrophic Factor (BDNF), helping rebuild weakened synaptic connections in mood circuits—often bringing measurable relief within 24 to 48 hours.',
    'Under federal REMS safety guidelines, Spravato® must be administered in a certified outpatient medical clinic. Led by board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-gold underline font-medium">Dr. Ritesh Amin, MD</a> at our <a href="/areas-we-serve/tms-therapy-edison-nj" class="text-gold underline font-medium">Edison</a> and <a href="/areas-we-serve/tms-therapy-kendall-park-nj" class="text-gold underline font-medium">Kendall Park, NJ</a> offices, you can explore certified <a href="/spravato-provider-near-me" class="text-gold underline font-medium">Spravato® treatment</a>, <a href="/what-is-ketamine-therapy" class="text-gold underline font-medium">IV ketamine infusions</a>, or non-medication <a href="/tms-therapy-nj" class="text-gold underline font-medium">TMS therapy</a> under one roof.'
];
$intro_image = '/assets/images/spravato_intro.png';

// Key Benefits Grid (6 symmetric cards for 3-column desktop / 2-column tablet layout)
$benefits_title = 'Why Patients Choose Spravato® (Esketamine)';
$key_benefits = [
    [
        'title' => 'Rapid Symptom Relief',
        'desc' => 'Many adults notice a meaningful easing of heavy mood and hopelessness within 24 hours to a few days rather than waiting months.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>'
    ],
    [
        'title' => 'Targets Glutamate &amp; BDNF',
        'desc' => 'Modulates NMDA glutamate receptors to stimulate synaptogenesis—repairing neural pathways untouched by standard SSRIs.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>'
    ],
    [
        'title' => 'Insurance &amp; Medicare Covered',
        'desc' => 'FDA approval unlocks broad coverage across Horizon BCBS of NJ, Aetna, Cigna, UnitedHealthcare, and Medicare with full prior-auth help.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    ],
    [
        'title' => 'REMS-Certified Supervision',
        'desc' => 'Self-administered nasal spray inside a tranquil private suite with continuous blood pressure and medical monitoring for 2 hours.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>'
    ],
    [
        'title' => 'Needle-Free Convenience',
        'desc' => 'Delivers therapeutic esketamine painlessly through a single-use nasal applicator—ideal if you prefer to avoid IV needles.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    ],
    [
        'title' => 'Multimodal Care Option',
        'desc' => 'Can be paired cleanly with ongoing psychiatric medication or <a href="/tms-for-depression" class="text-gold underline">TMS therapy</a> for stronger, longer-lasting remission.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>'
    ]
];

// Custom Comparison Table (Spravato vs Traditional Antidepressants)
$custom_table_title = 'Spravato® vs. Traditional Antidepressants';
$custom_table_headers = ['Clinical Factor', 'Traditional Oral Meds', 'Spravato® (Esketamine)'];
$custom_table_rows = [
    ['Speed of Relief', '4–8 weeks to notice improvement', 'Often noticed within 24–48 hours'],
    ['Brain Pathway', 'Serotonin / Norepinephrine', 'Glutamate System (NMDA Receptor)'],
    ['Neuroplasticity', 'Indirect, gradual effect', 'Rapid BDNF surge &amp; synaptic repair'],
    ['Dosing Setting', 'Daily home pill', 'Twice-weekly in-clinic nasal spray (induction)'],
    ['TRD Effectiveness', 'Drops sharply after 2 failed meds', 'Specifically FDA-approved for TRD'],
    ['Insurance &amp; Safety', 'Routine outpatient prescription', 'In-network REMS clinic + prior authorization']
];

// Dynamic FAQ Section (Synced with FAQPage JSON-LD)
$faqs = [
    [
        'question' => 'What is Spravato® and how does it work?',
        'answer' => 'Spravato® (esketamine) is an FDA-approved prescription nasal spray for adults with treatment-resistant depression (TRD) and major depressive disorder with acute suicidal thoughts. Unlike oral SSRIs or SNRIs that act slowly on serotonin, esketamine targets NMDA glutamate receptors to promote rapid BDNF release and synaptic reconnection within hours to days.'
    ],
    [
        'question' => 'Who qualifies as a good candidate for Spravato® in New Jersey?',
        'answer' => 'Adults aged 18 and older diagnosed with Major Depressive Disorder who have not achieved adequate symptom relief after at least two oral antidepressants of adequate dose and duration—and who have no contraindications such as uncontrolled stage II hypertension, aneurysms, or active psychosis—are strong candidates. Learn more in our guide on <a href="/blog/who-is-a-good-candidate-for-ketamine-therapy" class="text-gold underline">ketamine and Spravato® candidacy</a>.'
    ],
    [
        'question' => 'Is Spravato® covered by health insurance and Medicare?',
        'answer' => 'Yes. Because Spravato® is FDA-approved, it is widely covered by Medicare, Horizon BCBS of NJ, Aetna, Cigna, UnitedHealthcare, and commercial health plans once prior authorization criteria are met.'
    ],
    [
        'question' => 'What happens during a two-hour Spravato® treatment session?',
        'answer' => 'After baseline blood-pressure checks, you self-administer the pre-measured nasal spray device in our private suite under clinical supervision. You then rest comfortably for a mandatory two-hour REMS observation period while our team monitors your vitals until any mild dissociation or dizziness subsides.'
    ],
    [
        'question' => 'How is Spravato® different from IV ketamine therapy?',
        'answer' => 'Spravato® uses the isolated S-enantiomer (esketamine) delivered via an FDA-approved nasal spray broadly covered by health insurance, whereas <a href="/what-is-ketamine-therapy" class="text-gold underline">IV ketamine therapy</a> uses racemic ketamine infused intravenously off-label and is typically self-pay.'
    ],
    [
        'question' => 'Will I be able to drive home after a Spravato® session?',
        'answer' => 'No. Due to temporary sedation, slowed reaction times, or mild dissociation following dosing, federal REMS safety rules require a pre-arranged driver or rideshare home—you cannot drive until after a full night\'s sleep.'
    ],
    [
        'question' => 'How many Spravato® sessions are needed?',
        'answer' => 'A typical induction schedule begins with twice-weekly visits during weeks 1 to 4, steps down to once-weekly treatments during weeks 5 to 8, and continues with every-other-week or individualized maintenance dosing based on symptom response.'
    ]
];

// Include the master service template
include 'service-template.php';
?>
