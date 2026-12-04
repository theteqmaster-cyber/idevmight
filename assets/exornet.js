/**
 * exornet.js — Clean Theme Toggle & 1.2-Second Decoy Splash Reveal Controller.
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
})();

