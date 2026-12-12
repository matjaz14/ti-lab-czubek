(function () {
  var elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  function showAll() {
    elements.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  var reducedMotion = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (reducedMotion || !('IntersectionObserver' in window)) {
    showAll();
    return;
  }

  var observer = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        obs.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -32px 0px'
  });

  elements.forEach(function (el) {
    observer.observe(el);
  });
})();
