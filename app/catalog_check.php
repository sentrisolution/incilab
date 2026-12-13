<?php
/**
 * Analiz axtarışının qəbul sınağı (CLI):  php app/catalog_check.php
 * Hər sorğu üçün ilk nəticələrdə gözlənilən test olmalıdır. Sinonimdən asılı sorğular yalnız
 * həmin sinonim admin paneldə (Parametrlər, Analiz kataloqu) təsdiqlənmiş siyahıda olanda keçir;
 * əks halda "TƏSDİQ GÖZLƏYİR" kimi göstərilir və xəta sayılmır.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$_SERVER['REQUEST_URI'] = '/';
require __DIR__ . '/bootstrap.php';
require ROOT . '/app/catalog.php';

// [sorğu, ilk 5 nəticədən birinin adında/qısaltmasında/sinonimində olmalı olan söz (normallaşdırılmış), sinonimdən asılıdırmı, izah]
// Test kodu kataloqda olmadığı üçün kod üzrə sorğu yoxdur; kataloqa "Test kodu" sahəsi əlavə edilsə avtomatik axtarılır.
$cases = [
    ['TSH', 'tsh', false, 'qısaltma'],
    ['tsh', 'tsh', false, 'kiçik hərflə'],
    ['TTQ', 'tsh', true, 'AZ qısaltma, təsdiqlənmiş sinonim'],
    ['ТТГ', 'tsh', true, 'RU qısaltma, təsdiqlənmiş sinonim'],
    ['тиреотропный гормон', 'tsh', true, 'RU ad, sinonim'],
    ['ferritin', 'ferritin', false, 'ad'],
    ['ферритин', 'ferritin', false, 'RU yazılış'],
    ['hs-CRP', 'crp', false, 'qısaltma, defislə'],
    ['hscrp', 'crp', false, 'qısaltma, defissiz'],
    ['qlükoza', 'glukoza', false, 'ad'],
    ['glukoza', 'glukoza', false, 'diakritikasız'],
    ['глюкоза', 'glukoza', false, 'RU ad'],
    ['glucose', 'glukoza', true, 'EN ad'],
    ['ümumi qan', 'tam gan', false, 'gündəlik ad'],
    ['umumi qan', 'tam gan', false, 'diakritikasız'],
    ['vitamin D', 'vitamin d', false, 'ad'],
    ['витамин D', 'vitamin d', false, 'RU ad'],
    ['xolesterol', 'xolesterol', false, 'ad'],
    ['ALT', 'alt', false, 'qısa qısaltma'],
    ['HbA1c', 'hba1c', false, 'qısaltma'],
    ['PSA', 'psa', false, 'qısaltma'],
];

$syn = catalog_synonyms();
$pend = catalog_synonyms('test_synonyms_pending');
$w = fn(string $x, int $n) => $x . str_repeat(' ', max(1, $n - mb_strlen($x)));
$fail = 0; $pending = 0;
foreach ($cases as [$q, $want, $needsSyn, $note]) {
    $res = catalog_search($q, 5);
    $hit = null;
    foreach ($res as $i => $r) {
        $hay = catalog_norm($r['name'] . ' ' . implode(' ', $r['abbr']) . ' ' . implode(' ', $r['syn']));
        if (strpos($hay, $want) !== false) { $hit = $i + 1; break; }
    }
    $top = $res ? $res[0]['name'] : '(nəticə yoxdur)';
    if ($hit) $st = 'KEÇDİ';
    elseif ($needsSyn && !isset($syn[catalog_compact($q)])) { $st = isset($pend[catalog_compact($q)]) ? 'TƏSDİQ GÖZLƏYİR' : 'SİNONİM YOXDUR'; $pending++; }
    else { $st = 'XƏTA'; $fail++; }
    echo $w($st, 17), $w($q, 21), $w($note, 36), $top, $hit && $hit > 1 ? "  (gözlənilən: $hit-ci yer)" : '', "\n";
}
$d = catalog_data();
printf("\nKataloq: %d test, son yenilənmə %s. Xəta: %d, sinonim təsdiqindən asılı: %d\n", count($d['items']), $d['synced_at'] ?? 'heç vaxt', $fail, $pending);
exit($fail ? 1 : 0);
