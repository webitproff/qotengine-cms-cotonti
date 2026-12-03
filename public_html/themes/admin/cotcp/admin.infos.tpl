<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.infos.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.infos.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.infos.php
	* Назначение:
	*   Шаблон страницы «Информация» админ-панели Cotonti. Показывает
	*   сводку о среде: версии Cotonti и схемы БД, объём БД (строки,
	*   индексы, данные, общий размер), число уникальных плагинов
	*   и хуков, параметры PHP (версия PHP, Zend, SAPI, ОС),
	*   доступные драйверы кэша, а также четыре варианта текущего
	*   времени. Ничего не настраивает — только для чтения и
	*   диагностики. Динамических форм и действий нет.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/infos
	*
	* Основные параметры URL:
	*   m=infos              — раздел «Информация» (m=other → infos).
	*   Других GET-параметров admin.infos.php не обрабатывает.
	*
	* Основные теги шаблона:
	*
	*   ===== Блок «Ядро» =====
	*   Три группы тегов ниже формируются разными источниками.
	*   Из cot_generate_infotags('ADMIN_INFOS_') (см.
	*   system/admin/admin.functions.php):
	*     ADMIN_INFOS_VERSION              — версия ядра Cotonti
	*                                        ($cfg['version']);
	*     ADMIN_INFOS_DB_VERSION           — ревизия схемы БД:
	*                                        upd_value из таблицы
	*                                        $db_updates для
	*                                        upd_param = 'revision'
	*                                        (htmlspecialchars);
	*     ADMIN_INFOS_DB_TOTAL_ROWS        — сумма значений Rows из
	*                                        SHOW TABLE STATUS по всем
	*                                        таблицам БД (оценочное
	*                                        значение, специфично для
	*                                        MySQL/MariaDB);
	*     ADMIN_INFOS_DB_INDEXSIZE         — сумма Index_length / 1024,
	*                                        number_format с 1 знаком
	*                                        и пробелом-разделителем;
	*     ADMIN_INFOS_DB_DATASSIZE         — сумма Data_length / 1024,
	*                                        тот же формат;
	*     ADMIN_INFOS_DB_TOTALSIZE         — сумма Index_length +
	*                                        Data_length, тот же формат;
	*     ADMIN_INFOS_TOTALPLUGINS         — количество УНИКАЛЬНЫХ
	*                                        pl_code в таблице
	*                                        $db_plugins
	*                                        (SELECT DISTINCT(pl_code)
	*                                        GROUP BY pl_code);
	*     ADMIN_INFOS_TOTALHOOKS           — общее число записей в
	*                                        $db_plugins (COUNT(*)),
	*                                        не число уникальных хуков.
	*
	*   ===== Блок «Сервер» =====
	*   Присваиваются напрямую в admin.infos.php:
	*     ADMIN_INFOS_PHPVER               — phpversion() или
	*                                        $L['adm_help_config'], если
	*                                        функции нет;
	*     ADMIN_INFOS_ZENDVER              — zend_version() или
	*                                        $L['adm_help_config'];
	*     ADMIN_INFOS_INTERFACE            — php_sapi_name() или
	*                                        $L['adm_help_config'];
	*     ADMIN_INFOS_CACHEDRIVERS         — implode(', ',
	*                                        $cot_cache_drivers), если
	*                                        переменная задана и массив,
	*                                        иначе пустая строка;
	*     ADMIN_INFOS_OS                   — php_uname() или
	*                                        $L['adm_help_config'].
	*
	*   ===== Блок «Время» =====
	*     ADMIN_INFOS_DATE                 — cot_date('datetime_medium',
	*                                        $sys['now'], false) —
	*                                        «Чистое время сервера»
	*                                        (без применения часового
	*                                        пояса пользователя);
	*     ADMIN_INFOS_GMDATE               — gmdate('Y-m-d H:i') —
	*                                        GMT-время, к которому
	*                                        в вёрстке cotcp добавляется
	*                                        литеральный суффикс « GMT»;
	*     ADMIN_INFOS_GMTTIME              — $usr['gmttime'], сформировано
	*                                        в system/header.php как
	*                                        cot_date(..., false).' GMT';
	*     ADMIN_INFOS_USRTIME              — $usr['localtime'], сформировано
	*                                        как cot_date(...) с учётом
	*                                        часового пояса пользователя;
	*     ADMIN_INFOS_TIMETEXT             — $usr['timetext'],
	*                                        cot_build_timezone(
	*                                        $usr['timezone']) — текстовое
	*                                        обозначение часового пояса.
	*
	*   ===== Маркер шаблона =====
	*   В самом низу MAIN выводится литеральный блок:
	*       <div class="alert alert-info" role="alert">admin.infos.tpl</div>
	*   Это статическая строка (имя шаблона), не тег. Не связана с
	*   assign из PHP. Оставлена в вёрстке cotcp как метка файла.
	*
	* Локализация (ключи, используемые в шаблоне):
	*   PHP.L.adm_core_info, PHP.L.adm_server_info   — заголовки блоков;
	*   PHP.L.Parameter, PHP.L.Value                 — заголовки таблиц;
	*   PHP.L.Version, PHP.L.Database                — строки «Ядро»;
	*   PHP.L.home_db_rows, PHP.L.home_db_indexsize,
	*   PHP.L.home_db_datassize, PHP.L.home_db_totalsize
	*                                                — строки объёма БД;
	*   PHP.L.Plugins, PHP.L.Hooks                   — строки плагинов/хуков;
	*   PHP.L.adm_phpver, PHP.L.adm_zendver,
	*   PHP.L.adm_interface, PHP.L.adm_cachedrivers,
	*   PHP.L.adm_os                                 — строки сервера;
	*   PHP.L.adm_time1, PHP.L.adm_time2,
	*   PHP.L.adm_time3, PHP.L.adm_time4             — строки времени.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.infos.php):
	*   • Доступ: cot_auth('admin','a','R'); при отсутствии — cot_block.
	*   • $adminHelp = Cot::$L['adm_help_versions']; $adminTitle =
	*     Cot::$L['adm_infos']. Текст справки выводится в общем блоке
	*     admin.tpl (id="cotcp-help-block"); в этом шаблоне его нет.
	*   • Вокруг блока assign стоит @error_reporting(0) …
	*     @error_reporting(7). Ошибки PHP/SQL на время сборки тегов
	*     подавлены. Если в окружении нет какой-то функции (phpversion,
	*     zend_version, php_sapi_name, php_uname) — вместо падения
	*     подставляется $L['adm_help_config'] (см. логику assign выше).
	*   • ADMIN_INFOS_CACHEDRIVERS пуст, если $cot_cache_drivers не
	*     задан или не массив. Никаких подстановок по умолчанию нет.
	*   • cot_generate_infotags() выполняет SHOW TABLES +
	*     SHOW TABLE STATUS по каждой таблице. Значение
	*     ADMIN_INFOS_DB_TOTAL_ROWS — оценка MySQL/MariaDB
	*     (столбец Rows), не точный COUNT(*); для InnoDB может
	*     отличаться от фактического.
	*   • ADMIN_INFOS_TOTALPLUGINS — уникальные pl_code. Это НЕ
	*     количество «установленных плагинов» в смысле расширений:
	*     одно расширение может давать несколько записей в $db_plugins
	*     (по одной на каждый хук), но pl_code у них одинаковый.
	*     Число уникальных pl_code — это число разных расширений,
	*     зарегистрировавших хотя бы один хук.
	*   • ADMIN_INFOS_TOTALHOOKS — COUNT(*) из $db_plugins, то есть
	*     именно количество зарегистрированных хуков (записей).
	*   • Времена: #1, #3, #4 формируются на основе
	*     date_default_timezone_set('UTC') из system/common.php,
	*     поэтому без применения смещения пользователя (#1 и #3)
	*     они фактически совпадают по значению и равны UTC; #4
	*     применяет личный часовой пояс. #2 (gmdate) по определению
	*     возвращает GMT. Настройка php.ini date.timezone на эти
	*     значения не влияет — ядро Cotonti явно ставит UTC
	*     при загрузке.
	*
	* Хуки (в system/admin/admin.infos.php):
	*   admin.infos.first            — после создания $t, до assign
	*                                  тегов; можно дополнить/переопределить
	*                                  $t или глобальные переменные;
	*   admin.infos.tags             — после всех assign, до
	*                                  $t->parse('MAIN'); позволяет
	*                                  добавить собственные теги.
	*
	* Отличие от других шаблонов cotcp:
	*   В admin.infos.tpl НЕТ блока отладки cot_debug_tpl_url
	*   и нет обращения к PHP.cfg.debug_mode / PHP.usr.isadmin.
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
<div class="py-4">
    <div class="min-height-50vh d-flex flex-column px-2 px-md-3 py-4">
        <div class="row">
            <div class="col-12">
                <h2>{PHP.L.adm_core_info}:</h2>
                <div class="list-group mb-3">
                    <div class="list-group-item list-group-item-dark">
                        <div class="row align-items-center fw-bold">
                            <div class="col-12 col-md-6">{PHP.L.Parameter}</div>
                            <div class="col-12 col-md-6">{PHP.L.Value}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.Version}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_VERSION}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.Database}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_DB_VERSION}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.home_db_rows}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_DB_TOTAL_ROWS}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.home_db_indexsize}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_DB_INDEXSIZE}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.home_db_datassize}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_DB_DATASSIZE}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.home_db_totalsize}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_DB_TOTALSIZE}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.Plugins}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_TOTALPLUGINS}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.Hooks}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_TOTALHOOKS}</div>
                        </div>
                    </div>
                </div>

                <h2>{PHP.L.adm_server_info}:</h2>
                <div class="list-group mb-3">
                    <div class="list-group-item list-group-item-dark">
                        <div class="row align-items-center fw-bold">
                            <div class="col-12 col-md-6">{PHP.L.Parameter}</div>
                            <div class="col-12 col-md-6">{PHP.L.Value}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_phpver}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_PHPVER}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_zendver}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_ZENDVER}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_interface}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_INTERFACE}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_cachedrivers}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_CACHEDRIVERS}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_os}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_OS}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_time1}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_DATE}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_time2}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_GMDATE} GMT</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_time3}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_GMTTIME}</div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">{PHP.L.adm_time4}</div>
                            <div class="col-12 col-md-6">{ADMIN_INFOS_USRTIME} {ADMIN_INFOS_TIMETEXT}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="alert alert-info" role="alert">
  admin.infos.tpl
</div>
<!-- END: MAIN -->