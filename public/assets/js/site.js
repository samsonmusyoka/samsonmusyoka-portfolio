(() => {
  'use strict';
  const root = document.documentElement;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const connection = navigator.connection || {};
  const storedAnimation = localStorage.getItem('sm-animation');
  const storedLowData = localStorage.getItem('sm-low-data');
  const state = {
    animated: storedAnimation ? storedAnimation === '1' : true,
    lowData: storedLowData ? storedLowData === '1' : /(^|\/)2g$|(^|\/)3g$/.test(connection.effectiveType || '') || connection.saveData === true
  };

  const themeButton = document.querySelector('[data-theme-toggle]');
  if (themeButton) themeButton.addEventListener('click', () => {
    const next = root.dataset.theme === 'light' ? 'dark' : 'light';
    root.dataset.theme = next;
    localStorage.setItem('sm-theme', next);
  });

  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (navToggle && nav) navToggle.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', String(open));
  });
  if (nav) nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    nav.classList.remove('open');
    if (navToggle) navToggle.setAttribute('aria-expanded', 'false');
  }));

  const video = document.querySelector('[data-hero-video]');
  const hero = document.querySelector('[data-hero]');
  if (video && hero) {
    video.muted = true;
    const canPlay = () => !reduced.matches && !state.lowData && state.animated && connection.saveData !== true;
    const sync = () => {
      if (canPlay()) {
        video.style.display = '';
        const promise = video.play();
        if (promise) promise.catch(() => { video.style.display = 'none'; hero.classList.add('no-video'); });
      } else {
        video.pause();
        video.style.display = 'none';
        hero.classList.add('no-video');
      }
    };
    video.addEventListener('error', () => { video.style.display = 'none'; hero.classList.add('no-video'); });
    reduced.addEventListener?.('change', sync);
    sync();

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) video.pause();
          else if (canPlay()) video.play().catch(() => {});
        });
      }, { threshold: 0.05 }).observe(hero);
    }
    document.addEventListener('visibilitychange', () => document.hidden ? video.pause() : sync());
    const backgroundButton = document.querySelector('[data-toggle-animation]');
    if (backgroundButton) backgroundButton.addEventListener('click', () => {
      state.animated = !state.animated;
      localStorage.setItem('sm-animation', state.animated ? '1' : '0');
      backgroundButton.setAttribute('aria-pressed', String(state.animated));
      sync();
    });
    const dataButton = document.querySelector('[data-toggle-data]');
    if (dataButton) dataButton.addEventListener('click', () => {
      state.lowData = !state.lowData;
      localStorage.setItem('sm-low-data', state.lowData ? '1' : '0');
      dataButton.setAttribute('aria-pressed', String(state.lowData));
      sync();
    });
  }

  if ('IntersectionObserver' in window && !reduced.matches) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('revealed'); observer.unobserve(entry.target); }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('[data-reveal]').forEach(el => observer.observe(el));
  } else {
    document.querySelectorAll('[data-reveal]').forEach(el => el.classList.add('revealed'));
  }

  document.querySelectorAll('[data-counter]').forEach(el => {
    const rawTarget = el.dataset.counter || '';
    const target = Number(rawTarget);
    const suffix = el.dataset.suffix || '';
    const fallback = el.textContent;
    if (reduced.matches || Number.isNaN(target)) { el.textContent = fallback; return; }
    const decimals = (rawTarget.split('.')[1] || '').length;
    let started = false;
    const run = () => {
      if (started) return;
      started = true;
      const start = performance.now();
      const tick = now => {
        const progress = Math.min((now - start) / 1200, 1);
        const current = target * (1 - Math.pow(1 - progress, 3));
        el.textContent = current.toFixed(decimals) + suffix;
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) { run(); }
    }).observe(el); else run();
  });

  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', event => {
      form.querySelectorAll('[required]').forEach(field => {
        if (!field.checkValidity()) { field.reportValidity(); event.preventDefault(); return; }
      });
    });
  });

  document.querySelectorAll('[data-flash-timeout]').forEach(toast => setTimeout(() => toast.remove(), 6000));
})();
