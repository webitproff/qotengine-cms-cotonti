<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.rightsbyitem.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.rightsbyitem.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.rightsbyitem.php
	* Назначение:
	*   Шаблон детального редактора прав по ОДНОМУ объекту. В отличие
	*   от admin.rights.tpl (объекты варьируются, группа фиксирована),
	*   здесь всё наоборот: объект (extension + option) зафиксирован
	*   параметрами URL ic/io, а строки матрицы — это ГРУППЫ
	*   пользователей. Позволяет править маску прав (битовую)
	*   выбранного объекта для всех групп с grp_skiprights = 0
	*   одновременно, в обычном или расширенном режиме.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/rightsbyitem?ic=page&io=news
	*   ПРИМЕР https://abuyfile.com/ru/admin/rightsbyitem?ic=page&io=news&advanced=1
	*   ПРИМЕР https://abuyfile.com/ru/admin/rightsbyitem?ic=plug&io=payordersmarket
	*   ПРИМЕР https://abuyfile.com/ru/admin/rightsbyitem?ic=admin&io=a
	*
	* Основные параметры URL:
	*   m=rightsbyitem         — редактор прав по объекту;
	*   ic=<auth_code>         — код объекта (auth_code). Типичные
	*                            значения: 'admin', 'message',
	*                            'structure', 'plug', <код модуля>
	*                            (page, forums, users, …);
	*   io=<auth_option>       — опция объекта (auth_option):
	*                            'a' для верхнеуровневых прав
	*                            расширения/ядра, код категории для
	*                            прав по конкретной категории
	*                            структуры;
	*   advanced=1             — расширенный режим: показ и
	*                            редактирование битов 1–5 в дополнение
	*                            к R/W/A;
	*   a=update               — POST-сохранение: auth[groupId][bit]
	*                            и опционально items (JSON).
	*
	* Основные теги шаблона:
	*
	*   ===== Общие =====
	*     ADMIN_RIGHTSBYITEM_TITLE         — заголовок страницы:
	*                                        «Rights» (по умолчанию)
	*                                        или «Rights: <itemTitle>»
	*                                        для модификаций, у которых
	*                                        определён $title в PHP
	*                                        (для page/plug — с именем
	*                                        расширения или категории).
	*     ADMIN_RIGHTSBYITEM_FORM_URL      — action основной формы
	*                                        (m=rightsbyitem&ic=…&io=…
	*                                        &a=update [+advanced=1]);
	*     ADMIN_RIGHTSBYITEM_FORM_ITEMS    — HTML-строка, выводимая
	*                                        до разметки; в PHP
	*                                        присваивается пустой
	*                                        строкой. Оставлен для
	*                                        AJAX-сценариев (когда JS
	*                                        подставляет JSON-список
	*                                        выбранных групп);
	*     ADMIN_RIGHTSBYITEM_ADVANCED_URL  — URL перехода в
	*                                        расширенный режим
	*                                        (m=rightsbyitem&ic=…&io=…
	*                                        &advanced=1);
	*     ADMIN_RIGHTSBYITEM_ADV_COLUMNS   — число битов, реально
	*                                        показанных как столбцы:
	*                                        8 при advanced=1; иначе 3;
	*                                        иначе 4 если ic=='page';
	*                                        (значение присваивается в
	*                                        PHP, но в стандартной
	*                                        вёрстке cotcp НЕ
	*                                        используется);
	*     ADMIN_RIGHTSBYITEM_4ADV_COLUMNS  — 4 + ADV_COLUMNS;
	*                                        тоже только в PHP
	*                                        (в вёрстке cotcp
	*                                        не используется).
	*
	*   ===== Строка матрицы (BEGIN: RIGHTSBYITEM_ROW) =====
	*   Одна строка = одна группа. Иконка в строке — статическая
	*   картинка <img src="{PHP.cfg.icons_dir}/default/modules/users.png">,
	*   никакого per-row icon в PHP нет.
	*
	*     ADMIN_RIGHTSBYITEM_ROW_TITLE     — имя группы
	*                                        (grp_name);
	*     ADMIN_RIGHTSBYITEM_ROW_LINK      — URL перехода к
	*                                        редактору прав этой группы
	*                                        (m=rights&g=<groupId>).
	*                                        Используется как в колонке
	*                                        «Группа», так и во второй
	*                                        кнопке «Rights» в колонке
	*                                        действий;
	*     ADMIN_RIGHTSBYITEM_ROW_JUMPTO    — публичный URL списка
	*                                        участников группы
	*                                        (users?g=<groupId>);
	*                                        кнопка «Open»;
	*     ADMIN_RIGHTSBYITEM_ROW_USER      — ссылка на пользователя,
	*                                        который последним правил
	*                                        права по этой строке
	*                                        (cot_build_user(auth_setbyuserid,
	*                                        user_name)); если user_name
	*                                        пуст — «ID#: <id>»;
	*     ADMIN_RIGHTSBYITEM_ROW_PRESERVE  — в НЕрасширенном режиме —
	*                                        набор скрытых <input
	*                                        type="hidden"
	*                                        name="auth[groupId][2|3|4|5]"
	*                                        value="1"> для тех битов
	*                                        2–5, что уже установлены
	*                                        в auth_rights. Сохраняет
	*                                        значения битов 2–5 при
	*                                        сохранении в обычном
	*                                        режиме. В расширенном
	*                                        режиме тег не
	*                                        заполняется.
	*
	*   ===== Ячейки прав (BEGIN: ROW_ITEMS) =====
	*   В строке парсится по одному блоку ROW_ITEMS на каждый
	*   бит, реально выводимый в текущем режиме (см. правила
	*   ниже). Значения, которые НЕ выводятся, но сохранены в БД,
	*   идут через ROW_PRESERVE.
	*
	*     ADMIN_RIGHTSBYITEM_ROW_ITEMS_NAME     — имя чекбокса или
	*                                             скрытого поля
	*                                             (auth[groupId][бит]);
	*     ADMIN_RIGHTSBYITEM_ROW_ITEMS_LOCKED   — true, если бит
	*                                             зафиксирован
	*                                             (auth_rights_lock
	*                                             & бит);
	*     ADMIN_RIGHTSBYITEM_ROW_ITEMS_STATE    — true, если бит
	*                                             установлен
	*                                             (auth_rights & бит);
	*     ADMIN_RIGHTSBYITEM_ROW_ITEMS_CHECKED  — строка
	*                                             " checked=\"checked\""
	*                                             или пусто;
	*     ADMIN_RIGHTSBYITEM_ROW_ITEMS_DISABLED — строка
	*                                             " disabled=\"disabled\""
	*                                             или пусто.
	*
	*   Логика отрисовки в шаблоне (три ветки IF):
	*     locked && state   → скрытый <input value="1"> +
	*                         иконка {PHP.R.admin_icon_discheck1};
	*     locked && !state  → иконка {PHP.R.admin_icon_discheck0};
	*     !locked           → <input type="checkbox"> с
	*                         CHECKED и DISABLED из PHP.
	*
	*   ===== BEGIN: RIGHTSBYITEM_HELP (отдельный верхнеуровневый блок) =====
	*   В файле объявлен как самостоятельный блок ПОСЛЕ MAIN
	*   ( END: MAIN  …  BEGIN: RIGHTSBYITEM_HELP …
	*    END: RIGHTSBYITEM_HELP ).
	*   Парсится отдельно: $t->parse('RIGHTSBYITEM_HELP');
	*   $adminHelp = $t->text('RIGHTSBYITEM_HELP');
	*   Поэтому выводится НЕ в MAIN, а в admin.tpl внутри блока
	*   справки с id="cotcp-help-block".
	*
	*   Содержимое блока:
	*     Строки-легенды с иконками {PHP.R.admin_icon_auth_r},
	*     {PHP.R.admin_icon_auth_w}, {PHP.R.admin_icon_auth_1},
	*     {PHP.R.admin_icon_auth_a} и подписями {PHP.L.Read},
	*     {PHP.L.Write}, {PHP.L.Administration}.
	*     Подписи для бита 1 используется тег {PHP.l_custom1} —
	*     это глобальная PHP-переменная $l_custom1, которую
	*     admin.rightsbyitem.php присваивает ПЕРЕД вызовом
	*     cot_rights_parseline():
	*         $l_custom1 = ($ic == 'page')
	*             ? Cot::$L['Download']
	*             : Cot::$L['Custom'] . ' #1';
	*     То есть для объекта Pages (ic=page) бит 1 подписан
	*     «Download», для всех остальных — «Custom #1».
	*     Показ строки бита 1 обёрнут в IF:
	*         {PHP.advanced} OR {PHP.ic} == 'page'
	*     Показ строк битов 2, 3, 4, 5 обёрнут в IF {PHP.advanced}.
	*
	*     ВАЖНО: в этом шаблоне блок RIGHTSBYITEM_HELP НЕ
	*     дополняется ключом {PHP.L.cotcp_admhelp_rights} (в
	*     отличие от admin.rights.tpl). Стандартная справка ядра
	*     выводится как есть, без расширения темы cotcp.
	*
	*   ===== Маркер шаблона =====
	*   В конце MAIN присутствует статический блок:
	*       <div class="alert alert-info" role="alert">admin.rightsbyitem.tpl</div>
	*   Это литеральная строка (имя шаблона), не assign из PHP
	*   (аналогично admin.infos.tpl и admin.rights.tpl).
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.rightsbyitem.php):
	*   • Доступ: одновременно cot_auth('users','a') и
	*     cot_auth('admin','a','A'). Суперадминам (maingrp = 5)
	*     auth_read / auth_write / isadmin принудительно
	*     выставляются в true.
	*   • Объект с заданными ic/io обязан существовать в auth для
	*     хотя бы одной группы — иначе cot_die($sql->rowCount() == 0)
	*     (фактически страница 404/пустая).
	*   • Строки матрицы: только группы с grp_skiprights = 0.
	*     Порядок: ORDER BY grp_level DESC, grp_id DESC.
	*   • Видимые биты по режимам:
	*       обычный (advanced = 0) и ic != 'page':
	*         видимы R, W, A;
	*         бит 1 скрыт, но сохраняется через ROW_PRESERVE
	*         (если установлен в БД);
	*         биты 2–5 скрыты, сохраняются через ROW_PRESERVE;
	*       обычный и ic == 'page':
	*         видимы R, W, 1 (подпись «Download»), A;
	*         биты 2–5 скрыты, сохраняются через ROW_PRESERVE;
	*       расширенный (advanced = 1) и ic != 'page':
	*         видимы R, W, 1 («Custom #1»), 2, 3, 4, 5, A;
	*       расширенный и ic == 'page':
	*         видимы R, W, 1 («Download»), 2, 3, 4, 5, A.
	*     Это соответствует условиям в cot_rights_parseline():
	*       бит 1 попадает в $mn (видимые) если advanced
	*       или ic=='page'; иначе в $rv (скрытые/preserve);
	*       биты 2–5 в $mn только при advanced; иначе $rv.
	*   • Обновление (a=update):
	*       1. $items — либо JSON из POST items, либо
	*          подгружается из БД по всем группам
	*          (grp_skiprights = 0, ORDER BY grp_level DESC,
	*          grp_id DESC).
	*       2. Для каждой группы вычисляется $mask: сумма
	*          cot_auth_getvalue(бит) по всем установленным
	*          чекбоксам auth[groupId][…].
	*       3. Читается oldRights по auth_id (grp, ic, io).
	*       4. UPDATE выполняется ТОЛЬКО если oldRights не пуст
	*          и oldRights['auth_rights'] != $mask.
	*          Поля UPDATE: auth_rights = $mask,
	*          auth_setbyuserid = текущий админ.
	*       5. После цикла: cot_auth_reorder() (пересортировка
	*          таблицы auth), cot_auth_clear('all') (сброс кэша
	*          прав всех пользователей и гостевого кэша).
	*       6. cot_message('Updated'),
	*          cot_log('Updated rights for <ic> "<io>"',
	*          'adm','user_groups_rights','update').
	*       7. cot_redirect на m=rightsbyitem&ic=…&io=…
	*          [+advanced=1].
	*   • Права пользователя, устанавливающего значения,
	*     записываются в auth_setbyuserid и выводятся в
	*     ROW_USER. Если пользователь был удалён, выводится
	*     «ID#: <auth_setbyuserid>» (cot_build_user делает
	*     это автоматически).
	*   • Иконка строки — статическая <img> users.png.
	*     PHP не присваивает ADMIN_RIGHTSBYITEM_ROW_ICON.
	*
	* Хуки (в system/admin/admin.rightsbyitem.php):
	*   admin.rightsbyitem.first       — после создания $t и до
	*                                    обработки a=update;
	*   admin.rightsbyitem.update      — внутри a=update, после
	*                                    разбора $items и до цикла
	*                                    UPDATE-ей;
	*   admin.rightsbyitem.case        — после запроса строк и
	*                                    cot_die, до построения
	*                                    $adminPath и $title
	*                                    (может подменить $title /
	*                                    $adminPath для своих
	*                                    auth_code);
	*   admin.rightsbyitem.tags        — перед финальным
	*                                    $t->parse('MAIN') и
	*                                    $t->parse('RIGHTSBYITEM_HELP').
	*
	* Отличия от admin.rights.tpl:
	*   • rights.tpl  — одна ГРУППА, много объектов (строки = объекты).
	*   • rightsbyitem.tpl — один ОБЪЕКТ, много групп (строки = группы).
	*   • В rights.tpl  справка расширяется текстом темы
	*     ({PHP.L.cotcp_admhelp_rights}) — в rightsbyitem.tpl
	*     справка стандартная, без расширения cotcp.
	*   • В rights.tpl  есть отдельный столбец «Раздел» с заголовком
	*     объекта, у rightsbyitem такого нет — объект виден в
	*     заголовке страницы ({ADMIN_RIGHTSBYITEM_TITLE}).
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
	<h2><i class="fa-solid fa-house-lock fa-xl me-2 text-success"></i>{PHP.L.cotcp_rightsbyitem_page_title}</h2>
	<p>{PHP.L.cotcp_rightsbyitem_page_desc}</p>
