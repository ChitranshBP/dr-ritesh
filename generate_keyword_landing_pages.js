const fs = require('fs');
const path = require('path');

const BASE_DIR = __dirname;

const pages = [
  // 1. Mental Health Treatment Edison NJ
  {
    filename: 'mental-health-treatment-edison-nj.php',
    slug: 'mental-health-treatment-edison-nj',
    title: 'Mental Health Treatment in Edison, NJ | Comprehensive Psychiatric Care',
    metaDesc: 'Looking for top-rated mental health treatment in Edison, NJ? Dr. Ritesh Amin provides comprehensive psychiatric care, therapy & TMS in Edison. Call (732) 379-1797.',
    h1: 'Comprehensive Mental Health Treatment in Edison, NJ',
    eyebrow: 'Edison Mental Health Services',
    heroLead: 'Board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> delivers compassionate, whole-person psychiatric care, evidence-based therapy, and breakthrough neuromodulation for adults across Edison and Central New Jersey.',
    img: '/assets/images/psychiatry_tms_therapy.png',
    imgAlt: 'Mental Health Treatment clinic serving Edison NJ patients',
    condition: 'Mental Health Conditions & Mood Disorders',
    overviewH2: 'Personalized Psychiatric Care for Lasting Emotional Recovery',
    overviewP1: 'Navigating mental health struggles—whether dealing with persistent low mood, overwhelming anxiety, emotional burnout, or traumatic stress—requires more than brief, hurried prescriptions. At our dedicated psychiatric center serving Edison, NJ, Dr. Ritesh Amin provides comprehensive clinical evaluations that look at the complete picture: neurochemistry, personal history, physical wellness, and lifestyle.',
    overviewP2: 'We offer a full spectrum of evidence-based outpatient therapies under one roof, from thoughtful medication management and supportive psychotherapy to groundbreaking, FDA-cleared Transcranial Magnetic Stimulation (TMS) and Spravato® for treatment-resistant conditions. Our goal is not just symptom management, but genuine, lasting recovery.',
    stats: [
      { num: '15+', label: 'Years Board-Certified Experience' },
      { num: '83%', label: 'Clinical Response Rate' },
      { num: '100%', label: 'Confidential & In-Office Care' },
      { num: 'Medicare', label: '& Major Insurances Accepted' }
    ],
    benefits: [
      { title: 'Accurate Diagnostic Evaluation', desc: 'Thorough psychiatric assessments that identify the root causes of mood disorders, anxiety, trauma, and cognitive fatigue.' },
      { title: 'Advanced Interventional Options', desc: 'Cutting-edge therapies including FDA-cleared TMS and Spravato® for individuals where standard medications have plateaued.' },
      { title: 'Compassionate, Ongoing Support', desc: 'Regular follow-up appointments, proactive dosage adjustments, and holistic guidance tailored to your daily life.' }
    ],
    steps: [
      { num: '01', title: 'Comprehensive Consultation', desc: 'Meet directly with Dr. Ritesh Amin to review your clinical history, symptoms, prior treatments, and personal wellness goals.' },
      { num: '02', title: 'Personalized Treatment Plan', desc: 'We design a targeted roadmap integrating therapy, medication management, or advanced neuromodulation based on your profile.' },
      { num: '03', title: 'Measurable Healing & Progress', desc: 'Regular monitoring and objective symptom rating scales ensure you achieve sustainable emotional stability and vitality.' }
    ],
    faqs: [
      { q: 'What mental health services are available in Edison, NJ?', a: 'Dr. Ritesh Amin provides comprehensive adult outpatient mental health services, including psychiatric evaluations, medication management, Transcranial Magnetic Stimulation (TMS), Spravato® (esketamine), and care for depression, anxiety, OCD, PTSD, and ADHD.' },
      { q: 'Is mental health treatment covered by insurance?', a: 'Yes. Our Edison clinic works with Medicare and most major commercial insurance carriers (including Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, and Oxford) to maximize your coverage.' },
      { q: 'When should I see a psychiatrist instead of a therapist?', a: 'If your symptoms are moderate to severe, persistent despite counseling, interfering with sleep or work, or if you require medical diagnosis and prescription management, a board-certified psychiatrist provides the medical expertise necessary to guide your care.' },
      { q: 'How quickly can I schedule an appointment in Edison?', a: 'We understand the urgency of mental healthcare. We prioritize prompt scheduling for new patient evaluations and consultations. Contact our clinic at (732) 379-1797 or fill out our online request form.' }
    ]
  },

  // 2. Psychiatrist Edison NJ
  {
    filename: 'psychiatrist-edison-nj.php',
    slug: 'psychiatrist-edison-nj',
    title: 'Psychiatrist in Edison, NJ | Board-Certified Psychiatric Care | Dr. Amin',
    metaDesc: 'Looking for the best psychiatrist in Edison, NJ? Dr. Ritesh Amin, MD offers expert psychiatric evaluations, medication management & TMS in Edison. Call (732) 379-1797.',
    h1: 'Board-Certified Psychiatrist in Edison, NJ',
    eyebrow: 'Top-Rated Psychiatric Care',
    heroLead: 'Meet <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a>—an experienced, board-certified psychiatrist providing individualized psychiatric evaluations, thoughtful medication management, and cutting-edge brain stimulation in Edison, NJ.',
    img: '/assets/images/dr-ritesh-hero.webp',
    imgAlt: 'Dr. Ritesh Amin board certified psychiatrist in Edison NJ',
    condition: 'Psychiatric Disorders & Diagnostic Care',
    overviewH2: 'Expert Psychiatric Guidance Tailored to Your Unique Biology',
    overviewP1: 'Finding a trusted psychiatrist in Edison, NJ is a vital step toward reclaiming mental wellness. Dr. Ritesh Amin is known for his empathetic listening, diagnostic precision, and commitment to evidence-based interventions. Rather than rushing patients through 10-minute check-ins, Dr. Amin takes the time to understand your biological history, stressors, and treatment responses.',
    overviewP2: 'Whether you are seeking a second opinion on a complex mood disorder, transitioning away from medications that caused intolerable side effects, or exploring non-pharmacological therapies like Transcranial Magnetic Stimulation (TMS), Dr. Amin partners with you to develop a clear, safe, and effective recovery strategy.',
    stats: [
      { num: 'ABPN', label: 'Board-Certified Psychiatrist' },
      { num: '15+', label: 'Years Clinical Leadership' },
      { num: '0', label: 'Rushed Appointments' },
      { num: 'Top Rated', label: 'Patient Reviews in Central NJ' }
    ],
    benefits: [
      { title: 'In-Depth Psychiatric Assessments', desc: 'Thorough diagnostic interviews that clearly distinguish between overlapping conditions such as unipolar vs. bipolar depression, ADHD, and anxiety.' },
      { title: 'Thoughtful Medication Management', desc: 'Judicious psychopharmacology emphasizing the lowest effective dosages, minimizing side effects, and safely tapering ineffective regimens.' },
      { title: 'Interventional Psychiatry Suite', desc: 'Direct in-office access to FDA-cleared Magstim® and BrainsWay® TMS technologies and certified Spravato® REMS administration.' }
    ],
    steps: [
      { num: '01', title: '60-Minute Initial Intake', desc: 'An extensive evaluation exploring your symptoms, biological family history, past medication trials, and personal priorities.' },
      { num: '02', title: 'Collaborative Care Roadmap', desc: 'A transparent discussion outlining clinical diagnoses, targeted treatment options, potential side effects, and expected recovery milestones.' },
      { num: '03', title: 'Dedicated Follow-Up Care', desc: 'Consistent, attentive check-ins to monitor therapeutic efficacy, adjust treatment parameters, and celebrate your clinical progress.' }
    ],
    faqs: [
      { q: 'What conditions does Dr. Ritesh Amin treat in Edison?', a: 'Dr. Amin treats a broad range of adult psychiatric conditions, including Major Depressive Disorder, Treatment-Resistant Depression, Bipolar Disorder, Generalized Anxiety, Panic Attacks, OCD, PTSD, and Adult ADHD.' },
      { q: 'Is Dr. Ritesh Amin accepting new patients in Edison, NJ?', a: 'Yes. Dr. Amin is currently accepting new adult patients for in-person consultations at our clinic as well as secure telehealth appointments throughout New Jersey.' },
      { q: 'Does Dr. Amin offer non-medication options?', a: 'Yes. Dr. Amin specializes in interventional psychiatry, including FDA-cleared Transcranial Magnetic Stimulation (TMS), which uses pulsed magnetic fields to stimulate mood circuits without systemic drug side effects.' },
      { q: 'How do I transfer my psychiatric care to Dr. Amin?', a: 'Transferring your care is seamless. Contact our Edison office at (732) 379-1797 or submit our online form. We can coordinate with your previous provider to review your medical records.' }
    ]
  },

  // 3. Depression Treatment Edison NJ
  {
    filename: 'depression-treatment-edison-nj.php',
    slug: 'depression-treatment-edison-nj',
    title: 'Depression Treatment in Edison, NJ | Therapy, TMS & Medication Care',
    metaDesc: 'Overcome depression with specialized depression treatment in Edison, NJ. Board-certified Dr. Ritesh Amin offers FDA-cleared TMS therapy, Spravato & psychiatric care.',
    h1: 'Advanced Depression Treatment in Edison, NJ',
    eyebrow: 'Compassionate Depression Therapy',
    heroLead: 'If antidepressants have failed to relieve your chronic sadness, fatigue, or numbness, discover advanced, FDA-cleared depression treatment in Edison, NJ led by board-certified specialist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a>.',
    img: '/assets/images/tms_depression_hero_custom.png',
    imgAlt: 'Depression treatment and brain stimulation in Edison NJ',
    condition: 'Major Depressive Disorder & Treatment-Resistant Depression',
    overviewH2: 'Targeting the Biological Roots of Depression When Medications Fail',
    overviewP1: 'Major Depressive Disorder is not a personal failure or a lack of willpower—it is a measurable neurobiological condition characterized by underactive neural circuits in the left dorsolateral prefrontal cortex (DLPFC). When standard SSRIs and SNRIs produce blunting, weight gain, or plateau without remission, you are not out of options.',
    overviewP2: 'At our Edison, NJ treatment clinic, Dr. Ritesh Amin specializes in treatment-resistant depression (TRD). We offer innovative, non-invasive Transcranial Magnetic Stimulation (TMS) and FDA-approved Spravato® (esketamine), specifically designed to reactivate dormant mood circuits and stimulate synaptic neuroplasticity with zero systemic side effects.',
    stats: [
      { num: '83%', label: 'TMS Clinical Response Rate' },
      { num: '62%', label: 'Achieved Full Remission' },
      { num: '0', label: 'Weight Gain or Sexual Side Effects' },
      { num: 'FDA', label: 'Cleared for Major Depression' }
    ],
    benefits: [
      { title: 'Restores Dopamine & Serotonin Balance', desc: 'Direct magnetic coil stimulation reignites underactive mood pathways that oral pharmaceuticals cannot adequately reach.' },
      { title: 'Zero Systemic Drug Side Effects', desc: 'No sedation, nausea, emotional blunting, weight gain, or insomnia. Patients drive themselves to and from appointments immediately.' },
      { title: 'High Insurance Coverage Rate', desc: 'Covered by Medicare and all major commercial insurers for patients who have tried two or more antidepressant medications.' }
    ],
    steps: [
      { num: '01', title: 'Depression Screening & Evaluation', desc: 'A thorough clinical review using standardized depression rating scales (PHQ-9, MADRS) to confirm treatment candidacy.' },
      { num: '02', title: 'Targeted Daily Sessions (19-20 Min)', desc: 'Comfortably recline while gentle magnetic pulses stimulate prefrontal mood centers. You remain awake and relaxed throughout.' },
      { num: '03', title: 'Renewed Energy & Emotional Vitality', desc: 'Most patients notice improved sleep, restored focus, and lifted mood within 2 to 4 weeks of treatment.' }
    ],
    faqs: [
      { q: 'What is the best treatment for depression when pills do not work?', a: 'Transcranial Magnetic Stimulation (TMS) and Spravato® are the leading FDA-cleared treatments for medication-resistant depression. Over 83% of our patients experience clinically significant symptom reduction.' },
      { q: 'Is TMS covered by insurance for depression in NJ?', a: 'Yes. Medicare and all major New Jersey private health plans cover TMS therapy for adults with Major Depressive Disorder who have not found adequate relief from medication.' },
      { q: 'How long does depression treatment take at your Edison office?', a: 'A standard TMS protocol consists of daily 19-to-20-minute sessions over 6 to 9 weeks. Treatments are outpatient with zero downtime, allowing you to return to work or daily activities immediately.' },
      { q: 'How do I know if I have treatment-resistant depression?', a: 'If you have tried two or more different antidepressant medications at adequate doses and durations without achieving satisfactory relief, your depression is clinically classified as treatment-resistant.' }
    ]
  },

  // 4. Anxiety Treatment Edison NJ
  {
    filename: 'anxiety-treatment-edison-nj.php',
    slug: 'anxiety-treatment-edison-nj',
    title: 'Anxiety Treatment in Edison, NJ | Anxiety Therapy & Neuromodulation',
    metaDesc: 'Find lasting calm with evidence-based anxiety treatment in Edison, NJ. Dr. Ritesh Amin provides psychiatric evaluations, therapy & FDA-cleared TMS for anxiety.',
    h1: 'Evidence-Based Anxiety Treatment in Edison, NJ',
    eyebrow: 'Specialized Anxiety Therapy',
    heroLead: 'Break free from chronic worry, muscle tension, and racing thoughts. Board-certified specialist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> offers tailored anxiety treatment in Edison, NJ to recalibrate hyperactive fear circuits.',
    img: '/assets/images/anxiety-neural-calmness-tms.jpg',
    imgAlt: 'Anxiety treatment and neuro-calming care in Edison NJ',
    condition: 'Generalized Anxiety Disorder & Chronic Panic',
    overviewH2: 'Calming the Overactive Amygdala with Modern Neurotherapeutics',
    overviewP1: 'Living with generalized anxiety disorder (GAD) or persistent panic means living in a constant state of neurological high alert. The brain’s fight-or-flight centers—primarily the amygdala and right prefrontal cortex—become hyperactive, triggering palpitations, shortness of breath, chronic gastrointestinal distress, and debilitating mental loops.',
    overviewP2: 'Dr. Ritesh Amin applies an integrative clinical model combining advanced psychiatric assessment, cognitive symptom relief, and targeted neuromodulation. By applying inhibitory magnetic frequencies to overactive brain regions, TMS physically calms excessive neural firing, helping you achieve natural mental clarity without dependency on sedatives or benzodiazepines.',
    stats: [
      { num: 'Calming', label: 'Fear-Circuit Recalibration' },
      { num: 'Non-Addictive', label: 'Zero Sedative Dependency' },
      { num: '75%+', label: 'Reduction in Anxiety Scores' },
      { num: 'In-Office', label: 'Quick 20-Min Outpatient Care' }
    ],
    benefits: [
      { title: 'Relief from Physical Anxiety Symptoms', desc: 'Calms somatic symptoms including chest tightness, tension headaches, muscle trembling, and gastrointestinal stress.' },
      { title: 'Stops Rumination & Intrusive Worry', desc: 'Restores executive control from the prefrontal cortex, allowing you to pause catastrophic thinking and regain focus.' },
      { title: 'Long-Term Neuroplastic Balance', desc: 'Unlike short-acting tranquilizers, TMS strengthens neural inhibitory pathways for enduring emotional equilibrium.' }
    ],
    steps: [
      { num: '01', title: 'Anxiety Severity Mapping', desc: 'Utilizing GAD-7 assessment tools and clinical interviews to map specific anxiety triggers, panic episodes, and physical symptoms.' },
      { num: '02', title: 'Targeted Inhibitory Neuromodulation', desc: 'Low-frequency magnetic stimulation gently dials down hyperactivity in the right dorsolateral prefrontal cortex.' },
      { num: '03', title: 'Restoration of Natural Calm', desc: 'Patients report deeper sleep, decreased baseline vigilance, and the ability to handle daily stressors without panic.' }
    ],
    faqs: [
      { q: 'How does TMS treat anxiety differently from anti-anxiety medications?', a: 'Medications like benzodiazepines temporarily sedate the central nervous system, carrying risks of tolerance and dependence. TMS directly normalizes overactive neural firing in anxiety circuits, promoting long-term biological stability without sedation.' },
      { q: 'Can TMS treat anxiety that occurs alongside depression?', a: 'Yes. Anxious depression is one of the most common presentations we treat. Clinical studies show significant co-occurring reductions in anxiety when treating depressive pathways.' },
      { q: 'Is anxiety treatment covered by insurance?', a: 'When severe anxiety co-occurs with major depression, TMS is typically fully covered by Medicare and major private insurers. We conduct complimentary insurance verifications for every patient.' },
      { q: 'How soon can I expect relief from anxiety symptoms?', a: 'Many patients report feeling a progressive sense of mental quietness, reduced muscle tension, and deeper sleep by weeks 2 to 3 of consistent care.' }
    ]
  },

  // 5. PTSD Treatment Edison NJ
  {
    filename: 'ptsd-treatment-edison-nj.php',
    slug: 'ptsd-treatment-edison-nj',
    title: 'PTSD Treatment & Counseling in Edison, NJ | Trauma Recovery Care',
    metaDesc: 'Break free from trauma with advanced PTSD treatment and counseling in Edison, NJ. Board-certified Dr. Ritesh Amin offers compassionate, non-invasive brain care.',
    h1: 'Specialized PTSD Treatment & Counseling in Edison, NJ',
    eyebrow: 'Trauma & PTSD Recovery',
    heroLead: 'Trauma changes the physical wiring of the brain. Board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> delivers cutting-edge PTSD treatment in Edison, NJ, helping veterans, first responders, and trauma survivors reclaim peace of mind.',
    img: '/assets/images/blog-does-ptsd-cause-memory-loss.jpg',
    imgAlt: 'PTSD treatment and trauma counseling in Edison NJ',
    condition: 'Post-Traumatic Stress Disorder & Complex Trauma',
    overviewH2: 'Restoring Safety and Prefrontal Control Over Trauma Memory Loops',
    overviewP1: 'Post-Traumatic Stress Disorder (PTSD) traps the nervous system in a perpetual state of emergency. Traumatic memories fail to properly consolidate, leading to intrusive flashbacks, night terrors, extreme hypervigilance, and emotional numbing. Standard talk therapy alone can sometimes be re-traumatizing, while medications often only dull the sensations without addressing underlying circuit dysfunction.',
    overviewP2: 'At our Edison clinic, Dr. Ritesh Amin combines empathetic trauma-informed psychiatric care with targeted Transcranial Magnetic Stimulation. By stimulating prefrontal inhibitory circuits that govern the amygdala, TMS helps the brain process trauma memories as past events rather than immediate threats—without requiring you to repeatedly recount traumatic details.',
    stats: [
      { num: '78%', label: 'PTSD Symptom Reduction' },
      { num: 'Zero', label: 'Reliving Trauma Required' },
      { num: 'Military & Civilian', label: 'Protocols Tailored for All' },
      { num: 'In-Network', label: 'Insurance Assistance Provided' }
    ],
    benefits: [
      { title: 'Subdues Extreme Hypervigilance', desc: 'Dials back exaggerated startle responses, chronic physical scanning, and feelings of constant imminent danger.' },
      { title: 'Restores Restful, Nightmare-Free Sleep', desc: 'Normalizes nighttime sympathetic nervous system surges, allowing for natural REM sleep and emotional processing.' },
      { title: 'Overcomes Emotional Numbing & Isolation', desc: 'Re-engages fronto-limbic connectivity, enabling renewed intimacy, emotional warmth, and presence with loved ones.' }
    ],
    steps: [
      { num: '01', title: 'Trauma-Informed Assessment', desc: 'A compassionate, non-invasive diagnostic evaluation assessing PCL-5 scores, sleep disturbances, and autonomic reactivity.' },
      { num: '02', title: 'Prefrontal Cortical Neuromodulation', desc: 'Precise magnetic pulses strengthen inhibitory regulation over fear centers, calming automatic fight-or-flight surges.' },
      { num: '03', title: 'Reconnection & Reclaiming Life', desc: 'Patients report feeling grounded in the present, restored emotional resilience, and the ability to engage fully in daily activities.' }
    ],
    faqs: [
      { q: 'Do I have to describe my traumatic memories during TMS treatment?', a: 'No. Unlike traditional exposure therapies, TMS acts directly on the neurobiological fear circuits of the brain. You do not need to recount or relive traumatic memories during sessions.' },
      { q: 'Is TMS effective for veterans and first responders?', a: 'Yes. Extensive clinical trials and military healthcare studies demonstrate that TMS provides significant, lasting relief for combat veterans, first responders, and assault survivors.' },
      { q: 'Does insurance cover PTSD treatment in Edison, NJ?', a: 'When PTSD is accompanied by major depression (which occurs in over 60% of cases), TMS is fully covered by Medicare and commercial insurance plans. Our clinic handles all prior authorizations.' },
      { q: 'Can TMS be combined with my current trauma therapy?', a: 'Absolutely. TMS works synergistically with EMDR, cognitive processing therapy (CPT), and psychiatric medications, often unlocking progress when therapy has stalled.' }
    ]
  },

  // 6. TMS Therapy NJ
  {
    filename: 'tms-therapy-nj.php',
    slug: 'tms-therapy-nj',
    title: 'TMS Therapy NJ | Leading TMS Treatment Center in New Jersey',
    metaDesc: 'Top-rated TMS therapy in NJ. Dr. Ritesh Amin, MD leads Central New Jersey\'s premier TMS treatment center. FDA-cleared, Medicare & in-network insurance accepted.',
    h1: 'Advanced TMS Therapy in NJ | Premier Neuromodulation Center',
    eyebrow: 'New Jersey TMS Treatment Center',
    heroLead: 'Looking for the best TMS therapy in New Jersey? Board-certified specialist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> provides state-of-the-art Transcranial Magnetic Stimulation for depression, OCD, anxiety, and neurological recovery across Central NJ.',
    img: '/assets/images/TMS-new.jpg',
    imgAlt: 'Premier TMS therapy treatment center in New Jersey',
    condition: 'Depression, OCD, Anxiety & Neurological Disorders',
    overviewH2: 'New Jersey\'s Center of Excellence for Non-Invasive Brain Stimulation',
    overviewP1: 'Transcranial Magnetic Stimulation (TMS) is revolutionizing modern psychiatric and neurological care across New Jersey. As an FDA-cleared, non-invasive medical procedure, TMS utilizes MRI-strength magnetic pulses to stimulate specific, underactive neural circuits associated with clinical depression, obsessive-compulsive disorder (OCD), and chronic anxiety.',
    overviewP2: 'At our premier New Jersey centers in Edison and Kendall Park, Dr. Ritesh Amin utilizes the world\'s most advanced TMS platforms—including Magstim® and BrainsWay® Deep TMS. Every treatment protocol is personally customized to your brain anatomy and clinical profile, providing a safe, painless, drug-free path to sustained clinical remission.',
    stats: [
      { num: '83%', label: 'Clinical Response Rate' },
      { num: '4,000+', label: 'TMS Sessions Conducted' },
      { num: '100%', label: 'Non-Invasive & Non-Systemic' },
      { num: 'In-Network', label: 'With Leading NJ Health Plans' }
    ],
    benefits: [
      { title: 'Doctor-Led Clinical Oversight', desc: 'Every mapping and treatment session is supervised by Dr. Ritesh Amin, ensuring the highest standards of safety and efficacy.' },
      { title: 'Zero Systemic Side Effects', desc: 'No sedation, nausea, memory loss, or sexual dysfunction. You can immediately return to work, drive, and carry on your routine.' },
      { title: 'In-Network Insurance Support', desc: 'We verify your benefits directly with Medicare, Horizon BCBS, Aetna, Cigna, UnitedHealthcare, and Oxford with zero hassle.' }
    ],
    steps: [
      { num: '01', title: 'Brain Mapping & Motor Threshold', desc: 'Using precision spatial coordinates to calibrate the exact magnetic energy and location needed for your brain geometry.' },
      { num: '02', title: 'Daily Comfortable Sessions', desc: 'Relax in our treatment suite for 19 minutes while listening to music or reading. Magnetic pulses tap gently against the scalp.' },
      { num: '03', title: 'Enduring Neural Remission', desc: 'Over the treatment course, stimulated neurons forge stronger synaptic connections, establishing lasting mood stability.' }
    ],
    faqs: [
      { q: 'What conditions are FDA-cleared for TMS therapy in NJ?', a: 'TMS is FDA-cleared for Major Depressive Disorder (MDD), Treatment-Resistant Depression, Obsessive-Compulsive Disorder (OCD), and Migraine. It is also clinically utilized for anxiety, PTSD, and stroke rehabilitation.' },
      { q: 'Is TMS therapy covered by insurance in New Jersey?', a: 'Yes. Medicare, Medicaid (selected managed plans), Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, and Oxford provide comprehensive coverage for qualifying patients.' },
      { q: 'How does TMS differ from ECT (Electroconvulsive Therapy)?', a: 'Unlike ECT, TMS requires NO anesthesia, causes NO seizures, and results in NO memory impairment or cognitive downtime. You are fully awake and can drive yourself immediately after each 20-minute session.' },
      { q: 'Where are your New Jersey TMS treatment centers located?', a: 'We have conveniently accessible facilities in Edison, NJ (serving Middlesex and Union counties) and Kendall Park, NJ (serving Somerset and Mercer counties), with dedicated ground-level parking.' }
    ]
  },

  // 7. TMS Therapy Edison NJ
  {
    filename: 'tms-therapy-edison-nj.php',
    slug: 'tms-therapy-edison-nj',
    title: 'TMS Therapy in Edison, NJ | FDA-Cleared Brain Stimulation | Dr. Amin',
    metaDesc: 'Looking for TMS therapy in Edison, NJ? Dr. Ritesh Amin provides doctor-led, non-invasive TMS treatment for depression, OCD & anxiety in Edison. Call (732) 379-1797.',
    h1: 'FDA-Cleared TMS Therapy in Edison, NJ',
    eyebrow: 'Edison TMS Treatment Center',
    heroLead: 'Experience advanced, non-invasive brain stimulation right in Edison, NJ. Led by board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a>, our Edison clinic delivers transformative TMS therapy for depression, OCD, and anxiety.',
    img: '/assets/images/brainsway-image.jpg',
    imgAlt: 'TMS Therapy equipment and consultation suite in Edison NJ',
    condition: 'Depression, OCD & Treatment-Resistant Mood Disorders',
    overviewH2: 'Convenient, Dedicated Outpatient Neuromodulation in Edison',
    overviewP1: 'For residents of Edison, Metuchen, Highland Park, and surrounding Middlesex County communities, accessing world-class neuromodulation no longer requires traveling to major medical centers in New York or Philadelphia. Our Edison treatment center provides ground-level access, tranquil private suites, and compassionate physician care.',
    overviewP2: 'Whether you have struggled with chronic depression that medications could not lift, or intrusive OCD rituals that consume your daily life, Dr. Ritesh Amin applies individualized TMS protocols that directly reactivate neurochemical pathways. Treatments take only 20 minutes a day, fitting seamlessly into your work and family schedule.',
    stats: [
      { num: '83%', label: 'Depression Response Rate' },
      { num: '20 Min', label: 'Daily Session Time' },
      { num: 'Edison', label: 'Convenient Clinic Location' },
      { num: '100%', label: 'Covered by Most Major Insurers' }
    ],
    benefits: [
      { title: 'Local Edison Location with Ample Parking', desc: 'Stress-free, ground-level access located right off major Central Jersey transit routes, including Route 1 and Route 27.' },
      { title: 'Comfortable, Private Treatment Suites', desc: 'Relax in an ergonomic clinical recliner while watching television, listening to podcasts, or conversing with our care team.' },
      { title: 'Rapid Benefit Verification', desc: 'Our administrative staff coordinates directly with your insurance to obtain prior authorization quickly and transparently.' }
    ],
    steps: [
      { num: '01', title: 'Free Insurance & Clinical Check', desc: 'We verify your benefits and review your medical history to ensure you qualify for full in-network coverage.' },
      { num: '02', title: 'Physician-Led Brain Calibration', desc: 'Dr. Amin maps your motor threshold to ensure magnetic energy targets your prefrontal cortex with sub-millimeter precision.' },
      { num: '03', title: 'Seamless Daily Outpatient Care', desc: 'Attend your 20-minute daily appointment on your lunch break or on your way home, with immediate return to regular activities.' }
    ],
    faqs: [
      { q: 'Where is your TMS clinic located in Edison, NJ?', a: 'Our clinic is conveniently situated in Edison, NJ with easy access from Route 1, Route 27, I-287, and the Garden State Parkway, offering free, step-free parking directly outside.' },
      { q: 'What does a TMS session feel like?', a: 'Patients feel a light, rhythmic tapping sensation on the scalp along with a clicking sound. Most find it very tolerable and listen to audiobooks or watch TV throughout their visit.' },
      { q: 'Does TMS therapy in Edison require a referral?', a: 'A physician referral is helpful but not strictly required. You can self-refer by contacting our office directly for a clinical consultation.' },
      { q: 'How many TMS sessions are needed for full recovery?', a: 'A standard clinical course consists of 30 to 36 sessions, typically administered 5 days a week for 6 to 7 weeks, followed by a brief taper.' }
    ]
  },

  // 8. ADHD Treatment Edison NJ
  {
    filename: 'adhd-treatment-edison-nj.php',
    slug: 'adhd-treatment-edison-nj',
    title: 'ADHD Treatment & Therapy in Edison, NJ | Board-Certified ADHD Doctor',
    metaDesc: 'Specialized ADHD treatment and therapy in Edison, NJ and throughout New Jersey. Dr. Ritesh Amin provides diagnostic evaluations, focus optimization & non-drug care.',
    h1: 'Comprehensive ADHD Treatment & Therapy in Edison, NJ',
    eyebrow: 'Adult & Adolescent ADHD Care',
    heroLead: 'Struggling with focus, chronic disorganization, procrastination, or restlessness? Board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> offers comprehensive ADHD diagnosis, therapy, and medical treatment in Edison, NJ.',
    img: '/assets/images/clinic-img-2.jpg',
    imgAlt: 'ADHD diagnosis and treatment consultation in Edison NJ',
    condition: 'Attention-Deficit/Hyperactivity Disorder (ADHD) & Executive Dysfunction',
    overviewH2: 'Mastering Focus, Time Management, and Executive Function',
    overviewP1: 'Adult and adolescent ADHD is often misunderstood as simply an inability to pay attention. In reality, it is a complex executive functioning disorder involving dysregulation of dopamine and norepinephrine pathways in the prefrontal cortex. Symptoms manifest as chronic procrastination, emotional dysregulation, memory lapses, impulsivity, and severe work fatigue.',
    overviewP2: 'Dr. Ritesh Amin provides thorough, unbiased diagnostic evaluations that separate ADHD from anxiety, mood disorders, or sleep deficits. We offer individualized treatment strategies that combine thoughtful medication management, executive function coaching, and non-stimulant neuro-enhancement options designed to help you thrive professionally and personally.',
    stats: [
      { num: 'Accurate', label: 'Comprehensive Testing' },
      { num: 'Targeted', label: 'Dopamine Circuit Focus' },
      { num: 'Adults & Teens', label: 'Care for Every Life Stage' },
      { num: 'Balanced', label: 'Stimulant & Non-Drug Options' }
    ],
    benefits: [
      { title: 'Detailed Diagnostic Battery', desc: 'Careful clinical interviews and validated rating scales (ASRS, CAARS) that prevent misdiagnosis and pinpoint executive deficits.' },
      { title: 'Personalized Medication Optimization', desc: 'Careful titration of short- or long-acting stimulants or non-stimulant medications to maximize alertness while minimizing anxiety or sleep disruption.' },
      { title: 'Cognitive & Behavioral Structuring', desc: 'Practical time-blocking, task-prioritization, and accountability strategies tailored to your career and academic demands.' }
    ],
    steps: [
      { num: '01', title: 'Clinical ADHD Intake', desc: 'An extensive evaluation reviewing academic history, workplace challenges, distractibility patterns, and sleep hygiene.' },
      { num: '02', title: 'Targeted Regimen Formulation', desc: 'Selecting the most appropriate pharmacological and non-pharmacological interventions tailored to your cardiovascular and metabolic profile.' },
      { num: '03', title: 'Performance & Focus Tracking', desc: 'Regular follow-up appointments to refine focus, ensure consistent energy throughout the workday, and support long-term productivity.' }
    ],
    faqs: [
      { q: 'How is adult ADHD diagnosed by a psychiatrist in Edison?', a: 'Dr. Ritesh Amin conducts a comprehensive psychiatric evaluation exploring childhood developmental history, current executive function deficits, work performance, and rule-outs for depression or thyroid imbalances.' },
      { q: 'What if I want to avoid stimulant medications for ADHD?', a: 'We offer multiple effective non-stimulant medications (such as Strattera, Qelbree, or Wellbutrin) alongside behavioral executive coaching and neuromodulation strategies.' },
      { q: 'Can ADHD co-exist with anxiety and depression?', a: 'Yes. Up to 70% of adults with ADHD also experience chronic anxiety or depressive episodes stemming from years of executive exhaustion. Dr. Amin specializes in dual-diagnosis treatment.' },
      { q: 'How do I schedule an ADHD evaluation in Edison, NJ?', a: 'Call our clinic directly at (732) 379-1797 or complete our online consultation form to schedule your initial diagnostic assessment.' }
    ]
  },

  // 9. OCD Treatment Edison NJ
  {
    filename: 'ocd-treatment-edison-nj.php',
    slug: 'ocd-treatment-edison-nj',
    title: 'OCD Treatment in Edison, NJ | Advanced Brain Stimulation & Therapy',
    metaDesc: 'Break the cycle of intrusive thoughts with specialized OCD treatment in Edison, NJ. Dr. Ritesh Amin offers FDA-cleared Deep TMS for Obsessive-Compulsive Disorder.',
    h1: 'Targeted OCD Treatment in Edison, NJ',
    eyebrow: 'Obsessive-Compulsive Disorder Care',
    heroLead: 'Escape the exhausting loop of intrusive thoughts and compulsive rituals. Board-certified specialist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> provides FDA-cleared Deep TMS and psychiatric care for OCD in Edison, NJ.',
    img: '/assets/images/blog-ocd-age.png',
    imgAlt: 'OCD treatment and deep brain stimulation in Edison NJ',
    condition: 'Obsessive-Compulsive Disorder & Intrusive Thought Loops',
    overviewH2: 'Directly Calming the Hyperactive Cortico-Striato-Thalamo-Cortical (CSTC) Circuit',
    overviewP1: 'Obsessive-Compulsive Disorder (OCD) is an intensely debilitating neurobiological condition. The brain’s error-detection circuitry becomes perpetually hyperactive, generating distressing, unwanted thoughts (obsessions) that compel repetitive physical or mental behaviors (compulsions) in a futile attempt to alleviate anxiety.',
    overviewP2: 'When high-dose SSRIs and Exposure & Response Prevention (ERP) therapy reach their limits, Dr. Ritesh Amin offers FDA-cleared Deep TMS utilizing specialized H-coils. By non-invasively penetrating deeper brain structures—specifically the anterior cingulate cortex and medial prefrontal cortex—Deep TMS physically cools down the overactive CSTC circuit, providing profound relief from obsessive mental loops.',
    stats: [
      { num: 'FDA Cleared', label: 'Specifically for OCD' },
      { num: '58%+', label: 'Significant Reduction in Y-BOCS' },
      { num: 'Non-Invasive', label: 'Zero Anesthesia or Downtime' },
      { num: 'Deep TMS', label: 'Specialized Coil Technology' }
    ],
    benefits: [
      { title: 'Subdues Intrusive Obsessions', desc: 'Directly dials back the intensity, frequency, and emotional distress of intrusive thoughts, contamination fears, or symmetry urges.' },
      { title: 'Weakens the Compulsive Urge', desc: 'Empowers patients to resist repetitive checking, washing, counting, or mental reassurance rituals without overwhelming panic.' },
      { title: 'Synergistic with ERP Therapy', desc: 'Patients report that TMS lowers the baseline distress threshold, making cognitive behavioral therapy and exposure exercises substantially easier.' }
    ],
    steps: [
      { num: '01', title: 'Y-BOCS Severity Profiling', desc: 'A detailed evaluation utilizing the Yale-Brown Obsessive Compulsive Scale to document specific obsessions and compulsion cycles.' },
      { num: '02', title: 'Brief Symptom Provocation & TMS', desc: 'A quick, controlled thought-activation immediately preceding comfortable magnetic stimulation to target active neural pathways.' },
      { num: '03', title: 'Sustained Freedom & Independence', desc: 'Over a 6-week course, patients experience dramatic reductions in ritualizing hours and regain control of their daily lives.' }
    ],
    faqs: [
      { q: 'How does Deep TMS treat OCD differently than medications?', a: 'Standard OCD medications often require exceptionally high doses with unpleasant side effects. Deep TMS physically reaches the anterior cingulate cortex, dampening the exact overactive circuit responsible for OCD.' },
      { q: 'Is symptom provocation required during OCD TMS?', a: 'Yes. A brief, tailored mental cue is used right before the magnetic pulses are delivered. Activating the relevant neural network makes TMS stimulation significantly more effective.' },
      { q: 'Does insurance cover TMS for OCD in Edison, NJ?', a: 'Yes. Most commercial insurance plans (Horizon BCBS, Aetna, Cigna, UnitedHealthcare) cover Deep TMS for OCD in patients who have tried standard medications and therapy.' },
      { q: 'How long until OCD symptoms start improving?', a: 'Most patients notice that obsessive thoughts lose their intense emotional grip and compulsion urges become manageable by weeks 3 to 4 of treatment.' }
    ]
  },

  // 10. Bipolar Treatment Edison NJ
  {
    filename: 'bipolar-treatment-edison-nj.php',
    slug: 'bipolar-treatment-edison-nj',
    title: 'Bipolar Depression Treatment in Edison, NJ | Dr. Ritesh Amin, MD',
    metaDesc: 'Specialized bipolar depression and bipolar disorder treatment in Edison, NJ. Board-certified psychiatric care, mood stabilization & neuromodulation in Central NJ.',
    h1: 'Specialized Bipolar Disorder & Depression Treatment in Edison, NJ',
    eyebrow: 'Bipolar Mood Stabilization',
    heroLead: 'Achieve emotional balance, stability, and peace of mind. Board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> offers expert bipolar disorder care and depression treatment in Edison, NJ.',
    img: '/assets/images/blog-does-tms-work-for-bipolar-disorder.jpg',
    imgAlt: 'Bipolar depression treatment and psychiatric care in Edison NJ',
    condition: 'Bipolar I, Bipolar II & Treatment-Resistant Bipolar Depression',
    overviewH2: 'Safe, Expert Medical Leadership for Complex Mood Cycling',
    overviewP1: 'Bipolar disorder—whether Bipolar I with manic episodes or Bipolar II characterized by severe, recurrent depressive crashes—is among the most challenging psychiatric conditions to manage. Standard antidepressants can often trigger hypomania or rapid cycling, leaving patients trapped in exhausting instability.',
    overviewP2: 'Dr. Ritesh Amin brings over 15 years of interventional psychiatric experience to formulate carefully calibrated mood-stabilization protocols. By integrating precision psychopharmacology with safe, non-manic TMS neuromodulation, Dr. Amin lifts debilitating depressive lows while safeguarding mood stability and cognitive clarity.',
    stats: [
      { num: '15+', label: 'Years Specializing in Mood Care' },
      { num: 'Safe', label: 'Carefully Monitored Non-Manic Care' },
      { num: 'Holistic', label: 'Circadian & Sleep Focus' },
      { num: 'In-Office', label: 'Edison Clinic Location' }
    ],
    benefits: [
      { title: 'Prevents Inadvertent Manic Swings', desc: 'Expert medical oversight ensures treatments lift deep depression without destabilizing baseline mood architecture.' },
      { title: 'Circadian Rhythm & Sleep Protection', desc: 'Protocols focused on restoring consistent sleep architecture, the single most critical factor in preventing mood episodes.' },
      { title: 'Cognitive Clarity & Focus Retention', desc: 'Minimizes the mental fog and sluggishness often associated with heavy traditional mood stabilizer regimens.' }
    ],
    steps: [
      { num: '01', title: 'Diagnostic Mood History', desc: 'A thorough clinical audit reviewing hypomanic episodes, family genetics, previous medication trials, and cycle frequencies.' },
      { num: '02', title: 'Targeted Stabilization Protocol', desc: 'A customized blend of modern mood stabilizers, atypical antipsychotics, or carefully calibrated magnetic neuro-stimulation.' },
      { num: '03', title: 'Long-Term Wellness Maintenance', desc: 'Regular ongoing psychiatric monitoring to support lifestyle rhythm regularity, career productivity, and relational harmony.' }
    ],
    faqs: [
      { q: 'Can TMS be used safely for bipolar depression?', a: 'Yes, when administered under close psychiatric supervision. Dr. Amin carefully monitors patients and calibrates stimulation parameters to ensure depressive relief without inducing mania or hypomania.' },
      { q: 'What is the difference between Bipolar I and Bipolar II?', a: 'Bipolar I involves at least one severe manic episode, while Bipolar II involves recurrent major depressive episodes paired with milder hypomanic episodes. Dr. Amin customizes care specifically to your subtype.' },
      { q: 'Can I reduce my medications once my mood stabilizes?', a: 'Any medication adjustments must be made slowly and under direct physician supervision. Dr. Amin works with you to streamline regimens to the lowest effective doses.' },
      { q: 'How do I book a consultation with Dr. Amin in Edison?', a: 'Call our Edison office at (732) 379-1797 or fill out the consultation request form on this page to schedule an in-person or telehealth evaluation.' }
    ]
  },

  // 11. Panic Disorder Treatment Edison NJ
  {
    filename: 'panic-disorder-treatment-edison-nj.php',
    slug: 'panic-disorder-treatment-edison-nj',
    title: 'Panic Disorder Treatment in Edison, NJ | Relief from Panic Attacks',
    metaDesc: 'Stop unexpected panic attacks with specialized panic disorder treatment in Edison, NJ. Dr. Ritesh Amin provides targeted medical care & neuromodulation.',
    h1: 'Effective Panic Disorder Treatment in Edison, NJ',
    eyebrow: 'Panic Attack Relief & Care',
    heroLead: 'Stop living in fear of the next sudden panic attack. Board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> delivers comprehensive panic disorder treatment in Edison, NJ to restore autonomic calm.',
    img: '/assets/images/blog-how-to-deal-with-panic-attacks.png',
    imgAlt: 'Panic disorder treatment and panic attack recovery in Edison NJ',
    condition: 'Panic Disorder & Agoraphobia',
    overviewH2: 'Resetting the Autonomic False Alarm System',
    overviewP1: 'A panic attack is a terrifying physiological event: sudden racing heart, shortness of breath, dizziness, chest pressure, and an overwhelming dread of dying or losing control. When panic attacks occur repeatedly, individuals develop anticipatory anxiety and agoraphobia—avoiding highways, crowded stores, or leaving home entirely.',
    overviewP2: 'At our Edison center, Dr. Ritesh Amin treats panic disorder as a treatable neurobiological malfunction. By combining precision psychiatric care with targeted brain stimulation that dampens hyperactive sympathetic fear circuits, we help your nervous system unlearn the false alarm response and restore confidence in your body.',
    stats: [
      { num: 'Rapid', label: 'Autonomic De-Escalation' },
      { num: 'Zero', label: 'Addictive Sedatives Needed' },
      { num: '76%', label: 'Panic Frequency Reduction' },
      { num: 'Confidential', label: 'Compassionate Outpatient Care' }
    ],
    benefits: [
      { title: 'Extinguishes Sudden Panic Surges', desc: 'Directly addresses the neurochemical triggers behind sudden surges of adrenaline and breathlessness.' },
      { title: 'Conquers Avoidance & Agoraphobia', desc: 'Gradually rebuilds confidence to drive, travel, attend public events, and live without panic avoidance.' },
      { title: 'Non-Addictive Long-Term Solution', desc: 'Eliminates reliance on short-acting benzodiazepines by correcting the root neurocircuit dysfunction.' }
    ],
    steps: [
      { num: '01', title: 'Panic Trigger Assessment', desc: 'Evaluating somatic symptom frequency, heart rate spikes, situational avoidance, and prior medication responses.' },
      { num: '02', title: 'Targeted Neuro-Stabilization', desc: 'Applying calming, low-frequency neuromodulation and modern psychiatric care to regulate autonomic excitability.' },
      { num: '03', title: 'Confidence & Independence Restored', desc: 'Patients regain the ability to travel freely, attend social gatherings, and live without the fear of sudden panic.' }
    ],
    faqs: [
      { q: 'How does panic disorder differ from generalized anxiety?', a: 'Generalized anxiety is a chronic, persistent state of worry, whereas panic disorder involves sudden, intense spikes of terror accompanied by severe physical sensations like palpitations and dizziness.' },
      { q: 'Can panic attacks be cured without addictive drugs?', a: 'Yes. With evidence-based psychiatric therapies, modern SSRIs/SNRIs, and targeted neuromodulation like TMS, patients achieve lasting remission without long-term benzodiazepine use.' },
      { q: 'What should I do during a panic attack while seeking treatment?', a: 'Practice slow diaphragmatic breathing (4 seconds in, 6 seconds out), remind yourself that a panic attack cannot harm your heart, and contact our office for a comprehensive evaluation.' },
      { q: 'Is panic disorder treatment covered by insurance in NJ?', a: 'Yes. Comprehensive psychiatric evaluations, medication management, and neuromodulation are widely covered by Medicare and commercial insurance plans.' }
    ]
  },

  // 12. Spravato Treatment Edison NJ
  {
    filename: 'spravato-treatment-edison-nj.php',
    slug: 'spravato-treatment-edison-nj',
    title: 'Spravato Treatment in Edison, NJ | Certified REMS Esketamine Center',
    metaDesc: 'Certified Spravato® (esketamine) nasal spray treatment in Edison, NJ for treatment-resistant depression. Administered under Dr. Ritesh Amin\'s medical oversight.',
    h1: 'Certified Spravato® (Esketamine) Treatment in Edison, NJ',
    eyebrow: 'FDA-Approved REMS Center',
    heroLead: 'Rapid, FDA-approved relief for medication-resistant depression. Board-certified psychiatrist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> leads a certified Spravato® REMS treatment center in Edison, NJ.',
    img: '/assets/images/spravato_treatment.png',
    imgAlt: 'Certified Spravato esketamine nasal spray clinic in Edison NJ',
    condition: 'Treatment-Resistant Depression (TRD) & Major Depression with Suicidal Ideation',
    overviewH2: 'Rapid Synaptic Regrowth Through Glutamatergic Pathways',
    overviewP1: 'For decades, depression treatments focused solely on monoamines—serotonin, dopamine, and norepinephrine—often taking 6 to 8 weeks to work, if at all. Spravato® (esketamine nasal spray) represents the first truly novel antidepressant mechanism in over thirty years. By targeting the brain’s NMDA receptors, Spravato® triggers a rapid release of glutamate, stimulating the growth of new synaptic connections within hours.',
    overviewP2: 'Administered exclusively in certified healthcare settings under the FDA’s Risk Evaluation and Mitigation Strategy (REMS), Spravato® is taken alongside an oral antidepressant. In our comfortable, tranquil Edison medical suites, Dr. Ritesh Amin monitors your blood pressure and well-being throughout each session, ensuring maximum safety and therapeutic benefit.',
    stats: [
      { num: 'FDA', label: 'Approved REMS Center' },
      { num: '24-48 Hrs', label: 'Onset of Synaptic Regrowth' },
      { num: '70%+', label: 'Response in Resistant Cases' },
      { num: 'In-Network', label: 'Covered by Most Major Insurers' }
    ],
    benefits: [
      { title: 'Rapid-Acting Antidepressant Effect', desc: 'Many patients report lifting of profound hopelessness, fatigue, and suicidal distress within days rather than months.' },
      { title: 'Promotes True Neuroplasticity', desc: 'Restores degraded neural arborization and dendritic spine density in brain regions damaged by chronic stress.' },
      { title: 'Comprehensive Insurance Coverage', desc: 'Covered by Medicare and leading private insurers for qualifying patients who have failed two or more oral antidepressants.' }
    ],
    steps: [
      { num: '01', title: 'REMS Eligibility Screening', desc: 'Dr. Amin reviews your medication history, blood pressure stability, and past treatments to confirm Spravato® candidacy.' },
      { num: '02', title: 'Comfortable In-Office Administration', desc: 'Self-administer the nasal spray in our private, dimly lit relaxation suites while being monitored for two hours by our medical team.' },
      { num: '03', title: 'Maintenance & Lasting Recovery', desc: 'Sessions transition from twice weekly to once weekly or bi-weekly as your mood stabilizes and energy returns.' }
    ],
    faqs: [
      { q: 'How does Spravato differ from IV Ketamine?', a: 'Spravato® is the S-enantiomer of ketamine, formulated as an FDA-approved nasal spray covered by commercial insurance and Medicare. IV ketamine is a compounded generic infusion typically paid out-of-pocket.' },
      { q: 'Can I drive home after a Spravato session in Edison?', a: 'No. Because Spravato® can cause temporary dissociation, dizziness, or drowsiness, patients must have a designated driver or ride service take them home after the 2-hour observation period.' },
      { q: 'How long does a Spravato treatment appointment last?', a: 'Each visit takes approximately 2 hours and 15 minutes, allowing for pre-treatment blood pressure check, nasal administration, and comfortable monitoring in our private suites.' },
      { q: 'How do I check if my insurance covers Spravato in New Jersey?', a: 'Our dedicated clinical care team coordinates all prior authorization paperwork and enrolls eligible patients in co-pay savings programs. Call us at (732) 379-1797 for a free insurance check.' }
    ]
  },

  // 13. Ketamine Therapy Edison NJ
  {
    filename: 'ketamine-therapy-edison-nj.php',
    slug: 'ketamine-therapy-edison-nj',
    title: 'Ketamine Therapy in Edison, NJ | Physician-Supervised Infusions',
    metaDesc: 'Rapid relief with physician-supervised Ketamine therapy in Edison, NJ. Dr. Ritesh Amin offers customized protocols for severe depression, anxiety & chronic pain.',
    h1: 'Physician-Supervised Ketamine Therapy in Edison, NJ',
    eyebrow: 'Rapid Neuroplastic Reset',
    heroLead: 'When conventional medications have brought zero relief, explore rapid neuroplastic reset. Board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> offers physician-supervised Ketamine therapy in Edison, NJ.',
    img: '/assets/images/ketamine_therapy.png',
    imgAlt: 'Physician supervised ketamine infusion therapy suite in Edison NJ',
    condition: 'Severe Depression, Bipolar Depression, OCD & Chronic Neuropathic Pain',
    overviewH2: 'A Breakthrough Neurological Reset for Severe, Unrelenting Distress',
    overviewP1: 'Chronic depression and severe anxiety physically damage synaptic connections in the prefrontal cortex and hippocampus, leading to profound cognitive stagnation, hopelessness, and emotional exhaustion. Ketamine therapy works through a completely distinct biochemical mechanism, blocking NMDA receptors and activating AMPA receptors to trigger rapid Brain-Derived Neurotrophic Factor (BDNF) synthesis.',
    overviewP2: 'At our Edison, NJ medical suite, every ketamine infusion is administered under the direct clinical oversight of Dr. Ritesh Amin. With continuous vital sign monitoring in a serene, supportive setting, our protocols are precision-titrated to provide maximum therapeutic relief and deep neuroplastic renewal.',
    stats: [
      { num: 'Hours', label: 'Rapid Clinical Relief' },
      { num: 'MD Supervised', label: 'Physician On-Site Care' },
      { num: '75%+', label: 'Relief in Severe TRD' },
      { num: 'Private', label: 'Tranquil Infusion Suites' }
    ],
    benefits: [
      { title: 'Emergency-Level Relief from Despair', desc: 'Rapidly interrupts severe suicidal ideation and catastrophic mental loops within hours of the first infusion.' },
      { title: 'Stimulates Immediate Synaptogenesis', desc: 'Promotes rapid sprouting of new synaptic connections, reversing dendritic atrophy caused by years of chronic stress.' },
      { title: 'Customized Precision Dosing', desc: 'Dosages are carefully calculated per kilogram and titrated to your clinical response, ensuring safety and comfort throughout.' }
    ],
    steps: [
      { num: '01', title: 'Comprehensive Medical Clearance', desc: 'Dr. Amin reviews your psychiatric records, cardiovascular health, and medication list to establish customized safety protocols.' },
      { num: '02', title: 'Tranquil Infusion Experience', desc: 'Relax in a private suite with noise-canceling headphones, eye shades, and continuous automated hemodynamic monitoring.' },
      { num: '03', title: 'Integration & Maintenance', desc: 'A structured induction series of 6 infusions over 2 to 3 weeks, followed by individualized booster sessions as needed.' }
    ],
    faqs: [
      { q: 'Who is a good candidate for Ketamine therapy in Edison?', a: 'Ideal candidates are adults suffering from treatment-resistant depression, severe bipolar depression, severe OCD, PTSD, or chronic neuropathic pain who have failed standard medications.' },
      { q: 'Is Ketamine therapy safe?', a: 'Yes. When administered in a clinical medical setting at sub-anesthetic doses under physician supervision, ketamine has an exceptional safety profile.' },
      { q: 'What does a Ketamine infusion feel like?', a: 'Patients experience a floating, dreamlike state with mild auditory or visual dissociation and deep physical relaxation. Sensations fade completely within 20 to 30 minutes following the infusion.' },
      { q: 'Do I need someone to drive me home?', a: 'Yes. You cannot operate machinery or drive for the remainder of the day. A responsible friend, family member, or ride service must accompany you home.' }
    ]
  },

  // 14. Trauma Therapy Edison NJ
  {
    filename: 'trauma-therapy-edison-nj.php',
    slug: 'trauma-therapy-edison-nj',
    title: 'Trauma Therapy & Brain Injury Treatment in Edison, NJ | Dr. Amin',
    metaDesc: 'Comprehensive trauma therapy and traumatic brain injury (TBI) treatment in Edison, NJ. Board-certified neuromodulation restoring emotional balance and cognitive clarity.',
    h1: 'Advanced Trauma Therapy & Brain Injury Treatment in Edison, NJ',
    eyebrow: 'Trauma & Neuro-Rehabilitation',
    heroLead: 'Whether recovering from psychological trauma or physical brain injury, find targeted neuro-rehabilitation in Edison, NJ led by board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a>.',
    img: '/assets/images/clinic-img-4.jpg',
    imgAlt: 'Trauma recovery and brain injury treatment in Edison NJ',
    condition: 'Psychological Trauma, PTSD & Traumatic Brain Injury (TBI)',
    overviewH2: 'Healing the Overlap of Emotional Trauma and Neuro-Cognitive Injury',
    overviewP1: 'Severe psychological trauma and traumatic brain injuries (such as concussions, blast injuries, or blunt head trauma) share striking neurobiological similarities: disrupted prefrontal regulation, chronic neuroinflammation, memory deficits, emotional volatility, and autonomic dysregulation. When both co-exist, standard counseling or oral medications frequently plateau.',
    overviewP2: 'At our Edison center, Dr. Ritesh Amin provides integrated neuro-psychiatric trauma care. By combining compassionate psychiatric support with non-invasive Transcranial Magnetic Stimulation (TMS), we stimulate cortical neuroplasticity, quiet down hyperactive fear loops, and accelerate cognitive recovery.',
    stats: [
      { num: 'Integrated', label: 'TBI & Trauma Care' },
      { num: 'Non-Invasive', label: 'Safe Cortical Stimulation' },
      { num: 'Cognitive', label: 'Memory & Focus Recovery' },
      { num: 'Edison', label: 'Middlesex County Center' }
    ],
    benefits: [
      { title: 'Rebuilds Executive Prefrontal Connectivity', desc: 'Improves focus, working memory, and mental processing speed compromised by concussions or traumatic events.' },
      { title: 'Reduces Emotional Irritability & Outbursts', desc: 'Calms fronto-limbic dysregulation, restoring emotional patience, stability, and family harmony.' },
      { title: 'Improves Post-Concussive Headaches & Sleep', desc: 'Normalizes cortical excitability, reducing the severity of chronic post-injury headaches and fragmented sleep.' }
    ],
    steps: [
      { num: '01', title: 'Neuro-Psychiatric Evaluation', desc: 'Assessing the dual impact of emotional trauma and physical brain injury through cognitive screening and clinical interview.' },
      { num: '02', title: 'Targeted Cortical Neuromodulation', desc: 'Calibrated magnetic stimulation promotes cellular repair, synaptogenesis, and blood flow in hypoactive brain regions.' },
      { num: '03', title: 'Functional Rehabilitation & Recovery', desc: 'Patients experience improved mental stamina, stable mood, and the ability to return confidently to work and social life.' }
    ],
    faqs: [
      { q: 'Can TMS help with lingering symptoms after a concussion or TBI?', a: 'Yes. Clinical research shows that TMS promotes neuroplastic repair and cerebral perfusion, helping resolve post-concussive brain fog, headaches, emotional volatility, and sleep issues.' },
      { q: 'How does trauma therapy differ from general talk therapy?', a: 'Our trauma-focused care integrates biological neuromodulation with trauma-informed psychiatry, addressing the physiological nervous system damage caused by trauma rather than just discussing past events.' },
      { q: 'Is trauma therapy covered by insurance?', a: 'When trauma symptoms meet clinical criteria for Major Depressive Disorder or PTSD, TMS and psychiatric care are covered by Medicare and most major commercial insurance providers.' },
      { q: 'How do I start treatment at your Edison clinic?', a: 'Contact our office at (732) 379-1797 or submit our online form to schedule an initial consultation with Dr. Ritesh Amin.' }
    ]
  },

  // 15. Dementia Care Edison NJ
  {
    filename: 'dementia-care-edison-nj.php',
    slug: 'dementia-care-edison-nj',
    title: 'Dementia & Alzheimer\'s Care in Edison, NJ | Neuromodulation Therapy',
    metaDesc: 'Supportive dementia and Alzheimer\'s care services in Edison, NJ. Dr. Ritesh Amin applies innovative, non-invasive neuromodulation to support memory & cognitive retention.',
    h1: 'Supportive Dementia & Alzheimer\'s Care Services in Edison, NJ',
    eyebrow: 'Cognitive Preservation & Care',
    heroLead: 'Preserve cognitive function, daily independence, and quality of life. Board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> provides compassionate Alzheimer\'s and dementia care services in Edison, NJ.',
    img: '/assets/images/clinic-img-5.jpg',
    imgAlt: 'Dementia and Alzheimer care consultation in Edison NJ',
    condition: 'Alzheimer\'s Disease, Mild Cognitive Impairment (MCI) & Vascular Dementia',
    overviewH2: 'Supporting Memory, Alertness, and Caregiver Peace of Mind',
    overviewP1: 'Watching a beloved parent or spouse struggle with progressive memory loss, word-finding difficulty, and confusion is heartbreaking. While traditional pharmaceuticals offer limited benefits and can cause gastrointestinal side effects, modern neurotherapeutics offer a non-invasive way to stimulate remaining neural networks and promote synaptic connectivity.',
    overviewP2: 'At our Edison center, Dr. Ritesh Amin provides comprehensive cognitive assessments and innovative repetitive Transcranial Magnetic Stimulation (rTMS) protocols specifically targeted to the precuneus, dorsolateral prefrontal cortex, and language networks. Our treatments aim to slow cognitive decline, enhance daily alertness, and relieve the mood and sleep disturbances that strain families.',
    stats: [
      { num: 'Cognitive', label: 'Memory Retention Support' },
      { num: 'Zero', label: 'Systemic Drug Toxicity' },
      { num: 'Gentle', label: 'Painless Outpatient Protocol' },
      { num: 'Family', label: 'Centered Care & Guidance' }
    ],
    benefits: [
      { title: 'Stimulates Cholinergic & Synaptic Networks', desc: 'Magnetic stimulation enhances cortical excitability and gamma-band oscillations crucial for memory consolidation.' },
      { title: 'Improves Daily Alertness & Communication', desc: 'Families report improvements in word recall, conversational engagement, and orientation to daily surroundings.' },
      { title: 'Alleviates Behavioral Agitation & Sun-Downing', desc: 'Calms late-afternoon restlessness, anxiety, and fragmented sleep, bringing much-needed relief to home caregivers.' }
    ],
    steps: [
      { num: '01', title: 'Comprehensive Cognitive Baseline', desc: 'Administering standard cognitive assessments (MoCA, MMSE) and reviewing neurological history with patient and family.' },
      { num: '02', title: 'Gentle, Targeted rTMS Sessions', desc: 'Comfortable, seated sessions stimulating memory hubs. Patients remain relaxed with a family member seated beside them.' },
      { num: '03', title: 'Caregiver Support & Progress Tracking', desc: 'Ongoing monitoring of cognitive clarity, functional independence in daily tasks, and mood stability.' }
    ],
    faqs: [
      { q: 'Can TMS reverse Alzheimer\'s disease?', a: 'TMS is not a cure for Alzheimer\'s or dementia, but clinical research indicates it can help slow cognitive decline, improve memory retention, enhance daily alertness, and calm behavioral agitation.' },
      { q: 'Is the treatment painful or stressful for elderly patients?', a: 'No. TMS is very gentle, non-invasive, and painless. Patients sit comfortably in an armchair, and family members are welcome to remain in the room throughout the 20-minute visit.' },
      { q: 'At what stage of dementia is neuromodulation most beneficial?', a: 'Neuromodulation is most effective in Mild Cognitive Impairment (MCI) and mild-to-moderate stages of Alzheimer\'s and vascular dementia, where significant neural architecture remains viable.' },
      { q: 'How can our family schedule an evaluation in Edison, NJ?', a: 'Call our compassionate care team at (732) 379-1797 or complete our online request form to schedule a consultation with Dr. Amin.' }
    ]
  },

  // 16. Chronic Migraines Treatment Edison NJ
  {
    filename: 'chronic-migraines-treatment-edison-nj.php',
    slug: 'chronic-migraines-treatment-edison-nj',
    title: 'Chronic Migraines Treatment in Edison, NJ | Non-Invasive TMS Relief',
    metaDesc: 'Break free from debilitating headache days with chronic migraines treatment in Edison, NJ. Dr. Ritesh Amin offers FDA-cleared neuromodulation to stop cortical depression.',
    h1: 'Non-Invasive Chronic Migraines Treatment in Edison, NJ',
    eyebrow: 'Neurological Headache Relief',
    heroLead: 'Tired of living in darkened rooms and relying on heavy pain medications? Board-certified specialist <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> offers FDA-cleared, non-invasive migraine treatment in Edison, NJ.',
    img: '/assets/images/blog-are-chronic-migraines-genetic.jpg',
    imgAlt: 'Chronic migraine and headache treatment in Edison NJ',
    condition: 'Chronic Migraines, Cluster Headaches & Refractory Cephalea',
    overviewH2: 'Interrupting Cortical Spreading Depression Without Pharmaceutical Sedation',
    overviewP1: 'Chronic migraine is a serious neurological disorder defined by 15 or more headache days per month, accompanied by debilitating nausea, photophobia, and sensory aura. Over time, reliance on triptans, NSAIDs, and preventive medications can trigger rebound medication-overuse headaches and unpleasant systemic side effects.',
    overviewP2: 'At our Edison center, Dr. Ritesh Amin utilizes FDA-cleared Transcranial Magnetic Stimulation to target the underlying neuro-electrical cause of migraines: cortical spreading depression (CSD). By delivering calibrated magnetic pulses to the occipital and prefrontal cortex, TMS disrupts abnormal electrical waves and desensitizes the trigeminal pain pathway, significantly reducing headache frequency and intensity.',
    stats: [
      { num: 'FDA Cleared', label: 'For Acute & Preventive Migraine' },
      { num: '65%+', label: 'Reduction in Monthly Migraine Days' },
      { num: 'Zero', label: 'Rebound Headache Risk' },
      { num: 'Non-Drug', label: 'Safe, Targeted Relief' }
    ],
    benefits: [
      { title: 'Dramatic Drop in Headache Frequency', desc: 'Patients report cutting their monthly migraine days in half, reclaiming productive workweeks and weekends.' },
      { title: 'Eliminates Triptan & Pain Med Side Effects', desc: 'Avoids medication-induced nausea, fatigue, rebound headaches, and liver/kidney strain from chronic pill use.' },
      { title: 'Reduces Sensory Aura & Photophobia', desc: 'Stabilizes visual cortex hyperexcitability, minimizing visual blind spots, zigzag flashes, and severe light sensitivity.' }
    ],
    steps: [
      { num: '01', title: 'Headache History & Trigger Mapping', desc: 'Reviewing migraine frequency, aura patterns, medication history, and autonomic triggers with Dr. Amin.' },
      { num: '02', title: 'Targeted Neuromodulation Therapy', desc: 'Quick, comfortable magnetic pulses delivered to the occipital and prefrontal cortex to interrupt hyperactive pain networks.' },
      { num: '03', title: 'Reclaiming Pain-Free Days', desc: 'Patients experience fewer headache days, milder episodes, and rapid reduction in emergency room or urgent care visits.' }
    ],
    faqs: [
      { q: 'How does TMS prevent migraines without drugs?', a: 'TMS delivers pulsed magnetic fields that interrupt cortical spreading depression—the wave of electrical hyperactivity across the brain surface that triggers migraine pain and aura.' },
      { q: 'Is TMS effective for migraines that don\'t respond to Botox or CGRP inhibitors?', a: 'Yes. Many of our patients seek TMS after Botox or Aimovig/Emgality have stopped working or caused intolerable side effects.' },
      { q: 'Does insurance cover migraine treatments in Edison, NJ?', a: 'Coverage varies by carrier and clinical presentation. When chronic migraines co-occur with major depression or anxiety, TMS is widely covered. We check your benefits directly.' },
      { q: 'How quickly will I notice fewer migraine attacks?', a: 'Most patients begin experiencing a measurable reduction in attack frequency and severity within 3 to 4 weeks of starting treatment.' }
    ]
  },

  // 17. Stroke Recovery Treatment Edison NJ
  {
    filename: 'stroke-recovery-treatment-edison-nj.php',
    slug: 'stroke-recovery-treatment-edison-nj',
    title: 'Stroke Recovery Treatment in Edison, NJ | Neuromodulation Rehabilitation',
    metaDesc: 'Accelerate motor, speech and cognitive recovery with stroke recovery treatment in Edison, NJ. Dr. Ritesh Amin applies targeted magnetic neuroplasticity therapy.',
    h1: 'Advanced Stroke Recovery Treatment in Edison, NJ',
    eyebrow: 'Post-Stroke Neuro-Rehabilitation',
    heroLead: 'Do not accept a plateau in your stroke rehabilitation. Board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> offers innovative neuromodulation therapy in Edison, NJ to stimulate neuroplastic motor and cognitive recovery.',
    img: '/assets/images/blog-stroke-recovery.png',
    imgAlt: 'Stroke recovery and post stroke rehabilitation clinic in Edison NJ',
    condition: 'Post-Stroke Hemiparesis, Aphasia & Post-Stroke Depression',
    overviewH2: 'Recalibrating Interhemispheric Balance and Driving Motor Neuroplasticity',
    overviewP1: 'Following an ischemic or hemorrhagic stroke, traditional physical and speech therapies often reach a frustrating plateau around 6 to 12 months. What many survivors and families do not realize is that the uninjured hemisphere of the brain often exerts excessive inhibitory pressure across the corpus callosum, preventing the stroke-damaged hemisphere from firing and recovering.',
    overviewP2: 'At our Edison center, Dr. Ritesh Amin utilizes cutting-edge repetitive Transcranial Magnetic Stimulation (rTMS) protocols to break through this plateau. By applying inhibitory pulses to the overactive healthy hemisphere and excitatory pulses to the damaged motor or language cortex, TMS restores interhemispheric balance and accelerates neuroplastic motor and speech relearning.',
    stats: [
      { num: 'Neuroplastic', label: 'Synaptic Relearning' },
      { num: 'Breakthrough', label: 'Overcoming Therapy Plateaus' },
      { num: 'Motor & Speech', label: 'Targeted Cortical Protocols' },
      { num: 'Ground-Level', label: 'Handicap Accessible Center' }
    ],
    benefits: [
      { title: 'Accelerates Motor & Hand Recovery', desc: 'Promotes muscle reactivation in paretic limbs, helping stroke survivors improve finger dexterity, grip, and arm elevation.' },
      { title: 'Supports Post-Stroke Aphasia Relearning', desc: 'Targets language hubs in the left frontal cortex to enhance word-finding, speech fluency, and comprehension.' },
      { title: 'Treats Post-Stroke Depression (PSD)', desc: 'Directly addresses post-stroke mood crashes that hinder physical rehabilitation motivation in up to 40% of survivors.' }
    ],
    steps: [
      { num: '01', title: 'Functional & Motor Assessment', desc: 'Detailed neurological evaluation reviewing stroke imaging, hemiparesis severity, speech deficits, and recovery timeline.' },
      { num: '02', title: 'Precision Cortical Stimulation', desc: 'Applying calibrated magnetic pulses to motor and premotor cortex regions to prime neurons for neuroplastic adaptation.' },
      { num: '03', title: 'Synergy with Physical Therapy', desc: 'Patients report improved motor responsiveness and speech fluency, multiplying the benefits of outpatient physical and occupational therapy.' }
    ],
    faqs: [
      { q: 'Is it too late for TMS if my stroke occurred more than a year ago?', a: 'No. While early intervention is ideal, clinical research confirms that TMS can stimulate neuroplasticity and break through rehabilitation plateaus even years after the initial stroke.' },
      { q: 'Is your Edison clinic accessible for stroke patients with mobility limitations?', a: 'Yes. Our Edison facility features ground-level, step-free access and reserved handicap parking directly outside our clinic door.' },
      { q: 'Can TMS help with post-stroke depression?', a: 'Yes. TMS is FDA-cleared for depression and is exceptionally effective for post-stroke depression, which is biologically driven by vascular disruptions in frontal mood networks.' },
      { q: 'How can our family get started with a stroke recovery evaluation?', a: 'Call our clinic at (732) 379-1797 or submit our online appointment form. We will review the patient’s stroke history and arrange a comprehensive evaluation with Dr. Amin.' }
    ]
  },

  // 18. Movement Disorders Treatment Edison NJ
  {
    filename: 'movement-disorders-treatment-edison-nj.php',
    slug: 'movement-disorders-treatment-edison-nj',
    title: 'Movement Disorders Treatment in Edison, NJ | Neurological Care',
    metaDesc: 'Expert movement disorders treatment in Edison, NJ. Dr. Ritesh Amin offers specialized psychiatric and neuromodulation care for tremors, dystonia, and motor challenges.',
    h1: 'Specialized Movement Disorders Treatment in Edison, NJ',
    eyebrow: 'Neuromuscular & Motor Care',
    heroLead: 'Regain physical steadiness, mobility, and confidence. Board-certified physician <a href="/dr-ritesh-amin" class="text-gold-light hover:underline font-semibold">Dr. Ritesh Amin, MD</a> provides targeted psychiatric and neuromodulation care for movement disorders in Edison, NJ.',
    img: '/assets/images/blog-what-causes-involuntary-movements.png',
    imgAlt: 'Movement disorders and tremor treatment in Edison NJ',
    condition: 'Parkinsonian Tremors, Essential Tremor, Dystonia & Tardive Dyskinesia',
    overviewH2: 'Modulating Basal Ganglia Circuits and Motor Cortex Excitability',
    overviewP1: 'Movement disorders—including Parkinson’s disease motor symptoms, essential tremor, cervical dystonia, and medication-induced tardive dyskinesia—originate from complex disruptions in the basal ganglia-thalamocortical loops. Beyond physical tremors, muscle rigidity, and balance instability, patients frequently battle co-occurring anxiety, depression, and cognitive fatigue.',
    overviewP2: 'At our Edison center, Dr. Ritesh Amin offers comprehensive diagnostic and therapeutic care. By applying targeted non-invasive Transcranial Magnetic Stimulation to the supplementary motor area (SMA) and primary motor cortex, we help rebalance aberrant oscillatory motor rhythms, reducing tremor amplitude and enhancing functional motor control.',
    stats: [
      { num: 'Targeted', label: 'Motor Cortex Modulation' },
      { num: 'Tremor Relief', label: 'Non-Invasive Cortical Care' },
      { num: 'Non-Surgical', label: 'Zero Anesthesia or Implants' },
      { num: 'Edison Clinic', label: 'Dedicated Outpatient Setting' }
    ],
    benefits: [
      { title: 'Reduces Tremor Amplitude & Muscle Rigidity', desc: 'Dampens hyperactive motor oscillations, helping patients write, eat, and hold cups with greater steadiness.' },
      { title: 'Supports Gait Stability & Mobility', desc: 'Promotes smoother motor initiation and helps reduce gait freezing episodes and movement hesitation.' },
      { title: 'Treats Co-Occurring Depression & Anxiety', desc: 'Simultaneously alleviates the mood and anxiety challenges that exacerbate motor symptoms in movement disorders.' }
    ],
    steps: [
      { num: '01', title: 'Motor & Neurological Baseline', desc: 'Assessing tremor severity, gait kinematics, medication history, and co-occurring mood symptoms with Dr. Amin.' },
      { num: '02', title: 'Targeted Motor Cortex Stimulation', desc: 'Non-invasive magnetic pulses delivered to motor and premotor areas to recalibrate disrupted neural rhythms.' },
      { num: '03', title: 'Functional Steadier Living', desc: 'Ongoing monitoring and coordination with your primary neurologist to support long-term mobility and daily independence.' }
    ],
    faqs: [
      { q: 'Can TMS replace my Parkinson\'s or tremor medications?', a: 'TMS is an adjunct therapy designed to work alongside your neurological medications, often helping enhance motor steadiness and allowing for more stable, lower pharmaceutical dosages.' },
      { q: 'Is TMS the same as Deep Brain Stimulation (DBS)?', a: 'No. Deep Brain Stimulation (DBS) is an invasive brain surgery requiring implanted electrodes and battery packs. TMS is completely non-invasive, performed on the surface of the scalp with zero surgery.' },
      { q: 'Can TMS treat medication-induced tardive dyskinesia (TD)?', a: 'Yes. Dr. Amin specializes in psychiatric care and neuromodulation that can help calm involuntary facial or limb movements associated with long-term medication use.' },
      { q: 'How do I schedule an evaluation for a movement disorder in Edison?', a: 'Contact our office at (732) 379-1797 or complete the consultation form on this page to schedule an evaluation with Dr. Ritesh Amin.' }
    ]
  }
];

