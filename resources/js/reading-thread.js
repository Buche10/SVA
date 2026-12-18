import { progress } from './progress';

export function initReadingThread() {
    const el = document.getElementById('reading-thread');
    if (!el) {
        return;
    }

    let ticking = false;
    const update = () => {
        ticking = false;
        const p = progress(window.scrollY, document.documentElement.scrollHeight, window.innerHeight);
        el.style.setProperty('--progreso', p.toFixed(4));
    };

    update();
    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(update);
        }
    }, { passive: true });
}
