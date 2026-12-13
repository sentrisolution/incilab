"""Xidmət sahələrinin, pasiyent və tərəfdaş səhifələrinin məzmunu (az, en, ru).

Tibbi mətnlər laboratoriya komandasının təsdiqindən keçməlidir. Analiz siyahılarında yalnız
test.incilab.az kataloqunda olan testlər göstərilir; hər ad saytdakı analiz axtarışına keçid verir.
"""
from urllib.parse import quote

L = ('az', 'en', 'ru')
TESTS_SEG = {'az': '/analizler', 'en': '/en/tests', 'ru': '/ru/analizy'}


def tlink(l, label, q):
    return f'<a href="{{{{BASE}}}}{TESTS_SEG[l]}?q={quote(q)}">{label}</a>'


H = {
    'what': {'az': 'Nəyi müayinə edirik?', 'en': 'What do we test?', 'ru': 'Что мы исследуем?'},
    'main': {'az': 'Əsas analizlər', 'en': 'Key tests', 'ru': 'Основные анализы'},
    'know': {'az': 'Bilməli olduqlarınız', 'en': 'Good to know', 'ru': 'Важно знать'},
}

# Hər xidmət: başlıq, şəkil, ikon, kataloq sözü, qısa təsvir, "nəyi müayinə edirik", qruplar, qeydlər
# Qrup: (başlıq{az,en,ru}, [(az, en, ru, kataloq sorğusu), ...])
SERVICES = [
    {
        'title': {'az': 'Tibbi biokimya', 'en': 'Medical biochemistry', 'ru': 'Медицинская биохимия'},
        'img': 'svc/svc-biokimya.jpg', 'icon': 'flask', 'q': '',
        'excerpt': {
            'az': 'Qan, sidik və digər bioloji mayelərdə maddələr mübadiləsini və orqanların işini əks etdirən göstəricilərin təyini.',
            'en': 'Measuring markers of metabolism and organ function in blood, urine and other body fluids.',
            'ru': 'Определение показателей обмена веществ и работы органов в крови, моче и других биологических жидкостях.',
        },
        'what': {
            'az': 'Biokimyəvi analizlər qaraciyər, böyrək, mədəaltı vəzi və ürək-damar sisteminin vəziyyəti, karbohidrat və yağ mübadiləsi, mineral və vitamin balansı haqqında məlumat verir. Nəticələr həkimə diaqnozu dəqiqləşdirməyə və müalicənin təsirini izləməyə kömək edir.',
            'en': 'Biochemistry tests show how the liver, kidneys, pancreas and cardiovascular system are working, and give information on carbohydrate and fat metabolism and mineral and vitamin balance. Results help your doctor confirm a diagnosis and monitor treatment.',
            'ru': 'Биохимические анализы показывают состояние печени, почек, поджелудочной железы и сердечно-сосудистой системы, углеводный и жировой обмен, баланс минералов и витаминов. Результаты помогают врачу уточнить диагноз и следить за лечением.',
        },
        'groups': [
            ({'az': 'Karbohidrat mübadiləsi', 'en': 'Carbohydrate metabolism', 'ru': 'Углеводный обмен'},
             [('Qlükoza', 'Glucose', 'Глюкоза', 'qlükoza'), ('HbA1c (qlikozilləşmiş hemoqlobin)', 'HbA1c (glycated haemoglobin)', 'HbA1c (гликированный гемоглобин)', 'HbA1c')]),
            ({'az': 'Lipid profili', 'en': 'Lipid profile', 'ru': 'Липидный профиль'},
             [('Ümumi xolesterol', 'Total cholesterol', 'Общий холестерин', 'xolesterol'), ('LDL xolesterol', 'LDL cholesterol', 'Холестерин ЛПНП', 'LDL xolesterol'), ('HDL xolesterol', 'HDL cholesterol', 'Холестерин ЛПВП', 'HDL'), ('Triqliseridlər', 'Triglycerides', 'Триглицериды', 'triqliserid')]),
            ({'az': 'Qaraciyər və böyrək göstəriciləri', 'en': 'Liver and kidney markers', 'ru': 'Показатели печени и почек'},
             [('ALT', 'ALT', 'АЛТ', 'ALT'), ('AST', 'AST', 'АСТ', 'AST'), ('GGT', 'GGT', 'ГГТ', 'GGT'), ('Bilirubin', 'Bilirubin', 'Билирубин', 'BİLİRUBİN (Total)'), ('Kreatinin', 'Creatinine', 'Креатинин', 'kreatinin'), ('Urea nitrogeni', 'Urea nitrogen', 'Азот мочевины', 'urea')]),
            ({'az': 'Minerallar və vitaminlər', 'en': 'Minerals and vitamins', 'ru': 'Минералы и витамины'},
             [('Dəmir', 'Iron', 'Железо', 'dəmir'), ('Ferritin', 'Ferritin', 'Ферритин', 'ferritin'), ('D vitamini', 'Vitamin D', 'Витамин D', 'vitamin D'), ('B12 vitamini', 'Vitamin B12', 'Витамин B12', 'B12')]),
        ],
        'notes': {
            'az': ['Hazırlıq testə görə fərqlənir: aclıq müddəti və digər şərtlər yuxarıda hər analizin yanında kataloqdan göstərilib. Kataloqda hazırlıq qeyd olunmayıbsa, müraciət zamanı dəqiqləşdirin.', 'Qəbul etdiyiniz dərmanları nümunə verərkən bildirin.'],
            'en': ['Preparation differs by test: fasting time and other conditions are shown next to each test above, from the catalogue. If the catalogue lists none, please check when you apply.', 'Tell us about any medicines you take when giving the sample.'],
            'ru': ['Подготовка зависит от анализа: длительность голодания и другие условия указаны выше рядом с каждым анализом по данным каталога. Если в каталоге подготовка не указана, уточните при обращении.', 'Сообщите о принимаемых лекарствах при сдаче образца.'],
        },
    },
    {
        'title': {'az': 'İmmunologiya', 'en': 'Immunology', 'ru': 'Иммунология'},
        'img': 'svc/svc-immunologiya.jpg', 'icon': 'shield', 'q': 'immunoqlobulin',
        'excerpt': {
            'az': 'İmmun sistemin vəziyyətinin, autoimmun xəstəliklərin və infeksiyalara qarşı anticisimlərin müayinəsi.',
            'en': 'Testing immune status, autoimmune conditions and antibodies to infections.',
            'ru': 'Исследование иммунного статуса, аутоиммунных заболеваний и антител к инфекциям.',
        },
        'what': {
            'az': 'İmmunoloji müayinələr orqanizmin müdafiə sisteminin necə işlədiyini göstərir. Bu bölmədə üç qrup müayinə aparılır: autoanticisimlər (orqanizmin öz toxumalarına qarşı yaranan anticisimlər), immunoqlobulinlər (anticisim siniflərinin miqdarı) və infeksiyalara qarşı anticisimləri və antigenləri təyin edən seroloji müayinələr.',
            'en': 'Immunology tests show how the body\'s defence system is working. We carry out three groups of tests: autoantibodies (antibodies against the body\'s own tissues), immunoglobulins (levels of antibody classes) and serology tests that detect antibodies and antigens related to infections.',
            'ru': 'Иммунологические исследования показывают, как работает защитная система организма. Мы проводим три группы исследований: аутоантитела (антитела к собственным тканям организма), иммуноглобулины (уровень классов антител) и серологические исследования, выявляющие антитела и антигены, связанные с инфекциями.',
        },
        'groups': [
            ({'az': 'Autoanticisimlər', 'en': 'Autoantibodies', 'ru': 'Аутоантитела'},
             [('ANA (antinuklear anticisim)', 'ANA (antinuclear antibody)', 'ANA (антинуклеарные антитела)', 'ANTİ-NUKLEAR ANTİCİSİM'), ('Anti-CCP', 'Anti-CCP', 'Анти-CCP', 'anti-CCP'), ('ENA paneli', 'ENA panel', 'Панель ENA', 'ENA'), ('Toxuma transqlütaminaza anticisimi IgA', 'Tissue transglutaminase antibody IgA', 'Антитела к тканевой трансглутаминазе IgA', 'transqlütaminaza')]),
            ({'az': 'İmmunoqlobulinlər', 'en': 'Immunoglobulins', 'ru': 'Иммуноглобулины'},
             [('İmmunoqlobulin A (IgA)', 'Immunoglobulin A (IgA)', 'Иммуноглобулин A (IgA)', 'IgA'), ('İmmunoqlobulin G (IgG)', 'Immunoglobulin G (IgG)', 'Иммуноглобулин G (IgG)', 'IgG'), ('İmmunoqlobulin M (IgM)', 'Immunoglobulin M (IgM)', 'Иммуноглобулин M (IgM)', 'IgM'), ('Ümumi IgE', 'Total IgE', 'Общий IgE', 'IgE')]),
            ({'az': 'Seroloji müayinələr', 'en': 'Serology', 'ru': 'Серологические исследования'},
             [('HBsAg (hepatit B səthi antigeni)', 'HBsAg (hepatitis B surface antigen)', 'HBsAg (поверхностный антиген гепатита B)', 'HBsAg'), ('Anti-HCV', 'Anti-HCV', 'Анти-HCV', 'anti-HCV'), ('Rubella anticisimləri', 'Rubella antibodies', 'Антитела к краснухе', 'RUBELLA ANTİCİSİMLƏRİ IgM və IgG'), ('Toksoplazma anticisimləri', 'Toxoplasma antibodies', 'Антитела к токсоплазме', 'toksoplazma anticisimləri')]),
        ],
        'notes': {
            'az': ['Anticisimin aşkarlanması həmişə aktiv xəstəlik demək deyil. Nəticə şikayətlər və digər müayinələrlə birlikdə həkim tərəfindən qiymətləndirilir.'],
            'en': ['A positive antibody result does not always mean active disease. Your doctor interprets the result together with your symptoms and other tests.'],
            'ru': ['Обнаружение антител не всегда означает активное заболевание. Врач оценивает результат вместе с жалобами и другими исследованиями.'],
        },
    },
    {
        'title': {'az': 'Patologiya', 'en': 'Pathology', 'ru': 'Патология'},
        'img': 'svc/svc-patologiya.webp', 'icon': 'microscope', 'q': '',
        'excerpt': {
            'az': 'Toxuma nümunələrinin histoloji və hüceyrə nümunələrinin sitoloji müayinəsi.',
            'en': 'Histology of tissue samples and cytology of cell samples.',
            'ru': 'Гистологическое исследование тканей и цитологическое исследование клеточного материала.',
        },
        'what': {
            'az': 'Patoloji müayinə həkimin göndərişi ilə götürülmüş materialın mikroskop altında öyrənilməsidir. Nəticə patoloq həkim tərəfindən hazırlanır və müalicə edən həkimə diaqnozun dəqiqləşdirilməsində kömək edir.',
            'en': 'A pathology examination is the microscopic study of material taken on a doctor\'s referral. The report is prepared by a pathologist and helps the treating doctor confirm the diagnosis.',
            'ru': 'Патологическое исследование это изучение под микроскопом материала, взятого по направлению врача. Заключение готовит врач-патолог, оно помогает лечащему врачу уточнить диагноз.',
        },
        'optional_html': {
            'az': '<h3>İmmunohistokimyəvi müayinə</h3><p>Histoloji müayinədən sonra lazım olduqda toxuma kəsiklərində xüsusi zülalların anticisimlərlə təyini. Şişin mənşəyini və növünü dəqiqləşdirməyə kömək edir; hansı markerlərin lazım olduğuna patoloq və müalicə edən həkim qərar verir.</p>'
                  '<h3>İkinci rəy</h3><p>Başqa laboratoriyada hazırlanmış preparatların (şüşələr və parafin bloklar) patoloq tərəfindən yenidən qiymətləndirilməsi. Müraciət zamanı əvvəlki rəyin surəti və preparatlar təqdim olunur.</p>',
            'en': '<h3>Immunohistochemistry</h3><p>When needed after histology, specific proteins are detected in tissue sections with antibodies. This helps clarify the origin and type of a tumour; the pathologist and treating doctor decide which markers are needed.</p>'
                  '<h3>Second opinion</h3><p>A pathologist re-examines slides and paraffin blocks prepared at another laboratory. Please bring a copy of the previous report together with the slides and blocks.</p>',
            'ru': '<h3>Иммуногистохимическое исследование</h3><p>При необходимости после гистологии в срезах ткани с помощью антител определяются специфические белки. Это помогает уточнить происхождение и тип опухоли; какие маркеры нужны, решают патолог и лечащий врач.</p>'
                  '<h3>Второе мнение</h3><p>Патолог повторно оценивает стёкла и парафиновые блоки, подготовленные в другой лаборатории. При обращении предоставьте копию предыдущего заключения вместе со стёклами и блоками.</p>',
        },
        'where_note': {
            'az': 'Patoloji materialın hansı filialda və hansı saatlarda qəbul olunduğunu təhvildən əvvəl qaynar xətt vasitəsilə dəqiqləşdirin.',
            'en': 'Before delivering pathology material, please check with our hotline which branch accepts it and at what times.',
            'ru': 'Перед доставкой патологического материала уточните по горячей линии, в каком филиале и в какие часы его принимают.',
        },
        'groups_html': {
            'az': '<h3>Histoloji müayinə</h3><p>Biopsiya və əməliyyat zamanı götürülmüş toxuma nümunələrinin mikroskopik müayinəsi.</p>'
                  '<h3>Sitoloji müayinə</h3><p>Yaxmalarda, punksiya materialında və bioloji mayelərdə hüceyrələrin müayinəsi.</p>',
            'en': '<h3>Histology</h3><p>Microscopic examination of tissue samples taken by biopsy or during surgery.</p>'
                  '<h3>Cytology</h3><p>Examination of cells in smears, fine needle aspirates and body fluids.</p>',
            'ru': '<h3>Гистологическое исследование</h3><p>Микроскопическое исследование тканей, взятых при биопсии или операции.</p>'
                  '<h3>Цитологическое исследование</h3><p>Исследование клеток в мазках, пунктатах и биологических жидкостях.</p>',
        },
        'notes': {
            'az': ['Material həkimin göndərişi ilə və göndəriş vərəqəsi doldurulmuş halda təhvil verilir.', 'Toxuma nümunəsi uyğun fiksasiya məhlulunda, sitoloji material isə laboratoriyanın göstərdiyi qabda gətirilir; qabı və daşınma şərtlərini əvvəlcədən soruşun.'],
            'en': ['Material is accepted with a doctor\'s referral and a completed request form.', 'Tissue is brought in a suitable fixative and cytology material in the container the laboratory specifies; ask about the container and transport conditions in advance.'],
            'ru': ['Материал принимается по направлению врача с заполненным бланком направления.', 'Ткань доставляется в подходящем фиксирующем растворе, цитологический материал в контейнере, указанном лабораторией; уточните контейнер и условия доставки заранее.'],
        },
    },
    {
        'title': {'az': 'Hematologiya və hemostaz', 'en': 'Haematology and haemostasis', 'ru': 'Гематология и гемостаз'},
        'img': 'svc/svc-hematologiya.jpg', 'icon': 'droplet', 'q': 'tam qan',
        'excerpt': {
            'az': 'Ümumi qan müayinələri və qanın laxtalanma sisteminin qiymətləndirilməsi.',
            'en': 'Blood counts and assessment of the blood clotting system.',
            'ru': 'Общие исследования крови и оценка системы свёртывания.',
        },
        'what': {
            'az': 'Hematoloji müayinələr qan hüceyrələrinin sayını və xüsusiyyətlərini, hemostaz müayinələri isə qanın laxtalanma qabiliyyətini qiymətləndirir. Bu analizlər anemiya, iltihab, qanaxma və tromboz meylinin araşdırılmasında, həmçinin qanı durulaşdıran müalicənin izlənməsində istifadə olunur.',
            'en': 'Haematology tests assess the number and features of blood cells, while haemostasis tests assess how well the blood clots. They are used to investigate anaemia, inflammation, bleeding and clotting tendencies, and to monitor anticoagulant treatment.',
            'ru': 'Гематологические исследования оценивают количество и свойства клеток крови, а исследования гемостаза способность крови свёртываться. Они применяются при обследовании анемии, воспаления, кровоточивости и склонности к тромбозам, а также для контроля антикоагулянтной терапии.',
        },
        'groups': [
            ({'az': 'Ümumi qan müayinələri', 'en': 'Blood counts', 'ru': 'Общие исследования крови'},
             [('Tam qan sayılması (hemoqram)', 'Complete blood count', 'Общий анализ крови (гемограмма)', 'tam qan sayılması'), ('Hemoqlobin', 'Haemoglobin', 'Гемоглобин', 'hemoqlobin'), ('Retikulosit sayı', 'Reticulocyte count', 'Ретикулоциты', 'retikulosit'), ('Eritrositlərin çökmə sürəti (EÇS)', 'Erythrocyte sedimentation rate (ESR)', 'СОЭ', 'EÇS')]),
            ({'az': 'Laxtalanma (hemostaz) müayinələri', 'en': 'Clotting (haemostasis) tests', 'ru': 'Исследования свёртывания (гемостаз)'},
             [('Protrombin zamanı (INR ilə)', 'Prothrombin time (with INR)', 'Протромбиновое время (с МНО)', 'protrombin zamanı'), ('aPTT', 'aPTT', 'АЧТВ', 'APTT'), ('Fibrinogen', 'Fibrinogen', 'Фибриноген', 'fibrinogen'), ('D-dimer', 'D-dimer', 'D-димер', 'D-dimer')]),
        ],
        'notes': {
            'az': ['Qanı durulaşdıran və ya digər dərmanlar qəbul edirsinizsə, bunu nümunə verərkən bildirin.', 'Dərmanı həkiminizlə məsləhətləşmədən dayandırmayın və dozasını dəyişməyin.'],
            'en': ['Tell us if you take anticoagulants or other medicines when you give the sample.', 'Do not stop a medicine or change its dose without talking to your doctor.'],
            'ru': ['Если вы принимаете антикоагулянты или другие лекарства, сообщите об этом при сдаче образца.', 'Не прекращайте приём лекарства и не меняйте дозу без консультации с врачом.'],
        },
    },
    {
        'title': {'az': 'Onkomarkerlər', 'en': 'Tumour markers', 'ru': 'Онкомаркеры'},
        'img': 'svc/svc-onkomarker.jpg', 'icon': 'ribbon', 'q': 'kanser antigen',
        'excerpt': {
            'az': 'Şiş markerlərinin təyini: əsasən diaqnozu qoyulmuş xəstəliyin müalicəsinin və gedişinin izlənməsi üçün.',
            'en': 'Tumour marker tests, mainly used to monitor treatment and the course of a diagnosed disease.',
            'ru': 'Определение онкомаркеров, в основном для контроля лечения и течения установленного заболевания.',
        },
        'what': {
            'az': 'Onkomarkerlər qanda ölçülən müəyyən zülallardır. Onlar həkimin göstərişi ilə, əsasən diaqnozu qoyulmuş xəstəliyin müalicəyə cavabının və təkrarlanma ehtimalının izlənməsində, bəzi hallarda isə digər müayinələrlə birlikdə diaqnostik araşdırmada istifadə olunur.',
            'en': 'Tumour markers are certain proteins measured in the blood. They are requested by a doctor, mainly to follow the response to treatment and possible recurrence of a diagnosed disease, and in some cases as part of a wider diagnostic work-up.',
            'ru': 'Онкомаркеры это определённые белки, измеряемые в крови. Их назначает врач, в основном для контроля ответа на лечение и возможного рецидива установленного заболевания, а в ряде случаев в составе более широкого обследования.',
        },
        'groups': [
            ({'az': 'Əsas onkomarkerlər', 'en': 'Common tumour markers', 'ru': 'Основные онкомаркеры'},
             [('PSA (prostat-spesifik antigen)', 'PSA (prostate-specific antigen)', 'ПСА (простатспецифический антиген)', 'PSA'), ('CEA', 'CEA', 'РЭА (CEA)', 'CEA'), ('CA 125', 'CA 125', 'CA 125', 'CA 125'), ('CA 15-3', 'CA 15-3', 'CA 15-3', 'CA 15-3'), ('CA 19-9', 'CA 19-9', 'CA 19-9', 'CA 19-9'), ('AFP (alfa-fetoprotein)', 'AFP (alpha-fetoprotein)', 'АФП (альфа-фетопротеин)', 'AFP')]),
        ],
        'notes': {
            'az': ['Hər markerin yanında göstərilən istifadə məqsədi laboratoriyanın test kataloqundan götürülüb; başqa məqsədlə tətbiq edilməsinə həkim qərar verir.', 'Onkomarkerin yüksək olması xərçəng diaqnozu deyil, normal olması isə xəstəliyi istisna etmir: səviyyə iltihab və digər səbəblərdən də dəyişə bilər.', 'Bu testlər həkimin göstərişi ilə aparılır və nəticə klinik müayinə ilə birlikdə qiymətləndirilir.'],
            'en': ['The purpose shown next to each marker comes from the laboratory test catalogue; any other use is your doctor\'s decision.', 'A raised tumour marker is not a cancer diagnosis, and a normal level does not rule out disease: levels can also change with inflammation and other causes.', 'These tests are done on a doctor\'s referral and the result is interpreted together with a clinical examination.'],
            'ru': ['Цель применения рядом с каждым маркером взята из каталога тестов лаборатории; о другом применении решает врач.', 'Повышенный онкомаркер не является диагнозом рака, а нормальный уровень не исключает заболевания: уровень может меняться и при воспалении, и по другим причинам.', 'Эти анализы проводятся по назначению врача, результат оценивается вместе с клиническим осмотром.'],
        },
    },
    {
        'title': {'az': 'Allerqologiya', 'en': 'Allergology', 'ru': 'Аллергология'},
        'img': 'svc/svc-allerqologiya.jpg', 'icon': 'allergy', 'q': 'IgE',
        'excerpt': {
            'az': 'Qida, tozcuq, ev tozu və digər allergenlərə qarşı həssaslığın qanda IgE anticisimləri ilə təyini.',
            'en': 'Testing sensitivity to food, pollen, house dust and other allergens through IgE antibodies in the blood.',
            'ru': 'Определение чувствительности к пищевым, пыльцевым, бытовым и другим аллергенам по IgE-антителам в крови.',
        },
        'what': {
            'az': 'Allerqoloji müayinələrdə qanda ümumi IgE və konkret allergenlərə qarşı spesifik IgE anticisimləri ölçülür. Bu, şikayətlərə səbəb ola biləcək allergenləri müəyyənləşdirməyə kömək edir.',
            'en': 'Allergy tests measure total IgE and specific IgE antibodies to particular allergens in the blood. This helps identify allergens that may be causing symptoms.',
            'ru': 'При аллергологических исследованиях в крови измеряют общий IgE и специфические IgE-антитела к конкретным аллергенам. Это помогает выявить аллергены, которые могут вызывать жалобы.',
        },
        'groups': [
            ({'az': 'Allergiya testləri', 'en': 'Allergy tests', 'ru': 'Аллергологические тесты'},
             [('Ümumi IgE', 'Total IgE', 'Общий IgE', 'IgE'), ('Spesifik IgE', 'Specific IgE', 'Специфический IgE', 'spesifik IgE'), ('İnhalyasion allergenlər paneli', 'Inhalant allergen panel', 'Панель ингаляционных аллергенов', 'inhalyasion allergen')]),
        ],
        'notes': {
            'az': ['Spesifik IgE-nin aşkarlanması həmin allergenə həssaslığı göstərir, lakin təkbaşına klinik allergiya diaqnozu deyil. Nəticəni şikayətlərinizlə birlikdə həkim (allerqoloq) qiymətləndirir.'],
            'en': ['A positive specific IgE shows sensitisation to that allergen, but on its own it is not a clinical diagnosis of allergy. A doctor (allergist) interprets the result together with your symptoms.'],
            'ru': ['Выявление специфического IgE говорит о сенсибилизации к аллергену, но само по себе не является клиническим диагнозом аллергии. Результат вместе с жалобами оценивает врач-аллерголог.'],
        },
    },
    {
        'title': {'az': 'Toksikologiya və dərman monitorinqi', 'en': 'Toxicology and drug monitoring', 'ru': 'Токсикология и лекарственный мониторинг'},
        'img': 'lab/lab-2.jpg', 'icon': 'pill', 'q': '',
        'excerpt': {
            'az': 'İki ayrı xidmət: müalicə zamanı qanda dərman səviyyəsinin izlənməsi və toksik maddələrin təyini.',
            'en': 'Two separate services: monitoring drug levels during treatment and testing for toxic substances.',
            'ru': 'Две отдельные услуги: контроль уровня лекарств во время лечения и определение токсичных веществ.',
        },
        'what': {
            'az': '<b>Terapevtik dərman monitorinqi</b> müalicə alan pasiyentin qanında dərmanın səviyyəsini ölçür ki, həkim dozanın effektiv və təhlükəsiz olub-olmadığını qiymətləndirsin. <b>Toksikologiya</b> isə ağır metallar kimi orqanizmə zərərli maddələrin təyinidir.',
            'en': '<b>Therapeutic drug monitoring</b> measures the level of a medicine in the blood of a patient on treatment, so the doctor can check that the dose is effective and safe. <b>Toxicology</b> tests detect substances harmful to the body, such as heavy metals.',
            'ru': '<b>Терапевтический лекарственный мониторинг</b> измеряет уровень препарата в крови пациента во время лечения, чтобы врач оценил эффективность и безопасность дозы. <b>Токсикология</b> это определение вредных для организма веществ, например тяжёлых металлов.',
        },
        'groups': [
            ({'az': 'Terapevtik dərman monitorinqi', 'en': 'Therapeutic drug monitoring', 'ru': 'Терапевтический лекарственный мониторинг'},
             [('Diqoksin', 'Digoxin', 'Дигоксин', 'diqoksin'), ('Valproy turşusu', 'Valproic acid', 'Вальпроевая кислота', 'valproy'), ('Litium', 'Lithium', 'Литий', 'litium'), ('Fenobarbital', 'Phenobarbital', 'Фенобарбитал', 'fenobarbital')]),
            ({'az': 'Toksikologiya', 'en': 'Toxicology', 'ru': 'Токсикология'},
             [('Qurğuşun', 'Lead', 'Свинец', 'qurğuşun'), ('Civə', 'Mercury', 'Ртуть', 'civə')]),
        ],
        'notes': {
            'az': ['Dərman monitorinqində nümunənin vaxtı (növbəti dozadan əvvəl və ya sonra) nəticəyə təsir edir; vaxtı həkiminizlə dəqiqləşdirin.', 'Dərmanın dozasını özbaşına dəyişməyin.'],
            'en': ['For drug monitoring, the timing of the sample (before or after the next dose) affects the result; agree the timing with your doctor.', 'Do not change the dose of your medicine on your own.'],
            'ru': ['При лекарственном мониторинге время взятия образца (до или после очередной дозы) влияет на результат; согласуйте его с врачом.', 'Не меняйте дозу препарата самостоятельно.'],
        },
    },
    {
        'title': {'az': 'Hamiləlik və neonatal skrininq', 'en': 'Pregnancy and newborn screening', 'ru': 'Скрининг беременных и новорождённых'},
        'img': 'svc/svc-hamilelik.jpg', 'icon': 'baby', 'q': 'prenatal',
        'excerpt': {
            'az': 'Hamiləlik dövründə ana və döl sağlamlığının, yenidoğulmuşlarda isə anadangəlmə xəstəliklərin skrininqi.',
            'en': 'Screening for mother and baby during pregnancy, and for congenital conditions in newborns.',
            'ru': 'Скрининг здоровья матери и плода во время беременности и врождённых заболеваний у новорождённых.',
        },
        'what': {
            'az': 'Bu bölmə iki ayrı istiqaməti əhatə edir: hamiləlik dövründə aparılan prenatal müayinələr və yenidoğulmuş körpələrdə aparılan neonatal skrininq.',
            'en': 'This section covers two separate areas: prenatal tests during pregnancy and newborn screening for babies.',
            'ru': 'Раздел включает два отдельных направления: пренатальные исследования во время беременности и неонатальный скрининг новорождённых.',
        },
        'groups': [
            ({'az': 'Hamiləlik dövründə: infeksiya müayinələri', 'en': 'During pregnancy: infection tests', 'ru': 'Во время беременности: исследования на инфекции'},
             [('Rubella anticisimləri', 'Rubella antibodies', 'Антитела к краснухе', 'RUBELLA ANTİCİSİMLƏRİ IgM və IgG'), ('Toksoplazma anticisimləri', 'Toxoplasma antibodies', 'Антитела к токсоплазме', 'toksoplazma anticisimləri')]),
            ({'az': 'Hamiləlik dövründə: prenatal genetik diaqnostika (skrininq deyil)', 'en': 'During pregnancy: prenatal genetic diagnosis (not screening)', 'ru': 'Во время беременности: пренатальная генетическая диагностика (не скрининг)'},
             [('Prenatal diaqnoz', 'Prenatal diagnosis', 'Пренатальная диагностика', 'prenatal diaqnoz')]),
            ({'az': 'Yenidoğulmuş körpələrdə: neonatal skrininq', 'en': 'In newborns: newborn screening', 'ru': 'У новорождённых: неонатальный скрининг'},
             [('Neonatal TSH', 'Neonatal TSH', 'Неонатальный ТТГ', 'neonatal TSH')]),
        ],
        'notes': {
            'az': ['Skrininq testi xəstəliyin olub-olmadığını deyil, ehtimalını qiymətləndirir. "Yüksək risk" nəticəsi xəstəlik olduğu demək deyil, "aşağı risk" isə onu tam istisna etmir.', 'Skrininqdə risk aşkarlanarsa, diaqnoz üçün təsdiqedici müayinə və həkim (hamiləlikdə mama-ginekoloq və ya genetik, yenidoğulmuşda pediatr) məsləhəti lazımdır.', 'Prenatal genetik diaqnostika skrininqdən fərqlidir: ailədə məlum irsi xəstəlik olduqda həkimin göstərişi ilə aparılır.'],
            'en': ['A screening test estimates the likelihood of a condition; it does not show whether the condition is present. A "high risk" result does not mean the condition is present, and "low risk" does not fully rule it out.', 'If screening shows a risk, a confirmatory test and medical advice (an obstetrician or geneticist in pregnancy, a paediatrician for a newborn) are needed for a diagnosis.', 'Prenatal genetic diagnosis is different from screening: it is done on a doctor\'s referral when a known inherited condition runs in the family.'],
            'ru': ['Скрининговый тест оценивает вероятность заболевания, а не его наличие. Результат «высокий риск» не означает, что заболевание есть, а «низкий риск» не исключает его полностью.', 'Если скрининг выявил риск, для диагноза нужны подтверждающее исследование и консультация врача (при беременности акушера-гинеколога или генетика, у новорождённого педиатра).', 'Пренатальная генетическая диагностика отличается от скрининга: она проводится по направлению врача при известном наследственном заболевании в семье.'],
        },
    },
    {
        'title': {'az': 'Tibbi mikrobiologiya', 'en': 'Medical microbiology', 'ru': 'Медицинская микробиология'},
        'img': 'svc/svc-mikrobiologiya.jpg', 'icon': 'virus', 'q': 'kultura',
        'excerpt': {
            'az': 'Bakterial və göbələk infeksiyalarının kultural müayinə (mikrobioloji əkmə) ilə aşkarlanması və antibiotiklərə həssaslığın təyini.',
            'en': 'Detecting bacterial and fungal infections by culture and testing antibiotic susceptibility.',
            'ru': 'Выявление бактериальных и грибковых инфекций культуральным методом (посев) и определение чувствительности к антибиотикам.',
        },
        'what': {
            'az': 'Kultural müayinədə (mikrobioloji əkmədə) nümunə xüsusi qidalı mühitə əkilir, törəyən mikroorqanizm müəyyənləşdirilir və lazım olduqda onun antibiotiklərə həssaslığı (antibioqram) təyin edilir. Bu, həkimə uyğun müalicəni seçməyə kömək edir.',
            'en': 'In a culture test the sample is placed on special growth media, any organism that grows is identified and, where needed, its antibiotic susceptibility (antibiogram) is tested. This helps the doctor choose the right treatment.',
            'ru': 'При культуральном исследовании (посеве) образец помещают на питательную среду, выросший микроорганизм идентифицируют и при необходимости определяют его чувствительность к антибиотикам (антибиотикограмма). Это помогает врачу выбрать лечение.',
        },
        'groups': [
            ({'az': 'Kultural müayinələr', 'en': 'Cultures', 'ru': 'Посевы'},
             [('Yara kulturası', 'Wound culture', 'Посев из раны', 'yara kulturası'), ('Bəlğəm kulturası', 'Sputum culture', 'Посев мокроты', 'bəlğəm kulturası'), ('Vaginal kultura', 'Vaginal culture', 'Посев из влагалища', 'vaginal kultura'), ('Vərəm kulturası', 'Mycobacterial (TB) culture', 'Посев на микобактерии туберкулёза', 'vərəm kulturası')]),
            ({'az': 'Mikroskopiya və həssaslıq', 'en': 'Microscopy and susceptibility', 'ru': 'Микроскопия и чувствительность'},
             [('Qram boyalı preparat', 'Gram stain', 'Окраска по Граму', 'qram boyalı'), ('Antibioqram', 'Antibiogram', 'Антибиотикограмма', 'antibioqram')]),
        ],
        'notes': {
            'az': ['Mümkünsə, nümunə antibiotik qəbuluna başlamazdan əvvəl verilməlidir.', 'Antibiotiki həkimin göstərişi olmadan başlamayın və dayandırmayın.', 'Steril nümunə qabını və götürülmə qaydasını nümunə qəbul məntəqəsindən öyrənin.'],
            'en': ['Where possible, give the sample before starting antibiotics.', 'Do not start or stop antibiotics without your doctor\'s advice.', 'Ask at the collection point for a sterile container and how to collect the sample.'],
            'ru': ['По возможности сдайте образец до начала приёма антибиотиков.', 'Не начинайте и не прекращайте приём антибиотиков без назначения врача.', 'Стерильный контейнер и правила сбора уточните в пункте приёма.'],
        },
    },
    {
        'title': {'az': 'Molekulyar mikrobiologiya', 'en': 'Molecular microbiology', 'ru': 'Молекулярная микробиология'},
        'img': 'svc/svc-molekulyar.jpg', 'icon': 'dna', 'q': 'PZR',
        'excerpt': {
            'az': 'Polimeraza zəncir reaksiyası (PZR; PCR) ilə virus və bakteriyaların genetik materialının təyini.',
            'en': 'Detecting the genetic material of viruses and bacteria by polymerase chain reaction (PCR).',
            'ru': 'Определение генетического материала вирусов и бактерий методом полимеразной цепной реакции (ПЦР).',
        },
        'what': {
            'az': 'Bu bölmədə polimeraza zəncir reaksiyası (PZR; PCR) və digər molekulyar üsullarla infeksiya törədicilərinin DNT və ya RNT-si aşkarlanır, bəzi hallarda isə onların miqdarı (virus yükü) və genotipi təyin edilir. Bölmə infeksiyaların molekulyar diaqnostikası ilə məhdudlaşır; irsi xəstəliklərin müayinəsi "Tibbi genetika" bölməsindədir.',
            'en': 'Here polymerase chain reaction (PCR) and other molecular methods are used to detect the DNA or RNA of infectious agents and, in some cases, to measure their amount (viral load) and genotype. This section covers the molecular diagnosis of infections only; tests for inherited conditions are in "Medical genetics".',
            'ru': 'Здесь методом полимеразной цепной реакции (ПЦР) и другими молекулярными методами выявляют ДНК или РНК возбудителей инфекций, а в ряде случаев определяют их количество (вирусную нагрузку) и генотип. Раздел охватывает только молекулярную диагностику инфекций; исследования наследственных заболеваний в разделе «Медицинская генетика».',
        },
        'groups': [
            ({'az': 'Virus infeksiyaları', 'en': 'Viral infections', 'ru': 'Вирусные инфекции'},
             [('HBV DNT (PZR)', 'HBV DNA (PCR)', 'ДНК HBV (ПЦР)', 'HBV DNT'), ('HCV RNT', 'HCV RNA', 'РНК HCV', 'HCV RNT'), ('HPV PZR və genotip təyini', 'HPV PCR and genotyping', 'ПЦР и генотипирование HPV', 'HPV'), ('CMV PZR', 'CMV PCR', 'ПЦР CMV', 'CMV PZR')]),
            ({'az': 'Bakterial infeksiyalar', 'en': 'Bacterial infections', 'ru': 'Бактериальные инфекции'},
             [('Chlamydia trachomatis (PZR)', 'Chlamydia trachomatis (PCR)', 'Chlamydia trachomatis (ПЦР)', 'chlamydia trachomatis'), ('Vərəmin molekulyar diaqnozu', 'Molecular TB test', 'Молекулярная диагностика туберкулёза', 'vərəmin molekulyar')]),
        ],
        'notes': {
            'az': ['PZR törədicinin genetik materialını aşkarlayır. O, mikrobun canlı olub-olmadığını və antibiotiklərə həssaslığını həmişə göstərmir; bunun üçün kultural müayinə lazım ola bilər.'],
            'en': ['PCR detects the genetic material of an organism. It does not always show whether the organism is alive or which antibiotics will work; a culture may be needed for that.'],
            'ru': ['ПЦР выявляет генетический материал возбудителя. Он не всегда показывает, жив ли микроорганизм и к каким антибиотикам он чувствителен; для этого может понадобиться посев.'],
        },
    },
    {
        'title': {'az': 'Tibbi genetika', 'en': 'Medical genetics', 'ru': 'Медицинская генетика'},
        'img': 'lab/lab-4.jpg', 'icon': 'cells', 'q': 'mutasiya',
        'excerpt': {
            'az': 'İrsi xəstəliklərin və daşıyıcılığın, xromosom dəyişikliklərinin genetik müayinəsi.',
            'en': 'Genetic testing for inherited conditions, carrier status and chromosome changes.',
            'ru': 'Генетические исследования наследственных заболеваний, носительства и хромосомных изменений.',
        },
        'what': {
            'az': 'Genetik müayinələr irsi xəstəliklərə səbəb olan mutasiyaları, daşıyıcılığı və xromosom dəyişikliklərini aşkarlamağa kömək edir. Müayinə həkimin göstərişi ilə aparılır və nəticə genetik məsləhətlə birlikdə qiymətləndirilməlidir.',
            'en': 'Genetic tests help detect mutations that cause inherited conditions, carrier status and chromosome changes. Testing is done on a doctor\'s referral and the result should be discussed with genetic counselling.',
            'ru': 'Генетические исследования помогают выявить мутации, вызывающие наследственные заболевания, носительство и хромосомные изменения. Исследование проводится по направлению врача, результат следует обсуждать на генетической консультации.',
        },
        'groups': [
            ({'az': 'Mutasiya analizləri', 'en': 'Mutation analysis', 'ru': 'Анализ мутаций'},
             [('Beta-talasemiya mutasiya analizi', 'Beta-thalassaemia mutation analysis', 'Анализ мутаций бета-талассемии', 'beta-talasemiya'), ('Kistik fibroz mutasiya analizi', 'Cystic fibrosis mutation analysis', 'Анализ мутаций муковисцидоза', 'KİSTİK FİBROZ (CF) MUTASİYA ANALİZİ'), ('SMA mutasiya analizi', 'SMA mutation analysis', 'Анализ мутаций СМА', 'SMA mutasiya'), ('Faktor V Leiden mutasiya analizi', 'Factor V Leiden mutation analysis', 'Анализ мутации фактора V Лейден', 'faktor V leiden'), ('Protrombin gen mutasiya analizi', 'Prothrombin gene mutation analysis', 'Анализ мутации гена протромбина', 'protrombin gen')]),
            ({'az': 'Xromosom müayinələri', 'en': 'Chromosome tests', 'ru': 'Хромосомные исследования'},
             [('Kariotip analizi', 'Karyotype analysis', 'Кариотипирование', 'kariotip')]),
        ],
        'notes': {
            'az': ['Genetik nəticə yalnız müayinə olunan dəyişiklikləri göstərir. Nəticənin mənası, ailə üzvləri üçün əhəmiyyəti həkim və ya genetik məsləhətçi ilə müzakirə olunmalıdır.'],
            'en': ['A genetic result only covers the changes that were tested. Discuss what it means for you and your family with a doctor or genetic counsellor.'],
            'ru': ['Генетический результат касается только исследованных изменений. Его значение для вас и членов семьи обсудите с врачом или генетическим консультантом.'],
        },
    },
]


