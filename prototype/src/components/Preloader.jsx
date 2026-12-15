import { useEffect, useState } from 'react';
import { useBooking } from '../context/BookingContext';

export function Preloader() {
  const { calmMode } = useBooking();
  const [done, setDone] = useState(() => {
    try {
      return sessionStorage.getItem('aj_preloader_seen') === '1';
    } catch {
      return false;
    }
  });

  useEffect(() => {
    if (calmMode || done) {
      setDone(true);
      return;
    }
    const timer = setTimeout(() => {
      setDone(true);
      try {
        sessionStorage.setItem('aj_preloader_seen', '1');
      } catch {
        // ignore
      }
    }, 850);
    return () => clearTimeout(timer);
  }, [calmMode, done]);

  if (calmMode) return null;

  return (
    <div className={`aj-preloader ${done ? 'aj-preloader--done' : ''}`} aria-hidden="true">
      <div className="aj-preloader__inner">
        <svg width="68" height="68" viewBox="0 0 48 48" fill="none">
          <path
            className="aj-preloader__path"
            d="M15.5 11.5C11 11.5 8 15.8 8 21.2C8 26.2 10.6 30.8 12.7 36C13.7 38.6 15 40.5 16.6 40.5C18.3 40.5 19.2 38 20.3 34.4C21.3 31.3 22.5 29.8 24 29.8C25.5 29.8 26.7 31.3 27.7 34.4C28.8 38 29.7 40.5 31.4 40.5C33 40.5 34.3 38.6 35.3 36C37.4 30.8 40 26.2 40 21.2C40 15.8 37 11.5 32.5 11.5C29.4 11.5 27.2 13 24 13C20.8 13 18.6 11.5 15.5 11.5Z"
            stroke="#DFC394"
            strokeWidth="1.9"
            strokeLinecap="round"
            strokeLinejoin="round"
          />
        </svg>
        <span style={{ fontFamily: 'var(--font-display)', fontSize: '1.35rem', letterSpacing: '0.06em' }}>
          AJ Multispeciality Dental Clinic
        </span>
      </div>
    </div>
  );
}
