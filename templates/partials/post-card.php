<?php
defined('ROOT') || exit;
/** @var array $p */
$href = item_url('blog', $p);
?>
<article class="post-card reveal">
  <a class="post-card__img" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($p['image']): ?><img src="<?= e(img_src($p['image'])) ?>"<?= img_wh($p['image']) ?> alt="" loading="lazy"><?php else: ?><span class="post-card__ph"><?= icon('flask') ?></span><?php endif; ?>
  </a>
  <div class="post-card__body">
    <time class="post-card__date" datetime="<?= e(substr((string)$p['published_at'], 0, 10)) ?>"><?= icon('calendar', 'ic ic--xs') ?><?= e(format_date($p['published_at'])) ?></time>
    <h3><a href="<?= e($href) ?>"><?= e(tr($p, 'title', false)) ?></a></h3>
    <p><?= e(str_limit(tr($p, 'excerpt', false) ?: tr($p, 'content', false), 95)) ?></p>
  </div>
</article>
