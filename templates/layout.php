<?php
defined('ROOT') || exit;
/** @var array $meta @var string $content */
$l = lang();
$siteName = setting('site_name', true, 'İnci Laboratoriyaları');
$logo = setting('logo', false, 'assets/img/logo.png');
$logoLight = setting('logo_light', false, '');
$favicon = setting('favicon', false, 'assets/img/favicon.png');
$desc = $meta['desc'] ?: setting('meta_desc', true);
$ogImage = $meta['image'] ?: setting('og_image', false, $logo);
$curPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$canonical = $meta['canonical'] ?: ($meta['alt'][$l] ?? $curPath);
$abs = fn($u) => site_url(ltrim(substr((string)$u, strlen(base_path())), '/'));
$hotline = setting('hotline');
$phone = setting('phone');
$phone2 = setting('phone2');
$email = setting('email');
$mainB = main_branch(); $mainAddr = branch_address($mainB);
$wa = preg_replace('/\D+/', '', setting('whatsapp'));
$resultsUrl = setting('results_url');
$testsUrl = url('tests');
$menu = menu_tree();
$socials = array_filter(['instagram' => setting('instagram'), 'facebook' => setting('facebook'), 'youtube' => setting('youtube'), 'linkedin' => setting('linkedin'), 'tiktok' => setting('tiktok'), 'telegram' => setting('telegram')]);
$isActive = function (string $href) use ($curPath): bool {
    $h = parse_url($href, PHP_URL_PATH) ?: '';
    if ($h === '' || $h === '#' || is_external($href)) return false;
    $home = rtrim(url('home'), '/');
    if (rtrim($h, '/') === $home) return rtrim($curPath, '/') === $home;
    return strpos(rawurldecode($curPath), rawurldecode(rtrim($h, '/'))) === 0;
};
$tgt = fn(string $href, $newTab = 0) => ($newTab || is_external($href)) ? ' target="_blank" rel="noopener"' : '';
?><!doctype html>
<html lang="<?= e($l) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js')</script>
<title><?= e($meta['title'] ?: $siteName) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e(str_limit($desc, 165)) ?>"><?php endif; ?>
<?php if ($meta['noindex']): ?><meta name="robots" content="noindex, follow"><?php endif; ?>
<link rel="canonical" href="<?= e($abs($canonical)) ?>">
<?php foreach ($meta['alt'] as $al => $au): ?>
<link rel="alternate" hreflang="<?= e($al) ?>" href="<?= e($abs($au)) ?>">
<?php endforeach; ?>
<?php if (isset($meta['alt'][DEFAULT_LANG])): ?><link rel="alternate" hreflang="x-default" href="<?= e($abs($meta['alt'][DEFAULT_LANG])) ?>"><?php endif; ?>
<meta property="og:type" content="<?= e($meta['type']) ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($meta['title'] ?: $siteName) ?>">
<?php if ($desc): ?><meta property="og:description" content="<?= e(str_limit($desc, 200)) ?>"><?php endif; ?>
<meta property="og:url" content="<?= e($abs($canonical)) ?>">
<meta property="og:locale" content="<?= e(LANG_LOCALE[$l]) ?>">
<?php if ($ogImage): ?><meta property="og:image" content="<?= e(preg_match('#^https?://#', $ogImage) ? $ogImage : site_url($ogImage)) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#8a2c3c">
<link rel="icon" href="<?= e(media_url($favicon)) ?>">
<link rel="apple-touch-icon" href="<?= e(media_url($favicon)) ?>">
<?php // Dilə görə yalnız ilk ekranda lazım olan şrift faylları (AZ: ə, ı, ş latin-ext-dədir; Inter latin-ext böyükdür, preload edilmir)
foreach (['az' => ['manrope-latin', 'manrope-latin-ext', 'inter-latin'], 'en' => ['manrope-latin', 'inter-latin'], 'ru' => ['manrope-cyrillic', 'inter-cyrillic']][$l] ?? ['manrope-latin', 'inter-latin'] as $pf): ?>
<link rel="preload" as="font" type="font/woff2" href="<?= base_path() ?>/assets/fonts/<?= $pf ?>.woff2" crossorigin>
<?php endforeach; ?>
<?php if (!empty($meta['preload'])): ?><?php if ($pav = img_avif($meta['preload'])): ?><link rel="preload" as="image" type="image/avif" href="<?= e($pav) ?>" fetchpriority="high"><?php else: ?><link rel="preload" as="image" href="<?= e(img_src($meta['preload'])) ?>" fetchpriority="high"><?php endif; ?><?php endif; ?>
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<script type="application/ld+json"><?= json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'MedicalClinic',
    'name' => $siteName,
    'url' => site_url(),
    'logo' => site_url($logo),
    'image' => site_url($logo),
    'telephone' => $phone,
    'email' => $email,
    'address' => $mainB && tr($mainB, 'address', true, 'az') ? ['@type' => 'PostalAddress', 'streetAddress' => tr($mainB, 'address', true, 'az'), 'addressLocality' => tr($mainB, 'city', true, 'az'), 'addressCountry' => 'AZ'] : null,
    'geo' => ($mg = branch_map($mainB)) ? ['@type' => 'GeoCoordinates', 'latitude' => $mg['lat'], 'longitude' => $mg['lng']] : null,
    'medicalSpecialty' => 'Pathology',
    'sameAs' => array_values($socials),
], fn($v) => $v !== null), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php foreach (array_filter($meta['schema']) as $sc): ?>
<script type="application/ld+json"><?= json_encode($sc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>
<script>
/* Analitikaya ünvan sorğu parametrsiz gedir: ?q= (axtarış mətni) və digər parametrlər ötürülmür */
window.dataLayer = window.dataLayer || [];
(function () {
  var loc = location.origin + location.pathname, ref = document.referrer ? document.referrer.split(/[?#]/)[0] : '';
  window.dataLayer.push({ page_location: loc, page_referrer: ref });
  window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
  window.gtag('set', { page_location: loc, page_referrer: ref });
})();
</script>
<?= setting('head_code') ?>
</head>
<body class="<?= e($meta['body_class']) ?>">
<a class="skip" href="#main"><?= e(t('skip_to_content')) ?></a>

<div class="topbar" role="region" aria-label="<?= e(t('topbar_label')) ?>">
  <div class="container topbar__in">
    <div class="topbar__info">
      <?php if ($mainAddr): ?><a href="<?= e(url('branches')) ?>"><?= icon('pin') ?><?= e($mainAddr) ?></a><?php endif; ?>
      <?php if (setting('working_hours', true)): ?><span class="hide-md"><?= icon('clock') ?><?= e(setting('working_hours', true)) ?></span><?php endif; ?>
      <?php if ($email): ?><a class="hide-sm" href="mailto:<?= e($email) ?>"><?= icon('mail') ?><?= e($email) ?></a><?php endif; ?>
    </div>
    <div class="topbar__right">
      <?php if ($resultsUrl): ?><a class="topbar__results" href="<?= e($resultsUrl) ?>" target="_blank" rel="noopener" data-track="results_portal"><?= icon('results') ?><?= e(t('online_results')) ?><span class="sr-only"> (<?= e(t('new_window')) ?>)</span></a><?php endif; ?>
      <a class="topbar__results" href="<?= e($testsUrl) ?>"><?= icon('clipboard') ?><?= e(t('test_guide')) ?></a>
      <span class="topbar__soc">
        <?php foreach ($socials as $net => $href): ?>
          <a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net) ?></a>
        <?php endforeach; ?>
      </span>
    </div>
  </div>
</div>

<header class="header" id="header">
  <div class="container header__in">
    <a class="brand" href="<?= e(url('home')) ?>" aria-label="<?= e($siteName) ?>">
      <img src="<?= e(media_url($logo)) ?>" alt="<?= e($siteName) ?>" width="170" height="56">
    </a>
    <nav class="nav" id="nav" aria-label="<?= e(t('menu')) ?>">
      <ul class="nav__list">
        <?php foreach ($menu as $m): $href = resolve_link($m['link']); $has = !empty($m['children']);
          $act = $isActive($href);
          if ($has) foreach ($m['children'] as $c) if ($isActive(resolve_link($c['link']))) $act = true; ?>
          <li class="nav__item<?= $has ? ' has-sub' : '' ?><?= $act ? ' is-active' : '' ?>">
            <a href="<?= e($href) ?>"<?= $tgt($href, $m['new_tab']) ?>><?= e(tr($m, 'label')) ?><?php if ($has): ?><?= icon('chevron-down', 'ic ic--xs') ?><?php endif; ?></a>
            <?php if ($has): ?>
              <button class="nav__toggle" type="button" aria-label="<?= e(t('submenu') . ': ' . tr($m, 'label')) ?>" aria-expanded="false"><?= icon('chevron-down') ?></button>
              <ul class="nav__sub">
                <?php foreach ($m['children'] as $c): $ch = resolve_link($c['link']); ?>
                  <li><a href="<?= e($ch) ?>"<?= $tgt($ch, $c['new_tab']) ?><?= $isActive($ch) ? ' class="is-active"' : '' ?>><?= e(tr($c, 'label')) ?><?php if (is_external($ch)): ?><?= icon('external', 'ic ic--xs') ?><?php endif; ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="nav__mobile-extra">
        <a class="btn btn--primary btn--block" href="<?= e(booking_url()) ?>"<?= $tgt(booking_url()) ?>><?= icon('calendar-check') ?><?= e(t('appointment')) ?></a>
        <?php if ($resultsUrl): ?><a class="btn btn--line btn--block" href="<?= e($resultsUrl) ?>" target="_blank" rel="noopener" data-track="results_portal"><?= icon('results') ?><?= e(t('online_results')) ?><?= icon('external', 'ic ic--xs') ?></a><?php endif; ?>
        <a class="btn btn--line btn--block" href="<?= e($testsUrl) ?>"><?= icon('clipboard') ?><?= e(t('test_guide')) ?></a>
        <?php if ($hotline): ?><a class="btn btn--line btn--block" href="<?= e(tel_href($hotline)) ?>"><?= icon('phone') ?><?= e($hotline) ?></a><?php endif; ?>
      </div>
    </nav>
    <div class="header__actions">
      <button class="icon-btn" type="button" data-search-toggle aria-controls="searchPanel" aria-expanded="false" aria-label="<?= e(t('search')) ?>"><?= icon('search') ?></button>
      <div class="langs" role="group" aria-label="<?= e(t('language')) ?>">
        <?php foreach (LANGS as $code => $name): ?>
          <a href="<?= e($meta['alt'][$code] ?? url('home', null, $code)) ?>" hreflang="<?= $code ?>" lang="<?= $code ?>" title="<?= e($name) ?>"<?= $code === $l ? ' aria-current="true" class="is-active"' : '' ?>><?= LANG_SHORT[$code] ?></a>
        <?php endforeach; ?>
      </div>
      <?php if ($hotline): ?><a class="hotline hide-lg" href="<?= e(tel_href($hotline)) ?>"><?= icon('phone') ?><span><small><?= e(t('hotline')) ?></small><b><?= e($hotline) ?></b></span></a><?php endif; ?>
      <a class="btn btn--primary btn--sm hide-sm" href="<?= e(booking_url()) ?>"<?= $tgt(booking_url()) ?>><?= e(t('appointment')) ?></a>
      <button class="burger" id="burger" type="button" aria-label="<?= e(t('menu')) ?>" aria-controls="nav" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
  <div class="search-panel" id="searchPanel" hidden>
    <form class="container search-panel__in" method="get" action="<?= e(url('search')) ?>" role="search">
      <?= icon('search') ?>
      <input type="search" name="q" placeholder="<?= e(t('search_placeholder')) ?>" aria-label="<?= e(t('search')) ?>" minlength="2" required>
      <button class="btn btn--primary btn--sm" type="submit"><?= e(t('search')) ?></button>
    </form>
  </div>
</header>

<main id="main">
<?php foreach (flash() as [$ft, $fm]): ?>
  <div class="container"><div class="alert alert--<?= e($ft) ?>" role="status"><?= icon('check-circle') ?><?= e($fm) ?></div></div>
<?php endforeach; ?>
<?= $content ?>
</main>

<footer class="footer">
  <?php if (empty($GLOBALS['aside_cta'])): ?>
  <div class="footer__cta">
    <div class="container footer__cta-in">
      <div>
        <h2><?= e(t('cta_title')) ?></h2>
        <p><?= e(t('cta_text')) ?></p>
      </div>
      <div class="footer__cta-actions">
        <?php if ($hotline): ?><a class="btn btn--outline-light" href="<?= e(tel_href($hotline)) ?>"><?= icon('phone') ?><?= e($hotline) ?></a><?php endif; ?>
        <a class="btn btn--white" href="<?= e(booking_url()) ?>"<?= $tgt(booking_url()) ?>><?= e(t('appointment')) ?><?= icon('arrow-right') ?></a>
      </div>
    </div>
  </div>
  <?php endif; ?>
  <div class="container footer__grid">
    <div class="footer__about">
      <a class="brand brand--footer" href="<?= e(url('home')) ?>">
        <?php if ($logoLight): ?><img src="<?= e(media_url($logoLight)) ?>" alt="<?= e($siteName) ?>" width="170" height="56"><?php else: ?><span class="brand__plate"><img src="<?= e(media_url($logo)) ?>" alt="<?= e($siteName) ?>" width="170" height="56"></span><?php endif; ?>
      </a>
      <p><?= e(setting('tagline', true)) ?></p>
      <?php if ($socials): ?>
      <div class="socials">
        <?php foreach ($socials as $net => $href): ?>
          <a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div>
      <h3><?= e(t('quick_links')) ?></h3>
      <ul class="footer__links">
        <?php foreach ($menu as $m): $h = resolve_link($m['link']); ?>
          <li><a href="<?= e($h) ?>"<?= $tgt($h, $m['new_tab']) ?>><?= e(tr($m, 'label')) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3><?= e(t('services')) ?></h3>
      <ul class="footer__links">
        <?php foreach (DB::all('SELECT * FROM services WHERE status = 1 ORDER BY sort, id LIMIT 7') as $s): ?>
          <li><a href="<?= e(item_url('services', $s)) ?>"><?= e(tr($s, 'title')) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3><?= e(t('contact')) ?></h3>
      <ul class="footer__contact">
        <?php if ($mainAddr): ?><li><?= icon('pin') ?><a href="<?= e(url('branches')) ?>"><?= e($mainAddr) ?></a></li><?php endif; ?>
        <?php foreach (array_filter([$hotline, $phone, $phone2]) as $ph): ?><li><?= icon('phone') ?><a href="<?= e(tel_href($ph)) ?>"><?= e($ph) ?></a></li><?php endforeach; ?>
        <?php if ($wa): ?><li><?= icon('whatsapp') ?><a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">+<?= e($wa) ?></a></li><?php endif; ?>
        <?php if ($email): ?><li><?= icon('mail') ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
        <?php if (setting('working_hours', true)): ?><li><?= icon('clock') ?><span><?= e(setting('working_hours', true)) ?></span></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="footer__bottom">
    <div class="container footer__bottom-in">
      <span class="footer__copy">
        <span>© <?= date('Y') ?> <?= e($siteName) ?>. <?= e(t('rights')) ?></span>
        <span class="sby">website by <a href="https://sentri.az/" target="_blank" rel="noopener"><i aria-hidden="true"></i>Sentri</a></span>
      </span>
      <span class="footer__langs">
        <?php foreach (LANGS as $code => $name): ?><a href="<?= e($meta['alt'][$code] ?? url('home', null, $code)) ?>"<?= $code === $l ? ' class="is-active"' : '' ?>><?= e($name) ?></a><?php endforeach; ?>
      </span>
    </div>
  </div>
</footer>

<?php if ($wa): ?>
<aside class="fab-wrap" aria-label="WhatsApp"><a class="fab-wa" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="<?= e(t('write_whatsapp')) ?>"><?= icon('whatsapp', 'ic', 1.6) ?></a></aside>
<?php endif; ?>
<button class="to-top" type="button" id="toTop" aria-label="↑"><?= icon('arrow-up') ?></button>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="<?= e(t('gallery')) ?>" hidden>
  <button class="lightbox__close" type="button" aria-label="<?= e(t('close')) ?>"><?= icon('x') ?></button>
  <button class="lightbox__nav lightbox__prev" type="button" aria-label="<?= e(t('prev')) ?>"><?= icon('arrow-left') ?></button>
  <figure class="lightbox__fig"><img alt=""><figcaption class="lightbox__cap" aria-live="polite"></figcaption></figure>
  <button class="lightbox__nav lightbox__next" type="button" aria-label="<?= e(t('next')) ?>"><?= icon('arrow-right') ?></button>
</div>

<script src="<?= asset('js/site.js') ?>" defer></script>
<?= setting('body_code') ?>
</body>
</html>
