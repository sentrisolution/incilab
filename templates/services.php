<?php
defined('ROOT') || exit;
/** @var array $services */
$heroTitle = t('services'); $heroKicker = setting('site_name', true); $heroText = setting('services_title', true, t('services_title')); $crumbs = [t('services') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container">
    <div class="svc-grid">
      <?php foreach ($services as $s) require ROOT . '/templates/partials/service-card.php'; ?>
    </div>
    <?php if (setting('tests_url')): ?>
    <div class="note-box reveal">
      <span class="note-box__icon"><?= icon('clipboard') ?></span>
      <div><h3><?= e(t('view_tests')) ?></h3><p><?= e(t('search_placeholder')) ?></p></div>
      <a class="btn btn--primary" href="<?= e(setting('tests_url')) ?>" target="_blank" rel="noopener"><?= e(t('view_tests')) ?><?= icon('external') ?></a>
    </div>
    <?php endif; ?>
  </div>
</section>
