<?php
$page_title = 'Spravato Cost & Insurance Coverage in NJ | Dr. Ritesh Amin';
$page_desc  = 'Spravato insurance coverage in NJ explained: prior authorization, what you may owe and savings programs. Free benefits check. Call (732) 379-1797 today.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/spravato-cost-insurance-nj#webpage",
            "url": "https://drriteshamin.com/spravato-cost-insurance-nj",
            "name": "Spravato Cost & Insurance Coverage in NJ | Dr. Ritesh Amin, MD",
            "description": "Spravato insurance coverage in NJ explained: prior authorization, what you may owe and savings programs. Free benefits check. Call (732) 379-1797 today.",
            "about": [
                { "@type": "Drug", "name": "Spravato (esketamine) nasal spray" },
                { "@type": "MedicalCondition", "name": "Treatment-Resistant Depression" }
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
            "@id": "https://drriteshamin.com/spravato-cost-insurance-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Spravato Cost & Insurance in NJ", "item": "https://drriteshamin.com/spravato-cost-insurance-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/spravato-cost-insurance-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Is Spravato covered by insurance in New Jersey?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Spravato is covered by the insurance plans we accept when the plan approves a prior authorization. Coverage details differ from plan to plan, so our team verifies your benefits for free before treatment starts." }
                },
                {
                    "@type": "Question",
                    "name": "How much will Spravato cost me?",
                    "acceptedAnswer": { "@type": "Answer", "text": "It depends on your plan, your deductible and whether the medication is billed through your pharmacy or medical benefit. After we verify your benefits, we explain what you are likely to owe before your first session." }
                },
                {
                    "@type": "Question",
                    "name": "Does Medicare cover Spravato?",
                    "acceptedAnswer": { "@type": "Answer", "text": "We accept Medicare, and Spravato is covered with prior authorization. Medicare patients cannot use manufacturer copay savings programs, so we review your Medicare benefits with you before treatment." }
                },
                {
                    "@type": "Question",
                    "name": "How long does Spravato prior authorization take?",
                    "acceptedAnswer": { "@type": "Answer", "text": "It varies by insurer. We usually complete the benefits check within 24 hours, then submit the prior authorization and follow up with your plan until there is a decision. We keep you updated along the way." }
                },
                {
                    "@type": "Question",
                    "name": "What if my insurance denies Spravato?",
                    "acceptedAnswer": { "@type": "Answer", "text": "A denial is not always final. Our team helps with appeals, which often means sending more detail about your diagnosis and past treatments. Dr. Amin can also talk with you about other covered options such as TMS." }
                },
                {
                    "@type": "Question",
                    "name": "Can I use my HSA or FSA for Spravato?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. We accept HSA and FSA cards, which can help with co-pays, coinsurance and deductible costs." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Billing &amp; Coverage Guide</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Spravato Cost &amp; Insurance Coverage in NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Spravato is covered by the insurance plans we accept once prior authorization is approved. Our team checks your benefits for free and handles the paperwork, so you know what to expect before your first visit with <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a>.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Check My Spravato Coverage</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 bg-beige-dark" id="stats" aria-label="Key facts">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">Prior Auth</div><div class="bi-stat-label">Handled by Our Team</div></div>
            <div class="bi-stat"><div class="bi-stat-num">24 Hrs</div><div class="bi-stat-label">Typical Benefits Check</div></div>
            <div class="bi-stat"><div class="bi-stat-num">REMS</div><div class="bi-stat-label">Certified Setting Required</div></div>
            <div class="bi-stat"><div class="bi-stat-num">HSA / FSA</div><div class="bi-stat-label">Accepted</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="coverage">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>Is Spravato Covered by Insurance in NJ?</h2>
                <p>At our practice, <a href="/spravato-treatment-edison-nj">Spravato treatment</a> is covered by the plans we accept: Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare and AmeriHealth. Every one of these requires prior authorization before the first dose.</p>
                <p>Covered does not mean free. What you pay depends on your plan's design, and two people with the same insurer can owe different amounts. That is why we verify your benefits before treatment starts, at no charge.</p>
                <p>New to this medication? <a href="/what-is-spravato">What Is Spravato?</a> explains how it works and what a visit looks like.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-2.jpg" alt="Private room with a leather recliner and side table at Dr. Ritesh Amin's New Jersey practice" width="768" height="1024" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="what-insurers-ask">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What Insurers Usually Ask For</h2>
            <p>Prior authorization is your plan's way of confirming the treatment is medically necessary. For Spravato, insurers commonly want:</p>
            <ul class="bi-list">
                <li><strong>A diagnosis of <a href="/treatment-resistant-depression-nj">treatment-resistant depression</a></strong> from a psychiatric evaluation.</li>
                <li><strong>Records of failed antidepressant trials</strong>, usually at least two, with the names, doses and how long each was taken.</li>
                <li><strong>Treatment at a REMS-certified site</strong>, because Spravato must be given and monitored in a certified healthcare setting.</li>
                <li><strong>Current treatment details</strong>, such as whether you are also taking an oral antidepressant.</li>
            </ul>
            <p>Requirements vary by plan, and some plans also ask for a referral. Our guide on <a href="/blog/how-to-get-evaluated-for-spravato-therapy">how to get evaluated for Spravato</a> walks through the evaluation step by step.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="what-you-may-pay">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What You May Pay</h2>
            <p>A Spravato bill usually has more than one part. Knowing them makes your benefits summary easier to read.</p>
            <h3>The medication</h3>
            <p>Depending on your plan, the Spravato medication is billed through either your pharmacy benefit or your medical benefit. Each can have its own co-pay, coinsurance or deductible.</p>
            <h3>The visit and monitoring</h3>
            <p>Each session includes an office visit and at least two hours of monitoring by our staff. These services are billed separately from the medication.</p>
            <h3>Your plan's cost sharing</h3>
            <p>Co-pays, coinsurance and any deductible you have not met yet all affect your share. Because Spravato visits are frequent in the first month, costs can add up early in treatment. Co-pays are collected at the time of service.</p>
            <p>We do not quote prices on this page because they depend on your plan. Once your benefits are verified, we give you a clear estimate before your first session.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="ways-to-lower-costs">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Ways to Lower Your Costs</h2>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Manufacturer savings program</h3>
                <p>Johnson &amp; Johnson, the maker of Spravato, runs a support program called Spravato withMe, which offers savings for eligible patients with commercial insurance. Terms change, so confirm your eligibility with the program directly. Medicare patients cannot use manufacturer copay programs.</p>
            </div>
            <div class="bi-card">
                <h3>HSA and FSA</h3>
                <p>We accept health savings account and flexible spending account cards for eligible costs such as co-pays and deductibles.</p>
            </div>
            <div class="bi-card">
                <h3>Payment plans</h3>
                <p>Ask about our 0% interest payment plans with no credit check if your share of the cost is hard to manage at once.</p>
            </div>
            <div class="bi-card">
                <h3>Appeals if you are denied</h3>
                <p>A denial is not always the end. Our team helps prepare appeals, often by adding detail about your diagnosis and past treatments.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="how-it-works">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>How Our Benefits Check Works</h2>
            <ol class="bi-list" style="list-style: decimal;">
                <li><strong>Send us your details.</strong> Call (732) 379-1797 or use the form below with your insurance information.</li>
                <li><strong>We verify your benefits.</strong> Usually within 24 hours, at no cost, including co-pays, deductible and referral rules.</li>
                <li><strong>Evaluation with Dr. Amin.</strong> He confirms whether Spravato is right for you and documents what your plan needs.</li>
                <li><strong>We submit prior authorization.</strong> Our team follows up with your plan and tells you as soon as there is a decision.</li>
            </ol>
            <p>Comparing options? See our <a href="/tms-vs-spravato">TMS vs Spravato comparison</a> and <a href="/tms-therapy-cost-insurance-nj">TMS cost and insurance in NJ</a>, or read our full <a href="/insurance">insurance and financing page</a>.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Check My Coverage</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Spravato Benefits Check';
$form_heading = 'Find Out What Your Plan Covers';
$form_subtext = 'Share your insurance details and our team will verify your Spravato benefits for free, usually within 24 hours.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Spravato Cost &amp; Insurance FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['Is Spravato covered by insurance in New Jersey?', 'Spravato is covered by the insurance plans we accept when the plan approves a prior authorization. Coverage details differ from plan to plan, so our team verifies your benefits for free before treatment starts.'],
    ['How much will Spravato cost me?', 'It depends on your plan, your deductible and whether the medication is billed through your pharmacy or medical benefit. After we verify your benefits, we explain what you are likely to owe before your first session.'],
    ['Does Medicare cover Spravato?', 'We accept Medicare, and Spravato is covered with prior authorization. Medicare patients cannot use manufacturer copay savings programs, so we review your Medicare benefits with you before treatment.'],
    ['How long does Spravato prior authorization take?', 'It varies by insurer. We usually complete the benefits check within 24 hours, then submit the prior authorization and follow up with your plan until there is a decision. We keep you updated along the way.'],
    ['What if my insurance denies Spravato?', 'A denial is not always final. Our team helps with appeals, which often means sending more detail about your diagnosis and past treatments. Dr. Amin can also talk with you about other covered options such as TMS.'],
    ['Can I use my HSA or FSA for Spravato?', 'Yes. We accept HSA and FSA cards, which can help with co-pays, coinsurance and deductible costs.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Know Your Spravato Costs Before You Start</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Our team will verify your benefits for free and handle prior authorization with your insurer. Treatment is given in person in a REMS-certified setting.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Check My Coverage</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
