<?php
/**
 * Saytın səhifə kontrollerləri.
 */
defined('ROOT') || exit;

/* ---------- Render ---------- */

function render(string $tpl, array $data = [], array $meta = []): void
{
    $meta += [
        'title' => '',
        'desc' => '',
        'image' => '',
        'type' => 'website',
        'alt' => null,
        'canonical' => null,
        'noindex' => false,
        'body_class' => 'page-' . $tpl,
        'schema' => [],
        'preload' => '',
    ];
    if ($meta['alt'] === null) {
        $meta['alt'] = [];
        foreach (LANGS as $l => $_) {
            $meta['alt'][$l] = url('home', null, $l);
        }
    }
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . '/templates/' . $tpl . '.php';
    $content = ob_get_clean();
    require ROOT . '/templates/layout.php';
}

/** Bütün dillər üçün eyni bölmə URL-ləri */
function alt_route(string $route): array
{
    $a = [];
    foreach (LANGS as $l => $_) {
        $a[$l] = url($route, null, $l);
    }
    return $a;
}

/** Element üçün dillərə görə URL-lər (tərcüməsi olmayan dildə siyahıya yönləndirir) */
function alt_item(string $route, array $row, string $titleField = 'title', bool $strict = false): array
{
    $a = [];
    foreach (LANGS as $l => $_) {
        if ($strict && trim((string)($row[$titleField . '_' . $l] ?? '')) === '') {
            $a[$l] = url($route, null, $l);
        } else {
            $a[$l] = item_url($route, $row, $l);
        }
    }
    return $a;
}

function active_rows(string $table, string $extra = '', array $params = [], string $order = 'sort ASC, id ASC'): array
{
    return DB::all("SELECT * FROM $table WHERE status = 1 $extra ORDER BY $order", $params);
}

/* ---------- Filiallar, tarixçə, göstəricilər: bir mənbə ---------- */

/** Fəaliyyətdə olan filiallar (state boş və ya active). */
function branches_active(): array
{
    static $rows = null;
    return $rows ??= active_rows('branches', "AND (state = '' OR state = 'active')");
}

/** Fəaliyyəti dayandırılmış, amma əvvəlki nəticələr üçün bildirişi saytda qalan filiallar. */
function branches_closed(): array
{
    return active_rows('branches', "AND state = 'closed'");
}

/** Saytın əsas ünvanı: "Mərkəzi laboratoriya" işarəli filial, yoxdursa ilk filial. */
function main_branch(): ?array
{
    $rows = branches_active();
    foreach ($rows as $b) if ($b['is_main']) return $b;
    return $rows[0] ?? null;
}

/** Tam ünvan: küçə, bina + şəhər. Küçə yoxdursa boş qaytarır (müəssisə adı ünvan sayılmır). */
function branch_address(?array $b, ?string $lang = null): string
{
    if (!$b) return '';
    $a = tr($b, 'address', true, $lang);
    return $a === '' ? '' : $a . (tr($b, 'city', true, $lang) ? ', ' . tr($b, 'city', true, $lang) : '');
}

/** Təsdiqlənmiş xəritə nöqtəsi: ['link' => ..., 'embed' => ...] və ya null. Mətn axtarışı işlədilmir. */
function branch_map(?array $b): ?array
{
    if (!$b) return null;
    $lat = str_replace(',', '.', trim((string)($b['lat'] ?? '')));
    $lng = str_replace(',', '.', trim((string)($b['lng'] ?? '')));
    if (!is_numeric($lat) || !is_numeric($lng)) return null;
    $ll = $lat . ',' . $lng;
    return [
        'link' => 'https://www.google.com/maps/search/?api=1&query=' . $ll,
        'embed' => 'https://maps.google.com/maps?q=' . $ll . '&z=17&output=embed',
        'lat' => (float)$lat, 'lng' => (float)$lng,
    ];
}

/** Filial sahəsi, boşdursa Parametrlərdəki ümumi dəyər. $own true olanda yalnız filialın öz dəyəri. */
function branch_hours(array $b, string $field, bool $own = false): string
{
    $v = tr($b, $field);
    if ($v !== '' || $own) return $v;
    $map = ['hours' => 'working_hours', 'sample_hours' => 'sample_hours', 'holiday_hours' => 'holiday_hours'];
    return setting($map[$field] ?? $field, true);
}

/**
 * Mətndəki xidmət adlarını (şəkilçi ilə də: "tibbi genetikaya") həmin xidmətin səhifəsinə keçid edir.
 * Mətn əvvəlcə HTML üçün təhlükəsizləşdirilir. Hər xidmət bir dəfə keçid olur.
 */
function link_services(string $text): string
{
    $html = e($text);
    foreach (active_rows('services') as $s) {
        $title = tr($s, 'title');
        if (mb_strlen($title) < 5) continue;
        // hər söz kökü ilə (son 2 hərf hallanır): "Медицинская биохимия" = "медицинской биохимии"
        $words = array_map(fn($w) => preg_quote(mb_strlen($w) > 5 ? mb_substr($w, 0, -2) : $w, '/') . '\p{L}*', preg_split('/\s+/u', e($title)));
        $re = '/(?<![\p{L}>])(' . implode('\s+', $words) . ')/iu';
        $html = preg_replace($re, '<a href="' . e(item_url('services', $s)) . '">$1</a>', $html, 1);
    }
    return $html;
}

