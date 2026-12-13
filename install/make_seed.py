#!/usr/bin/env python3
"""İnci Laboratoriyaları: köhnə statik saytın məzmunundan install/seed.json yaradır.

Quraşdırma zamanı seed.json bazaya yüklənir; bundan sonra bütün məzmun admin paneldən idarə olunur.
    python3 install/make_seed.py
"""
import json
import re
import sys
from datetime import datetime
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(Path(__file__).resolve().parent))
from seed_i18n import TR  # noqa: E402
from seed_posts import POSTS  # noqa: E402
import seed_content as C  # noqa: E402

NOW = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
MISSING = []


def dash(s):
    return s.replace('\u2013', '-').replace('\u2014', '-') if isinstance(s, str) else s


def T(az, en=None, ru=None):
    """Mətni üç dildə qaytarır. Tərcümə verilməyibsə, lüğətə baxır."""
    if en is None or ru is None:
        if az in TR:
            ru = ru if ru is not None else TR[az][0]
            en = en if en is not None else TR[az][1]
        else:
            MISSING.append(az)
            en = en if en is not None else az
            ru = ru if ru is not None else az
    return {'az': dash(az), 'en': dash(en), 'ru': dash(ru)}


def slug(s):
    m = {'ə': 'e', 'ı': 'i', 'İ': 'i', 'ş': 's', 'ç': 'c', 'ğ': 'g', 'ö': 'o', 'ü': 'u',
         'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd', 'е': 'e', 'ё': 'e', 'ж': 'zh', 'з': 'z', 'и': 'i', 'й': 'y',
         'к': 'k', 'л': 'l', 'м': 'm', 'н': 'n', 'о': 'o', 'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u', 'ф': 'f',
         'х': 'kh', 'ц': 'ts', 'ч': 'ch', 'ш': 'sh', 'щ': 'sch', 'ъ': '', 'ы': 'y', 'ь': '', 'э': 'e', 'ю': 'yu', 'я': 'ya'}
    s = s.replace('İ', 'i').replace('I', 'i').lower()  # 'İ'.lower() birləşən nöqtə verir
    s = ''.join(m.get(c, c) for c in s)
    return re.sub(r'[^a-z0-9]+', '-', s).strip('-')[:120]


def i18n(row, field, val):
    for l in ('az', 'en', 'ru'):
        row[f'{field}_{l}'] = val[l]


def with_slug(row, field, val):
    i18n(row, field, val)
    for l in ('az', 'en', 'ru'):
        row[f'slug_{l}'] = slug(val[l])


TABLES = {}


def add(table, row):
    rows = TABLES.setdefault(table, [])
    row.setdefault('id', len(rows) + 1)
    row.setdefault('created_at', NOW)
    row.setdefault('updated_at', NOW)
    rows.append(row)
    return row['id']


def html_list(items):
    return '<ul>' + ''.join(f'<li>{x}</li>' for x in items) + '</ul>'


# ------------------------------------------------------------------ Səhifələr
P_ABOUT, P_VISION, P_INDIVIDUAL, P_CORPORATE, P_HOME, P_DOCTORS = 1, 2, 3, 4, 5, 6
LP = {'az': '', 'en': '/en', 'ru': '/ru'}
SEG = {'az': {'tests': 'analizler', 'branches': 'filiallar', 'appointment': 'randevu', 'contact': 'elaqe'},
       'en': {'tests': 'tests', 'branches': 'branches', 'appointment': 'appointment', 'contact': 'contact'},
       'ru': {'tests': 'analizy', 'branches': 'filialy', 'appointment': 'zapis', 'contact': 'kontakty'}}


def U(l, route):
    return '{{BASE}}' + LP[l] + '/' + SEG[l][route]

# Tarixçə: keçmiş hadisələr (cari status ayrıca "note" sahəsində, rəhbərlik təsdiqləyəndə doldurulur)
HISTORY = [
    ('2017', T('Bakıda, HB Güven Klinikasının daxilində ilk laboratoriya fəaliyyətə başladı.')),
    ('2018', T('Payızda Tovuz laboratoriyası açıldı. İlin sonunda Bakıda Mərkəzi Laboratoriya istifadəyə verildi.')),
    ('2019', T('Acıbadem Labmed laboratoriyası ilə əməkdaşlıq müqaviləsi imzalandı.',
               'A cooperation agreement was signed with Acıbadem Labmed laboratory.',
               'Подписан договор о сотрудничестве с лабораторией Acıbadem Labmed.')),
    ('2020', T('Sumqayıt laboratoriyası fəaliyyətə başladı.')),
]
for i, (y, txt) in enumerate(HISTORY, 1):
    row = {'year': y, 'sort': i, 'status': 1}
    i18n(row, 'text', txt)
    i18n(row, 'note', {'az': '', 'en': '', 'ru': ''})
    add('history', row)
# Keyfiyyət: Acıbadem əməkdaşlığının cari statusu təsdiqlənənə qədər bu siyahıda yoxdur (yalnız tarixçədə)
STANDARDS = [('ISO 15189', T('Tibbi laboratoriyalar üçün akkreditasiya tələblərinə uyğunlaşma')),
             ('EUCAST', T('Antimikrob həssaslıq testləri üzrə Avropa standartları')),
             ('CLSI', T('Klinik və laborator standartlar institutu'))]
for i, (n, txt) in enumerate(STANDARDS, 1):
    row = {'name': n, 'url': '', 'sort': i, 'status': 1}
    i18n(row, 'text', txt)
    add('standards', row)
