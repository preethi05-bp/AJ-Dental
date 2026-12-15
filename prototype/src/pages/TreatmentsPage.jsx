import { useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { TREATMENT_CATEGORIES, TREATMENTS } from '../data/treatmentsData';
import { useBooking } from '../context/BookingContext';
import { SmileDivider } from '../components/SmileDivider';
import { TraumaFirstAidVisual } from '../components/TraumaFirstAidVisual';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function TreatmentsPage() {
  const { openBooking } = useBooking();
  const pageRef = useRef(null);
  const [activeCategory, setActiveCategory] = useState('All Treatments');

  useRevealMotion(pageRef, activeCategory);

  const visibleTreatments =
    activeCategory === 'All Treatments'
      ? TREATMENTS
      : TREATMENTS.filter((t) => t.category === activeCategory);

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Dental Treatments in West Tambaram, Chennai | AJ Multispeciality Dental Clinic"
        description="Explore all 12 dental treatments at AJ Multispeciality Dental Clinic: Dental Implants, Clear Aligners, Root Canal Treatment, Crowns & Bridges, Teeth Whitening, Pediatric Care, Gum Surgery & more."
        canonicalPath="/treatments"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>Treatments</span>
          </nav>
          <span className="eyebrow eyebrow--light">12 Clinical Specialties</span>
          <h1 className="page-hero__title">Comprehensive Dental Treatments</h1>
          <p className="page-hero__lead">
            From preventive scaling and child-friendly care to titanium implants, clear aligners,
            and micro-endodontics—filter by specialty or open any treatment for clinical details.
          </p>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container">
          <div className="filter-bar" role="tablist" aria-label="Filter treatments by clinical department">
            {TREATMENT_CATEGORIES.map((cat) => {
              const active = cat === activeCategory;
              return (
                <button
                  key={cat}
                  type="button"
                  role="tab"
                  aria-selected={active}
                  className={`filter-pill ${active ? 'filter-pill--active' : ''}`}
                  onClick={() => setActiveCategory(cat)}
                >
                  {cat}
                </button>
              );
            })}
          </div>

          <div className="grid-3">
            {visibleTreatments.map((tr) => (
              <article key={tr.slug} className="treatment-card" data-reveal>
                <div className="treatment-card__media">
                  {tr.isCustomTraumaVisual ? (
                    <div style={{ padding: '0.75rem', height: '100%', display: 'grid', alignItems: 'center' }}>
                      <TraumaFirstAidVisual />
                    </div>
                  ) : (
                    <img src={tr.image} alt={tr.imageAlt} loading="lazy" width="960" height="640" />
                  )}
                  <span className="treatment-card__category">{tr.category}</span>
                </div>

                <div className="treatment-card__body">
                  <h2 className="treatment-card__title" style={{ fontSize: '1.55rem' }}>
                    {tr.title}
                  </h2>
                  <p className="treatment-card__desc">{tr.tagline}</p>

                  <div className="treatment-card__actions">
                    <Link to={`/treatments/${tr.slug}`} className="link-arrow">
                      Full Clinical Guide <ArrowRight size={15} aria-hidden="true" />
                    </Link>
                    <button
                      type="button"
                      className="btn btn--outline-light btn--sm"
                      onClick={() => openBooking(tr.title)}
                    >
                      Book Visit
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>

          <div
            className="form-card"
            style={{
              marginTop: '3.5rem',
              display: 'flex',
              flexWrap: 'wrap',
              justifyContent: 'space-between',
              alignItems: 'center',
              gap: '1.5rem',
            }}
          >
            <div style={{ maxWidth: 640 }}>
              <span className="eyebrow">Clinical Assessment</span>
              <h2 style={{ fontSize: '1.85rem', marginBottom: '0.45rem' }}>
                Unsure Which Treatment Fits Your Needs?
              </h2>
              <p style={{ color: 'var(--aj-ink-secondary)', margin: 0 }}>
                Every mouth and clinical situation is unique. Schedule an evaluation with Dr. Mercy
                Sakthivel in West Tambaram for transparent diagnostic guidance before choosing care.
              </p>
            </div>
            <button type="button" className="btn btn--primary" onClick={() => openBooking()}>
              Schedule Assessment
            </button>
          </div>
        </div>
      </section>
    </div>
  );
}
