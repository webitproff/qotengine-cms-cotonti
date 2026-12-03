<?php
/* ====================
[BEGIN_COT_THEME]
Name=CotCP
Version=3.3.27
Schemes=default:Default
[END_COT_THEME]
==================== */
/* =====================================================================
 * {admintheme}.php — файл переопределения языковых и ресурсных строк
 * темы CotCP для админ-панели Cotonti CMF.
 *
 * Filename: {admintheme}.php
 * Path:     themes/admin/{admintheme}/{admintheme}.php
 *
 * =====================================================================
 * ДОКУМЕНТАЦИЯ ПО ФАЙЛУ {admintheme}.php
 * =====================================================================
 *
 * Назначение
 * ----------
 *   Файл админ-темы, подключаемый движком на этапе инициализации
 *   среды. Позволяет теме переопределить элементы двух глобальных
 *   массивов:
 *     - $L — языковые строки (интерфейс, подписи, статусы);
 *     - $R — ресурсные строки (HTML-шаблоны форм, ссылок,
 *            сообщений, breadcrumbs, пейджнавигации).
 *
 *   Файл — часть админ-темы, а НЕ плагин/модуль. Блок BEGIN_COT_EXT
 *   в нём отсутствует; в шапке стоит только BEGIN_COT_THEME.
 *
 *   Кроме переопределения $L/$R, файл выполняет ещё пять функций:
 *     1. формирует $adminThemeDir — путь к папке текущей админ-темы;
 *     2. подключает {admintheme}.rc.php (регистрация CSS/JS);
 *     3. объявляет функцию cotcp_extrafields_supported() — хелпер
 *        для шаблона admin.extrafields.tpl;
 *     4. ставит ob_start-callback, который вставляет блок
 *        контекстной справки в подвал страниц админки,
 *        если admin.tpl её не нарисовал сам;
 *     5. задаёт флаг $cfg['cotcp_help'] — главный выключатель
 *        механизма контекстной справки.
 *
 * Порядок загрузки в system/common.php (реальный, проверенный
 * по коду ядра)
 * -----------------------------------------------------------------
 *   1. require_once cot_langfile('main',  'core');                — lang ядра
 *   2. require_once cot_langfile('users', 'core');
 *   3. require_once cot_langfile('admin', 'core');                — при COT_ADMIN
 *   4. require_once themes/admin/{admintheme}/{admintheme}.{lang}.lang.php — lang темы (если есть)
 *   5. require_once system/resources.rc.php                       — базовые $R
 *   6. require_once system/admin/admin.resources.php              — $R админки
 *   7. include       themes/admin/{admintheme}/{admintheme}.php   ← ЭТОТ ФАЙЛ
 *   8. require_once images/icons/{icons}/resources.php            — иконпак
 *
 *   После include движок делает снимок до/после и сохраняет
 *   дифф в $theme_reload:
 *       $L_tmp = $L; $R_tmp = $R;
 *       include $file;
 *       $theme_reload['L'] = @array_diff_assoc($L, $L_tmp);
 *       $theme_reload['R'] = @array_diff_assoc($R, $R_tmp);
 *
 *   То есть в этом файле достаточно ПРОСТО ПРИСВОИТЬ новое
 *   значение в $L/$R — движок сам зафиксирует изменение.
 *   Присваивать напрямую в $theme_reload нельзя — движок
 *   перезапишет массив своим diff-ом.
 *
 *   Дальше cot_rc() при каждом вызове сначала проверяет
 *   $theme_reload['R'][$name], и только если там пусто —
 *   берёт $R[$name]. Аналогично для $L через $theme_reload['L'].
 *
 * Условия загрузки
 * ----------------
 *   - определена константа COT_ADMIN;
 *   - $cfg['admintheme'] не пуст;
 *   - файл существует по пути:
 *       themes/admin/{$cfg['admintheme']}/{$cfg['admintheme']}.php
 *   - ранее не был подключён.
 *
 *   Подключение идёт через include (не require), поэтому
 *   отсутствие файла — нормальная ситуация, а не ошибка.
 *
 * Переменные окружения, доступные в файле
 * ---------------------------------------
 *   $cfg    — конфигурация сайта ($cfg['themes_dir'], $cfg['admintheme'],
 *             $cfg['separator'], $cfg['system_dir'], $cfg['debug_mode'],
 *             $cfg['cache'], $cfg['defaulttheme'], $cfg['defaulticons']
 *             и т. д.).
 *   $sys    — системные переменные (abs_url, site_uri, scheme, now…).
 *   $usr    — текущий пользователь (id, theme, admintheme-режим,
 *             lang, timezone, auth, maingrp, profile, messages).
 *   $L      — языковые строки, уже загруженные: main + users + admin
 *             (+ lang темы, если он был подставлен шагом 4).
 *   $R      — ресурсные строки: resources.rc.php + admin.resources.php.
 *   $db     — объект CotDB (PDO), доступны все таблицы.
 *   $structure — дерево структуры сайта (загружено ранее).
 *   $cache  — объект Cache (если включён $cfg['cache']).
 *
 *   XTemplate НЕ инициализирован: его init() в common.php идёт
 *   после этого файла. Глобальный хук 'global' ещё не сработал.
 *
 * Что именно переопределяется
 * ---------------------------
 *   $R (ресурсные строки) — основное назначение.
 *     Ассоциативный массив, значения — HTML-шаблоны с
 *     плейсхолдерами вида {$var}. Синтаксис плейсхолдеров:
 *       {$name}  — подстановка значения из $params;
 *       {$attrs} — готовая строка HTML-атрибутов;
 *       {$error} — блок ошибок поля формы.
 *     Регистр значим. Регулярка подстановки в cot_rc():
 *       #\{\$(\w+)\}#
 *
 *   $L (языковые строки) — вторичное назначение.
 *     Применяется редко; предпочтительно — через отдельный
 *     lang-файл темы themes/admin/{admintheme}/{admintheme}.{lang}.lang.php.
 *
 * Что файл делает помимо $L/$R
 * ----------------------------
 *   • $adminThemeDir
 *     Локальная переменная — путь к папке текущей админ-темы:
 *         $adminThemeDir = $cfg['themes_dir'] . '/admin/' . $cfg['admintheme'];
 *     Строится от $cfg['admintheme'] (активная админ-тема),
 *     а не от $usr['theme'] — в админке пользовательская тема
 *     не влияет на путь к ресурсам админки.
 *
 *   • {admintheme}.rc.php
 *     Подключается в конце блока $R-переопределений:
 *         require_once $cfg['themes_dir'] . '/admin/' . $cfg['admintheme']
 *                    . '/' . $cfg['admintheme'] . '.rc.php';
 *     Этот файл (RC — Resource Compiler) регистрирует CSS/JS темы
 *     через Resources::linkFile()/linkCss()/linkJs() и потом
 *     отдаётся из {HEADER_HEAD} (system/header.php →
 *     Resources::render()). Без него тема не получит свои стили.
 *
 *   • cotcp_extrafields_supported(string $tableName = ''): bool
 *     Глобальная функция, доступная во всех шаблонах темы.
 *     Используется в admin.extrafields.tpl через
 *         {PHP|cotcp_extrafields_supported()}
 *     — если возвращает false, в шаблоне выводится предупреждение
 *     {PHP.L.cotcp_extrafields_not_registered_title/text}
 *     вместо форм редактирования и добавления полей.
 *     Внутри проверяет наличие таблицы в глобальном массиве
 *     $extra_whitelist, который заполняет system/admin/admin.extrafields.php
 *     (там же инициализируется запись для $db_structure) и плагины
 *     на хуке admin.extrafields.first 
 *     (например, 
 *     modules/page/page.extrafields.php,
 *     modules/users/users.extrafields.php, 
 *     modules/forums/forums.extrafields.php,
 *     plugins/xtradbrow<code>/xtradbrow<code>.extrafields.php).
 *     Функция объявлена под guard if (!function_exists(…)), чтобы
 *     повторный include не привёл к фатальной ошибке.
 *
 *   • ob_start-перехват для контекстной справки
 *     В самом низу файла, под флагом $cfg['cotcp_help'] (по умолчанию true),
 *     при определённых COT_ADMIN и Cot::$cfg['admintheme'] === 'cotcp'
 *     ставится ob_start-callback. Он смотрит финальный HTML и,
 *     если admin.tpl не нарисовал блок с id="cotcp-help-block",
 *     врезает свой блок со справкой, текст которой берётся из ключа
 *     cotcp_admhelp_{m}_{s} / cotcp_admhelp_{m}_{o}_{p} /
 *     cotcp_admhelp_{m} / cotcp_admhelp_default (по приоритету).
 *     Точки вставки: </main> → </body> → последний </div> (AJAX-фрагмент).
 *     Механизм подробно документирован над самим блоком ob_start.
 *
 * Правила написания кода в этом файле
 * -----------------------------------
 *   1. Файл должен начинаться с defined('COT_CODE') or die('Wrong URL');
 *   2. Ничего не выводить в stdout/stderr — заголовки могут быть
 *      уже отправлены.
 *   3. Нельзя echo/print/var_dump. Для отладки — error_log().
 *   4. Нельзя объявлять функции/классы без function_exists/class_exists
 *      (см. пример cotcp_extrafields_supported()).
 *   5. Изменять только $L и $R. Любые другие глобалы не отслеживаются
 *      через $theme_reload.
 *   6. Значения $R — валидный HTML. Экранирование значений — на стороне
 *      вызывающего кода.
 *   7. Не обращаться к БД и тяжёлым сервисам — файл грузится на каждом
 *      запросе в админке.
 *   8. Ключи $L/$R должны точно совпадать с теми, что уже есть в движке
 *      и шаблонах. Новые ключи не подхватываются автоматически —
 *      их должен кто-то вызывать через cot_rc().
 *   9. Файл должен быть идемпотентным: повторный include не должен
 *      менять результат.
 *
 * Чего файл делать НЕ должен
 * --------------------------
 *   - регистрировать CSS/JS напрямую (это делает {admintheme}.rc.php);
 *   - запускать SQL-запросы;
 *   - переопределять $theme_reload — движок перезапишет;
 *   - менять $out / $env — эти массивы готовятся позже;
 *   - присваивать $cfg — не отслеживается через $theme_reload;
 *   - использовать array_diff_assoc для «уже совпадающих» значений —
 *     движок посчитает, что изменений нет.
 *
 * Отладка
 * -------
 *   Если переопределение «не работает» — проверить:
 *     1) точное совпадение ключа $R/$L;
 *     2) что строка вызывается через cot_rc(), а не выводится напрямую;
 *     3) что файл реально подключён (error_log в начале);
 *     4) что $theme_reload не перетёрт другим кодом (см. порядок загрузки);
 *     5) что в шаблоне используется {PHP.L.…} / {PHP.R.…}, а не прямой вывод.
 *   При $cfg['debug_mode'] = true работает расширенная отладка шаблонов.
 *
 * Что часто упускают
 * ------------------
 *   - Файл не имеет BEGIN_COT_EXT — это часть темы, а не расширение.
 *   - $adminThemeDir строится от $cfg['admintheme'], а не от $usr['theme'].
 *   - {admintheme}.rc.php подключается ИМЕННО из этого файла (в CotCP),
 *     а не отдельным шагом в common.php, как было бы у обычной темы.
 *   - cotcp_extrafields_supported() опирается на $extra_whitelist,
 *     а не на записи в $db_extra_fields. У только что установленного
 *     расширения записей в extra_fields может ещё не быть, но
 *     whitelist уже содержит его таблицу — форма должна показываться.
 *   - ob_start-callback ставит Guard 2 по id="cotcp-help-block".
 *     При переименовании id в admin.tpl механизм начнёт дублировать
 *     блок справки на страницах, где контроллер задал $adminHelp.
 *
 * Дата:    31 Oct 2026
 *
 * @package  cotcp
 * @version  3.3.27
 * @author   webitproff
 * @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
 * @license  BSD (Free distribution with saving Copyright (c) 2026 webitproff)
 * =====================================================================
 */

