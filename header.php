<?php
// Host-level protection: 301 redirect preview/staging domains (e.g. netlify.app or www) to canonical domain
$req_host = strtolower($_SERVER['HTTP_HOST'] ?? '');
if ($req_host !== '' && (strpos($req_host, 'netlify.app') !== false || strpos($req_host, 'www.drriteshamin.com') === 0)) {
    $req_target = $_SERVER['REQUEST_URI'] ?? '/';
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: https://drriteshamin.com' . $req_target);
    exit;
}

ob_start();
// Default values if not set before including header.php
$page_title = $page_title ?? 'Advanced TMS Therapy in NJ | Dr. Ritesh Amin';
$page_desc = $page_desc ?? $page_description ?? 'Dr. Ritesh Amin offers FDA-cleared TMS Therapy, Spravato, and psychiatric care in Edison, NJ. Drug-free relief for depression, OCD, and anxiety.';
$body_class = $body_class ?? 'bg-beige';
$extra_css = $extra_css ?? '';
$noindex = $noindex ?? false;
if (!empty($noindex) && !headers_sent()) {
    header('X-Robots-Tag: noindex, follow');
}
$page_type = $page_type ?? 'website';
$og_image = $og_image ?? (!empty($hero_image) && $hero_image[0] === '/' ? 'https://drriteshamin.com' . $hero_image : 'https://drriteshamin.com/assets/logo/Dr.-Ritesh-Amin-main.png');

