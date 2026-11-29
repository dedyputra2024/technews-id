<?php
require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$prefix = $cfg->dbprefix;

echo "Creating Editorial Policy & Privacy page...\n";

$title = 'Pedoman Editorial, Kebijakan Privasi & Standar Atribusi';
$alias = 'pedoman-editorial';
$intro = '<p class="lead text-muted">TechNews ID berkomitmen pada jurnalisme teknologi yang transparan, akurat, dan beretika tinggi dalam menyajikan perkembangan ekosistem digital.</p>';
$body = '<p class="lead text-muted">TechNews ID berkomitmen pada jurnalisme teknologi yang transparan, akurat, dan beretika tinggi dalam menyajikan perkembangan ekosistem digital.</p>
<h3>1. Prinsip Kurasi & Atribusi Sumber</h3>
<p>TechNews ID merupakan portal kurasi informasi teknologi independen. Seluruh rangkuman dan pemberitaan yang bersumber dari media mitra atau kantor berita resmi (seperti LKBN ANTARA, CNN Indonesia, CNBC Indonesia, Jagat Review, Tech in Asia, The Verge, dan TechCrunch) selalu menyertakan <strong>atribusi kanonikal yang jelas</strong>, nama penerbit asli, serta tautan langsung menuju naskah liputan orisinal.</p>
<h3>2. Kebijakan Privasi Data & Kepatuhan UU PDP</h3>
<p>Kami menghormati privasi setiap pengunjung. TechNews ID tidak mengumpulkan data pribadi sensitif tanpa persetujuan, tidak menjual informasi analitik pengunjung kepada pihak ketiga, dan sepenuhnya mendukung standar perlindungan data pribadi sesuai amanat Undang-Undang Perlindungan Data Pribadi (UU PDP).</p>
<h3>3. Aksesibilitas Universal</h3>
<p>Portal ini dirancang untuk dapat diakses oleh semua lapisan masyarakat, termasuk penyandang disabilitas, dengan mematuhi pedoman Web Content Accessibility Guidelines (WCAG 2.2 AA). Pengunjung dapat menyesuaikan kontras, ukuran teks, mode disleksia, serta menggunakan alat bantu baca suara secara bebas melalui widget aksesibilitas.</p>
<h3>4. Hak Jawab, Ralat & Kanal Koreksi</h3>
<p>Jika terdapat kekeliruan data teknis, sanggahan hak cipta, atau klarifikasi resmi dari narasumber, redaksi kami membuka ruang ralat dan hak jawab secara transparan melalui surat elektronik resmi di: <strong>redaksi@technews.id</strong>.</p>';

$stmtCheck = $pdo->prepare("SELECT id FROM {$prefix}content WHERE alias = :alias");
$stmtCheck->execute([':alias' => $alias]);
$existing = $stmtCheck->fetch();

if ($existing) {
    $stmtUpd = $pdo->prepare("UPDATE {$prefix}content SET introtext = :intro, `fulltext` = :body WHERE id = :id");
    $stmtUpd->execute([':intro' => $intro, ':body' => $body, ':id' => $existing['id']]);
    $policyId = $existing['id'];
} else {
    $stmtIns = $pdo->prepare("
        INSERT INTO {$prefix}content 
        (asset_id, title, alias, introtext, `fulltext`, state, catid, created, created_by, created_by_alias, modified, publish_up, images, urls, attribs, version, ordering, metakey, metadesc, access, hits, metadata, featured, language, note)
        VALUES
        (0, :title, :alias, :intro, :body, 1, 2, NOW(), 332, 'Dewan Redaksi TechNews ID', NOW(), NOW(), '{\"image_intro\":\"images/technews/space-ai.jpg\",\"float_intro\":\"\",\"image_intro_alt\":\"Pedoman Editorial\",\"image_intro_caption\":\"\",\"image_fulltext\":\"images/technews/space-ai.jpg\",\"float_fulltext\":\"\",\"image_fulltext_alt\":\"Pedoman Editorial\",\"image_fulltext_caption\":\"Dewan Redaksi TechNews ID\"}', '', '{\"show_title\":\"1\",\"link_titles\":\"0\",\"show_intro\":\"1\",\"show_category\":\"0\",\"show_author\":\"1\",\"show_create_date\":\"1\",\"show_hits\":\"0\"}', 1, 0, '', 'Pedoman editorial, kode etik jurnalisme teknologi, kebijakan privasi, dan standar transparansi TechNews ID.', 1, 0, '{\"robots\":\"index, follow\",\"author\":\"TechNews ID\",\"rights\":\"\",\"xreference\":\"\"}', 0, '*', '')
    ");
    $stmtIns->execute([':title' => $title, ':alias' => $alias, ':intro' => $intro, ':body' => $body]);
    $policyId = $pdo->lastInsertId();
}

echo "  [v] Editorial Policy article ready (ID: {$policyId})\n";

// Update Footer module links to point to this real page
$footerContent = '<div class="row gy-4">
  <div class="col-lg-4 col-md-6">
    <h5>TechNews ID</h5>
    <p class="small text-secondary">Portal kurasi berita dan wawasan teknologi independen Indonesia. Meliput perkembangan Artificial Intelligence, inovasi Gadget, dinamika Cybersecurity, dan ekosistem Startup.</p>
    <div class="mt-3">
      <span class="badge bg-secondary me-1">Joomla 6.2</span>
      <span class="badge bg-danger me-1">CNN Editorial UI</span>
      <span class="badge bg-success">WCAG 2.2 A11y</span>
    </div>
  </div>
  <div class="col-lg-2 col-md-3 col-6">
    <h5>Kategori</h5>
    <ul class="list-unstyled small">
      <li class="mb-1"><a href="/joomla/ai">Artificial Intelligence</a></li>
      <li class="mb-1"><a href="/joomla/gadget">Gadget &amp; Hardware</a></li>
      <li class="mb-1"><a href="/joomla/cybersecurity">Cybersecurity</a></li>
      <li class="mb-1"><a href="/joomla/startup-bisnis">Startup &amp; Bisnis</a></li>
    </ul>
  </div>
  <div class="col-lg-3 col-md-3 col-6">
    <h5>Informasi &amp; Etika</h5>
    <ul class="list-unstyled small">
      <li class="mb-1"><a href="/joomla/pedoman-editorial">Pedoman Editorial</a></li>
      <li class="mb-1"><a href="/joomla/pedoman-editorial">Kebijakan Privasi</a></li>
      <li class="mb-1"><a href="/joomla/pedoman-editorial">Standar Atribusi Sumber</a></li>
      <li class="mb-1"><a href="/joomla/pedoman-editorial">Kanal Hak Jawab &amp; Koreksi</a></li>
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

$stmtUpdFooter = $pdo->prepare("UPDATE {$prefix}modules SET content = :content WHERE title = 'TechNews ID Footer'");
$stmtUpdFooter->execute([':content' => $footerContent]);
echo "  [v] Footer links updated to point to /joomla/pedoman-editorial\n";