def service_html(svc):
    out = {}
    for l in L:
        h = f'<h2>{H["what"][l]}</h2><p>{svc["what"][l]}</p><h2>{H["main"][l]}</h2>'
        if 'groups_html' in svc:
            h += svc['groups_html'][l]
        else:
            for title, tests in svc['groups']:
                items = ''.join('<li>' + tlink(l, t[L.index(l)], t[3]) + '</li>' for t in tests)
                h += f'<h3>{title[l]}</h3><ul>{items}</ul>'
        h += f'<h2>{H["know"][l]}</h2><ul>' + ''.join(f'<li>{n}</li>' for n in svc['notes'][l]) + '</ul>'
        out[l] = h
    return out


# ---------------------------------------------------------------- Evdə nümunə
HOME_SAMPLING = {
    'title': {'az': 'Evdə nümunə alma', 'en': 'Home sampling', 'ru': 'Забор анализов на дому'},
    'slug': {'az': 'evde-numune', 'en': 'home-sampling', 'ru': 'zabor-na-domu'},
    'excerpt': {
        'az': 'Laboratoriyaya gəlməyə imkanınız yoxdursa, nümunəni evinizdə və ya iş yerinizdə götürürük.',
        'en': 'If you cannot come to the laboratory, we collect your sample at home or at work.',
        'ru': 'Если вы не можете приехать в лабораторию, мы возьмём образец у вас дома или на работе.',
    },
    'content': {
        'az': '<p>Mütəxəssisimiz razılaşdırılmış vaxtda ünvanınıza gəlir, nümunəni götürür və laboratoriyaya çatdırır. Nəticəni onlayn və ya filialda əldə edə bilərsiniz.</p>'
              '<h2>Necə işləyir?</h2><ol><li>Aşağıdakı formanı doldurun və ya qaynar xəttə zəng edin.</li><li>Operator analizləri, ünvanı, vaxtı və hazırlıq qaydalarını sizinlə dəqiqləşdirir.</li><li>Mütəxəssis razılaşdırılmış vaxtda gəlib nümunəni götürür.</li><li>Nəticə hazır olduqda onu onlayn yoxlayırsınız.</li></ol>'
              '<h2>Xidmət ərazisi və saatlar</h2><p>Xidmət göstərilən ərazi və gəliş saatları filialların iş qrafikinə uyğun olaraq müraciət zamanı operator tərəfindən dəqiqləşdirilir.</p>'
              '<h2>Əvvəlcədən müraciət</h2><p>Gəliş vaxtını planlaşdırmaq üçün müraciəti əvvəlcədən edin. Aclıq tələb edən analizlər üçün səhər saatları seçilir.</p>'
              '<h2>Tarif</h2><p>Evdə nümunə alma xidmətinin tarifi ünvana və analizlərin sayına görə müraciət zamanı bildirilir.</p>'
              '<h2>Xidmətin mümkün olmadığı hallar</h2><ul><li>Bəzi analizlər üçün nümunə yalnız laboratoriyada götürülə bilər; bu halda operator sizə xəbər verəcək.</li><li>Təcili tibbi yardım tələb edən vəziyyətlərdə evdə nümunə alma xidməti əvəzinə 103 nömrəsinə zəng edin.</li></ul>',
        'en': '<p>Our specialist comes to your address at the agreed time, takes the sample and brings it to the laboratory. You can get your result online or at a branch.</p>'
              '<h2>How it works</h2><ol><li>Fill in the form below or call our hotline.</li><li>Our operator confirms the tests, address, time and preparation with you.</li><li>The specialist arrives at the agreed time and takes the sample.</li><li>You check your result online when it is ready.</li></ol>'
              '<h2>Area and hours</h2><p>The service area and visiting hours are confirmed by the operator when you apply, in line with our branches\' working hours.</p>'
              '<h2>Book in advance</h2><p>Please apply in advance so we can plan the visit. Morning slots are used for tests that require fasting.</p>'
              '<h2>Price</h2><p>The price of home sampling depends on the address and the number of tests and is given when you apply.</p>'
              '<h2>When the service is not available</h2><ul><li>For some tests the sample can only be taken at the laboratory; the operator will tell you if this applies.</li><li>In an emergency, call 103 instead of booking home sampling.</li></ul>',
        'ru': '<p>Наш специалист приезжает по вашему адресу в согласованное время, берёт образец и доставляет его в лабораторию. Результат можно получить онлайн или в филиале.</p>'
              '<h2>Как это работает</h2><ol><li>Заполните форму ниже или позвоните на горячую линию.</li><li>Оператор уточнит анализы, адрес, время и правила подготовки.</li><li>Специалист приезжает в согласованное время и берёт образец.</li><li>Когда результат готов, вы проверяете его онлайн.</li></ol>'
              '<h2>Зона обслуживания и часы</h2><p>Зону обслуживания и часы выезда оператор уточняет при обращении в соответствии с графиком работы филиалов.</p>'
              '<h2>Предварительная запись</h2><p>Оформите заявку заранее, чтобы мы могли запланировать выезд. Для анализов натощак выбираются утренние часы.</p>'
              '<h2>Стоимость</h2><p>Стоимость выезда зависит от адреса и количества анализов и сообщается при обращении.</p>'
              '<h2>Когда услуга недоступна</h2><ul><li>Для некоторых анализов образец можно взять только в лаборатории; оператор предупредит вас об этом.</li><li>В экстренной ситуации звоните 103, а не оформляйте выезд.</li></ul>',
    },
}

