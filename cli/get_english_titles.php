<?php
require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$stmt = $pdo->query("SELECT id, title, catid FROM {$cfg->dbprefix}content ORDER BY id ASC");
$results = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Check if title is mostly English (doesn't contain common Indonesian stop words)
    $title = $row['title'];
    $isIndonesian = preg_match('/\b(dan|yang|di|ini|itu|ke|dari|untuk|bisa|resmi|menjadi|ada|pada|dengan|oleh|sudah|saat|cara)\b/i', $title);
    if (!$isIndonesian) {
        $results[] = $row;
    }
}
echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
