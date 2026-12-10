<?php
$page_title = 'Spravato for Treatment-Resistant Depression | Dr. Amin';
$page_desc  = 'Spravato for treatment-resistant depression: who qualifies, the visit schedule and insurance approval, explained by Dr. Amin in NJ. Call 732-379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/spravato-for-treatment-resistant-depression#webpage",
            "url": "https://drriteshamin.com/spravato-for-treatment-resistant-depression",
            "name": "Spravato for Treatment-Resistant Depression | Dr. Ritesh Amin, MD",
            "description": "Spravato for treatment-resistant depression: who qualifies, the visit schedule and insurance approval, explained by Dr. Ritesh Amin in NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Treatment-Resistant Depression" },
                { "@type": "Drug", "name": "Spravato (esketamine) nasal spray" }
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
            "@id": "https://drriteshamin.com/spravato-for-treatment-resistant-depression#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Spravato for Treatment-Resistant Depression", "item": "https://drriteshamin.com/spravato-for-treatment-resistant-depression" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/spravato-for-treatment-resistant-depression#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How do I know if my depression is treatment-resistant?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Depression is usually called treatment-resistant when it has not improved enough after at least two antidepressants, each taken at an adequate dose for long enough, during the current episode. Dr. Amin reviews your medication history to confirm this." }
                },
                {
                    "@type": "Question",
                    "name": "How soon might Spravato help?",
                    "acceptedAnswer": { "@type": "Answer", "text": "It varies. Some people notice a change during the first few weeks, while others need longer, and some do not respond. Dr. Amin reviews your progress at the end of the first phase to decide whether to continue." }
                },
                {
                    "@type": "Question",
                    "name": "Do I have to keep taking an oral antidepressant?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Not always. Spravato was first approved alongside an oral antidepressant, and since January 2025 it can also be used on its own for treatment-resistant depression. Dr. Amin will recommend what suits you, and your insurance plan may have its own rules." }
                },
                {
                    "@type": "Question",
                    "name": "What will my insurance ask for?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Most plans want a depression diagnosis and records of the antidepressants you have tried, with doses and how long you took them. Some ask for more. Our team checks your benefits for free and prepares the prior authorization." }
                },
                {
                    "@type": "Question",
                    "name": "Can I drive myself to and from Spravato visits?",
                    "acceptedAnswer": { "@type": "Answer", "text": "You can drive yourself there, but not home. You cannot drive until the next day after a restful sleep, so arrange a ride for every treatment day." }
                },
                {
                    "@type": "Question",
                    "name": "Who should not take Spravato?",
                    "acceptedAnswer": { "@type": "Answer", "text": "People with an aneurysm or other aneurysmal blood vessel disease, an arteriovenous malformation, a past bleed in the brain, or an allergy to esketamine or ketamine should not take it. Pregnancy, breastfeeding and high blood pressure need a careful review first." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">When Antidepressants Have Not Been Enough</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Spravato for Treatment-Resistant Depression</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                If you have tried two or more antidepressants and still feel stuck, Spravato may be worth a conversation. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a>, a board-certified psychiatrist, explains who it is for, how treatment runs and what insurers ask for.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">See If Spravato Fits You</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-beige-dark" id="stats" aria-label="Key facts">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">2+</div><div class="bi-stat-label">Antidepressants Tried First</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2019</div><div class="bi-stat-label">FDA-Approved for TRD</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2025</div><div class="bi-stat-label">Approved Without an Oral Antidepressant</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Prior Auth</div><div class="bi-stat-label">Handled by Our Team</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="what-counts">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>When Depression Counts as Treatment-Resistant</h2>
            <p>Doctors usually call depression treatment-resistant when it has not improved enough after at least two antidepressants, each taken at an adequate dose and for long enough, during the current episode. "Enough" matters here. Feeling a little better but still unable to work, sleep or enjoy things is not a full response.</p>
            <p>"Adequate" matters too. A medicine stopped after ten days because of side effects, or one kept at a starting dose for months, may not count as a real trial. That is why Dr. Amin starts by going through your history in detail. Sometimes the next step is a better-built <a href="/medical-management">medication plan</a>. When two good trials have truly fallen short, Spravato becomes one of the options. Our <a href="/treatment-resistant-depression-nj">treatment-resistant depression overview</a> covers the full range.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="why-different">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>Why Spravato Is a Different Kind of Option</h2>
                <p>Most antidepressants work through serotonin, norepinephrine or dopamine. If two of them have not helped, trying a third from the same family may feel like more of the same.</p>
                <p>Spravato (esketamine) works on a different pathway. It blocks NMDA receptors, which affects glutamate, the brain's main signaling chemical. That is a different starting point from the medicines you have already tried, which is part of why it was approved specifically for treatment-resistant depression.</p>
                <p>If you want the basics first, including what the nasal spray is and how REMS certification works, start with <a href="/what-is-spravato">What Is Spravato?</a></p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-2.jpg" alt="Private treatment room with a reclining chair at Dr. Ritesh Amin's New Jersey practice" width="768" height="1024" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="phases">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="reveal">
            <h2>How a Course of Spravato Is Structured</h2>
            <p>Treatment comes in two phases. The first phase is more frequent so Dr. Amin can see how you respond. After that, visits spread out.</p>
            <div class="bi-table-wrap">
                <table class="bi-table">
                    <caption>Typical Spravato schedule for treatment-resistant depression</caption>
                    <thead>
                        <tr><th scope="col">Phase</th><th scope="col">Weeks</th><th scope="col">How often</th><th scope="col">What happens</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Induction</th><td>1 to 4</td><td>Twice a week</td><td>Dose is set and adjusted; progress reviewed at the end of week 4</td></tr>
                        <tr><th scope="row">Maintenance</th><td>5 to 8</td><td>Once a week</td><td>Continues if you are responding</td></tr>
                        <tr><th scope="row">Maintenance</th><td>9 onward</td><td>Weekly or every two weeks</td><td>Set to the lowest frequency that keeps you well</td></tr>
                    </tbody>
                </table>
            </div>
            <h3>With or without an oral antidepressant</h3>
            <p>When Spravato was approved in 2019, it was meant to be taken along with an oral antidepressant. In January 2025, the FDA approved it for use on its own in adults with treatment-resistant depression. For some people, that means one less daily pill. For others, staying on an antidepressant still makes sense. Dr. Amin will explain his reasoning either way, and some insurance plans set their own rules.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="insurance">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Getting Insurance Approval</h2>
            <p>Spravato is covered by the plans we accept, including Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, Oxford, Blue Cross Blue Shield and AmeriHealth. Every plan requires prior authorization first. Insurers typically ask for:</p>
            <ul class="bi-list">
                <li>A diagnosis of major depression</li>
                <li>The antidepressants you have tried, with doses and how long you took each one</li>
                <li>Notes on why each one stopped, such as too little benefit or side effects</li>
                <li>Confirmation that treatment will happen in a REMS-certified setting</li>
            </ul>
            <p>It helps to bring old prescriptions, pharmacy printouts or records from past doctors. Our team checks your benefits for free, usually within 24 hours, and prepares the paperwork. More detail is on our <a href="/spravato-cost-insurance-nj">Spravato cost and insurance</a> page.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="treatment-day">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What a Treatment Day Looks Like</h2>
            <ol class="bi-list" style="list-style: decimal;">
                <li>Skip food for about two hours and drinks for about 30 minutes beforehand, which can help with nausea.</li>
                <li>We check your blood pressure when you arrive.</li>
                <li>You use the nasal spray device yourself while a staff member watches.</li>
                <li>You rest in a quiet room for at least two hours. Staff check on you and recheck your blood pressure.</li>
                <li>Once you are ready, someone you trust takes you home. No driving until the next day after a restful sleep.</li>
            </ol>
            <p>Feeling detached, dizzy, sleepy or a little queasy during the rest period is common. It usually passes the same day. Bring headphones or something calm to listen to.</p>

            <h2 class="mt-12">Who Should Not Use Spravato</h2>
            <p>Spravato is not safe for people who have:</p>
            <ul class="bi-list">
                <li>An aneurysm or other aneurysmal blood vessel disease, in the brain, chest, abdomen or limbs</li>
                <li>An arteriovenous malformation</li>
                <li>A history of bleeding in the brain</li>
                <li>An allergy to esketamine, ketamine or any ingredient in the spray</li>
            </ul>
            <p>Pregnancy and breastfeeding call for caution, and Spravato is generally not recommended during either. High blood pressure, heart conditions and a history of substance use also need a careful review. Tell Dr. Amin about every medicine and supplement you take.</p>
            <div class="bi-note">
                <p class="mb-0"><strong>If you are having thoughts of suicide,</strong> please call or text 988 to reach the Suicide &amp; Crisis Lifeline, or call 911. Do not wait for an appointment.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="vs-tms">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Spravato or TMS?</h2>
            <p>TMS is the other main option for treatment-resistant depression at our practice. It uses magnetic pulses rather than medication, involves short weekday visits and lets you drive yourself home. Spravato means fewer but longer visits and a ride home each time. Neither is better for everyone. Our <a href="/tms-vs-spravato">TMS vs Spravato comparison</a> lays out the trade-offs, and you can read about <a href="/psychiatry/tms-for-treatment-resistant-depression">TMS for treatment-resistant depression</a> on its own.</p>

            <h2 class="mt-12">Your Next Steps</h2>
            <p>Start with a <a href="/psychiatric-evaluation-edison-nj">psychiatric evaluation</a>, which can often be done by telehealth if you live in New Jersey. Dr. Amin will review your history and tell you honestly whether Spravato fits. If it does, our team handles prior authorization and schedules your visits. You can also learn about <a href="/spravato-treatment-edison-nj">Spravato treatment in Edison</a>, browse <a href="/treatments">all of our treatments</a> or see the <a href="/conditions">conditions we treat</a>.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Insurance Check';
$form_heading = 'Find Out If Spravato Is Right for You';
$form_subtext = 'Request an evaluation with Dr. Ritesh Amin. We will check your Spravato coverage for free and reply within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Spravato for TRD FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['How do I know if my depression is treatment-resistant?', 'Depression is usually called treatment-resistant when it has not improved enough after at least two antidepressants, each taken at an adequate dose for long enough, during the current episode. Dr. Amin reviews your medication history to confirm this.'],
    ['How soon might Spravato help?', 'It varies. Some people notice a change during the first few weeks, while others need longer, and some do not respond. Dr. Amin reviews your progress at the end of the first phase to decide whether to continue.'],
    ['Do I have to keep taking an oral antidepressant?', 'Not always. Spravato was first approved alongside an oral antidepressant, and since January 2025 it can also be used on its own for treatment-resistant depression. Dr. Amin will recommend what suits you, and your insurance plan may have its own rules.'],
    ['What will my insurance ask for?', 'Most plans want a depression diagnosis and records of the antidepressants you have tried, with doses and how long you took them. Some ask for more. Our team checks your benefits for free and prepares the prior authorization.'],
    ['Can I drive myself to and from Spravato visits?', 'You can drive yourself there, but not home. You cannot drive until the next day after a restful sleep, so arrange a ride for every treatment day.'],
    ['Who should not take Spravato?', 'People with an aneurysm or other aneurysmal blood vessel disease, an arteriovenous malformation, a past bleed in the brain, or an allergy to esketamine or ketamine should not take it. Pregnancy, breastfeeding and high blood pressure need a careful review first.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Two Antidepressants In and Still Struggling?</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book an evaluation with Dr. Amin. He will tell you whether Spravato fits, and our team will check your coverage before your first visit.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php
$page_sources = [
    'https://medlineplus.gov/druginfo/meds/a619017.html' => 'MedlinePlus: Esketamine Nasal Spray',
    'https://www.nimh.nih.gov/health/topics/depression' => 'National Institute of Mental Health: Depression',
];
include __DIR__ . '/_sources-partial.php';
?>
<?php include __DIR__ . '/footer.php'; ?>
