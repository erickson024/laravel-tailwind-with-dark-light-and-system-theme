<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @vite('resources/css/app.css')

  <script>
    // Apply theme early to prevent FOUC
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
      // Highlight active button
      function highlightActive(active) {
        document.querySelectorAll('[data-theme-btn]').forEach(b =>
          b.classList.toggle('bg-gray-200', b.dataset.themeBtn === active)
        );
      }

      document.querySelectorAll('[data-theme-btn]').forEach(btn => {
        btn.addEventListener('click', () => {
          applyTheme(btn.dataset.themeBtn);
          highlightActive(btn.dataset.themeBtn);
        });
      });

      // Highlight the saved theme on load
      highlightActive(saved);
    });
  </script>
</head>

<body class="transition-colors duration-500">
  <div class="min-h-screen flex flex-col items-center justify-center bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100">
    <h1 class="text-2xl font-bold mb-4">Hello</h1>
    <p class="text-gray-500 dark:text-gray-400 mb-6">Welcome to dark mode</p>

    <div class="flex items-center gap-2">
      <button data-theme-btn="light" class="px-3 py-1 border rounded"> Light</button>
      <button data-theme-btn="dark" class="px-3 py-1 border rounded"> Dark</button>
      <button data-theme-btn="system" class="px-3 py-1 border rounded"> System</button>
    </div>
  </div>
</body>
</html>
