# İnci Laboratoriyaları: dəyişikliklərin təhvil yoxlaması

Tarix: 08.12.2026, yeniləndi 13.12.2026 · Hazırlayan: Sentri Solutions

Status: **Hazır** (kodda edilib, lokal yoxlanılıb) · **Təsdiq** (laboratoriyanın təsdiqi lazımdır) · **Gözləyir** (kənar tərəfdən asılıdır)

## 1. Tapşırıqlar

| # | Tapşırıq | Səhifə | Prioritet | Məsul | Status | Yoxlama nəticəsi |
|---|---|---|---|---|---|---|
| 08 | İlk ekranda sabit "Analiz axtar", "Nəticəmə bax", "Filial tap", "Evdə nümunə üçün müraciət" | Ana səhifə | Yüksək | Sentri | Hazır | Slayd dəyişəndə panel yerində qalır |
| 08 | "Bir damladan dəqiq cavaba" əvəzinə "Analizlər və laborator müayinələr" | Ana səhifə | Orta | Sentri | Hazır | Slayd və bölmə başlığı dəyişib |
| 08 | "Sağlamlığınıza bu gün diqqət edin" bloku səhifədə bir dəfə | Daxili səhifələr | Orta | Sentri | Hazır | Yan blok olan səhifədə footer bloku gizlənir |
| 09 | Analiz axtarışı saytın daxilində, kataloq vahid mənbədən | /analizler | Yüksək | Sentri | Hazır | 1059 test, test.incilab.az ilə sinxron |
| 09 | Ad, abreviatura, sinonim, AZ/EN/RU, diakritiksiz yazılışla axtarış | /analizler | Yüksək | Sentri | Hazır | TSH, ttq, ТТГ, ferritin, ферритин, hs-CRP, hscrp, glukoza, ümumi qan |
| 09 | TTQ / ТТГ sinonimi | Admin: Parametrlər, Analiz kataloqu | Yüksək | Laboratoriya | Təsdiq | "Təklif olunan sinonimlər" siyahısındadır, saytda işləmir; təsdiqdən sonra "Təsdiqlənmiş sinonimlər"ə köçürülür |
| 09 | Pasiyent kartı və "Həkim və tərəfdaşlar üçün" hissəsi | Analiz kartı | Yüksək | Sentri | Hazır | Nümunə, hazırlıq, filial, müddət, müraciət düyməsi |
| 09 | Kənar laboratoriya / xüsusi şərtli testlərin işarələnməsi | Admin: Parametrlər | Orta | Laboratoriya | Təsdiq | Siyahılar boşdur, laboratoriya doldurmalıdır |
| 09 | Məlumat sahibi və son yoxlama tarixi | Admin: Parametrlər | Orta | Laboratoriya | Təsdiq | Sahələr var, doldurulmalıdır |
| 09 | Qiymət | Analiz kartı | Aşağı | Rəhbərlik | Gözləyir | Açıqlanma təsdiqi olmadan göstərilmir |
| 10 | 11 xidmət səhifəsi: "Nəyi müayinə edirik?", "Əsas analizlər", "Harada müraciət etmək olar?", kataloq keçidi | /xidmetler | Yüksək | Sentri | Hazır | 78 analiz keçidinin hamısı nəticə qaytarır |
| 10 | Tibbi mətnlər (terminlər, təhlükəsizlik qeydləri) | /xidmetler | Yüksək | Tibbi redaktor | Təsdiq | anticisim, kultural müayinə, PZR; yoxlanmalıdır |
| 10 | Tibbi genetika ayrıca bölmə | /xidmetler/tibbi-genetika | Orta | Laboratoriya | Təsdiq | Xidmətin ayrıca olduğu təsdiqlənməlidir. Ana səhifədəki "tibbi genetikaya" qeydi xidmət səhifəsinə, o da kataloq kateqoriyasına (6 test) bağlıdır; xidmət ayrıca deyilsə admin paneldə deaktiv edilsin, keçid avtomatik götürülür |
| 10 | Patologiya: material qəbul yeri, həkim əlaqəsi, IHC / ikinci rəy | /xidmetler/patologiya | Orta | Laboratoriya | Təsdiq | IHC və ikinci rəy mətni hazırdır, gizlidir: xidmət varsa admin paneldə "Təsdiq gözləyən bölmələri göstər" yandırılsın; qəbul yeri "Materialın qəbul yeri" sahəsinə yazılsın |
| 11 | Evdə nümunə alma səhifəsi və müraciət forması | /evde-numune | Yüksək | Sentri | Hazır | Ünvan sahəsi ilə forma |
| 11 | Ərazi, saatlar, tarif | /evde-numune | Yüksək | Laboratoriya | Təsdiq | Konkret məlumat verilsə mətnə əlavə ediləcək |
| 11 | FAQ: gecikən nəticə, başqa filial, uşaqlar, ödəniş, şikayət | /suallar | Orta | Sentri | Hazır | Hər cavabda keçid var |
| 12 | "Həkimlər və laboratoriyalar üçün" | /hekimler-ve-laboratoriyalar-ucun | Orta | Sentri | Hazır | Kataloq, tərəfdaşlıq, konsultasiya, təşkilat portalı |
| 12 | "Şirkətlər üçün" (köhnə Korporativ) | /sirketler-ucun | Orta | Sentri | Hazır | Köhnə URL yönləndirilir |
| 12 | Açıq formada tibbi sənəd göndərilməməsi | Bütün formalar | Yüksək | Sentri | Hazır | Fayl sahəsi yoxdur, xəbərdarlıq var |
| 16 | HYDRASYS 2 SCAN: "maksimum dəqiqlik", "qızıl standart", "bütün filiallarda" çıxarıldı; "Çoxsaylı mieloma"; MGUS qrupun bir növü kimi | /xeberler | Yüksək | Sentri | Hazır | 3 dildə dəyişib, oxuma vaxtı 2 dəq |
| 16 | HYDRASYS: oliqoklonal zolaqların göstərişləri, nümunənin qəbul olunduğu filial, nəticə müddəti | /xeberler | Yüksək | Laboratoriya | Təsdiq | Mətndə "qaynar xətt vasitəsilə dəqiqləşdirin" yazılıb; məlumat verilsə əlavə ediləcək |
| 16 | Oxuma vaxtı mətnə uyğun (dəqiqədə 150 söz, yuxarı yuvarlaqlaşdırılır) | Bütün məqalələr | Aşağı | Sentri | Hazır | |
| 16 | Uşaq anemiyası: tərif yaşa uyğun hemoqlobin həddinə görə | /xeberler | Yüksək | Sentri | Hazır | 3 dildə dəyişib |
| 16 | Uşaq anemiya panelinin hazırda aktiv olması və tərkibi | /xeberler | Orta | Laboratoriya | Təsdiq | Mətndə 2022 tarixi və "qaynar xətt vasitəsilə dəqiqləşdirin" qeydi var |
| 16 | Saç tökülməsi: avtomatik analiz çağırışı əvəzinə müayinə səbəbə görə seçilir | /xeberler | Orta | Sentri | Hazır | |
| 16 | Pasiyentlər üçün: karqo çağırışı götürüldü, əvvəlcə laboratoriya ilə əlaqə | /pasiyentler-ucun | Yüksək | Sentri | Hazır | Əlaqə səhifəsinə keçid |
| 16 | Qəbul edilən nümunələr və təsdiqlənmiş logistika xidməti | /pasiyentler-ucun | Yüksək | Laboratoriya | Təsdiq | Məlum olanda mətnə əlavə ediləcək |
| 16 | "Düzgün testi seçməyə kömək edirik" əvəzinə "Analiz üzrə məlumat": hazırlıq, nümunə, filial, müddət; seçim və şərh həkimdədir | /pasiyentler-ucun | Yüksək | Sentri | Hazır | |
| 17 | Filial, tarixçə, keyfiyyət və göstəricilər bir mənbədən: header, footer, əlaqə, schema.org, xidmət səhifələri, randevu, komanda Filiallar bölməsindən oxuyur | Bütün sayt | Yüksək | Sentri | Hazır | Parametrlərdəki ayrıca ünvan və xəritə linki silindi |
| 17 | Ümumi iş saatı, nümunə qəbul saatı, həftəsonu/bayram rejimi bir dəfə göstərilir; kartda yalnız fərqlidirsə | /filiallar | Yüksək | Sentri | Hazır | |
| 17 | Xəritə keçidi yalnız təsdiqlənmiş nöqtə (enlik, uzunluq) ilə; mətn axtarışı ləğv edildi | /filiallar, /elaqe | Yüksək | Sentri | Hazır | Nöqtə yazılmayana qədər xəritə keçidi görünmür |
| 17 | Hər filial üçün küçə və bina, xəritə nöqtəsi, giriş/mərtəbə, lokal telefon, qəbul saatı, həftəsonu/bayram rejimi, qəbul etdiyi xidmətlər | Admin: Filiallar | Yüksək | Laboratoriya | Təsdiq | Admin panelin əsas səhifəsində çatışmayanların siyahısı var |
| 17 | Ümumi nümunə qəbul saatı və həftəsonu/bayram rejimi | Admin: Parametrlər | Yüksək | Laboratoriya | Təsdiq | Boşdur |
| 17 | Gəncə və Sumqayıtın cari statusu | Admin: Tariximiz, Filiallar | Yüksək | Rəhbərlik | Təsdiq | Tarixçədə "cari status qeydi" sahəsi və girişdə izah var; bağlanıbsa qeyd yazılsın |
| 17 | Bağlanmış filial üzrə əvvəlki nəticələrin alınması bildirişi | Admin: Filiallar (status "Fəaliyyəti dayandırılıb") | Orta | Rəhbərlik | Təsdiq | Lazım olarsa filial bu statusla əlavə edilir, mətn yazılır |
| 17 | 2017 tarixi | Ana səhifə nişanı, slayd | Orta | Rəhbərlik | Təsdiq | Nişan Tariximiz bölməsinin ilk ilindən götürülür |
| 17 | Filial (4), istiqamət (11), test sayı | Ana səhifə, Haqqımızda | Orta | Sentri | Hazır | Bazadan avtomatik: aktiv filial, xidmət sahələri, kataloqdakı analiz sayı (1059) |
| 17 | "4000+ test" və "10 istiqamət" mətnlərdən çıxarıldı | Slayd, SEO, üstünlüklər | Orta | Sentri | Hazır | Başqa müəssisənin göstəricisi ilə qarışmasın deyə |
| 17 | 4000+ test və 50+ əməkdaş | Admin: Parametrlər, Statistika | Orta | Rəhbərlik | Təsdiq | Yalnız İnci Laboratoriyalarına aid və təsdiqlənmiş rəqəm yazılsın; o vaxta qədər göstərilmir |
| 17 | Acıbadem Labmed əməkdaşlığının cari statusu | Admin: Tariximiz, Keyfiyyət | Orta | Rəhbərlik | Təsdiq | Yalnız tarixçədə 2019 hadisəsi kimi qalıb ("2002-ci ildən" ifadəsi çıxarıldı); keyfiyyət siyahısından götürüldü |
| 18 | Test bələdçisi saytın əsas funksiyası: ana səhifədən axtarış, test.incilab.az-a keçid yoxdur, məlumat oradan sinxron olunur | Ana səhifə, /analizler | Yüksək | Sentri | Hazır | Saytda kənar kataloqa aparan link qalmayıb |
| 18 | Axtarış: ad, qısaltma, sinonim, test kodu (kataloqda olarsa), AZ/RU yazılış, diakritikasız | /analizler | Yüksək | Sentri | Hazır | `php app/catalog_check.php`: 22 sorğu, xəta 0 |
| 18 | Sinonimlər: yalnız təsdiqlənmiş siyahı işləyir, təkliflər ayrıca siyahıda | Admin: Parametrlər | Yüksək | Sentri | Hazır | TTQ, ТТГ, тиреотропный гормон, glucose təsdiq gözləyir; təsdiqdən sonra sınaq tam keçir |
| 18 | Sinonim təklifləri (TTQ, ТТГ, ümumi qan, şəkər, D vitamini, kolesterin, PCR, glucose) | Admin: Parametrlər | Yüksək | Laboratoriya | Təsdiq | |
| 18 | Test kodu və EN/RU adları kataloqda yoxdur | test.incilab.az | Orta | Kataloq komandası | Gözləyir | "Test kodu" sahəsi əlavə edilsə sayt avtomatik axtarır |
| 19 | Pasiyent kartı: ad, qısa izah (kataloqdakı "İstifadəsi"nin ilk cümləsi), hazırlıq, nümunə növü, qəbul edən filial, müddət və hesablanma əsası, qiymət (təsdiq olunubsa), müraciət | Analiz kartı | Yüksək | Sentri | Hazır | Tam klinik mətn "Həkim üçün" hissəsinə keçdi |
| 19 | Kənar laboratoriya və xüsusi qəbul şərti: nişan + pasiyent üçün izah | Analiz kartı, siyahı | Yüksək | Sentri | Hazır | Test siyahısı admin paneldə doldurulur |
| 19 | Nəticə müddəti nədən hesablanır (nümunə verildiyi, yoxsa laboratoriyaya çatdığı an; iş günü ilə və ya təqvim günü ilə) | Admin: Parametrlər, Analiz kataloqu | Yüksək | Laboratoriya | Təsdiq | Boşdur; kartda "müraciət zamanı dəqiqləşdirin" yazılır. Təsdiqlənməmiş "laboratoriyaya daxil olduğu andan" ifadəsi götürüldü |
| 19 | Qiymətlərin açıqlanması və qiymət mənbəyi | Admin: Parametrlər | Orta | Rəhbərlik | Təsdiq | Açar söndürülüb; kataloqa "Qiymət" sahəsi əlavə edilsə o əsas götürülür |
| 19 | Kənar laboratoriyada icra edilən və xüsusi şərtli testlərin siyahısı | Admin: Parametrlər | Yüksək | Laboratoriya | Təsdiq | Boşdur |
| 19 | Nəticə müddəti kataloqda yalnız 7 testdə var | test.incilab.az | Orta | Kataloq komandası | Gözləyir | Əlavə edilsə kartda avtomatik görünəcək |
| 20 | Həkim və tərəfdaş hissəsi: daxili kod, alternativ adlar, nümunə və cavab müddəti, metod və texniki məlumat, nümunə qəbulu meyarları, klinik əlaqə | Analiz kartı | Yüksək | Sentri | Hazır | Mayo (nümunə + müddət) və ARUP (alternativ adlar) nümunəsində |
| 20 | Məlumat sahibi və son baxış: ümumi və test üzrə | Admin: Parametrlər, Analiz kataloqu | Orta | Sentri | Hazır | Kartın altında göstərilir |
| 20 | Məlumat sahibi, son baxış tarixi, qəbul meyarlarını təsdiqləyən | Admin: Parametrlər | Yüksək | Laboratoriya | Təsdiq | Boşdur; meyarlar hazırda "Mənbə: laboratoriyanın test kataloqu" kimi göstərilir |
| 20 | Klinik əlaqə telefonu, e-poçtu, cavab verən və saatlar | Admin: Parametrlər | Yüksək | Laboratoriya | Təsdiq | Boşdur; ümumi e-poçt və "Həkimlər üçün" səhifəsi göstərilir |
| 20 | Daxili test kodu | test.incilab.az | Yüksək | Kataloq komandası | Gözləyir | Kartda "kataloqda hələ kod yoxdur" yazılır; sahə əlavə edilsə avtomatik |
| 21 | Xidmət səhifələrində "Əsas analizlər" birbaşa test kartına aparır, yanında nümunə növü və hazırlıq kataloqdan | /xidmetler | Yüksək | Sentri | Hazır | 10 sahədə 74 keçidin hamısı kataloqda tapılır |
| 21 | "Bu sahənin analizləri" ümumi kataloq əvəzinə sahənin kateqoriyasını açır (/analizler?xidmet=...) | /xidmetler, /analizler | Yüksək | Sentri | Hazır | Kataloqda kateqoriya sahəsi yoxdur: kateqoriya "Əsas analizlər" siyahısıdır; əsas analizi olmayan sahədə (Patologiya) düymə gizlidir |
| 21 | Biokimya: test qrupları və testə görə hazırlıq; ümumi "8-12 saat aclıq" cümləsi götürüldü | /xidmetler/tibbi-biokimya | Yüksək | Sentri | Hazır | Hazırlıq kataloqdan; 16 testdən 5-də kataloqda hazırlıq qeyd olunub |
| 21 | İmmunologiya: autoanticisim, immunoqlobulin, seroloji ayrı qruplar, "anticisim" termini | /xidmetler/immunologiya | Yüksək | Sentri | Hazır | Saytda və kataloqda "antitel" yoxdur |
| 21 | Dəqiqləşdirilən keçidlər: ANA, Bilirubin (Total), Rubella IgM və IgG (avidlik deyil), Kistik fibroz mutasiya (bağlantı deyil) | /xidmetler | Orta | Sentri | Hazır | |
| 21 | İmmunologiya ünvanı /xidmetler/immunologiya ("i-mmunologiya" xətası), xəbər slug-larında "i-nci" | /xidmetler, /xeberler | Orta | Sentri | Hazır | Köhnə ünvanlar 301 ilə yönlənir |
| 21 | Xidmət səhifələrinin əsas analiz siyahıları və test qrupları | /xidmetler | Yüksək | Laboratoriya | Təsdiq | |
| 21 | Biokimya testlərinin çoxunda kataloqda hazırlıq qeyd olunmayıb (HbA1c, HDL, ALT, kreatinin və s.) | test.incilab.az | Orta | Kataloq komandası | Gözləyir | Kartda "müraciət zamanı dəqiqləşdirin" yazılır |
| 22 | Patologiya: histologiya və sitologiya ayrıca; İHK və ikinci rəy ayrıca bölmə (təsdiqə qədər gizli) | /xidmetler/patologiya | Yüksək | Sentri | Hazır | Açar yandırılanda 3 dildə görünür (yoxlanılıb) |
| 22 | Xidmət sahəsində materialın qəbul yeri və həkimlər üçün əlaqə | Admin: Xidmət sahələri | Yüksək | Sentri | Hazır | Qəbul yeri doldurulsa filiallar siyahısını əvəz edir; əlaqə boşdursa ümumi klinik əlaqə |
| 22 | Patoloji materialın qəbul yeri, saatları, fiksasiya və qab tələbləri | Admin: Xidmət sahələri, Patologiya | Yüksək | Laboratoriya | Təsdiq | Hazırda "təhvildən əvvəl qaynar xətt vasitəsilə dəqiqləşdirin" |
| 22 | Hematologiya: ümumi qan və laxtalanma ayrı qruplar; dərmanı dayandırma tövsiyəsi yoxdur ("həkimlə məsləhətləşmədən dayandırmayın") | /xidmetler/hematologiya-ve-hemostaz | Yüksək | Sentri | Hazır | Hazırlıq və nümunə hər testin yanında kataloqdan |
| 23 | Onkomarkerlər: hər markerin istifadə məqsədi yalnız laboratoriyanın kataloqundan (öz mətnimiz yazılmayıb), "yüksək marker diaqnoz deyil" izahı | /xidmetler/onkomarkerler | Yüksək | Sentri | Hazır | Admin: xidmətdə "istifadə məqsədini kataloqdan göstər" açarı |
| 23 | Onkomarkerlərin kataloqdakı istifadə məqsədləri (PSA və CA 15-3-də "diaqnoz" ifadəsi var) | test.incilab.az | Yüksək | Laboratoriya | Təsdiq | Kataloq mətni dəyişsə sayt avtomatik yenilənir |
| 23 | Allerqologiya: spesifik IgE təkbaşına klinik allergiya diaqnozu deyil | /xidmetler/allerqologiya | Yüksək | Sentri | Hazır | |
| 23 | Toksikologiya və dərman monitorinqi: iki xidmətin fərqi, ayrı qruplar | /xidmetler/toksikologiya-ve-derman-monitorinqi | Orta | Sentri | Hazır | |
| 23 | Hamiləlik və neonatal: infeksiya müayinələri, prenatal genetik diaqnostika (skrininq deyil), neonatal skrininq ayrı; skrininqin diaqnoz olmadığı izah edilib | /xidmetler/hamilelik-ve-neonatal-skrininq | Yüksək | Sentri | Hazır | Kataloqda onkomarker kimi təsvir olunan AFP hamiləlik siyahısından çıxarıldı |
| 23 | Prenatal skrininq testləri (ikili, üçlü test, hamiləlikdə AFP) | test.incilab.az | Orta | Kataloq komandası | Gözləyir | Kataloqa əlavə edilsə xidmət siyahısına salınacaq |
| 24 | Mikrobiologiya: "kultural müayinə (mikrobioloji əkmə)"; molekulyar: ilk istifadədə "polimeraza zəncir reaksiyası (PZR; PCR)", sərhəd: yalnız infeksiyaların molekulyar diaqnostikası | /xidmetler | Orta | Sentri | Hazır | Saytda "əkmə üsulu" qalmayıb |
| 24 | Ana səhifədə slayd və xidmətlər mətnindəki xidmət adları öz səhifələrinə keçiddir (şəkilçi və RU hallanma ilə) | Ana səhifə | Orta | Sentri | Hazır | 3 dildə yoxlanılıb |
| 25 | Evdə nümunə: ayrıca səhifə və birbaşa müraciət forması (ana səhifə, menyu, pasiyentlər səhifəsi, FAQ oraya aparır); ərazi, saatlar, əvvəlcədən müraciət, tarif, mümkün olmayan hallar | /evde-numune | Yüksək | Sentri | Hazır | Köhnə "Fərdi xidmətlər" keçidi qalmayıb |
| 25 | Evdə nümunə: konkret xidmət ərazisi, gəliş saatları, tarif | /evde-numune | Yüksək | Rəhbərlik | Təsdiq | Hazırda "müraciət zamanı operator dəqiqləşdirir" |
| 25 | Suallar: nəticə gecikəndə, başqa filial, uşaqlar, ödəniş, şikayət; hər cavabda aidiyyəti səhifəyə keçid; təsdiqlənməmiş iddialar (aclıq saatı, "həmin gün hazır", "istənilən filialda") çıxarıldı | /suallar | Yüksək | Sentri | Hazır | Admin: [netice-portali] qısa kodu |
| 25 | Ödəniş üsulları, uşaqlardan nümunə alınan filial, şikayətə cavab müddəti | /suallar | Orta | Rəhbərlik | Təsdiq | Təsdiqlənsə cavablara yazılacaq |
| 26 | Missiya (bugünkü fəaliyyət) və baxış (gələcəkdə seçilən istinad laboratoriyası) məzmuna görə yerindədir | /baxisimiz-ve-missiyamiz | Orta | Sentri | Hazır | |
| 26 | Dəyərlər (qayğı, dəqiqlik, təhlükəsizlik, cavabdehlik) bir qısa bölmədə, təsdiqə qədər gizli | /baxisimiz-ve-missiyamiz | Orta | Rəhbərlik | Təsdiq | Admin: Parametrlər, Ümumi, "Dəyərlər təsdiqlənib"; "Dəqiqlik" izahında daxili və xarici keyfiyyət nəzarəti iddiası da təsdiqlənsin |
| 27 | Komanda vahid formatda: ad titulsuz ("Dr.", "Д-р" yoxdur), dərəcə ayrıca sətirdə tam yazılışla, vəzifə, filial; başlıq "Mütəxəssislərimiz" | /komandamiz | Orta | Sentri | Hazır | 3 dildə eyni |
| 27 | Hər əməkdaşın adı (EN/RU transliterasiya), dərəcəsi, vəzifəsi, filialı | Admin: Mütəxəssislərimiz | Yüksək | Rəhbərlik / HR | Təsdiq | Hazırda dərəcə 2 nəfərdə, filial 2 nəfərdə |
| 27 | Qısa profillər (2-3 cümlə) | Admin: Mütəxəssislərimiz | Orta | Rəhbərlik / HR | Gözləyir | Profil yalnız "Məlumatlar təsdiqlənib" açarı yanılı olanda görünür |
| 28 | Xəbərlər (2) və Məlumatlar (4) ayrı; kök səhifə "Xəbərlər və məlumatlar", düymə "Hamısı"; köhnə ?kateqoriya=, ?category=, ?cat= parametrləri düzgün kateqoriyaya 301 | /xeberler | Yüksək | Sentri | Hazır | Brauzerdə kliklə 3 dildə yoxlanılıb: aktiv düymə, siyahı, say, yazıdakı kateqoriya keçidi və geri qayıdış eyni kateqoriya |
| 28 | Aprel konfransı: mətn keçmiş zamandadır ("keçirildi", "stendimizi ziyarət edənlərə təşəkkür"); sitat imzası komanda formatında | /xeberler/inci-laboratoriyalari-beynelxalq-konfransda | Orta | Sentri | Hazır | |
| 28 | Konfransın tam adı və tarixi (hazırda "beynəlxalq konfrans", "üç gün", dərc 10.04.2026) | Xəbər yazısı | Orta | Marketinq | Təsdiq | Təsdiqlənsə başlığa və ilk cümləyə yazılacaq |
| 28 | Elmi yazılar (Məlumatlar kateqoriyası, 4 yazı): tibbi redaktor, istinadlar, son baxış tarixi | Admin: Xəbərlər | Yüksək | Laboratoriya | Gözləyir | Sahələr var, doldurulanda yazının sonunda görünür; boş olanlar idarə panelinin ana səhifəsində siyahılanır |
| 28 | "Baxış" sayğacı ictimai hissədə göstərilmir (yalnız admin paneldə) | Bütün yazılar | Aşağı | Sentri | Hazır | |
| 29 | Qalereya albomları: düymə, URL-dən birbaşa açılış, köhnə ?album= parametri, geri qayıdış | /qalereya | Yüksək | Sentri | Hazır | Brauzerdə 3 dildə yoxlanılıb: başlıq, aktiv düymə, say və siyahı eyni albomu göstərir |
| 29 | Şəkil tədbir (xəbər), laborator bölmə və filialla əlaqələndirilir, keçid kimi görünür; izah və alternativ mətn ayrı | Admin: Qalereya | Orta | Sentri | Hazır | Tədbir fotoları xəbər yazılarına bağlanıb |
| 29 | Məxfilik: "nümunə etiketi, barkod, ekran, pasiyent məlumatı görünmür" açarı yanılı olmayan foto heç yerdə göstərilmir | Admin: Qalereya | Yüksək | Sentri | Hazır | Gözlə yoxlanıldı: barkodlu sınaq şüşələri (lab-5) və monitor görünən 2 foto (lab-1, svc-biokimya) gizlədildi |
| 29 | Lightbox: Tab ilə açılır (Enter), ← → Home End ilə keçid, "1 / 5" sayğacı, fokus pəncərədə qalır, Esc bağlayır, fokus açan şəklə qayıdır | Qalereya, ana səhifə | Yüksək | Sentri | Hazır | Brauzerdə klaviatura ilə yoxlanılıb, JS xətası yoxdur |
| 29 | Laborator fotolar stokdur ("İllüstrativ foto" nişanı); İnci Laboratoriyalarının öz bölmə və filial fotoları | Qalereya | Orta | Marketinq | Gözləyir | Real foto yüklənəndə bölmə və filial seçilsin, illüstrativ açarı söndürülsün |
| 14 | WCAG 2.2 AA: axe-core 30 səhifə x 2 ölçü (başlıq ardıcıllığı, landmark, banner nöqtəsi 24x24, mətn içi keçid alt xətti) | Bütün sayt | Yüksək | Sentri | Hazır | Pozuntu 0 (əvvəl 4 növ) |
| 14 | Mobil menyu klaviatura ilə: açılanda fokus menyuya, Esc bağlayır, fokus düyməyə qayıdır; axtarış sahəsində fokus göstəricisi | Bütün sayt | Yüksək | Sentri | Hazır | Playwright ilə yoxlanılıb |
| 14 | Üfüqi sürüşmə, WhatsApp düyməsi, banner pauzası, reduced-motion, JS-siz görünüş | Bütün sayt | Yüksək | Sentri | Hazır | 320-1024 px, 18 səhifə |
| 14 | Real iPhone Safari və Android Chrome | Bütün sayt | Yüksək | Sentri QA | Gözləyir | Yalnız emulyasiya aparılıb |
| 15 | Öz şriftlər (dilə görə preload), WebP (33 şəkil), banner AVIF, img ölçüləri, ilk ekranda gizlənməyən reveal | Bütün sayt | Orta | Sentri | Hazır | CLS 0-0,017 |
| 15 | Header blur, metrik ehtiyat şriftlər, məcburi layout çıxarıldı; A-Z siyahısında content-visibility | Bütün sayt | Orta | Sentri | Hazır | Lighthouse mobil: ana səhifə 45 → __HOME__ |
| 15 | Analitika: page_location sorğu parametrsiz, yalnız ümumi hadisələr, web_vitals (LCP, INP, CLS) | Bütün sayt | Yüksək | Sentri | Hazır | Testlə: axtarış mətni, ad, telefon, ünvan ötürülmür |
| 15 | Real istifadəçi p75 (LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1) | Bütün sayt | Orta | Sentri, Marketinq | Gözləyir | Yayımdan sonra GA4 web_vitals / PageSpeed |
| 09 | Kataloq təkrarları: 265 qrup axtarışda bir nəticə, canonical əsas qeydə; 32 qrup yoxlanmalı (docs/kataloq-tekrar-qeydler.csv) | /analizler | Orta | Sentri | Hazır | Fərqli testlər birləşdirilmir |
| 09 | Söz sırası və yiyəlik şəkilçisi: "D vitamini", "B12 vitamini", "tiroid hormonu" | /analizler | Orta | Sentri | Hazır | Əvvəl Kalsium birinci çıxırdı |
| 12 | Həkimlər və şirkətlər formasında "Müraciətin növü" (tərəfdaşlıq, konsultasiya, nümunə göndərmə, korporativ, müqavilə) və təşkilat sahəsi | /hekimler-ve-laboratoriyalar-ucun, /sirketler-ucun | Orta | Sentri | Hazır | 3 dildə göndərilib |

