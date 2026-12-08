<?php
defined('ROOT') || exit;
/** @var array $catalog */
$owner = setting('catalog_owner');
$rev = setting('catalog_reviewed');
?>
<p class="source-line">
  <?= e(t('catalog_source')) ?>: <?= e(preg_replace('#^https?://#', '', setting('tests_url', false, 'test.incilab.az'))) ?>
  <?php if ($catalog['synced_at']): ?> · <?= e(t('catalog_synced')) ?>: <?= e(format_date($catalog['synced_at'])) ?><?php endif; ?>
  <?php if ($owner): ?> · <?= e(t('catalog_owner')) ?>: <?= e($owner) ?><?php endif; ?>
  <?php if ($rev): ?> · <?= e(t('catalog_reviewed')) ?>: <?= e(format_date($rev)) ?><?php endif; ?>
</p>
