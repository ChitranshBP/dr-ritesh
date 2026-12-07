<?php
$page_title = 'Online Psychiatrist in NJ | Telepsychiatry | Dr. Ritesh Amin';
$page_desc = 'Secure video visits with board-certified psychiatrist Dr. Ritesh Amin for adults in NJ: evaluations and medication follow-ups. Call (732) 379-1797 to book.';
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/online-psychiatrist-nj#webpage",
            "url": "https://drriteshamin.com/online-psychiatrist-nj",
            "name": "Online Psychiatrist in NJ | Telepsychiatry | Dr. Ritesh Amin",
            "description": "Secure video visits with board-certified psychiatrist Dr. Ritesh Amin for adults in NJ: evaluations and medication follow-ups. Call (732) 379-1797 to book.",
            "breadcrumb": { "@id": "https://drriteshamin.com/online-psychiatrist-nj#breadcrumb" },
            "reviewedBy": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "url": "https://drriteshamin.com/dr-ritesh-amin",
                "medicalSpecialty": "Psychiatry"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://drriteshamin.com/online-psychiatrist-nj#breadcrumb",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://drriteshamin.com/" },
                { "@type": "ListItem", "position": 2, "name": "Online Psychiatrist in NJ", "item": "https://drriteshamin.com/online-psychiatrist-nj" }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/online-psychiatrist-nj#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Can I see a psychiatrist online in New Jersey?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. Dr. Ritesh Amin, an ABPN board-certified psychiatrist licensed in New Jersey, offers secure telehealth visits for general psychiatric evaluations and medication-management follow-ups." }
                },
                {
                    "@type": "Question",
                    "name": "Do I have to be in New Jersey during a telehealth visit?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Yes. Because Dr. Amin is licensed in New Jersey, you need to be in New Jersey at the time of the visit. If you will be out of state, call us to move the appointment." }
                },
                {
                    "@type": "Question",
                    "name": "Is telepsychiatry covered by insurance?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Coverage for telehealth varies by plan. We work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we verify your benefits for free before your visit, usually within 24 hours." }
                },
                {
                    "@type": "Question",
                    "name": "Can I get TMS or Spravato through telehealth?",
                    "acceptedAnswer": { "@type": "Answer", "text": "No. TMS, Spravato and ketamine treatments are given in person at our Edison clinic. A telehealth evaluation can be used to talk through whether one of these treatments might suit you." }
                },
                {
                    "@type": "Question",
                    "name": "Can an online psychiatrist prescribe ADHD medication?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Some medications, such as certain ADHD medications, may require an in-person visit under federal and state rules. Dr. Amin will explain what applies to you and arrange an office visit if one is needed." }
                },
                {
                    "@type": "Question",
                    "name": "What do I need for a telehealth appointment?",
                    "acceptedAnswer": { "@type": "Answer", "text": "A phone, tablet or computer with a camera and microphone, a steady internet connection, and a private space where you can speak openly. Keep your photo ID, insurance card and a list of your current medications with doses nearby." }
                },
                {
                    "@type": "Question",
                    "name": "What if I am in crisis?",
                    "acceptedAnswer": { "@type": "Answer", "text": "Telehealth appointments are not for emergencies. If you are in crisis, call 911, or call or text 988 to reach the 988 Suicide and Crisis Lifeline." }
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
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">Telepsychiatry &middot; New Jersey</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">Online Psychiatrist in NJ</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                See ABPN board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-white underline font-semibold hover:text-gold-light">Dr. Ritesh Amin, MD</a> by secure video from home, from work, or from anywhere else in New Jersey. Telehealth is available for psychiatric evaluations and medication-management follow-ups.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Request a Telehealth Visit</a>
                <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>NJ-Licensed Psychiatrist</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>Evaluations &amp; Follow-Ups by Video</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><?= $check_svg ?>Offices in Edison &amp; Kendall Park</span>
            </div>
        </div>
    </div>
</section>

<!-- Facts Row -->
<section class="py-12 md:py-16 bg-beige-dark" id="stats">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">ABPN</div><div class="bi-stat-label">Board-Certified Psychiatrist</div></div>
            <div class="bi-stat"><div class="bi-stat-num">NJ</div><div class="bi-stat-label">Licensed Psychiatrist</div></div>
            <div class="bi-stat"><div class="bi-stat-num">45&ndash;60 Min</div><div class="bi-stat-label">First Evaluation</div></div>
            <div class="bi-stat"><div class="bi-stat-num">Mon&ndash;Fri</div><div class="bi-stat-label">9 AM &ndash; 5 PM</div></div>
        </div>
    </div>
</section>

<!-- Overview -->
<div class="bi-condition" id="overview">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Telehealth Psychiatry</span>
            <h2>What Telepsychiatry With Dr. Amin Covers</h2>
            <p class="bi-condition-lead mx-auto">The same psychiatrist you would see in the office, on a secure video call.</p>
        </div>
        <div class="bi-split reveal">
            <div>
                <p>Telepsychiatry is a psychiatric appointment held over secure video instead of in an office. For many people it removes the hardest parts of getting care: the drive, the waiting room, and taking half a day off work.</p>
                <p>Dr. Amin offers telehealth for two kinds of visits: general psychiatric evaluations and medication-management follow-ups. That covers a large share of ongoing care, such as reviewing how a medicine is working, adjusting a dose, talking through side effects, or checking in after a change in your plan.</p>
                <p>Some care has to happen in person. TMS, Spravato and ketamine treatments are given at our Edison clinic, and Dr. Amin may ask to see you in the office when a face-to-face visit would help him understand what is going on.</p>
                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-4 items-center">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book a Video Visit</a>
                    <a href="tel:+17323791797" class="btn-call-outline"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
                </div>
            </div>
            <div class="bi-image-wrapper flex items-center justify-center">
                <img src="/assets/images/dr-ritesh-hero.webp" alt="Dr. Ritesh Amin, MD, board-certified psychiatrist who offers telehealth visits across New Jersey" width="1024" height="1536" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- Online vs In-Person -->
<div class="bi-condition bg-beige-dark" id="online-or-in-person">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Online or In Person</span>
            <h2>Which Visits Can Happen Online</h2>
            <p class="bi-condition-lead mx-auto">The top row works well by video. The bottom row needs a visit to the clinic.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <h3>Online: Psychiatric Evaluation</h3>
                <p>A full first assessment of your symptoms, history and past treatment, usually 45 to 60 minutes. Read <a href="/psychiatric-evaluation-edison-nj">what a psychiatric evaluation involves</a>.</p>
            </div>
            <div class="bi-card">
                <h3>Online: Medication Follow-Ups</h3>
                <p>Regular check-ins to see how a medicine is working and make changes safely. Learn about <a href="/medical-management">medication management</a>.</p>
            </div>
            <div class="bi-card">
                <h3>Online: Ongoing Care</h3>
                <p>Continued care for conditions such as <a href="/depression-treatment-edison-nj">depression</a>, <a href="/anxiety-treatment-edison-nj">anxiety</a> and <a href="/ptsd-treatment-edison-nj">PTSD</a>, between any in-person visits.</p>
            </div>
            <div class="bi-card">
                <h3>In Person: TMS Therapy</h3>
                <p><a href="/psychiatry-tms-therapy">TMS therapy</a> is usually given in daily sessions, 5 days a week, for about 4 to 6 weeks. It needs no anesthesia, and you can drive yourself home.</p>
            </div>
            <div class="bi-card">
                <h3>In Person: Spravato</h3>
                <p><a href="/spravato-treatment-edison-nj">Spravato</a> is taken under supervision in a REMS-certified setting, with at least two hours of monitoring. You cannot drive until the next day after a restful sleep.</p>
            </div>
            <div class="bi-card">
                <h3>In Person: Ketamine Infusions</h3>
                <p><a href="/ketamine-therapy-edison-nj">IV ketamine</a> for depression is off-label, which means it is not FDA-approved for depression. Infusions are given at the Edison clinic.</p>
            </div>
        </div>
        <div class="bi-note reveal">
            <strong>A note on prescriptions:</strong> some medications, such as certain <a href="/adhd-treatment-edison-nj">ADHD medications</a>, may require an in-person visit under federal and state rules. If that applies to you, Dr. Amin will explain your options and we will set up an office visit.
        </div>
    </div>
</div>

<!-- New Jersey rule -->
<div class="bi-condition" id="new-jersey">
    <div class="container mx-auto px-4 max-w-5xl reveal">
        <h2>You Need to Be in New Jersey During the Visit</h2>
        <p>Dr. Amin is licensed in New Jersey. That means you need to be in New Jersey at the time of each telehealth visit. It does not matter whether you join from Edison, Hoboken, Cherry Hill or the Jersey Shore. What matters is where you are when the call starts.</p>
        <p>If you will be traveling outside the state on the day of an appointment, call us and we will move it. If you live close to central New Jersey and would rather come in, you can see Dr. Amin at our <a href="/psychiatrist-edison-nj">psychiatry office in Edison</a> or our <a href="/psychiatrist-kendall-park-nj">office in Kendall Park</a>. Many patients mix the two: an office visit when it makes sense and video for routine follow-ups.</p>

        <h2 class="mt-12">How an Online Visit Works</h2>
        <div class="bi-how-grid">
            <div class="bi-how-step">
                <div class="bi-how-num">01</div>
                <h3>Book and Check Coverage</h3>
                <p>Call (732) 379-1797 or send the form below. Coverage for telehealth varies by plan, so we verify your benefits for free first, usually within 24 hours.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">02</div>
                <h3>Get Set Up</h3>
                <p>You need a phone, tablet or computer with a camera and microphone, a steady internet connection, and a private, quiet space where you can talk freely.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">03</div>
                <h3>Meet Dr. Amin</h3>
                <p>A first evaluation usually takes 45 to 60 minutes. You finish with a clear plan and know when your next visit will be.</p>
            </div>
        </div>
    </div>
</div>

<!-- Preparation & Insurance -->
<div class="bi-condition bg-beige-dark" id="prepare">
    <div class="container mx-auto px-4 max-w-5xl reveal">
        <h2>Getting Ready for Your First Telehealth Visit</h2>
        <p>A little preparation makes the call more useful. Before your appointment:</p>
        <ul class="list-disc pl-6 space-y-2 text-gray-600 mb-6">
            <li>Keep your photo ID and insurance card close by.</li>
            <li>Write down your current medications and doses, including supplements.</li>
            <li>Gather past psychiatric evaluations, records or referral letters if you have them.</li>
            <li>Note the questions you want to ask, and anything that has changed recently.</li>
            <li>Charge your device, test your camera, and use headphones if others are at home.</li>
            <li>Choose a spot where you will not be overheard, even if that is a parked car.</li>
        </ul>

        <h2 class="mt-12">Insurance for Telepsychiatry</h2>
        <p>We work with Aetna, Blue Cross Blue Shield, Cigna, UnitedHealthcare, Horizon BCBS, Oxford, Medicare, AmeriHealth and Humana, and we also see self-pay patients. Telehealth coverage varies by plan, which is why we check your benefits before the first visit at no charge. We accept HSA and FSA cards and can give you a superbill if you want to claim out-of-network reimbursement. Our <a href="/insurance">insurance and payment page</a> has the full details.</p>

        <div class="bi-note">
            <strong>Telehealth is not for emergencies.</strong> If you are in crisis or thinking about harming yourself, call 911, or call or text 988 to reach the 988 Suicide &amp; Crisis Lifeline.
        </div>
    </div>
</div>

<?php
$form_eyebrow = 'NJ Telehealth Appointments';
$form_heading = 'Book an Online Psychiatry Visit';
$form_subtext = 'Send a short request and our team will reply within one business day, check your telehealth coverage for free, and explain how to join the call.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<?php include __DIR__ . '/_reviews-partial.php'; ?>

<!-- FAQ -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow text-gold font-sans text-xs font-bold uppercase tracking-[2px] block mb-2">Got Questions?</span>
            <h2 class="section-title text-midnight font-serif font-bold">Online Psychiatry FAQs</h2>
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
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Telehealth Across New Jersey</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">See Dr. Amin Without Leaving Home</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">Call or send a request. We will check your coverage, book a time and send you everything you need to join.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Request a Telehealth Visit</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base"><?= $phone_svg ?><span>Call (732) 379-1797</span></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/_related-posts.php'; ?>
<?php include __DIR__ . '/footer.php'; ?>