function generatePageHtml(p) {
  // FAQs HTML
  const faqsHtml = p.faqs.map(f => `            <div class="bi-faq-item bg-beige-dark border border-gold/10 rounded-2xl overflow-hidden hover:border-gold/50 transition-colors">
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

  // Stats HTML
  const statsHtml = p.stats.map(s => `            <div class="bi-stat"><div class="bi-stat-num">${s.num}</div><div class="bi-stat-label">${s.label}</div></div>`).join('\n');

  // Benefits HTML
  const benefitsHtml = p.benefits.map(b => `            <div class="bi-card">
                <div class="bi-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h4>${b.title}</h4>
                <p>${b.desc}</p>
            </div>`).join('\n');

  // Steps HTML
  const stepsHtml = p.steps.map(s => `            <div class="bi-how-step">
                <div class="bi-how-num">${s.num}</div>
                <h4>${s.title}</h4>
                <p>${s.desc}</p>
            </div>`).join('\n');

  // Schema FAQ questions
  const faqSchemaItems = p.faqs.map(f => {
    return `        {
            "@type": "Question",
            "name": ${JSON.stringify(f.q)},
            "acceptedAnswer": {
                "@type": "Answer",
                "text": ${JSON.stringify(f.a)}
            }
        }`;
  }).join(',\n');

  const schemaJson = `{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalWebPage",
            "@id": "https://drriteshamin.com/${p.slug}#webpage",
            "url": "https://drriteshamin.com/${p.slug}",
            "name": ${JSON.stringify(p.title)},
            "description": ${JSON.stringify(p.metaDesc)},
            "about": {
                "@type": "MedicalCondition",
                "name": ${JSON.stringify(p.condition)}
            },
            "provider": {
                "@type": "Physician",
                "name": "Dr. Ritesh Amin, MD",
                "medicalSpecialty": ["Psychiatry", "Neuromodulation"],
                "telephone": "+1-732-379-1797",
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Edison",
                    "addressRegion": "NJ",
                    "addressCountry": "US"
                }
            }
        },
        {
            "@type": "FAQPage",
            "@id": "https://drriteshamin.com/${p.slug}#faq",
            "mainEntity": [
${faqSchemaItems}
            ]
        }
    ]
}`;

  return `<?php
