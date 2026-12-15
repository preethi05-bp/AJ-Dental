import { useEffect } from 'react';
import { ChevronLeft, ChevronRight, X } from 'lucide-react';

export function LightboxModal({ items = [], index = -1, onClose, onNavigate }) {
  useEffect(() => {
    if (index < 0) return undefined;
    const onKey = (e) => {
      if (e.key === 'Escape') onClose();
      if (e.key === 'ArrowRight') onNavigate((index + 1) % items.length);
      if (e.key === 'ArrowLeft') onNavigate((index - 1 + items.length) % items.length);
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [index, items.length, onClose, onNavigate]);

  if (index < 0 || !items[index]) return null;
  const item = items[index];

  return (
    <div
      className="modal-backdrop"
      role="dialog"
      aria-modal="true"
      aria-label={`Image preview: ${item.title}`}
      onClick={(e) => {
        if (e.target === e.currentTarget) onClose();
      }}
    >
      <div
        className="modal-panel"
        style={{ width: 'min(100%, 820px)', padding: '1.35rem', background: '#14191D', color: '#F7F3EC', borderColor: 'rgba(226,199,153,0.28)' }}
      >
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '0.9rem' }}>
          <div>
            <span style={{ fontSize: '0.72rem', textTransform: 'uppercase', letterSpacing: '0.1em', color: '#E2C799' }}>
              {item.category} • {index + 1} / {items.length}
            </span>
            <h3 style={{ color: '#F7F3EC', fontSize: '1.45rem' }}>{item.title}</h3>
          </div>
          <button
            type="button"
            aria-label="Close lightbox"
            onClick={onClose}
            style={{
              width: 40,
              height: 40,
              borderRadius: '50%',
              border: '1px solid rgba(255,255,255,0.2)',
              background: 'rgba(255,255,255,0.08)',
              color: '#F7F3EC',
              display: 'grid',
              placeItems: 'center',
            }}
          >
            <X size={18} />
          </button>
        </div>

        <div style={{ borderRadius: 14, overflow: 'hidden', background: '#0B0E11', maxHeight: '62vh', display: 'grid', placeItems: 'center' }}>
          <img src={item.image} alt={item.alt} style={{ maxHeight: '62vh', width: 'auto', objectFit: 'contain' }} />
        </div>

        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: '1rem', marginTop: '1rem', flexWrap: 'wrap' }}>
          <p style={{ fontSize: '0.88rem', color: 'var(--aj-ivory-secondary)', margin: 0 }}>{item.caption}</p>
          <div style={{ display: 'flex', gap: '0.5rem' }}>
            <button
              type="button"
              className="btn btn--outline-dark btn--sm"
              onClick={() => onNavigate((index - 1 + items.length) % items.length)}
              aria-label="Previous image"
            >
              <ChevronLeft size={16} /> Prev
            </button>
            <button
              type="button"
              className="btn btn--outline-dark btn--sm"
              onClick={() => onNavigate((index + 1) % items.length)}
              aria-label="Next image"
            >
              Next <ChevronRight size={16} />
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
