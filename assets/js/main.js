(() => {
  // Preloader
  const preloader = document.getElementById('preloader');
  if (preloader) {
    const hide = () => {
      preloader.classList.add('is-hidden');
      window.setTimeout(() => preloader.remove(), 400);
    };

    // If already loaded (bfcache / very fast loads)
    if (document.readyState === 'complete') {
      hide();
    } else {
      window.addEventListener('load', hide, { once: true });
      window.setTimeout(hide, 3500);
    }
  }

  const slider = document.querySelector('[data-slider]');
  if (!slider) return;

  const track = slider.querySelector('[data-slider-track]');
  const prevBtn = slider.querySelector('[data-slider-prev]');
  const nextBtn = slider.querySelector('[data-slider-next]');
  const dotsWrap = slider.querySelector('[data-slider-dots]');

  if (!track || !prevBtn || !nextBtn || !dotsWrap) return;

  const slides = Array.from(track.querySelectorAll('.slide'));
  if (slides.length === 0) return;

  const getSlideWidth = () => {
    const first = slides[0];
    const rect = first.getBoundingClientRect();
    const style = window.getComputedStyle(track);
    const gap = parseFloat(style.columnGap || style.gap || '0') || 0;
    return rect.width + gap;
  };

  const clampIndex = (i) => {
    const max = slides.length - 1;
    return Math.max(0, Math.min(max, i));
  };

  let index = 0;
  let autoTimer = null;

  const setCurrentDot = () => {
    const dots = Array.from(dotsWrap.querySelectorAll('.dot'));
    dots.forEach((d, i) => d.setAttribute('aria-current', i === index ? 'true' : 'false'));
  };

  const goTo = (i, behavior = 'smooth') => {
    index = clampIndex(i);
    const left = getSlideWidth() * index;
    track.scrollTo({ left, behavior });
    setCurrentDot();
  };

  const buildDots = () => {
    dotsWrap.innerHTML = '';
    slides.forEach((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'dot';
      b.setAttribute('aria-label', `Go to slide ${i + 1}`);
      b.addEventListener('click', () => {
        stopAuto();
        goTo(i);
        startAuto();
      });
      dotsWrap.appendChild(b);
    });
    setCurrentDot();
  };

  const stopAuto = () => {
    if (autoTimer) window.clearInterval(autoTimer);
    autoTimer = null;
  };

  const startAuto = () => {
    stopAuto();
    autoTimer = window.setInterval(() => {
      const next = (index + 1) % slides.length;
      goTo(next);
    }, 5200);
  };

  prevBtn.addEventListener('click', () => {
    stopAuto();
    goTo(index - 1);
    startAuto();
  });

  nextBtn.addEventListener('click', () => {
    stopAuto();
    goTo(index + 1);
    startAuto();
  });

  // Keep index in sync if user scrolls manually
  let scrollTimer = null;
  track.addEventListener('scroll', () => {
    if (scrollTimer) window.clearTimeout(scrollTimer);
    scrollTimer = window.setTimeout(() => {
      const w = getSlideWidth();
      if (w <= 0) return;
      const i = Math.round(track.scrollLeft / w);
      index = clampIndex(i);
      setCurrentDot();
    }, 120);
  }, { passive: true });

  window.addEventListener('resize', () => {
    goTo(index, 'auto');
  });

  buildDots();
  startAuto();
})();

// Footer year + register form submit (static site)
(function () {
  const year = document.getElementById('year');
  if (year) year.textContent = String(new Date().getFullYear());

  const form = document.getElementById('registerForm');
  if (!form) return;

  const alertBox = document.getElementById('formAlert');
  const submitBtn = form.querySelector('button[type="submit"]');

  const showAlert = (kind, html) => {
    if (!alertBox) return;
    alertBox.hidden = false;
    alertBox.classList.remove('alert--ok', 'alert--error');
    alertBox.classList.add(kind === 'ok' ? 'alert--ok' : 'alert--error');
    alertBox.innerHTML = html;
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const fd = new FormData(form);
    const payload = Object.fromEntries(fd.entries());

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.dataset._label = submitBtn.textContent || '';
      submitBtn.textContent = 'Sending…';
    }

    try {
      const resp = await fetch('/api/submit', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const data = await resp.json().catch(() => ({}));
      if (!resp.ok || !data.ok) {
        showAlert('error', '<strong>Something went wrong.</strong> Please try again in a moment.');
      } else {
        showAlert('ok', '<strong>You\u2019re in!</strong> We\u2019ll email you updates and next steps.');
        form.reset();
      }

      if (alertBox) alertBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (_) {
      showAlert('error', '<strong>Network error.</strong> Please try again.');
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = submitBtn.dataset._label || 'Send';
      }
    }
  });
})();

// Reveal-on-scroll (lightweight + respects reduced motion)
(function () {
  try {
    const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) return;

    const candidates = document.querySelectorAll(
      '.section, .hero__copy, .hero__card, .feature, .slide, .trainer, .iconCard'
    );

    const nodes = Array.from(candidates).filter((el) => el && !el.classList.contains('reveal'));
    nodes.forEach((el, i) => {
      el.classList.add('reveal');
      const delay = Math.min(i * 60, 420);
      el.style.setProperty('--reveal-delay', `${delay}ms`);
    });

    if (!('IntersectionObserver' in window)) {
      nodes.forEach((el) => el.classList.add('is-visible'));
      return;
    }

    const io = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        }
      },
      { root: null, rootMargin: '0px 0px -12% 0px', threshold: 0.08 }
    );

    nodes.forEach((el) => io.observe(el));
  } catch (_) {
    // no-op
  }
})();
