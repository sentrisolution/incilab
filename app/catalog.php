<?php
/**
 * Analiz kataloqu: məlumatın yeganə mənbəyi test.incilab.az kataloqudur.
 * Sayt kataloqu sıfırdan yaratmır: sinxronizasiya zamanı kataloqdakı testləri oxuyub
 * app/data/catalog.json faylında saxlayır və axtarışı (ad, sinonim, qısaltma, diakritikasız yazılış,
 * kiril yazılışı) bu fayl üzərində aparır. Kataloqda dəyişiklik edildikdə admin paneldən
 * "Kataloqu yenilə" düyməsi və ya cron (php app/catalog_sync.php) ilə yenilənir.
 */
defined('ROOT') || exit;

const CATALOG_FILE = ROOT . '/app/data/catalog.json';
const CATALOG_SNAPSHOT = ROOT . '/app/catalog.snapshot.json';

/** Kataloq sahələrinin qrupları: pasiyent üçün və həkim/tərəfdaş üçün */
const CATALOG_PATIENT_FIELDS = ['Nümunə növü', 'Xəstənin hazırlanması', 'Nümunənin alınma qaydası', 'Nəticə vermə zamanı', 'Lazımi məlumatlar'];
const CATALOG_DOCTOR_FIELDS = ['İş prinsipi', 'Nümunə qabı', 'Nümunə miqdarı', 'Nümunədən imtina səbəbləri', 'Referens', 'Testin tərkibi'];

function catalog_data(): array
{
    static $data = null;
    if ($data !== null) return $data;
    $file = is_file(CATALOG_FILE) ? CATALOG_FILE : (is_file(CATALOG_SNAPSHOT) ? CATALOG_SNAPSHOT : '');
    $data = $file ? (json_decode((string)file_get_contents($file), true) ?: []) : [];
    $data += ['synced_at' => null, 'source' => '', 'items' => []];
    foreach ($data['items'] as &$it) $it = catalog_index($it);
    unset($it);
    $data['canon'] = catalog_duplicates($data['items']);
    return $data;
}

/**
 * Kənar kataloqda eyni test bir neçə ad yazılışı ilə ayrıca qeyd kimi gəlir ("FERRİTİN" və "X (FERRİTİN)").
 * Yalnız bütün mətn sahələri eyni OLAN və ad nüvəsi (ad və ya mötərizədəki qısaltma) üst-üstə düşən qeydlər
 * bir test sayılır. Mətni eyni, adı fərqli qeydlər birləşdirilmir (tibbi baxımdan fərqli ola bilər).
 * @return array<string, string> təkrar slug => əsas slug
 */
function catalog_duplicates(array $items): array
{
    $by = [];
    foreach ($items as $it) $by[md5(json_encode($it['fields']))][] = $it;
    $map = [];
    foreach ($by as $g) {
        if (count($g) < 2) continue;
        $core = array_intersect(...array_map(fn($it) => array_merge([$it['k_name']], $it['k_abbr']), $g));
        if (!$core) continue;
        $main = $g[0];
        foreach ($g as $it) if (in_array($it['k_name'], $core, true)) { $main = $it; break; }
        foreach ($g as $it) if ($it['slug'] !== $main['slug']) $map[$it['slug']] = $main['slug'];
    }
    return $map;
}

/** Eyni testin digər ad yazılışları (kartda göstərmək üçün) */
function catalog_aliases(array $it): array
{
    $cd = catalog_data();
    $main = $cd['canon'][$it['slug']] ?? $it['slug'];
    $out = [];
    foreach ($cd['items'] as $x) {
        if ($x['slug'] === $it['slug']) continue;
        if ($x['slug'] === $main || ($cd['canon'][$x['slug']] ?? null) === $main) $out[] = $x['name'];
    }
    return array_values(array_unique($out));
}

