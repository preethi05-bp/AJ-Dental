export const CLINIC_INFO = {
  name: 'AJ Multispeciality Dental Clinic',
  shortName: 'AJ Dental',
  wingName: "Riya's Pedo Care",
  director: 'Dr. Mercy Sakthivel',
  directorRole: 'Managing Director & Dental Surgeon',
  address:
    '#54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram, Tambaram, Chennai - 600045, Tamil Nadu, India',
  shortAddress: '#54, First Floor, Mudichur Road, West Tambaram, Chennai - 600045',
  primaryPhone: '+91 99766 75353',
  primaryPhoneHref: 'tel:+919976675353',
  secondaryPhone: '+91 73972 32369',
  secondaryPhoneHref: 'tel:+917397232369',
  whatsappNumber: '919976675353',
  primaryEmail: 'clinicajdental@gmail.com',
  secondaryEmail: 'mercydentist1999@gmail.com',
  instagramHandle: '@a.j.dentalcare',
  instagramUrl: 'https://www.instagram.com/a.j.dentalcare?igsh=NHA1MHRiZWF5enVm',
  mapsDirectionsUrl:
    'https://www.google.com/maps/dir/?api=1&destination=AJ+Multispeciality+Dental+Clinic+54+Mudichur+Road+West+Tambaram+Chennai+600045',
  mapsQueryUrl:
    'https://maps.google.com/?q=AJ+Multispeciality+Dental+Clinic+Mudichur+Road+West+Tambaram+Chennai',
  mapsEmbedUrl:
    'https://www.google.com/maps?q=AJ+Multispeciality+Dental+Clinic,+54+Mudichur+Road,+West+Tambaram,+Chennai+600045&output=embed',
  hours: {
    summary: 'Mon – Sat: 9:00 AM – 1:30 PM & 4:30 PM – 9:00 PM',
    sunday: 'Sunday: By Appointment',
    morning: '9:00 AM – 1:30 PM',
    evening: '4:30 PM – 9:00 PM',
  },
  weeklySchedule: [
    { day: 'Mon', label: 'Monday', slots: '9:00 AM – 1:30 PM\n4:30 PM – 9:00 PM', open: true },
    { day: 'Tue', label: 'Tuesday', slots: '9:00 AM – 1:30 PM\n4:30 PM – 9:00 PM', open: true },
    { day: 'Wed', label: 'Wednesday', slots: '9:00 AM – 1:30 PM\n4:30 PM – 9:00 PM', open: true },
    { day: 'Thu', label: 'Thursday', slots: '9:00 AM – 1:30 PM\n4:30 PM – 9:00 PM', open: true },
    { day: 'Fri', label: 'Friday', slots: '9:00 AM – 1:30 PM\n4:30 PM – 9:00 PM', open: true },
    { day: 'Sat', label: 'Saturday', slots: '9:00 AM – 1:30 PM\n4:30 PM – 9:00 PM', open: true },
    { day: 'Sun', label: 'Sunday', slots: 'By Appointment', open: false },
  ],
};

export function buildWhatsAppUrl(
  message = 'Hello AJ Multispeciality Dental Clinic, I would like to enquire about an appointment.'
) {
  return `https://api.whatsapp.com/send/?phone=${CLINIC_INFO.whatsappNumber}&text=${encodeURIComponent(message)}`;
}

export const PHILOSOPHY_PILLARS = [
  {
    title: 'Personalized Dental Care',
    desc: 'Every mouth is unique. We formulate treatment recommendations tailored specifically to your clinical anatomy, oral health priorities, and personal comfort.',
  },
  {
    title: 'Modern Technology',
    desc: 'Equipped with digital intraoral imaging, precise rotary endodontic systems, and ultrasonic tools that support accurate diagnosis and minimally invasive care.',
  },
  {
    title: 'Family-Friendly Environment',
    desc: "From toddlers attending their first dental check-up at Riya's Pedo Care to elders seeking stable restorative solutions, we serve every generation under one roof.",
  },
  {
    title: 'Convenient Clinic Hours',
    desc: 'Located centrally on Mudichur Road, West Tambaram with morning and evening consulting hours designed around work and school schedules.',
  },
];

export const TRUST_PILLARS = [
  {
    title: 'Rigorous Infection Control & Autoclaving',
    desc: 'Every dental instrument undergoes multi-step ultrasonic cleaning, sealing in medical pouches, and pressurized autoclave sterilization to prevent cross-contamination.',
  },
  {
    title: 'Transparent Treatment Planning',
    desc: 'No unexpected steps. We review your dental condition thoroughly with you, explain alternative treatment paths, and discuss visit timelines in detail before starting.',
  },
  {
    title: 'Central West Tambaram Accessibility',
    desc: 'Conveniently situated on Mudichur Road (#54, 1st Floor, above Indane - Pattammal Gas Agency) with easy public transit and vehicle access.',
  },
];

