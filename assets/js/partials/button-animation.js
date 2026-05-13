export function initializeButtonAnimations() {
  document.querySelectorAll(".cta-btn-desktop").forEach(btn => {
    const svg = btn.querySelector("svg");
    const span = btn.querySelector("span");

    let attempts = 0;
    const maxAttempts = 50; // ~1 second max

    const calculate = () => {
      attempts++;

      // Wait until button is visible and measurable
      if (
        btn.offsetWidth === 0 ||
        btn.offsetHeight === 0 ||
        !svg ||
        !span
      ) {
        if (attempts < maxAttempts) {
          requestAnimationFrame(calculate);
        }
        return;
      }

      const svgWidth = svg.getBoundingClientRect().width;
      const spanWidth = span.getBoundingClientRect().width;

      // Still 0? Retry.
      if ((svgWidth === 0 || spanWidth === 0) && attempts < maxAttempts) {
        requestAnimationFrame(calculate);
        return;
      }

      // If STILL 0, we stop
      if (svgWidth === 0 || spanWidth === 0) {
        console.warn("Button dimensions not ready after retries:", btn);
        return;
      }

      // Compute gap
      const computedStyle = window.getComputedStyle(btn);
      const gapValue = computedStyle.gap || computedStyle.columnGap || "12px";
      const gap = parseFloat(gapValue) || 12;

      // Set CSS variables
      btn.style.setProperty("--svg-move-distance", `${spanWidth + gap}px`);
      btn.style.setProperty("--span-move-distance", `-${svgWidth + gap}px`);
    };

    // Ensure fonts are ready
    document.fonts.ready.then(() => {
      requestAnimationFrame(calculate);
    });

    // Recalculate on resize
    window.addEventListener("resize", calculate);
  });
}
