<?php
$page_title = 'Locations: Edison & Kendall Park, NJ | Dr. Ritesh Amin, MD';
$page_desc = 'Visit Dr. Ritesh Amin at his Edison or Kendall Park, NJ offices, or by telehealth. Addresses, hours and services in one place. Call (732) 379-1797 today.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/locations#webpage",
            "url": "https://drriteshamin.com/locations",
            "name": "Locations: Edison & Kendall Park, NJ | Dr. Ritesh Amin, MD",
            "description": "Visit Dr. Ritesh Amin at his Edison or Kendall Park, NJ offices, or by telehealth. Addresses, hours and services in one place. Call (732) 379-1797 today.",
            "breadcrumb": { "@id": "https://drriteshamin.com/locations#breadcrumb" },
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "url": "https://drriteshamin.com/dr-ritesh-amin",
                "medicalSpecialty": "Psychiatry"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://drriteshamin.com/locations#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Locations", "item": "https://drriteshamin.com/locations" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/locations#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Which clinic should I go to?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Evaluations and medication follow-ups can happen at either office, so most people pick the one closer to home. TMS, Spravato and ketamine treatments are given at the Edison clinic. Call (732) 379-1797 and we will help you choose." }
                },
                {
                    "@type": "Question",
                    "name": "Is there parking?",
                    "acceptedAnswer": { "@type": "Answer", "text": "The Edison clinic has free on-site parking and is close to major highways. For the Kendall Park office on Route 27, ask about parking when you book and we will explain where to go." }
                },
                {
                    "@type": "Question",
                    "name": "Can I see Dr. Amin by telehealth instead?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. General psychiatric evaluations and medication-management follow-ups can be done by secure video, as long as you are in New Jersey at the time of the visit. TMS, Spravato and ketamine are in person only." }
                },
                {
                    "@type": "Question",
                    "name": "Do both offices accept the same insurance?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. We work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we see self-pay patients. We verify your benefits for free before treatment, usually within 24 hours." }
                },
                {
                    "@type": "Question",
                    "name": "What are your office hours?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Monday to Friday, 9:00 AM to 5:00 PM. Evening and weekend appointments are available by arrangement." }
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
$extra_css .= '
    .loc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; }
    .loc-card { display: flex; align-items: center; gap: .85rem; padding: 1.1rem 1.25rem; background: #fff; border: 1px solid #e7edf5; border-radius: 1rem; text-decoration: none; box-shadow: 0 1px 2px rgba(11,25,44,.04); transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease; }
    .loc-card:hover { border-color: var(--color-gold); box-shadow: 0 12px 28px rgba(37,111,168,.14); transform: translateY(-2px); }
    .loc-card .pin { width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: .75rem; display: flex; align-items: center; justify-content: center; background: var(--color-beige-dark); color: var(--color-gold); transition: background .25s ease, color .25s ease; }
    .loc-card:hover .pin { background: var(--color-gold); color: #fff; }
    .loc-card .pin svg { width: 1.25rem; height: 1.25rem; }
    .loc-card .loc-name { font-weight: 600; color: var(--color-midnight); font-size: 1rem; line-height: 1.2; }
    .loc-card .loc-sub { font-size: .78rem; color: #6b7a8d; margin-top: .15rem; }
    .loc-card .arrow { margin-left: auto; color: #c3ccd8; transition: color .25s ease, transform .25s ease; }
    .loc-card:hover .arrow { color: var(--color-gold); transform: translateX(3px); }
    .clinic-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; }
    .clinic-card { background: #fff; border: 1px solid rgba(37,111,168,0.12); border-radius: 1.5rem; overflow: hidden; box-shadow: 0 10px 30px rgba(11,25,44,0.06); display: flex; flex-direction: column; }
    .clinic-card .clinic-map { height: 260px; background: var(--color-beige-dark); }
    .clinic-card .clinic-body { padding: 1.75rem; }
    .clinic-card h3 { font-family: var(--font-serif); font-size: 1.5rem; font-weight: 700; color: var(--color-midnight); margin: 0 0 0.75rem; }
    .clinic-card p, .clinic-card li { font-size: 0.92rem; line-height: 1.7; color: var(--color-text-light); }
    .clinic-card a { color: var(--color-gold); font-weight: 600; }
    @media (max-width: 991px) { .clinic-grid { grid-template-columns: 1fr; } }
';
include __DIR__ . '/header.php';
$phone_svg = '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>';
$check_svg = '<svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
// Visible FAQ is rendered from the schema so the two always match.
$faqs = [];
foreach (json_decode($page_schema_json, true)['@graph'] as $node) {
    if ($node['@type'] === 'FAQPage') foreach ($node['mainEntity'] as $q) $faqs[] = [$q['name'], $q['acceptedAnswer']['text']];
}

// Build the list of area pages from the filesystem.
$files = glob(__DIR__ . '/areas-we-serve/tms-therapy-*-nj.php');
sort($files);
$locations = [];
foreach ($files as $f) {
    $base = basename($f, '.php');                       // e.g. tms-therapy-hamilton-township-nj
    $city = preg_replace('/^tms-therapy-/', '', $base);
    $city = preg_replace('/-nj$/', '', $city);
    $city = ucwords(str_replace('-', ' ', $city));      // e.g. Hamilton Township
    $locations[] = ['url' => '/areas-we-serve/' . $base, 'city' => $city];
}
$total = count($locations);
?>

<!-- Hero -->
<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Central New Jersey</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Our Locations: Edison &amp; Kendall Park, NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a>, an ABPN board-certified psychiatrist, sees adults at two offices in central New Jersey and by telehealth across the state. Here is what each office offers, when it is open and how to reach it.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Request an Appointment</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
        </div>
    </div>
</section>

<!-- Clinics -->
<div class="bi-condition" id="clinics">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Two Offices</span>
            <h2>Find the Office That Suits You</h2>
            <p class="bi-condition-lead mx-auto">Both offices share one phone number, one team and the same insurance plans. Office hours are Monday to Friday, 9:00 AM to 5:00 PM, with evening and weekend times by appointment.</p>
        </div>
        <div class="clinic-grid reveal">
            <div class="clinic-card">
                <div class="clinic-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3029.4649038986363!2d-74.35920228816407!3d40.59756527129183!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c3b76e5e714edd%3A0x54ca677c2f217b65!2sDr.%20Ritesh%20Amin%20-%20Psychiatrist!5e0!3m2!1sen!2sin!4v1774940619468!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map of Dr. Ritesh Amin's Edison clinic"></iframe>
                </div>
                <div class="clinic-body">
                    <h3>Edison Clinic</h3>
                    <p><strong>35-37 Progress St, Suite AA5, Edison, NJ 08820</strong><br>Phone: <a href="tel:+17323791797">(732) 379-1797</a><br>Free on-site parking, close to major highways.</p>
                    <p>This is our main treatment clinic. Along with psychiatric evaluations and medication management, it is where in-person treatments take place:</p>
                    <ul class="list-disc pl-5 mb-4">
                        <li><a href="/psychiatry-tms-therapy">TMS therapy</a>, including <a href="/deep-tms-therapy-nj">Deep TMS</a></li>
                        <li><a href="/spravato-treatment-edison-nj">Spravato (esketamine)</a> in a REMS-certified setting</li>
                        <li><a href="/ketamine-therapy-edison-nj">Ketamine infusions</a> (off-label for depression, self-pay)</li>
                    </ul>
                    <p>More about our <a href="/psychiatrist-edison-nj">psychiatrist in Edison</a> and <a href="/areas-we-serve/tms-therapy-edison-nj">TMS in Edison</a>.</p>
                </div>
            </div>
            <div class="clinic-card">
                <div class="clinic-map">
                    <iframe src="https://maps.google.com/maps?q=Dr.+Ritesh+Amin+-+Neurologist+%26+TMS+Therapy,+3086+NJ-27+%2310,+Kendall+Park,+NJ+08824&t=&z=14&ie=UTF8&iwloc=B&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map of Dr. Ritesh Amin's Kendall Park office"></iframe>
                </div>
                <div class="clinic-body">
                    <h3>Kendall Park Office</h3>
                    <p><strong>3086 NJ-27 #10 (Route 27, Office 10), Kendall Park, NJ 08824</strong><br>Phone: <a href="tel:+17323791797">(732) 379-1797</a><br>On Route 27 in South Brunswick Township.</p>
                    <p>A convenient choice for South Brunswick, North Brunswick, Monmouth Junction and Franklin Park. Visits here include:</p>
                    <ul class="list-disc pl-5 mb-4">
                        <li><a href="/psychiatric-evaluation-edison-nj">Psychiatric evaluations</a> (45 to 60 minutes, no referral needed)</li>
                        <li><a href="/medical-management">Medication management</a> follow-ups</li>
                        <li>Consultations about TMS and Spravato, with treatment sessions at the Edison clinic</li>
                    </ul>
                    <p>More about our <a href="/psychiatrist-kendall-park-nj">psychiatrist in Kendall Park</a>, <a href="/areas-we-serve/tms-therapy-kendall-park-nj">TMS for Kendall Park patients</a> and <a href="/neurologist-kendall-park-nj/">neurology care in Kendall Park</a>.</p>
                </div>
            </div>
        </div>
        <div class="bi-note reveal">
            <strong>Prefer video?</strong> Psychiatric evaluations and medication follow-ups can also be done by <a href="/online-psychiatrist-nj">telehealth anywhere in New Jersey</a>, as long as you are in the state at the time of the visit. Coverage for telehealth varies by plan.
        </div>
    </div>
</div>

<!-- Areas We Serve -->
<section class="bi-condition bg-beige-dark" id="directory">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Areas We Serve</span>
            <h2>Towns We Serve Across Central New Jersey</h2>
            <p class="bi-condition-lead mx-auto">Patients come to our Edison and Kendall Park offices from across Middlesex County, plus nearby parts of Somerset County and Mercer County, including Princeton and Hamilton. Choose your town to learn about TMS therapy near you.</p>
        </div>
        <?php if ($total === 0): ?>
            <p class="text-center text-gray-500">Call (732) 379-1797 to ask about care near your town.</p>
        <?php else: ?>
        <div class="loc-grid reveal">
            <?php foreach ($locations as $loc): ?>
            <a href="<?php echo htmlspecialchars($loc['url']); ?>" class="loc-card">
                <span class="pin">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </span>
                <span>
                    <span class="loc-name"><?php echo htmlspecialchars($loc['city']); ?></span>
                    <span class="loc-sub block">TMS Therapy &middot; NJ</span>
                </span>
                <svg class="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Services -->
<div class="bi-condition" id="services">
    <div class="container mx-auto px-4 max-w-5xl reveal text-center">
        <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Services</span>
        <h2>Care Available Through Our Offices</h2>
        <p>Every patient starts with an evaluation. From there, Dr. Amin may recommend medication, a referral for therapy, or a closer look at treatments for depression that has not responded to antidepressants.</p>
        <div class="bi-chips">
            <a href="/psychiatric-evaluation-edison-nj">Psychiatric evaluation</a>
            <a href="/medical-management">Medication management</a>
            <a href="/psychiatry-tms-therapy">TMS therapy</a>
            <a href="/accelerated-tms-therapy-nj">Accelerated TMS</a>
            <a href="/spravato-treatment-edison-nj">Spravato</a>
            <a href="/ketamine-therapy-edison-nj">Ketamine infusions</a>
            <a href="/depression-treatment-edison-nj">Depression treatment</a>
            <a href="/anxiety-treatment-edison-nj">Anxiety treatment</a>
            <a href="/online-psychiatrist-nj">Telehealth psychiatry</a>
            <a href="/insurance">Insurance &amp; financing</a>
        </div>
        <div class="bi-note text-left">
            <strong>Insurance:</strong> we work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and see self-pay patients. We check your benefits for free before treatment, usually within 24 hours. In a crisis, call 911 or call or text 988 to reach the 988 Suicide &amp; Crisis Lifeline.
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'Edison, Kendall Park & Telehealth';
$form_heading = 'Request an Appointment at Either Office';
$form_subtext = 'Tell us which office you prefer, or let us suggest one. We reply within one business day and check your insurance benefits for free.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<!-- FAQ -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow text-gold font-sans text-xs font-bold uppercase tracking-[2px] block mb-2">Got Questions?</span>
            <h2 class="section-title text-midnight font-serif font-bold">Location FAQs</h2>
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
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Edison &middot; Kendall Park &middot; Telehealth</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Book at the Office Closest to You</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">One call reaches both offices. We will find a time, check your insurance and tell you where to go.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request an Appointment</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
