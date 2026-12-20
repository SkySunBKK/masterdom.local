# Краткое руководство по дизайну

Подробная палитра, правила SVG и расположение ресурсов описаны в `DESIGN_NOTES.md`.

Главные файлы:
- `public/bootstrap-5.3.8-dist/css/variables.css` — светлая/тёмная палитра.
- `public/bootstrap-5.3.8-dist/css/custom.css` — компоненты и адаптивность.
- `public/fonts/fonts.css` — подключение пользовательских WOFF2-шрифтов.
- `public/js/theme.js` — переключатель светлой и тёмной темы.

Весь сайт использует общий `resources/views/layout/app.blade.php` и `resources/views/layout/navbar.blade.php`.
