export const TREATMENT_CATEGORIES = [
  'All Treatments',
  'Surgical & Implants',
  'Restorative',
  'Cosmetic & Aligners',
  'Pediatric',
  'Preventive',
  'International',
];

export const TREATMENTS = [
  {
    slug: 'dental-implants',
    title: 'Dental Implants',
    category: 'Surgical & Implants',
    tagline: 'Biocompatible titanium tooth root replacements engineered for lasting stability and jawbone preservation.',
    image: '/assets/images/treatment-dental-implants.webp',
    imageAlt: 'Titanium dental implant placed securely into jawbone cross-section illustration',
    whatsappText: 'Hello AJ Dental, I am inquiring about Dental Implants consultation.',
    intro:
      'Missing teeth affect chewing efficiency, gradually reduce underlying jawbone volume, and allow neighboring teeth to drift out of alignment. A dental implant provides a fixed, root-level foundation for replacement teeth without altering healthy adjacent enamel.',
    involves:
      'A biocompatible titanium post is positioned gently beneath the gum line into the jawbone. Once the bone integrates around the implant surface, it supports a custom abutment and a ceramic or zirconia crown, bridge, or implant-retained prosthesis.',
    reasons: [
      'Replacement of a single missing tooth without grinding neighboring teeth',
      'Support for fixed multi-tooth implant bridges across wider gaps',
      'Stabilization of complete or partial implant-supported dentures',
      'Prevention of progressive jawbone shrinkage following extraction',
    ],
    procedure: [
      {
        step: 'Clinical & 3D Radiographic Assessment',
        desc: 'Oral examination and bone density evaluation using diagnostic imaging to confirm suitability and map implant positioning.',
      },
      {
        step: 'Guided Implant Placement',
        desc: 'Gentle positioning of the titanium implant under sterile local anesthesia following strict autoclave infection control.',
      },
      {
        step: 'Osseointegration Healing',
        desc: 'A biological healing phase typically spanning 8–16 weeks while bone cells fuse securely around the titanium post.',
      },
      {
        step: 'Custom Crown Restoration',
        desc: 'Attachment of a custom-shaded ceramic or monolithic zirconia crown calibrated to match surrounding natural teeth.',
      },
    ],
    options: ['Single-Tooth Titanium Implant', 'Implant-Supported Bridge', 'Implant-Retained Overdentures', 'Bone Grafting (where clinically indicated)'],
    benefitsAndLimits: {
      benefits: [
        'Preserves neighboring healthy teeth compared to conventional bridges',
        'Helps stimulate jawbone during chewing to reduce bone loss',
        'Fixed non-removable feel with natural biting stability',
      ],
      limitations: [
        'Requires sufficient jawbone volume or preparatory grafting',
        'Healing timeline depends on systemic health, diabetes control, and avoiding tobacco',
        'Final surgical feasibility is confirmed only after clinical evaluation and imaging',
      ],
    },
    aftercare: [
      'Follow prescribed soft-diet guidance and gentle salt-water rinses during initial healing.',
      'Avoid disturbing the surgical site or smoking, which slows bone integration.',
      'Maintain regular twice-daily brushing, flossing/interdental hygiene, and scheduled 6-month clinical reviews.',
    ],
    faqs: [
      {
        q: 'Is dental implant placement painful?',
        a: 'Implant placement is performed under effective local anesthesia so you remain comfortable throughout the procedure. Mild post-operative soreness is typically manageable with routine prescribed medication.',
      },
      {
        q: 'How long does the full implant process take?',
        a: 'Placement itself takes roughly 30–60 minutes per implant, while natural bone integration generally requires 8–16 weeks before placing the permanent crown.',
      },
      {
        q: 'Can older adults receive dental implants?',
        a: 'Yes. Age alone is rarely a barrier provided general medical health and jawbone quality are stable on clinical evaluation.',
      },
    ],
    related: ['crowns-bridges', 'gum-care', 'dental-tourism'],
  },
  {
    slug: 'aligners-braces',
    title: 'Clear Aligners & Braces',
    category: 'Cosmetic & Aligners',
    tagline: 'Discreet removable aligner trays and low-profile braces tailored to harmonize bite and smile alignment.',
    image: '/assets/images/treatment-aligners-braces.webp',
    imageAlt: 'Clear orthodontic aligner tray held gently near upper teeth',
    whatsappText: 'Hello AJ Dental, I am inquiring about Clear Aligners and Braces.',
    intro:
      'Crooked teeth, spacing gaps, and bite imbalances do more than affect smile confidence—they make plaque removal harder and can create uneven enamel wear or jaw strain over time.',
    involves:
      'Orthodontic care gently guides teeth into balanced alignment using either transparent removable Clear Aligner trays or fixed brackets (metal or tooth-colored ceramic braces), mapped precisely from digital impressions.',
    reasons: [
      'Crowded, overlapping, or rotated front and back teeth',
      'Visible midline gaps (diastema) or spacing between teeth',
      'Overbite, underbite, crossbite, or open-bite discrepancies',
      'Teen and adult alignment goals seeking discreet aesthetics',
    ],
    procedure: [
      {
        step: 'Digital Assessment & Bite Analysis',
        desc: 'Clinical assessment, dental photographs, and impressions/scans to evaluate arch space and jaw harmony.',
      },
      {
        step: 'Step-by-Step Movement Mapping',
        desc: 'Sequenced orthodontic movement plan illustrating tooth shifts across treatment stages.',
      },
      {
        step: 'Appliance Fitting & Reviews',
        desc: 'Wearing sequential clear aligner trays (typically 20–22 hours daily) or periodic bracket adjustments.',
      },
      {
        step: 'Retention Phase',
        desc: 'Custom retainers protect newly aligned tooth positions once active movement concludes.',
      },
    ],
    options: ['Transparent Removable Clear Aligners', 'Low-Profile Metal Braces', 'Tooth-Colored Ceramic Braces', 'Custom Post-Treatment Retainers'],
    benefitsAndLimits: {
      benefits: [
        'Clear aligners are virtually unnoticeable and removable for meals and brushing',
        'Fixed braces deliver reliable control for complex rotational or vertical movements',
        'Improved cleanability reduces long-term cavity and gum inflammation risk',
      ],
      limitations: [
        'Aligner effectiveness depends strictly on consistent daily wear time',
        'Severe skeletal discrepancies may require fixed appliances or combined planning',
        'Consistent retainer wear is essential after treatment to prevent relapse',
      ],
    },
    aftercare: [
      'Clean aligner trays gently with cool water and soft brushes; avoid hot water that can warp plastic.',
      'Brush and floss diligently around braces or before re-inserting aligners after meals.',
      'Wear retainers exactly as directed following active orthodontic completion.',
    ],
    faqs: [
      {
        q: 'How long do clear aligners or braces usually take?',
        a: 'Mild alignment corrections may finish within 6–10 months, whereas comprehensive bite adjustments typically take 12–24 months depending on individual biology.',
      },
      {
        q: 'Can adults start orthodontic treatment?',
        a: 'Yes. Healthy gums and supporting bone allow adults of almost any age to straighten their teeth comfortably with aligners or ceramic braces.',
      },
    ],
    related: ['cosmetic-dentistry', 'scaling-polishing', 'crowns-bridges'],
  },
  {
    slug: 'root-canal',
    title: 'Root Canal Treatment',
    category: 'Restorative',
    tagline: 'Gentle rotary endodontic therapy to relieve toothache, clear deep bacterial infection, and preserve your natural tooth.',
    image: '/assets/images/treatment-root-canal.webp',
    imageAlt: '3D medical diagram showing root canal cleaning inside a tooth',
    whatsappText: 'Hello AJ Dental, I am experiencing toothache and would like a Root Canal consultation.',
    intro:
      'When deep decay, micro-cracks, or dental trauma reach the inner pulp chamber, bacterial inflammation causes persistent throbbing pain, lingering sensitivity, or localized swelling.',
    involves:
      'Root Canal Treatment (endodontic therapy) carefully removes inflamed or infected pulp tissue, cleans and shapes the fine internal canals using rotary instruments, disinfects them, and seals the space with biocompatible gutta-percha.',
    reasons: [
      'Severe throbbing toothache or pain while chewing and biting',
      'Lingering sensitivity to hot or cold food and beverages',
      'Deep dental caries reaching close to the nerve chamber',
      'Gum tenderness, swelling, or dark discoloration from nerve injury',
    ],
    procedure: [
      {
        step: 'Digital Radiograph & Numbing',
        desc: 'Diagnostic X-ray confirms root anatomy; gentle local anesthesia ensures complete numbing prior to starting.',
      },
      {
        step: 'Access & Rotary Canal Cleaning',
        desc: 'Infected pulp is removed and internal root canals are shaped and irrigated thoroughly.',
      },
      {
        step: 'Biocompatible Obturation',
        desc: 'Disinfected canals are hermetically sealed with gutta-percha to block bacterial re-entry.',
      },
      {
        step: 'Protective Crown Restoration',
        desc: 'A custom dental crown reinforces the tooth structure against future chewing fractures.',
      },
    ],
    options: ['Single-Sitting Rotary RCT (where clinically appropriate)', 'Multi-Visit Medicated Endodontic Therapy', 'Post-and-Core Reinforcement', 'Full-Coverage Ceramic / Zirconia Crown'],
    benefitsAndLimits: {
      benefits: [
        'Relieves acute nerve pain while saving your natural biological tooth',
        'Prevents adjacent tooth shifting and jawbone loss associated with extraction',
        'Modern anesthesia and rotary instruments keep visits comfortable and predictable',
      ],
      limitations: [
        'Teeth with vertical root fractures or non-restorable decay below bone level may not be candidates',
        'Post-RCT molar teeth require timely crown placement to prevent structural splitting',
      ],
    },
    aftercare: [
      'Avoid chewing hard or crunchy items on the treated tooth until the permanent crown is cemented.',
      'Mild tenderness for 24–48 hours is normal and settles with prescribed supportive care.',
      'Maintain routine brushing, flossing, and attend your crown restoration visit promptly.',
    ],
    faqs: [
      {
        q: 'Is root canal treatment painful?',
        a: 'No. Performed under thorough local anesthesia with modern rotary instruments, root canal therapy feels comparable to receiving a routine tooth filling.',
      },
      {
        q: 'Do I always need a crown after a root canal?',
        a: 'For back teeth (molars and premolars) and structurally weakened front teeth, a custom dental crown is strongly advised to protect the tooth from chewing fractures.',
      },
    ],
    related: ['crowns-bridges', 'dental-trauma', 'dental-implants'],
  },
  {
    slug: 'crowns-bridges',
    title: 'Crowns & Fixed Bridges',
    category: 'Restorative',
    tagline: 'Custom monolithic Zirconia and E-max all-ceramic restorations engineered for lifelike translucency and bite strength.',
    image: '/assets/images/treatment-crowns-bridges.webp',
    imageAlt: '3D diagram of a three-unit ceramic dental bridge and crowns',
    whatsappText: 'Hello AJ Dental, I would like to inquire about Crowns and Bridges.',
    intro:
      'Teeth weakened by extensive decay, fractures, large old fillings, or root canal treatment need full protective coverage, while single or short-span gaps can be bridged seamlessly when implants are not chosen.',
    involves:
      'A dental crown encases the entire visible portion of a prepared tooth like a precision protective cap. A fixed dental bridge uses adjacent anchor crowns to support one or more replacement teeth across a gap.',
    reasons: [
      'Protecting a tooth following Root Canal Treatment',
      'Rebuilding fractured, worn, or severely decayed teeth',
      'Replacing one or more missing teeth with a fixed non-removable bridge',
      'Upgrading chipped or discolored older restorations',
    ],
    procedure: [
      {
        step: 'Tooth Preparation & Shade Selection',
        desc: 'Conservative shaping of the tooth under comfort-focused care, paired with natural enamel shade matching.',
      },
      {
        step: 'Precision Impressions',
        desc: 'Accurate margin recording ensures hermetic gum-line sealing to guard against recurrent decay.',
      },
      {
        step: 'Temporary Protection',
        desc: 'A provisional crown safeguards the prepared tooth while the dental laboratory fabricates your ceramic restoration.',
      },
      {
        step: 'Final Cementation & Bite Calibration',
        desc: 'Fit, contacts, shade, and bite harmony are verified carefully before permanent bonding.',
      },
    ],
    options: ['Monolithic Zirconia Crowns (metal-free high strength)', 'E-max Lithium Disilicate All-Ceramic Crowns', 'Porcelain-Fused-to-Metal (PFM) Options', 'Fixed Multi-Unit Dental Bridges'],
    benefitsAndLimits: {
      benefits: [
        'Metal-free ceramics avoid dark grey lines along the gum margin',
        'High masticatory strength suited for heavy back-tooth chewing forces',
        'Custom shade matching blends naturally with adjacent teeth',
      ],
      limitations: [
        'Traditional bridges require shaping adjacent anchor teeth (unlike implants)',
        'Teeth grinding (bruxism) habits may require protective nightguards to guard porcelain',
      ],
    },
    aftercare: [
      'Avoid biting ice, hard nut shells, or opening packaging with crowned teeth.',
      'Floss daily around crown margins and use superfloss or water flossers beneath bridge pontics.',
      'Attend periodic dental check-ups to inspect gum health around margins.',
    ],
    faqs: [
      {
        q: 'What is the difference between Zirconia and PFM crowns?',
        a: 'Monolithic Zirconia and E-max are completely metal-free ceramics offering superior natural light translucency and eliminating dark metal edges near the gumline.',
      },
      {
        q: 'How many visits are needed for crowns or bridges?',
        a: 'Typically two visits over 3–7 business days: one for preparation and precision impressions, and a second for final verification and cementation.',
      },
    ],
    related: ['root-canal', 'dental-implants', 'cosmetic-dentistry'],
  },
  {
    slug: 'cosmetic-dentistry',
    title: 'Teeth Whitening & Cosmetic Dentistry',
    category: 'Cosmetic & Aligners',
    tagline: 'Enamel-safe in-clinic whitening and tooth-colored composite bonding to restore natural smile brightness.',
    image: '/assets/images/treatment-cosmetic-dentistry.webp',
    imageAlt: 'Bright healthy smile inspected with a clean dental mirror',
    whatsappText: 'Hello AJ Dental, I would like to inquire about Teeth Whitening and Cosmetic Dentistry.',
    intro:
      'Daily tea, coffee, turmeric-rich foods, and natural enamel maturation gradually dull tooth brightness, while minor front-tooth chips or small midline spaces can affect smile harmony.',
    involves:
      'Medically supervised in-clinic bleaching protocols lift intrinsic and surface stains while protecting gum tissues, paired with sculptural tooth-colored composite bonding and invisible tooth-shaded fillings.',
    reasons: [
      'Deep coffee, tea, spice, or age-related enamel discoloration',
      'Minor incisal chips, worn edges, or uneven tooth contours',
      'Small gaps between front teeth (diastema closure)',
      'Replacing dark metallic amalgam fillings with tooth-shaded composite resin',
    ],
    procedure: [
      {
        step: 'Oral Hygiene Prep & Shade Assessment',
        desc: 'Checking teeth and gums to ensure decay-free enamel; pre-scaling removes surface plaque before brightening.',
      },
      {
        step: 'Gum Barrier Isolation',
        desc: 'Protective gingival barriers shield lips and soft gum margins throughout clinical whitening.',
      },
      {
        step: 'Controlled Enamel Brightening or Bonding',
        desc: 'Desensitizing clinical gel application or layered aesthetic composite sculpting and curing.',
      },
      {
        step: 'Polishing & Desensitizing Care',
        desc: 'Enamel mineral soothing gel and luster polishing for a smooth, natural finish.',
      },
    ],
    options: ['In-Clinic Supervised Teeth Whitening', 'Aesthetic Composite Veneers & Bonding', 'Tooth-Colored Composite Fillings', 'Midline Diastema Closure'],
    benefitsAndLimits: {
      benefits: [
        'Visible brightening achieved safely in a single supervised appointment',
        'Conservative composite bonding preserves natural enamel with minimal or zero drilling',
        'Desensitizing agents help protect against sensitivity',
      ],
      limitations: [
        'Whitening lightens natural enamel only and does not alter existing crowns or fillings',
        'Mild temporary sensitivity can occur for 24–48 hours in sensitive teeth',
        'Gradual staining over time varies based on tea/coffee habits',
      ],
    },
    aftercare: [
      'Follow a low-staining diet ("white diet" avoiding dark coffee, red sauces, turmeric, and cola) for 48 hours after whitening.',
      'Use desensitizing toothpaste if advised for brief post-visit sensitivity.',
      'Schedule periodic hygiene polishing to keep composite and natural enamel glossy.',
    ],
    faqs: [
      {
        q: 'Does clinical teeth whitening damage enamel?',
        a: 'No. When preceded by clinical assessment and conducted under professional gum isolation with buffered gels, teeth whitening safely brightens teeth without eroding enamel.',
      },
      {
        q: 'Can composite bonding fix a small chipped front tooth in one visit?',
        a: 'Yes. Minor edge chips and small front-tooth gaps can typically be sculpted seamlessly in a single comfortable appointment.',
      },
    ],
    related: ['scaling-polishing', 'aligners-braces', 'crowns-bridges'],
  },
  {
    slug: 'pediatric-dentistry',
    title: 'Pediatric Dentistry',
    category: 'Pediatric',
    tagline: "Gentle, fear-free child dental care at Riya's Pedo Care nurturing confident cavity-free habits from infancy through teens.",
    image: '/assets/images/clinic-pedocare-lounge.webp',
    imageAlt: "Riya's Pedo Care dedicated child dental lounge at AJ Multispeciality Dental Clinic",
    whatsappText: "Hello AJ Dental, I would like to book a child visit at Riya's Pedo Care.",
    intro:
      'Primary milk teeth guide jaw growth, support clear speech development, enable balanced nutrition, and reserve space for permanent adult teeth. Protecting them builds lifelong comfort with dental care.',
    involves:
      "Inside our dedicated Riya's Pedo Care wing, visits progress at your child's pace using gentle Tell-Show-Do communication, pit and fissure sealants, topical fluoride therapy, habit correction guidance, and kid-friendly tooth restorations.",
    reasons: [
      'First baby check-ups around age 1 or first tooth eruption',
      'Early cavity prevention with sealants and fluoride',
      'Gentle treatment of baby-tooth decay or pediatric toothache',
      'Correcting prolonged thumb-sucking, mouth breathing, or tongue thrusting',
    ],
    procedure: [
      {
        step: 'Happy Visit Acclimatization',
        desc: 'Non-threatening introduction using friendly words ("counting teeth", "tooth shower") so children feel safe.',
      },
      {
        step: 'Gentle Examination & Growth Tracking',
        desc: 'Checking tooth eruption, bite alignment, enamel strength, and early caries risk.',
      },
      {
        step: 'Preventive or Restorative Care',
        desc: 'Protective sealants, fluoride varnish, biocompatible fillings, or pediatric pulpotomy/crowns as needed.',
      },
      {
        step: 'Parent Home-Care Coaching',
        desc: 'Guidance on child-safe toothpaste amounts, brushing supervision, and tooth-friendly snacks.',
      },
    ],
    options: ['Happy Exploratory First Visits', 'Pit & Fissure Sealants', 'Topical Fluoride Remineralization', 'Pediatric Pulpotomy & Stainless Steel / Zirconia Crowns', 'Oral Habit Appliances & Guidance'],
    benefitsAndLimits: {
      benefits: [
        'Prevents childhood dental fear through calm, patient pacing',
        'Stops early cavities before pain or premature milk-tooth loss occurs',
        'Supports healthy permanent tooth eruption and arch spacing',
      ],
      limitations: [
        'Young children require consistent parent-assisted brushing at home between 6-month visits',
        'Severe cooperation challenges or extensive decay may require phased visits',
      ],
    },
    aftercare: [
      'Supervise brushing twice daily with an age-appropriate pea/rice-grain sized fluoride toothpaste.',
      'Limit sticky sweet snacks between meals and encourage plain water after food.',
      'Visit every 6 months to monitor eruption and re-apply preventive sealants or fluoride if needed.',
    ],
    faqs: [
      {
        q: 'Why treat cavities in baby teeth if they eventually fall out?',
        a: 'Premature loss of milk teeth can cause neighboring teeth to drift and block space for permanent teeth, while untreated decay can cause pain and affect developing permanent buds underneath.',
      },
      {
        q: 'What happens if my child is anxious or scared?',
        a: 'We never force treatment during an anxious visit. We use unhurried Tell-Show-Do orientation, letting children watch tools gently before starting.',
      },
    ],
    related: ['scaling-polishing', 'aligners-braces', 'dental-trauma'],
  },
  {
    slug: 'gum-care',
    title: 'Gum Treatments & Flap Surgery',
    category: 'Surgical & Implants',
    tagline: 'Specialized periodontal curettage, root planing, and bone-preserving flap procedures to restore firm, healthy gums.',
    image: '/assets/images/treatment-gum-care.webp',
    imageAlt: 'Subgingival periodontal curettage and gum pocket cleaning 3D diagram',
    whatsappText: 'Hello AJ Dental, I would like to consult regarding bleeding gums or periodontal treatment.',
    intro:
      'Healthy gums fit snugly around teeth and do not bleed during brushing. Persistent gum bleeding, chronic bad breath, receding gums, and loose teeth indicate underlying gingivitis or periodontitis.',
    involves:
      'Periodontal therapy clears hardened subgingival calculus and bacterial pockets beneath the gumline via deep scaling, root planing, curettage, and—for advanced bone defects—open flap surgery with regenerative bone grafting.',
    reasons: [
      'Bleeding gums while brushing or flossing',
      'Swollen, tender, or receding gum margins exposing tooth roots',
      'Persistent bad breath (halitosis) despite brushing',
      'Loose or drifting teeth caused by periodontal bone loss',
    ],
    procedure: [
      {
        step: 'Periodontal Pocket Mapping',
        desc: 'Measuring gum pocket depths and evaluating bone support on diagnostic radiographs.',
      },
      {
        step: 'Deep Scaling & Subgingival Curettage',
        desc: 'Removing deep tartar deposits and inflamed soft tissue comfortably under local anesthesia.',
      },
      {
        step: 'Open Flap & Regenerative Grafting (if needed)',
        desc: 'Gently lifting the gum flap for direct root visualization, deep debridement, and biocompatible bone graft placement.',
      },
      {
        step: 'Periodontal Maintenance Reviews',
        desc: 'Periodic follow-ups every 3–6 months to stabilize gum attachment and protect bone support.',
      },
    ],
    options: ['Deep Scaling & Root Planing', 'Subgingival Curettage', 'Periodontal Open Flap Surgery', 'Biocompatible Bone Grafting Regeneration'],
    benefitsAndLimits: {
      benefits: [
        'Halts bleeding, gum inflammation, and progressive jawbone loss',
        'Helps stabilize mobile teeth and prevent premature tooth loss',
        'Improves systemic oral hygiene and freshens breath',
      ],
      limitations: [
        'Periodontal stabilization depends heavily on strict daily plaque control and smoking cessation',
        'Systemic factors like uncontrolled blood sugar must be co-managed for optimal gum healing',
      ],
    },
    aftercare: [
      'Use prescribed soft-bristle technique and antiseptic mouth rinses gently while gums heal.',
      'Avoid hard, spicy, or crunchy foods during the first few days after flap surgery.',
      'Never skip maintenance periodontal cleanings once pockets stabilize.',
    ],
    faqs: [
      {
        q: 'Is periodontal flap surgery painful?',
        a: 'No. The area is thoroughly numbed with local anesthesia, and sutures used are fine and gentle. Mild post-care soreness settles cleanly with prescribed medication.',
      },
      {
        q: 'Can bleeding gums be cured with toothpaste alone?',
        a: 'Toothpaste cannot remove hardened calculus trapped below the gumline. Professional ultrasonic and periodontal cleaning is needed to let gums heal tightly again.',
      },
    ],
    related: ['scaling-polishing', 'dental-implants', 'oral-surgery'],
  },
  {
    slug: 'oral-surgery',
    title: 'Oral Surgery & Wisdom Teeth',
    category: 'Surgical & Implants',
    tagline: 'Atraumatic surgical wisdom tooth removal and minor oral surgery performed under strict sterile protocols.',
    image: '/assets/images/treatment-oral-surgery.webp',
    imageAlt: '3D anatomical cross-section showing an impacted wisdom tooth pressing against neighboring molar',
    whatsappText: 'Hello AJ Dental, I am having wisdom tooth pain and need a consultation.',
    intro:
      'Third molars (wisdom teeth) often lack sufficient jaw space to erupt upright, leaving them partially trapped under gum flaps or angled against neighboring molars.',
    involves:
      'Atraumatic surgical extraction uses precision sectioning and gentle bone preservation under effective local anesthesia to remove impacted wisdom teeth, non-restorable roots, or minor oral cysts cleanly.',
    reasons: [
      'Recurrent gum swelling and pain over a partially erupted wisdom tooth (pericoronitis)',
      'Impacted third molars pushing against adjacent second molars or causing decay',
      'Deeply fractured roots that cannot be restored with root canals or crowns',
      'Minor oral cysts or pre-prosthetic ridge smoothing prior to dentures',
    ],
    procedure: [
      {
        step: 'Radiographic Nerve & Root Mapping',
        desc: 'Evaluating root curvature and proximity to jaw nerve canals before planning extraction.',
      },
      {
        step: 'Sterile Surgical Preparation & Anesthesia',
        desc: 'Using autoclaved surgical kits, single-use disposables, and thorough local numbing.',
      },
      {
        step: 'Atraumatic Sectioning & Removal',
        desc: 'Dividing impacted teeth gently to protect surrounding cortical bone and shorten recovery.',
      },
      {
        step: 'Socket Closure & Recovery Guidance',
        desc: 'Placing resorbable or fine sutures where needed along with clear written post-op instructions.',
      },
    ],
    options: ['Simple & Complicated Tooth Extractions', 'Impacted Wisdom Tooth Surgical Removal', 'Minor Cyst Enucleation', 'Pre-Prosthetic Alveoloplasty'],
    benefitsAndLimits: {
      benefits: [
        'Eliminates recurrent wisdom-tooth jaw, ear, and swallowing discomfort',
        'Protects neighboring sound second molars from hidden decay or root resorption',
        'Atraumatic technique minimizes post-operative swelling and speeds socket healing',
      ],
      limitations: [
        'Temporary cheek swelling or jaw stiffness for 2–4 days is typical after impacted lower extractions',
        'Requires strict adherence to clot-protection rules (no straws/smoking) to avoid dry socket',
      ],
    },
    aftercare: [
      'Bite gently on sterile gauze for 30–45 minutes; avoid vigorous spitting or drinking through a straw for 48 hours.',
      'Apply cold compresses intermittently outside the cheek on day one and enjoy cool soft foods.',
      'Avoid smoking, alcohol, and hot spicy meals while the socket clot stabilizes.',
    ],
    faqs: [
      {
        q: 'Do all wisdom teeth need to be extracted?',
        a: 'No. Wisdom teeth that erupt straight, stay easy to brush, and cause no decay or gum infection can often be monitored safely during routine check-ups.',
      },
      {
        q: 'How long is recovery after surgical wisdom tooth removal?',
        a: 'Most patients resume light desk work within 1–2 days, while initial gum closure takes about 7–10 days.',
      },
    ],
    related: ['dental-implants', 'gum-care', 'dental-trauma'],
  },
  {
    slug: 'dental-trauma',
    title: 'Dental Trauma Care',
    category: 'Surgical & Implants',
    tagline: 'Prompt clinical intervention for chipped, loosened, displaced, or knocked-out teeth following accidents or sports injuries.',
    image: null,
    isCustomTraumaVisual: true,
    imageAlt: 'Dental trauma emergency protocol and tooth stabilization overview',
    whatsappText: 'EMERGENCY: I need urgent assistance for a damaged / knocked out tooth.',
    intro:
      'Accidental impacts from falls, sports, or collisions can chip, loosen, displace, or completely knock out a tooth. Prompt clinical attention significantly improves the chance of preserving natural tooth structure and vitality.',
    involves:
      'Emergency trauma stabilization includes flexible splinting of loosened or avulsed teeth, aesthetic composite rebuilding of fractured enamel, vital pulp protection when nerves are exposed, and gentle lip or gum soft-tissue suturing.',
    reasons: [
      'Chipped or fractured front teeth from falls or sports collisions',
      'Loosened or pushed-out-of-position (luxated) permanent or baby teeth',
      'Completely knocked-out (avulsed) adult tooth needing urgent re-implantation',
      'Lip, tongue, or gum lacerations following mouth trauma',
    ],
    procedure: [
      {
        step: 'Urgent Assessment & Stabilization',
        desc: 'Immediate evaluation of tooth mobility, nerve exposure, jaw alignment, and diagnostic X-rays.',
      },
      {
        step: 'Repositioning & Flexible Splinting',
        desc: 'Gently guiding displaced or avulsed teeth back into position and stabilizing with a flexible splint.',
      },
      {
        step: 'Pulp & Enamel Protection',
        desc: 'Protecting exposed dentin/pulp or bonding chipped edges aesthetically.',
      },
      {
        step: 'Follow-Up Vitality Monitoring',
        desc: 'Scheduled reviews over subsequent weeks to monitor pulp recovery or initiate timely root canal care if needed.',
      },
    ],
    options: ['Emergency Tooth Splinting', 'Avulsed Tooth Re-implantation', 'Fractured Enamel Composite Repair', 'Vital Pulp Capping & Trauma Follow-Up'],
    benefitsAndLimits: {
      benefits: [
        'Rapid stabilization maximizes survival of displaced and knocked-out teeth',
        'Immediate enamel sealing reduces bacterial invasion and sensitivity',
      ],
      limitations: [
        'Re-implantation prognosis for knocked-out adult teeth depends critically on time out of mouth (ideally under 30–60 minutes) and storage in milk/saline',
        'Severe facial bone fractures or uncontrolled bleeding require immediate hospital emergency care',
      ],
    },
    aftercare: [
      'Hold a knocked-out adult tooth ONLY by the white crown—never touch or scrub the root.',
      'Rinse gently with cold milk or saline if soiled, place back gently if calm or store submerged in cold milk, and reach the clinic immediately (+91 99766 75353).',
      'Follow a soft diet for 1–2 weeks while splints stabilize healing periodontal fibers.',
    ],
    faqs: [
      {
        q: 'What should I store a knocked-out adult tooth in while coming to the clinic?',
        a: 'Cold plain milk or clean saline keeps root-surface cells viable far better than dry tissue or tap water. Avoid scrubbing the root and call +91 99766 75353 right away.',
      },
      {
        q: 'Should a knocked-out baby (milk) tooth be pushed back into the socket?',
        a: 'No—never force a knocked-out baby tooth back in, as it can injure the developing permanent tooth bud underneath. Bring your child promptly for clinical evaluation.',
      },
    ],
    related: ['root-canal', 'pediatric-dentistry', 'oral-surgery'],
  },
  {
    slug: 'dentures',
    title: 'Complete & Partial Dentures',
    category: 'Restorative',
    tagline: 'Custom-crafted acrylic, flexible nylon, and cast-metal removable prostheses restoring comfortable chewing and facial harmony.',
    image: '/assets/images/treatment-dentures.webp',
    imageAlt: 'Dental clinician holding precision upper and lower complete denture models',
    whatsappText: 'Hello AJ Dental, I would like to inquire about Dentures.',
    intro:
      'Losing multiple teeth or an entire dental arch makes everyday eating difficult, affects speech clarity, and allows cheeks and lips to lose natural vertical facial support.',
    involves:
      'Multi-stage precision impressions create custom removable Complete Dentures (for full arches) or Partial Dentures (acrylic, cast-metal, or metal-free lightweight flexible nylon) calibrated to your bite and complexion.',
    reasons: [
      'Replacing all teeth in upper or lower jaws comfortably',
      'Filling multiple missing tooth spaces while preserving remaining sound teeth',
      'Upgrading loose, worn, or ill-fitting older dentures',
      'Restoring natural facial height and lip support',
    ],
    procedure: [
      {
        step: 'Primary & Custom Border-Molded Impressions',
        desc: 'Capturing accurate gum ridge contours to maximize suction stability and minimize sore spots.',
      },
      {
        step: 'Jaw Relation & Shade Trial',
        desc: 'Measuring natural bite height and selecting teeth shapes and gum shades suited to your features.',
      },
      {
        step: 'Wax Try-In Preview',
        desc: 'Evaluating speech, smile aesthetics, and balanced bite before final acrylic processing.',
      },
      {
        step: 'Delivery & Comfort Adjustments',
        desc: 'Fitting the finished dentures with follow-up fine-tuning for pressure-free chewing.',
      },
    ],
    options: ['Complete Acrylic Dentures', 'Partial Acrylic & Cast Partial Dentures', 'Lightweight Flexible Nylon Dentures (clasp-free aesthetics)', 'Implant-Supported Overdentures'],
    benefitsAndLimits: {
      benefits: [
        'Non-surgical, cost-accessible option for replacing multiple missing teeth',
        'Restores balanced facial profile contours and speech clarity',
        'Flexible nylon partials eliminate noticeable metal clasps',
      ],
      limitations: [
        'New wearers require a brief 2–3 week muscle and tongue adaptation period',
        'Jawbone ridges naturally remodel over years, so periodic relining or implant stabilization may be helpful',
      ],
    },
    aftercare: [
      'Remove dentures overnight to let gum tissues rest and soak dentures in clean water or cleanser.',
      'Brush dentures softly over a folded towel or water-filled basin so accidental drops do not fracture them.',
      'Clean gums, tongue, and palate gently every morning and attend annual fit checks.',
    ],
    faqs: [
      {
        q: 'What are flexible dentures and when are they recommended?',
        a: 'Flexible dentures use a thin biocompatible nylon base for partial tooth replacement, offering natural gum translucency without visible metal clasps.',
      },
      {
        q: 'Can loose lower dentures be made more stable?',
        a: 'Yes—precise border impressions help significantly, and for severely resorbed lower ridges, two dental implants can anchor an implant-retained overdenture firmly.',
      },
    ],
    related: ['dental-implants', 'crowns-bridges', 'gum-care'],
  },
  {
    slug: 'scaling-polishing',
    title: 'Scaling & Polishing',
    category: 'Preventive',
    tagline: 'Gentle ultrasonic removal of hardened calculus, plaque, and daily food stains to keep gums firm and breath fresh.',
    image: '/assets/images/treatment-scaling-polishing.webp',
    imageAlt: '3D diagram of an ultrasonic scaler removing calculus cleanly along the gumline',
    whatsappText: 'Hello AJ Dental, I would like to book a Scaling and Polishing session.',
    intro:
      'Even with dedicated brushing and flossing, minerals in saliva gradually harden plaque along the gum margin into insoluble calculus (tartar) that home brushing cannot dislodge.',
    involves:
      'Ultrasonic scaling uses high-frequency micro-vibrations and fine cool water mist to vibrate tartar deposits off enamel without scratching the tooth surface, followed by smooth luster polishing.',
    reasons: [
      'Hardened yellow or brown tartar buildup behind lower front teeth or molars',
      'Early gum redness or mild bleeding during brushing',
      'Stubborn surface coffee, tea, or spice staining',
      'Routine 6-month preventive check-ups and fresh breath maintenance',
    ],
    procedure: [
      {
        step: 'Preventive Oral Exam',
        desc: 'Checking enamel, restorations, and gum margins before cleaning begins.',
      },
      {
        step: 'Ultrasonic Calculus Removal',
        desc: 'Gently dislodging supragingival and shallow subgingival tartar with water-cooled tips.',
      },
      {
        step: 'Prophylaxis Polishing',
        desc: 'Buffing tooth surfaces smooth with fine paste so plaque cannot cling easily afterward.',
      },
      {
        step: 'Oral Hygiene Tailoring',
        desc: 'Practical guidance on toothbrush bristle firmness and interdental brushing.',
      },
    ],
    options: ['Routine Ultrasonic Scaling & Polishing', 'Stain Removal & Prophylaxis Buffing', '6-Month Family Preventive Recall'],
    benefitsAndLimits: {
      benefits: [
        'Prevents mild gingivitis from progressing into destructive periodontitis and bone loss',
        'Freshens breath immediately by clearing anaerobic plaque reservoirs',
        'Polishes away tea, coffee, and food surface stains safely',
      ],
      limitations: [
        'Scaling removes external stains and tartar—it does not change deep intrinsic enamel shade (which requires whitening)',
        'Teeth previously covered by heavy tartar may feel slight temporary temperature awareness for a few days as gums tighten',
      ],
    },
    aftercare: [
      'Use a soft-bristled toothbrush twice daily angled gently toward the gumline.',
      'Floss or clean between tight tooth contacts once daily.',
      'Schedule preventive check-ups and cleanings roughly every 6 months.',
    ],
    faqs: [
      {
        q: 'Does dental scaling weaken teeth or scratch enamel?',
        a: 'No—this is a common myth. Ultrasonic tips vibrate against hardened tartar and do not cut or thin healthy enamel. Removing tartar stops the real cause of loose teeth: gum bone loss.',
      },
      {
        q: 'How long does a scaling and polishing session take?',
        a: 'A routine preventive cleaning typically finishes comfortably within 25–40 minutes.',
      },
    ],
    related: ['gum-care', 'cosmetic-dentistry', 'pediatric-dentistry'],
  },
  {
    slug: 'dental-tourism',
    title: 'Dental Tourism Desk',
    category: 'International',
    tagline: 'Coordinated pre-travel remote case reviews and streamlined clinical scheduling for NRI and international visitors in Chennai.',
    image: '/assets/images/clinic-dr-mercy-reception.webp',
    imageAlt: 'Dr. Mercy Sakthivel welcoming patients at AJ Multispeciality Dental Clinic West Tambaram',
    whatsappText: 'Hello AJ Dental, I am inquiring from overseas regarding dental treatment in Chennai.',
    intro:
      'For non-resident Indians (NRIs) and international visitors traveling to Chennai, combining family visits or leisure travel with attentive multispeciality dental care saves stress when every step is planned in advance.',
    involves:
      'Our dedicated Dental Tourism Desk facilitates remote pre-travel assessments with Dr. Mercy Sakthivel, tentative visit timelines, coordinated multi-visit appointments just 15–20 minutes from Chennai International Airport (MAA), and comprehensive post-departure documentation.',
    reasons: [
      'Dental implants, zirconia crowns, and full-arch restorative rehabilitation during visits to India',
      'Clear aligners fitted in Chennai with remote progress monitoring',
      'Coordinated family check-ups and multi-procedure itineraries',
    ],
    procedure: [
      {
        step: 'Initial Remote Enquiry',
        desc: 'Submit your dental concerns, past X-rays or photos, and tentative Chennai arrival dates.',
      },
      {
        step: 'Preliminary Review & Virtual Discussion',
        desc: 'Dr. Mercy Sakthivel reviews your case remotely to outline realistic options and visit durations.',
      },
      {
        step: 'Coordinated West Tambaram Care',
        desc: 'Streamlined diagnostic imaging and clinical sessions 15–20 minutes from Chennai Airport.',
      },
      {
        step: 'Departure Records & WhatsApp Follow-Up',
        desc: 'Receive treatment notes, prosthetic details, and remote check-in support upon returning home.',
      },
    ],
    options: ['Pre-Travel Digital Assessment', 'Coordinated Implant & Prosthetic Scheduling', 'Clear Aligner Fitting & Remote Check-Ins'],
    benefitsAndLimits: {
      benefits: [
        'Direct communication with Dr. Mercy Sakthivel before booking travel',
        'Convenient 9–10 km proximity to Chennai International Airport (MAA)',
        'Itemized clinical receipts and treatment summaries for home records',
      ],
      limitations: [
        'Final surgical feasibility, visit counts, and costs are confirmed only after in-person exam and X-rays',
        'AJ Dental coordinates clinical appointments only and does not book flights, visas, or hotels directly',
      ],
    },
    aftercare: [
      'Allow recommended recovery buffer days prior to long-haul flights after surgical extractions or implants.',
      'Carry your clinic prosthetic certificates and radiographs back home for routine local hygiene care.',
    ],
    faqs: [
      {
        q: 'How close is the clinic to Chennai International Airport?',
        a: 'AJ Multispeciality Dental Clinic in West Tambaram is roughly 9–10 km (15–20 minutes) from Chennai International Airport (MAA) via GST Road.',
      },
      {
        q: 'Can you confirm treatment timeline before I fly?',
        a: 'Yes—sharing recent radiographs or photos lets us estimate required clinical days in advance, subject to final in-person diagnostic verification.',
      },
    ],
    related: ['dental-implants', 'crowns-bridges', 'aligners-braces'],
  },
];

export function getTreatmentBySlug(slug) {
  return TREATMENTS.find((t) => t.slug === slug);
}
