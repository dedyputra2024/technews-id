<?php
/**
 * TechNews ID - Portal Setup & Configuration Script
 */

require_once dirname(__DIR__) . '/configuration.php';
$config = new JConfig();

$pdo = new PDO(
    "mysql:host={$config->host};dbname={$config->db};charset=utf8mb4",
    $config->user,
    $config->password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
$prefix = $config->dbprefix;

echo "Setting up Navigation Menu items...\n";

// 1. Setup Menu items for categories
$menuItems = [
    [
        'title' => 'Artificial Intelligence',
        'alias' => 'ai',
        'catid' => 8,
        'lft'   => 43,
        'rgt'   => 44
    ],
    [
        'title' => 'Gadget & Hardware',
        'alias' => 'gadget',
        'catid' => 9,
        'lft'   => 45,
        'rgt'   => 46
    ],
    [
        'title' => 'Cybersecurity',
        'alias' => 'cybersecurity',
        'catid' => 10,
        'lft'   => 47,
        'rgt'   => 48
    ],
    [
        'title' => 'Startup & Bisnis',
        'alias' => 'startup-bisnis',
        'catid' => 11,
        'lft'   => 49,
        'rgt'   => 50
    ]
];

$stmtMenuCheck = $pdo->prepare("SELECT id FROM {$prefix}menu WHERE alias = :alias AND menutype = 'mainmenu'");
$stmtMenuInsert = $pdo->prepare("
    INSERT INTO {$prefix}menu 
    (menutype, title, alias, note, path, link, type, published, parent_id, level, component_id, checked_out, checked_out_time, browserNav, access, img, template_style_id, params, lft, rgt, home, language, client_id)
    VALUES
    ('mainmenu', :title, :alias, '', :path, :link, 'component', 1, 1, 1, 19, NULL, NULL, 0, 1, '', 0, :params, :lft, :rgt, 0, '*', 0)
");

foreach ($menuItems as $item) {
    $stmtMenuCheck->execute([':alias' => $item['alias']]);
    if ($stmtMenuCheck->fetch()) {
        echo "  - Menu item '{$item['title']}' already exists.\n";
        continue;
    }

    $link = "index.php?option=com_content&view=category&id={$item['catid']}";
    $params = json_encode([
        'layout_type' => 'blog',
        'show_category_title' => '1',
        'show_description' => '1',
        'num_leading_articles' => '1',
        'num_intro_articles' => '6',
        'num_columns' => '2',
        'num_links' => '4',
        'show_subcategory_content' => '0',
        'orderby_pri' => 'none',
        'orderby_sec' => 'rdate',
        'order_date' => 'created',
        'show_pagination' => '2',
        'show_pagination_results' => '1',
        'show_title' => '1',
        'link_titles' => '1',
        'show_intro' => '1',
        'show_category' => '1',
        'link_category' => '1',
        'show_author' => '1',
        'show_create_date' => '1',
        'show_hits' => '1'
    ]);

    $stmtMenuInsert->execute([
        ':title' => $item['title'],
        ':alias' => $item['alias'],
        ':path'  => $item['alias'],
        ':link'  => $link,
        ':params' => $params,
        ':lft'   => $item['lft'],
        ':rgt'   => $item['rgt']
    ]);
    echo "  + Added menu item: {$item['title']} (link: {$link})\n";
}

// Update Root Menu Item rgt
$pdo->exec("UPDATE {$prefix}menu SET rgt = 51 WHERE id = 1");

// 2. Configure Modules
echo "\nConfiguring Portal Modules...\n";

// Position Main Menu to 'menu'
$pdo->exec("UPDATE {$prefix}modules SET position = 'menu', showtitle = 0 WHERE id = 1");

// Module: Latest Tech News in sidebar-right
$stmtModCheck = $pdo->prepare("SELECT id FROM {$prefix}modules WHERE title = :title LIMIT 1");
$stmtModInsert = $pdo->prepare("
    INSERT INTO {$prefix}modules 
    (asset_id, title, note, content, ordering, position, checked_out, checked_out_time, publish_up, publish_down, published, module, access, showtitle, params, client_id, language)
    VALUES
    (0, :title, '', :content, :ordering, :position, NULL, NULL, NULL, NULL, 1, :module, 1, :showtitle, :params, 0, '*')
");

$modulesToAdd = [
    [
        'title' => '⚡ Berita Terpopuler',
        'module' => 'mod_articles_popular',
        'position' => 'sidebar-right',
        'ordering' => 1,
        'showtitle' => 1,
        'content' => '',
        'params' => json_encode([
            'catid' => [],
            'count' => 5,
            'featured' => 'show',
            'layout' => '_:default',
            'moduleclass_sfx' => 'card'
        ])
    ],
    [
        'title' => '🔥 Berita Teknologi Terbaru',
        'module' => 'mod_articles_latest',
        'position' => 'sidebar-right',
        'ordering' => 2,
        'showtitle' => 1,
        'content' => '',
        'params' => json_encode([
            'catid' => [],
            'count' => 6,
            'featured' => 'show',
            'ordering' => 'c_dsc',
            'layout' => '_:default',
            'moduleclass_sfx' => 'card'
        ])
    ],
    [
        'title' => 'Tentang TechNews ID',
        'module' => 'mod_custom',
        'position' => 'sidebar-right',
        'ordering' => 3,
        'showtitle' => 1,
        'content' => '<div class="p-2"><p class="text-secondary small mb-2"><strong>TechNews ID</strong> adalah portal kurasi berita teknologi independen berbasis CMS Joomla 6 dengan integrasi <em>Automated News Aggregator Engine</em>.</p><div class="d-grid gap-2"><a href="https://linkedin.com" target="_blank" class="btn btn-outline-primary btn-sm">💼 Terhubung di LinkedIn</a></div></div>',
        'params' => json_encode([
            'prepare_content' => 1,
            'layout' => '_:default',
            'moduleclass_sfx' => 'card'
        ])
    ],
    [
        'title' => 'TechNews Live Banner',
        'module' => 'mod_custom',
        'position' => 'above-content',
        'ordering' => 1,
        'showtitle' => 0,
        'content' => '<div class="technews-announcement-bar"><div class="d-flex align-items-center"><span class="badge bg-danger me-2 animate-pulse">LIVE AGGREGATOR</span><span class="fw-semibold text-dark">Portal Berita Teknologi Terkini — AI, Gadget, Cybersecurity & Ekosistem Startup.</span></div><small class="text-muted d-none d-md-block">Disinkronkan otomatis secara real-time</small></div>',
        'params' => json_encode([
            'prepare_content' => 1,
            'layout' => '_:default'
        ])
    ]
];

foreach ($modulesToAdd as $mod) {
    $stmtModCheck->execute([':title' => $mod['title']]);
    if ($stmtModCheck->fetch()) {
        echo "  - Module '{$mod['title']}' already exists.\n";
        continue;
    }

    $stmtModInsert->execute([
        ':title' => $mod['title'],
        ':content' => $mod['content'],
        ':ordering' => $mod['ordering'],
        ':position' => $mod['position'],
        ':module' => $mod['module'],
        ':showtitle' => $mod['showtitle'],
        ':params' => $mod['params']
    ]);

    $modId = $pdo->lastInsertId();
    // Assign to all pages (menuid = 0)
    $pdo->exec("INSERT IGNORE INTO {$prefix}modules_menu (moduleid, menuid) VALUES ({$modId}, 0)");
    echo "  + Added module: {$mod['title']} at position '{$mod['position']}' (ID: {$modId})\n";
}

echo "\nPortal configuration successfully applied!\n";
