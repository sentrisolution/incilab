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
    s = s.lower()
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
P_ABOUT, P_VISION, P_INDIVIDUAL, P_CORPORATE = 1, 2, 3, 4

timeline = [
    ('2017', T('Bakıda, HB Güven Klinikasının daxilində ilk laboratoriya fəaliyyətə başladı.')),
    ('2018', T('Payızda Tovuz laboratoriyası açıldı. İlin sonunda Bakıda Mərkəzi Laboratoriya istifadəyə verildi.')),
    ('2019', T('2002-ci ildən fəaliyyət göstərən Acıbadem Labmed laboratoriyası ilə əməkdaşlıq müqaviləsi imzalandı.')),
    ('2020', T('Sumqayıt laboratoriyası fəaliyyətə başladı.')),
]
quality = [('ISO 15189', T('Tibbi laboratoriyalar üçün akkreditasiya tələblərinə uyğunlaşma')),
           ('EUCAST', T('Antimikrob həssaslıq testləri üzrə Avropa standartları')),
           ('CLSI', T('Klinik və laborator standartlar institutu')),
           ('Acıbadem Labmed', T('2019-cu ildən əməkdaşlıq'))]
about_p1 = T('İnci Laboratoriyaları klinik laborator diaqnostikanın bütün sahələrində, biokimya, mikrobiologiya, immunologiya və molekulyar genetika üzrə xidmət göstərir. Laboratoriyamızda tam avtomatlaşdırılmış biokimyəvi, mikrobioloji, immunoloji və genetik analizatorlardan istifadə olunur.',
             'İnci Laboratories provides services in every field of clinical laboratory diagnostics: biochemistry, microbiology, immunology and molecular genetics. Our laboratory uses fully automated biochemical, microbiological, immunological and genetic analysers.',
             'Лаборатории İnci оказывают услуги во всех областях клинической лабораторной диагностики: биохимии, микробиологии, иммунологии и молекулярной генетике. В нашей лаборатории используются полностью автоматизированные биохимические, микробиологические, иммунологические и генетические анализаторы.')
about_p2 = T('Xidmətlərimizdə EUCAST, CLSI və ISO kimi müstəqil qurumların keyfiyyət standartları əsas istiqamət götürülür. Laboratoriyamız fəaliyyətini ISO 15189 akkreditasiyasının tələblərinə uyğunlaşdırır.')
h = {k: T(k) for k in ('Tariximiz', 'Etibar edilən standartlar.', 'Baxışımız', 'Missiyamız')}
about_html = {}
for l in ('az', 'en', 'ru'):
    tl = ''.join(f'<li><b>{y}</b>{t[l]}</li>' for y, t in timeline)
    q = ''.join(f'<li><strong>{n}</strong>: {t[l]}</li>' for n, t in quality)
    about_html[l] = (f'<p>{about_p1[l]}</p><p>{about_p2[l]}</p>'
                     f'<h2>{h["Tariximiz"][l]}</h2><ul class="timeline">{tl}</ul>'
                     f'<h2>{h["Etibar edilən standartlar."][l].rstrip(".")}</h2><ul>{q}</ul>')
row = {'id': P_ABOUT, 'template': 'about', 'image': 'uploads/seed/lab/lab-4.jpg', 'sort': 1, 'status': 1}
with_slug(row, 'title', T('Haqqımızda'))
row['slug_az'], row['slug_en'], row['slug_ru'] = 'haqqimizda', 'about-us', 'o-nas'
i18n(row, 'excerpt', T('2017-ci ildən klinik laborator diaqnostikanın bütün sahələrində xidmətinizdəyik.'))
i18n(row, 'content', about_html)
add('pages', row)

