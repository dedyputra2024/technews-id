<?php
/**
 * TechNews ID - Robust Automated News Aggregator Engine v3.0
 * Ingests from curated International, Indonesian, and Community Tech Platforms:
 * - International: The Verge, TechCrunch, Wired, Ars Technica, Engadget
 * - Indonesia: Jagat Review, Tech in Asia, Antara News Tekno, CNN Indonesia, CNBC Indonesia, Sindonews
 * - Community & Aggregation: Hacker News (Y Combinator)
 */

$isCli = (php_sapi_name() === 'cli');
$cronToken = 'technews_secure_cron_2026';
$isWebCron = (isset($_GET['token']) && $_GET['token'] === $cronToken);

if (!$isCli && !$isWebCron) {
    http_response_code(403);
    die("Akses ditolak: Gunakan CLI atau panggil via web dengan token yang valid (?token=" . $cronToken . ").\n");
}

if (!$isCli) {
    header('Content-Type: text/plain; charset=utf-8');
    
    // Server-side lock: prevent multiple concurrent web runs within 30 minutes
    $lockFile = sys_get_temp_dir() . '/technews_cron.lock';
    if (file_exists($lockFile) && (time() - filemtime($lockFile)) < 1800) {
        die("SKIPPED: Eksekusi dibatasi maksimal sekali per 30 menit.\n");
    }
    @touch($lockFile);
}

define('_JEXEC', 1);

require_once dirname(__DIR__) . '/configuration.php';
$config = new JConfig();

$dsn = "mysql:host={$config->host};dbname={$config->db};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $config->user, $config->password, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage() . "\n");
}

$prefix = $config->dbprefix;

echo "=================================================================\n";
echo "   TechNews ID - Multi-Source Global & Local Aggregator v3.0     \n";
echo "=================================================================\n";

define('CAT_AI', 8);
define('CAT_GADGET', 9);
define('CAT_CYBER', 10);
define('CAT_STARTUP', 11);

// Curated feed sources strictly matching user guide
$feeds = [
    // 1. Media Teknologi Internasional
    [
        'source' => 'The Verge',
        'url'    => 'https://www.theverge.com/rss/index.xml',
        'type'   => 'International',
        'limit'  => 3
    ],
    [
        'source' => 'TechCrunch',
        'url'    => 'https://techcrunch.com/feed/',
        'type'   => 'International',
        'limit'  => 3
    ],
    [
        'source' => 'Ars Technica',
        'url'    => 'https://feeds.arstechnica.com/arstechnica/index',
        'type'   => 'International',
        'limit'  => 3
    ],
    [
        'source' => 'Engadget',
        'url'    => 'https://www.engadget.com/rss.xml',
        'type'   => 'International',
        'limit'  => 3
    ],
    [
        'source' => 'Wired',
        'url'    => 'https://www.wired.com/feed/rss',
        'type'   => 'International',
        'limit'  => 3
    ],

    // 2. Media Teknologi Indonesia
    [
        'source' => 'Jagat Review',
        'url'    => 'https://www.jagatreview.com/feed/',
        'type'   => 'Indonesia',
        'limit'  => 3
    ],
    [
        'source' => 'Tech in Asia Indonesia',
        'url'    => 'https://www.techinasia.com/feed',
        'type'   => 'Indonesia',
        'limit'  => 3
    ],
    [
        'source' => 'Antara News Tekno',
        'url'    => 'https://www.antaranews.com/rss/tekno.xml',
        'type'   => 'Indonesia',
        'limit'  => 3
    ],
    [
        'source' => 'CNN Indonesia Teknologi',
        'url'    => 'https://www.cnnindonesia.com/teknologi/rss',
        'type'   => 'Indonesia',
        'limit'  => 3
    ],
    [
        'source' => 'CNBC Indonesia Tech',
        'url'    => 'https://www.cnbcindonesia.com/tech/rss',
        'type'   => 'Indonesia',
        'limit'  => 3
    ],

    // 3. Platform Komunitas & Agregasi Awal
    [
        'source' => 'Hacker News (Y Combinator)',
        'url'    => 'https://news.ycombinator.com/rss',
        'type'   => 'Community',
        'limit'  => 2
    ]
];

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return !empty($text) ? substr($text, 0, 100) : 'tech-' . time();
}

