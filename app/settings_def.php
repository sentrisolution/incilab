<?php
/**
 * Admin paneldəki "Parametrlər" bölməsinin sahələri.
 * Açar adları setting('key') funksiyası ilə oxunur; i18n sahələr key_az, key_en, key_ru kimi saxlanılır.
 */
defined('ROOT') || exit;

return [
    'general' => [
        'label' => 'Ümumi',
        'fields' => [
            ['name' => 'site_name', 'label' => 'Sayt adı', 'type' => 'text', 'i18n' => true],
            ['name' => 'tagline', 'label' => 'Şüar', 'type' => 'text', 'i18n' => true],
            ['name' => 'logo', 'label' => 'Loqo', 'type' => 'image'],
            ['name' => 'logo_light', 'label' => 'Loqo (tünd fon üçün, istəyə bağlı)', 'type' => 'image'],
            ['name' => 'favicon', 'label' => 'Favicon (kvadrat PNG)', 'type' => 'image'],
        ],
    ],
    'contact' => [
        'label' => 'Əlaqə məlumatları',
        'fields' => [
            ['name' => 'hotline', 'label' => 'Qısa nömrə (məs. *1113)', 'type' => 'text'],
            ['name' => 'phone', 'label' => 'Əsas telefon', 'type' => 'text'],
            ['name' => 'phone2', 'label' => 'Əlavə telefon', 'type' => 'text'],
            ['name' => 'whatsapp', 'label' => 'WhatsApp nömrəsi (yalnız rəqəmlər, məs. 994512294980)', 'type' => 'text'],
            ['name' => 'email', 'label' => 'E-poçt', 'type' => 'text'],
            ['name' => 'working_hours', 'label' => 'Ümumi iş saatı (bütün filiallar üçün)', 'type' => 'text', 'i18n' => true,
             'hint' => 'Saytın ünvanı və xəritə nöqtəsi Filiallar bölməsindəki "Mərkəzi laboratoriya" işarəli filialdan götürülür.'],
            ['name' => 'sample_hours', 'label' => 'Ümumi nümunə qəbul saatı', 'type' => 'text', 'i18n' => true],
            ['name' => 'holiday_hours', 'label' => 'Həftəsonu və bayram rejimi', 'type' => 'text', 'i18n' => true],
            ['name' => 'contact_recipient', 'label' => 'Müraciətlərin göndəriləcəyi e-poçt', 'type' => 'text'],
        ],
    ],
    'links' => [
        'label' => 'Onlayn xidmətlər',
        'fields' => [
            ['name' => 'results_url', 'label' => 'Onlayn nəticə (fərdi)', 'type' => 'url'],
            ['name' => 'results_org_url', 'label' => 'Onlayn nəticə (təşkilatlar üçün)', 'type' => 'url'],
            ['name' => 'booking_url', 'label' => 'Xarici E-randevu sistemi (boş qalsa saytdakı randevu forması işləyir)', 'type' => 'url'],
            ['name' => 'tests_url', 'label' => 'Test kataloqunun mənbəyi (sinxronizasiya üçün)', 'type' => 'url'],
            ['name' => 'bulletin_url', 'label' => 'E-bülleten', 'type' => 'url'],
        ],
    ],
    'catalog' => [
        'label' => 'Analiz kataloqu',
        'fields' => [
            ['name' => 'catalog_owner', 'label' => 'Kataloq məlumatlarının sahibi (məs. Keyfiyyət şöbəsi)', 'type' => 'text'],
            ['name' => 'catalog_reviewed', 'label' => 'Kataloqa son tibbi baxış tarixi (məs. 2026-12-08)', 'type' => 'text'],
            ['name' => 'test_synonyms', 'label' => 'Təsdiqlənmiş sinonimlər: saytda axtarışda işləyir (hər sətir: "TTQ, ТТГ = TSH")', 'type' => 'lines',
             'hint' => 'Yalnız laboratoriyanın təsdiqlədiyi sətirləri bura yazın. Yoxlama: php app/catalog_check.php'],
            ['name' => 'test_synonyms_pending', 'label' => 'Təklif olunan sinonimlər: təsdiq gözləyir, saytda işləmir', 'type' => 'lines',
             'hint' => 'Laboratoriya sətri təsdiqlədikdən sonra onu yuxarıdakı siyahıya köçürün.'],
            ['name' => 'tests_external', 'label' => 'Kənar laboratoriyada icra edilən testlər (hər sətir bir test adı, kataloqdakı kimi)', 'type' => 'lines'],
            ['name' => 'tests_special', 'label' => 'Xüsusi qəbul şərti olan testlər (hər sətir bir test adı)', 'type' => 'lines'],
            ['name' => 'catalog_branch_note', 'label' => 'Test kartında "Qəbul edən filial" mətni', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'catalog_tat_note', 'label' => 'Test kartında "Nəticə müddəti" mətni (kataloqda müddət yoxdursa)', 'type' => 'textarea', 'i18n' => true],
        ],
    ],
    'social' => [
        'label' => 'Sosial şəbəkələr',
        'fields' => [
            ['name' => 'facebook', 'label' => 'Facebook', 'type' => 'url'],
            ['name' => 'instagram', 'label' => 'Instagram', 'type' => 'url'],
            ['name' => 'youtube', 'label' => 'YouTube', 'type' => 'url'],
            ['name' => 'linkedin', 'label' => 'LinkedIn', 'type' => 'url'],
            ['name' => 'tiktok', 'label' => 'TikTok', 'type' => 'url'],
            ['name' => 'telegram', 'label' => 'Telegram', 'type' => 'url'],
        ],
    ],
    'home' => [
        'label' => 'Ana səhifə',
        'fields' => [
            ['name' => 'services_kicker', 'label' => 'Xidmətlər bloku: üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'services_title', 'label' => 'Xidmətlər bloku: başlıq (şüar)', 'type' => 'text', 'i18n' => true],
            ['name' => 'services_text', 'label' => 'Xidmətlər bloku: mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'about_kicker', 'label' => 'Haqqımızda bloku: üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'about_title', 'label' => 'Haqqımızda bloku: başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'about_text', 'label' => 'Haqqımızda bloku: mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'about_points', 'label' => 'Haqqımızda bloku: bəndlər (hər sətir bir bənd)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'about_image', 'label' => 'Haqqımızda bloku: şəkil', 'type' => 'image'],
            ['name' => 'about_badge_value', 'label' => 'Şəkil üzərindəki nişan: rəqəm (boş qalsa Tariximiz bölməsinin ilk ili)', 'type' => 'text'],
            ['name' => 'about_badge_label', 'label' => 'Şəkil üzərindəki nişan: yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'stat1_value', 'label' => 'Statistika 1: rəqəm', 'type' => 'text', 'hint' => 'Mənbədən avtomatik: {branches} filial sayı, {services} xidmət sahələri, {tests} kataloqdakı analiz sayı, {since} tarixçənin ilk ili. Əl ilə yazılan rəqəm yalnız İnci Laboratoriyalarına aid və təsdiqlənmiş olmalıdır.'],
            ['name' => 'stat1_label', 'label' => 'Statistika 1: yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'stat2_value', 'label' => 'Statistika 2: rəqəm', 'type' => 'text'],
            ['name' => 'stat2_label', 'label' => 'Statistika 2: yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'stat3_value', 'label' => 'Statistika 3: rəqəm', 'type' => 'text'],
            ['name' => 'stat3_label', 'label' => 'Statistika 3: yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'stat4_value', 'label' => 'Statistika 4: rəqəm', 'type' => 'text'],
            ['name' => 'stat4_label', 'label' => 'Statistika 4: yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'lab_kicker', 'label' => 'Laboratoriyamız bloku: üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'lab_title', 'label' => 'Laboratoriyamız bloku: başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'lab_text', 'label' => 'Laboratoriyamız bloku: mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'video_url', 'label' => 'Tanıtım videosu (YouTube linki)', 'type' => 'url'],
            ['name' => 'show_services', 'label' => 'Bölmə: Xidmət sahələri', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_about', 'label' => 'Bölmə: Haqqımızda + statistika', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_team', 'label' => 'Bölmə: Komandamız', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_blog', 'label' => 'Bölmə: Son yeniliklər', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_lab', 'label' => 'Bölmə: Laboratoriyamız (üstünlüklər + şəkillər)', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_testimonials', 'label' => 'Bölmə: Pasiyent rəyləri', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_partners', 'label' => 'Bölmə: Tərəfdaş loqoları', 'type' => 'bool'],
            ['name' => 'show_video', 'label' => 'Videonu göstər', 'type' => 'bool'],
        ],
    ],
    'seo' => [
        'label' => 'SEO və kodlar',
        'fields' => [
            ['name' => 'meta_title', 'label' => 'Ana səhifə SEO başlığı', 'type' => 'text', 'i18n' => true],
            ['name' => 'meta_desc', 'label' => 'Ana səhifə SEO təsviri', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'og_image', 'label' => 'Sosial paylaşım şəkli (1200x630)', 'type' => 'image'],
            ['name' => 'head_code', 'label' => '&lt;head&gt; daxilinə əlavə kod (Google Analytics, Meta Pixel və s.)', 'type' => 'code'],
            ['name' => 'body_code', 'label' => '&lt;/body&gt; öncəsi əlavə kod', 'type' => 'code'],
        ],
    ],
];
