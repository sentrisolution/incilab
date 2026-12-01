<?php
defined('ROOT') || exit;
/** @var array $s @var array $others */
$heroTitle = tr($s, 'title'); $heroText = tr($s, 'excerpt'); $crumbs = [t('services') => url('services'), tr($s, 'title') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container with-aside">
    <article class="prose reveal">
      <?php if ($s['image']): ?><figure class="prose__cover"><img src="<?= e(media_url($s['image'])) ?>" alt="<?= e(tr($s, 'title')) ?>"></figure><?php endif; ?>
      <?= tr($s, 'content') ?>
      <div class="btn-row">
        <a class="btn btn--primary" href="<?= e(url('appointment', null, null, ['s' => tr($s, 'title')])) ?>"><?= icon('calendar-check') ?><?= e(t('appointment')) ?></a>
        <?php if (setting('tests_url')): ?><a class="btn btn--line" href="<?= e(setting('tests_url')) ?>" target="_blank" rel="noopener"><?= e(t('view_tests')) ?><?= icon('external') ?></a><?php endif; ?>
      </div>
    </article>
    <aside class="aside">
      <?php if ($others): ?>
      <div class="aside__box">
        <h3><?= e(t('other_services')) ?></h3>
        <ul class="aside__links">
          <?php foreach ($others as $o): ?><li><a href="<?= e(item_url('services', $o)) ?>"><?= icon($o['icon'] ?: 'flask') ?><span><?= e(tr($o, 'title')) ?></span><?= icon('chevron-right', 'ic ic--xs') ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php require ROOT . '/templates/partials/aside-contact.php'; ?>
    </aside>
  </div>
</section>
