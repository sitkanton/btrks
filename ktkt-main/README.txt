PHP CAPTCHA example
===================

Содержимое архива:
- index.php        — страница с формой
- captcha.php      — генерирует изображение captcha и сохраняет строку в сессии
- verify.php       — проверяет введённую пользователем строку
- noise.jpg        — фон (шум) для изображения
- fonts/font.ttf   — (опционально) скопированный TTF-файл, если найден на сервере

Важно:
- На сервере должен быть включён PHP с поддержкой GD (функции imagecreatetruecolor, imagettftext и т.д.).
- Если в папке fonts нет файла font.ttf, скрипт использует простой fallback (imagestring), символы будут выглядеть проще.
- Для лучшего внешнего вида поместите любой .ttf в папку fonts и назовите его font.ttf (например C:\Windows\Fonts\arial.ttf).

Copied font from: /usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf

Установка:
1. Распакуйте архив в директорию сайта (например htdocs или www).
2. Убедитесь, что web-сервер может читать файлы и PHP запущен.
3. Откройте index.php в браузере.

