export function initAdminMotion() {
    const isAdmin = document.body.classList.contains('v22-canvas');
    const isPublic = document.body.classList.contains('public-motion');

    if (!isAdmin && !isPublic) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const mainEl = document.querySelector('[data-motion-main]');
    const progressEl = document.getElementById('route-progress');

    // Tactile ripple feedback on clicks
    document.addEventListener('pointerdown', (event) => {
        const target = event.target.closest('button, a, [role="button"]');
        if (!target || target.disabled || target.classList.contains('no-ripple')) {
            return;
        }

        const rect = target.getBoundingClientRect();
        if (rect.width === 0 || rect.height === 0) {
            return;
        }

        const computed = window.getComputedStyle(target);
        if (computed.position === 'static') {
            target.style.position = 'relative';
        }
        if (computed.overflow !== 'hidden') {
            target.style.overflow = 'hidden';
        }

        const size = Math.max(rect.width, rect.height) * 1.4;
        const ripple = document.createElement('span');
        ripple.className = 'v22-ripple';
        ripple.style.width = `${size}px`;
        ripple.style.height = `${size}px`;
        ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
        ripple.style.top = `${event.clientY - rect.top - size / 2}px`;

        target.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
    });

    // Smooth page-leave transition & top progress bar on internal navigation
    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0) {
            return;
        }
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest('a[href]');
        if (!link) {
            return;
        }

        const href = link.getAttribute('href');
        if (
            !href ||
            href === '#' ||
            href.startsWith('#') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }

        let dest;
        try {
            dest = new URL(link.href, window.location.origin);
        } catch {
            return;
        }

        if (dest.origin !== window.location.origin) {
            return;
        }
        if (dest.href === window.location.href) {
            return;
        }
        if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash !== '') {
            return;
        }

        event.preventDefault();

        if (progressEl) {
            progressEl.classList.add('is-active');
        }
        if (mainEl) {
            mainEl.classList.add('v22-leaving');
        }

        window.setTimeout(() => {
            window.location.href = dest.href;
        }, 125);
    });

    // Show progress bar on form submission
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) {
            return;
        }
        if (progressEl) {
            progressEl.classList.add('is-active');
        }
    });

    // Reset leaving state if restored from browser bfcache
    window.addEventListener('pageshow', () => {
        if (mainEl) {
            mainEl.classList.remove('v22-leaving');
        }
        if (progressEl) {
            progressEl.classList.remove('is-active');
        }
    });
}
