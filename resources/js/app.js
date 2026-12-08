import Alpine from 'alpinejs';
import { initParallax } from './parallax';
import { initAdminMotion } from './admin-motion';

window.Alpine = Alpine;
Alpine.start();

const boot = () => {
    initParallax();
    initAdminMotion();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
