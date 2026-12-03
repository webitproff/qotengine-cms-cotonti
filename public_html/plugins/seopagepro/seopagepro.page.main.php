<?php

/* ====================
[BEGIN_COT_EXT]
Hooks=page.main
[END_COT_EXT]
==================== */
/**
 * Seo Page Pro plug for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Purpose: Обработка страницы перед рендерингом для добавления мета-тегов Open Graph, Twitter Card и Schema.org (BlogPosting).
 * Notes: Адаптировано из SeoMarketPro под модуль page (статьи).
 * Filename: seopagepro.page.main.php
 * @package SeoPagePro
 * @version 3.0.3
 * @copyright (c) webitproff 2025 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */
// пространство имен. класс UsersHelper
use cot\users\UsersHelper;

// === Секция 1: Проверка окружения ===
// Защита от прямого доступа к файлу — скрипт работает только внутри Cotonti
defined('COT_CODE') or die('Wrong URL');
// === Секция 2: Подключение зависимостей ===
// Подключаем основной файл плагина seopagepro (содержит функции очистки текста и поиска первого изображения)
require_once cot_incfile('seopagepro', 'plug');
// Если функция cot_string_truncate не найдена — прерываем выполнение плагина (защита от ошибок)
if (!function_exists('cot_string_truncate')) {
    return;
}
// Подключаем языковой файл плагина для локализованных строк (например, "Неизвестный автор")
require_once cot_langfile('seopagepro', 'plug');
// Объявляем глобальные переменные базы данных, которые будут использоваться в запросах
// $db_i18n_structure для перевода названий категорий $db_i18n_pages добавлена для поддержки переводов i18n
global $db, $db_structure, $db_users, $db_i18n_pages, $db_i18n_structure; 

// === Секция 3: Инициализация переменных ===
// Базовый URL сайта без слеша в конце (используется в JSON-LD и ссылках на автора)
$baseUrl = rtrim(Cot::$cfg['mainurl'], '/');
// Переменная для первого изображения страницы
$page_image = '';
// Полный URL логотипа сайта из настроек плагина (для publisher.logo в Schema.org)
$page_logo_image = '';
// Текущая локаль страницы (ru, en и т.д.)
$page_locale = '';
// Имя автора для Schema.org
$page_author_name = '';
// URL профиля автора для Schema.org (author.url)
$page_author_url = '';
// Заголовок страницы (с приоритетом metatitle)
$page_title = '';
// Описание страницы для OG, Twitter и Schema
$page_description = '';
// Ключевые слова (не используются в разметке, но оставлены для совместимости)
$page_keywords = '';
// ID страницы
$page_id = 0;
// Дата публикации страницы
$page_date = 0;
// Дата модификации страницы 
$page_updated = 0;
// Относительный URL страницы
$page_url = '';
// Название категории для хлебных крошек
$page_category_name = '';
// Open Graph: тип контента из настроек плагина
$seopagepro_type_og = !empty($cfg['plugin']['seopagepro']['seopagepro_type_og'])
        ? $cfg['plugin']['seopagepro']['seopagepro_type_og']
        : 'article';
// JSON-LD: тип контента из настроек плагина		
$seopagepro_type_ldjson = !empty($cfg['plugin']['seopagepro']['seopagepro_type_ldjson'])
        ? $cfg['plugin']['seopagepro']['seopagepro_type_ldjson']
        : 'article';