/** Həkimin filialı: Filiallar bölməsindəki ad (yalnız fəaliyyətdə olan filial). */
function member_branch(array $m): string
{
    static $names = null;
    if ($names === null) {
        $names = [];
        foreach (branches_active() as $b) $names[(int)$b['id']] = tr($b, 'name');
    }
    return $names[(int)($m['branch_id'] ?? 0)] ?? '';
}

/** Tarixçədəki ilk il (məs. 2017). */
function history_first_year(): string
{
    try {
        return (string)DB::val("SELECT MIN(year) FROM history WHERE status = 1 AND year <> ''");
    } catch (Throwable $e) {
        return '';
    }
}

/**
 * Statistika rəqəmi. Mənbədən hesablananlar: {branches} filial sayı, {services} xidmət sahələri,
 * {tests} kataloqdakı analiz sayı, {since} tarixçənin ilk ili. Qalanı admin paneldə yazıldığı kimi.
 */
function stat_value(string $v): string
{
    return preg_replace_callback('/\{(branches|services|tests|since)\}/', function ($m) {
        switch ($m[1]) {
            case 'branches': return (string)count(branches_active());
            case 'services': return (string)count(active_rows('services'));
            case 'tests':
                require_once ROOT . '/app/catalog.php';
                return (string)count(catalog_data()['items'] ?? []);
            default: return history_first_year();
        }
    }, $v);
}

/** Saytdakı statistika blokları (ana səhifə və Haqqımızda) üçün vahid siyahı. */
function site_stats(): array
{
    $out = [];
    for ($i = 1; $i <= 4; $i++) {
        $v = trim(stat_value(setting("stat{$i}_value")));
        if ($v !== '' && $v !== '0') $out[] = [$v, setting("stat{$i}_label", true)];
    }
    return $out;
}

/** FAQ cavabı: [netice-portali] onlayn nəticə portalına keçidlə əvəz olunur (ünvan yoxdursa silinir). */
function faq_answer(array $f): string
{
    $html = tr($f, 'answer');
    if (strpos($html, '[netice-portali]') === false) return $html;
    $url = setting('results_url');
    $link = $url ? '<a href="' . e($url) . '" target="_blank" rel="noopener">' . e(t('online_results')) . '<span class="sr-only"> (' . e(t('new_window')) . ')</span></a>' : '';
    $html = str_replace('[netice-portali]', $link, $html);
    return preg_replace(['#\s*·\s*</p>#u', '#<p>\s*</p>#u'], ['</p>', ''], $html);
}

/** Səhifə mətnindəki [tarixce] və [standartlar] yerinə ayrıca bölmələrdən idarə olunan bloklar qoyulur. */
function page_blocks(string $html): string
{
    // [deyerler]...[/deyerler]: rəhbərlik təsdiqləyənə qədər gizli
    $html = preg_replace_callback('#(?:<p>)?\[deyerler\](?:</p>)?(.*?)(?:<p>)?\[/deyerler\](?:</p>)?#su',
        fn($m) => setting('values_approved') ? '<section class="values-box">' . $m[1] . '</section>' : '', $html);
    if (strpos($html, '[tarixce]') !== false) {
        $rows = active_rows('history', '', [], 'sort ASC, year ASC, id ASC');
        $b = '';
        if ($rows) {
            $b = '<p class="timeline__note">' . e(t('history_note')) . ' <a href="' . e(url('branches')) . '">' . e(t('branches')) . '</a></p><ul class="timeline">';
            foreach ($rows as $r) {
                $b .= '<li><b>' . e($r['year']) . '</b>' . e(tr($r, 'text'))
                    . (tr($r, 'note') ? ' <small class="timeline__status">' . e(tr($r, 'note')) . '</small>' : '') . '</li>';
            }
            $b .= '</ul>';
        }
        $html = preg_replace('~(<p>\s*)?\[tarixce\](\s*</p>)?~', $b, $html);
    }
    if (strpos($html, '[standartlar]') !== false) {
        $rows = active_rows('standards');
        $b = '';
        if ($rows) {
            $b = '<ul>';
            foreach ($rows as $r) {
                $name = e($r['name']);
                if ($r['url']) $name = '<a href="' . e($r['url']) . '" target="_blank" rel="noopener">' . $name . '</a>';
                $b .= '<li><strong>' . $name . '</strong>' . (tr($r, 'text') ? ': ' . e(tr($r, 'text')) : '') . '</li>';
            }
            $b .= '</ul>';
        }
        $html = preg_replace('~(<p>\s*)?\[standartlar\](\s*</p>)?~', $b, $html);
    }
    return $html;
}

