# Installation & Packaging Guide — AJ Multispeciality Dental Clinic

## 1. Repository Structure

```text
AJ-Dental-New/
├── prototype/                  # React + Vite + Three.js + GSAP interactive frontend
├── wordpress-theme/
│   └── aj-dental-premium/      # Custom installable WordPress theme
├── wordpress-plugin/
│   └── aj-dental-core/         # Companion functionality WordPress plugin
├── dist/
│   ├── aj-dental-premium.zip   # Installable WordPress theme ZIP archive
│   └── aj-dental-core.zip      # Installable WordPress companion plugin ZIP archive
├── assets/
│   └── optimized/              # Optimized WebP clinic & procedural treatment images
└── docs/
    ├── CONTENT-INVENTORY.md
    ├── ASSET-INVENTORY.md
    ├── WORDPRESS-ADMIN-GUIDE.md
    ├── INSTALLATION-GUIDE.md
    └── FINAL-QA-REPORT.md
```

---

## 2. Running the Interactive Prototype Locally

### Prerequisites
- Node.js 20+ and npm 10+

### Steps
```bash
cd prototype
npm install
npm run dev      # Local development server
npm run build    # Production build to prototype/dist/
npm run preview  # Serve built production bundle locally
```

> **Windows Note:** `prototype/package.json` includes an override forcing `@rollup/wasm-node` so environments with strict native `.node` addon policies (e.g., Windows Smart App Control) build cleanly without DLL blocking.

---

## 3. Installing the WordPress Theme & Companion Plugin

### Prerequisites
- WordPress **6.2+**
- PHP **8.0+** (`mysqli`/`pdo_mysql`, `mbstring`, `gd`, `openssl`)
- No paid plugins (ACF Pro, Elementor, etc.) required.

### Installation Steps via WordPress Admin
1. Log in to **WordPress Admin (`/wp-admin/`)**.
2. **Install Companion Plugin First:**
   - Go to **Plugins → Add New Plugin → Upload Plugin**.
   - Upload `dist/aj-dental-core.zip`, click **Install Now**, and click **Activate Plugin**.
   - On activation, `aj-dental-core` automatically registers the clinic post types/taxonomies, seeds all 12 dental treatments, seeds the 12 clinic gallery entries, creates core pages (`Home`, `About Us`, `Riya's Pedo Care`, `Dental Tourism`, `Gallery`, `Contact Us`, `FAQs`, `Privacy Policy`, `Terms of Service & Medical Disclaimer`, `Sitemap`), sets the static Front Page, and creates 4 clearly badged `DEMO / SAMPLE` Visiting Dentist entries.
3. **Install Custom Theme:**
   - Go to **Appearance → Themes → Add New Theme → Upload Theme**.
   - Upload `dist/aj-dental-premium.zip`, click **Install Now**, and click **Activate**.
4. **Refresh Permalinks:**
   - Go to **Settings → Permalinks**, choose **Post name**, and click **Save Changes** (ensures `/treatments/`, `/treatment/<slug>/`, `/visiting-dentists/`, `/wp-json/aj-dental/v1/enquiries` resolve cleanly).
5. **Configure Clinic Notifications & Replace Demo Doctors:**
   - Go to **AJ Dental Core** in the left sidebar to confirm reception notification emails (`clinicajdental@gmail.com`, `mercydentist1999@gmail.com`).
   - Go to **Visiting Dentists** to replace or remove the `DEMO / SAMPLE` specialist profiles prior to going live.

---

## 4. Troubleshooting Common WordPress Setup Issues

- **404 on Treatment or Visiting Dentist URLs:** Visit **Settings → Permalinks** and click **Save Changes** to flush rewrite rules.
- **Emails Not Sending on Localhost:** Local PHP environments require SMTP or a local mail catcher (such as Mailpit in LocalWP). All enquiries still save reliably under **Appointment Enquiries** in WordPress Admin regardless of mail transport.
- **3D Tooth Shows Static Diagram:** If a visitor's device has WebGL disabled or has **Calm Mode** / `prefers-reduced-motion` enabled, the theme intentionally loads the interactive SVG anatomical explorer fallback for maximum accessibility and speed.
