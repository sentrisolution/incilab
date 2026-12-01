<?php
defined('ROOT') || exit;
/** @var array $partners */
$heroTitle = t('partners'); $heroText = t('partners_title'); $crumbs = [t('partners') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container">
    <div class="logo-grid">
      <?php foreach ($partners as $pt): $tag = $pt['url'] ? 'a' : 'div'; ?>
        <<?= $tag ?> class="logo-card reveal"<?= $pt['url'] ? ' href="' . e($pt['url']) . '" target="_blank" rel="noopener"' : '' ?>>
          <img src="<?= e(media_url($pt['logo'])) ?>" alt="<?= e($pt['name']) ?>" loading="lazy">
        </<?= $tag ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>