defined('COT_CODE') or die('Wrong URL');

/* =====================================================================
 * ВСПОМОГАТЕЛЬНАЯ ПЕРЕМЕННАЯ: КОРНЕВОЙ ПУТЬ ТЕКУЩЕЙ ТЕМЫ
 * ---------------------------------------------------------------------
 * Все пути к файлам темы строятся от Cot::$usr['theme'], а не от
 * Cot::$cfg['defaulttheme']. Обоснование: файл подключается движком
 * из папки themes/{$usr['theme']}/, поэтому внутри файла
 * $usr['theme'] гарантированно указывает на текущую тему.
 * Использование defaulttheme ломает пути при:
 *   - наличии нескольких тем с личными предпочтениями пользователей;
 *   - смене defaulttheme без выключения пользовательских тем.
 * ===================================================================== */

$adminThemeDir = Cot::$cfg['themes_dir'] . '/admin/' . Cot::$cfg['admintheme'];
$R['app-logo'] = $adminThemeDir . '/img/favicon-32x32.png';


/* =====================================================================
 * ПЕРЕОПРЕДЕЛЕНИЕ РЕСУРСНЫХ СТРОК $R ДЛЯ ТЕМЫ CotCP
 * ---------------------------------------------------------------------
 * Каждая строка — HTML-шаблон с плейсхолдерами {$var}.
 * Подстановка значений выполняется в cot_rc() регуляркой #\{\$(\w+)\}#.
 * Ключи слева должны совпадать с system/resources.rc.php и
 * system/admin/admin.resources.php — иначе переопределение не подхватится.
 * ===================================================================== */