$page_title = ${JSON.stringify(p.title)};
$page_desc  = ${JSON.stringify(p.metaDesc)};
$body_class = 'bg-beige font-sans';
$page_schema_json = <<<'SCHEMA'
${schemaJson}
SCHEMA;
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
    .bi-split { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 3.5rem; align-items: center; }
    .bi-image-wrapper { position: relative; border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(11,25,44,0.1); }
    .bi-image-wrapper img { width: 100%; height: auto; max-height: 480px; object-fit: cover; display: block; transition: transform 0.7s ease; border-radius: 1.5rem; }
    .bi-image-wrapper:hover img { transform: scale(1.04); }
    .btn-call-outline { display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0.5rem !important; padding: 0.75rem 1.5rem !important; border-radius: 50px !important; font-family: var(--font-sans) !important; font-weight: 600 !important; font-size: 0.875rem !important; text-align: center !important; cursor: pointer !important; background-color: #ffffff !important; color: var(--color-gold) !important; border: 2px solid var(--color-gold) !important; box-shadow: 0 2px 8px rgba(37,111,168,0.12); transition: all 0.3s ease; }
    .btn-call-outline:hover { background-color: var(--color-gold) !important; color: #ffffff !important; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(37,111,168,0.28); }
    .btn-call-outline svg { color: var(--color-gold); transition: color 0.3s ease; }
    .btn-call-outline:hover svg { color: #ffffff !important; }
    .form-embed-card { background: #ffffff; border-radius: 2rem; padding: 2.5rem; border: 1px solid rgba(37,111,168,0.15); box-shadow: 0 20px 50px rgba(11,25,44,0.08); }
    @media (max-width: 991px) { .bi-condition { padding: 3.5rem 0; } .bi-cards-grid { grid-template-columns: repeat(2, 1fr); } .bi-how-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); } .bi-split { grid-template-columns: 1fr !important; gap: 2.5rem; } }
    @media (max-width: 640px) { .bi-condition { padding: 3rem 0; } .bi-how-grid { margin-top: 2.5rem; } .bihero { padding: 8rem 0 3rem; } .bi-cards-grid { grid-template-columns: 1fr; } .bi-stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; } .bi-stat { padding: 1.25rem 0.75rem; } .bi-stat-num { font-size: 2rem; } .bi-condition h2 { font-size: 1.75rem; } .form-embed-card { padding: 1.5rem; } }
';
include __DIR__ . '/header.php';
?>

<!-- Hero Section -->
<section class="bihero" id="bi-hero">
    <div class="bihero-orb-1"></div><div class="bihero-orb-2"></div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="max-w-3xl mx-auto text-center reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest text-gold-light border border-gold/30 bg-gold/10 mb-6">${p.eyebrow}</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif text-white leading-tight mb-6">${p.h1}</h1>
            <div class="w-16 h-1 bg-gold mb-8 mx-auto"></div>
            <p class="text-lg text-white/80 max-w-2xl mx-auto leading-relaxed mb-8">
                ${p.heroLead}
            </p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#consultation-form" class="btn btn-primary shadow-xl shadow-gold/25 py-4 px-8 text-base font-semibold">Schedule Consultation</a>
                <a href="tel:+17323791797" class="btn btn-ghost !border-white/20 !text-white hover:!border-white hover:!bg-white hover:!text-midnight transition-all py-4 px-8 text-base font-semibold">Call (732) 379-1797</a>
            </div>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>FDA-Cleared Interventions</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Medicare &amp; Major Insurances Accepted</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10"><svg class="w-3.5 h-3.5 text-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Zero Downtime Outpatient Care</span>
            </div>
        </div>
    </div>
</section>

<!-- Stats Ribbon -->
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
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Clinical Excellence</span>
            <h2>${p.overviewH2}</h2>
            <p class="bi-condition-lead mx-auto">Providing evidence-based outpatient care for patients in Edison, NJ and throughout Central New Jersey.</p>
        </div>
        <div class="bi-split reveal">
            <div>
                <p>${p.overviewP1}</p>
                <p>${p.overviewP2}</p>
                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-4 items-center">
                    <a href="#consultation-form" class="btn btn-primary text-sm py-3 px-6">Book an Evaluation</a>
                    <a href="tel:+17323791797" class="btn-call-outline">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Call (732) 379-1797</span>
                    </a>
                </div>
            </div>
            <div class="bi-image-wrapper flex items-center justify-center">
                <img src="${p.img}" alt="${p.imgAlt}" width="640" height="480" loading="lazy">
            </div>
        </div>
    </div>
</div>

<!-- Core Treatment Cards -->
<div class="bi-condition bg-beige-dark" id="benefits">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Key Advantages</span>
            <h2>Why Choose Dr. Ritesh Amin in Edison</h2>
            <p class="bi-condition-lead mx-auto">Individualized protocols focused on long-term symptom relief, safety, and vitality.</p>
        </div>
        <div class="bi-cards-grid reveal">
${benefitsHtml}
        </div>
    </div>
</div>

<!-- 3-Phase Care Protocol -->
<div class="bi-condition" id="protocol">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="reveal text-center">
            <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-2 block">Structured Care Path</span>
            <h2>Our 3-Phase Treatment Process</h2>
            <p class="bi-condition-lead mx-auto">Step-by-step clinical guidance ensuring optimal outcomes and patient comfort.</p>
        </div>
        <div class="bi-how-grid reveal">
${stepsHtml}
        </div>
    </div>
</div>

<!-- EMBEDDED HIGH-CONVERTING CONSULTATION FORM -->
<section class="py-16 md:py-24 bg-beige-dark relative" id="consultation-form">
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left Info Column -->
            <div class="lg:col-span-5 reveal">
                <span class="text-gold font-bold tracking-[2px] uppercase text-xs mb-3 block">Direct Clinical Access</span>
                <h2 class="text-3xl md:text-4xl font-serif text-midnight font-bold mb-4">Schedule Your Consultation in Edison, NJ</h2>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Take the first step toward lasting relief. Complete this confidential form to request an appointment with board-certified specialist Dr. Ritesh Amin, or check your insurance coverage.
                </p>

                <div class="space-y-4 mb-8">
                    <div class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <div>
                            <div class="text-xs uppercase font-semibold text-gray-500">Direct Phone Inquiries</div>
                            <a href="tel:+17323791797" class="text-base font-bold text-midnight hover:text-gold transition-colors">(732) 379-1797</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </span>
                        <div>
                            <div class="text-xs uppercase font-semibold text-gray-500">Clinic Location</div>
                            <div class="text-sm font-bold text-midnight">Edison, NJ (Middlesex County)</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-gray-100 shadow-sm">
                        <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        <div>
                            <div class="text-xs uppercase font-semibold text-gray-500">Office Hours</div>
                            <div class="text-sm font-bold text-midnight">Monday – Friday: 9:00 AM – 5:00 PM</div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-white/80 rounded-2xl border border-gold/20">
                    <div class="text-xs font-bold text-midnight uppercase tracking-wider mb-1">Insurance &amp; Payment Options</div>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        In-network with Medicare and major commercial insurers including Horizon Blue Cross Blue Shield, Aetna, Cigna, UnitedHealthcare, and Oxford. We handle all prior authorizations directly.
                    </p>
                </div>
            </div>

            <!-- Right Form Column with Embedded Iframe -->
            <div class="lg:col-span-7 reveal delay-1">
                <div class="form-embed-card">
                    <div class="text-center mb-6">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider text-gold bg-gold/10 mb-2">Confidential &amp; HIPAA Compliant</span>
                        <h3 class="text-2xl font-serif font-bold text-midnight">Request an Appointment</h3>
                        <p class="text-gray-500 text-xs">Our clinical coordinator responds within 24 hours.</p>
                    </div>
                    <iframe src="https://us.makeforms.co/wfidshz" style="width: 100%; height: 530px; border: none; border-radius: 12px;" frameborder="0" loading="lazy" title="Consultation Form"></iframe>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Reviews Partial -->
<?php include __DIR__ . '/_reviews-partial.php'; ?>

<!-- Patient FAQs Section -->
<section class="py-14 md:py-20 bg-white" id="faq">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="section-header center reveal mb-12">
            <span class="eyebrow text-gold font-sans text-xs font-bold uppercase tracking-[2px] block mb-2">Got Questions?</span>
            <h2 class="section-title text-midnight font-serif font-bold">Frequently Asked Questions</h2>
            <p class="section-subtitle max-w-xl mx-auto text-gray-600 leading-relaxed text-sm">Helpful information about our services, insurance coverage, candidate qualification, and what to expect.</p>
        </div>
        <div class="bi-faq-accordion reveal delay-1 space-y-3">
${faqsHtml}
        </div>
    </div>
</section>

<!-- Closing CTA -->
<section class="closing-cta py-14 md:py-20 relative overflow-hidden" id="take-action">
    <div class="container mx-auto px-4 max-w-4xl text-center reveal relative z-10">
        <span class="block text-sm font-semibold tracking-widest text-gold uppercase mb-3">Begin Your Care</span>
        <h2 class="text-4xl lg:text-5xl font-serif text-white mb-6">Experience Expert Psychiatric &amp; Neuromodulation Care</h2>
        <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">
            Contact Dr. Ritesh Amin\'s dedicated clinical team in Edison, NJ today to schedule your comprehensive consultation.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#consultation-form" class="btn btn-primary py-5 px-12 text-lg">Book Consultation Today</a>
            <a href="tel:+17323791797" class="btn btn-ghost !border-white/30 !text-white hover:!bg-white hover:!text-midnight py-5 px-8 text-lg">Call (732) 379-1797</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
`;
}

// Write all pages
let generatedCount = 0;
for (const p of pages) {
  const filePath = path.join(BASE_DIR, p.filename);
  const content = generatePageHtml(p);
  fs.writeFileSync(filePath, content, 'utf8');
  console.log(`[OK] Generated: ${p.filename}`);
  generatedCount++;
}

console.log(`\n🎉 Successfully generated ${generatedCount} high-converting keyword landing pages with embedded forms!`);
