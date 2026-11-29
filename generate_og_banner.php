<?php

$w = 1200;
$h = 630;
$im = imagecreatetruecolor($w, $h);

// Colors
$bg_dark   = imagecolorallocate($im, 11, 13, 16); // #0b0d10
$card_bg   = imagecolorallocate($im, 18, 21, 26); // #12151a
$card_border = imagecolorallocate($im, 36, 41, 51); // #242933
$red       = imagecolorallocate($im, 204, 0, 0);   // #cc0000
$crimson   = imagecolorallocate($im, 229, 9, 20);  // #e50914
$white     = imagecolorallocate($im, 255, 255, 255);
$gray_light = imagecolorallocate($im, 203, 213, 225); // #cbd5e1
$gray_muted = imagecolorallocate($im, 148, 163, 184); // #94a3b8
$pill_bg   = imagecolorallocate($im, 28, 32, 40);

// Base background
imagefilledrectangle($im, 0, 0, $w, $h, $bg_dark);

// Subtle tech accent grid / radial glow
for ($x = 0; $x < $w; $x += 40) {
    $line_color = imagecolorallocatealpha($im, 255, 255, 255, 124);
    imageline($im, $x, 0, $x, $h, $line_color);
}
for ($y = 0; $y < $h; $y += 40) {
    $line_color = imagecolorallocatealpha($im, 255, 255, 255, 124);
    imageline($im, 0, $y, $w, $y, $line_color);
}

// Inner container card
imagefilledrectangle($im, 60, 50, $w - 60, $h - 50, $card_bg);
imagerectangle($im, 60, 50, $w - 60, $h - 50, $card_border);

// Top red accent bar
imagefilledrectangle($im, 60, 50, $w - 60, 58, $red);

// Fonts
$font_bold = 'C:/Windows/Fonts/segoeuib.ttf';
$font_reg  = 'C:/Windows/Fonts/segoeui.ttf';

// Brand Tag
$badge_bg = imagecolorallocate($im, 220, 38, 38);
imagefilledrectangle($im, 100, 105, 360, 137, $badge_bg);
imagettftext($im, 12, 0, 115, 127, $white, $font_bold, "EDISI REDAKSI TERVERIFIKASI");

// Logo "TechNews ID"
// "TechNews " in pure white
imagettftext($im, 56, 0, 100, 230, $white, $font_bold, "TechNews");

// "ID" in red rounded badge
$id_box_x = 475;
$id_box_y = 168;
$id_box_w = 95;
$id_box_h = 70;
imagefilledrectangle($im, $id_box_x, $id_box_y, $id_box_x + $id_box_w, $id_box_y + $id_box_h, $red);
imagettftext($im, 44, 0, $id_box_x + 18, $id_box_y + 54, $white, $font_bold, "ID");

// Tagline
imagettftext($im, 18, 0, 100, 280, $gray_muted, $font_bold, "PORTAL BERITA & WAWASAN TEKNOLOGI TERKINI");

// Divider
$div_color = imagecolorallocate($im, 45, 52, 64);
imageline($im, 100, 320, $w - 100, 320, $div_color);

// Featured Topic Highlights
$topics = [
    ["ARTIFICIAL INTELLIGENCE", "Inovasi LLM, Komputasi AI & Robotika"],
    ["GADGET & HARDWARE", "Arsitektur Chip, Flagship & Riset Semikonduktor"],
    ["CYBERSECURITY", "Keamanan Siber, Ancaman Data & Enkripsi"],
    ["STARTUP & BISNIS", "Ekosistem Teknologi, Pendanaan & Regulasi"]
];

$col_w = 235;
$start_x = 100;
$start_y = 360;

foreach ($topics as $idx => $t) {
    $x = $start_x + ($idx * 255);
    // Category pill
    imagefilledrectangle($im, $x, $start_y, $x + $col_w, $start_y + 30, $pill_bg);
    imagerectangle($im, $x, $start_y, $x + $col_w, $start_y + 30, $card_border);
    imagettftext($im, 10, 0, $x + 12, $start_y + 20, $red, $font_bold, $t[0]);
    
    // Description text
    $words = explode(' ', $t[1]);
    $line1 = implode(' ', array_slice($words, 0, 3));
    $line2 = implode(' ', array_slice($words, 3));
    imagettftext($im, 11, 0, $x + 5, $start_y + 60, $gray_light, $font_reg, $line1);
    if ($line2) {
        imagettftext($im, 11, 0, $x + 5, $start_y + 82, $gray_light, $font_reg, $line2);
    }
}

// Bottom Bar inside container
$footer_y = 515;
imageline($im, 100, $footer_y - 20, $w - 100, $footer_y - 20, $div_color);

imagettftext($im, 13, 0, 100, $footer_y + 15, $gray_muted, $font_reg, "Automated Aggregator v3.0  •  WCAG 2.2 AA Accessibility  •  CNN Editorial UI");
imagettftext($im, 14, 0, $w - 280, $footer_y + 15, $white, $font_bold, "technews-id.rf.gd");

// Save output
$out_path = 'C:/laragon/www/joomla/images/technews-og-banner.jpg';
imagejpeg($im, $out_path, 92);
imagedestroy($im);

echo "Successfully created 1200x630 OG banner at $out_path\n";
