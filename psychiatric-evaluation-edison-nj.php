<?php
$page_title = 'Psychiatric Evaluation in Edison, NJ | Dr. Ritesh Amin, MD';
$page_desc = 'A 45–60 minute adult psychiatric evaluation in Edison, NJ with board-certified Dr. Ritesh Amin. No referral needed. Call (732) 379-1797 to book yours.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/psychiatric-evaluation-edison-nj#webpage",
            "url": "https://drriteshamin.com/psychiatric-evaluation-edison-nj",
            "name": "Psychiatric Evaluation in Edison, NJ | Dr. Ritesh Amin, MD",
            "description": "A 45–60 minute adult psychiatric evaluation in Edison, NJ with board-certified Dr. Ritesh Amin. No referral needed. Call (732) 379-1797 to book yours.",
            "breadcrumb": { "@id": "https://drriteshamin.com/psychiatric-evaluation-edison-nj#breadcrumb" },
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "url": "https://drriteshamin.com/dr-ritesh-amin",
                "medicalSpecialty": "Psychiatry"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://drriteshamin.com/psychiatric-evaluation-edison-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Psychiatric Evaluation in Edison, NJ", "item": "https://drriteshamin.com/psychiatric-evaluation-edison-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/psychiatric-evaluation-edison-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How long does a psychiatric evaluation take?",
                    "acceptedAnswer": { "@type": "Answer", "text": "A first evaluation with Dr. Amin typically takes 45 to 60 minutes. Follow-up visits are then booked based on your plan." }
                },
                {
                    "@type": "Question",
                    "name": "Do I need a referral for a psychiatric evaluation?",
                    "acceptedAnswer": { "@type": "Answer", "text": "No. A referral is not needed for a general psychiatric consultation. Some insurance plans require a referral for TMS or Spravato, and our team will check this for you." }
                },
                {
                    "@type": "Question",
                    "name": "Is a psychiatric evaluation covered by insurance?",
                    "acceptedAnswer": { "@type": "Answer", "text": "With the plans we work with, a psychiatric evaluation is typically covered without prior authorization, at your standard co-pay. We accept Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we verify your benefits for free before the visit." }
                },
                {
                    "@type": "Question",
                    "name": "What should I bring to my first appointment?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Bring a photo ID, your insurance card, a list of your current medications with doses, any relevant medical records or referral letters, and copies of past psychiatric evaluations if you have them." }
                },
                {
                    "@type": "Question",
                    "name": "Can the evaluation be done by telehealth?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. General psychiatric evaluations can be done by secure video, as long as you are in New Jersey at the time of the visit. Coverage for telehealth varies by plan." }
                },
                {
                    "@type": "Question",
                    "name": "Will I get a diagnosis at the first visit?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Often Dr. Amin can share a working diagnosis and a first plan at the end of the visit. Sometimes he needs more information, such as past records, before settling on a diagnosis, and he will tell you what is still open." }
                }
            ]
        }
    ]
}
SCHEMA;
$extra_css  = '    .bi-faq-header { background: none; border: 0; appearance: none; -webkit-appearance: none; font: inherit; color: inherit; }
    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bi-condition { scroll-margin-top: 6.5rem; position: relative; padding: 5rem 0; }
    .bi-condition h2 { font-family: var(--font-serif); font-size: clamp(1.75rem, 3.2vw, 2.5rem); font-weight: 600; color: var(--color-midnight); margin-bottom: 1rem; line-height: 1.25; }
    .bi-condition .bi-condition-lead { font-size: 1.1rem; line-height: 1.7; color: var(--color-midnight-light); max-width: 650px; margin: 0 auto 3rem; }
    .bi-condition p { font-size: 0.95rem; line-height: 1.8; color: var(--color-text-light); margin-bottom: 1.25rem; }
    .bi-condition p a, .bi-card p a, .bi-note a { color: var(--color-gold); font-weight: 600; text-decoration: underline; }
    .bi-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; align-items: stretch; }
    .bi-card { background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; padding: 1.5rem; transition: all 0.3s ease; }
    .bi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(11,25,44,0.05); border-color: rgba(37,111,168,0.18); }
    .bi-card h3 { font-family: var(--font-sans); font-size: 0.98rem; font-weight: 700; color: var(--color-midnight); margin: 0 0 0.4rem; }
    .bi-card p { font-size: 0.86rem; line-height: 1.65; color: var(--color-text-light); margin: 0; }
    .bi-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; align-items: stretch; }
    .bi-stat { text-align: center; padding: 2rem 1rem; background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; display: flex; flex-direction: column; justify-content: center; min-height: 9rem; }
    .bi-stat-num { font-family: var(--font-serif); font-size: clamp(1.5rem, 2.2vw, 2.2rem); font-weight: 700; color: var(--color-gold); line-height: 1.1; margin-bottom: 0.6rem; white-space: nowrap; }
    .bi-stat-label { font-family: var(--font-sans); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-light); }
    .bi-how-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin: 3rem 0 0; align-items: stretch; }
    .bi-how-step { background: var(--color-midnight); border-radius: 1rem; padding: 2rem; position: relative; overflow: hidden; }
    .bi-how-step::before { content: ""; position: absolute; top: 0; left: 1.5rem; right: 1.5rem; height: 2px; background: linear-gradient(90deg, var(--color-gold), transparent); }
    .bi-how-num { font-family: var(--font-serif); font-size: 2rem; font-weight: 700; color: rgba(93,173,238,0.45); margin-bottom: 0.75rem; line-height: 1; }
    .bi-how-step h3 { font-family: var(--font-sans); font-size: 1rem; font-weight: 700; color: #fff; margin: 0 0 0.5rem; }
    .bi-how-step p { font-size: 0.86rem; line-height: 1.6; color: rgba(255,255,255,0.65); margin: 0; }
    .bi-split { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 3.5rem; align-items: center; }
    .bi-image-wrapper { position: relative; border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(11,25,44,0.1); }
    .bi-image-wrapper img { width: 100%; height: auto; max-height: 480px; object-fit: cover; display: block; border-radius: 1.5rem; }
    .bi-chips { display: flex; flex-wrap: wrap; gap: 0.6rem; justify-content: center; margin-top: 2rem; }
    .bi-chips a { padding: 0.45rem 1rem; border-radius: 999px; background: #fff; border: 1px solid rgba(37,111,168,0.18); color: var(--color-midnight); font-size: 0.85rem; font-weight: 600; text-decoration: none; }
    .bi-chips a:hover { border-color: var(--color-gold); color: var(--color-gold); }
    .bi-note { background: #fff; border-left: 4px solid var(--color-gold); border-radius: 0.75rem; padding: 1.25rem 1.5rem; margin-top: 2rem; font-size: 0.92rem; line-height: 1.7; color: var(--color-text-light); }
    .bi-note strong { color: var(--color-midnight); }
    .btn-call-outline { display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0.5rem !important; padding: 0.75rem 1.5rem !important; border-radius: 50px !important; font-weight: 600 !important; font-size: 0.875rem !important; background-color: #ffffff !important; color: var(--color-gold) !important; border: 2px solid var(--color-gold) !important; transition: all 0.3s ease; }
    .btn-call-outline:hover { background-color: var(--color-gold) !important; color: #ffffff !important; }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-cards-grid { grid-template-columns: repeat(2, 1fr); } .bi-how-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; } .bi-condition h2 { font-size: 1.75rem; } }
';
include __DIR__ . '/header.php';
$phone_svg = '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>';
$check_svg = '<svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
// Visible FAQ is rendered from the schema so the two always match.
$faqs = [];
foreach (json_decode($page_schema_json, true)['@graph'] as $node) {
    if ($node['@type'] === 'FAQPage') foreach ($node['mainEntity'] as $q) $faqs[] = [$q['name'], $q['acceptedAnswer']['text']];
}
?>

<!-- Hero -->
<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Adult Psychiatric Evaluation &middot; Edison</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Psychiatric Evaluation in Edison, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                A careful first assessment with ABPN board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a>. Plan for 45 to 60 minutes, bring your medication list, and leave with a clear plan. In person at our Edison clinic or by telehealth anywhere in New Jersey.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Book Your Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>No Referral Needed</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>No Prior Authorization for Evaluations</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>In Person or Telehealth</span>
            </div>
        </div>
    </div>
</section>

<!-- Facts Row -->
<section class="py-12 md:py-16 bg-beige-dark" id="stats">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">ABPN</div><div class="bi-stat-label">Board-Certified Psychiatrist</div></div>
            <div class="bi-stat"><div class="bi-stat-num">45&ndash;60 Min</div><div class="bi-stat-label">First Evaluation</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Mon&ndash;Fri</div><div class="bi-stat-label">9 AM &ndash; 5 PM</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Telehealth</div><div class="bi-stat-label">Evaluation Option</div></div>
        </div>
    </div>
</section>

<!-- Overview -->
<div class="bi-condition" id="overview">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">The First Step</span>
            <h2>What a Psychiatric Evaluation Is</h2>
            <p class="bi-condition-lead mx-auto">One unhurried conversation that shapes every decision after it.</p>
        </div>
        <div class="bi-split reveal">
            <div>
                <p>A psychiatric evaluation is a detailed conversation with a psychiatrist. The aim is to understand what you are going through, why it may be happening, and what is most likely to help. It is the starting point for all care at our practice, whether that leads to a medicine change, a referral for therapy, or a closer look at TMS or Spravato.</p>
                <p>Dr. Amin sees adults. People book an evaluation for many reasons: low mood that will not lift, worry or panic that gets in the way of work, trouble focusing, poor sleep, or a feeling that the current treatment has stopped working. Some come for a second opinion after several medicines have not helped.</p>
                <p>You do not need a referral from another doctor for a general psychiatric consultation. You can call us directly.</p>
                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-4 items-center">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Request an Evaluation</a>
                    <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
                </div>
            </div>
            <div class="bi-image-wrapper flex items-center justify-center">
                <img src="/assets/images/clinic-img-1.jpg" alt="Quiet consultation room with armchairs where Dr. Ritesh Amin meets patients for psychiatric evaluations" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- During the visit -->
<div class="bi-condition bg-beige-dark" id="during-visit">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">During the Visit</span>
            <h2>What Happens in Your 45 to 60 Minute Evaluation</h2>
            <p class="bi-condition-lead mx-auto">Dr. Amin asks about six areas. There are no wrong answers, and you can skip anything you are not ready to talk about yet.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>How You Feel Now</h3>
                <p>What you are noticing, how long it has lasted, and how it affects your sleep, work, appetite and relationships.</p>
            </div>
            <div class="bi-card">
                <h3>Your Mental Health History</h3>
                <p>Past episodes, earlier diagnoses, therapy you have tried, and any hospital stays.</p>
            </div>
            <div class="bi-card">
                <h3>Medicines You Have Tried</h3>
                <p>Names, doses, how long you took each one, what helped and what caused side effects. This matters for <a href="/blog/what-causes-treatment-resistant-depression">treatment-resistant depression</a>, which is commonly defined as not responding well enough to at least two antidepressants given at an adequate dose and for long enough.</p>
            </div>
            <div class="bi-card">
                <h3>Physical Health</h3>
                <p>Medical conditions, other prescriptions, alcohol and other substances. All of these can affect mood and which treatments are safe for you.</p>
            </div>
            <div class="bi-card">
                <h3>Family History</h3>
                <p>Mental health conditions in close relatives, which can point toward diagnoses such as <a href="/bipolar-treatment-edison-nj">bipolar disorder</a>.</p>
            </div>
            <div class="bi-card">
                <h3>Safety and Goals</h3>
                <p>Dr. Amin asks directly about thoughts of self-harm, as every psychiatrist should. He also asks what you most want to change.</p>
            </div>
        </div>
    </div>
</div>

<!-- What to bring & after -->
<div class="bi-condition" id="what-to-bring">
    <div class="container mx-auto px-4 max-w-5xl reveal">
        <h2>What to Bring</h2>
        <ul class="list-disc pl-6 space-y-2 text-gray-600 mb-6">
            <li>Photo ID and your insurance card</li>
            <li>A list of current medications with doses, including supplements</li>
            <li>Relevant medical records or referral letters</li>
            <li>Copies of past psychiatric evaluations, if you have them</li>
        </ul>
        <p>If you do not have old records, come anyway. Dr. Amin can work from what you remember, and with your permission we can coordinate with your previous provider to review records.</p>

        <h2 class="mt-12">After the Evaluation: Your Diagnosis and Plan</h2>
        <p>Before you leave, Dr. Amin explains what he thinks is going on in plain language and talks through the options. Your plan may include one or more of the following.</p>
        <h3 class="text-xl font-serif font-bold text-midnight mt-6 mb-2">A Working Diagnosis</h3>
        <p>Many conditions overlap. Low mood can come with anxiety, and poor focus can come from depression as well as ADHD. Sorting these out early helps you avoid treatments that do not fit. Read more about <a href="/depression-treatment-edison-nj">depression</a>, <a href="/anxiety-treatment-edison-nj">anxiety</a> and <a href="/adhd-treatment-edison-nj">adult ADHD</a> care.</p>
        <h3 class="text-xl font-serif font-bold text-midnight mt-6 mb-2">Medication, If It Fits</h3>
        <p>If a medicine makes sense, Dr. Amin explains why he is choosing it, what to expect and which side effects to watch for. Follow-up visits for <a href="/medical-management">medication management</a> can be in person or by telehealth.</p>
        <h3 class="text-xl font-serif font-bold text-midnight mt-6 mb-2">A Referral for Therapy</h3>
        <p>For many people, talk therapy works best alongside medication. If that fits your situation, we will point you toward a therapist.</p>
        <h3 class="text-xl font-serif font-bold text-midnight mt-6 mb-2">An Assessment for TMS or Spravato</h3>
        <p>If antidepressants have not helped enough, Dr. Amin may discuss <a href="/psychiatry-tms-therapy">TMS therapy</a> or <a href="/spravato-treatment-edison-nj">Spravato</a>. Insurers usually ask for documented failed antidepressant trials, often two to four, before approving TMS, and requirements vary by plan. The history taken at your evaluation becomes part of that record. See <a href="/blog/who-is-a-good-candidate-for-tms-therapy">who is a good candidate for TMS</a> and <a href="/blog/how-to-get-evaluated-for-spravato-therapy">how Spravato evaluations work</a>.</p>
    </div>
</div>

<!-- Insurance & Location -->
<div class="bi-condition bg-beige-dark" id="insurance">
    <div class="container mx-auto px-4 max-w-5xl reveal">
        <h2>Insurance and Cost</h2>
        <p>We work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we welcome self-pay patients. With these plans a psychiatric evaluation is typically covered without prior authorization, at your standard co-pay. Co-pays are collected at the time of service. We verify your benefits for free before the visit, usually within 24 hours. See our <a href="/insurance">insurance and financing page</a> for details.</p>

        <h2 class="mt-12">In Person in Edison or by Telehealth</h2>
        <p>Our Edison clinic is at <strong>35-37 Progress St, Suite AA5, Edison, NJ 08820</strong>, with free on-site parking and quick access to major highways. Office hours are Monday to Friday, 9:00 AM to 5:00 PM, with evening and weekend times available by appointment.</p>
        <p>Prefer video? Evaluations can also be done by <a href="/online-psychiatrist-nj">online psychiatry visit</a>, as long as you are in New Jersey at the time. Patients closer to South Brunswick can also see Dr. Amin at our <a href="/psychiatrist-kendall-park-nj">Kendall Park office</a>.</p>

        <div class="bi-note">
            <strong>In a crisis?</strong> Please do not wait for an evaluation. Call 911, or call or text 988 to reach the 988 Suicide &amp; Crisis Lifeline.
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Edison & Telehealth Evaluations';
$form_heading = 'Book a Psychiatric Evaluation';
$form_subtext = 'Tell us briefly what is going on. We reply within one business day and check your insurance benefits for free, usually within 24 hours.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<?php include __DIR__ . '/_reviews-partial.php'; ?>

<!-- FAQ -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow text-gold font-sans text-xs font-bold uppercase tracking-[2px] block mb-2">Got Questions?</span>
            <h2 class="section-title text-midnight font-serif font-bold">Psychiatric Evaluation FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
            <?php foreach ($faqs as [$q, $a]): ?>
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

<!-- Closing CTA -->
<section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
    <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Edison, NJ</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Start With a Proper Evaluation</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">One 45 to 60 minute visit with Dr. Amin, in Edison or by video, and a plan you understand.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Book Your Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
