<?php
// captcha.php - генерирует изображение на основе noise.jpg и сохраняет строку в сессии
session_start();

$length = 6;
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // без похожих символов
$captcha = '';
for ($i = 0; $i < $length; $i++) {
    $captcha .= $chars[random_int(0, strlen($chars)-1)];
}
$_SESSION['captcha'] = $captcha;

// load background noise image (needs to be in same folder)
$bgfile = __DIR__ . '/noise.jpg';
if (!file_exists($bgfile)) {
    // create a plain background if noise.jpg missing
    $w = 300; $h = 100;
    $img = imagecreatetruecolor($w, $h);
    $bg = imagecolorallocate($img, 255, 255, 255);
    imagefill($img, 0, 0, $bg);
} else {
    $img = imagecreatefromjpeg($bgfile);
    $w = imagesx($img);
    $h = imagesy($img);
}

// font path - try local fonts/font.ttf, fallback to common system paths
$font = __DIR__ . '/fonts/font.ttf';
if (!file_exists($font)) {
    // try common linux path
    $alt = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
    if (file_exists($alt)) $font = $alt;
    else $font = null;
}

// draw characters
$angle = 0;
$x = 20;
for ($i = 0; $i < $length; $i++) {
    $size = rand(18, 30);
    $y = rand(30, $h - 10);
    $color = imagecolorallocate($img, rand(0,120), rand(0,120), rand(0,120));
    $char = $captcha[$i];
    if ($font) {
        imagettftext($img, $size, $angle + rand(-20,20), $x, $y, $color, $font, $char);
    } else {
        // fallback: use built-in font (smaller and less pretty)
        imagestring($img, 5, $x, $y-10, $char, $color);
    }
    $x += 40;
}

// output as PNG
header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
