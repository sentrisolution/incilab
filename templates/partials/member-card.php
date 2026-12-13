<?php
defined('ROOT') || exit;
/** @var array $m */
?>
<figure class="member reveal">
  <div class="member__photo">
    <?php if ($m['photo']): ?><img src="<?= e(img_src($m['photo'])) ?>"<?= img_wh($m['photo']) ?> alt="<?= e(tr($m, 'name')) ?>" loading="lazy"><?php else: ?><span><?= icon('user') ?></span><?php endif; ?>
  </div>
  <figcaption>
    <b><?= e(tr($m, 'name')) ?></b>
    <?php if (tr($m, 'degree')): ?><em class="member__degree"><?= e(tr($m, 'degree')) ?></em><?php endif; ?>
    <?php if (tr($m, 'position')): ?><span><?= e(tr($m, 'position')) ?></span><?php endif; ?>
    <?php $mbn = member_branch($m); if ($mbn !== ''): ?><small class="member__branch"><?= icon('pin', 'ic ic--xs') ?><?= e($mbn) ?></small><?php endif; ?>
    <?php if (!empty($m['verified']) && tr($m, 'bio')): ?><p><?= e(tr($m, 'bio')) ?></p><?php endif; ?>
  </figcaption>
</figure>
