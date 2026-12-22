# Краткое руководство по дизайну

Подробная палитра, правила SVG и расположение ресурсов описаны в `DESIGN_NOTES.md`.

Главные файлы:
- `public/bootstrap-5.3.8-dist/css/variables.css` — светлая/тёмная палитра.
- `public/bootstrap-5.3.8-dist/css/custom.css` — компоненты и адаптивность.
- `public/fonts/fonts.css` — подключение пользовательских WOFF2-шрифтов.
- Переключение светлой и тёмной темы — серверный POST-обработчик `PageController::toggleTheme()` и маршрут `theme.toggle`; выбранная тема хранится в сессии Laravel. В клиентской части JavaScript не используется.

Весь сайт использует общий `resources/views/layout/app.blade.php` и `resources/views/layout/navbar.blade.php`.
