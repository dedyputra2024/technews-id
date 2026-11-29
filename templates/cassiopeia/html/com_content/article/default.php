<?php

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Associations;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\FileLayout;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Administrator\Extension\ContentComponent;
use Joomla\Component\Content\Site\Helper\RouteHelper;

/** @var \Joomla\Component\Content\Site\View\Article\HtmlView $this */
$params  = $this->item->params;
$canEdit = $params->get('access-edit');
$user    = $this->getCurrentUser();
$info    = $params->get('info_block_position', 0);
$htag    = $this->params->get('show_page_heading') ? 'h2' : 'h1';

$assocParam        = (Associations::isEnabled() && $params->get('show_associations'));
$currentDate       = Factory::getDate()->format('Y-m-d H:i:s');
$isNotPublishedYet = $this->item->publish_up > $currentDate;
$isExpired         = !is_null($this->item->publish_down) && $this->item->publish_down < $currentDate;

// Format Indonesian Date
$pubDateObj = Factory::getDate($this->item->publish_up ?: $this->item->created);
$pubDateStr = $pubDateObj->format('d F Y, H:i') . ' WIB';
$bulanIndo = [
    'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April',
    'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus',
    'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
];
$pubDateIndo = strtr($pubDateStr, $bulanIndo);

// Deduplicate lead paragraph in article body if intro is repeated verbatim
$cleanBody = $this->item->text;
$cleanBody = preg_replace('/(<p class="lead[^"]*">(.*?)<\/p>)\s*<p>\2<\/p>/is', '$1', $cleanBody);
// Also replace Bootstrap blue primary badge with editorial red in attribution
$cleanBody = str_replace(['border-primary', 'bg-primary'], ['border-danger', 'bg-danger'], $cleanBody);
?>
<article class="com-content-article item-page<?php echo $this->pageclass_sfx; ?>" itemscope itemtype="https://schema.org/NewsArticle">
    <meta itemprop="inLanguage" content="<?php echo ($this->item->language === '*') ? Factory::getApplication()->get('language') : $this->item->language; ?>">
    <meta itemprop="mainEntityOfPage" content="<?php echo Uri::current(); ?>">

    <!-- Category Pill Badge -->
    <?php if ($this->item->category_title) : ?>
    <div class="article-category-badge mb-2">
        <span class="badge bg-danger text-uppercase fw-bold px-3 py-2" style="letter-spacing: 0.5px; font-size: 0.75rem;">
            <?php echo $this->escape($this->item->category_title); ?>
        </span>
    </div>
    <?php endif; ?>

    <!-- Article Headline -->
    <header class="article-header mb-3">
        <h1 class="article-title fw-bold" itemprop="headline" style="font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.5px; line-height: 1.25;">
            <?php echo $this->escape($this->item->title); ?>
        </h1>
        
        <!-- Clean Indonesian Editorial Metadata -->
        <div class="article-meta text-muted small d-flex flex-wrap align-items-center gap-2 py-2 border-top border-bottom my-3">
            <span>Penulis: <strong class="text-dark" itemprop="author">Redaksi TechNews</strong></span>
            <span>&bull;</span>
            <span itemprop="datePublished" content="<?php echo $pubDateObj->toIso8601(); ?>">Diterbitkan: <?php echo $pubDateIndo; ?></span>
            <?php if ($this->item->hits) : ?>
            <span>&bull;</span>
            <span>Dibaca: <?php echo number_format($this->item->hits, 0, ',', '.'); ?> kali</span>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($canEdit) : ?>
        <?php echo LayoutHelper::render('joomla.content.icons', ['params' => $params, 'item' => $this->item]); ?>
    <?php endif; ?>

    <!-- Full Image / Featured Photo -->
    <?php if (!empty($this->item->images)) : 
        $imgObj = json_decode($this->item->images);
        $imgSrc = !empty($imgObj->image_fulltext) ? $imgObj->image_fulltext : (!empty($imgObj->image_intro) ? $imgObj->image_intro : '');
        $imgCaption = !empty($imgObj->image_fulltext_caption) ? $imgObj->image_fulltext_caption : (!empty($imgObj->image_intro_caption) ? $imgObj->image_intro_caption : '');
        if ($imgSrc) : ?>
        <figure class="article-featured-image mb-4">
            <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo $this->escape($this->item->title); ?>" class="img-fluid rounded shadow-sm w-100" style="max-height: 480px; object-fit: cover;" itemprop="image">
            <?php if ($imgCaption) : ?>
            <figcaption class="text-muted small mt-2 fst-italic text-end">
                <?php echo $this->escape($imgCaption); ?>
            </figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; endif; ?>

    <!-- Article Content -->
    <div class="com-content-article__body article-body-text" itemprop="articleBody" style="font-size: 1.05rem; line-height: 1.8; color: #1e293b;">
        <?php echo $cleanBody; ?>
    </div>

    <!-- Editorial Back & Share Navigation -->
    <div class="article-footer-nav d-flex justify-content-between align-items-center my-4 pt-3 border-top">
        <a href="<?php echo Uri::base(); ?>" class="btn btn-outline-dark btn-sm fw-bold">
            &larr; Kembali ke Beranda
        </a>
        <div class="d-flex gap-2">
            <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($this->item->title . ' ' . Uri::current()); ?>" target="_blank" rel="noopener nofollow" class="btn btn-sm btn-outline-success">
                Bagikan WhatsApp
            </a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(Uri::current()); ?>" target="_blank" rel="noopener nofollow" class="btn btn-sm btn-outline-primary">
                LinkedIn
            </a>
        </div>
    </div>

    <!-- Joomla Article Pagination (if any) -->
    <?php if (!empty($this->item->pagination) && $this->item->paginationposition) : ?>
        <div class="article-pagination-wrapper">
            <?php echo $this->item->pagination; ?>
        </div>
    <?php endif; ?>
</article>
