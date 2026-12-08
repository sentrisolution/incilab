<?php
/**
 * Dillər və dillərə görə URL seqmentləri.
 * İnterfeys mətnlərini admin paneldə "Tərcümələr" bölməsindən dəyişmək olar.
 */
defined('ROOT') || exit;

const LANGS = ['az' => 'Azərbaycan', 'en' => 'English', 'ru' => 'Русский'];
const LANG_SHORT = ['az' => 'AZ', 'en' => 'EN', 'ru' => 'RU'];
const LANG_LOCALE = ['az' => 'az_AZ', 'en' => 'en_US', 'ru' => 'ru_RU'];
const DEFAULT_LANG = 'az';

/** Hər dil üçün bölmə URL-ləri: seqment => route */
const ROUTE_SEGMENTS = [
    'az' => ['xidmetler' => 'services', 'xeberler' => 'blog', 'komandamiz' => 'team',
             'filiallar' => 'branches', 'qalereya' => 'gallery', 'partnyorlar' => 'partners', 'suallar' => 'faq',
             'elaqe' => 'contact', 'randevu' => 'appointment', 'axtaris' => 'search', 'analizler' => 'tests'],
    'en' => ['services' => 'services', 'news' => 'blog', 'team' => 'team',
             'branches' => 'branches', 'gallery' => 'gallery', 'partners' => 'partners', 'faq' => 'faq',
             'contact' => 'contact', 'appointment' => 'appointment', 'search' => 'search', 'tests' => 'tests'],
    'ru' => ['uslugi' => 'services', 'novosti' => 'blog', 'komanda' => 'team',
             'filialy' => 'branches', 'galereya' => 'gallery', 'partnery' => 'partners', 'voprosy' => 'faq',
             'kontakty' => 'contact', 'zapis' => 'appointment', 'poisk' => 'search', 'analizy' => 'tests'],
];

/** Xəbər kateqoriyası URL seqmenti: /xeberler/kateqoriya/melumatlar */
const CAT_SEGMENT = ['az' => 'kateqoriya', 'en' => 'category', 'ru' => 'kategoriya'];

/** Qalereya albomları: açar => dillərə görə URL seqmenti */
const GALLERY_ALBUMS = [
    'lab' => ['az' => 'laboratoriya', 'en' => 'laboratory', 'ru' => 'laboratoriya'],
    'equipment' => ['az' => 'avadanliqlar', 'en' => 'equipment', 'ru' => 'oborudovanie'],
    'events' => ['az' => 'tedbirler', 'en' => 'events', 'ru' => 'meropriyatiya'],
];

/** Köhnə statik sayt URL-lərindən yeni bölmələrə 301 yönləndirmə */
const LEGACY_REDIRECTS = [
    'index.html' => 'home', 'haqqimizda.html' => 'page:haqqimizda', 'xidmetler.html' => 'services',
    'ferdi.html' => 'page:pasiyentler-ucun', 'ferdi-xidmetler' => 'page:pasiyentler-ucun', 'individual-services' => 'page:pasiyentler-ucun', 'individualnye-uslugi' => 'page:pasiyentler-ucun', 'korporativ.html' => 'page:sirketler-ucun',
    'check-up.html' => 'services', 'check-up' => 'services', 'chek-ap' => 'services', 'filiallar.html' => 'branches', 'xeberler.html' => 'blog', 'elaqe.html' => 'contact',
    'komandamiz' => 'team', 'elaqe' => 'contact', 'e-randevu' => 'appointment', 'biz-kimik' => 'page:haqqimizda',
    'korporativ-xidmetler' => 'page:sirketler-ucun', 'corporate-services' => 'page:sirketler-ucun', 'korporativnye-uslugi' => 'page:sirketler-ucun',
    'test-beledcisi' => 'tests', 'testler' => 'tests',
];