# ---------------------------------------------------------------- Həkimlər və laboratoriyalar üçün
DOCTORS = {
    'title': {'az': 'Həkimlər və laboratoriyalar üçün', 'en': 'For doctors and laboratories', 'ru': 'Для врачей и лабораторий'},
    'slug': {'az': 'hekimler-ve-laboratoriyalar-ucun', 'en': 'for-doctors-and-laboratories', 'ru': 'dlya-vrachey-i-laboratoriy'},
    'excerpt': {
        'az': 'Klinikalar, həkimlər və laboratoriyalar üçün istinad laboratoriyası xidmətləri, test kataloqu və nəticə portalı.',
        'en': 'Reference laboratory services, test catalogue and results portal for clinics, doctors and laboratories.',
        'ru': 'Услуги референс-лаборатории, каталог тестов и портал результатов для клиник, врачей и лабораторий.',
    },
    'content': {
        'az': '<p>İnci Laboratoriyaları digər laboratoriya və klinikalar üçün istinad laboratoriyası kimi geniş test bazası təqdim edir.</p>'
              '<h2>Test kataloqu</h2><p>Hər test üçün nümunə növü, qabı, miqdarı, metod, nümunədən imtina meyarları və referens intervalları kataloqda göstərilir. Aşağıdakı axtarışdan istifadə edin.</p>'
              '<h2>Tərəfdaşlığa qoşulma</h2><p>Klinika və laboratoriyalar müqavilə əsasında nümunə göndərə və nəticələri təşkilat portalı vasitəsilə ala bilər. Tərəfdaşlıq üçün aşağıdakı sorğu formasını doldurun.</p>'
              '<h2>Laborator konsultasiya</h2><p>Testin seçilməsi, nümunənin hazırlanması və nəticənin şərhi ilə bağlı klinik suallar üçün laboratoriya mütəxəssislərimizlə əlaqə saxlayın. Pasiyentə aid tibbi məlumatı açıq formada göndərməyin; lazım olduqda təhlükəsiz kanal ayrıca razılaşdırılır.</p>'
              '<h2>Daşıyıcılıq müayinəsi</h2><p>İrsi xəstəliklərin daşıyıcılığının laborator müayinəsi "Tibbi genetika" bölməsində təqdim olunur.</p>',
        'en': '<p>İnci Laboratories offers a wide range of tests as a reference laboratory for other laboratories and clinics.</p>'
              '<h2>Test catalogue</h2><p>For each test the catalogue lists sample type, container, volume, method, rejection criteria and reference ranges. Use the search below.</p>'
              '<h2>Becoming a partner</h2><p>Clinics and laboratories can send samples under contract and receive results through the organisation portal. Fill in the request form below to discuss a partnership.</p>'
              '<h2>Laboratory consultation</h2><p>For clinical questions on test selection, sample preparation and interpretation, contact our laboratory specialists. Do not send patient medical data through an open form; a secure channel is agreed separately where needed.</p>'
              '<h2>Carrier testing</h2><p>Laboratory testing for carrier status of inherited conditions is provided under "Medical genetics".</p>',
        'ru': '<p>Лаборатории İnci предлагают широкий спектр тестов как референс-лаборатория для других лабораторий и клиник.</p>'
              '<h2>Каталог тестов</h2><p>Для каждого теста в каталоге указаны вид образца, контейнер, объём, метод, критерии отказа и референсные интервалы. Воспользуйтесь поиском ниже.</p>'
              '<h2>Партнёрство</h2><p>Клиники и лаборатории могут отправлять образцы по договору и получать результаты через портал для организаций. Для обсуждения партнёрства заполните форму запроса ниже.</p>'
              '<h2>Лабораторная консультация</h2><p>По клиническим вопросам выбора теста, подготовки образца и интерпретации результатов свяжитесь с нашими специалистами. Не отправляйте медицинские данные пациентов через открытую форму; при необходимости защищённый канал согласуется отдельно.</p>'
              '<h2>Исследование носительства</h2><p>Лабораторное исследование носительства наследственных заболеваний проводится в разделе «Медицинская генетика».</p>',
    },
}

