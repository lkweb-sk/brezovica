/* ==========================================================================
   Spoločne za Brezovicu — Shared Offline Site Script
   ========================================================================== */
(function () {
  'use strict';

  var GA_MEASUREMENT_ID = 'G-PBGJD93W55';
  var CONSENT_KEY = 'zb_cookie_consent_v1';
  var gaLoaded = false;

  /* ---- 1. GDPR Consent & Google Analytics (Consent Mode v2) ---- */
  function loadGoogleAnalytics() {
    if (gaLoaded) return;
    gaLoaded = true;
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    window.gtag = window.gtag || gtag;
    window.gtag('consent', 'update', {
      analytics_storage: 'granted'
    });
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA_MEASUREMENT_ID);
    document.head.appendChild(s);
    window.gtag('js', new Date());
    window.gtag('config', GA_MEASUREMENT_ID, { anonymize_ip: true });
  }

  function initConsentBar() {
    var bar = document.getElementById('consent-bar');
    if (!bar) return;

    var saved = null;
    try { saved = localStorage.getItem(CONSENT_KEY); } catch (e) {}

    if (saved === 'granted') {
      loadGoogleAnalytics();
    } else if (saved !== 'denied') {
      bar.classList.add('visible');
    }

    var acceptBtn = document.getElementById('consent-accept');
    var declineBtn = document.getElementById('consent-decline');
    var reopenBtn = document.getElementById('consent-reopen');

    if (acceptBtn) {
      acceptBtn.addEventListener('click', function () {
        try { localStorage.setItem(CONSENT_KEY, 'granted'); } catch (e) {}
        bar.classList.remove('visible');
        loadGoogleAnalytics();
      });
    }
    if (declineBtn) {
      declineBtn.addEventListener('click', function () {
        try { localStorage.setItem(CONSENT_KEY, 'denied'); } catch (e) {}
        bar.classList.remove('visible');
        if (typeof window.gtag === 'function') {
          window.gtag('consent', 'update', { analytics_storage: 'denied' });
        }
      });
    }
    if (reopenBtn) {
      reopenBtn.addEventListener('click', function () {
        bar.classList.add('visible');
      });
    }
  }

  /* ---- 2. Navigation (Scroll Shadow, Dropdown, Mobile Drawer) ---- */
  function initNavigation() {
    var nav = document.getElementById('site-nav');
    if (nav) {
      window.addEventListener('scroll', function () {
        nav.classList.toggle('scrolled', window.scrollY > 16);
      }, { passive: true });
    }

    // Desktop dropdown
    var dropdown = document.getElementById('nav-dropdown');
    var ddBtn = document.getElementById('nav-dropdown-btn');
    if (dropdown && ddBtn) {
      ddBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = dropdown.classList.toggle('open');
        ddBtn.setAttribute('aria-expanded', String(isOpen));
      });
      document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target)) {
          dropdown.classList.remove('open');
          ddBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // Mobile drawer
    var mobileBtn = document.getElementById('mobile-menu-btn');
    var closeBtn = document.getElementById('mobile-close-btn');
    var mobileMenu = document.getElementById('mobile-menu');

    function setMobileOpen(open) {
      if (!mobileMenu || !mobileBtn) return;
      mobileMenu.classList.toggle('open', open);
      mobileBtn.setAttribute('aria-expanded', String(open));
      document.body.style.overflow = open ? 'hidden' : '';
    }

    if (mobileBtn && mobileMenu) {
      mobileBtn.addEventListener('click', function () {
        setMobileOpen(!mobileMenu.classList.contains('open'));
      });
    }
    if (closeBtn) {
      closeBtn.addEventListener('click', function () { setMobileOpen(false); });
    }
    if (mobileMenu) {
      mobileMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () { setMobileOpen(false); });
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        if (dropdown && ddBtn) {
          dropdown.classList.remove('open');
          ddBtn.setAttribute('aria-expanded', 'false');
        }
        setMobileOpen(false);
        closeModal();
      }
    });
  }

  /* ---- 3. Accessible Accordions & Team Bio Toggles ---- */
  function initAccordions() {
    document.querySelectorAll('.accordion-trigger').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var panelId = btn.getAttribute('aria-controls');
        var panel = panelId ? document.getElementById(panelId) : btn.nextElementSibling;
        if (!panel) return;

        var isExpanded = btn.getAttribute('aria-expanded') === 'true';
        var group = btn.closest('[data-accordion-single="true"]');
        if (group && !isExpanded) {
          group.querySelectorAll('.accordion-trigger[aria-expanded="true"]').forEach(function (otherBtn) {
            var otherId = otherBtn.getAttribute('aria-controls');
            var otherPanel = otherId ? document.getElementById(otherId) : otherBtn.nextElementSibling;
            otherBtn.setAttribute('aria-expanded', 'false');
            if (otherPanel) otherPanel.classList.remove('open');
          });
        }

        btn.setAttribute('aria-expanded', String(!isExpanded));
        panel.classList.toggle('open', !isExpanded);
      });
    });

    document.querySelectorAll('.bio-toggle-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var panelId = btn.getAttribute('aria-controls');
        var panel = panelId ? document.getElementById(panelId) : null;
        if (!panel) return;
        var isExpanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!isExpanded));
        panel.classList.toggle('open', !isExpanded);
        var label = btn.querySelector('.bio-btn-label');
        if (label) {
          label.textContent = !isExpanded ? 'Menej informácií' : 'Moja vízia';
        }
      });
    });
  }

  /* ---- 4. Lightbox Modal & Proposals Carousel ---- */
  var autoScrollTimer = null;

  function openModal(src, alt) {
    var modal = document.getElementById('image-modal');
    var img = document.getElementById('modal-image');
    if (!modal || !img || !src) return;
    img.src = src;
    img.alt = alt || 'Detail návrhu';
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    stopAutoScroll();
    var closeBtn = modal.querySelector('.modal-close');
    if (closeBtn) closeBtn.focus();
  }

  function closeModal() {
    var modal = document.getElementById('image-modal');
    var img = document.getElementById('modal-image');
    if (!modal || !modal.classList.contains('open')) return;
    modal.classList.remove('open');
    if (img) img.src = '';
    document.body.style.overflow = '';
    startAutoScroll();
  }

  function startAutoScroll() {
    var track = document.getElementById('carousel-track');
    if (!track || !track.firstElementChild) return;
    stopAutoScroll();
    autoScrollTimer = setInterval(function () {
      var step = track.firstElementChild.offsetWidth + 20;
      var maxScroll = track.scrollWidth - track.clientWidth;
      if (track.scrollLeft >= maxScroll - 10) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: step, behavior: 'smooth' });
      }
    }, 5500);
  }

  function stopAutoScroll() {
    if (autoScrollTimer) {
      clearInterval(autoScrollTimer);
      autoScrollTimer = null;
    }
  }

  function initCarouselAndModal() {
    var modal = document.getElementById('image-modal');
    if (modal) {
      var closeBtn = modal.querySelector('.modal-close');
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
      });
    }

    document.querySelectorAll('[data-modal-src]').forEach(function (card) {
      card.addEventListener('click', function () {
        openModal(card.getAttribute('data-modal-src'), card.getAttribute('data-modal-alt'));
      });
    });

    var track = document.getElementById('carousel-track');
    if (!track) return;

    startAutoScroll();
    track.addEventListener('mouseenter', stopAutoScroll);
    track.addEventListener('mouseleave', startAutoScroll);
    track.addEventListener('touchstart', stopAutoScroll, { passive: true });
    track.addEventListener('touchend', startAutoScroll, { passive: true });

    var btnPrev = document.getElementById('btn-prev');
    var btnNext = document.getElementById('btn-next');
    if (btnPrev) {
      btnPrev.addEventListener('click', function () {
        var step = track.firstElementChild ? track.firstElementChild.offsetWidth + 20 : 340;
        if (track.scrollLeft <= 5) {
          track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: -step, behavior: 'smooth' });
        }
      });
    }
    if (btnNext) {
      btnNext.addEventListener('click', function () {
        var step = track.firstElementChild ? track.firstElementChild.offsetWidth + 20 : 340;
        var maxScroll = track.scrollWidth - track.clientWidth;
        if (track.scrollLeft >= maxScroll - 10) {
          track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: step, behavior: 'smooth' });
        }
      });
    }
  }

  /* ---- 5. Contact Form ---- */
  function initContactForm() {
    var form = document.getElementById('contact-form');
    if (!form) return;

    var submitBtn = document.getElementById('submit-btn');
    var submitText = document.getElementById('submit-text');
    var formResult = document.getElementById('form-result');
    var toast = document.getElementById('toast-message');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (submitBtn) submitBtn.disabled = true;
      if (submitText) submitText.textContent = 'Odosielam...';
      if (formResult) {
        formResult.textContent = '';
        formResult.className = 'form-msg';
      }

      var payload = {};
      new FormData(form).forEach(function (val, key) { payload[key] = val; });

      fetch('/send_mail.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload)
      })
        .then(function (res) {
          return res.json().then(function (data) { return { ok: res.ok, data: data }; });
        })
        .then(function (result) {
          if (result.ok) {
            form.reset();
            if (formResult) {
              formResult.textContent = result.data.message || 'Správa bola úspešne odoslaná.';
              formResult.classList.add('ok');
            }
            if (toast) {
              toast.classList.add('show');
              setTimeout(function () { toast.classList.remove('show'); }, 4500);
            }
          } else {
            if (formResult) {
              formResult.textContent = result.data.message || 'Nastala chyba pri odosielaní.';
              formResult.classList.add('err');
            }
          }
        })
        .catch(function () {
          if (formResult) {
            formResult.textContent = 'Chyba pripojenia. Skúste to prosím neskôr.';
            formResult.classList.add('err');
          }
        })
        .finally(function () {
          if (submitBtn) submitBtn.disabled = false;
          if (submitText) submitText.textContent = 'Odoslať podnet';
        });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initConsentBar();
    initNavigation();
    initAccordions();
    initCarouselAndModal();
    initContactForm();
  });
})();
