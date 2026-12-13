<?php
/**
 * Ümumi köməkçi funksiyalar (sayt və admin panel üçün).
 */
defined('ROOT') || exit;

/* ---------- Konfiqurasiya / vəziyyət ---------- */

function cfg(string $key, $default = null)
{
    return $GLOBALS['CONFIG'][$key] ?? $default;
}

function lang(?string $set = null): string
{
    static $lang = DEFAULT_LANG;
    if ($set !== null && isset(LANGS[$set])) {
        $lang = $set;
    }
    return $lang;
}

function entities(): array
{
    static $e = null;
    return $e ??= require ROOT . '/app/entities.php';
}

/** Saytın kök URL yolu, məs. "" və ya "/incilab" (alt qovluqda quraşdırıldıqda) */
function base_path(): string
{
    static $b = null;
    if ($b === null) {
        $b = rtrim((string)cfg('base_path', ''), '/');
    }
    return $b;
}

function site_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
    $host = cfg('site_host') ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host . base_path() . '/' . ltrim($path, '/');
}

/* ---------- Escape / mətn ---------- */

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function str_limit(string $s, int $len = 160): string
{
    $s = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($s) <= $len) return $s;
    $cut = mb_substr($s, 0, $len);
    $sp = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $sp ?: $len), ' ,.;:-') . '…';
}

/** Böyük hərf: Azərbaycan dilində i → İ, ı → I qaydası ilə (brauzerdən asılı olmadan) */
function up(string $s, ?string $lang = null): string
{
    $lang = $lang ?? lang();
    if ($lang === 'az') {
        $s = strtr($s, ['i' => 'İ', 'ı' => 'I']);
    }
    return mb_strtoupper($s, 'UTF-8');
}

function lines_to_array(?string $s): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$s)), 'strlen'));
}