## 2. Üç dildə yoxlama ssenariləri

Avtomatlaşdırılmış: `node tests/tehvil-yoxlama.js <chromium>` və `node tests/qebul-elave.js <chromium>` (nəticələr: `docs/hesabat/InciLab_Internal_Technical_Report.md`, 5-ci bölmə).

| Ssenari | AZ | EN | RU |
|---|---|---|---|
| Analiz tap, hazırlığa və filiala bax | /analizler?q=TSH | /en/tests?q=TSH | /ru/analizy?q=ТТГ |
| Filialın ünvanı və iş saatları | /filiallar | /en/branches | /ru/filialy |
| Randevu göndər, təsdiq mesajını gör | /randevu | /en/appointment | /ru/zapis |
| Düzgün portala keç (pasiyent / təşkilat) | Yuxarı zolaq, "Həkimlər üçün" səhifəsi | eyni | eyni |
| Xəbər filtri | /xeberler/kateqoriya/melumatlar | /en/news/category/health-info | /ru/novosti/kategoriya/polezno-znat |
| Qalereya filtri | /qalereya/tedbirler | /en/gallery/events | /ru/galereya/meropriyatiya |
| Dil dəyişmə eyni səhifəyə aparır | hər səhifədə | | |
| Köhnə URL yönləndirmələri | /korporativ-xidmetler, /ferdi-xidmetler, ?cat=, ?album= | | |