vision = T('Qabaqcıl klinik laboratoriya xidmətləri göstərərək tərəfdaş səhiyyə müəssisələrində xəstə baxımı və təhlükəsizliyində mükəmməlliyi təmin etməyə töhfə vermək və pasiyentlərin etimadını qazanmaq.')
mission = T('Yüksək keyfiyyətli və etibarlı laboratoriya xidmətləri əsasında Azərbaycanda və regionda ən çox seçilən istinad klinik laboratoriyası olmaq.')
row = {'id': P_VISION, 'template': 'about', 'sort': 2, 'status': 1}
with_slug(row, 'title', T('Baxışımız və missiyamız', 'Our vision and mission', 'Наше видение и миссия'))
i18n(row, 'content', {l: f'<h2>{h["Baxışımız"][l]}</h2><p>{vision[l]}</p><h2>{h["Missiyamız"][l]}</h2><p>{mission[l]}</p>' for l in ('az', 'en', 'ru')})
add('pages', row)

INDIVIDUAL = [
    ('Test məsləhət xidməti', 'Hansı analizi verməli olduğunuzu bilmirsiniz? Mütəxəssislərimiz sizə düzgün testi seçməyə kömək edir.'),
    ('Evdə / ünvanda nümunə alma', 'Laboratoriyaya gəlməyə vaxtınız yoxdursa, nümunəni evinizdə və ya iş yerinizdə götürürük.'),
    ('Karqo ilə nümunə göndərmə', 'Bakıdan kənarda olsanız belə, nümunənizi karqo ilə göndərib nəticəni onlayn ala bilərsiniz.'),
]
CORPORATE = [
    ('Kənar laboratoriyalara xidmət', 'Digər laboratoriya və klinikalar üçün istinad laboratoriyası kimi geniş test bazası.'),
    ('Əməkdaşlıq etdiyimiz təşkilatlar', 'Tibb müəssisələri və şirkətlərlə uzunmüddətli tərəfdaşlıq və onlayn nəticə sistemi.'),
    ('Peşə xəstəliklərinin skrininqi', 'İş yerlərində aparılan müayinələr və işçilərin sağlamlığının mütəmadi nəzarəti.'),
    ('Daşıyıcı müayinəsi', 'İrsi xəstəliklərin daşıyıcılığının laborator müayinəsi.'),
]


def cards_html(items, intro):
    out = {}
    for l in ('az', 'en', 'ru'):
        out[l] = f'<p>{intro[l]}</p>' + ''.join(f'<h3>{T(t)[l]}</h3><p>{T(d)[l]}</p>' for t, d in items)
    return out


row = {'id': P_INDIVIDUAL, 'template': 'default', 'image': 'uploads/seed/lab/lab-5.jpg', 'sort': 3, 'status': 1}
with_slug(row, 'title', T('Fərdi xidmətlər'))
i18n(row, 'excerpt', T('Rahatlığınız üçün düşünülmüş xidmətlər.'))
i18n(row, 'content', cards_html(INDIVIDUAL, T('Rahatlığınız üçün düşünülmüş xidmətlər.')))
add('pages', row)

row = {'id': P_CORPORATE, 'template': 'default', 'image': 'uploads/seed/svc/svc-biokimya.jpg', 'sort': 4, 'status': 1}
with_slug(row, 'title', T('Korporativ xidmətlər'))
i18n(row, 'excerpt', T('Tibb müəssisələri, laboratoriyalar və şirkətlər üçün etibarlı tərəfdaş.'))
corp = cards_html(CORPORATE, T('Tibb müəssisələri, laboratoriyalar və şirkətlər üçün etibarlı tərəfdaş.'))
org_t, org_d = T('Təşkilatlar üçün onlayn nəticə'), T('Tərəfdaş səhiyyə müəssisələri nəticələri xüsusi portal vasitəsilə əldə edir.')
portal = T('Portala daxil ol', 'Go to portal', 'Войти в портал')
for l in corp:
    corp[l] += f'<h3>{org_t[l]}</h3><p>{org_d[l]} <a href="https://his.origo.az" target="_blank" rel="noopener">{portal[l]}</a></p>'
i18n(row, 'content', corp)
add('pages', row)

