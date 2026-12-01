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
             'elaqe' => 'contact', 'randevu' => 'appointment', 'axtaris' => 'search'],
    'en' => ['services' => 'services', 'news' => 'blog', 'team' => 'team',
             'branches' => 'branches', 'gallery' => 'gallery', 'partners' => 'partners', 'faq' => 'faq',
             'contact' => 'contact', 'appointment' => 'appointment', 'search' => 'search'],
    'ru' => ['uslugi' => 'services', 'novosti' => 'blog', 'komanda' => 'team',
             'filialy' => 'branches', 'galereya' => 'gallery', 'partnery' => 'partners', 'voprosy' => 'faq',
             'kontakty' => 'contact', 'zapis' => 'appointment', 'poisk' => 'search'],
];

/** Köhnə statik sayt URL-lərindən yeni bölmələrə 301 yönləndirmə */
const LEGACY_REDIRECTS = [
    'index.html' => 'home', 'haqqimizda.html' => 'page:haqqimizda', 'xidmetler.html' => 'services',
    'ferdi.html' => 'page:ferdi-xidmetler', 'korporativ.html' => 'page:korporativ-xidmetler',
    'check-up.html' => 'services', 'check-up' => 'services', 'chek-ap' => 'services', 'filiallar.html' => 'branches', 'xeberler.html' => 'blog', 'elaqe.html' => 'contact',
    'komandamiz' => 'team', 'elaqe' => 'contact', 'e-randevu' => 'appointment', 'biz-kimik' => 'page:haqqimizda',
];
