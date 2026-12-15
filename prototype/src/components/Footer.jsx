import { Link } from 'react-router-dom';
import { Clock, Instagram, Mail, MapPin, MessageCircle, Phone } from 'lucide-react';
import { CLINIC_INFO, buildWhatsAppUrl } from '../data/clinicData';
import { TREATMENTS } from '../data/treatmentsData';
import { BrandMark } from './BrandMark';

export function Footer() {
  return (
    <footer className="site-footer">
      <div className="container">
        <div className="footer-grid">
          <div>
            <div style={{ display: 'flex', alignItems: 'center', gap: '0.8rem', marginBottom: '1rem' }}>
              <span className="brand-lockup__mark">
                <BrandMark size={24} />
              </span>
              <div>
                <div style={{ fontFamily: 'var(--font-display)', fontSize: '1.35rem', color: '#F7F3EC', fontWeight: 600 }}>
                  {CLINIC_INFO.name}
                </div>
                <div style={{ fontSize: '0.72rem', letterSpacing: '0.14em', textTransform: 'uppercase', color: '#E2C799' }}>
                  West Tambaram, Chennai
                </div>
              </div>
            </div>
            <p style={{ fontSize: '0.9rem', lineHeight: 1.7, color: 'var(--aj-ivory-muted)', marginBottom: '1.25rem' }}>
              Ethical, patient-centric dental healthcare led by Managing Director{' '}
              <strong style={{ color: '#F7F3EC' }}>{CLINIC_INFO.director}</strong>. Blending modern clinical
              dentistry, Class-B autoclave sterilization, and gentle family care for every smile.
            </p>
            <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.65rem' }}>
              <a
                href={buildWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="btn btn--whatsapp btn--sm"
              >
                <MessageCircle size={15} aria-hidden="true" />
                WhatsApp Clinic
              </a>
              <a
                href={CLINIC_INFO.instagramUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="btn btn--outline-dark btn--sm"
              >
                <Instagram size={15} aria-hidden="true" />
                {CLINIC_INFO.instagramHandle}
              </a>
            </div>
          </div>

          <div>
            <h3 className="footer-heading">Clinical Treatments</h3>
            <ul className="footer-links">
              {TREATMENTS.slice(0, 8).map((tr) => (
                <li key={tr.slug}>
                  <Link to={`/treatments/${tr.slug}`}>{tr.title}</Link>
                </li>
              ))}
              <li>
                <Link to="/treatments" style={{ color: '#E2C799', fontWeight: 600 }}>
                  All 12 Treatments →
                </Link>
              </li>
            </ul>
          </div>

          <div>
            <h3 className="footer-heading">Clinic Navigation</h3>
            <ul className="footer-links">
              <li><Link to="/">Home</Link></li>
              <li><Link to="/about">About Dr. Mercy Sakthivel</Link></li>
              <li><Link to="/visiting-dentists">Visiting Dentists Directory</Link></li>
              <li><Link to="/riyas-pedo-care">Riya&apos;s Pedo Care</Link></li>
              <li><Link to="/dental-tourism">International Dental Tourism</Link></li>
              <li><Link to="/gallery">Clinic Gallery &amp; Clinical Cases</Link></li>
              <li><Link to="/faq">Frequently Asked Questions</Link></li>
              <li><Link to="/contact">Contact &amp; Directions</Link></li>
            </ul>
          </div>

          <div>
            <h3 className="footer-heading">Clinic Location &amp; Hours</h3>
            <ul className="footer-links" style={{ gap: '0.85rem' }}>
              <li style={{ display: 'flex', gap: '0.55rem', alignItems: 'flex-start' }}>
                <MapPin size={16} color="#E2C799" style={{ flexShrink: 0, marginTop: 3 }} aria-hidden="true" />
                <span>{CLINIC_INFO.address}</span>
              </li>
              <li style={{ display: 'flex', gap: '0.55rem', alignItems: 'flex-start' }}>
                <Phone size={16} color="#E2C799" style={{ flexShrink: 0, marginTop: 3 }} aria-hidden="true" />
                <span>
                  <a href={CLINIC_INFO.primaryPhoneHref}>{CLINIC_INFO.primaryPhone}</a>
                  <br />
                  <a href={CLINIC_INFO.secondaryPhoneHref}>{CLINIC_INFO.secondaryPhone}</a>
                </span>
              </li>
              <li style={{ display: 'flex', gap: '0.55rem', alignItems: 'flex-start' }}>
                <Mail size={16} color="#E2C799" style={{ flexShrink: 0, marginTop: 3 }} aria-hidden="true" />
                <span>
                  <a href={`mailto:${CLINIC_INFO.primaryEmail}`}>{CLINIC_INFO.primaryEmail}</a>
                  <br />
                  <a href={`mailto:${CLINIC_INFO.secondaryEmail}`}>{CLINIC_INFO.secondaryEmail}</a>
                </span>
              </li>
              <li style={{ display: 'flex', gap: '0.55rem', alignItems: 'flex-start' }}>
                <Clock size={16} color="#E2C799" style={{ flexShrink: 0, marginTop: 3 }} aria-hidden="true" />
                <span>
                  {CLINIC_INFO.hours.summary}
                  <br />
                  {CLINIC_INFO.hours.sunday}
                </span>
              </li>
            </ul>
          </div>
        </div>

        <div className="footer-disclaimer">
          <strong>Medical &amp; Clinical Disclaimer:</strong> Information published on this website is for general
          educational awareness and appointment enquiry facilitation only. It does not constitute a definitive medical
          diagnosis, dental prognosis, or substitute for an in-person clinical examination and diagnostic radiography by
          a qualified dental surgeon. Treatment plans and biological healing outcomes vary per individual.
        </div>

        <div className="footer-bottom">
          <span>© {new Date().getFullYear()} {CLINIC_INFO.name}. All rights reserved.</span>
          <div style={{ display: 'flex', flexWrap: 'wrap', gap: '1.25rem' }}>
            <Link to="/privacy-policy">Privacy Policy</Link>
            <Link to="/terms-of-service">Terms &amp; Medical Disclaimer</Link>
            <Link to="/sitemap">Sitemap</Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
