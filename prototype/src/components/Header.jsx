import { useEffect, useState } from 'react';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { ChevronDown, Clock, MapPin, Menu, Phone, Sparkles, X } from 'lucide-react';
import { CLINIC_INFO } from '../data/clinicData';
import { TREATMENTS } from '../data/treatmentsData';
import { useBooking } from '../context/BookingContext';
import { BrandMark } from './BrandMark';

const NAV_LINKS = [
  { to: '/', label: 'Home' },
  { to: '/about', label: 'About' },
  { to: '/treatments', label: 'Treatments', hasDropdown: true },
  { to: '/visiting-dentists', label: 'Visiting Dentists' },
  { to: '/riyas-pedo-care', label: "Riya's Pedo Care" },
  { to: '/dental-tourism', label: 'Dental Tourism' },
  { to: '/gallery', label: 'Gallery' },
  { to: '/contact', label: 'Contact' },
];

export function Header() {
  const { openBooking, calmMode, setCalmMode } = useBooking();
  const [scrolled, setScrolled] = useState(false);
  const [dropdownOpen, setDropdownOpen] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    setDropdownOpen(false);
    setMobileOpen(false);
  }, [location.pathname]);

  useEffect(() => {
    const onKeyDown = (e) => {
      if (e.key === 'Escape') {
        setDropdownOpen(false);
        setMobileOpen(false);
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, []);

  return (
    <>
      <div className="top-utility">
        <div className="container top-utility__inner">
          <div className="top-utility__group">
            <span className="top-utility__item">
              <MapPin size={13} aria-hidden="true" />
              Mudichur Road, West Tambaram, Chennai - 600045
            </span>
            <span className="top-utility__item">
              <Clock size={13} aria-hidden="true" />
              {CLINIC_INFO.hours.summary}
            </span>
          </div>
          <div className="top-utility__group">
            <span className="top-utility__item">
              <Phone size={13} aria-hidden="true" />
              <a href={CLINIC_INFO.primaryPhoneHref}>{CLINIC_INFO.primaryPhone}</a>
            </span>
            <button
              type="button"
              className="calm-toggle"
              aria-pressed={calmMode}
              onClick={() => setCalmMode((prev) => !prev)}
              title="Toggle reduced motion / calm display mode"
            >
              <Sparkles size={12} aria-hidden="true" />
              {calmMode ? 'Calm Mode: On' : 'Calm Mode'}
            </button>
          </div>
        </div>
      </div>

      <header className={`site-header ${scrolled ? 'site-header--scrolled' : ''}`}>
        <div className="container site-header__inner">
          <Link to="/" className="brand-lockup" aria-label="AJ Multispeciality Dental Clinic Home">
            <span className="brand-lockup__mark">
              <BrandMark size={26} />
            </span>
            <span className="brand-lockup__text">
              <span className="brand-lockup__name">AJ Multispeciality</span>
              <span className="brand-lockup__sub">Dental Clinic • West Tambaram</span>
            </span>
          </Link>

          <nav className="nav-desktop" aria-label="Primary Navigation">
            {NAV_LINKS.map((item) =>
              item.hasDropdown ? (
                <div
                  key={item.to}
                  className="nav-dropdown-wrap"
                  onMouseEnter={() => setDropdownOpen(true)}
                  onMouseLeave={() => setDropdownOpen(false)}
                >
                  <button
                    type="button"
                    aria-expanded={dropdownOpen}
                    aria-haspopup="true"
                    className={`nav-link ${
                      location.pathname.startsWith('/treatments') ? 'nav-link--active' : ''
                    }`}
                    onClick={() => setDropdownOpen((o) => !o)}
                  >
                    {item.label}
                    <ChevronDown size={14} aria-hidden="true" />
                  </button>
                  {dropdownOpen && (
                    <div className="nav-dropdown" role="menu">
                      {TREATMENTS.map((tr) => (
                        <Link
                          key={tr.slug}
                          to={`/treatments/${tr.slug}`}
                          className="nav-dropdown__item"
                          role="menuitem"
                        >
                          <span className="nav-dropdown__title">{tr.title}</span>
                          <span className="nav-dropdown__meta">{tr.category}</span>
                        </Link>
                      ))}
                      <div className="nav-dropdown__footer">
                        <span>12 Specialized Clinical Departments</span>
                        <Link to="/treatments">View Complete Directory →</Link>
                      </div>
                    </div>
                  )}
                </div>
              ) : (
                <NavLink
                  key={item.to}
                  to={item.to}
                  end={item.to === '/'}
                  className={({ isActive }) =>
                    `nav-link ${isActive ? 'nav-link--active' : ''}`
                  }
                >
                  {item.label}
                </NavLink>
              )
            )}
          </nav>

          <div className="header-actions">
            <button
              type="button"
              className="btn btn--obsidian btn--sm btn--book-desktop"
              onClick={() => openBooking()}
            >
              Book Appointment
            </button>
            <button
              type="button"
              className="mobile-menu-btn"
              aria-label="Open menu"
              aria-expanded={mobileOpen}
              onClick={() => setMobileOpen(true)}
            >
              <Menu size={20} />
            </button>
          </div>
        </div>
      </header>

      {mobileOpen && (
        <div className="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
          <div className="mobile-drawer__head">
            <Link to="/" className="brand-lockup" onClick={() => setMobileOpen(false)}>
              <span className="brand-lockup__mark">
                <BrandMark size={24} />
              </span>
              <span className="brand-lockup__text">
                <span className="brand-lockup__name" style={{ color: '#F7F3EC' }}>
                  AJ Multispeciality
                </span>
                <span className="brand-lockup__sub" style={{ color: '#E2C799' }}>
                  West Tambaram, Chennai
                </span>
              </span>
            </Link>
            <button
              type="button"
              className="mobile-drawer__close"
              aria-label="Close navigation menu"
              onClick={() => setMobileOpen(false)}
            >
              <X size={20} />
            </button>
          </div>

          <nav className="mobile-drawer__links" aria-label="Mobile Navigation Links">
            {NAV_LINKS.map((item) => (
              <NavLink
                key={item.to}
                to={item.to}
                end={item.to === '/'}
                className={({ isActive }) =>
                  `mobile-drawer__link ${isActive ? 'mobile-drawer__link--active' : ''}`
                }
              >
                <span>{item.label}</span>
                <span style={{ fontSize: '0.9rem', opacity: 0.6 }}>→</span>
              </NavLink>
            ))}
            <NavLink to="/faq" className="mobile-drawer__link">
              <span>FAQs</span>
              <span style={{ fontSize: '0.9rem', opacity: 0.6 }}>→</span>
            </NavLink>
          </nav>

          <div className="mobile-drawer__cta">
            <button
              type="button"
              className="calm-toggle"
              aria-pressed={calmMode}
              onClick={() => setCalmMode((prev) => !prev)}
              style={{ alignSelf: 'flex-start', padding: '0.45rem 0.9rem' }}
            >
              <Sparkles size={13} aria-hidden="true" />
              {calmMode ? 'Calm Mode: Active' : 'Enable Calm / Low-Motion Mode'}
            </button>
            <a href={CLINIC_INFO.primaryPhoneHref} className="btn btn--outline-dark">
              <Phone size={16} aria-hidden="true" />
              Call {CLINIC_INFO.primaryPhone}
            </a>
            <button
              type="button"
              className="btn btn--primary"
              onClick={() => {
                setMobileOpen(false);
                openBooking();
              }}
            >
              Book an Appointment
            </button>
          </div>
        </div>
      )}
    </>
  );
}
