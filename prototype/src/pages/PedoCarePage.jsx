import { useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { Baby, HeartHandshake, MessageCircle, ShieldCheck, Smile } from 'lucide-react';
import { CLINIC_INFO, buildWhatsAppUrl } from '../data/clinicData';
import { useBooking } from '../context/BookingContext';
import { SmileDivider } from '../components/SmileDivider';
import { FaqAccordion } from '../components/FaqAccordion';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

const TELL_SHOW_DO = [
  {
    step: '01 • Tell',
    title: 'Child-Friendly Metaphors',
    desc: 'We explain every instrument warmly—introducing mirrors as tiny "tooth counters" and water sprays as a gentle "tooth shower" so unfamiliar tools feel friendly.',
  },
  {
    step: '02 • Show',
    title: 'Gentle Hands-On Preview',
    desc: 'Your child sees and feels harmless air or water softly on their fingertip or thumbnail before anything approaches their teeth.',
  },
  {
    step: '03 • Do',
    title: 'Calm, Unhurried Care',
    desc: 'We begin treatment only once your child smiles and feels secure, celebrating milestones with encouragement and positive reinforcement.',
  },
];

const PEDO_FAQS = [
  {
    q: 'When should my child first visit a pediatric dentist?',
    a: 'An initial check-up around age 1 or within 6 months of the first baby tooth erupting is ideal. Early "happy visits" help children grow comfortable with dental check-ups naturally.',
  },
  {
    q: 'Are primary baby teeth really important if they fall out later?',
    a: 'Yes. Milk teeth enable clear speech development, balanced nutrition during critical growth years, and hold exact space guiding permanent adult teeth into healthy alignment.',
  },
  {
    q: 'How can parents help a child who feels nervous about dental visits?',
    a: 'Speak positively about "counting teeth" beforehand without using words like "hurt" or "shot." At Riya\'s Pedo Care, we start at your child\'s pace using Tell-Show-Do orientation.',
  },
  {
    q: 'How often should growing children have dental check-ups?',
    a: 'Routine preventive visits every 6 months allow timely sealant checks, fluoride support, and monitoring of jaw growth and emerging adult teeth.',
  },
];

export function PedoCarePage() {
  const { openBooking } = useBooking();
  const pageRef = useRef(null);
  const [tsdIndex, setTsdIndex] = useState(0);

  useRevealMotion(pageRef, 'pedo');

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Riya's Pedo Care | Child Dental Care in West Tambaram, Chennai"
        description="Gentle, fear-free pediatric dentistry at Riya's Pedo Care inside AJ Multispeciality Dental Clinic, West Tambaram: Tell-Show-Do visits, pit sealants, fluoride, and oral habit guidance."
        canonicalPath="/riyas-pedo-care"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>Riya&apos;s Pedo Care</span>
          </nav>

          <div className="split-feature">
            <div>
              <span className="eyebrow eyebrow--light">
                <Baby size={14} aria-hidden="true" /> AJ Multispeciality Pediatric Wing
              </span>
              <h1 className="page-hero__title">Little Smiles Deserve Special Care</h1>
              <p className="page-hero__lead">
                Welcome to <strong>Riya&apos;s Pedo Care</strong>, our dedicated child-friendly dental
                sanctuary in West Tambaram, Chennai—making every child&apos;s visit comforting,
                positive, and fear-free.
              </p>

              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.85rem', marginTop: '1.75rem' }}>
                <button
                  type="button"
                  className="btn btn--primary"
                  onClick={() => openBooking("Riya's Pedo Care (Child Dentistry)")}
                >
                  Book a Child-Friendly Visit
                </button>
                <a
                  href={buildWhatsAppUrl("Hello AJ Dental, I would like to book a child visit at Riya's Pedo Care.")}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn btn--whatsapp"
                >
                  <MessageCircle size={16} aria-hidden="true" />
                  WhatsApp Reception
                </a>
              </div>
            </div>

            <div className="framed-photo" style={{ aspectRatio: '16 / 10' }}>
              <img
                src="/assets/images/clinic-pedocare-lounge.webp"
                alt="Hand-painted Great Smile Begins Here mural inside Riya's Pedo Care lounge"
                width="1000"
                height="667"
              />
              <div className="framed-photo__caption">
                <div className="framed-photo__caption-title">Riya&apos;s Pedo Care Bay</div>
                <div className="framed-photo__caption-sub">West Tambaram, Chennai</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <SmileDivider fill="#FCF4E9" />

      {/* Tell-Show-Do Interactive Approach */}
      <section className="section section--pedo">
        <div className="container">
          <div className="section-header section-header--center" data-reveal>
            <span className="eyebrow" style={{ color: 'var(--aj-pedo-accent)' }}>
              Our Pediatric Approach
            </span>
            <h2>The Gentle &ldquo;Tell-Show-Do&rdquo; Method</h2>
            <p className="section-lead">
              Child anatomy and comfort needs differ from adults. A single rushed experience can
              cause lifelong anxiety—our calm step-by-step communication builds lasting confidence.
            </p>
          </div>

          <div className="filter-bar" style={{ justifyContent: 'center' }} role="tablist" aria-label="Tell-Show-Do stages">
            {TELL_SHOW_DO.map((item, idx) => (
              <button
                key={item.step}
                type="button"
                role="tab"
                aria-selected={tsdIndex === idx}
                className={`filter-pill ${tsdIndex === idx ? 'filter-pill--active' : ''}`}
                onClick={() => setTsdIndex(idx)}
              >
                {item.step}
              </button>
            ))}
          </div>

          <div className="grid-3" data-reveal>
            {TELL_SHOW_DO.map((item, idx) => (
              <article
                key={item.step}
                className="editorial-card"
                onClick={() => setTsdIndex(idx)}
                style={{
                  cursor: 'pointer',
                  borderColor: tsdIndex === idx ? 'var(--aj-pedo-accent)' : 'var(--aj-border)',
                  boxShadow: tsdIndex === idx ? 'var(--shadow-card)' : 'var(--shadow-subtle)',
                }}
              >
                <span style={{ fontFamily: 'var(--font-mono)', fontSize: '0.74rem', color: 'var(--aj-pedo-accent)', fontWeight: 700 }}>
                  {item.step}
                </span>
                <h3 style={{ fontSize: '1.45rem', marginTop: 6 }}>{item.title}</h3>
                <p className="editorial-card__text">{item.desc}</p>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* Core Pediatric Services */}
      <section className="section section--ivory">
        <div className="container">
          <div className="section-header" data-reveal>
            <span className="eyebrow">Preventive &amp; Restorative Care</span>
            <h2>Comprehensive Child Dental Services</h2>
          </div>

          <div className="grid-2">
            <article className="editorial-card" data-reveal>
              <div className="editorial-card__icon" style={{ background: 'var(--aj-pedo-soft)', color: 'var(--aj-pedo-accent)' }}>
                <ShieldCheck size={22} aria-hidden="true" />
              </div>
              <h3>Preventive Sealants &amp; Fluoride Therapy</h3>
              <p className="editorial-card__text">
                Deep chewing grooves in newly erupted permanent molars trap food easily. Thin
                tooth-colored pit and fissure sealants seal out bacteria painlessly without drilling,
                while topical mineral fluoride strengthens developing enamel against early cavities.
              </p>
            </article>

            <article className="editorial-card" data-reveal>
              <div className="editorial-card__icon" style={{ background: 'var(--aj-pedo-soft)', color: 'var(--aj-pedo-accent)' }}>
                <Smile size={22} aria-hidden="true" />
              </div>
              <h3>Oral Habit Correction</h3>
              <p className="editorial-card__text">
                <strong>Thumb-Sucking &amp; Tongue-Thrusting Guidance:</strong> Gentle counseling,
                positive motivation, and habit-breaking appliances (where clinically appropriate) help
                prevent prolonged thumb-sucking, mouth breathing, and tongue-thrusting from altering
                upper jaw arch shape and speech alignment.
              </p>
            </article>

            <article className="editorial-card" data-reveal>
              <div className="editorial-card__icon" style={{ background: 'var(--aj-pedo-soft)', color: 'var(--aj-pedo-accent)' }}>
                <Baby size={22} aria-hidden="true" />
              </div>
              <h3>Child-Friendly Fillings &amp; Crowns</h3>
              <p className="editorial-card__text">
                When milk teeth develop cavities, biocompatible tooth-colored composite/GIC fillings,
                pediatric pulpotomy, and stainless-steel or aesthetic zirconia baby crowns preserve
                chewing comfort and protect underlying permanent tooth buds until natural shedding.
              </p>
            </article>

            <article className="editorial-card" data-reveal>
              <div className="editorial-card__icon" style={{ background: 'var(--aj-pedo-soft)', color: 'var(--aj-pedo-accent)' }}>
                <HeartHandshake size={22} aria-hidden="true" />
              </div>
              <h3>Parent Partnership &amp; Hygiene Coaching</h3>
              <p className="editorial-card__text">
                Parents are partners in lifelong oral health. During every appointment we share
                age-calibrated brushing techniques, toothpaste pea/smear guidance, bottle-feeding tips,
                and tooth-friendly snack habits suited to your family&apos;s daily routine.
              </p>
            </article>
          </div>
        </div>
      </section>

      {/* Calming Presence Split + FAQs */}
      <section className="section section--alabaster">
        <div className="container">
          <div className="split-feature" style={{ marginBottom: '3.5rem' }}>
            <div className="framed-photo" data-reveal>
              <img
                src="/assets/images/clinic-pedocare-session.webp"
                alt="Dr. Mercy Sakthivel and nurse examining a joyful child patient in the pediatric dental chair"
                width="1400"
                height="933"
                loading="lazy"
              />
            </div>

            <div data-reveal>
              <span className="eyebrow">Compassionate Guidance</span>
              <h2>A Calming Presence for Your Little One</h2>
              <p className="section-lead">
                Children respond to warmth, calm energy, and unhurried patience. {CLINIC_INFO.director}{' '}
                brings a reassuring chairside presence that turns anxious first visits into proud
                achievements.
              </p>
              <p style={{ color: 'var(--aj-ink-secondary)', marginTop: '1rem' }}>
                Rather than rushing into procedures, first visits often begin as exploratory &ldquo;happy
                visits&rdquo;—riding the dental chair gently, counting teeth together in a hand mirror,
                and leaving with smiles rather than fear.
              </p>
              <div style={{ marginTop: '1.6rem', display: 'flex', flexWrap: 'wrap', gap: '0.8rem' }}>
                <button
                  type="button"
                  className="btn btn--primary"
                  onClick={() => openBooking("Riya's Pedo Care (Child Dentistry)")}
                >
                  Schedule Your Child&apos;s Visit
                </button>
                <a href={CLINIC_INFO.primaryPhoneHref} className="btn btn--outline-light">
                  Call {CLINIC_INFO.primaryPhone}
                </a>
              </div>
            </div>
          </div>

          <div className="container--narrow" style={{ paddingInline: 0 }}>
            <div className="section-header section-header--center" data-reveal>
              <span className="eyebrow">Parent Guide</span>
              <h2>Pediatric Dentistry FAQs</h2>
            </div>
            <FaqAccordion items={PEDO_FAQS} />
          </div>
        </div>
      </section>
    </div>
  );
}
