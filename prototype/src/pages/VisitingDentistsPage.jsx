import { useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Calendar, Sparkles } from 'lucide-react';
import { VISITING_DENTISTS_DEMO } from '../data/visitingDentistsData';
import { useBooking } from '../context/BookingContext';
import { DemoDentistPortrait } from '../components/DemoDentistPortrait';
import { SmileDivider } from '../components/SmileDivider';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function VisitingDentistsPage() {
  const { openBooking } = useBooking();
  const pageRef = useRef(null);
  const [filter, setFilter] = useState('All');

  useRevealMotion(pageRef, filter);

  const specialties = ['All', 'Endodontics', 'Orthodontics', 'Periodontology', 'Prosthodontics'];
  const visible =
    filter === 'All'
      ? VISITING_DENTISTS_DEMO
      : VISITING_DENTISTS_DEMO.filter((d) =>
          (d.qualifications + ' ' + d.specialization).toLowerCase().includes(filter.toLowerCase())
        );

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Visiting Dentists Directory (Demo Sample) | AJ Multispeciality Dental Clinic"
        description="Visiting dental specialists directory for AJ Multispeciality Dental Clinic in West Tambaram, Chennai. Currently displays clearly labelled demo sample profiles managed via WordPress Admin."
        canonicalPath="/visiting-dentists"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>Visiting Dentists</span>
          </nav>
          <span className="eyebrow eyebrow--light">Multispeciality Consultant Directory</span>
          <h1 className="page-hero__title">Visiting Dental Specialists</h1>
          <p className="page-hero__lead">
            Explore our visiting consultant specialists directory. Every profile, qualification,
            visiting schedule, and photograph is fully manageable in WordPress Admin without touching code.
          </p>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container">
          <div className="demo-banner" role="alert">
            <Sparkles size={20} style={{ flexShrink: 0, marginTop: 2 }} aria-hidden="true" />
            <div>
              <strong>IMPORTANT — DEMO / SAMPLE CONTENT:</strong> All profiles displayed below are
              fictional sample entries with placeholder registration numbers (<code>DEMO-REG-*</code>)
              and illustrated placeholder badges created solely to demonstrate the Visiting Dentists
              directory and WordPress Admin workflow. They are <strong>not</strong> real clinic doctors.
              Replace or publish verified practitioner profiles in <em>WordPress Admin → Visiting Dentists</em>.
            </div>
          </div>

          <div className="filter-bar" role="tablist" aria-label="Filter visiting specialists">
            {specialties.map((s) => (
              <button
                key={s}
                type="button"
                role="tab"
                aria-selected={filter === s}
                className={`filter-pill ${filter === s ? 'filter-pill--active' : ''}`}
                onClick={() => setFilter(s)}
              >
                {s}
              </button>
            ))}
          </div>

          <div className="grid-2">
            {visible.map((doc) => (
              <article key={doc.id} className="dentist-card" data-reveal>
                <DemoDentistPortrait
                  initials={doc.initials}
                  accentHue={doc.accentHue}
                  name={doc.name}
                />
                <div className="dentist-card__body">
                  <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: 8, flexWrap: 'wrap' }}>
                    <h2 className="dentist-card__name" style={{ fontSize: '1.65rem' }}>
                      {doc.name}
                    </h2>
                    {doc.featured && (
                      <span
                        style={{
                          fontSize: '0.7rem',
                          fontWeight: 700,
                          padding: '0.2rem 0.65rem',
                          borderRadius: 99,
                          background: 'var(--aj-champagne-soft)',
                          color: 'var(--aj-champagne-text)',
                        }}
                      >
                        Featured Demo
                      </span>
                    )}
                  </div>
                  <div className="dentist-card__qual">{doc.qualifications}</div>

                  <div className="dentist-card__meta">
                    <span>
                      <strong>Specialization:</strong> {doc.specialization}
                    </span>
                    <span>
                      <strong>Experience:</strong> {doc.experience}
                    </span>
                    <span>
                      <strong>Visiting Days:</strong> {doc.visitingDays}
                    </span>
                    <span>
                      <strong>Timings:</strong> {doc.consultationTimings}
                    </span>
                    <span>
                      <strong>Registration:</strong> <code>{doc.registrationNumber}</code>
                    </span>
                  </div>

                  <p style={{ fontSize: '0.9rem', color: 'var(--aj-ink-secondary)', marginBottom: '1.25rem' }}>
                    {doc.biography}
                  </p>

                  <div style={{ marginTop: 'auto', display: 'flex', flexWrap: 'wrap', gap: '0.65rem', justifyContent: 'space-between', alignItems: 'center', paddingTop: '0.9rem', borderTop: '1px solid var(--aj-border)' }}>
                    <Link to={`/visiting-dentists/${doc.slug}`} className="link-arrow">
                      View Full Demo Profile <ArrowRight size={14} aria-hidden="true" />
                    </Link>
                    <button
                      type="button"
                      className="btn btn--obsidian btn--sm"
                      onClick={() =>
                        openBooking('General Dental Checkup', `Enquiry regarding Visiting Specialist (${doc.specialization})`)
                      }
                    >
                      <Calendar size={14} aria-hidden="true" /> Request Slot
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}
