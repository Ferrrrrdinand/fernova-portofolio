// ============================================================================
// SCREEN / VIEWPORT SENSOR (AUTO-DETECTS MOBILE UI VS COMPUTER UI)
// ============================================================================

(function initViewportSensor() {
  const MOBILE_BREAKPOINT = 960;
  const sensorBadge = document.getElementById('uiSensorBadge');
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const hudNav = document.querySelector('.hud-nav');

  function detectUIMode() {
    const isNarrow = window.innerWidth <= MOBILE_BREAKPOINT;
    const isCoarseTouch = window.matchMedia('(pointer: coarse)').matches && window.innerWidth <= 1024;
    const mode = isNarrow || isCoarseTouch ? 'mobile' : 'desktop';

    document.body.setAttribute('data-ui-mode', mode);
    if (sensorBadge) {
      sensorBadge.textContent = mode === 'mobile' ? 'UI: MOBILE' : 'UI: COMPUTER';
    }
    if (mode === 'desktop' && hudNav) {
      hudNav.classList.remove('mobile-open');
    }
  }

  mobileMenuBtn?.addEventListener('click', () => {
    if (!hudNav) return;
    const isOpen = hudNav.classList.toggle('mobile-open');
    mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
  });

  // Close mobile menu when a link is clicked
  hudNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      hudNav.classList.remove('mobile-open');
      mobileMenuBtn?.setAttribute('aria-expanded', 'false');
    });
  });

  window.addEventListener('resize', detectUIMode);
  detectUIMode();
})();
