<?php
$page_title = 'Treatment-Resistant Depression Treatment NJ | Dr. Amin';
$page_desc  = 'Depression not lifting after two or more antidepressants? Dr. Ritesh Amin offers TMS, Spravato and medication review in Edison, NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/treatment-resistant-depression-nj#webpage",
            "url": "https://drriteshamin.com/treatment-resistant-depression-nj",
            "name": "Treatment-Resistant Depression Treatment in NJ | Dr. Ritesh Amin, MD",
            "description": "Depression not lifting after two or more antidepressants? Dr. Ritesh Amin offers TMS, Spravato and medication review in Edison, NJ. Call (732) 379-1797.",
            "about": {
                "@type": "MedicalCondition",
                "name": "Treatment-Resistant Depression"
            },
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "medicalSpecialty": "Psychiatry",
                "url": "https://drriteshamin.com/dr-ritesh-amin"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://drriteshamin.com/treatment-resistant-depression-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Treatment-Resistant Depression Treatment in NJ", "item": "https://drriteshamin.com/treatment-resistant-depression-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/treatment-resistant-depression-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How do I know if my depression is treatment-resistant?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Depression is usually called treatment-resistant when it has not improved enough after at least two antidepressants taken at an adequate dose for an adequate length of time. Dr. Amin confirms this during an evaluation by reviewing your history and past medication trials." }
                },
                {
                    "@type": "Question",
                    "name": "Do I need a referral to be seen for treatment-resistant depression?",
                    "acceptedAnswer": { "@type": "Answer", "text": "No referral is needed for a general psychiatric consultation. Some insurance plans ask for a referral before TMS or Spravato, and our team checks this for you during the free benefits verification." }
                },
                {
                    "@type": "Question",
                    "name": "Which treatment will Dr. Amin recommend first?",
                    "acceptedAnswer": { "@type": "Answer", "text": "There is no single first step for everyone. The plan depends on your diagnosis, past medication trials, other health conditions, your schedule and your insurance. Dr. Amin explains the options that fit your situation and why." }
                },
                {
                    "@type": "Question",
                    "name": "Is IV ketamine FDA-approved for depression?",
                    "acceptedAnswer": { "@type": "Answer", "text": "No. IV ketamine is used off-label for depression, which means it is not FDA-approved for that purpose. At our practice ketamine infusions are self-pay, with financing available. Spravato, a nasal spray form of esketamine, is FDA-approved for treatment-resistant depression in adults." }
                },
                {
                    "@type": "Question",
                    "name": "Can I have my first visit by telehealth?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Telehealth is available for general psychiatric evaluations and medication management follow-ups. TMS, Spravato and ketamine treatments are given in person only, not by telehealth." }
                },
                {
                    "@type": "Question",
                    "name": "What should I bring to my evaluation?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Bring a photo ID, your insurance card, a list of current medications with doses, any records or referral letters, and past psychiatric evaluations. A list of antidepressants you have tried, with doses and how long you took them, is especially helpful." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Edison &amp; Kendall Park, NJ</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Treatment-Resistant Depression Treatment in NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                If you have tried two or more antidepressants and still feel stuck, there are other options. Board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> reviews what you have already tried and builds a plan that may include medication changes, TMS or Spravato.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Request an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-beige-dark" id="stats" aria-label="Key facts">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">2+ Trials</div><div class="bi-stat-label">Common Definition of TRD</div></div>
            <div class="bi-stat"><div class="bi-stat-num">FDA</div><div class="bi-stat-label">Cleared TMS &amp; Approved Spravato</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Prior Auth</div><div class="bi-stat-label">Handled by Our Team</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2 Offices</div><div class="bi-stat-label">Edison &amp; Kendall Park</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="what-is-trd">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>What Treatment-Resistant Depression Means</h2>
                <p>Treatment-resistant depression (TRD) is the term doctors use when major depression has not improved enough after at least two antidepressants, each taken at an adequate dose for an adequate length of time. It does not mean you are untreatable. It means the usual first steps have not worked for you, and it is time to look at the problem differently.</p>
                <p>Many people reach this point quietly. They have switched pills several times, put up with side effects, and started to wonder whether anything will help. If that sounds familiar, a fresh evaluation is a reasonable next step. Our article on <a href="/blog/what-causes-treatment-resistant-depression">what causes treatment-resistant depression</a> covers the common reasons medication may fall short.</p>
                <p>If you are having thoughts of harming yourself, call 911 or the 988 Suicide &amp; Crisis Lifeline right away.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-1.jpg" alt="Consultation room with leather armchairs, a sofa and two desks at Dr. Ritesh Amin's New Jersey psychiatry practice" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="evaluation">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>How Dr. Amin Evaluates Treatment-Resistant Depression</h2>
            <p class="bi-condition-lead mx-auto">Before recommending anything new, Dr. Amin checks whether the depression is truly resistant, or whether something else has been getting in the way.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Confirm the diagnosis</h3>
                <p>A full psychiatric evaluation looks at your symptoms, their history and patterns that can change the treatment plan, such as features of <a href="/bipolar-treatment-edison-nj">bipolar disorder</a>, anxiety or trauma.</p>
            </div>
            <div class="bi-card">
                <h3>Rule out other causes</h3>
                <p>Medical problems, sleep issues, substance use and interactions between medications can all keep depression going. These are reviewed and, where needed, followed up with your other doctors.</p>
            </div>
            <div class="bi-card">
                <h3>Review past medication trials</h3>
                <p>For each antidepressant you have tried, Dr. Amin looks at the dose, how long you took it, side effects and why it was stopped. A trial that was too short or too low may not count as a true failure.</p>
            </div>
            <div class="bi-card">
                <h3>Match options to your situation</h3>
                <p>The plan takes in your health, your schedule, whether you can arrange transport, and your insurance. You leave knowing which options fit and what the next step is.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="options">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Treatment Options for TRD at Our NJ Offices</h2>
            <p>Dr. Amin offers several approaches. Some patients use one; others combine them over time. Here is how each works and who it tends to suit.</p>

            <h3>Medication optimization</h3>
            <p>Sometimes the answer is a better-built medication plan: a dose change, a different class of antidepressant, or adding a second medication. This is often the starting point when past trials were short or poorly tolerated. Learn more about <a href="/medical-management">medication management</a> with Dr. Amin.</p>
            <p><strong>Insurance:</strong> psychiatric evaluation and medication management are covered by the plans we accept, with no prior authorization. Standard co-pays apply.</p>

            <h3>TMS therapy (standard, Deep TMS and accelerated)</h3>
            <p>Transcranial magnetic stimulation uses magnetic pulses to stimulate areas of the brain involved in mood. It was FDA-cleared in 2008 for adults with major depression who have not responded to antidepressants. It needs no anesthesia, and you can drive yourself home. A standard course is daily sessions, five days a week, for about four to six weeks.</p>
            <p>Dr. Amin offers <a href="/psychiatry-tms-therapy">standard TMS</a>, <a href="/deep-tms-therapy-nj">Deep TMS</a> with an H-coil, and <a href="/accelerated-tms-therapy-nj">accelerated TMS</a> using theta-burst stimulation, which was FDA-cleared for depression in 2018. TMS tends to suit people who want a non-drug option or who could not tolerate medication side effects. Read more about <a href="/psychiatry/tms-for-treatment-resistant-depression">TMS for treatment-resistant depression</a>.</p>
            <p><strong>Insurance:</strong> covered by the plans we accept, with prior authorization. Our team prepares and submits it. See <a href="/tms-therapy-cost-insurance-nj">TMS cost and insurance in NJ</a>.</p>

            <h3>Spravato (esketamine nasal spray)</h3>
            <p><a href="/spravato-treatment-edison-nj">Spravato</a> was FDA-approved in 2019 for adults with treatment-resistant depression. You use the nasal spray yourself at our certified office and are monitored for at least two hours. You cannot drive until the next day after a restful sleep, so you will need a ride. Early on, sessions are twice a week. It tends to suit people who can commit to in-office visits and arrange transport.</p>
            <p><strong>Insurance:</strong> covered by the plans we accept, with prior authorization, and it must be given in a REMS-certified setting. See <a href="/spravato-cost-insurance-nj">Spravato cost and insurance</a>.</p>

            <h3>Ketamine IV infusions</h3>
            <p>Ketamine given by IV infusion is used off-label for depression. That means it is not FDA-approved for this use, and you should weigh that with Dr. Amin. Infusions are given in person under medical supervision. Read about <a href="/ketamine-therapy-edison-nj">ketamine therapy in Edison</a>.</p>
            <p><strong>Insurance:</strong> self-pay at our practice, with financing available.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="compare">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="reveal">
            <h2>Options at a Glance</h2>
            <div class="bi-table-wrap">
                <table class="bi-table">
                    <caption>Treatment-resistant depression options at Dr. Amin's practice</caption>
                    <thead>
                        <tr><th scope="col">Option</th><th scope="col">FDA status for depression</th><th scope="col">Where</th><th scope="col">Insurance at our practice</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Medication management</th><td>Varies by medication</td><td>In person or telehealth</td><td>Covered, no prior authorization</td></tr>
                        <tr><th scope="row">TMS</th><td>FDA-cleared (2008)</td><td>In person</td><td>Covered, prior authorization</td></tr>
                        <tr><th scope="row">Spravato</th><td>FDA-approved for TRD (2019)</td><td>In person, REMS-certified office</td><td>Covered, prior authorization</td></tr>
                        <tr><th scope="row">IV ketamine</th><td>Off-label, not FDA-approved</td><td>In person</td><td>Self-pay, financing available</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-4 text-sm">Coverage depends on your specific plan. We verify your benefits for free before treatment starts. Weighing TMS against Spravato? Read our <a href="/tms-vs-spravato">TMS vs Spravato comparison</a>.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="next-steps">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Your Next Steps</h2>
            <ol class="bi-list" style="list-style: decimal;">
                <li><strong>Contact us.</strong> Call (732) 379-1797 or use the form below. We reply within one business day.</li>
                <li><strong>Free insurance check.</strong> Our team verifies your benefits, usually within 24 hours, and tells you whether a referral or prior authorization is needed.</li>
                <li><strong>Evaluation with Dr. Amin.</strong> The first visit usually takes 45 to 60 minutes, in Edison, Kendall Park or by telehealth.</li>
                <li><strong>Start treatment.</strong> Once coverage is confirmed, we schedule your treatment sessions.</li>
            </ol>
            <p>Please bring a photo ID, your insurance card, your current medications with doses, and any past records. Questions about plans we accept? See our <a href="/insurance">insurance and financing page</a>.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Request an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Insurance Check';
$form_heading = 'Request a Treatment-Resistant Depression Evaluation';
$form_subtext = 'Tell us a little about what you have tried so far. Our coordinator will reply within one business day and check your insurance benefits for free.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Treatment-Resistant Depression FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['How do I know if my depression is treatment-resistant?', 'Depression is usually called treatment-resistant when it has not improved enough after at least two antidepressants taken at an adequate dose for an adequate length of time. Dr. Amin confirms this during an evaluation by reviewing your history and past medication trials.'],
    ['Do I need a referral to be seen for treatment-resistant depression?', 'No referral is needed for a general psychiatric consultation. Some insurance plans ask for a referral before TMS or Spravato, and our team checks this for you during the free benefits verification.'],
    ['Which treatment will Dr. Amin recommend first?', 'There is no single first step for everyone. The plan depends on your diagnosis, past medication trials, other health conditions, your schedule and your insurance. Dr. Amin explains the options that fit your situation and why.'],
    ['Is IV ketamine FDA-approved for depression?', 'No. IV ketamine is used off-label for depression, which means it is not FDA-approved for that purpose. At our practice ketamine infusions are self-pay, with financing available. Spravato, a nasal spray form of esketamine, is FDA-approved for treatment-resistant depression in adults.'],
    ['Can I have my first visit by telehealth?', 'Telehealth is available for general psychiatric evaluations and medication management follow-ups. TMS, Spravato and ketamine treatments are given in person only, not by telehealth.'],
    ['What should I bring to my evaluation?', 'Bring a photo ID, your insurance card, a list of current medications with doses, any records or referral letters, and past psychiatric evaluations. A list of antidepressants you have tried, with doses and how long you took them, is especially helpful.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Talk to Dr. Amin About What Comes Next</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">If medication has not been enough, book an evaluation at our Edison or Kendall Park office. We will check your insurance first.</p>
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
            <li><a href="/spravato-for-treatment-resistant-depression" class="text-gold font-semibold hover:underline">Spravato for treatment-resistant depression</a></li>
            <li><a href="/spravato-vs-ketamine" class="text-gold font-semibold hover:underline">Spravato vs ketamine: how they differ</a></li>
        </ul>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php
$page_sources = [
    'https://www.nimh.nih.gov/health/topics/depression' => 'National Institute of Mental Health: Depression',
    'https://www.nimh.nih.gov/health/topics/brain-stimulation-therapies/brain-stimulation-therapies' => 'National Institute of Mental Health: Brain Stimulation Therapies',
    'https://medlineplus.gov/druginfo/meds/a619017.html' => 'MedlinePlus: Esketamine Nasal Spray',
];
include __DIR__ . '/_sources-partial.php';
?>
<?php include __DIR__ . '/footer.php'; ?>
