<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')

    <script>
        // Apply theme early to prevent FOUC (flash of unstyled content)
        function applyTheme(theme) {
            if (theme === 'light') {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            } else {
                // System
                localStorage.theme = 'system';
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        }

        // Initial run
        const saved = localStorage.getItem('theme') || 'system';
        applyTheme(saved);

        // Re-apply if system preference changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (localStorage.theme === 'system') applyTheme('system');
        });

        // Wait until DOM is ready for button bindings
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('[data-theme-btn]');

            function highlightActive(active) {
                buttons.forEach(btn => {
                    if (btn.dataset.themeBtn === active) {
                        btn.classList.add('bg-gray-300', 'dark:bg-gray-700', 'font-semibold');
                    } else {
                        btn.classList.remove('bg-gray-300', 'dark:bg-gray-700', 'font-semibold');
                    }
                });
            }

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const theme = btn.dataset.themeBtn;
                    applyTheme(theme);
                    highlightActive(theme);
                });
            });

            // Highlight the saved theme on load
            highlightActive(saved);
        });
    </script>
</head>

<body class="transition-colors duration-500">
    <div class="min-h-screen flex flex-col items-center justify-center bg-white dark:bg-gray-900 dark:text-gray-100">
        <h1 class="text-2xl font-bold mb-4">Hello</h1>
        <p class="text-gray-500 dark:text-gray-400 mb-6">Welcome to dark mode</p>

        <div class="flex items-center gap-2">
            <button data-theme-btn="light" class="px-3 py-1 border rounded transition">Light</button>
            <button data-theme-btn="dark" class="px-3 py-1 border rounded transition">Dark</button>
            <button data-theme-btn="system" class="px-3 py-1 border rounded transition">System</button>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-4   mt-6">
            <div class="p-4 rounded-lg bg-gray-400 dark:bg-gray-800">Lorem ipsum dolor sit amet.</div>
            <div class="p-4 rounded-lg bg-gray-500 dark:bg-gray-800">Lorem ipsum dolor sit amet.</div>
            <div class="p-4 rounded-lg bg-gray-600 dark:bg-gray-800">Lorem ipsum dolor sit amet.</div>
        </div>
    </div>

</body>

</html>