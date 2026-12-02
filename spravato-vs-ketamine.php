<?php
$page_title = 'Spravato vs Ketamine for Depression in NJ | Dr. Amin';
$page_desc  = 'Spravato or IV ketamine for hard-to-treat depression? Compare FDA status, visits, side effects and insurance with Dr. Ritesh Amin in NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/spravato-vs-ketamine#webpage",
            "url": "https://drriteshamin.com/spravato-vs-ketamine",
            "name": "Spravato vs Ketamine for Depression in NJ | Dr. Ritesh Amin, MD",
            "description": "Spravato or IV ketamine for hard-to-treat depression? Compare FDA status, visits, side effects and insurance with Dr. Ritesh Amin in NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Treatment-Resistant Depression" },
                { "@type": "Drug", "name": "Spravato (esketamine) nasal spray" },
                { "@type": "MedicalTherapy", "name": "IV ketamine infusion therapy" }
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
            "@id": "https://drriteshamin.com/spravato-vs-ketamine#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Spravato vs Ketamine", "item": "https://drriteshamin.com/spravato-vs-ketamine" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/spravato-vs-ketamine#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Is Spravato the same thing as ketamine?",
                    "acceptedAnswer": { "@type": "Answer", "text": "They are related but not the same. Ketamine is a mix of two mirror-image forms of one molecule. Spravato contains only one of them, esketamine, made as a nasal spray and FDA-approved for depression. IV ketamine is FDA-approved only as an anesthetic, so its use for depression is off-label." }
                },
                {
                    "@type": "Question",
                    "name": "Which one works faster?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Both act on the glutamate system, and some people notice a change sooner than they did with standard antidepressants. Response varies from person to person, and neither works for everyone. Dr. Amin reviews your progress regularly whichever you choose." }
                },
                {
                    "@type": "Question",
                    "name": "Does insurance cover Spravato or ketamine?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Spravato is usually covered by the plans we accept once prior authorization is approved. Ketamine infusions for depression are typically not covered by insurance and are paid for by the patient. Our team checks your benefits for free before you decide." }
                },
                {
                    "@type": "Question",
                    "name": "Can I drive home after Spravato or a ketamine infusion?",
                    "acceptedAnswer": { "@type": "Answer", "text": "No. After Spravato you cannot drive until the next day after a restful sleep. After a ketamine infusion you also need someone to take you home. Plan a ride before every visit." }
                },
                {
                    "@type": "Question",
                    "name": "Where does Dr. Amin offer each treatment?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Spravato is given in person at our REMS-certified office. Ketamine infusions are given only at our Edison clinic at 35-37 Progress St. Your first evaluation can often be done by telehealth if you live in New Jersey." }
                },
                {
                    "@type": "Question",
                    "name": "Can I switch from one to the other?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Sometimes. If one treatment has not helped enough or the side effects or costs are hard to manage, Dr. Amin can talk through whether the other is worth trying. Switching is decided case by case after reviewing how you responded." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Esketamine vs Ketamine</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Spravato vs Ketamine: How They Differ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Spravato and IV ketamine come from the same molecule, but they are approved, given and paid for in very different ways. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> offers both in New Jersey and can help you decide which one makes sense for you.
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
            <div class="bi-stat"><div class="bi-stat-num">2019</div><div class="bi-stat-label">Spravato FDA-Approved for TRD</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Off-Label</div><div class="bi-stat-label">IV Ketamine for Depression</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2 Hrs</div><div class="bi-stat-label">Spravato In-Clinic Monitoring</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Edison</div><div class="bi-stat-label">Where We Give Ketamine</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="short-answer">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>The Short Answer</h2>
            <p>Both treatments are used for adults with <a href="/treatment-resistant-depression-nj">treatment-resistant depression</a>, when antidepressants have not helped enough. Both act on the brain's glutamate system rather than serotonin, which is why they can help people that standard medicines did not.</p>
            <p>The biggest differences are practical. Spravato is an FDA-approved nasal spray that you use yourself under supervision, and insurance usually covers it. IV ketamine is given through a vein, its use for depression is off-label, and it is usually self-pay. Which one fits you depends on your health history, how you feel about each route and what your coverage looks like.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="same-family">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>Same Family, Different Medicines</h2>
                <p>Ketamine is made of two mirror-image forms of the same molecule. Spravato contains just one of them, called esketamine. So Spravato is not "ketamine in a nose spray." It is a separate prescription medicine with its own dose, its own safety rules and its own FDA approval.</p>
                <h3>FDA status</h3>
                <p>Spravato was FDA-approved in 2019 for adults with treatment-resistant depression, taken with an oral antidepressant. In 2020 it was approved for depressive symptoms in adults with major depression who have acute suicidal thoughts or behavior. In January 2025 it was approved for use on its own, without an oral antidepressant, for treatment-resistant depression.</p>
                <p>IV ketamine is FDA-approved only as an anesthetic. Doctors use lower doses for depression, but that use is off-label. Off-label use is legal and common in medicine, and it is something you should weigh with your doctor. For background, see <a href="/what-is-ketamine-therapy">what ketamine therapy is</a> and <a href="/what-is-spravato">how Spravato works</a>.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-2.jpg" alt="Private treatment room with a reclining chair at Dr. Ritesh Amin's New Jersey practice" width="768" height="1024" loading="lazy">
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
                    <caption>Spravato compared with IV ketamine at our practice</caption>
                    <thead>
                        <tr><th scope="col"></th><th scope="col">Spravato (esketamine)</th><th scope="col">IV ketamine</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">What it is</th><td>Esketamine only, as a nasal spray</td><td>Ketamine (both forms), given into a vein</td></tr>
                        <tr><th scope="row">FDA status for depression</th><td>Approved for treatment-resistant depression (2019) and depression with acute suicidal thoughts (2020); approved on its own in 2025</td><td>Not approved for depression; FDA-approved as an anesthetic, used off-label</td></tr>
                        <tr><th scope="row">How it is given</th><td>You spray it yourself while staff watch</td><td>Infusion through an IV line, supervised by a physician</td></tr>
                        <tr><th scope="row">Setting</th><td>REMS-certified office, at least 2 hours of monitoring</td><td>Physician-supervised infusion protocol with vital signs checked throughout</td></tr>
                        <tr><th scope="row">Typical schedule</th><td>Twice a week in weeks 1 to 4, weekly in weeks 5 to 8, then weekly or every two weeks</td><td>A series of infusions set by your physician, then spaced out based on response</td></tr>
                        <tr><th scope="row">After the visit</th><td>No driving until the next day after a restful sleep</td><td>Someone must drive you home</td></tr>
                        <tr><th scope="row">Insurance</th><td>Usually covered, with prior authorization</td><td>Typically not covered; self-pay</td></tr>
                        <tr><th scope="row">Where with Dr. Amin</th><td>In person at our certified office</td><td>Edison clinic only</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="the-visit">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What a Visit Feels Like</h2>
            <h3>A Spravato visit</h3>
            <p>A staff member checks your blood pressure, then you use the nasal spray device yourself while they watch. You then rest in the office for at least two hours while we check on you and recheck your blood pressure. Visits are twice a week for the first month and become less frequent after that. Our <a href="/spravato-treatment-edison-nj">Spravato treatment page</a> walks through each phase.</p>
            <h3>A ketamine infusion</h3>
            <p>A small IV line is placed in your arm, and the medicine runs in slowly over a set period. Your heart rate, blood pressure and oxygen are watched the whole time, and you rest afterward until the effects settle. Infusions are given at our Edison clinic at 35-37 Progress St. Read more on our <a href="/ketamine-therapy-edison-nj">ketamine therapy in Edison</a> page.</p>
            <p>With either treatment, you will need a ride home. After Spravato, you cannot drive until the next day after a restful sleep.</p>

            <h2 class="mt-12">Side Effects and Safety</h2>
            <p>Because the two medicines are related, the short-term effects are similar. People often feel detached or dreamlike, dizzy, sleepy or a little nauseated for a while after a dose. Blood pressure can rise for a short time. These effects usually fade the same day, which is why both are given only with monitoring.</p>
            <p>Some people should not use either one, including people with certain blood vessel conditions such as an aneurysm. A history of substance use, uncontrolled high blood pressure, pregnancy or breastfeeding also needs a careful conversation first. Dr. Amin reviews all of this at your evaluation.</p>
            <div class="bi-note">
                <p class="mb-0"><strong>If you are having thoughts of suicide,</strong> please call or text 988 to reach the Suicide &amp; Crisis Lifeline, or call 911. You do not have to wait for an appointment.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="who-suits">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Who May Suit Which</h2>
            <p class="bi-condition-lead mx-auto">These are general patterns, not rules. Dr. Amin makes a recommendation after a full <a href="/psychiatric-evaluation-edison-nj">psychiatric evaluation</a>.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Spravato may fit if you</h3>
                <ul class="bi-list">
                    <li>Want an FDA-approved treatment for your type of depression</li>
                    <li>Want your insurance to help with the cost</li>
                    <li>Are comfortable using a nasal spray yourself</li>
                    <li>Can spend at least two hours in the office each visit</li>
                </ul>
            </div>
            <div class="bi-card">
                <h3>IV ketamine may fit if you</h3>
                <ul class="bi-list">
                    <li>Have tried Spravato or could not get it approved</li>
                    <li>Prefer a physician-adjusted infusion over a nasal spray</li>
                    <li>Understand that the use is off-label and usually self-pay</li>
                    <li>Can get to our Edison clinic for each infusion</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="insurance">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Insurance and Cost</h2>
            <p>Spravato is usually covered by the plans we accept, including Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare and AmeriHealth, once prior authorization is approved. Insurers want records of the antidepressants you have tried. Our team checks your benefits for free, usually within 24 hours, and handles the paperwork. See <a href="/spravato-cost-insurance-nj">Spravato cost and insurance in NJ</a>.</p>
            <p>Ketamine infusions for depression are typically not covered by insurance, so they are paid for by the patient. We will go over the cost with you before you book anything.</p>
            <p>Still weighing other options too? Compare <a href="/tms-vs-spravato">TMS and Spravato</a>, browse <a href="/treatments">all treatments we offer</a>, or see the <a href="/conditions">conditions we treat</a>.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Insurance Check';
$form_heading = 'Spravato or Ketamine? Ask Dr. Amin';
$form_subtext = 'Request an evaluation with Dr. Ritesh Amin. We will check your Spravato coverage, explain ketamine costs and reply within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Spravato vs Ketamine FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['Is Spravato the same thing as ketamine?', 'They are related but not the same. Ketamine is a mix of two mirror-image forms of one molecule. Spravato contains only one of them, esketamine, made as a nasal spray and FDA-approved for depression. IV ketamine is FDA-approved only as an anesthetic, so its use for depression is off-label.'],
    ['Which one works faster?', 'Both act on the glutamate system, and some people notice a change sooner than they did with standard antidepressants. Response varies from person to person, and neither works for everyone. Dr. Amin reviews your progress regularly whichever you choose.'],
    ['Does insurance cover Spravato or ketamine?', 'Spravato is usually covered by the plans we accept once prior authorization is approved. Ketamine infusions for depression are typically not covered by insurance and are paid for by the patient. Our team checks your benefits for free before you decide.'],
    ['Can I drive home after Spravato or a ketamine infusion?', 'No. After Spravato you cannot drive until the next day after a restful sleep. After a ketamine infusion you also need someone to take you home. Plan a ride before every visit.'],
    ['Where does Dr. Amin offer each treatment?', 'Spravato is given in person at our REMS-certified office. Ketamine infusions are given only at our Edison clinic at 35-37 Progress St. Your first evaluation can often be done by telehealth if you live in New Jersey.'],
    ['Can I switch from one to the other?', 'Sometimes. If one treatment has not helped enough or the side effects or costs are hard to manage, Dr. Amin can talk through whether the other is worth trying. Switching is decided case by case after reviewing how you responded.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Get a Straight Answer on Your Options</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book an evaluation with Dr. Amin. He will explain whether Spravato, ketamine or another approach suits you, and our team will check your coverage first.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
