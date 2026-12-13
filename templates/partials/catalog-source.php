<?php
defined('ROOT') || exit;
/** Kataloq mənbəyi: yenilənmə, məlumat sahibi və son baxış (test kartında test üzrə qeyd varsa o). @var array $catalog @var array|null $srcItem */
$rev = !empty($srcItem) ? catalog_review($srcItem) : ['owner' => setting('catalog_owner'), 'date' => setting('catalog_reviewed')];
$parts = [];
if ($catalog['synced_at']) $parts[] = t('catalog_synced') . ': ' . format_date($catalog['synced_at']);
if ($rev['owner'] !== '') $parts[] = t('catalog_owner') . ': ' . $rev['owner'];
if ($rev['date'] !== '') $parts[] = t('catalog_reviewed') . ': ' . format_date($rev['date']);
if (!$parts) return;
$line = implode(' · ', $parts); $first = mb_substr($line, 0, 1);
?>
<p class="source-line"><?= e(($first === 'i' ? 'İ' : mb_strtoupper($first)) . mb_substr($line, 1)) ?></p>
