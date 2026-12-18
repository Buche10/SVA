export function initManifesto() {
    const el = document.querySelector('[data-manifesto]');
    if (!el || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const words = el.textContent.trim().split(/\s+/);
    el.textContent = '';
    const spans = words.map((w, i) => {
        const s = document.createElement('span');
        s.textContent = i < words.length - 1 ? `${w} ` : w;
        s.style.transition = 'opacity 0.25s ease';
        el.appendChild(s);
        return s;
    });

    const update = () => {
        const rect = el.getBoundingClientRect();
        const ratio = Math.min(1, Math.max(0, (window.innerHeight * 0.85 - rect.top) / (rect.height + window.innerHeight * 0.35)));
        const lit = Math.ceil(ratio * spans.length);
        spans.forEach((s, idx) => {
            s.style.opacity = idx < lit ? '1' : '0.25';
        });
    };

    update();
    window.addEventListener('scroll', () => window.requestAnimationFrame(update), { passive: true });
}