# ---------------------------------------------------------------- Şirkətlər üçün
COMPANIES = {
    'title': {'az': 'Şirkətlər üçün', 'en': 'For companies', 'ru': 'Для компаний'},
    'slug': {'az': 'sirketler-ucun', 'en': 'for-companies', 'ru': 'dlya-kompaniy'},
    'excerpt': {
        'az': 'Müqavilə əsasında işçi müayinələri və korporativ laborator xidmətlər.',
        'en': 'Employee testing and corporate laboratory services under contract.',
        'ru': 'Обследования сотрудников и корпоративные лабораторные услуги по договору.',
    },
    'content': {
        'az': '<p>Şirkət və təşkilatlarla müqavilə əsasında işçilərin laborator müayinələrini təşkil edirik.</p>'
              '<h2>Müqaviləli xidmətlər</h2><ul><li>İşə qəbul və dövri işçi müayinələri</li><li>Peşə xəstəliklərinin laborator skrininqi</li><li>Müayinələrin iş yerində və ya filiallarda təşkili</li></ul>'
              '<h2>Korporativ əlaqə</h2><p>Təklif almaq üçün aşağıdakı formanı doldurun: şirkətin adı, işçi sayı və maraqlandığınız müayinələri qeyd edin. Korporativ menecerimiz sizinlə əlaqə saxlayacaq.</p>',
        'en': '<p>We organise laboratory testing for employees under contract with companies and organisations.</p>'
              '<h2>Contract services</h2><ul><li>Pre-employment and periodic employee testing</li><li>Laboratory screening for occupational diseases</li><li>Testing at your workplace or at our branches</li></ul>'
              '<h2>Corporate contact</h2><p>To get an offer, fill in the form below with your company name, number of employees and the tests you are interested in. Our corporate manager will contact you.</p>',
        'ru': '<p>Мы организуем лабораторные обследования сотрудников по договору с компаниями и организациями.</p>'
              '<h2>Услуги по договору</h2><ul><li>Обследования при приёме на работу и периодические</li><li>Лабораторный скрининг профессиональных заболеваний</li><li>Проведение обследований на рабочем месте или в филиалах</li></ul>'
              '<h2>Корпоративный контакт</h2><p>Чтобы получить предложение, заполните форму ниже: укажите название компании, число сотрудников и интересующие исследования. Наш корпоративный менеджер свяжется с вами.</p>',
    },
}

