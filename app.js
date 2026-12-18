(() => {
  const menuToggle = document.getElementById('menuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  const closeMenu = () => {
    mobileMenu.classList.remove('open');
    mobileMenu.setAttribute('aria-hidden', 'true');
    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.setAttribute('aria-label', 'Open menu');
  };
  menuToggle.addEventListener('click', () => {
    const isOpen = mobileMenu.classList.toggle('open');
    mobileMenu.setAttribute('aria-hidden', String(!isOpen));
    menuToggle.setAttribute('aria-expanded', String(isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
  });
  mobileMenu.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));

  document.getElementById('year').textContent = new Date().getFullYear();

  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  const storyTrack = document.getElementById('storyTrack');
  let storyIndex = 0;
  const getVisibleStories = () => window.innerWidth <= 700 ? 1 : window.innerWidth <= 900 ? 2 : 3;
  const moveStories = direction => {
    const max = Math.max(0, storyTrack.children.length - getVisibleStories());
    storyIndex = Math.min(max, Math.max(0, storyIndex + direction));
    const card = storyTrack.children[0];
    const gap = parseFloat(getComputedStyle(storyTrack).columnGap) || 0;
    storyTrack.style.transform = `translateX(-${storyIndex * (card.getBoundingClientRect().width + gap)}px)`;
  };
  document.getElementById('prevStory').addEventListener('click', () => moveStories(-1));
  document.getElementById('nextStory').addEventListener('click', () => moveStories(1));
  window.addEventListener('resize', () => { storyIndex = 0; storyTrack.style.transform = 'translateX(0)'; });

  // The current package is a front-end prototype. No form submits or stores sensitive data.
  const toast = document.getElementById('toast');
  document.querySelectorAll('a[href="#get-started"]').forEach(link => {
    link.addEventListener('click', () => {
      toast.textContent = 'Welcome to Impactra — explore the programmes to get started.';
      toast.classList.add('show');
      window.setTimeout(() => toast.classList.remove('show'), 2600);
    });
  });
})();
