<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.extrafields.tags
[END_COT_EXT]
==================== */

/**
 * ============================================================================
 * cotcp.admin.extrafields.tags.php — хук-файл плагина CotCP для вывода
 *                                     сводной информации о текущей таблице
 *                                     дополнительных полей.
 * ============================================================================
 *
 * Назначение:
 *   Формирует информационный блок о текущей таблице дополнительных полей
 *   (location) и её расширении-владельце (system / module / plug) и
 *   присваивает готовый HTML в XTemplate-тег {COTCP_EXTRAFIELDS_INFO}
 *   админ-шаблона страницы «Дополнительные поля».
 *
 *   Хук срабатывает в system/admin/admin.extrafields.php в блоке:
 *     foreach (cot_getextplugins('admin.extrafields.tags') as $pl) { include $pl; }
 *   — после цикла вывода строк EXTRAFIELDS_ROW и до $t->parse('MAIN.TABLE').
 *
 * Место в архитектуре:
 *   - Файл плагина:           plugins/cotcp/cotcp.admin.extrafields.tags.php
 *   - Плагин:                 cotcp
 *   - Хук:                    admin.extrafields.tags
 *   - Родительский файл ядра: system/admin/admin.extrafields.php
 *   - Родительский API ядра:  system/extrafields.php
 *   - Шаблонизатор ядра:      system/cotemplate.php (класс XTemplate)
 *   - Родительский шаблон:    themes/admin/{admintheme}/admin.extrafields.tpl
 *   - Подшаблон блока:        themes/admin/cotcp/plugins/cotcp/cotcp.admin.extrafields.info.tpl
 *   - Функция рендера:        cotcp_render_tpl() (plugins/cotcp/inc/cotcp.functions.php)
 *   - Подключение плагина:    require_once cot_incfile('cotcp', 'plug');
 *   - Обнаружение хука:       cot_getextplugins('admin.extrafields.tags')
 *
 * Переменные хука (доступны из scope system/admin/admin.extrafields.php):
 *   string $n
 *       Имя location extrafields (например, cot_structure). Может быть
 *       пустым, если admin.extrafields.php работает в режиме списка таблиц.
 *
 *   XTemplate $t
 *       Объект шаблона admin.extrafields.tpl, в который присваиваются теги
 *       и впоследствии парсится блок MAIN.TABLE.
 *
 *   array $extra_whitelist
 *       Белый список допустимых таблиц extrafields с метаданными:
 *         [
 *           'cot_structure' => [
 *               'name'    => 'cot_structure',
 *               'caption' => 'Categories',
 *               'type'    => 'system',      // system | module | plug
 *               'code'    => 'structure',
 *               'icon'    => '<img ... />',
 *               'tags'    => [...],
 *               'help'    => '...',
 *           ],
 *           ...
 *         ]
 *
 *   string $db_extra_fields
 *       Имя таблицы реестра дополнительных полей (cot_extra_fields).
 *
 *   array $cot_extrafields
 *       Загруженный список extrafields (ключ верхнего уровня — location).
 *
 * Возвращаемое значение:
 *   Нет. Хук работает через сайд-эффект:
 *     $t->assign('COTCP_EXTRAFIELDS_INFO', $html);
 *
 *   Готовый HTML собирается функцией cotcp_render_tpl() из подшаблона
 *   cotcp.admin.extrafields.info.tpl. Если подшаблон отсутствует или
 *   не содержит блок MAIN, {COTCP_EXTRAFIELDS_INFO} остаётся пустым.
 *
 * Присваиваемый тег админ-шаблона:
 *   {COTCP_EXTRAFIELDS_INFO} — HTML блока сведений о таблице extrafields.
 *
 *   Внутри подшаблона cotcp.admin.extrafields.info.tpl доступны теги:
 *     {COTCP_EXTRAFIELDS_TABLE}        — имя location (cot_structure и т. п.)
 *     {COTCP_EXTRAFIELDS_EXT_NAME}     — локализованное имя расширения-владельца
 *     {COTCP_EXTRAFIELDS_EXT_CAPTION}  — caption из whitelist
 *     {COTCP_EXTRAFIELDS_EXT_TYPE}     — system | module | plug
 *     {COTCP_EXTRAFIELDS_EXT_CODE}     — код расширения (например, market)
 *     {COTCP_EXTRAFIELDS_COUNT}        — число extrafields у этой таблицы
 *
 * ВАЖНЫЕ ЗАВИСИМОСТИ:
 *   - cot_incfile('cotcp', 'plug')
 *       Подключает основной файл плагина cotcp, откуда доступны
 *       cotcp_render_tpl(), cotcp_get_extrafields_owner_info(),
 *       cotcp_get_extrafields_count().
 *
 *   - cotcp_render_tpl('admin.extrafields.info', [...])
 *       Рендерит подшаблон cotcp.admin.extrafields.info.tpl через
 *       штатную функцию cot_tplfile() и XTemplate, возвращает HTML-строку.
 *
 *   - cotcp_get_extrafields_owner_info($n)
 *       Определяет владельца location $n: возвращает массив
 *       ['name' => ..., 'caption' => ..., 'type' => ..., 'code' => ...].
 *
 *   - cotcp_get_extrafields_count($n)
 *       Возвращает число дополнительных полей, привязанных к $n.
 *
 *   - cot_load_extrafields()
 *       Загружает реестр extrafields. Вызывается ядром до хука — повторно
 *       вызывать не нужно.
 *
 *   - XTemplate
 *       Шаблонизатор Cotonti. Класс из system/cotemplate.php.
 *
 *   - cot_getextplugins('admin.extrafields.tags')
 *       Механизм ядра, через который этот файл подключается.
 *
 * ПРАВИЛА ИСПОЛЬЗОВАНИЯ:
 *   1. Файл вызывается автоматически ядром через хук admin.extrafields.tags —
 *      вручную не подключается.
 *   2. Ранний return при пустых $n или $t — обязателен. Без него возможны
 *      падения при работе admin.extrafields.php в режиме списка таблиц
 *      и при отсутствии XTemplate в scope.
 *   3. Все теги внутри cotcp_render_tpl('admin.extrafields.info', [...])
 *      должны совпадать с ключами массива $tags. Регистр важен.
 *   4. Тег {COTCP_EXTRAFIELDS_INFO} должен быть размещён в
 *      admin.extrafields.tpl внутри блока <!-- BEGIN: TABLE -->.
 *   5. Подшаблон cotcp.admin.extrafields.info.tpl обязан содержать
 *      корневой блок <!-- BEGIN: MAIN --> ... <!-- END: MAIN -->.
 *   6. Имя 'admin.extrafields.info' в cotcp_render_tpl() — часть имени
 *      файла БЕЗ префикса 'cotcp' и БЕЗ '.tpl'.
 *
 * ПРЕДУПРЕЖДЕНИЯ:
 *   - $html, возвращаемый cotcp_render_tpl(), вставляется в шаблон КАК ЕСТЬ,
 *     без экранирования. Не передавайте в $tags пользовательские данные без
 *     предварительной очистки — это XSS-риск.
 *   - Если подшаблон cotcp.admin.extrafields.info.tpl отсутствует —
 *     {COTCP_EXTRAFIELDS_INFO} останется пустым, страница не сломается.
 *   - Если в подшаблоне нет блока MAIN — cotcp_render_tpl() вернёт ''
 *     (функция XTemplate::text('MAIN') не найдёт блок).
 *   - Не вызывать хук до инициализации XTemplate движком (до хука 'rc').
 *     Все админские хуки срабатывают после — можно использовать.
 *   - Не вызывать этот файл в input-стадии: XTemplate ещё не инициализирован.
 *
 * ЧТО ЧАСТО УПУСКАЮТ:
 *   - Проверку empty($n) || empty($t) — падение при прямом вызове или
 *     в режиме списка таблиц.
 *   - Соответствие имени 'admin.extrafields.info' в cotcp_render_tpl()
 *     и реального файла cotcp.admin.extrafields.info.tpl на диске.
 *   - Наличие блока MAIN в подшаблоне.
 *   - Экранирование данных в $tags.
 *   - Учёт того, что $n может быть не из whitelist —
 *     cotcp_get_extrafields_owner_info() должен корректно вернуть
 *     пустые строки в name/caption/type/code.
 *   - Учёт того, что {PHP.L.*} внутри подшаблона требуют загруженного
 *     lang-файла плагина cotcp.
 *
 * @see cotcp_render_tpl()
 * @see cotcp_get_extrafields_owner_info()
 * @see cotcp_get_extrafields_count()
 * @see cot_load_extrafields()
 * @see XTemplate
 * @see cot_tplfile()
 * @see cot_getextplugins()
 * @see system/admin/admin.extrafields.php
 * @see system/extrafields.php
 * @see system/cotemplate.php
 * @see system/functions.php
 * @see plugins/cotcp/inc/cotcp.functions.php
 * @see plugins/cotcp/cotcp.admin.extrafields.info.tpl
 *
 * @example
 *   Пример 1. Подшаблон cotcp.admin.extrafields.info.tpl:
 *
 *     <!-- BEGIN: MAIN -->
 *     <div class="mb-3">
 *         <p>{PHP.L.cotcp_extrafields_current_table}: <code>{COTCP_EXTRAFIELDS_TABLE}</code></p>
 *         <!-- IF {COTCP_EXTRAFIELDS_EXT_NAME} -->
 *         <p>{PHP.L.cotcp_extrafields_current_extension}: {COTCP_EXTRAFIELDS_EXT_NAME}
 *             <!-- IF {COTCP_EXTRAFIELDS_EXT_CODE} -->
 *             (<code>{COTCP_EXTRAFIELDS_EXT_CODE}</code>)
 *             <!-- ENDIF -->
 *         </p>
 *         <!-- ENDIF -->
 *         <!-- IF {COTCP_EXTRAFIELDS_EXT_TYPE} -->
 *         <p>{PHP.L.cotcp_extrafields_current_type}: {COTCP_EXTRAFIELDS_EXT_TYPE}</p>
 *         <!-- ENDIF -->
 *         <!-- IF {COTCP_EXTRAFIELDS_EXT_CAPTION} -->
 *         <p>{PHP.L.cotcp_extrafields_current_caption}: {COTCP_EXTRAFIELDS_EXT_CAPTION}</p>
 *         <!-- ENDIF -->
 *         <!-- IF {COTCP_EXTRAFIELDS_COUNT} -->
 *         <p>{PHP.L.cotcp_extrafields_current_count}: {COTCP_EXTRAFIELDS_COUNT}</p>
 *         <!-- ENDIF -->
 *     </div>
 *     <!-- END: MAIN -->
 *
 * @example
 *   Пример 2. Где выводится в родительском шаблоне admin.extrafields.tpl:
 *
 *     <!-- BEGIN: TABLE -->
 *         ...
 *         {COTCP_EXTRAFIELDS_INFO}
 *         ...
 *     <!-- END: TABLE -->
 *
 * @example
 *   Пример 3. Момент вызова в system/admin/admin.extrafields.php:
 *
 *     /* === Hook  === * /
 *     foreach (cot_getextplugins('admin.extrafields.tags') as $pl) {
 *         include $pl;
 *     }
 *     /* ===== * /
 *     $t->parse('MAIN.TABLE');
 *
 * @example
 *   Пример 4. Переопределение подшаблона в теме:
 *
 *     // Файл плагина по умолчанию:
 *     //   plugins/cotcp/tpl/cotcp.admin.extrafields.info.tpl
 *     // Файл темы (приоритетнее):
 *     //   themes/admin/cotcp/plugins/cotcp/cotcp.admin.extrafields.info.tpl
 *
 * Plugin CotCP for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4 
 * Admin Control Panel plugin for CotCP admin theme
 *
 * Date: Oct 29, 2026
 * @package cotcp
 * @version 3.3.27
 * @author webitproff
 * @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff/cotcp
 * @license BSD
 */





defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('cotcp', 'plug');

if (empty($n) || empty($t)) {
    return;
}

$ownerInfo   = cotcp_get_extrafields_owner_info($n);
$fieldsCount = cotcp_get_extrafields_count($n);

$html = cotcp_render_tpl('admin.extrafields.info', [
    'COTCP_EXTRAFIELDS_TABLE'       => $n,
    'COTCP_EXTRAFIELDS_EXT_NAME'    => $ownerInfo['name'],
    'COTCP_EXTRAFIELDS_EXT_CAPTION' => $ownerInfo['caption'],
    'COTCP_EXTRAFIELDS_EXT_TYPE'    => $ownerInfo['type'],
    'COTCP_EXTRAFIELDS_EXT_CODE'    => $ownerInfo['code'],
    'COTCP_EXTRAFIELDS_COUNT'       => $fieldsCount,
]);

$t->assign('COTCP_EXTRAFIELDS_INFO', $html);