about_p1 = T('İnci Laboratoriyaları klinik laborator diaqnostikanın bütün sahələrində, biokimya, mikrobiologiya, immunologiya və molekulyar genetika üzrə xidmət göstərir. Laboratoriyamızda tam avtomatlaşdırılmış biokimyəvi, mikrobioloji, immunoloji və genetik analizatorlardan istifadə olunur.',
             'İnci Laboratories provides services in every field of clinical laboratory diagnostics: biochemistry, microbiology, immunology and molecular genetics. Our laboratory uses fully automated biochemical, microbiological, immunological and genetic analysers.',
             'Лаборатории İnci оказывают услуги во всех областях клинической лабораторной диагностики: биохимии, микробиологии, иммунологии и молекулярной генетике. В нашей лаборатории используются полностью автоматизированные биохимические, микробиологические, иммунологические и генетические анализаторы.')
about_p2 = T('Xidmətlərimizdə müstəqil qurumların keyfiyyət standartları əsas götürülür. Onların siyahısı aşağıda verilib.',
             'Our work follows quality standards set by independent bodies, listed below.',
             'В работе мы опираемся на стандарты качества независимых организаций; их список приведён ниже.')
h = {k: T(k) for k in ('Tariximiz', 'Etibar edilən standartlar.', 'Baxışımız', 'Missiyamız')}
about_html = {}
for l in ('az', 'en', 'ru'):
    about_html[l] = (f'<p>{about_p1[l]}</p><p>{about_p2[l]}</p>'
                     f'<h2>{h["Tariximiz"][l]}</h2><p>[tarixce]</p>'
                     f'<h2>{h["Etibar edilən standartlar."][l].rstrip(".")}</h2><p>[standartlar]</p>')
row = {'id': P_ABOUT, 'template': 'about', 'image': 'uploads/seed/lab/lab-4.jpg', 'sort': 1, 'status': 1}
with_slug(row, 'title', T('Haqqımızda'))
row['slug_az'], row['slug_en'], row['slug_ru'] = 'haqqimizda', 'about-us', 'o-nas'
i18n(row, 'excerpt', T('2017-ci ildən klinik laborator diaqnostikanın bütün sahələrində xidmətinizdəyik.'))
i18n(row, 'content', about_html)
add('pages', row)

# Missiya bugünkü fəaliyyəti, baxış gələcək hədəfi təsvir edir
mission = T('Qabaqcıl klinik laboratoriya xidmətləri göstərərək tərəfdaş səhiyyə müəssisələrində xəstə baxımı və təhlükəsizliyində mükəmməlliyi təmin etməyə töhfə vermək və pasiyentlərin etimadını qazanmaq.')
vision = T('Yüksək keyfiyyətli və etibarlı laboratoriya xidmətləri əsasında Azərbaycanda və regionda ən çox seçilən istinad klinik laboratoriyası olmaq.')
row = {'id': P_VISION, 'template': 'about', 'sort': 2, 'status': 1}
with_slug(row, 'title', T('Missiyamız və baxışımız', 'Our mission and vision', 'Наша миссия и видение'))
row['slug_az'], row['slug_en'], row['slug_ru'] = 'baxisimiz-ve-missiyamiz', 'our-vision-and-mission', 'nashe-videnie-i-missiya'
vals = {l: '<ul class="values">' + ''.join(f'<li><strong>{t[l]}</strong>: {d[l]}</li>' for t, d in C.VALUES['items']) + '</ul>' for l in ('az', 'en', 'ru')}
i18n(row, 'content', {l: f'<h2>{h["Missiyamız"][l]}</h2><p>{mission[l]}</p><h2>{h["Baxışımız"][l]}</h2><p>{vision[l]}</p>[deyerler]<h2>{C.VALUES["title"][l]}</h2>{vals[l]}[/deyerler]' for l in ('az', 'en', 'ru')})
add('pages', row)


def page_from(pid, d, template, img, sort):
    row = {'id': pid, 'template': template, 'image': img, 'sort': sort, 'status': 1}
    i18n(row, 'title', d['title'])
    for l in ('az', 'en', 'ru'):
        row[f'slug_{l}'] = d['slug'][l]
    i18n(row, 'excerpt', d['excerpt'])
    content = {}
    for l in ('az', 'en', 'ru'):
        content[l] = (d['content'][l].replace('{BASE}', '{{BASE}}').replace('{TESTS}', LP[l] + '/' + SEG[l]['tests'])
                      .replace('{HOME}', LP[l] + '/' + C.HOME_SAMPLING['slug'][l])
                      .replace('{CONTACT}', LP[l] + '/' + SEG[l]['contact']))
    i18n(row, 'content', content)
    add('pages', row)


page_from(P_INDIVIDUAL, C.INDIVIDUAL, 'default', 'uploads/seed/lab/lab-4.jpg', 3)
page_from(P_CORPORATE, C.COMPANIES, 'companies', 'uploads/seed/svc/svc-biokimya.jpg', 6)
page_from(P_HOME, C.HOME_SAMPLING, 'home_sampling', 'uploads/seed/lab/lab-4.jpg', 4)
page_from(P_DOCTORS, C.DOCTORS, 'doctors', 'uploads/seed/lab/lab-2.jpg', 5)

# ------------------------------------------------------------------ Xidmət sahələri
for i, svc in enumerate(C.SERVICES, 1):
    row = {'icon': svc['icon'], 'image': 'uploads/seed/' + svc['img'], 'catalog_query': svc['q'], 'sort': i, 'status': 1}
    with_slug(row, 'title', svc['title'])
    i18n(row, 'excerpt', svc['excerpt'])
    i18n(row, 'content', C.service_html(svc))
    E = {'az': '', 'en': '', 'ru': ''}
    # İHK, ikinci rəy kimi bölmələr hazır yazılır, laboratoriya təsdiqləyənə qədər göstərilmir
    i18n(row, 'optional_html', svc.get('optional_html', E))
    row['optional_on'] = 0
    row['show_usage'] = 1 if svc['title']['az'] == 'Onkomarkerlər' else 0
    i18n(row, 'where_note', svc.get('where_note', E))
    row['doctor_contact'] = ''
    add('services', row)
