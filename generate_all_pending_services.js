const fs = require('fs');
const path = require('path');

const BASE_DIR = __dirname;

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
    travelDetails: "Just 3 to 5 minutes traveling south along Route 27 or via Claremont Road and South Middlebush Road. Franklin Park residents and families enjoy seamless, local neighborhood access.",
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
    travelDetails: "A quick 8 to 10 minute drive via Plainsboro Road, Scudders Mill Road, or Dey Road connecting directly to Route 1 and Route 27. Ideal for patients seeking specialized outpatient therapy.",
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
    travelDetails: "An easy 10 to 12 minute drive south on Route 27 (French Street / Somerset Street) or down Route 1 South. Ideal for patients seeking physician-supervised neuromodulation in a quiet setting.",
    nearbyRoads: 'Route 27, Route 18, Route 1, Easton Ave',
    proximity: 'Approx. 6 miles (10-12 mins)'
  }
];

// Helper functions for "in Kendall Park" vs "near [Location]"
function getLocationPrep(city) {
  return city.slug === 'kendall-park' ? 'in' : 'near';
}

function getLocationAnchor(service, city) {
  const prep = getLocationPrep(city);
  return `${service.name} ${prep} ${city.name}`;
}

function getLocationDropdownOption(service, city) {
  const prep = getLocationPrep(city);
  return `${service.name} ${prep} ${city.name}, NJ`;
}

