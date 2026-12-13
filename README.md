# İnci Laboratoriyaları: sayt + admin panel (PHP)

Üçdilli sayt (AZ / EN / RU): `incilab.az/`, `incilab.az/en/`, `incilab.az/ru/`.
Mühərrik Arbitro saytı ilə eynidir; bütün məzmun admin paneldən idarə olunur.

## Shared hostingdə quraşdırma
1. Hostinq panelində MySQL bazası və istifadəçi yaradın.
2. Qovluğun bütün məzmununu (gizli `.htaccess` faylları daxil) `public_html`-ə yükləyin.
3. `https://incilab.az/install/` açın, baza və admin məlumatlarını daxil edib "Quraşdır" düyməsini basın.
4. Quraşdırmadan sonra serverdən `install/` qovluğunu silin.
5. Admin panel: `https://incilab.az/admin/`
6. SSL aktivdirsə, `.htaccess`-də HTTPS yönləndirmə sətirlərinin şərhini götürün.

Tələblər: PHP 7.4+ (8.x tövsiyə), PDO MySQL (və ya SQLite), mbstring, fileinfo, Apache mod_rewrite.

## Admin paneldən idarə olunanlar
Manşet slayderi, sürətli keçidlər, üstünlüklər, səhifələr, xidmət sahələri, check-up paketləri, filiallar,
xəbərlər (kateqoriyalar), komandamız (həkimlər), qalereya, tərəfdaşlar, rəylər, FAQ, menyu (alt menyularla),
parametrlər (əlaqə, onlayn xidmət linkləri, sosial şəbəkələr, ana səhifə blokları, statistika, SEO),
interfeys tərcümələri, müraciətlər və randevular (CSV ixracı), media kitabxanası, istifadəçilər.

## Struktur
- `index.php`: router, `app/`: nüvə, `templates/`: dizayn, `assets/`: CSS/JS/loqo
- `admin/`: admin panel, `install/`: quraşdırma və ilkin məzmun (`seed.json`)
- İlkin məzmunu yeniləmək: `python3 install/make_seed.py` (`seed_i18n.py`, `seed_posts.py` faylları əsasında)
- Köhnə statik URL-lər (`xeberler.html`, `en/index.html` və s.) yeni səhifələrə 301 ilə yönləndirilir.
- Analiz axtarışının qəbul sınağı: `php app/catalog_check.php` (TSH, TTQ/ТТГ, ferritin, hs-CRP, diakritikasız yazılışlar və s.).