N_SERVICES = len(C.SERVICES)

# ------------------------------------------------------------------ Filiallar
hours = T('B.e.-C. 08:00-20:00 · Ş. 08:00-18:00', 'Mon-Fri 08:00-20:00 · Sat 08:00-18:00', 'Пн-Пт 08:00-20:00 · Сб 08:00-18:00')
E3 = {'az': '', 'en': '', 'ru': ''}
# (ad, şəhər, küçə və bina, yerləşdiyi müəssisə, mərkəzi, şəkil). Tam ünvan, xəritə nöqtəsi, giriş, qəbul saatı
# və xidmətlər laboratoriya təsdiqləyəndə admin paneldən doldurulur; təxmini dəyər yazılmır.
BRANCHES = [
    ('Mərkəzi Laboratoriya', 'Bakı', 'Əhməd Rəcəbli 19R', '', 1, ''),
    ('Gənclik filialı', 'Bakı', '', 'HB Güven Klinikası', 0, 'uploads/seed/lab/lab-2.jpg'),
    ('Tovuz filialı', 'Tovuz', '', 'İnci Clinic Tovuz', 0, 'uploads/seed/lab/lab-4.jpg'),
    ('Zaqatala filialı', 'Zaqatala', '', '', 0, 'uploads/seed/svc/svc-hematologiya.jpg'),
]
for i, (name, city, addr, venue, main, img) in enumerate(BRANCHES, 1):
    row = {'phone': '', 'lat': '', 'lng': '', 'verified_at': '', 'state': 'active', 'image': img, 'is_main': main, 'sort': i, 'status': 1}
    i18n(row, 'name', T(name))
    i18n(row, 'city', T(city))
    i18n(row, 'address', T(addr) if addr else E3)
    i18n(row, 'venue', {'az': venue, 'en': venue, 'ru': venue} if venue else E3)
    for f in ('access_note', 'hours', 'sample_hours', 'holiday_hours', 'services_list', 'closed_note'):
        i18n(row, f, E3)
    add('branches', row)
BRANCH_ID = {b[0]: i for i, b in enumerate(BRANCHES, 1)}

# ------------------------------------------------------------------ Komanda (incilab.az/komandamiz)
# Vahid format: ad sahəsində "Dr." (RU "Д-р"), elmi dərəcə ayrıca sahədə, filial ayrıca sahədə
PHD_MED = ('Tibb üzrə fəlsəfə doktoru (PhD)', 'PhD in Medicine', 'Доктор философии по медицине (PhD)')
PHD = ('Fəlsəfə doktoru (PhD)', 'PhD', 'Доктор философии (PhD)')
B_MAIN = BRANCH_ID['Mərkəzi Laboratoriya']
B_GANJ = BRANCH_ID['Gənclik filialı']
NONE3 = ('', '', '')
TEAM = [
    # (ad az, en, ru), (vəzifə az, en, ru), dərəcə, filial, ana səhifə
    (('Leyla Məmmədova', 'Leyla Mammadova', 'Лейла Мамедова'), ('Şöbə müdiri', 'Head of department', 'Заведующая отделением'), PHD_MED, B_MAIN, 1),
    (('Lalə Qəhrəmanlı', 'Lala Gahramanli', 'Лала Гахраманлы'), ('Şöbə müdiri', 'Head of department', 'Заведующая отделением'), NONE3, B_GANJ, 1),
    (('Xətai Quliyev', 'Khatai Guliyev', 'Хатаи Гулиев'), ('Şöbə müdiri', 'Head of department', 'Заведующий отделением'), NONE3, 0, 0),
    (('Aynurə Zeynalova', 'Aynura Zeynalova', 'Айнура Зейналова'), ('Patoloq', 'Pathologist', 'Патолог'), NONE3, 0, 1),
    (('Mahirə Nəzirova', 'Mahira Nazirova', 'Махира Назирова'), ('Patoloq', 'Pathologist', 'Патолог'), NONE3, 0, 1),
    (('Müslüm Xanalıbəyli', 'Muslum Khanalibeyli', 'Муслюм Ханалыбейли'), ('Epidemioloq', 'Epidemiologist', 'Эпидемиолог'), NONE3, 0, 0),
    (('Əfsanə Namazova', 'Afsana Namazova', 'Афсана Намазова'), ('Keyfiyyətə nəzarət koordinatoru', 'Quality control coordinator', 'Координатор по контролю качества'), NONE3, 0, 0),
    (('Nicat Səlimzadə', 'Nijat Salimzade', 'Ниджат Салимзаде'), ('Klinik biokimya mütəxəssisi', 'Clinical biochemistry specialist', 'Специалист по клинической биохимии'), NONE3, 0, 0),
    (('Vüsalə Əhmədzadə', 'Vusala Ahmadzade', 'Вусала Ахмедзаде'), ('Klinik mikrobiologiya mütəxəssisi', 'Clinical microbiology specialist', 'Специалист по клинической микробиологии'), NONE3, 0, 0),
    (('Gülyaz Budaqova', 'Gulyaz Budagova', 'Гюльяз Будагова'), ('Patoloq', 'Pathologist', 'Патолог'), NONE3, 0, 0),
    (('Ruqiyyə Səmədzadə', 'Rugiyya Samadzade', 'Ругия Самедзаде'), ('Mikrobiologiya mütəxəssisi', 'Microbiology specialist', 'Специалист по микробиологии'), PHD, 0, 0),
    (('Leyla İbrahimxanlı', 'Leyla Ibrahimkhanli', 'Лейла Ибрагимханлы'), ('Klinik biokimya mütəxəssisi', 'Clinical biochemistry specialist', 'Специалист по клинической биохимии'), NONE3, 0, 0),
    (('Səkinə Ağayeva', 'Sakina Agayeva', 'Сакина Агаева'), ('Klinik biokimya mütəxəssisi', 'Clinical biochemistry specialist', 'Специалист по клинической биохимии'), NONE3, 0, 0),
    (('Sevinc Ağakişiyeva', 'Sevinj Agakishiyeva', 'Севиндж Агакишиева'), ('Həkim-laborant', 'Laboratory physician', 'Врач-лаборант'), NONE3, 0, 0),
    (('Firuz Mikailov', 'Firuz Mikayilov', 'Фируз Микаилов'), ('Klinik biokimya mütəxəssisi', 'Clinical biochemistry specialist', 'Специалист по клинической биохимии'), NONE3, 0, 0),
]
photos = sorted(p for p in (ROOT / 'uploads/seed/team').iterdir() if p.suffix.lower() != '.webp')  # .webp yalnız optimallaşdırılmış nüsxədir
for i, (n, p, dg, br, home) in enumerate(TEAM):
    # Gəncə filialı saytdan çıxarıldığı üçün həmin şöbə müdiri deaktiv saxlanılır
    row = {'photo': 'uploads/seed/team/' + photos[i].name, 'home': home, 'sort': i + 1, 'status': 0 if i == 2 else 1, 'verified': 0}
    i18n(row, 'name', T(*n))
    i18n(row, 'position', T(*p))
    i18n(row, 'degree', T(*dg))
    row['branch_id'] = br
    add('team', row)

