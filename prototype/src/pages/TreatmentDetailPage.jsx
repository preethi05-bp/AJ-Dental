import { useRef } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowRight, CheckCircle2, Info, MessageCircle } from 'lucide-react';
import { TREATMENTS, getTreatmentBySlug } from '../data/treatmentsData';
import { buildWhatsAppUrl } from '../data/clinicData';
import { useBooking } from '../context/BookingContext';
import { SmileDivider } from '../components/SmileDivider';
import { FaqAccordion } from '../components/FaqAccordion';
import { TraumaFirstAidVisual } from '../components/TraumaFirstAidVisual';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function TreatmentDetailPage() {
  const { slug } = useParams();
  const { openBooking } = useBooking();
  const pageRef = useRef(null);

  const treatment = getTreatmentBySlug(slug);
  useRevealMotion(pageRef, slug);

  if (!treatment) {
    return (
      <section className="section section--ivory">
        <div className="container container--narrow" style={{ textAlign: 'center' }}>
          <h1>Treatment Not Found</h1>
          <p className="section-lead" style={{ marginInline: 'auto', marginBottom: '1.5rem' }}>
            The requested dental treatment guide could not be located. Browse all 12 treatments below.
          </p>
          <Link to="/treatments" className="btn btn--primary">
            View All Treatments
          </Link>
        </div>
      </section>
    );
  }

  const relatedList = treatment.related
    .map((rSlug) => TREATMENTS.find((item) => item.slug === rSlug))
    .filter(Boolean);

  return (
    <div ref={pageRef}>
      <SeoMeta
        title={`${treatment.title} in West Tambaram, Chennai | AJ Multispeciality Dental Clinic`}
        description={`${treatment.tagline} Patient-friendly overview, steps, options, and aftercare at AJ Multispeciality Dental Clinic, West Tambaram.`}
        canonicalPath={`/treatments/${treatment.slug}`}
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <Link to="/treatments">Treatments</Link>
            <span aria-hidden="true">/</span>
            <span>{treatment.title}</span>
          </nav>

          <div className="split-feature">
            <div>
              <span className="eyebrow eyebrow--light">{treatment.category}</span>
              <h1 className="page-hero__title">{treatment.title}</h1>
              <p className="page-hero__lead">{treatment.tagline}</p>

              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.85rem', marginTop: '1.75rem' }}>
                <button
                  type="button"
                  className="btn btn--primary"
                  onClick={() => openBooking(treatment.title)}
                >
                  Book Consultation
                </button>
                <a
                  href={buildWhatsAppUrl(treatment.whatsappText)}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--whatsapp"
                >
                  <MessageCircle size={16} aria-hidden="true" />
                  Ask on WhatsApp
                </a>
              </div>
            </div>

            <div>
              {treatment.isCustomTraumaVisual ? (
                <TraumaFirstAidVisual />
              ) : (
                <div className="framed-photo" style={{ aspectRatio: '16 / 10' }}>
                  <img
                    src={treatment.image}
                    alt={treatment.imageAlt}
                    width="960"
                    height="640"
                  />
                </div>
              )}
            </div>
          </div>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container">
          <div className="grid-2" style={{ alignItems: 'start', marginBottom: '3.2rem' }}>
            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Treatment Introduction</span>
              <h2 style={{ fontSize: '1.85rem', marginBottom: '0.75rem' }}>
                What {treatment.title} Involves
              </h2>
              <p className="editorial-card__text">{treatment.intro}</p>
              <p className="editorial-card__text">{treatment.involves}</p>
            </article>

            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Clinical Indications</span>
              <h2 style={{ fontSize: '1.85rem', marginBottom: '0.75rem' }}>
                Common Reasons Patients Need This Care
              </h2>
              <ul style={{ margin: 0, paddingLeft: '1.25rem', display: 'flex', flexDirection: 'column', gap: '0.55rem', color: 'var(--aj-ink-secondary)' }}>
                {treatment.reasons.map((reason) => (
                  <li key={reason}>{reason}</li>
                ))}
              </ul>
            </article>
          </div>

          {/* Procedure Overview */}
          <div style={{ marginBottom: '3.4rem' }}>
            <div className="section-header" data-reveal>
              <span className="eyebrow">Clinical Pathway</span>
              <h2>General Procedure Overview</h2>
            </div>
            <div className="grid-4">
              {treatment.procedure.map((p, idx) => (
                <article key={p.step} className="editorial-card" data-reveal>
                  <div style={{ fontFamily: 'var(--font-mono)', fontSize: '0.76rem', color: 'var(--aj-champagne-text)', marginBottom: 6 }}>
                    STEP 0{idx + 1}
                  </div>
                  <h3 style={{ fontSize: '1.35rem', marginBottom: '0.45rem' }}>{p.step}</h3>
                  <p className="editorial-card__text">{p.desc}</p>
                </article>
              ))}
            </div>
          </div>

          {/* Options + Benefits & Limitations */}
          <div className="grid-2" style={{ alignItems: 'start', marginBottom: '3.4rem' }}>
            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Available Clinical Options</span>
              <h2 style={{ fontSize: '1.75rem', marginBottom: '0.85rem' }}>
                Treatment Approaches at AJ Dental
              </h2>
              <ul style={{ listStyle: 'none', padding: 0, margin: 0, display: 'flex', flexDirection: 'column', gap: '0.65rem' }}>
                {treatment.options.map((opt) => (
                  <li key={opt} style={{ display: 'flex', alignItems: 'center', gap: '0.6rem', fontWeight: 500 }}>
                    <CheckCircle2 size={16} color="var(--aj-success)" style={{ flexShrink: 0 }} aria-hidden="true" />
                    <span>{opt}</span>
                  </li>
                ))}
              </ul>

              <h3 style={{ fontSize: '1.35rem', marginTop: '1.65rem', marginBottom: '0.55rem' }}>
                Aftercare &amp; Home Guidance
              </h3>
              <ul style={{ paddingLeft: '1.25rem', margin: 0, display: 'flex', flexDirection: 'column', gap: '0.45rem', color: 'var(--aj-ink-secondary)', fontSize: '0.93rem' }}>
                {treatment.aftercare.map((tip) => (
                  <li key={tip}>{tip}</li>
                ))}
              </ul>
            </article>

            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Informed Consent &amp; Expectations</span>
              <h2 style={{ fontSize: '1.75rem', marginBottom: '0.85rem' }}>
                Benefits &amp; Clinical Limitations
              </h2>

              <h3 style={{ fontSize: '1.2rem', color: 'var(--aj-success)', marginBottom: '0.45rem' }}>
                Expected Benefits
              </h3>
              <ul style={{ paddingLeft: '1.25rem', margin: '0 0 1.2rem', display: 'flex', flexDirection: 'column', gap: '0.45rem', color: 'var(--aj-ink-secondary)', fontSize: '0.93rem' }}>
                {treatment.benefitsAndLimits.benefits.map((b) => (
                  <li key={b}>{b}</li>
                ))}
              </ul>

              <h3 style={{ fontSize: '1.2rem', color: 'var(--aj-warning)', marginBottom: '0.45rem' }}>
                Clinical Considerations &amp; Limitations
              </h3>
              <ul style={{ paddingLeft: '1.25rem', margin: 0, display: 'flex', flexDirection: 'column', gap: '0.45rem', color: 'var(--aj-ink-secondary)', fontSize: '0.93rem' }}>
                {treatment.benefitsAndLimits.limitations.map((l) => (
                  <li key={l}>{l}</li>
                ))}
              </ul>

              <div
                style={{
                  marginTop: '1.35rem',
                  padding: '0.85rem 1rem',
                  borderRadius: 10,
                  background: 'var(--aj-clinical-mist)',
                  color: 'var(--aj-clinical-blue)',
                  fontSize: '0.83rem',
                  display: 'flex',
                  gap: '0.55rem',
                }}
              >
                <Info size={16} style={{ flexShrink: 0, marginTop: 2 }} aria-hidden="true" />
                <span>
                  Educational information only; treatment suitability is confirmed following an
                  in-person oral exam and diagnostic radiographs.
                </span>
              </div>
            </article>
          </div>

          {/* Treatment FAQs & CTA */}
          <div className="grid-2" style={{ alignItems: 'start', marginBottom: '3.5rem' }}>
            <div data-reveal>
              <span className="eyebrow">Patient Questions</span>
              <h2>{treatment.title} FAQs</h2>
              <div style={{ marginTop: '1.25rem' }}>
                <FaqAccordion items={treatment.faqs} />
              </div>
            </div>

            <div className="form-card" data-reveal>
              <span className="eyebrow">Schedule Visit</span>
              <h2 style={{ fontSize: '1.85rem', marginBottom: '0.6rem' }}>
                Book a {treatment.title} Assessment
              </h2>
              <p style={{ color: 'var(--aj-ink-secondary)', marginBottom: '1.35rem' }}>
                Connect with Dr. Mercy Sakthivel and our team in West Tambaram to examine your tooth
                and discuss your individualized treatment options clearly.
              </p>
              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.75rem' }}>
                <button
                  type="button"
                  className="btn btn--primary"
                  onClick={() => openBooking(treatment.title)}
                >
                  Request Appointment Slot
                </button>
                <a
                  href={buildWhatsAppUrl(treatment.whatsappText)}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--whatsapp"
                >
                  <MessageCircle size={16} aria-hidden="true" />
                  WhatsApp Enquiry
                </a>
              </div>
            </div>
          </div>

          {/* Related Treatments */}
          {relatedList.length > 0 && (
            <div data-reveal>
              <span className="eyebrow">Related Dental Care</span>
              <h2 style={{ marginBottom: '1.5rem' }}>Explore Complementary Treatments</h2>
              <div className="grid-3">
                {relatedList.map((rel) => (
                  <article key={rel.slug} className="editorial-card">
                    <div style={{ fontSize: '0.74rem', fontWeight: 700, textTransform: 'uppercase', letterSpacing: '0.08em', color: 'var(--aj-champagne-text)' }}>
                      {rel.category}
                    </div>
                    <h3 style={{ fontSize: '1.4rem', marginTop: 4 }}>{rel.title}</h3>
                    <p className="editorial-card__text">{rel.tagline}</p>
                    <Link to={`/treatments/${rel.slug}`} className="link-arrow" style={{ marginTop: '0.8rem' }}>
                      Read Guide <ArrowRight size={14} aria-hidden="true" />
                    </Link>
                  </article>
                ))}
              </div>
            </div>
          )}
        </div>
      </section>
    </div>
  );
}
