export function SmileDivider({ fill = '#FAF7F2' }) {
  return (
    <div className="smile-divider" aria-hidden="true">
      <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path
          d="M0,0 C380,44 1060,44 1440,0 L1440,44 L0,44 Z"
          fill={fill}
        />
      </svg>
    </div>
  );
}
