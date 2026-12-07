// Scroll reveal: elements marked data-reveal fade/slide in once visible.
// Skipped entirely for visitors who prefer reduced motion.
function initialiserReveal() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        return;
    }

    const elements = document.querySelectorAll('[data-reveal]:not(.est-visible)');
    if (!elements.length) return;

    document.documentElement.classList.add('js-reveal');

    const observateur = new IntersectionObserver((entrees) => {
        entrees.forEach((entree) => {
            if (entree.isIntersecting) {
                entree.target.classList.add('est-visible');
                observateur.unobserve(entree.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    elements.forEach((el) => {
        // Children of a [data-reveal-groupe] appear one after another.
        const groupe = el.closest('[data-reveal-groupe]');
        if (groupe) {
            const index = [...groupe.querySelectorAll('[data-reveal]')].indexOf(el);
            el.style.setProperty('--reveal-delai', `${Math.min(index, 6) * 80}ms`);
        }
        observateur.observe(el);
    });
}

document.addEventListener('DOMContentLoaded', initialiserReveal);
document.addEventListener('livewire:navigated', initialiserReveal);
document.addEventListener('livewire:init', () => {
    window.Livewire.hook('commit', ({ succeed }) => {
        succeed(() => requestAnimationFrame(initialiserReveal));
    });
});
