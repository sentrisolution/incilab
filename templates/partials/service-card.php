<?php
defined('ROOT') || exit;
/** @var array $s */
$href = item_url('services', $s);
?>
<a class="svc reveal" href="<?= e($href) ?>">
  <span class="svc__img">
    <?php if ($s['image']): ?><img src="<?= e(img_src($s['image'])) ?>"<?= img_wh($s['image']) ?> alt="" loading="lazy"><?php endif; ?>
    <span class="svc__icon"><?= icon($s['icon'] ?: 'flask') ?></span>
  </span>
  <span class="svc__body">
    <h3><?= e(tr($s, 'title')) ?></h3>
    <p><?= e(str_limit(tr($s, 'excerpt') ?: tr($s, 'content'), 105)) ?></p>
    <span class="link-arrow"><?= e(t('read_more')) ?><?= icon('arrow-right') ?></span>
  </span>
</a>
