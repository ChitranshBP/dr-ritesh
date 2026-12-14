<?php
$page_title = 'Psychiatrist & TMS Therapy in Edison, NJ | Dr. Ritesh Amin';
$page_desc = 'ABPN board-certified psychiatrist in Edison & Kendall Park, NJ. FDA-cleared TMS, Spravato & medication care. Free insurance check: (732) 379-1797.';
$body_class = 'bg-beige';
$extra_css = '
        /* Responsive override for section-title — kept here so it wins over the base rule above */
        @media (max-width: 991px) {
            .section-title { font-size: 2.2rem; }
        }

        /* ──────────────────────────────────────────────
           HERO — guarantee navbar clearance + responsive title
           Floating navbar bottom edge sits ~106px from top
           (top:1.25rem + 70px logo + 0.5rem padding x2)
           ────────────────────────────────────────────── */
        .hero {
            padding-top: 8rem !important;
            min-height: 640px !important;
        }
        .hero-split {
            min-height: calc(100vh - 8rem - 3.5rem) !important;
        }
        .hero-left {
            align-items: flex-start !important;
            padding-top: 0.5rem !important;
            padding-bottom: 3rem !important;
        }
        .hero-content {
            width: 100%;
            min-width: 0;
        }
        .hero-title {
            font-size: clamp(1.9rem, 3.6vw + 0.6rem, 4.6rem) !important;
            line-height: 1.08 !important;
            letter-spacing: -0.5px !important;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }
        #hero-condition {
            display: inline-block;
            max-width: 100%;
            overflow-wrap: anywhere;
        }
        .hero-subtitle {
            font-size: clamp(0.92rem, 0.9vw + 0.65rem, 1.05rem) !important;
            line-height: 1.7 !important;
        }

        /* Tablet / small-laptop */
        @media (max-width: 1200px) {
            .hero { padding-top: 7.5rem !important; }
            .hero-split { min-height: calc(100vh - 7.5rem - 3.5rem) !important; }
            .hero-title { font-size: clamp(1.85rem, 3vw + 0.7rem, 3.2rem) !important; }
            .hero-left { padding-left: clamp(1.5rem, 4vw, 3rem) !important; padding-right: clamp(1.5rem, 4vw, 3rem) !important; }
        }

        /* Short-viewport laptops — the exact case in the screenshot
           (e.g. 1366×768 or 1280×720 — the laptop class with limited height) */
        @media (min-width: 992px) and (max-height: 820px) {
            .hero { height: auto !important; min-height: 0 !important; padding-top: 7.5rem !important; }
            .hero-split { min-height: 0 !important; }
            .hero-left { padding-top: 0.25rem !important; padding-bottom: 2.5rem !important; }
            .hero-right { min-height: 480px; }
            .hero-title { font-size: clamp(1.85rem, 2.8vw + 0.6rem, 2.7rem) !important; margin-bottom: 1rem !important; }
            .hero-rule { margin-bottom: 1.25rem !important; }
            .hero-subtitle { margin-bottom: 1.75rem !important; }
            .hero-actions { margin-bottom: 1.5rem !important; }
            .hero-stats { padding-top: 1.25rem !important; }
        }

        /* Tablet & mobile — stacked layout */
        @media (max-width: 991px) {
            .hero { padding-top: 5.75rem !important; height: auto !important; min-height: 0 !important; }
            .hero-split { min-height: 0 !important; }
            .hero-left { align-items: flex-start !important; padding-top: 1.25rem !important; padding-bottom: 2.25rem !important; }
            .hero-right { display: none !important; }
            .hero-title { font-size: clamp(1.75rem, 5vw + 0.4rem, 2.5rem) !important; }
        }

        /* Phone */
        @media (max-width: 600px) {
            .hero { padding-top: 5.25rem !important; }
            .hero-title { font-size: clamp(1.55rem, 5.4vw + 0.4rem, 2.05rem) !important; line-height: 1.15 !important; }
            .hero-subtitle { font-size: clamp(0.9rem, 1vw + 0.7rem, 0.98rem) !important; line-height: 1.65 !important; }
        }

        /* Small phone */
        @media (max-width: 400px) {
            .hero { padding-top: 6rem !important; }
            .hero-title { font-size: 1.5rem !important; }
            .hero-subtitle { font-size: 0.88rem !important; }
        }

        /* ──────────────────────────────────────────────
           HERO FORM — consultation form in the right column
           ────────────────────────────────────────────── */
        .hero { height: auto !important; }
        .hero-right {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            overflow: visible;
            padding: 0.5rem clamp(1.5rem, 4vw, 4rem) 3rem 0;
        }
        .hero-form-card {
            width: 100%;
            max-width: 540px;
            background: #fff;
            border-radius: 1.5rem;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
        }
        .hero-form-card h2 {
            font-family: var(--font-serif);
            font-size: 1.5rem;
            line-height: 1.2;
            color: var(--color-midnight);
            margin: 0 0 0.25rem;
        }
        .hero-form-intro { font-size: 0.82rem; color: #64748b; margin: 0 0 1rem; }
        /* The form is already on screen beside this button on desktop */
        @media (min-width: 992px) {
            .hero-actions a[href="#consultation-form"] { display: none; }
        }
        @media (max-width: 991px) {
            .hero-split { flex-direction: column; }
            .hero-left { flex: none !important; width: 100%; }
            .hero-right { display: flex !important; flex: none; width: 100%; height: auto; min-height: 0; max-height: none; padding: 0 clamp(1rem, 4vw, 3rem) 2.5rem; }
            .hero-form-card { max-width: 640px; }
        }
        @media (max-width: 480px) {
            .hero-form-card { padding: 1.25rem 1rem; }
        }
';
include 'header.php';
?>

<!-- Hero Section -->
<header class="hero" id="hero">
    <div class="hero-bg">
        <img src="assets/images/tms-room-magstim.jpg" alt="" aria-hidden="true" class="hero-bg-video"
            fetchpriority="high" decoding="async">
        <video class="hero-bg-video" autoplay muted loop playsinline preload="none"
            poster="assets/images/tms-room-magstim.jpg" aria-hidden="true"></video>
        <script>
            (function () {
                var v = document.querySelector('video.hero-bg-video');
                if (!v) return;
                var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var saveData = navigator.connection && navigator.connection.saveData;
                if (window.innerWidth >= 992 && !reduced && !saveData) {
                    var loadVid = function () {
                        var s = document.createElement('source');
                        s.src = 'assets/hero-video/ritesh-bg-video.mp4';
                        s.type = 'video/mp4';
                        v.appendChild(s);
                        v.load();
                        var p = v.play();
                        if (p && p.catch) p.catch(function    (  )  { });
                    };
                    if ('requestIdleCallback' in window) requestIdleCallback(loadVid, { timeout: 1500 });
                    else setTimeout(loadVid, 400);
                }
            })();
        </script>
    </div>

    <!-- Two-column editorial split -->
    <div class="hero-split">

        <!-- ── Left: Content ── -->
        <div class="hero-left">
            <div class="hero-content reveal">
                <h1 class="hero-title">
                    Dr. Ritesh Amin: <br>Advanced TMS
                    Therapy in Edison, NJ for
                    <a href="/psychiatry/tms-for-major-depression" id="hero-condition"
                        class="text-[#5dadee] not-italic hero-condition-link">Depression</a>
                </h1>
                <script>
                    (function () {
                        var conditions = [
                            { label: 'Depression.', url: '/psychiatry/tms-for-major-depression' },
                            { label: 'Treatment-Resistant Depression.', url: '/psychiatry/tms-for-treatment-resistant-depression' },
                            { label: 'OCD.', url: '/psychiatry/tms-for-ocd' },
                            { label: 'Anxious Depression.', url: '/tms-for-anxious-depression-nj' },
                            { label: 'Generalized Anxiety.', url: '/psychiatry/tms-for-generalized-anxiety' },
                            { label: 'PTSD.', url: '/psychiatry/tms-for-ptsd' },
                            { label: 'Panic Disorder.', url: '/psychiatry/tms-for-panic-disorder' },
                            { label: 'Bipolar Depression.', url: '/psychiatry/tms-for-bipolar-depression' }
                        ];
                        var el = document.getElementById('hero-condition');
                        var idx = 0;

                        function erase(cb) {
                            var text = el.textContent;
                            if (text.length === 0) { cb(); return; }
                            el.textContent = text.slice(0, -1);
                            setTimeout(function () { erase(cb); }, 45);
                        }

                        function type(item, cb) {
                            var pos = 0;
                            el.textContent = '';
                            el.href = item.url;
                            (function tick() {
                                if (pos > item.label.length) { cb(); return; }
                                el.textContent = item.label.slice(0, pos);
                                pos++;
                                setTimeout(tick, 70);
                            })();
                        }

                        function cycle() {
                            erase(function () {
                                idx = (idx + 1) % conditions.length;
                                setTimeout(function () {
                                    type(conditions[idx], function () {
                                        setTimeout(cycle, 2200);
                                    });
                                }, 150);
                            });
                        }

                        setTimeout(cycle, 2200);
                    })();
                </script>
                <div class="hero-rule"></div>
                <p class="hero-subtitle">ABPN board-certified psychiatric care featuring FDA-cleared TMS Therapy and
                    Spravato&reg; in Edison and Kendall Park, NJ for depression, OCD, and anxiety.</p>
                <div class="hero-actions flex flex-wrap gap-4">
                    <a href="#consultation-form" class="btn btn-primary">Verify Insurance &amp; Book TMS</a>
                    <a href="tel:+17323791797" class="btn-call-solid py-4 px-7 text-base">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="hero-stat-num">15<span class="hero-stat-sup">+</span></span>
                        <span class="hero-stat-lbl">Years Clinical Care</span>
                    </div>
                    <div class="hero-stat-div"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">ABPN</span>
                        <span class="hero-stat-lbl">Board-Certified MD</span>
                    </div>
                    <div class="hero-stat-div"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">2<span class="hero-stat-sup"> NJ</span></span>
                        <span class="hero-stat-lbl">Clinics &amp; Telehealth</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right: Consultation form (Formester) ── -->
        <div class="hero-right reveal delay-1">
            <div class="hero-form-card" id="consultation-form">
                <h2>Request a Consultation</h2>
                <p class="hero-form-intro">Free insurance check. We reply within 1 business day.</p>
                <?php include __DIR__ . '/_formester-form.php'; ?>
            </div>
        </div>

    </div>

</header>

<!-- Scrolling marquee strip -->
<div class="hero-marquee" aria-hidden="true">
    <div class="hero-marquee-track">
        <span>TMS Therapy</span><span class="mq-dot">◆</span>
        <span>Treatment-Resistant Depression</span><span class="mq-dot">◆</span>
        <span>Anxiety &amp; PTSD</span><span class="mq-dot">◆</span>
        <span>OCD</span><span class="mq-dot">◆</span>
        <span>FDA-Cleared</span><span class="mq-dot">◆</span>
        <span>NJ Licensed</span><span class="mq-dot">◆</span>
        <span>Non-Invasive</span><span class="mq-dot">◆</span>
        <span>ABPN Certified</span><span class="mq-dot">◆</span>
        <span>TMS Therapy</span><span class="mq-dot">◆</span>
        <span>Treatment-Resistant Depression</span><span class="mq-dot">◆</span>
        <span>Anxiety &amp; PTSD</span><span class="mq-dot">◆</span>
        <span>OCD</span><span class="mq-dot">◆</span>
        <span>FDA-Cleared</span><span class="mq-dot">◆</span>
        <span>NJ Licensed</span><span class="mq-dot">◆</span>
        <span>Non-Invasive</span><span class="mq-dot">◆</span>
        <span>ABPN Certified</span><span class="mq-dot">◆</span>
    </div>
</div>

<!-- Our Main Service Section -->
<section class="services-section" id="conditions">
    <div class="container services-container">
        <div class="services-header reveal">
            <div class="services-title-wrapper">
                <span class="eyebrow">Our Treatments</span>
                <h2 class="section-title">Advanced Treatments,<br>Exceptional Outcomes</h2>
                <p class="services-header-desc">Cutting-edge, evidence-based therapies tailored to your unique mental
                    health journey.</p>
            </div>
            <!-- <div class="services-nav">
                    <button class="nav-btn prev-btn" aria-label="Previous service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M15 18l-6-6 6-6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    <button class="nav-btn next-btn" aria-label="Next service"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M9 18l6-6-6-6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                </div> -->
        </div>

        <div class="services-carousel-wrapper reveal delay-1">
            <div class="services-track" id="servicesTrack">
                <!-- Service Card 1 -->
                <div class="service-card">
                    <img src="assets/images/psychiatry_tms_therapy.webp"
                        alt="Psychiatry TMS therapy for depression, OCD and anxiety in Edison, NJ" class="service-img"
                        width="640" height="640" loading="lazy">
                    <div class="service-overlay"></div>
                    <span class="service-tag">Psychiatry</span>
                    <div class="service-content">
                        <div class="service-text">
                            <span class="service-card-idx">01 / 04</span>
                            <h3>Psychiatry TMS</h3>
                            <p class="service-desc">FDA-approved for depression, OCD & anxiety</p>
                        </div>
                        <a href="/psychiatry-tms-therapy" class="service-link-btn" aria-label="Learn more"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>

                <!-- Service Card 2 -->
                <div class="service-card">
                    <img src="assets/images/neurology_tms_therapy.webp"
                        alt="Neurology TMS therapy at Dr. Ritesh Amin's NJ clinics" class="service-img" width="640"
                        height="640" loading="lazy">
                    <div class="service-overlay"></div>
                    <span class="service-tag">Neuromodulation</span>
                    <div class="service-content">
                        <div class="service-text">
                            <span class="service-card-idx">02 / 04</span>
                            <h3>Neurology TMS</h3>
                            <p class="service-desc">Brain stimulation for neurological recovery</p>
                        </div>
                        <a href="/neurology-tms-therapy" class="service-link-btn" aria-label="Learn more"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>

                <!-- Service Card 3 -->
                <div class="service-card">
                    <img src="assets/images/spravato_treatment.webp"
                        alt="Spravato esketamine treatment for depression in New Jersey" class="service-img" width="640"
                        height="640" loading="lazy">
                    <div class="service-overlay"></div>
                    <span class="service-tag">Esketamine</span>
                    <div class="service-content">
                        <div class="service-text">
                            <span class="service-card-idx">03 / 04</span>
                            <h3>Spravato</h3>
                            <p class="service-desc">Fast-acting esketamine nasal spray treatment</p>
                        </div>
                        <a href="/what-is-spravato" class="service-link-btn" aria-label="Learn more"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>

                <!-- Service Card 4 -->
                <div class="service-card">
                    <img src="assets/images/ketamine_therapy.webp"
                        alt="Physician-supervised ketamine therapy in Edison, NJ" class="service-img" width="640"
                        height="640" loading="lazy">
                    <div class="service-overlay"></div>
                    <span class="service-tag">Infusion Therapy</span>
                    <div class="service-content">
                        <div class="service-text">
                            <span class="service-card-idx">04 / 04</span>
                            <h3>Ketamine Therapy</h3>
                            <p class="service-desc">Rapid relief for treatment-resistant depression</p>
                        </div>
                        <a href="/what-is-ketamine-therapy" class="service-link-btn" aria-label="Learn more"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8 reveal delay-2">
            <a href="/reviews" class="btn btn-primary py-3 px-6 text-sm">Read More Patient Stories</a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820"
                target="_blank" rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">Verify Google
                Reviews (Edison)</a>
            <a href="https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/" target="_blank"
                rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">TMS List Profile (Kendall Park)</a>
        </div>
    </div>
</section>

<!-- Specialties & Conditions Section (Luxury Redesign Light Theme) -->
<section class="specialties-section bg-beige-dark" id="specialties">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Expert Care</span>
            <h2 class="section-title">Targeted Conditions</h2>
            <p class="section-subtitle">We offer specialized, advanced treatments across Psychiatry and Neurology to
                address complex mental and neurological health challenges.</p>
        </div>

        <div class="silo-container">
            <!-- Psychiatry Silo -->
            <div class="silo-block reveal">
                <div class="silo-header">
                    <span class="silo-num">01</span>
                    <div class="silo-title-group">
                        <div class="silo-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                        </div>
                        <h3>Psychiatry</h3>
                    </div>
                </div>
                <div class="silo-chips">
                    <!-- Rain cloud — represents persistent low mood / emotional heaviness -->
                    <a href="/psychiatry/tms-for-major-depression" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 17.58A5 5 0 0 0 18 8h-1.26A8 8 0 1 0 4 15.25" />
                                <line x1="8" y1="19" x2="8" y2="21" />
                                <line x1="8" y1="13" x2="8" y2="15" />
                                <line x1="16" y1="19" x2="16" y2="21" />
                                <line x1="16" y1="13" x2="16" y2="15" />
                                <line x1="12" y1="21" x2="12" y2="23" />
                                <line x1="12" y1="15" x2="12" y2="17" />
                            </svg></span>Major Depressive Disorder <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Shield — represents resisting standard treatments, protection via TMS -->
                    <a href="/psychiatry/tms-for-treatment-resistant-depression" class="condition-chip"><span
                            class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg></span>Treatment-Resistant Depression <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Wind — represents uncontrollable, swirling anxious thoughts -->
                    <a href="/psychiatry/tms-for-generalized-anxiety" class="condition-chip"><span
                            class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2" />
                            </svg></span>Generalized Anxiety <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Alert triangle — represents hypervigilance & trauma response -->
                    <a href="/psychiatry/tms-for-ptsd" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg></span>PTSD <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <div class="basis-full h-0"></div>
                    <!-- Repeat loop arrows — represents compulsive, repetitive cycles -->
                    <a href="/psychiatry/tms-for-ocd" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="17 1 21 5 17 9" />
                                <path d="M3 11V9a4 4 0 0 1 4-4h14" />
                                <polyline points="7 23 3 19 7 15" />
                                <path d="M21 13v2a4 4 0 0 1-4 4H3" />
                            </svg></span>OCD <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Heart — represents overwhelming fear & racing heart during attacks -->
                    <a href="/psychiatry/tms-for-panic-disorder" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg></span>Panic Disorder <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Target / crosshair — represents attention focus deficit -->
                    <a href="/psychiatry/tms-for-adhd" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <circle cx="12" cy="12" r="6" />
                                <circle cx="12" cy="12" r="2" />
                            </svg></span>ADHD <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Moon — represents mood cycling between highs and lows -->
                    <a href="/psychiatry/tms-for-bipolar-depression" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                            </svg></span>Bipolar Disorder <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                </div>
            </div>

            <!-- Neurology Silo -->
            <div class="silo-block reveal delay-1">
                <div class="silo-header">
                    <span class="silo-num">02</span>
                    <div class="silo-title-group">
                        <div class="silo-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418">
                                </path>
                            </svg>
                        </div>
                        <h3>Neurology</h3>
                    </div>
                </div>
                <div class="silo-chips">
                    <!-- Brain wave / ECG — represents neural activity disruption from TBI -->
                    <a href="/neurology/tms-for-brain-injury-trauma" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                            </svg></span>Traumatic Brain Injury <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- 4-way move arrows — represents motor/movement dysfunction -->
                    <a href="/neurology/tms-for-movement-disorders" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="5 9 2 12 5 15" />
                                <polyline points="9 5 12 2 15 5" />
                                <polyline points="15 19 12 22 9 19" />
                                <polyline points="19 9 22 12 19 15" />
                                <line x1="2" y1="12" x2="22" y2="12" />
                                <line x1="12" y1="2" x2="12" y2="22" />
                            </svg></span>Functional Movement Disorders <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Refresh / recovery arrows — represents rehabilitation & regaining function -->
                    <a href="/neurology/tms-for-stroke-recovery" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 4 23 10 17 10" />
                                <polyline points="1 20 1 14 7 14" />
                                <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                            </svg></span>Stroke Recovery <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Open hand — represents tremor & motor control loss -->
                    <a href="/neurology/tms-for-parkinsons-symptoms" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0" />
                                <path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2" />
                                <path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8" />
                                <path d="M6 14v0a4 4 0 0 0 4 4h4a4 4 0 0 0 4-4v-2.5" />
                            </svg></span>Parkinson's Symptoms <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- CPU chip — represents cognitive/memory processing decline -->
                    <a href="/neurology/tms-for-alzheimers-dementia" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="6" height="6" />
                                <path d="M15 9V7a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v2" />
                                <path d="M9 15v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2" />
                                <line x1="20" y1="13" x2="22" y2="13" />
                                <line x1="2" y1="13" x2="4" y2="13" />
                                <line x1="13" y1="2" x2="13" y2="4" />
                                <line x1="13" y1="20" x2="13" y2="22" />
                                <line x1="20" y1="9" x2="22" y2="9" />
                                <line x1="2" y1="9" x2="4" y2="9" />
                                <line x1="9" y1="2" x2="9" y2="4" />
                                <line x1="9" y1="20" x2="9" y2="22" />
                            </svg></span>Alzheimer's &amp; Dementia <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Lightning bolt — represents sudden, intense head pain -->
                    <a href="/neurology/tms-for-migraine" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
                            </svg></span>Chronic Migraine <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Signal/wifi arcs — represents nerve signal disruption -->
                    <a href="/neurology/tms-for-neuropathic-pain" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12.55a11 11 0 0 1 14.08 0" />
                                <path d="M1.42 9a16 16 0 0 1 21.16 0" />
                                <path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
                                <line x1="12" y1="20" x2="12.01" y2="20" />
                            </svg></span>Neuropathic Pain <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Fibromyalgia — represents widespread pain amplification -->
                    <a href="/neurology/tms-for-fibromyalgia" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                            </svg></span>Fibromyalgia <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- DNA helix — represents genetic/hereditary neurodegenerative condition -->
                    <a href="/neurology/tms-for-huntingtons-disease" class="condition-chip"><span class="chip-icon"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 15c6.667-6 13.333 0 20-6" />
                                <path d="M9 22c1.798-1.998 2.518-3.995 2.807-5.993" />
                                <path d="M15 2c-1.798 1.998-2.518 3.995-2.807 5.993" />
                                <path d="M17 6l-2.5 2.5" />
                                <path d="M14 8.5l-2.5 2.5" />
                                <path d="M7 18l2.5-2.5" />
                                <path d="M9.5 15.5l2.5-2.5" />
                            </svg></span>Huntington's Disease <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                    <!-- Heart pulse — represents vascular/arterial condition -->
                    <a href="/neurology/tms-for-fibromuscular-dysplasia" class="condition-chip"><span
                            class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg></span>Fibromuscular Dysplasia <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg></a>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8 reveal delay-2">
            <a href="/reviews" class="btn btn-primary py-3 px-6 text-sm">Read More Patient Stories</a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820"
                target="_blank" rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">Verify Google
                Reviews (Edison)</a>
            <a href="https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/" target="_blank"
                rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">TMS List Profile (Kendall Park)</a>
        </div>
    </div>
</section>


<!-- Trust & Credibility Section -->
<section class="trust-section" id="trust">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Why Choose Us</span>
            <h2 class="section-title">A Higher Standard of Mental Healthcare</h2>
            <p class="section-subtitle">Combining cutting-edge treatments with deep compassion to help you regain your
                quality of life.</p>
        </div>

        <!-- Stats Bar -->
        <div class="trust-stats reveal delay-1">
            <div class="trust-stat">
                <span class="trust-stat-num">15<span class="trust-stat-sym">+</span></span>
                <span class="trust-stat-label">Years Clinical Care</span>
            </div>
            <div class="trust-stat-divider"></div>
            <div class="trust-stat">
                <span class="trust-stat-num">ABPN</span>
                <span class="trust-stat-label">Board-Certified Psychiatrist</span>
            </div>
            <div class="trust-stat-divider"></div>
            <div class="trust-stat">
                <span class="trust-stat-num">FDA</span>
                <span class="trust-stat-label">Cleared TMS &amp; Spravato&reg;</span>
            </div>
            <div class="trust-stat-divider"></div>
            <div class="trust-stat">
                <span class="trust-stat-num">24<span class="trust-stat-sym">hr</span></span>
                <span class="trust-stat-label">Insurance Check</span>
            </div>
        </div>

        <div class="trust-grid">
            <div class="trust-card reveal">
                <span class="trust-card-num">01</span>
                <div class="trust-icon"><span class="material-icons"
                        style="font-size:2rem; color:var(--color-gold);">health_and_safety</span></div>
                <h3>ABPN Board-Certified Psychiatrist</h3>
                <p>Dr. Amin is board-certified by the American Board of Psychiatry and Neurology with specialized
                    training in neuromodulation.</p>
            </div>
            <div class="trust-card reveal delay-1">
                <span class="trust-card-num">02</span>
                <div class="trust-icon"><span class="material-icons"
                        style="font-size:2rem; color:var(--color-gold);">bolt</span></div>
                <h3>FDA-Cleared TMS Technology</h3>
                <p>We use the latest FDA-cleared TMS devices to ensure safe, effective, and precise brain stimulation
                    treatments.</p>
            </div>
            <div class="trust-card reveal delay-2">
                <span class="trust-card-num">03</span>
                <div class="trust-icon"><span class="material-icons"
                        style="font-size:2rem; color:var(--color-gold);">tune</span></div>
                <h3>Personalized Treatment Plans</h3>
                <p>Every treatment plan is customized based on your unique brain activity, symptoms, and health goals.
                </p>
            </div>
            <div class="trust-card reveal delay-3">
                <span class="trust-card-num">04</span>
                <div class="trust-icon"><span class="material-icons"
                        style="font-size:2rem; color:var(--color-gold);">favorite_border</span></div>
                <h3>Dual Expertise: Psychiatry &amp; Neurology</h3>
                <p>Dr. Amin brings a comprehensive understanding of both psychiatric and neurological conditions for
                    integrated care.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8 reveal delay-2">
            <a href="/reviews" class="btn btn-primary py-3 px-6 text-sm">Read More Patient Stories</a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820"
                target="_blank" rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">Verify Google
                Reviews (Edison)</a>
            <a href="https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/" target="_blank"
                rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">TMS List Profile (Kendall Park)</a>
        </div>
    </div>
</section>



<!-- About Section -->
<section class="about-section about-section-light" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-image reveal">
                <div class="about-img-frame">
                    <img src="/assets/images/dr-ritesh-hero.webp"
                        alt="Dr. Ritesh Amin, MD, board-certified psychiatrist in Edison, NJ" class="portrait-img"
                        width="1024" height="1536" loading="lazy">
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
                        </svg> Specialized Practice in TMS Neuromodulation &amp; Spravato&reg;</li>
                </ul>
                <a href="/contact" class="btn btn-primary mt-6">Book a Consultation</a>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8 reveal delay-2">
            <a href="/reviews" class="btn btn-primary py-3 px-6 text-sm">Read More Patient Stories</a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820"
                target="_blank" rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">Verify Google
                Reviews (Edison)</a>
            <a href="https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/" target="_blank"
                rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">TMS List Profile (Kendall Park)</a>
        </div>
    </div>
</section>


<!-- What is TMS Therapy? (Oak Method Accordion) -->
<section class="tms-section bg-white" id="tms-therapy">
    <div class="container tms-container">
        <div class="tms-grid header-align-start">

            <!-- Left: Content & Accordion -->
            <div class="tms-content reveal">
                <span class="eyebrow">Innovation in Mental Health</span>
                <h2 class="section-title">A science-backed approach to<br>restoring mental clarity.</h2>
                <p class="tms-para">Transcranial Magnetic Stimulation (TMS) is an FDA-cleared, non-invasive treatment
                    that uses gentle magnetic pulses to reactivate brain pathways regulating mood.</p>

                <div class="tms-accordion">
                    <!-- Item 1 -->
                    <div class="accordion-item active">
                        <div class="accordion-header">
                            <h3>Non-Invasive Treatment</h3>
                            <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg></div>
                        </div>
                        <div class="accordion-body">
                            <p>No surgery, no anesthesia, and no downtime. You can drive yourself to and from every
                                session.</p>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <h3>FDA-Cleared & Safe</h3>
                            <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg></div>
                        </div>
                        <div class="accordion-body">
                            <p>Proven reliable and safe for treating depression and OCD, with high efficacy rates for
                                resistant cases.</p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <h3>Non-Systemic Therapy Profile</h3>
                            <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg></div>
                        </div>
                        <div class="accordion-body">
                            <p>Localized brain stimulation avoids common oral-medication effects like weight gain,
                                sedation, or sexual dysfunction; mild temporary scalp tenderness or headache may occur
                                early in treatment.</p>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <h3>Quick & Efficacious</h3>
                            <div class="accordion-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg></div>
                        </div>
                        <div class="accordion-body">
                            <p>Sessions take just 20-30 minutes, fitting easily into your daily schedule.</p>
                        </div>
                    </div>
                </div>

                <a href="/contact" class="btn btn-primary mt-12">Book Your Consultation</a>
            </div>

            <!-- Right: Large Clean Image -->
            <div class="tms-image-col reveal delay-1">
                <img src="assets/images/magstim-device-960.webp"
                    srcset="assets/images/magstim-device-960.webp 960w, assets/images/magstim%20device.jpg 1200w"
                    sizes="(max-width: 991px) 100vw, 50vw"
                    alt="Magstim TMS therapy system used at Dr. Ritesh Amin's practice" class="tms-oak-image"
                    width="1200" height="675" loading="lazy" decoding="async">
            </div>

        </div>
    </div>
</section>


<!-- Patient Journey -->
<section class="journey-section bg-beige-dark" id="patient-journey">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Your Path to Wellness</span>
            <h2 class="section-title">How TMS Therapy Works</h2>
            <p class="section-subtitle">A straightforward, transparent process designed to get you on the road to
                recovery as quickly as possible.</p>
        </div>
        <div class="journey-steps-grid">
            <div class="journey-step-card reveal">
                <div class="journey-step-num">01</div>
                <div class="journey-step-connector"></div>
                <h3>Initial Consultation</h3>
                <p>Discuss your symptoms, medical history, and treatment goals with Dr. Amin to determine if TMS is
                    right for you, or if other psychiatric solutions fit better.</p>
            </div>
            <div class="journey-step-card reveal delay-1">
                <div class="journey-step-num">02</div>
                <div class="journey-step-connector"></div>
                <h3>Personalized Evaluation</h3>
                <p>A comprehensive assessment to map out your specific treatment protocol and pinpoint the exact
                    location for stimulation (motor threshold mapping).</p>
            </div>
            <div class="journey-step-card reveal delay-2">
                <div class="journey-step-num">03</div>
                <div class="journey-step-connector"></div>
                <h3>TMS Sessions</h3>
                <p>Brief, 20-30 minute daily sessions over a period of 4-6 weeks while you relax in a comfortable chair.
                    You can return to normal activities immediately.</p>
            </div>
            <div class="journey-step-card reveal delay-3">
                <div class="journey-step-num">04</div>
                <div class="journey-step-connector"></div>
                <h3>Measurable Improvement</h3>
                <p>Track your progress with structured assessments and experience a return to your best self. Most
                    patients notice changes within a few weeks.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8 reveal delay-2">
            <a href="/reviews" class="btn btn-primary py-3 px-6 text-sm">Read More Patient Stories</a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820"
                target="_blank" rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">Verify Google
                Reviews (Edison)</a>
            <a href="https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/" target="_blank"
                rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">TMS List Profile (Kendall Park)</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section" id="testimonials">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Patient Stories</span>
            <h2 class="section-title">Real Transformations</h2>
            <p class="section-subtitle">Hear from patients who have regained their lives through our advanced
                treatments.</p>
        </div>
        <!-- Video Testimonials – Side by Side -->
        <div class="wol-videos-row reveal delay-1">
            <div class="video-thumb-card"
                onclick="openVideoModal('https://play.gumlet.io/embed/69bba3d6554f0fb510f67044?background=false&autoplay=true&loop=false&disable_player_controls=false')">
                <img src="https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69bba3d6554f0fb510f67044/thumbnail-1-0.png?format=auto"
                    class="video-thumb-iframe" style="object-fit:cover" alt="Patient story video thumbnail" width="480"
                    height="848" loading="lazy" decoding="async">
                <div class="video-thumb-overlay"></div>
            </div>
            <div class="video-thumb-card"
                onclick="openVideoModal('https://play.gumlet.io/embed/69bba3d6baa7d9f8a4d6f9eb?background=false&autoplay=true&loop=false&disable_player_controls=false')">
                <img src="https://video.gumlet.io/6553f91b3699cbd2c01ab6a9/69bba3d6baa7d9f8a4d6f9eb/thumbnail-1-0.png?format=auto"
                    class="video-thumb-iframe" style="object-fit:cover" alt="Patient story video thumbnail" width="480"
                    height="848" loading="lazy" decoding="async">
                <div class="video-thumb-overlay"></div>
            </div>
        </div>

        <!-- Written Reviews – Grid Below -->
        <div class="wol-reviews-grid reveal delay-2">
            <!-- Card 1 – Ganesh -->
            <div class="wol-card">
                <div class="wol-header">
                    <div class="wol-avatar">G</div>
                    <div class="wol-meta">
                        <h4>Ganesh</h4>
                        <div class="wol-stars">★★★★★</div>
                    </div>
                    <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px"
                        height="24px">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                    </svg>
                </div>
                <p class="wol-text">"Dr Amin helped me a lot with my persistent depression, anxiety and attention
                    deficit issues. He is excellent at establishing a good relationship with the patient and helped
                    understand more about these conditions and what he was looking to achieve through the treatment.
                    Would highly recommend him."</p>
            </div>

            <!-- Card 2 – Kavita Ingle -->
            <div class="wol-card">
                <div class="wol-header">
                    <div class="wol-avatar">K</div>
                    <div class="wol-meta">
                        <h4>Kavita Ingle</h4>
                        <div class="wol-stars">★★★★★</div>
                    </div>
                    <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px"
                        height="24px">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                    </svg>
                </div>
                <p class="wol-text">"Amazing experience with Dr. Amin. He helped me get out of my anxiety in just 2
                    months. He is very responsive, follows up personally, and is always available when you need to talk.
                    I had a wonderful experience with Nurse Melissa. She genuinely cares about her patients, and it
                    shows in how she handles them. Thank You Dr Amin."</p>
            </div>

            <!-- Card 3 – Marietta Baranca -->
            <div class="wol-card">
                <div class="wol-header">
                    <div class="wol-avatar">M</div>
                    <div class="wol-meta">
                        <h4>Marietta Baranca</h4>
                        <div class="wol-stars">★★★★★</div>
                    </div>
                    <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px"
                        height="24px">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                    </svg>
                </div>
                <p class="wol-text">"I've been dealing with depression and PTSD for years and Dr. Amin's TMS Therapy has
                    honestly saved my life. I went from crying for no reason almost every day to feeling more stable and
                    even optimistic. Dr. Amin is really invested in my mental health and Charlie, the TMS technician, is
                    very helpful in making the treatments go by quickly and swiftly."</p>
            </div>

            <!-- Card 4 – Jeanne Hambrecht -->
            <div class="wol-card">
                <div class="wol-header">
                    <div class="wol-avatar">J</div>
                    <div class="wol-meta">
                        <h4>Jeanne Hambrecht</h4>
                        <div class="wol-stars">★★★★★</div>
                    </div>
                    <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px"
                        height="24px">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                    </svg>
                </div>
                <p class="wol-text">"I called Dr Amin immediately and he called me back right away. He told me he could
                    help me. He came up with a medical plan with his diagnosis and that's what we're doing now. Dr. Amin
                    is not aggressive and started very cautious with treatment because of my family history. Dr. Amin
                    calls me to follow up on how I'm feeling. I highly recommend his practice."</p>
            </div>

            <!-- Card 5 – Athena Xipolias -->
            <div class="wol-card">
                <div class="wol-header">
                    <div class="wol-avatar">A</div>
                    <div class="wol-meta">
                        <h4>Athena Xipolias</h4>
                        <div class="wol-stars">★★★★★</div>
                    </div>
                    <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px"
                        height="24px">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                    </svg>
                </div>
                <p class="wol-text">"Dr. Amin saved me from my horrible OCD. I decided to take a leap of faith and start
                    TMS after I had a bad OCD episode. I'm just about half way through and I see so many benefits
                    already. I have my life back. I feel such relief — I can rationalize my thoughts and emotions so
                    much better now. Thank you x1000 Dr. Amin!!!"</p>
            </div>

            <!-- Card 6 – Deolinda Amaral -->
            <div class="wol-card">
                <div class="wol-header">
                    <div class="wol-avatar">D</div>
                    <div class="wol-meta">
                        <h4>Deolinda Amaral</h4>
                        <div class="wol-stars">★★★★★</div>
                    </div>
                    <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px"
                        height="24px">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z" />
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z" />
                    </svg>
                </div>
                <p class="wol-text">"Thank you for the help. After the stroke, my husband improved in his speech,
                    walking and memory with TMS for his Depression. Best doctor ever."</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8 reveal delay-2">
            <a href="/reviews" class="btn btn-primary py-3 px-6 text-sm">Read More Patient Stories</a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820"
                target="_blank" rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">Verify Google
                Reviews (Edison)</a>
            <a href="https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/" target="_blank"
                rel="noopener noreferrer" class="btn-call-outline py-3 px-6 text-sm">TMS List Profile (Kendall Park)</a>
        </div>
    </div>
</section>





<!-- Video Modal -->
<div id="videoModal" class="video-modal-overlay" onclick="closeVideoModal()">
    <div class="video-modal-box" onclick="event.stopPropagation()">
        <button class="video-modal-close" onclick="closeVideoModal()">&#10005;</button>
        <div style="position:relative;aspect-ratio:9/16;height:80vh;max-width:calc(80vh * 9/16);">
            <iframe id="videoModalIframe" title="Gumlet video player" src=""
                style="border:none;position:absolute;top:0;left:0;height:100%;width:100%;" referrerpolicy="origin"
                allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture; fullscreen;">
            </iframe>
        </div>
    </div>
</div>

<script>
    function openVideoModal(src) {
        document.getElementById('videoModalIframe').src = src;
        document.getElementById('videoModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeVideoModal() {
        document.getElementById('videoModal').classList.remove('active');
        document.getElementById('videoModalIframe').src = '';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeVideoModal();
    });
</script>

<?php
$homepage_faqs = [
    [
        'q' => 'What conditions does Dr. Ritesh Amin treat at his New Jersey practice?',
        'a' => 'Dr. Ritesh Amin is an ABPN board-certified psychiatrist specializing in neuromodulation and interventional psychiatry. Our clinic treats <a href="/psychiatry-tms-therapy" class="text-gold underline hover:opacity-80">psychiatric conditions</a>—including major depressive disorder, treatment-resistant depression, generalized anxiety, OCD, PTSD, bipolar depression, ADHD, and panic disorder—as well as <a href="/neurology-tms-therapy" class="text-gold underline hover:opacity-80">neurological conditions</a> including traumatic brain injury, stroke recovery, chronic migraine, neuropathic pain, movement disorders, Parkinson\'s symptoms, and cognitive decline.'
    ],
    [
        'q' => 'How do I know whether TMS therapy, Spravato, or Ketamine therapy is right for me?',
        'a' => 'Every patient begins with an in-person psychiatric evaluation with Dr. Amin. Non-invasive TMS therapy uses targeted magnetic pulses to stimulate underactive mood circuits without systemic oral-medication side effects, while FDA-approved <a href="/what-is-spravato" class="text-gold underline hover:opacity-80">Spravato</a> (esketamine nasal spray) and <a href="/what-is-ketamine-therapy" class="text-gold underline hover:opacity-80">ketamine therapy</a> offer rapid-acting options for treatment-resistant depression. Depending on your medical history, past medications, and symptom urgency, Dr. Amin will discuss evidence-based options and any off-label considerations.'
    ],
    [
        'q' => 'Who is a good candidate for TMS therapy, and do I have to stop my medications?',
        'a' => 'Adults who continue experiencing symptoms despite antidepressant medications or talk therapy—or who cannot tolerate medication side effects—are often strong candidates for TMS. In most cases, you do not need to stop your current medications before starting TMS; Dr. Amin carefully coordinates your existing regimen throughout treatment.'
    ],
    [
        'q' => 'Is TMS therapy covered by insurance in New Jersey?',
        'a' => 'Yes. Most major commercial plans and Medicare cover TMS therapy and Spravato when medical necessity criteria are met. We accept major insurers including Aetna, Horizon BCBS, Cigna, UnitedHealthcare, Medicare, and AmeriHealth—learn more on our <a href="/insurance" class="text-gold underline hover:opacity-80">insurance coverage page</a> or request free insurance verification within 24 hours.'
    ],
    [
        'q' => 'How long does a TMS treatment course take, and is there any downtime?',
        'a' => 'Standard TMS sessions take 20–30 minutes and are typically scheduled five days a week over about 4–6 weeks, followed by a brief taper phase. Because TMS requires no anesthesia or sedation, you remain fully awake and can drive yourself to and from work or home immediately afterward.'
    ],
    [
        'q' => 'How soon will I start feeling results from TMS or Spravato?',
        'a' => 'Response timelines vary by treatment. Some patients receiving Spravato notice mood improvement within hours to days, whereas TMS builds neuroplastic changes gradually—many patients notice better sleep, energy, or mood between weeks 2 and 4 of a full course.'
    ],
    [
        'q' => 'What does TMS feel like, and are there side effects?',
        'a' => 'During a session, you will hear a clicking sound and feel a gentle tapping sensation on your scalp. Mild scalp discomfort or a brief headache can occur during the first few sessions and usually fades quickly; unlike oral antidepressants, TMS is non-systemic and does not cause weight gain, systemic sedation, or medication-induced sexual side effects.'
    ],
    [
        'q' => 'Where are your offices located, and how do I book an appointment?',
        'a' => 'Dr. Amin sees patients in person at two convenient New Jersey offices: <a href="/areas-we-serve/tms-therapy-edison-nj" class="text-gold underline hover:opacity-80">Edison</a> (35-37 Progress St, Suite AA5) and <a href="/areas-we-serve/tms-therapy-kendall-park-nj" class="text-gold underline hover:opacity-80">Kendall Park</a> (3086 NJ-27 #10). You can verify your insurance below, schedule via our <a href="/contact" class="text-gold underline hover:opacity-80">contact page</a>, or call (732) 379-1797.'
    ],
];
?>
<!-- Frequently Asked Questions -->
<section class="py-16 md:py-24 bg-white" id="faqs">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow">Frequently Asked Questions</span>
            <h2 class="section-title">Common Questions About TMS &amp; Psychiatric Care</h2>
            <p class="section-subtitle">Answers about candidacy, insurance verification, session timelines, and our
                Edison &amp; Kendall Park clinics.</p>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
            <?php foreach ($homepage_faqs as $faq_item): ?>
                <div
                    class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                    <button type="button"
                        class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                        <h3 class="text-lg font-bold text-midnight font-serif">
                            <?php echo htmlspecialchars($faq_item['q'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>
                        <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>
                    <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                        <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                            <?php echo $faq_item['a']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Topic-Cluster Internal Linking Hub -->
<section class="py-12 md:py-16 bg-beige-dark border-t border-gold/10" id="treatment-guides">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10">
            <span class="eyebrow">Patient Decision Guides</span>
            <h2 class="section-title">NJ Cost, Insurance &amp; Treatment Comparison Guides</h2>
            <p class="section-subtitle">Explore peer-reviewed evidence, New Jersey insurance criteria, and side-by-side
                comparisons before your consultation.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 reveal delay-1">
            <a href="/tms-therapy-cost-insurance-nj"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Insurance &amp; Billing</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    TMS Cost &amp; Insurance Coverage in NJ</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">CPT codes, Horizon BCBS NJ, Aetna, Medicare Part B,
                    and free 24-hour prior authorization verification.</p>
            </a>
            <a href="/tms-vs-spravato"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Treatment Comparison</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    TMS Therapy vs. Spravato (Esketamine)</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">Side-by-side comparison of efficacy timelines,
                    downtime, driving restrictions, and NJ payer rules.</p>
            </a>
            <a href="/spravato-cost-insurance-nj"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">REMS Coverage</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    Spravato Cost &amp; Prior Auth Guide NJ</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">Understand out-of-pocket costs, commercial copay
                    support, and Medicare Part B requirements.</p>
            </a>
            <a href="/tms-therapy-success-rate"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Clinical Evidence</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    TMS Success Rates &amp; Clinical Data</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">Peer-reviewed response and remission benchmarks,
                    session schedules, and long-term durability.</p>
            </a>
            <a href="/tms-therapy-side-effects-safety"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Patient Safety</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    TMS Side Effects &amp; FDA Safety Profile</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">What magnetic stimulation feels like, transient
                    scalp discomfort vs. rare risks, and screening.</p>
            </a>
            <a href="/dr-ritesh-amin"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Meet Your Physician</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    About Dr. Ritesh Amin, MD</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">ABPN board-certified psychiatrist double-trained in
                    neurology serving Central New Jersey.</p>
            </a>
            <a href="/psychiatrist-edison-nj"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Edison Clinic</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    Psychiatrist in Edison, NJ</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">Comprehensive psychiatric evaluations and
                    medication management at 35-37 Progress St, Suite AA5.</p>
            </a>
            <a href="/areas-we-serve/tms-therapy-edison-nj"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Edison TMS Hub</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    TMS Therapy in Edison, NJ</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">Outpatient FDA-cleared TMS and Deep TMS serving
                    Middlesex County with free parking.</p>
            </a>
            <a href="/areas-we-serve/tms-therapy-kendall-park-nj"
                class="group block rounded-2xl bg-white p-6 border border-gold/15 hover:border-gold shadow-sm transition-all">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold">Kendall Park TMS Hub</span>
                <h3
                    class="text-lg font-serif font-bold text-midnight mt-1 mb-2 group-hover:text-gold transition-colors">
                    TMS Therapy in Kendall Park, NJ</h3>
                <p class="text-xs text-gray-600 leading-relaxed m-0">Route 27 interventional psychiatry office serving
                    South Brunswick, Princeton, and Somerset County.</p>
            </a>
        </div>
    </div>
</section>

<!-- Closing CTA -->
<section class="closing-cta">
    <div class="container text-center reveal">
        <h2 class="section-title text-white">Take the First Step Toward Better Mental Health</h2>
        <p class="section-subtitle text-white/80 mb-8">You don't have to navigate this journey alone. Dr. Amin and our
            dedicated team are here to help you regain your life.</p>
        <div class="flex flex-wrap justify-center gap-4 mt-6">
            <a href="#consultation-form" class="btn btn-primary py-5 px-10 text-lg">Book Your TMS Consultation</a>
            <a href="tel:+17323791797" class="btn-call-solid py-5 px-10 text-lg">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>Call (732) 379-1797</span>
            </a>
        </div>
    </div>
</section>

<!-- Homepage Consultation Popup Modal -->
<div id="tmsConsultationPopup"
    class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-midnight/70 backdrop-blur-sm" role="dialog"
    aria-modal="true" aria-labelledby="tmsPopupTitle">
    <div
        class="relative w-full max-w-md max-h-[90vh] overflow-y-auto rounded-3xl bg-white shadow-2xl border border-gold/20 text-center">
        <div class="bg-midnight text-white px-7 pt-8 pb-7 relative">
            <button type="button" id="tmsPopupClose" aria-label="Close consultation popup"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <span
                class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-gold/20 text-gold-light border border-gold/30 mb-3">
                Edison &amp; Kendall Park, NJ
            </span>
            <h2 id="tmsPopupTitle" class="text-2xl sm:text-3xl font-serif font-bold text-white leading-snug mb-0">
                Book Your TMS Consultation Now
            </h2>
        </div>

        <div class="px-7 py-7 sm:px-8 sm:py-8">
            <div class="flex flex-col gap-3.5">
                <a href="#consultation-form" id="tmsPopupFormBtn"
                    class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-xl text-base font-bold text-white shadow-lg transition-all hover:-translate-y-0.5 cursor-pointer"
                    style="background:var(--color-gold);">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Open Consultation Form</span>
                </a>
                <a href="tel:+17323791797" id="tmsPopupCallBtn"
                    class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl text-base font-bold text-white bg-midnight shadow-md transition-all hover:-translate-y-0.5">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>Call (732) 379-1797</span>
                </a>
            </div>

            <button type="button" id="tmsPopupDismiss"
                class="mt-5 text-xs font-medium text-gray-500 hover:text-midnight underline cursor-pointer">
                No thanks, continue browsing
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    var popup = document.getElementById('tmsConsultationPopup');
    if (!popup) return;
    var storageKey = 'tmsPopupDismissed';
    var hasOpened = false;
    var formStarted = false;
    var heroForm = document.getElementById('consultation-form');
    if (heroForm) {
        heroForm.addEventListener('focusin', function () { formStarted = true; });
    }

    function showPopup(triggerSource) {
        if (hasOpened) return;
        try {
            if (sessionStorage.getItem(storageKey) === '1') return;
        } catch (e) {}
        // The form sits in the hero, so only hold back once the visitor has started using it.
        if (formStarted) return;
        hasOpened = true;
        popup.classList.remove('hidden');
        popup.classList.add('flex');
        document.body.style.overflow = 'hidden';
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'consultation_popup_shown', trigger: triggerSource });
    }

    function hidePopup(remember) {
        popup.classList.add('hidden');
        popup.classList.remove('flex');
        document.body.style.overflow = '';
        if (remember) {
            try { sessionStorage.setItem(storageKey, '1'); } catch (e) {}
        }
    }

    var timer = setTimeout(function () { showPopup('timer_6s'); }, 6000);

    document.addEventListener('mouseout', function (e) {
        if (!e.relatedTarget && e.clientY <= 8) {
            clearTimeout(timer);
            showPopup('exit_intent');
        }
    });

    document.getElementById('tmsPopupClose').addEventListener('click', function () { hidePopup(true); });
    document.getElementById('tmsPopupDismiss').addEventListener('click', function () { hidePopup(true); });

    document.getElementById('tmsPopupFormBtn').addEventListener('click', function (e) {
        e.preventDefault();
        hidePopup(true);
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'popup_form_cta_click' });
        var target = document.getElementById('consultation-form');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    document.getElementById('tmsPopupCallBtn').addEventListener('click', function () {
        hidePopup(true);
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'popup_call_cta_click' });
    });

    popup.addEventListener('click', function (e) {
        if (e.target === popup) hidePopup(true);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && popup.classList.contains('flex')) hidePopup(true);
    });
})();
</script>

<?php include 'footer.php'; ?>