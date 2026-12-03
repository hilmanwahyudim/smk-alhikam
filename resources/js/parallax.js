/**
 * Lightweight requestAnimationFrame parallax engine.
 * Reads [data-parallax] and [data-parallax-speed] attributes,
 * and respects prefers-reduced-motion: reduce.
 */
export function initParallax() {
    if (typeof window === 'undefined') {
        return;
    }

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const elements = Array.from(document.querySelectorAll('[data-parallax]'));

    if (elements.length === 0) {
        return;
    }

    let ticking = false;

    const resetTransforms = () => {
        elements.forEach((el) => {
            el.style.transform = '';
            el.style.willChange = '';
        });
    };

    const update = () => {
        ticking = false;

        if (motionQuery.matches) {
            resetTransforms();
            return;
        }

        const scrollY = window.scrollY || window.pageYOffset || 0;
        const viewportHeight = window.innerHeight || 0;

        elements.forEach((el) => {
            const speed = parseFloat(el.dataset.parallaxSpeed ?? '0.2');
            if (Number.isNaN(speed) || speed === 0) {
                return;
            }

            const rect = el.getBoundingClientRect();
            const isHeroLayer = el.dataset.parallaxMode === 'scroll';

            let offsetY = 0;
            if (isHeroLayer) {
                offsetY = scrollY * speed;
            } else {
                const elementCenter = rect.top + rect.height / 2;
                const viewportCenter = viewportHeight / 2;
                offsetY = (elementCenter - viewportCenter) * speed * -0.35;
            }

            el.style.willChange = 'transform';
            el.style.transform = `translate3d(0, ${offsetY.toFixed(2)}px, 0)`;
        });
    };

    const requestTick = () => {
        if (!ticking) {
            window.requestAnimationFrame(update);
            ticking = true;
        }
    };

    if (!motionQuery.matches) {
        update();
    }

    window.addEventListener('scroll', requestTick, { passive: true });
    window.addEventListener('resize', requestTick, { passive: true });
    motionQuery.addEventListener('change', () => {
        if (motionQuery.matches) {
            resetTransforms();
        } else {
            requestTick();
        }
    });
}
