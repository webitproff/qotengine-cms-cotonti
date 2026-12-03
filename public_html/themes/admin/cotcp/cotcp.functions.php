<?php
/** 
 * CotCP - Admin Theme for Cotonti  
 * Compatibility: CMF/CMS Cotonti v.1.0.0; PHP 8.5 & MySQL 8.4 
 * File: cotcp.functions.php
 * Placement: /themes/admin/cotcp/cotcp.functions.php
 * Description: Пользовательские функции админ-темы CotCP.
 *              Предназначен только для хелперов, вызываемых
 *              из шаблонов этой темы через {PHP|имя_функции(...)}.
 * Created: 01 Feb 2026  
 * Updated: 27 Oct 2026 
 * Source code: https://github.com/webitproff/cotcp
 * Support & Help: https://abuyfile.com/ru/forums/cotonti/original/skins/cotcp
 * 
 * @package cotcp 
 * @version 3.3.27  
 * @author webitproff 
 * @copyright (c) 2026 webitproff | https://github.com/webitproff 
 * @license BSD (Free using and distribution with saving copyrights)   
 */

/* =====================================================================
 * ДОКУМЕНТАЦИЯ ПО ФАЙЛУ cotcp.functions.php
 * =====================================================================
 *
 * 1. КУДА И КАК ПРАВИЛЬНО ПОДКЛЮЧИТЬ ФАЙЛ
 * ---------------------------------------
 * Факты из кода ядра:
 *   • system/common.php подключает {admintheme}.php (для cotcp —
 *     это cotcp.php) через include $sys['theme_resources'].
 *   • system/common.php НЕ подключает {admintheme}.rc.php для
 *     админки (только для фронта: if (!defined('COT_ADMIN'))).
 *   • system/functions.php в самом конце подключает только
 *     functions.custom.php — по флагу $cfg['customfuncs'].
 *
 *   То есть ядро само по себе НЕ подключает ни cotcp.functions.php,
 *   ни cotcp.rc.php. Оба файла подключаются из cotcp.php вручную.
 *   В текущей версии cotcp.php подключён только cotcp.rc.php:
 *
 *       require_once Cot::$cfg['themes_dir'] . '/admin/' .
 *           Cot::$cfg['admintheme'] . '/' . Cot::$cfg['admintheme'] . '.rc.php';
 *
 *   Правильное место для подключения cotcp.functions.php —
 *   в cotcp.php, сразу после defined('COT_CODE') or die(...) и
 *   после require_once ... .rc.php. Тогда функции уже доступны
 *   во всех шаблонах темы к моменту парсинга XTemplate.
 *
 *   Пример добавления в cotcp.php:
 *       defined('COT_CODE') or die('Wrong URL');
 *       require_once Cot::$cfg['themes_dir'] . '/admin/' .
 *           Cot::$cfg['admintheme'] . '/' . Cot::$cfg['admintheme'] . '.rc.php';
 *       require_once __DIR__ . '/cotcp.functions.php';   // ← добавить
 *
 *   На момент выполнения файла уже работают:
 *       Cot::$cfg, Cot::$db, Cot::$db_x, Cot::$usr, Cot::$L,
 *       Cot::$R, Cot::$sys, Cot::$env, Cot::$structure,
 *       Cot::$extrafields, Cot::$cache — Cot::init() вызывается
 *       в common.php до загрузки темы.
 *
 *   НЕЛЬЗЯ подключать cotcp.functions.php:
 *     • из functions.custom.php — это глобальные функции сайта,
 *       они не должны зависеть от конкретной темы;
 *     • из cotcp.rc.php — .rc.php предназначен только для
 *       регистрации CSS/JS (Resources::addFile / linkFileFooter);
 *     • из system/common.php — правка ядра;
 *     • из шаблонов через require/include — тема не должна
 *       подключать PHP из TPL.
 *
 *
 * 2. ЧТО ПИСАТЬ ЗДЕСЬ, А ЧТО — В functions.custom.php ИЛИ В ПЛАГИНЕ
 * ----------------------------------------------------------------
 *
 * cotcp.functions.php (этот файл) — «только для CotCP»:
 *   • хелперы, вызываемые из шаблонов темы через {PHP|...};
 *   • форматирование данных для виджетов темы;
 *   • обёртки над Cot::$cfg / Cot::$usr для удобства в TPL;
 *   • функции, использующие классы/иконки, существующие только
 *     в теме cotcp.
 *
 * functions.custom.php — «только для этого сайта»:
 *   • хелперы, используемые и в админке, и на фронте;
 *   • функции бизнес-логики конкретной установки (форматирование
 *     цены, разбор реквизитов и т. п.), не оформленные как плагин;
 *   • подключается по флагу $cfg['customfuncs'] в конце
 *     system/functions.php;
 *   • не должен содержать префиксов конкретных тем (cotcp_, index36_).
 *
 * Отдельный плагин — «переиспользуемое расширение»:
 *   • настройки в админке, хуки, локализация, миграции;
 *   • установка/отключение без правки файлов;
 *   • распространение на другие сайты;
 *   • пример: xtradbrowmarket, marketreviews, payordersmarket.
 *
 * Правило выбора:
 *   ▸ нужно в шаблоне CotCP               → cotcp.functions.php
 *   ▸ нужно и в админке, и на фронте      → functions.custom.php
 *   ▸ нужно как самостоятельное поведение → плагин
 *
 *
 * 3. ПРАВИЛА И ПРИМЕРЫ
 * --------------------
 *
 * 3.1. Объявление функций
 *   • Префикс cotcp_ обязателен — чтобы не пересечься с ядром,
 *     плагинами и другими темами.
 *   • Обязательный guard function_exists:
 *         if (!function_exists('cotcp_foo')) {
 *             function cotcp_foo(...) { ... }
 *         }
 *     Причина: cotcp.php может быть подключён повторно
 *     (например, при AJAX-перерисовке админки).
 *   • По возможности строгая типизация (PHP 8.5):
 *         function cotcp_foo(string $a, int $b = 0): string
 *
 * 3.2. Доступ к глобальным данным
 *   • Только через Cot::* — не через global $cfg, $usr, $db.
 *     Cot::* — стабильные ссылки-фасад, заполняются в Cot::init().
 *   • Не изменять из хелперов Cot::$cfg, Cot::$out, Cot::$env,
 *     Cot::$L, Cot::$R — эти массивы готовятся в common.php,
 *     system/header.php и контроллерах. Переопределения строк
 *     и ресурсов делает cotcp.php.
 *   • Не подключать файлы и не вызывать header()/setcookie()
 *     внутри функций.
 *
 * 3.3. Тяжёлые операции
 *   • SQL — только внутри функций по вызову из шаблона, не на
 *     этапе подключения файла. Файл грузится на каждом
 *     админ-запросе.
 *   • Файловый I/O — по требованию.
 *   • Любые исключения оборачивать в try/catch с error_log().
 *
 * 3.4. Возврат HTML
 *   • Если функция возвращает HTML, экранировать данные сама:
 *         return htmlspecialchars($row['title']);
 *     {PHP|cotcp_foo()} вставляет результат «как есть», без
 *     экранирования.
 *
 * 3.5. Передача параметров в {PHP|...}
 *   • Строки — в кавычках: {PHP|cotcp_foo('bar')}.
 *   • Многострочные вызовы в шаблоне не поддерживаются
 *     (регулярка Cotpl_var в system/cotemplate.php однострочная).
 *   • Передать параметр по ссылке из {PHP|...} нельзя.
 *
 * 3.6. Внешние зависимости
 *   • Если функция использует плагин:
 *         if (!cot_plugin_active('payordersmarket')) { return ''; }
 *   • Если функцию из другого файла:
 *         if (!function_exists('foo')) { return ''; }
 *   • Если класс:
 *         if (!class_exists('SomeService')) { return ''; }
 *     Иначе функция упадёт на сайте без зависимости.
 *
 * 3.7. Никакого вывода
 *   • echo / print / var_dump / ?> HTML <?php — запрещены.
 *   • Для отладки — error_log(). При $cfg['debug_mode'] = true
 *     ошибки PHP/SQL всё равно видны на странице.
 *
 * 3.8. Примеры
 *
 *   Пример 1 — получение текущей админ-темы (простой хелпер):
 *       if (!function_exists('cotcp_current_admin_theme')) {
 *           function cotcp_current_admin_theme(): string
 *           {
 *               return htmlspecialchars((string) Cot::$cfg['admintheme']);
 *           }
 *       }
 *       // В шаблоне: {PHP|cotcp_current_admin_theme()}
 *
 *   Пример 2 — класс кнопки по праву:
 *       if (!function_exists('cotcp_btn_class')) {
 *           function cotcp_btn_class(bool $allowed): string
 *           {
 *               return $allowed
 *                   ? 'btn btn-primary'
 *                   : 'btn btn-secondary disabled';
 *           }
 *       }
 *       // В шаблоне: class="{PHP|cotcp_btn_class({PHP.usr.admin_config})}"
 *
 *   Пример 3 — чтение одной строки из БД (SQL только при вызове):
 *       if (!function_exists('cotcp_updates_revision')) {
 *           function cotcp_updates_revision(): ?string
 *           {
 *               try {
 *                   $v = Cot::$db->query(
 *                       'SELECT upd_value FROM ' . Cot::$db->updates .
 *                       " WHERE upd_param = 'revision'"
 *                   )->fetchColumn();
 *                   return $v !== false ? (string) $v : null;
 *               } catch (Throwable $e) {
 *                   error_log('cotcp_updates_revision: ' . $e->getMessage());
 *                   return null;
 *               }
 *           }
 *       }
 *
 *   Пример 4 — хелпер с guard на зависимость от плагина:
 *       if (!function_exists('cotcp_cart_badge')) {
 *           function cotcp_cart_badge(): string
 *           {
 *               if (!cot_plugin_active('payordersmarket')) {
 *                   return '';
 *               }
 *               $count = (int) ($_SESSION['cot_cart_count'] ?? 0);
 *               return $count > 0
 *                   ? '<span class="badge bg-danger">' . $count . '</span>'
 *                   : '';
 *           }
 *       }
 *
 * 3.9. Чего в файле быть НЕ должно
 *   • require/include других файлов темы;
 *   • Resources::addFile / linkFileFooter / embed* — это
 *     cotcp.rc.php;
 *   • переопределение Cot::$L / Cot::$R / Cot::$cfg — cotcp.php;
 *   • обработчики хуков cot_getextplugins(...) — плагины;
 *   • header(), setcookie(), session_start();
 *   • тяжёлые SQL на этапе include.
 *
 * 3.10. Отладка
 *   • «{PHP|cotcp_foo()} ничего не выводит» — проверить:
 *       1) файл реально подключён в cotcp.php;
 *       2) имя функции точное, с префиксом cotcp_;
 *       3) в шаблоне нет опечатки, скобки закрыты;
 *       4) функция возвращает строку, а не null/массив;
 *       5) нет многострочного вызова в {PHP|...}.
 *   • «Function not found» — включить $cfg['debug_mode'],
 *     проверить наличие require_once в cotcp.php.
 *   • «Headers already sent» — в файле случайно есть echo или
 *     ?> HTML <?php. Никакого вывода в файле.
 * ===================================================================== */

defined('COT_CODE') or die('Wrong URL.');

// Пользовательские функции темы CotCP.
// Все функции — с префиксом cotcp_, под guard function_exists,
// без вывода, без тяжёлых операций на этапе include,
// с доступом к данным через Cot::*.