/* ---------------------------------------------------------------------
 * page_default_image: картинка-заглушка для страниц и товаров без
 * собственного изображения. Путь строится от папки текущей
 * админ-темы (themes/admin/{admintheme}/img/).
 * --------------------------------------------------------------------- */
$R['page_default_image']          = Cot::$cfg['themes_dir'] . '/admin/' . Cot::$cfg['admintheme'] . '/img/cotonti.webp';

/* ---------------------------------------------------------------------
 * cat_icon_mylogo: маленький логотип-иконка для категорий и
 * элементов по умолчанию. Используется в структуре и списках.
 * --------------------------------------------------------------------- */
$R['cat_icon_mylogo']             = Cot::$cfg['themes_dir'] . '/admin/' . Cot::$cfg['admintheme'] . '/img/favicon-small.webp';

/* ---------------------------------------------------------------------
 * users_defaultAvatarSrc: аватар пользователя по умолчанию.
 * Подставляется, когда у пользователя нет своего аватара
 * или когда плагин userimages не активен.
 * --------------------------------------------------------------------- */
$R['users_defaultAvatarSrc']      = Cot::$cfg['themes_dir'] . '/admin/' . Cot::$cfg['admintheme'] . '/img/user-noavatar.webp';

/* ---------------------------------------------------------------------
 * userimg_default_avatar: алиас users_defaultAvatarSrc.
 * Отдельный ключ нужен, потому что часть шаблонов и плагинов ищет
 * именно userimg_default_avatar, а не users_defaultAvatarSrc.
 * --------------------------------------------------------------------- */
$R['userimg_default_avatar']      = $R['users_defaultAvatarSrc'];

/* ---------------------------------------------------------------------
 * input_text: однострочное текстовое поле с классом .form-control.
 * {$error} в конце — блок ошибок валидации для этого поля.
 * --------------------------------------------------------------------- */
$R['input_text']                  = '<input class="form-control" type="text" name="{$name}" value="{$value}" {$attrs} />{$error}';

/* ---------------------------------------------------------------------
 * input_textarea: многострочное поле (.form-control).
 * Размеры задаются через {$rows} и {$cols} из cot_textarea().
 * --------------------------------------------------------------------- */
$R['input_textarea']              = '<textarea class="form-control" name="{$name}" rows="{$rows}" cols="{$cols}"{$attrs}>{$value}</textarea>{$error}';

/* ---------------------------------------------------------------------
 * input_textarea_field_html: специализированное поле для extrafields
 * типа «HTML». Отличается классом .exfldhtml — по нему работает
 * JS-подсказка в admin.extrafields.tpl.
 * --------------------------------------------------------------------- */
$R['input_textarea_field_html']   = '<textarea class="form-control exfldhtml" name="{$name}" rows="3" cols="{$cols}"{$attrs}>{$value}</textarea>{$error}';

/* ---------------------------------------------------------------------
 * input_default: универсальный input; тип задаётся через {$type}.
 * Используется там, где нужен произвольный type (email, number и т.п.).
 * --------------------------------------------------------------------- */
$R['input_default']               = '<input class="form-control" type="{$type}" name="{$name}" value="{$value}"{$attrs} />{$error}';

/* ---------------------------------------------------------------------
 * input_checkbox: чекбокс + скрытый input с value_off.
 * Скрытое поле гарантирует, что при снятой галочке значение
 * всё равно дойдёт до PHP (иначе параметр исчезнет из POST).
 * --------------------------------------------------------------------- */
$R['input_checkbox']              = '<input type="hidden" name="{$name}" value="{$value_off}" /><div class="form-check"><input class="form-check-input" type="checkbox" name="{$name}" value="{$value}"{$checked}{$attrs} id="{$name}" /><label class="form-check-label" for="{$name}">{$title}</label></div>';

/* ---------------------------------------------------------------------
 * input_check: чекбокс без скрытого поля.
 * Для случаев, когда отсутствие параметра в POST — нормальный результат
 * (флаги, «удалить», «применить» и т. п.).
 * --------------------------------------------------------------------- */
$R['input_check']                 = '<div class="form-check"><input class="form-check-input" type="checkbox" name="{$name}" value="{$value}"{$checked}{$attrs} id="{$name}" /><label class="form-check-label" for="{$name}">{$title}</label></div>';

/* ---------------------------------------------------------------------
 * input_radio: один radio-инпут с уникальным id {$name}_{$value}.
 * Несколько radio собираются через строку input_radio_separator.
 * --------------------------------------------------------------------- */
$R['input_radio']                 = '<div class="form-check mx-3"><input class="form-check-input" type="radio" name="{$name}" value="{$value}"{$checked}{$attrs} id="{$name}_{$value}" /><label class="form-check-label" for="{$name}_{$value}">{$title}</label></div>{$error}';

/* ---------------------------------------------------------------------
 * input_radio_separator: строка-разделитель между соседними
 * radio-инпутами в cot_radiobox(); в CotCP — обычный пробел.
 * --------------------------------------------------------------------- */
$R['input_radio_separator']       = ' ';

/* ---------------------------------------------------------------------
 * input_select: обёртка <select> с классом .form-select.
 * Опции подставляются строкой через {$options} (см. input_select_option).
 * --------------------------------------------------------------------- */
$R['input_select']                = '<select class="form-select" name="{$name}"{$attrs}>{$options}</select>{$error}';
$R['input_select_ext']                = '<select class="form-select bg-danger bg-opacity-10 border border-danger rounded-3 text-uppercase"  style="width: fit-content; max-width: 100%;" name="{$name}"{$attrs}>{$options}</select>{$error}';
/* ---------------------------------------------------------------------
 * input_select_option: один <option> для input_select.
 * {$selected} содержит ' selected="selected"' либо пустую строку.
 * --------------------------------------------------------------------- */
