<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.rights.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.rights.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.rights.php
	* Назначение:
	*   Шаблон редактора прав ОДНОЙ ГРУППЫ пользователей. Показывает
	*   матрицу «объект × права» в три секции:
	*     1. Core & Modules — верхнеуровневые права (auth_option = 'a')
	*        для ядра и модулей;
	*     2. Module <Title> Structure — права по КАЖДОЙ категории
	*        структуры каждого расширения с собственной структурой
	*        (по одной секции на area, заголовок меняется при смене
	*        structure_area);
	*     3. Plugins — права плагинов (auth_code = 'plug').
	*   Позволяет менять битовую маску прав каждой строки, смотреть
	*   и править права по отдельным объектам (переход rightsbyitem),
	*   переключаться в расширенный режим (уровни 2–5), копировать
	*   права из другой группы (только для групп id > 5).
	*   Отдельный блок RIGHTS_HELP — текст справки, который контроллер
	*   отдельно отдаёт в $adminHelp → выводится в admin.tpl внутри
	*   блока справки (id="cotcp-help-block").
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/rights?g=4
	*   ПРИМЕР https://abuyfile.com/ru/admin/rights?g=4&advanced=1
	*
	* Основные параметры URL:
	*   m=rights             — редактор прав;
	*   g=<id>               — ID группы (обязателен; иначе cot_error и
	*                          редирект на m=users);
	*   advanced=1           — расширенный режим: показ и редактирование
	*                          битов 2/3/4/5 в дополнение к R/W/1/A;
	*   a=update             — POST-сохранение (требует либо
	*                          ncopyrightsconf + ncopyrightsfrom,
	*                          либо auth[…] + items).
	*
	* Основные теги шаблона:
	*
	*   ===== Общие =====
	*     ADMIN_RIGHTS_FORM_URL           — action основной формы
	*                                       (m=rights&g=<g>&a=update
	*                                       [+advanced=1]);
	*     ADMIN_RIGHTS_FORM_ITEMS         — HTML-строка, выводящаяся до
	*                                       основной разметки; в
	*                                       admin.rights.php присваивается
	*                                       пустой строкой (''). Тег
	*                                       сохранён для случаев, когда
	*                                       AJAX-обновление подставляет
	*                                       сюда JSON списка items;
	*     ADMIN_RIGHTS_ADVANCED_URL       — URL перехода в расширенный
	*                                       режим (m=rights&g=<g>&advanced=1);
	*     ADMIN_RIGHTS_SELECTBOX_GROUPS   — selectbox групп-доноров
	*                                       (cot_selectbox_groups(4,
	*                                       'ncopyrightsfrom', ['5', $g]));
	*                                       используется только в блоке
	*                                       копирования прав при g > 5.
	*
	*   ===== Блок копирования прав (IF {PHP.g} > 5) =====
	*   Чекбокс name="ncopyrightsconf" + label
	*   {PHP.L.adm_copyrightsfrom} + selectbox ncopyrightsfrom.
	*   При отправке формы с установленным чекбоксом и выбранной
	*   группой-донором в admin.rights.php выполняется:
	*     Cot::$db->delete($db_auth, "auth_groupid=$g");
	*     cot_auth_add_group($g, $ncopyrightsfrom);
	*     cot_auth_clear('all');
	*   Права текущей группы заменяются правами донора целиком.
	*   Необратимо.
	*
	*   ===== Секции прав (BEGIN: RIGHTS_SECTION) =====
	*     RIGHTS_SECTION_TITLE            — заголовок секции, ставится
	*                                       в PHP перед parse соответствующей
	*                                       группы строк (Core &amp; Modules,
	*                                       Module <Title> Structure,
	*                                       Plugins).
	*
	*   ===== Строка матрицы (BEGIN: RIGHTS_ROW) =====
	*     ADMIN_RIGHTS_ROW_ICON           — HTML-иконка объекта
	*                                       (расширения или категории).
	*                                       Для admin/message/structure —
	*                                       пустая строка, в шаблоне
	*                                       подставляется иконка
	*                                       по умолчанию
	*                                       ({PHP.cfg.icons_dir}/default/default.png);
	*     ADMIN_RIGHTS_ROW_LINK           — URL объекта:
	*                                       admin/message/structure — '#'
	*                                       (или cot_url('admin') для
	*                                       admin);
	*                                       модуль — карточка расширения
	*                                       (m=extensions&a=details&mod=…);
	*                                       структура — редактирование
	*                                       категории
	*                                       (m=structure&n=<area>&al=<code>);
	*                                       плагин — карточка
	*                                       (m=extensions&a=details&pl=…);
	*     ADMIN_RIGHTS_ROW_TITLE          — заголовок:
	*                                       admin → Administration;
	*                                       message → Messages;
	*                                       structure → Structure;
	*                                       модуль → имя расширения
	*                                       (cot_get_extensionparams);
	*                                       категория → tpath
	*                                       (или код, если tpath пуст);
	*                                       плагин → имя расширения;
	*     ADMIN_RIGHTS_ROW_RIGHTSBYITEM   — URL детального редактора
	*                                       прав по этому объекту
	*                                       (m=rightsbyitem&ic=<auth_code>&io=<auth_option>);
	*     ADMIN_RIGHTS_ROW_USER           — ссылка на пользователя,
	*                                       который последним сохранил
	*                                       права по этой строке
	*                                       (cot_build_user(auth_setbyuserid,
	*                                       user_name)); если user_name
	*                                       пуст, отображается
	*                                       «ID#: <auth_setbyuserid>»;
	*     ADMIN_RIGHTS_ROW_PRESERVE       — в НЕрасширенном режиме —
	*                                       набор <input type="hidden"
	*                                       name="auth[code][option][2|3|4|5]"
	*                                       value="1"> для тех битов 2–5,
	*                                       что уже установлены в
	*                                       auth_rights. Эти скрытые поля
	*                                       сохраняют значения битов 2–5
	*                                       при сохранении в обычном
	*                                       режиме (когда они не выводятся
	*                                       как чекбоксы). В расширенном
	*                                       режиме тег не заполняется;
	*     ADMIN_RIGHTS_ROW_ICO            — legacy-иконка при
	*                                       $cfg['legacyMode'] = true
	*                                       (в стандартной вёрстке cotcp
	*                                       не выводится).
	*
	*   ===== Ячейки прав (BEGIN: RIGHTS_ROW_ITEMS) =====
	*   В строке парсится столько вложенных блоков RIGHTS_ROW_ITEMS,
	*   сколько битов в текущем режиме:
	*     обычный режим   — 4 блока: R, W, 1, A
	*                       (биты 2, 3, 4, 5 сохраняются скрытыми
	*                        полями через ADMIN_RIGHTS_ROW_PRESERVE);
	*     advanced=1      — 8 блоков: R, W, 1, 2, 3, 4, 5, A.
	*
	*   Теги:
	*     ADMIN_RIGHTS_ROW_ITEMS_NAME     — имя скрытого/чекбокса
	*                                       (auth[<auth_code>][<auth_option>][<бит>]);
	*     ADMIN_RIGHTS_ROW_ITEMS_LOCKED   — true, если бит заблокирован
	*                                       (auth_rights_lock & бит);
	*     ADMIN_RIGHTS_ROW_ITEMS_STATE    — true, если бит установлен
	*                                       (auth_rights & бит);
	*     ADMIN_RIGHTS_ROW_ITEMS_CHECKED  — строка " checked=\"checked\""
	*                                       или пусто; используется при
	*                                       ручной сборке чекбокса в
	*                                       шаблоне;
	*     ADMIN_RIGHTS_ROW_ITEMS_DISABLED — строка " disabled=\"disabled\""
	*                                       или пусто.
	*
	*   Логика отрисовки в шаблоне (три ветки IF):
	*     locked && state   → скрытый <input value="1"> +
	*                         иконка {PHP.R.admin_icon_discheck1};
	*     locked && !state  → иконка {PHP.R.admin_icon_discheck0};
	*     !locked           → <input type="checkbox"> с
	*                         CHECKED и DISABLED из PHP.
	*   Для заблокированного, но установленного бита скрытое поле
	*   гарантирует, что значение не потеряется при сохранении.
	*
	*   Ассigned, но в стандартной вёрстке cotcp НЕ используется:
	*     ADMIN_RIGHTS_ROW_ITEMS_CHECK    — HTML чекбокса через
	*                                       cot_checkbox(); в самом PHP
	*                                       оставлен комментарий, что
	*                                       его использование может
	*                                       вызывать Warning
	*                                       «Input variables exceeded 1000»
	*                                       при большом числе строк,
	*                                       поэтому рекомендуется не
	*                                       использовать.
	*     ADMIN_RIGHTS_ADV_COLUMNS        — число колонок прав в текущем
	*                                       режиме (8 или 4);
	*     ADMIN_RIGHTS_4ADV_COLUMNS       — 4 + ADV_COLUMNS.
	*
	*   ===== Нижняя панель =====
	*     Кнопка «Ещё» ({PHP.L.More}) — переход по
	*     {ADMIN_RIGHTS_ADVANCED_URL} в расширенный режим.
	*     Кнопка «Обновить» ({PHP.L.Update}) — submit основной формы.
	*
	*   ===== Маркер шаблона =====
	*   В самом низу MAIN выводится статический блок:
	*       <div class="alert alert-info" role="alert">admin.rights.tpl</div>
	*   Это статическая строка, не тег из PHP (аналогично
	*   admin.infos.tpl).
	*
	*   ===== BEGIN: RIGHTS_HELP (отдельный верхнеуровневый блок) =====
	*   В файле объявлен как самостоятельный блок ПОСЛЕ MAIN
	*   (END: MAIN  …  BEGIN: RIGHTS_HELP …  END: RIGHTS_HELP ).
	*   Парсится отдельно: $t->parse('RIGHTS_HELP');
	*   $adminHelp = $t->text('RIGHTS_HELP');
	*   Поэтому выводится НЕ в MAIN, а в admin.tpl в блоке
	*   справки с id="cotcp-help-block".
	*
	*   Содержимое RIGHTS_HELP (в шаблоне cotcp):
	*     Иконки и подписи {PHP.R.admin_icon_auth_r} … {PHP.R.admin_icon_auth_a}
	*     с подписями {PHP.L.Read}, {PHP.L.Write}, {PHP.L.Custom} #N,
	*     {PHP.L.Administration}.
	*     Иконки 2, 3, 4, 5 выводятся только в расширенном режиме
	*     (IF {PHP.advanced}).
	*     Ниже — пользовательский текст справки
	*     {PHP.L.cotcp_admhelp_rights} (ключ из lang-файла темы cotcp,
	*     расширяющий стандартную справку ядра).
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.rights.php):
	*   • Доступ: одновременно cot_auth('users','a') и
	*     cot_auth('admin','a','A'). Суперадминам (maingrp = 5)
	*     auth_read / auth_write / isadmin принудительно
	*     выставляются в true.
	*   • Группа с grp_skiprights > 0 не редактируется —
	*     cot_error("«name». <L['adm_group_has_no_rights']>") и
	*     редирект на m=users. То есть для групп с флагом
	*     «Пропускать права» эта страница недоступна.
	*   • Копирование прав (ncopyrightsconf) выполняется ТОЛЬКО при
	*     одновременном выполнении:
	*       ncopyrightsconf = 1,
	*       $cot_groups[$ncopyrightsfrom]['name'] не пуст,
	*       $g > 5.
	*     Для групп 1–5 копирование игнорируется — можно только менять
	*     права вручную.
	*   • Обновление матрицы: изменение каждой строки выполняется через
	*     UPDATE по auth_id, если текущая маска отличается от новой.
	*     Перед UPDATE PHP вычисляет старую маску из БД и сравнивает
	*     с новой (собранной из POST $auth[code][option][бит]).
	*     При совпадении UPDATE не выполняется (запись не обновляется).
	*   • В конце любого изменения: cot_auth_reorder() (пересортировка
	*     таблицы auth), cot_auth_clear('all') (сброс кэша прав
	*     пользователей и гостевого кэша), затем cot_redirect на URL
	*     вида m=rights&g=<g>[&advanced=1].
	*   • После копирования прав и после обновления матрицы пишется
	*     запись в лог через cot_log с группой 'adm' и событием
	*     'user_groups_rights' (add/update).
	*   • При a=update ветка с копированием прав выполняется РАНЬШЕ
	*     ветки с матрицей. Одновременное указание ncopyrightsconf
	*     и обычных чекбоксов приводит к копированию прав (матрица
	*     не обрабатывается).
	*   • Заголовок секции структуры формируется по смене
	*     structure_area: каждая новая area даёт новую секцию.
	*     Заголовок последней секции структуры ставится через
	*     ExtensionsHelper::getTitle($area).
	*   • Порядок строк:
	*       Core+Modules — ORDER BY auth_code ASC;
	*       Structure    — ORDER BY structure_area ASC,
	*                      structure_path ASC;
	*       Plugins      — ORDER BY auth_option ASC.
	*   • Перед разбором матрицы PHP предзагружает lang-файлы всех
	*     модулей (foreach $cot_modules …). Это нужно для корректного
	*     отображения названий модулей и категорий.
	*   • Строковое значение auth_rights_lock полностью управляет
	*     disabled/скрытием чекбоксов. Снять замок через эту страницу
	*     нельзя — только изменением БД (замок ставится при установке
	*     расширения и имеет смысл «зафиксированного администратором
	*     решения»).
	*   • В НЕрасширенном режиме сохранение скрытых битов 2–5
	*     работает через ADMIN_RIGHTS_ROW_PRESERVE. Без этого тега
	*     биты 2–5 у зарегистрированных прав были бы обнулены при
	*     сохранении — PHP собирает маску только из POST-данных.
	*     Удалять {ADMIN_RIGHTS_ROW_PRESERVE} из шаблона нельзя,
	*     если права с битами 2–5 должны сохраняться в обычном
	*     режиме.
	*
	* Хуки (в system/admin/admin.rights.php):
	*   admin.rights.first            — после проверки группы и
	*                                   grp_skiprights, до обработки
	*                                   a=update;
	*   admin.rights.update           — внутри a=update, после
	*                                   подготовки $items (JSON или из
	*                                   БД), до веток копирования прав
	*                                   и матрицы;
	*   admin.rights.main             — после $jj = 1, до построения
	*                                   breadcrumb и начала выборки
	*                                   объектов;
	*   admin.rights.end              — после секции Plugins, до
	*                                   cot_display_messages;
	*   admin.rights.tags             — после assign
	*                                   ADMIN_RIGHTS_FORM_URL,
	*                                   ADMIN_RIGHTS_FORM_ITEMS,
	*                                   ADMIN_RIGHTS_ADVANCED_URL,
	*                                   ADMIN_RIGHTS_SELECTBOX_GROUPS;
	*                                   до $t->parse('MAIN') и
	*                                   $t->parse('RIGHTS_HELP').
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
<div class="gradient-border p-4 mb-5">
	<h2><i class="fa-solid fa-user-lock fa-xl me-2 text-warning"></i>{PHP.L.cotcp_rights_page_title}</h2>
	<p>{PHP.L.cotcp_rights_page_desc}</p>
