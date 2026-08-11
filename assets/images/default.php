<?php
// Default profile image placeholder - a simple 1x1 transparent PNG
header('Content-Type: image/png');
$img = imagecreatetruecolor(100, 100);
$bg  = imagecolorallocate($img, 76, 160, 199);
$fg  = imagecolorallocate($img, 255, 255, 255);
imagefilledrectangle($img, 0, 0, 100, 100, $bg);
imagestring($img, 5, 38, 40, 'IMG', $fg);
imagepng($img);
imagedestroy($img);
?>
