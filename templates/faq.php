<?php
defined('ROOT') || exit;
/** @var array $faqs */
$heroTitle = t('faq'); $crumbs = [t('faq') => null];
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section">
  <div class="container with-aside">
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
        <details class="faq__item reveal"<?= $i === 0 ? ' open' : '' ?>>
          <summary><span><?= e(tr($f, 'question')) ?></span><i><?= icon('plus') ?></i></summary>
          <div class="faq__a prose"><?= tr($f, 'answer') ?></div>
        </details>
      <?php endforeach; ?>
    </div>
    <aside class="aside"><?php require ROOT . '/templates/partials/aside-contact.php'; ?></aside>
  </div>
</section>
