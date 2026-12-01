<?php
defined('ROOT') || exit;
/** @var int $pg @var int $pages @var callable $pageUrl */
if ($pages <= 1) return;
?>
<nav class="pager" aria-label="pagination">
  <?php if ($pg > 1): ?><a class="pager__btn" href="<?= e($pageUrl($pg - 1)) ?>" rel="prev" aria-label="<?= e(t('prev')) ?>"><?= icon('arrow-left') ?></a><?php endif; ?>
  <?php for ($i = 1; $i <= $pages; $i++):
      if ($i !== 1 && $i !== $pages && abs($i - $pg) > 2) { if (abs($i - $pg) === 3) echo '<span class="pager__gap">…</span>'; continue; } ?>
    <?php if ($i === $pg): ?><span class="pager__btn is-active" aria-current="page"><?= $i ?></span><?php else: ?><a class="pager__btn" href="<?= e($pageUrl($i)) ?>"><?= $i ?></a><?php endif; ?>
  <?php endfor; ?>
  <?php if ($pg < $pages): ?><a class="pager__btn" href="<?= e($pageUrl($pg + 1)) ?>" rel="next" aria-label="<?= e(t('next')) ?>"><?= icon('arrow-right') ?></a><?php endif; ?>
</nav>