# ------------------------------------------------------------------ Xidmət sahələri
SERVICES = [
    ('Tibbi biokimya', 'svc-biokimya.jpg', 'flask', 'Qan və digər bioloji mayelərdə qlükoza, lipidlər, fermentlər, qaraciyər və böyrək göstəriciləri kimi biokimyəvi parametrlərin təyini.'),
    ('İmmunologiya', 'svc-immunologiya.jpg', 'shield', 'İmmun sistemin vəziyyətinin, autoimmun xəstəliklərin və infeksiyalara qarşı antitellərin müayinəsi.'),
    ('Patologiya', 'svc-patologiya.webp', 'microscope', 'Toxuma və hüceyrə nümunələrinin histoloji və sitoloji müayinəsi ilə dəqiq diaqnoz.'),
    ('Hematologiya və hemostaz', 'svc-hematologiya.jpg', 'droplet', 'Ümumi qan analizi, qan hüceyrələrinin morfologiyası və qanın laxtalanma sisteminin qiymətləndirilməsi.'),
    ('Onkomarkerlər', 'svc-onkomarker.jpg', 'ribbon', 'Şiş markerlərinin təyini ilə onkoloji xəstəliklərin erkən aşkarlanması və müalicənin izlənməsi.'),
    ('Allerqologiya', 'svc-allerqologiya.jpg', 'allergy', 'Qida, tozcuq, ev tozu və digər allergenlərə qarşı həssaslığın laborator təyini.'),
    ('Toksikologiya və dərman monitorinqi', '../lab/lab-2.jpg', 'pill', 'Qanda dərman səviyyələrinin izlənməsi və toksik maddələrin təyini ilə təhlükəsiz müalicə.'),
    ('Hamiləlik və neonatal skrininq', 'svc-hamilelik.jpg', 'baby', 'Hamiləlik dövründə ana və döl sağlamlığının, yenidoğulmuşlarda isə anadangəlmə xəstəliklərin skrininqi.'),
    ('Tibbi mikrobiologiya', 'svc-mikrobiologiya.jpg', 'virus', 'Bakterial və göbələk infeksiyalarının əkmə üsulu ilə aşkarlanması və antibiotiklərə həssaslığın təyini.'),
    ('Molekulyar mikrobiologiya', 'svc-molekulyar.jpg', 'dna', 'PZR və digər molekulyar üsullarla virus və bakteriyaların DNT/RNT səviyyəsində dəqiq təyini.'),
]
svc_more = T('Bu istiqamət üzrə testlərin tam siyahısı, hazırlıq qaydaları və nəticələrin hazır olma müddəti barədə məlumatı test bələdçisindən əldə edə və ya qaynar xətt *1113 vasitəsilə mütəxəssislərimizdən soruşa bilərsiniz.',
             'You can find the full list of tests in this field, preparation rules and turnaround times in our test guide, or ask our specialists via the *1113 hotline.',
             'Полный список тестов по этому направлению, правила подготовки и сроки готовности результатов можно найти в справочнике тестов или уточнить у наших специалистов по горячей линии *1113.')
for i, (title, img, ic, desc) in enumerate(SERVICES, 1):
    row = {'icon': ic, 'image': 'uploads/seed/' + (img[3:] if img.startswith('../') else 'svc/' + img), 'sort': i, 'status': 1}
    with_slug(row, 'title', T(title))
    d = T(desc)
    i18n(row, 'excerpt', d)
    i18n(row, 'content', {l: f'<p>{d[l]}</p><p>{svc_more[l]}</p>' for l in d})
    add('services', row)