// Dynamic canonical URL calculation
$request_uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$clean_uri = preg_replace('/\.php$/', '', $request_uri);
$clean_uri = preg_replace('/(^|\/)index$/', '$1', $clean_uri);
$canonical_url = $canonical_url ?? ('https://drriteshamin.com' . (strpos($clean_uri, '/') === 0 ? $clean_uri : '/' . $clean_uri));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_desc) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
    <?php if (!empty($noindex)): ?>
        <meta name="robots" content="noindex, follow">
    <?php else: ?>
        <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <?php endif; ?>
    <meta name="google-site-verification" content="9HecL4ym_tUaWhSbVauZyiMzwAtQX-ZT_fxwIyscC6k">

    <!-- Early Resource Hints & Preloads -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preload" as="style" href="/css/styles.css?v=20261214c">

    <script src="/js/consent.js?v=20261214"></script>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-57C58ZTR');</script>
    <!-- End Google Tag Manager -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-PQDM1NHFLF"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-PQDM1NHFLF');
    </script>
    <!-- End Google tag -->

    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('consent', window.ktConsent ? ktConsent.fbq() : 'revoke');
        fbq('init', '991689130319662');
        fbq('track', 'PageView');
    </script>
    <!-- End Meta Pixel Code -->

    <!-- Open Graph / Facebook -->
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="<?= htmlspecialchars($page_type) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_desc) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
    <meta property="og:site_name" content="Dr. Ritesh Amin, MD | Advanced TMS Therapy &amp; Psychiatry NJ">
    <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_desc) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>">

    <!-- Local SEO Geo Meta Tags -->
    <meta name="geo.region" content="US-NJ">
    <meta name="geo.placename" content="Edison, New Jersey">
    <meta name="geo.position" content="40.597565;-74.359202">
    <meta name="ICBM" content="40.597565, -74.359202">

    <!-- Medical & Clinic Schema (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Physician",
          "@id": "https://drriteshamin.com/#physician",
          "name": "Dr. Ritesh Amin, MD",
          "url": "https://drriteshamin.com/dr-ritesh-amin",
          "image": "https://drriteshamin.com/assets/images/dr-ritesh-hero.webp",
          "description": "ABPN board-certified psychiatrist specializing in FDA-cleared Transcranial Magnetic Stimulation (TMS), Spravato (Esketamine), Ketamine therapy, and comprehensive psychiatric & neuropsychiatric evaluations in Central New Jersey.",
          "telephone": "+1-732-379-1797",
          "medicalSpecialty": [
            "Psychiatry",
            "Neuropsychiatry",
            "Neuromodulation"
          ],
          "hasCredential": {
            "@type": "EducationalOccupationalCredential",
            "credentialCategory": "Board Certification",
            "name": "Diplomate, American Board of Psychiatry and Neurology (ABPN)"
          },
          "sameAs": [
            "https://tmslist.com/clinic/dr-ritesh-amin-kendall-park-nj/",
            "https://www.google.com/maps/search/?api=1&query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820",
            "https://www.google.com/maps/search/?api=1&query=Dr.+Ritesh+Amin+3086+NJ-27+%2310+Kendall+Park+NJ+08824"
          ],
          "worksFor": [
            { "@id": "https://drriteshamin.com/#clinic-edison" },
            { "@id": "https://drriteshamin.com/#clinic-kendall-park" }
          ]
        },
        {
          "@type": "MedicalClinic",
          "@id": "https://drriteshamin.com/#clinic",
          "name": "Dr. Ritesh Amin, MD - Advanced TMS Therapy & Psychiatry",
          "url": "https://drriteshamin.com",
          "logo": "https://drriteshamin.com/assets/logo/Dr.-Ritesh-Amin-main.png",
          "image": "https://drriteshamin.com/assets/logo/Dr.-Ritesh-Amin-main.png",
          "description": "ABPN board-certified psychiatry and neuromodulation practice offering FDA-cleared TMS Therapy, Spravato (Esketamine), and psychiatric care in Edison and Kendall Park, NJ.",
          "telephone": "+1-732-379-1797",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "35-37 Progress St, Suite AA5",
            "addressLocality": "Edison",
            "addressRegion": "NJ",
            "postalCode": "08820",
            "addressCountry": "US"
          },
          "subOrganization": [
            { "@id": "https://drriteshamin.com/#clinic-edison" },
            { "@id": "https://drriteshamin.com/#clinic-kendall-park" }
          ],
          "areaServed": [
            {"@type": "State", "name": "New Jersey"},
            {"@type": "AdministrativeArea", "name": "Middlesex County, NJ"},
            {"@type": "AdministrativeArea", "name": "Somerset County, NJ"},
            {"@type": "AdministrativeArea", "name": "Mercer County, NJ"},
            {"@type": "AdministrativeArea", "name": "Union County, NJ"}
          ],
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": 40.597565,
            "longitude": -74.359202
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
              "opens": "09:00",
              "closes": "17:00"
            }
          ],
          "medicalSpecialty": [
            "Psychiatry",
            "Neuropsychiatry",
            "Neuromodulation"
          ],
          "availableService": [
            {
              "@type": "MedicalProcedure",
              "name": "Transcranial Magnetic Stimulation (TMS) Therapy",
              "description": "FDA-cleared non-invasive brain stimulation for Major Depressive Disorder, Anxious Depression, and OCD, plus individualized physician-evaluated protocols."
            },
            {
              "@type": "MedicalProcedure",
              "name": "Spravato (Esketamine) Therapy",
              "description": "FDA-approved nasal spray for treatment-resistant depression administered in a certified REMS setting."
            },
            {
              "@type": "MedicalProcedure",
              "name": "Ketamine Infusion Therapy",
              "description": "Physician-supervised infusions evaluated for refractory depressive symptoms and mood disorders."
            }
          ],
          "priceRange": "$$",
          "isAcceptingNewPatients": true
        },
        {
          "@type": "MedicalClinic",
          "@id": "https://drriteshamin.com/#clinic-edison",
          "name": "Dr. Ritesh Amin, MD - Psychiatrist & TMS Therapy (Edison)",
          "url": "https://drriteshamin.com/areas-we-serve/tms-therapy-edison-nj",
          "telephone": "+1-732-379-1797",
          "medicalSpecialty": ["Psychiatry", "Neuromodulation"],
          "hasMap": "https://www.google.com/maps/search/?api=1&query=Dr.+Ritesh+Amin+Psychiatrist+35-37+Progress+St+Edison+NJ+08820",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "35-37 Progress St, Suite AA5",
            "addressLocality": "Edison",
            "addressRegion": "NJ",
            "postalCode": "08820",
            "addressCountry": "US"
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
              "opens": "09:00",
              "closes": "17:00"
            }
          ]
        },
        {
          "@type": "MedicalClinic",
          "@id": "https://drriteshamin.com/#clinic-kendall-park",
          "name": "Dr. Ritesh Amin, MD - Psychiatry, TMS & Neurological Evaluations (Kendall Park)",
          "url": "https://drriteshamin.com/areas-we-serve/tms-therapy-kendall-park-nj",
          "telephone": "+1-732-379-1797",
          "medicalSpecialty": ["Psychiatry", "Neuropsychiatry", "Neuromodulation"],
          "hasMap": "https://www.google.com/maps/search/?api=1&query=3086+NJ-27+%2310+Kendall+Park+NJ+08824",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "3086 NJ-27 #10",
            "addressLocality": "Kendall Park",
            "addressRegion": "NJ",
            "postalCode": "08824",
            "addressCountry": "US"
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
              "opens": "09:00",
              "closes": "17:00"
            }
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://drriteshamin.com/#website",
          "url": "https://drriteshamin.com",
          "name": "Dr. Ritesh Amin, MD",
          "description": "Board-Certified Psychiatry & FDA-Cleared TMS Therapy in Central New Jersey",
          "publisher": {
            "@id": "https://drriteshamin.com/#clinic"
          }
        }
      ]
    }
    </script>
    <?php if (!empty($page_schema_json)): ?>
        <script type="application/ld+json">
        <?= $page_schema_json ?>
        </script>
    <?php endif; ?>

    <!-- Google Fonts (Non-Render-Blocking) -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons&display=swap" rel="stylesheet" media="print"
        onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap"
            rel="stylesheet">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons&display=swap" rel="stylesheet">
    </noscript>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/Dr.-Ritesh-Amin-favicon.png">

    <!-- CSS -->
    <link rel="stylesheet" href="/css/styles.css?v=20261214c">

    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: { preflight: false },
            theme: {
                extend: {
                    colors: {
                        midnight: { DEFAULT: '#0b192c', light: '#162b47' },
                        gold: { DEFAULT: '#256fa8', light: '#5dadee' },
                        beige: { DEFAULT: '#ffffff', dark: '#f4f7fb' },
                        sage: { DEFAULT: '#E8F1F2', dark: '#D1E3E6' }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        /* ── Component classes powered by Tailwind @apply ── */
        .eyebrow {
            @apply block font-sans text-sm font-semibold uppercase tracking-[2px] text-gold mb-4;
        }
        .section-header        { @apply mb-16; }
        .section-header.center { @apply text-center max-w-[800px] mx-auto; }
        .section-title         { @apply text-[2.5rem] mb-4; }
        .section-subtitle      { @apply text-[1.1rem] max-w-[600px] mx-auto; }

        @media (max-width: 991px) {
            .section-title { font-size: 2.2rem; }
        }

        <?= $extra_css ?>
    </style>
    <?php if (!empty($extra_head))
        echo $extra_head; ?>
</head>

<body class="<?= htmlspecialchars($body_class) ?>">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-57C58ZTR" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <script>
                (function () {
                    var ticking = false;
                    function syncNav() {
                        ticking = false;
                        var nb = document.getElementById('navbar');
                        if (!nb) return;
                        var st = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
                        if (st > 15) nb.classList.add('scrolled');
                        else nb.classList.remove('scrolled');
                    }
                    window.addEventListener('scroll', function () {
                        if (!ticking) { ticking = true; window.requestAnimationFrame(syncNav); }
                    }, { passive: true });
                    document.addEventListener('DOMContentLoaded', syncNav);
                    syncNav();
                })();
        </script>
        <div class="container nav-container">
            <!-- Logo -->
            <a href="/" class="logo">
                <img src="/assets/logo/Dr.-Ritesh-Amin-main.webp" alt="Dr. Ritesh Amin" class="logo-main" width="660"
                    height="209">
                <img src="/assets/logo/Dr-Ritesh-Amin-white.webp" alt="Dr. Ritesh Amin" class="logo-white" width="660"
                    height="209">
            </a>

            <!-- Desktop nav links -->
            <div class="nav-links">
                <div class="dropdown">
                    <a href="#" class="nav-link dropbtn">
                        About
                        <svg class="drop-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </a>
                    <div class="dropdown-content">
                        <a href="/dr-ritesh-amin">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg></span>
                            <span class="dd-label">Dr. Ritesh Amin<span class="dd-label-sub">MD &middot; Psychiatry
                                    &amp; TMS</span></span>
                        </a>
                        <a href="/neurologist-kendall-park-nj/">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg></span>
                            <span class="dd-label">Kendall Park Psychiatry &amp; Neuro Care<span
                                    class="dd-label-sub">Dr. Ritesh Amin, MD · Mood &amp; brain care</span></span>
                        </a>
                        <a href="/dr-nalin-ranasinghe">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg></span>
                            <span class="dd-label">Dr. Nalin E. Ranasinghe<span class="dd-label-sub">MD &middot;
                                    Emergency &amp; General Medicine</span></span>
                        </a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="#" class="nav-link dropbtn">
                        Treatments
                        <svg class="drop-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </a>
                    <div class="mega-menu">
                        <!-- Feature Sidebar -->
                        <div class="mega-feature">
                            <span class="mega-feature-eyebrow">Our Treatments</span>
                            <h3 class="mega-feature-title">Advanced TMS<br>Therapy</h3>
                            <p class="mega-feature-desc">Non-invasive brain stimulation tailored by Dr. Amin for
                                neurological &amp; psychiatry conditions.</p>
                            <a href="/neurology-tms-therapy" class="mega-feature-cta">
                                Explore All →
                            </a>
                        </div>

                        <!-- Psychiatry Column -->
                        <div class="mega-column">
                            <div class="mega-col-header">
                                <span class="mega-col-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                    </svg>
                                </span>
                                <span class="mega-heading">Psychiatry TMS</span>
                            </div>
                            <a href="/psychiatry-tms-therapy" class="mega-link-overview">
                                Therapy Overview
                            </a>
                            <a href="/psychiatry/tms-for-major-depression">Major Depression</a>
                            <a href="/psychiatry/tms-for-treatment-resistant-depression">Treatment-Resistant</a>
                            <a href="/psychiatry/tms-for-generalized-anxiety">Generalized Anxiety</a>
                            <a href="/psychiatry/tms-for-ptsd">PTSD</a>
                            <a href="/psychiatry/tms-for-ocd">OCD</a>
                            <a href="/psychiatry/tms-for-panic-disorder">Panic Disorder</a>
                            <a href="/psychiatry/tms-for-bipolar-depression">Bipolar Depression</a>
                            <a href="/psychiatry/tms-for-adhd">ADHD</a>
                        </div>

                        <!-- Neurology Column -->
                        <div class="mega-column">
                            <div class="mega-col-header">
                                <span class="mega-col-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                                    </svg>
                                </span>
                                <span class="mega-heading">Neurology TMS</span>
                            </div>
                            <a href="/neurology-tms-therapy" class="mega-link-overview">
                                Therapy Overview
                            </a>
                            <a href="/neurology/tms-for-brain-injury-trauma">Brain Injury &amp; Trauma</a>
                            <a href="/neurology/tms-for-movement-disorders">Movement Disorders</a>
                            <a href="/neurology/tms-for-stroke-recovery">Stroke Recovery</a>
                            <a href="/neurology/tms-for-parkinsons-symptoms">Parkinson's Symptoms</a>
                            <a href="/neurology/tms-for-alzheimers-dementia">Alzheimer's &amp; Dementia</a>
                            <a href="/neurology/tms-for-migraine">Chronic Migraine</a>
                            <a href="/neurology/tms-for-neuropathic-pain">Neuropathic Pain</a>
                            <a href="/neurology/tms-for-fibromyalgia">Fibromyalgia</a>
                            <a href="/neurology/tms-for-huntingtons-disease">Huntington's Disease</a>
                            <a href="/neurology/tms-for-fibromuscular-dysplasia">Fibromuscular Dysplasia</a>
                        </div>

                        <!-- Other Treatments Column -->
                        <div class="mega-column">
                            <div class="mega-col-header">
                                <span class="mega-col-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    </svg>
                                </span>
                                <span class="mega-heading">Other Treatments</span>
                            </div>
                            <a href="/what-is-spravato" class="mega-treatment-card">
                                <span class="mega-treatment-title">Spravato (Esketamine)</span>
                                <span class="mega-treatment-desc">FDA-approved nasal spray for treatment-resistant
                                    depression.</span>
                            </a>
                            <a href="/what-is-ketamine-therapy" class="mega-treatment-card">
                                <span class="mega-treatment-title">Ketamine Therapy</span>
                                <span class="mega-treatment-desc">Rapid-relief IV infusions for severe depression &amp;
                                    mood disorders.</span>
                            </a>
                            <a href="/medical-management" class="mega-treatment-card">
                                <span class="mega-treatment-title">Medication Management</span>
                                <span class="mega-treatment-desc">Personalized psychiatric medication plans with ongoing
                                    monitoring.</span>
                            </a>
                            <a href="/treatment-resistant-depression-nj" class="mega-treatment-card">
                                <span class="mega-treatment-title">Treatment-Resistant Depression</span>
                                <span class="mega-treatment-desc">Next steps when antidepressants have not been
                                    enough.</span>
                            </a>
                            <a href="/psychiatric-evaluation-edison-nj" class="mega-treatment-card">
                                <span class="mega-treatment-title">Psychiatric Evaluation</span>
                                <span class="mega-treatment-desc">A thorough first visit in Edison or Kendall
                                    Park.</span>
                            </a>
                            <a href="/online-psychiatrist-nj" class="mega-treatment-card">
                                <span class="mega-treatment-title">Online Psychiatry</span>
                                <span class="mega-treatment-desc">Telehealth evaluations and follow-ups for NJ
                                    adults.</span>
                            </a>
                            <a href="/nad-plus" class="mega-treatment-card">
                                <span class="mega-treatment-title">NAD+ Therapy</span>
                                <span class="mega-treatment-desc">Physician-supervised infusions for cellular energy
                                    &amp; brain health.</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="#" class="nav-link dropbtn">
                        Resources
                        <svg class="drop-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </a>
                    <div class="dropdown-content">
                        <a href="/conditions">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="8" y1="6" x2="21" y2="6" />
                                    <line x1="8" y1="12" x2="21" y2="12" />
                                    <line x1="8" y1="18" x2="21" y2="18" />
                                    <circle cx="4" cy="6" r="1" />
                                    <circle cx="4" cy="12" r="1" />
                                    <circle cx="4" cy="18" r="1" />
                                </svg></span>
                            <span class="dd-label">Conditions We Treat<span class="dd-label-sub">Every condition, one
                                    page each</span></span>
                        </a>
                        <a href="/treatments">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="8" y1="6" x2="21" y2="6" />
                                    <line x1="8" y1="12" x2="21" y2="12" />
                                    <line x1="8" y1="18" x2="21" y2="18" />
                                    <circle cx="4" cy="6" r="1" />
                                    <circle cx="4" cy="12" r="1" />
                                    <circle cx="4" cy="18" r="1" />
                                </svg></span>
                            <span class="dd-label">Treatments We Offer<span class="dd-label-sub">TMS, Spravato, ketamine
                                    &amp; more</span></span>
                        </a>
                        <a href="/reviews">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon
                                        points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg></span>
                            <span class="dd-label">Patient Testimonials<span class="dd-label-sub">Real stories from our
                                    patients</span></span>
                        </a>
                        <a href="/faq">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                                    <line x1="12" y1="17" x2="12.01" y2="17" />
                                </svg></span>
                            <span class="dd-label">FAQs<span class="dd-label-sub">Common TMS questions
                                    answered</span></span>
                        </a>
                        <a href="/insurance">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" />
                                    <line x1="8" y1="2" x2="8" y2="6" />
                                    <line x1="3" y1="10" x2="21" y2="10" />
                                </svg></span>
                            <span class="dd-label">Insurance &amp; Financing<span class="dd-label-sub">Coverage &amp;
                                    payment options</span></span>
                        </a>
                        <a href="/blog/">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <line x1="16" y1="13" x2="8" y2="13" />
                                    <line x1="16" y1="17" x2="8" y2="17" />
                                </svg></span>
                            <span class="dd-label">Wellness Blog<span class="dd-label-sub">Mental health &amp; TMS
                                    insights</span></span>
                        </a>
                        <a href="/spravato-cost-insurance-nj">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <line x1="2" y1="10" x2="22" y2="10" />
                                </svg></span>
                            <span class="dd-label">Spravato Cost &amp; Insurance<span class="dd-label-sub">Coverage and
                                    prior authorization</span></span>
                        </a>
                        <a href="/tms-vs-spravato">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="3" x2="12" y2="21" />
                                    <path d="M5 7h14M5 7l-3 7h6zM19 7l-3 7h6z" />
                                </svg></span>
                            <span class="dd-label">TMS vs Spravato<span class="dd-label-sub">Compare the two
                                    options</span></span>
                        </a>
                        <a href="/spravato-vs-ketamine">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="3" x2="12" y2="21" />
                                    <path d="M5 7h14M5 7l-3 7h6zM19 7l-3 7h6z" />
                                </svg></span>
                            <span class="dd-label">Spravato vs Ketamine<span class="dd-label-sub">Nasal spray or
                                    infusion?</span></span>
                        </a>
                        <a href="/locations">
                            <span class="dd-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg></span>
                            <span class="dd-label">Locations<span class="dd-label-sub">Edison, Kendall Park &amp; nearby
                                    towns</span></span>
                        </a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="tel:+17323791797" class="nav-call-btn" aria-label="Call Dr. Ritesh Amin Clinic">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>(732) 379-1797</span>
                    </a>
                    <a href="/contact" class="btn btn-primary btn-sm nav-cta">Schedule a Consultation</a>
                </div>
            </div>

            <!-- Mobile hamburger -->
            <div class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-content">
            <div class="mobile-nav-links">
                <!-- About Accordion -->
                <div class="mobile-accordion">
                    <button class="mobile-link accordion-toggle">
                        About Us
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-panel">
                        <a href="/dr-ritesh-amin">Dr. Ritesh Amin</a>
                        <a href="/neurologist-kendall-park-nj/">Kendall Park Psychiatry &amp; Neuro Care</a>
                        <a href="/dr-nalin-ranasinghe">Dr. Nalin E. Ranasinghe</a>
                    </div>
                </div>

                <!-- Treatments Accordion -->
                <div class="mobile-accordion">
                    <button class="mobile-link accordion-toggle">
                        Treatments
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-panel">
                        <div class="mobile-sub-group">
                            <span class="sub-group-title">Psychiatry TMS</span>
                            <a href="/psychiatry-tms-therapy">Therapy Overview</a>
                            <a href="/psychiatry/tms-for-major-depression">Major Depression</a>
                            <a href="/psychiatry/tms-for-treatment-resistant-depression">Treatment-Resistant</a>
                            <a href="/psychiatry/tms-for-generalized-anxiety">Generalized Anxiety</a>
                            <a href="/psychiatry/tms-for-ptsd">PTSD</a>
                            <a href="/psychiatry/tms-for-ocd">OCD</a>
                            <a href="/psychiatry/tms-for-panic-disorder">Panic Disorder</a>
                            <a href="/psychiatry/tms-for-bipolar-depression">Bipolar Depression</a>
                            <a href="/psychiatry/tms-for-adhd">ADHD</a>
                        </div>
                        <div class="mobile-sub-group">
                            <span class="sub-group-title">Neurology TMS</span>
                            <a href="/neurology-tms-therapy">Therapy Overview</a>
                            <a href="/neurology/tms-for-brain-injury-trauma">Traumatic Brain Injury</a>
                            <a href="/neurology/tms-for-movement-disorders">Movement Disorders</a>
                            <a href="/neurology/tms-for-stroke-recovery">Stroke Recovery</a>
                            <a href="/neurology/tms-for-parkinsons-symptoms">Parkinson's Symptoms</a>
                            <a href="/neurology/tms-for-alzheimers-dementia">Alzheimer's & Dementia</a>
                            <a href="/neurology/tms-for-migraine">Chronic Migraine</a>
                            <a href="/neurology/tms-for-neuropathic-pain">Neuropathic Pain</a>
                            <a href="/neurology/tms-for-fibromyalgia">Fibromyalgia</a>
                            <a href="/neurology/tms-for-huntingtons-disease">Huntington's Disease</a>
                            <a href="/neurology/tms-for-fibromuscular-dysplasia">Fibromuscular Dysplasia</a>
                        </div>
                        <div class="mobile-sub-group">
                            <span class="sub-group-title">Innovative Treatments</span>
                            <a href="/what-is-spravato">Spravato (Esketamine)</a>
                            <a href="/what-is-ketamine-therapy">Ketamine Therapy</a>
                            <a href="/medical-management">Medication Management</a>
                            <a href="/treatment-resistant-depression-nj">Treatment-Resistant Depression</a>
                            <a href="/psychiatric-evaluation-edison-nj">Psychiatric Evaluation</a>
                            <a href="/online-psychiatrist-nj">Online Psychiatry</a>
                            <a href="/nad-plus">NAD+ Therapy</a>
                        </div>
                    </div>
                </div>

                <!-- Resources Accordion -->
                <div class="mobile-accordion">
                    <button class="mobile-link accordion-toggle">
                        Resources
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-panel">
                        <a href="/conditions">Conditions We Treat</a>
                        <a href="/treatments">Treatments We Offer</a>
                        <a href="/reviews">Patient Testimonials</a>
                        <a href="/faq">Patient FAQs</a>
                        <a href="/insurance">Insurance & Financing</a>
                        <a href="/blog/">Wellness Blog</a>
                        <a href="/spravato-cost-insurance-nj">Spravato Cost &amp; Insurance</a>
                        <a href="/tms-vs-spravato">TMS vs Spravato</a>
                        <a href="/spravato-vs-ketamine">Spravato vs Ketamine</a>
                        <a href="/locations">Locations</a>
                    </div>
                </div>

                <a href="/contact" class="mobile-link">Contact</a>
            </div>

            <div class="mobile-nav-cta flex flex-col gap-3">
                <a href="/contact" class="btn btn-primary w-full">Verify Insurance &amp; Book Consultation</a>
                <a href="tel:+17323791797" class="btn-call-solid w-full py-3.5 px-6">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <span>Call (732) 379-1797</span>
                </a>
            </div>
        </div>
    </div>