const services = [
  // ── NEUROLOGY: STROKE RECOVERY ──
  {
    folder: 'neurology',
    slug: 'tms-for-stroke-recovery',
    name: 'TMS for Stroke Recovery',
    shortName: 'Stroke Recovery',
    eyebrow: 'Neurology & Post-Stroke Rehabilitation',
    conditionName: 'Post-Stroke Recovery & Hemiparesis',
    desc: 'Reviving dormant penumbral neural circuits and accelerating neuroplasticity to restore motor function, speech aphasia, and mood after ischemic and hemorrhagic strokes.',
    stats: [
      { num: '795K', label: 'Strokes Annually in US' },
      { num: '2-3x', label: 'Faster Motor Gains with TMS' },
      { num: 'FDA', label: 'Cleared Neuromodulation' },
      { num: '0', label: 'Systemic Drug Side Effects' }
    ],
    cards: [
      { title: 'Motor Weakness & Hemiparesis', desc: 'Re-establishing corticospinal motor connections to improve grip strength, hand dexterity, and gait stability.' },
      { title: 'Post-Stroke Aphasia & Speech', desc: 'Stimulating Broca\'s and Wernicke\'s areas while suppressing maladaptive right-hemisphere speech interference.' },
      { title: 'Post-Stroke Depression (PSD)', desc: 'FDA-cleared prefrontal neuromodulation to lift post-stroke depression, fatigue, and emotional volatility.' },
      { title: 'Spasticity & Muscle Rigidity', desc: 'Dampening hyperactive contralateral motor thresholds to ease painful involuntary flexor spasms.' },
      { title: 'Cognitive Slowing & Brain Fog', desc: 'Enhancing prefrontal blood flow and metabolic processing to sharpen working memory and processing speed.' },
      { title: 'Synergy with PT / OT / Speech', desc: 'TMS primes the motor cortex, creating a window of heightened neuroplasticity where physical therapy yields peak gains.' }
    ],
    protocol: [
      { num: '01', title: 'Cortical Excitability Mapping', desc: 'Dr. Amin measures residual corticospinal connectivity and identifies optimal stimulation targets.' },
      { num: '02', title: 'Dual-Hemisphere Stimulation', desc: 'Excitatory TMS to the injured hemisphere and inhibitory TMS to the healthy hemisphere to restore balance.' },
      { num: '03', title: 'Rehabilitation Integration', desc: 'Targeted physical or speech therapy immediately following TMS for maximum neuroplastic gains.' }
    ],
    table: [
      { col1: 'Upper Limb Hemiplegia', col2: '10Hz Excitatory over ipsilesional M1 cortex', col3: 'Grip release, finger extension, and arm reach' },
      { col1: 'Lower Limb & Gait Instability', col2: 'Intermittent Theta Burst (iTBS) over leg motor strip', col3: 'Walking cadence, foot clearance, and balance' },
      { col1: 'Expressive (Broca\'s) Aphasia', col2: 'Inhibitory 1Hz to right IFG + Left speech activation', col3: 'Word retrieval, verbal naming, and fluency' },
      { col1: 'Post-Stroke Depression', col2: 'High-Frequency left DLPFC stimulation', col3: 'Mood stabilization, mental stamina, and sleep' }
    ],
    faqs: [
      { q: 'How does TMS aid in stroke rehabilitation?', a: 'After a stroke, the uninjured hemisphere often becomes hyperactive, suppressing the injured side. TMS calms the healthy hemisphere while stimulating the damaged side, allowing the brain to reorganize and heal (neuroplasticity).' },
      { q: 'Can TMS help with post-stroke aphasia (speech difficulties)?', a: 'Yes. Stimulating speech areas like Broca\'s area while suppressing compensatory right-hemisphere interference significantly accelerates word-finding and verbal fluency.' },
      { q: 'When is the best time to start TMS after a stroke?', a: 'Research shows starting during the subacute phase (weeks to months after stroke) yields outstanding results, though chronic stroke survivors years post-stroke still experience meaningful functional improvements.' },
      { q: 'Is it safe to use magnetic stimulation after a stroke?', a: 'Yes. TMS is safely used in stroke rehabilitation without anesthesia or systemic medications. Dr. Amin carefully reviews each patient\'s brain imaging to ensure safe, customized stimulation.' }
    ]
  },

  // ── NEUROLOGY: BRAIN INJURY & TRAUMA ──
  {
    folder: 'neurology',
    slug: 'tms-for-brain-injury-trauma',
    name: 'TMS for Brain Injury & Trauma',
    shortName: 'Brain Injury & Trauma',
    eyebrow: 'Neurology & Neuro-Trauma Care',
    conditionName: 'Traumatic Brain Injury & Concussion',
    desc: 'Targeted magnetic stimulation to revive suppressed neural circuits, alleviate persistent post-concussion symptoms, improve memory, and lift post-TBI depression.',
    stats: [
      { num: '2.8M', label: 'TBIs Annually in US' },
      { num: 'FDA', label: 'Cleared Technology' },
      { num: 'Non-Drug', label: 'Neuromodulation' },
      { num: '0', label: 'Systemic Side Effects' }
    ],
    cards: [
      { title: 'Post-Concussion Syndrome', desc: 'Relieving chronic headaches, dizziness, photophobia, and vestibular fatigue after concussive impacts.' },
      { title: 'Executive Function & Focus', desc: 'Re-energizing the dorsolateral prefrontal cortex to sharpen attention, multitasking, and working memory.' },
      { title: 'Emotional Regulation & Mood', desc: 'Counteracting post-traumatic mood volatility, emotional blunting, and severe post-injury depression.' },
      { title: 'Neuro-Fatigue & Sleep', desc: 'Restoring restorative slow-wave sleep cycles and dampening the overwhelming mental exhaustion caused by head injury.' },
      { title: 'Sensory Processing Issues', desc: 'Calming hyper-sensitized sensory processing networks that cause sound and light overstimulation.' },
      { title: 'Synergy with Cognitive Rehab', desc: 'TMS primes synaptic plasticity, enhancing the speed and magnitude of speech and cognitive rehabilitation.' }
    ],
    protocol: [
      { num: '01', title: 'Targeted Neuro-Mapping', desc: 'Dr. Amin maps injured cortical regions and measures baseline cortical excitability.' },
      { num: '02', title: 'Circuit Neuromodulation', desc: 'Pulsed magnetic fields stimulate underactive prefrontal networks while regulating hyperactive pain circuits.' },
      { num: '03', title: 'Functional Integration', desc: 'Patients integrate daily cognitive exercises during the peak post-TMS neuroplastic window.' }
    ],
    table: [
      { col1: 'Post-Concussive Fog', col2: 'High-frequency 10Hz to left DLPFC', col3: 'Restored processing speed & mental stamina' },
      { col1: 'Post-TBI Depression', col2: 'Bilateral prefrontal neuromodulation', col3: 'Mood stabilization & emotional resilience' },
      { col1: 'Chronic Headaches', col2: 'Inhibitory TMS to sensory cortical zones', col3: 'Reduced headache frequency and severity' }
    ],
    faqs: [
      { q: 'Can TMS help long-standing traumatic brain injury symptoms?', a: 'Yes. Even years after a concussion or moderate TBI, dormant neural pathways retain the capacity for neuroplastic remodeling when stimulated with targeted magnetic fields.' },
      { q: 'How does TMS differ from standard concussion therapy?', a: 'Standard concussion therapy relies on rest and symptom coping. TMS actively stimulates biological recovery by increasing cellular metabolism and synaptic connectivity in damaged circuits.' },
      { q: 'Is TMS safe after a brain injury?', a: 'Yes. Dr. Amin conducts an extensive pre-treatment neurological evaluation and brain scan review to verify safety and customize stimulation intensity.' },
      { q: 'Is TMS for TBI covered by insurance?', a: 'When TBI is accompanied by clinical depression, TMS is covered by Medicare and most commercial health plans in New Jersey.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-parkinsons-symptoms',
    name: "TMS for Parkinson's Symptoms",
    shortName: "Parkinson's Symptoms",
    eyebrow: "Neurology & Movement Disorders",
    conditionName: "Parkinson's Disease",
    desc: "Precision cortical brain stimulation to address motor rigidity, tremors, gait freezing, and Parkinson's depression without adding pharmacological burden.",
    stats: [
      { num: '1M+', label: 'Americans Living with PD' },
      { num: 'Adjunct', label: 'Complements Levodopa' },
      { num: 'Dual', label: 'Motor & Mood Benefits' },
      { num: '0', label: 'Sedating Side Effects' }
    ],
    cards: [
      { title: 'Tremor & Involuntary Movement', desc: 'Modulating hyperactive cortico-striatal circuits to dampen resting tremors and motor fluctuations.' },
      { title: 'Gait Freezing & Posture', desc: 'Stimulating supplementary motor areas (SMA) to improve stride length, walking cadence, and balance.' },
      { title: 'Parkinson\'s Depression', desc: 'Over 50% of PD patients experience depression. TMS directly stimulates mood circuits for profound emotional relief.' },
      { title: 'Bradykinesia & Rigidity', desc: 'Easing severe muscle stiffness and slow initiation of voluntary movement.' },
      { title: 'Executive Function & Alertness', desc: 'Enhancing dopamine-independent cognitive pathways to fight daytime drowsiness and mental slowing.' },
      { title: 'Medication Sparing Potential', desc: 'Helping maintain optimal motor functioning while minimizing the dose increases of dopaminergic drugs.' }
    ],
    protocol: [
      { num: '01', title: 'Motor Threshold Calibration', desc: 'Individualized motor threshold testing to establish precise cortical stimulation parameters.' },
      { num: '02', title: 'Motor & Prefrontal Targeting', desc: 'Sequential pulses delivered over the motor strip and prefrontal cortex for dual motor-mood relief.' },
      { num: '03', title: 'Ongoing Progress Tracking', desc: 'Unified Parkinson\'s Disease Rating Scale (UPDRS) evaluations to track motor improvements.' }
    ],
    table: [
      { col1: 'Gait Impairment & Freezing', col2: 'High-frequency TMS over SMA & Motor Strip', col3: 'Improved step fluidity and reduced freezing' },
      { col1: 'Resting Tremors & Rigidity', col2: 'Inhibitory TMS to contralateral motor cortex', col3: 'Smoother motor transitions & reduced stiffness' },
      { col1: 'Parkinsonian Depression', col2: '10Hz stimulation to left prefrontal cortex', col3: 'Restored emotional vitality and motivation' }
    ],
    faqs: [
      { q: 'Can TMS replace Levodopa / Carbidopa for Parkinson\'s?', a: 'TMS is not a total replacement for dopaminergic medications, but serves as a powerful adjunctive therapy to optimize motor control and treat medication-resistant non-motor symptoms like depression.' },
      { q: 'How does TMS reduce motor symptoms in Parkinson\'s?', a: 'TMS delivers magnetic pulses to the supplementary motor area and primary motor cortex, improving synchronization across basal ganglia-thalamocortical loops.' },
      { q: 'Does TMS help with Parkinson\'s depression?', a: 'Yes, TMS is highly effective for Parkinson\'s depression, which often fails to respond fully to traditional oral antidepressants.' },
      { q: 'Is the treatment painful or exhausting?', a: 'No. Patients sit comfortably in an outpatient chair, remain fully awake, and can resume normal daily activities immediately after each 20-minute session.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-alzheimers-dementia',
    name: "TMS for Alzheimer's & Dementia",
    shortName: "Alzheimer's & Dementia",
    eyebrow: "Cognitive Health & Neuromodulation",
    conditionName: "Alzheimer's Disease & Cognitive Decline",
    desc: "Advancing non-invasive neuromodulation to stimulate memory networks, slow cognitive decline, and support mental clarity in Mild Cognitive Impairment (MCI) and early Alzheimer's.",
    stats: [
      { num: '6.7M', label: 'Americans with Alzheimer\'s' },
      { num: 'Targeted', label: 'Default Mode Network' },
      { num: 'Safe', label: 'Non-Invasive Outpatient' },
      { num: 'Zero', label: 'Drug Interactions' }
    ],
    cards: [
      { title: 'Memory Circuit Reactivation', desc: 'Stimulating the precuneus and parietal nodes connected to the hippocampus to boost working memory recall.' },
      { title: 'Mild Cognitive Impairment (MCI)', desc: 'Early intervention to strengthen synaptic resilience and delay progression to clinical dementia.' },
      { title: 'Language & Word Retrieval', desc: 'Enhancing connectivity in linguistic networks to ease word-finding frustration and conversational flow.' },
      { title: 'Mood & Apathy Relief', desc: 'Lifting the severe apathy, depressive withdrawal, and anxiety that frequently accompany memory loss.' },
      { title: 'Executive Function & Daily Tasks', desc: 'Supporting the prefrontal cortex to maintain independence with daily routines and decision-making.' },
      { title: 'Neuroplastic Preservation', desc: 'Promoting long-term potentiation to preserve surviving neural arborization against neurodegeneration.' }
    ],
    protocol: [
      { num: '01', title: 'Cognitive & Anatomical Mapping', desc: 'Comprehensive cognitive evaluation to identify specific areas of network dysregulation.' },
      { num: '02', title: 'Network Neuromodulation', desc: 'Precision high-frequency stimulation applied over the dorsolateral prefrontal and parietal hubs.' },
      { num: '03', title: 'Caregiver Alignment', desc: 'Continuous cognitive tracking and structured engagement guidance for families and caregivers.' }
    ],
    table: [
      { col1: 'Mild Cognitive Impairment', col2: 'Dual-site DLPFC & parietal stimulation', col3: 'Preservation of memory retrieval & focus' },
      { col1: 'Early Alzheimer\'s Disease', col2: 'High-frequency precuneus/DLPFC protocol', col3: 'Slowed functional decline & reduced apathy' },
      { col1: 'Dementia-Related Agitation', col2: 'Calibrating frontolimbic inhibitory balance', col3: 'Calmer temperament & improved sleep quality' }
    ],
    faqs: [
      { q: 'Can TMS reverse advanced Alzheimer\'s disease?', a: 'TMS cannot cure or reverse late-stage neurodegeneration, but substantial clinical evidence demonstrates it can slow cognitive decline, improve memory retrieval, and lift apathy in early-to-moderate stages and MCI.' },
      { q: 'How does TMS target memory in the brain?', a: 'Although the hippocampus is deep inside the brain, it is intimately linked to surface cortical hubs like the parietal cortex and DLPFC. Stimulating these surface nodes drives therapeutic electrical activity deep into memory circuits.' },
      { q: 'Is TMS suitable for older seniors?', a: 'Yes. TMS has an exceptionally benign safety profile with zero sedation, zero fall risks, and no interactions with cardiac or memory medications.' },
      { q: 'How soon can families expect to see changes?', a: 'Caregivers often observe improved verbal engagement, brighter mood, and greater alertness between weeks 3 and 4 of treatment.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-migraine',
    name: 'TMS for Chronic Migraine',
    shortName: 'Chronic Migraine',
    eyebrow: 'Neurology & Headache Relief',
    conditionName: 'Chronic Migraine & Refractory Headaches',
    desc: 'Targeted magnetic stimulation to disrupt cortical spreading depression, reset hyperactive pain pathways, and provide enduring drug-free migraine prevention.',
    stats: [
      { num: '39M', label: 'Migraine Sufferers in US' },
      { num: 'FDA', label: 'Cleared for Headaches' },
      { num: 'Non-Drug', label: 'No Rebound Pain' },
      { num: 'Prevent', label: 'Reduces Monthly Days' }
    ],
    cards: [
      { title: 'Cortical Spreading Depression', desc: 'Disrupting the slow wave of neuronal depolarization across the cerebral cortex that triggers migraine auras and attacks.' },
      { title: 'Pain Pathway Desensitization', desc: 'Modulating trigeminovascular pathways in the brainstem to turn down chronic central sensitization.' },
      { title: 'Zero Medication Overuse Headaches', desc: 'Unlike triptans, NSAIDs, and opioids, TMS causes zero rebound headaches or gastrointestinal side effects.' },
      { title: 'Aura & Sensory Protection', desc: 'Calming occipital visual cortex excitability to prevent debilitating visual disturbances, light sensitivity, and nausea.' },
      { title: 'Refractory & Daily Headaches', desc: 'Providing breakthrough relief for individuals who have failed botox, CGRP inhibitors, and preventive pills.' },
      { title: 'Restored Daily Functioning', desc: 'Substantially reducing monthly migraine days so you can work, exercise, and live without constant fear of attacks.' }
    ],
    protocol: [
      { num: '01', title: 'Headache Pattern Analysis', desc: 'Dr. Amin reviews headache triggers, monthly attack frequency, and medication history.' },
      { num: '02', title: 'Neuromodulation Course', desc: 'Targeted magnetic pulses delivered over the motor or occipital cortex to calm overactive pain networks.' },
      { num: '03', title: 'Sustained Migraine Reduction', desc: 'Tracking migraine frequency logs to measure significant drops in attack severity and days lost.' }
    ],
    table: [
      { col1: 'Chronic Daily Migraine', col2: 'High-frequency motor cortex stimulation', col3: 'Significant reduction in monthly migraine days' },
      { col1: 'Migraine with Visual Aura', col2: 'Occipital cortex cortical calming', col3: 'Disruption of visual disturbances & nausea' },
      { col1: 'Refractory Central Pain', col2: 'Prefrontal-motor pain modulation', col3: 'Resetting pain threshold & reduced pill reliance' }
    ],
    faqs: [
      { q: 'How does magnetic stimulation stop migraines?', a: 'TMS delivers focused electromagnetic pulses that interrupt cortical spreading depression (CSD)—the electrical wave that initiates migraine attacks—and resets hyperactive trigeminal pain pathways.' },
      { q: 'Will TMS trigger a headache during the appointment?', a: 'Some patients experience mild scalp tapping during treatment, but TMS does not trigger migraines. In fact, many patients report acute relief of head pressure.' },
      { q: 'Can I stop my migraine medications when starting TMS?', a: 'Patients typically continue their current medications during initial TMS. As migraine frequency drops, medications can be safely tapered in consultation with Dr. Amin.' },
      { q: 'How durable are the migraine reduction benefits?', a: 'A complete course of TMS provides lasting preventive benefits for months, with occasional maintenance booster sessions maintaining pain-free days.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-movement-disorders',
    name: 'TMS for Movement Disorders',
    shortName: 'Movement Disorders',
    eyebrow: 'Neurology & Motor Control',
    conditionName: 'Movement Disorders, Tremors & Dystonia',
    desc: 'Advanced neuromodulation to restore inhibitory motor control, quiet involuntary muscle spasms, and treat Functional Movement Disorders (FMD) and dystonia.',
    stats: [
      { num: 'Targeted', label: 'Motor Strip Tuning' },
      { num: 'Safe', label: 'Non-Invasive Therapy' },
      { num: '0', label: 'Surgical Complications' },
      { num: 'Dual', label: 'Motor & Brain Retraining' }
    ],
    cards: [
      { title: 'Functional Movement Disorders', desc: 'Resetting aberrant motor programming in the brain to restore voluntary, predictable control over limbs.' },
      { title: 'Functional & Essential Tremors', desc: 'Calming hyperexcitable motor cortex circuits to reduce shaking, trembling hands, and functional postural instability.' },
      { title: 'Dystonia & Muscle Contractions', desc: 'Restoring intracortical inhibition to release painful, involuntary muscle twists and abnormal postures.' },
      { title: 'Ataxia & Coordination Difficulties', desc: 'Stimulating cerebello-thalamo-cortical pathways to enhance movement timing, smoothness, and balance.' },
      { title: 'Motor Freezing & Hesitation', desc: 'Alleviating the sudden motor blocks and initiation hesitancy that make walking and writing difficult.' },
      { title: 'Physiotherapy Enhancement', desc: 'Pairing TMS neuromodulation with physical retraining for rapid neuromuscular re-education.' }
    ],
    protocol: [
      { num: '01', title: 'Motor Electrophysiology Mapping', desc: 'Pinpoint mapping of affected muscle groups and cortical excitability thresholds.' },
      { num: '02', title: 'Cortical Inhabitation Stimulation', desc: 'Low-frequency or patterned theta-burst stimulation to suppress pathological involuntary discharges.' },
      { num: '03', title: 'Retraining Integration', desc: 'Targeted motor tasks performed immediately post-session to solidify voluntary motor commands.' }
    ],
    table: [
      { col1: 'Functional Tremor', col2: 'Low-frequency 1Hz inhibitory motor protocol', col3: 'Suppression of involuntary oscillating contractions' },
      { col1: 'Focal & Cervical Dystonia', col2: 'Targeted sensorimotor cortex stimulation', col3: 'Normalized muscle tone & reduced neck/limb twisting' },
      { col1: 'Functional Movement Disorder', col2: 'Dual-site prefrontal + motor retraining', col3: 'Restoration of voluntary motor pathway dominance' }
    ],
    faqs: [
      { q: 'What types of movement disorders does TMS treat?', a: 'TMS is applied to Functional Movement Disorders (FMD), functional tremors, dystonias, and movement complications associated with stroke or neurodegenerative conditions.' },
      { q: 'Is TMS an alternative to Deep Brain Stimulation (DBS)?', a: 'Yes. Unlike DBS, which requires invasive brain surgery and permanently implanted electrodes, TMS is completely non-invasive and performed comfortably in an outpatient chair.' },
      { q: 'How does TMS quiet involuntary tremors?', a: 'By delivering pulsed magnetic fields that enhance GABAergic intracortical inhibition, TMS dampens the hyperactive motor oscillations responsible for tremors.' },
      { q: 'Is there any recovery time after appointments?', a: 'None. You can drive yourself home or to work immediately following your 20-minute appointment.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-neuropathic-pain',
    name: 'TMS for Neuropathic Pain',
    shortName: 'Neuropathic Pain',
    eyebrow: 'Neurology & Chronic Pain Relief',
    conditionName: 'Neuropathic Pain, CRPS & Nerve Damage',
    desc: 'Transforming how the central nervous system processes nerve pain signals. Non-opioid brain stimulation for peripheral neuropathy, CRPS, and trigeminal neuralgia.',
    stats: [
      { num: '20M+', label: 'Americans with Nerve Pain' },
      { num: 'Non-Opioid', label: 'Zero Dependency Risk' },
      { num: 'Targeted', label: 'Motor Cortex (M1)' },
      { num: 'Lasting', label: 'Central Pain Relief' }
    ],
    cards: [
      { title: 'Peripheral Neuropathy Pain', desc: 'Alleviating burning, tingling, and sharp electrical shooting pain caused by damaged peripheral nerves.' },
      { title: 'Complex Regional Pain (CRPS)', desc: 'Desensitizing hyper-reactive central pain representations for limbs trapped in intense CRPS flares.' },
      { title: 'Trigeminal Neuralgia', desc: 'Calming the excruciating, shock-like facial nerve pain signals processed in the sensory-motor cortex.' },
      { title: 'Phantom Limb Pain', desc: 'Reorganizing the somatosensory cortex map to extinguish phantom pain perceptions.' },
      { title: 'Central Sensitization Reset', desc: 'Dampening the "volume knob" of the central nervous system so normal touch no longer causes severe pain.' },
      { title: 'Independence from Opioids & Gabapentinoids', desc: 'Achieving durable pain relief without brain fog, drowsiness, dizziness, or medication dependency.' }
    ],
    protocol: [
      { num: '01', title: 'Somatosensory Pain Mapping', desc: 'Precise localization of the primary motor cortex corresponding to the painful anatomical area.' },
      { num: '02', title: 'High-Frequency M1 Modulation', desc: '10Hz or 20Hz magnetic pulses to trigger descending pain-inhibitory pathways and endogenous endorphins.' },
      { num: '03', title: 'Pain Score Monitoring', desc: 'Tracking visual analog pain scores and sleep quality across the multi-week protocol.' }
    ],
    table: [
      { col1: 'Peripheral Neuropathy', col2: 'High-frequency 10Hz stimulation over M1', col3: 'Reduced burning sensations and hypersensitivity' },
      { col1: 'CRPS (Type I & II)', col2: 'Targeted motor cortex mapping of affected limb', col3: 'Decreased allodynia & restored limb mobility' },
      { col1: 'Trigeminal Facial Pain', col2: 'Motor cortex modulation of facial representation', col3: 'Fewer sharp electric flares & reduced medication' }
    ],
    faqs: [
      { q: 'How does stimulating the brain relieve nerve pain in the feet or hands?', a: 'Neuropathic pain is generated by nerves but felt and amplified in the brain. Stimulating the motor cortex activates descending inhibitory pathways that travel down the spinal cord to block pain signals before they reach conscious awareness.' },
      { q: 'Can TMS help when nerve pain medications fail?', a: 'Yes. Many patients with neuropathic pain experience inadequate relief or intolerable sedation from gabapentin, pregabalin, and opioids. TMS offers a powerful biological alternative.' },
      { q: 'Is TMS painful on sensitive neuropathic areas?', a: 'No. The magnetic coil is placed gently on the scalp over the motor cortex—far away from your painful hands, feet, or face.' },
      { q: 'How long do the pain-relieving effects last?', a: 'Patients typically experience cumulative pain reduction over a 4-6 week course, with relief often lasting several months before requiring a brief tune-up.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-fibromyalgia',
    name: 'TMS for Fibromyalgia',
    shortName: 'Fibromyalgia',
    eyebrow: 'Neurology & Chronic Pain Care',
    conditionName: 'Fibromyalgia & Central Sensitization',
    desc: 'Targeted neuromodulation to reset centralized pain processing, lift fibromyalgia brain fog, reduce chronic widespread exhaustion, and restore deep restorative sleep.',
    stats: [
      { num: '4M+', label: 'US Adults with Fibromyalgia' },
      { num: 'Dual', label: 'Relieves Pain & Fatigue' },
      { num: 'Safe', label: 'Medication-Free Option' },
      { num: '0', label: 'Weight Gain or Sedation' }
    ],
    cards: [
      { title: 'Central Pain Amplification Reset', desc: 'Dampening the hyper-sensitized pain matrix in the brain so everyday sensations no longer trigger widespread pain.' },
      { title: 'Fibro Fog & Cognitive Sluggishness', desc: 'Stimulating the left prefrontal cortex to clear mental haze, improve focus, and restore word recall.' },
      { title: 'Chronic Fatigue & Energy', desc: 'Re-energizing sluggish thalamocortical networks to alleviate persistent daytime exhaustion.' },
      { title: 'Restorative Deep Sleep', desc: 'Promoting slow-wave brain activity to overcome fragmented, non-refreshing sleep.' },
      { title: 'Emotional & Anxiety Relief', desc: 'Counteracting the chronic anxiety, depressive spirals, and emotional burnout tied to fibromyalgia.' },
      { title: 'Freedom from Heavy Pharmaceuticals', desc: 'Avoiding the weight gain, cognitive fog, and nausea frequently caused by chronic fibromyalgia pills.' }
    ],
    protocol: [
      { num: '01', title: 'Sensitization Evaluation', desc: 'Assessing pain trigger sensitivity, cognitive fatigue levels, and sleep fragmentation.' },
      { num: '02', title: 'DLPFC & Motor Cortex Stimulation', desc: 'Combined prefrontal stimulation for mood/cognition and motor cortex stimulation for systemic pain reduction.' },
      { num: '03', title: 'Quality of Life Measurement', desc: 'Monitoring the Fibromyalgia Impact Questionnaire (FIQ) to document lasting clinical improvements.' }
    ],
    table: [
      { col1: 'Widespread Musculoskeletal Pain', col2: 'High-frequency motor cortex stimulation', col3: 'Lower pain intensity and reduced tender point sensitivity' },
      { col1: 'Fibro Fog & Memory Lapses', col2: 'High-frequency left DLPFC protocol', col3: 'Sharper executive clarity, focus, and working memory' },
      { col1: 'Non-Restorative Sleep & Fatigue', col2: 'Prefrontal neuromodulation', col3: 'Deeper sleep architecture and sustained daytime energy' }
    ],
    faqs: [
      { q: 'Why is TMS effective for fibromyalgia?', a: 'Fibromyalgia is fundamentally a neurological disorder of central pain amplification. TMS directly recalibrates the abnormal brain circuits that amplify pain, addressing the root neurological cause rather than merely masking symptoms.' },
      { q: 'Does TMS help with fibromyalgia brain fog?', a: 'Yes. Because TMS stimulates the dorsolateral prefrontal cortex, patients frequently experience major improvements in concentration, mental clarity, and memory.' },
      { q: 'Is TMS covered by insurance for fibromyalgia patients?', a: 'When fibromyalgia is accompanied by major depressive disorder or severe anxiety, treatment is covered by Medicare and most commercial insurance plans in NJ.' },
      { q: 'How long until I feel more energetic?', a: 'Most patients begin noticing improvements in sleep quality and morning energy within the first 2 to 3 weeks of daily sessions.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-huntingtons-disease',
    name: "TMS for Huntington's Disease",
    shortName: "Huntington's Disease",
    eyebrow: "Neurology & Neurodegenerative Care",
    conditionName: "Huntington's Disease",
    desc: "Compassionate, cutting-edge neuromodulation to help regulate involuntary choreic movements, support cognitive endurance, and treat emotional symptoms in Huntington's disease.",
    stats: [
      { num: '40K+', label: 'Americans with HD' },
      { num: 'Gentle', label: 'Non-Invasive Therapy' },
      { num: 'Motor', label: 'Helps Modulate Chorea' },
      { num: 'Mood', label: 'Alleviates Depression' }
    ],
    cards: [
      { title: 'Chorea & Motor Hyperkinesia', desc: 'Delivering inhibitory cortical pulses to quiet involuntary jerky and writhing movements.' },
      { title: 'Cognitive Preservation', desc: 'Supporting frontostriatal connectivity to help maintain executive planning and processing speed.' },
      { title: 'Huntington\'s Depression & Irritability', desc: 'Treating the profound mood swings, apathy, and depression linked to striatal neurodegeneration.' },
      { title: 'Speech & Swallowing Support', desc: 'Calibrating motor cortex pathways to aid articulation stability and bulbar motor coordination.' },
      { title: 'Sleep & Nighttime Rest', desc: 'Resetting disrupted circadian rhythms to promote calmer nighttime sleep and ease nocturnal agitation.' },
      { title: 'Holistic Quality of Life Support', desc: 'Providing supportive outpatient care in a calm, stress-free environment alongside family members.' }
    ],
    protocol: [
      { num: '01', title: 'Comprehensive Motor & Mood Baseline', desc: 'Detailed assessment of chorea severity, emotional symptoms, and functional independence.' },
      { num: '02', title: 'Frontostriatal Cortical Protocols', desc: 'Customized inhibitory and excitatory magnetic pulse series tailored to individual symptom burdens.' },
      { num: '03', title: 'Continuous Collaborative Care', desc: 'Working closely with patients, primary neurologists, and caregivers to support daily living.' }
    ],
    table: [
      { col1: 'Choreic Involuntary Movements', col2: 'Inhibitory 1Hz stimulation over motor cortex', col3: 'Reduction in hyperkinetic jerks and improved control' },
      { col1: 'Severe Depressive Episodes', col2: 'High-frequency left DLPFC stimulation', col3: 'Mood stabilization, reduced irritability, and engagement' },
      { col1: 'Cognitive Decline & Inattention', col2: 'Frontal cognitive hub stimulation', col3: 'Better task persistence and executive functioning' }
    ],
    faqs: [
      { q: 'How can TMS help patients with Huntington\'s disease?', a: 'TMS modulates cortical excitability to help dampen excessive motor chorea and stimulates underactive prefrontal networks to treat the severe depression and apathy common in HD.' },
      { q: 'Is TMS a cure for Huntington\'s disease?', a: 'No, TMS cannot cure the underlying genetic mutation, but it offers a safe, non-invasive therapeutic tool to manage debilitating symptoms and improve daily quality of life.' },
      { q: 'Is TMS therapy safe for HD patients?', a: 'Yes. Dr. Amin conducts extensive neurological evaluations to ensure each patient\'s stimulation protocol is gentle, well-tolerated, and customized to their stage of condition.' },
      { q: 'Can family members stay with the patient during sessions?', a: 'Absolutely. Our treatment rooms are spacious, comfortable, and designed for family presence and reassurance throughout every session.' }
    ]
  },
  {
    folder: 'neurology',
    slug: 'tms-for-fibromuscular-dysplasia',
    name: 'TMS for Fibromuscular Dysplasia',
    shortName: 'Fibromuscular Dysplasia',
    eyebrow: 'Neurology & Vascular Neuro-Care',
    conditionName: 'Fibromuscular Dysplasia (FMD)',
    desc: 'Specialized neuromodulation to alleviate chronic vascular headaches, pulsatile tinnitus, cognitive fatigue, and secondary depressive symptoms associated with FMD.',
    stats: [
      { num: 'Specialized', label: 'Vascular Neuromodulation' },
      { num: 'Safe', label: 'Non-Invasive Brain Care' },
      { num: 'Targeted', label: 'Headache & Mood Relief' },
      { num: '0', label: 'Surgical Risks' }
    ],
    cards: [
      { title: 'Refractory Vascular Headaches', desc: 'Desensitizing cortical pain circuits aggravated by altered carotid and vertebral artery blood flow.' },
      { title: 'Pulsatile Tinnitus Relief', desc: 'Calming auditory cortex hyper-responsiveness exacerbated by turbulent vascular sounds in cervical vessels.' },
      { title: 'Post-Ischemic Recovery', desc: 'Promoting neuroplastic reorganization for patients who have suffered transient ischemic attacks (TIAs) or minor strokes.' },
      { title: 'Chronic Neuro-Fatigue', desc: 'Stimulating sluggish cortical networks to restore vitality and combat pervasive mental exhaustion.' },
      { title: 'Anxiety & Vascular Depression', desc: 'Providing FDA-cleared relief for the chronic anxiety and depression that often accompany an FMD diagnosis.' },
      { title: 'Gentle, Hemodynamically Safe Therapy', desc: 'Non-invasive magnetic pulses that do not disrupt vascular pressures or interfere with blood thinners.' }
    ],
    protocol: [
      { num: '01', title: 'Neurovascular Profile Review', desc: 'Dr. Amin thoroughly reviews vascular imaging (MRA/CTA) to confirm safe anatomical targets.' },
      { num: '02', title: 'Calibrated Neuromodulation', desc: 'Gentle magnetic pulse delivery targeting cortical pain, auditory, or mood centers.' },
      { num: '03', title: 'Symptom & Hemodynamic Tracking', desc: 'Routine tracking of headache intensity, tinnitus burden, and overall cognitive wellness.' }
    ],
    table: [
      { col1: 'Chronic FMD Headaches', col2: 'Cortical motor-sensory pain desensitization', col3: 'Reduced headache frequency without systemic drugs' },
      { col1: 'Auditory Overstimulation & Tinnitus', col2: 'Inhibitory temporal auditory cortex protocol', col3: 'Lower perceived loudness of rhythmic pulsing' },
      { col1: 'Secondary Depression & Anxiety', col2: 'High-frequency prefrontal stimulation', col3: 'Restored emotional resilience and mental clarity' }
    ],
    faqs: [
      { q: 'Is TMS safe for patients with carotid or vertebral FMD?', a: 'Yes, when administered by an experienced specialist. TMS uses focused magnetic fields that act purely on cortical brain neurons without placing mechanical or thermal stress on neck or cervical arteries.' },
      { q: 'Can TMS help with FMD-related headaches?', a: 'Yes. TMS modulates central pain processing pathways, helping patients achieve significant relief from chronic daily headaches that fail to respond to standard medications.' },
      { q: 'Does TMS affect blood pressure or heart rate?', a: 'TMS is localized to the scalp and cerebral cortex and does not cause systemic changes in blood pressure or heart rate.' },
      { q: 'Can TMS be combined with antiplatelet therapy?', a: 'Yes. TMS is completely non-invasive and carries no bleeding risks, making it safe for patients taking aspirin, clopidogrel, or other blood thinners.' }
    ]
  },

  // ── PSYCHIATRY SERVICES (8 services) ──
  {
    folder: 'psychiatry',
    slug: 'tms-for-major-depression',
    name: 'TMS for Major Depression',
    shortName: 'Major Depression',
    eyebrow: 'Psychiatry & Interventional Care',
    conditionName: 'Major Depressive Disorder (MDD)',
    desc: 'FDA-cleared, non-medication brain stimulation targeting underactive mood circuits to achieve profound, durable remission from clinical depression.',
    stats: [
      { num: 'FDA', label: 'Cleared Since 2008' },
      { num: '75-83%', label: 'Clinical Response Rate' },
      { num: '50-62%', label: 'Full Remission Rate' },
      { num: '0', label: 'Weight Gain or Sexual Side Effects' }
    ],
    cards: [
      { title: 'Direct Mood Circuit Stimulation', desc: 'Pulsed magnetic fields stimulate underactive neurons in the left dorsolateral prefrontal cortex (DLPFC).' },
      { title: 'Zero Systemic Side Effects', desc: 'No weight gain, no emotional numbness, no sexual dysfunction, no dry mouth, and no gastrointestinal distress.' },
      { title: 'Long-Lasting Remission', desc: 'Clinical studies show that the vast majority of patients maintain their mood gains 12 months post-treatment.' },
      { title: 'Breakthrough for Tired Minds', desc: 'Restores motivation, morning energy, cognitive focus, and the capacity to feel genuine pleasure (anhedonia relief).' },
      { title: 'Drive to and from Sessions', desc: 'Requires no anesthesia or sedation. You can drive yourself to your 20-minute daily appointment and return straight to work.' },
      { title: 'Broad Insurance Coverage', desc: 'Covered by Medicare and virtually all major commercial insurance plans across New Jersey.' }
    ],
    protocol: [
      { num: '01', title: 'Comprehensive Psychiatric Evaluation', desc: 'Dr. Amin reviews your depression history, prior medication trials, and establishes your motor threshold.' },
      { num: '02', title: 'Daily Precision Sessions', desc: 'Comfortable 20-minute sessions, 5 days per week over 6 to 7 weeks, delivering targeted magnetic pulses.' },
      { num: '03', title: 'Sustained Remission Support', desc: 'Weekly clinical mood assessments using validated PHQ-9 scales and structured post-treatment follow-up.' }
    ],
    table: [
      { col1: 'Treatment Modality', col2: 'Antidepressant Pills', col3: 'TMS Therapy' },
      { col1: 'Mechanism', col2: 'Floods bloodstream & all organs', col3: 'Direct physics-based neural stimulation' },
      { col1: 'Systemic Side Effects', col2: 'Frequent weight gain & sexual dysfunction', col3: 'Zero systemic side effects' },
      { col1: 'Memory & Alertness', col2: 'Commonly causes brain fog & fatigue', col3: 'Proven to sharpen focus & concentration' }
    ],
    faqs: [
      { q: 'How does TMS cure depression?', a: 'In major depression, the left dorsolateral prefrontal cortex becomes hypoactive, diminishing neurotransmitter communication. TMS uses MRI-strength magnetic pulses to stimulate this exact region, waking up dormant circuits and restoring natural neurotransmitter balance.' },
      { q: 'What does a session feel like?', a: 'Patients feel a light, rhythmic tapping sensation on the scalp beneath the coil. You can listen to music, watch TV, or chat with our medical team during the session.' },
      { q: 'Is TMS therapy covered by insurance in NJ?', a: 'Yes. Major depression that has not responded adequately to antidepressant medication is covered by Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, and Oxford.' },
      { q: 'How soon will I start noticing improvement?', a: 'Many patients report lifting of brain fog and improved morning energy between weeks 2 and 3, with substantial mood brightening by weeks 4 to 6.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-treatment-resistant-depression',
    name: 'TMS for Treatment-Resistant Depression',
    shortName: 'Treatment-Resistant Depression',
    eyebrow: 'Interventional Psychiatry',
    conditionName: 'Treatment-Resistant Depression (TRD)',
    desc: 'When antidepressant medications have failed, TMS provides a proven, non-invasive biological path to break the cycle of treatment-resistant depression.',
    stats: [
      { num: 'STAR*D', label: 'Proof: Pills Lose Efficacy' },
      { num: '70%+', label: 'Response in Drug-Resistant Cases' },
      { num: 'FDA', label: 'Primary TRD Clearance' },
      { num: 'No ECT', label: 'Zero Memory Loss' }
    ],
    cards: [
      { title: 'Overcoming the Medication Plateau', desc: 'Clinical research confirms that after 2 or more failed antidepressant trials, the odds of a new pill working drop to single digits. TMS succeeds because it operates via physics, not chemistry.' },
      { title: 'Non-Invasive Alternative to ECT', desc: 'Achieve clinical remission comparable to electroconvulsive therapy without general anesthesia, induced seizures, or memory loss.' },
      { title: 'Relief for Chronic Anhedonia', desc: 'Reactivating deep limbic-prefrontal connections to restore the ability to experience joy, connection, and enthusiasm.' },
      { title: 'No Discontinuation Syndrome', desc: 'TMS is not a chemical substance, so you never suffer the painful withdrawal, brain zaps, or rebound crashes associated with stopping pills.' },
      { title: 'Personalized Coil Angulation', desc: 'Dr. Amin customizes magnetic depth and angle to ensure magnetic energy reaches your unique brain anatomy.' },
      { title: 'Integrative Treatment Options', desc: 'Can be seamlessly integrated with Spravato (Esketamine) or maintenance therapy for complex clinical presentations.' }
    ],
    protocol: [
      { num: '01', title: 'Prior Treatment Review', desc: 'Dr. Amin documents failed medications, intolerance history, and completes prior authorization paperwork.' },
      { num: '02', title: 'Focused Neuromodulation Course', desc: '36 total outpatient sessions delivering high-precision pulses to re-establish neural firing rates.' },
      { num: '03', title: 'Maintenance & Durability Care', desc: 'Gradual taper phase over weeks 7-9 to ensure long-term clinical stability.' }
    ],
    table: [
      { col1: 'Treatment Feature', col2: 'Multiple Antidepressant Trials', col3: 'TMS Therapy for TRD' },
      { col1: 'Success Likelihood', col2: 'Under 15% after 2 failed trials', col3: 'Over 70% clinical response rate' },
      { col1: 'Cognitive Impact', col2: 'Fatigue, emotional blunting, fog', col3: 'Sharpened focus and mental clarity' },
      { col1: 'Anesthesia / Downtime', col2: 'None (Daily pills)', col3: 'None (Drive to and from sessions)' }
    ],
    faqs: [
      { q: 'What qualifies as Treatment-Resistant Depression (TRD)?', a: 'TRD is clinically defined when an individual has not achieved adequate symptom relief despite completing at least two adequate trials of antidepressant medications from different classes.' },
      { q: 'Why does TMS work when medications fail?', a: 'Oral medications flood the entire body and must cross the blood-brain barrier, often failing to reach the precise mood circuits in sufficient therapeutic concentrations. TMS delivers concentrated magnetic energy directly to the exact dysfunctional brain circuits.' },
      { q: 'Will my health insurance cover TMS for TRD?', a: 'Yes. Virtually all major commercial health insurers and Medicare in NJ specifically cover TMS for Treatment-Resistant Depression once medication criteria are met.' },
      { q: 'Do I have to stop taking my current antidepressants during TMS?', a: 'No. Most patients continue their current prescribed regimen during TMS therapy. As you achieve remission, Dr. Amin can safely discuss tapering unneeded medications.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-generalized-anxiety',
    name: 'TMS for Generalized Anxiety',
    shortName: 'Generalized Anxiety',
    eyebrow: 'Psychiatry & Anxiety Relief',
    conditionName: 'Generalized Anxiety Disorder (GAD)',
    desc: 'Targeted low-frequency neuromodulation to calm hyperactive right-hemisphere fear networks, quiet persistent worrying, and stop chronic physical anxiety.',
    stats: [
      { num: '40M', label: 'Americans with Severe Anxiety' },
      { num: 'Calming', label: 'Low-Frequency Protocol' },
      { num: 'Zero', label: 'Sedation or Addiction' },
      { num: 'Non-Drug', label: 'Benzodiazepine Alternative' }
    ],
    cards: [
      { title: 'Calming the Hyperactive Fear Circuit', desc: 'Delivering low-frequency inhibitory magnetic pulses to the right dorsolateral prefrontal cortex to quiet racing thoughts.' },
      { title: 'Relief from Physical Anxiety', desc: 'Easing somatic symptoms such as chest tightness, muscle tension, shallow breathing, and gastrointestinal distress.' },
      { title: 'Zero Dependency or Tolerance', desc: 'Unlike benzodiazepines (Xanax, Klonopin, Ativan), TMS carries zero risk of physical dependence, tolerance, or memory fog.' },
      { title: 'Restoring Stress Resilience', desc: 'Helping your central nervous system transition smoothly out of chronic sympathetic "fight-or-flight" overdrive.' },
      { title: 'Effective for Anxious Depression', desc: 'Patients with co-occurring depression and anxiety experience powerful dual-syndrome improvement.' },
      { title: 'Deep Outpatient Relaxation', desc: 'Sessions are peaceful and soothing. Many patients report feeling a noticeable sense of calm during daily treatments.' }
    ],
    protocol: [
      { num: '01', title: 'Anxiety Spectrum Mapping', desc: 'Assessing somatic symptoms, panic frequency, and right-hemisphere cortical excitability.' },
      { num: '02', title: 'Right-Hemisphere Inhibitory TMS', desc: '1Hz inhibitory pulses delivered to calm hyperactive prefrontal alarm circuits.' },
      { num: '03', title: 'Autonomic Balance Tracking', desc: 'Continuous GAD-7 monitoring documenting reductions in worry, physical tension, and sleep restlessness.' }
    ],
    table: [
      { col1: 'Comparison', col2: 'Anti-Anxiety Pills (Benzos/SSRIs)', col3: 'TMS Therapy for Anxiety' },
      { col1: 'Sedation Risk', col2: 'High daytime sedation and sluggishness', col3: 'Zero sedation; drive immediately' },
      { col1: 'Dependence / Addiction', col2: 'High addiction & severe withdrawal risk', col3: 'Non-chemical, zero addiction potential' },
      { col1: 'Durability', col2: 'Wears off in hours; requires daily pills', col3: 'Long-lasting neuroplastic reorganization' }
    ],
    faqs: [
      { q: 'How does TMS calm severe anxiety?', a: 'Anxiety involves hyperactive electrical firing in the right prefrontal cortex and amygdala fear circuits. TMS uses gentle 1Hz low-frequency magnetic pulses to quiet this overactive firing, restoring natural emotional balance.' },
      { q: 'Will TMS make my anxiety or panic worse?', a: 'No. TMS is gentle and calming. In fact, many patients report feeling deeply relaxed during their daily 20-minute sessions.' },
      { q: 'Can TMS help if I have both depression and anxiety?', a: 'Yes. Anxious depression is one of the most common presentations we treat, and bilateral TMS protocols address both mood lifting and anxiety calming simultaneously.' },
      { q: 'Can TMS help me taper off benzodiazepines?', a: 'Many patients use TMS to establish neurological calm, allowing them to work with Dr. Amin to safely reduce or eliminate dependence on sedative medications.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-ocd',
    name: 'TMS for OCD',
    shortName: 'OCD',
    eyebrow: 'Psychiatry & Obsessive Compulsive Care',
    conditionName: 'Obsessive-Compulsive Disorder (OCD)',
    desc: 'FDA-cleared Deep TMS neuromodulation targeting the anterior cingulate cortex and supplementary motor area to break the loop of intrusive thoughts and compulsions.',
    stats: [
      { num: 'FDA', label: 'Cleared for OCD' },
      { num: 'Targeted', label: 'CSTC Loop Regulation' },
      { num: 'Non-Drug', label: 'Breaks Compulsive Loops' },
      { num: 'Synergy', label: 'Enhances ERP Therapy' }
    ],
    cards: [
      { title: 'Silencing Intrusive Thoughts', desc: 'Targeting the hyperactive cortico-striato-thalamo-cortical (CSTC) brain loop that generates relentless obsession.' },
      { title: 'Reducing Compulsive Rituals', desc: 'Dampening the overwhelming urge to perform repetitive checking, washing, counting, or mental rituals.' },
      { title: 'FDA-Cleared Specialized Protocol', desc: 'Utilizes specialized magnetic coil configurations engineered to reach deeper neural networks involved in OCD.' },
      { title: 'Pairing with ERP Therapy', desc: 'Brief customized symptom provocation right before TMS primes the circuit for maximal desensitization.' },
      { title: 'Zero Cognitive Blunting', desc: 'Achieve obsessive relief without the severe emotional numbness, weight gain, or lethargy of high-dose SSRIs.' },
      { title: 'Outpatient Independence', desc: 'Relax in a comfortable treatment suite, listen to music, and return to work or daily activities immediately.' }
    ],
    protocol: [
      { num: '01', title: 'Y-BOCS Assessment & Hierarchy', desc: 'Evaluating obsession triggers and compulsive behaviors using the Yale-Brown Obsessive Compulsive Scale.' },
      { num: '02', title: 'Brief Provocation & Stimulation', desc: 'Mild symptom provocation primes the CSTC loop immediately before receiving magnetic pulses.' },
      { num: '03', title: 'Ritual Reduction Milestones', desc: 'Documenting progressive reductions in time spent on compulsions and distress from intrusive thoughts.' }
    ],
    table: [
      { col1: 'Treatment Approach', col2: 'High-Dose SSRI Medication', col3: 'FDA-Cleared TMS for OCD' },
      { col1: 'Brain Target', col2: 'Systemic neurotransmitter circulation', col3: 'Direct CSTC loop & anterior cingulate cortex' },
      { col1: 'Side Effect Burden', col2: 'High rates of weight gain & sexual dysfunction', col3: 'Zero systemic side effects' },
      { col1: 'Treatment Mechanism', col2: 'Chemical modulation', col3: 'Physics-based neuroplastic remodeling' }
    ],
    faqs: [
      { q: 'How does TMS treat OCD differently than medications?', a: 'Medications only alter chemical levels throughout the entire body. TMS directly targets the overactive cortico-striato-thalamo-cortical (CSTC) circuit that acts as a stuck "error detector," calming the loop and allowing patients to resist compulsions.' },
      { q: 'What is symptom provocation in OCD TMS?', a: 'Before each session, we guide you through a brief, mild exposure to an obsessive thought (e.g., looking at an untidy area). This "activates" the relevant circuit, making it significantly more receptive to magnetic recalibration.' },
      { q: 'Is TMS for OCD covered by insurance in NJ?', a: 'Yes. Major commercial insurance plans and Medicare provide coverage for FDA-cleared OCD TMS when patients have tried standard therapies.' },
      { q: 'Can TMS be combined with ERP therapy?', a: 'Yes. TMS and Exposure and Response Prevention (ERP) work synergistically, making ERP significantly easier and more effective for patients.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-ptsd',
    name: 'TMS for PTSD',
    shortName: 'PTSD',
    eyebrow: 'Psychiatry & Trauma Recovery',
    conditionName: 'Post-Traumatic Stress Disorder (PTSD)',
    desc: 'Cutting-edge neuromodulation to desensitize trauma memory circuits, reduce hyperarousal and intrusive flashbacks, and restore restful sleep for trauma survivors.',
    stats: [
      { num: '13M+', label: 'Americans Living with PTSD' },
      { num: 'Targeted', label: 'Amygdala-Prefrontal Balance' },
      { num: 'Safe', label: 'Non-Invasive Brain Care' },
      { num: 'Non-Drug', label: 'Zero Emotional Blunting' }
    ],
    cards: [
      { title: 'Quelling the Amygdala Alarm', desc: 'Strengthening top-down prefrontal inhibitory control over hyper-reactive limbic fear structures.' },
      { title: 'Flashbacks & Intrusive Memories', desc: 'Diminishing the emotional charge and autonomic panic triggered by traumatic recollections.' },
      { title: 'Hypervigilance & Night Sweats', desc: 'Restoring autonomic equilibrium to ease constant scanning for threats, startle reflexes, and panic.' },
      { title: 'Restorative Sleep & Nightmare Relief', desc: 'Modulating slow-wave cortical rhythms to reduce recurring nocturnal trauma dreams and panic awakenings.' },
      { title: 'Emotional Numbness & Disconnection', desc: 'Rebuilding capacity to feel warmth, love, and safety in relationships with family and friends.' },
      { title: 'Gentle, Respectful Outpatient Care', desc: 'Treatment does not require reliving trauma narratives; magnetic stimulation heals neural circuits biologically.' }
    ],
    protocol: [
      { num: '01', title: 'Trauma Symptom Profiling', desc: 'Comprehensive PCL-5 evaluation measuring intrusive thoughts, avoidance, hypervigilance, and mood.' },
      { num: '02', title: 'Fear-Circuit Neuromodulation', desc: 'Calibrated prefrontal magnetic stimulation to restore inhibitory control over limbic centers.' },
      { num: '03', title: 'Recovery Milestones', desc: 'Weekly tracking of sleep quality, startle reduction, and renewed emotional engagement.' }
    ],
    table: [
      { col1: 'PTSD Symptom Domain', col2: 'Standard Oral Medications', col3: 'TMS Neuromodulation' },
      { col1: 'Hypervigilance & Startle', col2: 'Partially dampened with high sedation', col3: 'Directly calms sympathetic hyperarousal' },
      { col1: 'Nightmares & Sleep Loss', col2: 'Sedatives with tolerance & hangover', col3: 'Restores natural restorative sleep rhythms' },
      { col1: 'Emotional Reconnection', col2: 'Often worsens emotional blunting', col3: 'Re-engages emotional clarity and warmth' }
    ],
    faqs: [
      { q: 'How does TMS heal PTSD in the brain?', a: 'PTSD involves a weakened prefrontal cortex unable to inhibit an overactive amygdala. TMS stimulates prefrontal networks, restoring their ability to signal "you are safe now" and extinguishing chronic fight-or-flight panic.' },
      { q: 'Do I have to talk about my trauma during TMS?', a: 'No. Unlike traditional exposure therapy, TMS works directly on the biological circuits of the brain. You do not have to recount or relive traumatic memories during sessions.' },
      { q: 'Is TMS effective for veterans and first responders?', a: 'Yes. Extensive research and clinical experience demonstrate that TMS is highly effective for combat veterans, first responders, and civilian trauma survivors.' },
      { q: 'Is TMS covered by insurance for trauma and PTSD?', a: 'When PTSD is accompanied by major depressive disorder (which occurs in over 60% of cases), TMS is fully covered by Medicare and major private insurers.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-panic-disorder',
    name: 'TMS for Panic Disorder',
    shortName: 'Panic Disorder',
    eyebrow: 'Psychiatry & Panic Relief',
    conditionName: 'Panic Disorder & Agoraphobia',
    desc: 'Targeted magnetic stimulation to stop sudden autonomic surges, extinguish anticipatory dread, and overcome agoraphobia without sedative dependency.',
    stats: [
      { num: '6M+', label: 'Adults with Panic Attacks' },
      { num: 'Rapid', label: 'Quiets Fight-or-Flight' },
      { num: 'Zero', label: 'Sedative Addiction' },
      { num: 'Non-Drug', label: 'Long-Term Brain Reset' }
    ],
    cards: [
      { title: 'Halting Sudden Autonomic Surges', desc: 'Stabilizing the brainstem and autonomic control centers to eliminate sudden racing heart, shortness of breath, and shaking.' },
      { title: 'Conquering Anticipatory Anxiety', desc: 'Breaking the vicious cycle of "fear of having another attack" that keeps patients trapped at home.' },
      { title: 'Overcoming Agoraphobia', desc: 'Restoring neurological confidence to travel, drive on highways, enter crowded stores, and attend social events.' },
      { title: 'Zero Benzodiazepine Fog', desc: 'Achieving complete freedom from sedative tranquilizers that cause addiction, memory loss, and motor slowing.' },
      { title: 'Hyperventilation & Dizziness Relief', desc: 'Calming cerebral respiratory-control loops that cause air hunger and lightheadedness.' },
      { title: 'Comfortable In-Clinic Experience', desc: 'Relax in our tranquil private treatment suites with compassionate support throughout every session.' }
    ],
    protocol: [
      { num: '01', title: 'Panic Frequency Mapping', desc: 'Assessing panic attack frequency, agoraphobic avoidance triggers, and autonomic triggers.' },
      { num: '02', title: 'Autonomic Calming Protocol', desc: 'Low-frequency inhibitory pulses delivered to downregulate hyperactive fear centers.' },
      { num: '03', title: 'Real-World Expansion', desc: 'Encouraging gradual re-entry into previously avoided situations as neurological panic thresholds normalize.' }
    ],
    table: [
      { col1: 'Panic Intervention', col2: 'Emergency Sedatives (Xanax/Ativan)', col3: 'TMS Neuromodulation' },
      { col1: 'Mechanism', col2: 'Temporary chemical sedation', col3: 'Permanent neuroplastic circuit stabilization' },
      { col1: 'Tolerance & Addiction', col2: 'High risk of severe dependence', col3: 'Zero addictive potential or tolerance' },
      { col1: 'Agoraphobia Relief', col2: 'Temporary avoidance coping', col3: 'Restores true psychological & neurological freedom' }
    ],
    faqs: [
      { q: 'How does TMS prevent panic attacks?', a: 'Panic attacks occur when fear circuits fire false alarms, triggering adrenaline surges. TMS delivers gentle magnetic pulses that recalibrate this threshold, preventing the false alarm from firing.' },
      { q: 'Will I have a panic attack during my TMS appointment?', a: 'Our treatment environment is exceptionally calm and welcoming. Dr. Amin and our team are experienced in guiding anxious patients, and treatments are relaxing and non-provocative.' },
      { q: 'Can TMS help with driving panic or highway phobia?', a: 'Yes. By reducing background nervous system hyperarousal, TMS gives patients the neurological stability needed to overcome driving panic and highway avoidance.' },
      { q: 'Is TMS therapy safe if I have heart palpitations during panic?', a: 'Yes. Panic palpitations are neurological, not cardiac. TMS is localized to the brain, completely non-invasive, and does not stress the heart.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-bipolar-depression',
    name: 'TMS for Bipolar Depression',
    shortName: 'Bipolar Depression',
    eyebrow: 'Psychiatry & Mood Stabilization',
    conditionName: 'Bipolar Depression',
    desc: 'Safe, non-pharmacological neuromodulation to lift the debilitating depressive phase of bipolar disorder without triggering manic or hypomanic switching.',
    stats: [
      { num: 'Low', label: 'Mania Switch Risk' },
      { num: 'FDA', label: 'Evidence-Supported' },
      { num: 'Non-Drug', label: 'Adjunct to Mood Stabilizers' },
      { num: 'Targeted', label: 'Prefrontal Activation' }
    ],
    cards: [
      { title: 'Lifting Bipolar Depressive Crashes', desc: 'Targeting underactive prefrontal networks to break through profound lethargy, despair, and anhedonia.' },
      { title: 'Extremely Low Manic Switch Risk', desc: 'Unlike oral antidepressants which carry significant risks of manic switching, TMS carries a remarkably safe mood-switching profile.' },
      { title: 'Complements Mood Stabilizers', desc: 'Works synergistically with lithium, lamotrigine, and atypical antipsychotics without adding chemical interactions.' },
      { title: 'Restoring Circadian Energy Cycles', desc: 'Helping regulate disrupted day-night sleep cycles and morning motivation.' },
      { title: 'Cognitive Recovery & Clarity', desc: 'Clearing the heavy mental fog and executive paralysis that make holding a job or managing a home difficult.' },
      { title: 'Close Board-Certified Supervision', desc: 'Dr. Amin personally monitors mood trajectories to ensure complete stability throughout treatment.' }
    ],
    protocol: [
      { num: '01', title: 'Bipolar Phenotype Evaluation', desc: 'Evaluating mood stabilizer regimens, past manic/hypomanic history, and current depressive depth.' },
      { num: '02', title: 'Conservative Mood Stimulation', desc: 'Carefully titrated magnetic parameters targeting the left prefrontal cortex with close mood tracking.' },
      { num: '03', title: 'Euthymic Stabilization', desc: 'Consolidating a balanced, euthymic mood state without mood elevation or depressive dips.' }
    ],
    table: [
      { col1: 'Treatment Aspect', col2: 'Traditional Antidepressant Pills', col3: 'TMS for Bipolar Depression' },
      { col1: 'Risk of Manic Switch', col2: 'Moderate to high risk of triggering mania', col3: 'Extremely low switch risk (<1%)' },
      { col1: 'Drug-Drug Interactions', col2: 'Complex interactions with mood stabilizers', col3: 'Zero chemical interactions' },
      { col1: 'Treatment Target', col2: 'Systemic chemical saturation', col3: 'Localized prefrontal circuit activation' }
    ],
    faqs: [
      { q: 'Is TMS safe for Bipolar I and Bipolar II depression?', a: 'Yes. Clinical studies show TMS is safe and effective for bipolar depression, provided patients remain on their maintenance mood stabilizer medication.' },
      { q: 'Can TMS trigger a manic episode?', a: 'Clinical data shows the risk of manic switching with TMS is less than 1%, which is comparable to sham/placebo and significantly safer than oral antidepressants.' },
      { q: 'Do I keep taking my mood stabilizer during TMS?', a: 'Yes. Patients maintain their prescribed mood stabilizers (such as lithium or lamotrigine) to maintain baseline stability while TMS lifts the depressive phase.' },
      { q: 'Is TMS covered by insurance for bipolar depression?', a: 'Coverage varies by carrier. Our team conducts a complimentary insurance pre-check and assists with clinical documentation and appeals.' }
    ]
  },
  {
    folder: 'psychiatry',
    slug: 'tms-for-adhd',
    name: 'TMS for ADHD',
    shortName: 'ADHD',
    eyebrow: 'Psychiatry & Executive Function',
    conditionName: 'Attention-Deficit / Hyperactivity Disorder (ADHD)',
    desc: 'Non-stimulant brain stimulation to enhance prefrontal executive function, strengthen sustained attention, reduce impulsivity, and conquer procrastination.',
    stats: [
      { num: 'Non-Stimulant', label: 'Zero Appetite Loss' },
      { num: 'Prefrontal', label: 'Focus Network Activation' },
      { num: '0', label: 'Addiction or Tolerance' },
      { num: 'Safe', label: 'For Adults & Teens' }
    ],
    cards: [
      { title: 'Strengthening Executive Control', desc: 'Stimulating the dorsolateral prefrontal cortex to enhance task initiation, planning, and goal completion.' },
      { title: 'Sustained Focus & Attention Span', desc: 'Regulating attentional networks to reduce distractibility, mind-wandering, and mental fatigue during work or study.' },
      { title: 'Zero Stimulant Crash or Jitters', desc: 'Avoid the cardiovascular strain, anxiety spikes, appetite suppression, and evening crashes caused by stimulant pills.' },
      { title: 'Overcoming Chronic Procrastination', desc: 'Activating dopamine-modulated prefrontal circuits that generate healthy intrinsic motivation.' },
      { title: 'Impulsivity & Emotional Regulation', desc: 'Strengthening inhibitory control networks to reduce emotional outbursts, restlessness, and impulsive choices.' },
      { title: 'Lasting Cognitive Neuroplasticity', desc: 'Promoting structural synaptic connections that help you retain focus habits long after completing treatment.' }
    ],
    protocol: [
      { num: '01', title: 'Executive Function Testing', desc: 'Evaluating attentional profiles, working memory capacity, and co-occurring anxiety or mood symptoms.' },
      { num: '02', title: 'High-Frequency Prefrontal Protocol', desc: 'High-frequency pulses targeting frontostriatal networks responsible for sustained attention.' },
      { num: '03', title: 'Focus & Productivity Metrics', desc: 'Tracking task completion, organization scores, and workplace/academic performance improvements.' }
    ],
    table: [
      { col1: 'Treatment Option', col2: 'Stimulant Medication (Adderall/Vyvanse)', col3: 'TMS Therapy for ADHD' },
      { col1: 'Cardiovascular Impact', col2: 'Elevated heart rate & blood pressure', col3: 'Zero cardiovascular effects' },
      { col1: 'Appetite & Sleep', col2: 'Appetite suppression & severe insomnia', col3: 'No effect on appetite; improves sleep' },
      { col1: 'Tolerance & Dependence', col2: 'Schedule II controlled substance; tolerance', col3: 'Non-chemical, zero abuse potential' }
    ],
    faqs: [
      { q: 'How does TMS help ADHD without stimulants?', a: 'Stimulants work by temporarily boosting dopamine across the entire brain. TMS uses focused magnetic pulses to directly stimulate the prefrontal cortex and frontostriatal pathways, building long-term synaptic connections for lasting focus.' },
      { q: 'Can adults with ADHD benefit from TMS?', a: 'Yes. Many adult professionals and college students choose TMS to conquer executive dysfunction, task paralysis, and burnout without relying on stimulant medications.' },
      { q: 'Can TMS be used if I have both ADHD and depression?', a: 'Yes. ADHD and depression frequently co-occur. TMS is uniquely suited to treat both conditions simultaneously by stimulating shared prefrontal networks.' },
      { q: 'Is TMS for ADHD covered by health insurance?', a: 'When ADHD is accompanied by clinical depression or anxiety (which occurs in over 70% of adults with ADHD), TMS is covered by Medicare and major commercial insurers in NJ.' }
    ]
  }
];

const serviceImagesMap = {
  'tms-for-stroke-recovery': [
    '/assets/neurology-tms/stroke.png',
    '/assets/neurology-tms/aphasia.png',
    '/assets/neurology-tms/motor-recovery.png'
  ],
  'tms-for-brain-injury-trauma': [
    '/assets/neurology-tms/tbi.png',
    '/assets/neurology-tms/post-concussion.png',
    '/assets/neurology-tms/head-trauma.png',
    '/assets/neurology-tms/recovery.png'
  ],
  'tms-for-parkinsons-symptoms': [
    '/assets/neurology-tms/parkinsons-motor.png',
    '/assets/neurology-tms/parkinsons-tremor.png',
    '/assets/neurology-tms/parkinsons-cognitive.png'
  ],
  'tms-for-alzheimers-dementia': [
    '/assets/neurology-tms/alzheimers-early-stage.png',
    '/assets/neurology-tms/alzheimers-mci.png',
    '/assets/neurology-tms/alzheimers-behavioral.png'
  ],
  'tms-for-migraine': [
    '/assets/neurology-tms/migraine-acute.png',
    '/assets/neurology-tms/migraine-preventative.png',
    '/assets/neurology-tms/migraine-mood.png'
  ],
  'tms-for-movement-disorders': [
    '/assets/neurology-tms/movement-disorder.png',
    '/assets/neurology-tms/tremor.png',
    '/assets/neurology-tms/dystonia.png'
  ],
  'tms-for-neuropathic-pain': [
    '/assets/neurology-tms/neuropathic-pain-nerve.png',
    '/assets/neurology-tms/crps-pain.png'
  ],
  'tms-for-fibromyalgia': [
    '/assets/neurology-tms/fibromyalgia-pain.png',
    '/assets/neurology-tms/fibromyalgia-clinical.png'
  ],
  'tms-for-huntingtons-disease': [
    '/assets/neurology-tms/huntingtons-clinical.png',
    '/assets/neurology-tms/movement-disorder.png'
  ],
  'tms-for-fibromuscular-dysplasia': [
    '/assets/neurology-tms/fmd-clinical.png',
    '/assets/neurology-tms/recovery.png',
    '/assets/neurology-tms/fnd.png'
  ],
  'tms-for-major-depression': [
    '/assets/psychiatry-tms/mdd-brain.png',
    '/assets/psychiatry-tms/mdd-relief.png'
  ],
  'tms-for-treatment-resistant-depression': [
    '/assets/neurology-tms/depression-brain-activity.png',
    '/assets/psychiatry-tms/mdd-relief.png',
    '/assets/psychiatry-tms/mdd-brain.png'
  ],
  'tms-for-generalized-anxiety': [
    '/assets/psychiatry-tms/anxiety-signals.png',
    '/assets/psychiatry-tms/anxiety-focus.png',
    '/assets/images/anxiety-neural-calmness-tms.jpg'
  ],
  'tms-for-ocd': [
    '/assets/psychiatry-tms/ocd-brain.png',
    '/assets/psychiatry-tms/ocd-recovery.png',
    '/assets/neurology-tms/tms_for_ocd_brain.png'
  ],
  'tms-for-ptsd': [
    '/assets/psychiatry-tms/ptsd-brain.png',
    '/assets/psychiatry-tms/ptsd-recovery.png'
  ],
  'tms-for-panic-disorder': [
    '/assets/psychiatry-tms/anxiety-focus.png',
    '/assets/images/anxiety-neural-calmness-tms.jpg',
    '/assets/neurology-tms/depression-brain-activity.png'
  ],
  'tms-for-bipolar-depression': [
    '/assets/images/blog-does-tms-work-for-bipolar-disorder.jpg',
    '/assets/psychiatry-tms/mdd-relief.png',
    '/assets/psychiatry-tms/mdd-brain.png'
  ],
  'tms-for-adhd': [
    '/assets/psychiatry-tms/adhd-brain.png',
    '/assets/images/tms_psychiatry_hero.png'
  ]
};

const clinicImages = [
  {
    src: '/assets/images/clinic-img-4.jpg',
    alt: 'Dr. Ritesh Amin TMS Treatment Suite',
    width: 4032,
    height: 3024
  },
  {
    src: '/assets/images/clinic-img-1.jpg',
    alt: 'Modern Neuromodulation Consultation Suite',
    width: 1024,
    height: 768
  },
  {
    src: '/assets/images/clinic-img-5.jpg',
    alt: 'Private Patient Neuromodulation Suite',
    width: 4032,
    height: 3024
  },
  {
    src: '/assets/images/TMS-new.jpg',
    alt: 'Advanced TMS Brain Stimulation Suite',
    width: 1024,
    height: 683
  },
  {
    src: '/assets/images/magstim device.jpg',
    alt: 'Magstim State-of-the-Art TMS System',
    width: 1920,
    height: 1080
  },
  {
    src: '/assets/neurology-tms/tms-device-patient.png',
    alt: 'Comfortable Non-Invasive Patient Treatment Area',
    width: 1024,
    height: 1024
  }
];

function generateLocationPage(service, city, cityIndex = 0) {
  const prep = getLocationPrep(city); // 'in' for kendall-park, 'near' for rest
  const prepCapitalized = prep.charAt(0).toUpperCase() + prep.slice(1);
  const locationLabel = `${prep} ${city.name}`;
  const locationLabelNJ = `${prep} ${city.name}, NJ`;

  // Condition Image (Section 1: Overview)
  const conditionList = serviceImagesMap[service.slug] || ['/assets/images/tms-therapy.png'];
  const conditionImgSrc = conditionList[cityIndex % conditionList.length];

  // Clinic Image (Section 4: Directions & Visiting Our Clinic)
  const clinicImg = clinicImages[cityIndex % clinicImages.length];

  const safeTitle = (`${service.name} ${locationLabelNJ} | Dr. Ritesh Amin`).replace(/'/g, "\\'");
  let rawDesc = '';
  if (city.slug === 'kendall-park') {
    rawDesc = `FDA-cleared ${service.name} in Kendall Park, NJ at our dedicated medical office on Route 27. Board-certified care with Dr. Ritesh Amin. Call (732) 379-1797.`;
  } else {
    rawDesc = `FDA-cleared ${service.name} near ${city.name}, NJ (${city.county}). Convenient care for ${city.name} residents at our nearby Kendall Park clinic (${city.proximity}). Call (732) 379-1797.`;
  }
  const safeDesc = rawDesc.replace(/'/g, "\\'");

  // Build dropdown options for all 15 cities with in/near rule
  const dropdownOptions = cities.map(c => {
    const isCurrent = c.slug === city.slug;
    return `                        <option value="/${service.folder}/${service.slug}-${c.slug}-nj"${isCurrent ? ' selected' : ''}>${getLocationDropdownOption(service, c)}${isCurrent ? ' (Current Page)' : ''}</option>`;
  }).join('\n');

  // Build grid links for all 15 cities with in/near rule
  const gridLinks = cities.map(c => {
    const isCurrent = c.slug === city.slug;
    return `            <a href="/${service.folder}/${service.slug}-${c.slug}-nj" class="loc-card ${isCurrent ? 'border-gold bg-gold/5 shadow-md' : 'border-gray-200 bg-white hover:border-gold hover:shadow-lg'} p-4 rounded-xl border transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg ${isCurrent ? 'bg-gold text-white' : 'bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white'} flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm ${isCurrent ? 'text-gold-dark font-bold' : 'text-midnight group-hover:text-gold'} transition-colors">${getLocationAnchor(service, c)}</span>
                        <span class="block text-xs text-gray-500">${c.county} &middot; ${c.proximity}</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>`;
  }).join('\n');

  // Stats HTML
  const statsHtml = service.stats.map(s => `            <div class="bi-stat"><div class="bi-stat-num">${s.num}</div><div class="bi-stat-label">${s.label}</div></div>`).join('\n');

  // Cards HTML
  const cardsHtml = service.cards.map(c => `            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h4>${c.title}</h4>
                <p>${c.desc}</p>
            </div>`).join('\n');

  // Protocol HTML
  const protocolHtml = service.protocol.map(p => `            <div class="bi-how-step">
                <div class="bi-how-num">${p.num}</div>
                <h4>${p.title}</h4>
                <p>${p.desc}</p>
            </div>`).join('\n');

  // Table rows HTML
  const tableRowsHtml = service.table.map(r => `                    <tr>
                        <td>${r.col1}</td>
                        <td>${r.col2}</td>
                        <td>${r.col3}</td>
                    </tr>`).join('\n');

  // FAQs HTML
  const faqsHtml = service.faqs.map(f => `            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
                <button class="bi-faq-header w-full flex items-center justify-between p-6 text-left cursor-pointer focus:outline-none">
                    <h3 class="text-lg font-bold text-midnight font-serif">${f.q}</h3>
                    <span class="bi-faq-icon text-gold ml-4 shrink-0 transition-transform duration-300">
                        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div class="bi-faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out opacity-0">
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                        ${f.a}
                    </div>
                </div>
            </div>`).join('\n');

  const siloTitle = service.folder === 'neurology' ? 'Neurology TMS' : 'Psychiatry TMS';
  const siloUrl = service.folder === 'neurology' ? '/neurology-tms-therapy' : '/psychiatry-tms-therapy';

  const badgeText = city.slug === 'kendall-park' 
    ? 'Clinic Location &middot; Kendall Park, NJ &middot; Middlesex County'
    : `Serving Patients Near ${city.name}, NJ &middot; ${city.county}`;

  const heroIntro = city.slug === 'kendall-park'
    ? `Board-certified specialist <a href="/dr-ritesh-amin" class="text-gold hover:underline">Dr. Ritesh Amin</a> delivers advanced, non-invasive Transcranial Magnetic Stimulation (TMS) for ${service.conditionName.toLowerCase()} directly at our dedicated Kendall Park medical suite on Route 27, serving local residents with zero highway commute.`
    : `Board-certified specialist <a href="/dr-ritesh-amin" class="text-gold hover:underline">Dr. Ritesh Amin</a> delivers advanced, non-invasive Transcranial Magnetic Stimulation (TMS) for ${service.conditionName.toLowerCase()} serving patients living near ${city.name} and across Central New Jersey from our nearby Kendall Park clinic (${city.proximity}).`;

  const overviewTitle = city.slug === 'kendall-park'
    ? `${service.name} in Kendall Park, NJ`
    : `${service.name} for Residents Near ${city.name}, NJ`;

  const ctaTitle = city.slug === 'kendall-park'
    ? `Begin Your Care in Kendall Park, NJ`
    : `Begin Your Care Near ${city.name}, NJ`;

  return `<?php
$page_title = '${safeTitle}';
$page_desc  = '${safeDesc}';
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
    .bi-image-wrapper img { max-width: 100%; height: auto; display: block; transition: transform 0.7s ease; }
    .bi-image-wrapper:hover img { transform: scale(1.04); }
    .bi-directions-wrapper { height: 100%; min-height: 380px; max-height: 490px; display: flex; align-items: stretch; }
    .bi-directions-img { width: 100%; height: 100%; min-height: 380px; max-height: 490px; aspect-ratio: 4 / 3; object-fit: cover; object-position: center; display: block; border-radius: 1.5rem; }
    .bi-overview-wrapper { max-width: 480px; margin: 0 auto; }
    .bi-overview-img { width: 100%; max-width: 480px; aspect-ratio: 1 / 1; max-height: 460px; object-fit: cover; object-position: center; display: block; border-radius: 1.5rem; margin: 0 auto; }
    .local-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(37,111,168,0.14); color: var(--color-gold-light); border: 1px solid rgba(93,173,238,0.4); border-radius: 9999px; padding: 0.4rem 1.15rem; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 1.25rem; box-shadow: 0 2px 12px rgba(37,111,168,0.18); }
    .local-badge svg { color: var(--color-gold-light); flex-shrink: 0; }
    .btn-call-outline { display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0.5rem !important; padding: 0.75rem 1.5rem !important; border-radius: 50px !important; font-family: var(--font-sans) !important; font-weight: 600 !important; font-size: 0.875rem !important; text-align: center !important; cursor: pointer !important; background-color: #ffffff !important; color: var(--color-gold) !important; border: 2px solid var(--color-gold) !important; box-shadow: 0 2px 8px rgba(37,111,168,0.12); transition: all 0.3s ease; }
    .btn-call-outline:hover { background-color: var(--color-gold) !important; color: #ffffff !important; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(37,111,168,0.28); }
    .btn-call-outline svg { color: var(--color-gold); transition: color 0.3s ease; }
    .btn-call-outline:hover svg { color: #ffffff !important; }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-cards-grid { grid-template-columns: repeat(2, 1fr); } .bi-how-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bi-how-grid { margin-top: 2.5rem; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; } .bi-stat-num { font-size: 2rem; } .bi-condition h2 { font-size: 1.75rem; } }
';
include __DIR__ . '/../header.php';
?>

<!-- Hero Section -->
<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <div class="local-badge">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>${badgeText}</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">${service.name} ${prep} <span class="text-gold-light">${city.name}, NJ</span></h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/75 max-w-2xl mx-auto leading-relaxed">
                ${heroIntro}
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="/contact" class="btn btn-primary shadow-lg shadow-gold/20">Schedule Consultation</a>
                <a href="tel:+17323791797" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all">Call (732) 379-1797</a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>FDA-Cleared Technology</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>In-Network Insurance Options</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>${city.proximity}</span>
            </div>
        </div>
    </div>
</section>

<!-- Stats Row -->
<section class="py-12 md:py-16 bg-beige-dark" id="stats">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="bi-stats-row reveal">
${statsHtml}
        </div>
    </div>
</section>

<!-- Clinical Overview -->
<div class="bi-condition" id="overview">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">${service.eyebrow}</span>
            <h2>${overviewTitle}</h2>
            <p class="bi-condition-lead mx-auto">${service.desc}</p>
        </div>
        <div class="bi-split reveal" style="grid-template-columns: 1.15fr 0.85fr; align-items: center;">
            <div>
                <p>
                    For residents ${prep} ${city.name}, NJ struggling with ${service.conditionName.toLowerCase()}, traditional medication-based therapies often bring burdensome side effects or plateau prematurely. Our specialized <a href="/${service.folder}/${service.slug}" class="text-gold underline font-semibold">${service.name} program</a> offers a precise, non-invasive alternative that acts directly on the neural circuitry responsible for symptoms.
                </p>
                <p>
                    Dr. Ritesh Amin utilizes cutting-edge brain stimulation coils to recalibrate cortical excitability, restore synaptic connectivity, and enhance neuroplasticity. Each protocol is individually customized to your clinical presentation, medical history, and personal recovery goals.
                </p>
                <div class="bi-callout">
                    <p>
                        <strong>Local Access for ${city.name}:</strong> ${city.locationNote} ${city.travelDetails}
                    </p>
                </div>
            </div>
            <div class="bi-image-wrapper bi-overview-wrapper flex items-center justify-center">
                <img src="${conditionImgSrc}" alt="${service.name} neuromodulation serving ${city.name} NJ" class="bi-overview-img" width="640" height="640" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- Core Treatment Cards -->
<div class="bi-condition bg-beige-dark" id="benefits">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Clinical Benefits</span>
            <h2>Key Clinical Focus Areas</h2>
            <p class="bi-condition-lead mx-auto">Targeting the primary functional, emotional, and cognitive challenges of ${service.conditionName.toLowerCase()}.</p>
        </div>
        <div class="bi-cards-grid reveal">
${cardsHtml}
        </div>
    </div>
</div>

<!-- 3-Phase Protocol -->
<div class="bi-condition" id="protocol">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Structured Care Path</span>
            <h2>Our 3-Phase Treatment Process</h2>
            <p class="bi-condition-lead mx-auto">Physician-led oversight ensuring safety, comfort, and measurable clinical improvement.</p>
        </div>
        <div class="bi-how-grid reveal">
${protocolHtml}
        </div>

        <div class="reveal mt-12">
            <table class="bi-table">
                <thead>
                    <tr><th>Clinical Presentation</th><th>Target Protocol</th><th>Expected Outcome</th></tr>
                </thead>
                <tbody>
${tableRowsHtml}
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Local Directions & Access for City -->
<section class="py-14 md:py-20 bg-beige-dark" id="directions">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10">
            <span class="eyebrow text-gold">Convenient Access</span>
            <h2 class="section-title text-midnight font-serif font-bold">Visiting Our Clinic from ${city.name}, NJ</h2>
            <p class="section-subtitle">Comfortable, dedicated outpatient care designed for simple daily attendance.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch reveal">
            <div class="bg-white p-8 rounded-2xl border border-gold/15 shadow-sm space-y-4 flex flex-col justify-between">
                <div>
                    <h3 class="text-2xl font-serif font-bold text-midnight mb-2">Local Travel Information for ${city.name}</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        Consistent treatment attendance is vital for optimal neuromodulation outcomes. Our convenient Kendall Park clinic (and Edison center) provides stress-free, ground-level access with reserved parking directly outside.
                    </p>
                    <div class="space-y-3 pt-3">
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
                            <div class="text-sm text-gray-700"><strong>Accessibility:</strong> ADA compliant, step-free entry, and handicap parking right at our clinic door.</div>
                        </div>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex flex-wrap gap-4">
                    <a href="/contact" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                    <a href="tel:+17323791797" class="btn-call-outline">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>
            </div>
            <div class="bi-image-wrapper bi-directions-wrapper shadow-lg">
                <img src="${clinicImg.src}" alt="${clinicImg.alt} serving ${city.name} NJ patients" class="bi-directions-img" width="${clinicImg.width || 1024}" height="${clinicImg.height || 768}" loading="lazy">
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
                    <img src="/assets/images/dr-ritesh-hero.webp" alt="Dr. Ritesh Amin" width="480" height="600" loading="lazy" class="w-full h-auto aspect-[4/5] object-cover rounded-2xl">
                </div>
            </div>
            <div class="lg:w-7/12 reveal delay-1">
                <span class="text-gold font-bold tracking-[2px] uppercase text-sm mb-4 block">Medical Director</span>
                <h2 class="text-[2rem] md:text-[2.5rem] leading-tight font-serif font-bold mb-6 text-white">Meet Dr. Ritesh Amin, MD</h2>
                <h3 class="text-xl text-[#c1d9f8] mb-8 font-light border-b border-white/10 pb-6">Board Certified Physician &amp; Neuromodulation Specialist</h3>
                <p class="text-lg text-white/80 leading-relaxed mb-6">
                    With over 15 years of interventional experience, Dr. Ritesh Amin applies tailored, evidence-based TMS protocols to help patients across ${city.name} and Central New Jersey achieve lasting relief from complex psychiatric and neurological conditions.
                </p>
                <div class="flex flex-wrap gap-4 items-center">
                    <a href="/dr-ritesh-amin" class="inline-flex items-center text-gold font-semibold hover:text-white transition-colors gap-2">Read Full Biography <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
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
            <span class="eyebrow">Patient Questions</span>
            <h2 class="section-title text-midnight font-serif font-bold">Frequently Asked Questions for ${city.name}</h2>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
${faqsHtml}
        </div>
    </div>
</section>

<!-- Service Areas Section with Dropdown & Rich Anchor Text -->
<section class="py-14 md:py-20 bg-beige" id="service-areas">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10 text-center">
            <span class="eyebrow text-gold">Regional Coverage</span>
            <h2 class="section-title text-midnight font-serif font-bold">Our Service Areas for ${service.name}</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                In addition to <strong>${city.name}</strong>, Dr. Ritesh Amin provides specialized care across Central New Jersey from our Kendall Park and Edison facilities. Also explore our parent <a href="/${service.folder}/${service.slug}" class="text-gold font-semibold underline">${service.name} overview</a>.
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
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Reclaim Your Well-Being</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">${ctaTitle}</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">
            Experience advanced, non-invasive neuromodulation with Dr. Ritesh Amin. Contact our clinical team today to schedule your consultation.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="/contact" class="btn btn-primary py-5 px-12 text-lg">Book Consultation Today</a>
            <a href="tel:+17323791797" class="btn btn-ghost !border-white/30 !text-white hover:!bg-white hover:!text-midnight py-5 px-8 text-lg">Call (732) 379-1797</a>
        </div>
        <p class="text-sm text-white/50 mt-6">
            View our comprehensive guide on <a href="/${service.folder}/${service.slug}" class="underline hover:text-white">${service.name}</a>.
        </p>
    </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>
`;
}

function generateParentServiceSection(service) {
  // Dropdown options using "in Kendall Park" and "near [Location]"
  const dropdownOptions = cities.map(c => {
    return `                        <option value="/${service.folder}/${service.slug}-${c.slug}-nj">${getLocationDropdownOption(service, c)}</option>`;
  }).join('\n');

  // Grid links using "in Kendall Park" and "near [Location]"
  const gridLinks = cities.map(c => {
    return `            <a href="/${service.folder}/${service.slug}-${c.slug}-nj" class="p-4 rounded-xl border border-gray-200 bg-white hover:border-gold hover:shadow-lg transition-all duration-300 flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-beige-dark text-gold group-hover:bg-gold group-hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    <div>
                        <span class="block font-semibold text-sm text-midnight group-hover:text-gold transition-colors">${getLocationAnchor(service, c)}</span>
                        <span class="block text-xs text-gray-500">${c.county} &middot; ${c.proximity}</span>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-gold group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>`;
  }).join('\n');

  return `<!-- Our Service Areas Section -->
<section class="py-14 md:py-20 bg-beige" id="service-areas">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="section-header center reveal mb-10 text-center">
            <span class="eyebrow text-gold font-sans text-sm font-semibold uppercase tracking-[2px] block mb-2">Areas We Serve</span>
            <h2 class="section-title text-midnight font-serif font-bold text-3xl md:text-4xl mb-4">Our Service Areas for ${service.name}</h2>
            <div class="w-16 h-1 bg-gold mb-6 mx-auto"></div>
            <p class="section-subtitle max-w-2xl mx-auto text-gray-600 leading-relaxed">
                Dr. Ritesh Amin provides specialized, evidence-based care for ${service.conditionName.toLowerCase()} across Central New Jersey from our Kendall Park and Edison clinics. Select your community below to view local service and travel details:
            </p>
        </div>

        <!-- Interactive Service Areas Dropdown -->
        <div class="max-w-2xl mx-auto mb-12 reveal">
            <label for="service-location-select" class="block text-sm font-semibold text-midnight mb-2 text-center">
                Select Your Nearest Location:
            </label>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <select id="service-location-select" class="w-full bg-white border border-gold/40 rounded-xl px-4 py-3.5 text-midnight text-sm font-medium focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 appearance-none cursor-pointer pr-10 shadow-sm" onchange="if(this.value) window.location.href=this.value;">
                        <option value="">-- Choose a Service Location --</option>
${dropdownOptions}
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-gold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <button onclick="var s = document.getElementById('service-location-select'); if(s.value) window.location.href=s.value;" class="btn btn-primary py-3.5 px-6 text-sm shrink-0 font-semibold shadow-md flex items-center justify-center gap-2">
                    <span>Visit Page</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </div>

        <!-- Rich Anchor Text Links Grid for All 15 Areas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 reveal">
${gridLinks}
        </div>
    </div>
</section>`;
}

// ── EXECUTION ──
let totalPagesGenerated = 0;
let parentPagesUpdated = 0;

for (const service of services) {
  const serviceDir = path.join(BASE_DIR, service.folder);
  if (!fs.existsSync(serviceDir)) {
    fs.mkdirSync(serviceDir, { recursive: true });
  }

  // 1. Generate 15 location pages for this service
  for (let cityIndex = 0; cityIndex < cities.length; cityIndex++) {
    const city = cities[cityIndex];
    const filename = `${service.slug}-${city.slug}-nj.php`;
    const filePath = path.join(serviceDir, filename);
    const content = generateLocationPage(service, city, cityIndex);
    fs.writeFileSync(filePath, content, 'utf8');
    totalPagesGenerated++;
  }
  console.log(`[OK] Generated 15 location pages for ${service.name}`);

  // 2. Update parent service page: replace existing or insert new #service-areas
  const parentPath = path.join(serviceDir, `${service.slug}.php`);
  if (fs.existsSync(parentPath)) {
    let parentContent = fs.readFileSync(parentPath, 'utf8');
    const sectionHtml = generateParentServiceSection(service);
    
    if (parentContent.includes('id="service-areas"')) {
      // Replace existing section
      parentContent = parentContent.replace(/<!-- Our Service Areas Section -->[\s\S]*?<\/section>/, sectionHtml);
      if (!parentContent.includes(sectionHtml)) {
        // Fallback replacement by section tag
        parentContent = parentContent.replace(/<section[^>]*id="service-areas"[\s\S]*?<\/section>/, sectionHtml);
      }
      fs.writeFileSync(parentPath, parentContent, 'utf8');
      parentPagesUpdated++;
      console.log(`[UPDATED] Updated Service Areas section in parent: ${service.folder}/${service.slug}.php`);
    } else {
      // Insert right before <script> or before footer include
      if (parentContent.includes('<script>')) {
        parentContent = parentContent.replace('<script>', sectionHtml + '\n<script>');
      } else if (parentContent.includes("include __DIR__ . '/../footer.php';")) {
        parentContent = parentContent.replace("include __DIR__ . '/../footer.php';", sectionHtml + "\ninclude __DIR__ . '/../footer.php';");
      } else if (parentContent.includes("include __DIR__ . '/footer.php';")) {
        parentContent = parentContent.replace("include __DIR__ . '/footer.php';", sectionHtml + "\ninclude __DIR__ . '/footer.php';");
      }

      fs.writeFileSync(parentPath, parentContent, 'utf8');
      parentPagesUpdated++;
      console.log(`[OK] Injected Service Areas section into parent: ${service.folder}/${service.slug}.php`);
    }
  } else {
    console.warn(`[WARN] Parent page not found: ${parentPath}`);
  }
}

console.log(`\n🎉 DONE! Generated ${totalPagesGenerated} location pages and updated ${parentPagesUpdated} parent service pages.`);
