<?php
require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$prefix = $cfg->dbprefix;

// Reset existing frontpage
$pdo->exec("DELETE FROM {$prefix}content_frontpage");
$pdo->exec("UPDATE {$prefix}content SET featured = 0");

// Top fresh stories from requested sources:
// 60: Jagat Review (NVIDIA Tahan Pengiriman Chip AI ke Asia Tenggara & Indonesia)
// 48: TechCrunch (SpaceX AI Data Centers in Space)
// 62: Tech in Asia (OpenAI Countersues Apple)
// 43: The Verge (M5 MacBook Air)
// 50: Ars Technica (Kagi Launches Gmail Rival)
$featuredIds = [60, 48, 62, 43, 50];

$stmtFeat = $pdo->prepare("INSERT INTO {$prefix}content_frontpage (content_id, ordering) VALUES (:id, :ord)");
$stmtCont = $pdo->prepare("UPDATE {$prefix}content SET featured = 1 WHERE id = :id");

foreach ($featuredIds as $ord => $id) {
    $stmtFeat->execute([':id' => $id, ':ord' => $ord]);
    $stmtCont->execute([':id' => $id]);
    echo "Featured article ID {$id} at position {$ord}\n";
}
echo "Homepage featured news updated successfully!\n";
