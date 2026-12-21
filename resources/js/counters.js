// Contadores de la franja de cifras. El HTML ya trae el valor final: la animación
// solo se agrega si hay JavaScript y la persona no pidió reducir el movimiento.
export function initCounters() {
    const items = document.querySelectorAll('[data-contador]');
    if (!items.length || !('IntersectionObserver' in window)
        || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const animate = (el) => {
        const target = Number(el.dataset.contador) || 0;
        const start = performance.now();
        const duration = 1400;
        const step = (now) => {
            const t = Math.min(1, (now - start) / duration);
            el.textContent = String(Math.round(target * (1 - Math.pow(1 - t, 3))));
            if (t < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animate(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.6 });

    items.forEach((el) => observer.observe(el));
}
