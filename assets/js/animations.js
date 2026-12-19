export function initGsapAnimations() {
  if (typeof window.gsap === 'undefined') return;
  const gsap = window.gsap;
  if (window.ScrollTrigger) {
    gsap.registerPlugin(window.ScrollTrigger);
  }

  const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced) return;

  // Hero entrance animation
  const heroTargets = document.querySelectorAll('.hero-animate');
  if (heroTargets.length > 0) {
    gsap.from(heroTargets, {
      y: 24,
      opacity: 0,
      duration: 0.75,
      stagger: 0.1,
      ease: 'power3.out',
      clearProps: 'transform,opacity'
    });
  }

  // Scroll-triggered staggered cards
  document.querySelectorAll('.reveal-grid').forEach((grid) => {
    const cards = grid.querySelectorAll('.bio-card, .reveal-item');
    if (cards.length === 0) return;
    gsap.from(cards, {
      scrollTrigger: {
        trigger: grid,
        start: 'top 86%',
        once: true
      },
      y: 26,
      opacity: 0,
      duration: 0.65,
      stagger: 0.08,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
  });

  // Animated stat counters
  document.querySelectorAll('[data-count-to]').forEach((el) => {
    const target = Number(el.getAttribute('data-count-to'));
    const suffix = el.getAttribute('data-count-suffix') || '';
    if (Number.isNaN(target)) return;

    const obj = { val: 0 };
    gsap.to(obj, {
      val: target,
      duration: 1.4,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 88%',
        once: true
      },
      onUpdate: () => {
        el.textContent = Math.round(obj.val).toLocaleString() + suffix;
      }
    });
  });
}
