<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.extrafields.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.extrafields.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.extrafields.php
	* Назначение:
	*   Шаблон раздела «Дополнительные поля» (extrafields) админ-панели
	*   Cotonti. Работает в двух режимах (BEGIN-блоки):
	*     TABLELIST — список таблиц-владельцев дополнительных полей
	*                 (whitelist + опционально все таблицы, кроме blacklist);
	*     TABLE     — редактирование полей конкретной таблицы
	*                 (location $n): существующие поля, форма добавления,
	*                 пагинация.
	*   Позволяет создавать, редактировать, удалять пользовательские поля,
	*   задавать их тип, HTML-шаблон, значения, параметры, признак
	*   обязательности и парсинг. Вывод полей в шаблонах расширений —
	*   через теги вида {<PREFIX>_XXXXX}, где XXXXX — имя поля в верхнем
	*   регистре.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/extrafields
	*   ПРИМЕР https://abuyfile.com/ru/admin/extrafields?n=cot_structure
	*   ПРИМЕР https://abuyfile.com/ru/admin/extrafields?alltables=1
	*
	* Основные параметры URL:
	*   m=extrafields        — раздел «Дополнительные поля»;
	*   n=<таблица>          — location (например cot_structure, cot_pages);
	*   alltables=1          — TABLELIST: показать все таблицы, кроме
	*                          $extra_blacklist (без него — только whitelist);
	*   d=<страница>         — пагинация в TABLE (по $cfg['maxrowsperpage'],
	*                          по умолчанию 15);
	*   a=add                — TABLE: добавить поле (POST);
	*   a=upd                — TABLE: обновить существующие поля (POST);
	*   a=del&name=<поле>    — TABLE: удалить поле (GET, с подтверждением).
	*
	* Основные теги шаблона:
	*
	*   ===== TABLELIST — список таблиц-владельцев =====
	*     ADMIN_EXTRAFIELDS_ALLTABLES             — URL переключения на
	*                                               режим «все таблицы»
	*                                               (m=extrafields&alltables=1);
	*     TABLELIST.ROW:
	*       ADMIN_EXTRAFIELDS_COUNTER_ROW         — порядковый номер строки;
	*       ADMIN_EXTRAFIELDS_ODDEVEN             — odd/even для zebra-стилей;
	*       ADMIN_EXTRAFIELDS_ROW_ICON            — HTML-иконка расширения-
	*                                               владельца (или default.png);
	*       ADMIN_EXTRAFIELDS_ROW_ITEMNAME        — локализованное имя
	*                                               расширения-владельца
	*                                               (для system — caption из
	*                                               $extra_whitelist);
	*       ADMIN_EXTRAFIELDS_ROW_TABLENAME       — таблица + " - caption"
	*                                               (если таблица в whitelist);
	*       ADMIN_EXTRAFIELDS_ROW_TABLE           — имя таблицы (location);
	*       ADMIN_EXTRAFIELDS_ROW_TYPE            — тип владельца:
	*                                               system | module | plug
	*                                               (null для таблиц вне whitelist);
	*       ADMIN_EXTRAFIELDS_ROW_TABLEURL        — URL перехода к
	*                                               редактированию полей этой
	*                                               таблицы (m=extrafields&n=…).
	*
	*   ===== TABLE — редактирование полей конкретной таблицы =====
	*   Форма редактирования существующих полей (BEGIN: EXTRAFIELDS_ROW):
	*     ADMIN_EXTRAFIELDS_ROW_ID                — значение field_name
	*                                             (используется в id="ex<имя>");
	*     ADMIN_EXTRAFIELDS_ROW_NAME              — input с именем поля
	*                                             (name="field_name[<имя>]");
	*     ADMIN_EXTRAFIELDS_ROW_FIELDNAME         — то же значение,
	*                                             HTML-экранированное
	*                                             (assign в PHP; в стандартном
	*                                             шаблоне не выводится);
	*     ADMIN_EXTRAFIELDS_ROW_BIGNAME           — имя поля в верхнем
	*                                             регистре (assign в PHP;
	*                                             в стандартном шаблоне
	*                                             не выводится);
	*     ADMIN_EXTRAFIELDS_ROW_DESCRIPTION       — textarea описания поля
	*                                             (field_description);
	*     ADMIN_EXTRAFIELDS_ROW_SELECT            — selectbox типов поля
	*                                             (field_type);
	*     ADMIN_EXTRAFIELDS_ROW_PARSE             — selectbox парсинга
	*                                             (field_parse: HTML|Text);
	*     ADMIN_EXTRAFIELDS_ROW_REQUIRED          — чекбокс «обязательное»
	*                                             (field_required);
	*     ADMIN_EXTRAFIELDS_ROW_ENABLED           — чекбокс «включено»
	*                                             (field_enabled);
	*     ADMIN_EXTRAFIELDS_ROW_VARIANTS          — textarea значений
	*                                             (field_variants);
	*     ADMIN_EXTRAFIELDS_ROW_PARAMS            — textarea параметров
	*                                             (field_params);
	*     ADMIN_EXTRAFIELDS_ROW_HTML              — textarea HTML-шаблона
	*                                             (field_html);
	*     ADMIN_EXTRAFIELDS_ROW_DEFAULT           — textarea значения
	*                                             по умолчанию (field_default);
	*     ADMIN_EXTRAFIELDS_ROW_DEL_URL           — URL удаления поля
	*                                             (без подтверждения);
	*     ADMIN_EXTRAFIELDS_ROW_DELETE_CONFIRM_URL — URL удаления с подтвер-
	*                                             ждением (cot_confirm_url);
	*     ADMIN_EXTRAFIELDS_ROW_COUNTER_ROW       — номер строки;
	*     ADMIN_EXTRAFIELDS_ROW_ODDEVEN           — odd/even.
	*
	*     ADMIN_EXTRAFIELDS_URL_FORM_EDIT         — action формы
	*                                             редактирования
	*                                             (m=extrafields&n=…&a=upd);
	*     ADMIN_EXTRAFIELDS_ON_PAGE_ITEMS         — число полей на текущей
	*                                             странице ($pagenav['onpage']);
	*     ADMIN_EXTRAFIELDS_TOTALITEMS            — общее число полей
	*                                             в этой таблице;
	*     ADMIN_EXTRAFIELDS_PAGINATION_PREV       — HTML ссылки «назад»;
	*     ADMIN_EXTRAFIELDS_PAGINATION_NEXT       — HTML ссылки «вперёд»;
	*     ADMIN_EXTRAFIELDS_PAGNAV                — HTML номеров страниц;
	*     ADMIN_EXTRAFIELDS_TAGS                  — строка тегов-шаблонов
	*                                             для JS-подсказок (см. JS ниже).
	*
	*   Форма добавления нового поля:
	*     ADMIN_EXTRAFIELDS_URL_FORM_ADD          — action формы
	*                                             (m=extrafields&n=…&a=add);
	*     ADMIN_EXTRAFIELDS_NAME                  — input имени нового поля
	*                                             (name="field_name");
	*     ADMIN_EXTRAFIELDS_DESCRIPTION           — textarea описания;
	*     ADMIN_EXTRAFIELDS_SELECT                — selectbox типа поля;
	*     ADMIN_EXTRAFIELDS_PARSE                 — selectbox парсинга;
	*     ADMIN_EXTRAFIELDS_REQUIRED              — чекбокс обязательности;
	*     ADMIN_EXTRAFIELDS_VARIANTS              — textarea значений;
	*     ADMIN_EXTRAFIELDS_PARAMS                — textarea параметров;
	*     ADMIN_EXTRAFIELDS_HTML                  — textarea HTML-шаблона;
	*     ADMIN_EXTRAFIELDS_DEFAULT               — textarea значения
	*                                             по умолчанию.
	*
	*   Блок сведений о текущей таблице (присваивается хуком плагина cotcp):
	*     COTCP_EXTRAFIELDS_INFO                  — HTML блока со сведениями
	*                                             о текущей таблице extrafields
	*                                             и её расширении-владельце
	*                                             (см. ниже блок про плагин).
	*
	*   Условные проверки в шаблоне (плагин cotcp):
	*     {PHP|cot_plugin_active('cotcp')}        — включён ли плагин cotcp;
	*     {PHP|cotcp_extrafields_supported()}     — поддерживает ли текущая
	*                                             таблица механизм extrafields
	*                                             (см. блок «Не поддерживается»
	*                                             в шаблоне).
	*
	*   Служебные значения (передаются в JS):
	*     PHP.L.adm_extrafields_help_notused      — подсказка «значения не
	*                                             используются для этого типа»;
	*     PHP.L.adm_extrafields_help_variants     — подсказка для select/radio/
	*                                             checklistbox;
	*     PHP.L.adm_extrafields_help_range        — подсказка для inputint/
	*                                             currency/double/range;
	*     PHP.L.adm_extrafields_help_data         — подсказка для datetime;
	*     PHP.L.adm_extrafields_help_regex        — подсказка для input;
	*     PHP.L.adm_extrafields_help_file         — подсказка для file;
	*     PHP.L.adm_extrafields_help_separator    — подсказка для checklistbox.
	*
	*   JS (встроенный, конец блока TABLE):
	*     • Делегированный обработчик change на select[name="field_type"]
	*       и select[name^="field_type["] пересчитывает подсказки для полей
	*       field_variants, field_params, field_name, field_description
	*       в текущей строке .list-group-item.
	*     • Первичный проход по всем select[name="field_type…"] при загрузке
	*       — подсказки появляются сразу.
	*     • Обработчик input change на input[name="field_name"] и
	*       input[name^="field_name["] обновляет подсказку-шаблон тега
	*       по мере набора имени.
	*     • Источник данных — переменная exFLDHELPERS = {ADMIN_EXTRAFIELDS_TAGS}.
	*
	*   Список допустимых типов поля (field_type, из admin.extrafields.php):
	*     input, inputint, currency, double, textarea, select, checkbox,
	*     radio, datetime, country, range, checklistbox, file.
	*
	*   Список допустимых значений парсинга (field_parse):
	*     HTML | Text  (в шаблоне подписаны как
	*     {PHP.L.Default} / {PHP.L.No}).
	*
	*   Правила именования полей (из PHP):
	*     — регулярка допуска: /^\d*[A-Za-z\d_]+$/  (латиница, цифры,
	*       подчёркивание; цифры допустимы в начале);
	*     — field_name обязателен, иначе cot_error;
	*     — field_type обязателен, иначе cot_error.
	*
	*   Примечание про блок TABLE в шаблоне (не о ядре):
	*     Помимо тегов, assign-нутых ядром, в шаблоне используются:
	*       ADMIN_EXTRAFIELDS_ROW_FORM_URL
	*       ADMIN_EXTRAFIELD_REQUIRED
	*       ADMIN_EXTRAFIELDS_DEV_HELP_INFO
	*     Эти теги в admin.extrafields.php не присваиваются. Значения
	*     должны приходить из расширений/хуков. В документации ядра они
	*     не описаны.
	*
	* Используемые плагины (опционально):
	*   cotcp — через хук admin.extrafields.tags присваивает
	*           {COTCP_EXTRAFIELDS_INFO} — HTML-блок сведений о текущей
	*           таблице extrafields и её расширении-владельце. Внутри
	*           подшаблона cotcp.admin.extrafields.info.tpl доступны теги:
	*             COTCP_EXTRAFIELDS_TABLE       — имя location (например
	*                                             cot_structure);
	*             COTCP_EXTRAFIELDS_EXT_NAME    — локализованное имя владельца;
	*             COTCP_EXTRAFIELDS_EXT_CAPTION — caption из whitelist;
	*             COTCP_EXTRAFIELDS_EXT_TYPE    — system | module | plug;
	*             COTCP_EXTRAFIELDS_EXT_CODE    — код расширения;
	*             COTCP_EXTRAFIELDS_COUNT       — число extrafields у таблицы.
	*           Значения определяются функциями
	*           cotcp_get_extrafields_owner_info($n) и
	*           cotcp_get_extrafields_count($n). Хук не срабатывает при
	*           пустых $n или $t.
	*
	* Хуки (в system/admin/admin.extrafields.php):
	*   admin.extrafields.first           — в начале страницы, после
	*                                       инициализации XTemplate;
	*   admin.extrafields.tablelist.tags  — при выводе TABLELIST (перед
	*                                       $t->parse('MAIN.TABLELIST'));
	*   admin.extrafields.add             — в обработчике a=add перед
	*                                       cot_extrafield_add();
	*   admin.extrafields.update          — в обработчике a=upd в цикле по
	*                                       полям (Part1 : Set — до цикла,
	*                                       Part2 : Include — в цикле);
	*   admin.extrafields.delete          — в обработчике a=del перед
	*                                       cot_extrafield_remove();
	*   admin.extrafields.loop            — в цикле вывода существующих
	*                                       полей EXTRAFIELDS_ROW (Part1 :
	*                                       Set — до цикла, Part2 : Include —
	*                                       в цикле);
	*   admin.extrafields.tags            — перед $t->parse('MAIN.TABLE')
	*                                       в режиме TABLE.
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
{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<!-- ====================================================================
	БЛОК 1. TABLELIST — список таблиц-владельцев экстраполей
==================================================================== -->
<!-- BEGIN: TABLELIST -->

<div class="row align-items-center mb-5">
	
	<div class="col-12 col-lg-9">
		<div class="gradient-border p-4">
			<h2><i class="fa-solid fa-table-cells-row-unlock fa-xl me-2"></i>{PHP.L.adm_extrafields}</h2>
			<p class="mb-0">{PHP.L.cotcp_extrafields_description}</p>
		</div>
	</div>
	
	<div class="col-12 col-lg-3 mt-3 mt-md-0">
		<div class="row mb-3 gy-3">
			<div class="col-12">
				<a href="https://abuyfile.com/ru/cotonti/reading/extrafields-manual"
				target="_blank"
				class="btn btn-primary w-100"
				title="{PHP.L.cotcp_external_help_link_hint}">
					{PHP.L.cotcp_external_help_link}
				</a>
			</div>
			<div class="col-12">
				<a href="{ADMIN_EXTRAFIELDS_ALLTABLES}" class="btn btn-secondary w-100">
					{PHP.L.adm_extrafields_all}
				</a>
			</div>
		</div>
	</div>
	
</div>

<div class="table-responsive">
	<table class="table table-hover align-middle mb-5">
		<thead class="table-transparent">
			<tr>
				<th scope="col" class="text-center" style="width:50px;">#</th>
				<th scope="col" class="text-center" style="width:60px;"></th>
				<th scope="col">{PHP.L.cotcp_extrafields_table_tablename_title}</th>
				<th scope="col">{PHP.L.cotcp_extrafields_table_itemname_title}</th>
				<th scope="col">{PHP.L.cotcp_extrafields_table_itemtype_title}</th>
				
				<th scope="col" class="text-center" style="width:90px;">{PHP.L.Action}</th>
			</tr>
		</thead>
		<tbody>
			<!-- BEGIN: ROW -->
			<tr class="{ADMIN_EXTRAFIELDS_ODDEVEN}"
			data-table="{ADMIN_EXTRAFIELDS_ROW_TABLE}"
			data-type="{ADMIN_EXTRAFIELDS_ROW_TYPE}">
				<td class="text-center">{ADMIN_EXTRAFIELDS_COUNTER_ROW}</td>
				<td class="text-center">{ADMIN_EXTRAFIELDS_ROW_ICON}</td>
				<td><code>{ADMIN_EXTRAFIELDS_ROW_TABLE}</code></td>
				<td>
					<a href="{ADMIN_EXTRAFIELDS_ROW_TABLEURL}" class="fw-semibold text-decoration-none">
						{ADMIN_EXTRAFIELDS_ROW_ITEMNAME}
					</a>
				</td>
				<td>
					<!-- IF {ADMIN_EXTRAFIELDS_ROW_TYPE} === 'system' -->
					<i class="fa-solid fa-microchip fa-2xl me-2 text-danger"></i> {ADMIN_EXTRAFIELDS_ROW_TYPE}
					<!-- ENDIF -->
					<!-- IF {ADMIN_EXTRAFIELDS_ROW_TYPE} === 'module' -->
					<i class="fa-solid fa-box-open fa-2xl me-2 text-primary"></i> {ADMIN_EXTRAFIELDS_ROW_TYPE}
					<!-- ENDIF -->
					<!-- IF {ADMIN_EXTRAFIELDS_ROW_TYPE} === 'plug' -->
					<i class="fa-solid fa-martini-glass-citrus fa-2xl me-2 text-success"></i> {ADMIN_EXTRAFIELDS_ROW_TYPE}
					<!-- ENDIF -->
				</td>
				
				
				<td class="text-center">
					<a href="{ADMIN_EXTRAFIELDS_ROW_TABLEURL}"
					class="btn btn-sm btn-outline-primary">
						<i class="fa-solid fa-arrow-right"></i>
					</a>
				</td>
			</tr>
			<!-- END: ROW -->
		</tbody>
	</table>
</div>

<!-- END: TABLELIST -->

<!-- BEGIN: TABLE -->
<!-- IF {PHP|cot_plugin_active('cotcp')} AND {COTCP_EXTRAFIELDS_INFO} -->
{COTCP_EXTRAFIELDS_INFO}
<!-- ENDIF -->
<!-- IF !{PHP|cotcp_extrafields_supported()} -->
<div class="alert alert-warning my-3" role="alert">
    <i class="fa-solid fa-triangle-exclamation me-2"></i>
    <strong>{PHP.L.cotcp_extrafields_not_registered_title}</strong><br>
    {PHP.L.cotcp_extrafields_not_registered_text}
</div>
<!-- ENDIF -->


<div class="row">
	<div class="col-12">
		<form action="{ADMIN_EXTRAFIELDS_URL_FORM_EDIT}" method="post">
			<div class="list-group list-group-striped mb-3">
				<div class="list-group-item list-group-item-dark">
					<div class="row align-items-center fw-bold">
						<div class="col-12 col-md-1"></div>
						<div class="col-12 col-md-4">{PHP.L.extf_Name}</div>
						<div class="col-12 col-md-2">{PHP.L.extf_Type}</div>
						<div class="col-12 col-md-4">{PHP.L.adm_extrafield_params}</div>
						<div class="col-12 col-md-1">{PHP.L.Action}</div>
					</div>
				</div>
				<!-- BEGIN: EXTRAFIELDS_ROW -->
				<div class="list-group-item" id="ex{ADMIN_EXTRAFIELDS_ROW_ID}">
					<div class="row align-items-center">
						<div class="col-12 col-md-1 text-center {ADMIN_EXTRAFIELDS_ROW_ODDEVEN}">
							{ADMIN_EXTRAFIELDS_ROW_ENABLED}
						</div>
						<div class="col-12 col-md-4 {ADMIN_EXTRAFIELDS_ROW_ODDEVEN}">
							{ADMIN_EXTRAFIELDS_ROW_NAME}
							<label class="small d-block mt-2">{PHP.L.extf_Description}</label>
							{ADMIN_EXTRAFIELDS_ROW_DESCRIPTION}
							<label class="small d-block mt-2">{PHP.L.extf_Base_HTML}</label>
							{ADMIN_EXTRAFIELDS_ROW_HTML}
						</div>
						<div class="col-12 col-md-2 {ADMIN_EXTRAFIELDS_ROW_ODDEVEN}">
							{ADMIN_EXTRAFIELDS_ROW_SELECT}
							<p class="small">{PHP.L.adm_extrafield_parse}</p>
							{ADMIN_EXTRAFIELDS_ROW_PARSE}
							<p class="small">{ADMIN_EXTRAFIELDS_ROW_REQUIRED}</p>
						</div>
						<div class="col-12 col-md-4 {ADMIN_EXTRAFIELDS_ROW_ODDEVEN}">
							{ADMIN_EXTRAFIELDS_ROW_PARAMS}
							<label class="small d-block mt-2">{PHP.L.adm_extrafield_selectable_values}</label>
							{ADMIN_EXTRAFIELDS_ROW_VARIANTS}
							<label class="small d-block mt-2">{PHP.L.adm_extrafield_default}</label>
							{ADMIN_EXTRAFIELDS_ROW_DEFAULT}
						</div>
						<div class="col-12 col-md-1 text-center {ADMIN_EXTRAFIELDS_ROW_ODDEVEN}">
							<a href="{ADMIN_EXTRAFIELDS_ROW_DELETE_CONFIRM_URL}" class="confirmLink btn btn-outline-danger btn-sm">{PHP.L.Delete}</a>
						</div>
					</div>
				</div>
				<!-- END: EXTRAFIELDS_ROW -->
				<!-- IF {ADMIN_EXTRAFIELDS_ON_PAGE_ITEMS} > 0 -->
				<div class="list-group-item">
					<div class="row align-items-center">
						<div class="col-12 text-end">
							<input type="submit" value="{PHP.L.Update}" onclick="location.href='{ADMIN_EXTRAFIELDS_ROW_FORM_URL}'" class="btn btn-outline-warning btn-sm" />
						</div>
					</div>
				</div>
				<!-- ENDIF -->
				<!-- IF !{ADMIN_EXTRAFIELDS_TOTALITEMS} -->
				<div class="list-group-item">
					<div class="row align-items-center">
						<div class="col-12 text-center">{PHP.L.None}</div>
					</div>
				</div>
				<!-- ENDIF -->
			</div>
		</form>
		<!-- IF {ADMIN_EXTRAFIELDS_TOTALITEMS} -->
		<nav aria-label="Pagination" class="mb-3">
			<div class="text-center mb-2">{PHP.L.Total}: {ADMIN_EXTRAFIELDS_TOTALITEMS}, {PHP.L.Onpage}: {ADMIN_EXTRAFIELDS_ON_PAGE_ITEMS}</div>
			<ul class="pagination justify-content-center">
				{ADMIN_EXTRAFIELDS_PAGINATION_PREV}
				{ADMIN_EXTRAFIELDS_PAGNAV}
				{ADMIN_EXTRAFIELDS_PAGINATION_NEXT}
			</ul>
		</nav>
		<!-- ENDIF -->
	</div>
</div>


<div class="py-4">
    <div class="min-height-50vh d-flex flex-column px-2 px-md-3 py-4">
        <div class="row">
            <div class="col-12">
                <h2>{PHP.L.adm_extrafield_new}:</h2>
                <form action="{ADMIN_EXTRAFIELDS_URL_FORM_ADD}" method="post">
                    <div class="list-group mb-3">
                        <div class="list-group-item list-group-item-dark">
                            <div class="row align-items-center fw-bold">
                                <div class="col-12 col-md-5">{PHP.L.extf_Name}</div>
                                <div class="col-12 col-md-2">{PHP.L.extf_Type}</div>
                                <div class="col-12 col-md-5">{PHP.L.adm_extrafield_params}</div>
							</div>
						</div>
                        <div class="list-group-item" id="exnew">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-5">
                                    {ADMIN_EXTRAFIELDS_NAME}
                                    <label class="small d-block mt-2">{PHP.L.extf_Description}</label>
                                    {ADMIN_EXTRAFIELDS_DESCRIPTION}
                                    <label class="small d-block mt-2">{PHP.L.extf_Base_HTML}</label>
                                    {ADMIN_EXTRAFIELDS_HTML}
								</div>
                                <div class="col-12 col-md-2">
                                    {ADMIN_EXTRAFIELDS_SELECT}
                                    <p class="small">{PHP.L.adm_extrafield_parse}</p>
                                    {ADMIN_EXTRAFIELDS_PARSE}
                                    <p class="small">{ADMIN_EXTRAFIELD_REQUIRED}</p>
								</div>
                                <div class="col-12 col-md-5">
                                    {ADMIN_EXTRAFIELDS_PARAMS}
                                    <label class="small d-block mt-2">{PHP.L.adm_extrafield_selectable_values}</label>
                                    {ADMIN_EXTRAFIELDS_VARIANTS}
                                    <label class="small d-block mt-2">{PHP.L.adm_extrafield_default}</label>
                                    {ADMIN_EXTRAFIELDS_DEFAULT}
								</div>
							</div>
						</div>
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col-12 text-end">
                                    <div class="form-check d-inline-block me-2">
                                        <input type="checkbox" name="field_noalter" class="form-check-input" />
                                        <label class="form-check-label">{PHP.L.adm_extrafield_noalter}</label>
									</div>
                                    <input type="submit" class="btn btn-outline-success btn-sm" value="{PHP.L.Add}" />
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>



<!-- IF {ADMIN_EXTRAFIELDS_DEV_HELP_INFO} -->
<!-- 
	* Purpose:  добавляем свои строки справки для своего расширения 
	*           в универсальный тег соглашения разработчика с другими расширениями 
	*           ADMIN_EXTRAFIELDS_DEV_HELP_INFO в themes/admin/cotcp/admin.extrafields.tpl 
	*           внутри Cotpl_block: TABLE
	*
	* Path:     plugins/xtradbrowusers/xtradbrowusers.admin.extrafields.tags.php
-->
<div class="alert alert-light">{ADMIN_EXTRAFIELDS_DEV_HELP_INFO}</div>
<!-- ENDIF -->


<!-- END: TABLE -->

<script type="text/javascript">
	//<![CDATA[
	// Строки подсказок для полей формы.
	// exFLDHELPERS содержит шаблон вида "{PAGE_XXXXX}" —
	// XXXX подставляется именем поля в верхнем регистре.
	var exFLDHELPERS = "{ADMIN_EXTRAFIELDS_TAGS}";
	var exnovars     = "{PHP.L.adm_extrafields_help_notused}";
	var exvariants   = "{PHP.L.adm_extrafields_help_variants}";
	var exrange      = "{PHP.L.adm_extrafields_help_range}";
	var exdata       = "{PHP.L.adm_extrafields_help_data}";
	var exregex      = "{PHP.L.adm_extrafields_help_regex}";
	var exfile       = "{PHP.L.adm_extrafields_help_file}";
	var exseparator  = "{PHP.L.adm_extrafields_help_separator}";
	
	// Универсальная функция установки/снятия подсказок для одной строки.
	// Работает и для формы добавления (name без скобок), и для формы
	// редактирования (name вида "field_type[поле]").
	function cotcpExApplyHints($row, exvalid) {
		var $variants = $row.find('input[name="field_variants"], input[name^="field_variants["], textarea[name="field_variants"], textarea[name^="field_variants["]');
		var $params   = $row.find('input[name="field_params"],   input[name^="field_params["],   textarea[name="field_params"],   textarea[name^="field_params["]');
		var $name     = $row.find('input[name="field_name"],     input[name^="field_name["],     textarea[name="field_name"],     textarea[name^="field_name["]');
		var $desc     = $row.find('textarea[name="field_description"], textarea[name^="field_description["]');
		
		// variants — активны только для select/radio/checklistbox/file
		if (exvalid === 'select' || exvalid === 'radio' || exvalid === 'checklistbox' || exvalid === 'file') {
			$variants
			.attr('title', exvalid === 'file' ? 'jpg, png, pdf, zip,..' : exvariants)
			.removeAttr('disabled');
			} else {
			$variants
			.attr('title', exnovars)
			.attr('disabled', 'disabled');
		}
		
		// params — зависят от типа поля
		switch (exvalid) {
			case 'input':
			$params.attr('title', exregex).removeAttr('disabled');
			break;
			case 'inputint':
			case 'currency':
			case 'double':
			case 'range':
			$params.attr('title', exrange).removeAttr('disabled');
			break;
			case 'datetime':
			$params.attr('title', exdata).removeAttr('disabled');
			break;
			case 'file':
			$params.attr('title', exfile).removeAttr('disabled');
			break;
			case 'checklistbox':
			$params.attr('title', exseparator).removeAttr('disabled');
			break;
			default:
			$params.attr('title', exnovars).attr('disabled', 'disabled');
		}
		
		// Подсказка-шаблон тега в поле имени и описания
		var nameVal = $.trim($name.val() || '');
		if (nameVal !== '') {
			var helper = exFLDHELPERS.replace(/XXXXX/g, nameVal.toUpperCase());
			$name.attr('title', helper);
			$desc.attr('title', helper);
			} else {
			$name.removeAttr('title');
			$desc.removeAttr('title');
		}
	}
	
	$(document).ready(function () {
		// Делегированный обработчик на смену типа поля.
		// Учитываем оба варианта name:
		//   new:  name="field_type"
		//   edit: name="field_type[<имя_поля>]"
		$('body').on('change',
		'select[name="field_type"], select[name^="field_type["]',
		function () {
			var $row = $(this).closest('.list-group-item');
			cotcpExApplyHints($row, $(this).val());
		}
		);
		
		// Первичный проход по всем строкам обеих форм, чтобы подсказки
		// появились сразу после загрузки страницы, а не только при
		// смене типа поля.
		$('select[name="field_type"], select[name^="field_type["]').each(function () {
			var $row = $(this).closest('.list-group-item');
			cotcpExApplyHints($row, $(this).val());
		});
		
		// Подсказка-шаблон тега для поля имени обновляется и по мере
		// набора/вставки имени (не только при смене типа).
		$('body').on('input change',
		'input[name="field_name"], input[name^="field_name["]',
		function () {
			var $row = $(this).closest('.list-group-item');
			var $type = $row.find('select[name="field_type"], select[name^="field_type["]').first();
			cotcpExApplyHints($row, $type.val());
		}
		);
	});
	//]]>
</script>


<!-- IF {PHP|cot_plugin_active('cotcp')} AND {PHP.cfg.plugin.cotcp.tplpathenableview} == '1' -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->