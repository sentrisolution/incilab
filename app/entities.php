<?php
/**
 * Bütün idarə olunan məzmun növlərinin tərifi.
 * Bu fayl həm verilənlər bazası sxemini (installer), həm də admin paneldəki
 * siyahı/redaktə formalarını avtomatik qurur.
 *
 * Sahə tipləri: text, textarea, html, image, file, number, bool, select, slug,
 *               datetime, url, icon, link, lines, code
 * 'i18n' => true olan sahələr hər dil üçün ayrıca sütun yaradır (title_az, title_en, title_ru).
 */
defined('ROOT') || exit;

$status = ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1];
$sort = ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'];
$seoT = ['name' => 'meta_title', 'label' => 'SEO başlıq', 'type' => 'text', 'i18n' => true, 'tab' => 'seo'];
$seoD = ['name' => 'meta_desc', 'label' => 'SEO təsvir', 'type' => 'textarea', 'i18n' => true, 'tab' => 'seo'];

return [
    'slides' => [
        'label' => 'Slayder (manşet)', 'icon' => 'image', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'title', 'sort', 'status'],
        'fields' => [
            ['name' => 'kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'subtitle', 'label' => 'Alt mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'button_text', 'label' => 'Düymə mətni', 'type' => 'text', 'i18n' => true],
            ['name' => 'button_link', 'label' => 'Düymə linki', 'type' => 'link'],
            ['name' => 'image', 'label' => 'Fon şəkli (ən azı 1600px en)', 'type' => 'image'],
            $sort, $status,
        ],
    ],
    'quicklinks' => [
        'label' => 'İlk ekran düymələri', 'icon' => 'grid', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['icon', 'title', 'link', 'sort', 'status'],
        'fields' => [
            ['name' => 'icon', 'label' => 'İkon', 'type' => 'icon'],
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'text', 'label' => 'Qısa mətn', 'type' => 'text', 'i18n' => true],
            ['name' => 'link', 'label' => 'Link', 'type' => 'link', 'required' => true],
            ['name' => 'new_tab', 'label' => 'Yeni pəncərədə aç', 'type' => 'bool'],
            $sort, $status,
        ],
    ],
    'features' => [
        'label' => 'Üstünlüklər', 'icon' => 'star', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['icon', 'title', 'sort', 'status'],
        'fields' => [
            ['name' => 'icon', 'label' => 'İkon', 'type' => 'icon'],
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            $sort, $status,
        ],
    ],
    'pages' => [
        'label' => 'Səhifələr', 'icon' => 'file', 'group' => 'content',
        'order' => 'sort ASC, id ASC',
        'list' => ['title', 'template', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'i18n' => true, 'from' => 'title'],
            ['name' => 'excerpt', 'label' => 'Qısa təsvir', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'content', 'label' => 'Məzmun', 'type' => 'html', 'i18n' => true],
            ['name' => 'image', 'label' => 'Şəkil', 'type' => 'image'],
            ['name' => 'attachment', 'label' => 'Fayl (PDF və s.)', 'type' => 'file'],
            ['name' => 'template', 'label' => 'Şablon', 'type' => 'select', 'options' => ['default' => 'Standart', 'about' => 'Haqqımızda (üstünlüklər və statistika ilə)', 'home_sampling' => 'Evdə nümunə (müraciət forması ilə)', 'doctors' => 'Həkimlər və laboratoriyalar üçün (kataloq və portal ilə)', 'companies' => 'Şirkətlər üçün (korporativ müraciət forması ilə)']],
            $seoT, $seoD, $sort, $status,
        ],
    ],
    'services' => [
        'label' => 'Xidmət sahələri', 'icon' => 'flask', 'group' => 'content',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'title', 'sort', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'i18n' => true, 'from' => 'title'],
            ['name' => 'icon', 'label' => 'İkon', 'type' => 'icon'],
            ['name' => 'excerpt', 'label' => 'Qısa təsvir (kartda)', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'content', 'label' => 'Məzmun', 'type' => 'html', 'i18n' => true],
            ['name' => 'catalog_query', 'label' => 'Analiz kataloqunda axtarış sözü (məs. ferritin)', 'type' => 'text',
             'hint' => 'Xidmət səhifəsindəki "Bu sahənin analizləri" düyməsi kataloqda bu söz ilə axtarış açır.'],
            ['name' => 'image', 'label' => 'Şəkil', 'type' => 'image'],
            $seoT, $seoD, $sort, $status,
        ],
    ],
    'branches' => [
        'label' => 'Filiallar', 'icon' => 'pin', 'group' => 'content',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'name', 'city', 'sort', 'status'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ad', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'city', 'label' => 'Şəhər', 'type' => 'text', 'i18n' => true],
            ['name' => 'address', 'label' => 'Ünvan', 'type' => 'text', 'i18n' => true],
            ['name' => 'phone', 'label' => 'Telefon', 'type' => 'text'],
            ['name' => 'hours', 'label' => 'İş saatları', 'type' => 'text', 'i18n' => true],
            ['name' => 'map_query', 'label' => 'Xəritə üçün ünvan (Google Maps axtarışı)', 'type' => 'text'],
            ['name' => 'image', 'label' => 'Şəkil', 'type' => 'image'],
            ['name' => 'is_main', 'label' => 'Mərkəzi laboratoriya', 'type' => 'bool'],
            $sort, $status,
        ],
    ],
    'categories' => [
        'label' => 'Xəbər kateqoriyaları', 'icon' => 'tag', 'group' => 'blog',
        'order' => 'sort ASC, id ASC',
        'list' => ['name', 'sort'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ad', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'i18n' => true, 'from' => 'name'],
            $sort,
        ],
    ],
    'posts' => [
        'label' => 'Xəbərlər', 'icon' => 'pen', 'group' => 'blog',
        'order' => 'published_at DESC, id DESC',
        'list' => ['image', 'title', 'published_at', 'status'],
        'search' => ['title_az', 'title_en', 'title_ru'],
        'per_page' => 25,
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true, 'required' => true,
             'hint' => 'Hansı dildə başlıq boşdursa, xəbər həmin dilin saytında göstərilmir.'],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'i18n' => true, 'from' => 'title'],
            ['name' => 'category_id', 'label' => 'Kateqoriya', 'type' => 'select', 'table' => 'categories', 'display' => 'name'],
            ['name' => 'excerpt', 'label' => 'Qısa təsvir', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'content', 'label' => 'Məzmun', 'type' => 'html', 'i18n' => true],
            ['name' => 'image', 'label' => 'Əsas şəkil', 'type' => 'image'],
            ['name' => 'published_at', 'label' => 'Dərc tarixi', 'type' => 'datetime'],
            ['name' => 'medical_editor', 'label' => 'Tibbi redaktor (elmi yazılar üçün)', 'type' => 'text', 'i18n' => true],
            ['name' => 'sources', 'label' => 'İstinadlar (elmi yazılar üçün)', 'type' => 'html', 'i18n' => true, 'mini' => true],
            ['name' => 'reviewed_at', 'label' => 'Son tibbi baxış tarixi', 'type' => 'datetime'],
            $seoT, $seoD,
            ['name' => 'views', 'label' => 'Baxış sayı', 'type' => 'number', 'readonly' => true],
            ['name' => 'status', 'label' => 'Dərc olunub', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'team' => [
        'label' => 'Komandamız', 'icon' => 'users', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['photo', 'name', 'position', 'sort', 'status'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ad, soyad (məs. Dr. Leyla Məmmədova)', 'type' => 'text', 'i18n' => true, 'required' => true,
             'hint' => 'Vahid format: AZ və EN-də "Dr.", RU-da "Д-р". Elmi dərəcəni ayrıca sahəyə yazın.'],
            ['name' => 'degree', 'label' => 'Elmi dərəcə (məs. Tibb üzrə fəlsəfə doktoru)', 'type' => 'text', 'i18n' => true],
            ['name' => 'position', 'label' => 'Vəzifə / ixtisas', 'type' => 'text', 'i18n' => true],
            ['name' => 'branch', 'label' => 'Filial', 'type' => 'text', 'i18n' => true],
            ['name' => 'bio', 'label' => 'Qısa bioqrafiya', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'photo', 'label' => 'Foto (portret, 5:6)', 'type' => 'image'],
            ['name' => 'home', 'label' => 'Ana səhifədə göstər', 'type' => 'bool', 'default' => 1],
            $sort, $status,
        ],
    ],
    'gallery' => [
        'label' => 'Qalereya', 'icon' => 'camera', 'group' => 'company',
        'order' => 'sort ASC, id DESC',
        'list' => ['image', 'caption', 'album', 'sort', 'status'],
        'per_page' => 60,
        'fields' => [
            ['name' => 'image', 'label' => 'Şəkil', 'type' => 'image', 'required' => true],
            ['name' => 'caption', 'label' => 'İzah', 'type' => 'text', 'i18n' => true],
            ['name' => 'alt', 'label' => 'Alternativ mətn (şəkildə nə görünür)', 'type' => 'text', 'i18n' => true,
             'hint' => 'Nümunə etiketi, ekran və ya pasiyent məlumatı görünən fotoları yükləməyin.'],
            ['name' => 'context', 'label' => 'Əlaqəli filial, bölmə və ya tədbir', 'type' => 'text', 'i18n' => true],
            ['name' => 'album', 'label' => 'Albom', 'type' => 'select', 'options' => ['lab' => 'Laboratoriya', 'equipment' => 'Avadanlıqlar', 'events' => 'Tədbirlər']],
            ['name' => 'home', 'label' => 'Ana səhifədə göstər', 'type' => 'bool', 'default' => 1],
            $sort, $status,
        ],
    ],
    'partners' => [
        'label' => 'Tərəfdaşlar', 'icon' => 'handshake', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['logo', 'name', 'sort', 'status'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ad', 'type' => 'text'],
            ['name' => 'logo', 'label' => 'Loqo', 'type' => 'image', 'required' => true],
            ['name' => 'url', 'label' => 'Veb sayt', 'type' => 'url'],
            $sort, $status,
        ],
    ],
    'testimonials' => [
        'label' => 'Pasiyent rəyləri', 'icon' => 'quote', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['name', 'sort', 'status'],
        'fields' => [
            ['name' => 'name', 'label' => 'Ad', 'type' => 'text', 'required' => true],
            ['name' => 'role', 'label' => 'Status (məs. Pasiyent)', 'type' => 'text', 'i18n' => true],
            ['name' => 'text', 'label' => 'Rəy', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'logo', 'label' => 'Foto', 'type' => 'image'],
            $sort, $status,
        ],
    ],
    'faqs' => [
        'label' => 'Suallar (FAQ)', 'icon' => 'help', 'group' => 'company',
        'order' => 'sort ASC, id ASC',
        'list' => ['question', 'sort', 'status'],
        'fields' => [
            ['name' => 'question', 'label' => 'Sual', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'answer', 'label' => 'Cavab', 'type' => 'html', 'i18n' => true, 'mini' => true],
            $sort, $status,
        ],
    ],
    'menu_items' => [
        'label' => 'Menyu', 'icon' => 'menu', 'group' => 'site',
        'order' => 'parent_id ASC, sort ASC, id ASC',
        'list' => ['label', 'parent_id', 'link', 'sort', 'status'],
        'fields' => [
            ['name' => 'label', 'label' => 'Ad', 'type' => 'text', 'i18n' => true, 'required' => true],
            ['name' => 'link', 'label' => 'Link', 'type' => 'link', 'required' => true],
            ['name' => 'parent_id', 'label' => 'Ana menyu (alt menyu üçün)', 'type' => 'select', 'table' => 'menu_items', 'display' => 'label', 'where' => 'parent_id = 0'],
            ['name' => 'new_tab', 'label' => 'Yeni pəncərədə aç', 'type' => 'bool'],
            $sort, $status,
        ],
    ],
];
