<?php
// Meta Information
$page_title = 'What Is Ketamine Therapy for Depression? | Dr. Ritesh Amin';
$page_desc = 'How IV ketamine works for depression, who may be a candidate, side effects and costs, explained by Dr. Ritesh Amin in Edison, NJ. Questions? 732-379-1797.';

// Hero Banner Data
$eyebrow = 'Advanced Biological Psychiatry';
$hero_title = 'Precision Ketamine <span>Infusion</span> Therapy';
$hero_subtitle = 'Clinical Ketamine therapy provides profound, rapid relief for individuals struggling with severe depression, PTSD, and chronic pain by stimulating brain-derived neurotrophic factor (BDNF).';
$hero_image = 'assets/images/ketamine_hero.png';

// Introduction Section
$intro_title = 'Rewiring the Brain for Hope';
$intro_paragraphs = [
    'Ketamine is a dissociative anesthetic that, when administered in precise sub-anesthetic doses via IV infusion, has been shown to produce rapid and robust antidepressant effects. It works by targeting NMDA receptors, promoting the growth of new neural connections in areas of the brain affected by depression.',
    'Our Edison clinic provides a luxury, medically-monitored environment for Ketamine infusions. If you\'re also considering alternative treatments, learn more about <a href="/psychiatry-tms-therapy" class="text-gold underline">TMS therapy for depression</a> or <a href="/what-is-spravato" class="text-gold underline">Spravato</a>.'
];
$intro_image = 'assets/images/ketamine_intro.png';

// Key Benefits Grid
$key_benefits = [
    [
        'title' => 'Rapid Efficacy',
        'desc' => 'Relief can often be felt within hours of the first infusion, making it a critical tool for acute depressive episodes.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>'
    ],
    [
        'title' => 'High Success Rate',
        'desc' => 'Up to 70% of patients who have not responded to traditional medications find significant relief with Ketamine.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>'
    ],
    [
        'title' => 'Precision Dosing',
        'desc' => 'Intravenous (IV) administration allows for 100% bioavailability and the most precise control over treatment.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    ],
    [
        'title' => 'Chronic Pain Relief',
        'desc' => 'Beyond mental health, Ketamine is highly effective for managing complex regional pain syndrome (CRPS) and migraines.',
        'icon_svg' => '<svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>'
    ]
];

// Custom Comparison Table (Ketamine vs TMS)
$custom_table_title = 'Ketamine vs. TMS Therapy';
$custom_table_headers = ['Comparison', 'TMS Therapy', 'Ketamine Infusion'];
$custom_table_rows = [
    ['Type of Treatment', 'Magnetic Stimulation', 'Intravenous Medication'],
    ['Primary Use', 'Moderate to Severe Depression', 'Severe Depression & Chronic Pain'],
    ['In-Clinic Time', '20-30 minutes per day', '60-90 minutes per session'],
    ['Sensation', 'Tapping on the scalp', 'Deep relaxation/Dissociation'],
    ['Duration', '6-week daily protocol', 'Series of 6 infusions over 2-3 weeks']
];

// Dynamic FAQ Section
$faqs = [
    [
        'question' => 'Is Ketamine therapy safe?',
        'answer' => 'Yes. When administered in a controlled clinical setting by trained medical professionals, sub-anesthetic Ketamine is very safe. We monitor your vitals throughout the entire process.'
    ],
    [
        'question' => 'What does the infusion feel like?',
        'answer' => 'Most patients describe a pleasant state of deep relaxation or a light "floating" sensation. Some experience mild colorful visuals or a shift in perspective, which usually fades quickly after the infusion ends.'
    ],
    [
        'question' => 'How many infusions do I need?',
        'answer' => 'The standard protocol is a series of 6 infusions over 2 to 3 weeks. After the initial series, many patients maintain their progress with monthly "booster" infusions.'
    ],
    [
        'question' => 'Does insurance cover Ketamine infusions?',
        'answer' => 'Currently, IV Ketamine is often considered off-label and may not be covered by all insurance plans. However, we provide superbills for out-of-network reimbursement and offer financing options.'
    ],
    [
        'question' => 'How is Ketamine therapy different from standard antidepressants?',
        'answer' => 'While traditional antidepressants (SSRIs) take weeks to build up in your system, Ketamine works immediately on the glutamate system, rapidly generating new neural connections and often lifting depression within hours.'
    ],
    [
        'question' => 'Can Ketamine cure my suicidal thoughts?',
        'answer' => 'Ketamine is renowned for its unique, rapid anti-suicidal properties. Many patients report a complete cessation of suicidal ideation within 24 hours of their first infusion.'
    ],
    [
        'question' => 'Are the effects of Ketamine permanent?',
        'answer' => 'The rapid relief is profound but usually temporary without maintenance. Ketamine creates a window of neuroplasticity; engaging in therapy and maintaining booster infusions helps sustain the positive changes.'
    ],

];

// Include the master service template
$page_sources = [
    'https://www.nimh.nih.gov/health/topics/depression' => 'National Institute of Mental Health: Depression',
    'https://medlineplus.gov/druginfo/meds/a619017.html' => 'MedlinePlus: Esketamine Nasal Spray',
];
include 'service-template.php';
?>
