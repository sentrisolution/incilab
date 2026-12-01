<?php defined('ROOT') || exit; ?>
<section class="section notfound">
  <div class="container center">
    <div class="notfound__code">404</div>
    <h1><?= e(t('not_found_title')) ?></h1>
    <p class="muted"><?= e(t('not_found_text')) ?></p>
    <form class="search-form search-form--inline" method="get" action="<?= e(url('search')) ?>" role="search">
      <?= icon('search') ?><input type="search" name="q" placeholder="<?= e(t('search_placeholder')) ?>" aria-label="<?= e(t('search')) ?>">
      <button class="btn btn--primary" type="submit"><?= e(t('search')) ?></button>
    </form>
    <a class="btn btn--line" href="<?= e(url('home')) ?>"><?= icon('arrow-left') ?><?= e(t('back_home')) ?></a>
  </div>
</section>
