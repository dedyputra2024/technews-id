<?php
require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$prefix = $cfg->dbprefix;

echo "Fixing HTML entities and fallback images...\n";

// 1. Create technews images folder
$imgDir = dirname(__DIR__) . '/images/technews';
if (!is_dir($imgDir)) {
    mkdir($imgDir, 0755, true);
}

// Copy reliable local sample images as tech defaults
copy(dirname(__DIR__) . '/images/sampledata/cassiopeia/nasa1-1200.jpg', $imgDir . '/space-ai.jpg');
copy(dirname(__DIR__) . '/images/sampledata/cassiopeia/nasa2-1200.jpg', $imgDir . '/hardware.jpg');
copy(dirname(__DIR__) . '/images/sampledata/cassiopeia/nasa3-1200.jpg', $imgDir . '/cybersecurity.jpg');
copy(dirname(__DIR__) . '/images/sampledata/cassiopeia/nasa4-1200.jpg', $imgDir . '/startup.jpg');

echo "  [v] Local tech fallback images prepared in images/technews/\n";

// 2. Fix entity decoding in introtext/fulltext and update broken unsplash image paths
$stmtAll = $pdo->query("SELECT id, introtext, `fulltext`, images, catid FROM {$prefix}content");
$stmtUpd = $pdo->prepare("UPDATE {$prefix}content SET introtext = :it, `fulltext` = :ft, images = :img WHERE id = :id");

while ($row = $stmtAll->fetch(PDO::FETCH_ASSOC)) {
    $it = html_entity_decode($row['introtext'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $it = str_replace(['[&#8230;]', '[...]', '&hellip;'], '...', $it);
    
    $ft = html_entity_decode($row['fulltext'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $ft = str_replace(['[&#8230;]', '[...]', '&hellip;'], '...', $ft);

    $images = json_decode($row['images'], true);
    if (!empty($images['image_intro']) && strpos($images['image_intro'], 'images.unsplash.com') !== false) {
        $localFallback = match((int)$row['catid']) {
            8 => 'images/technews/space-ai.jpg',
            9 => 'images/technews/hardware.jpg',
            10 => 'images/technews/cybersecurity.jpg',
            11 => 'images/technews/startup.jpg',
            default => 'images/technews/hardware.jpg'
        };
        $images['image_intro'] = $localFallback;
        $images['image_fulltext'] = $localFallback;
    }
    
    $imgJson = json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $stmtUpd->execute([
        ':it' => $it,
        ':ft' => $ft,
        ':img' => $imgJson,
        ':id' => $row['id']
    ]);
}

echo "  [v] Cleaned HTML entities and replaced remote unsplash paths with reliable local image assets.\n";
