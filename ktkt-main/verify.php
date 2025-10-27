<?php
// verify.php - проверяет введённую пользователем строку
session_start();

$input = isset($_POST['captcha_input']) ? trim($_POST['captcha_input']) : '';

$stored = isset($_SESSION['captcha']) ? $_SESSION['captcha'] : '';

$ok = false;
if ($stored !== '') {
    if (strcasecmp($stored, $input) === 0) $ok = true;
}

// clear captcha after check to prevent reuse
unset($_SESSION['captcha']);
?>
<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Результат</title></head>
<body>
<h2>Результат проверки</h2>
<?php if ($ok): ?>
    <p style="color:green;">Корректно — введённая строка совпадает.</p>
<?php else: ?>
    <p style="color:red;">Нe корректно — строка не совпадает.</p>
<?php endif; ?>
<p><a href="index.php">Попробовать снова</a></p>
</body>
</html>