# ---------------------------------------------------------------- Fərdi xidmətlər (pasiyentlər üçün)
INDIVIDUAL = {
    'title': {'az': 'Pasiyentlər üçün', 'en': 'For patients', 'ru': 'Для пациентов'},
    'slug': {'az': 'pasiyentler-ucun', 'en': 'for-patients', 'ru': 'dlya-patsientov'},
    'excerpt': {
        'az': 'Analiz üzrə məlumat, evdə nümunə alma və onlayn nəticə.',
        'en': 'Test information, home sampling and online results.',
        'ru': 'Информация об анализах, забор на дому и результаты онлайн.',
    },
    'content': {
        'az': '<h2>Analiz üzrə məlumat</h2><p>Mütəxəssislərimiz həkiminizin göndərişindəki analizi kataloqda tapmağa kömək edir və onun hazırlıq qaydası, nümunə növü, qəbul edən filial və nəticə müddəti barədə məlumat verir. Hansı analizin lazım olduğuna və nəticənin nə demək olduğuna isə həkiminiz qərar verir: biz analiz seçmirik və diaqnoz qoymuruq. Analizi <a href="{BASE}{TESTS}">analiz axtarışında</a> da tapa bilərsiniz.</p>'
              '<h2>Evdə nümunə alma</h2><p>Laboratoriyaya gəlməyə imkanınız yoxdursa, nümunəni ünvanınızda götürürük. <a href="{BASE}{HOME}">Ətraflı və müraciət</a></p>'
              '<h2>Bakıdan kənardasınız?</h2><p>Nümunəni özünüz göndərməyin. Əvvəlcə <a href="{BASE}{CONTACT}">laboratoriya ilə əlaqə saxlayın</a>: hansı nümunənin qəbul edildiyini, onun necə götürülüb saxlanmalı olduğunu və hansı daşınma üsulunun mümkün olduğunu laboratoriya dəqiqləşdirəcək.</p>'
              '<h2>Onlayn nəticə</h2><p>Nəticəniz hazır olduqda onu saytın yuxarısındakı "Onlayn nəticə" bölməsindən, nümunə verərkən sizə təqdim olunan məlumatlarla yoxlaya bilərsiniz.</p>',
        'en': '<h2>Test information</h2><p>Our specialists help you find the test on your doctor\'s referral in our catalogue and tell you about its preparation, sample type, which branch accepts it and how long the result takes. Which test you need and what the result means is for your doctor to decide: we do not choose tests or make diagnoses. You can also find a test in our <a href="{BASE}{TESTS}">test search</a>.</p>'
              '<h2>Home sampling</h2><p>If you cannot come to the laboratory, we collect the sample at your address. <a href="{BASE}{HOME}">Details and booking</a></p>'
              '<h2>Outside Baku?</h2><p>Please do not send a sample on your own. First <a href="{BASE}{CONTACT}">contact the laboratory</a>: we will confirm which samples are accepted, how they must be collected and stored, and which transport option is available.</p>'
              '<h2>Online results</h2><p>When your result is ready, check it under "Online results" at the top of the site with the details you received when giving the sample.</p>',
        'ru': '<h2>Информация об анализах</h2><p>Наши специалисты помогут найти в каталоге анализ из направления врача и расскажут о подготовке, типе образца, филиале, где его принимают, и сроке выполнения. Какой анализ нужен и что означает результат, решает ваш врач: мы не подбираем анализы и не ставим диагноз. Анализ можно найти и в <a href="{BASE}{TESTS}">поиске анализов</a>.</p>'
              '<h2>Забор на дому</h2><p>Если вы не можете приехать в лабораторию, мы возьмём образец по вашему адресу. <a href="{BASE}{HOME}">Подробнее и заявка</a></p>'
              '<h2>Вы за пределами Баку?</h2><p>Не отправляйте образец самостоятельно. Сначала <a href="{BASE}{CONTACT}">свяжитесь с лабораторией</a>: мы уточним, какие образцы принимаются, как их нужно взять и хранить и какой способ доставки возможен.</p>'
              '<h2>Результаты онлайн</h2><p>Когда результат готов, проверьте его в разделе «Результаты онлайн» вверху сайта по данным, полученным при сдаче образца.</p>',
    },
}

