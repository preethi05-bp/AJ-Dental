import { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Baby,
  Clock,
  Globe2,
  MapPin,
  MessageCircle,
  Phone,
  ShieldCheck,
  Sparkles,
  Stethoscope,
} from 'lucide-react';
import {
  CLINIC_INFO,
  GENERAL_FAQS,
  PHILOSOPHY_PILLARS,
  TRUST_PILLARS,
  VERIFIED_TESTIMONIALS,
  buildWhatsAppUrl,
} from '../data/clinicData';
import { TREATMENT_CATEGORIES, TREATMENTS } from '../data/treatmentsData';
import { VISITING_DENTISTS_DEMO } from '../data/visitingDentistsData';
import { GALLERY_ITEMS } from '../data/galleryData';
import { useBooking } from '../context/BookingContext';
import { HeroToothCanvas } from '../components/HeroToothCanvas';
import { SmileDivider } from '../components/SmileDivider';
import { FaqAccordion } from '../components/FaqAccordion';
import { LightboxModal } from '../components/LightboxModal';
import { DemoDentistPortrait } from '../components/DemoDentistPortrait';
import { TraumaFirstAidVisual } from '../components/TraumaFirstAidVisual';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function HomePage() {
  const { openBooking } = useBooking();
  const pageRef = useRef(null);
  const heroRef = useRef(null);

  const [scrollProgress, setScrollProgress] = useState(0);
  const [selectedCategory, setSelectedCategory] = useState('All Treatments');
  const [lightboxIdx, setLightboxIdx] = useState(-1);

  useRevealMotion(pageRef, 'home');

  useEffect(() => {
    const onScroll = () => {
      if (!heroRef.current) return;
      const rect = heroRef.current.getBoundingClientRect();
      const total = Math.max(1, heroRef.current.offsetHeight);
      const p = Math.max(0, Math.min(1, -rect.top / total));
      setScrollProgress(p);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  const filteredTreatments =
    selectedCategory === 'All Treatments'
      ? TREATMENTS.slice(0, 9)
      : TREATMENTS.filter((t) => t.category === selectedCategory);

  const galleryPreview = GALLERY_ITEMS.slice(0, 8);

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="AJ Multispeciality Dental Clinic | West Tambaram, Chennai"
        description="Compassionate multispeciality dental care in West Tambaram, Chennai led by Dr. Mercy Sakthivel. Explore dental implants, clear aligners, root canal care, Riya's Pedo Care, and dental tourism."
        canonicalPath="/"
      />

      {/* 1. INTERACTIVE 3D HERO */}
      <section ref={heroRef} className="hero-stage">
        <div className="container hero-grid">
          <div>
            <div className="hero-location-pill">
              <span className="hero-location-pill__dot" aria-hidden="true" />
              <span>West Tambaram, Chennai • Mudichur Road</span>
            </div>

            <div className="hero-clinic-kicker">AJ Multispeciality Dental Clinic</div>

            <h1 className="hero-headline">
              Exceptional Dental Care. <em>Confident Smiles.</em> Healthier Lives.
            </h1>

            <p className="hero-lead">
              Personalized multispeciality dentistry led by{' '}
              <strong style={{ color: '#F7F3EC' }}>{CLINIC_INFO.director}</strong>—uniting
              clinical precision, hospital-grade Class-B sterilization, and reassuring warmth for
              every generation in Tambaram.
            </p>

            <div className="hero-actions">
              <button
                type="button"
                className="btn btn--primary"
                onClick={() => openBooking()}
              >
                Book an Appointment
              </button>
              <Link to="/treatments" className="btn btn--outline-dark">
                Explore Treatments
                <ArrowRight size={16} aria-hidden="true" />
              </Link>
              <a
                href={buildWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="btn btn--whatsapp"
              >
                <MessageCircle size={16} aria-hidden="true" />
                WhatsApp
              </a>
            </div>

            <div className="hero-trust-row">
              <div className="hero-trust-item">
                <span className="hero-trust-item__title">Class-B Autoclaving</span>
                <span className="hero-trust-item__sub">Strict Sterilization Protocol</span>
              </div>
              <div className="hero-trust-item">
                <span className="hero-trust-item__title">Riya&apos;s Pedo Care</span>
                <span className="hero-trust-item__sub">Gentle Child Dental Wing</span>
              </div>
              <div className="hero-trust-item">
                <span className="hero-trust-item__title">Dental Tourism</span>
                <span className="hero-trust-item__sub">15–20 Mins from Airport</span>
              </div>
            </div>
          </div>

          <HeroToothCanvas scrollProgress={scrollProgress} />
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      {/* 2. CLINIC INTRODUCTION & AJ DENTAL PHILOSOPHY */}
      <section className="section section--ivory">
        <div className="container">
          <div className="split-feature">
            <div data-reveal>
              <span className="eyebrow">The AJ Dental Philosophy</span>
              <h2>Where Modern Dentistry Meets Compassionate Care</h2>
              <p className="section-lead">
                Our clinic is built on a patient-first foundation: thorough clinical assessments,
                transparent treatment conversations, modern diagnostic technology, and an unhurried
                environment designed to put nervous patients and families completely at ease.
              </p>
              <div className="clinical-thread" style={{ marginTop: '1.8rem' }}>
                {PHILOSOPHY_PILLARS.map((item) => (
                  <div key={item.title} className="clinical-thread__node">
                    <h3 style={{ fontSize: '1.35rem', marginBottom: '0.25rem' }}>{item.title}</h3>
                    <p style={{ fontSize: '0.94rem', color: 'var(--aj-ink-secondary)', margin: 0 }}>
                      {item.desc}
                    </p>
                  </div>
                ))}
              </div>
            </div>

            <div className="framed-photo" data-reveal style={{ aspectRatio: '4 / 3' }}>
              <img
                src="/assets/images/clinic-operatory-teal.webp"
                alt="AJ Multispeciality Dental Clinic treatment operatory room in West Tambaram"
                width="635"
                height="437"
                loading="lazy"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">Clinical Precision &amp; Hygiene</div>
                <div className="framed-photo__caption-sub">
                  Digital diagnostics, rotary endodontics &amp; freshly sanitized operatories
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 3. TREATMENT DISCOVERY SECTION */}
      <section className="section section--alabaster">
        <div className="container">
          <div className="section-header" data-reveal>
            <span className="eyebrow">Multispeciality Expertise</span>
            <h2>Tailored Dental Treatments in Tambaram</h2>
            <p className="section-lead">
              Explore preventive, restorative, cosmetic, orthodontic, surgical, and pediatric dental
              solutions delivered with clear guidance and gentle technique.
            </p>
          </div>

          <div className="filter-bar" role="tablist" aria-label="Filter dental treatments by specialty">
            {TREATMENT_CATEGORIES.map((cat) => {
              const active = cat === selectedCategory;
              return (
                <button
                  key={cat}
                  type="button"
                  role="tab"
                  aria-selected={active}
                  className={`filter-pill ${active ? 'filter-pill--active' : ''}`}
                  onClick={() => setSelectedCategory(cat)}
                >
                  {cat}
                </button>
              );
            })}
          </div>

          <div className="grid-3">
            {filteredTreatments.map((tr) => (
              <article key={tr.slug} className="treatment-card" data-reveal>
                <div className="treatment-card__media">
                  {tr.isCustomTraumaVisual ? (
                    <div style={{ padding: '0.75rem', height: '100%', display: 'grid', alignItems: 'center' }}>
                      <TraumaFirstAidVisual />
                    </div>
                  ) : (
                    <img
                      src={tr.image}
                      alt={tr.imageAlt}
                      loading="lazy"
                      width="960"
                      height="640"
                    />
                  )}
                  <span className="treatment-card__category">{tr.category}</span>
                </div>
                <div className="treatment-card__body">
                  <h3 className="treatment-card__title">{tr.title}</h3>
                  <p className="treatment-card__desc">{tr.tagline}</p>
                  <div className="treatment-card__actions">
                    <Link to={`/treatments/${tr.slug}`} className="link-arrow">
                      Treatment Details <ArrowRight size={15} aria-hidden="true" />
                    </Link>
                    <button
                      type="button"
                      className="btn btn--outline-light btn--sm"
                      onClick={() => openBooking(tr.title)}
                    >
                      Enquire
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>

          <div style={{ textAlign: 'center', marginTop: '2.5rem' }}>
            <Link to="/treatments" className="btn btn--obsidian">
              Explore All 12 Dental Treatments
              <ArrowRight size={16} aria-hidden="true" />
            </Link>
          </div>
        </div>
      </section>

      {/* 4. WHY CHOOSE AJ DENTAL */}
      <section className="section section--obsidian">
        <div className="container">
          <div className="section-header section-header--center" data-reveal>
            <span className="eyebrow eyebrow--light">Excellence in Practice</span>
            <h2>Why Tambaram Families Trust AJ Dental</h2>
            <p className="section-lead">
              Confidence in dental care rests on strict infection control, honest clinical advice,
              and thoughtful patient communication.
            </p>
          </div>

          <div className="grid-3">
            {TRUST_PILLARS.map((item, idx) => {
              const Icon = idx === 0 ? ShieldCheck : idx === 1 ? Stethoscope : MapPin;
              return (
                <article key={item.title} className="editorial-card editorial-card--dark" data-reveal>
                  <div className="editorial-card__icon">
                    <Icon size={22} aria-hidden="true" />
                  </div>
                  <h3 style={{ fontSize: '1.45rem', color: '#F7F3EC' }}>{item.title}</h3>
                  <p className="editorial-card__text">{item.desc}</p>
                </article>
              );
            })}
          </div>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      {/* 5. MANAGING DIRECTOR PROFILE */}
      <section className="section section--ivory">
        <div className="container">
          <div className="split-feature">
            <div className="framed-photo" data-reveal style={{ maxWidth: 480, marginInline: 'auto', width: '100%' }}>
              <img
                src="/assets/images/clinic-dr-mercy-portrait.webp"
                alt="Dr. Mercy Sakthivel, Managing Director and Dental Surgeon at AJ Multispeciality Dental Clinic"
                width="590"
                height="690"
                loading="lazy"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">{CLINIC_INFO.director}</div>
                <div className="framed-photo__caption-sub">{CLINIC_INFO.directorRole}</div>
              </div>
            </div>

            <div data-reveal>
              <span className="eyebrow">Clinic Leadership</span>
              <h2>{CLINIC_INFO.director}</h2>
              <p className="section-lead">
                {CLINIC_INFO.director} leads the clinical philosophy and patient care standards at AJ
                Multispeciality Dental Clinic. Known for her gentle chairside manner, thorough
                diagnostic explanations, and attentive listening, she ensures every patient—from young
                children to seniors needing complex restorations—feels genuinely cared for.
              </p>
              <div className="grid-2" style={{ gap: '0.85rem', marginBlock: '1.6rem 2rem' }}>
                <div style={{ padding: '0.85rem 1rem', borderRadius: 12, background: 'var(--aj-alabaster)', fontWeight: 600, fontSize: '0.88rem' }}>
                  Ethical, Conservative Care
                </div>
                <div style={{ padding: '0.85rem 1rem', borderRadius: 12, background: 'var(--aj-alabaster)', fontWeight: 600, fontSize: '0.88rem' }}>
                  Transparent Clinical Plans
                </div>
                <div style={{ padding: '0.85rem 1rem', borderRadius: 12, background: 'var(--aj-alabaster)', fontWeight: 600, fontSize: '0.88rem' }}>
                  Gentle Pediatric Approach
                </div>
                <div style={{ padding: '0.85rem 1rem', borderRadius: 12, background: 'var(--aj-alabaster)', fontWeight: 600, fontSize: '0.88rem' }}>
                  Modern Digital Diagnostics
                </div>
              </div>
              <Link to="/about" className="btn btn--obsidian">
                Read Clinic Philosophy &amp; Journey
                <ArrowRight size={16} aria-hidden="true" />
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* 6. RIYA'S PEDO CARE INTRODUCTION */}
      <section className="section section--pedo">
        <div className="container">
          <div className="split-feature split-feature--reverse">
            <div className="framed-photo" data-reveal>
              <img
                src="/assets/images/clinic-pedocare-session.webp"
                alt="Dr. Mercy Sakthivel and clinical staff caring warmly for a smiling young patient"
                width="1400"
                height="933"
                loading="lazy"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">Riya&apos;s Pedo Care Wing</div>
                <div className="framed-photo__caption-sub">
                  Warm, Tell-Show-Do dental visits designed for little smiles
                </div>
              </div>
            </div>

            <div data-reveal>
              <span className="eyebrow" style={{ color: 'var(--aj-pedo-accent)' }}>
                <Baby size={14} aria-hidden="true" /> Dedicated Child Dentistry Wing
              </span>
              <h2>Little Smiles Deserve Special Care</h2>
              <p className="section-lead">
                At AJ Multispeciality Dental Clinic, our Riya&apos;s Pedo Care wing transforms early
                dental check-ups into reassuring, positive experiences for infants, toddlers, and teens.
              </p>
              <div className="grid-2" style={{ gap: '1rem', marginBlock: '1.5rem 2rem' }}>
                <div className="editorial-card" style={{ padding: '1.15rem' }}>
                  <h4 style={{ fontSize: '0.96rem' }}>Fear-Free First Visits</h4>
                  <p className="editorial-card__text" style={{ fontSize: '0.85rem' }}>
                    Playful Tell-Show-Do acclimatization that builds trust without childhood anxiety.
                  </p>
                </div>
                <div className="editorial-card" style={{ padding: '1.15rem' }}>
                  <h4 style={{ fontSize: '0.96rem' }}>Preventive Sealants &amp; Fluoride</h4>
                  <p className="editorial-card__text" style={{ fontSize: '0.85rem' }}>
                    Mineral shielding for growing molars against deep grooves and early decay.
                  </p>
                </div>
                <div className="editorial-card" style={{ padding: '1.15rem' }}>
                  <h4 style={{ fontSize: '0.96rem' }}>Oral Habit Guidance</h4>
                  <p className="editorial-card__text" style={{ fontSize: '0.85rem' }}>
                    Supportive correction for thumb-sucking, mouth breathing, and tongue thrusting.
                  </p>
                </div>
                <div className="editorial-card" style={{ padding: '1.15rem' }}>
                  <h4 style={{ fontSize: '0.96rem' }}>Pediatric Restorations</h4>
                  <p className="editorial-card__text" style={{ fontSize: '0.85rem' }}>
                    Biocompatible tooth-colored fillings and crowns tailored for primary teeth.
                  </p>
                </div>
              </div>
              <Link to="/riyas-pedo-care" className="btn btn--primary">
                Explore Riya&apos;s Pedo Care
                <ArrowRight size={16} aria-hidden="true" />
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* 7. VISITING DENTISTS PREVIEW (DEMO / SAMPLE CONTENT) */}
      <section className="section section--ivory">
        <div className="container">
          <div className="section-header" data-reveal>
            <span className="eyebrow">Multispeciality Consultant Panel</span>
            <h2>Visiting Dental Specialists</h2>
            <p className="section-lead">
              Alongside Dr. Mercy Sakthivel, coordinated visiting consultant slots support specialized
              endodontics, orthodontics, periodontics, and prosthodontics.
            </p>
          </div>

          <div className="demo-banner" role="note">
            <Sparkles size={18} style={{ flexShrink: 0, marginTop: 2 }} aria-hidden="true" />
            <div>
              <strong>DEMO / SAMPLE CONTENT NOTICE:</strong> The visiting dentist entries below are
              clearly labeled sample placeholder profiles demonstrating the customizable directory and
              WordPress admin workflow. Replace them with verified practitioner profiles prior to launch.
            </div>
          </div>

          <div className="grid-3">
            {VISITING_DENTISTS_DEMO.slice(0, 3).map((doc) => (
              <article key={doc.id} className="dentist-card" data-reveal>
                <DemoDentistPortrait
                  initials={doc.initials}
                  accentHue={doc.accentHue}
                  name={doc.name}
                />
                <div className="dentist-card__body">
                  <h3 className="dentist-card__name">{doc.name}</h3>
                  <div className="dentist-card__qual">{doc.qualifications}</div>
                  <div className="dentist-card__meta">
                    <span>
                      <strong>Specialty:</strong> {doc.specialization}
                    </span>
                    <span>
                      <strong>Visiting Days:</strong> {doc.visitingDays}
                    </span>
                  </div>
                  <div style={{ marginTop: 'auto', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                    <Link to={`/visiting-dentists/${doc.slug}`} className="link-arrow">
                      View Demo Profile <ArrowRight size={14} aria-hidden="true" />
                    </Link>
                  </div>
                </div>
              </article>
            ))}
          </div>

          <div style={{ marginTop: '2rem' }}>
            <Link to="/visiting-dentists" className="btn btn--outline-light">
              View All Visiting Dentists
              <ArrowRight size={16} aria-hidden="true" />
            </Link>
          </div>
        </div>
      </section>

      {/* 8. CLINIC GALLERY & VERIFIED CLINICAL CASES + PATIENT REVIEWS */}
      <section className="section section--alabaster">
        <div className="container">
          <div className="section-header" data-reveal>
            <span className="eyebrow">Documented Care &amp; Tour</span>
            <h2>Clinic Spaces &amp; Clinical Cases</h2>
            <p className="section-lead">
              Explore our West Tambaram operatories, Riya&apos;s Pedo Care wing, and authorized
              intraoral treatment documentation. Click any frame to inspect closer.
            </p>
          </div>

          <div className="gallery-rail" aria-label="Horizontal clinic and results gallery">
            {galleryPreview.map((item, idx) => (
              <button
                key={item.id}
                type="button"
                className="gallery-tile"
                onClick={() => setLightboxIdx(idx)}
              >
                <div className="gallery-tile__img">
                  <img src={item.image} alt={item.alt} width="403" height="403" loading="lazy" />
                </div>
                <div className="gallery-tile__body">
                  <div className="gallery-tile__cat">{item.category}</div>
                  <div className="gallery-tile__title">{item.title}</div>
                </div>
              </button>
            ))}
          </div>

          <div style={{ marginTop: '1.5rem', marginBottom: '3.4rem' }}>
            <Link to="/gallery" className="link-arrow">
              Open Complete Filterable Gallery &amp; Clinical Documentation <ArrowRight size={15} />
            </Link>
          </div>

          <div className="grid-3">
            {VERIFIED_TESTIMONIALS.map((t, i) => (
              <blockquote
                key={i}
                className="editorial-card"
                style={{ margin: 0, display: 'flex', flexDirection: 'column', justifyContent: 'space-between' }}
                data-reveal
              >
                <p style={{ fontSize: '0.96rem', color: 'var(--aj-ink-secondary)', fontStyle: 'italic', marginBottom: '1.15rem' }}>
                  &ldquo;{t.quote}&rdquo;
                </p>
                <footer>
                  <div style={{ fontWeight: 700, fontSize: '0.9rem' }}>{t.author}</div>
                  <div style={{ fontSize: '0.78rem', color: 'var(--aj-champagne-text)' }}>{t.context}</div>
                </footer>
              </blockquote>
            ))}
          </div>
        </div>
      </section>

      {/* 9. DENTAL TOURISM HIGHLIGHT */}
      <section className="section section--obsidian">
        <div className="container">
          <div className="split-feature">
            <div data-reveal>
              <span className="eyebrow eyebrow--light">
                <Globe2 size={14} aria-hidden="true" /> International Healthcare Desk
              </span>
              <h2>World-Class Dental Care. A Warm Welcome to Chennai.</h2>
              <p className="section-lead">
                Visiting Chennai from abroad? Connect remotely with Dr. Mercy Sakthivel to discuss
                your dental history, review tentative options, and plan coordinated appointments just
                15–20 minutes from Chennai International Airport (MAA).
              </p>
              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.85rem', marginTop: '1.8rem' }}>
                <Link to="/dental-tourism" className="btn btn--primary">
                  Explore 5-Step Journey
                  <ArrowRight size={16} aria-hidden="true" />
                </Link>
                <a
                  href={buildWhatsAppUrl(
                    'Hello AJ Dental, I am inquiring from overseas regarding dental treatment in Chennai.'
                  )}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--whatsapp"
                >
                  <MessageCircle size={16} aria-hidden="true" />
                  WhatsApp Coordinator
                </a>
              </div>
            </div>

            <div className="grid-2" style={{ gap: '0.95rem' }} data-reveal>
              {[
                { num: '01', title: 'Remote Enquiry', text: 'Share concerns & proposed visit dates' },
                { num: '02', title: 'Clinical Review', text: 'Preliminary path reviewed by Dr. Mercy' },
                { num: '03', title: 'Video Consultation', text: 'Clarify steps prior to travel plans' },
                { num: '04–05', title: 'Care & Follow-Up', text: 'Sterile visits & post-departure notes' },
              ].map((step) => (
                <div key={step.num} className="editorial-card editorial-card--dark" style={{ padding: '1.25rem' }}>
                  <div style={{ fontFamily: 'var(--font-mono)', fontSize: '0.74rem', color: 'var(--aj-champagne-light)' }}>
                    STEP {step.num}
                  </div>
                  <h3 style={{ fontSize: '1.3rem', color: '#F7F3EC', marginTop: 4 }}>{step.title}</h3>
                  <p style={{ fontSize: '0.84rem', color: 'var(--aj-ivory-muted)', marginTop: 6, marginBottom: 0 }}>
                    {step.text}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      {/* 10. FAQS + LOCATION & APPOINTMENT CTA */}
      <section className="section section--ivory">
        <div className="container">
          <div className="grid-2" style={{ alignItems: 'start' }}>
            <div data-reveal>
              <span className="eyebrow">Patient Clarity</span>
              <h2>Frequently Asked Questions</h2>
              <p className="section-lead" style={{ marginBottom: '1.6rem' }}>
                Responsible, straightforward answers to help you prepare for your consultation.
              </p>
              <FaqAccordion items={GENERAL_FAQS.slice(0, 5)} />
              <div style={{ marginTop: '1.35rem' }}>
                <Link to="/faq" className="link-arrow">
                  View All Clinic FAQs <ArrowRight size={15} aria-hidden="true" />
                </Link>
              </div>
            </div>

            <div className="form-card" data-reveal>
              <span className="eyebrow">Visit West Tambaram</span>
              <h2 style={{ fontSize: 'clamp(1.75rem, 2.5vw, 2.25rem)', marginBottom: '0.8rem' }}>
                Your Journey to a Healthier Smile Starts Here
              </h2>
              <p style={{ color: 'var(--aj-ink-secondary)', marginBottom: '1.35rem' }}>
                {CLINIC_INFO.address}
              </p>

              <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem', marginBottom: '1.6rem' }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: '0.65rem', fontSize: '0.94rem' }}>
                  <Phone size={17} color="var(--aj-champagne-text)" aria-hidden="true" />
                  <span>
                    <a href={CLINIC_INFO.primaryPhoneHref} style={{ fontWeight: 600 }}>
                      {CLINIC_INFO.primaryPhone}
                    </a>{' '}
                    / <a href={CLINIC_INFO.secondaryPhoneHref}>{CLINIC_INFO.secondaryPhone}</a>
                  </span>
                </div>
                <div style={{ display: 'flex', alignItems: 'center', gap: '0.65rem', fontSize: '0.94rem' }}>
                  <Clock size={17} color="var(--aj-champagne-text)" aria-hidden="true" />
                  <span>
                    {CLINIC_INFO.hours.summary} • {CLINIC_INFO.hours.sunday}
                  </span>
                </div>
              </div>

              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.75rem' }}>
                <button type="button" className="btn btn--primary" onClick={() => openBooking()}>
                  Book Appointment Request
                </button>
                <a
                  href={CLINIC_INFO.mapsDirectionsUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--outline-light"
                >
                  Get Directions
                </a>
                <Link to="/contact" className="btn btn--obsidian">
                  Contact &amp; Map Page
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <LightboxModal
        items={galleryPreview}
        index={lightboxIdx}
        onClose={() => setLightboxIdx(-1)}
        onNavigate={setLightboxIdx}
      />
    </div>
  );
}
