import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { Clock, ExternalLink, Instagram, Mail, MapPin, MessageCircle, Phone } from 'lucide-react';
import { CLINIC_INFO, buildWhatsAppUrl } from '../data/clinicData';
import { SmileDivider } from '../components/SmileDivider';
import { EnquiryForm } from '../components/EnquiryForm';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function ContactPage() {
  const pageRef = useRef(null);
  useRevealMotion(pageRef, 'contact');

  const dayIndexMap = [6, 0, 1, 2, 3, 4, 5]; // JS getDay() Sun=0..Sat=6 -> Monday-first strip
  const todayIdx = dayIndexMap[new Date().getDay()];

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Contact Us & Appointments | AJ Multispeciality Dental Clinic Tambaram"
        description="Contact AJ Multispeciality Dental Clinic at #54 Mudichur Road, West Tambaram, Chennai - 600045. Call +91 99766 75353, WhatsApp, get Google Maps directions, or request an appointment."
        canonicalPath="/contact"
      />

      {/* Contact Hero Band */}
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>Contact Us</span>
          </nav>

          <div className="split-feature" style={{ alignItems: 'start' }}>
            <div>
              <span className="eyebrow eyebrow--light">West Tambaram, Chennai</span>
              <h1 className="page-hero__title">Call, Message, or Visit Our Clinic</h1>
              <p className="page-hero__lead">
                Centrally located on Mudichur Road above Indane - Pattammal Gas Agency, easily
                accessible from Tambaram Railway Station, GST Road, and local transit.
              </p>

              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.75rem', marginTop: '1.6rem' }}>
                <a href={CLINIC_INFO.primaryPhoneHref} className="btn btn--primary">
                  <Phone size={16} aria-hidden="true" />
                  Call {CLINIC_INFO.primaryPhone}
                </a>
                <a
                  href={buildWhatsAppUrl()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--whatsapp"
                >
                  <MessageCircle size={16} aria-hidden="true" />
                  WhatsApp Clinic
                </a>
                <a
                  href={CLINIC_INFO.mapsDirectionsUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--outline-dark"
                >
                  <ExternalLink size={16} aria-hidden="true" />
                  Get Directions
                </a>
              </div>
            </div>

            <div className="editorial-card editorial-card--dark" style={{ display: 'flex', flexDirection: 'column', gap: '1.15rem' }}>
              <div>
                <div style={{ fontSize: '0.72rem', letterSpacing: '0.14em', textTransform: 'uppercase', color: 'var(--aj-champagne-light)', marginBottom: 4 }}>
                  Phone &amp; WhatsApp
                </div>
                <div style={{ fontSize: '1.08rem', fontWeight: 600 }}>
                  Primary: <a href={CLINIC_INFO.primaryPhoneHref}>{CLINIC_INFO.primaryPhone}</a>
                </div>
                <div style={{ fontSize: '0.96rem', color: 'var(--aj-ivory-secondary)' }}>
                  Secondary: <a href={CLINIC_INFO.secondaryPhoneHref}>{CLINIC_INFO.secondaryPhone}</a>
                </div>
              </div>

              <div style={{ borderTop: '1px solid var(--aj-border-dark)', paddingTop: '1rem' }}>
                <div style={{ fontSize: '0.72rem', letterSpacing: '0.14em', textTransform: 'uppercase', color: 'var(--aj-champagne-light)', marginBottom: 4 }}>
                  Email Enquiries
                </div>
                <div>
                  <a href={`mailto:${CLINIC_INFO.primaryEmail}`}>{CLINIC_INFO.primaryEmail}</a>
                </div>
                <div>
                  <a href={`mailto:${CLINIC_INFO.secondaryEmail}`}>{CLINIC_INFO.secondaryEmail}</a>
                </div>
              </div>

              <div style={{ borderTop: '1px solid var(--aj-border-dark)', paddingTop: '1rem' }}>
                <div style={{ fontSize: '0.72rem', letterSpacing: '0.14em', textTransform: 'uppercase', color: 'var(--aj-champagne-light)', marginBottom: 4 }}>
                  Clinic Address
                </div>
                <div style={{ fontSize: '0.93rem', color: 'var(--aj-ivory-secondary)' }}>
                  {CLINIC_INFO.name}, {CLINIC_INFO.address}
                </div>
              </div>

              <div style={{ borderTop: '1px solid var(--aj-border-dark)', paddingTop: '1rem', display: 'flex', alignItems: 'center', justifyContent: 'space-between', flexWrap: 'wrap', gap: '0.5rem' }}>
                <a
                  href={CLINIC_INFO.instagramUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  style={{ display: 'inline-flex', alignItems: 'center', gap: '0.45rem', color: 'var(--aj-champagne-light)', fontSize: '0.88rem', fontWeight: 600 }}
                >
                  <Instagram size={16} aria-hidden="true" />
                  Follow {CLINIC_INFO.instagramHandle}
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      {/* Opening Hours Strip */}
      <section className="section section--ivory" style={{ paddingBottom: '2.2rem' }}>
        <div className="container">
          <div className="editorial-card" data-reveal>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', flexWrap: 'wrap', gap: '0.75rem', marginBottom: '1.25rem' }}>
              <div>
                <span className="eyebrow" style={{ marginBottom: 4 }}>
                  <Clock size={13} aria-hidden="true" /> Consultation Schedule
                </span>
                <h2 style={{ fontSize: '1.85rem' }}>Clinic Opening Hours</h2>
              </div>
              <span style={{ fontSize: '0.85rem', color: 'var(--aj-ink-secondary)' }}>
                Morning: 9:00 AM – 1:30 PM • Evening: 4:30 PM – 9:00 PM
              </span>
            </div>

            <div className="hours-strip">
              {CLINIC_INFO.weeklySchedule.map((item, idx) => (
                <div
                  key={item.day}
                  className={`hours-day ${idx === todayIdx ? 'hours-day--today' : ''}`}
                >
                  <div className="hours-day__name">
                    {item.day} {idx === todayIdx ? '• Today' : ''}
                  </div>
                  <div className="hours-day__slots" style={{ whiteSpace: 'pre-line' }}>
                    {item.slots}
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Enquiry Form + Map */}
      <section className="section section--ivory" style={{ paddingTop: '1.5rem' }}>
        <div className="container">
          <div className="grid-2" style={{ alignItems: 'start' }}>
            <div className="form-card" data-reveal>
              <span className="eyebrow">Appointment Request</span>
              <h2 style={{ fontSize: '1.9rem', marginBottom: '0.45rem' }}>
                Send an Appointment Message
              </h2>
              <p style={{ color: 'var(--aj-ink-secondary)', marginBottom: '1.4rem', fontSize: '0.93rem' }}>
                Submit your preferred date and session below. Our reception team will confirm your
                appointment slot via phone or WhatsApp.
              </p>
              <EnquiryForm mode="contact" />
            </div>

            <div style={{ display: 'flex', flexDirection: 'column', gap: '1.35rem' }} data-reveal>
              <div className="editorial-card" style={{ padding: '1.25rem' }}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '0.85rem', flexWrap: 'wrap', gap: '0.5rem' }}>
                  <div>
                    <span className="eyebrow" style={{ marginBottom: 2 }}>
                      <MapPin size={13} aria-hidden="true" /> Exact Location Map
                    </span>
                    <h3 style={{ fontSize: '1.45rem' }}>West Tambaram Clinic Map</h3>
                  </div>
                  <a
                    href={CLINIC_INFO.mapsDirectionsUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="btn btn--obsidian btn--sm"
                  >
                    <ExternalLink size={14} aria-hidden="true" />
                    Get Directions
                  </a>
                </div>

                <div
                  style={{
                    borderRadius: 14,
                    overflow: 'hidden',
                    border: '1px solid var(--aj-border)',
                    height: 360,
                    background: 'var(--aj-alabaster)',
                  }}
                >
                  <iframe
                    title="Google Map — AJ Multispeciality Dental Clinic, #54 Mudichur Road, West Tambaram, Chennai"
                    src={CLINIC_INFO.mapsEmbedUrl}
                    width="100%"
                    height="360"
                    style={{ border: 0 }}
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                  />
                </div>
                <p style={{ fontSize: '0.82rem', color: 'var(--aj-ink-muted)', marginTop: '0.75rem', marginBottom: 0 }}>
                  Landmark: #54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West
                  Tambaram, Chennai - 600045.
                </p>
              </div>

              <div className="editorial-card" style={{ display: 'flex', flexDirection: 'column', gap: '0.7rem' }}>
                <h3>Direct Contact Channels</h3>
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.65rem' }}>
                  <a href={CLINIC_INFO.primaryPhoneHref} className="btn btn--outline-light btn--sm">
                    <Phone size={14} aria-hidden="true" /> {CLINIC_INFO.primaryPhone}
                  </a>
                  <a href={CLINIC_INFO.secondaryPhoneHref} className="btn btn--outline-light btn--sm">
                    <Phone size={14} aria-hidden="true" /> {CLINIC_INFO.secondaryPhone}
                  </a>
                  <a href={`mailto:${CLINIC_INFO.primaryEmail}`} className="btn btn--outline-light btn--sm">
                    <Mail size={14} aria-hidden="true" /> {CLINIC_INFO.primaryEmail}
                  </a>
                  <a href={`mailto:${CLINIC_INFO.secondaryEmail}`} className="btn btn--outline-light btn--sm">
                    <Mail size={14} aria-hidden="true" /> {CLINIC_INFO.secondaryEmail}
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}
