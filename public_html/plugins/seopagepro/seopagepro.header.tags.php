<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=header.tags
[END_COT_EXT]
==================== */

/**
 * Seo Page Pro plug for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
 * Purpose: переопределение HEADER_TITLE и HEADER_META_DESCRIPTION для шаблона header.tpl на странице статьи.
 * Notes: Page module. Формирует только заголовок и описание.
 * Filename: seopagepro.header.tags.php
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// В этом хуке (header.php) $t - шаблон header.tpl, $pag - строка просматриваемой страницы
// (её собрал page.php до подключения header.php), $m - режим модуля page, $env - окружение.
global $pag, $t, $m, $env;

// Работаем только на просмотре одной страницы: location = 'pages' и режим main
$seopagepro_location = $env['location'] ?? (Cot::$env['location'] ?? '');
if ($seopagepro_location === 'pages' && ($m ?? 'main') === 'main' && isset($pag, $t) && is_array($pag)) {
    // Подключаем функции плагина
    require_once cot_incfile('seopagepro', 'plug');

    // Все данные считаются один раз за запрос (перевод i18n, очистка текста, описание)
    $seopagepro_data = seopagepro_page_data($pag);

    // Приоритет описания: page_desc -> page_metadesc -> текст страницы; слова не слипаются, длина до 160 символов.
    // Значения экранируются один раз здесь, шаблон header.tpl выводит их как есть.
    /** @var cotpl_block $t */
    $t->assign([
        'HEADER_TITLE' => seopagepro_e($seopagepro_data['title']),
        'HEADER_META_DESCRIPTION' => seopagepro_e($seopagepro_data['description']),
    ]);
}
