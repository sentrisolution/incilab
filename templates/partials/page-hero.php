<?php
defined('ROOT') || exit;
/** @var string $heroTitle @var array $crumbs (label => url) @var string|null $heroText @var string|null $heroKicker */
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="breadcrumb">
      <a href="<?= e(url('home')) ?>"><?= e(t('home')) ?></a>
      <?php foreach (($crumbs ?? []) as $cl => $cu): ?>
        <?= icon('chevron-right', 'ic ic--xs') ?>
        <?php if ($cu): ?><a href="<?= e($cu) ?>"><?= e($cl) ?></a><?php else: ?><span aria-current="page"><?= e($cl) ?></span><?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <?php if (!empty($heroKicker)): ?><span class="kicker kicker--light"><?= e(up($heroKicker)) ?></span><?php endif; ?>
    <h1><?= e($heroTitle) ?></h1>
    <?php if (!empty($heroText)): ?><p class="page-hero__text"><?= e($heroText) ?></p><?php endif; ?>
  </div>
</section>
