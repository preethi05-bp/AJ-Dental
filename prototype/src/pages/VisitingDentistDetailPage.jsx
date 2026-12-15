import { Link, useParams } from 'react-router-dom';
import { Calendar, CheckCircle2, Sparkles } from 'lucide-react';
import { VISITING_DENTISTS_DEMO } from '../data/visitingDentistsData';
import { useBooking } from '../context/BookingContext';
import { DemoDentistPortrait } from '../components/DemoDentistPortrait';
import { SmileDivider } from '../components/SmileDivider';
import { SeoMeta } from '../components/SeoMeta';

export function VisitingDentistDetailPage() {
  const { slug } = useParams();
  const { openBooking } = useBooking();
  const doc = VISITING_DENTISTS_DEMO.find((d) => d.slug === slug);

  if (!doc) {
    return (
      <section className="section section--ivory">
        <div className="container container--narrow" style={{ textAlign: 'center' }}>
          <h1>Profile Not Found</h1>
          <Link to="/visiting-dentists" className="btn btn--primary" style={{ marginTop: '1rem' }}>
            Return to Visiting Dentists Directory
          </Link>
        </div>
      </section>
    );
  }

  return (
    <div>
      <SeoMeta
        title={`${doc.name} (Demo Profile) | AJ Multispeciality Dental Clinic`}
        description={`${doc.name} — ${doc.specialization}. Sample demonstration profile for the AJ Multispeciality Dental Clinic Visiting Dentists CMS.`}
        canonicalPath={`/visiting-dentists/${doc.slug}`}
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <Link to="/visiting-dentists">Visiting Dentists</Link>
            <span aria-hidden="true">/</span>
            <span>{doc.name}</span>
          </nav>

          <span className="demo-badge" style={{ marginBottom: '0.85rem' }}>
            {doc.demoLabel}
          </span>
          <h1 className="page-hero__title">{doc.name}</h1>
          <p className="page-hero__lead">{doc.qualifications}</p>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container">
          <div className="demo-banner" role="alert">
            <Sparkles size={18} style={{ flexShrink: 0, marginTop: 2 }} aria-hidden="true" />
            <div>
              <strong>DEMO / SAMPLE CONTENT:</strong> Replace this temporary entry with verified
              clinician credentials, portrait, registration number, and visiting hours in WordPress
              Admin before live clinic use.
            </div>
          </div>

          <div className="split-feature" style={{ alignItems: 'start' }}>
            <div className="dentist-card">
              <DemoDentistPortrait initials={doc.initials} accentHue={doc.accentHue} name={doc.name} />
              <div className="dentist-card__body">
                <div className="dentist-card__meta" style={{ marginTop: 0 }}>
                  <span><strong>Specialization:</strong> {doc.specialization}</span>
                  <span><strong>Experience:</strong> {doc.experience}</span>
                  <span><strong>Visiting Days:</strong> {doc.visitingDays}</span>
                  <span><strong>Timings:</strong> {doc.consultationTimings}</span>
                  <span><strong>Registration:</strong> <code>{doc.registrationNumber}</code></span>
                </div>
                <button
                  type="button"
                  className="btn btn--primary"
                  onClick={() =>
                    openBooking('General Dental Checkup', `Appointment enquiry for ${doc.specialization}`)
                  }
                >
                  <Calendar size={16} aria-hidden="true" />
                  Request Visiting Consultation
                </button>
              </div>
            </div>

            <div className="editorial-card">
              <span className="eyebrow">Professional Biography (Demo)</span>
              <h2 style={{ fontSize: '1.9rem', marginBottom: '0.8rem' }}>{doc.specialization}</h2>
              <p className="editorial-card__text">{doc.biography}</p>

              <h3 style={{ fontSize: '1.35rem', marginTop: '1.6rem', marginBottom: '0.75rem' }}>
                Areas of Clinical Focus
              </h3>
              <ul style={{ listStyle: 'none', padding: 0, margin: 0, display: 'flex', flexDirection: 'column', gap: '0.6rem' }}>
                {doc.expertise.map((item) => (
                  <li key={item} style={{ display: 'flex', alignItems: 'center', gap: '0.6rem' }}>
                    <CheckCircle2 size={16} color="var(--aj-clinical-blue)" aria-hidden="true" />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