# ------------------------------------------------------------------ Filiallar
hours = T('B.e.-C. 08:00-20:00 · Ş. 08:00-18:00', 'Mon-Fri 08:00-20:00 · Sat 08:00-18:00', 'Пн-Пт 08:00-20:00 · Сб 08:00-18:00')
BRANCHES = [
    ('Mərkəzi Laboratoriya', 'Bakı', 'Əhməd Rəcəbli 19R', 'Əhməd Rəcəbli 19R, Bakı', 1, ''),
    ('Gənclik filialı', 'Bakı', 'HB Güven Klinikası', 'HB Güven Klinikası, Bakı', 0, 'uploads/seed/lab/lab-1.jpg'),
    ('Tovuz filialı', 'Tovuz', 'İnci Clinic Tovuz', 'İnci Clinic Tovuz', 0, 'uploads/seed/lab/lab-5.jpg'),
    ('Zaqatala filialı', 'Zaqatala', '', 'İnci Laboratoriyaları Zaqatala', 0, 'uploads/seed/svc/svc-hematologiya.jpg'),
]
for i, (name, city, addr, q, main, img) in enumerate(BRANCHES, 1):
    row = {'phone': '*1113', 'map_query': q, 'image': img, 'is_main': main, 'sort': i, 'status': 1}
    i18n(row, 'name', T(name))
    i18n(row, 'city', T(city))
    i18n(row, 'address', T(addr) if addr else {'az': '', 'en': '', 'ru': ''})
    i18n(row, 'hours', hours)
    add('branches', row)

# ------------------------------------------------------------------ Komanda (incilab.az/komandamiz)
TEAM = [
    ('T.ü.f.d. Dr. Leyla Məmmədova', 'Mərkəz filialı şöbə müdiri', 'PhD Dr. Leyla Mammadova', 'Head of department, Central branch', 'Д.ф.м. д-р Лейла Мамедова', 'Заведующая отделением, Центральный филиал', 1),
    ('Dr. Lalə Qəhrəmanlı', 'Gənclik filialı şöbə müdiri', 'Dr. Lala Gahramanli', 'Head of department, Ganjlik branch', 'Д-р Лала Гахраманлы', 'Заведующая отделением, филиал Гянджлик', 1),
    ('Dr. Xətai Quliyev', 'Şöbə müdiri', 'Dr. Khatai Guliyev', 'Head of department', 'Д-р Хатаи Гулиев', 'Заведующий отделением', 0),
    ('Uzm. Dr. Aynurə Zeynalova', 'Patoloq', 'Spec. Dr. Aynura Zeynalova', 'Pathologist', 'Спец. д-р Айнура Зейналова', 'Патолог', 1),
    ('Dr. Mahirə Nəzirova', 'Patoloq', 'Dr. Mahira Nazirova', 'Pathologist', 'Д-р Махира Назирова', 'Патолог', 1),
    ('Dr. Müslüm Xanalıbəyli', 'Epidemioloq', 'Dr. Muslum Khanalibeyli', 'Epidemiologist', 'Д-р Муслюм Ханалыбейли', 'Эпидемиолог', 0),
    ('Dr. Əfsanə Namazova', 'Keyfiyyətə nəzarət koordinatoru', 'Dr. Afsana Namazova', 'Quality control coordinator', 'Д-р Афсана Намазова', 'Координатор по контролю качества', 0),
    ('Dr. Nicat Səlimzadə', 'Klinik biokimya mütəxəssisi', 'Dr. Nijat Salimzade', 'Clinical biochemistry specialist', 'Д-р Ниджат Салимзаде', 'Специалист по клинической биохимии', 0),
    ('Dr. Vüsalə Əhmədzadə', 'Klinik mikrobiologiya mütəxəssisi', 'Dr. Vusala Ahmadzade', 'Clinical microbiology specialist', 'Д-р Вусала Ахмедзаде', 'Специалист по клинической микробиологии', 0),
    ('Dr. Gülyaz Budaqova', 'Patoloq', 'Dr. Gulyaz Budagova', 'Pathologist', 'Д-р Гюльяз Будагова', 'Патолог', 0),
    ('PhD. Ruqiyyə Səmədzadə', 'Mikrobiologiya mütəxəssisi', 'PhD Rugiyya Samadzade', 'Microbiology specialist', 'PhD Ругия Самедзаде', 'Специалист по микробиологии', 0),
    ('Uzm. Dr. Leyla İbrahimxanlı', 'Klinik biokimya mütəxəssisi', 'Spec. Dr. Leyla Ibrahimkhanli', 'Clinical biochemistry specialist', 'Спец. д-р Лейла Ибрагимханлы', 'Специалист по клинической биохимии', 0),
    ('Dr. Səkinə Ağayeva', 'Klinik biokimya mütəxəssisi', 'Dr. Sakina Agayeva', 'Clinical biochemistry specialist', 'Д-р Сакина Агаева', 'Специалист по клинической биохимии', 0),
    ('Dr. Sevinc Ağakişiyeva', 'Həkim-laborant', 'Dr. Sevinj Agakishiyeva', 'Laboratory physician', 'Д-р Севиндж Агакишиева', 'Врач-лаборант', 0),
    ('Dr. Firuz Mikailov', 'Klinik biokimya mütəxəssisi', 'Dr. Firuz Mikayilov', 'Clinical biochemistry specialist', 'Д-р Фируз Микаилов', 'Специалист по клинической биохимии', 0),
]
photos = sorted((ROOT / 'uploads/seed/team').iterdir())
for i, (n, p, ne, pe, nr, pr, home) in enumerate(TEAM):
    # Gəncə filialı saytdan çıxarıldığı üçün həmin şöbə müdiri deaktiv saxlanılır
    row = {'photo': 'uploads/seed/team/' + photos[i].name, 'home': home, 'sort': i + 1, 'status': 0 if i == 2 else 1}
    i18n(row, 'name', T(n, ne, nr))
    i18n(row, 'position', T(p, pe, pr))
    add('team', row)

