<?php
defined('ROOT') || exit;
/** @var array $posts @var array $cats @var array|null $cat @var int $pg @var int $pages */
$heroTitle = $cat ? tr($cat, 'name') : t('blog'); $heroKicker = t('blog_kicker'); $heroText = null;
$crumbs = $cat ? [t('blog') => url('blog'), tr($cat, 'name') => null] : [t('blog') => null];
require ROOT . '/templates/partials/page-hero.php';
$catsVisible = array_filter($cats, fn($c) => (int)$c['cnt'] > 0);
$pageUrl = function (int $n) use ($cat) {
    $q = [];
    if ($cat) $q['cat'] = $cat['slug_' . lang()] ?: $cat['slug_az'];
    if ($n > 1) $q['page'] = $n;
    return url('blog', null, null, $q);
};
?>
<section class="section">
  <div class="container">
    <?php if (count($catsVisible) > 1): ?>
    <div class="chips">
      <a class="chip<?= !$cat ? ' is-active' : '' ?>" href="<?= e(url('blog')) ?>"><?= e(t('all_categories')) ?></a>
      <?php foreach ($catsVisible as $c): ?>
        <a class="chip<?= $cat && $cat['id'] == $c['id'] ? ' is-active' : '' ?>" href="<?= e(url('blog', null, null, ['cat' => $c['slug_' . lang()] ?: $c['slug_az']])) ?>"><?= e(tr($c, 'name')) ?> <small><?= (int)$c['cnt'] ?></small></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($posts): ?>
      <div class="post-grid"><?php foreach ($posts as $p) require ROOT . '/templates/partials/post-card.php'; ?></div>
      <?php require ROOT . '/templates/partials/pagination.php'; ?>
    <?php else: ?>
      <div class="empty"><?= icon('pen') ?><p><?= e(t('no_posts')) ?></p></div>
    <?php endif; ?>
  </div>
</section>
