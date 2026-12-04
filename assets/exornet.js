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