## 3. Kənar komandalara bildiriş

- **Kataloq komandası (test.incilab.az):** səhifə `lang="en"` elan edir (13.12.2026 yenidən yoxlanıldı: /az səhifəsi hələ də `<html lang="en">`), mətn isə azərbaycancadır. Ekran oxuyucular mətni səhv tələffüz edir; `lang="az"` olmalıdır. EN/RU sorğuları da AZ mətn qaytarır.
- **Kataloqda olmayan məlumat:** test kodu, kateqoriya, qiymət, qəbul edən filial, əksər testlər üçün nəticə müddəti. Bunlar əlavə edilsə sayt avtomatik göstərəcək; hazırda admin paneldəki ümumi qeydlər işlədilir.
- **Kataloqda tapılmayan testlər:** anti-dsDNA, sidik / qan / nəcis kulturası, HE4, vankomisin, ikili / üçlü test, sitoloji və histopatoloji müayinə. Bu testlər varsa kataloqa əlavə edilməlidir.

## 4. Canlıya çıxmazdan əvvəl

1. Serverdə `php app/catalog_sync.php` gündəlik cron kimi qurulsun.
2. Admin paneldə Parametrlər, Analiz kataloqu bölməsi doldurulsun (sahib, yoxlama tarixi, sinonimlər, işarələnmiş testlər).
3. Tibbi mətnlər tibbi redaktorun təsdiqindən keçsin.
4. Canlıda LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1 ölçülsün.
