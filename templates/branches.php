<?php
defined('ROOT') || exit;
/** @var array $branches @var array $closed */
$heroTitle = t('branches'); $heroKicker = setting('site_name', true); $crumbs = [t('branches') => null];
require ROOT . '/templates/partials/page-hero.php';
$common = array_filter([
    'clock' => [t('working_hours'), setting('working_hours', true)],
    'flask' => [t('sample_hours'), setting('sample_hours', true)],
    'calendar-check' => [t('holiday_hours'), setting('holiday_hours', true)],
], fn($x) => $x[1] !== '');
$hl = setting('hotline');
?>
<section class="section">
  <div class="container">
    <?php if ($common || $hl): ?>
    <div class="br-common reveal">
      <h2 class="br-common__title"><?= e(t('branches_common')) ?></h2>
      <ul>
        <?php foreach ($common as $ic => [$lbl, $val]): ?><li><?= icon($ic) ?><span><small><?= e($lbl) ?></small><?= e($val) ?></span></li><?php endforeach; ?>
        <?php if ($hl): ?><li><?= icon('phone') ?><span><small><?= e(t('hotline')) ?></small><a href="<?= e(tel_href($hl)) ?>"><?= e($hl) ?></a></span></li><?php endif; ?>
      </ul>
    </div>
    <?php endif; ?>
    <div class="br-grid">
    <?php foreach ($branches as $b): $map = branch_map($b); $addr = branch_address($b); ?>
      <article id="filial-<?= (int)$b['id'] ?>" class="br reveal<?= $b['is_main'] ? ' br--main' : '' ?>">
        <?php if ($b['is_main'] && $map): ?>
          <div class="br__map"><iframe loading="lazy" title="<?= e(tr($b, 'name')) ?>" src="<?= e($map['embed']) ?>" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
        <?php elseif ($b['image']): ?>
          <div class="br__img"><img src="<?= e(img_src($b['image'])) ?>"<?= img_wh($b['image']) ?> alt="<?= e(tr($b, 'name')) ?>" loading="lazy"></div>
        <?php endif; ?>
        <div class="br__body">
          <span class="br__city"><?= icon('pin', 'ic ic--xs') ?><?= e(tr($b, 'city')) ?><?php if ($b['is_main']): ?> · <?= e(t('main_lab')) ?><?php endif; ?></span>
          <h2><?= e(tr($b, 'name')) ?></h2>
          <ul class="br__list">
            <?php if (tr($b, 'venue') || $addr): ?><li><?= icon('pin') ?><span><?php if (tr($b, 'venue')): ?><b><?= e(tr($b, 'venue')) ?></b><?= $addr ? '<br>' : '' ?><?php endif; ?><?= e($addr) ?></span></li><?php endif; ?>
            <?php if (tr($b, 'access_note')): ?><li><?= icon('info') ?><span><?= e(tr($b, 'access_note')) ?></span></li><?php endif; ?>
            <?php if ($v = branch_hours($b, 'hours', true)): ?><li><?= icon('clock') ?><span><small><?= e(t('working_hours')) ?></small><?= e($v) ?></span></li><?php endif; ?>
            <?php if ($v = branch_hours($b, 'sample_hours', true)): ?><li><?= icon('flask') ?><span><small><?= e(t('sample_hours')) ?></small><?= e($v) ?></span></li><?php endif; ?>
            <?php if ($v = branch_hours($b, 'holiday_hours', true)): ?><li><?= icon('calendar-check') ?><span><small><?= e(t('holiday_hours')) ?></small><?= e($v) ?></span></li><?php endif; ?>
            <?php if ($b['phone']): ?><li><?= icon('phone') ?><span><small><?= e(t('branch_phone')) ?></small><a href="<?= e(tel_href($b['phone'])) ?>"><?= e($b['phone']) ?></a></span></li><?php endif; ?>
          </ul>
          <?php $svc = lines_to_array(tr($b, 'services_list')); if ($svc): ?>
          <div class="br__svc"><small><?= e(t('branch_services')) ?></small><ul><?php foreach ($svc as $sv): ?><li><?= e($sv) ?></li><?php endforeach; ?></ul></div>
          <?php endif; ?>
          <?php if ($map): ?><a class="link-arrow" href="<?= e($map['link']) ?>" target="_blank" rel="noopener"><?= e(t('open_map')) ?><?= icon('arrow-right') ?></a><?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
    <?php if ($closed): ?>
    <div class="br-closed reveal">
      <h2><?= e(t('branches_closed')) ?></h2>
      <?php foreach ($closed as $c): ?>
        <div class="note-box">
          <span class="note-box__icon"><?= icon('info') ?></span>
          <div><h3><?= e(tr($c, 'name')) ?></h3><p><?= nl2br(e(tr($c, 'closed_note') ?: t('branch_closed_default'))) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
