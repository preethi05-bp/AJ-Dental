import { ANATOMY_REGIONS, createTooth3DScene, isWebGLAvailable } from './tooth3d-engine.js';

(function () {
  'use strict';

  const cfg = window.AJ_DENTAL_CONFIG || {};

  // 1. Calm / Low-Motion Mode Sync
  const html = document.documentElement;
  function getInitialCalm() {
    try {
      const saved = localStorage.getItem('aj_dental_calm_mode');
      if (saved !== null) return saved === 'true';
    } catch (e) {}
    return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  }

  let calmMode = getInitialCalm();
  html.dataset.calmMode = calmMode ? 'true' : 'false';

  let toothScene = null;

  function updateCalmButtons() {
    document.querySelectorAll('[data-calm-toggle]').forEach((btn) => {
      btn.setAttribute('aria-pressed', calmMode ? 'true' : 'false');
      const labelEl = btn.querySelector('[data-calm-label]');
      if (labelEl) {
        labelEl.textContent = calmMode ? 'Calm Mode: On' : 'Calm Mode';
      }
    });
  }

  document.addEventListener('click', (e) => {
    const toggle = e.target.closest('[data-calm-toggle]');
    if (!toggle) return;
    calmMode = !calmMode;
    html.dataset.calmMode = calmMode ? 'true' : 'false';
    try {
      localStorage.setItem('aj_dental_calm_mode', String(calmMode));
    } catch (err) {}
    updateCalmButtons();
    if (toothScene) toothScene.setReducedMotion(calmMode);
  });
  updateCalmButtons();

  // 2. Non-blocking Preloader
  const preloader = document.querySelector('.aj-preloader');
  if (preloader) {
    let seen = false;
    try {
      seen = sessionStorage.getItem('aj_preloader_seen') === '1';
    } catch (e) {}
    if (calmMode || seen) {
      preloader.classList.add('aj-preloader--done');
    } else {
      setTimeout(() => {
        preloader.classList.add('aj-preloader--done');
        try {
          sessionStorage.setItem('aj_preloader_seen', '1');
        } catch (e) {}
      }, 780);
    }
  }

  // 3. Sticky Header & Floating WhatsApp Scroll Visibility & Mega Dropdown & Mobile Drawer
  const header = document.querySelector('.site-header');
  const floatingWa = document.querySelector('.floating-whatsapp');
  const onScrollUI = () => {
    if (header) header.classList.toggle('site-header--scrolled', window.scrollY > 24);
    if (floatingWa) floatingWa.classList.toggle('floating-whatsapp--visible', window.scrollY > 240);
  };
  onScrollUI();
  window.addEventListener('scroll', onScrollUI, { passive: true });

  const dropdownWrap = document.querySelector('[data-nav-dropdown-wrap]');
  if (dropdownWrap) {
    const trigger = dropdownWrap.querySelector('button');
    const menu = dropdownWrap.querySelector('.nav-dropdown');
    const setOpen = (open) => {
      if (trigger) trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (menu) menu.hidden = !open;
    };
    setOpen(false);
    dropdownWrap.addEventListener('mouseenter', () => setOpen(true));
    dropdownWrap.addEventListener('mouseleave', () => setOpen(false));
    if (trigger) {
      trigger.addEventListener('click', () => setOpen(menu.hidden));
    }
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setOpen(false);
    });
  }

  const mobileDrawer = document.getElementById('aj-mobile-drawer');
  const openMenuBtn = document.getElementById('aj-open-mobile-menu');
  const closeMenuBtn = document.getElementById('aj-close-mobile-menu');
  if (mobileDrawer && openMenuBtn && closeMenuBtn) {
    openMenuBtn.addEventListener('click', () => {
      mobileDrawer.hidden = false;
      openMenuBtn.setAttribute('aria-expanded', 'true');
      closeMenuBtn.focus();
    });
    closeMenuBtn.addEventListener('click', () => {
      mobileDrawer.hidden = true;
      openMenuBtn.setAttribute('aria-expanded', 'false');
      openMenuBtn.focus();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !mobileDrawer.hidden) {
        mobileDrawer.hidden = true;
        openMenuBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // 4. Interactive 3D Anatomical Molar Hero
  const viewport = document.getElementById('aj-tooth-viewport');
  if (viewport) {
    const fallback = viewport.querySelector('.tooth-svg-fallback');
    const layerButtons = document.querySelectorAll('[data-tooth-layer]');
    const titleEl = document.getElementById('aj-tooth-title');
    const subEl = document.getElementById('aj-tooth-sub');
    const descEl = document.getElementById('aj-tooth-desc');
    const linkEl = document.getElementById('aj-tooth-link');
    const hintEl = document.getElementById('aj-tooth-hint');
    const initialLayer = viewport.dataset.initialLayer || 'enamel';

    const updateUI = (regionId) => {
      const region = ANATOMY_REGIONS.find((r) => r.id === regionId) || ANATOMY_REGIONS[0];
      layerButtons.forEach((btn) => {
        const active = btn.dataset.toothLayer === region.id;
        btn.classList.toggle('tooth-layer-btn--active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      if (fallback) {
        fallback.querySelectorAll('[data-svg-region]').forEach((g) => {
          const isAct = g.dataset.svgRegion === region.id;
          g.style.opacity = isAct ? '1' : '0.68';
        });
      }
      if (titleEl) titleEl.textContent = `${region.index}. ${region.name}`;
      if (subEl) subEl.textContent = region.subtitle;
      if (descEl) descEl.textContent = region.description;
      if (linkEl) {
        linkEl.textContent = region.treatmentLabel + ' →';
        linkEl.href = (cfg.treatmentBaseUrl || '/treatment/') + region.treatmentSlug + '/';
      }
    };

    const enabled3D = viewport.dataset.enable3d !== '0';
    if (enabled3D && isWebGLAvailable()) {
      try {
        toothScene = createTooth3DScene(viewport, {
          initialRegion: initialLayer,
          isReducedMotion: calmMode,
          onSelectRegion: (id) => updateUI(id),
          onHoverRegion: (id) => {
            if (hintEl) {
              hintEl.textContent = id ? `Inspect: ${id.toUpperCase()}` : 'Drag to rotate • Click any tissue layer';
            }
          },
          onReady: () => {
            if (fallback) fallback.style.display = 'none';
          },
        });

        const heroSection = document.getElementById('aj-hero-stage');
        if (heroSection) {
          window.addEventListener(
            'scroll',
            () => {
              const rect = heroSection.getBoundingClientRect();
              const p = Math.max(0, Math.min(1, -rect.top / Math.max(1, heroSection.offsetHeight)));
              if (toothScene) toothScene.setScrollProgress(p);
            },
            { passive: true }
          );
        }
      } catch (err) {
        if (fallback) fallback.style.display = 'grid';
      }
    }

    layerButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.toothLayer;
        updateUI(id);
        if (toothScene) toothScene.selectRegion(id);
      });
    });

    if (fallback) {
      fallback.querySelectorAll('[data-svg-region]').forEach((g) => {
        g.addEventListener('click', () => {
          const id = g.dataset.svgRegion;
          updateUI(id);
        });
      });
    }

    updateUI(initialLayer);
  }

  // 5. GSAP Scroll Reveals
  if (!calmMode && window.gsap && window.ScrollTrigger) {
    window.gsap.registerPlugin(window.ScrollTrigger);
    window.gsap.utils.toArray('[data-reveal]').forEach((el, idx) => {
      window.gsap.fromTo(
        el,
        { y: 26, opacity: 0 },
        {
          y: 0,
          opacity: 1,
          duration: 0.72,
          delay: Math.min((idx % 4) * 0.06, 0.24),
          ease: 'power3.out',
          clearProps: 'transform,opacity',
          scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        }
      );
    });
  }

  // 6. Filterable Grids (Treatments, Gallery, FAQs, Visiting Dentists)
  document.querySelectorAll('[data-filter-group]').forEach((groupEl) => {
    const buttons = groupEl.querySelectorAll('[data-filter-value]');
    const targetSelector = groupEl.dataset.filterGroup;
    const cards = document.querySelectorAll(targetSelector);

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.dataset.filterValue;
        buttons.forEach((b) => {
          const act = b === btn;
          b.classList.toggle('filter-pill--active', act);
          b.setAttribute('aria-selected', act ? 'true' : 'false');
        });
        cards.forEach((card) => {
          const cats = (card.dataset.categories || '').split('|');
          const match = val === 'all' || cats.includes(val);
          card.style.display = match ? '' : 'none';
        });
      });
    });
  });

  // 7. Tell-Show-Do Interactive Tabs
  document.querySelectorAll('[data-tsd-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = btn.dataset.tsdBtn;
      document.querySelectorAll('[data-tsd-btn]').forEach((b) => {
        const act = b === btn;
        b.classList.toggle('filter-pill--active', act);
        b.setAttribute('aria-selected', act ? 'true' : 'false');
      });
      document.querySelectorAll('[data-tsd-card]').forEach((card) => {
        const act = card.dataset.tsdCard === idx;
        card.style.borderColor = act ? 'var(--aj-pedo-accent)' : 'var(--aj-border)';
        card.style.boxShadow = act ? 'var(--shadow-card)' : 'var(--shadow-subtle)';
      });
    });
  });

  // 8. FAQ Accordion
  document.querySelectorAll('.faq-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.faq-item');
      const panel = item ? item.querySelector('.faq-panel') : null;
      const isOpen = trigger.getAttribute('aria-expanded') === 'true';
      trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
      if (item) item.classList.toggle('faq-item--open', !isOpen);
      if (panel) panel.hidden = isOpen;
    });
  });

  // 9. Gallery Lightbox Modal
  const lb = document.getElementById('aj-lightbox');
  if (lb) {
    let lbItems = [];
    let lbIndex = -1;
    const lbImg = document.getElementById('aj-lb-img');
    const lbCat = document.getElementById('aj-lb-cat');
    const lbTitle = document.getElementById('aj-lb-title');
    const lbCaption = document.getElementById('aj-lb-caption');

    const renderLb = () => {
      if (lbIndex < 0 || !lbItems[lbIndex]) return;
      const it = lbItems[lbIndex];
      lbImg.src = it.image;
      lbImg.alt = it.alt || it.title;
      lbCat.textContent = `${it.category} • ${lbIndex + 1} / ${lbItems.length}`;
      lbTitle.textContent = it.title;
      lbCaption.textContent = it.caption || '';
      lb.hidden = false;
    };

    document.addEventListener('click', (e) => {
      const tile = e.target.closest('[data-lightbox-src]');
      if (!tile) return;
      const visibleTiles = Array.from(document.querySelectorAll('[data-lightbox-src]')).filter(
        (el) => el.style.display !== 'none'
      );
      lbItems = visibleTiles.map((el) => ({
        image: el.dataset.lightboxSrc,
        alt: el.dataset.lightboxAlt,
        title: el.dataset.lightboxTitle,
        category: el.dataset.lightboxCategory,
        caption: el.dataset.lightboxCaption,
      }));
      lbIndex = visibleTiles.indexOf(tile);
      renderLb();
    });

    const closeLb = () => {
      lb.hidden = true;
      lbIndex = -1;
    };
    lb.querySelector('[data-lb-close]')?.addEventListener('click', closeLb);
    lb.querySelector('[data-lb-prev]')?.addEventListener('click', () => {
      lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
      renderLb();
    });
    lb.querySelector('[data-lb-next]')?.addEventListener('click', () => {
      lbIndex = (lbIndex + 1) % lbItems.length;
      renderLb();
    });
    lb.addEventListener('click', (e) => {
      if (e.target === lb) closeLb();
    });
    document.addEventListener('keydown', (e) => {
      if (lb.hidden) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowRight') {
        lbIndex = (lbIndex + 1) % lbItems.length;
        renderLb();
      }
      if (e.key === 'ArrowLeft') {
        lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
        renderLb();
      }
    });
  }

  // 10. Appointment Modal Controls
  const modal = document.getElementById('aj-booking-modal');
  if (modal) {
    const closeModal = () => {
      modal.hidden = true;
    };
    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-open-booking]');
      if (trigger) {
        e.preventDefault();
        const treatmentVal = trigger.dataset.treatment || '';
        const notesVal = trigger.dataset.notes || '';
        const sel = modal.querySelector('select[name="treatment"]');
        const notesEl = modal.querySelector('textarea[name="notes"]');
        if (sel && treatmentVal) {
          Array.from(sel.options).forEach((opt) => {
            if (opt.value.toLowerCase().includes(treatmentVal.toLowerCase())) {
              sel.value = opt.value;
            }
          });
        }
        if (notesEl && notesVal) notesEl.value = notesVal;
        modal.hidden = false;
        modal.querySelector('input[name="fullName"]')?.focus();
      }
    });
    modal.querySelector('[data-modal-close]')?.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.hidden) closeModal();
    });
  }

  // 11. Enquiry & Appointment Form Submission (WordPress REST + AJAX Fallback)
  document.querySelectorAll('[data-aj-enquiry-form]').forEach((form) => {
    const loadedAt = Date.now();
    const statusEl = form.querySelector('[data-form-status]');
    const submitBtn = form.querySelector('button[type="submit"]');

    const setFieldError = (name, msg) => {
      const errSpan = form.querySelector(`[data-err="${name}"]`);
      if (errSpan) errSpan.textContent = msg || '';
    };

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ['fullName', 'phone', 'email', 'country', 'consent'].forEach((k) => setFieldError(k, ''));
      if (statusEl) {
        statusEl.hidden = true;
        statusEl.className = 'alert';
      }

      const fd = new FormData(form);
      const data = Object.fromEntries(fd.entries());
      data.consent = form.querySelector('input[name="consent"]')?.checked || false;

      if ((data.website_hp || '').trim() !== '') return;
      if (Date.now() - loadedAt < 900) return;

      let invalid = false;
      if (!data.fullName || data.fullName.trim().length < 2) {
        setFieldError('fullName', 'Please enter your full name.');
        invalid = true;
      }
      const digits = (data.phone || '').replace(/[^\d+]/g, '');
      if (digits.length < 8 || digits.length > 16) {
        setFieldError('phone', 'Please enter a valid phone or WhatsApp number.');
        invalid = true;
      }
      if (data.mode === 'tourism' && (!data.country || data.country.trim().length < 2)) {
        setFieldError('country', 'Please enter your country of residence.');
        invalid = true;
      }
      if ((data.mode === 'tourism' || (data.email || '').trim() !== '') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((data.email || '').trim())) {
        setFieldError('email', 'Please provide a valid email address.');
        invalid = true;
      }
      if (!data.consent) {
        setFieldError('consent', 'Please confirm consent so clinic reception can reach you.');
        invalid = true;
      }
      if (invalid) return;

      if (submitBtn) submitBtn.disabled = true;

      try {
        let resJson = null;
        if (cfg.restUrl) {
          const resp = await fetch(cfg.restUrl, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-WP-Nonce': cfg.restNonce || '',
            },
            body: JSON.stringify(data),
          });
          resJson = await resp.json();
          if (!resp.ok) throw new Error(resJson?.message || 'Unable to submit enquiry.');
        } else if (cfg.ajaxUrl) {
          const body = new URLSearchParams({ action: 'aj_submit_enquiry', nonce: cfg.ajaxNonce || '', ...data });
          const resp = await fetch(cfg.ajaxUrl, { method: 'POST', body });
          const raw = await resp.json();
          if (!raw.success) throw new Error(raw?.data?.message || 'Unable to submit enquiry.');
          resJson = raw.data;
        }

        if (statusEl) {
          statusEl.hidden = false;
          statusEl.className = 'alert alert--success';
          statusEl.innerHTML = `<div><strong>Request Received (Ref: ${resJson?.refCode || 'AJ-OK'})</strong><div style="margin-top:4px">${
            resJson?.message || 'Pending reception confirmation.'
          }</div></div>`;
        }
        form.reset();
      } catch (err) {
        if (statusEl) {
          statusEl.hidden = false;
          statusEl.className = 'alert alert--error';
          statusEl.innerHTML = `<div><strong>Submission Notice</strong><div style="margin-top:4px">${err.message}</div></div>`;
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  });
})();