export const ABOUT_VALUES = {
  vision:
    'To become the most trusted and advanced dental clinic in Tambaram, known for delivering exceptional care, pioneering modern dentistry, and inspiring confident smiles through integrity, innovation, and community-focused service.',
  mission:
    'To provide personalized, ethical, and high-quality dental care that prioritizes patient comfort, long-term health, and clinical excellence. By integrating modern dental technology with skilled hands and compassionate hearts, we aim to redefine the dental experience for families.',
  coreValues: [
    {
      name: 'Compassion',
      desc: 'Treating every patient with empathy, warmth, and gentle respect.',
    },
    {
      name: 'Integrity',
      desc: 'Honest advice without unnecessary procedures.',
    },
    {
      name: 'Precision',
      desc: 'High-standard dental engineering and clinical accuracy.',
    },
    {
      name: 'Excellence',
      desc: 'Continuous learning and modern hygiene standards.',
    },
  ],
  sterilization: [
    {
      title: 'Multi-Step Pressurized Autoclaving',
      desc: 'All surgical and non-disposable instruments undergo ultrasonic pre-cleaning, sterilization pouch packaging with chemical indicators, and Class-B autoclave sterilization.',
    },
    {
      title: 'Disposables for Every Patient',
      desc: 'Gloves, suction tips, patient drapes, glasses, and needles are single-use disposables opened directly in front of the patient and safely discarded.',
    },
    {
      title: 'Operatory Surface Disinfection',
      desc: 'Dental chairs, unit surfaces, and overhead operatory lights are thoroughly disinfected with hospital-grade broad-spectrum surface antimicrobials between every appointment.',
    },
  ],
};

export const VERIFIED_TESTIMONIALS = [
  {
    quote:
      'Dr. Mercy Sakthivel explained the entire procedure before starting. The clinic is very clean, and the treatment was completely painless. Highly recommended for families in Tambaram.',
    author: 'Patient Review',
    context: 'West Tambaram Resident',
  },
  {
    quote:
      "Brought my 6-year-old daughter to Riya's Pedo Care. Usually, she gets terrified of dentists, but the doctor was so patient and friendly that she completed her filling without crying once.",
    author: 'Parent Review',
    context: "Riya's Pedo Care Visitor",
  },
  {
    quote:
      'Had my root canal and crown done here. The appointment scheduling was punctual, hygiene standards are excellent, and the follow-up care was very reassuring.',
    author: 'Dental Patient',
    context: 'Tambaram, Chennai',
  },
];

export const GENERAL_FAQS = [
  {
    category: 'Appointments',
    q: 'How do I book an appointment at AJ Multispeciality Dental Clinic?',
    a: 'You can submit an appointment request directly through our booking form on this website, call our reception numbers (+91 99766 75353 / +91 73972 32369), or message us on WhatsApp. Scheduled slots operate Monday through Saturday (9:00 AM – 1:30 PM and 4:30 PM – 9:00 PM), and Sunday by appointment. All online submissions are treated as requests until reception confirms your slot.',
  },
  {
    category: 'First Visit',
    q: 'What happens during my first dental consultation?',
    a: 'During your first visit, Dr. Mercy Sakthivel or our clinical team conducts an oral examination, assesses any areas of discomfort, and reviews diagnostic radiographs if required. We then discuss clinical findings, explain alternative options, and formulate a transparent treatment plan before beginning any procedure.',
  },
  {
    category: 'Treatments',
    q: 'Are root canals and restorative dental procedures painful?',
    a: 'With modern local anesthesia and precise rotary endodontic techniques, root canal treatments and restorations are typically no more uncomfortable than a routine filling. Our clinical team confirms adequate numbing and checks in with you throughout the visit.',
  },
  {
    category: 'Pediatrics',
    q: "At what age should my child first visit Riya's Pedo Care?",
    a: "We recommend scheduling an initial check-up when your child's first tooth appears or by their first birthday. Early exploratory visits build comfort without fear and allow us to guide parents on brushing, diet, and cavity prevention.",
  },
  {
    category: 'Hygiene',
    q: 'What sterilization and hygiene standards does the clinic follow?',
    a: 'All non-disposable instruments undergo ultrasonic cleaning, individual medical pouch sealing with chemical indicators, and Class-B pressurized autoclave sterilization. Single-use items such as gloves, suction tips, drapes, and needles are opened fresh for every patient.',
  },
  {
    category: 'Visiting Specialists',
    q: 'How do Visiting Dentist consultations work?',
    a: 'Depending on the complexity of your case—such as specialized endodontics, orthodontics, or periodontal surgery—our reception team coordinates scheduled consultations with visiting dental specialists alongside Dr. Mercy Sakthivel. Contact reception for confirmed visiting schedules.',
  },
  {
    category: 'Dental Tourism',
    q: 'Can international patients discuss treatment before traveling to Chennai?',
    a: 'Yes. Overseas patients and non-resident Indians can submit our Dental Tourism enquiry form or connect on WhatsApp to share dental history or digital X-rays for a preliminary discussion and coordinated scheduling in West Tambaram, 15–20 minutes from Chennai International Airport (MAA).',
  },
  {
    category: 'Location & Timings',
    q: 'Where is AJ Multispeciality Dental Clinic located and when is it open?',
    a: 'We are located at #54, First Floor, above Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram, Chennai - 600045. We are open Monday to Saturday from 9:00 AM to 1:30 PM and 4:30 PM to 9:00 PM, and on Sunday by prior appointment.',
  },
];

