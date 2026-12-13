<?php
defined('ROOT') || exit;
/** @var array $page */
$heroTitle = tr($page, 'title'); $heroText = tr($page, 'excerpt'); $crumbs = [tr($page, 'title') => null];
require ROOT . '/templates/partials/page-hero.php';
$tpl = $page['template'] ?: 'default';
$file = $page['attachment'];
?>
<section class="section">
  <div class="container with-aside">
    <article class="prose reveal">
      <?php if ($page['image']): ?><figure class="prose__cover"><img src="<?= e(img_src($page['image'])) ?>"<?= img_wh($page['image']) ?> alt="<?= e(tr($page, 'title')) ?>"></figure><?php endif; ?>
      <?= page_blocks(tr($page, 'content')) ?>
      <?php if ($tpl === 'doctors'): ?>
        <div class="pro-box">
          <h2 id="katalog"><?= e(t('tests_title')) ?></h2>
          <?php $tsId = 'ts-doc'; $q = ''; require ROOT . '/templates/partials/test-search.php'; ?>
          <?php if (setting('results_org_url')): ?>
          <div class="note-box">
            <span class="note-box__icon"><?= icon('results') ?></span>
            <div><h3><?= e(t('org_portal')) ?></h3><p><?= e(t('org_portal_text')) ?></p></div>
            <a class="btn btn--primary" href="<?= e(setting('results_org_url')) ?>" target="_blank" rel="noopener" data-track="org_portal"><?= e(t('org_portal_btn')) ?><?= icon('external') ?></a>
          </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php if ($tpl === 'home_sampling' || $tpl === 'doctors' || $tpl === 'companies'): ?>
        <div class="panel-card page-form" id="muraciet">
          <h2><?= e(t('form_title_' . $tpl)) ?></h2>
          <?php if ($tpl === 'home_sampling'): $apptId = 'home'; $apptHome = true; require ROOT . '/templates/partials/appointment-form.php';
                else: $formCompact = false; $formSubject = t('form_title_' . $tpl); $state = null;
                  // Müraciət növü: tərəfdaşlıq, konsultasiya və korporativ sorğular ayrıca mövzu ilə gəlir
                  $formTopics = array_map('t', $tpl === 'doctors' ? ['topic_partnership', 'topic_consult', 'topic_sample_logistics', 'topic_other'] : ['topic_corporate', 'topic_contract', 'topic_other']); require ROOT . '/templates/partials/contact-form.php'; endif; ?>
        </div>
      <?php endif; ?>
      <?php if ($file): ?>
        <div class="download-card">
          <span><?= icon('file') ?></span>
          <div><b><?= e(tr($page, 'title')) ?></b><small><?= e(strtoupper(pathinfo($file, PATHINFO_EXTENSION))) ?></small></div>
          <a class="btn btn--primary" href="<?= e(media_url($file)) ?>" target="_blank" rel="noopener" download><?= icon('download') ?><?= e(t('download')) ?></a>
        </div>
      <?php endif; ?>
    </article>
    <aside class="aside">
      <?php $sub = $tpl === 'about'
          ? DB::all("SELECT * FROM pages WHERE status = 1 AND id <> ? AND template = 'about' ORDER BY sort, id", [$page['id']])
          : DB::all("SELECT * FROM pages WHERE status = 1 AND id <> ? AND template <> 'about' ORDER BY sort, id", [$page['id']]);
        if ($sub): ?>
      <div class="aside__box">
        <h2 class="aside__title"><?= e($tpl === 'about' ? t('about') : t('other_pages')) ?></h2>
        <ul class="aside__links">
          <?php foreach ($sub as $o): ?><li><a href="<?= e(page_url($o)) ?>"><?= icon('file') ?><span><?= e(tr($o, 'title')) ?></span><?= icon('chevron-right', 'ic ic--xs') ?></a></li><?php endforeach; ?>
          <?php if ($tpl === 'about'): ?><li><a href="<?= e(url('team')) ?>"><?= icon('users') ?><span><?= e(t('team')) ?></span><?= icon('chevron-right', 'ic ic--xs') ?></a></li><?php endif; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php require ROOT . '/templates/partials/aside-contact.php'; ?>
    </aside>
  </div>
</section>
<?php if ($tpl === 'about'):
  $features = active_rows('features');
  $stats = site_stats();
  if ($features || $stats): ?>
<section class="section section--brand">
  <div class="container">
    <div class="sec-head sec-head--center"><span class="kicker kicker--light"><?= e(up(t('why_us_kicker'))) ?></span><h2><?= e(t('why_us_title')) ?></h2></div>
    <?php if ($features): ?>
    <div class="features">
      <?php foreach ($features as $f): ?>
        <div class="feature reveal"><span class="feature__icon"><?= icon($f['icon'] ?: 'shield') ?></span><h3><?= e(tr($f, 'title')) ?></h3><?php if (tr($f, 'text')): ?><p><?= e(tr($f, 'text')) ?></p><?php endif; ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($stats): ?>
    <div class="stats stats--light reveal">
      <?php foreach ($stats as [$v, $lbl]): ?><div class="stat"><b data-count="<?= e($v) ?>"><?= e($v) ?></b><span><?= e($lbl) ?></span></div><?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; endif; ?>
