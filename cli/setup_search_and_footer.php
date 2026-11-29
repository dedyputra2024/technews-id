<?php
/**
 * TechNews ID - Setup Smart Search & Professional Footer
 */

require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$prefix = $cfg->dbprefix;

echo "Configuring Smart Search and Footer modules...\n";

// 1. Smart Search Module
$stmtCheck = $pdo->prepare("SELECT id FROM {$prefix}modules WHERE module = 'mod_finder' AND client_id = 0");
$stmtCheck->execute();
$finderMod = $stmtCheck->fetch();

$finderParams = json_encode([
    'show_autosuggest' => '1',
    'show_advanced' => '0',
    'show_button' => '0',
    'layout' => '_:default'
]);

if ($finderMod) {
    $stmtUpd = $pdo->prepare("
        UPDATE {$prefix}modules 
        SET position = 'search', published = 1, showtitle = 0, params = :params
        WHERE id = :id
    ");
    $stmtUpd->execute([':params' => $finderParams, ':id' => $finderMod['id']]);
    $modFinderId = $finderMod['id'];
    echo "  [v] Updated existing Smart Search module (ID: {$modFinderId}) to position 'search'\n";
} else {
    $stmtIns = $pdo->prepare("
        INSERT INTO {$prefix}modules 
        (title, note, content, ordering, position, published, module, access, showtitle, params, client_id, language)
        VALUES
        ('Pencarian Berita', '', '', 1, 'search', 1, 'mod_finder', 1, 0, :params, 0, '*')
    ");
    $stmtIns->execute([':params' => $finderParams]);
    $modFinderId = $pdo->lastInsertId();
    echo "  [v] Created Smart Search module (ID: {$modFinderId}) in position 'search'\n";
}
$pdo->exec("INSERT IGNORE INTO {$prefix}modules_menu (moduleid, menuid) VALUES ({$modFinderId}, 0)");

// 2. Professional Footer Module
$footerContent = '<div class="row gy-4">
  <div class="col-lg-4 col-md-6">
    <h5>TechNews ID</h5>
    <p class="small text-secondary">Portal kurasi berita dan wawasan teknologi independen Indonesia. Meliput perkembangan Artificial Intelligence, inovasi Gadget, dinamika Cybersecurity, dan ekosistem Startup.</p>
    <div class="mt-3">
      <span class="badge bg-secondary me-1">Joomla 6.2</span>
      <span class="badge bg-info text-dark me-1">Automated Aggregator v2</span>
      <span class="badge bg-success">Real-time RSS</span>
    </div>
  </div>
  <div class="col-lg-2 col-md-3 col-6">
    <h5>Kategori</h5>
    <ul class="list-unstyled small">
      <li class="mb-1"><a href="/joomla/index.php/ai">Artificial Intelligence</a></li>
      <li class="mb-1"><a href="/joomla/index.php/gadget">Gadget &amp; Hardware</a></li>
      <li class="mb-1"><a href="/joomla/index.php/cybersecurity">Cybersecurity</a></li>
      <li class="mb-1"><a href="/joomla/index.php/startup-bisnis">Startup &amp; Bisnis</a></li>
    </ul>
  </div>
  <div class="col-lg-3 col-md-3 col-6">
    <h5>Informasi &amp; Etika</h5>
    <ul class="list-unstyled small">
      <li class="mb-1"><a href="#">Pedoman Editorial</a></li>
      <li class="mb-1"><a href="#">Kebijakan Privasi</a></li>
      <li class="mb-1"><a href="#">Standar Atribusi Sumber</a></li>
      <li class="mb-1"><a href="#">Kanal Hak Jawab &amp; Koreksi</a></li>
    </ul>
  </div>
  <div class="col-lg-3 col-md-12">
    <h5>Kontak Redaksi</h5>
    <p class="small text-secondary mb-2">Punya masukan berita atau ingin berdiskusi?</p>
    <p class="small text-light mb-1">📧 redaksi@technews.id</p>
    <div class="mt-2">
      <a href="https://linkedin.com" target="_blank" rel="noopener" class="btn btn-outline-info btn-sm">💼 Profil LinkedIn Pengembang</a>
    </div>
  </div>
</div>
<div class="footer-bottom">
  <p class="mb-0">&copy; 2026 <strong>TechNews ID</strong>. Seluruh konten berita diatribusikan secara transparan kepada media penerbit resmi.</p>
</div>';

$footerParams = json_encode(['prepare_content' => 1, 'layout' => '_:default']);

$stmtCheckFooter = $pdo->prepare("SELECT id FROM {$prefix}modules WHERE title = 'TechNews ID Footer' LIMIT 1");
$stmtCheckFooter->execute();
$footerMod = $stmtCheckFooter->fetch();

if ($footerMod) {
    $stmtUpdF = $pdo->prepare("
        UPDATE {$prefix}modules 
        SET position = 'footer', published = 1, showtitle = 0, content = :content
        WHERE id = :id
    ");
    $stmtUpdF->execute([':content' => $footerContent, ':id' => $footerMod['id']]);
    $modFooterId = $footerMod['id'];
    echo "  [v] Updated Footer module (ID: {$modFooterId})\n";
} else {
    $stmtInsF = $pdo->prepare("
        INSERT INTO {$prefix}modules 
        (title, note, content, ordering, position, published, module, access, showtitle, params, client_id, language)
        VALUES
        ('TechNews ID Footer', '', :content, 1, 'footer', 1, 'mod_custom', 1, 0, :params, 0, '*')
    ");
    $stmtInsF->execute([':content' => $footerContent, ':params' => $footerParams]);
    $modFooterId = $pdo->lastInsertId();
    echo "  [v] Created Footer module (ID: {$modFooterId}) in position 'footer'\n";
}
$pdo->exec("INSERT IGNORE INTO {$prefix}modules_menu (moduleid, menuid) VALUES ({$modFooterId}, 0)");

echo "Search and Footer configuration completed successfully!\n";
