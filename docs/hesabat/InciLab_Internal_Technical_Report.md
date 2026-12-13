# İnciLab: daxili texniki hesabat (Sentri)

Tarix: 13.12.2026 | Repo: `/home/dev/incilab` (budaq `main`) | Ön baxış: `/home/dev/incilab-preview` (http://127.0.0.1:8475, statik nüsxə `preview` budağında)

Müştəri faylı: `/home/dev/arf/İnciLab saytının müştəri tərəfindən.txt` (08-16-cı bəndlər, 5 status, 2 hesabat). Tələb siyahısı və statuslar: `docs/hesabat/telebler.json`; klinikadan gözlənilənlər: `docs/hesabat/klinika.json`. Müştəri hesabatı: `docs/hesabat/InciLab_Yekun_Icra_Hesabati.docx`.

## 1. Checkpoint və geri qaytarma

| Nə | Harada |
|---|---|
| Git checkpoint (bu mərhələdən əvvəl) | tag `checkpoint-yekun-icra-oncesi` → `b2186a01` |
| Ön baxış bazasının nüsxəsi | `/home/dev/incilab-preview/site-backup-20261213.sqlite` |
| Bu mərhələnin commit-ləri | `dbf0e176` (əlçatanlıq və sürət), `__COMMIT__` (kataloq, formalar, AVIF, testlər, hesabatlar) |

Rollback:

```sh
git revert --no-edit dbf0e176..HEAD          # və ya: git reset --hard checkpoint-yekun-icra-oncesi (push edilməyibsə)
cp /home/dev/incilab-preview/site-backup-20261213.sqlite /home/dev/incilab-preview/site/app/data/site.sqlite
/home/dev/incilab-preview/build.sh push "Ön baxış: geri qaytarıldı"
```

Bu mərhələdə baza sxemi dəyişməyib (yeni sütun, yeni parametr yoxdur); geri qaytarmada miqrasiya lazım deyil.

## 2. Dəyişdirilmiş fayllar və komponentlər

| Fayl | Dəyişiklik |
|---|---|
| `assets/css/site.css` | Header `backdrop-filter` çıxarıldı (düz ağ fon); metrik ehtiyat şriftlər (`Inter Fallback`, `Manrope Fallback`) silindi; `.tcat__group` üçün `content-visibility: auto` və `contain-intrinsic-size` (`--n` test sayı); banner nöqtələri 24x24 toxunma sahəsi (`::before` ilə görünən nöqtə); `.aside__title`; mətn içi keçidlərin alt xətti; axtarış sahələrinin fokus göstəricisi; mobil menyu `visibility 0s` açılış keçidi; `.hero__slide picture { display: contents }` |
| `assets/js/site.js` | Reveal: `getBoundingClientRect` əvəzinə IntersectionObserver-in ilk cavabı (məcburi layout yoxdur); mobil menyu açılanda fokus ilk keçidə, Esc bağlayır və fokusu düyməyə qaytarır |
| `templates/layout.php` | Topbar `role="region"` + `aria-label`; WhatsApp düyməsi `<aside aria-label="WhatsApp">` içində; AVIF varsa banner preload `type="image/avif"` |
| `templates/home.php` | Banner `<picture>` + AVIF `<source>` |
| `templates/{service,page,post,test}.php`, `partials/aside-contact.php` | Yan blok başlıqları `h3` → `h2.aside__title` (başlıq ardıcıllığı) |
| `templates/blog.php` | Siyahıdan əvvəl gizli `h2` (ekran oxuyucu üçün) |
| `templates/tests.php` | `.tcat__group` üzərində `--n` |
| `templates/test.php` | "Həkim üçün" hissəsindəki alternativ adlara təkrar qeydlərin adları əlavə edildi |
| `templates/partials/contact-form.php`, `templates/page.php` | Həkimlər və şirkətlər səhifəsində "Müraciətin növü" seçimi (`$formTopics`) və "Təşkilat" sahəsi (`org_name`) |
| `app/catalog.php` | `catalog_duplicates()`, `catalog_aliases()`; axtarışda təkrarların yığılması; söz sırası və yiyəlik şəkilçisi ("D vitamini" = "Vitamin D3") |
| `app/site.php` | Təkrar analiz kartında `canonical` əsas qeydə; sitemap-dan təkrarlar çıxarıldı; `org_name` mesajın əvvəlinə yazılır |
| `app/helpers.php` | `image_variants()` (yükləmədə GD ilə WebP/AVIF), `img_avif()` |
| `app/strings.php` | `topbar_label`, `blog_list`, `form_org`, `form_topic`, `topic_*` (AZ/EN/RU) |
| `.htaccess` | `AddType image/avif .avif` |
| `uploads/seed/**/*.avif` | 9 AVIF nüsxəsi (yalnız WebP-dən kiçik olanlar; məxfilik səbəbi ilə gizlədilmiş fotolar üçün yaradılmayıb) |
| `tests/qebul-elave.js` | Yeni: axtarış növləri, 3 forma, xidmət → kataloq, genetika zənciri, sınıq keçidlər, konsol xətaları (3 dil) |
| `docs/kataloq-tekrar-qeydler.csv` | 297 təkrar qrupunun siyahısı (növü ilə) |

## 3. Texniki izah

### 3.1 Sürət (layout yükü)

Lighthouse ana səhifədə 8,6 s əsas axın işi göstərirdi, bunun 3,7 s-i "Style & Layout" idi (cəmi 756 DOM elementi ilə). Trace ilə ayırd edildi:

1. Sticky header-də `backdrop-filter: blur(10px)`: hər kadrda kompozisiya. Çıxarıldı (CLAUDE.md qaydası da bunu tələb edir). Nəticə: bal 45 → 67.
2. `size-adjust`/`ascent-override` ilə `local('Arial')` ehtiyat şriftləri: Arial olmayan mühitdə hər layout-da şrift axtarışı; layout 633-695 ms → 93-269 ms. CLS-ə təsiri yoxdur (preload kifayət edir: 0-0,028). Silindi.
3. Reveal skripti hər `.reveal` üçün `getBoundingClientRect()` çağırırdı (məcburi sinxron layout). IntersectionObserver-in ilk cavabı ilə əvəz olundu: ilk ekrandakılar heç gizlənmir.
4. `/analizler` 3800 obyektli A-Z siyahısı: `content-visibility: auto`, test sayına görə `contain-intrinsic-size` (scrollbar sıçramır, CLS 0).

### 3.2 Kataloq təkrarları

Kənar kataloqda eyni test bir neçə ad yazılışı ilə ayrıca qeyddir ("FERRİTİN", "17-KS (17-KETOSTEROİDLER)" və "17-KETOSTEROİDLER"). Qayda: bütün `fields` eyni **və** ad nüvəsi (ad və ya mötərizədəki qısaltmanın normallaşdırılmış forması) kəsişir → bir test. Əsas qeyd: adı nüvəyə bərabər olan. Mətni eyni, nüvəsi fərqli 32 qrup (məs. "RİBOFLAVİN (VİTAMİN B12)" və "VİTAMİN B12") **birləşdirilmir**, CSV-də "yoxlanmalı" kimi qeyd olunub. Səhifələr silinmir (köhnə keçidlər işləyir), yalnız `canonical` və sitemap.

### 3.3 Axtarış

`catalog_search()` əvvəlki qaydalara əlavə: sözlər ayrıca, yiyəlik şəkilçisi atılmaqla (`vitamini` → `vitamin`, 5 hərfdən uzun sözlərdə), hər söz ad/sinonim sözünün əvvəlinə uyğun gəlirsə bal 58. Tibbi məna əlavə etmir, yalnız yazılış. Sinonimlər hələ də yalnız admin "Təsdiqlənmiş sinonimlər" siyahısından (TTQ/ТТГ təklif siyahısındadır).

### 3.4 Analitika

Dəyişiklik yoxdur (əvvəlki commit `b2186a01`): `page_location` sorğu parametrsiz, hadisələr: `search_to_catalog`, `branch_map_open`, `form_submitted`, `results_portal`, `org_portal`, `test_apply`, `web_vitals` (yalnız rəqəm). Testlə yoxlanıldı: `dataLayer`-də axtarış mətni, ad, telefon, ünvan yoxdur.

## 4. Baza və CMS

- Sxem dəyişməyib. Yeni parametr yoxdur.
- Formalardakı "Təşkilat" mesajın mətninin əvvəlinə yazılır (`messages.message`), "Müraciətin növü" `messages.subject`-dir.
- Sınaq mesajları ön baxış bazasından silinib (`name = 'Təhvil Yoxlama'`, 0 qalıb).

## 5. Test nəticələri

__TESTS__

## 6. Performans (Lighthouse 12, mobil, yavaş 4G, CPU x4; 3 qaçışın medianı)

__PERF__

Qeydlər:
- Ön baxış serveri PHP-nin daxili tək axınlı serveridir və gzip vermir; canlıda (Apache, gzip, HTTP/2) LCP daha aşağı olmalıdır. CSS 69 → 13 KB, ana səhifə HTML 59 → 10 KB gzip ilə.
- Bunlar laboratoriya ölçüləridir. Real istifadəçi 75-ci persentili üçün `web_vitals` hadisəsi GA4-ə gedir; yayımdan sonra 28 gün toplanmalıdır.
- INP: klaviatura hadisələri əsas axında 20-40 ms (trace); headless ölçüdə görünən 130-280 ms təqdimat gecikməsidir.

## 7. Əlçatanlıq

| Yoxlama | Əvvəl | İndi |
|---|---|---|
| axe-core (WCAG 2.0/2.1/2.2 A, AA + best-practice), 30 səhifə x 390 və 1366 px | `region` 60, `heading-order` 16, `target-size` 6, `link-in-text-block` 6 | 0 |
| Üfüqi sürüşmə 320/360/390/768/1024 px, 18 səhifə | yox | yox |
| Mobil menyu klaviatura ilə (Enter, Tab, Esc, fokus qayıdışı) | Tab menyudan kənara, Esc işləmir | keçir |
| Fokus göstəricisi (ilk 40 Tab) | axtarış sahəsində yox | keçir |
| WhatsApp düyməsi form düymələrini və footer keçidlərini örtmür (360x640) | keçir | keçir |
| Banner pauzası, reduced-motion, JS-siz görünüş | keçir | keçir |

Skriptlər: `scratchpad/pw/axe.js`, `scratchpad/pw/a11y.js` (repo-ya köçürülməyib; `tests/` altına salmaq istənilsə hazırdır).

## 8. Açıq məsələlər

| Məsələ | Səbəb | Məsul | Növbəti addım | Qəbul meyarı |
|---|---|---|---|---|
| TTQ, ТТГ və digər sinonimlər | Tibbi təsdiq | Laboratoriya | Admin: "Təklif olunan" → "Təsdiqlənmiş sinonimlər" | `php app/catalog_check.php`: "təsdiqdən asılı" 0 |
| Test kodu, EN/RU adlar, kateqoriya, qiymət, qəbul edən filial | Kənar kataloqda sahə yoxdur | Kataloq komandası | test.incilab.az-a sahə əlavə etmək | Sinxrondan sonra kartda kod görünür, kod ilə axtarış nəticə verir |
| test.incilab.az `lang="en"`, "RİBOFLAVİN (VİTAMİN B12)" adı | Yazma girişi yoxdur | Kataloq komandası | Düzəliş | `<html lang="az">`; ad düzəlib |
| 32 "yoxlanmalı" təkrar qrup | Tibbi qərar | Laboratoriya | CSV-də hər qrup üçün "eyni test / fərqli" | Eynidirsə kataloqda birləşdirilir |
| 3 filialın küçə/bina, xəritə nöqtəsi, saatlar | Məlumat yoxdur | Rəhbərlik | Admin: Filiallar | `tests/tehvil-yoxlama.js` "TƏSDİQ GÖZLƏYİR" 0 |
| Evdə nümunə ərazi, saat, tarif | Məlumat yoxdur | Rəhbərlik | Səhifə mətni | Səhifədə konkret şərtlər |
| Elmi yazılar (4): redaktor, istinad, tarix | Məlumat yoxdur | Tibbi redaktor | Admin: Xəbərlər | İdarə panelində "boş" siyahısı boşdur |
| Komanda: dərəcə, filial, profil | Məlumat yoxdur | HR | Admin: Mütəxəssislərimiz | Hər kartda dərəcə və filial |
| Real cihaz sınağı | Mühitdə cihaz yoxdur | Sentri QA | iPhone Safari, Android Chrome ilə `docs/TEHVIL-YOXLAMA.md` 2-ci bölmə | Ssenarilər keçir |
| Real istifadəçi Core Web Vitals | Yayımdan sonra məlumat lazımdır | Sentri + Marketinq | GA4-də `web_vitals` ölçüləri | p75 LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1 |
| Yükləmədə WebP/AVIF | Lokal PHP-də GD yoxdur | Sentri | Canlı serverdə şəkil yükləyib `.webp` yanında yarandığını yoxlamaq | Yeni şəkil WebP ilə verilir |
| Banner foto keyfiyyəti (711 px) | Daha böyük orijinal yoxdur | Marketinq | ≥1600 px foto | Böyük ekranda kəskin |

## 9. Xarici asılılıqlar

- test.incilab.az: kataloq mənbəyi, gündəlik `php app/catalog_sync.php` (cron).
- neticeler.origo.az (pasiyent), his.origo.az (təşkilat): yalnız keçid.
- GA4: ölçmə ID-si admin paneldə (`head_code`/analitika parametri).

## 10. Deployment

1. `git push origin main` (istifadəçi "push elə" deyəndən sonra).
2. `/home/dev/incilab-preview/build.sh push "Ön baxış: ..."` (statik nüsxə, `preview` budağı).
3. Canlı serverdə: fayllar yüklənir; `uploads/seed/**/*.webp|avif` daxil; `.htaccess`-də `mod_mime`, `mod_expires`, `mod_deflate` aktiv olmalıdır.
4. Cron: `php app/catalog_sync.php` gündəlik.
5. Yayımdan sonra: PageSpeed Insights (mobil) ana səhifə, `/analizler`, `/filiallar`, bir analiz kartı, `/randevu`; `node tests/tehvil-yoxlama.js` və `node tests/qebul-elave.js` (`BASE=https://...`) sınaq mesajlarını admin paneldən silməklə.
