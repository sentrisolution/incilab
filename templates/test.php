<?php
defined('ROOT') || exit;
/** @var array $it @var array $catalog */
$heroTitle = $it['name']; $heroKicker = t('test_card'); $crumbs = [t('tests_title') => url('tests'), $it['name'] => null];
$heroText = $it['syn'] ? t('test_synonyms') . ': ' . implode(', ', $it['syn']) : null;
require ROOT . '/templates/partials/page-hero.php';
$f = [];
foreach ($it['fields'] as [$lb, $h]) $f[$lb] = isset($f[$lb]) ? $f[$lb] . $h : $h;
$isExt = in_array($it['k_name'], catalog_flagged('tests_external'), true);
$isSpec = in_array($it['k_name'], catalog_flagged('tests_special'), true);
$hl = setting('hotline');
$doctorsPage = DB::row("SELECT * FROM pages WHERE template = 'doctors' AND status = 1 ORDER BY sort, id LIMIT 1");
$fieldLabel = fn(string $k) => t('tf_' . slugify($k)) !== 'tf_' . slugify($k) ? t('tf_' . slugify($k)) : $k;
$shown = ['İstifadəsi'];
$short = catalog_short($f['İstifadəsi'] ?? '');
$price = catalog_price($it);
$tatBasis = setting('catalog_tat_basis', true, t('test_tat_basis_default'));
?>
<section class="section">
  <div class="container with-aside">
    <article class="tcard reveal">
      <?php if ($isExt || $isSpec): ?>
      <div class="tcard__flags">
        <?php if ($isExt): ?><p><span class="badge badge--warn"><?= icon('alert', 'ic ic--xs') ?><?= e(t('test_external')) ?></span><small><?= e(t('test_external_note')) ?></small></p><?php endif; ?>
        <?php if ($isSpec): ?><p><span class="badge badge--warn"><?= icon('alert', 'ic ic--xs') ?><?= e(t('test_special')) ?></span><small><?= e(t('test_special_note')) ?></small></p><?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if (lang() !== 'az'): ?><p class="note-line"><?= icon('translate', 'ic ic--xs') ?><?= e(t('tests_az_only')) ?></p><?php endif; ?>

      <h2 class="tcard__h"><?= icon('user', 'ic') ?><?= e(t('test_for_patient')) ?></h2>
      <?php if ($short !== ''): ?>
        <p class="tcard__lead" lang="az"><b><?= e(t('test_short')) ?>:</b> <?= e($short) ?></p>
      <?php endif; ?>
      <dl class="tcard__dl">
        <div><dt><?= e(t('tf_sample')) ?></dt><dd lang="az"><?= $f['Nümunə növü'] ?? e(t('test_ask_hotline')) ?></dd></div>
        <div><dt><?= e(t('tf_prep')) ?></dt><dd lang="az"><?= $f['Xəstənin hazırlanması'] ?? e(t('test_prep_none')) ?></dd></div>
        <?php if (!empty($f['Nümunənin alınma qaydası'])): ?><div><dt><?= e(t('tf_collection')) ?></dt><dd lang="az"><?= $f['Nümunənin alınma qaydası'] ?></dd></div><?php endif; ?>
        <?php if (!empty($f['Lazımi məlumatlar'])): ?><div><dt><?= e(t('tf_needed')) ?></dt><dd lang="az"><?= $f['Lazımi məlumatlar'] ?></dd></div><?php endif; ?>
        <div><dt><?= e(t('tf_branch')) ?></dt><dd><?= e(setting('catalog_branch_note', true, t('test_branch_default'))) ?> <a href="<?= e(url('branches')) ?>"><?= e(t('branches')) ?></a></dd></div>
        <div><dt><?= e(t('tf_tat')) ?></dt><dd><?= !empty($f['Nəticə vermə zamanı']) ? '<span lang="az">' . $f['Nəticə vermə zamanı'] . '</span>' : e(setting('catalog_tat_note', true, t('test_tat_default'))) ?>
          <small class="tcard__basis"><b><?= e(t('test_tat_basis')) ?>:</b> <?= e($tatBasis) ?></small></dd></div>
        <?php if ($price !== ''): ?><div><dt><?= e(t('tf_price')) ?></dt><dd><?= e($price) ?></dd></div><?php endif; ?>
      </dl>
      <?php $shown = array_merge($shown, ['Nümunə növü', 'Xəstənin hazırlanması', 'Nümunənin alınma qaydası', 'Lazımi məlumatlar', 'Nəticə vermə zamanı']); ?>
      <div class="btn-row">
        <a class="btn btn--primary" href="<?= e(url('appointment', null, null, ['test' => $it['name']])) ?>" data-track="test_apply"><?= icon('calendar-check') ?><?= e(t('test_apply')) ?></a>
        <?php if ($hl): ?><a class="btn btn--line" href="<?= e(tel_href($hl)) ?>"><?= icon('phone') ?><?= e($hl) ?></a><?php endif; ?>
      </div>
      <p class="tcard__disclaimer"><?= e(t('test_disclaimer')) ?></p>

      <details class="tcard__pro" id="hekim">
        <summary><span><?= icon('stethoscope', 'ic') ?><?= e(t('test_for_doctor')) ?></span><i><?= icon('plus') ?></i></summary>
        <?php
          $names = array_values(array_unique(array_merge($it['abbr'], $it['syn'], catalog_aliases($it))));
          $row = function (string $k, string $label) use (&$shown, $f) {
              if (empty($f[$k])) return '';
              $shown[] = $k;
              return '<div><dt>' . e($label) . '</dt><dd lang="az">' . $f[$k] . '</dd></div>';
          };
          $crit = setting('catalog_criteria_approved');
        ?>
        <dl class="tcard__dl">
          <div><dt><?= e(t('doc_code')) ?></dt><dd><?= $it['code'] !== '' ? '<b>' . e($it['code']) . '</b>' : e(t('doc_code_none')) ?></dd></div>
          <?php if ($names): ?><div><dt><?= e(t('doc_names')) ?></dt><dd lang="az"><?= e(implode(', ', $names)) ?></dd></div><?php endif; ?>
        </dl>

        <h3 class="tcard__sub"><?= e(t('doc_specimen')) ?></h3>
        <dl class="tcard__dl">
          <?php if (!empty($f['Nümunə növü'])): ?><div><dt><?= e(t('tf_sample')) ?></dt><dd lang="az"><?= $f['Nümunə növü'] ?></dd></div><?php endif; ?>
          <?= $row('Nümunə qabı', $fieldLabel('Nümunə qabı')) ?>
          <?= $row('Nümunə miqdarı', $fieldLabel('Nümunə miqdarı')) ?>
          <div><dt><?= e(t('tf_tat')) ?></dt><dd><?= !empty($f['Nəticə vermə zamanı']) ? '<span lang="az">' . $f['Nəticə vermə zamanı'] . '</span>' : e(setting('catalog_tat_note', true, t('test_tat_default'))) ?> <small class="tcard__basis"><b><?= e(t('test_tat_basis')) ?>:</b> <?= e($tatBasis) ?></small></dd></div>
        </dl>

        <h3 class="tcard__sub"><?= e(t('doc_method')) ?></h3>
        <dl class="tcard__dl">
          <?= $row('İş prinsipi', $fieldLabel('İş prinsipi')) ?>
          <?= $row('Testin tərkibi', $fieldLabel('Testin tərkibi')) ?>
          <?= $row('Referens', $fieldLabel('Referens')) ?>
          <?php if (!empty($f['İstifadəsi'])): ?><div><dt><?= e(t('test_usage')) ?></dt><dd lang="az"><?= $f['İstifadəsi'] ?></dd></div><?php endif; ?>
          <?php foreach ($f as $k => $h): if (in_array($k, $shown, true) || in_array($k, ['Nümunədən imtina səbəbləri'], true) || preg_match('/^Qiym[əe]t/u', $k)) continue; ?>
            <div><dt lang="az"><?= e($k) ?></dt><dd lang="az"><?= $h ?></dd></div>
          <?php endforeach; ?>
        </dl>

        <?php if (!empty($f['Nümunədən imtina səbəbləri']) || !empty($f['Nümunənin alınma qaydası'])): ?>
        <h3 class="tcard__sub"><?= e(t('doc_criteria')) ?></h3>
        <dl class="tcard__dl">
          <?php if (!empty($f['Nümunənin alınma qaydası'])): ?><div><dt><?= e(t('tf_collection')) ?></dt><dd lang="az"><?= $f['Nümunənin alınma qaydası'] ?></dd></div><?php endif; ?>
          <?php if (!empty($f['Nümunədən imtina səbəbləri'])): ?><div><dt><?= e($fieldLabel('Nümunədən imtina səbəbləri')) ?></dt><dd lang="az"><?= $f['Nümunədən imtina səbəbləri'] ?></dd></div><?php endif; ?>
        </dl>
        <p class="tcard__note"><?= $crit !== '' ? icon('check', 'ic ic--xs') . e(t('doc_criteria_ok')) . ': ' . e($crit) : e(t('doc_criteria_src')) ?></p>
        <?php endif; ?>

        <h3 class="tcard__sub"><?= e(t('doc_contact')) ?></h3>
        <p class="tcard__contact">
          <?= e(setting('clinical_note', true, t('test_clinical_contact'))) ?><br>
          <?php $cph = setting('clinical_phone'); $cem = setting('clinical_email') ?: setting('email'); ?>
          <?php if ($cph): ?><a href="<?= e(tel_href($cph)) ?>"><?= icon('phone', 'ic ic--xs') ?><?= e($cph) ?></a> · <?php endif; ?>
          <?php if ($cem): ?><a href="mailto:<?= e($cem) ?>?subject=<?= rawurlencode($it['name']) ?>"><?= icon('mail', 'ic ic--xs') ?><?= e($cem) ?></a><?php endif; ?>
          <?php if ($doctorsPage): ?> · <a href="<?= e(page_url($doctorsPage)) ?>"><?= e(tr($doctorsPage, 'title')) ?></a><?php endif; ?>
        </p>
      </details>
      <?php $srcItem = $it; require ROOT . '/templates/partials/catalog-source.php'; ?>
    </article>
    <aside class="aside">
      <div class="aside__box">
        <h2 class="aside__title"><?= e(t('tests_title')) ?></h2>
        <?php $tsId = 'ts-aside'; $q = ''; require ROOT . '/templates/partials/test-search.php'; ?>
      </div>
      <?php require ROOT . '/templates/partials/aside-contact.php'; ?>
    </aside>
  </div>
</section>
