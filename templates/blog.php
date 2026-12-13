<?php
defined('ROOT') || exit;
/** @var array $posts @var array $cats @var array|null $cat @var int $pg @var int $pages @var int $allCnt @var int $total */
$heroTitle = $cat ? tr($cat, 'name') : t('blog'); $heroKicker = t('blog_kicker'); $heroText = null;
$crumbs = $cat ? [t('blog') => url('blog'), tr($cat, 'name') => null] : [t('blog') => null];
$heroText = $cat ? sprintf(t('blog_cat_count'), $total) : null;
require ROOT . '/templates/partials/page-hero.php';
$catsVisible = array_filter($cats, fn($c) => (int)$c['cnt'] > 0);
$pageUrl = function (int $n) use ($cat) {
    $base = $cat ? cat_url($cat) : url('blog');
    return $n > 1 ? $base . '?page=' . $n : $base;
};
?>
<section class="section">
  <div class="container">
    <?php if (count($catsVisible) > 1): ?>
    <nav class="chips" aria-label="<?= e(t('categories')) ?>">
      <a class="chip<?= !$cat ? ' is-active' : '' ?>" href="<?= e(url('blog')) ?>"<?= !$cat ? ' aria-current="page"' : '' ?>><?= e(t('all_categories')) ?> <small><?= (int)$allCnt ?></small></a>
      <?php foreach ($catsVisible as $c): $on = $cat && $cat['id'] == $c['id']; ?>
        <a class="chip<?= $on ? ' is-active' : '' ?>" href="<?= e(cat_url($c)) ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= e(tr($c, 'name')) ?> <small><?= (int)$c['cnt'] ?></small></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>
    <?php if ($posts): ?>
      <h2 class="sr-only"><?= e(t('blog_list')) ?></h2><div class="post-grid"><?php foreach ($posts as $p) require ROOT . '/templates/partials/post-card.php'; ?></div>
      <?php require ROOT . '/templates/partials/pagination.php'; ?>
    <?php else: ?>
      <div class="empty"><?= icon('pen') ?><p><?= e(t('no_posts')) ?></p></div>
    <?php endif; ?>
  </div>
</section>
