export function DemoDentistPortrait({ initials = 'DR', accentHue = '#235c6d', name = 'Sample Dentist' }) {
  return (
    <div className="dentist-card__portrait" role="img" aria-label={`Placeholder clinical badge for ${name} (Demo Sample Profile)`}>
      <span className="demo-badge dentist-card__demo-corner">DEMO / SAMPLE</span>
      <svg width="118" height="118" viewBox="0 0 120 120" fill="none" aria-hidden="true">
        <circle cx="60" cy="60" r="56" fill="#FFFFFF" stroke={accentHue} strokeOpacity="0.28" strokeWidth="1.5" />
        <circle cx="60" cy="46" r="18" fill={accentHue} fillOpacity="0.14" stroke={accentHue} strokeWidth="1.6" />
        <path
          d="M28 96 C32 76, 46 68, 60 68 C74 68, 88 76, 92 96"
          fill={accentHue}
          fillOpacity="0.1"
          stroke={accentHue}
          strokeWidth="1.6"
          strokeLinecap="round"
        />
        <text
          x="60"
          y="52"
          textAnchor="middle"
          fill={accentHue}
          fontFamily="Cormorant Garamond, Georgia, serif"
          fontSize="16"
          fontWeight="600"
        >
          {initials}
        </text>
      </svg>
    </div>
  );
}
