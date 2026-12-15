import { Link } from 'react-router-dom';
import { CLINIC_INFO } from '../data/clinicData';
import { TREATMENTS } from '../data/treatmentsData';
import { VISITING_DENTISTS_DEMO } from '../data/visitingDentistsData';
import { SmileDivider } from '../components/SmileDivider';
import { SeoMeta } from '../components/SeoMeta';

export function PrivacyPolicyPage() {
  return (
    <div>
      <SeoMeta
        title="Privacy Policy | AJ Multispeciality Dental Clinic Tambaram"
        description="Privacy Policy and personal inquiry data handling standards at AJ Multispeciality Dental Clinic, West Tambaram, Chennai."
        canonicalPath="/privacy-policy"
      />
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link> <span aria-hidden="true">/</span> <span>Privacy Policy</span>
          </nav>
          <span className="eyebrow eyebrow--light">Legal Information</span>
          <h1 className="page-hero__title">Privacy Policy</h1>
          <p className="page-hero__lead">How we protect and handle appointment and patient enquiry data.</p>
        </div>
      </section>
      <SmileDivider fill="#FAF7F2" />
      <section className="section section--ivory">
        <div className="container container--narrow prose">
          <h2>1. Information We Collect</h2>
          <p>
            {CLINIC_INFO.name} collects details you voluntarily submit via our appointment request,
            contact, or international dental tourism enquiry forms, or when reaching our clinic by
            phone or WhatsApp. This typically includes your name, contact number, email address,
            optional country of residence, preferred timing, and a brief note regarding your enquiry.
            Please avoid transmitting sensitive full medical records through public web forms.
          </p>

          <h2>2. How We Use Your Information</h2>
          <ul>
            <li>Scheduling, reviewing, or confirming clinical appointment requests.</li>
            <li>Providing preliminary guidance and scheduling information for overseas visitors.</li>
            <li>Communicating relevant pre-visit or post-care information upon patient consent.</li>
            <li>Responding to emails sent to {CLINIC_INFO.primaryEmail} and {CLINIC_INFO.secondaryEmail}.</li>
          </ul>

          <h2>3. No Commercial Sale or Third-Party Sharing</h2>
          <p>
            We never sell, rent, monetize, or disclose your personal details to third-party
            advertisers, lead brokers, or unrelated commercial entities.
          </p>

          <h2>4. Security &amp; Data Handling</h2>
          <p>
            Submitted appointment enquiries are safeguarded administratively and technically against
            unauthorized access. Appointment submissions are kept only as needed for reception
            follow-up and scheduling coordination.
          </p>

          <h2>5. Contacting the Clinic</h2>
          <p>
            For questions regarding this Privacy Policy or to request updating or removing your
            contact enquiry records, please contact {CLINIC_INFO.director} at {CLINIC_INFO.address},
            via email at <a href={`mailto:${CLINIC_INFO.primaryEmail}`}>{CLINIC_INFO.primaryEmail}</a>,
            or by calling <a href={CLINIC_INFO.primaryPhoneHref}>{CLINIC_INFO.primaryPhone}</a>.
          </p>
        </div>
      </section>
    </div>
  );
}

