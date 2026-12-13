<?php defined('ROOT') || exit; $hl = setting('hotline'); $GLOBALS['aside_cta'] = true; /* footer-dəki eyni blok bu səhifədə təkrarlanmır */ ?>
<div class="aside__box aside__box--brand">
  <span class="aside__icon"><?= icon('phone') ?></span>
  <h2 class="aside__title"><?= e(t('cta_title')) ?></h2>
  <p><?= e(t('cta_text')) ?></p>
  <?php if ($hl): ?><a class="aside__phone" href="<?= e(tel_href($hl)) ?>"><?= e($hl) ?></a><?php elseif (setting('phone')): ?><a class="aside__phone" href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a><?php endif; ?>
  <a class="btn btn--white btn--block" href="<?= e(booking_url()) ?>"><?= icon('calendar-check') ?><?= e(t('appointment')) ?></a>
  <?php $wa = preg_replace('/\D+/', '', setting('whatsapp')); if ($wa): ?>
  <a class="btn btn--outline-light btn--block" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><?= e(t('write_whatsapp')) ?></a>
  <?php endif; ?>
</div>
