import { createContext, useContext, useEffect, useState } from 'react';

const BookingContext = createContext(null);

export function BookingProvider({ children }) {
  const [modalOpen, setModalOpen] = useState(false);
  const [preselectedTreatment, setPreselectedTreatment] = useState('General Dental Checkup');
  const [preselectedNotes, setPreselectedNotes] = useState('');
  const [submittedEntries, setSubmittedEntries] = useState(() => {
    try {
      const saved = localStorage.getItem('aj_dental_enquiries_preview');
      return saved ? JSON.parse(saved) : [];
    } catch {
      return [];
    }
  });

  const [calmMode, setCalmMode] = useState(() => {
    try {
      const saved = localStorage.getItem('aj_dental_calm_mode');
      if (saved !== null) return saved === 'true';
    } catch {
      // ignore storage failure
    }
    return typeof window !== 'undefined' &&
      window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  });

  useEffect(() => {
    document.documentElement.dataset.calmMode = calmMode ? 'true' : 'false';
    try {
      localStorage.setItem('aj_dental_calm_mode', String(calmMode));
    } catch {
      // ignore
    }
  }, [calmMode]);

  const openBooking = (treatment = 'General Dental Checkup', notes = '') => {
    setPreselectedTreatment(treatment || 'General Dental Checkup');
    setPreselectedNotes(notes || '');
    setModalOpen(true);
  };

  const closeBooking = () => setModalOpen(false);

  const recordEnquiry = (entry) => {
    setSubmittedEntries((prev) => {
      const next = [{ ...entry, id: Date.now(), status: 'Pending Reception Confirmation' }, ...prev].slice(0, 20);
      try {
        localStorage.setItem('aj_dental_enquiries_preview', JSON.stringify(next));
      } catch {
        // ignore
      }
      return next;
    });
  };

  return (
    <BookingContext.Provider
      value={{
        modalOpen,
        preselectedTreatment,
        preselectedNotes,
        openBooking,
        closeBooking,
        calmMode,
        setCalmMode,
        submittedEntries,
        recordEnquiry,
      }}
    >
      {children}
    </BookingContext.Provider>
  );
}

export function useBooking() {
  const ctx = useContext(BookingContext);
  if (!ctx) throw new Error('useBooking must be used within BookingProvider');
  return ctx;
}
