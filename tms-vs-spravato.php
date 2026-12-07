<?php
$page_title = 'TMS vs Spravato for Depression in NJ | Dr. Ritesh Amin';
$page_desc  = 'TMS or Spravato for treatment-resistant depression? Compare schedules, side effects and insurance with Dr. Ritesh Amin in Edison, NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/tms-vs-spravato#webpage",
            "url": "https://drriteshamin.com/tms-vs-spravato",
            "name": "TMS vs Spravato for Depression in NJ | Dr. Ritesh Amin, MD",
            "description": "TMS or Spravato for treatment-resistant depression? Compare schedules, side effects and insurance with Dr. Ritesh Amin in Edison, NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Treatment-Resistant Depression" },
                { "@type": "MedicalTherapy", "name": "Transcranial Magnetic Stimulation (TMS)" },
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
            "@id": "https://drriteshamin.com/tms-vs-spravato#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "TMS vs Spravato", "item": "https://drriteshamin.com/tms-vs-spravato" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/tms-vs-spravato#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Is TMS or Spravato better for treatment-resistant depression?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Neither is better for everyone. Both are FDA-authorized options for adults whose depression has not responded to antidepressants. The right choice depends on your health, side effect concerns, schedule, transport and insurance, which Dr. Amin reviews with you." }
                },
                {
                    "@type": "Question",
                    "name": "Can I drive after TMS or Spravato?",
                    "acceptedAnswer": { "@type": "Answer", "text": "After TMS, most patients drive themselves home. After Spravato, you cannot drive until the next day after a restful sleep, so you need someone to take you home after each visit." }
                },
                {
                    "@type": "Question",
                    "name": "Which one takes more time each week?",
                    "acceptedAnswer": { "@type": "Answer", "text": "A standard TMS course means short visits five days a week for about four to six weeks. Spravato means fewer visits, twice a week at first, but each visit includes at least two hours of monitoring." }
                },
                {
                    "@type": "Question",
                    "name": "Can TMS and Spravato be used together?",
                    "acceptedAnswer": { "@type": "Answer", "text": "This is decided case by case. Dr. Amin considers your history, how you have responded so far and what your insurance allows before suggesting one treatment, the other, or both at different times." }
                },
                {
                    "@type": "Question",
                    "name": "Does insurance cover both TMS and Spravato?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Both are covered by the insurance plans we accept, and both need prior authorization. Our team verifies your benefits for free and handles the prior authorization paperwork." }
                },
                {
                    "@type": "Question",
                    "name": "Do I have to stop my antidepressant for either treatment?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Not usually. Many people continue their medication during TMS. Spravato is often taken with an oral antidepressant, and it can also be used on its own for treatment-resistant depression. Dr. Amin will tell you what to continue." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Treatment-Resistant Depression</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">TMS vs Spravato: Which Fits You?</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Both are options when antidepressants have not been enough. They work differently, take different amounts of time and feel different day to day. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> offers both at his New Jersey practice and can help you choose.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Ask Which Option Fits You</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-beige-dark" id="stats" aria-label="Key facts">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">2008</div><div class="bi-stat-label">TMS FDA-Cleared for Depression</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2019</div><div class="bi-stat-label">Spravato FDA-Approved for TRD</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2 Hrs</div><div class="bi-stat-label">Spravato In-Clinic Monitoring</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Prior Auth</div><div class="bi-stat-label">Handled by Our Team</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="short-answer">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>The Short Answer</h2>
            <p>TMS and Spravato are both used for adults with <a href="/treatment-resistant-depression-nj">treatment-resistant depression</a>, meaning depression that has not improved enough after at least two antidepressants. Neither one is the right choice for everyone, and we do not rank one above the other.</p>
            <p>The practical differences are often what decide it. TMS means frequent, short visits and you drive yourself. Spravato means fewer visits, but each one is long and you need a ride home. Your medical history, side effect concerns and insurance also play a part.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="how-they-work">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>How Each Treatment Works</h2>
                <h3>TMS (transcranial magnetic stimulation)</h3>
                <p>A magnetic coil rests against your head and sends brief pulses to areas of the brain involved in mood. You stay awake in a chair, with no anesthesia and no medication involved. TMS is not ECT and does not cause memory loss. Dr. Amin offers <a href="/psychiatry-tms-therapy">standard TMS</a>, <a href="/deep-tms-therapy-nj">Deep TMS</a> and <a href="/accelerated-tms-therapy-nj">accelerated TMS</a>.</p>
                <h3>Spravato (esketamine nasal spray)</h3>
                <p>Spravato is a prescription medicine that acts on the brain's glutamate system, a different pathway from most antidepressants. You spray it into your nose yourself at our certified office, then rest while staff monitor you. Read more in <a href="/what-is-spravato">What Is Spravato?</a></p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/TMS-new.jpg" alt="Patient seated in a chair during a TMS session while a technician positions the treatment coil" width="1024" height="683" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="comparison">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="reveal">
            <h2>Side-by-Side Comparison</h2>
            <div class="bi-table-wrap">
                <table class="bi-table">
                    <caption>TMS compared with Spravato</caption>
                    <thead>
                        <tr><th scope="col"></th><th scope="col">TMS</th><th scope="col">Spravato</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">What it is</th><td>Magnetic pulses delivered by a coil</td><td>Esketamine nasal spray</td></tr>
                        <tr><th scope="row">FDA status</th><td>Cleared in 2008 for adults with major depression who have not responded to antidepressants</td><td>Approved in 2019 for adults with treatment-resistant depression</td></tr>
                        <tr><th scope="row">Typical schedule</th><td>5 days a week for about 4 to 6 weeks</td><td>Twice a week in weeks 1 to 4, weekly in weeks 5 to 8, then weekly or every two weeks</td></tr>
                        <tr><th scope="row">Time per visit</th><td>Depends on the protocol</td><td>At least 2 hours of monitoring after each dose</td></tr>
                        <tr><th scope="row">After the visit</th><td>Most people drive themselves and return to their day</td><td>No driving until the next day after a restful sleep</td></tr>
                        <tr><th scope="row">Common side effects</th><td>Scalp discomfort, headache</td><td>Dissociation, dizziness, nausea, sedation, raised blood pressure</td></tr>
                        <tr><th scope="row">Insurance at our practice</th><td>Covered, prior authorization required</td><td>Covered, prior authorization and a REMS-certified setting required</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="time-and-safety">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Time Commitment in Real Life</h2>
            <p>TMS asks for consistency. You come in on weekdays for several weeks, and session length depends on the protocol Dr. Amin chooses. Because you can drive yourself, many people fit visits around work or school.</p>
            <p>Spravato asks for fewer trips but longer ones. Plan on at least two hours in the office each time, plus a ride home. Visits are most frequent in the first month and spread out after that.</p>

            <h2 class="mt-12">Side Effects and Safety</h2>
            <p>With TMS, the most common side effects are scalp discomfort and headache, which often ease as treatment goes on. Seizure is a rare risk. People with non-removable metal implants in or near the head are usually not candidates. More detail is on our <a href="/tms-therapy-side-effects-safety">TMS side effects and safety</a> page.</p>
            <p>With Spravato, you may feel detached or dreamlike, dizzy, nauseated or sleepy for a while after the dose, and blood pressure can rise for a short time. That is why it is only given in a REMS-certified setting with monitoring. Some heart and blood vessel conditions may rule it out.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="who-suits">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Who May Suit Which</h2>
            <p class="bi-condition-lead mx-auto">These are general patterns, not rules. Dr. Amin makes the final recommendation after your evaluation.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>TMS may fit if you</h3>
                <ul class="bi-list">
                    <li>Prefer a treatment that does not involve another medication</li>
                    <li>Had trouble with medication side effects in the past</li>
                    <li>Need to drive yourself to and from visits</li>
                    <li>Can come in on weekdays for several weeks</li>
                </ul>
            </div>
            <div class="bi-card">
                <h3>Spravato may fit if you</h3>
                <ul class="bi-list">
                    <li>Can arrange a ride home after each visit</li>
                    <li>Would rather have fewer, longer visits</li>
                    <li>Have stable blood pressure and no conditions that rule it out</li>
                    <li>Are comfortable with a medication given under supervision</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="insurance-combined">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Insurance and Prior Authorization</h2>
            <p>Both treatments are covered by the plans we accept, including Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare and AmeriHealth. Both need prior authorization. Insurers usually want records showing which antidepressants you have tried, and requirements vary by plan.</p>
            <p>Our team checks your benefits for free, usually within 24 hours, and submits the paperwork. For details, see <a href="/tms-therapy-cost-insurance-nj">TMS cost and insurance</a> and <a href="/spravato-cost-insurance-nj">Spravato cost and insurance</a>.</p>

            <h2 class="mt-12">Can TMS and Spravato Be Combined?</h2>
            <p>Sometimes, but this is decided case by case. Dr. Amin looks at your history, how you have responded so far and what your plan will approve. Some people start with one and move to the other later. Others are never good candidates for one of them. You will get a clear reason for whatever is recommended.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Insurance Check';
$form_heading = 'Not Sure Whether TMS or Spravato Fits?';
$form_subtext = 'Request an evaluation with Dr. Ritesh Amin. We will check your coverage for both treatments and reply within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">TMS vs Spravato FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['Is TMS or Spravato better for treatment-resistant depression?', 'Neither is better for everyone. Both are FDA-authorized options for adults whose depression has not responded to antidepressants. The right choice depends on your health, side effect concerns, schedule, transport and insurance, which Dr. Amin reviews with you.'],
    ['Can I drive after TMS or Spravato?', 'After TMS, most patients drive themselves home. After Spravato, you cannot drive until the next day after a restful sleep, so you need someone to take you home after each visit.'],
    ['Which one takes more time each week?', 'A standard TMS course means short visits five days a week for about four to six weeks. Spravato means fewer visits, twice a week at first, but each visit includes at least two hours of monitoring.'],
    ['Can TMS and Spravato be used together?', 'This is decided case by case. Dr. Amin considers your history, how you have responded so far and what your insurance allows before suggesting one treatment, the other, or both at different times.'],
    ['Does insurance cover both TMS and Spravato?', 'Both are covered by the insurance plans we accept, and both need prior authorization. Our team verifies your benefits for free and handles the prior authorization paperwork.'],
    ['Do I have to stop my antidepressant for either treatment?', 'Not usually. Many people continue their medication during TMS. Spravato is often taken with an oral antidepressant, and it can also be used on its own for treatment-resistant depression. Dr. Amin will tell you what to continue.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Get a Clear Recommendation</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book an evaluation with Dr. Amin. He will explain which option suits you and why, and our team will check your coverage first.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<section class="py-12 bg-beige" id="related-care" aria-label="Related care">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-2xl font-serif text-midnight font-bold mb-4">Related Care at Our NJ Clinics</h2>
        <ul class="grid sm:grid-cols-2 gap-3 text-base">
            <li><a href="/spravato-vs-ketamine" class="text-gold font-semibold hover:underline">Spravato vs ketamine: how they differ</a></li>
            <li><a href="/spravato-for-treatment-resistant-depression" class="text-gold font-semibold hover:underline">Spravato for treatment-resistant depression</a></li>
        </ul>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
