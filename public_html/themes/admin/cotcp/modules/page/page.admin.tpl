<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ page.admin.tpl
	* Base path to the file: _ _ _ _ themes/admin/{admintheme}/modules/page/page.admin.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ modules/page/page.admin.php
	*                      plugins/pagextools/pagextools.page.admin.first.php
	*                      plugins/pagextools/pagextools.page.admin.tags.php
	*                      plugins/pagextools/inc/pagextools.functions.php
	* Назначение:
	*   Шаблон административного раздела модуля Pages (страницы, статьи,
	*   новости). Управляет публикациями: показывает список с поиском,
	*   фильтром по статусу и категории, сортировкой, пагинацией.
	*   Позволяет выполнять массовые операции (утвердить / удалить
	*   выбранные) и индивидуальные действия (утвердить, снять с
	*   публикации, удалить, открыть на сайте, редактировать).
	*   Содержит ссылки на настройки модуля, структуру категорий,
	*   extrafields и добавление новой страницы. Шаблон рассчитан
	*   на совместную работу с плагином pagextools, который добавляет
	*   поиск по тексту и фильтр по категории через GET-параметры
	*   sq и c, а также теги {SEARCH_*}, {CATTITLE}, {PHP.L.pagextools_*}.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/page
	*   ПРИМЕР https://abuyfile.com/ru/admin/page?filter=validated
	*   ПРИМЕР https://abuyfile.com/ru/admin/page?filter=valqueue&sorttype=title&sortway=asc
	*   ПРИМЕР https://abuyfile.com/ru/admin/page?c=news&sq=обновление
	*
	* Основные параметры URL:
	*   m=page                — раздел администрирования модуля Pages;
	*   filter=<статус>       — all | valqueue | validated | drafts | expired.
	*                           По умолчанию в контроллере — valqueue, но
	*                           плагин pagextools переопределяет его на
	*                           'all', если параметр не передан в запросе
	*                           (см. pagextools.page.admin.first.php);
	*   sorttype=<поле>       — поле сортировки без префикса page_:
	*                           id, title, date, updated, cat и т.п.;
	*   sortway=asc|desc      — направление сортировки;
	*   d=<смещение>          — страница пагинации;
	*   sq=<запрос>           — поисковый запрос по page_title и page_text
	*                           (плагин pagextools, GET);
	*   c=<код_категории>     — фильтр по категории
	*                           (плагин pagextools, GET);
	*   back=<base64>         — закодированный URL возврата после действий;
	*   a=validate&id=<id>    — утвердить страницу (GET + CSRF x);
	*   a=unvalidate&id=<id>  — снять с публикации (GET + CSRF x);
	*   a=delete&id=<id>      — удалить страницу (GET + CSRF x);
	*   a=update_checked      — массовая операция (POST):
	*                             paction=validate  → утвердить выбранные;
	*                             paction=delete    → удалить выбранные;
	*                             s[<id>]=1         → массив отмеченных ID.
	*
	* Основные теги шаблона:
	*
	*   ===== Верхняя панель ссылок =====
	*     ADMIN_PAGE_URL_CONFIG      — URL настроек модуля
	*                                  (m=config&n=edit&o=module&p=page);
	*     ADMIN_PAGE_URL_STRUCTURE   — URL управления структурой категорий
	*                                  (m=structure&n=page);
	*     ADMIN_PAGE_URL_EXTRAFIELDS — URL extrafields модуля
	*                                  (m=extrafields&n=<db_pages>);
	*     ADMIN_PAGE_URL_ADD         — URL добавления новой страницы
	*                                  (page?m=add), открывается в новой вкладке.
	*
	*   ===== Блок предупреждений =====
	*     <открывающая фигурная скобка>
	*     	FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"
	*     	<закрывающая фигурная>
	*     — ОБЯЗАТЕЛЬНАЯ директива. Без неё cot_display_messages($t)
	*       из page.admin.php не найдёт блоки ERROR / WARNING / DONE
	*       и молча ничего не выведет — пользователь не увидит ни
	*       ошибок, ни подтверждений действий.
	*
	*   ===== Заголовок категории (плагин pagextools) =====
	*     CATTITLE — заголовок выбранной категории (из ?c=),
	*                уже HTML-экранированный. Выводится только
	*                если ?c= задан и категория существует в
	*                Cot::$structure['page']. Пустой иначе.
	*                Перевод берётся из i18n, если активен.
	*
	*   ===== Форма поиска и фильтра =====
	*   Отправляется GET, action = SEARCH_ACTION_URL
	*     SEARCH_ACTION_URL          — URL формы поиска
	*                                  (cot_url('admin', 'm=page', '', true));
	*     SEARCH_SQ                  — input name="sq" с текущим
	*                                  значением из ?sq=;
	*     SEARCH_CAT_SELECT2         — <select> категорий с текущим
	*                                  выбором из ?c= (selected);
	*     SEARCH_CAT_SELECT2_CAT_EMPTY — <select> категорий без
	*                                  выбранного значения (пустой «---»);
	*     SEARCH_CAT                 — fallback без Select2 (обычный
	*                                  <select> через cot_selectbox);
	*     ADMIN_PAGE_FILTER          — selectbox статуса
	*                                  (cot_selectbox, name="filter");
	*     ADMIN_PAGE_ORDER           — selectbox поля сортировки
	*                                  (name="sorttype");
	*     ADMIN_PAGE_WAY             — selectbox направления
	*                                  (name="sortway");
	*     TOTAL_ENTRIES              — общее число записей по фильтру
	*                                  (из cot_generatePaginationTags);
	*                                  в шаблоне используется как IF-условие
	*                                  «есть ли строки».
	*   Скрытое поле m=page добавляется только если плагин
	*   urleditor не активен ИЛИ его preset != 'handy'.
	*   Кнопка «Сброс» ведёт на cot_url('admin', 'm=page') —
	*   полностью сбрасывает GET-фильтры.
	*
	*   ===== Массовые операции =====
	*   Форма отправляется POST, action = ADMIN_PAGE_FORM_URL
	*     ADMIN_PAGE_FORM_URL        — URL формы
	*                                  (m=page&a=update_checked&d=…);
	*     ADMIN_PAGE_TOTALDBPAGES    — всего страниц в БД
	*                                  (Cot::$db->countRows($db_pages));
	*     ADMIN_PAGE_ON_PAGE         — выведено на текущей странице.
	*
	*   ===== Строка страницы (BEGIN: PAGE_ROW) =====
	*   Теги из cot_generate_pagetags($row, 'ADMIN_PAGE_', 200):
	*     ADMIN_PAGE_ID              — page_id;
	*     ADMIN_PAGE_TITLE           — page_title;
	*     ADMIN_PAGE_DESCRIPTION     — page_desc;
	*     ADMIN_PAGE_UPDATED         — page_updated (дата);
	*     ADMIN_PAGE_TEXT            — page_text, обрезанный до 200;
	*     ADMIN_PAGE_LOCAL_STATUS    — локализованный статус
	*                                  (published / pending / draft);
	*     ADMIN_PAGE_STATE           — числовое значение page_state.
	*   Дополнительные теги из page.admin.php:
	*     ADMIN_PAGE_ID_URL          — публичный URL страницы
	*                                  (page?c=…&id=…);
	*     ADMIN_PAGE_OWNER           — ссылка на профиль владельца
	*                                  (cot_build_user);
	*     ADMIN_PAGE_FILE_BOOL       — 1 если у страницы есть файл, иначе 0;
	*     ADMIN_PAGE_URL_FOR_VALIDATED — URL «Утвердить» с подтверждением
	*                                  (cot_confirm_url → страница 920);
	*     ADMIN_PAGE_URL_FOR_UNVALIDATE — URL «Снять с публикации»
	*                                  с подтверждением;
	*     ADMIN_PAGE_URL_FOR_DELETED — URL «Удалить» с подтверждением;
	*     ADMIN_PAGE_URL_FOR_EDIT    — URL редактирования (page?m=edit&id=…);
	*     ADMIN_PAGE_ODDEVEN         — odd/even класс (в шаблоне не выводится);
	*     ADMIN_PAGE_CAT_COUNT       — сумма structure_count всех
	*                                  подкатегорий текущей категории.
	*   Теги владельца из cot_generate_usertags($row['page_ownerid'],
	*   'ADMIN_PAGE_OWNER_'):
	*     ADMIN_PAGE_OWNER_*         — все стандартные user-теги с префиксом,
	*                                  в шаблоне не выводятся, доступны плагинам.
	*   Служебные переменные PHP.*:
	*     PHP.row.page_state         — значение page_state текущей строки.
	*                                  В шаблоне используется в IF для
	*                                  показа кнопки «Утвердить» только
	*                                  для страниц в состоянии 1 (pending);
	*     PHP.ii                     — номер итерации (используется в id
	*                                  атрибутах mor_*);
	*     PHP.filter                 — текущий фильтр (для IF вокруг
	*                                  кнопки массового утверждения);
	*     PHP|cot_plugin_active('urleditor') — флаг плагина urleditor;
	*     PHP.cfg.plugin.urleditor.preset    — preset urleditor.
	*
	*   ===== Пагинация (из cot_generatePaginationTags) =====
	*     PAGINATION                 — блок номеров страниц;
	*     PREVIOUS_PAGE              — ссылка «назад»;
	*     NEXT_PAGE                  — ссылка «вперёд»;
	*     CURRENT_PAGE               — текущая страница (номер);
	*     TOTAL_ENTRIES              — всего записей по фильтру;
	*     ENTRIES_ON_CURRENT_PAGE    — записей на текущей странице;
	*     ENTRIES_PER_PAGE           — на страницу (по конфигу);
	*     TOTAL_PAGES                — всего страниц;
	*     FIRST_PAGE, LAST_PAGE      — всегда пустые (assigned '').
	*
	*   ===== JS-поведение в этом шаблоне =====
	*     .mor_info_on_off           — клик раскрывает/сворачивает
	*                                  вложенный .moreinfo через
	*                                  jQuery slideToggle;
	*     .moreinfo                  — изначально скрыт через JS;
	*     .confirm                   — на кнопках массовых операций:
	*                                  submit блокируется, если не
	*                                  отмечено ни одной строки;
	*                                  при отмеченных спрашивает
	*                                  confirm() с текстом из
	*                                  {PHP.L.page_confirm_validate}
	*                                  или {PHP.L.page_confirm_delete};
	*     .confirmLink               — на ссылках индивидуальных
	*                                  действий: стандартный механизм
	*                                  ядра cot_confirm_url → страница
	*                                  подтверждения 920, реализуется
	*                                  через JS ядра, не этого шаблона.
	*     Стили: .filterSelect select { width: 100%; } — обёртка
	*     для Select2 в форме поиска.
	*
	* Используемые плагины (опционально):
	*   pagextools — добавляет поиск по тексту (?sq=) и фильтр
	*                по категории (?c=), теги SEARCH_*, CATTITLE,
	*                PHP.L.pagextools_*; работает через хуки
	*                page.admin.first и page.admin.tags;
	*                по умолчанию меняет filter=valqueue на
	*                filter=all, чтобы открывать раздел со всеми
	*                страницами;
	*   urleditor  — влияет на способ передачи m=page в форме
	*                поиска (скрытое поле vs URL), зависит от
	*                preset (см. выше);
	*   i18n       — если активен и текущая локаль отличается
	*                от defaultlang, заголовки категорий в
	*                select-ах берутся из словаря i18n
	*                (это делает pagextools, не этот шаблон).
	*
	* Хуки (в page.admin.php):
	*   page.admin.first                — в начале, до обработки a=;
	*   page.admin.validate             — до UPDATE при a=validate;
	*   page.admin.validate.done        — после UPDATE при a=validate;
	*   page.admin.unvalidate           — до UPDATE при a=unvalidate;
	*   page.admin.delete               — до удаления при a=delete;
	*   page.admin.delete.done          — после удаления
	*                                     (одиночного или массового);
	*   page.admin.checked_validate     — для каждого ID при массовом
	*                                     утверждении;
	*   page.admin.checked_delete       — для каждого ID при массовом
	*                                     удалении;
	*   page.admin.loop                 — в цикле вывода PAGE_ROW
	*                                     (Part1 : Set до цикла,
	*                                      Part2 : Include в цикле);
	*   page.admin.tags                 — перед финальным
	*                                     $t->parse('MAIN').
	*
	*   Плагин pagextools дополнительно срабатывает на:
	*   page.admin.first                — подмена $filter, $sqlwhere,
	*                                     $urlParams, $backUrl;
	*   page.admin.tags                 — assign SEARCH_*, CATTITLE;
	*   pagextools.selectBox.structure  — внутри
	*                                     cot_pagextools_selectbox_structure_select2().
	*
	* Отладка:
	*   При debug_mode и наличии функции cot_debug_tpl_url
	*   в конце выводится блок с путём к текущему tpl
	*   ({PHP.L.cotcp_path_current_tpl} и {PHP|cot_debug_tpl_url()}).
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
<div class="gradient-border p-4 mb-4">
	<h2 class="fs-5"><i class="fa-solid fa-pen-nib fa-xl me-2"></i>{PHP.L.cotcp_admin_page_admin_title} </h2>
	<p class="mb-0">{PHP.L.cotcp_admin_page_admin_title_hint}</p>
