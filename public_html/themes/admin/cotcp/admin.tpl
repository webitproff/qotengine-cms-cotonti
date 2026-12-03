<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.main.php
	* Назначение:
	*   Основной шаблон всех страниц админ-панели Cotonti. Оборачивает
	*   содержимое любого контроллера админки (admin.main.php — единая
	*   точка входа через Router::routeAdmin()). Отвечает за:
	*     • вывод верхней отладочной панели (только при $cfg['debug_mode']);
	*     • обёртку контента в контейнер #ajaxBlock — при AJAX-навигации
	*       (COT_AJAX) ядро возвращает только содержимое этого контейнера;
	*     • вывод хлебных крошек из {ADMIN_BREADCRUMBS};
	*     • вывод тела страницы из {ADMIN_MAIN};
	*     • вывод блока контекстной справки при непустом {ADMIN_HELP},
	*       с маркером id="cotcp-help-block" — по этому id тема cotcp
	*       (файл cotcp.ru.lang.php / cotcp.en.lang.php) проверяет,
	*       что блок справки уже отрисован, и не дублирует его.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin
	*   ПРИМЕР https://abuyfile.com/ru/admin/config?n=edit&o=core&p=security
	*   ПРИМЕР https://abuyfile.com/ru/admin/extensions?a=details&mod=page
	*
	* Основные параметры URL (обрабатываются роутером admin.main.php):
	*   m=<код>              — модуль/плагин/раздел админки;
	*   n=<режим>            — подраздел (например edit, add, hooks);
	*   a=<действие>         — действие (например update, delete, purge);
	*   o=<владелец>         — для конфигурации: core | module | plug;
	*   p=<код>              — для конфигурации: раздел или расширение;
	*   s=<подраздел>        — например disk для m=cache;
	*   d=<страница>         — пагинация (для конкретных страниц).
	*   Сам admin.tpl эти параметры не читает — они попадают в него
	*   только через {ADMIN_MAIN}, {ADMIN_TITLE}, {ADMIN_HELP},
	*   {ADMIN_BREADCRUMBS}, которые собирает контроллер раздела.
	*
	* Основные теги шаблона:
	*
	*   ===== Отладочная панель (только при $cfg['debug_mode']) =====
	*   Блок <div class="border-bottom …"> с <nav class="d-none d-lg-block">
	*   выводится только если PHP.cfg.debug_mode = true. Внутри —
	*   список <li><code title="…">…</code></li>, по одному на каждый
	*   непустой GET-параметр страницы:
	*     {PHP.env.ext}        — текущее расширение (ext);
	*     {PHP.env.location}   — локация заголовка/подшаблонов;
	*     {PHP.e}              — расширение (GET e);
	*     {PHP.o}              — владелец конфигурации (GET o);
	*     {PHP.p}              — код раздела/расширения (GET p);
	*     {PHP.m}              — модуль (GET m);
	*     {PHP.n}              — подраздел (GET n);
	*     {PHP.s}              — подраздел второго уровня (GET s);
	*     {PHP.a}              — действие (GET a).
	*   Каждый элемент обёрнут в IF: если параметр пуст — пункт
	*   не выводится. Подпись title — код самого тега в фигурных
	*   скобках (HTML-сущности &#123; и &#125;).
	*
	*   ===== Контейнер #ajaxBlock =====
	*     <div id="ajaxBlock">…</div> — обёртка всего содержимого
	*     страницы, кроме отладочной панели. Именно её подменяет
	*     JS-навигация Cotonti (ссылки class="ajax"), запрашивая
	*     страницу с флагом COT_AJAX. См. поведение admin.main.php
	*     ниже: при COT_AJAX ядро отдаёт только $t->out('MAIN.BODY'),
	*     без MAIN — то есть без отладочной панели и без обёрток
	*     <main>.
	*
	*   ===== BEGIN: BODY (внутренний блок) =====
	*   Всегда парсится — и в обычном, и в AJAX-режиме. Содержимое:
	*     ADMIN_BREADCRUMBS    — HTML хлебных крошек,
	*                            cot_breadcrumbs($adminPath, false).
	*                            $adminPath формируют контроллеры
	*                            разделов через $adminPath[] = […];
	*     ADMIN_MAIN           — HTML тела текущей страницы,
	*                            формируется контроллером раздела
	*                            ($adminMain = $t->text('MAIN') и т.п.).
	*
	*   ===== Блок справки (IF {ADMIN_HELP}) =====
	*   Выводится только если {ADMIN_HELP} непустой. Источник —
	*   $adminHelp, который присваивает контроллер раздела.
	*   Типичные значения по контроллерам ядра:
	*     admin.config.php           — $adminHelp = '' (не задаётся,
	*                                   справку подставляет тема cotcp
	*                                   через lang-файл);
	*     admin.extensions.php       — $adminHelp = '' (аналогично);
	*     admin.structure.php        — $adminHelp = $L['adm_help_structure'],
	*                                   если до этого не был задан;
	*     admin.users.php            — $adminHelp = '' (не задаётся);
	*     admin.infos.php            — $adminHelp = $L['adm_help_versions'];
	*     admin.log.php              — $adminHelp = $L['adm_log_desc'];
	*     admin.rights.php           — $adminHelp = $t->text('RIGHTS_HELP');
	*     admin.extrafields.php      — $adminHelp = $L['adm_help_info'] либо
	*                                   $extra_whitelist[$n]['help'].
	*
	*   Внутри блока:
	*     {PHP.L.cotcp_help_initial_information} — заголовок
	*                                 «Справочная исходная информация»
	*                                 (ключ cotcp lang, темы);
	*     {ADMIN_HELP}              — HTML текста справки, как есть
	*                                 (без экранирования — доверенный
	*                                 HTML из lang-файлов или шаблонов).
	*
	*   Обёртка блока имеет id="cotcp-help-block". Этот id — маркер
	*   для темы cotcp: в cotcp.ru.lang.php / cotcp.en.lang.php есть
	*   callback, который вставляет свой блок справки через ob_start,
	*   если id="cotcp-help-block" в HTML ещё нет. Если контроллер
	*   уже задал $adminHelp и шаблон его отрисовал — callback
	*   тему не сработает (защита от дубля).
	*
	*   ===== Асsign-нутые, но не используемые в этом шаблоне =====
	*   admin.main.php делает $t->assign('ADMIN_TITLE', $adminTitle),
	*   но admin.tpl этот тег НЕ выводит. Заголовок страницы
	*   формируется в admin.main.php через Cot::$out['subtitle']
	*   и выводится в <title> через header.php — до отрисовки
	*   admin.tpl.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.main.php):
	*   • Доступ: cot_auth('admin', 'any') → cot_block(auth_read).
	*     Значения $usr['auth_read'], $usr['auth_write'],
	*     $usr['isadmin'] переопределяются по расширению — если
	*     роутер определил extensionCode, для него проверяется
	*     cot_auth($extensionCode, 'any') → cot_block(isadmin).
	*   • В начале admin.main.php сбрасываются в пустую строку:
	*     $adminTitle, $adminHelp, $adminMain. Всё, что присвоено
	*     этим переменным до admin.main.php, — стирается (кроме
	*     случая legacyMode, где проверяются $adminhelp,
	*     $adminmain, $adminpath в нижнем регистре).
	*   • Хуки, срабатывающие до маршрутизации:
	*       admin.main      — до Router::routeAdmin();
	*       admin.tags      — после всех assign и до $t->parse('MAIN.BODY').
	*   • Порядок вывода:
	*       1. Router::routeAdmin() определяет контроллер или
	*          список includeFiles;
	*       2. includeFiles подключаются, ИЛИ controller->runAction()
	*          возвращает HTML в $adminMain;
	*       3. при пустом $adminTitle в режиме расширения он берётся
	*          из ExtensionsHelper::getTitle();
	*       4. при пустом/коротком $adminPath добавляются стандартные
	*          уровни breadcrumb (Extensions → карточка → Administration);
	*       5. Cot::$out['head'] .= Cot::$R['code_noindex'] —
	*          все страницы админки помечаются noindex;
	*       6. Cot::$out['subtitle'] = '{ADMIN}' или
	*          '{SUBTITLE} - {ADMIN}' — в заголовок <title>;
	*       7. подключается header.php, создаётся $t;
	*       8. assign: ADMIN_BREADCRUMBS, ADMIN_TITLE, ADMIN_MAIN,
	*          ADMIN_HELP;
	*       9. хук admin.tags;
	*      10. $t->parse('MAIN.BODY');
	*      11. if (!COT_AJAX): $t->parse('MAIN'); $t->out('MAIN');
	*          else: $t->out('MAIN.BODY') — только содержимое
	*          #ajaxBlock, без обёртки MAIN и без отладочной панели;
	*      12. подключается footer.php.
	*   • Значит, при AJAX-навигации (COT_AJAX = true) отладочная
	*     панель, объявленная в MAIN до BODY, не выводится вообще.
	*     #ajaxBlock остаётся единственной обёрткой AJAX-ответа.
	*   • {ADMIN_BREADCRUMBS} формируются вызовом
	*     cot_breadcrumbs($adminPath, false) — второй аргумент false
	*     отключает отрисовку ссылки «Главная» в начале цепочки
	*     (в крошках админки «Главная» не показывается по умолчанию).
	*   • Никаких форм, действий или ссылок в admin.tpl нет. Все
	*     кнопки, action-URL и submit-кнопки приходят из конкретных
	*     контроллеров через {ADMIN_MAIN}. Этот шаблон только обёртка.
	*
	* Хуки (в system/admin/admin.main.php):
	*   admin.main           — после сброса $adminTitle/$adminHelp/$adminMain
	*                          в '' и до Router::routeAdmin(); позволяет
	*                          подменить эти значения до маршрутизации;
	*   admin.tags           — после всех assign (breadcrumbs, title, main,
	*                          help) и до $t->parse('MAIN.BODY');
	*                          позволяет добавить/переопределить теги
	*                          или подменить сам $t.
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
<!-- IF {PHP.cfg.debug_mode} -->
<div class="border-bottom border-secondary py-3 px-3" style="background: var(--header-bg);">
	<nav class="d-none d-lg-block">
		<ul class="nav">
			<!-- IF {PHP.env.ext} --><li class="nav-item"><code title="&#123;PHP.env.ext&#125;">{PHP.env.ext}</code></li><!-- ENDIF --> 
			<!-- IF {PHP.env.location} --><li class="nav-item"><code title="&#123;PHP.env.location&#125;">{PHP.env.location}</code></li><!-- ENDIF -->
			<!-- IF {PHP.e} --><li class="nav-item"><code title="&#123;PHP.e&#125;">{PHP.e}</code></li><!-- ENDIF -->
			<!-- IF {PHP.o} --><li class="nav-item"><code title="&#123;PHP.o&#125;">{PHP.o}</code></li><!-- ENDIF --> 
			<!-- IF {PHP.p} --><li class="nav-item"><code title="&#123;PHP.p&#125;">{PHP.p}</code></li><!-- ENDIF -->
			<!-- IF {PHP.m} --><li class="nav-item"><code title="&#123;PHP.m&#125;">{PHP.m}</code></li><!-- ENDIF --> 
			<!-- IF {PHP.n} --><li class="nav-item"><code title="&#123;PHP.n&#125;">{PHP.n}</code></li><!-- ENDIF -->
			<!-- IF {PHP.s} --><li class="nav-item"><code title="&#123;PHP.s&#125;">{PHP.s}</code></li><!-- ENDIF --> 
			<!-- IF {PHP.a} --><li class="nav-item"><code title="&#123;PHP.a&#125;">{PHP.a}</code></li><!-- ENDIF --> 
		</ul>
	</nav>
