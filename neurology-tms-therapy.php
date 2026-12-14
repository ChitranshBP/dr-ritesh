<?php
// Meta Information
$page_title = 'TMS for Neurological Conditions in Edison, NJ | Dr. Amin';
$page_desc = 'How TMS is used for migraine and studied for stroke recovery, pain and other neurological conditions, explained by Dr. Amin in Edison, NJ. (732) 379-1797.';

// Hero Banner Data
$eyebrow = 'Neurology & Brain Stimulation';
$hero_title = 'Advanced TMS for Neurological Disorders';
$hero_subtitle = 'Harnessing the power of precision neuromodulation to promote neuroplasticity, restore function, and improve quality of life for patients with complex neurological conditions.';
$hero_image = 'assets/images/tms_neurology_hero.png'; // We will generate this next

// Introduction Section
$intro_title = 'Redefining Neurological Recovery';
$intro_paragraphs = [
    'Traditional neurological treatments often rely heavily on systemic medications that can cause widespread side effects. For patients experiencing persistent symptoms following a stroke, traumatic brain injury, chronic migraine, or movement conditions, clinicians are actively studying non-invasive neuromodulation options alongside standard care.',
    '<a href="/neurology-tms-therapy" class="text-gold underline">Transcranial Magnetic Stimulation (TMS)</a> is FDA-cleared for Major Depressive Disorder, Anxious Depression, OCD, and smoking cessation, and specific single-pulse devices carry FDA clearance for migraine with aura. Other neurological TMS applications are investigational or off-label and are evaluated individually on a clinical-evidence basis.',
    '<a href="/dr-ritesh-amin">Dr. Ritesh Amin, MD</a> reviews each patient\'s neurological history, imaging, and concurrent medications to determine whether an FDA-cleared or evidence-informed adjunctive protocol is appropriate alongside physical, occupational, or neurological rehabilitation.'
];
$intro_image = 'assets/images/tms_neurology_intro.png';

// Key Benefits Grid
$benefits_title = 'Why Choose TMS for Neurologic Conditions';
$benefits = [
    [
        'icon' => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>', // generic icon
        'title' => 'Promotes Neuroplasticity',
        'desc' => 'Directly stimulates neural circuits to help the brain build new connections and bypass damaged areas.'
    ],
    [
        'icon' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
        'title' => 'Non-Invasive & Localized',
        'desc' => 'A targeted outpatient brain-stimulation approach without whole-body oral drug effects like systemic sedation; mild temporary scalp tenderness or headache may occur.'
    ],
    [
        'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'title' => 'Zero Downtime',
        'desc' => 'An outpatient procedure that allows patients to immediately return to physical therapy or daily activities.'
    ],
    [
        'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'title' => 'Synergistic Effects',
        'desc' => 'Highly effective when combined with traditional physical, occupational, and speech therapies to accelerate recovery.'
    ]
];

// Light Theme: TMS vs Medication Validation
$tms_vs_meds = true;
$tms_vs_meds_title = 'The Neuromodulation Advantage';
$tms_vs_meds_subtitle = 'While medications manage symptoms systemically, TMS targets the source of neurological dysfunction directly.';
$tms_vs_meds_features = [
    ['name' => 'Mechanism', 'tms' => 'Direct Neural Stimulation', 'meds' => 'Systemic Chemical Alteration'],
    ['name' => 'Side Effects', 'tms' => 'Minimal (Mild scalp tingling)', 'meds' => 'Extensive (Fatigue, dizziness, etc.)'],
    ['name' => 'Targeting', 'tms' => 'Millimeter Precision', 'meds' => 'Whole-Body Distribution'],
    ['name' => 'Goal', 'tms' => 'Long-term Neuroplasticity', 'meds' => 'Temporary Symptom Suppression']
];

// Dynamic FAQ Section
$faqs = [
    [
        'question' => 'What neurological conditions can TMS treat?',
        'answer' => 'While initially approved for depression, TMS is utilized off-label and in cutting-edge clinical protocols for conditions such as Traumatic Brain Injury (TBI), Stroke Recovery, Functional Neurological Disorders (FND), and certain movement disorders. Dr. Amin conducts a thorough evaluation to determine if TMS is appropriate for your specific neurological profile.'
    ],
    [
        'question' => 'Does TMS replace my physical therapy?',
        'answer' => 'No, TMS works best as an augmentative therapy. By "priming" the brain with magnetic stimulation, patients often find they get much better results and faster progress from their concurrent physical, occupational, or speech therapies.'
    ],
    [
        'question' => 'Is neuro-TMS safe after a stroke?',
        'answer' => 'Yes, TMS has been extensively studied for stroke recovery, particularly for motor weakness and aphasia. It is considered safe and well-tolerated, though a full medical clearance is required to ensure there are no contraindications (like certain implanted metallic devices in the head).'
    ],
    [
        'question' => 'How many sessions are required for neurological recovery?',
        'answer' => 'Neurological protocols vary significantly depending on the condition being treated. While standard psychiatric protocols are usually 36 sessions, neurological recovery protocols are highly individualized. Dr. Amin will design a custom treatment schedule during your consultation.'
    ],
    [
        'question' => 'Can TMS reverse neurological damage?',
        'answer' => 'While TMS does not physically regrow dead tissue, it forcefully stimulates \"neuroplasticity\"—encouraging healthy, surviving brain cells to form new connections and take over the functions of the damaged areas.'
    ],
    [
        'question' => 'How do I get started with neurological TMS?',
        'answer' => 'The first step is a comprehensive neurological and psychiatric evaluation with Dr. Amin. He will review your medical records, imaging, and symptoms to design a customized neuromodulation protocol for your specific condition.'
    ],

];

// Clinical Sources
$page_sources = [
    'https://www.ninds.nih.gov/' => 'National Institute of Neurological Disorders and Stroke (NINDS) — Neurological Disorders & Clinical Research',
    'https://www.fda.gov/medical-devices' => 'U.S. Food & Drug Administration (FDA) — TMS Medical Device Clearances',
    'https://pubmed.ncbi.nlm.nih.gov/?term=repetitive+transcranial+magnetic+stimulation+neurology+evidence+guidelines' => 'PubMed — Evidence-Based Guidelines on the Therapeutic Use of Repetitive TMS (Lefaucheur et al., Clinical Neurophysiology)'
];

// Include the master service template
include 'service-template.php'; 
?>
