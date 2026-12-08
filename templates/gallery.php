<?php
defined('ROOT') || exit;
/** @var array $items @var string $album @var array $counts */
$heroTitle = $album ? t('album_' . $album) : t('gallery'); $heroKicker = t('gallery');
$crumbs = $album ? [t('gallery') => gallery_url(), t('album_' . $album) => null] : [t('gallery') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container">
    <nav class="chips" aria-label="<?= e(t('albums')) ?>">
      <a class="chip<?= !$album ? ' is-active' : '' ?>" href="<?= e(gallery_url()) ?>"<?= !$album ? ' aria-current="page"' : '' ?>><?= e(t('view_all')) ?> <small><?= (int)$counts[''] ?></small></a>
      <?php foreach (array_keys(GALLERY_ALBUMS) as $k): if (empty($counts[$k])) continue; ?>
        <a class="chip<?= $album === $k ? ' is-active' : '' ?>" href="<?= e(gallery_url($k)) ?>"<?= $album === $k ? ' aria-current="page"' : '' ?>><?= e(t('album_' . $k)) ?> <small><?= (int)$counts[$k] ?></small></a>
      <?php endforeach; ?>
    </nav>
    <?php if (!$items): ?><div class="empty"><?= icon('camera') ?><p><?= e(t('nothing_found')) ?></p></div><?php endif; ?>
    <div class="masonry">
      <?php foreach ($items as $g): $alt = tr($g, 'alt') ?: tr($g, 'caption'); $ctx = tr($g, 'context'); ?>
        <a class="masonry__item" href="<?= e(media_url($g['image'])) ?>" data-lightbox="gallery" data-caption="<?= e(trim(tr($g, 'caption') . ($ctx ? ' · ' . $ctx : ''))) ?>">
          <img src="<?= e(media_url($g['image'])) ?>" alt="<?= e($alt) ?>" loading="lazy" decoding="async">
          <?php if (tr($g, 'caption') || $ctx): ?><span><?= e(tr($g, 'caption')) ?><?php if ($ctx): ?><small><?= e($ctx) ?></small><?php endif; ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