</div>

<!-- IF {PHP|cot_plugin_active('cotcp')} -->
<!-- ==== Карточка объекта ==== -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
		
		<div class="row g-3 align-items-center mb-3">
			<div class="col-12 col-sm-auto text-center text-sm-start">
				<!-- IF {ADMIN_RIGHTSBYITEM_OBJECT_ICON_URL} -->
				<img src="{ADMIN_RIGHTSBYITEM_OBJECT_ICON_URL}" alt="" class="rounded" style="width:36px;height:36px;object-fit:cover;">
				<!-- ELSE -->
				<div class="rounded bg-secondary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;">
					<i class="fa-solid fa-cube text-secondary"></i>
				</div>
				<!-- ENDIF -->
			</div>
			
			<div class="col-12 col-sm">
				<h2 class="h5 mb-1 text-break">
					<a href="{ADMIN_RIGHTSBYITEM_OBJECT_EDIT_URL}" class="text-decoration-none">{ADMIN_RIGHTSBYITEM_OBJECT_TITLE}</a>
					<span class="text-muted small">[{ADMIN_RIGHTSBYITEM_OBJECT_TYPE_LABEL}]</span>
				</h2>
				<div class="small text-muted text-break">
					<code>{ADMIN_RIGHTSBYITEM_OBJECT_CODE}</code>
					<!-- IF !{ADMIN_RIGHTSBYITEM_OBJECT_IS_AREA} -->
					/ <code>{ADMIN_RIGHTSBYITEM_OBJECT_OPTION}</code>
					<!-- ENDIF -->
				</div>
			</div>
		</div>
		
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<tbody>
					<tr>
						<th class="text-muted fw-normal" style="width:360px;">{PHP.L.cotcp_rightsbyitem_lbl_type}</th>
						<td>{ADMIN_RIGHTSBYITEM_OBJECT_TYPE_LABEL}</td>
					</tr>
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_code}</th>
						<td><code>{ADMIN_RIGHTSBYITEM_OBJECT_CODE}</code></td>
					</tr>
					<!-- IF !{ADMIN_RIGHTSBYITEM_OBJECT_IS_AREA} -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_option}</th>
						<td><code>{ADMIN_RIGHTSBYITEM_OBJECT_OPTION}</code></td>
					</tr>
					<!-- ENDIF -->
					<!-- IF {ADMIN_RIGHTSBYITEM_OBJECT_TPATH} -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_tpath}</th>
						<td>{ADMIN_RIGHTSBYITEM_OBJECT_TPATH}</td>
					</tr>
					<!-- ENDIF -->
					<!-- IF {ADMIN_RIGHTSBYITEM_OBJECT_DESC} -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_desc}</th>
						<td>{ADMIN_RIGHTSBYITEM_OBJECT_DESC}</td>
					</tr>
					<!-- ENDIF -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_groups}</th>
						<td>{ADMIN_RIGHTSBYITEM_GROUPS_TOTAL}</td>
					</tr>
					<tr>
						<th class="fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_groups_rwa}</th>
						<td>
							<span class="text-success fw-bold">R&nbsp;<code>{ADMIN_RIGHTSBYITEM_GROUPS_WITH_R}</code></span>
							&nbsp;·&nbsp;
							<span class="text-warning fw-bold">W&nbsp;<code>{ADMIN_RIGHTSBYITEM_GROUPS_WITH_W}</code></span>
							&nbsp;·&nbsp;
							<span class="text-danger fw-bold">A&nbsp;<code>{ADMIN_RIGHTSBYITEM_GROUPS_WITH_A}</code></span>
						</td>
					</tr>
					<!-- IF {ADMIN_RIGHTSBYITEM_GROUPS_LOCKED} -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_lbl_locked}</th>
						<td>{ADMIN_RIGHTSBYITEM_GROUPS_LOCKED}</td>
					</tr>
					<!-- ENDIF -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rightsbyitem_last_user}</th>
						<td>
							<!-- IF {ADMIN_RIGHTSBYITEM_LAST_USER_ID} -->
							{ADMIN_RIGHTSBYITEM_LAST_USER}
							<!-- ELSE -->
							<span class="text-muted">—</span>
							<!-- ENDIF -->
						</td>
					</tr>
					<!-- IF {ADMIN_RIGHTSBYITEM_IS_ADVANCED} -->
					<tr>
						<th class="text-muted fw-normal">{PHP.L.cotcp_rights_advanced_mode}</th>
						<td><span class="text-danger"><i class="fa-solid fa-road-circle-exclamation me-1"></i>{PHP.L.cotcp_rights_advanced_mode_hint}</span></td>
					</tr>
					<!-- ENDIF -->
				</tbody>
			</table>
		</div>
		<!-- IF {ADMIN_RIGHTSBYITEM_OBJECT_EDIT_URL} -->
        <div class="d-flex justify-content-end">
            <a href="{ADMIN_RIGHTSBYITEM_OBJECT_EDIT_URL}" class="btn btn-sm btn-outline-secondary" title="{PHP.L.Edit}">
                <i class="fa-solid fa-pen me-1"></i>{PHP.L.Edit}
			</a>
		</div>
		<!-- ENDIF -->
		
	</div>
