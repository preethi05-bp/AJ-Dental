# AJ Multispeciality Dental Clinic

### Premium, Interactive WordPress Website

A modern, responsive, and interactive digital experience developed for **AJ Multispeciality Dental Clinic**. The project focuses on delivering a premium user experience through immersive animations, interactive 3D dental visualizations, streamlined appointment booking, and AI-powered patient assistance.

---

## Overview

AJ Dental is a custom-built WordPress website designed to modernize the clinic's online presence while making dental information and appointment enquiries more accessible to patients.

The website combines contemporary UI/UX design, interactive frontend experiences, and a WordPress-based architecture to provide an engaging experience across desktop, tablet, and mobile devices.

## Key Features

### Modern User Experience
- Premium, responsive website design.
- Smooth page transitions and immersive animations.
- Interactive navigation and treatment dropdown menus.
- Optimized layouts for desktop and mobile devices.

### Interactive 3D Dental Experience
- Interactive 3D tooth visualization.
- Explore different dental layers and structures.
- Interactive controls for discovering dental information.
- Deferred 3D initialization to improve initial page performance.

### Dental Treatments
- Dedicated treatment information and navigation.
- Structured presentation of dental services.
- Individual treatment discovery experience.

### Appointment & Patient Enquiries
- Appointment booking interface.
- Patient enquiry management integration.
- Direct contact and WhatsApp communication.
- Convenient access to clinic information and location.

### AI-Powered Assistance
- AI chatbot integration using n8n.
- Voice assistant integration using Vapi.
- Conversational assistance for clinic-related enquiries.

*AI integrations require their respective external service configurations.*

### Performance & Accessibility
- Optimized CSS and JavaScript assets.
- Minified production bundles.
- Deferred loading of resource-intensive 3D functionality.
- Responsive layouts and accessibility-conscious navigation.
- Performance testing across desktop and mobile viewports.

---

## Technology Stack

| Category | Technologies |
|---|---|
| CMS | WordPress |
| Backend | PHP |
| Frontend | HTML5, CSS3, JavaScript |
| Interactive 3D | Three.js |
| Animations | GSAP and supporting animation libraries |
| AI Chatbot | n8n |
| Voice Assistant | Vapi |
| Build & Packaging | Custom WordPress theme and plugin ZIP packages |
| Version Control | Git and GitHub |

---

## Project Structure

```text
AJ-Dental/
│
├── dist/
│   ├── aj-dental-premium.zip
│   └── aj-dental-core.zip
│
├── wordpress-theme/
│   └── aj-dental-premium/
│       ├── assets/
│       │   ├── css/
│       │   ├── js/
│       │   ├── images/
│       │   └── ...
│       ├── functions.php
│       └── ...
│
├── wordpress-plugin/
│   └── aj-dental-core/
│
└── README.md
```

---

## Installation

### Requirements

- WordPress installation.
- PHP environment compatible with the theme and plugin.
- MySQL or MariaDB database.
- Web server such as Apache or Nginx.

### 1. Install the WordPress Theme

1. Download `aj-dental-premium.zip` from the `dist` directory.
2. Open your WordPress administration dashboard.
3. Navigate to **Appearance → Themes → Add New Theme → Upload Theme**.
4. Upload the ZIP file.
5. Install and activate the theme.

### 2. Install the Core Plugin

1. Download `aj-dental-core.zip` from the `dist` directory.
2. Navigate to **Plugins → Add Plugin → Upload Plugin**.
3. Upload and install the plugin.
4. Activate the plugin.

### 3. Configure Integrations

Configure the required external services and credentials separately for features such as AI chatbot and voice assistance.

Never commit private API keys, access tokens, passwords, or production credentials to the repository.

---

## Performance & Testing

The latest optimization work focused on improving desktop performance while maintaining mobile responsiveness.

Local testing included:

- Lighthouse performance audits.
- Desktop and mobile viewport testing.
- Browser console and network error checks.
- Navigation and dropdown interaction testing.
- Keyboard accessibility checks.
- Interactive 3D component loading tests.

The latest reported local Lighthouse results achieved a median desktop performance score of 100 and a median mobile performance score of 99 across three test runs.

*These are local test results and may vary depending on hosting, network conditions, browser, and device.*

---

## Version Control

**Repository:** [AJ-Dental](https://github.com/preethi05-bp/AJ-Dental)

**Primary Branch:** `master`

**Latest Commit:** `6c47f8f`

**Rollback Checkpoint:** `checkpoint-pre-desktop-perf-dropdown`

---

## Project Objective

The goal of AJ Dental is to create a professional digital platform that combines modern web technologies with an intuitive patient experience.

The project emphasizes:

- Premium visual design.
- Interactive dental education.
- Convenient patient communication.
- Performance-conscious development.
- Maintainable WordPress architecture.

---

## Website Screenshots

### 1. Homepage
![AJ Dental Homepage](screenshots/homepage.png)

### 2. Interactive 3D Tooth Experience
![Interactive 3D Tooth](screenshots/d-tooth.png)

### 3. Appointment Booking
![Appointment Booking](screenshots/appointment-booking.png)

### 4. About & Dentists
![About and Dentists](screenshots/about-dentists.png)

### 5. Contact
![Contact Page](screenshots/contact.png)

## License

This project is proprietary. All rights reserved.

The source code and associated assets are not licensed for redistribution or commercial reuse without explicit permission from the project owner.

---

**AJ Multispeciality Dental Clinic**

*Modern Dentistry. Thoughtful Care. Better Experiences.*
