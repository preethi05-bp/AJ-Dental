import { useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { GENERAL_FAQS, DENTAL_TOURISM_DATA } from '../data/clinicData';
import { useBooking } from '../context/BookingContext';
import { SmileDivider } from '../components/SmileDivider';
import { FaqAccordion } from '../components/FaqAccordion';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function FaqPage() {
  const { openBooking } = useBooking();
  const pageRef = useRef(null);
  useRevealMotion(pageRef, 'faq');

  const combined = [
    ...GENERAL_FAQS,
    ...DENTAL_TOURISM_DATA.faqs.map((f) => ({ ...f, category: 'Dental Tourism' })),
  ];
  const categories = ['All', ...Array.from(new Set(combined.map((i) => i.category)))];
  const [cat, setCat] = useState('All');

  const filtered = cat === 'All' ? combined : combined.filter((i) => i.category === cat);

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Frequently Asked Questions | AJ Multispeciality Dental Clinic"
        description="Answers to patient questions on appointments, first visits, root canal therapy, pediatric dentistry, hygiene standards, visiting specialists, and dental tourism in West Tambaram."
        canonicalPath="/faq"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>FAQs</span>
          </nav>
          <span className="eyebrow eyebrow--light">Patient Information</span>
          <h1 className="page-hero__title">Frequently Asked Questions</h1>
          <p className="page-hero__lead">
            Clear, patient-friendly information regarding bookings, consultations, treatments,
            autoclave hygiene, Riya&apos;s Pedo Care, and international travel care.
          </p>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container container--narrow">
          <div className="filter-bar" role="tablist" aria-label="Filter FAQs by topic">
            {categories.map((c) => (
              <button
                key={c}
                type="button"
                role="tab"
                aria-selected={cat === c}
                className={`filter-pill ${cat === c ? 'filter-pill--active' : ''}`}
                onClick={() => setCat(c)}
              >
                {c}
              </button>
            ))}
          </div>

          <FaqAccordion items={filtered} />

          <div className="form-card" style={{ marginTop: '3rem', textAlign: 'center' }} data-reveal>
            <h2 style={{ fontSize: '1.8rem', marginBottom: '0.5rem' }}>
              Have a Specific Dental Question?
            </h2>
            <p style={{ color: 'var(--aj-ink-secondary)', marginBottom: '1.3rem' }}>
              Schedule a personal assessment with Dr. Mercy Sakthivel or message our reception desk.
            </p>
            <div style={{ display: 'flex', justifyContent: 'center', flexWrap: 'wrap', gap: '0.75rem' }}>
              <button type="button" className="btn btn--primary" onClick={() => openBooking()}>
                Request Consultation
              </button>
              <Link to="/contact" className="btn btn--outline-light">
                Contact Reception
              </Link>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
