<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.other.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.other.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.other.php
	* Назначение:
	*   Шаблон раздела «Прочее» админ-панели Cotonti. Работает в двух
	*   режимах (разделение делает admin.other.php по параметру p):
	*
	*     1. p пуст (DEFAULT) — этот шаблон ОТРИСОВЫВАЕТСЯ. Показывает
	*        «пульт» админ-инструментов:
	*          • блок Core — 6 стандартных инструментов ядра со
	*            ссылками и описаниями;
	*          • две секции SECTION — «Modules» и «Plugins», в каждой
	*            список расширений, у которых есть собственная
	*            админ-страница, полученная через
	*            ExtensionsService::getAdminPageUrl().
	*          • в конце — статический маркер шаблона.
	*
	*     2. p задан (расширение) — этот шаблон НЕ ОТРИСОВЫВАЕТСЯ.
	*        Router::routeAdminOther($p) обслуживает ТОЛЬКО плагины
	*        (ExtensionsDictionary::TYPE_PLUGIN) через хук «tools».
	*        Отрендеренный HTML плагина уходит в admin.tpl через
	*        $adminMain → {ADMIN_MAIN}. Шаблон admin.other.tpl при этом
	*        создаётся ($t = new XTemplate(…)), но $t->parse('MAIN') /
	*        $t->text('MAIN') для него не вызываются, поэтому в
	*        итоговом выводе на этой странице его нет.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/other
	*   ПРИМЕР https://abuyfile.com/ru/admin/other?p=ipsearch
	*
	* Основные параметры URL:
	*   m=other               — раздел «Прочее»;
	*   p=<код плагина>       — переход в админ-инструмент конкретного
	*                           ПЛАГИНА (хук tools). Только плагины,
	*                           не модули.
	*
	* Основные теги шаблона:
	*
	*   ===== Блок Core (всегда в DEFAULT) =====
	*   Шесть статических блоков — каждая строка это <figure>{иконка}
	*   + <a href="URL"> + {L.name} + {L.name_desc}. Иконки —
	*   ресурсы ядра через {PHP.R.*}, содержимое в этом шаблоне
	*   не формируется. URL — теги, assign из PHP.
	*
	*     ADMIN_OTHER_URL_CACHE        — URL внутреннего кэша
	*                                    (m=cache);
	*                                    иконка {PHP.R.admin_icon_core},
	*                                    подпись {PHP.L.adm_internalcache},
	*                                    описание {PHP.L.adm_internalcache_desc};
	*     ADMIN_OTHER_URL_DISKCACHE    — URL дискового кэша
	*                                    (m=cache&s=disk);
	*                                    иконка {PHP.R.admin_icon_core},
	*                                    подпись {PHP.L.adm_diskcache},
	*                                    описание {PHP.L.adm_diskcache_desc};
	*     ADMIN_OTHER_URL_EXFLDS       — URL экстраполей
	*                                    (m=extrafields);
	*                                    иконка {PHP.R.admin_icon_core},
	*                                    подпись {PHP.L.adm_extrafields},
	*                                    описание {PHP.L.adm_extrafields_desc};
	*     ADMIN_OTHER_URL_LOG          — URL логов
	*                                    (m=log);
	*                                    иконка {PHP.R.icon_cfg_info},
	*                                    подпись {PHP.L.adm_log},
	*                                    описание {PHP.L.adm_log_desc};
	*     ADMIN_OTHER_URL_INFOS        — URL «Информация»
	*                                    (m=infos);
	*                                    иконка {PHP.R.icon_cfg_info},
	*                                    подпись {PHP.L.adm_infos},
	*                                    описание {PHP.L.adm_infos_desc};
	*     ADMIN_OTHER_URL_PHPINFO      — URL PHP-информации
	*                                    (m=phpinfo);
	*                                    иконка {PHP.R.icon_cfg_phpinfo},
	*                                    подпись {PHP.L.adm_phpinfo},
	*                                    описание {PHP.L.adm_phpinfo_desc}.
	*
	*   Ассigned, но в этом шаблоне НЕ используется:
	*     ADMIN_OTHER_URL_STRUCTURE    — URL структуры (m=structure).
	*                                    Присваивается в admin.other.php
	*                                    рядом с остальными URL, но в
	*                                    cotcp/admin.other.tpl тег
	*                                    {ADMIN_OTHER_URL_STRUCTURE}
	*                                    отсутствует. Ссылка на
	*                                    «Структуру» на этой странице
	*                                    не выводится.
	*
	*   ===== Секции SECTION (Modules / Plugins) =====
	*   PHP в DEFAULT-ветке делает два прохода по типу:
	*     foreach ([TYPE_MODULE, TYPE_PLUGIN] as $type) { … }
	*   На каждом проходе:
	*     • $list = getModulesList() | getPluginsList();
	*     • если $list не пуст — usort() по $a['code'] (алфавитный
	*       порядок по коду);
	*     • для каждой записи $extension['code'] вызывает
	*       ExtensionsService::getAdminPageUrl($code, $type). Если
	*       URL пуст (расширение не активно, или нет ни хука
	*       admin, ни хука tools, ни default-контроллера) — запись
	*       ПРОПУСКАЕТСЯ (continue), строка не выводится;
	*     • для остальных присваиваются теги и парсится
	*       MAIN.SECTION.ROW;
	*     • если $list пуст — парсится MAIN.SECTION.EMPTY
	*       (в шаблоне — {PHP.L.adm_listisempty});
	*     • после цикла присваивается {ADMIN_OTHER_SECTION} = Modules
	*       или Plugins, парсится MAIN.SECTION.
	*
	*     ADMIN_OTHER_SECTION          — заголовок секции:
	*                                    {PHP.L.Modules} или
	*                                    {PHP.L.Plugins};
	*     ADMIN_OTHER_EXT_URL          — URL админ-страницы расширения
	*                                    (из getAdminPageUrl; для
	*                                    модуля — m=<код>, для плагина
	*                                    с хуком tools — m=other&p=<код>,
	*                                    либо default-контроллер →
	*                                    m=<код>);
	*     ADMIN_OTHER_EXT_ICON         — HTML-иконка расширения
	*                                    (cot_get_extensionparams);
	*     ADMIN_OTHER_EXT_NAME         — название расширения;
	*     ADMIN_OTHER_EXT_DESC         — описание расширения из
	*                                    setup-файла; обёрнуто в IF в
	*                                    шаблоне, поэтому пустое
	*                                    описание не выводит <p>.
	*
	*   ===== Маркер шаблона =====
	*   В конце MAIN выводится статический блок:
	*       <div class="alert alert-info" role="alert">admin.other.tpl</div>
	*   Это литеральная строка (имя шаблона), не assign из PHP —
	*   аналогично admin.infos.tpl, admin.rights.tpl,
	*   admin.rightsbyitem.tpl.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.other.php и Router.php):
	*
	*   • Права доступа:
	*       — DEFAULT (p пуст): cot_auth('admin', 'a') →
	*         cot_block(auth_read). Достаточно права чтения админки;
	*       — p задан: cot_auth('plug', $p) →
	*         cot_block(isadmin). Требуется isadmin ПО КОНКРЕТНОМУ
	*         плагину.
	*
	*   • Расширения в списке:
	*       — модули проверяются на наличие хука admin
	*         (processAdminExtensionIncludeFiles с hook=admin)
	*         или default-контроллера админки;
	*       — плагины — на наличие хука tools или хука admin или
	*         default-контроллера админки (см. getAdminPageUrl());
	*       — также требуется isActive() (расширение установлено
	*         и активно);
	*       — хук extensionService.getAdminUrl может принудительно
	*         вернуть null (исключить расширение из списка) или
	*         строку-URL.
	*
	*   • Для параметра p — Router::routeAdminOther($p):
	*       — принимает ТОЛЬКО плагины (ExtensionsDictionary::TYPE_PLUGIN);
	*         модули через p не маршрутизируются;
	*       — принимает ТОЛЬКО хук tools
	*         (processAdminExtensionIncludeFiles(…, 'tools'));
	*       — если для p нет подходящих include-файлов —
	*         NotFoundHttpException (страница 404).
	*
	*   • cot_display_messages($t) в admin.other.php НЕ вызывается,
	*     FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"
	*     в этом шаблоне ОТСУТСТВУЕТ. То есть системные сообщения,
	*     накопленные в этой сессии, на странице DEFAULT не выводятся.
	*
	*   • Тег {ADMIN_OTHER_URL_STRUCTURE} присваивается в PHP, но
	*     в этом шаблоне не используется — ссылка на «Структуру»
	*     на странице отсутствует.
	*
	*   • Блок отладки (cot_debug_tpl_url / cot_tpl_url) в этом
	*     шаблоне ОТСУТСТВУЕТ (в отличие от многих других шаблонов
	*     cotcp). При debug_mode путь к tpl на этой странице не
	*     выводится.
	*
	*   • Теги {PHP.R.admin_icon_core}, {PHP.R.icon_cfg_info},
	*     {PHP.R.icon_cfg_phpinfo} — стандартные ресурсы ядра,
	*     выводятся как есть. Значения (какой HTML/изображение)
	*     определяются resources ядра, не этим шаблоном.
	*
	*   • При p != '' все assign из DEFAULT-ветки (URL_CACHE,
	*     URL_DISKCACHE, URL_EXFLDS, URL_LOG, URL_INFOS, URL_PHPINFO,
	*     SECTION и т.д.) НЕ выполняются, шаблон не парсится, тело
	*     страницы приходит из include-файлов плагина или
	*     default-контроллера — то есть из плагина p.
	*
	* Хуки (в system/admin/admin.other.php):
	*   admin.other.first            — выполняется ВСЕГДА, до ветвления
	*                                  (до Router::routeAdminOther() и
	*                                  до сборки DEFAULT-списка);
	*   admin.other.tags             — выполняется ТОЛЬКО в ветке
	*                                  DEFAULT (при p = ''), после всех
	*                                  assign URL, SECTION и до
	*                                  $t->parse('MAIN').
	*
	* Связанные механизмы ядра (по коду ExtensionsService / Router):
	*   • Router::routeAdminOther() — маршрутизация p:
	*       — принимает только плагин;
	*       — принимает только хук tools;
	*       — при отсутствии include-файлов — 404.
	*   • ExtensionsService::getAdminPageUrl() — определение URL
	*     для секций SECTION:
	*       — «admin» hook → cot_url('admin', ['m' => $code]);
	*       — «tools» hook (для плагинов) → cot_url('admin',
	*         ['m' => 'other', 'p' => $code]);
	*       — default-контроллер админки → cot_url('admin',
	*         ['m' => $code]);
	*       — иначе null (запись не попадает в список);
	*       — учитывает активность расширения через isActive().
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
                <h2>{PHP.L.Core}</h2>
                <div class="list-group mb-3">
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{PHP.R.admin_icon_core}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_URL_CACHE}" class="h5">{PHP.L.adm_internalcache}</a>
                                    <p>{PHP.L.adm_internalcache_desc}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{PHP.R.admin_icon_core}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_URL_DISKCACHE}" class="h5">{PHP.L.adm_diskcache}</a>
                                    <p>{PHP.L.adm_diskcache_desc}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{PHP.R.admin_icon_core}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_URL_EXFLDS}" class="h5">{PHP.L.adm_extrafields}</a>
                                    <p>{PHP.L.adm_extrafields_desc}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{PHP.R.icon_cfg_info}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_URL_LOG}" class="h5">{PHP.L.adm_log}</a>
                                    <p>{PHP.L.adm_log_desc}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{PHP.R.icon_cfg_info}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_URL_INFOS}" class="h5">{PHP.L.adm_infos}</a>
                                    <p>{PHP.L.adm_infos_desc}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{PHP.R.icon_cfg_phpinfo}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_URL_PHPINFO}" class="h5">{PHP.L.adm_phpinfo}</a>
                                    <p>{PHP.L.adm_phpinfo_desc}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BEGIN: SECTION -->
<div class="py-4">
    <div class="min-height-50vh d-flex flex-column px-2 px-md-3 py-4">
        <div class="row">
            <div class="col-12">
                <h2>{ADMIN_OTHER_SECTION}</h2>
                <div class="list-group mb-3">
                    <!-- BEGIN: ROW -->
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12 d-flex align-items-center">
                                <figure class="me-2">{ADMIN_OTHER_EXT_ICON}</figure>
                                <div>
                                    <a href="{ADMIN_OTHER_EXT_URL}" class="h6">{ADMIN_OTHER_EXT_NAME}</a>
                                    <!-- IF {ADMIN_OTHER_EXT_DESC} -->
                                    <p>{ADMIN_OTHER_EXT_DESC}</p>
                                    <!-- ENDIF -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: ROW -->
                    <!-- BEGIN: EMPTY -->
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-12">{PHP.L.adm_listisempty}</div>
                        </div>
                    </div>
                    <!-- END: EMPTY -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: SECTION -->
<div class="alert alert-info" role="alert">
  admin.other.tpl
</div>
<!-- END: MAIN -->