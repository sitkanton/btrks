<?php
// Simple CAPTCHA demo - index.php
session_start();
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<title>Пример CAPTCHA на PHP</title>
</head>
<body>
<h2>Проверка CAPTCHA</h2>
<form method="post" action="verify.php">
    <p><img src="captcha.php?rand=<?php echo time(); ?>" alt="CAPTCHA"></p>
    <p><input type="text" name="captcha_input" placeholder="Введите символы с картинки" required></p>
    <p><button type="submit">Отправить</button></p>
</form>
</body>
</html>
