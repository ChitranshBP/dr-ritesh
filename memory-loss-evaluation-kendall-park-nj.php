<?php
$page_title = 'Memory Loss Evaluation in Kendall Park, NJ | Dr. Amin';
$page_desc  = 'Worried about memory changes in yourself or a parent? Get an evaluation that checks for treatable causes like depression. Call 732-379-1797.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/memory-loss-evaluation-kendall-park-nj#webpage",
            "url": "https://drriteshamin.com/memory-loss-evaluation-kendall-park-nj",
            "name": "Memory Loss Evaluation in Kendall Park, NJ | Dr. Ritesh Amin, MD",
            "description": "Worried about memory changes in yourself or a parent? Get an evaluation that checks for treatable causes like depression, in Kendall Park. Call (732) 379-1797.",
            "about": [
                { "@type": "MedicalCondition", "name": "Memory loss" },
                { "@type": "MedicalCondition", "name": "Mild cognitive impairment" },
                { "@type": "MedicalCondition", "name": "Dementia" },
                { "@type": "MedicalCondition", "name": "Depression-related cognitive impairment (pseudodementia)" }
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
            "@id": "https://drriteshamin.com/memory-loss-evaluation-kendall-park-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Neurology Care in Kendall Park", "item": "https://drriteshamin.com/neurologist-kendall-park-nj/" },
                { "@type": "ListItem", "position": 3, "name": "Memory Loss Evaluation", "item": "https://drriteshamin.com/memory-loss-evaluation-kendall-park-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/memory-loss-evaluation-kendall-park-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Is some memory loss normal with age?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. Slower recall and now and then misplacing things are common. It is worth an evaluation when memory problems are getting worse, worry family members or make daily tasks harder."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can depression cause memory loss?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. Depression can cause poor concentration and forgetfulness that look like dementia, especially in older adults. When the depression is treated, memory often improves, which is why we check mood carefully."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What tests are done for memory loss?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Usually a cognitive screening test, a neurological exam, blood tests such as thyroid and B12, and sometimes a brain MRI or CT. Imaging is done at outside facilities that we coordinate with."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Should a family member come to the appointment?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "If possible, yes. Someone who knows you well can describe changes you may not notice. With your permission, they can be part of the plan."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What is mild cognitive impairment?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "MCI means memory or thinking problems that are more than expected for your age but do not stop you managing daily life. It does not always progress to dementia, and regular check-ins help track it."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What are Dr. Amin’s credentials?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Dr. Ritesh Amin, MD is board-certified in psychiatry by the American Board of Psychiatry and Neurology (ABPN). He evaluates memory concerns at our Kendall Park clinic, treats the mood and sleep problems that often come with them, and refers to a neurologist or memory specialist when that will help."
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
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Memory Loss Evaluation in Kendall Park, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                Forgetting names, losing the thread of conversations, getting turned around in familiar places. <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> sees adults and their families at our Kendall Park clinic to work out what is behind memory changes, starting with the causes that can be treated.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Book a Memory Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<div class="bi-condition" id="aging-mci-dementia">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="reveal">
            <h2>Normal Aging, MCI or Dementia?</h2>
            <p>Some memory change is a normal part of getting older. The real question is whether it is getting in the way of everyday life, and whether it is getting worse.</p>
            <div class="bi-table-wrap">
                <table class="bi-table">
                    <caption>How the three usually differ</caption>
                    <thead>
                        <tr><th scope="col"></th><th scope="col">What you notice</th><th scope="col">Daily life</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Normal aging</th><td>Now and then forgetting a name or where the keys are, and remembering later</td><td>Not affected</td></tr>
                        <tr><th scope="row">Mild cognitive impairment (MCI)</th><td>Memory or thinking slips that are clearly more than expected for age, such as repeating questions or missing appointments</td><td>Still managed, though with more effort or reminders</td></tr>
                        <tr><th scope="row">Dementia</th><td>Memory and thinking problems that keep getting worse</td><td>Trouble with bills, cooking, medicines, driving or getting around</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-6">MCI does not always lead to dementia. Some people stay stable for years, and some improve, especially when a treatable cause is found.</p>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="treatable-causes">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <h2>Causes That Can Be Treated</h2>
            <p class="bi-condition-lead mx-auto">Before anyone talks about dementia, it is worth ruling out problems that affect memory and respond to treatment.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Depression</h3>
                <p>In older adults, depression often shows up as poor focus, slowed thinking and forgetfulness. This is sometimes called pseudodementia. When the depression is treated, thinking often improves.</p>
            </div>
            <div class="bi-card">
                <h3>Thyroid problems</h3>
                <p>An underactive thyroid can cause slowed thinking, tiredness and low mood. A blood test checks for it.</p>
            </div>
            <div class="bi-card">
                <h3>Low vitamin B12</h3>
                <p>Low B12 can affect memory as well as the nerves. It is common in older adults and simple to test.</p>
            </div>
            <div class="bi-card">
                <h3>Poor sleep</h3>
                <p>Sleep apnea, insomnia and broken sleep all hurt attention and memory. Loud snoring and daytime sleepiness are worth mentioning.</p>
            </div>
            <div class="bi-card">
                <h3>Medications</h3>
                <p>Some sleep aids, allergy pills, bladder medicines, anxiety medicines and pain medicines can cloud thinking, especially with age. Bring every bottle, including over-the-counter ones.</p>
            </div>
            <div class="bi-card">
                <h3>Alcohol, hearing and vision</h3>
                <p>Heavy drinking affects memory. Hearing or vision loss can look like memory trouble because information is not getting in clearly in the first place.</p>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition" id="evaluation">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-split reveal">
            <div>
                <h2>What the Evaluation Involves</h2>
                <h3>Talking with you and someone who knows you</h3>
                <p>We ask what has changed, when it started and how quickly. A family member or close friend often fills in details the patient has not noticed, so bring one along if you can.</p>
                <h3>Cognitive screening</h3>
                <p>A short pen-and-paper test of memory, attention, language and problem solving gives a starting point and lets us track changes over time.</p>
                <h3>Mood and sleep check</h3>
                <p>We look carefully for depression, anxiety and sleep problems, since these are common, treatable and easy to miss.</p>
                <h3>Exam, labs and imaging</h3>
                <p>A neurological exam and blood tests such as thyroid and B12, plus a brain MRI or CT scan when needed. Imaging is done at outside facilities. Dr. Amin coordinates it and reviews the results with you.</p>
                <h3>Referral when it helps</h3>
                <p>Some people benefit from detailed neuropsychological testing or a memory specialist or neurologist. We arrange that when it will help answer the question.</p>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/images/clinic-img-1.jpg" alt="Calm consultation room with armchairs where patients and family members meet with Dr. Ritesh Amin" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="sudden-confusion">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal bi-note">
            <h2>Sudden Confusion Is an Emergency</h2>
            <p>Memory changes that build over months are a reason to book an appointment. Confusion that comes on over hours or days is different. Call 911 for sudden confusion, trouble speaking, a drooping face, weakness on one side, a sudden severe headache, or confusion with a fever. In older adults, sudden confusion can be a sign of infection, a medication problem or stroke.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="mood-and-memory">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Where Mood and Memory Overlap</h2>
            <p>Depression can look like dementia, and early dementia can bring depression, anxiety or a loss of interest in things. Sometimes both are present at once. Untangling them is where a psychiatrist can be especially useful.</p>
            <p>Treating the mood side often makes daily life better, even when some memory problems remain. If depression or anxiety is part of the picture, our <a href="/psychiatrist-kendall-park-nj">psychiatric care in Kendall Park</a> and <a href="/depression-treatment-edison-nj">depression treatment</a> can be part of the plan.</p>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</div>

<div class="bi-condition bg-beige-dark" id="caregivers">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Support for Families and Caregivers</h2>
            <p>Memory problems affect the whole family. Caregivers are often the first to notice changes, and they carry much of the day-to-day work. With the patient's permission, we include them in visits, explain results in plain language and talk through practical steps.</p>
            <ul class="bi-list">
                <li>Making the home safer and setting up medication routines</li>
                <li>Planning legal and financial decisions while the person can still take part</li>
                <li>Talking honestly about driving</li>
                <li>Handling changes in mood, sleep, agitation or suspicion</li>
                <li>Looking after the caregiver's own stress and sleep</li>
            </ul>
            <p>For longer-term support, see our <a href="/dementia-care-edison-nj">dementia and memory care</a> page. If you have read about TMS for Alzheimer's, our page on <a href="/neurology/tms-for-alzheimers-dementia">TMS research in Alzheimer's and dementia</a> explains where that work stands.</p>
        </div>
    </div>
</div>

<div class="bi-condition" id="visit">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="reveal">
            <h2>Visiting Our Kendall Park Clinic</h2>
            <p>Our clinic is at 3086 NJ-27 #10, Kendall Park, NJ 08824, on Route 27, and sees patients from South Brunswick, North Brunswick, Monmouth Junction, Princeton, Plainsboro and nearby towns. We are open Monday to Friday, 9 AM to 5 PM, with evening and weekend times by appointment.</p>
            <p>Our team checks your insurance benefits for free before the first visit. Please bring all medicine bottles, any past scan or lab reports, and a family member or friend if possible.</p>
            <p>Read more about our <a href="/neurologist-kendall-park-nj/">neurological evaluations in Kendall Park</a>, browse the <a href="/conditions">conditions we evaluate</a> or see our <a href="/treatments">treatment options</a>.</p>
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Kendall Park Clinic · Route 27';
$form_heading = 'Request a Memory Evaluation';
$form_subtext = 'Booking for yourself or a parent? Tell us what you have noticed. We will check insurance for free and call back within one business day.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <h2 class="section-title text-midnight font-serif font-bold">Memory Evaluation FAQs</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
<?php
$faqs = [
    ['Is some memory loss normal with age?', 'Yes. Slower recall and now and then misplacing things are common. It is worth an evaluation when memory problems are getting worse, worry family members or make daily tasks harder.'],
    ['Can depression cause memory loss?', 'Yes. Depression can cause poor concentration and forgetfulness that look like dementia, especially in older adults. When the depression is treated, memory often improves, which is why we check mood carefully.'],
    ['What tests are done for memory loss?', 'Usually a cognitive screening test, a neurological exam, blood tests such as thyroid and B12, and sometimes a brain MRI or CT. Imaging is done at outside facilities that we coordinate with.'],
    ['Should a family member come to the appointment?', 'If possible, yes. Someone who knows you well can describe changes you may not notice. With your permission, they can be part of the plan.'],
    ['What is mild cognitive impairment?', 'MCI means memory or thinking problems that are more than expected for your age but do not stop you managing daily life. It does not always progress to dementia, and regular check-ins help track it.'],
    ['What are Dr. Amin’s credentials?', 'Dr. Ritesh Amin, MD is board-certified in psychiatry by the American Board of Psychiatry and Neurology (ABPN). He evaluates memory concerns at our Kendall Park clinic, treats the mood and sleep problems that often come with them, and refers to a neurologist or memory specialist when that will help.'],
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
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Get Clear Answers About Memory Changes</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Book a memory evaluation in Kendall Park. Dr. Amin will look for treatable causes first and explain what he finds in plain language.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