</div>
<!-- ==== /Карточка объекта ==== -->
<!-- ENDIF -->

{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<form name="saverightsbyitem" id="saverightsbyitem" action="{ADMIN_RIGHTSBYITEM_FORM_URL}" method="post" class="ajax">
	{ADMIN_RIGHTSBYITEM_FORM_ITEMS}
	
	<div class="block">
		<div class="d-flex align-items-center my-4">
			<hr class="flex-grow-1">
			<div class="fw-semibold text-muted text-uppercase mx-2">
				<h2>{ADMIN_RIGHTSBYITEM_TITLE}</h2>
			</div>
			<hr class="flex-grow-1">
		</div>
		
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th style="width:56px;" rowspan="2"></th>
						<th style="max-width:360px;" rowspan="2">{PHP.L.Groups}</th>
						<th class="" colspan="{ADMIN_RIGHTSBYITEM_ADV_COLUMNS}">{PHP.L.Rights}</th>
						<th class="" rowspan="2">{PHP.L.Open}</th>
						<th class="" rowspan="2">{PHP.L.adm_setby}</th>
					</tr>
					<tr>
						<th class="table-success">{PHP.R.admin_icon_auth_r}</th>
						<th class="table-warning">{PHP.R.admin_icon_auth_w}</th>
						<!-- IF {PHP.advanced} OR {PHP.ic} == 'page' -->
						<th class="">{PHP.R.admin_icon_auth_1}</th>
						<!-- ENDIF -->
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
					<!-- BEGIN: RIGHTSBYITEM_ROW -->
					<tr>
						<td style="width:56px;">
							<img src="{PHP.cfg.icons_dir}/default/modules/users.png" alt="" />
						</td>
						<td style="max-width:360px;">
							<a href="{ADMIN_RIGHTSBYITEM_ROW_LINK}">{ADMIN_RIGHTSBYITEM_ROW_TITLE}</a>
						</td>
						<!-- BEGIN: ROW_ITEMS -->
						<td class="">
							<!-- IF {ADMIN_RIGHTSBYITEM_ROW_ITEMS_LOCKED} AND {ADMIN_RIGHTSBYITEM_ROW_ITEMS_STATE} -->
							<input type="hidden" name="{ADMIN_RIGHTSBYITEM_ROW_ITEMS_NAME}" value="1" />
							<span title="{PHP.L.cotcp_rights_locked_on}" data-bs-toggle="tooltip">{PHP.R.admin_icon_discheck1}</span>
							<!-- ENDIF -->
							<!-- IF {ADMIN_RIGHTSBYITEM_ROW_ITEMS_LOCKED} AND !{ADMIN_RIGHTSBYITEM_ROW_ITEMS_STATE} -->
							<span title="{PHP.L.cotcp_rights_locked_off}" data-bs-toggle="tooltip">{PHP.R.admin_icon_discheck0}</span>
							<!-- ENDIF -->
							<!-- IF !{ADMIN_RIGHTSBYITEM_ROW_ITEMS_LOCKED} -->
							<input type="checkbox" class="cotcp-checkbox" id="{ADMIN_RIGHTSBYITEM_ROW_ITEMS_NAME}" name="{ADMIN_RIGHTSBYITEM_ROW_ITEMS_NAME}"{ADMIN_RIGHTSBYITEM_ROW_ITEMS_CHECKED}{ADMIN_RIGHTSBYITEM_ROW_ITEMS_DISABLED} />
							<label class="cotcp-checkbox-label" for="{ADMIN_RIGHTSBYITEM_ROW_ITEMS_NAME}" data-bs-toggle="tooltip"
							title="<!-- IF {ADMIN_RIGHTSBYITEM_ROW_ITEMS_STATE} -->{PHP.L.cotcp_rights_toggle_off}<!-- ELSE -->{PHP.L.cotcp_rights_toggle_on}<!-- ENDIF -->">
							</label>
							<!-- ENDIF -->
						</td>
						<!-- END: ROW_ITEMS -->
						<td class="">
							<a title="{PHP.L.Open}" href="{ADMIN_RIGHTSBYITEM_ROW_JUMPTO}" class="button special">{PHP.L.Open}</a>
							<a title="{PHP.L.Rights}" href="{ADMIN_RIGHTSBYITEM_ROW_LINK}" class="button">{PHP.L.Rights}</a>
						</td>
						<td class="">{ADMIN_RIGHTSBYITEM_ROW_USER}{ADMIN_RIGHTSBYITEM_ROW_PRESERVE}</td>
					</tr>
					<!-- END: RIGHTSBYITEM_ROW -->
				</tbody>
			</table>
		</div>
	</div>
	
	<div class="card border-0 shadow-sm my-4">
		<div class="card-body">
			<div class="row align-items-center g-2">
				<div class="col-12 col-lg-6">
					<a href="{ADMIN_RIGHTSBYITEM_ADVANCED_URL}" 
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
	#saverightsbyitem .table tbody tr > td:nth-child(3)       { background-color: #b1fdda4d; } /* R — success */
	#saverightsbyitem .table tbody tr > td:nth-child(4)       { background-color: #ffc2006b; } /* W — warning */
	#saverightsbyitem .table tbody tr > td:nth-last-child(3)  { background-color: #ff2b3e85; } /* A — danger  */
</style>
<!-- END: MAIN -->

<!-- BEGIN: RIGHTSBYITEM_HELP -->
<div class="py-3">
    <p class="mb-2">{PHP.R.admin_icon_auth_r} {PHP.L.Read}</p>
    <p class="mb-2">{PHP.R.admin_icon_auth_w} {PHP.L.Write}</p>
    <!-- IF {PHP.advanced} OR {PHP.ic} == 'page' -->
    <p class="mb-2">{PHP.R.admin_icon_auth_1} {PHP.l_custom1}</p>
    <!-- ENDIF -->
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
    {PHP.L.cotcp_admhelp_rightsbyitem}
</div>
<!-- END: RIGHTSBYITEM_HELP -->