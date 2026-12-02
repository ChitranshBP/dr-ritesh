<?php
$page_title = 'Neuropathy Treatment in Kendall Park, NJ | Dr. Amin, MD';
$page_desc  = 'Numb, tingling or burning feet? Find the cause of your neuropathy and get a plan for nerve pain and foot care in Kendall Park, NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/neuropathy-treatment-kendall-park-nj#webpage",
            "url": "https://drriteshamin.com/neuropathy-treatment-kendall-park-nj",
            "name": "Neuropathy Treatment in Kendall Park, NJ | Dr. Ritesh Amin, MD",
            "description": "Numb, tingling or burning feet? Find the cause of your neuropathy and get a plan for nerve pain and foot care in Kendall Park, NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Peripheral neuropathy" },
                { "@type": "MedicalCondition", "name": "Diabetic neuropathy" },
                { "@type": "MedicalCondition", "name": "Neuropathic pain" }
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
            "@id": "https://drriteshamin.com/neuropathy-treatment-kendall-park-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Neurology Care in Kendall Park", "item": "https://drriteshamin.com/neurologist-kendall-park-nj/" },
                { "@type": "ListItem", "position": 3, "name": "Neuropathy Treatment", "item": "https://drriteshamin.com/neuropathy-treatment-kendall-park-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/neuropathy-treatment-kendall-park-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Can peripheral neuropathy be reversed?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Sometimes symptoms improve when the cause is treated, for example by correcting a low B12 level. Damage that built up over years may not fully reverse. The goals are to stop it getting worse, ease symptoms and protect your feet."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you do nerve conduction studies or EMG in the office?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "No. When those tests are needed, Dr. Amin arranges them with an outside provider and goes over the results with you."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Why see Dr. Amin for neuropathy?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "He evaluates neuropathy at our Kendall Park clinic and, as a board-certified psychiatrist, also pays attention to the sleep and mood problems that often come with nerve pain. He refers you to a neurologist when specialist care is needed."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Will I be prescribed an antidepressant for nerve pain?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Some antidepressants are used for nerve pain even in people who are not depressed. Whether one makes sense for you depends on your health, your other medicines and your preferences. It is one option among several."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Is TMS used for neuropathy?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "TMS for nerve pain is still being studied and is not FDA-cleared for peripheral neuropathy. Ask Dr. Amin whether it is relevant for you."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Does insurance cover a neuropathy evaluation?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "We accept Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, Oxford and AmeriHealth. Our team checks your benefits for free before your visit, usually within 24 hours."
                    }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Kendall Park Clinic</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Neuropathy Evaluation and Treatment in Kendall Park, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Numb feet, tingling hands, burning pain that keeps you up at night. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> evaluates peripheral neuropathy at our Kendall Park clinic, looks for the cause and builds a plan to ease your symptoms and protect your nerves.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Book a Neuropathy Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<div class="bi-condition" id="symptoms">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What Peripheral Neuropathy Feels Like</h2>
            <p>Peripheral nerves carry messages between your spinal cord and the rest of your body. When they are damaged, those messages get scrambled. Most people notice it first in the toes and feet, often on both sides, and later in the fingers and hands.</p>
            <ul class="bi-list">
                <li>Numbness, or a feeling like you are wearing socks when you are not</li>
                <li>Tingling or pins and needles</li>
                <li>Burning, stabbing or electric pain, often worse at night</li>
                <li>Feet so sensitive that bed sheets hurt</li>
                <li>Poor balance, especially in the dark</li>
                <li>Weakness in the feet or hands</li>
            </ul>
            <p>Some people have little pain but slowly lose feeling. That can be the riskier kind, because a cut or blister on the foot can go unnoticed for days.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="causes">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Common Causes</h2>
            <p class="bi-condition-lead mx-auto">Finding the cause matters, because some causes can be treated directly.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Diabetes</h3>
                <p>The most common cause. High blood sugar over years damages small nerves and the blood vessels that feed them. Prediabetes can play a part too.</p>
            </div>
            <div class="bi-card">
                <h3>Low vitamin B12</h3>
                <p>Nerves need B12. Levels can drop with age, a vegetarian or vegan diet, some stomach conditions and long-term use of certain medicines, such as metformin.</p>
            </div>
            <div class="bi-card">
                <h3>Alcohol</h3>
                <p>Heavy drinking over many years can damage nerves directly and through poor nutrition.</p>
            </div>
            <div class="bi-card">
                <h3>Medications</h3>
                <p>Some chemotherapy drugs and a few other medicines can cause neuropathy. Do not stop a prescription on your own. Bring the full list to your visit.</p>
            </div>
            <div class="bi-card">
                <h3>Other health conditions</h3>
                <p>Thyroid problems, kidney disease, autoimmune conditions and some infections can all affect the nerves.</p>
            </div>
            <div class="bi-card">
                <h3>No clear cause</h3>
                <p>In many people no cause turns up, even after testing. This is called idiopathic neuropathy. Symptoms can still be managed and your feet still protected.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="evaluation">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>How We Evaluate Neuropathy</h2>
                <h3>Your history</h3>
                <p>When it started, where you feel it, how it has spread, your diet, alcohol use, medicines, family history and other health conditions.</p>
                <h3>A neurological exam</h3>
                <p>Dr. Amin checks how well you feel light touch, vibration and temperature, along with your reflexes, strength and balance. He will also look at your feet.</p>
                <h3>Blood tests</h3>
                <p>These commonly include blood sugar or A1c, vitamin B12, thyroid and kidney function, with others added depending on your history.</p>
                <h3>Nerve testing when needed</h3>
                <p>Nerve conduction studies and EMG measure how well your nerves and muscles carry signals. We do not perform these in our office. When they are needed, Dr. Amin arranges them with an outside provider and reviews the results with you.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-1.jpg" alt="Quiet consultation room with leather armchairs and two desks at Dr. Ritesh Amin's practice" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="treatment">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Treatment and Day-to-Day Care</h2>
            <h3>Treating the cause</h3>
            <p>Better blood sugar control, replacing low B12, cutting back on alcohol or changing a medicine can slow further damage and sometimes ease symptoms. Nerves heal slowly, so any improvement takes time.</p>
            <h3>Medicines for nerve pain</h3>
            <p>Ordinary pain relievers often do little for nerve pain. Some antidepressants and some anti-seizure medicines are commonly used for it instead. Dr. Amin will explain the options, the likely side effects and how the dose is adjusted, then follow up to see what is working.</p>
            <h3>Foot care</h3>
            <ul class="bi-list">
                <li>Check your feet every day, with a mirror if needed</li>
                <li>Wear shoes and socks that fit well, and do not walk barefoot</li>
                <li>Test bath water with your elbow or a thermometer</li>
                <li>Keep skin moisturized but dry between the toes</li>
                <li>See a podiatrist if you have diabetes or trouble trimming your nails</li>
            </ul>
            <h3>Movement and sleep</h3>
            <p>Gentle, regular activity helps balance and circulation, and physical therapy can help if you are unsteady. Better sleep makes pain easier to cope with.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="mood-and-pain">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Nerve Pain, Mood and Sleep</h2>
            <p>Living with pain every day takes a toll. Many people with neuropathy also deal with broken sleep, low mood or anxiety, and each of these can make the pain feel worse. As a board-certified psychiatrist, Dr. Amin pays close attention to this side of things.</p>
            <p>Sometimes one medicine can help with both nerve pain and depression. Sometimes they need separate plans. Either way, it helps to have one doctor looking at the whole picture. If low mood is a big part of what you are dealing with, see our page on <a href="/depression-treatment-edison-nj">depression treatment</a> or our <a href="/psychiatrist-kendall-park-nj">psychiatric care in Kendall Park</a>.</p>
            <h3>What about TMS?</h3>
            <p>Researchers are studying TMS for some kinds of nerve pain. It is not FDA-cleared for peripheral neuropathy and it is not a first-line treatment. You can read where the research stands on our <a href="/neurology/tms-for-neuropathic-pain">TMS for neuropathic pain</a> page and ask Dr. Amin whether it is relevant to you.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="urgent">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <div class="bi-note">
                <h2>When to Get Help Fast</h2>
                <p>Call 911 if numbness or weakness comes on suddenly, especially on one side of the body or with trouble speaking or a drooping face. Get urgent care the same day for weakness that spreads up the legs over hours or days, new loss of bladder or bowel control, or a foot wound that is red, hot, swollen or draining.</p>
            </div>
            <h2 class="mt-12">When We Refer You On</h2>
            <p>If your symptoms point to something that needs specialist testing or care, such as a pinched nerve, a fast-moving neuropathy or an autoimmune cause, we will refer you to a neurologist or other specialist and share our findings.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="visit">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Visiting Our Kendall Park Clinic</h2>
            <p>Our clinic is at 3086 NJ-27 #10, Kendall Park, NJ 08824, on Route 27, and sees patients from South Brunswick, North Brunswick, Monmouth Junction, Princeton, Plainsboro and nearby towns. We are open Monday to Friday, 9 AM to 5 PM, with evening and weekend times by appointment.</p>
            <p>Our team checks your insurance benefits for free before your visit. See the <a href="/insurance">insurance plans we accept</a>. Please bring a list of every medicine and supplement you take, plus any recent blood test or nerve test results.</p>
            <p>Read more about our <a href="/neurologist-kendall-park-nj/">neurological evaluations in Kendall Park</a>, browse the <a href="/conditions">conditions we evaluate</a> or see our <a href="/treatments">treatment options</a>.</p>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Kendall Park Clinic · Route 27';