/** Axtarış açarları: ad, qısaltma, sinonim, test kodu, istifadə mətni (HTML işarələri açılmış) */
function catalog_index(array $it): array
{
    $it += ['syn' => [], 'abbr' => [], 'code' => '', 'fields' => []];
    $it['k_name'] = catalog_compact($it['name']);
    $it['k_abbr'] = array_values(array_filter(array_map('catalog_compact', $it['abbr'])));
    $it['k_syn'] = array_values(array_filter(array_map('catalog_compact', $it['syn'])));
    $it['k_code'] = catalog_compact((string)$it['code']);
    $use = '';
    foreach ($it['fields'] as [$lb, $h]) if ($lb === 'İstifadəsi') $use = html_entity_decode(strip_tags($h), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $it['k_text'] = catalog_compact(mb_substr($use, 0, 400));
    return $it;
}

/** Axtarış üçün normallaşdırma: kiçik hərf, diakritikasız, kiril latına, q=g */
function catalog_norm(string $s): string
{
    $s = str_replace(["\u{00AD}", "\u{00A0}"], ['', ' '], $s);
    $s = strtr($s, ['İ' => 'i', 'I' => 'i']);
    $s = mb_strtolower($s, 'UTF-8');
    static $map = [
        'ə' => 'e', 'ı' => 'i', 'ö' => 'o', 'ü' => 'u', 'ş' => 's', 'ç' => 'c', 'ğ' => 'g', 'q' => 'g', 'i̇' => 'i',
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'j', 'з' => 'z',
        'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
        'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'x', 'ц' => 's', 'ч' => 'c', 'ш' => 's', 'щ' => 's',
        'ъ' => '', 'ы' => 'i', 'ь' => '', 'э' => 'e', 'ю' => 'u', 'я' => 'ya',
        'α' => 'alfa', 'β' => 'beta', 'γ' => 'gamma', 'δ' => 'delta', 'κ' => 'kappa', 'λ' => 'lambda', 'μ' => 'm',
        'â' => 'a', 'é' => 'e', 'è' => 'e', 'ä' => 'a',
    ];
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/', ' ', $s);
    return trim($s);
}

function catalog_compact(string $s): string
{
    return str_replace(' ', '', catalog_norm($s));
}

/**
 * Admin paneldə əlavə sinonimlər: "TTQ, ТТГ = TSH". Axtarışda yalnız təsdiqlənmiş siyahı (test_synonyms)
 * işləyir; təklif olunanlar (test_synonyms_pending) laboratoriya təsdiqləyənə qədər işləmir.
 */
function catalog_synonyms(string $key = 'test_synonyms'): array
{
    $out = [];
    foreach (lines_to_array(setting($key)) as $line) {
        if (strpos($line, '=') === false) continue;
        [$aliases, $target] = array_map('trim', explode('=', $line, 2));
        if ($target === '') continue;
        foreach (preg_split('/[,;]+/', $aliases) as $a) {
            $a = catalog_compact($a);
            if ($a !== '') $out[$a][] = $target;
        }
    }
    return $out;
}

/** Admin paneldə siyahı ilə işarələnən testlər (kənar laboratoriya, xüsusi qəbul şərti) */
function catalog_flagged(string $key): array
{
    return array_map('catalog_compact', lines_to_array(setting($key)));
}

function catalog_item(string $slug): ?array
{
    foreach (catalog_data()['items'] as $it) {
        if ($it['slug'] === $slug) return $it;
    }
    return null;
}

/**
 * Axtarış. Sıralama: dəqiq ad / qısaltma > adın əvvəli > adda > sinonimdə > istifadə mətnində.
 * @return array<int, array> testlər (score açarı ilə)
 */
function catalog_search(string $q, int $limit = 50): array
{
    $qn = catalog_norm($q);
    $qc = str_replace(' ', '', $qn);
    if (mb_strlen($qc) < 2) return [];
    $terms = [$qc];
    $syn = catalog_synonyms();
    foreach ($syn[$qc] ?? [] as $t) $terms[] = catalog_compact($t);
    foreach (explode(' ', $qn) as $w) {
        foreach ($syn[$w] ?? [] as $t) $terms[] = catalog_compact(str_replace($w, $t, $qn));
    }
    $terms = array_values(array_unique(array_filter($terms)));
    $qw = array_values(array_filter(array_map('catalog_compact', explode(' ', $qn)), fn($w) => strlen($w) >= 2));
    // Sözlər ayrı-ayrılıqda: yiyəlik şəkilçisi atılır (vitamini > vitamin, hormonu > hormon)
    $qs = array_values(array_filter(array_map(fn($w) => strlen($w) > 5 ? preg_replace('/(ni|nu|i|u)$/', '', $w) : $w, explode(' ', $qn)), 'strlen'));
    $res = [];
    foreach (catalog_data()['items'] as $it) {
        $best = 0;
        $words = null;
        foreach ($terms as $i => $t) {
            $pen = $i === 0 ? 0 : 2; // sinonim üzrə tapılan bir az aşağı
            $score = 0;
            $short = strlen($t) <= 3; // qısa sorğu (INR, ALT) yalnız sözün əvvəlində axtarılır
            if ($short && $words === null) $words = ' ' . catalog_norm($it['name'] . ' ' . implode(' ', $it['syn']));
            if ($it['k_name'] === $t || in_array($t, $it['k_abbr'], true) || ($it['k_code'] !== '' && $it['k_code'] === $t)) $score = 100;
            elseif (strpos($it['k_name'], $t) === 0) $score = 85;
            elseif (in_array($t, $it['k_syn'], true)) $score = 80;
            elseif ($short ? strpos($words, ' ' . $t) !== false : strpos($it['k_name'], $t) !== false) $score = 70;
            elseif (!$short && strpos(implode('|', $it['k_syn']), $t) !== false) $score = 55;
            elseif (strlen($t) >= 4 && strpos($it['k_text'], $t) !== false) $score = 15;
            if ($score) $best = max($best, $score - $pen);
        }
        // Çoxsözlü sorğu: bütün sözlər adda və ya sinonimlərdə (istənilən sırada) olarsa
        if ($best < 60 && count($qw) > 1) {
            $hay = $it['k_name'] . '|' . implode('|', $it['k_syn']);
            $all = true;
            foreach ($qw as $w) { if (strpos($hay, $w) === false) { $all = false; break; } }
            if ($all) $best = 60;
        }
        // Söz sırası və Azərbaycan dilinin yiyəlik şəkilçisi: "D vitamini" = "Vitamin D3", "B12 vitamini" = "Vitamin B12".
        // Hər söz (bir hərflik də) ad və ya sinonim sözünün əvvəlinə uyğun gəlməlidir. Tibbi məna əlavə etmir, yalnız yazılış.
        if ($best < 58 && count($qs) > 1) {
            if ($words === null) $words = ' ' . catalog_norm($it['name'] . ' ' . implode(' ', $it['syn']));
            $all = true;
            foreach ($qs as $w) { if (strpos($words, ' ' . $w) === false) { $all = false; break; } }
            if ($all) $best = 58;
        }
        if ($best) $res[] = $it + ['score' => $best];
    }
    usort($res, fn($a, $b) => [$b['score'], mb_strlen($a['name'])] <=> [$a['score'], mb_strlen($b['name'])]);
    // Eyni testin təkrar yazılışları bir nəticə kimi göstərilir (ən uyğun olanı)
    $canon = catalog_data()['canon'];
    $seen = [];
    $res = array_values(array_filter($res, function ($it) use ($canon, &$seen) {
        $k = $canon[$it['slug']] ?? $it['slug'];
        if (isset($seen[$k])) return false;
        return $seen[$k] = true;
    }));
    return array_slice($res, 0, $limit);
}

/**
 * Tam kataloq: testlər Azərbaycan əlifbası sırası ilə hərflərə bölünür.
 * @return array<string, array> hərf => testlər
 */
function catalog_groups(): array
{
    $order = ['0-9', 'A', 'B', 'C', 'Ç', 'D', 'E', 'Ə', 'F', 'G', 'Ğ', 'H', 'X', 'I', 'İ', 'J', 'K', 'Q', 'L', 'M', 'N', 'O', 'Ö', 'P', 'R', 'S', 'Ş', 'T', 'U', 'Ü', 'V', 'W', 'Y', 'Z'];
    $groups = array_fill_keys($order, []);
    foreach (catalog_data()['items'] as $it) {
        $name = preg_replace('/^[^\p{L}\p{N}]+/u', '', $it['name']);
        $c = mb_substr($name, 0, 1, 'UTF-8');
        if (preg_match('/^\p{N}$/u', $c)) $c = '0-9';
        else $c = $c === 'i' ? 'İ' : mb_strtoupper($c, 'UTF-8');
        $groups[$c][] = $it;
    }
    return array_filter($groups);
}

/* ---------- Sinxronizasiya ---------- */

/** Kataloq səhifəsinin HTML hissəsindən testləri çıxarır */
function catalog_parse(string $pv): array
{
    $items = [];
    if (!preg_match_all('#card-link[^>]*>\s*(.*?)\s*</a>.*?card-body">(.*?)</div>\s*</div>\s*</div>#s', $pv, $mm, PREG_SET_ORDER)) {
        return [];
    }
    foreach ($mm as $m) {
        $name = catalog_nodash(trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $body = $m[2];
        $fields = [];
        foreach (preg_split('#(?=<p[^>]*>\s*<strong>)#', $body) as $chunk) {
            if (!preg_match('#^<p[^>]*>\s*<strong>(.*?)</strong>(.*)$#s', trim($chunk), $f)) continue;
            $label = trim(html_entity_decode(strip_tags($f[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " :\u{00A0}\t\n");
            $label = str_replace(["\u{00AD}", 'Lazimi'], ['', 'Lazımı'], $label);
            if ($label === '' || mb_strlen($label) > 40) {
                if ($fields) $fields[count($fields) - 1][1] .= $chunk;
                continue;
            }
            $label = preg_replace('/^Nümunə alınma qaydası$/u', 'Nümunənin alınma qaydası', $label);
            $label = preg_replace('/^(Test tərkibi|Test içeriği|Test işeriği)$/u', 'Testin tərkibi', $label);
            $label = preg_replace('/^Istifadəsi$/u', 'İstifadəsi', $label);
            $html = catalog_clean('<p>' . ltrim($f[2], " :\u{00A0}"));
            $fields[] = [$label, $html];
        }
        $syn = [];
        $code = '';
        foreach ($fields as [$lb, $h]) {
            if (preg_match('/^(Test kodu|Kod|Test kod)$/u', $lb)) $code = trim(html_entity_decode(strip_tags($h), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($lb === 'Sinonim') {
                foreach (preg_split('/[;,]+/', html_entity_decode(strip_tags($h), ENT_QUOTES | ENT_HTML5, 'UTF-8')) as $s) {
                    $s = catalog_nodash(trim(str_replace("\u{00AD}", '', $s), " \u{00A0}."));
                    if ($s !== '') $syn[] = $s;
                }
            }
        }
        $abbr = [];
        if (preg_match('/^([^()]+?)\s*\(([^()]+)\)\s*$/u', $name, $pm)) {
            $abbr = [trim($pm[1]), trim($pm[2])];
        }
        $items[] = ['name' => $name, 'code' => $code, 'syn' => $syn, 'abbr' => $abbr, 'fields' => array_values(array_filter($fields, fn($f) => $f[0] !== 'Sinonim'))];
    }
    return $items;
}

/** Pasiyent üçün qısa izah: "İstifadəsi" mətninin ilk cümləsi (240 simvola qədər) */
function catalog_short(string $html): string
{
    $txt = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('&shy;', '', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    if ($txt === '') return '';
    if (preg_match('/^(.{20,240}?[.!?])(\s|$)/u', $txt, $m)) return $m[1];
    return mb_strlen($txt) > 240 ? rtrim(mb_substr($txt, 0, 237)) . '...' : $txt;
}

/** Qiymət: yalnız açıqlanma təsdiqlənibsə. Əvvəl kataloqdakı "Qiymət" sahəsi, sonra admin siyahısı. */
function catalog_price(array $it): string
{
    if (setting('prices_public') !== '1') return '';
    foreach ($it['fields'] as [$lb, $h]) {
        if (preg_match('/^Qiym[əe]t/u', $lb)) return trim(html_entity_decode(strip_tags($h), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    foreach (lines_to_array(setting('test_prices')) as $line) {
        if (strpos($line, '=') === false) continue;
        [$n, $p] = array_map('trim', explode('=', $line, 2));
        if ($p !== '' && catalog_compact($n) === $it['k_name']) return $p;
    }
    return '';
}

/** Məlumat sahibi və son baxış: test üzrə sətir (test_reviews), yoxdursa ümumi. @return array{owner:string,date:string,own:bool} */
function catalog_review(array $it): array
{
    foreach (lines_to_array(setting('test_reviews')) as $line) {
        if (strpos($line, '=') === false) continue;
        [$n, $rest] = array_map('trim', explode('=', $line, 2));
        if (catalog_compact($n) !== $it['k_name']) continue;
        $p = array_map('trim', explode(';', $rest, 2));
        return ['owner' => $p[0], 'date' => $p[1] ?? '', 'own' => true];
    }
    return ['owner' => setting('catalog_owner'), 'date' => setting('catalog_reviewed'), 'own' => false];
}

/** Sorğunun kataloqdakı əsas testi (yalnız etibarlı uyğunluq: ad, qısaltma, sinonim) */
function catalog_resolve(string $q): ?array
{
    static $cache = [];
    if (!array_key_exists($q, $cache)) {
        $r = catalog_search($q, 1);
        $cache[$q] = ($r && $r[0]['score'] >= 70) ? $r[0] : null;
    }
    return $cache[$q];
}

/** Kataloq sahəsinin düz mətni */
function catalog_field(array $it, string $label): string
{
    foreach ($it['fields'] as [$lb, $h]) {
        if ($lb === $label) return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('&shy;', '', $h)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
    return '';
}

/**
 * Xidmət sahəsinin kateqoriyası: səhifənin "Əsas analizlər" siyahısındakı keçidlər (?q=...) kataloqda həll olunur.
 * Kataloqda kateqoriya sahəsi olmadığı üçün kateqoriya laboratoriyanın təsdiqlədiyi bu siyahıdır.
 * @return array<int, array{label:string, q:string, item:?array}>
 */
function service_main_tests(array $s): array
{
    $html = tr($s, 'content');
    if (!preg_match_all('#<a href="[^"]*\?q=([^"]+)">(.*?)</a>#u', $html, $mm, PREG_SET_ORDER)) return [];
    $out = [];
    foreach ($mm as $m) {
        $q = urldecode(html_entity_decode($m[1]));
        $out[] = ['label' => strip_tags($m[2]), 'q' => $q, 'item' => catalog_resolve($q)];
    }
    return $out;
}

/** Xidmət səhifəsində analiz keçidləri birbaşa test kartına aparır, yanında nümunə və hazırlıq kataloqdan göstərilir */
function service_enrich(string $html, bool $usage = false): string
{
    return preg_replace_callback('#<li><a href="([^"]*)\?q=([^"]+)">(.*?)</a></li>#u', function ($m) use ($usage) {
        $it = catalog_resolve(urldecode(html_entity_decode($m[2])));
        if (!$it) return $m[0];
        $meta = [];
        if ($usage && ($u = catalog_short(implode('', array_map(fn($f) => $f[0] === 'İstifadəsi' ? $f[1] : '', $it['fields'])))) !== '') $meta[] = '<span>' . e(t('svc_usage')) . ': ' . e($u) . '</span>';
        if ($v = catalog_field($it, 'Nümunə növü')) $meta[] = '<span>' . e(t('tf_sample')) . ': ' . e(str_limit($v, 60)) . '</span>';
        $prep = catalog_field($it, 'Xəstənin hazırlanması');
        $meta[] = '<span>' . e(t('tf_prep')) . ': ' . e($prep !== '' ? str_limit($prep, 140) : t('svc_prep_card')) . '</span>';
        return '<li><a href="' . e(url('tests', $it['slug'])) . '">' . $m[3] . '</a><small class="svc-test__meta" lang="az">' . implode('', $meta) . '</small></li>';
    }, $html);
}

/** Saytın yazı qaydası: uzun tire işlədilmir */
function catalog_nodash(string $s): string
{
    $s = preg_replace('/\s+[\x{2013}\x{2014}]\s+/u', ': ', $s);
    return str_replace(["\u{2013}", "\u{2014}"], '-', $s);
}

/** Kataloqdan gələn HTML-i təhlükəsiz teqlərə endirir */
function catalog_clean(string $html): string
{
    $html = catalog_nodash(str_replace("\u{00AD}", '', $html));
    $html = strip_tags($html, '<p><br><b><strong><i><em><sub><sup><ul><ol><li><table><thead><tbody><tr><td><th>');
    $html = preg_replace('#<(\w+)\s[^>]*>#', '<$1>', $html);
    $html = preg_replace('#<p>\s*</p>#', '', $html);
    return trim($html);
}

/** Bütün kataloqu oxuyub app/data/catalog.json faylına yazır. @return int test sayı */
function catalog_sync(?callable $log = null): int
{
    $base = rtrim(setting('tests_url', false, 'https://test.incilab.az'), '/');
    @set_time_limit(600);
    $all = [];
    for ($page = 1; $page <= 400; $page++) {
        $json = catalog_http($base . '/az/home/search?page=' . $page, ['text' => '']);
        $d = json_decode((string)$json, true);
        $pv = $d['data']['partialView'] ?? null;
        if ($pv === null) throw new RuntimeException('Kataloq cavab vermədi (səhifə ' . $page . ').');
        $items = catalog_parse($pv);
        if (!$items) break;
        array_push($all, ...$items);
        if ($log) $log($page, count($all));
        usleep(150000);
    }
    if (count($all) < 50) throw new RuntimeException('Kataloqdan çox az test gəldi (' . count($all) . '), köhnə məlumat saxlanıldı.');
    $used = [];
    foreach ($all as &$it) {
        $slug = slugify($it['name']) ?: 'test';
        $s = $slug;
        for ($n = 2; isset($used[$s]); $n++) $s = $slug . '-' . $n;
        $used[$s] = 1;
        $it['slug'] = $s;
        $it = catalog_index($it);
    }
    unset($it);
    $out = ['synced_at' => date('Y-m-d H:i:s'), 'source' => $base, 'count' => count($all), 'items' => $all];
    if (!is_dir(dirname(CATALOG_FILE))) mkdir(dirname(CATALOG_FILE), 0775, true);
    $tmp = CATALOG_FILE . '.tmp';
    file_put_contents($tmp, json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    rename($tmp, CATALOG_FILE);
    return count($all);
}

function catalog_http(string $url, array $post): string
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($post), CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 40, CURLOPT_FOLLOWLOCATION => true, CURLOPT_USERAGENT => 'incilab.az catalog sync',
        ]);
        for ($i = 0; $i < 3; $i++) {
            $r = curl_exec($ch);
            if ($r !== false && curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200) return $r;
            sleep(2);
        }
        throw new RuntimeException('Kataloqa qoşulmaq olmadı: ' . curl_error($ch));
    }
    $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 40, 'header' => "Content-Type: application/x-www-form-urlencoded\r\nUser-Agent: incilab.az catalog sync\r\n", 'content' => http_build_query($post)]]);
    $r = @file_get_contents($url, false, $ctx);
    if ($r === false) throw new RuntimeException('Kataloqa qoşulmaq olmadı.');
    return $r;
}
