<?php
$page_title = 'TMS for Anxious Depression in NJ | Dr. Ritesh Amin';
$page_desc  = 'Deep TMS is FDA-cleared to ease anxiety symptoms in adults with major depression. See if it fits you with Dr. Ritesh Amin in Edison, NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/tms-for-anxious-depression-nj#webpage",
            "url": "https://drriteshamin.com/tms-for-anxious-depression-nj",
            "name": "TMS for Anxious Depression in NJ | Dr. Ritesh Amin, MD",
            "description": "Deep TMS is FDA-cleared to ease anxiety symptoms in adults with major depression. See if it fits you with Dr. Ritesh Amin in Edison, NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Major Depressive Disorder with Anxiety Symptoms (Anxious Depression)" },
                { "@type": "MedicalTherapy", "name": "Deep Transcranial Magnetic Stimulation (Deep TMS)" },
                { "@type": "MedicalTherapy", "name": "Transcranial Magnetic Stimulation (TMS)" }
            ],
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "medicalSpecialty": "Psychiatry",
                "url": "https://drriteshamin.com/dr-ritesh-amin"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://drriteshamin.com/tms-for-anxious-depression-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "TMS for Anxious Depression", "item": "https://drriteshamin.com/tms-for-anxious-depression-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/tms-for-anxious-depression-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Is TMS FDA-cleared for anxiety?",
                    "acceptedAnswer": { "@type": "Answer", "text": "BrainsWay Deep TMS was FDA-cleared in 2021 to reduce anxiety symptoms in adults with major depression. TMS is not FDA-cleared for anxiety disorders such as generalized anxiety disorder when there is no major depression." }
                },
                {
                    "@type": "Question",
                    "name": "Will TMS make my anxiety worse at first?",
                    "acceptedAnswer": { "@type": "Answer", "text": "TMS does not involve a medicine, so there is no start-up jitteriness of the kind some people feel with a new antidepressant. The tapping sound and sensation can feel strange in the first sessions. Most people get used to it quickly, and the team can talk you through each step." }
                },
                {
                    "@type": "Question",
                    "name": "How long does a course of TMS for anxious depression take?",
                    "acceptedAnswer": { "@type": "Answer", "text": "A standard course is one session each weekday for about four to six weeks. Session length depends on the protocol Dr. Amin chooses. Most people drive themselves to and from each visit." }
                },
                {
                    "@type": "Question",
                    "name": "Can I keep taking my medication during TMS?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Many people continue their current medication during TMS. Dr. Amin reviews everything you take and tells you what to continue or adjust." }
                },
                {
                    "@type": "Question",
                    "name": "Does insurance cover TMS for anxious depression?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Insurers cover TMS for major depression when their criteria are met, which usually includes trying antidepressants first. Prior authorization is required. Our team checks your benefits for free and handles the paperwork." }
                },
                {
                    "@type": "Question",
                    "name": "What if my main problem is anxiety, not depression?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Then TMS is usually not the first step, because it is not FDA-cleared for anxiety disorders on their own. Dr. Amin will talk with you about medication, therapy and other options suited to anxiety." }
                }
            ]
        }
    ]
}
SCHEMA;
$extra_css  = '    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bi-faq-header { background: none; border: 0; appearance: none; -webkit-appearance: none; font: inherit; color: inherit; }
    .bi-condition { scroll-margin-top: 6.5rem; position: relative; padding: 5rem 0; }
    .bi-condition h2 { font-family: var(--font-serif); font-size: clamp(1.75rem, 3.2vw, 2.5rem); font-weight: 600; color: var(--color-midnight); margin-bottom: 1rem; line-height: 1.25; }
    .bi-condition h3 { font-family: var(--font-serif); font-size: 1.3rem; font-weight: 600; color: var(--color-midnight); margin: 2rem 0 0.75rem; }
    .bi-condition .bi-condition-lead { font-size: 1.1rem; line-height: 1.7; color: var(--color-midnight-light); max-width: 650px; margin: 0 auto 3rem; }
    .bi-condition p, .bi-condition li { font-size: 0.95rem; line-height: 1.8; color: var(--color-text-light); }
    .bi-condition p { margin-bottom: 1.25rem; }
    .bi-condition a:not(.btn):not(.btn-call-outline) { color: var(--color-gold); text-decoration: underline; font-weight: 600; }
    .bi-list { list-style: disc; padding-left: 1.25rem; margin: 0 0 1.25rem; }
    .bi-cards-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; align-items: stretch; }
    .bi-card { background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; padding: 1.5rem; }
    .bi-card h3 { font-family: var(--font-sans); font-size: 1rem; font-weight: 700; margin: 0 0 0.5rem; }
    .bi-card p { font-size: 0.88rem; line-height: 1.65; margin: 0 0 0.6rem; }
    .bi-card p:last-child { margin-bottom: 0; }
    .bi-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; align-items: stretch; }
    .bi-stat { text-align: center; padding: 2rem 1rem; background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; display: flex; flex-direction: column; justify-content: center; min-height: 9rem; }
    .bi-stat-num { font-family: var(--font-serif); font-size: clamp(1.5rem, 2.2vw, 2.2rem); font-weight: 700; color: var(--color-gold); line-height: 1.1; margin-bottom: 0.6rem; }
    .bi-stat-label { font-family: var(--font-sans); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-light); }
    .bi-split { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 3.5rem; align-items: center; }
    .bi-image-wrapper { border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(11,25,44,0.1); }
    .bi-image-wrapper img { width: 100%; height: auto; max-height: 480px; object-fit: cover; display: block; }
    .bi-table-wrap { overflow-x: auto; background: #fff; border: 1px solid rgba(37,111,168,0.12); border-radius: 1rem; }
    .bi-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; min-width: 640px; }
    .bi-table caption { text-align: left; padding: 1rem 1.25rem 0; font-weight: 700; color: var(--color-midnight); }
    .bi-table th, .bi-table td { padding: 0.85rem 1.25rem; text-align: left; vertical-align: top; border-bottom: 1px solid rgba(37,111,168,0.08); color: var(--color-text-light); line-height: 1.55; }
    .bi-table thead th { color: var(--color-midnight); font-weight: 700; background: rgba(37,111,168,0.05); }
    .bi-table tbody th { color: var(--color-midnight); font-weight: 600; }
    .bi-note { background: #fff; border-left: 4px solid var(--color-gold); border-radius: 0.75rem; padding: 1.1rem 1.4rem; }
    .btn-call-outline { display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0.5rem !important; padding: 0.75rem 1.5rem !important; border-radius: 50px !important; font-weight: 600 !important; font-size: 0.875rem !important; background-color: #ffffff !important; color: var(--color-gold) !important; border: 2px solid var(--color-gold) !important; transition: all 0.3s ease; }
    .btn-call-outline:hover { background-color: var(--color-gold) !important; color: #ffffff !important; }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; min-height: 0; } .bi-condition h2 { font-size: 1.75rem; } }
';
include __DIR__ . '/header.php';
$phone_svg = '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>';
?>

<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Depression with Anxiety</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">TMS for Anxious Depression in New Jersey</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                When depression comes with constant worry, tension and restlessness, medication alone often falls short. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> offers BrainsWay Deep TMS, which is FDA-cleared to ease anxiety symptoms in adults with major depression.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">See If TMS Fits You</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-beige-dark" id="stats" aria-label="Key facts">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">2021</div><div class="bi-stat-label">Deep TMS Cleared for Anxious Depression</div></div>
            <div class="bi-stat"><div class="bi-stat-num">83%</div><div class="bi-stat-label">Clinical Response Rate to TMS</div></div>
            <div class="bi-stat"><div class="bi-stat-num">4&ndash;6 Weeks</div><div class="bi-stat-label">Typical Weekday Course</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Prior Auth</div><div class="bi-stat-label">Handled by Our Team</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="what-it-is">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What Anxious Depression Means</h2>
            <p>Anxious depression is major depression that comes with significant anxiety. Alongside low mood, loss of interest and fatigue, you may feel keyed up, tense, irritable or unable to switch off your thoughts. Sleep is often broken by worry. Some people have panic-like surges or physical symptoms such as a tight chest or upset stomach.</p>
            <p>It is not a separate diagnosis so much as a common way depression shows up. Many people who come to us for <a href="/depression-treatment-edison-nj">depression treatment</a> describe anxiety as the part that wears them down most.</p>

            <h3>Why it is often harder to treat</h3>
            <p>Research, including large antidepressant studies, has found that people with anxious depression tend to respond more slowly and less fully to medication than people with depression alone. They are also more likely to stop a medicine early because of side effects.</p>
            <p>Anxiety can make the first weeks on a new antidepressant feel worse, with jitteriness or restlessness, and it can make people wary of trying the next one. After two or three attempts, many feel stuck.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="deep-tms">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>How Deep TMS Helps</h2>
                <p>Transcranial magnetic stimulation uses brief magnetic pulses to stimulate brain areas involved in mood. You sit awake in a chair, with no anesthesia and no medication involved. TMS has been FDA-cleared for adults with major depression since 2008.</p>
                <p>In 2021, the FDA cleared BrainsWay Deep TMS to reduce anxiety symptoms in adults with major depression, often called anxious depression. Deep TMS uses a helmet-style H-coil designed to reach broader and deeper brain regions than a standard figure-8 coil. Learn more about <a href="/deep-tms-therapy-nj">Deep TMS at our practice</a>.</p>
                <p>The practice also uses Magstim systems for standard TMS. Dr. Amin chooses the system and protocol that fit your symptoms and history.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/tms-room-magstim.jpg" alt="TMS treatment room at Dr. Ritesh Amin's practice with a Magstim system and treatment chair" width="1200" height="900" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="clearance-limits">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What TMS Is and Is Not Cleared For</h2>
            <div class="bi-note">
                <p>The 2021 clearance covers anxiety symptoms that occur with major depression. TMS is not FDA-cleared for anxiety disorders on their own, such as generalized anxiety disorder (GAD) without major depression.</p>
            </div>
            <p class="mt-6">If anxiety is your main concern and depression is not part of the picture, Dr. Amin will usually start with other approaches. Our <a href="/anxiety-treatment-edison-nj">anxiety treatment in Edison</a> page covers those, and you can read more about <a href="/psychiatry/tms-for-generalized-anxiety">TMS and generalized anxiety</a> to see where it fits.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="course">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What a Course of Treatment Looks Like</h2>
            <p>A standard course is one session each weekday for about four to six weeks. Session length depends on the protocol. The coil or helmet is positioned on your head, you hear a tapping sound and feel a tapping sensation on your scalp, and you can talk or simply rest.</p>
            <p>Afterward, most people drive themselves home and go back to work or their day. For some patients, Dr. Amin may discuss <a href="/accelerated-tms-therapy-nj">accelerated TMS</a>, which fits more sessions into a shorter period.</p>
            <p>Many people keep taking their current medication during TMS. Dr. Amin reviews your list and handles any changes through <a href="/medical-management">medication management</a>.</p>

            <h3>Side effects</h3>
            <p>The most common side effects are scalp discomfort and headache, which often ease as treatment goes on. Seizure is a rare risk, and Dr. Amin screens for factors that raise it. People with non-removable metal in or near the head are usually not candidates. Our <a href="/tms-therapy-side-effects-safety">TMS side effects and safety</a> page goes into more detail.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="candidates">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Who May Be a Candidate</h2>
            <p class="bi-condition-lead mx-auto">Dr. Amin makes the final call after a full evaluation. These are the general patterns.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>TMS may fit if you</h3>
                <ul class="bi-list">
                    <li>Are an adult diagnosed with major depression</li>
                    <li>Also live with ongoing worry, tension or restlessness</li>
                    <li>Have tried antidepressants without enough relief, or could not tolerate them</li>
                    <li>Can come in on weekdays for several weeks</li>
                </ul>
            </div>
            <div class="bi-card">
                <h3>TMS may not fit if you</h3>
                <ul class="bi-list">
                    <li>Have anxiety without major depression</li>
                    <li>Have non-removable metal implants in or near the head</li>
                    <li>Have a seizure history that has not been reviewed with a doctor</li>
                    <li>Need urgent or crisis care right now</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="insurance">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Insurance and Prior Authorization</h2>
            <p>We accept Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, Oxford, Blue Cross Blue Shield and AmeriHealth. Insurers cover TMS for major depression when their criteria are met, which usually includes records of the antidepressants you have tried. Prior authorization is required.</p>
            <p>Our team checks your benefits for free, usually within 24 hours, and submits the paperwork for you. Most plans do not need a referral, though some HMOs do. See <a href="/tms-therapy-cost-insurance-nj">TMS cost and insurance in NJ</a> for more.</p>
            <p>Anxious depression is one of many <a href="/conditions">conditions we treat</a> at our Edison and Kendall Park clinics. You can also compare all <a href="/treatments">treatments we offer</a>.</p>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Insurance Check';
$form_heading = 'Ask Whether TMS Fits Your Depression and Anxiety';
$form_subtext = 'Request an evaluation with Dr. Ritesh Amin. We will check your TMS coverage and reply within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">TMS for Anxious Depression FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['Is TMS FDA-cleared for anxiety?', 'BrainsWay Deep TMS was FDA-cleared in 2021 to reduce anxiety symptoms in adults with major depression. TMS is not FDA-cleared for anxiety disorders such as generalized anxiety disorder when there is no major depression.'],
    ['Will TMS make my anxiety worse at first?', 'TMS does not involve a medicine, so there is no start-up jitteriness of the kind some people feel with a new antidepressant. The tapping sound and sensation can feel strange in the first sessions. Most people get used to it quickly, and the team can talk you through each step.'],
    ['How long does a course of TMS for anxious depression take?', 'A standard course is one session each weekday for about four to six weeks. Session length depends on the protocol Dr. Amin chooses. Most people drive themselves to and from each visit.'],
    ['Can I keep taking my medication during TMS?', 'Many people continue their current medication during TMS. Dr. Amin reviews everything you take and tells you what to continue or adjust.'],
    ['Does insurance cover TMS for anxious depression?', 'Insurers cover TMS for major depression when their criteria are met, which usually includes trying antidepressants first. Prior authorization is required. Our team checks your benefits for free and handles the paperwork.'],
    ['What if my main problem is anxiety, not depression?', 'Then TMS is usually not the first step, because it is not FDA-cleared for anxiety disorders on their own. Dr. Amin will talk with you about medication, therapy and other options suited to anxiety.'],
];
foreach ($faqs as [$q, $a]): ?>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif"><?= htmlspecialchars($q) ?></h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300"><svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed"><?= htmlspecialchars($a) ?></div>
                </div>
            </div>
<?php endforeach; ?>
        </div>
    </div>
</section>

<section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
    <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Find Out If Deep TMS Is Right for You</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book an evaluation with Dr. Amin. He will review your history and explain your options, and our team will check your coverage first.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