# ---------------------------------------------------------------- Dəyərlər (Baxış və missiya səhifəsi)
VALUES = {
    'title': {'az': 'Dəyərlərimiz', 'en': 'Our values', 'ru': 'Наши ценности'},
    'items': [
        ({'az': 'Qayğı', 'en': 'Care', 'ru': 'Забота'}, {'az': 'Hər pasiyentə və hər nümunəyə eyni diqqətlə yanaşırıq.', 'en': 'We treat every patient and every sample with the same attention.', 'ru': 'Мы одинаково внимательно относимся к каждому пациенту и каждому образцу.'}),
        ({'az': 'Dəqiqlik', 'en': 'Accuracy', 'ru': 'Точность'}, {'az': 'Nəticələrin etibarlılığını daxili və xarici keyfiyyət nəzarəti ilə qoruyuruq.', 'en': 'We protect the reliability of results with internal and external quality control.', 'ru': 'Мы обеспечиваем надёжность результатов внутренним и внешним контролем качества.'}),
        ({'az': 'Təhlükəsizlik', 'en': 'Safety', 'ru': 'Безопасность'}, {'az': 'Pasiyent, əməkdaş və məlumat təhlükəsizliyini prioritet sayırıq.', 'en': 'We put the safety of patients, staff and data first.', 'ru': 'Безопасность пациентов, сотрудников и данных для нас приоритет.'}),
        ({'az': 'Cavabdehlik', 'en': 'Accountability', 'ru': 'Ответственность'}, {'az': 'Gördüyümüz işə və verdiyimiz nəticəyə görə məsuliyyət daşıyırıq.', 'en': 'We take responsibility for our work and the results we issue.', 'ru': 'Мы несём ответственность за свою работу и выдаваемые результаты.'}),
    ],
}

