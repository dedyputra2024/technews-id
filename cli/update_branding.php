<?php
require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db}", $cfg->user, $cfg->password);

$tplParams = json_encode([
    "brand" => "1",
    "logoFile" => "",
    "siteTitle" => "TechNews ID",
    "siteDescription" => "Portal Berita & Wawasan Teknologi Terkini",
    "useFontScheme" => "0",
    "colorName" => "colors_standard",
    "fluidContainer" => "0",
    "stickyHeader" => 0,
    "backTop" => 0
]);
$stmt = $pdo->prepare("UPDATE {$cfg->dbprefix}template_styles SET params = :p WHERE id = 11");
$stmt->execute([":p" => $tplParams]);

// Unpublish Login Form
$pdo->exec("UPDATE {$cfg->dbprefix}modules SET published = 0 WHERE id = 16");

// Fix mod_articles_latest params
$mod111Params = json_encode([
    "count" => 6,
    "ordering" => "c_dsc",
    "show_featured" => "",
    "layout" => "_:default",
    "moduleclass_sfx" => "card"
]);
$stmt2 = $pdo->prepare("UPDATE {$cfg->dbprefix}modules SET params = :p WHERE id = 111");
$stmt2->execute([":p" => $mod111Params]);

echo "Template & modules successfully updated!\n";
