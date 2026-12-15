// Mobile navigation toggle (progressive enhancement: the menu is a <details> element).
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('details[data-menu][open]').forEach((el) => el.removeAttribute('open'));
    }
});

// Reveal-on-scroll for elements marked with data-reveal.
const reveal = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            reveal.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        el.classList.add('reveal');
        reveal.observe(el);
    });
}