function isOffTopic($text) {
    $offTopicKeywords = [
        'hujan', 'cuaca', 'gempa', 'bmkg', 'banjir',
        'kain kafan', 'arkeologi', 'mumi', 'wolverine purba', 'fosil', 'dinosaurus',
        'pilpres', 'pilkada', 'partai politik', 'kampanye',
        'gosip', 'artis', 'perceraian', 'perselingkuhan', 'resep masakan'
    ];
    foreach ($offTopicKeywords as $kw) {
        if (stripos($text, $kw) !== false) {
            return true;
        }
    }
    return false;
}

function classifyArticle($title, $desc) {
    $text = ' ' . strtolower($title . ' ' . $desc) . ' ';

    if (isOffTopic($text)) {
        return false;
    }

    $scores = [
        CAT_CYBER   => 0,
        CAT_AI      => 0,
        CAT_STARTUP => 0,
        CAT_GADGET  => 0
    ];

    // 1. Cybersecurity (ID & EN)
    $cyberPatterns = [
        '/\b(siber|cyber|cybersecurity|hacker|hackers|hacking|peretas|ransomware|breach|data breach|bobol|keamanan|kebocoran data|pdp|phishing|malware|spyware|trojan|privasi|privacy|enkripsi|encryption|scam|judi online|judol|vulnerability|zero-day|firewall|antivirus|bais)\b/i' => 3
    ];
    foreach ($cyberPatterns as $pat => $weight) {
        if (preg_match_all($pat, $text, $matches)) {
            $scores[CAT_CYBER] += count($matches[0]) * $weight;
        }
    }

    // 2. AI (ID & EN)
    $aiPatterns = [
        '/\b(ai|artificial intelligence|kecerdasan buatan|chatgpt|openai|claude|gemini|deepseek|llm|llms|machine learning|deep learning|generative ai|copilot|meta ai|nvidia ai|neural network|agentic|robotics|robotika|model bahasa)\b/i' => 3
    ];
    foreach ($aiPatterns as $pat => $weight) {
        if (preg_match_all($pat, $text, $matches)) {
            $scores[CAT_AI] += count($matches[0]) * $weight;
        }
    }

    // 3. Startup & Bisnis (ID & EN)
    $startupPatterns = [
        '/\b(startup|startups|investasi|investment|pendanaan|funding|raised|valuation|bursa|saham|ipo|fintech|e-commerce|tokopedia|shopee|gojek|grab|unicorn|decacorn|venture capital|venture|vc|modal ventura|layoff|phk|acquisition|merger|y combinator|seed round)\b/i' => 3,
        '/\b(data center|telekomunikasi|telco|lelang frekuensi|ekonomi digital|transformasi digital)\b/i' => 3
    ];
    foreach ($startupPatterns as $pat => $weight) {
        if (preg_match_all($pat, $text, $matches)) {
            $scores[CAT_STARTUP] += count($matches[0]) * $weight;
        }
    }

    // 4. Gadget & Hardware (ID & EN)
    $gadgetPatterns = [
        '/\b(gadget|gadgets|smartphone|smartphones|hp|ponsel|laptop|laptops|komputer|tablet|chip|chips|chipset|processor|prosesor|gpu|cpu|intel|amd|snapdragon|apple|iphone|ipad|macbook|samsung|galaxy|xiaomi|oppo|vivo|realme|asus|lenovo|jagat review|unboxing|benchmark|hardware|wearable|smartwatch|tws|camera|kamera|oled|display|battery|review)\b/i' => 3
    ];
    foreach ($gadgetPatterns as $pat => $weight) {
        if (preg_match_all($pat, $text, $matches)) {
            $scores[CAT_GADGET] += count($matches[0]) * $weight;
        }
    }

    arsort($scores);
    $topScore = reset($scores);
    $topCat = key($scores);

    if ($topScore === 0) {
        if (preg_match('/\b(tech|technology|teknologi|digital|internet|app|apps|application|software|update|features|android|ios|windows|linux|web|browser)\b/i', $text)) {
            return CAT_GADGET;
        }
        return false;
    }

    return $topCat;
}