# ------------------------------------------------------------------ Xəbərlər
CATS = [T('Xəbərlər', 'News', 'Новости'), T('Məlumatlar', 'Health info', 'Полезно знать'), T('Kampaniya', 'Offers', 'Акции')]
for i, c in enumerate(CATS, 1):
    row = {'sort': i, 'medical': 1 if i == 2 else 0}
    with_slug(row, 'name', c)
    row.pop('updated_at', None)
    add('categories', row)
for p in POSTS:
    row = {'category_id': p['cat'], 'image': p['img'], 'published_at': p['date'], 'views': 0, 'status': 1}
    with_slug(row, 'title', {l: dash(p['title'][l]) for l in ('az', 'en', 'ru')})
    i18n(row, 'excerpt', {l: dash(p['excerpt'][l]) for l in ('az', 'en', 'ru')})
    i18n(row, 'content', {l: dash(p['content'][l]) for l in ('az', 'en', 'ru')})
    add('posts', row)

# ------------------------------------------------------------------ Manşet slayderi
SLIDES = [
    (T('Klinik laborator diaqnostika · 2017-ci ildən'), T('Azərbaycanın bir incisi'),
     T('Klinik laborator diaqnostikanın bütün sahələrində xidmət: tam avtomatlaşdırılmış analizatorlar, beynəlxalq standartlar və saytda axtarıla bilən analiz kataloqu.',
       'Services in every field of clinical laboratory diagnostics: fully automated analysers, international standards and a searchable test catalogue.',
       'Услуги во всех областях клинической лабораторной диагностики: полностью автоматизированные анализаторы, международные стандарты и каталог анализов с поиском.'),
     T('Onlayn nəticə'), '@results', 'uploads/seed/lab/lab-2.jpg'),
    (T('Xidmət sahələri'), T('Analizlər və laborator müayinələr', 'Tests and laboratory examinations', 'Анализы и лабораторные исследования'),
     T('Tibbi biokimyadan tibbi genetikaya qədər laborator istiqamətlər bir ünvanda.',
       'From medical biochemistry to medical genetics: laboratory fields under one roof.',
       'От медицинской биохимии до медицинской генетики: лабораторные направления в одном месте.'),
     T('Xidmət sahələri'), '@services', 'uploads/seed/svc/svc-hematologiya.jpg'),
    (T('Evdə nümunə'), T('Laboratoriya sizin ünvanınızda', 'The laboratory comes to you', 'Лаборатория у вас дома'),
     T('Laboratoriyaya gəlməyə vaxtınız yoxdursa, nümunəni evinizdə və ya iş yerinizdə götürürük.'),
     T('Ətraflı', 'Learn more', 'Подробнее'), f'@page:{P_HOME}', 'uploads/seed/lab/lab-4.jpg'),
]
for i, (k, t, s, b, link, img) in enumerate(SLIDES, 1):
    row = {'button_link': link, 'image': img, 'sort': i, 'status': 1}
    i18n(row, 'kicker', k)
    i18n(row, 'title', t)
    i18n(row, 'subtitle', s)
    i18n(row, 'button_text', b)
    add('slides', row)

# ------------------------------------------------------------------ Sürətli keçidlər
# Ana səhifənin ilk ekranındakı sabit düymələr ("Analiz axtar" sahəsi şablonda ayrıca göstərilir)
QUICK = [
    ('results', T('Nəticəmə bax', 'View my results', 'Мои результаты'), T('Analiz nəticənizi onlayn yoxlayın', 'Check your test result online', 'Проверьте результат онлайн'), '@results', 1),
    ('pin', T('Filial tap', 'Find a branch', 'Найти филиал'), T('Ünvan, iş saatları və xəritə', 'Addresses, hours and map', 'Адреса, часы работы и карта'), '@branches', 0),
    ('home', T('Evdə nümunə üçün müraciət', 'Request home sampling', 'Заявка на забор на дому'), T('Nümunəni ünvanınızda götürək', 'We collect the sample at your address', 'Возьмём образец по вашему адресу'), f'@page:{P_HOME}#muraciet', 0),
]
for i, (ic, t, x, link, nt) in enumerate(QUICK, 1):
    row = {'icon': ic, 'link': link, 'new_tab': nt, 'sort': i, 'status': 1}
    i18n(row, 'title', t)
    i18n(row, 'text', x)
    add('quicklinks', row)

