<?php
$page_title = 'Psychiatrist in Kendall Park, NJ | Dr. Ritesh Amin, MD';
$page_desc = 'Board-certified psychiatrist on Route 27 in Kendall Park, NJ. Evaluations, medication management and TMS advice for adults. Call (732) 379-1797 today.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/psychiatrist-kendall-park-nj#webpage",
            "url": "https://drriteshamin.com/psychiatrist-kendall-park-nj",
            "name": "Psychiatrist in Kendall Park, NJ | Dr. Ritesh Amin, MD",
            "description": "Board-certified psychiatrist on Route 27 in Kendall Park, NJ. Evaluations, medication management and TMS advice for adults. Call (732) 379-1797 today.",
            "breadcrumb": { "@id": "https://drriteshamin.com/psychiatrist-kendall-park-nj#breadcrumb" },
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "url": "https://drriteshamin.com/dr-ritesh-amin",
                "medicalSpecialty": "Psychiatry"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://drriteshamin.com/psychiatrist-kendall-park-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Psychiatrist in Kendall Park, NJ", "item": "https://drriteshamin.com/psychiatrist-kendall-park-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/psychiatrist-kendall-park-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Where is Dr. Amin's Kendall Park office?",
                    "acceptedAnswer": { "@type": "Answer", "text": "The office is at 3086 NJ-27 #10 (Route 27, Office 10), Kendall Park, NJ 08824, in South Brunswick Township. Call (732) 379-1797 to book a visit." }
                },
                {
                    "@type": "Question",
                    "name": "What are the office hours?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Office hours are Monday to Friday, 9:00 AM to 5:00 PM. Evening and weekend appointments are available by arrangement, so ask when you call." }
                },
                {
                    "@type": "Question",
                    "name": "Can I get TMS or Spravato if I live near Kendall Park?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. Dr. Amin can assess whether TMS or Spravato suits you at an evaluation in Kendall Park or by telehealth. The treatment sessions themselves are given in person at the Edison clinic, 35-37 Progress St, Suite AA5. We confirm the details with you when you book." }
                },
                {
                    "@type": "Question",
                    "name": "Do I need a referral to see Dr. Amin?",
                    "acceptedAnswer": { "@type": "Answer", "text": "No referral is needed for a general psychiatric consultation. Some insurance plans require a referral for TMS or Spravato, and our team will check this for you." }
                },
                {
                    "@type": "Question",
                    "name": "Which insurance plans do you accept?",
                    "acceptedAnswer": { "@type": "Answer", "text": "We work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we also see self-pay patients. We verify your benefits for free before treatment, usually within 24 hours." }
                },
                {
                    "@type": "Question",
                    "name": "Can follow-up visits be done online?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. General psychiatric evaluations and medication-management follow-ups can be done by secure telehealth, as long as you are in New Jersey at the time of the visit. Coverage for telehealth varies by plan." }
                },
                {
                    "@type": "Question",
                    "name": "Does Dr. Amin see patients from North Brunswick, Monmouth Junction and Franklin Park?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. Adults from South Brunswick, North Brunswick, Monmouth Junction, Franklin Park and other nearby towns are welcome at the Kendall Park office or the Edison clinic." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Kendall Park Office &middot; Route 27</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Psychiatrist in Kendall Park, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> is an ABPN board-certified psychiatrist who sees adults at his Kendall Park office, 3086 NJ-27 #10. People from South Brunswick, North Brunswick, Monmouth Junction and Franklin Park come here for psychiatric evaluations, medication management and advice on TMS and Spravato.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Request a Kendall Park Appointment</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>No Referral Needed for Evaluations</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>Medicare &amp; Major Plans Accepted</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>Telehealth Follow-Ups in NJ</span>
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
            <div class="bi-stat"><div class="bi-stat-num">Telehealth</div><div class="bi-stat-label">For Follow-Ups</div></div>
        </div>
    </div>
</section>

<!-- Overview -->
<div class="bi-condition" id="overview">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Local Psychiatric Care</span>
            <h2>A Psychiatrist Close to Home in South Brunswick Township</h2>
            <p class="bi-condition-lead mx-auto">Adult psychiatric care on Route 27 for Kendall Park and the towns around it.</p>
        </div>
        <div class="bi-split reveal">
            <div>
                <p>Kendall Park is part of South Brunswick Township, and our office sits on Route 27 (NJ-27), the main road through town. For many people in South Brunswick, North Brunswick, Monmouth Junction and Franklin Park, that means routine visits can happen locally instead of a drive to Edison every time.</p>
                <p>Dr. Amin has over 15 years of clinical experience. His focus is depression, including treatment-resistant depression, along with anxiety, PTSD and related mood conditions. At the first visit he asks what you have already tried, what helped, what caused side effects, and what you most want to change. The plan comes from those answers.</p>
                <p>Office hours are Monday to Friday, 9:00 AM to 5:00 PM. Evening and weekend times are available by appointment, so tell us when you call if daytime visits are hard to fit around work or family.</p>
                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-4 items-center">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                    <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
                </div>
            </div>
            <div class="bi-image-wrapper flex items-center justify-center">
                <img src="/assets/images/clinic-img-1.jpg" alt="Consultation room at Dr. Ritesh Amin's psychiatry practice with leather armchairs and a small side table" width="1024" height="768" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- Services -->
<div class="bi-condition bg-beige-dark" id="services">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Services</span>
            <h2>What We Offer at the Kendall Park Office</h2>
            <p class="bi-condition-lead mx-auto">Most psychiatric care can start right here. A few treatments need a certified treatment room, and we tell you exactly where to go.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Psychiatric Evaluation</h3>
                <p>A 45 to 60 minute first visit about your symptoms, history, past medicines and goals. No referral is needed. Read <a href="/psychiatric-evaluation-edison-nj">what happens at a psychiatric evaluation</a>.</p>
            </div>
            <div class="bi-card">
                <h3>Medication Management</h3>
                <p>Follow-up visits to start, adjust or taper medicines, check side effects and keep the plan working. Learn more about <a href="/medical-management">medication management</a>.</p>
            </div>
            <div class="bi-card">
                <h3>Telehealth Follow-Ups</h3>
                <p>Many follow-ups can happen by secure video while you are in New Jersey. See how <a href="/online-psychiatrist-nj">online psychiatry in NJ</a> works.</p>
            </div>
            <div class="bi-card">
                <h3>TMS Therapy</h3>
                <p>If antidepressants have not helped enough, Dr. Amin can assess whether <a href="/psychiatry-tms-therapy">TMS therapy</a> fits. Our <a href="/areas-we-serve/tms-therapy-kendall-park-nj">TMS page for Kendall Park patients</a> has more detail.</p>
            </div>
            <div class="bi-card">
                <h3>Spravato (Esketamine)</h3>
                <p>For adults with treatment-resistant depression, <a href="/spravato-treatment-edison-nj">Spravato treatment</a> is given in a REMS-certified setting with at least two hours of monitoring after each dose.</p>
            </div>
            <div class="bi-card">
                <h3>Ketamine Infusions</h3>
                <p>IV ketamine for depression is off-label, meaning it is not FDA-approved for depression. It is self-pay, with financing available. Read about <a href="/ketamine-therapy-edison-nj">ketamine therapy</a>.</p>
            </div>
        </div>
        <div class="bi-note reveal">
            <strong>Where treatment sessions happen:</strong> in-person TMS, Spravato and ketamine treatments are given at our Edison clinic, 35-37 Progress St, Suite AA5, Edison, NJ 08820. Evaluations and follow-up visits can take place in Kendall Park or by telehealth. We confirm the location for each part of your care when you book.
        </div>
        <div class="reveal text-center mt-12">
            <h3 class="text-xl font-serif font-bold text-midnight">Conditions Dr. Amin Treats</h3>
            <div class="bi-chips">
                <a href="/depression-treatment-edison-nj">Depression</a>
                <a href="/psychiatry/tms-for-treatment-resistant-depression">Treatment-resistant depression</a>
                <a href="/anxiety-treatment-edison-nj">Anxiety</a>
                <a href="/panic-disorder-treatment-edison-nj">Panic disorder</a>
                <a href="/ptsd-treatment-edison-nj">PTSD</a>
                <a href="/ocd-treatment-edison-nj">OCD</a>
                <a href="/bipolar-treatment-edison-nj">Bipolar disorder</a>
                <a href="/adhd-treatment-edison-nj">Adult ADHD</a>
            </div>
        </div>
    </div>
</div>

<!-- First Visit -->
<div class="bi-condition" id="first-visit">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Getting Started</span>
            <h2>How a First Visit in Kendall Park Works</h2>
            <p class="bi-condition-lead mx-auto">Three steps, and our team helps with the paperwork along the way.</p>
        </div>
        <div class="bi-how-grid reveal">
            <div class="bi-how-step">
                <div class="bi-how-num">01</div>
                <h3>Call or Send the Form</h3>
                <p>Call (732) 379-1797 or use the form on this page. We reply to form requests within one business day and check your insurance benefits for free, usually within 24 hours.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">02</div>
                <h3>Your Evaluation</h3>
                <p>Plan for 45 to 60 minutes. Bring photo ID, your insurance card, a list of current medicines with doses, and any past psychiatric records or referral letters.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">03</div>
                <h3>Your Plan and Follow-Up</h3>
                <p>You leave with a clear plan. That may be a medicine change, a referral for talk therapy, or an assessment for TMS or Spravato. Follow-ups can be in person or by telehealth.</p>
            </div>
        </div>
    </div>
</div>

<!-- Directions & Insurance -->
<div class="bi-condition bg-beige-dark" id="directions">
    <div class="container mx-auto px-4 max-w-5xl reveal">
        <h2>Finding the Office on Route 27</h2>
        <p>The office is at <strong>3086 NJ-27 #10 (Route 27, Office 10), Kendall Park, NJ 08824</strong>. Route 27 runs through Kendall Park between New Brunswick to the north and Princeton to the south, so it is a familiar road for most people in South Brunswick and the towns next to it. If you have a question about parking or which entrance to use, ask when you book and we will walk you through it.</p>
        <p>We also have TMS information pages for patients in <a href="/areas-we-serve/tms-therapy-south-brunswick-nj">South Brunswick</a>, <a href="/areas-we-serve/tms-therapy-north-brunswick-nj">North Brunswick</a>, <a href="/areas-we-serve/tms-therapy-monmouth-junction-nj">Monmouth Junction</a> and <a href="/areas-we-serve/tms-therapy-franklin-park-nj">Franklin Park</a>. Not sure which office suits you? Compare <a href="/locations">both of our locations</a> or call and we will help you choose.</p>

        <h2 class="mt-12">Insurance at the Kendall Park Office</h2>
        <p>We work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we also see self-pay patients. A psychiatric evaluation is covered by these plans without prior authorization, at your standard co-pay. Medication management is covered too. TMS and Spravato are covered by many plans but need prior authorization, which our team handles. Telehealth coverage varies by plan.</p>
        <p>Before your first visit we verify your benefits for free, usually within 24 hours. We accept HSA and FSA cards, offer 0% interest payment plans with no credit check, and can provide superbills for out-of-network reimbursement. See our <a href="/insurance">insurance and financing page</a> or the guide to <a href="/tms-therapy-cost-insurance-nj">TMS cost and insurance in NJ</a> for more.</p>

        <h2 class="mt-12">Looking for Neurology Care?</h2>
        <p>This page covers psychiatry. If you were searching for neurology care in Kendall Park, that has its own page: <a href="/neurologist-kendall-park-nj/">neurology care in Kendall Park</a>.</p>

        <div class="bi-note">
            <strong>In a crisis?</strong> Please do not wait for an appointment. Call 911, or call or text 988 to reach the 988 Suicide &amp; Crisis Lifeline, any time of day.
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Kendall Park & Telehealth Appointments';
$form_heading = 'Request an Appointment in Kendall Park';
$form_subtext = 'Tell us a little about what you need. We reply within one business day and check your insurance benefits for free, usually within 24 hours.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<?php include __DIR__ . '/_reviews-partial.php'; ?>

<!-- FAQ -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow text-gold font-sans text-xs font-bold uppercase tracking-[2px] block mb-2">Got Questions?</span>
            <h2 class="section-title text-midnight font-serif font-bold">Kendall Park Psychiatry FAQs</h2>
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
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Kendall Park, NJ</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Book a Psychiatric Visit in Kendall Park</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Call the office or send a request online. We will find a time, check your insurance and tell you what to bring.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Appointment</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
