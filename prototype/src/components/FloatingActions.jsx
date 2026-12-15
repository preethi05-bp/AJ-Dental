import { useEffect, useState } from 'react';
import { Calendar, MessageCircle, Phone } from 'lucide-react';
import { CLINIC_INFO, buildWhatsAppUrl } from '../data/clinicData';
import { useBooking } from '../context/BookingContext';

export function FloatingActions() {
  const { openBooking } = useBooking();
  const [visible, setVisible] = useState(false);
  const waUrl = buildWhatsAppUrl();

  useEffect(() => {
    const onScroll = () => setVisible(window.scrollY > 240);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  return (
    <>
      <a
        href={waUrl}
        target="_blank"
        rel="noopener noreferrer"
        className={`floating-whatsapp ${visible ? 'floating-whatsapp--visible' : ''}`}
        aria-label="Chat on WhatsApp with AJ Multispeciality Dental Clinic"
      >
        <MessageCircle size={18} aria-hidden="true" />
        <span>WhatsApp Clinic</span>
      </a>

      <nav className="mobile-quickbar" aria-label="Quick Mobile Actions">
        <button
          type="button"
          className="mobile-quickbar__btn mobile-quickbar__btn--primary"
          onClick={() => openBooking()}
        >
          <Calendar size={15} aria-hidden="true" />
          <span>Book</span>
        </button>
        <a href={CLINIC_INFO.primaryPhoneHref} className="mobile-quickbar__btn">
          <Phone size={15} aria-hidden="true" />
          <span>Call</span>
        </a>
        <a
          href={waUrl}
          target="_blank"
          rel="noopener noreferrer"
          className="mobile-quickbar__btn mobile-quickbar__btn--wa"
        >
          <MessageCircle size={15} aria-hidden="true" />
          <span>WhatsApp</span>
        </a>
      </nav>
    </>
  );
}
