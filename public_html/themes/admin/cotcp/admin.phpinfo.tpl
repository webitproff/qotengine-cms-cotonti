<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.phpinfo.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.phpinfo.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.phpinfo.php
	* Назначение:
	*   Шаблон страницы «PHP-информация» админ-панели Cotonti. Выводит
	*   результат штатной функции phpinfo() после очистки от обёрток
	*   документа (DOCTYPE, <html>, <head>, <body>). Никаких форм,
	*   действий, пагинации, ссылок и управляющих элементов нет.
	*   Страница только для чтения; на данных сайта и настройках
	*   не сказывается. Служит для диагностики окружения PHP и
	*   веб-сервера.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/phpinfo
	*   ПРИМЕР https://abuyfile.com/ru/admin/other?p=phpinfo — этого
	*   адреса НЕ существует. m=phpinfo — стандартный core-раздел
	*   админки, а не плагин через m=other.
	*
	* Основные параметры URL:
	*   m=phpinfo            — единственный параметр, который
	*                          нужен контроллеру admin.phpinfo.php.
	*                          Никаких других GET/POST параметров
	*                          admin.phpinfo.php не обрабатывает.
	*
	* Основные теги шаблона:
	*
	*     ADMIN_PHPINFO        — HTML, полученный из phpinfo() после
	*                            обрезки обёрток. Содержимое целиком
	*                            формируется phpinfo() и затем
	*                            пост-обрабатывается регулярными
	*                            выражениями в admin.phpinfo.php.
	*
	*   В шаблоне ADMIN_PHPINFO обёрнут в <div id="phpinfo">.
	*   Других тегов, присваиваемых PHP, в этом шаблоне нет.
	*
	*   Локализация:
	*     В самом шаблоне {PHP.L.*} теги НЕ используются.
	*     {PHP.L.adm_phpinfo} применяется только в admin.phpinfo.php
	*     как $adminTitle — попадает в <title> через header.php
	*     и в хлебные крошки.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.phpinfo.php):
	*
	*   • Доступ: cot_auth('admin','a') → cot_block(auth_read).
	*     Требуется только право чтения админки, не isadmin.
	*     Данные phpinfo() содержат пути, версии, настройки PHP и т.д.
	*     — формально это «чувствительная» информация, но контроль
	*     доступа на страницу обеспечивается только правом чтения
	*     админки (auth_read), без дополнительных проверок.
	*
	*   • Хлебные крошки: «Other → PHP». В шаблоне это не выводится;
	*     формируется в admin.phpinfo.php через $adminPath и
	*     подставляется в {ADMIN_BREADCRUMBS} в admin.tpl.
	*
	*   • Способ получения HTML:
	*       1. ob_start();
	*       2. ob_implicit_flush(false);
	*       3. phpinfo();
	*       4. $result = ob_get_clean();
	*     То есть весь HTML, который печатает phpinfo(), буферизуется
	*     и попадает в $result.
	*
	*   • Пост-обработка $result регулярными выражениями:
	*       — удаляется DOCTYPE (regex /<!DOCTYPE[^>]*?>/si);
	*       — удаляется <head>…</head> вместе с содержимым
	*         (regex /<head[^>]*?>.*?<\/head>/si);
	*       — удаляются открывающие <html ...>;
	*       — удаляются закрывающие </body> и </html>,
	*         а также открывающий <body> (str_replace).
	*     Ничего другого из вывода phpinfo() не переписывается:
	*     стили, таблицы, ссылки, мета-информация PHP остаются
	*     как есть.
	*     <span class="text-danger">Именно поэтому шаблон оформляет
	*     вывод через #phpinfo-скоуп и переопределяет часть базовых
	*     стилей (см. ниже).</span>
	*
	*   • Итоговый HTML целиком записывается в ADMIN_PHPINFO без
	*     дополнительного экранирования — это доверенный вывод
	*     phpinfo(), не пользовательские данные.
	*
	*   • Хук, который срабатывает на этой странице —
	*     admin.infos.tags (НЕ admin.phpinfo.tags).
	*     Это прямо видно в admin.phpinfo.php:
	*       foreach (cot_getextplugins('admin.infos.tags') as $pl) { … }
	*     Других хуков на этой странице нет. Расширения могут
	*     воспользоваться этим же хуком, чтобы добавить/переопределить
	*     теги. Отдельного admin.phpinfo.tags в ядре не предусмотрено.
	*
	*   • cot_display_messages() в admin.phpinfo.php НЕ вызывается.
	*     FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"
	*     в этом шаблоне ОТСУТСТВУЕТ. То есть системные сообщения
	*     (cot_message / cot_error), накопленные в сессии, на этой
	*     странице не выводятся.
	*
	*   • $adminHelp в admin.phpinfo.php НЕ задаётся (остаётся '').
	*     Значит блок справки в admin.tpl (id="cotcp-help-block")
	*     не рисуется. Callback темы cotcp, вставляющий справку
	*     через ob_start, на этой странице ищет ключ
	*     cotcp_admhelp_phpinfo или cotcp_admhelp_{m} — если такого
	*     ключа в lang-файле темы нет, справка тоже не будет
	*     выведена. Само поведение определяется логикой
	*     cotcp.ru.lang.php / cotcp.en.lang.php, а не этим шаблоном.
	*
	*   • Блок отладки (cot_debug_tpl_url / cot_tpl_url /
	*     {PHP.cfg.debug_mode} / {PHP.usr.isadmin}) в этом шаблоне
	*     ОТСУТСТВУЕТ. При debug_mode путь к tpl на этой странице
	*     не выводится.
	*
	*   • Маркер шаблона (статические блоки вида
	*     <div class="alert alert-info">admin.xxx.tpl</div>,
	*     как в admin.infos.tpl / admin.rights.tpl /
	*     admin.rightsbyitem.tpl / admin.other.tpl) в этом шаблоне
	*     ОТСУТСТВУЕТ. Никакой литеральной строки «admin.phpinfo.tpl»
	*     в выводе нет.
	*
	*   ===== Локальные стили (в самом шаблоне) =====
	*   В шаблоне объявлен блок <style> c правилами, ограниченными
	*   селектором #phpinfo. Правила задают базовую типографику
	*   таблиц phpinfo и переопределяют часть цветов на CSS-переменные
	*   Bootstrap темы cotcp:
	*
	*     #phpinfo pre             — <pre> без отступа, monospace;
	*     #phpinfo a:link          — цвет ссылок #009, без подчёркивания;
	*     #phpinfo a:hover         — подчёркивание при наведении;
	*     #phpinfo table           — 100% ширины, схлопнутые границы,
	*                                тень; без border;
	*     #phpinfo .center         — центрирование с padding: 1rem;
	*     #phpinfo .center table   — выравнивание влево;
	*     #phpinfo .center th      — заголовки по центру;
	*     #phpinfo td, th          — рамка 1px #666, размер шрифта 75%,
	*                                выравнивание по базовой линии,
	*                                padding 4px 5px;
	*     #phpinfo th              — sticky-заголовок, наследует фон;
	*     #phpinfo h1, h2          — размеры 150% и 125%;
	*     #phpinfo .p              — выравнивание влево;
	*     #phpinfo .e              — фон var(--bs-sidebar-bg),
	*                                ширина 300px, bold;
	*     #phpinfo .h              — фон var(--bs-sidebar-bg), bold;
	*     #phpinfo .v              — фон var(--bs-sidebar-bg),
	*                                max-width 300px, прокрутка,
	*                                word-wrap;
	*     #phpinfo .v i            — цвет #999;
	*     #phpinfo img             — float: right, без рамки;
	*     #phpinfo hr              — ширина 934px, цвет #ccc, высота 1px.
	*
	*     Использование CSS-переменных Bootstrap (--bs-sidebar-bg)
	*     означает, что цвета фона таблиц phpinfo подстраиваются под
	*     активную цветовую схему темы cotcp.
	*
	*     Селекторы #phpinfo ограничивают действие стилей только
	*     контейнером этой страницы. Без обёртки <div id="phpinfo">
	*     стили не применились бы к таблицам phpinfo.
	*
	*     ВАЖНО: классы .e / .h / .v / .center внутри ADMIN_PHPINFO
	*     формирует сам phpinfo(), а не этот шаблон. Правила выше
	*     подгоняют их внешний вид под тему cotcp — не являются
	*     контрактом между PHP и шаблоном.
	*
	* Источники данных тегов:
	*   ADMIN_PHPINFO              — assign в admin.phpinfo.php
	*                                ($result, см. способ получения
	*                                выше).
	*   Других assigns в admin.phpinfo.php нет.
	*
	* Хуки (в system/admin/admin.phpinfo.php):
	*   admin.infos.tags           — единственный хук, срабатывающий
	*                                на этой странице. Стоит после
	*                                assign ADMIN_PHPINFO и до
	*                                $t->parse('MAIN'). Позволяет
	*                                добавить/переопределить теги
	*                                в текущем объекте $t.
	*
	* Source and updates   https://github.com/webitproff/cotcp/
	* Page in Marketplace: https://abuyfile.com/en/market/cotonti/themes/cotcp
	* Help and support:    https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
	*
	* Date: Oct 27, 2026
	*
	* @package cotcp
	* @version 3.3.27
	* @author webitproff
	* @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
	* @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)