function find_by_slug(string $table, string $slug): ?array
{
    $l = lang();
    $row = DB::row("SELECT * FROM $table WHERE status = 1 AND slug_$l = ? LIMIT 1", [$slug]);
    if (!$row && $l !== DEFAULT_LANG) {
        // Başqa dilin slug-u ilə gəlibsə, düzgün URL-ə yönləndirmək üçün
        foreach (array_keys(LANGS) as $other) {
            $row = DB::row("SELECT * FROM $table WHERE status = 1 AND slug_$other = ? LIMIT 1", [$slug]);
            if ($row) break;
        }
    }
    if (!$row && $l === DEFAULT_LANG) {
        foreach (array_keys(LANGS) as $other) {
            $row = DB::row("SELECT * FROM $table WHERE status = 1 AND slug_$other = ? LIMIT 1", [$slug]);
            if ($row) break;
        }
    }
    if (!$row) {
        // 13.12.2026-yə qədər seed "İ" hərfini "i-" kimi yazırdı (i-nci, i-mmunologiya): köhnə ünvan kanonikə yönlənir
        $fixed = str_replace(['i-nci', 'i-mmun'], ['inci', 'immun'], $slug);
        if ($fixed !== $slug) return find_by_slug($table, $fixed);
    }
    return $row;
}

/** Cari dildə görünən yazılar üçün şərt */
function post_visibility(): string
{
    $l = lang();
    return "status = 1 AND title_$l <> '' AND (published_at IS NULL OR published_at <= '" . date('Y-m-d H:i:s') . "')";
}

function menu_tree(): array
{
    $rows = DB::all('SELECT * FROM menu_items WHERE status = 1 ORDER BY sort ASC, id ASC');
    $tree = [];
    foreach ($rows as $r) {
        if ((int)$r['parent_id'] === 0) {
            $r['children'] = [];
            $tree[$r['id']] = $r;
        }
    }
    foreach ($rows as $r) {
        if ((int)$r['parent_id'] !== 0 && isset($tree[$r['parent_id']])) {
            $tree[$r['parent_id']]['children'][] = $r;
        }
    }
    return array_values($tree);
}

function page_title(string $title): string
{
    $site = setting('site_name', true, 'İnci Laboratoriyaları');
    return $title === '' ? $site : $title . ' | ' . $site;
}

