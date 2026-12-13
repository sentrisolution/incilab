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
      <?php foreach ($items as $g): $alt = tr($g, 'alt') ?: tr($g, 'caption'); $ctx = tr($g, 'context'); $links = gallery_links($g); ?>
        <figure class="gitem">
          <a class="masonry__item" href="<?= e(img_src($g['image'])) ?>" data-lightbox="gallery" data-caption="<?= e(gallery_caption($g)) ?>">
            <img src="<?= e(img_src($g['image'])) ?>"<?= img_wh($g['image']) ?> alt="<?= e($alt) ?>" loading="lazy" decoding="async">
            <span class="sr-only"><?= e(t('gallery_open')) ?></span>
            <?php if (!empty($g['illustrative'])): ?><em class="gitem__tag"><?= e(t('gallery_illustrative')) ?></em><?php endif; ?>
          </a>
          <figcaption>
            <?php if (tr($g, 'caption')): ?><b><?= e(tr($g, 'caption')) ?></b><?php endif; ?>
            <?php foreach ($links as [$lbl, $name, $href]): ?><small><?= e($lbl) ?>: <a href="<?= e($href) ?>"><?= e($name) ?></a></small><?php endforeach; ?>
            <?php if ($ctx): ?><small><?= e($ctx) ?></small><?php endif; ?>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