# ------------------------------------------------------------------ Üstünlüklər
FEATURES = [
    ('cpu', T('Tam avtomatlaşdırılmış analizatorlar', 'Fully automated analysers', 'Полностью автоматизированные анализаторы'),
     T('Biokimya, immunologiya, mikrobiologiya və genetika üzrə müasir avadanlıqlar insan xətasını minimuma endirir.',
       'Modern equipment for biochemistry, immunology, microbiology and genetics keeps human error to a minimum.',
       'Современное оборудование для биохимии, иммунологии, микробиологии и генетики сводит к минимуму человеческие ошибки.')),
    ('award', T('Beynəlxalq standartlar', 'International standards', 'Международные стандарты'),
     T('Müstəqil qurumların standartları əsasında keyfiyyətə daxili və xarici nəzarət. Siyahı Haqqımızda səhifəsindədir.',
       'Internal and external quality control based on standards of independent bodies. The list is on our About page.',
       'Внутренний и внешний контроль качества по стандартам независимых организаций. Список на странице «О нас».')),
    ('flask', T('Geniş analiz kataloqu', 'Wide test catalogue', 'Широкий каталог анализов'),
     T('Rutin analizlərdən spesifik molekulyar və patoloji müayinələrə qədər geniş test bazası.',
       'A wide range of tests, from routine analyses to specialised molecular and pathology studies.',
       'Широкий спектр тестов: от рутинных анализов до специализированных молекулярных и патологических исследований.')),
    ('users', T('Peşəkar mütəxəssislər', 'Experienced specialists', 'Опытные специалисты'),
     T('Klinik biokimya, mikrobiologiya və patologiya üzrə təcrübəli həkim komandası.',
       'An experienced team of doctors in clinical biochemistry, microbiology and pathology.',
       'Опытная команда врачей по клинической биохимии, микробиологии и патологии.')),
    ('results', T('Onlayn nəticə', 'Online results', 'Результаты онлайн'),
     T('Nəticələrinizi laboratoriyaya gəlmədən, istənilən yerdən onlayn əldə edin.',
       'Get your results online from anywhere, without visiting the laboratory.',
       'Получайте результаты онлайн из любой точки, не приезжая в лабораторию.')),
    ('home', T('Evdə nümunə alma', 'Home sampling', 'Забор на дому'),
     T('Mütəxəssislərimiz nümunəni evinizdə və ya iş yerinizdə götürür.',
       'Our specialists collect your sample at home or at work.',
       'Наши специалисты возьмут образец у вас дома или на работе.')),
]
for i, (ic, t, x) in enumerate(FEATURES, 1):
    row = {'icon': ic, 'sort': i, 'status': 1}
    i18n(row, 'title', t)
    i18n(row, 'text', x)
    add('features', row)

# ------------------------------------------------------------------ Qalereya
# (şəkil, albom, izah, alternativ mətn, əlaqəli tədbir/bölmə, ana səhifə, aktiv)
# Nümunə etiketi (barkod) görünən foto (lab-5) deaktiv saxlanılır.
GALLERY = [
    ('uploads/seed/lab/lab-1.jpg', 'lab', T('Analiz prosesi', 'Analysis in progress', 'Процесс анализа'),
     T('Qoruyucu eynəkli laborant mikroskopla nümunəni müayinə edir', 'A lab technician in safety glasses examines a sample under a microscope', 'Лаборант в защитных очках исследует образец под микроскопом'), None, 1, 1),
    ('uploads/seed/lab/lab-5.jpg', 'lab', T('Nümunələrin qəbulu', 'Sample reception', 'Приём образцов'),
     T('Ştativdə rəngli qapaqlı qan nümunəsi sınaq şüşələri', 'Blood sample tubes with coloured caps in a rack', 'Пробирки с образцами крови с цветными крышками в штативе'), None, 0, 0),
    ('uploads/seed/lab/lab-4.jpg', 'equipment', T('Mikroskopik müayinə', 'Microscopy', 'Микроскопическое исследование'),
     T('Mikroskopun obyektivləri və işıqlandırılmış preparat masası', 'Microscope objectives over an illuminated slide stage', 'Объективы микроскопа над освещённым предметным столиком'), None, 1, 1),
    ('uploads/seed/lab/lab-2.jpg', 'equipment', T('Laboratoriya avadanlıqları', 'Laboratory equipment', 'Лабораторное оборудование'),
     T('Laborant pipetka ilə plaşetə nümunə köçürür, yanında mikroskop', 'A technician pipettes into a well plate next to a microscope', 'Лаборант переносит образец пипеткой в планшет рядом с микроскопом'), None, 1, 1),
    ('uploads/seed/svc/svc-biokimya.jpg', 'lab', T('Mikrobioloji əkmə', 'Microbiological culture', 'Микробиологический посев'),
     T('Laborant Petri qabındakı mikrobioloji əkmə ilə işləyir', 'A technician works with a culture in a Petri dish', 'Лаборант работает с посевом в чашке Петри'), None, 1, 1),
    ('uploads/seed/svc/svc-hematologiya.jpg', 'lab', T('Mikroskop arxasında iş', 'Working at the microscope', 'Работа за микроскопом'),
     T('Qoruyucu kostyumlu mütəxəssis mikroskop arxasında qeyd aparır', 'A specialist in protective clothing takes notes at a microscope', 'Специалист в защитном костюме делает записи у микроскопа'), None, 1, 1),
    ('uploads/seed/news/konfrans.png', 'events', T('İnci Laboratoriyalarının stendi', 'The İnci Laboratories stand', 'Стенд Лабораторий İnci'),
     T('İnci Laboratoriyalarının əməkdaşı konfrans stendində ziyarətçi ilə danışır', 'An İnci Laboratories employee talks to a visitor at the conference stand', 'Сотрудница Лабораторий İnci беседует с посетителем у стенда'),
     T('Beynəlxalq konfrans, Heydər Əliyev Mərkəzi, aprel 2026', 'International conference, Heydar Aliyev Centre, April 2026', 'Международная конференция, Центр Гейдара Алиева, апрель 2026'), 1, 1),
    ('uploads/seed/news/odlar-yurdu-memorandum.jpg', 'events', T('Memorandumun imzalanması', 'Signing the memorandum', 'Подписание меморандума'),
     T('İnci Laboratoriyaları və Odlar Yurdu Universitetinin nümayəndələri görüş masası arxasında', 'Representatives of İnci Laboratories and Odlar Yurdu University at a meeting table', 'Представители Лабораторий İnci и Университета Одлар Юрду за столом переговоров'),
     T('Odlar Yurdu Universiteti ilə memorandum, mart 2026', 'Memorandum with Odlar Yurdu University, March 2026', 'Меморандум с Университетом Одлар Юрду, март 2026'), 1, 1),
]
EMPTY = {'az': '', 'en': '', 'ru': ''}
# Gözlə yoxlanılıb (13.12.2026): lab-5 barkod etiketləri, lab-1 və svc-biokimya monitor ekranı göstərir, yayımlanmır.
# Laborator fotoları stokdur (illustrative), tədbir fotoları xəbər yazılarına bağlıdır.
G_PRIV = {'uploads/seed/lab/lab-5.jpg': 0, 'uploads/seed/lab/lab-1.jpg': 0, 'uploads/seed/svc/svc-biokimya.jpg': 0}
G_POST = {'uploads/seed/news/konfrans.png': 2, 'uploads/seed/news/odlar-yurdu-memorandum.jpg': 3}
for i, (img, album, cap, alt, ctx, home, st) in enumerate(GALLERY, 1):
    ok = G_PRIV.get(img, 1)
    row = {'image': img, 'album': album, 'home': home if ok else 0, 'sort': i, 'status': st if ok else 0,
           'privacy_ok': ok, 'illustrative': 0 if img in G_POST else 1, 'post_id': G_POST.get(img, 0), 'service_id': 0, 'branch_id': 0}
    i18n(row, 'caption', cap)
    i18n(row, 'alt', alt)
    i18n(row, 'context', ctx or EMPTY)
    add('gallery', row)