function slugify(string $s): string
{
    $map = [
        'ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ç' => 'c', 'Ç' => 'c',
        'ğ' => 'g', 'Ğ' => 'g', 'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u',
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z',
        'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
        'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];
    $s = mb_strtolower(strtr($s, $map), 'UTF-8');
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim(substr($s, 0, 120), '-');
}

/** i18n sahəni cari dildə qaytarır; boşdursa $fallback=true olduqda az dilinə düşür */
function tr(array $row, string $field, bool $fallback = true, ?string $lang = null): string
{
    $lang = $lang ?? lang();
    $v = (string)($row[$field . '_' . $lang] ?? '');
    if ($v === '' && $fallback && $lang !== DEFAULT_LANG) {
        $v = (string)($row[$field . '_' . DEFAULT_LANG] ?? '');
    }
    return $v;
}

/* ---------- Tərcümələr / parametrlər ---------- */

function t(string $key): string
{
    static $defaults = null, $db = null;
    if ($defaults === null) {
        $defaults = require ROOT . '/app/strings.php';
        $db = [];
        try {
            foreach (DB::all('SELECT * FROM translations') as $r) {
                $db[$r['k']] = $r;
            }
        } catch (Throwable $e) {
        }
    }
    $l = lang();
    if (!empty($db[$key][$l])) return $db[$key][$l];
    return $defaults[$key][$l] ?? $defaults[$key][DEFAULT_LANG] ?? $key;
}

function settings_all(): array
{
    static $s = null;
    if ($s === null) {
        $s = [];
        try {
            foreach (DB::all('SELECT k, v FROM settings') as $r) {
                $s[$r['k']] = $r['v'];
            }
        } catch (Throwable $e) {
        }
    }
    return $s;
}

/** setting('phone') və ya i18n üçün setting('address', true) */
function setting(string $key, bool $i18n = false, string $default = ''): string
{
    $s = settings_all();
    if ($i18n) {
        $v = $s[$key . '_' . lang()] ?? '';
        if ($v === '') $v = $s[$key . '_' . DEFAULT_LANG] ?? '';
        return $v !== '' ? $v : $default;
    }
    return ($s[$key] ?? '') !== '' ? $s[$key] : $default;
}

/* ---------- URL-lər ---------- */

function lang_prefix(?string $lang = null): string
{
    $lang = $lang ?? lang();
    return $lang === DEFAULT_LANG ? '' : '/' . $lang;
}

/** Bölmə URL-i: url('services'), url('blog', 'slug'), url('home', null, 'en') */
function url(string $route = 'home', ?string $slug = null, ?string $lang = null, array $query = []): string
{
    $lang = $lang ?? lang();
    $p = base_path() . lang_prefix($lang);
    if ($route !== 'home') {
        $seg = array_search($route, ROUTE_SEGMENTS[$lang], true);
        $p .= '/' . ($seg !== false ? $seg : $route);
        if ($slug !== null && $slug !== '') {
            $p .= '/' . rawurlencode($slug);
        }
    }
    $p = $p === '' ? '/' : ($route === 'home' ? $p . '/' : $p);
    return $query ? $p . '?' . http_build_query($query) : $p;
}

function page_url(array $page, ?string $lang = null): string
{
    $lang = $lang ?? lang();
    $slug = $page['slug_' . $lang] ?: $page['slug_' . DEFAULT_LANG];
    return base_path() . lang_prefix($lang) . '/' . rawurlencode($slug);
}

function item_url(string $route, array $row, ?string $lang = null): string
{
    $lang = $lang ?? lang();
    $slug = $row['slug_' . $lang] ?: ($row['slug_' . DEFAULT_LANG] ?? '');
    return url($route, $slug, $lang);
}

function asset(string $path): string
{
    $file = ROOT . '/assets/' . $path;
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return base_path() . '/assets/' . $path . $v;
}

/** Yüklənmiş fayl yolu (bazada "uploads/2025/10/x.jpg" kimi saxlanılır) */
function media_url(?string $path): string
{
    if (!$path) return '';
    if (preg_match('#^(https?:)?//#', $path)) return $path;
    return base_path() . '/' . ltrim($path, '/');
}

/** Şəkil ünvanı: yanında eyni adlı, daha kiçik .webp varsa onu verir (yüklənən faylın özü dəyişmir). */
function img_src(?string $path): string
{
    if (!$path || preg_match('#^(https?:)?//#', $path) || !preg_match('#\.(jpe?g|png)$#i', $path)) return media_url($path);
    $webp = preg_replace('#\.(jpe?g|png)$#i', '.webp', $path);
    $f = ROOT . '/' . ltrim($webp, '/');
    return is_file($f) ? media_url($webp) : media_url($path);
}

/**
 * Yüklənən JPG/PNG üçün yanında .webp və .avif nüsxəsi (yalnız orijinaldan kiçik olarsa saxlanır).
 * Serverdə GD (imagewebp/imageavif) yoxdursa heç nə etmir, sayt orijinalı göstərir.
 */
function image_variants(string $rel): void
{
    if (!preg_match('#\.(jpe?g|png)$#i', $rel) || !function_exists('imagecreatefromstring')) return;
    $src = ROOT . '/' . $rel;
    $im = @imagecreatefromstring((string)file_get_contents($src));
    if (!$im) return;
    imagepalettetotruecolor($im);
    imagealphablending($im, true);
    imagesavealpha($im, true);
    foreach (['webp' => 'imagewebp', 'avif' => 'imageavif'] as $ext => $fn) {
        if (!function_exists($fn)) continue;
        $out = preg_replace('#\.(jpe?g|png)$#i', '.' . $ext, $src);
        if (!@$fn($im, $out, $ext === 'webp' ? 80 : 50)) continue;
        clearstatcache();
        if (!is_file($out) || filesize($out) >= filesize($src)) @unlink($out); else @chmod($out, 0644);
    }
    imagedestroy($im);
}

/** AVIF nüsxəsi varsa onun ünvanı (yoxdursa boş): <picture> içində istifadə üçün */
function img_avif(?string $path): string
{
    if (!$path || !preg_match('#\.(jpe?g|png)$#i', $path)) return '';
    $avif = preg_replace('#\.(jpe?g|png)$#i', '.avif', $path);
    return is_file(ROOT . '/' . ltrim($avif, '/')) ? media_url($avif) : '';
}

/** width və height atributları: brauzer yeri əvvəlcədən ayırır, şəkil yüklənəndə səhifə sürüşmür (CLS). */
function img_wh(?string $path): string
{
    static $cache = [];
    if (!$path || preg_match('#^(https?:)?//#', $path)) return '';
    if (!isset($cache[$path])) {
        $f = ROOT . '/' . ltrim($path, '/');
        $d = is_file($f) ? @getimagesize($f) : false;
        $cache[$path] = $d ? ' width="' . (int)$d[0] . '" height="' . (int)$d[1] . '"' : '';
    }
    return $cache[$path];
}

/**
 * Menyu linkini həll edir: "@services", "@page:3", "@service:2", "@post:5" və ya tam URL.
 */
function resolve_link(?string $link, ?string $lang = null): string
{
    $lang = $lang ?? lang();
    $link = trim((string)$link);
    if ($link === '') return '#';
    if ($link[0] !== '@') {
        return $link;
    }
    $ref = substr($link, 1);
    $hash = '';
    if (($hp = strpos($ref, '#')) !== false) {
        $hash = substr($ref, $hp);
        $ref = substr($ref, 0, $hp);
    }
    if (strpos($ref, ':') !== false) {
        [$type, $id] = explode(':', $ref, 2);
        if ($type === 'cat') {
            $c = DB::row('SELECT * FROM categories WHERE id = ?', [(int)$id]);
            if (!$c) return url('blog', null, $lang);
            return url('blog', null, $lang) . '/' . CAT_SEGMENT[$lang] . '/' . rawurlencode($c['slug_' . $lang] ?: $c['slug_az']) . $hash;
        }
        $map = ['page' => 'pages', 'service' => 'services', 'post' => 'posts'];
        if (!isset($map[$type])) return '#';
        $row = DB::row('SELECT * FROM ' . $map[$type] . ' WHERE id = ?', [(int)$id]);
        if (!$row) return '#';
        if ($type === 'page') return page_url($row, $lang) . $hash;
        return item_url($type === 'post' ? 'blog' : $type . 's', $row, $lang) . $hash;
    }
    if (isset(EXTERNAL_LINKS[$ref])) {
        return setting(EXTERNAL_LINKS[$ref]) ?: '#';
    }
    if ($ref === 'catalog') {
        return url('tests', null, $lang);
    }
    if ($ref === 'appointment') {
        return setting('booking_url') ?: url('appointment', null, $lang);
    }
    return url($ref, null, $lang);
}

/** Admin paneldə link seçimi üçün mövcud daxili linklər */
function link_choices(): array
{
    $out = [
        '@home' => 'Ana səhifə', '@services' => 'Xidmət sahələri (siyahı)',
        '@blog' => 'Xəbərlər', '@team' => 'Mütəxəssislərimiz', '@branches' => 'Filiallar', '@gallery' => 'Qalereya',
        '@partners' => 'Tərəfdaşlar', '@faq' => 'Suallar', '@contact' => 'Əlaqə', '@appointment' => 'Randevu forması',
        '@results' => 'Onlayn nəticə (parametrlərdəki link)', '@results_org' => 'Təşkilatlar üçün nəticə (parametrlərdəki link)',
        '@tests' => 'Analiz axtarışı (saytda)', '@catalog' => 'Tam test kataloqu (saytda)', '@bulletin' => 'E-bülleten (parametrlərdəki link)',
    ];
    foreach (DB::all('SELECT id, name_az FROM categories ORDER BY sort, id') as $c) {
        $out['@cat:' . $c['id']] = 'Xəbər kateqoriyası: ' . $c['name_az'];
    }
    foreach (['pages' => ['page', 'Səhifə'], 'services' => ['service', 'Xidmət']] as $t => [$k, $lbl]) {
        foreach (DB::all("SELECT id, title_az FROM $t ORDER BY sort, id") as $r) {
            $out['@' . $k . ':' . $r['id']] = $lbl . ': ' . $r['title_az'];
        }
    }
    return $out;
}

/** Parametrlərdə saxlanılan xarici xidmət linkləri (@results, @tests və s.) */
const EXTERNAL_LINKS = ['results' => 'results_url', 'results_org' => 'results_org_url', 'bulletin' => 'bulletin_url'];

/** Randevu linki: xarici sistem varsa ora, yoxdursa saytdakı forma */
function booking_url(): string
{
    return setting('booking_url') ?: url('appointment');
}

function is_external(string $href): bool
{
    return (bool)preg_match('#^https?://#i', $href) && strpos($href, (string)($_SERVER['HTTP_HOST'] ?? '#')) === false;
}

function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+*#]/', '', $phone);
}