</div>

<!-- IF !{PHP|cot_plugin_active('pagextools')} -->
<a class="oc-menu-item" 
href="https://github.com/webitproff/pagextools-cotonti"
target="blank"
title="{PHP.L.cotcp_sect_pl_plugin_not_installed_hint}" data-bs-toggle="tooltip">
	<span class="oc-menu-icon"><i class="fa-solid fa-screwdriver-wrench"></i></span>
	<span class="oc-menu-text">
		<code>'pagextools'</code>
		<strong>{PHP.L.cotcp_sect_pl_pagextools_title}</strong>
		<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
	</span>
</a>
<!-- ENDIF -->
{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<!-- IF {PHP|cot_plugin_active('pagextools')} -->

<!-- IF {CATTITLE} -->
<div class="alert alert-info my-2" role="alert">
	{PHP.L.Category}: {CATTITLE}
</div>
<!-- ENDIF -->
<div class="card filter-section p-3 mb-4" style="border: 5px var(--bs-dark-border-subtle) solid">
	<!-- IF {ADMIN_PAGE_TOTALDBPAGES} -->
	<form name="form_valqueue" method="get" action="{SEARCH_ACTION_URL}" class="mb-3">
		<!-- IF !{PHP|cot_plugin_active('urleditor')} OR {PHP.cfg.plugin.urleditor.preset} != 'handy' -->
		<input type="hidden" name="m" value="page" />
		<!-- ENDIF -->
		<div class="row g-2 align-items-end">
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<label class="form-label">{PHP.L.Search}</label>
				<div class="flex-grow-1">{SEARCH_SQ}</div>
			</div>
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<label class="form-label">{PHP.L.Category}</label>
				<div class="flex-grow-1 filterSelect">{SEARCH_CAT_SELECT2}</div>
			</div>
			
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<label class="form-label">{PHP.L.pagextools_filter_option_status}</label>
				<div class="flex-grow-1">{ADMIN_PAGE_FILTER}</div>
			</div>
			
			<!-- IF {TOTAL_ENTRIES} > 1 -->
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<label class="form-label">{PHP.L.pagextools_filter_sorting_fields}</label>
				<div class="flex-grow-1">{ADMIN_PAGE_ORDER}</div>
			</div>
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<label class="form-label">{PHP.L.pagextools_filter_sorting_direction}</label>
				<div class="flex-grow-1">{ADMIN_PAGE_WAY}</div>
			</div>
			<!-- ENDIF -->
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<button type="submit" class="btn btn-outline-primary w-100 mt-auto">
				<i class="fa-solid fa-filter me-1"></i>{PHP.L.pagextools_filter} </button>
			</div>
			<div class="col-12 col-lg-3 d-flex flex-column h-100">
				<a class="btn btn-outline-danger w-100 mt-auto" href="{PHP|cot_url('admin','m=page')}"><i class="fa-solid fa-broom me-1"></i>{PHP.L.pagextools_prune} </a>
			</div>
		</div>
	</form>
	<!-- ENDIF -->
</div>
<!-- ENDIF -->
<div class="mb-3">
	<form id="form_valqueue" name="form_valqueue" method="post" action="{ADMIN_PAGE_FORM_URL}">
		<div class="card border-0 shadow-sm overflow-hidden">
			
			<!-- ============================ TOOLBAR ============================ -->
			<div class="card-header bg-body border-bottom py-2 px-3">
				<div class="d-flex align-items-center gap-2 flex-wrap">
					<button type="button" id="toggleAllCheckboxes" class="btn btn-sm btn-outline-secondary">
						<i class="fa-regular fa-square-check me-1"></i>{PHP.L.cotcp_admin_page_select_all}
					</button>
					<div class="vr d-none d-md-block"></div>
					<span class="text-muted small d-none d-md-inline">
						{PHP.L.Total}: <strong>{TOTAL_ENTRIES}</strong>
						· {PHP.L.Onpage}: <strong>{ENTRIES_ON_CURRENT_PAGE}</strong>
					</span>
					<div class="ms-auto d-flex gap-2 flex-wrap">
						<!-- IF {PHP.filter} != 'validated' -->
						<button name="paction" type="submit" value="validate" class="btn btn-sm btn-success confirm">
							<i class="fa-solid fa-check me-1"></i>{PHP.L.Validate}
						</button>
						<!-- ENDIF -->
						<button name="paction" type="submit" value="delete" class="btn btn-sm btn-outline-danger confirm">
							<i class="fa-solid fa-trash me-1"></i>{PHP.L.Delete}
						</button>
					</div>
				</div>
			</div>
			
			<!-- ============================== TABLE ============================= -->
			<div class="table-responsive" id="admin-page-items-container">
				<table class="table table-hover align-middle mb-0">
					<thead class="table-light">
						<tr class="small text-uppercase text-muted">
							<th style="width:36px;"></th>
							<th style="width:102px;"></th>
							<th style="max-width:360px;">{PHP.L.Title}</th>
							<th class="d-none d-lg-table-cell" style="max-width:270px;">{PHP.L.Status}</th>
							<th class="d-none d-md-table-cell"></th>
							<th class="d-none d-xl-table-cell">{PHP.L.Updated}</th>
							<th class="text-end">{PHP.L.Action}</th>
						</tr>
					</thead>
					<tbody>
						<!-- BEGIN: PAGE_ROW -->
						<tr>
							<!-- 1. чекбокс выбора -->
							<td class="text-center">
								<input type="checkbox"
								name="s[{ADMIN_PAGE_ID}]"
								class="form-check-input cotcp-checkbox"
								id="mv_{ADMIN_PAGE_ID}" />
								<label for="mv_{ADMIN_PAGE_ID}" class="cotcp-checkbox-label"></label>
							</td>
							
							<!-- 2. превью image -->
							<td>
								<!-- IF {PHP|cot_plugin_active('attacher')} -->
								<div class="flex-shrink-0">
									<!-- IF {ADMIN_PAGE_ID|att_count('page', $this, '', 'images')} > 0 -->
									{ADMIN_PAGE_ID|att_display('page', $this, '', 'attacher.display.cotcp-admin.list', 'images', 1, '', true)}
									<!-- ELSE -->
									<img src="themes/admin/cotcp/img/icons/cv1-image.webp"
									class="rounded border-0" width="96" height="96"
									style="object-fit:cover" alt="">
									<!-- ENDIF -->
								</div>
								<!-- ELSE -->
								<a class="oc-menu-item" 
								href="https://github.com/webitproff/cot-Attacher-Roffun"
								target="blank"
								title="{PHP.L.cotcp_sect_pl_plugin_not_installed_hint}" data-bs-toggle="tooltip">
									<span class="oc-menu-icon"><i class="fa-regular fa-camera"></i></span>
									<span class="oc-menu-text">
										<code>'attacher'</code>
										<strong>{PHP.L.cotcp_sect_pl_attacher_title}</strong>
										<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
									</span>
								</a>
								<!-- ENDIF -->
							</td>
							
							<!-- 3. заголовок + описание (ограничение ширины) -->
							<td style="max-width:360px;">
								<div id="mor_{PHP.ii}" class="mor_info_on_off">
									<span class="fw-semibold card-title d-block"
									style="cursor:pointer;"
									title="{ADMIN_PAGE_TITLE}">
										<span class="text-muted me-2">#{ADMIN_PAGE_ID}</span>{ADMIN_PAGE_TITLE}
									</span>
									
									<!-- IF {ADMIN_PAGE_DESCRIPTION} -->
									<div class="text-muted small">{ADMIN_PAGE_DESCRIPTION}</div>
									<!-- ENDIF -->
									
									<div class="moreinfo collapse">
										<hr class="my-2" />
										<div class="text-muted small">
											<i class="fa-regular fa-clock me-1"></i>{ADMIN_PAGE_UPDATED}
										</div>
										<!-- IF {ADMIN_PAGE_TEXT} -->
										<div class="mt-2">
											<strong class="small">{PHP.L.Text}:</strong>
											<div class="small">{ADMIN_PAGE_TEXT}</div>
										</div>
										<!-- ENDIF -->
									</div>
								</div>
							</td>
							
							<!-- 4. статус -->
							<td class="d-none d-lg-table-cell" style="max-width:270px;">
								<!-- IF {PHP.row.page_state} == 0 -->
								<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
									{ADMIN_PAGE_LOCAL_STATUS}
								</span>
								<!-- ELSE -->
								<!-- IF {PHP.row.page_state} == 1 -->
								<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
									{ADMIN_PAGE_LOCAL_STATUS}
								</span>
								<!-- ELSE -->
								<span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">
									{ADMIN_PAGE_LOCAL_STATUS}
								</span>
								<!-- ENDIF -->
								<!-- ENDIF -->
								<!-- IF {ADMIN_PAGE_CAT_TITLE} -->
								<div class="text-body mt-1">{ADMIN_PAGE_CAT_TITLE}</div>
								<!-- ENDIF -->
								<!-- IF {PHP|cot_plugin_active('multicat')} AND {ADMIN_PAGE_MULTICATS} -->
								<div class="text-muted small mt-1 border-top">{ADMIN_PAGE_MULTICATS}</div>
								<!-- ENDIF -->
							</td>
							
							
							<td class="d-none d-md-table-cell">
								<!-- IF {ADMIN_PAGE_HITS} -->
								<div class="text-body mt-1"><i class="fa-regular fa-eye fa-xl me-2"></i>{ADMIN_PAGE_HITS}</div>
								<!-- ENDIF -->
								<hr>
								<div class="fw-semibold text-nowrap"><i class="fa-regular fa-copyright fa-xl me-2"></i>{ADMIN_PAGE_OWNER_NAME}</div>
							</td>
							
							<!-- 6. дата обновления -->
							<td class="d-none d-xl-table-cell text-nowrap">
								<div class="fw-semibold small"><i class="fa-solid fa-file-pen fa-xl me-2"></i>{ADMIN_PAGE_UPDATED}</div>
								<hr>
								<div class="text-muted small"><i class="fa-regular fa-calendar-plus fa-xl me-2"></i>{ADMIN_PAGE_CREATED}</div>	
							</td>
							
							<!-- 7. действия -->
							<td class="text-end">
								<div class="dropdown">
									<button type="button"
									class="btn btn-sm btn-light border"
									data-bs-toggle="dropdown"
									data-bs-boundary="viewport"
									aria-expanded="false">
										<i class="fa-solid fa-ellipsis-vertical"></i>
									</button>
									<ul class="dropdown-menu dropdown-menu-end shadow-sm">
										<!-- IF {PHP.row.page_state} == 1 -->
										<li>
											<a class="dropdown-item confirmLink"
											href="{ADMIN_PAGE_URL_FOR_VALIDATED}">
												<i class="fa-solid fa-check me-2 text-success"></i>{PHP.L.Validate}
											</a>
										</li>
										<!-- ENDIF -->
										<li>
											<a class="dropdown-item"
											href="{ADMIN_PAGE_URL_FOR_EDIT}" target="_blank">
												<i class="fa-solid fa-pen me-2"></i>{PHP.L.Edit}
											</a>
										</li>
										<li>
											<a class="dropdown-item"
											href="{ADMIN_PAGE_ID_URL}" target="_blank">
												<i class="fa-solid fa-eye me-2"></i>{PHP.L.Open}
											</a>
										</li>
										<li><hr class="dropdown-divider"></li>
										<li>
											<a class="dropdown-item text-danger confirmLink"
											href="{ADMIN_PAGE_URL_FOR_DELETED}">
												<i class="fa-solid fa-trash me-2"></i>{PHP.L.Delete}
											</a>
										</li>
									</ul>
								</div>
							</td>
						</tr>
						<!-- END: PAGE_ROW -->
					</tbody>
				</table>
			</div>
			
			<!-- ========================= EMPTY STATE ========================= -->
			<!-- IF !{TOTAL_ENTRIES} -->
			<div class="card-body text-center text-muted py-5">
				<i class="fa-solid fa-box-open fa-3x mb-3 d-block opacity-50"></i>
				<div class="small">{PHP.L.None}</div>
			</div>
			<!-- ENDIF -->
			
			<!-- ============================ FOOTER ============================ -->
			<!-- IF {PAGINATION} -->
			<div class="card-footer bg-body py-2 px-3">
				<div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
					<div class="small text-muted">
						{PHP.L.Total}: <strong>{TOTAL_ENTRIES}</strong>
						· {PHP.L.Onpage}: <strong>{ENTRIES_ON_CURRENT_PAGE}</strong>
					</div>
					<ul class="pagination pagination-sm mb-0">
						{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}
					</ul>
				</div>
			</div>
			<!-- ENDIF -->
			
		</div>
	</form>
</div>
<div class="mb-3">
	<div class="row g-2">
		
		<div class="col-12 col-lg-3">
			<a class="btn-as-mega-menu-item" href="{ADMIN_PAGE_URL_CONFIG}" title="{PHP.L.cotcp_admin_page_configuration_title_hint}">
				<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-gear"></i></span>
				<span class="btn-as-mega-menu-text">
					<strong>{PHP.L.cotcp_admin_page_configuration} </strong>
					<small>{PHP.L.cotcp_admin_page_configuration_title_hint}</small>
				</span>
			</a>
		</div>
		
		<div class="col-12 col-lg-3">
			<a class="btn-as-mega-menu-item" href="{ADMIN_PAGE_URL_STRUCTURE}" title="{PHP.L.cotcp_admin_page_categories_title_hint}">
				<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-list-ol"></i></span>
				<span class="btn-as-mega-menu-text">
					<strong>{PHP.L.cotcp_admin_page_categories}</strong>
					<small>{PHP.L.cotcp_admin_page_categories_title_hint}</small>
				</span>
			</a>
		</div>	
		
		<div class="col-12 col-lg-3">
			<a class="btn-as-mega-menu-item" href="{ADMIN_PAGE_URL_EXTRAFIELDS}" title="{PHP.L.cotcp_admin_page_extrafields_title_hint}">
				<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-table-cells-row-unlock"></i></span>
				<span class="btn-as-mega-menu-text">
					<strong>{PHP.L.cotcp_admin_page_extrafields}</strong>
					<small>{PHP.L.cotcp_admin_page_extrafields_title_hint}</small>
				</span>
			</a>
		</div>		
		
		<div class="col-12 col-lg-3">
			<a class="btn-as-mega-menu-item" href="{ADMIN_PAGE_URL_ADD}" title="{PHP.L.cotcp_admin_page_goto_add_new_title_hint}">
				<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-plus"></i></span>
				<span class="btn-as-mega-menu-text">
					<strong>{PHP.L.cotcp_admin_page_goto_add_new_title}</strong>
					<small>{PHP.L.cotcp_admin_page_goto_add_new_title_hint}</small>
				</span>
			</a>
		</div>
		
	</div>
</div> 

<style scoped>
	.filterSelect select {
	width: 100%;
	}
	
</style>
<script>
	(function() {
		var toggleBtn = document.getElementById('toggleAllCheckboxes');
		if (!toggleBtn) return;
		
		var checkboxes = document.querySelectorAll('input[type=checkbox][name^="s["]');
		
		function updateButtonText() {
			var allChecked = checkboxes.length > 0 && Array.from(checkboxes).every(function(cb) { return cb.checked; });
			toggleBtn.textContent = allChecked ? '{PHP.L.cotcp_admin_page_deselect_all}' : '{PHP.L.cotcp_admin_page_select_all}';
		}
		
		updateButtonText();
		
		toggleBtn.addEventListener('click', function() {
			var allChecked = Array.from(checkboxes).every(function(cb) { return cb.checked; });
			checkboxes.forEach(function(cb) { cb.checked = !allChecked; });
			updateButtonText();
		});
		
		checkboxes.forEach(function(cb) {
			cb.addEventListener('change', updateButtonText);
		});
	})();
</script>
<script>
	document.addEventListener('DOMContentLoaded', () => {
		$('.moreinfo').hide();
		$('.mor_info_on_off').click(function () {
			let $this = $(this);
			$this.find('.moreinfo').slideToggle(100);
		});
		
		let submitButtons = document.querySelectorAll('.confirm');
		let form = document.getElementById('form_valqueue');
		submitButtons.forEach(function (elem) {
			elem.addEventListener('click', function (e) {
				let checkedCnt = form.querySelectorAll('input[type=checkbox]:checked').length;
				if (checkedCnt < 1) {
					e.preventDefault();
					return false;
				}
				
				let message = 'Are you sure?';
				switch (this.value) {
					case 'delete':
					message = '{PHP.L.page_confirm_delete}';
					break;
					case 'validate':
					message = '{PHP.L.page_confirm_validate}';
					break;
				}
				
				if (!confirm(message)) {
					e.preventDefault();
				}
			});
		});
	});
</script>

<!-- IF {PHP.cfg.debug_mode} AND {PHP.usr.isadmin} -->
<!-- IF {TPL_PATH} --> 
<div class="px-3 py-5">
	<div class="alert alert-info" role="alert">
		{TPL_PATH}
	</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->