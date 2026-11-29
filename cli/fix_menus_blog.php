<?php
require_once dirname(__DIR__) . '/configuration.php';
$cfg = new JConfig();
$pdo = new PDO("mysql:host={$cfg->host};dbname={$cfg->db};charset=utf8mb4", $cfg->user, $cfg->password);
$prefix = $cfg->dbprefix;

echo "Updating Menu items to Category Blog...\n";

$blogParams = json_encode([
    'layout_type' => 'blog',
    'show_category_title' => '1',
    'show_description' => '1',
    'show_description_image' => '0',
    'maxLevel' => '1',
    'show_empty_categories' => '0',
    'show_subcat_desc' => '0',
    'show_subcat_desc_image' => '0',
    'num_leading_articles' => '1',
    'num_intro_articles' => '6',
    'num_columns' => '2',
    'num_links' => '0',
    'multi_column_order' => '0',
    'show_subcategory_content' => '0',
    'orderby_pri' => 'none',
    'orderby_sec' => 'rdate',
    'order_date' => 'created',
    'show_pagination' => '2',
    'show_pagination_results' => '1',
    'show_title' => '1',
    'link_titles' => '1',
    'show_intro' => '1',
    'info_block_position' => '0',
    'show_category' => '1',
    'link_category' => '1',
    'show_author' => '1',
    'link_author' => '0',
    'show_create_date' => '1',
    'show_modify_date' => '0',
    'show_publish_date' => '0',
    'show_readmore' => '1',
    'show_readmore_title' => '0',
    'show_hits' => '1'
]);

$categories = [
    102 => 8,
    103 => 9,
    104 => 10,
    105 => 11
];

$stmtUpdate = $pdo->prepare("
    UPDATE {$prefix}menu 
    SET link = :link, params = :params
    WHERE id = :id
");

foreach ($categories as $menuId => $catId) {
    $link = "index.php?option=com_content&view=category&layout=blog&id={$catId}";
    $stmtUpdate->execute([
        ':link' => $link,
        ':params' => $blogParams,
        ':id' => $menuId
    ]);
    echo "  [v] Menu ID {$menuId} updated to: {$link}\n";
}

// Also update Home (Featured) menu item layout parameters
$homeParams = json_encode([
    'featured_categories' => [''],
    'layout_type' => 'blog',
    'num_leading_articles' => '1',
    'num_intro_articles' => '4',
    'num_columns' => '2',
    'num_links' => '0',
    'multi_column_order' => '0',
    'orderby_pri' => 'none',
    'orderby_sec' => 'front',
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
    'show_readmore' => '1',
    'show_readmore_title' => '0',
    'show_hits' => '1'
]);

$stmtHome = $pdo->prepare("UPDATE {$prefix}menu SET params = :params WHERE id = 101");
$stmtHome->execute([':params' => $homeParams]);
echo "  [v] Home Menu ID 101 updated with 2-column grid layout params.\n";

echo "Menu layout configuration complete!\n";