function breadcrumbs_schema(array $items): array
{
    $list = [];
    $i = 1;
    foreach ($items as $name => $href) {
        $list[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $name, 'item' => site_url(ltrim(substr($href, strlen(base_path())), '/'))];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

/* ---------- Səhifələr ---------- */

function site_home(): void
{
    $l = lang();
    $data = [
        'slides' => active_rows('slides'),
        'features' => active_rows('features'),
        'quicklinks' => active_rows('quicklinks'),
        'services' => active_rows('services'),
        'team' => active_rows('team', 'AND home = 1', [], 'sort ASC, id ASC LIMIT 4'),
        'gallery' => active_rows('gallery', 'AND home = 1 AND privacy_ok = 1', [], 'sort ASC, id DESC LIMIT 5'),
        'testimonials' => active_rows('testimonials'),
        'partners' => setting('show_partners') === '1' ? active_rows('partners') : [],
        'posts' => DB::all('SELECT * FROM posts WHERE ' . post_visibility() . ' ORDER BY published_at DESC, id DESC LIMIT 4'),
    ];
    render('home', $data, [
        'title' => setting('meta_title', true) ?: setting('site_name', true, 'İnci Laboratoriyaları'),
        'desc' => setting('meta_desc', true),
        'body_class' => 'page-home',
        'preload' => $data['slides'][0]['image'] ?? '',
    ]);
}

function site_services(): void
{
    render('services', ['services' => active_rows('services')], [
        'title' => page_title(t('services')),
        'desc' => t('services_title'),
        'alt' => alt_route('services'),
    ]);
}

function site_service(string $slug): void
{
    $row = find_by_slug('services', $slug);
    if (!$row) { site_404(); return; }
    $canonical = item_url('services', $row);
    if (rawurldecode(parse_url($canonical, PHP_URL_PATH)) !== rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
        redirect($canonical, 301);
    }
    $others = DB::all('SELECT * FROM services WHERE status = 1 AND id <> ? ORDER BY sort, id', [$row['id']]);
    render('service', ['s' => $row, 'others' => $others], [
        'title' => page_title(tr($row, 'meta_title') ?: tr($row, 'title')),
        'desc' => tr($row, 'meta_desc') ?: (tr($row, 'excerpt') ?: str_limit(tr($row, 'content'))),
        'image' => $row['image'],
        'alt' => alt_item('services', $row),
    ]);
}

function site_blog(?string $catSlug = null): void
{
    $l = lang();
    // Köhnə ?cat= parametri yol əsaslı URL-ə yönləndirilir (statik önizləmədə də işləsin)
    // Köhnə saytın parametr adları: ?kateqoriya=, ?category=, ?kat= (slug, ad və ya id ilə)
    $qc = $_GET['cat'] ?? $_GET['kateqoriya'] ?? $_GET['category'] ?? $_GET['kat'] ?? '';
    if ($catSlug === null && is_string($qc) && $qc !== '') {
        $c = null;
        foreach (DB::all('SELECT * FROM categories') as $row) {
            foreach (array_keys(LANGS) as $cl) {
                if ($qc === (string)$row['id'] || $qc === $row["slug_$cl"] || mb_strtolower($qc) === mb_strtolower((string)$row["name_$cl"]) || slugify($qc) === $row["slug_$cl"]) { $c = $row; break 2; }
            }
        }
        redirect($c ? cat_url($c) : url('blog'), 301);
    }
    $per = 9;
    $pg = max(1, (int)($_GET['page'] ?? 1));
    $where = post_visibility();
    $params = [];
    $cat = null;
    if ($catSlug !== null) {
        $cat = DB::row("SELECT * FROM categories WHERE slug_$l = ? OR slug_az = ? LIMIT 1", [$catSlug, $catSlug]);
        if (!$cat) { site_404(); return; }
        $where .= ' AND category_id = ?';
        $params[] = $cat['id'];
    }
    $total = (int)DB::val("SELECT COUNT(*) FROM posts WHERE $where", $params);
    $pages = max(1, (int)ceil($total / $per));
    $pg = min($pg, $pages);
    $offset = ($pg - 1) * $per;
    $posts = DB::all("SELECT * FROM posts WHERE $where ORDER BY published_at DESC, id DESC LIMIT $per OFFSET $offset", $params);
    $now = date('Y-m-d H:i:s');
    $cats = DB::all("SELECT c.*, (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id AND p.status = 1 AND p.title_$l <> '' AND (p.published_at IS NULL OR p.published_at <= ?)) AS cnt FROM categories c ORDER BY c.sort, c.id", [$now]);
    $allCnt = (int)DB::val('SELECT COUNT(*) FROM posts WHERE ' . post_visibility());
    $alt = [];
    foreach (LANGS as $al => $_) $alt[$al] = $cat ? cat_url($cat, $al) : url('blog', null, $al);
    render('blog', compact('posts', 'cats', 'cat', 'pg', 'pages', 'total', 'allCnt'), [
        'title' => page_title(($cat ? tr($cat, 'name') : t('blog')) . ($pg > 1 ? ' | ' . $pg : '')),
        'desc' => t('blog_title'),
        'alt' => $alt,
    ]);
}

function cat_url(array $cat, ?string $lang = null): string
{
    $lang = $lang ?? lang();
    return url('blog', null, $lang) . '/' . CAT_SEGMENT[$lang] . '/' . rawurlencode($cat['slug_' . $lang] ?: $cat['slug_az']);
}

function site_post(string $slug): void
{
    $l = lang();
    $row = find_by_slug('posts', $slug);
    if (!$row || ($row['published_at'] && $row['published_at'] > date('Y-m-d H:i:s'))) { site_404(); return; }
    if (trim((string)$row['title_' . $l]) === '') {
        // Bu dildə tərcümə yoxdur, standart dildəki versiyaya yönləndir
        redirect(item_url('blog', $row, DEFAULT_LANG), 302);
    }
    $canonical = item_url('blog', $row);
    if (rawurldecode(parse_url($canonical, PHP_URL_PATH)) !== rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
        redirect($canonical, 301);
    }
    $vk = 'viewed_' . $row['id'];
    if (empty($_SESSION[$vk])) {
        DB::q('UPDATE posts SET views = views + 1 WHERE id = ?', [$row['id']]);
        $_SESSION[$vk] = 1;
    }
    $related = DB::all('SELECT * FROM posts WHERE ' . post_visibility() . ' AND id <> ? ORDER BY (category_id = ?) DESC, published_at DESC LIMIT 3', [$row['id'], (int)$row['category_id']]);
    $cat = $row['category_id'] ? DB::row('SELECT * FROM categories WHERE id = ?', [$row['category_id']]) : null;
    $html = tr($row, 'content', false);
    $toc = build_toc($html);
    render('post', ['post' => $row, 'html' => $html, 'toc' => $toc, 'related' => $related, 'cat' => $cat], [
        'title' => page_title(tr($row, 'meta_title', false) ?: tr($row, 'title', false)),
        'desc' => tr($row, 'meta_desc', false) ?: (tr($row, 'excerpt', false) ?: str_limit($html)),
        'image' => $row['image'],
        'type' => 'article',
        'alt' => alt_item('blog', $row, 'title', true),
        'schema' => [[
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => tr($row, 'title', false),
            'datePublished' => date('c', strtotime($row['published_at'] ?: $row['created_at'] ?: 'now')),
            'dateModified' => date('c', strtotime($row['updated_at'] ?: $row['published_at'] ?: 'now')),
            'image' => $row['image'] ? site_url($row['image']) : null,
            'author' => ['@type' => 'Organization', 'name' => setting('site_name', true, 'İnci Laboratoriyaları')],
            'publisher' => ['@type' => 'Organization', 'name' => setting('site_name', true, 'İnci Laboratoriyaları'), 'logo' => ['@type' => 'ImageObject', 'url' => site_url(setting('logo', false, 'assets/img/logo.png'))]],
            'mainEntityOfPage' => site_url(ltrim(substr($canonical, strlen(base_path())), '/')),
        ]],
    ]);
}

function site_team(): void
{
    render('team', ['team' => active_rows('team')], [
        'title' => page_title(t('team')),
        'alt' => alt_route('team'),
    ]);
}

function site_branches(): void
{
    render('branches', ['branches' => branches_active(), 'closed' => branches_closed()], [
        'title' => page_title(t('branches')),
        'desc' => implode(' · ', array_filter(array_map(fn($b) => tr($b, 'name') . (branch_address($b) ? ', ' . branch_address($b) : ''), branches_active()))),
        'alt' => alt_route('branches'),
    ]);
}

function site_appointment(): void
{
    if (setting('booking_url') !== '' && !is_post()) {
        redirect(setting('booking_url'));
    }
    render('appointment', [], [
        'title' => page_title(t('appt_title')),
        'desc' => t('appt_text'),
        'alt' => alt_route('appointment'),
    ]);
}

function gallery_url(string $album = '', ?string $lang = null): string
{
    $lang = $lang ?? lang();
    return url('gallery', $album !== '' ? GALLERY_ALBUMS[$album][$lang] : null, $lang);
}

/** Qalereya şəklinin əlaqələri: tədbir (xəbər), laborator bölmə, filial; keçidlə. */
function gallery_links(array $g): array
{
    $out = [];
    if ((int)($g['post_id'] ?? 0) && ($p = DB::row('SELECT * FROM posts WHERE id = ? AND ' . post_visibility(), [(int)$g['post_id']])) && tr($p, 'title'))
        $out[] = [t('gallery_event'), tr($p, 'title'), item_url('blog', $p)];
    if ((int)($g['service_id'] ?? 0) && ($s = DB::row('SELECT * FROM services WHERE id = ? AND status = 1', [(int)$g['service_id']])))
        $out[] = [t('gallery_section'), tr($s, 'title'), item_url('services', $s)];
    if ((int)($g['branch_id'] ?? 0) && ($b = DB::row('SELECT * FROM branches WHERE id = ? AND status = 1', [(int)$g['branch_id']])))
        $out[] = [t('gallery_branch'), tr($b, 'name'), url('branches') . '#filial-' . $b['id']];
    return $out;
}

/** Lightbox və ekran oxuyucu üçün tam izah: başlıq, əlaqələr, əlavə izah, illüstrativ qeydi. */
function gallery_caption(array $g): string
{
    $parts = [tr($g, 'caption')];
    foreach (gallery_links($g) as $lk) $parts[] = $lk[0] . ': ' . $lk[1];
    if (tr($g, 'context')) $parts[] = tr($g, 'context');
    if (!empty($g['illustrative'])) $parts[] = t('gallery_illustrative');
    return implode(' · ', array_filter($parts, fn($x) => $x !== ''));
}

function site_gallery(?string $seg = null): void
{
    $l = lang();
    if ($seg === null && isset($_GET['album'])) {
        redirect(gallery_url(isset(GALLERY_ALBUMS[$_GET['album']]) ? $_GET['album'] : ''), 301);
    }
    $album = '';
    if ($seg !== null) {
        foreach (GALLERY_ALBUMS as $k => $segs) {
            if ($segs[$l] === $seg || in_array($seg, $segs, true)) { $album = $k; break; }
        }
        if ($album === '') { site_404(); return; }
        if (GALLERY_ALBUMS[$album][$l] !== $seg) redirect(gallery_url($album), 301);
    }
    $items = $album ? active_rows('gallery', 'AND privacy_ok = 1 AND album = ?', [$album], 'sort ASC, id DESC') : active_rows('gallery', 'AND privacy_ok = 1', [], 'sort ASC, id DESC');
    $counts = ['' => 0];
    foreach (DB::all('SELECT album, COUNT(*) AS n FROM gallery WHERE status = 1 AND privacy_ok = 1 GROUP BY album') as $r) {
        $counts[$r['album']] = (int)$r['n'];
        $counts[''] += (int)$r['n'];
    }
    $alt = [];
    foreach (LANGS as $al => $_) $alt[$al] = gallery_url($album, $al);
    render('gallery', ['items' => $items, 'album' => $album, 'counts' => $counts], [
        'title' => page_title(t('gallery') . ($album ? ' | ' . t('album_' . $album) : '')),
        'alt' => $alt,
    ]);
}

function site_tests(): void
{
    require_once ROOT . '/app/catalog.php';
    $q = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 80));
    $results = $q !== '' ? catalog_search($q, 60) : [];
    // Xidmət sahəsinin kateqoriyası: /analizler?xidmet=<xidmətin slug-u>
    $svc = null; $svcTests = [];
    $xs = trim((string)($_GET['xidmet'] ?? ''));
    if ($q === '' && $xs !== '') {
        $l = lang();
        $svc = DB::row("SELECT * FROM services WHERE status = 1 AND slug_$l = ? LIMIT 1", [$xs]);
        if ($svc) $svcTests = service_main_tests($svc);
    }
    if (($_GET['format'] ?? '') === 'json') {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: public, max-age=600');
        $out = [];
        foreach (array_slice($results, 0, 8) as $r) {
            $out[] = ['name' => $r['name'], 'url' => url('tests', $r['slug'])];
        }
        echo json_encode(['q' => $q, 'items' => $out, 'more' => count($results) > 8 ? url('tests', null, null, ['q' => $q]) : null], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return;
    }
    render('tests', ['q' => $q, 'results' => $results, 'catalog' => catalog_data(), 'svc' => $svc, 'svcTests' => $svcTests], [
        'title' => page_title($svc ? tr($svc, 'title') . ': ' . t('tests_title') : t('tests_title')),
        'desc' => t('tests_text'),
        'alt' => alt_route('tests'),
        'noindex' => $q !== '',
    ]);
}

function site_test(string $slug): void
{
    require_once ROOT . '/app/catalog.php';
    $it = catalog_item($slug);
    if (!$it) { site_404(); return; }
    $alt = [];
    foreach (LANGS as $al => $_) $alt[$al] = url('tests', $it['slug'], $al);
    $use = '';
    foreach ($it['fields'] as [$lb, $h]) if ($lb === 'İstifadəsi') $use = strip_tags($h);
    render('test', ['it' => $it, 'catalog' => catalog_data()], [
        'title' => page_title($it['name']),
        'desc' => str_limit($use ?: $it['name'], 160),
        'alt' => $alt,
        // Təkrar yazılış: axtarış sistemləri üçün əsas qeyd göstərilir
        'canonical' => isset(catalog_data()['canon'][$it['slug']]) ? url('tests', catalog_data()['canon'][$it['slug']]) : null,
        'schema' => [breadcrumbs_schema([t('home') => url('home'), t('tests_title') => url('tests'), $it['name'] => url('tests', $it['slug'])])],
    ]);
}

function site_partners(): void
{
    render('partners', ['partners' => active_rows('partners')], [
        'title' => page_title(t('partners')),
        'desc' => t('partners_title'),
        'alt' => alt_route('partners'),
    ]);
}

function site_faq(): void
{
    $faqs = active_rows('faqs');
    $schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
    foreach ($faqs as $f) {
        $schema['mainEntity'][] = ['@type' => 'Question', 'name' => tr($f, 'question'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags(faq_answer($f))]];
    }
    render('faq', ['faqs' => $faqs], [
        'title' => page_title(t('faq')),
        'alt' => alt_route('faq'),
        'schema' => [$schema],
    ]);
}

function site_search(): void
{
    $l = lang();
    $q = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 100));
    $results = [];
    if (mb_strlen($q) >= 2) {
        require_once ROOT . '/app/catalog.php';
        foreach (catalog_search($q, 8) as $r) {
            $use = '';
            foreach ($r['fields'] as [$lb, $h]) if ($lb === 'İstifadəsi') $use = strip_tags($h);
            $results[] = ['title' => $r['name'], 'url' => url('tests', $r['slug']), 'text' => str_limit($use, 160), 'type' => t('tests_type')];
        }
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
        foreach (DB::all('SELECT * FROM posts WHERE ' . post_visibility() . " AND (title_$l LIKE ? OR content_$l LIKE ?) ORDER BY published_at DESC LIMIT 30", [$like, $like]) as $r) {
            $results[] = ['title' => tr($r, 'title'), 'url' => item_url('blog', $r), 'text' => tr($r, 'excerpt') ?: str_limit(tr($r, 'content')), 'type' => t('blog')];
        }
        foreach (['services' => 'services'] as $tbl => $route) {
            foreach (DB::all("SELECT * FROM $tbl WHERE status = 1 AND (title_$l LIKE ? OR content_$l LIKE ?)", [$like, $like]) as $r) {
                $results[] = ['title' => tr($r, 'title'), 'url' => item_url($route, $r), 'text' => tr($r, 'excerpt') ?: str_limit(tr($r, 'content')), 'type' => t($route)];
            }
        }
        foreach (DB::all("SELECT * FROM pages WHERE status = 1 AND (title_$l LIKE ? OR content_$l LIKE ?)", [$like, $like]) as $r) {
            $results[] = ['title' => tr($r, 'title'), 'url' => page_url($r), 'text' => tr($r, 'excerpt') ?: str_limit(tr($r, 'content')), 'type' => ''];
        }
    }
    render('search', ['q' => $q, 'results' => $results], [
        'title' => page_title(t('search')),
        'alt' => alt_route('search'),
        'noindex' => true,
    ]);
}

