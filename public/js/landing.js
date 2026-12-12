const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');

if ('IntersectionObserver' in window) {
    const revealCards = new IntersectionObserver((entries, observer) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        }
    }, { threshold: 0.2 });

    document.querySelectorAll('[data-reveal]').forEach((card) => revealCards.observe(card));
}

const preview = document.querySelector('.location-card');
let frame = 0;

function updatePreview() {
    if (!frame) {
        frame = window.requestAnimationFrame(() => {
            const distance = motion.matches ? Math.min(window.scrollY * 0.045, 16) : 0;
            preview.style.setProperty('--drift', `${distance}px`);
            frame = 0;
        });
    }
}

window.addEventListener('scroll', updatePreview, { passive: true });
motion.addEventListener('change', updatePreview);
updatePreview();
