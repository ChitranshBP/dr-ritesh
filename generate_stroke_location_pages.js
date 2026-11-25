const fs = require('fs');
const path = require('path');

const cities = [
  {
    name: 'Kendall Park',
    slug: 'kendall-park',
    county: 'Middlesex County',
    zip: '08824',
    locationNote: "Home to Dr. Amin's dedicated medical suite at 3086 Route 27 #10.",
    travelDetails: "Located right in town on Route 27 (Lincoln Highway). Patients living in Kendall Park can attend daily 20-minute sessions with zero highway commute, ground-level entry, and effortless parking directly outside our facility.",
    nearbyRoads: 'Route 27, Henderson Rd, Finnegans Ln, Stillwell Rd',
    proximity: 'In-Town Clinic Location (0-3 mins)'
  },
  {
    name: 'Monmouth Junction',
    slug: 'monmouth-junction',
    county: 'Middlesex County',
    zip: '08852',
    locationNote: 'Directly adjacent to Kendall Park within South Brunswick Township.',
    travelDetails: "An easy 5 to 7 minute drive via Ridge Road or Stouts Lane straight to Route 27. Monmouth Junction patients can also conveniently access our Edison neuromodulation center via Route 1 North.",
    nearbyRoads: 'Ridge Rd, Stouts Ln, Route 1, New Rd',
    proximity: 'Approx. 3 miles (5-7 mins)'
  },
  {
    name: 'Franklin Park',
    slug: 'franklin-park',
    county: 'Somerset County',
    zip: '08823',
    locationNote: 'Directly bordering South Brunswick along the shared Route 27 corridor.',
    travelDetails: "Just 3 to 5 minutes traveling south along Route 27 or via Claremont Road and South Middlebush Road. Franklin Park stroke survivors and families enjoy seamless, local neighborhood access.",
    nearbyRoads: 'Route 27, Claremont Rd, South Middlebush Rd, Bennetts Ln',
    proximity: 'Approx. 2 miles (3-5 mins)'
  },
  {
    name: 'North Brunswick',
    slug: 'north-brunswick',
    county: 'Middlesex County',
    zip: '08902',
    locationNote: 'Bordering South Brunswick to the northeast in Middlesex County.',
    travelDetails: "A quick 8 to 10 minute drive south on Route 27 (Lincoln Hwy) or via Route 130 and Route 1. Direct access makes daily 20-minute TMS treatments convenient for patients and working caregivers.",
    nearbyRoads: 'Route 1, Route 130, Georges Rd, Cozzens Ln',
    proximity: 'Approx. 4-5 miles (8-10 mins)'
  },
  {
    name: 'South Brunswick',
    slug: 'south-brunswick',
    county: 'Middlesex County',
    zip: '08852',
    locationNote: 'Centrally encompassing Kendall Park, Monmouth Junction, and Dayton.',
    travelDetails: "Dr. Amin's Kendall Park practice is located directly within South Brunswick on Route 27. Reachable in 2 to 8 minutes from any South Brunswick neighborhood via Route 522, Kingston Lane, or Route 1.",
    nearbyRoads: 'Route 522, Route 27, Kingston Ln, Major Rd',
    proximity: 'Local Township (2-8 mins)'
  },
  {
    name: 'Princeton',
    slug: 'princeton',
    county: 'Mercer County',
    zip: '08540',
    locationNote: 'Prestigious Mercer County community located just minutes south.',
    travelDetails: "A scenic and direct 12 to 15 minute drive northeast along Route 27 (Nassau Street) or via Route 206 and River Road. Provides Princeton residents with university-grade neuromodulation in a quiet outpatient clinic.",
    nearbyRoads: 'Route 27 (Nassau St), Route 206, Alexander St, River Rd',
    proximity: 'Approx. 7 miles (12-15 mins)'
  },
  {
    name: 'Princeton Junction',
    slug: 'princeton-junction',
    county: 'Mercer County',
    zip: '08550',
    locationNote: 'West Windsor community centered around the regional transit corridor.',
    travelDetails: "Just 12 to 15 minutes via Clarksville Road, Plainsboro Road, and Route 1 North to Route 27. Caregivers appreciate our flexible morning and late-afternoon appointment times.",
    nearbyRoads: 'Alexander Rd, Clarksville Rd, Route 1, Princeton-Hightstown Rd',
    proximity: 'Approx. 6-7 miles (12-15 mins)'
  },
  {
    name: 'Plainsboro',
    slug: 'plainsboro',
    county: 'Middlesex County',
    zip: '08536',
    locationNote: 'Neighboring community home to major medical and research hubs.',
    travelDetails: "A quick 8 to 10 minute drive via Plainsboro Road, Scudders Mill Road, or Dey Road connecting directly to Route 1 and Route 27. Ideal for stroke patients seeking specialized outpatient therapy.",
    nearbyRoads: 'Plainsboro Rd, Scudders Mill Rd, Dey Rd, Route 1',
    proximity: 'Approx. 5 miles (8-10 mins)'
  },
  {
    name: 'Dayton',
    slug: 'dayton',
    county: 'Middlesex County',
    zip: '08810',
    locationNote: 'Historic South Brunswick community east of Route 130.',
    travelDetails: "A brief 5 to 8 minute trip west along Georges Road or Ridge Road directly across to Route 27. Smooth, quiet local driving with zero highway congestion.",
    nearbyRoads: 'Georges Rd, Route 130, Culver Rd, Ridge Rd',
    proximity: 'Approx. 3-4 miles (5-8 mins)'
  },
  {
    name: 'Kingston',
    slug: 'kingston',
    county: 'Middlesex / Somerset County',
    zip: '08528',
    locationNote: 'Historic village nestled right at the South Brunswick border.',
    travelDetails: "Only 3 to 5 minutes north on Route 27 (Lincoln Highway). Direct proximity makes daily continuous TMS rehabilitation comfortable, swift, and stress-free.",
    nearbyRoads: 'Route 27, Laurel Ave, Heathcote Rd, D&R Canal corridor',
    proximity: 'Approx. 2 miles (3-5 mins)'
  },
  {
    name: 'Rocky Hill',
    slug: 'rocky-hill',
    county: 'Somerset County',
    zip: '08553',
    locationNote: 'Scenic Somerset County borough alongside the Millstone River.',
    travelDetails: "Approximately 8 to 10 minutes east via Route 518 (Washington Street) straight across to Route 27. Convenient and peaceful transit for Rocky Hill and Montgomery families.",
    nearbyRoads: 'Route 518, Canal Rd, Route 206, Montgomery Rd',
    proximity: 'Approx. 4-5 miles (8-10 mins)'
  },
  {
    name: 'Milltown',
    slug: 'milltown',
    county: 'Middlesex County',
    zip: '08850',
    locationNote: 'Close-knit Middlesex County borough near East Brunswick.',
    travelDetails: "A convenient 12 to 15 minute drive via Ryders Lane or Main Street connecting to Route 1 and Route 130. Easily accessible to both our Kendall Park and Edison facilities.",
    nearbyRoads: 'Main St, Ryders Ln, Washington Ave, Route 1',
    proximity: 'Approx. 7-8 miles (12-15 mins)'
  },
  {
    name: 'East Brunswick',
    slug: 'east-brunswick',
    county: 'Middlesex County',
    zip: '08816',
    locationNote: 'Prominent suburban township in central Middlesex County.',
    travelDetails: "Roughly 15 to 18 minutes via Route 18 and Route 1, or west along Cranbury Road to Route 27. Offers East Brunswick families specialized non-invasive brain therapy close to home.",
    nearbyRoads: 'Route 18, Cranbury Rd, Ryders Ln, NJ Turnpike Exit 9',
    proximity: 'Approx. 8-10 miles (15-18 mins)'
  },
  {
    name: 'Somerset',
    slug: 'somerset',
    county: 'Somerset County',
    zip: '08873',
    locationNote: 'Major residential and healthcare section of Franklin Township.',
    travelDetails: "About 10 to 12 minutes south via South Middlebush Road, Cedar Grove Lane, or Easton Avenue down to Route 27. Patients value Dr. Amin's physician-led, compassionate clinical oversight.",
    nearbyRoads: 'Easton Ave, Cedar Grove Ln, Amwell Rd, South Middlebush Rd',
    proximity: 'Approx. 5-7 miles (10-12 mins)'
  },
  {
    name: 'New Brunswick',
    slug: 'new-brunswick',
    county: 'Middlesex County',
    zip: '08901',
    locationNote: 'Central New Jersey’s premier medical, research, and university hub.',
    travelDetails: "An easy 10 to 12 minute drive south on Route 27 (French Street / Somerset Street) or down Route 1 South. Ideal for stroke patients transitioning from hospital acute care to outpatient rehabilitation.",
    nearbyRoads: 'Route 27, Route 18, Route 1, Easton Ave',
    proximity: 'Approx. 6 miles (10-12 mins)'
  }
];

