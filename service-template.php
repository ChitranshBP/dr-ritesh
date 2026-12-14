<?php
/**
 * Master Service Template — CRO & AI-Citation Optimized
 */
$body_class = 'bg-beige font-sans';

$clean_service_name = trim(strip_tags($hero_title ?? ($page_title ?? 'Advanced Psychiatric & Neuromodulation Care')));
$clean_service_name = preg_replace('/\s+/', ' ', $clean_service_name);
$clean_desc_text = trim(strip_tags($page_desc ?? ($hero_subtitle ?? '')));

if (empty($page_schema_json)) {
    $req_path = $_SERVER['REQUEST_URI'] ?? '/';
    $clean_path = preg_replace('/\.php(\?.*)?$/', '$1', $req_path);
    $page_url = 'https://drriteshamin.com' . (strpos($clean_path, '/') === 0 ? $clean_path : '/' . $clean_path);

    $schema_graph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'MedicalWebPage',
                '@id' => $page_url . '#webpage',
                'url' => $page_url,
                'name' => $page_title ?? $clean_service_name,
                'description' => $clean_desc_text,
                'datePublished' => '2026-04-15',
                'dateModified' => '2026-12-14',
                'mainEntity' => [
                    '@type' => 'MedicalProcedure',
                    'name' => $clean_service_name,
                    'procedureType' => 'NoninvasiveProcedure',
                    'description' => $clean_desc_text,
                    'howPerformed' => 'Physician-supervised clinical protocol tailored by ABPN board-certified specialist Dr. Ritesh Amin, MD in Edison and Kendall Park, NJ.'
                ],
                'author' => [
                    '@type' => 'Physician',
                    'name' => 'Dr. Ritesh Amin, MD',
                    'medicalSpecialty' => ['Psychiatry', 'Neurology', 'Neuromodulation'],
                    'telephone' => '+1-732-379-1797'
                ],
                'reviewedBy' => [
                    '@type' => 'Physician',
                    'name' => 'Dr. Ritesh Amin, MD'
                ],
                'provider' => ['@id' => 'https://drriteshamin.com/#clinic']
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://drriteshamin.com/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $clean_service_name, 'item' => $page_url]
                ]
            ]
        ]
    ];
    $page_schema_json = json_encode($schema_graph, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

include 'header.php';
?>

<!-- Service Page Hero (CRO Enhanced) -->
<section class="relative pt-28 pb-16 lg:pt-36 lg:pb-24 overflow-hidden bg-midnight">
    <div
        class="absolute top-0 right-0 w-1/3 h-full bg-gold/10 blur-3xl transform translate-x-1/2 rounded-full pointer-events-none">
    </div>
    <div
        class="absolute bottom-0 left-0 w-1/4 h-1/2 bg-gold/5 blur-3xl transform -translate-x-1/2 rounded-full pointer-events-none">
    </div>

    <div class="container mx-auto px-4 max-w-7xl relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">

            <!-- Hero Text Content -->
            <div class="lg:col-span-6 reveal">
                <?php if (!empty($eyebrow)): ?>
                    <span class="block mb-4 text-sm font-semibold tracking-[0.2em] text-gold uppercase">
                        <?php echo $eyebrow; ?>
                    </span>
                <?php endif; ?>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">
                    <?php echo isset($hero_title) ? $hero_title : 'Advanced Treatment'; ?>
                </h1>

                <div class="w-16 h-1 bg-gold mb-8"></div>

                <?php if (!empty($hero_subtitle)): ?>
                    <p class="text-lg text-white/80 mb-8 leading-relaxed max-w-xl">
                        <?php echo $hero_subtitle; ?>
                    </p>
                <?php endif; ?>

                <div class="flex flex-wrap gap-4 mb-8">
                    <a href="#consultation-form"
                        class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Verify
                        Insurance &amp; Book TMS Consultation</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>

                <div class="flex flex-wrap gap-2.5 text-xs text-white/75">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 border border-white/15">
                        <svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        ABPN Board-Certified Care
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 border border-white/15">
                        <svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Medicare &amp; Major NJ Insurance Accepted
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 border border-white/15">
                        <svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Edison &amp; Kendall Park, NJ
                    </span>
                </div>
            </div>

            <!-- Hero Image Composition -->
            <div class="lg:col-span-6 reveal delay-1 relative mt-8 lg:mt-0">
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl aspect-[4/3] bg-white group">
                    <img src="<?php echo !empty($hero_image) ? $hero_image : 'assets/images/tms_brain_banner.png'; ?>"
                        alt="<?php echo htmlspecialchars($clean_service_name); ?>"
                        class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000">
                </div>
            </div>

        </div>
    </div>
</section>

<?php
// AI-Citable Clinical Summary & Quick Facts
$first_para = (!empty($intro_paragraphs) && is_array($intro_paragraphs)) ? trim(strip_tags($intro_paragraphs[0])) : $clean_desc_text;
$ai_summary_eyebrow = 'Clinical Summary &amp; Key Facts';
$ai_summary_title = 'Key Facts: ' . $clean_service_name;
$ai_summary_answer = '<strong>' . htmlspecialchars($clean_service_name) . '</strong> is offered by <a href="/dr-ritesh-amin" class="text-gold underline font-semibold">Dr. Ritesh Amin, MD</a> (ABPN Board-Certified Psychiatrist) in Edison and Kendall Park, NJ. ' . htmlspecialchars($clean_desc_text ?: $first_para);
$ai_summary_facts = [
    'Treatment Modality' => $clean_service_name,
    'Medical Director' => 'Dr. Ritesh Amin, MD (ABPN Board-Certified)',
    'Clinic Locations' => 'Edison, NJ (08820) & Kendall Park, NJ (08824)',
    'Insurance Support' => 'Medicare, Horizon BCBS, Aetna, Cigna, UHC, Oxford',
    'Care Setting' => 'Outpatient In-Clinic • Personalized Clinical Protocols',
    'Direct Scheduling' => '(732) 379-1797 • Same-Week Consultations'
];
include __DIR__ . '/_ai-summary-partial.php';
?>

<!-- Overview / Intro Section (With Optional Image) -->
<section class="py-16 lg:py-20 bg-white relative overflow-hidden" id="overview">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="grid grid-cols-1 <?php echo !empty($intro_image) ? 'lg:grid-cols-12 gap-16' : ''; ?> items-center">

            <!-- Intro Text -->
            <div class="<?php echo !empty($intro_image) ? 'lg:col-span-7' : 'max-w-4xl mx-auto'; ?> reveal">
                <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Treatment
                    Overview</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-8">
                    <?php echo !empty($intro_title) ? $intro_title : 'Understanding the Treatment Approach'; ?>
                </h2>

                <div class="prose prose-lg text-gray-600 max-w-none">
                    <?php
                    if (!empty($intro_paragraphs) && is_array($intro_paragraphs)) {
                        foreach ($intro_paragraphs as $index => $para) {
                            $is_first = ($index === 0);
                            $class = $is_first ? "text-xl text-midnight/80 font-medium mb-6 leading-relaxed" : "mb-6 leading-relaxed";
                            echo '<p class="' . $class . '">' . $para . '</p>';
                        }
                    }
                    ?>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap items-center gap-4">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3.5 px-7 shadow-md">Request Your
                        Evaluation</a>
                    <a href="tel:+17323791797" class="btn-call-outline">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>
            </div>

            <!-- Intro Image (if provided) -->
            <?php if (!empty($intro_image)): ?>
                <div class="lg:col-span-5 reveal delay-1 mt-12 lg:mt-0">
                    <div class="rounded-[2rem] overflow-hidden shadow-xl border border-gray-100">
                        <img src="<?php echo $intro_image; ?>"
                            alt="<?php echo htmlspecialchars($clean_service_name); ?> Overview"
                            class="w-full h-auto object-cover aspect-[4/5] transform hover:scale-105 transition duration-700"
                            loading="lazy">
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<!-- Key Benefits (Supports both $key_benefits and $benefits) -->
<?php
$rendered_benefits = !empty($key_benefits) && is_array($key_benefits) ? $key_benefits : (!empty($benefits) && is_array($benefits) ? $benefits : []);
if (!empty($rendered_benefits)):
    ?>
    <section class="py-24 bg-beige-dark/50" id="benefits">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">The Advantage</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight">
                    <?php echo !empty($benefits_title) ? $benefits_title : 'Why Choose This Modality'; ?>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 reveal delay-1">
                <?php foreach ($rendered_benefits as $benefit): ?>
                    <div
                        class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full group">
                        <div
                            class="w-16 h-16 bg-sage/40 group-hover:bg-gold/10 rounded-2xl flex items-center justify-center text-midnight group-hover:text-gold transition-colors mb-8 shrink-0">
                            <?php
                            if (!empty($benefit['icon_svg'])) {
                                echo $benefit['icon_svg'];
                            } elseif (!empty($benefit['icon'])) {
                                echo '<svg viewBox="0 0 24 24" fill="none" class="w-7 h-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $benefit['icon'] . '</svg>';
                            } else {
                                echo '<svg viewBox="0 0 24 24" fill="none" class="w-8 h-8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/></svg>';
                            }
                            ?>
                        </div>
                        <h3 class="text-2xl font-bold text-midnight mb-4 font-serif"><?php echo $benefit['title']; ?></h3>
                        <p class="text-gray-600 leading-relaxed flex-grow"><?php echo $benefit['desc']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include dirname(__FILE__) . '/_tms-cta-banner.php'; ?>

<!-- About Section -->
<section class="about-section about-section-light" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-image reveal">
                <div class="about-img-frame">
                    <img src="/assets/images/dr-ritesh-hero.webp" alt="Dr. Ritesh Amin Providing Care"
                        class="portrait-img" loading="lazy">
                </div>
                <div class="experience-badge">
                    <span class="exp-number">15+</span>
                    <span class="exp-text">Years of<br>Experience</span>
                </div>
            </div>
            <div class="about-content reveal delay-1">
                <span class="eyebrow">Meet Your Doctor</span>
                <h2 class="section-title">Dr. Ritesh Amin, MD</h2>
                <div class="about-title-rule"></div>
                <div class="about-cred-tags">
                    <span class="about-cred-tag">ABPN Certified</span>
                    <span class="about-cred-tag">TMS Specialist</span>
                    <span class="about-cred-tag">NJ Licensed</span>
                </div>
                <p class="lead-text">Board-Certified Psychiatrist specializing in Treatment-Resistant Depression and
                    Advanced TMS Therapy.</p>
                <p>With extensive clinical experience, Dr. Amin is dedicated to providing compassionate, evidence-based
                    care. His personal philosophy centers around treating the whole person, not just the symptoms,
                    ensuring each patient receives a tailored approach to their mental wellness.</p>
                <ul class="credentials-list">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg> Diplomate, American Board of Psychiatry and Neurology (ABPN)</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg> Licensed Physician (MD) &mdash; State of New Jersey</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg> 15+ Years in Psychiatry, Neuromodulation &amp; Spravato&reg; Care</li>
                </ul>
                <a href="#consultation-form" class="btn btn-primary mt-6">Book a Consultation with Dr. Amin</a>
            </div>
        </div>
    </div>
</section>

<!-- Light Theme: TMS vs Medication Validation -->
<?php if (!empty($tms_vs_meds) && $tms_vs_meds): ?>
    <section class="py-16 bg-white" id="comparison">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3 text-center">Superior
                    Efficacy</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-6 text-center">
                    <?php echo !empty($tms_vs_meds_title) ? $tms_vs_meds_title : 'TMS vs. Traditional Medication'; ?>
                </h2>
                <p class="text-lg text-gray-600 mx-auto">
                    <?php echo !empty($tms_vs_meds_subtitle) ? $tms_vs_meds_subtitle : 'Standard oral antidepressants fail to adequately treat up to 30% of patients and are often accompanied by systemic side effects. TMS offers an FDA-cleared paradigm shift.'; ?>
                </p>
            </div>

            <div
                class="bg-beige-dark border border-gray-100 rounded-[2rem] overflow-hidden reveal delay-1 max-w-5xl mx-auto shadow-md">
                <div class="grid grid-cols-3 text-center border-b border-gray-200">
                    <div
                        class="p-4 sm:p-6 font-semibold text-gray-500 bg-gray-50/50 flex flex-col justify-center text-sm sm:text-base">
                        Feature</div>
                    <div
                        class="p-4 sm:p-6 font-bold text-white bg-gold text-base sm:text-lg flex flex-col justify-center shadow-inner">
                        TMS Therapy</div>
                    <div
                        class="p-4 sm:p-6 font-semibold text-gray-700 bg-gray-50/50 flex flex-col justify-center text-sm sm:text-base">
                        Medication</div>
                </div>
                <?php if (!empty($tms_vs_meds_features) && is_array($tms_vs_meds_features)): ?>
                    <?php foreach ($tms_vs_meds_features as $fi => $feat): ?>
                        <div
                            class="grid grid-cols-3 text-center <?php echo $fi < count($tms_vs_meds_features) - 1 ? 'border-b border-gray-200' : ''; ?> transition-colors hover:bg-white text-sm sm:text-base">
                            <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center font-medium">
                                <?php echo $feat['name']; ?>
                            </div>
                            <div class="p-4 sm:p-6 font-bold text-midnight bg-gold/5 flex items-center justify-center">
                                <?php echo $feat['tms']; ?>
                            </div>
                            <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center"><?php echo $feat['meds']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div
                        class="grid grid-cols-3 text-center border-b border-gray-200 transition-colors hover:bg-white text-sm sm:text-base">
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center font-medium">Weight Gain Risk
                        </div>
                        <div class="p-4 sm:p-6 font-bold text-midnight bg-gold/5 flex items-center justify-center">None</div>
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center">High</div>
                    </div>
                    <div
                        class="grid grid-cols-3 text-center border-b border-gray-200 transition-colors hover:bg-white text-sm sm:text-base">
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center font-medium">Cognitive Fog</div>
                        <div class="p-4 sm:p-6 font-bold text-midnight bg-gold/5 flex items-center justify-center">None (Often
                            improves)</div>
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center">Common</div>
                    </div>
                    <div
                        class="grid grid-cols-3 text-center border-b border-gray-200 transition-colors hover:bg-white text-sm sm:text-base">
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center font-medium">Targeted Approach
                        </div>
                        <div class="p-4 sm:p-6 font-bold text-midnight bg-gold/5 flex items-center justify-center">Yes (Local
                            brain networks)</div>
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center">No (Systemic)</div>
                    </div>
                    <div class="grid grid-cols-3 text-center transition-colors hover:bg-white text-sm sm:text-base">
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center font-medium">Duration</div>
                        <div class="p-4 sm:p-6 font-bold text-midnight bg-gold/5 flex items-center justify-center">6 Weeks
                            (Curative intent)</div>
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center">Indefinite (Maintenance)</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Dynamic Comparison Table (for non-TMS service pages like Ketamine, Spravato) -->
<?php if (!empty($custom_table_title) && !empty($custom_table_headers) && !empty($custom_table_rows)): ?>
    <section class="py-16 bg-white" id="comparison">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3 text-center">Superior
                    Efficacy</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight mb-6 text-center">
                    <?php echo $custom_table_title; ?>
                </h2>
            </div>

            <div
                class="bg-beige-dark border border-gray-100 rounded-[2rem] overflow-hidden reveal delay-1 max-w-5xl mx-auto shadow-md">
                <div class="grid grid-cols-3 text-center border-b border-gray-200">
                    <?php foreach ($custom_table_headers as $hi => $header): ?>
                        <div
                            class="p-4 sm:p-6 <?php echo $hi === 0 ? 'font-semibold text-gray-500 bg-gray-50/50' : ($hi === 2 ? 'font-bold text-white bg-gold text-base sm:text-lg shadow-inner' : 'font-semibold text-gray-700 bg-gray-50/50'); ?> flex flex-col justify-center text-sm sm:text-base">
                            <?php echo $header; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php foreach ($custom_table_rows as $ri => $row): ?>
                    <div
                        class="grid grid-cols-3 text-center <?php echo $ri < count($custom_table_rows) - 1 ? 'border-b border-gray-200' : ''; ?> transition-colors hover:bg-white text-sm sm:text-base">
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center font-medium">
                            <?php echo $row[0]; ?>
                        </div>
                        <div class="p-4 sm:p-6 text-gray-600 flex items-center justify-center"><?php echo $row[1]; ?></div>
                        <div class="p-4 sm:p-6 font-bold text-midnight bg-gold/5 flex items-center justify-center">
                            <?php echo $row[2]; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include dirname(__FILE__) . '/_reviews-partial.php'; ?>

<?php
$form_eyebrow = 'Free Benefit Check & Scheduling';
$form_heading = 'Schedule Your ' . $clean_service_name . ' Consultation';
$form_subtext = 'Verify your insurance coverage and book an in-person or telehealth evaluation with board-certified psychiatrist Dr. Ritesh Amin, MD.';
include __DIR__ . '/_consultation-form-partial.php';
?>

<!-- FAQ Section (Dynamic based on $faqs array) -->
<?php if (!empty($faqs) && is_array($faqs)): ?>
    <section class="tms-section bg-white" id="faq">
        <div class="container tms-container">
            <div class="tms-grid header-align-start items-start">

                <!-- Left: Content Container -->
                <div
                    class="tms-content reveal w-full lg:max-w-4xl mx-auto col-span-1 lg:col-span-2 text-center lg:text-left">
                    <span class="eyebrow mx-auto lg:mx-0">Got Questions?</span>
                    <h2 class="section-title text-center lg:text-left">Frequently Asked Questions</h2>
                    <p class="tms-para text-center lg:text-left max-w-2xl mx-auto lg:mx-0">Find quick answers to some of the
                        most common questions our patients ask about this treatment.</p>

                    <div class="tms-accordion mt-10 text-left">
                        <?php foreach ($faqs as $index => $faq): ?>
                            <div class="accordion-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <div class="accordion-header">
                                    <h3><?php echo htmlspecialchars($faq['question']); ?></h3>
                                    <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg></div>
                                </div>
                                <div class="accordion-body">
                                    <p><?php echo $faq['answer']; ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Closing CTA (Image Background Theme) -->
<section class="closing-cta py-16 lg:py-20 relative overflow-hidden" id="take-action">
    <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
        <span class="block text-sm font-semibold tracking-widest text-gold-light uppercase mb-3">Take Action</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Return to the Life You Deserve</h2>
        <p class="text-xl text-white/80 mb-10 max-w-2xl mx-auto">Contact Dr. Amin's clinic today. Schedule an in-depth
            consultation and free insurance check to see if this treatment is right for you.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form"
                class="btn btn-primary py-4 px-10 rounded-full text-lg shadow-[0_10px_30px_rgba(37,111,168,0.4)] hover:-translate-y-1 transition-transform border border-white/20">Book
                Your TMS Evaluation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-4 px-8 text-lg">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>Call (732) 379-1797</span>
            </a>
        </div>
        <p class="text-sm text-white/50 mt-6">Also explore <a href="/psychiatry-tms-therapy"
                class="text-gold-light underline hover:text-white">TMS for Psychiatry</a> and <a
                href="/neurology-tms-therapy" class="text-gold-light underline hover:text-white">TMS for
                Neurology</a>.</p>
    </div>
</section>

<?php
if (empty($page_sources)) {
    $page_sources = [
        'https://www.nimh.nih.gov/health/topics/brain-stimulation-therapies/brain-stimulation-therapies' => 'National Institute of Mental Health (NIMH) — Brain Stimulation Therapies',
        'https://www.fda.gov/medical-devices' => 'U.S. Food & Drug Administration (FDA) — Medical Device Clearances for Repetitive Transcranial Magnetic Stimulation (rTMS)',
        'https://psychiatryonline.org/' => 'American Psychiatric Association (APA) — Clinical Practice Guidelines for Major Depressive Disorder'
    ];
}
include __DIR__ . '/_sources-partial.php'; ?>
<?php include 'footer.php'; ?>