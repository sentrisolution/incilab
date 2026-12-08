<?php
/**
 * Saytın ön kontrolleri: bütün sorğular .htaccess vasitəsilə bura yönləndirilir.
 */
require __DIR__ . '/app/bootstrap.php';
require ROOT . '/app/site.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);
if (base_path() !== '' && strpos($path, base_path()) === 0) {
    $path = substr($path, strlen(base_path()));
}
$path = trim($path, '/');

// Xüsusi fayllar
if ($path === 'sitemap.xml') { site_sitemap(); exit; }
if ($path === 'robots.txt') { site_robots(); exit; }

$seg = $path === '' ? [] : explode('/', $path);

// Dil prefiksi
if ($seg && isset(LANGS[$seg[0]])) {
    if ($seg[0] === DEFAULT_LANG) {
        array_shift($seg);
        redirect(base_path() . '/' . implode('/', array_map('rawurlencode', $seg)), 301);
    }
    lang(array_shift($seg));
}

$routes = ROUTE_SEGMENTS[lang()];
$first = $seg[0] ?? '';
$second = $seg[1] ?? null;

try {
    if ($first === '') {
        site_home();
    } elseif (isset($routes[$first]) && $routes[$first] === 'blog' && count($seg) === 3 && $second === CAT_SEGMENT[lang()]) {
        site_blog($seg[2]);
    } elseif (isset($routes[$first]) && count($seg) <= 2) {
        $route = $routes[$first];
        switch ($route) {
            case 'services': $second === null ? site_services() : site_service($second); break;
            case 'blog':     $second === null ? site_blog() : site_post($second); break;
            case 'tests':    $second === null ? site_tests() : site_test($second); break;
            case 'contact':  site_contact(); break;
            case 'team':     site_team(); break;
            case 'branches': site_branches(); break;
            case 'appointment': site_appointment(); break;
            case 'gallery':  site_gallery($second); break;
            case 'partners': site_partners(); break;
            case 'faq':      site_faq(); break;
            case 'search':   site_search(); break;
            default:         site_404();
        }
    } elseif (count($seg) === 1) {
        site_page_or_legacy($first);
    } else {
        site_legacy_multi($seg);
    }
} catch (Throwable $e) {
    error_log('[incilab] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (cfg('debug')) {
        throw $e;
    }
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Xəta</title><div style="font-family:sans-serif;max-width:520px;margin:15vh auto;text-align:center"><h1>Xəta baş verdi</h1><p>Zəhmət olmasa, bir az sonra yenidən cəhd edin.</p></div>';
}
