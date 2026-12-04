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
      }, 3000);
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

  // Smooth Scroll Progress Bar + Subtle Parallax Drift on Emblem & Brand Cover
  const progressBar = document.getElementById('scrollProgress');
  const ambientEmblem = document.getElementById('ambientEmblem');
  const parallaxArt = document.getElementById('brandParallaxImg');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let scrollTick = false;
  const onScroll = () => {
    if (scrollTick) return;
    scrollTick = true;
    requestAnimationFrame(() => {
      const y = window.scrollY || 0;
      const docH = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      const pct = Math.min(100, Math.max(0, (y / docH) * 100));
      if (progressBar) progressBar.style.width = pct.toFixed(2) + '%';
      if (!reducedMotion) {
        if (ambientEmblem) {
          ambientEmblem.style.transform = `translate3d(0, ${(y * -0.06).toFixed(1)}px, 0) rotate(${(y * 0.008).toFixed(2)}deg)`;
        }
        if (parallaxArt) {
          const rect = parallaxArt.getBoundingClientRect();
          const centerOffset = (rect.top + rect.height / 2 - window.innerHeight / 2) / window.innerHeight;
          const shift = Math.max(-22, Math.min(22, centerOffset * 28));
          const scale = 1.04 - Math.min(0.04, Math.abs(centerOffset) * 0.04);
          parallaxArt.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0) scale(${scale.toFixed(3)})`;
        }
      }
      scrollTick = false;
    });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Animated Stat Counters on Scroll (21%, $1.2B, 8.12%)
  const statEls = Array.from(document.querySelectorAll('[data-count-to]'));
  const runCounter = (el) => {
    const target = parseFloat(el.dataset.countTo || '0');
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    const decimals = Number(el.dataset.decimals || '0');
    if (reducedMotion) {
      el.textContent = prefix + target.toFixed(decimals) + suffix;
      return;
    }
    const start = performance.now();
    const dur = 950;
    const step = (now) => {
      const p = Math.min(1, (now - start) / dur);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = prefix + (target * eased).toFixed(decimals) + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  // Subtle IntersectionObserver Scroll Reveal + Stat Triggers
  const els = Array.from(document.querySelectorAll('.reveal'));
  if ('IntersectionObserver' in window && !reducedMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -36px 0px' });
    els.forEach((el) => io.observe(el));

    if (statEls.length) {
      const sio = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            sio.unobserve(entry.target);
          }
        });
      }, { threshold: 0.35 });
      statEls.forEach((el) => sio.observe(el));
    }
  } else {
    els.forEach((el) => el.classList.add('in-view'));
  }
})();
