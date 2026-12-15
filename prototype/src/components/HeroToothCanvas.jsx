import { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Rotate3D } from 'lucide-react';
import { ANATOMY_REGIONS, createTooth3DScene, isWebGLAvailable } from '../engine/tooth3d-engine';
import { useBooking } from '../context/BookingContext';

function InteractiveToothSvgFallback({ activeId, onSelect }) {
  const activeStyle = (id) => ({
    opacity: activeId === id ? 1 : 0.68,
    filter: activeId === id ? 'drop-shadow(0 0 10px rgba(226,199,153,0.75))' : 'none',
    cursor: 'pointer',
    transition: 'all 220ms ease',
  });

  return (
    <div className="tooth-svg-fallback">
      <svg
        viewBox="0 0 280 320"
        width="250"
        height="290"
        role="img"
        aria-label="Interactive anatomical molar cross-section diagram"
      >
        <defs>
          <linearGradient id="svgEnamel" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stopColor="#FCF8F0" />
            <stop offset="100%" stopColor="#DDD5C6" />
          </linearGradient>
          <linearGradient id="svgDentin" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stopColor="#EAC98D" />
            <stop offset="100%" stopColor="#C99C54" />
          </linearGradient>
        </defs>

        {/* Roots */}
        <g style={activeStyle('roots')} onClick={() => onSelect('roots')}>
          <path
            d="M84 152 C74 198, 66 254, 78 286 C86 300, 99 286, 108 242 C115 212, 125 188, 140 184 C155 188, 165 212, 172 242 C181 286, 194 300, 202 286 C214 254, 206 198, 196 152 Z"
            fill="#DED1BA"
            stroke="#C7A36B"
            strokeWidth={activeId === 'roots' ? 2.5 : 1.2}
          />
        </g>

        {/* Outer Enamel Crown */}
        <g style={activeStyle('enamel')} onClick={() => onSelect('enamel')}>
          <path
            d="M60 112 C56 62, 86 38, 114 44 C128 47, 134 54, 140 54 C146 54, 152 47, 166 44 C194 38, 224 62, 220 112 C216 142, 205 154, 196 158 L84 158 C75 154, 64 142, 60 112 Z"
            fill="url(#svgEnamel)"
            stroke="#DFC394"
            strokeWidth={activeId === 'enamel' ? 2.8 : 1.4}
          />
        </g>

        {/* Dentin Core */}
        <g style={activeStyle('dentin')} onClick={() => onSelect('dentin')}>
          <path
            d="M78 114 C75 76, 98 58, 118 63 C130 66, 135 70, 140 70 C145 70, 150 66, 162 63 C182 58, 205 76, 202 114 C199 138, 190 150, 182 154 L98 154 C90 150, 81 138, 78 114 Z"
            fill="url(#svgDentin)"
            stroke="#F4D7A3"
            strokeWidth={activeId === 'dentin' ? 2.5 : 1}
          />
        </g>

        {/* Pulp Chamber */}
        <g style={activeStyle('pulp')} onClick={() => onSelect('pulp')}>
          <path
            d="M110 120 C108 98, 118 82, 126 92 C131 98, 135 102, 140 102 C145 102, 149 98, 154 92 C162 82, 172 98, 170 120 C168 136, 158 148, 140 148 C122 148, 112 136, 110 120 Z"
            fill="#DF6B67"
            stroke="#FFA39F"
            strokeWidth={activeId === 'pulp' ? 2.4 : 1}
          />
        </g>

        {/* Nerves */}
        <g style={activeStyle('nerves')} onClick={() => onSelect('nerves')}>
          <path
            d="M126 138 C115 178, 96 226, 86 276 M154 138 C165 178, 184 226, 194 276"
            fill="none"
            stroke="#FFB36C"
            strokeWidth={activeId === 'nerves' ? 4.2 : 2.8}
            strokeLinecap="round"
          />
        </g>
      </svg>
    </div>
  );
}

export function HeroToothCanvas({ scrollProgress = 0 }) {
  const { calmMode } = useBooking();
  const containerRef = useRef(null);
  const sceneRef = useRef(null);

  const [activeId, setActiveId] = useState('enamel');
  const [hoveredId, setHoveredId] = useState(null);
  const [useFallback, setUseFallback] = useState(() => !isWebGLAvailable());
  const [ready, setReady] = useState(false);

  const activeRegion =
    ANATOMY_REGIONS.find((r) => r.id === activeId) || ANATOMY_REGIONS[0];

  useEffect(() => {
    if (useFallback || !containerRef.current) return undefined;

    let instance = null;
    try {
      instance = createTooth3DScene(containerRef.current, {
        initialRegion: activeId,
        isReducedMotion: calmMode,
        onSelectRegion: (id) => setActiveId(id),
        onHoverRegion: (id) => setHoveredId(id),
        onReady: () => setReady(true),
      });
      sceneRef.current = instance;
    } catch {
      setUseFallback(true);
    }

    return () => {
      if (instance) instance.dispose();
      sceneRef.current = null;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [useFallback]);

  useEffect(() => {
    if (sceneRef.current) sceneRef.current.setReducedMotion(calmMode);
  }, [calmMode]);

  useEffect(() => {
    if (sceneRef.current) sceneRef.current.setScrollProgress(scrollProgress);
  }, [scrollProgress]);

  const handleSelect = (id) => {
    setActiveId(id);
    if (sceneRef.current) sceneRef.current.selectRegion(id);
  };

  return (
    <div className="tooth-explorer" aria-label="Interactive 3D Dental Anatomy Explorer">
      <div className="tooth-explorer__topbar">
        <span className="tooth-explorer__label">
          <Rotate3D size={14} style={{ display: 'inline', verticalAlign: '-2px', marginRight: 6 }} />
          Interactive Molar Anatomy
        </span>
        <span className="tooth-explorer__hint">
          {useFallback
            ? 'Select a layer below or tap diagram'
            : hoveredId
            ? `Inspect: ${hoveredId.toUpperCase()}`
            : 'Drag to rotate • Click any tissue layer'}
        </span>
      </div>

      <div className="tooth-viewport" ref={containerRef}>
        {(!ready || useFallback) && (
          <InteractiveToothSvgFallback activeId={activeId} onSelect={handleSelect} />
        )}
      </div>

      <div className="tooth-layer-tabs" role="tablist" aria-label="Tooth anatomical regions">
        {ANATOMY_REGIONS.map((region) => {
          const isActive = region.id === activeId;
          return (
            <button
              key={region.id}
              type="button"
              role="tab"
              aria-selected={isActive}
              className={`tooth-layer-btn ${isActive ? 'tooth-layer-btn--active' : ''}`}
              onClick={() => handleSelect(region.id)}
            >
              <span className="tooth-layer-btn__num">{region.index}</span>
              <span>{region.name}</span>
            </button>
          );
        })}
      </div>

      <div className="tooth-info-card" aria-live="polite">
        <div className="tooth-info-card__head">
          <h3 className="tooth-info-card__title">
            {activeRegion.index}. {activeRegion.name}
          </h3>
          <span className="tooth-info-card__tag">{activeRegion.subtitle}</span>
        </div>
        <p className="tooth-info-card__desc">{activeRegion.description}</p>
        <Link
          to={`/treatments/${activeRegion.treatmentSlug}`}
          className="tooth-info-card__link"
        >
          {activeRegion.treatmentLabel}
          <ArrowRight size={14} />
        </Link>
      </div>
    </div>
  );
}