$R['input_select_option']         = '<option value="{$value}"{$selected}>{$title}</option>';

/* ---------------------------------------------------------------------
 * input_submit: кнопка отправки формы как <button type="submit">.
 * В CotCP намеренно используется <button>, а не <input type=submit>,
 * чтобы внутрь можно было поместить иконку/разметку.
 * --------------------------------------------------------------------- */
$R['input_submit']                = '<button class="btn btn-primary" type="submit" name="{$name}" {$attrs}>{$value}</button>';

/* ---------------------------------------------------------------------
 * input_file: поле загрузки файла в Bootstrap-обёртке .input-group.
 * Соседний <label class="input-group-text"> — правая приставка группы.
 * --------------------------------------------------------------------- */
$R['input_file']                  = '<div class="input-group"><input type="file" class="form-control" name="{$name}" value="{$value}" {$attrs} id="{$name}" /><label class="input-group-text" for="{$name}"></label></div>{$error}';

/* ---------------------------------------------------------------------
 * input_date: полная дата и время (день, месяц, год, час:минута).
 * Раскладка на Bootstrap-сетке; внутренние {$day}…{$minute} —
 * готовые <select>, сформированные cot_selectbox() в PHP.
 * --------------------------------------------------------------------- */
$R['input_date']                  = '<div class="row g-2">
    <div class="col-2">{$day}</div>
    <div class="col-3">{$month}</div>
    <div class="col-2">{$year}</div>
    <div class="col-2">{$hour}</div>
    <div class="col-1 text-center">:</div>
    <div class="col-2">{$minute}</div>
</div>';

/* ---------------------------------------------------------------------
 * input_date_short: только дата (день/месяц/год), без времени.
 * Используется там, где часы/минуты не нужны (дата рождения,
 * дата публикации).
 * --------------------------------------------------------------------- */
$R['input_date_short']            = '<div class="row g-2">
    <div class="col-4">{$day}</div>
    <div class="col-4">{$month}</div>
    <div class="col-4">{$year}</div>
</div>';

/* ---------------------------------------------------------------------
 * breadcrumbs_container: внешняя обёртка хлебных крошек.
 * В CotCP — только {$crumbs}; <ol class="breadcrumb"> задаёт шаблон
 * (admin.tpl, page.tpl и т. п.), а не cot_breadcrumbs().
 * --------------------------------------------------------------------- */
$R['breadcrumbs_container']       = '{$crumbs}';

/* ---------------------------------------------------------------------
 * breadcrumbs_separator: разделитель между сегментами крошек.
 * Берётся из $cfg['separator'] (единый символ по всему сайту),
 * обёрнут в <span class="mx-2"> для бутстраповских отступов.
 * --------------------------------------------------------------------- */
$R['breadcrumbs_separator']       = '<span class="mx-2">' . Cot::$cfg['separator'] . '</span>';

/* ---------------------------------------------------------------------
 * breadcrumbs_link: один промежуточный сегмент крошек как ссылка.
 * title у <a> дублирует текст — подсказка при наведении без JS.
 * --------------------------------------------------------------------- */
$R['breadcrumbs_link']            = '<a href="{$url}" title="{$title}">{$title}</a>';

/* ---------------------------------------------------------------------
 * breadcrumbs_plain: сегмент крошек без ссылки.
 * Применяется, если объект недоступен или ссылка не нужна.
 * --------------------------------------------------------------------- */
$R['breadcrumbs_plain']           = '{$title}';

/* ---------------------------------------------------------------------
 * breadcrumbs_crumb: обёртка одного сегмента крошки.
 * В CotCP — голый {$crumb}, без дополнительного <li>/<span>
 * (лишнюю разметку добавляет breadcrumbs_link / breadcrumbs_last).
 * --------------------------------------------------------------------- */
$R['breadcrumbs_crumb']           = '{$crumb}';

/* ---------------------------------------------------------------------
 * breadcrumbs_first: обёртка первого (корневого) сегмента крошек.
 * В CotCP равен breadcrumbs_crumb — отдельных стилей первому
 * сегменту не задаётся.
 * --------------------------------------------------------------------- */
$R['breadcrumbs_first']           = '{$crumb}';

/* ---------------------------------------------------------------------
 * breadcrumbs_last: обёртка последнего (текущего) сегмента крошек.
 * Класс .breadcrumb-last нужен CSS темы, чтобы визуально отличать
 * текущую страницу от промежуточных ссылок (приглушённый цвет,
 * без подчёркивания).
 * --------------------------------------------------------------------- */
$R['breadcrumbs_last']            = '<span class="breadcrumb-last">{$crumb}</span>';

/* ---------------------------------------------------------------------
 * code_title_page_num: суффикс « (Страница N)» для <title> и meta
 * description при пагинации. Слово «Страница» берётся из $L['Page']
 * (локализуется).
 * --------------------------------------------------------------------- */
$R['code_title_page_num']         = ' (' . Cot::$L['Page'] . ' {$num})';

/* ---------------------------------------------------------------------
 * link_pagenav_current: активный (текущий) номер страницы в пагинации.
 * Классы Bootstrap .page-item.active + .page-link. Ссылка при этом
 * остаётся кликабельной (переход на текущую же страницу — не ошибка).
 * --------------------------------------------------------------------- */
$R['link_pagenav_current']        = '<li class="page-item active"><a class="page-link" href="{$url}"{$event}{$rel}>{$num}</a></li>';

/* ---------------------------------------------------------------------
 * link_pagenav_first: ссылка «в начало». Текст из $L['pagenav_first'],
 * чтобы строка локализовалась. Доп. атрибуты — {$event}{$rel}.
 * --------------------------------------------------------------------- */
$R['link_pagenav_first']          = '<li class="page-item"><a class="page-link" href="{$url}"{$event}{$rel}>' . Cot::$L['pagenav_first'] . '</a></li>';

/* ---------------------------------------------------------------------
 * link_pagenav_gap: разрыв между группами номеров («…»). Не ссылка —
 * <span class="page-link"> внутри disabled-элемента, чтобы не кликался.
 * --------------------------------------------------------------------- */
$R['link_pagenav_gap']            = '<li class="page-item disabled"><span class="page-link">...</span></li>';

/* ---------------------------------------------------------------------
 * link_pagenav_last: ссылка «в конец». Текст из $L['pagenav_last'].
 * Используется и в списках, и в forums_code_topic_pages.
 * --------------------------------------------------------------------- */