# ------------------------------------------------------------------ Xəbərlər
CATS = [T('Xəbərlər', 'News', 'Новости'), T('Məlumatlar', 'Health info', 'Полезно знать'), T('Kampaniya', 'Offers', 'Акции')]
for i, c in enumerate(CATS, 1):
    row = {'sort': i}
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
     T('Klinik laborator diaqnostikanın bütün sahələrində keyfiyyətli və dəqiq xidmət: tam avtomatlaşdırılmış analizatorlar, beynəlxalq standartlar və 4000+ testlik geniş baza.',
       'High-quality, precise services in every field of clinical laboratory diagnostics: fully automated analysers, international standards and a range of 4000+ tests.',
       'Качественные и точные услуги во всех областях клинической лабораторной диагностики: полностью автоматизированные анализаторы, международные стандарты и более 4000 тестов.'),
     T('Onlayn nəticə'), '@results', 'uploads/seed/lab/lab-1.jpg'),
    (T('Xidmət sahələri'), T('Bir damladan dəqiq cavaba', 'From a single drop to a precise answer', 'От одной капли к точному ответу'),
     T('Tibbi biokimyadan molekulyar mikrobiologiyaya qədər 10 laborator istiqamət bir ünvanda.',
       'From medical biochemistry to molecular microbiology: 10 laboratory fields under one roof.',
       'От медицинской биохимии до молекулярной микробиологии: 10 лабораторных направлений в одном месте.'),
     T('Xidmət sahələri'), '@services', 'uploads/seed/lab/lab-5.jpg'),
    (T('Evdə nümunə'), T('Laboratoriya sizin ünvanınızda', 'The laboratory comes to you', 'Лаборатория у вас дома'),
     T('Laboratoriyaya gəlməyə vaxtınız yoxdursa, nümunəni evinizdə və ya iş yerinizdə götürürük.'),
     T('Fərdi xidmətlər'), f'@page:{P_INDIVIDUAL}', 'uploads/seed/lab/lab-4.jpg'),
]
for i, (k, t, s, b, link, img) in enumerate(SLIDES, 1):
    row = {'button_link': link, 'image': img, 'sort': i, 'status': 1}
    i18n(row, 'kicker', k)
    i18n(row, 'title', t)
    i18n(row, 'subtitle', s)
    i18n(row, 'button_text', b)
    add('slides', row)

