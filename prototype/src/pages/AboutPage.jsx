import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, CheckCircle2, ShieldCheck } from 'lucide-react';
import { ABOUT_VALUES, CLINIC_INFO } from '../data/clinicData';
import { useBooking } from '../context/BookingContext';
import { SmileDivider } from '../components/SmileDivider';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function AboutPage() {
  const { openBooking } = useBooking();
  const pageRef = useRef(null);
  useRevealMotion(pageRef, 'about');

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="About Us | Dr. Mercy Sakthivel | AJ Multispeciality Dental Clinic"
        description="Learn about AJ Multispeciality Dental Clinic in West Tambaram, Chennai led by Dr. Mercy Sakthivel: our vision, mission, core values, and Class-B autoclave sterilization."
        canonicalPath="/about"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>About Us</span>
          </nav>
          <span className="eyebrow eyebrow--light">Dedicated to Ethical Healthcare</span>
          <h1 className="page-hero__title">About AJ Multispeciality Dental Clinic</h1>
          <p className="page-hero__lead">
            Combining clinical precision with genuine human compassion to provide family-centered
            dental care in West Tambaram, Chennai.
          </p>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container">
          <div className="split-feature">
            <div data-reveal>
              <span className="eyebrow">Our Clinical Approach</span>
              <h2>Redefining the Dental Experience in Tambaram</h2>
              <p className="section-lead">
                AJ Multispeciality Dental Clinic was founded with a singular purpose: to deliver
                ethical, thorough dental treatments in a welcoming, stress-free setting where every
                patient is treated with warmth and respect.
              </p>
              <p style={{ color: 'var(--aj-ink-secondary)', marginTop: '1rem' }}>
                From routine preventive check-ups to complex restorative and cosmetic care, our focus
                remains squarely on long-term oral health rather than quick, temporary fixes.
                Recognizing that dental visits can feel overwhelming for many individuals, our team
                prioritizes unhurried explanations, gentle chairside technique, and clear dialogue.
              </p>
              <div style={{ marginTop: '1.6rem', display: 'flex', flexWrap: 'wrap', gap: '0.85rem' }}>
                <button type="button" className="btn btn--primary" onClick={() => openBooking()}>
                  Schedule a Consultation
                </button>
                <Link to="/treatments" className="btn btn--outline-light">
                  Explore Dental Treatments
                </Link>
              </div>
            </div>

            <div className="framed-photo" data-reveal style={{ aspectRatio: '4 / 4.2' }}>
              <img
                src="/assets/images/clinic-operatory-green.webp"
                alt="Dental operatory chair and ultrasonic tools at AJ Multispeciality Dental Clinic"
                width="590"
                height="690"
                loading="lazy"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">Patient-First Operatories</div>
                <div className="framed-photo__caption-sub">West Tambaram, Chennai • Mudichur Road</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Managing Director */}
      <section className="section section--alabaster">
        <div className="container">
          <div className="split-feature split-feature--reverse">
            <div className="framed-photo" data-reveal>
              <img
                src="/assets/images/clinic-dr-mercy-reception.webp"
                alt="Dr. Mercy Sakthivel at AJ Multispeciality Dental Clinic reception in West Tambaram"
                width="1400"
                height="933"
                loading="lazy"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">{CLINIC_INFO.director}</div>
                <div className="framed-photo__caption-sub">{CLINIC_INFO.directorRole}</div>
              </div>
            </div>

            <div data-reveal>
              <span className="eyebrow">Managing Director</span>
              <h2>{CLINIC_INFO.director}</h2>
              <p className="section-lead">
                AJ Multispeciality Dental Clinic is led by {CLINIC_INFO.director}, a dedicated dental
                surgeon respected for hands-on care, meticulous clinical standards, and deep ties to
                the Tambaram community.
              </p>
              <p style={{ color: 'var(--aj-ink-secondary)', marginTop: '1rem' }}>
                Dr. Sakthivel believes exceptional dentistry begins with active listening. By taking
                time to understand each patient&apos;s symptoms, concerns, and goals, she creates tailored
                treatment roadmaps prioritizing natural tooth preservation, biological function, and
                harmonious aesthetics. Under her guidance, the clinic established{' '}
                <Link to="/riyas-pedo-care" style={{ color: 'var(--aj-champagne-text)', fontWeight: 600 }}>
                  Riya&apos;s Pedo Care
                </Link>{' '}
                for children and an international{' '}
                <Link to="/dental-tourism" style={{ color: 'var(--aj-champagne-text)', fontWeight: 600 }}>
                  Dental Tourism Desk
                </Link>
                .
              </p>
              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.65rem', marginTop: '1.35rem' }}>
                {['Active Listening', 'Tooth Preservation', 'Gentle Pediatric Care', 'Hospital Hygiene'].map((tag) => (
                  <span
                    key={tag}
                    style={{
                      display: 'inline-flex',
                      alignItems: 'center',
                      gap: '0.4rem',
                      padding: '0.42rem 0.9rem',
                      borderRadius: 99,
                      background: 'var(--aj-surface)',
                      border: '1px solid var(--aj-border)',
                      fontSize: '0.84rem',
                      fontWeight: 600,
                    }}
                  >
                    <CheckCircle2 size={14} color="var(--aj-success)" aria-hidden="true" />
                    {tag}
                  </span>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Vision, Mission & 4 Core Values */}
      <section className="section section--ivory">
        <div className="container">
          <div className="section-header section-header--center" data-reveal>
            <span className="eyebrow">Rooted in Purpose</span>
            <h2>Vision, Mission &amp; Core Values</h2>
            <p className="section-lead">
              Guiding principles behind every consultation, diagnosis, and clinical procedure at AJ
              Multispeciality Dental Clinic.
            </p>
          </div>

          <div className="grid-2" style={{ marginBottom: '2.5rem' }}>
            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Our Vision</span>
              <h3 style={{ marginBottom: '0.75rem' }}>Trusted Advancement in Tambaram</h3>
              <p className="editorial-card__text">{ABOUT_VALUES.vision}</p>
            </article>
            <article className="editorial-card" data-reveal>
              <span className="eyebrow">Our Mission</span>
              <h3 style={{ marginBottom: '0.75rem' }}>Compassionate, Ethical Precision</h3>
              <p className="editorial-card__text">{ABOUT_VALUES.mission}</p>
            </article>
          </div>

          <div className="grid-4">
            {ABOUT_VALUES.coreValues.map((val, idx) => (
              <article key={val.name} className="editorial-card" data-reveal>
                <div style={{ fontFamily: 'var(--font-mono)', fontSize: '0.74rem', color: 'var(--aj-champagne-text)', marginBottom: 6 }}>
                  0{idx + 1}
                </div>
                <h3>{val.name}</h3>
                <p className="editorial-card__text">{val.desc}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* Sterilization Standards */}
      <section className="section section--obsidian">
        <div className="container">
          <div className="section-header" data-reveal>
            <span className="eyebrow eyebrow--light">Zero Compromise Safety</span>
            <h2>Hospital-Grade Infection Control &amp; Autoclave Sterilization</h2>
            <p className="section-lead">
              Every operatory and instrument follows a verifiable multi-step sterilization cycle
              between appointments.
            </p>
          </div>

          <div className="grid-3">
            {ABOUT_VALUES.sterilization.map((item) => (
              <article key={item.title} className="editorial-card editorial-card--dark" data-reveal>
                <div className="editorial-card__icon">
                  <ShieldCheck size={22} aria-hidden="true" />
                </div>
                <h3 style={{ fontSize: '1.4rem', color: '#F7F3EC' }}>{item.title}</h3>
                <p className="editorial-card__text">{item.desc}</p>
              </article>
            ))}
          </div>

          <div style={{ marginTop: '2.5rem', display: 'flex', flexWrap: 'wrap', gap: '1rem', alignItems: 'center' }}>
            <Link to="/gallery" className="btn btn--primary">
              Tour Our Clinic &amp; Team <ArrowRight size={16} aria-hidden="true" />
            </Link>
            <Link to="/visiting-dentists" className="btn btn--outline-dark">
              Meet Visiting Specialists (Demo Directory)
            </Link>
          </div>
        </div>
      </section>
    </div>
  );
}
