<?php
defined('ROOT') || exit;
/** Analiz axtarış forması (canlı təkliflərlə). @var string|null $q @var string|null $tsId */
$tsId = $tsId ?? 'ts';
?>
<form class="tsearch" method="get" action="<?= e(url('tests')) ?>" role="search" data-tsearch="<?= e(url('tests', null, null, ['format' => 'json'])) ?>">
  <label class="sr-only" for="<?= e($tsId) ?>"><?= e(t('tests_search_label')) ?></label>
  <?= icon('search') ?>
  <input type="search" id="<?= e($tsId) ?>" name="q" value="<?= e($q ?? '') ?>" placeholder="<?= e(t('tests_placeholder')) ?>" autocomplete="off" minlength="2" required
         role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="<?= e($tsId) ?>-list">
  <button class="btn btn--primary" type="submit"><?= e(t('search')) ?></button>
  <ul class="tsearch__list" id="<?= e($tsId) ?>-list" role="listbox" hidden></ul>
</form>