// === Секция 4: Формирование данных для мета-тегов ===
// Проверка наличия массива $pag — это стандарт Cotonti для одиночной страницы
if (isset($pag) && is_array($pag)) { 
    // === Поддержка плагина i18n (Content Internationalization) ===
    // Определяем текущую локаль пользователя
    $current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];
    // Если плагин i18n активен и локаль не дефолтная — загружаем перевод из таблицы i18n_pages
    // === Поддержка плагина i18n (Content Internationalization) ===
    // Определяем текущую локаль пользователя
    $current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];
    // Если плагин i18n активен и локаль не дефолтная — загружаем перевод из таблицы i18n_pages
    if (cot_plugin_active('i18n') && $current_locale !== Cot::$cfg['defaultlang'] && isset($pag['page_id'])) {
        // Запрос переводов: title, desc, text для текущего page_id и локали
        $translation = $db->query(
            "SELECT ipage_title, ipage_desc, ipage_text
             FROM $db_i18n_pages
             WHERE ipage_id = ? AND ipage_locale = ?",
            [$pag['page_id'], $current_locale]
        )->fetch(PDO::FETCH_ASSOC);
        // Если перевод найден — переопределяем соответствующие поля в $pag
        if ($translation) {
            if (!empty($translation['ipage_title'])) {
                $pag['page_title'] = $translation['ipage_title'];
                $pag['page_metatitle'] = $translation['ipage_title']; // !!! переопределяем metatitle
            }
            if (!empty($translation['ipage_desc'])) $pag['page_desc'] = $translation['ipage_desc'];
            if (!empty($translation['ipage_text'])) $pag['page_text'] = $translation['ipage_text'];
        }
    }

    // Извлечение первого изображения из текста страницы с помощью функции из seopagepro
    $page_image = get_seopagepro_main_first_image($pag['page_id'] ?? 0);
    // Устанавливаем локаль страницы (уже учитывает i18n)
    $page_locale = $current_locale;

    // === Обработка автора страницы через штатный Class UsersHelper ===
    //use cot\users\UsersHelper;
    $usersHelper = UsersHelper::getInstance();

    if (!empty($pag['page_ownerid'])) {
        $page_author_name = $usersHelper->getFullName($pag);
        $page_author_url = $usersHelper->getUrl($pag, '', false, true); // absolute URL для Schema.org
    } else {
        $page_author_name = Cot::$L['seopagepro_unknown_author'];
        $page_author_url = '';
    }

    // Заголовок: сначала metatitle, потом обычный title (уже с учётом перевода)
    $page_title = !empty($pag['page_metatitle'])
        ? $pag['page_metatitle']
        : ($pag['page_title'] ?? '');
    // Описание: сначала metadesc, потом очищенный текст (уже с учётом перевода)
    $page_description = !empty($pag['page_metadesc'])
        ? $pag['page_metadesc']
        : strip_tags(html_entity_decode($pag['page_text'] ?? ''));
    // Ключевые слова (обычно задаются вручную)
    $page_keywords = !empty($pag['page_keywords'])
        ? cot_string_truncate($pag['page_keywords'], 255)
        : '';
    // ID страницы
    $page_id = (int)$pag['page_id'] ?? 0;
    // Дата публикации
    $page_date = (int)($pag['page_date'] ?? time());
    // Дата модификации (fallback на дату публикации)
    $page_updated = (int)($pag['page_begin'] ?? $page_date);
    // Формирование URL страницы (с поддержкой alias)
    $page_url = empty($pag['page_alias'])
        ? cot_url('page', 'c=' . $pag['page_cat'] . '&id=' . $page_id, '', true)
        : cot_url('page', 'c=' . $pag['page_cat'] . '&al=' . $pag['page_alias'], '', true);
    // Получение названия категории для хлебных крошек
    // Получение названия категории для хлебных крошек с поддержкой i18n_structure
    $category_code = $pag['page_cat'] ?? '';
    if (!empty($category_code)) {
        // Сначала пытаемся взять перевод из i18n_structure (если i18n активен и локаль не дефолтная)
        if (cot_plugin_active('i18n') && $current_locale !== Cot::$cfg['defaultlang']) {
            $cat_translation = $db->query(
                "SELECT istructure_title FROM $db_i18n_structure
                 WHERE istructure_code = ? AND istructure_locale = ?",
                [$category_code, $current_locale]
            )->fetchColumn();
            if ($cat_translation) {
                $page_category_name = htmlspecialchars($cat_translation, ENT_QUOTES, 'UTF-8');
            }
        }
        // Если перевода нет — берём из основной таблицы structure
        if (empty($page_category_name)) {
            $category_name_result = $db->query(
                "SELECT structure_title FROM $db_structure WHERE structure_code = ? AND structure_area = 'page'",
                [$category_code]
            )->fetchColumn();
            $page_category_name = !empty($category_name_result)
                ? htmlspecialchars($category_name_result, ENT_QUOTES, 'UTF-8')
                : htmlspecialchars($category_code, ENT_QUOTES, 'UTF-8');
        }
    }
}
// Финальное описание для OG/Twitter (обрезанное и очищенное)
$descriptionText = $pag['page_desc'] ?: $pag['page_text'];
$page_description = cot_string_truncate(seopagepro_descriptionText_cleaning($descriptionText ?? ''), 160, true, false);
// === Секция 5: Формирование HTML-кода мета-тегов ===
$meta_tags = '';
// Open Graph: заголовок
$meta_tags .= '<meta property="og:title" content="' . htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Open Graph: описание
$meta_tags .= '<meta property="og:description" content="' . htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Open Graph: тип контента 
$meta_tags .= '<meta property="og:type" content="' . $seopagepro_type_og . '">' . "\n";
// Open Graph: полный URL страницы
$meta_tags .= '<meta property="og:url" content="' . htmlspecialchars(Cot::$cfg['mainurl'] . '/' . $page_url, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Open Graph: изображение (с фолбэком на nonimage)
$meta_tags .= '<meta property="og:image" content="' . htmlspecialchars($page_image ?: Cot::$cfg['plugin']['seopagepro']['nonimage'], ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Open Graph: alt для изображения
$meta_tags .= '<meta property="og:image:alt" content="' . htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Open Graph: название сайта
$meta_tags .= '<meta property="og:site_name" content="' . htmlspecialchars(Cot::$cfg['maintitle'], ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Open Graph: локаль
$meta_tags .= '<meta property="og:locale" content="' . htmlspecialchars($page_locale, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Twitter Card: тип карточки
$meta_tags .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
// Twitter: заголовок
$meta_tags .= '<meta name="twitter:title" content="' . htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Twitter: описание
$meta_tags .= '<meta name="twitter:description" content="' . htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') . '">' . "\n";
// Twitter: изображение
$meta_tags .= '<meta name="twitter:image" content="' . htmlspecialchars($page_image ?: Cot::$cfg['plugin']['seopagepro']['nonimage'], ENT_QUOTES, 'UTF-8') . '">' . "\n";


// ===================== BREADCRUMBLIST JSON-LD =====================
// Абсолютный base URL
$baseUrl = rtrim(Cot::$cfg['mainurl'], '/'); // https://domain.com

$breadcrumbItems = [];
// Главная
$breadcrumbItems[] = [
    "@type" => "ListItem",
    "position" => 1,
    "name" => $L['Home'],
    "item" => $baseUrl
];

// Категория (полный URL)
if (!empty($page_category_name) && !empty($pag['page_cat'])) {
    $breadcrumbItems[] = [
        "@type" => "ListItem",
        "position" => 2,
        "name" => $page_category_name,
        "item" => $baseUrl . cot_url('page', 'c=' . $pag['page_cat'], '', true) // полный URL
    ];
}

// Текущая статья (полный URL)
$breadcrumbItems[] = [
    "@type" => "ListItem",
    "position" => 3,
    "name" => $page_title,
    "item" => $baseUrl . $page_url // уже полный
];

$breadcrumbJSON = [
    "@context" => "https://schema.org",
    "@type" => "BreadcrumbList",
    "itemListElement" => $breadcrumbItems
];

// Вставка в <head>
Cot::$out['head'] .= '<script type="application/ld+json">'
    . json_encode(
        $breadcrumbJSON,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    )
    . '</script>' . "\n";
// ===================== BREADCRUMBLIST JSON-LD =====================



// ===================== BLOGPOSTING JSON-LD =====================
// Полный URL статьи
$articlePageUrl = Cot::$cfg['mainurl'] . '/' . ltrim($page_url, '/');
// Полный текст статьи (уже с учётом перевода i18n)
$descriptionTextJSON = $pag['page_text'] ?? '';
// Длинное описание для Schema (очищенное и обрезанное до 2500 символов)
$descriptionTextJSON = cot_string_truncate(seopagepro_descriptionText_cleaning($descriptionTextJSON), 2500, true, false);
// Подсчёт слов (универсальный для русского и английского)
$full_text = $pag['page_text'] ?? '';
$clean_text = strip_tags($full_text);
$clean_text = preg_replace('/\s+/', ' ', $clean_text);
$clean_text = trim($clean_text);
$wordCount = !empty($clean_text) ? str_word_count($clean_text, 0, 'АаБбВвГгДдЕеЁёЖжЗзИиЙйКкЛлМмНнОоПпРрСсТтУуФфХхЦцЧчШшЩщЪъЫыЬьЭэЮюЯя0123456789-') : 0;

// Изображение для Schema (с фолбэком)
$articleImage = !empty($page_image)
    ? $page_image
    : Cot::$cfg['plugin']['seopagepro']['nonimage'];
	
// Определяем заглушку по умолчанию: используем конфигурацию или резервный путь
$page_logo_image = !empty($cfg['plugin']['seopagepro']['nonlogo'])
	? rtrim($cfg['mainurl'], '/') . '/' . ltrim($cfg['plugin']['seopagepro']['nonlogo'], '/')
	: rtrim($cfg['mainurl'], '/') . '/images/default-placeholder.jpg';

	
// Структура BlogPosting
$articleJSON = [
    "@context" => "https://schema.org",
    "@type" => $seopagepro_type_ldjson,
    "headline" => $page_title,
    "description" => $descriptionTextJSON,
    "url" => $articlePageUrl,
    "mainEntityOfPage" => [
        "@type" => "WebPage",
        "@id" => $articlePageUrl
    ],
    "image" => [
        "@type" => "ImageObject",
        "url" => $articleImage,
        "width" => 1200,
        "height" => 630
    ],
    "author" => [
        "@type" => "Person",
        "name" => $page_author_name,
        "url" => $page_author_url
    ],
    "publisher" => [
        "@type" => "Organization",
        "name" => Cot::$cfg['maintitle'],
        "url" => Cot::$cfg['mainurl'],
        "logo" => [
            "@type" => "ImageObject",
            "url" => $page_logo_image
        ]
    ],
    "datePublished" => gmdate('c', $page_date),
    "dateModified" => gmdate('c', $page_updated),
    "inLanguage" => $page_locale,
    "wordCount" => (int)$wordCount
];
// Вставка JSON-LD в <head>
Cot::$out['head'] .= '<script type="application/ld+json">'
    . json_encode($articleJSON, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
    . '</script>';
	
// ===================== BLOGPOSTING JSON-LD =====================



// === Секция 6: Добавление мета-тегов в вывод ===
// Добавляем все сформированные OG и Twitter теги в общий вывод мета-тегов
global $out;
$out['meta'] = (isset($out['meta']) ? $out['meta'] : '') . $meta_tags;