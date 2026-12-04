/**
 * EXORNET — Teqmaster (mphathisi.com) Visual Chrome Engine
 * Theme toggle, lightweight emerald/cyan particle canvas, and kinetic letter convergence.
 */

document.addEventListener('DOMContentLoaded', () => {
  initThemeSystem();
  initAmbientParticles();
  initKineticTitleAnimation();
});

function initThemeSystem() {
  const btn = document.getElementById('themeToggleBtn');
  const html = document.documentElement;
  const saved = localStorage.getItem('exornet_theme');
  html.setAttribute('data-theme', saved || 'dark');

  if (btn) {
    btn.addEventListener('click', () => {
      const next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      html.setAttribute('data-theme', next);
      localStorage.setItem('exornet_theme', next);
    });
  }
}

function initAmbientParticles() {
  const canvas = document.getElementById('particleCanvas');
  if (!canvas) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    canvas.style.display = 'none';
    return;
  }

  const ctx = canvas.getContext('2d');
  let width = 0, height = 0, particles = [], rafId = null;
  let isLight = document.documentElement.getAttribute('data-theme') === 'light';
  const mouse = { x: -1000, y: -1000, radius: 120, radiusSq: 14400 };
  const connectDistSq = 12100;

  new MutationObserver(() => {
    isLight = document.documentElement.getAttribute('data-theme') === 'light';
  }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });

  class Particle {
    constructor() {
      this.x = Math.random() * width;
      this.y = Math.random() * height;
      this.baseX = this.x;
      this.baseY = this.y;
      this.size = Math.random() * 1.6 + 0.9;
      this.vx = (Math.random() - 0.5) * 0.28;
      this.vy = (Math.random() - 0.5) * 0.28;
      this.density = (Math.random() * 10) + 6;
      this.isEmerald = Math.random() > 0.4;
    }
    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = this.isEmerald
        ? (isLight ? 'rgba(5, 150, 105, 0.35)' : 'rgba(16, 185, 129, 0.32)')
        : (isLight ? 'rgba(2, 132, 199, 0.3)' : 'rgba(6, 182, 212, 0.28)');
      ctx.fill();
    }
    update() {
      this.baseX += this.vx;
      this.baseY += this.vy;
      if (this.baseX < 0 || this.baseX > width) this.vx *= -1;
      if (this.baseY < 0 || this.baseY > height) this.vy *= -1;
      const dx = mouse.x - this.x, dy = mouse.y - this.y;
      const distSq = dx * dx + dy * dy;
      if (distSq < mouse.radiusSq && distSq > 0.01) {
        const distance = Math.sqrt(distSq);
        const force = (mouse.radius - distance) / mouse.radius;
        this.x -= (dx / distance) * force * this.density;
        this.y -= (dy / distance) * force * this.density;
      } else {
        this.x -= (this.x - this.baseX) * 0.04;
        this.y -= (this.y - this.baseY) * 0.04;
      }
    }
  }

  function resize() {
    width = canvas.width = window.innerWidth;
    height = canvas.height = window.innerHeight;
    particles = [];
    const maxCount = width < 768 ? 16 : 30;
    const count = Math.min(Math.floor((width * height) / 38000), maxCount);
    for (let i = 0; i < count; i++) particles.push(new Particle());
  }

  function animate() {
    if (document.hidden) { rafId = null; return; }
    ctx.clearRect(0, 0, width, height);
    for (let i = 0; i < particles.length; i++) {
      particles[i].update();
      particles[i].draw();
    }
    const strokePrefix = isLight ? 'rgba(5, 150, 105, ' : 'rgba(16, 185, 129, ';
    ctx.lineWidth = 0.6;
    for (let a = 0; a < particles.length; a++) {
      for (let b = a + 1; b < particles.length; b++) {
        const dx = particles[a].x - particles[b].x, dy = particles[a].y - particles[b].y;
        const distSq = dx * dx + dy * dy;
        if (distSq < connectDistSq) {
          const op = (1 - Math.sqrt(distSq) / 110) * 0.12;
          ctx.strokeStyle = strokePrefix + op.toFixed(3) + ')';
          ctx.beginPath();
          ctx.moveTo(particles[a].x, particles[a].y);
          ctx.lineTo(particles[b].x, particles[b].y);
          ctx.stroke();
        }
      }
    }
    rafId = requestAnimationFrame(animate);
  }

  document.addEventListener('visibilitychange', () => { if (!document.hidden && !rafId) animate(); });
  window.addEventListener('resize', resize);
  window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }, { passive: true });
  window.addEventListener('mouseleave', () => { mouse.x = -1000; mouse.y = -1000; });
  resize();
  animate();
}

function initKineticTitleAnimation() {
  const title = document.getElementById('kineticHeroTitle');
  if (!title) return;
  const letters = title.querySelectorAll('.kinetic-letter');
  if (!letters.length) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  let isAnimating = false;
  function runEntropySequence() {
    if (isAnimating) return;
    isAnimating = true;
    letters.forEach((letter, idx) => {
      const xOff = (idx % 2 === 0 ? -1 : 1) * (28 + Math.random() * 48);
      const yOff = (idx % 3 === 0 ? -1 : 1) * (30 + Math.random() * 46);
      const rot = (Math.random() - 0.5) * 38;
      letter.style.transition = 'none';
      letter.style.transform = `translate3d(${xOff}px, ${yOff}px, 0) rotate(${rot}deg) scale(0.82)`;
      letter.style.opacity = '0.45';
      letter.style.filter = 'blur(4px)';
      letter.style.color = '#06b6d4';
      letter.classList.remove('locked-in');
    });
    void title.offsetWidth;
    setTimeout(() => {
      letters.forEach((letter, idx) => {
        setTimeout(() => {
          letter.style.transition = 'transform 0.85s cubic-bezier(0.16, 1.18, 0.35, 1), opacity 0.7s ease, filter 0.7s ease, color 0.35s ease';
          letter.style.transform = 'translate3d(0, 0, 0) rotate(0deg) scale(1)';
          letter.style.opacity = '1';
          letter.style.filter = 'blur(0)';
          letter.style.color = '';
        }, idx * 60);
      });
      setTimeout(() => {
        letters.forEach((letter, idx) => {
          setTimeout(() => {
            letter.classList.add('locked-in');
            setTimeout(() => letter.classList.remove('locked-in'), 420);
          }, idx * 42);
        });
        setTimeout(() => { isAnimating = false; }, letters.length * 42 + 450);
      }, letters.length * 60 + 780);
    }, 90);
  }

  runEntropySequence();
  title.addEventListener('click', runEntropySequence);
}
