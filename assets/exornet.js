/**
 * exornet.js — Theme Toggle, 1.2s Decoy Reveal, and Subtle Scroll-Reveal Animations.
 */
(function () {
  const root = document.documentElement;
  const saved = localStorage.getItem('exornet-theme');
  if (saved === 'light' || saved === 'dark') {
    root.setAttribute('data-theme', saved);
  }

  const toggleBtn = document.getElementById('themeToggleBtn');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      root.setAttribute('data-theme', next);
      localStorage.setItem('exornet-theme', next);
    });
  }

  // 1.2-Second Decoy Splash Reveal on Home (click/tap skips immediately)
  const splash = document.getElementById('decoySplash');
  if (splash) {
    let done = false;
    const dismiss = () => {
      if (done) return;
      done = true;
      splash.classList.add('dismissed');
      setTimeout(() => { splash.style.display = 'none'; }, 480);
    };
    splash.addEventListener('click', dismiss);
    setTimeout(dismiss, 1200);
  }

  // Preload-First Skeleton -> Calm Borderless Rotating Hero Visuals
  const rotator = document.getElementById('heroRotator');
  if (rotator) {
    const slides = Array.from(rotator.querySelectorAll('.hero-slide'));
    const imgs = slides.map(s => s.querySelector('img')).filter(Boolean);
    const dots = Array.from(document.querySelectorAll('.hero-dot'));
    const capBar = document.getElementById('heroCaptionBar');
    const capEl = document.getElementById('heroCaption');
    let cur = 0;
    let paused = false;

    const show = (i) => {
      cur = (i + slides.length) % slides.length;
      slides.forEach((s, idx) => s.classList.toggle('active', idx === cur));
      dots.forEach((d, idx) => d.classList.toggle('active', idx === cur));
      if (capEl && slides[cur]?.dataset.caption) {
        capEl.textContent = slides[cur].dataset.caption;
      }
    };

    const waitImg = (img) => {
      if (img.complete && img.naturalWidth > 0) {
        return img.decode ? img.decode().catch(() => {}) : Promise.resolve();
      }
      return new Promise((res) => {
        img.addEventListener('load', () => (img.decode ? img.decode().catch(() => {}).finally(res) : res()), { once: true });
        img.addEventListener('error', res, { once: true });
      });
    };

    Promise.all(imgs.map(waitImg)).then(() => {
      rotator.classList.add('ready');
      if (capBar) capBar.classList.add('ready');
      dots.forEach((d, idx) => d.addEventListener('click', () => show(idx)));
      rotator.addEventListener('mouseenter', () => { paused = true; });
      rotator.addEventListener('mouseleave', () => { paused = false; });

      setInterval(() => {
        if (!paused) show(cur + 1);
      }, 2500);
    });
  }

  // Shimmer skeleton fade-in for secondary evidence visuals once decoded
  document.querySelectorAll('.evidence-shot').forEach((wrap) => {
    const img = wrap.querySelector('img');
    if (!img) return;
    const revealImg = () => {
      wrap.classList.remove('skeleton-shimmer');
      wrap.classList.add('loaded');
    };
    if (img.complete && img.naturalWidth > 0) revealImg();
    else img.addEventListener('load', revealImg, { once: true });
  });

  // Subtle IntersectionObserver Scroll Reveal
  const els = Array.from(document.querySelectorAll('.reveal'));
  if (!els.length) return;
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
    els.forEach((el) => io.observe(el));
  } else {
    els.forEach((el) => el.classList.add('in-view'));
  }
})();