# ------------------------------------------------------------------ Sürətli keçidlər
QUICK = [
    ('results', T('Onlayn nəticə'), T('Analiz nəticənizi evdən yoxlayın'), '@results', 1),
    ('calendar-check', T('Randevu al', 'Book a visit', 'Записаться'), T('Növbə gözləmədən vaxt seçin'), '@appointment', 0),
    ('clipboard', T('Test bələdçisi'), T('4000+ test haqqında məlumat'), '@tests', 1),
    ('home', T('Evdə nümunə'), T('Nümunəni ünvanınızda götürək'), f'@page:{P_INDIVIDUAL}', 0),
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
     T('EUCAST, CLSI və ISO 15189 tələbləri əsasında keyfiyyətə daxili və xarici nəzarət.',
       'Internal and external quality control based on EUCAST, CLSI and ISO 15189 requirements.',
       'Внутренний и внешний контроль качества по требованиям EUCAST, CLSI и ISO 15189.')),
    ('flask', T('4000+ test', '4000+ tests', 'Более 4000 тестов'),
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
GALLERY = [
    ('uploads/seed/lab/lab-1.jpg', 'lab', T('Analiz prosesi', 'Analysis in progress', 'Процесс анализа'), 1),
    ('uploads/seed/lab/lab-5.jpg', 'lab', T('Nümunələrin qəbulu', 'Sample reception', 'Приём образцов'), 1),
    ('uploads/seed/lab/lab-4.jpg', 'equipment', T('Mikroskopik müayinə', 'Microscopy', 'Микроскопическое исследование'), 1),
    ('uploads/seed/lab/lab-2.jpg', 'equipment', T('Laboratoriya avadanlıqları', 'Laboratory equipment', 'Лабораторное оборудование'), 1),
    ('uploads/seed/svc/svc-biokimya.jpg', 'lab', T('Biokimya laboratoriyası', 'Biochemistry laboratory', 'Биохимическая лаборатория'), 1),
    ('uploads/seed/svc/svc-hematologiya.jpg', 'lab', T('Hematologiya', 'Haematology', 'Гематология'), 0),
    ('uploads/seed/news/konfrans.png', 'events', T('Beynəlxalq konfrans, 2026', 'International conference, 2026', 'Международная конференция, 2026'), 0),
    ('uploads/seed/news/odlar-yurdu-memorandum.jpg', 'events', T('Odlar Yurdu Universiteti ilə memorandum', 'Memorandum with Odlar Yurdu University', 'Меморандум с Университетом Одлар Юрду'), 0),
]
for i, (img, album, cap, home) in enumerate(GALLERY, 1):
    row = {'image': img, 'album': album, 'home': home, 'sort': i, 'status': 1}
    i18n(row, 'caption', cap)
    add('gallery', row)

# ------------------------------------------------------------------ FAQ
FAQS = [
    (T('Analiz verməzdən əvvəl necə hazırlaşmalıyam?', 'How should I prepare before a test?', 'Как подготовиться к сдаче анализов?'),
     T('Əksər qan analizləri üçün səhər saatlarında, 8-12 saatlıq aclıqdan sonra gəlmək tövsiyə olunur. Su içmək olar. Hər testin xüsusi hazırlıq qaydalarını test bələdçisindən və ya qaynar xətt *1113-dən öyrənə bilərsiniz.',
       'For most blood tests we recommend coming in the morning after 8-12 hours of fasting. You may drink water. Specific preparation rules for each test are in the test guide or available via the *1113 hotline.',
       'Для большинства анализов крови рекомендуется приходить утром натощак (8-12 часов без еды). Воду пить можно. Правила подготовки к каждому тесту есть в справочнике тестов или на горячей линии *1113.')),
    (T('Nəticələr nə vaxt hazır olur?', 'When will my results be ready?', 'Когда будут готовы результаты?'),
     T('Rutin analizlərin nəticələri adətən həmin gün hazır olur. Spesifik testlərin müddəti test bələdçisində göstərilib. Nəticə hazır olduqda onu onlayn yoxlaya bilərsiniz.',
       'Routine test results are usually ready the same day. Turnaround times for specialised tests are listed in the test guide. You can check your results online as soon as they are ready.',
       'Результаты рутинных анализов обычно готовы в тот же день. Сроки для специализированных тестов указаны в справочнике тестов. Готовый результат можно проверить онлайн.')),
    (T('Evdə nümunə alma xidmətindən necə istifadə edə bilərəm?', 'How do I book home sampling?', 'Как заказать забор анализов на дому?'),
     T('Randevu formasında "Evdə nümunə alma" seçimini qeyd edin və ya *1113-ə zəng edin. Mütəxəssisimiz razılaşdırılmış vaxtda ünvanınıza gələcək.',
       'Tick "Home sampling" in the booking form or call *1113. Our specialist will come to your address at the agreed time.',
       'Отметьте «Забор на дому» в форме записи или позвоните по номеру *1113. Наш специалист приедет по вашему адресу в согласованное время.')),
    (T('Nəticəmi onlayn necə görə bilərəm?', 'How can I see my results online?', 'Как посмотреть результаты онлайн?'),
     T('Saytın yuxarı hissəsindəki "Onlayn nəticə" bölməsinə daxil olun və nümunə verərkən sizə təqdim olunan məlumatlarla nəticənizi yoxlayın.',
       'Open "Online results" at the top of the site and check your result with the details you were given when your sample was taken.',
       'Перейдите в раздел «Результаты онлайн» вверху сайта и проверьте результат по данным, которые вы получили при сдаче анализа.')),
]
for i, (q, a) in enumerate(FAQS, 1):
    row = {'sort': i, 'status': 1}
    i18n(row, 'question', q)
    i18n(row, 'answer', {l: f'<p>{a[l]}</p>' for l in a})
    add('faqs', row)

# ------------------------------------------------------------------ Menyu
MENU = [
    # (id, parent, label, link, new_tab)
    (1, 0, T('Haqqımızda'), f'@page:{P_ABOUT}', 0),
    (2, 0, T('Xidmətlər'), '@services', 0),
    (3, 0, T('Test bələdçisi'), '@tests', 1),
    (4, 0, T('Xəbərlər'), '@blog', 0),
    (5, 0, T('Filiallar'), '@branches', 0),
    (6, 0, T('Əlaqə'), '@contact', 0),
    (11, 1, T('Biz kimik?'), f'@page:{P_ABOUT}', 0),
    (12, 1, T('Baxışımız və missiyamız', 'Our vision and mission', 'Наше видение и миссия'), f'@page:{P_VISION}', 0),
    (13, 1, T('Komandamız', 'Our team', 'Наша команда'), '@team', 0),
    (14, 1, T('Qalereya', 'Gallery', 'Галерея'), '@gallery', 0),
    (15, 1, T('Suallar', 'FAQ', 'Вопросы и ответы'), '@faq', 0),
    (21, 2, T('Laborator istiqamətlər'), '@services', 0),
    (22, 2, T('Fərdi xidmətlər'), f'@page:{P_INDIVIDUAL}', 0),
    (23, 2, T('Korporativ xidmətlər'), f'@page:{P_CORPORATE}', 0),
    (25, 2, T('Randevu al', 'Book a visit', 'Записаться'), '@appointment', 0),
    (41, 4, T('Xəbərlər'), '@blog', 0),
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
    'logo': 'assets/img/logo.png', 'logo_light': '', 'favicon': 'assets/img/favicon.png',
    'hotline': '*1113', 'phone': '(012) 464 89 20', 'phone2': '', 'whatsapp': '994512294980', 'email': 'info@incilab.az',
    'map_embed': 'https://maps.google.com/maps?q=%C6%8Fhm%C9%99d+R%C9%99c%C9%99bli+19R,+Bak%C4%B1&output=embed',
    'contact_recipient': 'info@incilab.az',
    'results_url': 'https://neticeler.origo.az', 'results_org_url': 'https://his.origo.az', 'booking_url': '',
    'tests_url': 'https://test.incilab.az', 'bulletin_url': 'https://e-bulleten.incilab.az',
    'facebook': 'https://facebook.com/incilaboratoriyalari', 'instagram': 'https://instagram.com/incilaboratoriyalari',
    'youtube': 'https://youtube.com/channel/UCB-Ap8qWDk0yJvkpTc0sm5Q', 'linkedin': '', 'tiktok': '', 'telegram': '',
    'about_image': 'uploads/seed/lab/lab-1.jpg', 'about_badge_value': '2017',
    'stat1_value': '4000+', 'stat2_value': '10', 'stat3_value': '4', 'stat4_value': '50+',
    'video_url': '', 'og_image': 'uploads/seed/lab/lab-1.jpg', 'head_code': '', 'body_code': '',
    'show_quicklinks': '1', 'show_services': '1', 'show_about': '1', 'show_team': '1',
    'show_blog': '1', 'show_lab': '1', 'show_testimonials': '1', 'show_partners': '0', 'show_video': '0',
})
s18('address', T('Əhməd Rəcəbli 19R, Bakı'))
s18('working_hours', hours)
s18('services_kicker', T('Xidmət sahələri'))
s18('services_title', T('Bir damladan dəqiq cavaba', 'From a single drop to a precise answer', 'От одной капли к точному ответу'))
s18('services_text', T('Tibbi biokimyadan molekulyar mikrobiologiyaya qədər 10 laborator istiqamət bir ünvanda.',
                       'From medical biochemistry to molecular microbiology: 10 laboratory fields under one roof.',
                       'От медицинской биохимии до молекулярной микробиологии: 10 лабораторных направлений в одном месте.'))
