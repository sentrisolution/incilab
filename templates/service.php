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
      <?php if ($s['image']): ?><figure class="prose__cover"><img src="<?= e(img_src($s['image'])) ?>" alt="" width="1200" height="675" decoding="async"></figure><?php endif; ?>
      <?php require_once ROOT . '/app/catalog.php'; ?>
      <div class="svc-content"><?= service_enrich(tr($s, 'content'), !empty($s['show_usage'])) ?></div>
      <?php if (!empty($s['optional_on']) && trim(strip_tags(tr($s, 'optional_html'))) !== ''): ?><div class="svc-content"><?= service_enrich(tr($s, 'optional_html')) ?></div><?php endif; ?>
      <?php if (tr($s, 'where_note') !== ''): ?>
      <h2><?= e(t('where_to_apply')) ?></h2>
      <p><?= nl2br(e(tr($s, 'where_note'))) ?></p>
      <p><a class="link-arrow" href="<?= e(url('branches')) ?>"><?= e(t('branches')) ?><?= icon('arrow-right') ?></a></p>
      <?php elseif ($branchRows): ?>
      <h2><?= e(t('where_to_apply')) ?></h2>
      <ul class="br-mini">
        <?php foreach ($branchRows as $b): ?>
          <li><b><?= e(tr($b, 'name')) ?></b><span><?= e(branch_address($b) ?: trim(tr($b, 'venue') . (tr($b, 'venue') ? ', ' : '') . tr($b, 'city'))) ?></span><?php if ($v = branch_hours($b, 'sample_hours', true) ?: branch_hours($b, 'hours', true)): ?><small><?= e($v) ?></small><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($v = setting('sample_hours', true) ?: setting('working_hours', true)): ?><p class="muted"><?= icon('clock', 'ic ic--xs') ?> <?= e($v) ?></p><?php endif; ?>
      <p><a class="link-arrow" href="<?= e(url('branches')) ?>"><?= e(t('branches')) ?><?= icon('arrow-right') ?></a></p>
      <?php endif; ?>
      <?php $dc = trim((string)$s['doctor_contact']) ?: (setting('clinical_phone') ?: (setting('clinical_email') ?: setting('email')));
            $doctorsPage = DB::row("SELECT * FROM pages WHERE template = 'doctors' AND status = 1 ORDER BY sort, id LIMIT 1"); ?>
      <div class="note-box svc-doc">
        <span class="note-box__icon"><?= icon('stethoscope') ?></span>
        <div><h3><?= e(t('svc_doctor_contact')) ?></h3>
          <p><?= e(setting('clinical_note', true, t('test_clinical_contact'))) ?>
            <?php if ($dc !== ''): ?><a href="<?= e(strpos($dc, '@') !== false ? 'mailto:' . $dc . '?subject=' . rawurlencode(tr($s, 'title')) : tel_href($dc)) ?>"><?= e($dc) ?></a><?php endif; ?>
            <?php if ($doctorsPage): ?> · <a href="<?= e(page_url($doctorsPage)) ?>"><?= e(tr($doctorsPage, 'title')) ?></a><?php endif; ?></p>
        </div>
      </div>
      <div class="btn-row">
        <?php if (array_filter(service_main_tests($s), fn($x) => $x['item'])): ?><a class="btn btn--primary" href="<?= e(url('tests', null, null, ['xidmet' => tr($s, 'slug')])) ?>"><?= icon('clipboard') ?><?= e(t('service_tests')) ?></a><?php endif; ?>
        <a class="btn btn--line" href="<?= e(url('appointment', null, null, ['s' => tr($s, 'title')])) ?>"><?= icon('calendar-check') ?><?= e(t('appointment')) ?></a>
      </div>
    </article>
    <aside class="aside">
      <?php if ($others): ?>
      <div class="aside__box">
        <h2 class="aside__title"><?= e(t('other_services')) ?></h2>
        <ul class="aside__links">
          <?php foreach ($others as $o): ?><li><a href="<?= e(item_url('services', $o)) ?>"><?= icon($o['icon'] ?: 'flask') ?><span><?= e(tr($o, 'title')) ?></span><?= icon('chevron-right', 'ic ic--xs') ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php require ROOT . '/templates/partials/aside-contact.php'; ?>
    </aside>
  </div>
</section>
