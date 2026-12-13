<?php
defined('ROOT') || exit;
/** @var array $post @var string $html @var array $toc @var array $related @var array|null $cat */
$title = tr($post, 'title', false);
$shareUrl = site_url(ltrim(substr(item_url('blog', $post), strlen(base_path())), '/'));
?>
<section class="page-hero page-hero--post">
  <div class="container container--narrow">
    <nav class="crumbs" aria-label="breadcrumb">
      <a href="<?= e(url('home')) ?>"><?= e(t('home')) ?></a><?= icon('chevron-right', 'ic ic--xs') ?>
      <a href="<?= e(url('blog')) ?>"><?= e(t('blog')) ?></a>
      <?php if ($cat): ?><?= icon('chevron-right', 'ic ic--xs') ?><a href="<?= e(cat_url($cat)) ?>"><?= e(tr($cat, 'name')) ?></a><?php endif; ?>
    </nav>
    <h1><?= e($title) ?></h1>
    <div class="post-meta">
      <span><?= icon('calendar', 'ic ic--xs') ?><time datetime="<?= e(substr((string)$post['published_at'], 0, 10)) ?>"><?= e(format_date($post['published_at'])) ?></time></span>
      <span><?= icon('clock', 'ic ic--xs') ?><?= reading_time($html) ?> <?= e(t('min_read')) ?></span>
    </div>
  </div>
</section>
<section class="section section--tight">
  <div class="container post-layout">
    <article class="prose prose--article">
      <?php if ($post['image']): ?><figure class="prose__cover"><img src="<?= e(img_src($post['image'])) ?>"<?= img_wh($post['image']) ?> alt="<?= e($title) ?>"></figure><?php endif; ?>
      <?= $html ?>
      <?php $editor = tr($post, 'medical_editor', false); $src = tr($post, 'sources', false); if ($editor || $src || $post['reviewed_at']): ?>
      <aside class="med-review">
        <?php if ($editor): ?><p><?= icon('stethoscope', 'ic ic--xs') ?><b><?= e(t('medical_editor')) ?>:</b> <?= e($editor) ?></p><?php endif; ?>
        <?php if ($post['reviewed_at']): ?><p><?= icon('calendar', 'ic ic--xs') ?><b><?= e(t('reviewed_at')) ?>:</b> <time datetime="<?= e(substr((string)$post['reviewed_at'], 0, 10)) ?>"><?= e(format_date($post['reviewed_at'])) ?></time></p><?php endif; ?>
        <?php if ($src): ?><div class="med-review__src"><b><?= e(t('sources')) ?></b><?= $src ?></div><?php endif; ?>
      </aside>
      <?php endif; ?>
      <div class="share">
        <span><?= icon('share', 'ic ic--xs') ?><?= e(t('share')) ?>:</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= rawurlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><?= icon('linkedin') ?></a>
        <a href="https://wa.me/?text=<?= rawurlencode($title . ' ' . $shareUrl) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
        <a href="https://t.me/share/url?url=<?= rawurlencode($shareUrl) ?>&text=<?= rawurlencode($title) ?>" target="_blank" rel="noopener" aria-label="Telegram"><?= icon('telegram') ?></a>
      </div>
    </article>
    <aside class="aside aside--sticky">
      <?php if (count($toc) > 2): ?>
      <div class="aside__box toc">
        <h2 class="aside__title"><?= e(t('toc')) ?></h2>
        <ol>
          <?php foreach ($toc as $h): ?><li class="toc__<?= e($h['level']) ?>"><a href="#<?= e($h['id']) ?>"><?= e($h['text']) ?></a></li><?php endforeach; ?>
        </ol>
      </div>
      <?php endif; ?>
      <?php require ROOT . '/templates/partials/aside-contact.php'; ?>
    </aside>
  </div>
</section>
<?php if ($related): ?>
<section class="section section--cream">
  <div class="container">
    <div class="sec-head"><h2><?= e(t('related_posts')) ?></h2></div>
    <div class="post-grid"><?php foreach ($related as $p) require ROOT . '/templates/partials/post-card.php'; ?></div>
  </div>
</section>
<?php endif; ?>