function extractImage($item, $desc) {
    if (isset($item->enclosure) && isset($item->enclosure['url'])) {
        return (string)$item->enclosure['url'];
    }
    $namespaces = $item->getNameSpaces(true);
    if (isset($namespaces['media'])) {
        $media = $item->children($namespaces['media']);
        if (isset($media->content) && isset($media->content->attributes()['url'])) {
            return (string)$media->content->attributes()['url'];
        }
        if (isset($media->thumbnail) && isset($media->thumbnail->attributes()['url'])) {
            return (string)$media->thumbnail->attributes()['url'];
        }
    }
    if (preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $desc, $matches)) {
        return $matches[1];
    }
    return '';
}

$stmtCheck = $pdo->prepare("SELECT id FROM {$prefix}content WHERE alias = :alias OR title = :title LIMIT 1");
$stmtInsert = $pdo->prepare("
    INSERT INTO {$prefix}content 
    (asset_id, title, alias, introtext, `fulltext`, state, catid, created, created_by, created_by_alias, modified, publish_up, images, urls, attribs, version, ordering, metakey, metadesc, access, hits, metadata, featured, language, note)
    VALUES
    (0, :title, :alias, :introtext, :fulltext, 1, :catid, :created, 332, 'Redaksi TechNews', :modified, :publish_up, :images, '', '{\"show_title\":\"1\",\"link_titles\":\"1\",\"show_intro\":\"1\",\"show_category\":\"1\",\"show_author\":\"1\",\"show_create_date\":\"1\",\"show_hits\":\"1\"}', 1, 0, '', :metadesc, 1, 0, '{\"robots\":\"\",\"author\":\"TechNews ID\",\"rights\":\"\",\"xreference\":\"\"}', :featured, '*', '')
");

$totalInserted = 0;
$totalSkipped = 0;
$totalRejected = 0;

$headers = [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept: application/rss+xml, application/xml, text/xml, */*'
];

foreach ($feeds as $feedInfo) {
    echo "\n[FETCH - {$feedInfo['type']}] {$feedInfo['source']} ...\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $feedInfo['url']);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $xmlData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || empty($xmlData)) {
        echo "  [WARN] Failed to fetch feed (HTTP {$httpCode})\n";
        continue;
    }

    libxml_use_internal_errors(true);
    $rss = simplexml_load_string($xmlData, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$rss) {
        echo "  [WARN] XML Parse Error.\n";
        continue;
    }

    // Support both RSS 2.0 and Atom feeds
    $items = [];
    if (isset($rss->channel->item)) {
        $items = $rss->channel->item;
    } elseif (isset($rss->entry)) {
        $items = $rss->entry;
    }

    $count = 0;
    foreach ($items as $item) {
        if ($count >= $feedInfo['limit']) break;

        $title = trim((string)$item->title);
        $link = '';
        if (isset($item->link['href'])) {
            $link = (string)$item->link['href'];
        } elseif (isset($item->link)) {
            $link = trim((string)$item->link);
        }

        $rawDesc = '';
        if (isset($item->description)) {
            $rawDesc = (string)$item->description;
        } elseif (isset($item->summary)) {
            $rawDesc = (string)$item->summary;
        } elseif (isset($item->content)) {
            $rawDesc = (string)$item->content;
        }

        $cleanDesc = trim(strip_tags($rawDesc));
        if (empty($cleanDesc)) {
            $cleanDesc = $title;
        }

        $pubDate = date('Y-m-d H:i:s');
        if (!empty($item->pubDate)) {
            $pubDate = date('Y-m-d H:i:s', strtotime((string)$item->pubDate));
        } elseif (!empty($item->published)) {
            $pubDate = date('Y-m-d H:i:s', strtotime((string)$item->published));
        } elseif (!empty($item->updated)) {
            $pubDate = date('Y-m-d H:i:s', strtotime((string)$item->updated));
        }

        if (empty($title)) continue;

        $catId = classifyArticle($title, $cleanDesc);
        if ($catId === false) {
            $totalRejected++;
            continue;
        }

        $alias = slugify($title);

        $stmtCheck->execute([':alias' => $alias, ':title' => $title]);
        if ($stmtCheck->fetch()) {
            $totalSkipped++;
            continue;
        }

        $imageUrl = extractImage($item, $rawDesc);
        // Default tech visual if source feed does not embed an image
        if (empty($imageUrl)) {
            $defaultImages = [
                CAT_AI => 'https://images.unsplash.com/photo-1677442136019-21780efad99a?w=800&auto=format&fit=crop&q=80',
                CAT_GADGET => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&auto=format&fit=crop&q=80',
                CAT_CYBER => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&auto=format&fit=crop&q=80',
                CAT_STARTUP => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&auto=format&fit=crop&q=80'
            ];
            $imageUrl = $defaultImages[$catId] ?? 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80';
        }

        $badgeColor = match($feedInfo['type']) {
            'International' => 'bg-danger',
            'Community'     => 'bg-dark',
            default         => 'bg-primary'
        };

        $introText = "<p class=\"lead text-muted\">" . htmlspecialchars($cleanDesc) . "</p>";
        $fullText = "<p>Kabar teknologi terkini ini menjadi sorotan penting dalam ekosistem digital global dan memberikan gambaran mendalam seputar arah inovasi, komputasi, dan adopsi industri masa depan.</p>" .
            "<div class=\"technews-source-attribution p-3 my-4 bg-dark text-light rounded border-start border-4 border-danger shadow-sm\">" .
            "  <div class=\"d-flex align-items-center mb-1\">" .
            "    <span class=\"badge bg-danger me-2\">" . htmlspecialchars($feedInfo['source']) . "</span>" .
            "    <small class=\"text-secondary\">Liputan Terverifikasi: <strong>" . htmlspecialchars($feedInfo['source']) . "</strong></small>" .
            "  </div>" .
            "  <div>" .
            "    <small class=\"text-light\">Baca liputan mendalam sumber asli di: <a href=\"" . htmlspecialchars($link) . "\" target=\"_blank\" rel=\"noopener nofollow\" class=\"fw-bold text-danger text-decoration-none\">" . htmlspecialchars($feedInfo['source']) . " &rarr;</a></small>" .
            "  </div>" .
            "</div>";

        $imagesData = [
            'image_intro' => $imageUrl,
            'float_intro' => '',
            'image_intro_alt' => $title,
            'image_intro_caption' => '',
            'image_fulltext' => $imageUrl,
            'float_fulltext' => '',
            'image_fulltext_alt' => $title,
            'image_fulltext_caption' => 'Sumber: ' . $feedInfo['source']
        ];
        $imagesJson = json_encode($imagesData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $stmtInsert->execute([
            ':title' => $title,
            ':alias' => $alias,
            ':introtext' => $introText,
            ':fulltext' => $fullText,
            ':catid' => $catId,
            ':created' => $pubDate,
            ':modified' => $pubDate,
            ':publish_up' => $pubDate,
            ':images' => $imagesJson,
            ':metadesc' => mb_substr($cleanDesc, 0, 160),
            ':featured' => 0
        ]);

        $articleId = $pdo->lastInsertId();

        $catName = match($catId) {
            CAT_AI => 'AI',
            CAT_GADGET => 'Gadget',
            CAT_CYBER => 'Cybersecurity',
            CAT_STARTUP => 'Startup',
            default => 'General'
        };

        echo "  [+] [{$catName}] [{$feedInfo['source']}] {$title} (ID: {$articleId})\n";
        $totalInserted++;
        $count++;
    }
}

echo "\n=================================================================\n";
echo "Aggregator Execution Complete!\n";
echo "  - Total New Articles Inserted: {$totalInserted}\n";
echo "  - Total Skipped (Duplicates): {$totalSkipped}\n";
echo "  - Total Rejected (Off-Topic): {$totalRejected}\n";
echo "=================================================================\n";
