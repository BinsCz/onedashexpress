import './bootstrap';
import './persistent-location-sharing';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        init() {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || saved === 'light') {
                this.apply(saved);
                return;
            }

            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            this.apply(prefersDark ? 'dark' : 'light');
        },

        apply(mode) {
            const isDark = mode === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        },

        toggle() {
            const isDark = document.documentElement.classList.contains('dark');
            this.apply(isDark ? 'light' : 'dark');
        },
    });
});

Alpine.start();

// Initialize theme store after Alpine starts
queueMicrotask(() => {
    if (window.Alpine?.store) {
        window.Alpine.store('theme')?.init?.();
    }
});