s18('about_kicker', T('Biz kimik'))
s18('about_title', T('Daim inkişaf edən laboratoriya', 'A laboratory that never stops growing', 'Постоянно развивающаяся лаборатория'))
s18('about_text', T('İnci Laboratoriyaları biokimya, mikrobiologiya, immunologiya və molekulyar genetika sahələrində tam avtomatlaşdırılmış analizatorlarla xidmət göstərir. EUCAST, CLSI və ISO kimi müstəqil qurumların keyfiyyət standartları əsas götürülür.'))
s18('about_points', {l: '\n'.join(T(x)[l] for x in ('Tibbi mikrobiologiya və biokimya mütəxəssisləri', 'Ən son texnologiyalar', 'Geniş test bazası')) + '\n' + T('Onlayn nəticə')[l] for l in ('az', 'en', 'ru')})
s18('about_badge_label', T('ildən', 'founded', 'год основания'))
s18('stat1_label', T('test', 'tests', 'тестов'))
s18('stat2_label', T('laborator istiqamət', 'laboratory fields', 'лабораторных направлений'))
s18('stat3_label', T('filial', 'branches', 'филиала'))
s18('stat4_label', T('əməkdaş', 'staff', 'сотрудников'))
s18('lab_kicker', T('Laboratoriyamız', 'Our laboratory', 'Наша лаборатория'))
s18('lab_title', T('Peşəkarlıq, müasirlik və etibar', 'Professional, modern and reliable', 'Профессионализм, современность и надёжность'))
s18('lab_text', T('Müasir avadanlıqlar, beynəlxalq standartlar və təcrübəli komanda ilə hər nümunəyə eyni diqqətlə yanaşırıq.',
                  'With modern equipment, international standards and an experienced team, we treat every sample with the same care.',
                  'Современное оборудование, международные стандарты и опытная команда: к каждому образцу мы относимся с одинаковым вниманием.'))
s18('meta_title', T('İnci Laboratoriyaları | klinik laborator diaqnostika', 'İnci Laboratories | clinical laboratory diagnostics', 'Лаборатории İnci | клиническая лабораторная диагностика'))
s18('meta_desc', T('İnci Laboratoriyaları: klinik laborator diaqnostikanın bütün sahələrində keyfiyyətli və dəqiq xidmət. 4000+ test, onlayn nəticə, evdə nümunə alma.',
                   'İnci Laboratories: high-quality, precise services in every field of clinical laboratory diagnostics. 4000+ tests, online results, home sampling.',
                   'Лаборатории İnci: качественные и точные услуги во всех областях клинической лабораторной диагностики. Более 4000 тестов, результаты онлайн, забор на дому.'))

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
