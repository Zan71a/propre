document.addEventListener('DOMContentLoaded', () => {
    if (!window.gsap) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    gsap.from('.hero-copy > *', {
        y: 36,
        opacity: 0,
        duration: 0.9,
        stagger: 0.14,
        ease: 'power3.out'
    });

    gsap.utils.toArray([
        '.property-card',
        '.agent-card',
        '.advisory-board article',
        '.advisor-method-grid article',
        '.about-values article',
        '.about-process-list article',
        '.contact-info-grid article',
        '.service-grid article',
        'blockquote',
        '.article-list article'
    ].join(', ')).forEach((element) => {
        gsap.from(element, {
            y: 42,
            opacity: 0,
            duration: 0.75,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 86%'
            }
        });
    });

    gsap.utils.toArray('.market-panel, .advisory-stage, .agent-showcase, .about-manifesto, .premium-contact-layout').forEach((element) => {
        gsap.from(element, {
            y: 54,
            opacity: 0,
            duration: 0.9,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 82%'
            }
        });
    });

    gsap.utils.toArray('[data-counter]').forEach((element) => {
        const target = Number(element.dataset.counter || 0);
        const state = { value: 0 };

        gsap.to(state, {
            value: target,
            duration: 1.4,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 88%'
            },
            onUpdate: () => {
                element.textContent = Math.round(state.value).toLocaleString('id-ID');
            }
        });
    });
});
