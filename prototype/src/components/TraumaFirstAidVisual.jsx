export function TraumaFirstAidVisual() {
  const steps = [
    { num: '01', title: 'Hold Crown Only', detail: 'Never touch or scrub the root surface.' },
    { num: '02', title: 'Gentle Rinse', detail: 'Rinse briefly in cold milk or clean saline.' },
    { num: '03', title: 'Keep Moist in Milk', detail: 'Store submerged in cold milk or socket.' },
    { num: '04', title: 'Reach Immediately', detail: 'Call +91 99766 75353 & arrive promptly.' },
  ];

  return (
    <div
      style={{
        borderRadius: 20,
        background: 'linear-gradient(145deg, #14191D 0%, #1C2B32 100%)',
        color: '#F7F3EC',
        padding: '1.75rem',
        border: '1px solid rgba(226,199,153,0.28)',
      }}
    >
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1.1rem', flexWrap: 'wrap', gap: '0.5rem' }}>
        <span style={{ fontFamily: 'var(--font-mono)', fontSize: '0.72rem', letterSpacing: '0.12em', color: '#E2C799' }}>
          EMERGENCY AVULSION PROTOCOL
        </span>
        <span style={{ fontSize: '0.75rem', padding: '0.2rem 0.65rem', borderRadius: 99, background: 'rgba(217,104,76,0.2)', color: '#FFB09B' }}>
          Time-Sensitive Care
        </span>
      </div>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(2, minmax(0, 1fr))', gap: '0.85rem' }}>
        {steps.map((s) => (
          <div
            key={s.num}
            style={{
              padding: '0.95rem',
              borderRadius: 12,
              background: 'rgba(255,255,255,0.04)',
              border: '1px solid rgba(255,255,255,0.1)',
            }}
          >
            <div style={{ fontFamily: 'var(--font-mono)', fontSize: '0.72rem', color: '#E2C799' }}>{s.num}</div>
            <div style={{ fontWeight: 600, fontSize: '0.95rem', marginTop: 2 }}>{s.title}</div>
            <div style={{ fontSize: '0.8rem', color: '#B9C2C7', marginTop: 4 }}>{s.detail}</div>
          </div>
        ))}
      </div>
    </div>
  );
}