function generatePageContent(city) {
  // Build dropdown options for all 15 cities
  const dropdownOptions = cities.map(c => {
    const isCurrent = c.slug === city.slug;
    return `                        <option value="/neurology/tms-for-stroke-recovery-${c.slug}-nj.php"${isCurrent ? ' selected' : ''}>TMS for Stroke Recovery in ${c.name}, NJ${isCurrent ? ' (Current Page)' : ''}</option>`;
  }).join('\n');

  // Build grid links for the other 14 cities + current highlighted
  const gridLinks = cities.map(c => {
    const isCurrent = c.slug === city.slug;
    return `            <a href="/neurology/tms-for-stroke-recovery-${c.slug}-nj.php" class="loc-card ${isCurrent ? 'border-gold bg-gold/5 shadow-md' : 'border-gray-200 bg-white hover:border-gold hover:shadow-lg'} p-4 rounded-xl border transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg ${isCurrent ? 'bg-gold text-white' : 'bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white'} flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm ${isCurrent ? 'text-gold-dark font-bold' : 'text-midnight group-hover:text-gold'} transition-colors">TMS for Stroke Recovery in ${c.name}</span>
                        <span class="block text-xs text-gray-500">${c.county} &middot; ${c.proximity}</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>`;
  }).join('\n');

  return `<?php
$page_title = 'TMS for Stroke Recovery in ${city.name}, NJ | Dr. Ritesh Amin';
$page_desc  = 'FDA-cleared TMS therapy for stroke recovery in ${city.name}, NJ (${city.county}). Restoring motor control, speech aphasia, and mood with Dr. Ritesh Amin. Call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$extra_css  = '    .section-header.center { margin-bottom: 3rem; }
    .section-header .section-subtitle { margin-bottom: 0; }
    .bi-faq-header { background: none; border: 0; appearance: none; -webkit-appearance: none; font: inherit; color: inherit; }
    .bihero { position: relative; padding: 10rem 0 5rem; background: var(--color-midnight); overflow: hidden; }
    .bihero::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(37,111,168,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none; }
    .bihero::after { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--color-gold) 22%, var(--color-gold-light) 50%, var(--color-gold) 78%, transparent 100%); }
    .bihero-orb-1 { position: absolute; top: -30%; right: -8%; width: 550px; height: 550px; background: radial-gradient(circle, rgba(37,111,168,0.16) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bihero-orb-2 { position: absolute; bottom: -35%; left: -6%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37,111,168,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bi-condition { scroll-margin-top: 6.5rem; position: relative; padding: 5rem 0; }
    .bi-condition h2 { font-family: var(--font-serif); font-size: clamp(1.75rem, 3.2vw, 2.5rem); font-weight: 600; color: var(--color-midnight); margin-bottom: 1rem; line-height: 1.25; }
    .bi-condition .bi-condition-lead { font-size: 1.1rem; line-height: 1.7; color: var(--color-midnight-light); max-width: 650px; margin: 0 auto 3rem; }
    .bi-condition p { font-size: 0.95rem; line-height: 1.8; color: var(--color-text-light); margin-bottom: 1.25rem; }
    .bi-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 0; align-items: stretch; }
    .bi-card { background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; padding: 1.5rem; transition: all 0.3s ease; }
    .bi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(11,25,44,0.05); border-color: rgba(37,111,168,0.18); }
    .bi-card-icon { width: 2.75rem; height: 2.75rem; background: rgba(37,111,168,0.07); border: 1px solid rgba(37,111,168,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--color-gold); margin-bottom: 0.85rem; }
    .bi-card-icon svg { width: 1.15rem; height: 1.15rem; }
    .bi-card h4 { font-family: var(--font-sans); font-size: 0.92rem; font-weight: 700; color: var(--color-midnight); margin: 0 0 0.35rem; }
    .bi-card p { font-size: 0.82rem; line-height: 1.6; color: var(--color-text-light); margin: 0; }
    .bi-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; align-items: stretch; }
    .bi-stat { text-align: center; padding: 2rem 1rem; background: #fff; border: 1px solid rgba(37,111,168,0.08); border-radius: 1rem; transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center; min-height: 9rem; }
    .bi-stat:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(11,25,44,0.05); }
    .bi-stat-num { font-family: var(--font-serif); font-size: clamp(1.6rem, 2.4vw, 2.5rem); font-weight: 700; color: var(--color-gold); line-height: 1.1; margin-bottom: 0.6rem; white-space: nowrap; }
    .bi-stat-label { font-family: var(--font-sans); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-light); }
    .bi-how-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin: 3.5rem 0 0; align-items: stretch; }
    .bi-how-step { background: var(--color-midnight); border-radius: 1rem; padding: 2rem; position: relative; overflow: hidden; }
    .bi-how-step::before { content: ""; position: absolute; top: 0; left: 1.5rem; right: 1.5rem; height: 2px; background: linear-gradient(90deg, var(--color-gold), transparent); border-radius: 1px; }
    .bi-how-num { font-family: var(--font-serif); font-size: 2rem; font-weight: 700; color: rgba(93,173,238,0.45); margin-bottom: 0.75rem; line-height: 1; }
    .bi-how-step h4 { font-family: var(--font-sans); font-size: 1rem; font-weight: 700; color: #fff; margin: 0 0 0.5rem; }
    .bi-how-step p { font-size: 0.85rem; line-height: 1.6; color: rgba(255,255,255,0.55); margin: 0; }
    .bi-callout { background: rgba(37,111,168,0.04); border-left: 3px solid var(--color-gold); padding: 1.25rem 1.5rem; border-radius: 0 14px 14px 0; margin: 1.75rem 0 0; }
    .bi-callout p { color: var(--color-midnight); font-weight: 500; margin: 0 !important; font-size: 0.95rem; }
    .bi-split { display: grid; grid-template-columns: 1fr 1fr; gap: 3.5rem; align-items: start; }
    .bi-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 0; background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(11,25,44,0.05); }
    .bi-table th { background: var(--color-midnight); color: white; font-weight: 500; text-align: left; padding: 1.1rem 1.5rem; font-size: 0.9rem; text-transform: uppercase; vertical-align: middle; letter-spacing: 0.04em; }
    .bi-table td { padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(11,25,44,0.05); color: var(--color-text); vertical-align: top; }
    .bi-table tr:last-child td { border-bottom: none; }
    .bi-table td:first-child { font-weight: 600; color: var(--color-midnight); width: 35%; }
    .bi-image-wrapper { position: relative; border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(11,25,44,0.1); }
    .bi-image-wrapper img { width: 100%; height: auto; display: block; transition: transform 0.7s ease; }
    .bi-image-wrapper:hover img { transform: scale(1.05); }
    .bi-cta-card { background: var(--color-midnight); border-radius: 2rem; padding: 3.5rem; position: relative; overflow: hidden; display: grid; grid-template-columns: 1fr auto; gap: 3rem; align-items: center; }
    .bi-cta-card::before { content: ""; position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(37,111,168,0.18) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
    .bi-cta-card::after { content: ""; position: absolute; top: 0; left: 2rem; right: 2rem; height: 2px; background: linear-gradient(90deg, var(--color-gold), var(--color-gold-light), transparent); border-radius: 1px; }
    .local-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(212,175,55,0.12); color: var(--color-gold); border: 1px solid rgba(212,175,55,0.3); border-radius: 9999px; padding: 0.35rem 1rem; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 1rem; }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-cards-grid { grid-template-columns: repeat(2, 1fr); } .bi-how-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bi-how-grid { margin-top: 2.5rem; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; } .bi-stat-num { font-size: 2rem; } .bi-cta-card { grid-template-columns: 1fr; padding: 2rem; text-align: center; } .bi-condition h2 { font-size: 1.75rem; } }
';
include __DIR__ . '/../header.php';
?>

<!-- Breadcrumbs -->
<div class="bg-midnight border-b border-white/10 py-3">
    <div class="container mx-auto px-4 max-w-6xl">
        <nav class="flex items-center text-xs text-white/60 gap-2 flex-wrap" aria-label="Breadcrumb">
            <a href="/" class="hover:text-gold transition-colors">Home</a>
            <span>&rsaquo;</span>
            <a href="/neurology-tms-therapy.php" class="hover:text-gold transition-colors">Neurology TMS</a>
            <span>&rsaquo;</span>
            <a href="/neurology/tms-for-stroke-recovery.php" class="hover:text-gold transition-colors">TMS for Stroke Recovery</a>
            <span>&rsaquo;</span>
            <span class="text-gold font-medium">${city.name}, NJ</span>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <div class="local-badge">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Serving ${city.name}, NJ &middot; ${city.county}</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">TMS for Stroke Recovery in <span class="text-gold-light">${city.name}, NJ</span></h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/75 max-w-2xl mx-auto leading-relaxed">
                Breaking through the post-stroke plateau. Board-certified physician <a href="/dr-ritesh-amin.php" class="text-gold hover:underline">Dr. Ritesh Amin</a> delivers advanced, non-invasive Transcranial Magnetic Stimulation (TMS) to restore motor weakness, speech aphasia, and emotional health for stroke survivors in ${city.name} and surrounding communities.
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="/contact.php" class="btn btn-primary shadow-lg shadow-gold/20">Schedule Stroke Evaluation</a>
                <a href="tel:+17323791797" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all">Call (732) 379-1797</a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>FDA-Cleared Technology</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Dual-Site Cortical Protocols</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>${city.proximity}</span>
            </div>
        </div>
    </div>
</section>

<!-- Stats Row -->
<section class="py-12 md:py-16 bg-beige-dark" id="stats">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
            <div class="bi-stat"><div class="bi-stat-num">795K</div><div class="bi-stat-label">Strokes Annually in US</div></div>
            <div class="bi-stat"><div class="bi-stat-num">2-3x</div><div class="bi-stat-label">Faster Motor Gains with TMS</div></div>
            <div class="bi-stat"><div class="bi-stat-num">FDA</div><div class="bi-stat-label">Cleared Neuromodulation</div></div>
            <div class="bi-stat"><div class="bi-stat-num">0</div><div class="bi-stat-label">Systemic Drug Side Effects</div></div>
        </div>
    </div>
</section>

<!-- Local Introduction -->
<div class="bi-condition" id="local-stroke-care">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Specialized Neuro-Rehabilitation</span>
            <h2>Advancing Stroke Recovery for ${city.name} Residents</h2>
            <p class="bi-condition-lead mx-auto">
                When traditional physical, occupational, and speech therapy hit a stubborn plateau, TMS reopens the neuroplastic window to reactivate dormant brain tissue.
            </p>
        </div>
        <div class="bi-split reveal" style="grid-template-columns: 1.15fr 0.85fr; align-items: center;">
            <div>
                <p>
                    Following an ischemic or hemorrhagic stroke, brain cells in the central core of the infarction are permanently lost. However, the surrounding rim of tissue&mdash;known as the <strong>ischemic penumbra</strong>&mdash;remains structurally intact but functionally suppressed. For stroke survivors in ${city.name}, NJ, our specialized <a href="/neurology/tms-for-stroke-recovery.php" class="text-gold underline font-semibold">TMS for stroke recovery</a> protocol focuses on revitalizing these hibernating neural pathways.
                </p>
                <p>
                    A major roadblock in conventional stroke rehabilitation is <em>interhemispheric inhibition</em>: the undamaged, healthy hemisphere often becomes hyperactive and pathologically suppresses the injured hemisphere. Dr. Amin uses a precision dual-site protocol: gentle inhibitory TMS calms the overactive healthy hemisphere while excitatory magnetic pulses awaken the recovering hemisphere.
                </p>
                <div class="bi-callout">
                    <p>
                        <strong>Local Access for ${city.name}:</strong> ${city.locationNote} ${city.travelDetails}
                    </p>
                </div>
            </div>
            <div class="bi-image-wrapper">
                <img src="/assets/neurology-tms/stroke.png" alt="Brain mapping penumbra target for stroke recovery in ${city.name} NJ">
            </div>
        </div>
    </div>
</div>

<!-- Four Deficits Treated -->
<div class="bi-condition bg-beige-dark" id="deficits">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Comprehensive Neurological Care</span>
            <h2>Post-Stroke Deficits Addressed with TMS</h2>
            <p class="bi-condition-lead mx-auto">Targeting the four most debilitating functional impairments that prevent stroke survivors from reclaiming their independence.</p>
        </div>
        <div class="bi-cards-grid reveal">
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/></svg>
                </div>
                <h4>Motor Weakness &amp; Hemiparesis</h4>
                <p>Re-establishing corticospinal motor connections to improve grip strength, hand dexterity, arm reaching, and gait stability in paralyzed or weakened limbs.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                </div>
                <h4>Post-Stroke Aphasia &amp; Speech</h4>
                <p>Stimulating speech production (Broca's area) and language comprehension (Wernicke's area) while silencing right-hemisphere compensatory interference.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <h4>Post-Stroke Depression (PSD)</h4>
                <p>Affecting up to one-third of survivors. TMS is <a href="/psychiatry/tms-for-major-depression.php" class="text-gold underline">FDA-cleared for depression</a>, lifting mood, emotional flatlining, and fatigue without drug interactions.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <h4>Spasticity &amp; Muscle Rigidity</h4>
                <p>By dampening hyperactive contralateral motor thresholds, TMS softens hypertonic muscular contractions and eases painful involuntary flexor spasms.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h4>Cognitive Slowing &amp; Brain Fog</h4>
                <p>Enhancing prefrontal blood flow and metabolic processing to sharpen working memory, executive function, and mental processing speed.</p>
            </div>
            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h4>Synergy with PT / OT / Speech</h4>
                <p>TMS primes the motor and linguistic cortex, creating a 45-to-90-minute window of heightened neuroplasticity where physical therapy yields peak gains.</p>
            </div>
        </div>
    </div>
</div>

<!-- Three-Step Treatment Protocol -->
<div class="bi-condition" id="protocol">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Physician-Guided Process</span>
            <h2>Our 3-Phase Stroke Recovery Protocol</h2>
            <p class="bi-condition-lead mx-auto">Each treatment course is personalized to your stroke location, deficit profile, and time elapsed since stroke onset.</p>
        </div>
        <div class="bi-how-grid reveal">
            <div class="bi-how-step">
                <div class="bi-how-num">01</div>
                <h4>Cortical Excitability Mapping</h4>
                <p>Dr. Amin performs precise magnetic mapping of your bilateral motor and speech cortices to locate residual corticospinal pathways and establish baseline motor thresholds.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">02</div>
                <h4>Dual-Hemisphere Stimulation</h4>
                <p>Daily 20-minute outpatient sessions applying high-frequency excitatory TMS to the injured hemisphere and low-frequency inhibitory TMS to the uninjured side.</p>
            </div>
            <div class="bi-how-step">
                <div class="bi-how-num">03</div>
                <h4>Rehabilitation Integration</h4>
                <p>Patients follow their TMS session with targeted physical, occupational, or speech therapy exercises, capitalizing on heightened neuroplasticity to lock in functional gains.</p>
            </div>
        </div>

        <div class="reveal mt-12">
            <table class="bi-table">
                <thead>
                    <tr><th>Stroke Deficit</th><th>TMS Neuromodulation Approach</th><th>Target Clinical Outcome</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Upper Limb Hemiplegia</td>
                        <td>10Hz Excitatory over ipsilesional M1 cortex</td>
                        <td>Grip release, finger extension, and arm reach</td>
                    </tr>
                    <tr>
                        <td>Lower Limb &amp; Gait Instability</td>
                        <td>Intermittent Theta Burst (iTBS) over leg motor strip</td>
                        <td>Walking cadence, foot clearance, and balance</td>
                    </tr>
                    <tr>
                        <td>Expressive (Broca\'s) Aphasia</td>
                        <td>Inhibitory 1Hz to right IFG + Left speech activation</td>
                        <td>Word retrieval, verbal naming, and fluency</td>
                    </tr>
                    <tr>
                        <td>Post-Stroke Depression</td>
                        <td>High-Frequency left DLPFC stimulation</td>
                        <td>Mood stabilization, mental stamina, and sleep</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Local Directions & Access for City -->
<section class="py-14 md:py-20 bg-beige-dark" id="directions">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10">
            <span class="eyebrow text-gold">Accessible Regional Care</span>
            <h2 class="section-title text-midnight font-serif font-bold">Convenient Travel from ${city.name}, NJ</h2>
            <p class="section-subtitle">Comfortable, accessible outpatient treatment designed for stroke survivors and their caregivers.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center reveal">
            <div class="bg-white p-8 rounded-2xl border border-gold/15 shadow-sm space-y-4">
                <h3 class="text-2xl font-serif font-bold text-midnight mb-2">Visiting Our Practice from ${city.name}</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Stroke recovery requires consistent daily attendance over several weeks. That is why choosing an easily accessible, dedicated private clinic without confusing hospital parking garages is critical for patients and caregivers.
                </p>
                <div class="space-y-3 pt-2">
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></span>
                        <div class="text-sm text-gray-700"><strong>Travel Time:</strong> ${city.proximity}</div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg></span>
                        <div class="text-sm text-gray-700"><strong>Key Access Routes:</strong> ${city.nearbyRoads}</div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0 mt-0.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                        <div class="text-sm text-gray-700"><strong>Accessibility:</strong> Ground-level entrance, ADA wheelchair accessible ramp, and reserved handicap parking directly in front of the door.</div>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex flex-wrap gap-4">
                    <a href="/contact.php" class="btn btn-primary text-sm py-3 px-6">Get Directions &amp; Contact Info</a>
                    <a href="tel:+17323791797" class="btn btn-ghost text-sm py-3 px-6">Call (732) 379-1797</a>
                </div>
            </div>
            <div class="bi-image-wrapper shadow-lg">
                <img src="/assets/neurology-tms/motor-recovery.png" alt="Patient undergoing motor rehabilitation with TMS in ${city.name} NJ area">
            </div>
        </div>
    </div>
</section>

<!-- About Doctor Section -->
<section class="py-14 md:py-20 bg-midnight" id="about-doctor">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <div class="lg:w-5/12 reveal shrink-0">
                <div class="relative rounded-3xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-white/10 p-2 bg-[#0d1a2d]">
                    <img src="/assets/images/dr-ritesh-hero.webp" alt="Dr. Ritesh Amin" class="w-full h-auto aspect-[4/5] object-cover rounded-2xl">
                </div>
            </div>
            <div class="lg:w-7/12 reveal delay-1">
                <span class="text-gold font-bold tracking-[2px] uppercase text-sm mb-4 block">Leading Neuromodulation Specialist</span>
                <h2 class="text-[2rem] md:text-[2.5rem] leading-tight font-serif font-bold mb-6 text-white">Meet Dr. Ritesh Amin, MD</h2>
                <h3 class="text-xl text-[#c1d9f8] mb-8 font-light border-b border-white/10 pb-6">Board Certified Physician &amp; Neuromodulation Director</h3>
                <p class="text-lg text-white/80 leading-relaxed mb-6">
                    With more than 15 years of clinical leadership in New Jersey, Dr. Ritesh Amin applies evidence-based, customized TMS protocols to assist stroke survivors in ${city.name} and surrounding communities in recovering lost motor function, restoring speech fluency, and overcoming post-stroke depression.
                </p>
                <div class="flex flex-wrap gap-4 items-center">
                    <a href="/dr-ritesh-amin.php" class="inline-flex items-center text-gold font-semibold hover:text-white transition-colors gap-2">Read Full Physician Biography <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Partial -->
<?php include dirname(__DIR__) . '/_reviews-partial.php'; ?>

<!-- FAQ Section -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow">Patient &amp; Caregiver Guidance</span>
            <h2 class="section-title text-midnight font-serif font-bold">Frequently Asked Questions for ${city.name} Patients</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">How does TMS help stroke recovery if it occurred months or years ago?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        Even in chronic stroke cases where recovery has plateaued, dormant penumbral neurons retain residual synaptic connectivity. TMS delivers high-intensity pulsed magnetic fields that induce long-term potentiation (LTP), helping the brain re-route motor and language signals around the stroke lesion.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">How frequently do ${city.name} patients attend TMS sessions?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        A typical stroke neuromodulation protocol consists of daily 20-minute outpatient sessions, 5 days per week, over a 4 to 6 week period. Because our Kendall Park facility is ${city.proximity} from ${city.name}, daily visits fit seamlessly into family schedules without burdensome travel.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Can TMS be combined with physical, occupational, or speech therapy?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        Yes, and clinical studies strongly encourage this combination. TMS acts as a biological primer: applying magnetic pulses right before rehabilitation exercises increases cortical excitability and enhances the brain's ability to learn and solidify motor and linguistic patterns.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Is TMS therapy safe for patients with a history of stroke?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        Yes. TMS is non-invasive, does not require anesthesia or sedation, and produces zero systemic medication side effects. Dr. Amin thoroughly reviews each patient's brain MRI/CT scans and medical history prior to initiating treatment to verify candidacy and establish safe stimulation parameters.
                    </div>
                </div>
            </div>
            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">Is TMS covered by Medicare and health insurance in New Jersey?</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        TMS is covered by Medicare and major commercial insurers (Horizon BCBS, Aetna, Cigna, UnitedHealthcare) when post-stroke depression is present. Our team conducts a complimentary insurance benefit review to explain all coverage and payment details upfront.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Areas Section with Dropdown & Rich Anchor Text -->
<section class="py-14 md:py-20 bg-beige" id="service-areas">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10 text-center">
            <span class="eyebrow text-gold">Regional Coverage</span>
            <h2 class="section-title text-midnight font-serif font-bold">Our Service Areas for TMS Stroke Recovery</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                In addition to <strong>${city.name}</strong>, Dr. Ritesh Amin provides specialized stroke rehabilitation across Central New Jersey. Also view our parent <a href="/neurology/tms-for-stroke-recovery.php" class="text-gold font-semibold underline">TMS for Stroke Recovery overview</a>.
            </p>
        </div>

        <!-- Interactive Dropdown -->
        <div class="max-w-2xl mx-auto mb-10 reveal">
            <label for="area-dropdown" class="block text-sm font-semibold text-midnight mb-2 text-center">
                Select Your Service Area:
            </label>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <select id="area-dropdown" class="w-full bg-white border border-gold/40 rounded-xl px-4 py-3.5 text-midnight text-sm font-medium focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 appearance-none cursor-pointer pr-10 shadow-sm" onchange="if(this.value) window.location.href=this.value;">
                        <option value="">-- Choose a Service Location --</option>
${dropdownOptions}
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-gold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <button onclick="var s = document.getElementById('area-dropdown'); if(s.value) window.location.href=s.value;" class="btn btn-primary py-3.5 px-6 text-sm shrink-0 font-semibold shadow-md flex items-center justify-center gap-2">
                    <span>Visit Page</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </div>

        <!-- Grid of Location Links with Rich Anchor Text -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 reveal">
${gridLinks}
        </div>
    </div>
</section>

<!-- Closing CTA -->
<section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
    <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Reclaim Your Mobility &amp; Independence</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Begin Your Stroke Recovery in ${city.name}, NJ</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">
            Break through post-stroke plateaus with customized Transcranial Magnetic Stimulation. Dr. Ritesh Amin is here to guide your recovery journey.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="/contact.php" class="btn btn-primary py-5 px-12 text-lg">Book Consultation Today</a>
            <a href="tel:+17323791797" class="btn btn-ghost !border-white/30 !text-white hover:!bg-white hover:!text-midnight py-5 px-8 text-lg">Call (732) 379-1797</a>
        </div>
        <p class="text-sm text-white/50 mt-6">
            Explore our parent guide on <a href="/neurology/tms-for-stroke-recovery.php" class="underline hover:text-white">TMS for Stroke Recovery</a> or learn about <a href="/neurology/tms-for-brain-injury-trauma.php" class="underline hover:text-white">TMS for Brain Injury</a>.
        </p>
    </div>
</section>

<!-- Accordion Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.bi-faq-header').forEach(header => {
            header.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('.bi-faq-icon');
                const isOpen = content.classList.contains('max-h-[1000px]');

                document.querySelectorAll('.bi-faq-content').forEach(c => {
                    c.classList.add('max-h-0', 'opacity-0');
                    c.classList.remove('max-h-[1000px]', 'opacity-100');
                });
                document.querySelectorAll('.bi-faq-icon').forEach(i => i.classList.remove('rotate-45'));

                if (!isOpen) {
                    content.classList.remove('max-h-0', 'opacity-0');
                    content.classList.add('max-h-[1000px]', 'opacity-100');
                    icon.classList.add('rotate-45');
                }
            });
        });
    });
</script>

<?php include __DIR__ . '/../footer.php'; ?>
`;
}

// Write the 15 files
const outputDir = path.join(__dirname, 'neurology');
let count = 0;

cities.forEach(city => {
  const filename = `tms-for-stroke-recovery-${city.slug}-nj.php`;
  const filePath = path.join(outputDir, filename);
  const content = generatePageContent(city);
  fs.writeFileSync(filePath, content, 'utf8');
  console.log(`Generated: ${filename}`);
  count++;
});

console.log(`Successfully generated ${count} stroke recovery location pages in ${outputDir}!`);