export const DENTAL_TOURISM_DATA = {
  steps: [
    {
      num: '01',
      title: 'Initial Enquiry',
      desc: 'Submit our international enquiry form outlining your dental concerns, past treatment history, and proposed travel dates.',
    },
    {
      num: '02',
      title: 'Preliminary Review',
      desc: 'Dr. Mercy Sakthivel reviews your submitted details and responds with guidance on possible treatment paths and visit durations.',
    },
    {
      num: '03',
      title: 'Virtual Consultation',
      desc: 'Discuss your expectations directly via WhatsApp or video to review clinical alternatives before finalizing your flight itinerary.',
    },
    {
      num: '04',
      title: 'In-Person Care',
      desc: 'Undergo diagnostic digital imaging, in-person clinical exam, and scheduled treatment sessions in our sterile West Tambaram operatory.',
    },
    {
      num: '05',
      title: 'Post-Op & Follow-Up',
      desc: 'Receive detailed clinical notes, material specifications where applicable, and remote post-op check-ins once back home.',
    },
  ],
  highlights: [
    {
      title: 'Advanced Restorative Range',
      desc: 'Access biocompatible titanium dental implants, CAD/CAM zirconia crowns, clear aligners, and comprehensive restorative care under one roof.',
    },
    {
      title: 'Pre-Travel Case Review',
      desc: 'Discuss your dental history, symptoms, and existing radiographs via WhatsApp or video consultation before booking flight tickets.',
    },
    {
      title: 'Streamlined Appointments',
      desc: 'We structure multi-step procedures into coordinated clinical visits to respect your travel schedule while in Chennai.',
    },
    {
      title: '15–20 Mins from Chennai Airport',
      desc: 'Situated roughly 9–10 km from Chennai International Airport (MAA) via GST Road or Chennai Bypass, with lodging along GST Road, Chromepet, and Tambaram.',
    },
  ],
  faqs: [
    {
      q: 'Can I consult with Dr. Mercy Sakthivel before traveling to India?',
      a: 'Yes. We encourage preliminary remote discussions. You may share your dental symptoms, previous records, and digital radiographs via WhatsApp or email so Dr. Mercy Sakthivel can discuss tentative options and expected appointment days.',
    },
    {
      q: 'How long should I plan to stay in Chennai for my dental treatment?',
      a: 'Routine cleanings, fillings, or whitening often finish in 1–2 sessions. Ceramic crowns, bridges, and root canals typically take 3–7 business days. Dental implant placement is completed in an initial surgical visit, while final crown attachment after osseointegration generally occurs 3–4 months later unless clinical criteria support earlier loading.',
    },
    {
      q: 'How are treatment estimates determined?',
      a: 'Tentative guidance is shared during preliminary review, and exact fees are confirmed only after an in-person clinical assessment and diagnostic radiography in Chennai. Itemized receipts are provided for your records.',
    },
    {
      q: 'What follow-up support is available after I return home?',
      a: 'Before departure, you receive complete treatment summaries, material/prosthetic documentation, and aftercare guidance. You can continue reaching our clinic via WhatsApp and email for follow-up questions.',
    },
  ],
};

export const APPOINTMENT_TREATMENT_OPTIONS = [
  'General Dental Checkup',
  'Dental Implants',
  'Clear Aligners & Braces',
  'Root Canal Treatment',
  'Crowns & Fixed Bridges',
  'Teeth Whitening & Cosmetic Dentistry',
  "Riya's Pedo Care (Child Dentistry)",
  'Gum Treatments & Flap Surgery',
  'Oral Surgery & Wisdom Teeth',
  'Dental Trauma Care',
  'Complete & Partial Dentures',
  'Scaling & Polishing',
  'International Dental Tourism Consultation',
];