</div>

<!-- IF {PHP|cot_plugin_active('cotcp')} -->
<!-- ==== Карточка группы ==== -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
		
        <!-- Заголовок: иконка + имя + бейджи -->
        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <!-- IF {ADMIN_RIGHTS_GROUP_ICON} -->
            <img src="{ADMIN_RIGHTS_GROUP_ICON}" alt="" class="rounded" style="width:42px;height:42px;object-fit:cover;">
            <!-- ELSE -->
            <div class="rounded bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                <i class="fa-solid fa-users text-secondary"></i>
			</div>
            <!-- ENDIF -->
			
            <div class="flex-grow-1 min-w-0">
                <h2 class="h5 mb-0 text-truncate">
                    <a href="{ADMIN_RIGHTS_GROUP_URL}" class="text-decoration-none">{ADMIN_RIGHTS_GROUP_NAME}</a>
                    <span class="text-muted small">#{ADMIN_RIGHTS_GROUP_ID}</span>
				</h2>
                <!-- IF {ADMIN_RIGHTS_GROUP_TITLE} AND {ADMIN_RIGHTS_GROUP_TITLE} != {ADMIN_RIGHTS_GROUP_NAME} -->
                <div class="small text-muted">{ADMIN_RIGHTS_GROUP_TITLE}</div>
                <!-- ENDIF -->
			</div>
			
            <div class="d-flex flex-wrap gap-2">
                <span class="badge text-bg-primary" title="{PHP.L.cotcp_rights_group_level}">
                    <i class="fa-solid fa-layer-group me-1"></i>Lvl {ADMIN_RIGHTS_GROUP_LEVEL}
				</span>
                <span class="badge text-bg-info" title="{PHP.L.cotcp_rights_group_users}">
                    <i class="fa-solid fa-user-group me-1"></i>{ADMIN_RIGHTS_GROUP_USERS_COUNT}
				</span>
                <span class="badge text-bg-success" title="{PHP.L.cotcp_rights_group_auth_count}">
                    <i class="fa-solid fa-key me-1"></i>{ADMIN_RIGHTS_GROUP_AUTH_COUNT}
				</span>
                <!-- IF {ADMIN_RIGHTS_GROUP_HIDDEN} -->
                <span class="badge text-bg-secondary"><i class="fa-solid fa-eye-slash me-1"></i>{PHP.L.Hidden}</span>
                <!-- ENDIF -->
                <!-- IF {ADMIN_RIGHTS_GROUP_IS_ADVANCED} -->
                <span class="badge text-bg-danger"><i class="fa-solid fa-road-circle-exclamation me-1"></i>{PHP.L.cotcp_rights_advanced_mode}</span>
                <!-- ENDIF -->
			</div>
		</div>
		
        <!-- Описание -->
        <!-- IF {ADMIN_RIGHTS_GROUP_DESC} -->
        <p class="text-muted mb-3">{ADMIN_RIGHTS_GROUP_DESC}</p>
        <!-- ENDIF -->
		
        <div class="row g-3 align-items-center">
            <!-- Последний, кто правил права -->
            <div class="col-md-8">
                <div class="small text-muted">
                    <i class="fa-solid fa-user-pen me-1"></i>{PHP.L.cotcp_rights_group_last_user}:
                    <!-- IF {ADMIN_RIGHTS_GROUP_LAST_USER_ID} -->
                    {ADMIN_RIGHTS_GROUP_LAST_USER}
                    <!-- ELSE -->
                    <span class="text-muted">—</span>
                    <!-- ENDIF -->
				</div>
			</div>
			
            <!-- Кнопки действий -->
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <a href="{ADMIN_RIGHTS_GROUP_EDIT_URL}" class="btn btn-sm btn-outline-secondary" title="{PHP.L.Edit}">
                        <i class="fa-solid fa-pen me-1"></i>{PHP.L.Edit}
					</a>
                    <a href="{ADMIN_RIGHTS_GROUP_URL}" class="btn btn-sm btn-outline-primary" title="{PHP.L.Open}">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>{PHP.L.Open}
					</a>
				</div>
			</div>
		</div>
		
	</div>
