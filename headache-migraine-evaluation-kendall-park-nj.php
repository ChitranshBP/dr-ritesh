<?php
$page_title = 'Migraine & Headache Doctor in Kendall Park, NJ | Dr. Amin';
$page_desc  = 'Headaches costing you workdays or sleep? Find out what type you have and get a plan to cut how often they hit, in Kendall Park, NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/headache-migraine-evaluation-kendall-park-nj#webpage",
            "url": "https://drriteshamin.com/headache-migraine-evaluation-kendall-park-nj",
            "name": "Headache and Migraine Evaluation in Kendall Park, NJ | Dr. Ritesh Amin, MD",
            "description": "Headaches costing you workdays or sleep? Find out what type you have and get a plan to cut how often they hit, in Kendall Park, NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Migraine" },
                { "@type": "MedicalCondition", "name": "Tension-type headache" },
                { "@type": "MedicalCondition", "name": "Cluster headache" },
                { "@type": "MedicalCondition", "name": "Medication-overuse headache" }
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
            "@id": "https://drriteshamin.com/headache-migraine-evaluation-kendall-park-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Neurology Care in Kendall Park", "item": "https://drriteshamin.com/neurologist-kendall-park-nj/" },
                { "@type": "ListItem", "position": 3, "name": "Headache and Migraine Evaluation", "item": "https://drriteshamin.com/headache-migraine-evaluation-kendall-park-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/headache-migraine-evaluation-kendall-park-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "When should I see a doctor about headaches?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Book a visit if headaches are frequent, getting worse, changing pattern or waking you up, or if you use pain relievers on many days a month. Go to the ER for a sudden severe headache or one with fever, stiff neck, confusion, weakness or trouble speaking."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do I need an MRI for migraine?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Usually not. Most people with a typical migraine pattern and a normal exam do not need imaging. Dr. Amin orders an MRI or CT when your history or exam suggests it is needed."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What is a medication-overuse headache?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Taking pain relievers or migraine medicines on many days each month can make headaches more frequent. Treatment usually means cutting back on those medicines with a plan and starting a preventive approach."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can anxiety make migraine worse?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Stress and anxiety are common triggers for migraine and tension-type headache, and migraine often occurs alongside anxiety and depression. Treating both together tends to help."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What should I bring to my first visit?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "A headache diary if you have one, a list of every medicine and supplement you take, including over-the-counter pain relievers, and any past scan reports."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What are Dr. Amin’s credentials?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Dr. Ritesh Amin, MD is board-certified in psychiatry. He evaluates headaches and migraine at our Kendall Park clinic and refers you to a neurologist or headache specialist when that is the better route."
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
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Headache and Migraine Evaluation in Kendall Park, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                If headaches are costing you workdays, sleep or plans, they deserve a proper look. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> evaluates headaches and migraine at our Kendall Park clinic, works out what type you have and builds a plan to make them less frequent and less severe.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Book a Headache Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<div class="bi-condition" id="red-flags">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal bi-note">
            <h2>Headaches That Need the ER</h2>
            <p>Most headaches are not dangerous, but some are. Call 911 or go to the emergency room for:</p>
            <ul class="bi-list">
                <li>A sudden, severe headache that peaks within about a minute, or the worst headache of your life</li>
                <li>A headache with fever and a stiff neck, a rash or confusion</li>
                <li>A headache after a blow to the head</li>
                <li>A headache with weakness, numbness, vision loss, trouble speaking or a drooping face</li>
                <li>A headache with a seizure or fainting</li>
            </ul>
            <p>Call your doctor the same day for a new or unusual headache during pregnancy or after giving birth. Book a prompt visit for a new headache pattern after age 50, headaches that keep getting worse, or headaches that wake you from sleep.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="types">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Common Types of Headache</h2>
            <p class="bi-condition-lead mx-auto">Getting the type right matters, because each one is treated differently.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Migraine</h3>
                <p>Moderate to severe throbbing pain, often on one side, with nausea and sensitivity to light and sound. Attacks can last hours to a few days. Some people get an aura first, such as flashing lights or zigzag lines.</p>
            </div>
            <div class="bi-card">
                <h3>Tension-type headache</h3>
                <p>A dull band of pressure around the head or neck. Usually milder than migraine and without nausea. Stress, poor sleep and posture often play a part.</p>
            </div>
            <div class="bi-card">
                <h3>Cluster headache</h3>
                <p>Less common but very painful. Short attacks of severe pain around one eye, often with a watery eye or runny nostril on that side, sometimes at the same time of day for weeks.</p>
            </div>
            <div class="bi-card">
                <h3>Medication-overuse headache</h3>
                <p>Taking pain relievers or migraine medicines on many days each month can lead to more frequent headaches. Cutting back, with a plan, is usually part of the fix.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="evaluation">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>What Happens at Your Visit</h2>
                <h3>Your headache history</h3>
                <p>How often they come, how long they last, where it hurts and what it feels like. What helps, what makes it worse, and what you take for it and how often.</p>
                <h3>A neurological exam</h3>
                <p>Dr. Amin checks vision, reflexes, strength, coordination and sensation. In most people with migraine the exam is normal, which is reassuring.</p>
                <h3>Imaging only when needed</h3>
                <p>Most headaches do not need a scan. When your history or exam raises a concern, Dr. Amin orders an MRI or CT at an outside facility and goes through the results with you.</p>
                <h3>Referral when it makes sense</h3>
                <p>If your headaches are unusual, not responding to treatment or tied to another condition, we will refer you to a neurologist or headache specialist.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-1.jpg" alt="Consultation room with leather armchairs and wooden desks at Dr. Ritesh Amin's practice" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="diary">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Keep a Headache Diary</h2>
            <p>A diary is one of the most useful things you can bring. For a few weeks before your visit, write down:</p>
            <ul class="bi-list">
                <li>The date, start time and how long it lasted</li>
                <li>How bad it was on a scale of 0 to 10</li>
                <li>What you were doing, eating or drinking beforehand</li>
                <li>How you slept the night before</li>
                <li>Where you were in your menstrual cycle, if that applies</li>
                <li>What you took and whether it helped</li>
            </ul>
            <p>Patterns tend to show up quickly: a trigger you had not spotted, a link to skipped meals or your cycle, or pain reliever use that has crept up.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="treatment">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Treatment: Acute and Preventive</h2>
            <p>Headache treatment usually has two parts.</p>
            <h3>Acute treatment</h3>
            <p>Medicines you take at the start of an attack to stop it. They tend to work better when taken early. The aim is to use them on a limited number of days each month, to avoid medication-overuse headache.</p>
            <h3>Preventive treatment</h3>
            <p>Regular treatment meant to make attacks less frequent and less severe. It may make sense if you have frequent headaches, attacks that do not respond well to acute medicine, or attacks that disrupt your life. Several kinds of medicine are used, including some blood pressure medicines, some antidepressants, some anti-seizure medicines and newer migraine-specific options. Dr. Amin will talk through which fit your health and your other medicines.</p>
            <h3>Habits that help</h3>
            <p>Regular sleep and meals, enough water, steady caffeine intake, limited alcohol and regular exercise. For most people with migraine these do not replace medicine, but they help it work.</p>
            <p>For more on frequent migraine, see our page on <a href="/chronic-migraines-treatment-edison-nj">chronic migraine treatment</a>. If you are curious about TMS, <a href="/neurology/tms-for-migraine">TMS for migraine</a> explains the research and who it may suit.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="mood-and-migraine">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Migraine, Anxiety and Depression</h2>
            <p>Migraine, anxiety and depression often show up together, and each can make the others harder to manage. Poor sleep feeds all three. Worry about the next attack can lead people to cancel plans or reach for pain relievers too often.</p>
            <p>That is a good reason to see a doctor who looks at both sides. As a board-certified psychiatrist, Dr. Amin can treat anxiety or depression alongside your headaches, and some preventive medicines can help with both. Learn more about our <a href="/anxiety-treatment-edison-nj">anxiety treatment</a> and <a href="/psychiatrist-kendall-park-nj">psychiatric care in Kendall Park</a>.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="visit">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Visiting Our Kendall Park Clinic</h2>
            <p>Our clinic is at 3086 NJ-27 #10, Kendall Park, NJ 08824, on Route 27, and sees patients from South Brunswick, North Brunswick, Monmouth Junction, Princeton, Plainsboro and nearby towns. We are open Monday to Friday, 9 AM to 5 PM, with evening and weekend times by appointment.</p>
            <p>Our team checks your insurance benefits for free before your visit. Most plans do not need a referral, though some HMOs do.</p>
            <p>Read more about our <a href="/neurologist-kendall-park-nj/">neurological evaluations in Kendall Park</a>, browse the <a href="/conditions">conditions we evaluate</a> or see our <a href="/treatments">treatment options</a>.</p>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Kendall Park Clinic · Route 27';
$form_heading = 'Request a Headache Evaluation';
$form_subtext = 'Tell us how often your headaches come and what you have tried. We will check insurance for free and call back within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Headache and Migraine FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['When should I see a doctor about headaches?', 'Book a visit if headaches are frequent, getting worse, changing pattern or waking you up, or if you use pain relievers on many days a month. Go to the ER for a sudden severe headache or one with fever, stiff neck, confusion, weakness or trouble speaking.'],
    ['Do I need an MRI for migraine?', 'Usually not. Most people with a typical migraine pattern and a normal exam do not need imaging. Dr. Amin orders an MRI or CT when your history or exam suggests it is needed.'],
    ['What is a medication-overuse headache?', 'Taking pain relievers or migraine medicines on many days each month can make headaches more frequent. Treatment usually means cutting back on those medicines with a plan and starting a preventive approach.'],
    ['Can anxiety make migraine worse?', 'Stress and anxiety are common triggers for migraine and tension-type headache, and migraine often occurs alongside anxiety and depression. Treating both together tends to help.'],
    ['What should I bring to my first visit?', 'A headache diary if you have one, a list of every medicine and supplement you take, including over-the-counter pain relievers, and any past scan reports.'],
    ['What are Dr. Amin’s credentials?', 'Dr. Ritesh Amin, MD is board-certified in psychiatry. He evaluates headaches and migraine at our Kendall Park clinic and refers you to a neurologist or headache specialist when that is the better route.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Take Back Your Good Days</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book a headache evaluation in Kendall Park. Dr. Amin will pin down the type, check for anything that needs urgent attention and build a plan with you.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
