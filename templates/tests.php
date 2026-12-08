<?php
defined('ROOT') || exit;
/** @var string $q @var array $results @var array $catalog */
$heroTitle = t('tests_title'); $heroKicker = t('test_guide'); $heroText = t('tests_text'); $crumbs = [t('tests_title') => null];
require ROOT . '/templates/partials/page-hero.php';
$ext = catalog_flagged('tests_external');
$spec = catalog_flagged('tests_special');
$examples = ['TSH', 'Ferritin', 'hs-CRP', 'Vitamin D', 'HbA1c'];
?>
<section class="section">
  <div class="container container--narrow">
    <?php require ROOT . '/templates/partials/test-search.php'; ?>
    <p class="tsearch__hint"><?= e(t('tests_examples')) ?>:
      <?php foreach ($examples as $ex): ?><a href="<?= e(url('tests', null, null, ['q' => $ex])) ?>"><?= e($ex) ?></a><?php endforeach; ?>
    </p>
    <?php if (lang() !== 'az'): ?><p class="note-line"><?= icon('translate', 'ic ic--xs') ?><?= e(t('tests_az_only')) ?></p><?php endif; ?>

    <?php if ($q !== ''): ?>
      <h2 class="search-count" aria-live="polite"><?= e(t('search_results')) ?>: <?= count($results) ?></h2>
      <?php if (!$results): ?>
        <div class="empty"><?= icon('search') ?><p><?= e(t('tests_nothing')) ?></p>
          <?php if (setting('hotline')): ?><a class="btn btn--primary" href="<?= e(tel_href(setting('hotline'))) ?>"><?= icon('phone') ?><?= e(setting('hotline')) ?></a><?php endif; ?>
        </div>
      <?php endif; ?>
      <ul class="tlist">
        <?php foreach ($results as $r): $sample = ''; $use = '';
          foreach ($r['fields'] as [$lb, $h]) { if ($lb === 'Nümunə növü') $sample = strip_tags($h); if ($lb === 'İstifadəsi') $use = strip_tags($h); } ?>
          <li class="tlist__item">
            <a href="<?= e(url('tests', $r['slug'])) ?>">
              <b><?= e($r['name']) ?></b>
              <?php if ($r['syn']): ?><small class="tlist__syn"><?= e(implode(', ', array_slice($r['syn'], 0, 4))) ?></small><?php endif; ?>
              <?php if ($use): ?><span><?= e(str_limit($use, 150)) ?></span><?php endif; ?>
              <span class="tlist__meta">
                <?php if ($sample): ?><em><?= icon('tube', 'ic ic--xs') ?><?= e(str_limit($sample, 60)) ?></em><?php endif; ?>
                <?php if (in_array($r['k_name'], $ext, true)): ?><em class="badge badge--warn"><?= e(t('test_external')) ?></em><?php endif; ?>
                <?php if (in_array($r['k_name'], $spec, true)): ?><em class="badge badge--warn"><?= e(t('test_special')) ?></em><?php endif; ?>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if ($q === ''): $groups = catalog_groups(); ?>
      <div class="tcat">
        <h2 class="tcat__title"><?= e(t('tests_catalog_title')) ?></h2>
        <p class="tcat__text"><?= e(sprintf(t('tests_catalog_text'), count($catalog['items']))) ?></p>
        <nav class="tcat__abc" aria-label="<?= e(t('tests_catalog_title')) ?>">
          <?php $gi = 0; foreach ($groups as $l => $_): ?><a href="#t-<?= ++$gi ?>"><?= e($l) ?></a><?php endforeach; ?>
        </nav>
        <?php $gi = 0; foreach ($groups as $l => $items): ?>
          <section class="tcat__group" id="t-<?= ++$gi ?>">
            <h3 class="tcat__letter"><?= e($l) ?></h3>
            <ul class="tcat__list">
              <?php foreach ($items as $it): ?><li><a href="<?= e(url('tests', $it['slug'])) ?>"><?= e($it['name']) ?></a></li><?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php require ROOT . '/templates/partials/catalog-source.php'; ?>
  </div>
</section>