function site_contact(): void
{
    $state = ['ok' => false, 'error' => '', 'old' => []];
    if (is_post()) {
        $state = contact_submit();
        $ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
        if ($ajax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => $state['ok'], 'message' => $state['ok'] ? t('form_success') : $state['error']], JSON_UNESCAPED_UNICODE);
            return;
        }
        if ($state['ok']) {
            flash(t('form_success'));
            redirect(url('contact') . '#form');
        }
    }
    render('contact', ['state' => $state], [
        'title' => page_title(t('contact')),
        'desc' => implode(' · ', array_filter([branch_address(main_branch()), setting('phone'), setting('email')])),
        'alt' => alt_route('contact'),
    ]);
}

function contact_submit(): array
{
    $old = [
        'name' => trim(mb_substr((string)($_POST['name'] ?? ''), 0, 150)),
        'email' => trim(mb_substr((string)($_POST['email'] ?? ''), 0, 150)),
        'phone' => trim(mb_substr((string)($_POST['phone'] ?? ''), 0, 40)),
        'subject' => trim(mb_substr((string)($_POST['subject'] ?? ''), 0, 250)),
        'message' => trim(mb_substr((string)($_POST['message'] ?? ''), 0, 5000)),
    ];
    // Randevu formasının əlavə sahələri mesajın əvvəlinə yazılır
    $extra = [];
    foreach (['org_name' => t('form_org'), 'appt_test' => t('appt_test'), 'appt_branch' => t('appt_branch'), 'appt_service' => t('appt_service'), 'appt_date' => t('appt_date'), 'appt_address' => t('appt_address')] as $k => $lbl) {
        $v = trim(mb_substr((string)($_POST[$k] ?? ''), 0, 150));
        if ($v !== '') $extra[] = $lbl . ': ' . $v;
    }
    if (!empty($_POST['appt_home'])) $extra[] = t('appt_home') . ': ✓';
    if ($extra) $old['message'] = trim(implode("\n", $extra) . "\n\n" . $old['message']);
    $res = ['ok' => false, 'error' => '', 'old' => $old];
    if (!csrf_check()) {
        $res['error'] = t('form_expired');
        return $res;
    }
    // Spam qoruması: gizli sahə doldurulubsa və ya forma çox tez göndərilibsə
    if (!empty($_POST['website']) || (isset($_POST['_ts']) && time() - (int)$_POST['_ts'] < 3)) {
        return ['ok' => true, 'error' => '', 'old' => []];
    }
    $emailOk = $old['email'] === '' || filter_var($old['email'], FILTER_VALIDATE_EMAIL);
    $phoneOk = $old['phone'] === '' || preg_match('/^[0-9+()\s-]{7,20}$/', $old['phone']);
    if ($old['name'] === '' || ($old['email'] === '' && $old['phone'] === '') || !$emailOk || !$phoneOk) {
        $res['error'] = t('form_error');
        return $res;
    }
    $recent = (int)DB::val('SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > ?', [client_ip(), date('Y-m-d H:i:s', time() - 600)]);
    if ($recent >= 5) {
        $res['error'] = t('form_too_many');
        return $res;
    }
    $source = mb_substr((string)($_POST['source'] ?? ($_SERVER['HTTP_REFERER'] ?? '')), 0, 290);
    DB::insert('messages', $old + ['source' => $source, 'lang' => lang(), 'ip' => client_ip(), 'is_read' => 0, 'created_at' => DB::now()]);

    $to = setting('contact_recipient') ?: setting('email');
    if ($to && function_exists('mail')) {
        $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $body = "Saytdan yeni müraciət (" . strtoupper(lang()) . ")\n\n"
            . "Ad: {$old['name']}\nTelefon: {$old['phone']}\nE-poçt: {$old['email']}\nMövzu: {$old['subject']}\n\n{$old['message']}\n\nSəhifə: $source\nIP: " . client_ip();
        $headers = [
            'From: =?UTF-8?B?' . base64_encode(setting('site_name', true, 'İnci Laboratoriyaları')) . '?= <noreply@' . $host . '>',
            'Content-Type: text/plain; charset=UTF-8',
            'MIME-Version: 1.0',
        ];
        if ($old['email'] && filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: ' . $old['email'];
        }
        @mail($to, '=?UTF-8?B?' . base64_encode('Yeni müraciət: ' . ($old['subject'] ?: $old['name'])) . '?=', $body, implode("\r\n", $headers));
    }
    return ['ok' => true, 'error' => '', 'old' => []];
}

