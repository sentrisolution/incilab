<?php
defined('ROOT') || exit;
/** @var array $s @var array $others */
$heroTitle = tr($s, 'title'); $heroText = tr($s, 'excerpt'); $crumbs = [t('services') => url('services'), tr($s, 'title') => null];
require ROOT . '/templates/partials/page-hero.php';
$branchRows = branches_active();
$cq = trim((string)$s['catalog_query']);
?>
<section class="section">
  <div class="container with-aside">
    <article class="prose reveal">
      <?php if ($s['image']): ?><figure class="prose__cover"><img src="<?= e(media_url($s['image'])) ?>" alt="" width="1200" height="675" decoding="async"></figure><?php endif; ?>
      <?php require_once ROOT . '/app/catalog.php'; ?>
      <div class="svc-content"><?= service_enrich(tr($s, 'content')) ?></div>
      <?php if ($branchRows): ?>
      <h2><?= e(t('where_to_apply')) ?></h2>
      <ul class="br-mini">
        <?php foreach ($branchRows as $b): ?>
          <li><b><?= e(tr($b, 'name')) ?></b><span><?= e(branch_address($b) ?: trim(tr($b, 'venue') . (tr($b, 'venue') ? ', ' : '') . tr($b, 'city'))) ?></span><?php if ($v = branch_hours($b, 'sample_hours', true) ?: branch_hours($b, 'hours', true)): ?><small><?= e($v) ?></small><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($v = setting('sample_hours', true) ?: setting('working_hours', true)): ?><p class="muted"><?= icon('clock', 'ic ic--xs') ?> <?= e($v) ?></p><?php endif; ?>
      <p><a class="link-arrow" href="<?= e(url('branches')) ?>"><?= e(t('branches')) ?><?= icon('arrow-right') ?></a></p>
      <?php endif; ?>
      <div class="btn-row">
        <?php if (array_filter(service_main_tests($s), fn($x) => $x['item'])): ?><a class="btn btn--primary" href="<?= e(url('tests', null, null, ['xidmet' => tr($s, 'slug')])) ?>"><?= icon('clipboard') ?><?= e(t('service_tests')) ?></a><?php endif; ?>
        <a class="btn btn--line" href="<?= e(url('appointment', null, null, ['s' => tr($s, 'title')])) ?>"><?= icon('calendar-check') ?><?= e(t('appointment')) ?></a>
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
