import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Globe2, MapPin, MessageCircle, Plane } from 'lucide-react';
import { CLINIC_INFO, DENTAL_TOURISM_DATA, buildWhatsAppUrl } from '../data/clinicData';
import { SmileDivider } from '../components/SmileDivider';
import { EnquiryForm } from '../components/EnquiryForm';
import { FaqAccordion } from '../components/FaqAccordion';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function DentalTourismPage() {
  const pageRef = useRef(null);
  useRevealMotion(pageRef, 'tourism');

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Dental Tourism in Chennai, India | AJ Multispeciality Dental Clinic"
        description="Coordinate personalized dental implants, zirconia crowns, and aligners in West Tambaram, Chennai—15 to 20 minutes from Chennai International Airport (MAA)."
        canonicalPath="/dental-tourism"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>Dental Tourism</span>
          </nav>

          <div className="split-feature">
            <div>
              <span className="eyebrow eyebrow--light">
                <Globe2 size={14} aria-hidden="true" /> Global Healthcare Destination • Chennai
              </span>
              <h1 className="page-hero__title">Your Smile Journey Begins in India</h1>
              <p className="page-hero__lead">
                Explore coordinated dental care in Chennai for NRIs and overseas visitors. Discuss
                your concerns remotely with {CLINIC_INFO.director}, review tentative paths, and schedule
                streamlined sessions 15–20 minutes from Chennai International Airport (MAA).
              </p>

              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.85rem', marginTop: '1.75rem' }}>
                <a href="#international-enquiry" className="btn btn--primary">
                  Request International Consultation
                </a>
                <a
                  href={buildWhatsAppUrl(
                    'Hello AJ Dental, I am inquiring from overseas regarding dental treatment in Chennai.'
                  )}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--whatsapp"
                >
                  <MessageCircle size={16} aria-hidden="true" />
                  Chat on WhatsApp
                </a>
              </div>
            </div>

            <div className="framed-photo" style={{ aspectRatio: '16 / 10' }}>
              <img
                src="/assets/images/clinic-dr-mercy-reception.webp"
                alt="Dr. Mercy Sakthivel welcoming international dental patients in West Tambaram, Chennai"
                width="1400"
                height="933"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">15–20 Mins from Airport (MAA)</div>
                <div className="framed-photo__caption-sub">
                  Direct clinical coordination led by {CLINIC_INFO.director}
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      {/* Why Chennai & Clinic Highlights */}
      <section className="section section--ivory">
        <div className="container">
          <div className="section-header" data-reveal>
            <span className="eyebrow">Medical Hospitality</span>
            <h2>Why Consider Dental Care in Chennai, India?</h2>
            <p className="section-lead">
              Chennai pairs strong clinical dental standards and fluent English communication with
              warm South Indian hospitality and convenient international air links.
            </p>
          </div>

          <div className="grid-4">
            {DENTAL_TOURISM_DATA.highlights.map((h) => (
              <article key={h.title} className="editorial-card" data-reveal>
                <h3 style={{ fontSize: '1.38rem', marginBottom: '0.5rem' }}>{h.title}</h3>
                <p className="editorial-card__text">{h.desc}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 5-Step International Journey */}
      <section className="section section--obsidian">
        <div className="container">
          <div className="section-header section-header--center" data-reveal>
            <span className="eyebrow eyebrow--light">Structured Process</span>
            <h2>Your 5-Step International Patient Journey</h2>
            <p className="section-lead">
              Clear communication and unhurried clinical planning from initial message to remote
              post-treatment follow-up.
            </p>
          </div>

          <div className="grid-3">
            {DENTAL_TOURISM_DATA.steps.map((step) => (
              <article key={step.num} className="editorial-card editorial-card--dark" data-reveal>
                <div style={{ fontFamily: 'var(--font-mono)', fontSize: '0.82rem', color: 'var(--aj-champagne-light)', marginBottom: 6 }}>
                  STAGE {step.num}
                </div>
                <h3 style={{ fontSize: '1.45rem', color: '#F7F3EC', marginBottom: '0.5rem' }}>
                  {step.title}
                </h3>
                <p className="editorial-card__text">{step.desc}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      {/* Airport Proximity & Focused Treatments */}
      <section className="section section--ivory">
        <div className="container">
          <div className="grid-2" style={{ alignItems: 'start', marginBottom: '3.5rem' }}>
            <article className="editorial-card" data-reveal>
              <span className="eyebrow">
                <Plane size={14} aria-hidden="true" /> Connectivity &amp; Access
              </span>
              <h2 style={{ fontSize: '1.85rem', marginBottom: '0.85rem' }}>
                Conveniently Near Chennai International Airport
              </h2>
              <p className="editorial-card__text">
                <strong>15 to 20 Minutes from Airport (MAA):</strong> Roughly 9–10 km from Chennai
                International Airport via Grand Southern Trunk (GST) Road or Chennai Bypass.
              </p>
              <p className="editorial-card__text">
                <strong>Nearby Lodging Corridors:</strong> Business hotels and serviced apartments are
                readily available along GST Road, Chromepet, and Tambaram. (Note: AJ Dental provides
                clinical scheduling guidance only and does not book flights, visas, or hotels directly.)
              </p>
              <p className="editorial-card__text" style={{ display: 'flex', gap: '0.5rem', alignItems: 'flex-start' }}>
                <MapPin size={17} color="var(--aj-champagne-text)" style={{ flexShrink: 0, marginTop: 3 }} aria-hidden="true" />
                <span>{CLINIC_INFO.address}</span>
              </p>
            </article>

            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Commonly Requested Care</span>
              <h2 style={{ fontSize: '1.85rem', marginBottom: '0.85rem' }}>
                Treatments for Visiting Patients
              </h2>
              <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
                <div>
                  <h3 style={{ fontSize: '1.25rem' }}>Dental Implants &amp; Restorations</h3>
                  <p className="editorial-card__text" style={{ marginTop: 4 }}>
                    Single, multiple, and implant-supported bridge restorations.{' '}
                    <Link to="/treatments/dental-implants" className="link-arrow">
                      View Details <ArrowRight size={13} />
                    </Link>
                  </p>
                </div>
                <div>
                  <h3 style={{ fontSize: '1.25rem' }}>Zirconia &amp; All-Ceramic Crowns</h3>
                  <p className="editorial-card__text" style={{ marginTop: 4 }}>
                    Metal-free CAD/CAM restorations completed typically within 3–7 business days.{' '}
                    <Link to="/treatments/crowns-bridges" className="link-arrow">
                      View Details <ArrowRight size={13} />
                    </Link>
                  </p>
                </div>
                <div>
                  <h3 style={{ fontSize: '1.25rem' }}>Clear Aligners &amp; Orthodontics</h3>
                  <p className="editorial-card__text" style={{ marginTop: 4 }}>
                    Digital aligner mapping with remote follow-up guidance once back home.{' '}
                    <Link to="/treatments/aligners-braces" className="link-arrow">
                      View Details <ArrowRight size={13} />
                    </Link>
                  </p>
                </div>
              </div>
            </article>
          </div>

          {/* International Form & Tourism FAQs */}
          <div id="international-enquiry" className="grid-2" style={{ alignItems: 'start' }}>
            <div className="form-card" data-reveal>
              <span className="eyebrow">Begin Planning Today</span>
              <h2 style={{ fontSize: '1.9rem', marginBottom: '0.5rem' }}>
                International Patient Enquiry Form
              </h2>
              <p style={{ color: 'var(--aj-ink-secondary)', marginBottom: '1.4rem', fontSize: '0.93rem' }}>
                Share your dental questions and proposed visit timeframe. Our team will respond via
                email or WhatsApp to coordinate preliminary discussion.
              </p>
              <EnquiryForm mode="tourism" defaultTreatment="International Dental Tourism Consultation" />
            </div>

            <div data-reveal>
              <span className="eyebrow">Travel Guidelines</span>
              <h2 style={{ marginBottom: '1.25rem' }}>Dental Tourism FAQs</h2>
              <FaqAccordion items={DENTAL_TOURISM_DATA.faqs} />
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
