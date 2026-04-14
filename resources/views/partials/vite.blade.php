<script>
    // Apply theme as early as possible to avoid flashes before Alpine/Vite boots.
    (function () {
        try {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const mode = saved === 'dark' || saved === 'light' ? saved : (prefersDark ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', mode === 'dark');
        } catch (_) {}
    })();
</script>

@php
    $entrypoints = $entrypoints ?? ['resources/css/app.css', 'resources/js/app.js'];

    try {
        echo app('Illuminate\\Foundation\\Vite')($entrypoints);
    } catch (\Illuminate\Foundation\ViteManifestNotFoundException $e) {
        // In local/dev, it's common to run without `npm run dev/build` at first.
        // If Vite's manifest/hot file is missing, fall back to CDN assets so the app remains usable.
        if (! config('app.debug')) {
            throw $e;
        }
@endphp

        @if (config('app.debug'))
            <!-- Vite manifest not found. Run: npm.cmd install && npm.cmd run dev (or npm.cmd run build). -->
        @endif

        <script>
            // Visible dev-only warning so it doesn't look like "nothing happens" when styling/JS are missing.
            (function () {
                try {
                    const banner = document.createElement('div');
                    banner.style.cssText = 'position:sticky;top:0;z-index:9999;padding:10px 14px;background:#FEF3C7;color:#92400E;border-bottom:1px solid #FDE68A;font:600 12px/1.3 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif';
                    banner.textContent = 'Vite assets not built (public/build/manifest.json missing). Using CDN fallback. Run: npm.cmd run dev (recommended)';
                    document.documentElement.firstElementChild?.prepend(banner);
                } catch (_) {}
            })();
        </script>

        <!-- Fallback styling for dev only (Tailwind CDN) -->
        <script>
            // Match Tailwind build config (custom color + class-based dark mode) in CDN fallback.
            tailwind = window.tailwind || {};
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            'market-orange': '#FF6A00',
                        },
                    },
                },
            };
        </script>
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Fallback interactivity for dev only (Alpine.js) -->
        <script>
            document.addEventListener('alpine:init', () => {
                const store = Alpine.store('theme', {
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

                store.init();
            });
        </script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

@php
    }
@endphp
