<?php
defined('ROOT') || exit;
/** @var array $branches */
$heroTitle = t('branches'); $heroKicker = setting('site_name', true); $crumbs = [t('branches') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container br-grid">
    <?php foreach ($branches as $b): $q = $b['map_query'] ?: (tr($b, 'address', true, 'az') . ', ' . tr($b, 'city', true, 'az')); ?>
      <article class="br reveal<?= $b['is_main'] ? ' br--main' : '' ?>">
        <?php if ($b['is_main']): ?>
          <div class="br__map"><iframe loading="lazy" title="<?= e(tr($b, 'name')) ?>" src="https://maps.google.com/maps?q=<?= rawurlencode($q) ?>&amp;output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
        <?php elseif ($b['image']): ?>
          <div class="br__img"><img src="<?= e(media_url($b['image'])) ?>" alt="<?= e(tr($b, 'name')) ?>" loading="lazy"></div>
        <?php endif; ?>
        <div class="br__body">
          <span class="br__city"><?= icon('pin', 'ic ic--xs') ?><?= e(tr($b, 'city')) ?><?php if ($b['is_main']): ?> · <?= e(t('main_lab')) ?><?php endif; ?></span>
          <h2><?= e(tr($b, 'name')) ?></h2>
          <ul class="br__list">
            <?php if (tr($b, 'address')): ?><li><?= icon('pin') ?><span><?= e(tr($b, 'address')) ?></span></li><?php endif; ?>
            <?php if (tr($b, 'hours')): ?><li><?= icon('clock') ?><span><?= e(tr($b, 'hours')) ?></span></li><?php endif; ?>
            <?php $ph = $b['phone'] ?: setting('hotline'); if ($ph): ?><li><?= icon('phone') ?><a href="<?= e(tel_href($ph)) ?>"><?= e($ph) ?></a></li><?php endif; ?>
          </ul>
          <a class="link-arrow" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($q) ?>" target="_blank" rel="noopener"><?= e(t('open_map')) ?><?= icon('arrow-right') ?></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