function site_page_or_legacy(string $slug): void
{
    $l = lang();
    $page = DB::row("SELECT * FROM pages WHERE status = 1 AND slug_$l = ? LIMIT 1", [$slug]);
    if ($page) {
        site_page($page);
        return;
    }
    // Başqa dilin slug-u
    foreach (array_keys(LANGS) as $other) {
        $page = DB::row("SELECT * FROM pages WHERE status = 1 AND slug_$other = ? LIMIT 1", [$slug]);
        if ($page) redirect(page_url($page), 301);
    }
    // Köhnə URL-lər; Azərbaycan hərfli slug-lar da normallaşdırılır
    $norm = slugify($slug);
    $legacy = LEGACY_REDIRECTS[$slug] ?? (LEGACY_REDIRECTS[$norm] ?? null);
    if ($legacy) {
        legacy_go($legacy);
    }
    $post = DB::row('SELECT * FROM posts WHERE status = 1 AND (slug_az = ? OR slug_en = ? OR slug_ru = ? OR slug_az = ?) LIMIT 1', [$slug, $slug, $slug, $norm]);
    if ($post) redirect(item_url('blog', $post, trim((string)$post['title_' . $l]) !== '' ? $l : DEFAULT_LANG), 301);
    foreach (['services'] as $tbl) {
        $r = DB::row("SELECT * FROM $tbl WHERE status = 1 AND (slug_az = ? OR slug_en = ? OR slug_ru = ? OR slug_az = ?) LIMIT 1", [$slug, $slug, $slug, $norm]);
        if ($r) redirect(item_url($tbl, $r), 301);
    }
    site_404();
}

