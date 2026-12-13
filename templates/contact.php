<?php
defined('ROOT') || exit;
/** @var array $state */
$heroTitle = t('contact'); $heroKicker = t('contact_kicker'); $crumbs = [t('contact') => null];
require ROOT . '/templates/partials/page-hero.php';
$phones = array_filter([setting('hotline'), setting('phone'), setting('phone2')]);
?>
<section class="section">
  <div class="container contact-grid">
    <div class="contact-cards">
      <?php if ($phones): ?>
      <div class="c-card reveal"><span><?= icon('phone') ?></span><div><small><?= e(up(t('phone'))) ?></small><?php foreach ($phones as $ph): ?><a href="<?= e(tel_href($ph)) ?>"><?= e($ph) ?></a><?php endforeach; ?></div></div>
      <?php endif; ?>
      <?php if (setting('email')): ?>
      <div class="c-card reveal"><span><?= icon('mail') ?></span><div><small><?= e(up(t('email'))) ?></small><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></div></div>
      <?php endif; ?>
      <?php $mb = main_branch(); $ma = branch_address($mb); $mm = branch_map($mb); if ($ma): ?>
      <div class="c-card reveal"><span><?= icon('pin') ?></span><div><small><?= e(up(t('address'))) ?></small><p><?= e($ma) ?></p><?php if ($mm): ?><a class="c-card__map" href="<?= e($mm['link']) ?>" target="_blank" rel="noopener"><?= icon('pin', 'ic ic--xs') ?><?= e(t('open_map')) ?></a><?php endif; ?><a class="c-card__map" href="<?= e(url('branches')) ?>"><?= icon('pin', 'ic ic--xs') ?><?= e(t('branches')) ?></a></div></div>
      <?php endif; ?>
      <?php if (setting('working_hours', true)): ?>
      <div class="c-card reveal"><span><?= icon('clock') ?></span><div><small><?= e(up(t('working_hours'))) ?></small><p><?= e(setting('working_hours', true)) ?></p></div></div>
      <?php endif; ?>
    </div>
    <div class="contact-form reveal" id="form">
      <span class="kicker"><?= e(up(t('contact_kicker'))) ?></span>
      <h2><?= e(t('contact_title')) ?></h2>
      <?php $formCompact = false; require ROOT . '/templates/partials/contact-form.php'; ?>
    </div>
  </div>
</section>
<?php if (!empty($mm)): ?>
<section class="map">
  <iframe src="<?= e($mm['embed']) ?>" title="<?= e(t('map')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
</section>
<?php endif; ?>
