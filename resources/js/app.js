

import Alpine from 'alpinejs';
import './echo';
import { initScrollReveal } from './scroll-reveal';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
    initScrollReveal();

    const toggle = document.getElementById('themeToggle');
    if (!toggle) return;

    const icon = toggle.querySelector('i');
    const applyIcon = (theme) => {
        icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
    };
    applyIcon(document.documentElement.getAttribute('data-bs-theme') || 'light');

    toggle.addEventListener('click', function () {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('cafeteria-theme', next);
        applyIcon(next);
    });
});

window.showToast = function (message, variant = 'primary') {
    const container = document.getElementById('toast-container');
    if (!container || typeof bootstrap === 'undefined') return;

    const el = document.createElement('div');
    el.className = `toast align-items-center text-bg-${variant} border-0`;
    el.setAttribute('role', 'alert');
    el.innerHTML = `<div class="d-flex">
        <div class="toast-body">${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>`;

    container.appendChild(el);
    new bootstrap.Toast(el, { delay: 6000 }).show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
};

document.addEventListener('DOMContentLoaded', function () {
    const config = window.CafeteriaMIS;
    if (!config || !config.tenantId || typeof window.Echo === 'undefined') return;

    window.Echo.private(`tenant.${config.tenantId}.orders`)
        .listen('OrderStatusUpdated', (e) => window.showToast(e.message, 'success'));

    if (config.canViewStock) {
        window.Echo.private(`tenant.${config.tenantId}.stock`)
            .listen('LowStockAlert', (e) => window.showToast(e.message, 'warning'));
    }
});
