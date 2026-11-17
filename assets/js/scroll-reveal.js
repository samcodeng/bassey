(() => {
  const elements = document.querySelectorAll(".wow");
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  function reveal(element) {
    const delay = element.dataset.wowDelay;
    if (delay) element.style.animationDelay = delay;
    element.classList.add("animated");
  }

  if (reducedMotion.matches || !("IntersectionObserver" in window)) {
    elements.forEach(reveal);
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        reveal(entry.target);
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.12 },
  );

  elements.forEach((element) => observer.observe(element));
})();