$R['link_pagenav_last']           = '<li class="page-item"><a class="page-link" href="{$url}"{$event}{$rel}>' . Cot::$L['pagenav_last'] . '</a></li>';

/* ---------------------------------------------------------------------
 * link_pagenav_main: обычный номер страницы в пагинации (не текущий,
 * не первый, не последний). Повторяется N раз по числу страниц.
 * --------------------------------------------------------------------- */
$R['link_pagenav_main']           = '<li class="page-item"><a class="page-link" href="{$url}"{$event}{$rel}>{$num}</a></li>';

/* ---------------------------------------------------------------------
 * link_pagenav_next: ссылка «вперёд». Текст из $L['pagenav_next'].
 * Без страницы — не выводится cot_pagenav().
 * --------------------------------------------------------------------- */
$R['link_pagenav_next']           = '<li class="page-item"><a class="page-link" href="{$url}"{$event}{$rel}>' . Cot::$L['pagenav_next'] . '</a></li>';

/* ---------------------------------------------------------------------
 * link_pagenav_prev: ссылка «назад». Текст из $L['pagenav_prev'].
 * Без страницы — не выводится cot_pagenav().
 * --------------------------------------------------------------------- */
$R['link_pagenav_prev']           = '<li class="page-item"><a class="page-link" href="{$url}"{$event}{$rel}>' . Cot::$L['pagenav_prev'] . '</a></li>';

/* ---------------------------------------------------------------------
 * forums_code_topic_pages: пагинация внутри темы форума (forums.tpl).
 * Отдельный уменьшенный вариант (.pagination-sm). {$main} — номера
 * страниц, {$last} — ссылка «в конец».
 * --------------------------------------------------------------------- */
$R['forums_code_topic_pages']     = Cot::$L['Pages'] . ': <ul class="pagination pagination-sm">{$main}{$last}</ul>';


/* ---------------------------------------------------------------------
 * notices_container: внешняя обёртка уведомлений в шапке.
 * В CotCP — только {$notices}; <ul class="dropdown-menu"> задаёт
 * шаблон header.tpl. Ядро ожидает именно такой контракт.
 * --------------------------------------------------------------------- */
$R['notices_container']           = '{$notices}';

/* ---------------------------------------------------------------------
 * notices_separator: разделитель между группами уведомлений.
 * В CotCP оформлен как <hr class="dropdown-divider">, чтобы
 * в выпадающем меню выглядеть нативно. В текущей реализации
 * визуально не используется (оставлен на случай группировки).
 * --------------------------------------------------------------------- */
$R['notices_separator']           = '<li><hr class="dropdown-divider"></li>';

/* ---------------------------------------------------------------------
 * notices_link: кликабельный пункт уведомления.
 * Оформлен как <a class="dropdown-item"> с обрезанным текстом
 * в <small>, чтобы длинные заголовки не ломали меню.
 * --------------------------------------------------------------------- */
$R['notices_link']                = '<li><a class="dropdown-item" href="{$url}" title="{$title}"><small>{$title}</small></a></li>';

/* ---------------------------------------------------------------------
 * notices_plain: уведомление без ссылки (disabled-стиль Bootstrap).
 * Применяется, когда у уведомления нет URL, но текст нужно показать.
 * --------------------------------------------------------------------- */
$R['notices_plain']               = '<li class="dropdown-item disabled"><small>{$title}</small></li>';

// Status extension indicators
$R['admin_code_missing'] = '<span class="p-2 rounded-3 text-bg-danger">'. Cot::$L['adm_missing'].'</span>';
$R['admin_code_notinstalled'] = '<span class="p-2 text-secondary-emphasis bg-secondary-subtle border border-secondary-subtle rounded-3">'. Cot::$L['adm_notinstalled'].'</span>';
$R['admin_code_partrunning'] = '<span class="p-2 rounded-3 text-bg-warning text-nowrap">'. Cot::$L['adm_partrunning'].'</span>';
$R['admin_code_paused'] = '<span class="p-2 text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded-3">'. Cot::$L['adm_paused'].'</span>';
$R['admin_code_present'] = '<span class="p-2 rounded-3 text-bg-info">'. Cot::$L['adm_present'].'</span>';
$R['admin_code_running'] = ''
 . '<span class="p-2 text-success-emphasis bg-success-subtle border border-success-subtle rounded-3">'
 . Cot::$L['adm_running']
 . '</span>';

