# WordPress Administrator Guide — AJ Multispeciality Dental Clinic

**Theme:** `aj-dental-premium` (`1.0.0`)  
**Companion Plugin:** `aj-dental-core` (`1.0.0`)

---

## 1. Architecture Overview

Clinic content and workflows are cleanly separated into two components so future redesigns never erase clinic records:
- **Theme (`aj-dental-premium`):** Controls visual layout, typography, colors, smile-arc transitions, interactive 3D molar tooth hero, Customizer options, and responsive templates.
- **Core Plugin (`aj-dental-core`):** Controls Dental Treatments (`aj_treatment`), Visiting Dentists (`aj_visiting_dentist`), Gallery & Clinical Documentation (`aj_gallery_item`), Appointment Enquiries (`aj_enquiry`), Gutenberg Block Patterns, and email/notification settings.

---

## 2. Customizing Visual Identity & Homepage (`Appearance -> Customize -> AJ Dental Clinic Settings`)

Open **WordPress Admin → Appearance → Customize → AJ Dental Clinic Settings** to edit any site option with live preview:

1. **Colors & Typography:**
   - Upload Clinic Logo (`Site Identity -> Select Logo`) and Favicon (`Site Icon`).
   - Adjust Champagne Gold Accent (`#c7a36b`), Ivory Surface (`#faf7f2`), Obsidian Dark Surface (`#13181c`), and Clinical Blue (`#235c6d`).
   - Switch Heading Typography Style between **Editorial Serif (Cormorant Garamond + Plus Jakarta Sans)** and **Modern Sans**.
2. **Hero & 3D Tooth Experience:**
   - Edit Location Pill (`West Tambaram, Chennai • Mudichur Road`), Clinic Kicker, Hero Headline, Supporting Copy, and Primary/Secondary CTA button labels.
   - Toggle **Enable Interactive 3D WebGL Molar Tooth** on or off (disabling switches seamlessly to the lightweight interactive anatomical SVG).
   - Select **Initial Highlighted Tooth Layer** (`Enamel`, `Dentin`, `Pulp`, `Nerves`, or `Roots`).
3. **Homepage Sections & Managing Director:**
   - Toggle visibility for each homepage chapter (Philosophy, Treatments Discovery, Trust Pillars, Managing Director, Riya's Pedo Care, Visiting Dentists Preview, Gallery & Reviews, Dental Tourism, FAQs & Location CTA).
   - Edit Managing Director Name, Role, Biography, and upload/swap her portrait image.
4. **Contact, Map, Hours & Footer:**
   - Update Clinic Name, Full Address, Primary/Secondary Phone Numbers, WhatsApp International Digits & Default Prefill, Primary/Secondary Emails, Opening Hours, Instagram Handle/URL, Google Maps Embed URL & Directions URL, Booking Modal Heading, Footer Summary, and Medical Disclaimer.

---

## 3. Managing Dental Treatments (`Dental Treatments -> All Treatments`)

- Each of the 12 core services is pre-seeded with verified clinic details and assigned to a category (`Surgical & Implants`, `Restorative`, `Cosmetic & Aligners`, `Pediatric`, `Preventive`, `International`).
- Edit any treatment using **Gutenberg** for main editorial content, set a **Featured Image** to replace the bundled anatomical image, and update structured fields inside the **Clinical Treatment Structure & Options** meta box (Short Tagline, What It Involves, Common Reasons, 4 Procedure Steps `Title | Description`, Available Options, Benefits & Limitations, Aftercare, FAQs `Question | Answer`, WhatsApp Prefill, Related Treatment Slugs).

---

## 4. Managing Visiting Dentists (`Visiting Dentists -> All Visiting Dentists`)

> **Important:** Initially, 4 sample profiles marked **`DEMO / SAMPLE`** are created solely for layout testing. Replace or remove them before public launch.

Inside **Visiting Dentists**, administrators can without editing code:
- **Add / Edit Doctors:** Enter doctor name as the post title, write full biography in Gutenberg, and upload a portrait via **Featured Image**.
- **Update Credentials & Schedule:** Inside **Visiting Dentist Profile, Schedule & Demo Flag**, edit Qualifications, Specialization Title, Experience, Verified Dental Council Registration No., Visiting Days, Consultation Timings, and Areas of Expertise.
- **Control Visibility & Status:**
  - Uncheck **Mark as DEMO / SAMPLE CONTENT** once verified practitioner info and portrait consent are saved.
  - Check **Feature on Homepage & Top of Directory** to highlight up to 3 specialists on the homepage.
  - Switch post status between **Published** and **Draft** (or Trash) anytime.
- **One-Click Demo Cleanup:** Navigate to **AJ Dental Core → Remove All DEMO Visiting Dentist Profiles** to clear remaining sample profiles at once.

---

## 5. Managing Gallery & Clinical Results (`Clinic Gallery`)

- Assign items to categories (`Clinical Cases`, `Operatories & Equipment`, `Riya's Pedo Care`, `Team & Reception`).
- Upload high-resolution photos via **Featured Image** (or leave blank to display the bundled optimized clinic WebP).
- Check **Before/After Clinical Result Documentation** and **Patient Consent Confirmed on File** inside the **Clinical Documentation & Patient Consent** meta box before publishing any patient case.

---

## 6. Reviewing Appointment & International Enquiries (`Appointment Enquiries` & `AJ Dental Core`)

- All submissions from the **Appointment Modal**, **Contact Page**, and **International Dental Tourism Form** are stored under **Appointment Enquiries** with unique reference numbers (`AJ-YYYYMM-NNN`).
- Open any enquiry to view patient contact details, clickable `tel:` / `mailto:` / WhatsApp links, update **Reception Status** (`Pending Reception Confirmation`, `Slot Confirmed`, `Consultation Completed`, `Cancelled`), and log internal reception notes.
- Configure recipient email addresses (`clinicajdental@gmail.com, mercydentist1999@gmail.com`) and patient auto-acknowledgement under **AJ Dental Core → Clinic Settings**.

---

## 7. Gutenberg Block Patterns & Shortcodes

- In any Gutenberg page editor, open the **Block Inserter (`+`) → Patterns → AJ Dental Clinic Editorial** to insert styled clinic callouts (Appointment Callout, Class-B Sterilization Block, Riya's Pedo Care Tell-Show-Do Highlight, Visiting Specialists Directory).
- Shortcodes available in classic or block editors:
  - `[aj_appointment_form]`
  - `[aj_dental_tourism_form]`
  - `[aj_visiting_dentists]`
