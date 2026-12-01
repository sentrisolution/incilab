<?php
defined('ROOT') || exit;
/** @var array $items @var string $album */
$heroTitle = t('gallery'); $heroKicker = setting('site_name', true); $crumbs = [t('gallery') => null];
require ROOT . '/templates/partials/page-hero.php';
$albums = ['lab' => t('album_lab'), 'equipment' => t('album_equipment'), 'events' => t('album_events')];
?>
<section class="section">
  <div class="container">
    <div class="chips">
      <a class="chip<?= !$album ? ' is-active' : '' ?>" href="<?= e(url('gallery')) ?>"><?= e(t('view_all')) ?></a>
      <?php foreach ($albums as $k => $names): ?><a class="chip<?= $album === $k ? ' is-active' : '' ?>" href="<?= e(url('gallery', null, null, ['album' => $k])) ?>"><?= e($names) ?></a><?php endforeach; ?>
    </div>
    <div class="masonry">
      <?php foreach ($items as $g): ?>
        <a class="masonry__item" href="<?= e(media_url($g['image'])) ?>" data-lightbox="gallery">
          <img src="<?= e(media_url($g['image'])) ?>" alt="<?= e(tr($g, 'caption')) ?>" loading="lazy">
          <?php if (tr($g, 'caption')): ?><span><?= e(tr($g, 'caption')) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