# ------------------------------------------------------------------ FAQ
FAQS = [
    (T('Analiz verməzdən əvvəl necə hazırlaşmalıyam?', 'How should I prepare before a test?', 'Как подготовиться к сдаче анализов?'),
     T('Hazırlıq analizə görə fərqlənir: bəzi testlər aclıq, bəziləri müəyyən vaxt və ya dərman qəbuluna fasilə tələb edə bilər. Hər analizin hazırlıq qaydası analiz axtarışında onun kartında göstərilir; kartda qeyd yoxdursa, qaynar xətt vasitəsilə dəqiqləşdirin. Dərmanı həkiminizlə məsləhətləşmədən dayandırmayın.',
       'Preparation depends on the test: some need fasting, others a particular time or a break from medicines. The preparation for each test is shown on its card in the test search; if nothing is listed, please check with our hotline. Do not stop a medicine without talking to your doctor.',
       'Подготовка зависит от анализа: для одних нужно голодание, для других определённое время или перерыв в приёме лекарств. Правила подготовки указаны в карточке анализа в поиске; если их нет, уточните по горячей линии. Не прекращайте приём лекарств без консультации с врачом.')),
    (T('Nəticələr nə vaxt hazır olur?', 'When will my results be ready?', 'Когда будут готовы результаты?'),
     T('Müddət analizə görə dəyişir. Kataloqda göstərilibsə analizin kartında yazılır, göstərilməyibsə nümunə verərkən sizə bildirilir. Nəticə hazır olduqda onu onlayn yoxlaya bilərsiniz.',
       'The time depends on the test. If the catalogue lists it, it is shown on the test card; otherwise you are told when you give the sample. You can check your result online when it is ready.',
       'Срок зависит от анализа. Если он указан в каталоге, он есть в карточке анализа; если нет, его сообщат при сдаче образца. Готовый результат можно проверить онлайн.')),
    (T('Evdə nümunə alma xidmətindən necə istifadə edə bilərəm?', 'How do I book home sampling?', 'Как заказать забор анализов на дому?'),
     T('"Evdə nümunə alma" səhifəsindəki müraciət formasını doldurun və ya qaynar xəttə zəng edin. Operator analizləri, ünvanı, vaxtı, hazırlığı və tarifi sizinlə dəqiqləşdirir.',
       'Fill in the request form on the "Home sampling" page or call our hotline. The operator confirms the tests, address, time, preparation and price with you.',
       'Заполните форму заявки на странице «Забор на дому» или позвоните на горячую линию. Оператор уточнит анализы, адрес, время, подготовку и стоимость.')),
    (T('Nəticəmi onlayn necə görə bilərəm?', 'How can I see my results online?', 'Как посмотреть результаты онлайн?'),
     T('Onlayn nəticə ayrıca portalda yerləşir. Saytın yuxarısındakı "Onlayn nəticə" düyməsi və ya aşağıdakı keçidlə portala keçin və nümunə verərkən sizə təqdim olunan məlumatlarla nəticənizi yoxlayın.',
       'Online results are on a separate portal. Use the "Online results" button at the top of the site or the link below, and sign in with the details you were given when your sample was taken.',
       'Онлайн-результаты находятся на отдельном портале. Перейдите по кнопке «Результаты онлайн» вверху сайта или по ссылке ниже и введите данные, полученные при сдаче образца.')),
]
LINK_T = {'tests': {'az': 'Analiz axtarışı', 'en': 'Find a test', 'ru': 'Поиск анализов'},
          'home': {'az': 'Evdə nümunə üçün müraciət', 'en': 'Request home sampling', 'ru': 'Заявка на забор на дому'}}