# ---------------------------------------------------------------- Əlavə suallar (hər cavabda aidiyyəti səhifəyə keçid)
# {BRANCHES}, {APPT}, {CONTACT}, {HOME}, {TESTS} make_seed.py-də dilə uyğun URL ilə əvəz olunur
EXTRA_FAQS = [
    ({'az': 'Nəticəm gecikir, nə etməliyəm?', 'en': 'My result is late. What should I do?', 'ru': 'Результат задерживается. Что делать?'},
     {'az': 'Hər analizin gözlənilən müddəti onun <a href="{TESTS}">kartında</a> göstərilir və ya nümunə verərkən bildirilir. Müddət keçibsə, nümunə verdiyiniz tarixi və adınızı hazır saxlayıb qaynar xəttə zəng edin və ya <a href="{CONTACT}">əlaqə səhifəsindən</a> yazın.',
      'en': 'The expected time for each test is shown on its <a href="{TESTS}">card</a> or given when you provide the sample. If it has passed, call our hotline with your name and sample date ready, or write to us via the <a href="{CONTACT}">contact page</a>.',
      'ru': 'Ожидаемый срок каждого анализа указан в его <a href="{TESTS}">карточке</a> или сообщается при сдаче образца. Если срок прошёл, позвоните на горячую линию, назвав имя и дату сдачи, или напишите через <a href="{CONTACT}">страницу контактов</a>.'}),
    ({'az': 'Başqa filialda nümunə vermək olarmı?', 'en': 'Can I give my sample at a different branch?', 'ru': 'Можно ли сдать анализ в другом филиале?'},
     {'az': 'Nümunəni qəbul edən filial analizə görə fərqlənə bilər. Analizin kartındakı "Qəbul edən filial" hissəsinə baxın və ya gəlməzdən əvvəl qaynar xətt vasitəsilə dəqiqləşdirin. <a href="{BRANCHES}">Filialların ünvan və iş saatları</a> · <a href="{TESTS}">Analiz axtarışı</a>',
      'en': 'The branch that accepts a sample can differ by test. See "Collection points" on the test card or check with our hotline before you come. <a href="{BRANCHES}">Branch addresses and hours</a> · <a href="{TESTS}">Find a test</a>',
      'ru': 'Филиал, принимающий образец, может зависеть от анализа. Смотрите раздел «Пункты приёма» в карточке анализа или уточните по горячей линии перед визитом. <a href="{BRANCHES}">Адреса и часы работы филиалов</a> · <a href="{TESTS}">Поиск анализов</a>'}),
    ({'az': 'Uşaqlardan nümunə alınırmı?', 'en': 'Do you take samples from children?', 'ru': 'Берёте ли вы анализы у детей?'},
     {'az': 'Uşaq valideyn və ya qanuni nümayəndəsi ilə birlikdə gəlməlidir. Uşaqlardan, xüsusən körpələrdən nümunə alınan filialı, uyğun vaxtı və hazırlığı əvvəlcədən qaynar xətt vasitəsilə dəqiqləşdirin və ya <a href="{APPT}">randevu üçün müraciət edin</a>. <a href="{BRANCHES}">Filiallar</a>',
      'en': 'A child must come with a parent or legal guardian. Please check in advance with our hotline which branch takes samples from children, especially babies, and the right time and preparation, or <a href="{APPT}">request an appointment</a>. <a href="{BRANCHES}">Branches</a>',
      'ru': 'Ребёнок должен прийти с родителем или законным представителем. Филиал, где берут анализы у детей, особенно у младенцев, удобное время и подготовку уточните заранее по горячей линии или <a href="{APPT}">оставьте заявку на запись</a>. <a href="{BRANCHES}">Филиалы</a>'}),
    ({'az': 'Ödənişi necə edə bilərəm?', 'en': 'How can I pay?', 'ru': 'Как можно оплатить?'},
     {'az': 'Qəbul olunan ödəniş üsullarını və analizlərin qiymətini qaynar xətt vasitəsilə və ya müraciət zamanı öyrənə bilərsiniz. Qiymətin açıqlanması təsdiqlənmiş analizlərdə qiymət analizin kartında göstərilir. <a href="{TESTS}">Analiz axtarışı</a> · <a href="{CONTACT}">Əlaqə</a>',
      'en': 'Ask our hotline, or when you apply, about accepted payment methods and test prices. Where publishing the price has been approved, it is shown on the test card. <a href="{TESTS}">Find a test</a> · <a href="{CONTACT}">Contact</a>',
      'ru': 'Способы оплаты и стоимость анализов уточните по горячей линии или при обращении. Если публикация цены утверждена, она указана в карточке анализа. <a href="{TESTS}">Поиск анализов</a> · <a href="{CONTACT}">Контакты</a>'}),
    ({'az': 'Şikayət və ya təklifimi necə bildirə bilərəm?', 'en': 'How can I make a complaint or suggestion?', 'ru': 'Как оставить жалобу или предложение?'},
     {'az': 'Şikayət və təkliflərinizi <a href="{CONTACT}">əlaqə formasından</a> mövzu sahəsində "Şikayət" yazaraq göndərin və ya qaynar xəttə zəng edin. Müraciətiniz qeydə alınır və sizinlə əlaqə saxlanılır. Formaya analiz nəticəsi və ya digər tibbi sənəd əlavə etməyin.',
      'en': 'Send your complaint or suggestion via the <a href="{CONTACT}">contact form</a>, writing "Complaint" in the subject, or call our hotline. Your request is recorded and we will get back to you. Please do not attach test results or other medical documents.',
      'ru': 'Отправьте жалобу или предложение через <a href="{CONTACT}">форму обратной связи</a>, указав в теме «Жалоба», или позвоните на горячую линию. Обращение регистрируется, и мы свяжемся с вами. Не прикладывайте результаты анализов и другие медицинские документы.'}),
]