export function TermsPage() {
  return (
    <div>
      <SeoMeta
        title="Terms of Service & Medical Disclaimer | AJ Multispeciality Dental Clinic"
        description="Medical and clinical disclaimer, online consultation terms, and emergency guidance for AJ Multispeciality Dental Clinic, West Tambaram."
        canonicalPath="/terms-of-service"
      />
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link> <span aria-hidden="true">/</span> <span>Terms &amp; Medical Disclaimer</span>
          </nav>
          <span className="eyebrow eyebrow--light">Legal &amp; Clinical Notice</span>
          <h1 className="page-hero__title">Terms of Service &amp; Medical Disclaimer</h1>
          <p className="page-hero__lead">Important clinical responsibility and website usage guidelines.</p>
        </div>
      </section>
      <SmileDivider fill="#FAF7F2" />
      <section className="section section--ivory">
        <div className="container container--narrow prose">
          <h2>1. Medical &amp; Clinical Disclaimer</h2>
          <p>
            All text, procedural descriptions, interactive 3D anatomy explanations, treatment guides,
            and FAQs published on this website are provided strictly for general educational awareness
            and appointment facilitation. Nothing on this website constitutes a medical diagnosis,
            prognosis, guaranteed outcome, or clinical prescription. Definitive diagnosis and treatment
            planning require an in-person oral examination, medical history assessment, and diagnostic
            radiography by a qualified dental surgeon.
          </p>

          <h2>2. Online Enquiries &amp; Preliminary Discussions</h2>
          <p>
            Appointment request forms do not guarantee an immediate confirmed slot; all requests
            remain pending until clinic reception confirms availability. Preliminary comments shared
            for local or international dental tourism enquiries are tentative until verified via
            in-person examination in our West Tambaram operatory.
          </p>

          <h2>3. Urgent Medical Emergencies</h2>
          <p>
            If you experience uncontrolled bleeding, facial trauma involving suspected jaw fractures,
            or difficulty breathing or swallowing from acute swelling, seek immediate care at the
            nearest hospital emergency department.
          </p>

          <h2>4. Intellectual Property</h2>
          <p>
            Original clinic copy, authorized clinical case documentation, and clinic marks belong to{' '}
            {CLINIC_INFO.name} and {CLINIC_INFO.director}. Sample visiting specialist profiles labeled{' '}
            <code>DEMO / SAMPLE CONTENT</code> are placeholder records pending administrator replacement.
          </p>

          <h2>5. Governing Law</h2>
          <p>
            These terms are governed by the laws of Tamil Nadu and the Republic of India, within the
            jurisdiction of courts in Chennai.
          </p>
        </div>
      </section>
    </div>
  );
}

export function SitemapPage() {
  return (
    <div>
      <SeoMeta
        title="Sitemap | AJ Multispeciality Dental Clinic"
        description="Complete navigation directory of pages, dental treatments, Riya's Pedo Care, dental tourism, and legal pages on AJ Multispeciality Dental Clinic."
        canonicalPath="/sitemap"
      />
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link> <span aria-hidden="true">/</span> <span>Sitemap</span>
          </nav>
          <span className="eyebrow eyebrow--light">Site Index</span>
          <h1 className="page-hero__title">Website Sitemap</h1>
          <p className="page-hero__lead">Structured overview of all clinic sections and treatment guides.</p>
        </div>
      </section>
      <SmileDivider fill="#FAF7F2" />
      <section className="section section--ivory">
        <div className="container">
          <div className="grid-3">
            <div className="editorial-card">
              <h3>Main Clinic Pages</h3>
              <ul className="footer-links" style={{ marginTop: '0.85rem', color: 'var(--aj-ink-secondary)' }}>
                <li><Link to="/">Home (Interactive 3D Hero)</Link></li>
                <li><Link to="/about">About Us &amp; Dr. Mercy Sakthivel</Link></li>
                <li><Link to="/treatments">Dental Treatments Directory</Link></li>
                <li><Link to="/riyas-pedo-care">Riya&apos;s Pedo Care</Link></li>
                <li><Link to="/visiting-dentists">Visiting Dentists (Demo Directory)</Link></li>
                <li><Link to="/dental-tourism">Dental Tourism (International)</Link></li>
                <li><Link to="/gallery">Clinic Gallery &amp; Clinical Cases</Link></li>
                <li><Link to="/faq">Frequently Asked Questions</Link></li>
                <li><Link to="/contact">Contact Us &amp; Map</Link></li>
              </ul>
            </div>

            <div className="editorial-card">
              <h3>All 12 Dental Treatments</h3>
              <ul className="footer-links" style={{ marginTop: '0.85rem', color: 'var(--aj-ink-secondary)' }}>
                {TREATMENTS.map((t) => (
                  <li key={t.slug}>
                    <Link to={`/treatments/${t.slug}`}>{t.title}</Link>
                  </li>
                ))}
              </ul>
            </div>

            <div className="editorial-card">
              <h3>Visiting Specialists (Demo) &amp; Legal</h3>
              <ul className="footer-links" style={{ marginTop: '0.85rem', color: 'var(--aj-ink-secondary)' }}>
                {VISITING_DENTISTS_DEMO.map((d) => (
                  <li key={d.slug}>
                    <Link to={`/visiting-dentists/${d.slug}`}>{d.name} (Demo)</Link>
                  </li>
                ))}
                <li style={{ marginTop: '0.75rem', paddingTop: '0.75rem', borderTop: '1px solid var(--aj-border)' }}>
                  <Link to="/privacy-policy">Privacy Policy</Link>
                </li>
                <li><Link to="/terms-of-service">Terms &amp; Medical Disclaimer</Link></li>
              </ul>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
