<?php
/**
 * Analiz kataloqunu test.incilab.az-dan yeniləyir (cron üçün):
 *   php /path/to/site/app/catalog_sync.php
 * Tövsiyə: gündə bir dəfə, məsələn gecə saat 04:00-da.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$_SERVER['REQUEST_URI'] = '/';
require __DIR__ . '/bootstrap.php';
require ROOT . '/app/catalog.php';
try {
    $n = catalog_sync(function ($page, $total) { if (stream_isatty(STDOUT)) fwrite(STDOUT, "\rsəhifə $page, test $total"); });
    fwrite(STDOUT, "\nHazırdır: $n test.\n");
} catch (Throwable $e) {
    fwrite(STDERR, "\nXəta: " . $e->getMessage() . "\n");
    exit(1);
}