/* ---------- HTTP ---------- */

function redirect(string $to, int $code = 302): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($t) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $t);
}

function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['_flash'][] = [$type, $msg];
        return null;
    }
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

/* ---------- Tarix ---------- */

function format_date(?string $d, ?string $lang = null): string
{
    if (!$d) return '';
    $ts = strtotime($d);
    if (!$ts) return '';
    $lang = $lang ?? lang();
    $months = [
        'az' => ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avqust', 'sentyabr', 'oktyabr', 'noyabr', 'dekabr'],
        'en' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        'ru' => ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'],
    ];
    $m = $months[$lang][(int)date('n', $ts) - 1];
    return $lang === 'en' ? $m . ' ' . date('j, Y', $ts) : date('j', $ts) . ' ' . $m . ' ' . date('Y', $ts);
}

function reading_time(string $html): int
{
    $words = count(preg_split('/\s+/u', trim(strip_tags($html))) ?: []);
    // Azərbaycan və rus dillərində söz uzun olur: dəqiqədə ~150 söz, yuxarı yuvarlaqlaşdırılır
    return max(1, (int)ceil($words / 150));
}

/* ---------- Video ---------- */

function youtube_id(?string $url): string
{
    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', (string)$url, $m)) {
        return $m[1];
    }
    return '';
}

/* ---------- Fayl yükləmə ---------- */

