<?php
$full = imagecreatefromjpeg('C:/Users/AxelSoft/.gemini/antigravity/brain/db971c5a-d433-4f1c-ba71-7cb1e2ec59d4/.user_uploaded/media_1794162242452_b2161fb1.jpg');
$w = imagesx($full);
$h = imagesy($full);

// Total height is 1024.
// Let's crop Section 2 (Services): roughly y = 260 to y = 470
$cropY = 250;
$cropH = 220;

$dst = imagecreatetruecolor($w, $cropH);
imagecopy($dst, $full, 0, 0, 0, $cropY, $w, $cropH);
imagejpeg($dst, 'assets/images/services-reference.jpg', 95);

// Let's also crop Section 3 (Portfolio): roughly y = 460 to y = 660
$cropY3 = 460;
$cropH3 = 200;
$dst3 = imagecreatetruecolor($w, $cropH3);
imagecopy($dst3, $full, 0, 0, 0, $cropY3, $w, $cropH3);
imagejpeg($dst3, 'assets/images/portfolio-reference.jpg', 95);

// Let's also crop Section 4 (About): roughly y = 660 to y = 870
$cropY4 = 660;
$cropH4 = 210;
$dst4 = imagecreatetruecolor($w, $cropH4);
imagecopy($dst4, $full, 0, 0, 0, $cropY4, $w, $cropH4);
imagejpeg($dst4, 'assets/images/about-reference.jpg', 95);

// Let's also crop Section 5 (CTA): roughly y = 860 to y = 1024
$cropY5 = 860;
$cropH5 = $h - $cropY5;
$dst5 = imagecreatetruecolor($w, $cropH5);
imagecopy($dst5, $full, 0, 0, 0, $cropY5, $w, $cropH5);
imagejpeg($dst5, 'assets/images/cta-reference.jpg', 95);

echo "All section reference crops generated!\n";