-->

<!-- BEGIN: MAIN -->
<div id="phpinfo" class="p-3">
    {ADMIN_PHPINFO}
</div>

<style>
    #phpinfo pre { margin: 0; font-family: monospace; }
    #phpinfo a:link { color: #009; text-decoration: none; } /* background-color: #fff; } */
    #phpinfo a:hover { text-decoration: underline; }
    #phpinfo table { width: 100%;border-collapse: collapse; border: 0; box-shadow: 1px 2px 3px #ccc; }
    #phpinfo .center { text-align: center; padding: 1rem; }
    #phpinfo .center table { margin: 0 0 1rem; text-align: left; }
    #phpinfo .center table:last-child {margin: 0;}
    #phpinfo .center th { text-align: center !important; }
    #phpinfo td, th { border: 1px solid #666; font-size: 75%; vertical-align: baseline; padding: 4px 5px; }
    #phpinfo th { position: sticky; top: 0; background: inherit; }
    #phpinfo h1 { font-size: 150%; }
    #phpinfo h2 { font-size: 125%; }
    #phpinfo .p { text-align: left; }
    #phpinfo .e { background-color: var(--bs-sidebar-bg); width: 300px; font-weight: bold; }
    #phpinfo .h { background-color: var(--bs-sidebar-bg); font-weight: bold; }
    #phpinfo .v { background-color: var(--bs-sidebar-bg); max-width: 300px; overflow-x: auto; word-wrap: break-word; }
    #phpinfo .v i { color: #999; }
    #phpinfo img { float: right; border: 0; }
    #phpinfo hr { width: 934px; background-color: #ccc; border: 0; height: 1px; }
</style>
<!-- END: MAIN -->