const UPLOAD_TYPES = [
    'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'gif' => ['image/gif'],
    'webp' => ['image/webp'], 'svg' => ['image/svg+xml', 'text/xml', 'text/plain', 'application/xml'],
    'ico' => ['image/x-icon', 'image/vnd.microsoft.icon'],
    'pdf' => ['application/pdf'], 'doc' => ['application/msword', 'application/octet-stream'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'mp4' => ['video/mp4'],
];

/**
 * $_FILES elementini yoxlayıb uploads/YYYY/MM/ qovluğuna saxlayır.
 * @return string nisbi yol (uploads/2026/11/fayl.jpg)
 * @throws RuntimeException
 */
function handle_upload(array $file, bool $imagesOnly = false): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Fayl yüklənmədi (kod ' . ($file['error'] ?? '?') . ').');
    }
    $max = (int)cfg('upload_max_mb', 20) * 1024 * 1024;
    if ($file['size'] > $max) {
        throw new RuntimeException('Fayl çox böyükdür.');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $images = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'];
    if (!isset(UPLOAD_TYPES[$ext]) || ($imagesOnly && !in_array($ext, $images, true))) {
        throw new RuntimeException('Bu fayl növünə icazə verilmir: .' . $ext);
    }
    $mime = function_exists('finfo_open') ? (finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']) ?: '') : '';
    if ($mime !== '' && !in_array($mime, UPLOAD_TYPES[$ext], true)) {
        throw new RuntimeException('Faylın məzmunu uzantısına uyğun deyil.');
    }
    if ($ext === 'svg') {
        $svg = (string)file_get_contents($file['tmp_name']);
        if (preg_match('/<script|on\w+\s*=|javascript:/i', $svg)) {
            throw new RuntimeException('SVG faylında icazəsiz kod var.');
        }
    }
    $dir = 'uploads/' . date('Y/m');
    if (!is_dir(ROOT . '/' . $dir) && !mkdir(ROOT . '/' . $dir, 0755, true)) {
        throw new RuntimeException('Qovluq yaradıla bilmədi: ' . $dir);
    }
    $base = slugify(pathinfo($file['name'], PATHINFO_FILENAME)) ?: 'file';
    $name = $base . '.' . $ext;
    $i = 1;
    while (file_exists(ROOT . '/' . $dir . '/' . $name)) {
        $name = $base . '-' . $i++ . '.' . $ext;
    }
    if (!move_uploaded_file($file['tmp_name'], ROOT . '/' . $dir . '/' . $name)) {
        throw new RuntimeException('Fayl saxlanıla bilmədi.');
    }
    @chmod(ROOT . '/' . $dir . '/' . $name, 0644);
    $rel = $dir . '/' . $name;
    image_variants($rel);
    try {
        DB::insert('media', ['path' => $rel, 'name' => mb_substr($file['name'], 0, 290), 'mime' => $mime ?: $ext, 'size' => (int)$file['size'], 'created_at' => DB::now()]);
    } catch (Throwable $e) {
    }
    return $rel;
}

/* ---------- HTML təmizləmə (redaktordan gələn məzmun) ---------- */

function clean_html(string $html): string
{
    // Adminlər etibarlı istifadəçilərdir, lakin təhlükəli teqləri yenə də təmizləyirik.
    $html = preg_replace('#<(script|style|object|embed|form|input|button|meta|link)\b[^>]*>.*?</\1>#is', '', $html);
    $html = preg_replace('#<(script|object|embed|meta|link|input)\b[^>]*/?>#is', '', $html);
    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);
    // iframe yalnız YouTube / Google Maps üçün
    $html = preg_replace_callback('#<iframe\b[^>]*src=["\']([^"\']+)["\'][^>]*>.*?</iframe>#is', function ($m) {
        return preg_match('#^https://(www\.)?(youtube\.com|youtube-nocookie\.com|google\.com/maps|maps\.google\.com)/#', $m[1]) ? $m[0] : '';
    }, $html);
    return trim($html);
}

/** Məqalədə h2/h3 başlıqlarına id əlavə edib mündəricat qaytarır */
function build_toc(string &$html): array
{
    $toc = [];
    $used = [];
    $html = preg_replace_callback('#<(h[23])([^>]*)>(.*?)</\1>#is', function ($m) use (&$toc, &$used) {
        $text = trim(html_entity_decode(strip_tags($m[3]), ENT_QUOTES, 'UTF-8'));
        if ($text === '') return $m[0];
        $id = slugify($text) ?: 'b';
        $base = $id;
        $i = 2;
        while (isset($used[$id])) $id = $base . '-' . $i++;
        $used[$id] = true;
        $toc[] = ['level' => strtolower($m[1]), 'id' => $id, 'text' => $text];
        $attrs = preg_replace('/\sid=("[^"]*"|\'[^\']*\')/i', '', $m[2]);
        return '<' . $m[1] . $attrs . ' id="' . $id . '">' . $m[3] . '</' . $m[1] . '>';
    }, $html);
    return $toc;
}
