export function initHeader() {
    const header = document.getElementById('site-header');
    if (!header) {
        return;
    }

    const update = () => {
        header.classList.toggle('is-compact', window.scrollY > 80);
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
}
