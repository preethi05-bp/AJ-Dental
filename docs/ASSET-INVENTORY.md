# Asset Inventory — AJ Multispeciality Dental Clinic

**Audit Date:** 2026-12-15  
**Source Repositories Audited:**
1. `https://lawngreen-parrot-109813.hostingersite.com/` (32 image assets)
2. `https://ajmultispecialitydentalclinics.com/` (72 image/icon assets; 18 unique non-icon photos/logos audited)

---

## 1. Visual Audit & Classification

All downloaded reference images live in `assets/reference-downloads/`. After direct visual inspection, every asset is categorized as **Authentic Clinic Asset**, **Clinical Educational Visual**, **Generic Stock (Replace/Avoid)**, or **Misattributed (Excluded)**.

### A. Authentic Clinic & Doctor Photographs (Approved for Use)

| Original Asset | Resolution | Visual Content Verified | New Usage / Optimized Asset |
| --- | --- | --- | --- |
| `live_existing/aj-home-banner.png` (1920×1280) & `hostinger/hero-banner-main.png` (1600×1067) | 1920×1280 | Dr. Mercy Sakthivel smiling at clinic reception counter | `clinic-dr-mercy-reception.webp` (About, Director intro) |
| `hostinger/dr-mercy-sakthivel.png` | 590×690 | Dr. Mercy Sakthivel seated office portrait | `clinic-dr-mercy-portrait.webp` (About Director bio card) |
| `live_existing/aj-home-banner-1.png` (1920×1280) & `hostinger/hero-banner-secondary.png` | 1920×1280 | Dr. Mercy & staff caring for a smiling child in yellow pediatric chair | `clinic-pedocare-session.webp` (Riya's Pedo Care, Pediatric Dentistry) |
| `hostinger/pedo-care-main.png` | 1200×800 | Authentic *"Great Smile Begins Here! RIYA'S PEDO CARE"* clinic interior wall & yellow child chair | `clinic-pedocare-lounge.webp` (Riya's Pedo Care, Gallery) |
| `hostinger/clinic-treatment-room.png` | 635×437 | Clinic operatory room with teal dental chair, digital monitor, and overhead light | `clinic-operatory-teal.webp` (Homepage Philosophy, About, Gallery) |
| `hostinger/clinic-about.png` / `gallery-8.png` | 590×690 / 403×403 | Clinic operatory with green dental chair and ultrasonic tray | `clinic-operatory-green.webp` (About, Gallery) |
| `live_existing/gallery-9.png` | 403×403 | Clinic reception entrance with AJ logo desk and traditional brass lamp | `clinic-reception-front.webp` (Gallery, Contact) |
| `hostinger/gallery-7.png` | 403×403 | Patient reception & waiting lounge | `clinic-waiting-lounge.webp` (Gallery) |
| `hostinger/gallery-3.png` | 403×403 | Dr. Mercy Sakthivel with full clinical & nursing team | `clinic-team-group.webp` (About, Gallery) |
| `hostinger/gallery-1.png` | 403×403 | Clinical team performing dental procedure in West Tambaram scrub uniforms | `clinic-clinical-care.webp` (Gallery, Sterilization) |
| `hostinger/gallery-2.png` | 403×403 | Dr. Mercy with smiling senior patient in white coat | `clinic-patient-care-1.webp` (Gallery — confirm consent tag in Admin) |
| `hostinger/gallery-4.png` | 403×403 | Patient post-restoration smile in chair | `clinic-patient-care-2.webp` (Gallery — confirm consent tag in Admin) |
| `hostinger/gallery-5.png` | 403×403 | Dr. Mercy with smiling patient in scrub uniform | `clinic-patient-care-3.webp` (Gallery — confirm consent tag in Admin) |
| `hostinger/gallery-6.png` | 403×403 | Dr. Mercy with happy senior patient | `clinic-patient-care-4.webp` (Gallery — confirm consent tag in Admin) |
| `hostinger/logo.png` | 150×150 | Clinic orange-and-green tooth-orbit logo mark | `clinic-brand-mark.png` (Preserved as optional alternate mark; primary UI uses crisp SVG clinical mark matching new champagne/ivory/charcoal identity) |

### B. Authentic Intraoral Clinical Case Documentation (Approved with Informed Consent Notice)

| Original Asset | Resolution | Visual Content Verified | Usage |
| --- | --- | --- | --- |
| `hostinger/result-1.png` | 403×403 | Real clinical Before/After intraoral occlusion & crowding alignment | `case-orthodontic-alignment.webp` |
| `hostinger/result-2.png` | 403×403 | Real Pre-op / Post-op lower anterior & full prosthetic crown/bridge rehabilitation | `case-crown-bridge-rehab.webp` |
| `hostinger/result-3.png` | 403×403 | Real Before/After anterior diastema (midline gap) closure & alignment | `case-anterior-restoration.webp` |
| `hostinger/result-4.png` | 403×403 | Real Before/After orthodontic & cosmetic anterior alignment | `case-smile-makeover.webp` |

### C. Clean Anatomical & Procedural Treatment Visuals (Retained & Optimized)

| Original Asset | Resolution | Subject | Usage |
| --- | --- | --- | --- |
| `hostinger/dental-implants.png` | 1200×800 | Titanium dental implant & cross-section jawbone illustration | Dental Implants treatment page |
| `hostinger/aligners.png` | 1200×800 | Clear orthodontic aligner tray close-up | Clear Aligners & Braces page |
| `hostinger/root-canal.png` | 1200×800 | Endodontic canal cleaning 3D medical diagram | Root Canal Treatment page |
| `hostinger/dental-crowns.png` | 1200×800 | 3-unit dental bridge & crown restoration 3D diagram | Crowns & Fixed Bridges page |
| `hostinger/teeth-whitening.png` | 1200×800 | Clean clinical teeth whitening & mirror visual | Cosmetic Dentistry & Whitening page |
| `hostinger/curettage-gum.png` | 1200×800 | Subgingival periodontal curettage 3D medical diagram | Gum Treatments & Flap Surgery page |
| `hostinger/oral-surgery.png` | 1200×800 | Impacted wisdom tooth 3D anatomical cross-section | Oral Surgery & Wisdom Teeth page |
| `hostinger/dentures.png` | 1200×800 | Precision complete upper & lower dentures model | Complete & Partial Dentures page |
| `hostinger/scaling.png` | 413×336 | Ultrasonic scaler tip calculus removal 3D diagram | Scaling & Polishing page |

### D. Excluded / Replaced Assets

| Original Asset | Reason for Exclusion | Replacement Plan |
| --- | --- | --- |
| `hostinger/dr-mercy-pedocare.png` | Misattributed filename/alt: depicts Dr. Pooja Ravi (from old live site) rather than Dr. Mercy Sakthivel | Replaced with verified `clinic-pedocare-session.webp` (Dr. Mercy with child patient) and `clinic-pedocare-lounge.webp` |
| `hostinger/vision-visual.png`, `mission-visual.png`, `values-visual.png` | Generic Western stock clinical portraits not depicting AJ Dental clinic or team | Replaced on About page with verified clinic photography (`clinic-operatory-teal.webp`, `clinic-team-group.webp`, `clinic-reception-front.webp`) and bespoke architectural/clinical SVG visuals |
| `hostinger/dental-trauma.png` | Generic Western stock staged patient/doctor photo | Replaced with custom high-precision SVG dental trauma & avulsion first-aid visual + verified clinic operatory framing |
| Visiting Dentist portraits | No verified visiting specialist portraits exist on `hostinger_primary` | Created custom editorial vector clinician silhouette cards clearly badged **`DEMO / SAMPLE CONTENT`** until real portraits are uploaded via WordPress Admin |

---

## 2. New Assets To Be Engineered in This Project

1. **Interactive 3D Anatomical Molar Tooth (`HeroTooth3D`):** Real-time procedural high-precision 3D WebGL molar geometry built in Three.js / React Three Fiber (and lightweight standalone Three.js module for WordPress) featuring sculpted cusps, occlusal fissures, bifurcated root architecture, cutaway/cross-section layer shader & interactive hit-zones for **Enamel**, **Dentin**, **Pulp**, **Nerves**, and **Roots**, with reduced-motion and non-WebGL SVG interactive fallback.
2. **Bespoke Dental SVG Illustration & Micro-Animation Set:** Tooth-outline transition emblems, sterilization autoclave diagram, Riya's Pedo Care gentle Tell-Show-Do visual cards, 5-step Dental Tourism route line, and dental trauma emergency care step graphics.
3. **Demo Clinician Placeholder Badges (`SVG`):** Clean monochrome architectural clinician emblems with `DEMO PROFILE` watermarks for sample Visiting Dentists.