</div>
<!-- ==== /Карточка группы ==== -->
<!-- ENDIF -->


{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<form name="saverights" id="saverights" action="{ADMIN_RIGHTS_FORM_URL}" method="post" class="ajax">
	
    {ADMIN_RIGHTS_FORM_ITEMS} 
	
    <!-- IF {PHP.g} > 5 -->
	<div class="d-flex align-items-center my-4">
		<hr class="flex-grow-1">
		<div class="fw-semibold text-muted text-uppercase mx-2">
			<i class="fa-solid fa-triangle-exclamation fa-xl"></i>
		</div>
		<hr class="flex-grow-1">
	</div>
	<div class="card border-0 shadow-sm mb-4">
		<div class="card-body">
			<div class="row align-items-center g-2 py-3">
				<div class="col-12 col-lg-6">
					<div class="d-flex flex-wrap align-items-center gap-3">
						<div class="d-flex align-items-center gap-2">
							<input type="checkbox" class="cotcp-checkbox" id="ncopyrightsconf" name="ncopyrightsconf" />
							<label class="cotcp-checkbox-label mb-0" for="ncopyrightsconf"></label>
							<label class="form-check-label mb-0" for="ncopyrightsconf">{PHP.L.adm_copyrightsfrom}</label>
						</div>
						<div class="flex-grow-1" style="min-width:200px;max-width:280px;">
							{ADMIN_RIGHTS_SELECTBOX_GROUPS}
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-6 text-lg-end">
					<button type="submit" class="btn btn-danger" title="{PHP.L.cotcp_submit_update_btn_warning_hint}">
						<i class="fa-regular fa-circle-check fa-xl me-2"></i>{PHP.L.Update}
					</button>
				</div>
			</div>
			<div class="alert alert-warning d-flex gap-2 align-items-start mb-3" role="alert">
				<div>
					<div class="fw-semibold mb-1">{PHP.L.cotcp_rights_copy_title}</div>
					<div class="small">{PHP.L.cotcp_rights_copy_desc}</div>
				</div>
			</div>
		</div>
	</div>
	<div class="d-flex align-items-center my-4">
		<hr class="flex-grow-1">
		<div class="fw-semibold text-muted text-uppercase mx-2">
			<i class="fa-solid fa-triangle-exclamation fa-xl"></i>
		</div>
		<hr class="flex-grow-1">
	</div>
    <!-- ENDIF -->
	
	<!-- BEGIN: RIGHTS_SECTION -->
	<div class="block">
		<div class="d-flex align-items-center my-4">
			<hr class="flex-grow-1">
			<div class="fw-semibold text-muted text-uppercase mx-2">
				<h2>{RIGHTS_SECTION_TITLE}:</h2>
			</div>
			<hr class="flex-grow-1">
		</div>
		
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th style="width:56px;" rowspan="2"></th>
						<th style="max-width:360px;" rowspan="2">{PHP.L.Section}</th>
						<th class="" colspan="{ADMIN_RIGHTS_ADV_COLUMNS}">{PHP.L.Rights}</th>
						<th class="" rowspan="2">{PHP.L.adm_rightspergroup}</th>
						<th class="" rowspan="2">{PHP.L.adm_setby}</th>
					</tr>
					<tr>
						<th class="table-success">{PHP.R.admin_icon_auth_r}</th>
						<th class="table-warning">{PHP.R.admin_icon_auth_w}</th>
						<th class="">{PHP.R.admin_icon_auth_1}</th>
						<!-- IF {PHP.advanced} -->
						<th class="">{PHP.R.admin_icon_auth_2}</th>
						<th class="">{PHP.R.admin_icon_auth_3}</th>
						<th class="">{PHP.R.admin_icon_auth_4}</th>
						<th class="">{PHP.R.admin_icon_auth_5}</th>
						<!-- ENDIF -->
						<th class="table-danger">{PHP.R.admin_icon_auth_a}</th>
					</tr>
				</thead>
				<tbody>
					<!-- BEGIN: RIGHTS_ROW -->
					<tr>
						<td style="width:56px;">
							<!-- IF {ADMIN_RIGHTS_ROW_ICON} -->
							{ADMIN_RIGHTS_ROW_ICON}
							<!-- ELSE -->
							<img src="{PHP.cfg.icons_dir}/default/default.png" alt="" />
							<!-- ENDIF -->
						</td>
						<td style="max-width:360px;">
							<a href="{ADMIN_RIGHTS_ROW_LINK}">{ADMIN_RIGHTS_ROW_TITLE}</a>
						</td>
						<!-- BEGIN: RIGHTS_ROW_ITEMS -->
						<td class="">
							<!-- IF {ADMIN_RIGHTS_ROW_ITEMS_LOCKED} AND {ADMIN_RIGHTS_ROW_ITEMS_STATE} -->
							<input type="hidden" name="{ADMIN_RIGHTS_ROW_ITEMS_NAME}" value="1" />
							<span title="{PHP.L.cotcp_rights_locked_on}" data-bs-toggle="tooltip">{PHP.R.admin_icon_discheck1}</span>
							<!-- ENDIF -->
							<!-- IF {ADMIN_RIGHTS_ROW_ITEMS_LOCKED} AND !{ADMIN_RIGHTS_ROW_ITEMS_STATE} -->
							<span title="{PHP.L.cotcp_rights_locked_off}" data-bs-toggle="tooltip">{PHP.R.admin_icon_discheck0}</span>
							<!-- ENDIF -->
							<!-- IF !{ADMIN_RIGHTS_ROW_ITEMS_LOCKED} -->
							<input type="checkbox" class="cotcp-checkbox" id="{ADMIN_RIGHTS_ROW_ITEMS_NAME}" name="{ADMIN_RIGHTS_ROW_ITEMS_NAME}"{ADMIN_RIGHTS_ROW_ITEMS_CHECKED}{ADMIN_RIGHTS_ROW_ITEMS_DISABLED} />
							<label class="cotcp-checkbox-label" for="{ADMIN_RIGHTS_ROW_ITEMS_NAME}" data-bs-toggle="tooltip"
							title="<!-- IF {ADMIN_RIGHTS_ROW_ITEMS_STATE} -->{PHP.L.cotcp_rights_toggle_off}<!-- ELSE -->{PHP.L.cotcp_rights_toggle_on}<!-- ENDIF -->">
							</label>
							<!-- ENDIF -->
						</td>
						<!-- END: RIGHTS_ROW_ITEMS -->
						<td class="">
							<!-- IF {ADMIN_RIGHTS_ROW_RIGHTSBYITEM} -->
							<a title="{PHP.L.Rights}" href="{ADMIN_RIGHTS_ROW_RIGHTSBYITEM}" class="button">{PHP.L.Rights}</a>
							<!-- ENDIF -->
							<!-- IF {ADMIN_RIGHTS_ROW_LINK} -->
							<a title="{PHP.L.Rights}" href="{ADMIN_RIGHTS_ROW_LINK}" class="button special">{PHP.L.Open}</a>
							<!-- ENDIF -->
						</td>
						<td class="">{ADMIN_RIGHTS_ROW_USER}  {ADMIN_RIGHTS_ROW_PRESERVE}</td>
					</tr>
					<!-- END: RIGHTS_ROW -->
				</tbody>
			</table>
		</div>
	</div>
	<!-- END: RIGHTS_SECTION -->
	<div class="card border-0 shadow-sm my-4">
		<div class="card-body">	
			<div class="row align-items-center g-2">
				<div class="col-12 col-lg-6">
					<a href="{ADMIN_RIGHTS_ADVANCED_URL}" 
					class="btn btn-danger" 
					title="{PHP.L.cotcp_rights_advanced_mode_hint}"
					data-bs-toggle="tooltip">
						<i class="fa-solid fa-road-circle-exclamation fa-xl me-2"></i>
						{PHP.L.cotcp_rights_advanced_mode}
					</a>
				</div>
				<div class="col-12 col-lg-6 text-lg-end">
					<button type="submit" 
					class="btn btn-lg btn-warning" 
					title="{PHP.L.cotcp_submit_update_btn_warning_hint}"
					data-bs-toggle="tooltip">
						<i class="fa-regular fa-circle-check fa-xl me-2"></i>{PHP.L.Update}
					</button>
				</div>
			</div>
		</div>
	</div>	
</form>

<!-- IF {PHP.cfg.debug_mode} AND {PHP.usr.isadmin} -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->
<style>
	/* Подсветка колонок R / W / A — в тон th */
	#saverights .table tbody tr > td:nth-child(3)       { background-color: #b1fdda4d; } /* R — success */
	#saverights .table tbody tr > td:nth-child(4)       { background-color: #ffc2006b; } /* W — warning */
	#saverights .table tbody tr > td:nth-last-child(3)  { background-color: #ff2b3e85; } /* A — danger  */
</style>
<!-- END: MAIN -->

<!-- BEGIN: RIGHTS_HELP -->
<div class="py-3">
    <p class="mb-2">{PHP.R.admin_icon_auth_r} {PHP.L.Read}</p>
    <p class="mb-2">{PHP.R.admin_icon_auth_w} {PHP.L.Write}</p>
    <p class="mb-2">{PHP.R.admin_icon_auth_1} {PHP.L.Custom} #1</p>
    <!-- IF {PHP.advanced} -->
    <p class="mb-2">{PHP.R.admin_icon_auth_2} {PHP.L.Custom} #2</p>
    <p class="mb-2">{PHP.R.admin_icon_auth_3} {PHP.L.Custom} #3</p>
    <p class="mb-2">{PHP.R.admin_icon_auth_4} {PHP.L.Custom} #4</p>
    <p class="mb-2">{PHP.R.admin_icon_auth_5} {PHP.L.Custom} #5</p>
    <!-- ENDIF -->
    <p class="mb-2">{PHP.R.admin_icon_auth_a} {PHP.L.Administration}</p>
</div>
<hr class="my-3">
<div class="py-2">
    {PHP.L.cotcp_admhelp_rights}
</div>



<!-- END: RIGHTS_HELP -->