import { useEffect } from 'react';
import { X } from 'lucide-react';
import { useBooking } from '../context/BookingContext';
import { EnquiryForm } from './EnquiryForm';

export function AppointmentModal() {
  const { modalOpen, closeBooking, preselectedTreatment, preselectedNotes, submittedEntries } =
    useBooking();

  useEffect(() => {
    if (!modalOpen) return undefined;
    const onKey = (e) => {
      if (e.key === 'Escape') closeBooking();
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [modalOpen, closeBooking]);

  if (!modalOpen) return null;

  return (
    <div
      className="modal-backdrop"
      role="dialog"
      aria-modal="true"
      aria-labelledby="aj-modal-title"
      onClick={(e) => {
        if (e.target === e.currentTarget) closeBooking();
      }}
    >
      <div className="modal-panel">
        <button
          type="button"
          className="modal-close"
          aria-label="Close appointment booking modal"
          onClick={closeBooking}
        >
          <X size={18} />
        </button>

        <span className="eyebrow">West Tambaram Reception</span>
        <h2 id="aj-modal-title" style={{ marginBottom: '0.45rem' }}>
          Schedule Your Visit
        </h2>
        <p style={{ color: 'var(--aj-ink-secondary)', marginBottom: '1.35rem', fontSize: '0.94rem' }}>
          Request a morning (9:00 AM – 1:30 PM) or evening (4:30 PM – 9:00 PM) consultation slot. Our reception
          team will confirm your visit shortly.
        </p>

        <EnquiryForm
          mode="appointment"
          defaultTreatment={preselectedTreatment}
          defaultNotes={preselectedNotes}
        />

        {submittedEntries.length > 0 && (
          <details style={{ marginTop: '1.35rem', borderTop: '1px solid var(--aj-border)', paddingTop: '0.9rem' }}>
            <summary style={{ cursor: 'pointer', fontSize: '0.84rem', fontWeight: 600, color: 'var(--aj-clinical-blue)' }}>
              Recent Prototype Requests Log ({submittedEntries.length})
            </summary>
            <ul style={{ listStyle: 'none', padding: 0, margin: '0.75rem 0 0', display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
              {submittedEntries.slice(0, 4).map((item) => (
                <li
                  key={item.id}
                  style={{
                    fontSize: '0.8rem',
                    padding: '0.6rem 0.8rem',
                    borderRadius: 8,
                    background: 'var(--aj-ivory)',
                    border: '1px solid var(--aj-border)',
                  }}
                >
                  <strong>{item.refCode}</strong> — {item.fullName} ({item.treatment}) • <em>{item.status}</em>
                </li>
              ))}
            </ul>
          </details>
        )}
      </div>
    </div>
  );
}
