<?php
defined('ROOT') || exit;
/** @var array $catalog */
$owner = setting('catalog_owner');
$rev = setting('catalog_reviewed');
?>
<?php
$parts = [];
if ($catalog['synced_at']) $parts[] = t('catalog_synced') . ': ' . format_date($catalog['synced_at']);
if ($owner) $parts[] = t('catalog_owner') . ': ' . $owner;
if ($rev) $parts[] = t('catalog_reviewed') . ': ' . format_date($rev);
if (!$parts) return;
?>
<?php $line = implode(' · ', $parts); $first = mb_substr($line, 0, 1); ?>
<p class="source-line"><?= e(($first === 'i' ? 'İ' : mb_strtoupper($first)) . mb_substr($line, 1)) ?></p>
