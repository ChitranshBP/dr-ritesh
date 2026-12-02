<?php
$page_title = 'Postpartum Depression Treatment NJ | Dr. Ritesh Amin';
$page_desc  = 'Postpartum depression care in Edison, NJ with Dr. Ritesh Amin: evaluation, breastfeeding-aware medication and drug-free TMS. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/postpartum-depression-treatment-nj#webpage",
            "url": "https://drriteshamin.com/postpartum-depression-treatment-nj",
            "name": "Postpartum Depression Treatment NJ | Dr. Ritesh Amin, MD",
            "description": "Postpartum depression care in Edison, NJ with Dr. Ritesh Amin: evaluation, breastfeeding-aware medication and drug-free TMS. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Postpartum Depression (Major Depressive Disorder with Peripartum Onset)" },
                { "@type": "MedicalTherapy", "name": "Transcranial Magnetic Stimulation (TMS)" },
                { "@type": "MedicalTherapy", "name": "Psychiatric Medication Management" }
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
            "@id": "https://drriteshamin.com/postpartum-depression-treatment-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Postpartum Depression Treatment", "item": "https://drriteshamin.com/postpartum-depression-treatment-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/postpartum-depression-treatment-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How do I know if it is the baby blues or postpartum depression?",
                    "acceptedAnswer": { "@type": "Answer", "text": "The baby blues usually start a few days after birth and fade within about two weeks. If low mood, anxiety or loss of interest lasts longer than that, keeps getting worse, or makes it hard to care for yourself or your baby, it may be postpartum depression and is worth an evaluation." }
                },
                {
                    "@type": "Question",
                    "name": "Can I take an antidepressant while breastfeeding?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Often, yes. Several antidepressants have been studied in breastfeeding. Dr. Amin talks through the benefits and risks with you, and the decision is made together with you and, where helpful, your OB and your baby's pediatrician." }
                },
                {
                    "@type": "Question",
                    "name": "Is TMS safe while breastfeeding?",
                    "acceptedAnswer": { "@type": "Answer", "text": "TMS uses magnetic pulses, not a medicine, so nothing passes into breast milk. It is FDA-cleared for major depression in adults, and postpartum depression is a form of major depression. Research on TMS specifically after childbirth is small but encouraging." }
                },
                {
                    "@type": "Question",
                    "name": "Can I use Spravato after having a baby?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Spravato's labeling says breastfeeding is not recommended during treatment. If you are breastfeeding, Dr. Amin will usually look at other options first. If you are not breastfeeding, it may be discussed like any other depression treatment." }
                },
                {
                    "@type": "Question",
                    "name": "Can I see Dr. Amin by telehealth with a newborn at home?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. Psychiatric evaluations and medication follow-ups are available by telehealth for patients in New Jersey. TMS is done in person at the clinic." }
                },
                {
                    "@type": "Question",
                    "name": "What should I do if I have thoughts of harming myself or my baby?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Get help right away. Call or text 988 to reach the Suicide and Crisis Lifeline, or call 911 or go to the nearest emergency room if anyone is in immediate danger. These thoughts are a medical emergency, not a personal failing." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Postpartum Depression</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Postpartum Depression Treatment in NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Feeling low, numb or constantly on edge after having a baby is common, and it is treatable. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a>, a board-certified psychiatrist, sees new mothers in Edison and Kendall Park and by telehealth across New Jersey.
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
            <div class="bi-stat"><div class="bi-stat-num">Telehealth</div><div class="bi-stat-label">Evaluations Across NJ</div></div>
            <div class="bi-stat"><div class="bi-stat-num">No Medication</div><div class="bi-stat-label">Involved in TMS</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Free</div><div class="bi-stat-label">Insurance Benefit Check</div></div>
            <div class="bi-stat"><div class="bi-stat-num">988</div><div class="bi-stat-label">Call or Text in a Crisis</div></div>
        </div>
    </div>
</section>

<div class="bi-condition" id="what-is-ppd">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What Postpartum Depression Is</h2>
            <p>Postpartum depression is major depression that begins during pregnancy or after giving birth. Psychiatrists call it major depressive disorder with peripartum onset. It is a medical condition, not a sign that you are a bad parent or that you are not trying hard enough.</p>
            <p>Sleep loss, hormone shifts, past depression, a hard delivery and little support at home can all raise the risk, but it also happens to people with none of these.</p>

            <h3>Baby blues or something more?</h3>
            <p>Most new mothers have a few days of tearfulness, mood swings and worry soon after birth. These baby blues usually fade on their own within about two weeks.</p>
            <p>Postpartum depression lasts longer and runs deeper. It may start weeks or months after delivery and gets in the way of eating, sleeping and enjoying anything at all.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="symptoms">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>Common Symptoms</h2>
                <p>Symptoms vary from person to person. Many mothers describe some of the following for two weeks or more:</p>
                <ul class="bi-list">
                    <li>Sadness, emptiness or crying that does not lift</li>
                    <li>Loss of interest in things you used to like, including the baby</li>
                    <li>Feeling disconnected from your child, or guilty that you do not feel the way you expected</li>
                    <li>Constant worry, racing thoughts or panic</li>
                    <li>Trouble sleeping even when you have the chance</li>
                    <li>Changes in appetite, low energy and trouble concentrating</li>
                    <li>Feeling worthless, hopeless or like a burden</li>
                    <li>Thoughts of harming yourself or that your family would be better off without you</li>
                </ul>
                <p>Anxiety is often as loud as the low mood. Some people have frightening, unwanted thoughts about the baby being hurt. Telling a doctor about these thoughts is safe and helps us treat you properly.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-1.jpg" alt="Quiet consultation room with leather armchairs at Dr. Ritesh Amin's New Jersey psychiatry practice" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="urgent-help">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>When to Get Help Right Away</h2>
            <div class="bi-note">
                <p>If you are thinking about suicide or harming yourself or your baby, call or text <strong>988</strong> to reach the Suicide &amp; Crisis Lifeline, any time of day. If anyone is in immediate danger, call <strong>911</strong> or go to the nearest emergency room.</p>
                <p>Postpartum psychosis is rare but is a medical emergency. Warning signs include confusion, seeing or hearing things that are not there, strong suspicion or beliefs that do not make sense to others, going days with almost no sleep, or sudden extreme changes in behavior. Call 911 or go to the emergency room. Do not wait for an office appointment.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="evaluation">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>How Dr. Amin Evaluates Postpartum Depression</h2>
            <p>Care starts with a full <a href="/psychiatric-evaluation-edison-nj">psychiatric evaluation</a>. Dr. Amin asks about your mood, sleep, pregnancy and delivery, past depression or bipolar symptoms, family history, current medicines and whether you are breastfeeding. He also checks for safety concerns and for medical issues, such as thyroid problems, that can look like depression.</p>
            <p>You can come to the Edison or Kendall Park clinic, or see him from home through <a href="/online-psychiatrist-nj">online psychiatry for New Jersey patients</a>. With a newborn, skipping the drive can make it much easier to keep the appointment.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="treatment-options">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Treatment Options We Offer</h2>
            <p class="bi-condition-lead mx-auto">The plan depends on how severe your symptoms are, what you have tried before and whether you are breastfeeding. Many people use more than one approach.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Medication management</h3>
                <p>Antidepressants are a common first step. Several have been studied in breastfeeding, and some pass into milk in only small amounts. Dr. Amin explains the trade-offs plainly, starts carefully and follows up closely.</p>
                <p>Decisions about medication while nursing are made with you, and with your OB and your baby's pediatrician when that helps. Learn more about <a href="/medical-management">medication management</a>.</p>
            </div>
            <div class="bi-card">
                <h3>TMS therapy</h3>
                <p>Transcranial magnetic stimulation uses magnetic pulses to stimulate mood-related areas of the brain. It is FDA-cleared for major depression in adults, and postpartum depression is a form of major depression.</p>
                <p>Because no medicine is involved, nothing passes into breast milk. Small studies in postpartum depression are encouraging, though the research is still limited. See how <a href="/psychiatry-tms-therapy">TMS therapy</a> works.</p>
            </div>
            <div class="bi-card">
                <h3>Spravato (esketamine)</h3>
                <p>Spravato is used for treatment-resistant depression in adults. Its labeling states that breastfeeding is not recommended during treatment, so it is generally not an option while you are nursing.</p>
                <p>If you are not breastfeeding and other treatments have not helped, Dr. Amin may discuss it. Read <a href="/what-is-spravato">what Spravato is and how it is given</a>.</p>
            </div>
            <div class="bi-card">
                <h3>Other medicines you may hear about</h3>
                <p>Zuranolone is an oral medicine approved by the FDA specifically for postpartum depression. If you have read about it, bring your questions to your visit and Dr. Amin will talk through how it compares with the options above.</p>
                <p>Therapy and practical support at home also matter, and we encourage both alongside medical treatment.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="tms-details">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What TMS Looks Like for a New Mother</h2>
            <p>A standard course means short weekday visits for about four to six weeks. You stay awake in a chair, there is no anesthesia, and most people drive themselves home and go straight back to their day. The practice uses Magstim and BrainsWay Deep TMS systems.</p>
            <p>The most common side effects are scalp discomfort and headache, which often ease over the first week or two. Seizure is a rare risk. People with certain metal implants in or near the head are usually not candidates. Our page on <a href="/tms-therapy-side-effects-safety">TMS side effects and safety</a> covers this in more detail.</p>
            <p>The daily schedule is the hardest part for many new parents. It helps to line up a partner, relative or sitter for the visits before you start.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="insurance">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Insurance and Getting Started</h2>
            <p>We accept Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, Oxford, Blue Cross Blue Shield and AmeriHealth. Our team runs a free benefit check, usually within 24 hours, and handles prior authorization where a plan requires it. Most plans do not need a referral, though some HMOs do. See our <a href="/insurance">insurance page</a> for details.</p>
            <p>For TMS, insurers generally apply the same rules as for any major depression, which often means trying antidepressants first. We will tell you what your plan asks for before you commit to anything.</p>
            <p>Postpartum depression is one of many <a href="/conditions">conditions we treat</a>. You can also browse all <a href="/treatments">treatments offered at the practice</a>, or read about <a href="/depression-treatment-edison-nj">depression treatment in Edison</a> more broadly.</p>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Free Insurance Check';
$form_heading = 'Talk to Dr. Amin About Postpartum Depression';
$form_subtext = 'Request an in-person or telehealth evaluation. We will check your coverage and reply within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Postpartum Depression FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['How do I know if it is the baby blues or postpartum depression?', 'The baby blues usually start a few days after birth and fade within about two weeks. If low mood, anxiety or loss of interest lasts longer than that, keeps getting worse, or makes it hard to care for yourself or your baby, it may be postpartum depression and is worth an evaluation.'],
    ['Can I take an antidepressant while breastfeeding?', 'Often, yes. Several antidepressants have been studied in breastfeeding. Dr. Amin talks through the benefits and risks with you, and the decision is made together with you and, where helpful, your OB and your baby\'s pediatrician.'],
    ['Is TMS safe while breastfeeding?', 'TMS uses magnetic pulses, not a medicine, so nothing passes into breast milk. It is FDA-cleared for major depression in adults, and postpartum depression is a form of major depression. Research on TMS specifically after childbirth is small but encouraging.'],
    ['Can I use Spravato after having a baby?', 'Spravato\'s labeling says breastfeeding is not recommended during treatment. If you are breastfeeding, Dr. Amin will usually look at other options first. If you are not breastfeeding, it may be discussed like any other depression treatment.'],
    ['Can I see Dr. Amin by telehealth with a newborn at home?', 'Yes. Psychiatric evaluations and medication follow-ups are available by telehealth for patients in New Jersey. TMS is done in person at the clinic.'],
    ['What should I do if I have thoughts of harming myself or my baby?', 'Get help right away. Call or text 988 to reach the Suicide and Crisis Lifeline, or call 911 or go to the nearest emergency room if anyone is in immediate danger. These thoughts are a medical emergency, not a personal failing.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">You Do Not Have to Wait It Out</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book an evaluation with Dr. Amin, in person or by telehealth. Our team will check your coverage before your first visit.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
