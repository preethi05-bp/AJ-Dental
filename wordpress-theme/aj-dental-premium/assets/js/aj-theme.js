const ANATOMY_REGIONS = [
  {
    id: 'enamel',
    index: '01',
    name: 'Enamel',
    subtitle: 'Outer Mineralized Shield',
    description:
      'The hardest mineral tissue in the human body, forming a translucent crystalline shell that protects the crown from daily chewing forces, acids, and thermal changes.',
    treatmentLabel: 'Explore Teeth Whitening & Preventive Sealants',
    treatmentSlug: 'cosmetic-dentistry',
  },
  {
    id: 'dentin',
    index: '02',
    name: 'Dentin',
    subtitle: 'Resilient Structural Core',
    description:
      'A dense, living mineralized layer beneath the enamel filled with microscopic tubules that cushion biting impact and transmit gentle thermal sensations.',
    treatmentLabel: 'Explore Crowns, Fillings & Restorations',
    treatmentSlug: 'crowns-bridges',
  },
  {
    id: 'pulp',
    index: '03',
    name: 'Pulp',
    subtitle: 'Living Vital Chamber',
    description:
      'The innermost soft-tissue core housing blood vessels, connective cells, and sensory fibers that nourish the developing tooth and maintain vitality.',
    treatmentLabel: 'Explore Pain-Free Root Canal Therapy',
    treatmentSlug: 'root-canal',
  },
  {
    id: 'nerves',
    index: '04',
    name: 'Nerves',
    subtitle: 'Sensory & Vascular Pathways',
    description:
      'Delicate neural filaments descending from the pulp chamber through each root canal to detect temperature, bite pressure, and protect against trauma.',
    treatmentLabel: 'Learn About Gentle Endodontic Relief',
    treatmentSlug: 'root-canal',
  },
  {
    id: 'roots',
    index: '05',
    name: 'Roots',
    subtitle: 'Alveolar Anchor System',
    description:
      'Bifurcated mineralized anchors embedded beneath the gumline into jawbone ligaments, stabilizing molars against powerful grinding forces.',
    treatmentLabel: 'Explore Dental Implants & Gum Care',
    treatmentSlug: 'dental-implants',
  },
];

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

  const clearRevealStyles = (el) => {
    if (!el) return;
    el.dataset.ajRevealed = '1';
    delete el.dataset.ajRevealing;
    el.style.opacity = '';
    el.style.transform = '';
    el.style.willChange = 'auto';
  };

  const revealTweens = new WeakMap();

  document.addEventListener('click', (e) => {
    const toggle = e.target.closest('[data-calm-toggle]');
    if (!toggle) return;
    calmMode = !calmMode;
    html.dataset.calmMode = calmMode ? 'true' : 'false';
    try {
      localStorage.setItem('aj_dental_calm_mode', String(calmMode));
    } catch (err) {}
    updateCalmButtons();
    if (calmMode) {
      document.querySelectorAll('[data-reveal]').forEach((el) => {
        const entry = revealTweens.get(el);
        if (entry?.scrollTrigger) entry.scrollTrigger.kill();
        if (entry) entry.kill();
        if (window.gsap) window.gsap.killTweensOf(el);
        clearRevealStyles(el);
      });
    }
    if (toothScene) toothScene.setReducedMotion(calmMode);
  });
  updateCalmButtons();

  // 2. Non-blocking Preloader Hairline
  const preloader = document.querySelector('.aj-preloader');
  if (preloader) {
    requestAnimationFrame(() => preloader.classList.add('aj-preloader--done'));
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
    const menuLinks = menu ? Array.from(menu.querySelectorAll('a[href]')) : [];
    let isPinned = false;
    let isHovering = false;
    let closeTimer = null;

    const clearCloseTimer = () => {
      if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
      }
    };

    const setOpen = (open) => {
      if (!menu) return;
      clearCloseTimer();
      menu.hidden = !open;
      if (trigger) trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (!open) {
        isPinned = false;
      }
    };

    const scheduleClose = () => {
      clearCloseTimer();
      if (isPinned) return;
      closeTimer = setTimeout(() => {
        if (!isHovering && !isPinned) setOpen(false);
      }, 200);
    };

    setOpen(false);

    // Pointer-type aware hover so touch taps never conflict with mouseenter
    dropdownWrap.addEventListener('pointerenter', (e) => {
      if (e.pointerType !== 'mouse') return;
      isHovering = true;
      clearCloseTimer();
      setOpen(true);
    });

    dropdownWrap.addEventListener('pointerleave', (e) => {
      if (e.pointerType !== 'mouse') return;
      isHovering = false;
      scheduleClose();
    });

    if (trigger) {
      trigger.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        if (!menu) return;
        // If already open solely via hover, clicking pins it open instead of snapping shut.
        if (!menu.hidden && !isPinned && isHovering) {
          isPinned = true;
          return;
        }
        const nextOpen = menu.hidden;
        isPinned = nextOpen;
        setOpen(nextOpen);
      });

      trigger.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          isPinned = true;
          setOpen(true);
          if (menuLinks[0]) menuLinks[0].focus();
        }
      });
    }

    if (menu) {
      menu.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (link) {
          // Close cleanly when a treatment link is chosen (document listener ignores internal clicks)
          isHovering = false;
          setOpen(false);
        }
      });

      menu.addEventListener('keydown', (e) => {
        const idx = menuLinks.indexOf(document.activeElement);
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          const next = menuLinks[(idx + 1) % menuLinks.length];
          if (next) next.focus();
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          if (idx <= 0 && trigger) trigger.focus();
          else if (menuLinks[idx - 1]) menuLinks[idx - 1].focus();
        } else if (e.key === 'Home' && menuLinks[0]) {
          e.preventDefault();
          menuLinks[0].focus();
        } else if (e.key === 'End' && menuLinks.length) {
          e.preventDefault();
          menuLinks[menuLinks.length - 1].focus();
        }
      });
    }

    // Keep open while keyboard focus remains inside trigger or submenu
    dropdownWrap.addEventListener('focusout', () => {
      setTimeout(() => {
        if (!dropdownWrap.contains(document.activeElement) && !isHovering) {
          setOpen(false);
        }
      }, 0);
    });

    // Close on true outside clicks only (never submenu clicks)
    document.addEventListener('click', (e) => {
      if (menu && !menu.hidden && !dropdownWrap.contains(e.target)) {
        isHovering = false;
        setOpen(false);
      }
    });

    // Close on Escape and return focus to trigger
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && menu && !menu.hidden) {
        isHovering = false;
        setOpen(false);
        if (trigger) trigger.focus();
      }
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

  // 4. Interactive 3D Anatomical Molar Hero (Dynamic-Imported Only When Hero Exists; SVG Ready at 0ms)
  const viewport = document.getElementById('aj-tooth-viewport');
  if (viewport) {
    const fallback = viewport.querySelector('.tooth-svg-fallback');
    const layerButtons = document.querySelectorAll('[data-tooth-layer]');
    const launchBtn = document.querySelector('[data-activate-3d]');
    const titleEl = document.getElementById('aj-tooth-title');
    const subEl = document.getElementById('aj-tooth-sub');
    const descEl = document.getElementById('aj-tooth-desc');
    const linkEl = document.getElementById('aj-tooth-link');
    const hintEl = document.getElementById('aj-tooth-hint');
    const initialLayer = viewport.dataset.initialLayer || 'enamel';
    let currentLayer = initialLayer;
    let bootStarted = false;

    const updateUI = (regionId) => {
      currentLayer = regionId;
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

    const boot3D = async () => {
      if (bootStarted || toothScene || viewport.dataset.enable3d === '0') return;
      bootStarted = true;
      try {
        const modUrl = cfg.tooth3dUrl || new URL('./tooth3d-engine.min.js', import.meta.url).href;
        const mod = await import(modUrl);
        if (!mod.isWebGLAvailable()) {
          if (launchBtn) launchBtn.hidden = true;
          return;
        }
        toothScene = mod.createTooth3DScene(viewport, {
          initialRegion: currentLayer,
          isReducedMotion: calmMode,
          onSelectRegion: (id) => updateUI(id),
          onHoverRegion: (id) => {
            if (hintEl) {
              hintEl.textContent = id ? `Inspect: ${id.toUpperCase()}` : 'Drag to rotate • Click any tissue layer';
            }
          },
          onReady: () => {
            if (fallback) fallback.style.display = 'none';
            if (launchBtn) launchBtn.hidden = true;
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
    };

    const enabled3D = viewport.dataset.enable3d !== '0';
    const isSmallOrCoarse = window.innerWidth < 900 || (window.matchMedia && window.matchMedia('(pointer: coarse)').matches);

    if (enabled3D) {
      if (isSmallOrCoarse) {
        // Mobile: Instant interactive SVG at 0 KB JS cost; hydrate full 3D WebGL smoothly on user tap
        if (launchBtn) {
          launchBtn.hidden = false;
          launchBtn.addEventListener('click', boot3D, { once: true });
        }
        viewport.addEventListener('pointerdown', boot3D, { once: true, passive: true });
      } else {
        // Desktop: Keep full interactive 3D tooth, hydrating immediately on first real user gesture
        // (pointer move, hover, scroll, click, keypress) or after an idle post-load delay safely
        // outside cold-load TBT measurement.
        if (launchBtn) launchBtn.hidden = true;
        let idleFallbackTimer = null;
        const intentEvents = ['pointermove', 'pointerdown', 'scroll', 'wheel', 'keydown', 'touchstart'];
        const onFirstIntent = () => {
          if (idleFallbackTimer) {
            clearTimeout(idleFallbackTimer);
            idleFallbackTimer = null;
          }
          intentEvents.forEach((ev) => window.removeEventListener(ev, onFirstIntent));
          viewport.removeEventListener('pointerenter', onFirstIntent);
          boot3D();
        };
        viewport.addEventListener('pointerenter', onFirstIntent, { once: true, passive: true });
        intentEvents.forEach((ev) => {
          window.addEventListener(ev, onFirstIntent, { once: true, passive: true });
        });
        const scheduleBoot = () => {
          idleFallbackTimer = setTimeout(() => {
            intentEvents.forEach((ev) => window.removeEventListener(ev, onFirstIntent));
            viewport.removeEventListener('pointerenter', onFirstIntent);
            boot3D();
          }, 8500);
        };
        if (document.readyState === 'complete') scheduleBoot();
        else window.addEventListener('load', scheduleBoot, { once: true });
      }
    } else if (launchBtn) {
      launchBtn.hidden = true;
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

  // 5. Scroll Reveals (GSAP + ScrollTrigger when loaded on desktop; zero-cost CSS + IO on mobile/light pages)
  const revealNodes = Array.from(document.querySelectorAll('[data-reveal]'));
  if (!calmMode && revealNodes.length) {
    if (window.gsap && window.ScrollTrigger) {
      try {
        window.gsap.registerPlugin(window.ScrollTrigger);

        const finishSafetyTimers = new WeakMap();

        const clearSafetyTimer = (el) => {
          const prev = finishSafetyTimers.get(el);
          if (prev) {
            clearTimeout(prev);
            finishSafetyTimers.delete(el);
          }
        };

        const scheduleSafetyCompletion = (el, delayMs = 1350) => {
          clearSafetyTimer(el);
          const timer = setTimeout(() => {
            finishSafetyTimers.delete(el);
            if (el.dataset.ajRevealed !== '1') {
              const st = revealTweens.get(el);
              if (st?.scrollTrigger) st.scrollTrigger.kill();
              if (st) st.kill();
              window.gsap.killTweensOf(el);
              clearRevealStyles(el);
            }
          }, delayMs);
          finishSafetyTimers.set(el, timer);
        };

        const forceReveal = (el, immediate = false) => {
          if (!el || el.dataset.ajRevealed === '1') return;
          if (!immediate && !calmMode && el.dataset.ajRevealing === '1') return;

          const existingTween = revealTweens.get(el);
          if (existingTween) {
            if (existingTween.scrollTrigger) existingTween.scrollTrigger.kill();
            existingTween.kill();
            revealTweens.delete(el);
          }

          if (immediate || calmMode) {
            clearSafetyTimer(el);
            window.gsap.killTweensOf(el);
            clearRevealStyles(el);
            return;
          }

          el.dataset.ajRevealing = '1';
          const fallbackTween = window.gsap.to(el, {
            y: 0,
            opacity: 1,
            duration: 0.48,
            ease: 'power3.out',
            overwrite: 'auto',
            clearProps: 'transform,opacity,willChange',
            onComplete: () => clearRevealStyles(el),
          });
          revealTweens.set(el, fallbackTween);
          scheduleSafetyCompletion(el, 900);
        };

        revealNodes.forEach((el, idx) => {
          const delaySec = Math.min((idx % 4) * 0.06, 0.24);
          const tween = window.gsap.fromTo(
            el,
            { y: 26, opacity: 0 },
            {
              y: 0,
              opacity: 1,
              duration: 0.72,
              delay: delaySec,
              ease: 'power3.out',
              clearProps: 'transform,opacity,willChange',
              onStart: () => {
                el.dataset.ajRevealing = '1';
                scheduleSafetyCompletion(el, 1200);
              },
              onComplete: () => {
                clearRevealStyles(el);
              },
              scrollTrigger: {
                trigger: el,
                start: 'top 90%',
                once: true,
              },
            }
          );
          revealTweens.set(el, tween);
        });

        const checkViewportReveals = () => {
          const vh = window.innerHeight || document.documentElement.clientHeight || 900;
          const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 48;

          revealNodes.forEach((el) => {
            if (el.dataset.ajRevealed === '1') return;

            const rect = el.getBoundingClientRect();
            if (rect.bottom <= 0) {
              forceReveal(el, true);
              return;
            }

            if (atBottom || rect.top < vh * 0.96) {
              if (el.dataset.ajRevealing === '1') return;
              const tween = revealTweens.get(el);
              const active = !!(tween && (tween.isActive() || (tween.progress() > 0 && tween.progress() < 1)));
              if (!active) {
                forceReveal(el, atBottom);
              }
            }
          });
        };

        if ('IntersectionObserver' in window) {
          const io = new IntersectionObserver(
            (entries) => {
              entries.forEach((entry) => {
                const target = entry.target;
                if (target.dataset.ajRevealed === '1') {
                  io.unobserve(target);
                  return;
                }
                if (entry.isIntersecting || entry.boundingClientRect.bottom <= 0) {
                  io.unobserve(target);
                  const passedAbove = entry.boundingClientRect.bottom <= 0;
                  if (passedAbove) {
                    forceReveal(target, true);
                  } else {
                    setTimeout(() => {
                      if (target.dataset.ajRevealed !== '1' && target.dataset.ajRevealing !== '1') {
                        const op = parseFloat(window.getComputedStyle(target).opacity);
                        if (Number.isNaN(op) || op < 0.98) {
                          forceReveal(target, false);
                        } else {
                          clearRevealStyles(target);
                        }
                      }
                    }, 180);
                  }
                }
              });
            },
            { threshold: 0.01 }
          );
          revealNodes.forEach((el) => io.observe(el));
        }

        let refreshTimer = null;
        const scheduleLayoutRefresh = () => {
          if (refreshTimer) clearTimeout(refreshTimer);
          refreshTimer = setTimeout(() => {
            if (window.ScrollTrigger) {
              window.ScrollTrigger.refresh();
            }
            checkViewportReveals();
          }, 80);
        };

        let scrollCheckRaf = null;
        window.addEventListener(
          'scroll',
          () => {
            if (scrollCheckRaf) return;
            scrollCheckRaf = window.requestAnimationFrame(() => {
              scrollCheckRaf = null;
              checkViewportReveals();
            });
          },
          { passive: true }
        );

        window.addEventListener('resize', scheduleLayoutRefresh, { passive: true });
        window.addEventListener('load', scheduleLayoutRefresh, { once: true });

        document.querySelectorAll('img').forEach((img) => {
          if (!img.complete) {
            img.addEventListener('load', scheduleLayoutRefresh, { once: true });
            img.addEventListener('error', scheduleLayoutRefresh, { once: true });
          }
        });

        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(scheduleLayoutRefresh).catch(() => {});
        }

        setTimeout(() => {
          scheduleLayoutRefresh();
        }, 120);
      } catch (err) {
        revealNodes.forEach(clearRevealStyles);
      }
    } else if ('IntersectionObserver' in window) {
      // Lightweight CSS + IO reveals (zero GSAP parse overhead on mobile)
      const vh = window.innerHeight || 900;
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting || entry.boundingClientRect.bottom <= 0) {
              entry.target.classList.add('aj-revealed');
              entry.target.dataset.ajRevealed = '1';
              io.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.01 }
      );
      revealNodes.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.95) {
          el.dataset.ajRevealed = '1';
        } else {
          el.classList.add('aj-css-reveal');
          io.observe(el);
        }
      });
    } else {
      revealNodes.forEach(clearRevealStyles);
    }
  } else {
    revealNodes.forEach(clearRevealStyles);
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
