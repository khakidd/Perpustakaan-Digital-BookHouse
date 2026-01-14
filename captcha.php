<?php
session_start();

// GENERATE KODE ACAK
$random_alpha = md5(rand());
$captcha_code = substr($random_alpha, 0, 5);

$_SESSION["captcha_code"] = $captcha_code;

// CANVAS GAMBAR
$target_layer = imagecreatetruecolor(150, 50);

$captcha_background = imagecolorallocate($target_layer, 240, 240, 240);
$captcha_text_color = imagecolorallocate($target_layer, 50, 50, 50);
$pixel_color        = imagecolorallocate($target_layer, 0, 0, 255);

imagefill($target_layer, 0, 0, $captcha_background);

for($i=0; $i<1000; $i++) {
    imagesetpixel($target_layer, rand()%200, rand()%50, $pixel_color);
}

imagestring($target_layer, 5, 50, 15, $captcha_code, $captcha_text_color);

header("Content-type: image/jpeg");
imagejpeg($target_layer);
imagedestroy($target_layer);
?>