function site_legacy_multi(array $seg): void
{
    $joined = implode('/', $seg);
    if (isset(LEGACY_REDIRECTS[$joined])) {
        legacy_go(LEGACY_REDIRECTS[$joined]);
    }
    // /category/x/... və ya /tag/... köhnə arxivlər
    if (in_array($seg[0], ['category', 'tag', 'author'], true)) {
        redirect(url('blog'), 301);
    }
    site_404();
}

function legacy_go(string $target): void
{
    foreach (['post:' => ['posts', 'blog'], 'service:' => ['services', 'services']] as $pfx => [$tbl, $route]) {
        if (strpos($target, $pfx) === 0) {
            $r = DB::row("SELECT * FROM $tbl WHERE slug_az = ? LIMIT 1", [substr($target, strlen($pfx))]);
            redirect($r ? item_url($route, $r, $tbl === 'posts' ? DEFAULT_LANG : null) : url($route), 301);
        }
    }
    if (strpos($target, 'page:') === 0) {
        $p = DB::row('SELECT * FROM pages WHERE slug_az = ? LIMIT 1', [substr($target, 5)]);
        redirect($p ? page_url($p) : url('home'), 301);
    }
    redirect(url($target), 301);
}

function site_page(array $page): void
{
    render('page', ['page' => $page], [
        'title' => page_title(tr($page, 'meta_title') ?: tr($page, 'title')),
        'desc' => tr($page, 'meta_desc') ?: (tr($page, 'excerpt') ?: str_limit(tr($page, 'content'))),
        'image' => $page['image'],
        'alt' => array_combine(array_keys(LANGS), array_map(fn($l) => page_url($page, $l), array_keys(LANGS))),
        'body_class' => 'page-page tpl-' . ($page['template'] ?: 'default'),
    ]);
}

