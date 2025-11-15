<?php
// File: create_default_image.php (Jalankan sekali untuk generate default.jpg)

$width = 200;
$height = 200;
$image = imagecreatetruecolor($width, $height);

// Warna background
$bg = imagecolorallocate($image, 13, 138, 188);
imagefill($image, 0, 0, $bg);

// Warna text
$textColor = imagecolorallocate($image, 255, 255, 255);

// Text
$text = "USER";
$font = 5;
$x = ($width - imagefontwidth($font) * strlen($text)) / 2;
$y = ($height - imagefontheight($font)) / 2;

imagestring($image, $font, $x, $y, $text, $textColor);

// Save
imagejpeg($image, 'uploads/nasabah/default.jpg', 90);
imagedestroy($image);

echo "Default image created successfully!";
?>