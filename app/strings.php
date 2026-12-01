<?php
/**
 * İnterfeys mətnlərinin standart dəyərləri (az/en/ru).
 * Admin paneldə "Tərcümələr" bölməsindən dəyişdirilə bilər, dəyişikliklər bazada saxlanılır.
 */
defined('ROOT') || exit;

return [
    // Naviqasiya və ümumi
    'home'              => ['az' => 'Ana səhifə', 'en' => 'Home', 'ru' => 'Главная'],
    'services'          => ['az' => 'Xidmət sahələri', 'en' => 'Fields of service', 'ru' => 'Направления'],
    'blog'              => ['az' => 'Xəbərlər', 'en' => 'News', 'ru' => 'Новости'],
    'team'              => ['az' => 'Komandamız', 'en' => 'Our team', 'ru' => 'Наша команда'],
    'branches'          => ['az' => 'Filiallar', 'en' => 'Branches', 'ru' => 'Филиалы'],
    'gallery'           => ['az' => 'Qalereya', 'en' => 'Gallery', 'ru' => 'Галерея'],
    'partners'          => ['az' => 'Tərəfdaşlar', 'en' => 'Partners', 'ru' => 'Партнёры'],
    'faq'               => ['az' => 'Ən çox verilən suallar', 'en' => 'Frequently asked questions', 'ru' => 'Часто задаваемые вопросы'],
    'contact'           => ['az' => 'Əlaqə', 'en' => 'Contact', 'ru' => 'Контакты'],
    'about'             => ['az' => 'Haqqımızda', 'en' => 'About us', 'ru' => 'О нас'],
    'search'            => ['az' => 'Axtarış', 'en' => 'Search', 'ru' => 'Поиск'],
    'menu'              => ['az' => 'Menyu', 'en' => 'Menu', 'ru' => 'Меню'],
    'close'             => ['az' => 'Bağla', 'en' => 'Close', 'ru' => 'Закрыть'],
    'language'          => ['az' => 'Dil', 'en' => 'Language', 'ru' => 'Язык'],
    'read_more'         => ['az' => 'Ətraflı', 'en' => 'Learn more', 'ru' => 'Подробнее'],
    'view_all'          => ['az' => 'Hamısına bax', 'en' => 'View all', 'ru' => 'Смотреть все'],
    'back_home'         => ['az' => 'Ana səhifəyə qayıt', 'en' => 'Back to home', 'ru' => 'На главную'],
    'appointment'       => ['az' => 'Randevu al', 'en' => 'Book a visit', 'ru' => 'Записаться'],
    'test_guide'        => ['az' => 'Test bələdçisi', 'en' => 'Test guide', 'ru' => 'Справочник тестов'],
    'online_results'    => ['az' => 'Onlayn nəticə', 'en' => 'Online results', 'ru' => 'Результаты онлайн'],
    'hotline'           => ['az' => 'Qaynar xətt', 'en' => 'Hotline', 'ru' => 'Горячая линия'],
    'call_now'          => ['az' => 'İndi zəng edin', 'en' => 'Call now', 'ru' => 'Позвонить'],
    'write_whatsapp'    => ['az' => 'WhatsApp-da yazın', 'en' => 'Message on WhatsApp', 'ru' => 'Написать в WhatsApp'],
    'skip_to_content'   => ['az' => 'Məzmuna keç', 'en' => 'Skip to content', 'ru' => 'Перейти к содержимому'],

    // Ana səhifə
    'services_kicker'   => ['az' => 'Xidmət sahələri', 'en' => 'Fields of service', 'ru' => 'Направления'],
    'services_title'    => ['az' => 'Bir damladan dəqiq cavaba', 'en' => 'From a single drop to a precise answer', 'ru' => 'От одной капли к точному ответу'],
    'team_kicker'       => ['az' => 'Həkimlərimiz', 'en' => 'Our doctors', 'ru' => 'Наши врачи'],
    'team_title'        => ['az' => 'Peşəkar komanda', 'en' => 'A professional team', 'ru' => 'Профессиональная команда'],
    'blog_kicker'       => ['az' => 'Xəbərlər', 'en' => 'News', 'ru' => 'Новости'],
    'blog_title'        => ['az' => 'Son yeniliklər', 'en' => 'Latest news', 'ru' => 'Последние новости'],
    'testimonials_kicker' => ['az' => 'Rəylər', 'en' => 'Reviews', 'ru' => 'Отзывы'],
    'testimonials_title'  => ['az' => 'Pasiyentlərimiz bizim haqqımızda', 'en' => 'What our patients say', 'ru' => 'Пациенты о нас'],
    'partners_title'    => ['az' => 'Tərəfdaşlarımız', 'en' => 'Our partners', 'ru' => 'Наши партнёры'],
    'video_title'       => ['az' => 'Tanıtım videomuz', 'en' => 'Our introduction video', 'ru' => 'Наш видеоролик'],
    'why_us_kicker'     => ['az' => 'Üstünlüklərimiz', 'en' => 'Why choose us', 'ru' => 'Наши преимущества'],
    'why_us_title'      => ['az' => 'Niyə İnci Laboratoriyaları?', 'en' => 'Why İnci Laboratories?', 'ru' => 'Почему Лаборатории İnci?'],
    'cta_title'         => ['az' => 'Sağlamlığınıza bu gün diqqət edin', 'en' => 'Look after your health today', 'ru' => 'Позаботьтесь о здоровье уже сегодня'],
    'cta_text'          => ['az' => 'Randevu və ya məsləhət üçün bizimlə əlaqə saxlayın.', 'en' => 'Get in touch to book a visit or ask for advice.', 'ru' => 'Свяжитесь с нами для записи или консультации.'],
    'client'            => ['az' => 'Pasiyent', 'en' => 'Patient', 'ru' => 'Пациент'],
    'album_lab'         => ['az' => 'Laboratoriya', 'en' => 'Laboratory', 'ru' => 'Лаборатория'],
    'album_equipment'   => ['az' => 'Avadanlıqlar', 'en' => 'Equipment', 'ru' => 'Оборудование'],
    'album_events'      => ['az' => 'Tədbirlər', 'en' => 'Events', 'ru' => 'Мероприятия'],

    // Randevu forması
    'appt_kicker'       => ['az' => 'Onlayn randevu', 'en' => 'Online booking', 'ru' => 'Онлайн-запись'],
    'appt_title'        => ['az' => 'Randevu üçün müraciət', 'en' => 'Request an appointment', 'ru' => 'Заявка на запись'],
    'appt_text'         => ['az' => 'Formu doldurun, operatorumuz sizinlə əlaqə saxlayıb vaxtı təsdiqləsin.', 'en' => 'Fill in the form and our operator will call you to confirm the time.', 'ru' => 'Заполните форму, и оператор свяжется с вами для подтверждения времени.'],
    'appt_branch'       => ['az' => 'Filial', 'en' => 'Branch', 'ru' => 'Филиал'],
    'appt_service'      => ['az' => 'Xidmət', 'en' => 'Service', 'ru' => 'Услуга'],
    'appt_date'         => ['az' => 'Arzu olunan tarix', 'en' => 'Preferred date', 'ru' => 'Желаемая дата'],
    'appt_home'         => ['az' => 'Evdə nümunə alma', 'en' => 'Home sampling', 'ru' => 'Забор на дому'],
    'appt_any'          => ['az' => 'Fərq etməz', 'en' => 'Any', 'ru' => 'Не важно'],
    'appt_send'         => ['az' => 'Randevu al', 'en' => 'Book now', 'ru' => 'Записаться'],
    'appt_subject'      => ['az' => 'Randevu', 'en' => 'Appointment', 'ru' => 'Запись'],

    // Xidmətlər
    'other_services'    => ['az' => 'Digər xidmət sahələri', 'en' => 'Other fields', 'ru' => 'Другие направления'],
    'view_tests'        => ['az' => 'Testlərə bax', 'en' => 'View tests', 'ru' => 'Смотреть тесты'],
    'download'          => ['az' => 'Yüklə', 'en' => 'Download', 'ru' => 'Скачать'],
    'main_lab'          => ['az' => 'Mərkəzi laboratoriya', 'en' => 'Central laboratory', 'ru' => 'Центральная лаборатория'],

    // Xəbərlər
    'all_categories'    => ['az' => 'Bütün xəbərlər', 'en' => 'All news', 'ru' => 'Все новости'],
    'related_posts'     => ['az' => 'Digər xəbərlər', 'en' => 'More news', 'ru' => 'Другие новости'],
    'no_posts'          => ['az' => 'Hələlik xəbər yoxdur.', 'en' => 'No news yet.', 'ru' => 'Пока нет новостей.'],
    'views'             => ['az' => 'baxış', 'en' => 'views', 'ru' => 'просмотров'],
    'min_read'          => ['az' => 'dəq oxuma', 'en' => 'min read', 'ru' => 'мин чтения'],
    'share'             => ['az' => 'Paylaş', 'en' => 'Share', 'ru' => 'Поделиться'],
    'prev'              => ['az' => 'Əvvəlki', 'en' => 'Previous', 'ru' => 'Назад'],
    'next'              => ['az' => 'Növbəti', 'en' => 'Next', 'ru' => 'Далее'],
    'search_placeholder'=> ['az' => 'Test, xidmət və ya xəbər axtarın...', 'en' => 'Search tests, services or news...', 'ru' => 'Поиск тестов, услуг или новостей...'],
    'search_results'    => ['az' => 'Axtarış nəticələri', 'en' => 'Search results', 'ru' => 'Результаты поиска'],
    'nothing_found'     => ['az' => 'Heç nə tapılmadı.', 'en' => 'Nothing found.', 'ru' => 'Ничего не найдено.'],
    'toc'               => ['az' => 'Mündəricat', 'en' => 'Contents', 'ru' => 'Содержание'],

    // Əlaqə
    'contact_kicker'    => ['az' => 'Bizimlə əlaqə', 'en' => 'Get in touch', 'ru' => 'Свяжитесь с нами'],
    'contact_title'     => ['az' => 'Mesajınızı göndərin', 'en' => 'Send us a message', 'ru' => 'Отправьте сообщение'],
    'phone'             => ['az' => 'Telefon', 'en' => 'Phone', 'ru' => 'Телефон'],
    'email'             => ['az' => 'E-poçt', 'en' => 'E-mail', 'ru' => 'E-mail'],
    'address'           => ['az' => 'Ünvan', 'en' => 'Address', 'ru' => 'Адрес'],
    'working_hours'     => ['az' => 'İş saatları', 'en' => 'Working hours', 'ru' => 'Часы работы'],
    'form_name'         => ['az' => 'Ad, soyad', 'en' => 'Full name', 'ru' => 'Имя, фамилия'],
    'form_email'        => ['az' => 'E-poçt ünvanınız', 'en' => 'Your e-mail', 'ru' => 'Ваш e-mail'],
    'form_phone'        => ['az' => 'Telefon nömrəniz', 'en' => 'Your phone', 'ru' => 'Ваш телефон'],
    'form_subject'      => ['az' => 'Mövzu', 'en' => 'Subject', 'ru' => 'Тема'],
    'form_message'      => ['az' => 'Mesajınız', 'en' => 'Your message', 'ru' => 'Ваше сообщение'],
    'form_send'         => ['az' => 'Göndər', 'en' => 'Send', 'ru' => 'Отправить'],
    'form_success'      => ['az' => 'Təşəkkür edirik! Müraciətiniz qəbul edildi, tezliklə sizinlə əlaqə saxlayacağıq.', 'en' => 'Thank you! Your request has been received, we will contact you shortly.', 'ru' => 'Спасибо! Ваша заявка принята, мы скоро свяжемся с вами.'],
    'form_error'        => ['az' => 'Zəhmət olmasa, adınızı və telefon və ya e-poçt ünvanınızı düzgün daxil edin.', 'en' => 'Please enter your name and a valid phone number or e-mail.', 'ru' => 'Пожалуйста, укажите имя и корректный телефон или e-mail.'],
    'form_expired'      => ['az' => 'Sessiyanın vaxtı bitib, səhifəni yeniləyib yenidən cəhd edin.', 'en' => 'Your session has expired, please reload the page and try again.', 'ru' => 'Сессия истекла, обновите страницу и попробуйте снова.'],
    'form_too_many'     => ['az' => 'Çox sayda müraciət göndərilib. Bir az sonra yenidən cəhd edin.', 'en' => 'Too many requests. Please try again later.', 'ru' => 'Слишком много заявок. Попробуйте позже.'],
    'form_privacy'      => ['az' => 'Məlumatlarınız məxfi saxlanılır.', 'en' => 'Your data is kept confidential.', 'ru' => 'Ваши данные конфиденциальны.'],
    'open_map'          => ['az' => 'Xəritədə aç', 'en' => 'Open in Google Maps', 'ru' => 'Открыть на карте'],
    'map'               => ['az' => 'Xəritə', 'en' => 'Map', 'ru' => 'Карта'],

    // Footer
    'quick_links'       => ['az' => 'Keçidlər', 'en' => 'Quick links', 'ru' => 'Ссылки'],
    'follow_us'         => ['az' => 'Bizi izləyin', 'en' => 'Follow us', 'ru' => 'Мы в соцсетях'],
    'rights'            => ['az' => 'Bütün hüquqlar qorunur.', 'en' => 'All rights reserved.', 'ru' => 'Все права защищены.'],

    // Xəta
    'not_found_title'   => ['az' => 'Səhifə tapılmadı', 'en' => 'Page not found', 'ru' => 'Страница не найдена'],
    'not_found_text'    => ['az' => 'Axtardığınız səhifə silinib və ya ünvan səhv yazılıb.', 'en' => 'The page you are looking for was removed or the address is incorrect.', 'ru' => 'Страница, которую вы ищете, удалена или адрес указан неверно.'],
];