function site_404(): void
{
    http_response_code(404);
    render('404', [], ['title' => page_title(t('not_found_title')), 'noindex' => true, 'alt' => alt_route('home')]);
}

/* ---------- Sitemap / robots ---------- */

function site_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $urls = [];
    $add = function (array $alts, ?string $mod = null) use (&$urls) {
        $urls[] = [$alts, $mod];
    };
    $add(alt_route('home'));
    foreach (['services', 'tests', 'blog', 'team', 'branches', 'gallery', 'faq', 'contact', 'appointment'] as $r) {
        $add(alt_route($r));
    }
    foreach (DB::all('SELECT * FROM pages WHERE status = 1') as $p) {
        $add(array_combine(array_keys(LANGS), array_map(fn($l) => page_url($p, $l), array_keys(LANGS))), $p['updated_at']);
    }
    foreach (['services'] as $t) {
        foreach (DB::all("SELECT * FROM $t WHERE status = 1") as $r) {
            $add(alt_item($t, $r), $r['updated_at']);
        }
    }
    foreach (DB::all('SELECT * FROM categories ORDER BY sort, id') as $c) {
        $add(array_combine(array_keys(LANGS), array_map(fn($l) => cat_url($c, $l), array_keys(LANGS))));
    }
    foreach (array_keys(GALLERY_ALBUMS) as $al) {
        $add(array_combine(array_keys(LANGS), array_map(fn($l) => gallery_url($al, $l), array_keys(LANGS))));
    }
    require_once ROOT . '/app/catalog.php';
    $cd = catalog_data();
    foreach ($cd['items'] as $it) {
        if (isset($cd['canon'][$it['slug']])) continue; // təkrar yazılışlar sitemap-a düşmür
        $add(array_combine(array_keys(LANGS), array_map(fn($l) => url('tests', $it['slug'], $l), array_keys(LANGS))), $cd['synced_at']);
    }
    $now = date('Y-m-d H:i:s');
    foreach (DB::all("SELECT * FROM posts WHERE status = 1 AND (published_at IS NULL OR published_at <= ?)", [$now]) as $r) {
        $alts = [];
        foreach (LANGS as $l => $_) {
            if (trim((string)$r['title_' . $l]) !== '') $alts[$l] = item_url('blog', $r, $l);
        }
        if ($alts) $add($alts, $r['updated_at'] ?: $r['published_at']);
    }
    $abs = fn($u) => site_url(ltrim(substr($u, strlen(base_path())), '/'));
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($urls as [$alts, $mod]) {
        foreach ($alts as $l => $u) {
            echo '<url><loc>' . e($abs($u)) . '</loc>';
            if ($mod) echo '<lastmod>' . date('Y-m-d', strtotime($mod)) . '</lastmod>';
            if (count($alts) > 1) {
                foreach ($alts as $l2 => $u2) {
                    echo '<xhtml:link rel="alternate" hreflang="' . $l2 . '" href="' . e($abs($u2)) . '"/>';
                }
            }
            echo "</url>\n";
        }
    }
    echo '</urlset>';
}

function site_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /admin/\nDisallow: /install/\nDisallow: /app/\n";
    foreach (ROUTE_SEGMENTS as $l => $segs) {
        $s = array_search('search', $segs, true);
        echo 'Disallow: ' . base_path() . lang_prefix($l) . '/' . $s . "\n";
    }
    echo "\nSitemap: " . site_url('sitemap.xml') . "\n";
}
