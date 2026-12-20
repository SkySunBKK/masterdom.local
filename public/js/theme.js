(function () {
    var root = document.documentElement;
    var storageKey = 'masterdom-theme';

    function getSavedTheme() {
        try {
            var savedTheme = window.localStorage.getItem(storageKey);
            return savedTheme === 'dark' ? 'dark' : 'light';
        } catch (error) {
            return 'light';
        }
    }

    function setTheme(theme, save) {
        root.setAttribute('data-theme', theme);

        if (save) {
            try {
                window.localStorage.setItem(storageKey, theme);
            } catch (error) {
                // Тема останется переключённой до перезагрузки страницы.
            }
        }

        updateButton(theme);
    }

    function updateButton(theme) {
        var button = document.getElementById('themeToggle');
        if (!button) return;

        var label = theme === 'dark' ? 'Светлая тема' : 'Тёмная тема';
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
        button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');

        var text = button.querySelector('[data-theme-label]');
        if (text) text.textContent = label;
    }

    setTheme(getSavedTheme(), false);

    document.addEventListener('DOMContentLoaded', function () {
        var button = document.getElementById('themeToggle');
        if (!button) return;

        updateButton(root.getAttribute('data-theme') || 'light');
        button.addEventListener('click', function () {
            var currentTheme = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            setTheme(currentTheme === 'dark' ? 'light' : 'dark', true);
        });
    });
})();