// Auth Icons
$R['admin_icon_auth_1'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_1.png" alt="" />';
$R['admin_icon_auth_2'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_2.png" alt="" />';
$R['admin_icon_auth_3'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_3.png" alt="" />';
$R['admin_icon_auth_4'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_4.png" alt="" />';
$R['admin_icon_auth_5'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_5.png" alt="" />';
$R['admin_icon_auth_a'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_a.png" alt="" />';
$R['admin_icon_auth_r'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_r.png" alt="" />';
$R['admin_icon_auth_w'] = '<img src="'.$cfg['icons_dir'].'/default/16/auth_w.png" alt="" />';
$R['admin_icon_discheck0'] = '<span class="p-2 text-secondary-emphasis bg-body border border-secondary-subtle rounded-3 opacity-50"><i class="fa-solid fa-lock fa-xl"></i></span>';
$R['admin_icon_discheck1'] = '<span class="p-2 text-success bg-body border border-success-subtle rounded-3"><i class="fa-solid fa-circle-check fa-xl"></i></span>';


// connect and load the necessary files
require_once Cot::$cfg['themes_dir'] . '/admin/' . Cot::$cfg['admintheme'] . '/' . Cot::$cfg['admintheme'] . '.rc.php';

// так висит пока на всякий
// require_once Cot::$cfg['themes_dir'] . '/admin/' . Cot::$cfg['admintheme'] . '/' . Cot::$cfg['admintheme'] . '.resources.php';


/* ============================================================
 * cotcp_extrafields_supported() — проверка поддержки экстраполей
 * для конкретной таблицы в админке Cotonti.
 *
 * НАЗНАЧЕНИЕ
 * ----------
 * Отвечает на вопрос: «Поддерживает ли расширение, которому
 * принадлежит таблица $tableName, механизм экстраполей?»
 *
 * Используется в шаблоне admin.extrafields.tpl, чтобы для таблиц,
 * у которых нет поддержки экстраполей, не показывать формы
 * редактирования и добавления полей, а вместо них выводить
 * предупреждение из файла локализации.
 *
 * ОТКУДА БЕРЁТСЯ $extra_whitelist
 * -------------------------------
 * Массив $extra_whitelist формируется во время запроса страницы
 * /admin/extrafields. Источники:
 *   1. Ядро: /system/admin/admin.extrafields.php — плоский файл,
 *      объявляет массив в глобальной области и сразу кладёт туда
 *      запись для cot_structure (категории).
 *   2. Плагины на хуке admin.extrafields.first — их файлы вида
 *      modules/page/page.extrafields.php, plugins/contact/contact.extrafields.php
 *      и т.п. Каждый такой файл выполняется через include $pl
 *      в том же admin.extrafields.php и дописывает в $extra_whitelist
 *      ключ со своей таблицей (например, $db_pages, $db_users).
 *
 * Таким образом, если для таблицы $n в $extra_whitelist есть ключ,
 * значит расширение зарегистрировало свою поддержку экстраполей.
 * Если ключа нет — таблица попала в список случайно (например,
 * через ?alltables=1) и работать с ней как с расширением нельзя.
 *
 * ПОЧЕМУ ЭТО РАБОТАЕТ, ХОТЯ ФУНКЦИЯ ОБЪЯВЛЕНА В ФАЙЛЕ ТЕМЫ
 * ---------------------------------------------------------
 * Файл cotcp.php подключается движком рано, до обработки страницы
 * /admin/extrafields. К моменту, когда шаблон admin.extrafields.tpl
 * парсится и в нём вычисляется тег {PHP|cotcp_extrafields_supported()},
 * admin.extrafields.php уже отработал и $extra_whitelist заполнена.
 * Функция получает к ней доступ через $GLOBALS['extra_whitelist'].
 *
 * ПОЧЕМУ НЕ ЧЕРЕЗ ЗАПРОС К БД
 * ---------------------------
 * Раньше была идея проверять наличие полей по таблице extra_fields
 * (по полю field_location). Это ненадёжно: у только что установленного
 * расширения записей там ещё нет, но расширение уже поддерживает
 * экстраполя — форма скрывалась бы ошибочно.
 * Поэтому проверка идёт по $extra_whitelist — это эталонный признак
 * «расширение заявило поддержку экстраполей».
 *
 * ПАРАМЕТРЫ
 * ---------
 * @param string $tableName
 *     Имя таблицы для проверки (например, 'x92374_pages').
 *     По умолчанию пустая строка — тогда имя берётся из $_GET['n']
 *     (текущая открытая в админке таблица).
 *
 * ВОЗВРАЩАЕТ
 * ----------
 * @return bool
 *     true  — таблица зарегистрирована в $extra_whitelist
 *             (расширение поддерживает экстраполя).
 *     false — таблицы нет в whitelist, либо $extra_whitelist
 *             вообще недоступна, либо имя таблицы пустое.
 *
 * ПРИМЕРЫ ВЫЗОВА
 * --------------
 * Из шаблона admin.extrafields.tpl:
 *     {PHP|cotcp_extrafields_supported()}
 *     — использует $_GET['n'] как имя таблицы.
 *
 * Из PHP:
 *     cotcp_extrafields_supported('x92374_pages');  // true
 *     cotcp_extrafields_supported('x92374_users');  // true
 *     cotcp_extrafields_supported('x92374_random'); // false
 *
 * ЗАВИСИМОСТИ
 * -----------
 * - Глобальная переменная $extra_whitelist должна быть уже заполнена.
 *   Это гарантируется порядком загрузки в admin.extrafields.php.
 * - $_GET['n'] должен содержать код таблицы (если параметр не передан).
 *
 * ОГРАНИЧЕНИЯ
 * -----------
 * - Функция не пытается угадать таблицу по алиасу или по модулю.
 *   Ей нужно точное имя таблицы с префиксом БД.
 * - Если админ-страница /admin/extrafields отключена или заменена
 *   кастомной, массив может быть не заполнен — функция вернёт false,
 *   и форма скроется. Это ожидаемое поведение в неизвестной среде.
 *
 * СОВМЕСТИМОСТЬ
 * -------------
 * - PHP 8.0+ : типизация параметра и возврата, сигнатура объявлена
 *              строго (string $tableName = '', : bool).
 * - PHP 8.5  : полностью соответствует современным требованиям,
 *              устаревших конструкций нет.
 * ============================================================ */
if (!function_exists('cotcp_extrafields_supported')) {
    function cotcp_extrafields_supported(string $tableName = ''): bool
    {
        // Если имя не передано — берём из URL: ?n=xxx.
        // Приведение (string) — на случай, если $_GET['n'] окажется
        // массивом (например, ?n[]=x92374_pages) или другим типом.
        if ($tableName === '') {
            $tableName = isset($_GET['n']) ? (string) $_GET['n'] : '';
        }

        // Пустое имя или массив whitelist недоступен — считаем,
        // что расширение экстраполя не поддерживает.
        if ($tableName === '' || !isset($GLOBALS['extra_whitelist'])) {
            return false;
        }

        // Ключевая проверка: зарегистрирована ли таблица как владелец
        // экстраполей в текущем запросе.
        return isset($GLOBALS['extra_whitelist'][$tableName]);
    }
}

/* ============================================================
 * ПЕРЕХВАТ ВЫВОДА СПРАВКИ: КОНТЕКСТНАЯ СПРАВКА ДЛЯ АДМИНКИ
 * ============================================================
 *
 * ЧТО ЭТО
 * -------
 * Блок «Справочная информация» в подвале страниц админки.
 * Текст справки подбирается по тому, в каком разделе админки
 * находится пользователь. Раздел определяется параметрами URL:
 *
 *   m  — модуль админки (cache, log, config, structure, users,
 *        extrafields, extensions, infos и т.д.)
 *   s  — подраздел внутри модуля (редко; пример: m=cache, s=disk)
 *   o  — владелец конфигурации: core | module | plug
 *        (используется только при m=config&n=edit)
 *   p  — код раздела или расширения внутри конфигурации
 *        (например locale, main, security, theme, title, …)
 *
 * Всё решается ИЗ ЭТОГО ФАЙЛА ЛОКАЛИЗАЦИИ.
 *
 *
 * ЧЕГО НЕЛЬЗЯ РЕДАКТИРОВАТЬ
 * -------------------------
 * Для работы механизма НЕ ТРЕБУЕТСЯ и КАТЕГОРИЧЕСКИ НЕ ДОПУСКАЕТСЯ
 * править следующие файлы — они принадлежат ядру Cotonti:
 *
 *   • system/admin.php           — контроллер админки
 *   • system/admin/*.php         — контроллеры разделов админки
 *   • system/common.php          — общий bootstrap
 *   • themes/admin/cotcp/admin.tpl — шаблон, отрисовывающий блок
 *   • themes/admin/cotcp/admin.*.tpl — шаблоны разделов
 *   • любые файлы расширений (modules/*, plugins/*)
 *
 * Если правки понадобятся в одном из этих файлов — значит,
 * механизм не подходит для задачи. Правильное решение —
 * добавить строку в этот lang-файл (см. ниже).
 *
 *
 * ПОЧЕМУ НЕЛЬЗЯ ПРОСТО ПРИСВОИТЬ $adminHelp
 * -----------------------------------------
 * Переменная $adminHelp — локальная в контроллере раздела
 * (system/admin.php, system/admin/admin.*.php). Порядок загрузки:
 *
 *   1. common.php подключает ЭТОТ файл (cotcp.ru.lang.php)
 *   2. common.php завершает работу
 *   3. Контроллер админки выполняется и присваивает:
 *        $adminHelp = '';                                 — в admin.php
 *        $adminHelp = Cot::$L['adm_help_versions'];       — например, в admin.infos.php
 *        $adminHelp = $t->text('RIGHTS_HELP');            — например, в admin.rights.php
 *   4. admin.php отдаёт готовый HTML в браузер
 *
 * На шаге 3 всё, что мы присвоили на шаге 1, стирается или
 * перезаписывается. Поэтому единственный способ повлиять
 * на итог, не трогая ядро — перехватить финальный HTML на шаге 4
 * и внедрить в него свой блок, если шаблон его сам не отрисовал.
 *
 * Для этого используется ob_start с callback-функцией: она
 * получает весь HTML страницы как строку $buffer и может его
 * изменить перед отправкой в браузер.
 *
 *
 * ЕСЛИ КОНТРОЛЛЕР УЖЕ ЗАДАЛ СВОЙ $adminHelp
 * ------------------------------------------
 * Многие контроллеры админки задают $adminHelp самостоятельно
 * (admin.infos.php, admin.rights.php и др.). Тогда admin.tpl
 * уже рисует блок справки в alert-primary с id="cotcp-help-block".
 *
 * Callback это обнаруживает по строке id="cotcp-help-block"
 * и НИЧЕГО не вставляет — иначе на странице было бы два блока.
 *
 * Чтобы расширить такую справку, нужно не в lang-файле,
 * а в соответствующем шаблоне (например, admin.rights.tpl):
 * внутрь блока <!-- BEGIN: RIGHTS_HELP --> добавить вывод
 * своей строки локализации через {PHP.L.cotcp_admhelp_…}.
 * Текст при этом хранится здесь же, в этом lang-файле.
 *
 *
 * ПРАВИЛА ФОРМИРОВАНИЯ КЛЮЧЕЙ ЛОКАЛИЗАЦИИ
 * ---------------------------------------
 * Ключ собирается по одной из схем (в порядке приоритета):
 *
 *   1. cotcp_admhelp_{m}_{s}
 *   2. cotcp_admhelp_{m}_{o}_{p}
 *   3. cotcp_admhelp_{m}
 *   4. cotcp_admhelp_default
 *
 * Правила выбора:
 *
 *   1. {m}, {s}, {o}, {p} — значения из GET (или глобал $m).
 *      Все четыре проходят через preg_replace('#\W#', '', ...),
 *      то есть в ключе могут быть только [A-Za-z0-9_].
 *
 *   2. Приоритет 1 — точное совпадение m и s.
 *      Пример: m=cache, s=disk → cotcp_admhelp_cache_disk.
 *      Используется там, где у модуля есть подразделы.
 *
 *   3. Приоритет 2 — m + o + p одновременно.
 *      Пример: m=config, o=core, p=locale →
 *              cotcp_admhelp_config_core_locale.
 *      Используется для ВСЕХ подстраниц «Настройки системы»
 *      (m=config&n=edit&o=core&p=…).
 *      Для модулей/плагинов: m=config, o=module, p=pages →
 *              cotcp_admhelp_config_module_pages.
 *      Для плагинов:        m=config, o=plug, p=market →
 *              cotcp_admhelp_config_plug_market.
 *
 *   4. Приоритет 3 — только m.
 *      Пример: m=extrafields → cotcp_admhelp_extrafields.
 *      Используется для разделов, у которых нет подразделов
 *      или когда отдельная справка по подразделу не нужна.
 *
 *   5. Приоритет 4 — общий фолбэк.
 *      cotcp_admhelp_default.
 *
 *   6. Если ничего не найдено или найденное значение пустое
 *      ('') — блок не выводится, страница уходит в браузер как есть.
 *
 *   7. Чтобы добавить справку для НОВОГО раздела, достаточно
 *      дописать одну строку в этот файл:
 *        $L['cotcp_admhelp_{m}'] = 'Текст справки.';
 *      или для подраздела конфигурации:
 *        $L['cotcp_admhelp_config_core_{p}'] = 'Текст справки.';
 *      Правки в ядре, шаблонах и плагинах НЕ требуются.
 *
 *
 * КАК РАБОТАЕТ ПЕРЕХВАТ
 * ---------------------
 *   • ob_start(callback) регистрирует callback в очереди вывода
 *     PHP и сразу возвращает управление.
 *   • Пока PHP генерирует страницу, весь вывод копится в буфере.
 *   • В момент завершения запроса PHP вызывает callback,
 *     передавая ему накопленный HTML как $buffer.
 *   • Callback решает, что делать с $buffer, и возвращает
 *     итоговую строку — её PHP отдаёт в браузер.
 *
 * Точки вставки блока в $buffer (в порядке приоритета):
 *   1. перед </main>   — обычная страница админки;
 *   2. перед </body>   — если вёрстка без <main>;
 *   3. перед последним </div> — AJAX-фрагмент
 *      (навигация «#get;n=edit&o=core&p=…» возвращает
 *      только содержимое #ajaxBlock — без </main> и </body>).
 *
 * Анти-дубль (Guard 2):
 *   если в $buffer уже есть id="cotcp-help-block",
 *   значит, admin.tpl уже нарисовал блок справки —
 *   наш callback возвращает $buffer без изменений.
 *
 *
 * УСЛОВИЯ ВКЛЮЧЕНИЯ ПЕРЕХВАТА
 * --------------------------
 * Перехват ставится ТОЛЬКО при выполнении обоих условий:
 *   • определена константа COT_ADMIN (то есть мы в админке);
 *   • активная тема админки — 'cotcp' (Cot::$cfg['admintheme'] === 'cotcp').
 *
 * На фронтенде и в других темах админки перехват не ставится
 * вообще — накладных расходов нет.
 *
 *
 * КОНТРАКТ ШАБЛОНА И КОДА
 * -----------------------
 * id="cotcp-help-block" — единственный маркер, по которому
 * callback понимает, что блок справки уже отрисован admin.tpl.
 *
 * Этот id должен присутствовать:
 *   • в admin.tpl — в блоке <!-- IF {ADMIN_HELP} -->…<!-- ENDIF -->;
 *   • в блоке справки, который собирает сам callback.
 *
 * Если id в admin.tpl переименуют — Guard 2 перестанет срабатывать,
 * и на страницах, где контроллер задал $adminHelp, появится
 * второй блок справки. При правках admin.tpl id менять нельзя.
 *
 * ============================================================ */
// Флаг
$cfg['cotcp_help'] = true;

if ($cfg['cotcp_help'] === true) {
	// ---- Перехват вывода ----
	// Включается только в админке и только для темы cotcp.
	if (defined('COT_ADMIN') && (Cot::$cfg['admintheme'] ?? '') === 'cotcp') {

		// Ставим callback в очередь обработки вывода PHP.
		ob_start(function ($buffer) {

			// Пустой буфер или сбой — возвращаем как есть, ничего не трогаем.
			if ($buffer === '' || $buffer === false) {
				return $buffer;
			}

			// Шаблон admin.tpl УЖЕ отрисовал блок справки (например,
			// контроллер сам задал $adminHelp и сработал IF {ADMIN_HELP}).
			// Тогда мы не дублируем — иначе на странице будет два блока.
			// Маркер — id="cotcp-help-block" из admin.tpl (контракт шаблон ↔ код).
			if (strpos($buffer, 'id="cotcp-help-block"') !== false) {
				return $buffer;
			}

			// Определяем m: сначала берём глобал $m (его ставит common.php),
			// и очищаем от всего, кроме букв/цифр/подчёркиваний.
			// Если $m не задан — пустая строка.
			$m = isset($GLOBALS['m'])
				? preg_replace('#\W#', '', (string) $GLOBALS['m'])
				: '';

			// Определяем s из GET-параметра (в admin.php он читается так же).
			// Такая же очистка — только [A-Za-z0-9_].
			$s = isset($_GET['s'])
				? preg_replace('#\W#', '', (string) $_GET['s'])
				: '';

			// Определяем o и p — нужны для страниц конфигурации ядра:
			// m=config&n=edit&o=core&p=locale|main|menus|performance|...
			// o — владелец настроек (core|module|plug),
			// p — код раздела/расширения.
			$o = isset($_GET['o'])
				? preg_replace('#\W#', '', (string) $_GET['o'])
				: '';
			$p = isset($_GET['p'])
				? preg_replace('#\W#', '', (string) $_GET['p'])
				: '';

			// Переменная для итогового текста справки.
			// Начальное значение — пустая строка (=блок не выводим).
			$help = '';

			// Приоритет 1: точное совпадение m и s — ключ cotcp_admhelp_{m}_{s}.
			// Пример: m=cache, s=disk → cotcp_admhelp_cache_disk.
			if ($s && !empty($GLOBALS['L']["cotcp_admhelp_{$m}_{$s}"])) {
				$help = $GLOBALS['L']["cotcp_admhelp_{$m}_{$s}"];
			}
			// Приоритет 2: конфигурация с разделом — ключ cotcp_admhelp_{m}_{o}_{p}.
			// Пример: m=config, o=core, p=locale → cotcp_admhelp_config_core_locale.
			// Нужен для всех подстраниц «Настройки системы» (m=config&n=edit&o=core&p=…).
			elseif ($o && $p && !empty($GLOBALS['L']["cotcp_admhelp_{$m}_{$o}_{$p}"])) {
				$help = $GLOBALS['L']["cotcp_admhelp_{$m}_{$o}_{$p}"];
			}
			// Приоритет 3: только m — ключ cotcp_admhelp_{m}.
			// Пример: m=extrafields → cotcp_admhelp_extrafields.
			elseif ($m && !empty($GLOBALS['L']["cotcp_admhelp_{$m}"])) {
				$help = $GLOBALS['L']["cotcp_admhelp_{$m}"];
			}
			// Приоритет 4: общий фолбэк.
			elseif (!empty($GLOBALS['L']['cotcp_admhelp_default'])) {
				$help = $GLOBALS['L']['cotcp_admhelp_default'];
			}

			// Ничего не нашли — оставляем страницу как есть.
			if ($help === '') {
				return $buffer;
			}

			// Заголовок блока. Если ключ почему-то пуст — берём фолбэк.
			$title = $GLOBALS['L']['cotcp_help_initial_information']
				?? 'help initial information';

			// Готовый HTML-блок. Собираем теми же классами, что в admin.tpl,
			// чтобы визуально совпадал с уже существующим блоком справки.
			// id="cotcp-help-block" — маркер для Guard 2 (анти-дубль).
			$block = '<div class="container-fluid p-3">'
				. '<div class="alert alert-info" role="alert" id="cotcp-help-block">'
				. '<div class="px-2 pb-2">'
				. '<h5 class="mb-2"><i class="fa-solid fa-circle-info fa-xl"></i> '
				. $title . ' </h5>'
				. '<hr class="my-3"><p class="mb-0">' . $help . '</p>'
				. '</div></div></div>';

			// Ищем точку вставки. Основной вариант — перед </main>,
			// потому что страница админки обёрнута в <main>.
			$pos = strpos($buffer, '</main>');

			// Если </main> нет (нестандартная вёрстка) — вставляем перед </body>.
			if ($pos === false) {
				$pos = strpos($buffer, '</body>');
			}

			// AJAX-режим (Cotonti-навигация «#get;n=edit&o=core&p=…»).
			// При клике на <a class="ajax"> JS подменяет URL на #get;…,
			// а PHP получает AJAX-ответ — ФРАГМЕНТ содержимого #ajaxBlock.
			// В таком фрагменте нет ни </main>, ни </body>.
			// Вставляем перед последним </div> (он закрывает #ajaxBlock).
			if ($pos === false) {
				$pos = strrpos($buffer, '</div>');
			}

			// Ни одной из ожидаемых точек нет — возвращаем оригинал.
			if ($pos === false) {
				return $buffer;
			}

			// Склеиваем: до точки вставки + наш блок + от точки вставки до конца.
			return substr($buffer, 0, $pos) . $block . substr($buffer, $pos);
		});
	}
}


