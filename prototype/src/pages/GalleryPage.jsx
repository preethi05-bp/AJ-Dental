import { useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { Expand, ShieldCheck } from 'lucide-react';
import { GALLERY_CATEGORIES, GALLERY_ITEMS } from '../data/galleryData';
import { SmileDivider } from '../components/SmileDivider';
import { LightboxModal } from '../components/LightboxModal';
import { SeoMeta } from '../components/SeoMeta';
import { useRevealMotion } from '../hooks/useRevealMotion';

export function GalleryPage() {
  const pageRef = useRef(null);
  const [category, setCategory] = useState('All');
  const [lightboxIdx, setLightboxIdx] = useState(-1);

  useRevealMotion(pageRef, category);

  const visibleItems =
    category === 'All'
      ? GALLERY_ITEMS
      : GALLERY_ITEMS.filter((i) => i.category === category);

  return (
    <div ref={pageRef}>
      <SeoMeta
        title="Clinic Gallery & Clinical Documentation | AJ Multispeciality Dental Clinic"
        description="Tour our West Tambaram dental operatories, Riya's Pedo Care lounge, team, and authorized clinical dental results."
        canonicalPath="/gallery"
      />

      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs" aria-label="Breadcrumb">
            <Link to="/">Home</Link>
            <span aria-hidden="true">/</span>
            <span>Gallery</span>
          </nav>
          <span className="eyebrow eyebrow--light">Clinic Tour &amp; Case Records</span>
          <h1 className="page-hero__title">Gallery &amp; Clinical Documentation</h1>
          <p className="page-hero__lead">
            Explore our authentic clinic rooms, child-friendly Riya&apos;s Pedo Care bay, clinical
            team, and authorized intraoral before-and-after documentation.
          </p>
        </div>
      </section>

      <SmileDivider fill="#FAF7F2" />

      <section className="section section--ivory">
        <div className="container">
          <div className="filter-bar" role="tablist" aria-label="Filter gallery items">
            {GALLERY_CATEGORIES.map((cat) => (
              <button
                key={cat}
                type="button"
                role="tab"
                aria-selected={category === cat}
                className={`filter-pill ${category === cat ? 'filter-pill--active' : ''}`}
                onClick={() => setCategory(cat)}
              >
                {cat}
              </button>
            ))}
          </div>

          <div
            style={{
              display: 'flex',
              alignItems: 'flex-start',
              gap: '0.65rem',
              padding: '0.9rem 1.15rem',
              borderRadius: 12,
              background: 'var(--aj-clinical-mist)',
              color: 'var(--aj-clinical-blue)',
              fontSize: '0.86rem',
              marginBottom: '2rem',
            }}
          >
            <ShieldCheck size={18} style={{ flexShrink: 0, marginTop: 2 }} aria-hidden="true" />
            <span>
              <strong>Ethical Documentation Policy:</strong> Clinical intraoral cases shown reflect real
              patient treatments with consent and no unverified digital retouching. Individual biological
              healing and outcomes vary by clinical condition.
            </span>
          </div>

          <div className="grid-3">
            {visibleItems.map((item, idx) => (
              <button
                key={item.id}
                type="button"
                className="gallery-tile"
                onClick={() => setLightboxIdx(idx)}
                data-reveal
                style={{ cursor: 'pointer' }}
              >
                <div className="gallery-tile__img" style={{ position: 'relative' }}>
                  <img src={item.image} alt={item.alt} width="403" height="403" loading="lazy" />
                  <span
                    style={{
                      position: 'absolute',
                      right: 10,
                      bottom: 10,
                      width: 34,
                      height: 34,
                      borderRadius: '50%',
                      background: 'rgba(19,24,28,0.78)',
                      color: '#E2C799',
                      display: 'grid',
                      placeItems: 'center',
                    }}
                    aria-hidden="true"
                  >
                    <Expand size={15} />
                  </span>
                </div>
                <div className="gallery-tile__body">
                  <div className="gallery-tile__cat">{item.category}</div>
                  <div className="gallery-tile__title">{item.title}</div>
                  <p style={{ fontSize: '0.83rem', color: 'var(--aj-ink-secondary)', marginTop: 4, marginBottom: 0 }}>
                    {item.caption}
                  </p>
                </div>
              </button>
            ))}
          </div>
        </div>
      </section>

      <LightboxModal
        items={visibleItems}
        index={lightboxIdx}
        onClose={() => setLightboxIdx(-1)}
        onNavigate={setLightboxIdx}
      />
    </div>
  );
}
