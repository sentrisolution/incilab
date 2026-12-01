<?php
defined('ROOT') || exit;
/** @var string $q @var array $results */
$heroTitle = t('search'); $crumbs = [t('search') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container container--narrow">
    <form class="search-form" method="get" action="<?= e(url('search')) ?>" role="search">
      <?= icon('search') ?>
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search_placeholder')) ?>" aria-label="<?= e(t('search')) ?>" autofocus>
      <button class="btn btn--primary" type="submit"><?= e(t('search')) ?></button>
    </form>
    <?php if ($q !== ''): ?>
      <h2 class="search-count"><?= e(t('search_results')) ?>: <?= count($results) ?></h2>
      <?php if (!$results): ?><div class="empty"><?= icon('search') ?><p><?= e(t('nothing_found')) ?></p></div><?php endif; ?>
      <ul class="results">
        <?php foreach ($results as $r): ?>
          <li><a href="<?= e($r['url']) ?>"><?php if ($r['type']): ?><small><?= e(up($r['type'])) ?></small><?php endif; ?><b><?= e($r['title']) ?></b><span><?= e($r['text']) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
