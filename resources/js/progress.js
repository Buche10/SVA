export function progress(scrollY, scrollHeight, innerHeight) {
    const max = scrollHeight - innerHeight;
    if (max <= 0) {
        return 0;
    }
    const raw = scrollY / max;
    return Math.min(1, Math.max(0, raw));
}