FAQ_LINKS = [
    {l: f'<a href="{U(l, "tests")}">{LINK_T["tests"][l]}</a>' for l in ('az', 'en', 'ru')},
    {l: f'<a href="{U(l, "tests")}">{LINK_T["tests"][l]}</a> · [netice-portali]' for l in ('az', 'en', 'ru')},
    {l: f'<a href="{{{{BASE}}}}{LP[l]}/{C.HOME_SAMPLING["slug"][l]}#muraciet">{LINK_T["home"][l]}</a>' for l in ('az', 'en', 'ru')},
    {l: '[netice-portali]' for l in ('az', 'en', 'ru')},
]
for i, (q, a) in enumerate(FAQS, 1):
    row = {'sort': i, 'status': 1}
    i18n(row, 'question', q)
    i18n(row, 'answer', {l: f'<p>{a[l]}</p><p>{FAQ_LINKS[i - 1][l]}</p>' for l in a})
    add('faqs', row)


def faq_urls(l, txt):
    home = '{{BASE}}' + LP[l] + '/' + C.HOME_SAMPLING['slug'][l]
    return (txt.replace('{TESTS}', U(l, 'tests')).replace('{BRANCHES}', U(l, 'branches')).replace('{APPT}', U(l, 'appointment'))
            .replace('{CONTACT}', U(l, 'contact')).replace('{HOME}', home))


for j, (q, a) in enumerate(C.EXTRA_FAQS, len(FAQS) + 1):
    row = {'sort': j, 'status': 1}
    i18n(row, 'question', q)
    i18n(row, 'answer', {l: f'<p>{faq_urls(l, a[l])}</p>' for l in ('az', 'en', 'ru')})
    add('faqs', row)

# ------------------------------------------------------------------ Menyu
MENU = [
    # (id, parent, label, link, new_tab)
    (1, 0, T('Haqqımızda'), f'@page:{P_ABOUT}', 0),
    (2, 0, T('Xidmətlər'), '@services', 0),
    (3, 0, T('Analiz axtarışı', 'Find a test', 'Поиск анализов'), '@tests', 0),
    (4, 0, T('Xəbərlər və məlumatlar', 'News and health info', 'Новости и полезное'), '@blog', 0),
    (5, 0, T('Filiallar'), '@branches', 0),
    (6, 0, T('Əlaqə'), '@contact', 0),
    (11, 1, T('Biz kimik?'), f'@page:{P_ABOUT}', 0),
    (12, 1, T('Missiyamız və baxışımız', 'Our mission and vision', 'Наша миссия и видение'), f'@page:{P_VISION}', 0),
    (13, 1, T('Mütəxəssislərimiz', 'Our specialists', 'Наши специалисты'), '@team', 0),
    (14, 1, T('Qalereya', 'Gallery', 'Галерея'), '@gallery', 0),
    (15, 1, T('Suallar', 'FAQ', 'Вопросы и ответы'), '@faq', 0),
    (21, 2, T('Laborator istiqamətlər'), '@services', 0),
    (22, 2, T('Pasiyentlər üçün', 'For patients', 'Для пациентов'), f'@page:{P_INDIVIDUAL}', 0),
    (23, 2, T('Evdə nümunə alma', 'Home sampling', 'Забор на дому'), f'@page:{P_HOME}', 0),
    (24, 2, T('Həkimlər və laboratoriyalar üçün', 'For doctors and laboratories', 'Для врачей и лабораторий'), f'@page:{P_DOCTORS}', 0),
    (26, 2, T('Şirkətlər üçün', 'For companies', 'Для компаний'), f'@page:{P_CORPORATE}', 0),
    (27, 2, T('Randevu al', 'Book a visit', 'Записаться'), '@appointment', 0),
    (41, 4, T('Xəbərlər'), '@cat:1', 0),
    (43, 4, T('Məlumatlar', 'Health info', 'Полезно знать'), '@cat:2', 0),
    (42, 4, T('E-bülleten'), '@bulletin', 1),
]
for mid, parent, label, link, nt in MENU:
    row = {'id': mid, 'parent_id': parent, 'link': link, 'new_tab': nt, 'sort': mid, 'status': 1}
    i18n(row, 'label', label)
    add('menu_items', row)

# ------------------------------------------------------------------ Parametrlər
S = {}


def s18(k, v):
    for l in ('az', 'en', 'ru'):
        S[f'{k}_{l}'] = v[l]


s18('site_name', T('İnci Laboratoriyaları'))
s18('tagline', T('Sağlamlığınız üçün daim xidmətinizdəyik.'))
S.update({
    'logo': 'assets/img/logo.png', 'logo_light': '', 'favicon': 'assets/img/favicon.png', 'values_approved': '0',
    'hotline': '*1113', 'phone': '(012) 464 89 20', 'phone2': '', 'whatsapp': '994512294980', 'email': 'info@incilab.az',
    'contact_recipient': 'info@incilab.az',
    'results_url': 'https://neticeler.origo.az', 'results_org_url': 'https://his.origo.az', 'booking_url': '',
    'tests_url': 'https://test.incilab.az', 'bulletin_url': 'https://e-bulleten.incilab.az',
    'facebook': 'https://facebook.com/incilaboratoriyalari', 'instagram': 'https://instagram.com/incilaboratoriyalari',
    'youtube': 'https://youtube.com/channel/UCB-Ap8qWDk0yJvkpTc0sm5Q', 'linkedin': '', 'tiktok': '', 'telegram': '',
    'about_image': 'uploads/seed/lab/lab-2.jpg', 'about_badge_value': '',
    # Rəqəmlər mənbədən hesablanır; əməkdaş sayı rəhbərlik təsdiqləyənə qədər göstərilmir
    'stat1_value': '{tests}', 'stat2_value': '{services}', 'stat3_value': '{branches}', 'stat4_value': '',
    'video_url': '', 'og_image': 'uploads/seed/lab/lab-2.jpg', 'head_code': '', 'body_code': '',
    'show_services': '1', 'show_about': '1', 'show_team': '1',
    'show_blog': '1', 'show_lab': '1', 'show_testimonials': '1', 'show_partners': '0', 'show_video': '0',
})
s18('working_hours', hours)
s18('sample_hours', E3)
s18('holiday_hours', E3)
s18('services_kicker', T('Xidmət sahələri'))
s18('services_title', T('Analizlər və laborator müayinələr', 'Tests and laboratory examinations', 'Анализы и лабораторные исследования'))
s18('services_text', T('Tibbi biokimyadan tibbi genetikaya qədər laborator istiqamətlər bir ünvanda.',
                       'From medical biochemistry to medical genetics: laboratory fields under one roof.',
                       'От медицинской биохимии до медицинской генетики: лабораторные направления в одном месте.'))