</div>
<!-- ENDIF -->
<div id="ajaxBlock">
	<!-- BEGIN: BODY -->
	<div class="border-bottom border-secondary py-3 px-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				{ADMIN_BREADCRUMBS}
			</ol>
		</nav>
	</div>
	<!-- IF !{PHP|cot_plugin_active('cotcp')} -->
	
	<a class="mega-menu-item"
	href="{PHP|cot_url('admin', 'm=extensions&a=details&pl=cotcp')}"
	title="{PHP.L.cotcp_sect_pl_plugin_boxed_not_installed_hint}">
		<span class="mega-menu-icon"><i class="fa-solid fa-wrench"></i></span>
		<span class="mega-menu-text">
			<strong>{PHP.L.cotcp_sect_pl_cotcp_title}</strong>
			<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
		</span>
	</a>
	<!-- ENDIF -->
	<div class="container-fluid px-3 px-xxl-5 py-5 mb-5">
		<!-- тело страниц -->
		{ADMIN_MAIN}
	</div>	
	
	<!-- IF {ADMIN_HELP} -->
	<div class="container-fluid px-3 pb-5">
		<div class="alert alert-primary" role="alert" id="cotcp-help-block">  
			<div class="px-2 pb-2">
				<h3 class="mb-2">
					<i class="fa-solid fa-circle-info fa-xl"></i> 
					{PHP.L.cotcp_help_initial_information} 
				</h3>
				<p class="mb-0">{ADMIN_HELP}</p>
			</div>
		</div>
	</div>
	<!-- ENDIF -->
	
	<!-- END: BODY -->
</div>
<!-- END: MAIN -->