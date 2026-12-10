<?php
/** Our own image CAPTCHA (PHP GD): 5 random characters, noise lines, answer stored in the SESSION. */
require __DIR__ . '/php/bootstrap.php';

if (!function_exists('imagecreatetruecolor')) {
    fail_page('CAPTCHA is not available.', 500, 'PHP GD extension is not enabled (php.ini: extension=gd)');
}

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';           // no 0/O or 1/I: easy to confuse
$code  = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $code;

// draw small, then enlarge: gives a bigger, slightly blurry text
$small = imagecreatetruecolor(80, 25);
imagefill($small, 0, 0, imagecolorallocate($small, 238, 243, 244));
$ink = imagecolorallocate($small, 17, 27, 34);
foreach (str_split($code) as $i => $ch) {
    imagestring($small, 5, 6 + $i * 14, random_int(2, 8), $ch, $ink);
}
$img = imagecreatetruecolor(160, 50);
imagecopyresized($img, $small, 0, 0, 0, 0, 160, 50, 80, 25);

for ($i = 0; $i < 6; $i++) {                            // noise lines
    $c = imagecolorallocate($img, random_int(60, 160), random_int(60, 160), random_int(60, 160));
    imageline($img, random_int(0, 160), random_int(0, 50), random_int(0, 160), random_int(0, 50), $c);
}

header('Content-Type: image/png');
header('Cache-Control: no-store');
imagepng($img);
