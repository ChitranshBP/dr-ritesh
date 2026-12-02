<?php
$page_title = 'Seizure Evaluation in Kendall Park, NJ | Dr. Amin, MD';
$page_desc  = 'Had a seizure or an episode nobody can explain? Get a careful evaluation, coordinated EEG and MRI, and a clear plan in Kendall Park, NJ. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/seizure-evaluation-kendall-park-nj#webpage",
            "url": "https://drriteshamin.com/seizure-evaluation-kendall-park-nj",
            "name": "Seizure Evaluation in Kendall Park, NJ | Dr. Ritesh Amin, MD",
            "description": "Had a seizure or an episode nobody can explain? Get a careful evaluation, coordinated EEG and MRI, and a clear plan in Kendall Park, NJ. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Seizures" },
                { "@type": "MedicalCondition", "name": "Epilepsy" },
                { "@type": "MedicalCondition", "name": "Psychogenic non-epileptic seizures" }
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
            "@id": "https://drriteshamin.com/seizure-evaluation-kendall-park-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Neurology Care in Kendall Park", "item": "https://drriteshamin.com/neurologist-kendall-park-nj/" },
                { "@type": "ListItem", "position": 3, "name": "Seizure Evaluation", "item": "https://drriteshamin.com/seizure-evaluation-kendall-park-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/seizure-evaluation-kendall-park-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "What are Dr. Amin’s credentials?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Dr. Ritesh Amin, MD is board-certified in psychiatry by the American Board of Psychiatry and Neurology. At our Kendall Park clinic he evaluates seizure-related symptoms, coordinates testing and refers you to a neurologist or epilepsy specialist when your situation calls for one."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Should I go to the ER after a first seizure?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. A first seizure should be checked in an emergency department the same day. Call 911 if a seizure lasts over five minutes, happens again, or the person does not wake up normally. Once you are home, we can help with the follow-up."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you do EEGs in the office?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "No. We do not perform EEG, MRI or CT scans on site. Dr. Amin orders the tests you need, coordinates them with outside facilities and reviews the results with you."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can anxiety or stress cause seizure-like episodes?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. Panic attacks and functional (non-epileptic) seizures can look like epileptic seizures. They are real and treatable, but they need the right diagnosis, which often involves video-EEG at a specialist center."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can I drive after a seizure in New Jersey?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "New Jersey has rules on driving after a seizure, and doctors may have reporting duties. What applies depends on your situation, so ask Dr. Amin or your neurologist before you drive."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do I need a referral?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Most insurance plans we accept do not need one, though some HMOs do. Our team checks your benefits for free, usually within 24 hours."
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
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Seizure Evaluation in Kendall Park, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Had a seizure, or an episode nobody can explain? <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> sees adults at our Kendall Park clinic to go over what happened, examine you, arrange the right tests and plan next steps, including referral to a neurologist or epilepsy specialist when that is the right call.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Request an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<div class="bi-condition" id="emergency">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal bi-note">
            <h2>When to Call 911 Instead</h2>
            <p>This page is about a planned outpatient visit. Do not wait for an appointment if any of these apply. Call 911 when:</p>
            <ul class="bi-list">
                <li>A seizure lasts longer than 5 minutes</li>
                <li>One seizure follows another without the person waking up in between</li>
                <li>The person does not wake up or get back to normal after it ends, or has trouble breathing</li>
                <li>It is the first seizure the person has ever had</li>
                <li>The person was hurt, the seizure happened in water, or they are pregnant or have diabetes</li>
            </ul>
            <p>While you wait, stay with the person and time the seizure. Move hard objects away, turn them gently onto their side and put something soft under their head. Do not hold them down and do not put anything in their mouth.</p>
            <p>After a first seizure, the emergency team usually does the first round of tests. Our office can take over the follow-up once you are home.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="what-is-a-seizure">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>What Counts as a Seizure</h2>
            <p>A seizure is a burst of abnormal electrical activity in the brain. It does not always look like the full-body shaking most people picture. Some seizures cause a blank stare for a few seconds. Others cause jerking in one arm, a strange smell or taste, a sudden wave of fear, lip smacking or a spell of confusion the person cannot remember afterward.</p>
            <p>Epilepsy is the diagnosis when seizures are likely to keep coming back, usually after two or more seizures with no clear trigger. Not every seizure means epilepsy. Very low blood sugar, alcohol withdrawal, some medications, serious sleep loss or a head injury can all bring on a one-off seizure.</p>
            <p>And not every episode that looks like a seizure is one. Fainting, migraine with aura, sleep disorders, panic attacks and heart rhythm problems can all look similar. Telling these apart is the main job of an evaluation.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="evaluation">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>What Happens at Your Evaluation</h2>
                <h3>The story of the episode</h3>
                <p>Dr. Amin will ask what you felt before it started, what others saw, how long it lasted and how you felt afterward. If someone saw it, bring them along or ask them to write it down. A phone video, if anyone took one, can help a lot.</p>
                <h3>Health and medication review</h3>
                <p>He will review your health history, sleep, alcohol use and medications, since some of these make seizures more likely.</p>
                <h3>Neurological exam</h3>
                <p>A hands-on exam checks strength, reflexes, coordination, sensation, vision and speech.</p>
                <h3>Testing we coordinate</h3>
                <p>Depending on your history, Dr. Amin may order an EEG to record the brain's electrical activity, an MRI or CT scan of the brain, and blood work. These are done at outside facilities. We do not perform EEG in our office. We arrange the tests and go through the results with you.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-1.jpg" alt="Consultation room at Dr. Ritesh Amin's practice where seizure evaluations begin" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="referral">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>When We Refer You On</h2>
            <p>Dr. Ritesh Amin is a board-certified psychiatrist, not an epilepsy specialist, and some seizure problems need one. We will refer you to a neurologist or a specialist epilepsy center when:</p>
            <ul class="bi-list">
                <li>Seizures keep happening despite medication</li>
                <li>The type of episode is still unclear and you may need longer video-EEG monitoring</li>
                <li>Surgery, a device or a special diet might be worth considering</li>
                <li>You take seizure medication and are pregnant or planning a pregnancy</li>
                <li>Your exam or imaging shows something that needs a specialist to look at</li>
            </ul>
            <p>A referral is often the quickest way to the right answer, and we can keep supporting you while you wait to be seen.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="mood-and-seizures">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Where Seizures and Mental Health Meet</h2>
            <p>Depression and anxiety are common in people who live with seizures. Some seizure medications can also affect mood, sleep or irritability, and some psychiatric medications need extra care in people prone to seizures.</p>
            <p>There is also a condition called functional or psychogenic non-epileptic seizures, often shortened to PNES. These episodes can look just like epileptic seizures but are not caused by abnormal electrical activity in the brain. They are real and not put on. Confirming the diagnosis usually needs video-EEG at a specialist center, and treatment often centers on therapy and psychiatric care. Dr. Amin can be part of that care once the diagnosis is made.</p>
            <p>If you have seizures and are also struggling with your mood, our <a href="/psychiatrist-kendall-park-nj">psychiatric care in Kendall Park</a> and <a href="/medical-management">medication management</a> can sit alongside your neurology plan.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="daily-safety">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Driving, Work and Daily Safety</h2>
            <p>New Jersey has rules about driving after a seizure, and doctors may have reporting duties. What applies depends on your situation, so ask Dr. Amin or your neurologist before you get back behind the wheel.</p>
            <p>Until your seizures are under control, a few habits lower the risk of getting hurt. Take showers rather than baths, do not swim alone, stay off ladders and heights, keep a regular sleep schedule and go easy on alcohol. Take seizure medication at the same times each day, and never stop it suddenly unless your doctor tells you to.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="visit">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Visiting Our Kendall Park Clinic</h2>
            <p>Our clinic is at 3086 NJ-27 #10, Kendall Park, NJ 08824, on Route 27, and sees patients from South Brunswick, North Brunswick, Monmouth Junction, Princeton, Plainsboro and nearby towns. We are open Monday to Friday, 9 AM to 5 PM, with evening and weekend times by appointment.</p>
            <p>We accept Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, Oxford and AmeriHealth, and our team checks your benefits for free. Most plans do not need a referral, though some HMOs do. See <a href="/insurance">insurance plans we accept</a>.</p>
            <p>Please bring a list of your medications, any past EEG or MRI reports, emergency room discharge papers and, if you can, the person who saw the episode.</p>
            <p>Read more about our <a href="/neurologist-kendall-park-nj/">neurological evaluations in Kendall Park</a>, browse the <a href="/conditions">conditions we evaluate</a> or see our <a href="/treatments">treatment options</a>.</p>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Kendall Park Clinic · Route 27';
$form_heading = 'Request a Seizure Evaluation';
$form_subtext = 'Tell us briefly what happened. We will check your insurance and call you back within one business day. If a seizure is happening now, call 911.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Seizure Evaluation FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['What are Dr. Amin’s credentials?', 'Dr. Ritesh Amin, MD is board-certified in psychiatry by the American Board of Psychiatry and Neurology. At our Kendall Park clinic he evaluates seizure-related symptoms, coordinates testing and refers you to a neurologist or epilepsy specialist when your situation calls for one.'],
    ['Should I go to the ER after a first seizure?', 'Yes. A first seizure should be checked in an emergency department the same day. Call 911 if a seizure lasts over five minutes, happens again, or the person does not wake up normally. Once you are home, we can help with the follow-up.'],
    ['Do you do EEGs in the office?', 'No. We do not perform EEG, MRI or CT scans on site. Dr. Amin orders the tests you need, coordinates them with outside facilities and reviews the results with you.'],
    ['Can anxiety or stress cause seizure-like episodes?', 'Yes. Panic attacks and functional (non-epileptic) seizures can look like epileptic seizures. They are real and treatable, but they need the right diagnosis, which often involves video-EEG at a specialist center.'],
    ['Can I drive after a seizure in New Jersey?', 'New Jersey has rules on driving after a seizure, and doctors may have reporting duties. What applies depends on your situation, so ask Dr. Amin or your neurologist before you drive.'],
    ['Do I need a referral?', 'Most insurance plans we accept do not need one, though some HMOs do. Our team checks your benefits for free, usually within 24 hours.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Get Answers About Your Episodes</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book an evaluation at our Kendall Park clinic. Dr. Amin will go over what happened, arrange the right tests and tell you plainly whether you need a specialist.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
