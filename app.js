(() => {
  const loader = document.getElementById('siteLoader');
  window.addEventListener('load', () => setTimeout(() => loader?.classList.add('done'), 320));
  setTimeout(() => loader?.classList.add('done'), 2200);

  document.querySelectorAll('.image-handler').forEach(slot => {
    const img = slot.querySelector('img');
    const guide = slot.querySelector('.image-guide');
    if (!img) return;
    img.addEventListener('load', () => { if (img.naturalWidth > 0 && guide) guide.style.display = 'none'; });
    img.addEventListener('error', () => { img.style.display = 'none'; if (guide) guide.style.display = 'flex'; });
    if (img.complete) {
      if (img.naturalWidth > 0 && guide) guide.style.display = 'none';
      else { img.style.display = 'none'; if (guide) guide.style.display = 'flex'; }
    }
  });

  const logo = document.querySelector('.logo-handler');
  const logoImg = logo?.querySelector('img');
  const logoGuide = logo?.querySelector('.logo-guide');
  if (logoImg) {
    logoImg.addEventListener('load', () => { if (logoImg.naturalWidth > 0 && logoGuide) logoGuide.style.display = 'none'; });
    logoImg.addEventListener('error', () => { logoImg.style.display = 'none'; if (logoGuide) logoGuide.style.display = 'flex'; });
    if (logoImg.complete && logoImg.naturalWidth > 0 && logoGuide) logoGuide.style.display = 'none';
  }

  const menuButton = document.getElementById('menuButton');
  const mobileNav = document.getElementById('mobileNav');
  if (menuButton && mobileNav) {
    const close = () => { mobileNav.classList.remove('open'); mobileNav.setAttribute('aria-hidden','true'); menuButton.setAttribute('aria-expanded','false'); menuButton.setAttribute('aria-label','Open navigation'); };
    menuButton.addEventListener('click', () => {
      const open = mobileNav.classList.toggle('open');
      mobileNav.setAttribute('aria-hidden', String(!open));
      menuButton.setAttribute('aria-expanded', String(open));
      menuButton.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    });
    mobileNav.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
    document.addEventListener('click', e => { if (!mobileNav.contains(e.target) && !menuButton.contains(e.target)) close(); });
  }

  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const counters = document.querySelectorAll('[data-count]');
  const animateCounter = el => {
    if (el.dataset.counted === 'true') return;
    el.dataset.counted = 'true';
    const target = Number(el.dataset.count || 0);
    const duration = 1750, start = performance.now();
    const tick = now => {
      const progress = Math.min((now - start) / duration, 1);
      el.textContent = (el.dataset.prefix || '') + Math.floor(target * (1 - Math.pow(1 - progress, 3))).toLocaleString() + (el.dataset.suffix || '');
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        if (entry.target.matches('[data-count]')) animateCounter(entry.target);
        entry.target.querySelectorAll?.('[data-count]').forEach(animateCounter);
        observer.unobserve(entry.target);
      }
    }), {threshold:.12});
    document.querySelectorAll('.reveal, [data-count]').forEach(el => observer.observe(el));
  } else {
    document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
    counters.forEach(animateCounter);
  }
})();