# Analiz kataloqu: saytda yalnız təsdiqlənmiş sinonimlər işləyir. Aşağıdakılar təklifdir, laboratoriya
# təsdiqləyəndə admin paneldə "Təsdiqlənmiş sinonimlər" siyahısına köçürülür.
S['test_synonyms'] = ''
S['test_synonyms_pending'] = '\n'.join([
    'TTQ, ТТГ, тиреотропный гормон = TSH',
    'ümumi qan, ümumi qan analizi, общий анализ крови, ОАК = tam qan sayılması',
    'qan şəkəri, şəkər, сахар, сахар крови = qlükoza',
    'D vitamini, витамин D, витамин Д = vitamin D',
    'kolesterin, kolesterol, холестерин, cholesterol = xolesterol',
    'PCR, ПЦР = PZR',
    'glucose = qlükoza',
])
S.update({'catalog_owner': '', 'catalog_reviewed': '', 'tests_external': '', 'tests_special': ''})
s18('about_kicker', T('Biz kimik'))
s18('about_title', T('Daim inkişaf edən laboratoriya', 'A laboratory that never stops growing', 'Постоянно развивающаяся лаборатория'))
s18('about_text', T('İnci Laboratoriyaları biokimya, mikrobiologiya, immunologiya və molekulyar genetika sahələrində tam avtomatlaşdırılmış analizatorlarla xidmət göstərir. İşimizdə əsas götürdüyümüz keyfiyyət standartları Haqqımızda səhifəsindədir.',
                    'İnci Laboratories works in biochemistry, microbiology, immunology and molecular genetics using fully automated analysers. The quality standards we follow are listed on our About page.',
                    'Лаборатории İnci работают в области биохимии, микробиологии, иммунологии и молекулярной генетики на полностью автоматизированных анализаторах. Стандарты качества, на которые мы опираемся, перечислены на странице «О нас».'))
s18('about_points', {l: '\n'.join(T(x)[l] for x in ('Tibbi mikrobiologiya və biokimya mütəxəssisləri', 'Ən son texnologiyalar', 'Geniş test bazası')) + '\n' + T('Onlayn nəticə')[l] for l in ('az', 'en', 'ru')})
s18('about_badge_label', T('ildən', 'founded', 'год основания'))
s18('stat1_label', T('analiz kataloqda', 'tests in the catalogue', 'анализов в каталоге'))
s18('stat2_label', T('laborator istiqamət', 'laboratory fields', 'лабораторных направлений'))
s18('stat3_label', T('filial', 'branches', 'филиала'))
s18('stat4_label', T('əməkdaş', 'staff', 'сотрудников'))
s18('lab_kicker', T('Laboratoriyamız', 'Our laboratory', 'Наша лаборатория'))
s18('lab_title', T('Peşəkarlıq, müasirlik və etibar', 'Professional, modern and reliable', 'Профессионализм, современность и надёжность'))
s18('lab_text', T('Müasir avadanlıqlar, beynəlxalq standartlar və təcrübəli komanda ilə hər nümunəyə eyni diqqətlə yanaşırıq.',
                  'With modern equipment, international standards and an experienced team, we treat every sample with the same care.',
                  'Современное оборудование, международные стандарты и опытная команда: к каждому образцу мы относимся с одинаковым вниманием.'))
s18('meta_title', T('İnci Laboratoriyaları | klinik laborator diaqnostika', 'İnci Laboratories | clinical laboratory diagnostics', 'Лаборатории İnci | клиническая лабораторная диагностика'))
s18('meta_desc', T('İnci Laboratoriyaları: klinik laborator diaqnostikanın bütün sahələrində xidmət. Analiz axtarışı, onlayn nəticə, evdə nümunə alma.',
                   'İnci Laboratories: services in every field of clinical laboratory diagnostics. Test search, online results, home sampling.',
                   'Лаборатории İnci: услуги во всех областях клинической лабораторной диагностики. Поиск анализов, результаты онлайн, забор на дому.'))

# ------------------------------------------------------------------ Yazma
for t in TABLES.values():
    for r in t:
        for k, v in r.items():
            r[k] = dash(v)
S = {k: dash(v) for k, v in S.items()}
for t, rows in TABLES.items():
    for r in rows:
        for k, v in r.items():
            if isinstance(v, str) and ('\u2013' in v or '\u2014' in v):
                raise SystemExit(f'uzun tire qaldı: {t}.{k}')

out = {'generated': NOW, 'source': 'incilab (statik sayt) + incilab.az', 'tables': TABLES, 'settings': S}
(ROOT / 'install/seed.json').write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding='utf-8')
print('seed.json:', {k: len(v) for k, v in TABLES.items()}, 'settings:', len(S))
if MISSING:
    print('Tərcüməsiz:', *sorted(set(MISSING)), sep='\n  ')