$form_heading = 'Request a Neuropathy Evaluation';
$form_subtext = 'Tell us about your symptoms. We will check your insurance for free and call you back within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Neuropathy FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['Can peripheral neuropathy be reversed?', 'Sometimes symptoms improve when the cause is treated, for example by correcting a low B12 level. Damage that built up over years may not fully reverse. The goals are to stop it getting worse, ease symptoms and protect your feet.'],
    ['Do you do nerve conduction studies or EMG in the office?', 'No. When those tests are needed, Dr. Amin arranges them with an outside provider and goes over the results with you.'],
    ['Why see Dr. Amin for neuropathy?', 'He evaluates neuropathy at our Kendall Park clinic and, as a board-certified psychiatrist, also pays attention to the sleep and mood problems that often come with nerve pain. He refers you to a neurologist when specialist care is needed.'],
    ['Will I be prescribed an antidepressant for nerve pain?', 'Some antidepressants are used for nerve pain even in people who are not depressed. Whether one makes sense for you depends on your health, your other medicines and your preferences. It is one option among several.'],
    ['Is TMS used for neuropathy?', 'TMS for nerve pain is still being studied and is not FDA-cleared for peripheral neuropathy. Ask Dr. Amin whether it is relevant for you.'],
    ['Does insurance cover a neuropathy evaluation?', 'We accept Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, Oxford and AmeriHealth. Our team checks your benefits for free before your visit, usually within 24 hours.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Find Out What Is Behind Your Symptoms</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book a neuropathy evaluation in Kendall Park. Dr. Amin will look for the cause, explain your options and help you protect your feet.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
