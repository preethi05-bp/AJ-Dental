import { useEffect, useRef, useState } from 'react';
import { CheckCircle2, AlertCircle, MessageCircle, Send } from 'lucide-react';
import { APPOINTMENT_TREATMENT_OPTIONS, buildWhatsAppUrl } from '../data/clinicData';
import { useBooking } from '../context/BookingContext';

const TIME_SLOTS = [
  'Morning Session (9:00 AM – 1:30 PM)',
  'Evening Session (4:30 PM – 9:00 PM)',
  'Sunday (By Prior Appointment)',
  'Any Convenient Slot',
];

export function EnquiryForm({
  mode = 'appointment', // 'appointment' | 'contact' | 'tourism'
  defaultTreatment = 'General Dental Checkup',
  defaultNotes = '',
  onSuccess = null,
}) {
  const { recordEnquiry } = useBooking();
  const mountTimeRef = useRef(Date.now());

  const [form, setForm] = useState({
    website_hp: '', // honeypot trap
    fullName: '',
    phone: '',
    email: '',
    country: '',
    treatment: defaultTreatment,
    preferredDate: '',
    preferredTime: TIME_SLOTS[0],
    travelPeriod: '',
    notes: defaultNotes,
    consent: false,
  });

  useEffect(() => {
    setForm((prev) => ({
      ...prev,
      treatment: defaultTreatment || prev.treatment,
      notes: defaultNotes || prev.notes,
    }));
  }, [defaultTreatment, defaultNotes]);

  const [errors, setErrors] = useState({});
  const [submitting, setSubmitting] = useState(false);
  const [status, setStatus] = useState(null); // { type: 'success'|'error', message, refCode }

  const todayISO = new Date().toISOString().split('T')[0];

  const validate = () => {
    const errs = {};
    if (form.website_hp.trim() !== '') {
      errs.form = 'Submission rejected by automated spam protection.';
      return errs;
    }
    if (Date.now() - mountTimeRef.current < 1200) {
      errs.form = 'Please take a moment to review your enquiry details before submitting.';
      return errs;
    }
    if (form.fullName.trim().length < 2) {
      errs.fullName = 'Please enter your full name (at least 2 characters).';
    }
    const cleanDigits = form.phone.replace(/[^\d+]/g, '');
    if (cleanDigits.length < 8 || cleanDigits.length > 16) {
      errs.phone = 'Please enter a valid phone or WhatsApp number with area/country code.';
    }
    if (mode === 'tourism' && form.country.trim().length < 2) {
      errs.country = 'Please enter your country of residence.';
    }
    if ((mode === 'tourism' || form.email.trim() !== '') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
      errs.email = 'Please provide a valid email address.';
    }
    if (form.preferredDate && form.preferredDate < todayISO) {
      errs.preferredDate = 'Please select today or a future preferred date.';
    }
    if (!form.consent) {
      errs.consent = 'Consent is required so our clinic reception can contact you.';
    }
    return errs;
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setStatus(null);
    const v = validate();
    setErrors(v);
    if (Object.keys(v).length > 0) return;

    setSubmitting(true);
    try {
      const payload = {
        mode,
        fullName: form.fullName.trim(),
        phone: form.phone.trim(),
        email: form.email.trim(),
        country: form.country.trim(),
        treatment: form.treatment,
        preferredDate: form.preferredDate,
        preferredTime: form.preferredTime,
        travelPeriod: form.travelPeriod.trim(),
        notes: form.notes.trim(),
        submittedAt: new Date().toISOString(),
      };

      // Record in local enquiry store & attempt optional WP REST endpoint if mounted alongside WP
      const endpoint = window?.AJ_DENTAL_CONFIG?.enquiryEndpoint || null;
      if (endpoint) {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': window?.AJ_DENTAL_CONFIG?.nonce || '',
          },
          body: JSON.stringify(payload),
        });
        if (!res.ok) {
          throw new Error('Could not deliver enquiry to clinic server. Please try WhatsApp or call reception.');
        }
      }

      const refCode = `AJ-${String(Date.now()).slice(-6)}`;
      recordEnquiry({ ...payload, refCode });
      setStatus({
        type: 'success',
        refCode,
        message:
          'Your appointment request has been recorded and queued for reception review. Appointments remain pending until our clinic desk confirms your slot by phone or WhatsApp.',
      });

      setForm((prev) => ({
        ...prev,
        fullName: '',
        phone: '',
        email: '',
        country: '',
        preferredDate: '',
        travelPeriod: '',
        notes: '',
        consent: false,
      }));
      if (onSuccess) onSuccess(payload);
    } catch (err) {
      setStatus({
        type: 'error',
        message:
          err.message ||
          'Unable to submit your request right now. Please connect directly via WhatsApp or call +91 99766 75353.',
      });
    } finally {
      setSubmitting(false);
    }
  };

  const waFallbackMsg =
    mode === 'tourism'
      ? `Hello AJ Dental, I am enquiring from ${form.country || 'overseas'} regarding ${form.treatment}. Name: ${form.fullName || 'Patient'}.`
      : `Hello AJ Multispeciality Dental Clinic, I would like to request an appointment for ${form.treatment}. Name: ${form.fullName || 'Patient'}, Preferred Date: ${form.preferredDate || 'Flexible'}.`;

  return (
    <form onSubmit={handleSubmit} noValidate>
      {/* Honeypot anti-spam trap */}
      <div className="sr-only" aria-hidden="true">
        <label htmlFor={`hp-${mode}`}>Leave this field blank</label>
        <input
          id={`hp-${mode}`}
          type="text"
          tabIndex={-1}
          autoComplete="off"
          value={form.website_hp}
          onChange={(e) => setForm({ ...form, website_hp: e.target.value })}
        />
      </div>

      {errors.form && (
        <div className="alert alert--error" role="alert" style={{ marginBottom: '1rem' }}>
          <AlertCircle size={18} style={{ flexShrink: 0, marginTop: 2 }} />
          <span>{errors.form}</span>
        </div>
      )}

      {status && (
        <div
          className={`alert ${status.type === 'success' ? 'alert--success' : 'alert--error'}`}
          role="status"
          aria-live="polite"
          style={{ marginBottom: '1.15rem' }}
        >
          {status.type === 'success' ? (
            <CheckCircle2 size={20} style={{ flexShrink: 0, marginTop: 2 }} />
          ) : (
            <AlertCircle size={20} style={{ flexShrink: 0, marginTop: 2 }} />
          )}
          <div>
            <strong>
              {status.type === 'success'
                ? `Request Received (Ref: ${status.refCode})`
                : 'Submission Notice'}
            </strong>
            <div style={{ marginTop: 4 }}>{status.message}</div>
          </div>
        </div>
      )}

      <div className="form-grid">
        <div className="form-field">
          <label className="form-label" htmlFor={`name-${mode}`}>
            Patient Full Name *
          </label>
          <input
            id={`name-${mode}`}
            type="text"
            className="form-control"
            placeholder="Your full name"
            required
            value={form.fullName}
            onChange={(e) => setForm({ ...form, fullName: e.target.value })}
            aria-invalid={Boolean(errors.fullName)}
          />
          {errors.fullName && <span className="form-error">{errors.fullName}</span>}
        </div>

        <div className="form-field">
          <label className="form-label" htmlFor={`phone-${mode}`}>
            Phone / WhatsApp Number *
          </label>
          <input
            id={`phone-${mode}`}
            type="tel"
            className="form-control"
            placeholder="+91 9XXXX XXXXX"
            required
            value={form.phone}
            onChange={(e) => setForm({ ...form, phone: e.target.value })}
            aria-invalid={Boolean(errors.phone)}
          />
          {errors.phone && <span className="form-error">{errors.phone}</span>}
        </div>

        {mode === 'tourism' && (
          <div className="form-field">
            <label className="form-label" htmlFor={`country-${mode}`}>
              Country of Residence *
            </label>
            <input
              id={`country-${mode}`}
              type="text"
              className="form-control"
              placeholder="e.g., UAE, UK, USA, Singapore"
              required
              value={form.country}
              onChange={(e) => setForm({ ...form, country: e.target.value })}
              aria-invalid={Boolean(errors.country)}
            />
            {errors.country && <span className="form-error">{errors.country}</span>}
          </div>
        )}

        <div className="form-field">
          <label className="form-label" htmlFor={`email-${mode}`}>
            Email Address {mode === 'tourism' ? '*' : '(Optional)'}
          </label>
          <input
            id={`email-${mode}`}
            type="email"
            className="form-control"
            placeholder="you@example.com"
            required={mode === 'tourism'}
            value={form.email}
            onChange={(e) => setForm({ ...form, email: e.target.value })}
            aria-invalid={Boolean(errors.email)}
          />
          {errors.email && <span className="form-error">{errors.email}</span>}
        </div>

        <div className="form-field">
          <label className="form-label" htmlFor={`treatment-${mode}`}>
            Treatment of Interest
          </label>
          <select
            id={`treatment-${mode}`}
            className="form-control"
            value={form.treatment}
            onChange={(e) => setForm({ ...form, treatment: e.target.value })}
          >
            {APPOINTMENT_TREATMENT_OPTIONS.map((opt) => (
              <option key={opt} value={opt}>
                {opt}
              </option>
            ))}
          </select>
        </div>

        {mode === 'tourism' ? (
          <div className="form-field">
            <label className="form-label" htmlFor={`travel-${mode}`}>
              Approximate Planned Visit Period
            </label>
            <input
              id={`travel-${mode}`}
              type="text"
              className="form-control"
              placeholder="e.g., Late February 2027 (2 weeks)"
              value={form.travelPeriod}
              onChange={(e) => setForm({ ...form, travelPeriod: e.target.value })}
            />
          </div>
        ) : (
          <>
            <div className="form-field">
              <label className="form-label" htmlFor={`date-${mode}`}>
                Preferred Date
              </label>
              <input
                id={`date-${mode}`}
                type="date"
                min={todayISO}
                className="form-control"
                value={form.preferredDate}
                onChange={(e) => setForm({ ...form, preferredDate: e.target.value })}
                aria-invalid={Boolean(errors.preferredDate)}
              />
              {errors.preferredDate && <span className="form-error">{errors.preferredDate}</span>}
            </div>

            <div className="form-field">
              <label className="form-label" htmlFor={`time-${mode}`}>
                Preferred Time Slot
              </label>
              <select
                id={`time-${mode}`}
                className="form-control"
                value={form.preferredTime}
                onChange={(e) => setForm({ ...form, preferredTime: e.target.value })}
              >
                {TIME_SLOTS.map((slot) => (
                  <option key={slot} value={slot}>
                    {slot}
                  </option>
                ))}
              </select>
            </div>
          </>
        )}

        <div className="form-field form-field--full">
          <label className="form-label" htmlFor={`notes-${mode}`}>
            Brief Dental Concern or Note (Optional — avoid sensitive medical records)
          </label>
          <textarea
            id={`notes-${mode}`}
            className="form-control"
            placeholder="Share your main dental symptom, question, or preferred visiting dentist."
            value={form.notes}
            onChange={(e) => setForm({ ...form, notes: e.target.value })}
          />
        </div>

        <div className="form-field form-field--full">
          <label className="form-consent">
            <input
              type="checkbox"
              checked={form.consent}
              onChange={(e) => setForm({ ...form, consent: e.target.checked })}
            />
            <span>
              I authorize AJ Multispeciality Dental Clinic to contact me via phone, WhatsApp, or email
              to review and confirm this appointment request. *
            </span>
          </label>
          {errors.consent && <span className="form-error">{errors.consent}</span>}
        </div>

        <div
          className="form-field form-field--full"
          style={{ display: 'flex', flexWrap: 'wrap', gap: '0.75rem', marginTop: '0.35rem' }}
        >
          <button type="submit" className="btn btn--primary" disabled={submitting}>
            <Send size={15} aria-hidden="true" />
            {submitting
              ? 'Submitting Request...'
              : mode === 'tourism'
              ? 'Submit International Consultation Enquiry'
              : 'Request Appointment Slot'}
          </button>

          <a
            href={buildWhatsAppUrl(waFallbackMsg)}
            target="_blank"
            rel="noopener noreferrer"
            className="btn btn--whatsapp"
          >
            <MessageCircle size={15} aria-hidden="true" />
            Send via WhatsApp
          </a>
        </div>
      </div>

      <p style={{ fontSize: '0.78rem', color: 'var(--aj-ink-muted)', marginTop: '0.9rem' }}>
        Note: Appointment submissions are requests until reception confirms your time slot. In the WordPress live
        deployment, enquiries are stored securely in the Clinic Enquiries admin panel and trigger clinic email notifications.
      </p>
    </form>
  );
}
