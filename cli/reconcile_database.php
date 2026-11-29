<?php
/**
 * TechNews ID - Database Reconciliation & Content Cleaning Script
 * Solves P0 audit issues:
 * 1. Purges non-tech articles (weather, archaeology, etc.)
 * 2. Re-assigns correctly existing articles to Cybersecurity & Startup
 * 3. Resets synthetic random hits to 0 (clean baseline)
 */

if (php_sapi_name() !== 'cli') {
    die("CLI only.\n");
}

require_once dirname(__DIR__) . '/configuration.php';
$config = new JConfig();

$pdo = new PDO(
    "mysql:host={$config->host};dbname={$config->db};charset=utf8mb4",
    $config->user,
    $config->password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
$prefix = $config->dbprefix;

echo "=======================================================\n";
echo "  TechNews ID - Database Reconciliation (Audit Fix P0) \n";
echo "=======================================================\n";

// 1. Delete confirmed off-topic articles
$offTopicTitles = [
    '%Hujan Hari Ini%',
    '%Wolverine Purba%',
    '%Kain Kafan Yesus Kristus%',
    '%GTA VI%' // Gaming entertainment outside 4 core categories
];

$stmtDel = $pdo->prepare("DELETE FROM {$prefix}content WHERE title LIKE :pattern");
$stmtDelFeat = $pdo->prepare("DELETE FROM {$prefix}content_frontpage WHERE content_id NOT IN (SELECT id FROM {$prefix}content)");

foreach ($offTopicTitles as $pattern) {
    $stmtDel->execute([':pattern' => $pattern]);
    echo "  [-] Purged off-topic articles matching pattern: {$pattern} ({$stmtDel->rowCount()} rows)\n";
}
$stmtDelFeat->execute();

// 2. Re-classify existing valid articles into correct categories
// Cat 8: Artificial Intelligence
// Cat 9: Gadget & Hardware
// Cat 10: Cybersecurity
// Cat 11: Startup & Bisnis

$reclassifications = [
    // Move to Cybersecurity (10)
    ['catid' => 10, 'pattern' => '%Judi Online%'],
    ['catid' => 10, 'pattern' => '%Langgar PDP%'],
    ['catid' => 10, 'pattern' => '%menyadap mikrofon%'],
    
    // Move to Startup & Bisnis (11)
    ['catid' => 11, 'pattern' => '%Lelang Frekuensi%'],
    ['catid' => 11, 'pattern' => '%Regulasi Data Center%'],
    ['catid' => 11, 'pattern' => '%Digitalisasi Perlinsos%'],
    ['catid' => 11, 'pattern' => '%Blokir Total China%'],
    
    // Move to Gadget (9)
    ['catid' => 9, 'pattern' => '%Green line di layar HP%'],
    ['catid' => 9, 'pattern' => '%Xiaomi 18 Pro%'],
    
    // Keep in AI (8)
    ['catid' => 8, 'pattern' => '%ChatGPT%'],
    ['catid' => 8, 'pattern' => '%curhat kepada AI%'],
    ['catid' => 8, 'pattern' => '%Kacamata AI Ray-Ban%']
];

$stmtUpdateCat = $pdo->prepare("UPDATE {$prefix}content SET catid = :catid WHERE title LIKE :pattern");

foreach ($reclassifications as $rec) {
    $stmtUpdateCat->execute([':catid' => $rec['catid'], ':pattern' => $rec['pattern']]);
    if ($stmtUpdateCat->rowCount() > 0) {
        echo "  [->] Re-classified '{$rec['pattern']}' to Category ID {$rec['catid']}\n";
    }
}

// 3. Reset synthetic random hits to 0 (honest metric baseline)
$pdo->exec("UPDATE {$prefix}content SET hits = 0");
echo "  [v] Reset all article hits to 0 (eliminating synthetic stats).\n";

// Display current category article counts
echo "\n--- Current Article Distribution by Category ---\n";
$stmtCounts = $pdo->query("
    SELECT c.id, c.title, COUNT(a.id) as article_count
    FROM {$prefix}categories c
    LEFT JOIN {$prefix}content a ON a.catid = c.id
    WHERE c.id IN (8, 9, 10, 11)
    GROUP BY c.id, c.title
    ORDER BY c.id ASC
");
while ($row = $stmtCounts->fetch()) {
    echo "  - [{$row['id']}] {$row['title']}: {$row['article_count']} articles\n";
}

echo "-------------------------------------------------\n";
echo "Reconciliation completed successfully!\n";
