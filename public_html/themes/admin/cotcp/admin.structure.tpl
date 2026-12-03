<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.structure.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.structure.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.structure.php
	* Назначение:
	*   Шаблон раздела «Структура» админ-панели Cotonti. Управляет
	*   иерархическим списком категорий для расширений, имеющих
	*   структуру (Pages, Forums, Market и др.). Работает в двух
	*   верхнеуровневых режимах (BEGIN-блоки):
	*     LIST — экран выбора расширения (когда параметр n пуст):
	*            список всех расширений, у которых есть структура;
	*            при единственном таком расширении PHP сразу
	*            редиректит в MAIN;
	*     MAIN — управление категориями конкретного расширения
	*            (n=<код расширения>). Внутри MAIN три вложенных блока:
	*       DEFAULT — таблица категорий с полями путь/код/заголовок/TPL/
	*                 счётчик + действия + форма массового сохранения;
	*                 постранично, режим mode=all|<код категории>|пусто;
	*       OPTIONS — редактирование одной категории (по id или al)
	*                 вместе с её конфигурационными параметрами
	*                 (cot_config_list) и extrafields;
	*       NEWCAT  — форма добавления новой категории.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/structure
	*   ПРИМЕР https://abuyfile.com/ru/admin/structure?n=page
	*   ПРИМЕР https://abuyfile.com/ru/admin/structure?n=page&mode=all
	*   ПРИМЕР https://abuyfile.com/ru/admin/structure?n=page&id=5
	*   ПРИМЕР https://abuyfile.com/ru/admin/structure?n=page&al=news
	*
	* Основные параметры URL:
	*   m=structure                — раздел «Структура»;
	*   n=<код расширения>         — код расширения (page, forums, market …);
	*   d=<смещение>               — страница пагинации DEFAULT
	*                                ($cfg['maxrowsperpage'], по умолчанию 15);
	*   mode=all|<код категории>   — режим фильтра DEFAULT:
	*                                all — только корневые категории
	*                                (structure_path без точки);
	*                                <код> — прямые потомки этой категории;
	*                                пусто — все категории;
	*   id=<structure_id>          — OPTIONS: открыть одну категорию по ID;
	*   al=<structure_code>        — OPTIONS: открыть одну категорию по коду;
	*   a=update                   — DEFAULT/OPTIONS: сохранить изменения (POST);
	*   a=add                      — NEWCAT: создать новую категорию (POST);
	*   a=delete&c=<код>&x=<token> — DEFAULT: удалить пустую категорию
	*                                (GET + CSRF-токен, кнопка .confirmLink);
	*   a=resyncall&x=<token>      — DEFAULT: пересчитать счётчики по всем
	*                                категориям через cot_<n>_sync();
	*   a=reset&v=<имя_параметра>  — OPTIONS: сбросить один config-параметр
	*                                для текущей категории.
	*
	* Основные теги шаблона:
	*
	*   ===== LIST — выбор расширения =====
	*   Текстовые ключи: {PHP.L.Structure}, {PHP.L.cotcp_structure_list_subtitle},
	*                    {PHP.L.Extension}, {PHP.L.Description}.
	*
	*   Список расширений (BEGIN: ADMIN_STRUCTURE_EXT):
	*     ADMIN_STRUCTURE_EXT_URL              — URL перехода в MAIN для
	*                                            этого расширения
	*                                            (m=structure&n=<код>);
	*     ADMIN_STRUCTURE_EXT_ICON             — HTML-иконка расширения;
	*     ADMIN_STRUCTURE_EXT_NAME             — название расширения;
	*     ADMIN_STRUCTURE_EXT_DESC             — описание из setup-файла.
	*
	*   Пустой список (BEGIN: ADMIN_STRUCTURE_EMPTY):
	*     {PHP.L.adm_listisempty}              — текст «список пуст».
	*
	*   Примечание: PHP в LIST-режиме также присваивает
	*   ADMIN_STRUCTURE_EXFLDS_URL, но шаблон cotcp это значение
	*   не использует — тег присутствует в assign, в вёрстке не выводится.
	*
	*   ===== MAIN — управление структурой расширения =====
	*
	*   Верхняя панель (button-toolbar):
	*     ADMIN_STRUCTURE_URL_EXTRAFIELDS      — URL extrafields структуры
	*                                            (m=extrafields&n=<db_structure>);
	*     ADMIN_PAGE_STRUCTURE_RESYNCALL       — URL пересчёта счётчиков
	*                                            (a=resyncall + CSRF-токен + d);
	*                                            требует наличия функции
	*                                            cot_<n>_sync — иначе PHP
	*                                            выведет сообщение об ошибке;
	*     ADMIN_STRUCTURE_I18N_URL             — URL редактирования переводов
	*                                            структуры. Присваивается
	*                                            плагином i18n_structure (при
	*                                            его активности); без него
	*                                            кнопка не выводится
	*                                            (обёрнута в IF в шаблоне);
	*     Кнопка «Памятка» (data-bs-target="#cotcpAdmhelpStructureModal")
	*                                            — открывает модалку с
	*                                            подробной памяткой.
	*
	*   Модальное окно cotcpAdmhelpStructureModal:
	*     Заголовок  — {PHP.L.cotcp_admhelp_structure_title};
	*     Тело       — {PHP.L.cotcp_admhelp_structure};
	*     Кнопки     — {PHP.L.cotcp_admhelp_close}.
	*
	*   ===== MAIN.DEFAULT — список категорий =====
	*   Форма массового сохранения (формат значения атрибутов
	*   enctype="multipart/form-data" — для extrafields-полей типа file):
	*     ADMIN_STRUCTURE_UPDATE_FORM_URL      — action формы
	*                                            (a=update + d).
	*
	*   Заголовки колонок: {PHP.L.Path}, {PHP.L.Code}, {PHP.L.Title},
	*                      {PHP.L.TPL}, {PHP.L.Pages}, {PHP.L.Action}.
	*
	*   Одна строка категории (BEGIN: ROW):
	*     ADMIN_STRUCTURE_ODDEVEN              — odd/even класс;
	*     ADMIN_STRUCTURE_SPACEIMG             — HTML-отступ по уровню
	*                                            вложенности (иконка-«пробел»,
	*                                            повторённая <уровень раз>;
	*     ADMIN_STRUCTURE_PATHFIELDIMG         — иконка соединения ветки
	*                                            (admin_icon_join1 /
	*                                            admin_icon_join2);
	*     ADMIN_STRUCTURE_PATH                 — input структуры (path);
	*     ADMIN_STRUCTURE_CODE                 — input кода категории;
	*     ADMIN_STRUCTURE_TITLE                — input заголовка;
	*     ADMIN_STRUCTURE_TPL_CODE             — input поля шаблона
	*                                            (структура поля
	*                                            structure_tpl — код шаблона
	*                                            или 'same_as_parent' или пусто);
	*     ADMIN_STRUCTURE_COUNT                — число материалов в категории
	*                                            (structure_count);
	*     ADMIN_STRUCTURE_OPTIONS_URL          — URL OPTIONS-режима
	*                                            (a=…&id=<id> + x);
	*     ADMIN_STRUCTURE_RIGHTS_URL           — URL прав по этой категории
	*                                            (m=rightsbyitem&ic=<n>&io=<код>).
	*                                            Присваивается только если
	*                                            расширение является модулем
	*                                            (is_module = true) — для
	*                                            плагинов тег пуст, кнопка
	*                                            не выводится (IF в шаблоне);
	*     ADMIN_STRUCTURE_CAN_DELETE           — флаг: можно ли удалять
	*                                            (count=0 и нет дочерних);
	*                                            кнопка «Удалить» под IF;
	*     ADMIN_STRUCTURE_DELETE_CONFIRM_URL   — URL удаления с подтверждением
	*                                            (cot_confirm_url);
	*     ADMIN_STRUCTURE_DELETE_URL           — URL удаления без
	*                                            подтверждения (assign есть,
	*                                            в стандартной вёрстке
	*                                            cotcp не выводится);
	*     ADMIN_STRUCTURE_JUMPTO_URL           — публичный URL категории
	*                                            (StructureHelper::getUrl);
	*     ADMIN_STRUCTURE_ID                   — structure_id
	*                                            (assign есть; в вёрстке
	*                                            не используется напрямую —
	*                                            скрыт в именах input).
	*
	*   Extrafields (динамические теги, BEGIN: EXTRAFLD внутри ROW):
	*     ADMIN_STRUCTURE_<FIELDUPPER>         — HTML поля extrafield;
	*     ADMIN_STRUCTURE_<FIELDUPPER>_TITLE   — заголовок extrafield;
	*     ADMIN_STRUCTURE_EXTRAFLD             — то же значение, общий тег;
	*     ADMIN_STRUCTURE_EXTRAFLD_TITLE       — то же заголовок, общий тег.
	*   Для каждой строки категории выводятся все extrafields, объявленные
	*   для таблицы $db_structure (см. m=extrafields&n=cot_structure).
	*
	*   Пагинация и сводка (вне ROW, но внутри DEFAULT):
	*     ADMIN_STRUCTURE_TOTALITEMS           — всего категорий;
	*     ADMIN_STRUCTURE_COUNTER_ROW          — выведено строк на странице
	*                                            (значение $ii после цикла);
	*     ADMIN_STRUCTURE_PAGINATION_PREV      — HTML ссылки «назад»;
	*     ADMIN_STRUCTURE_PAGINATION_NEXT      — HTML ссылки «вперёд»;
	*     ADMIN_STRUCTURE_PAGNAV               — HTML номеров страниц.
	*
	*   Кнопка «Обновить» — {PHP.L.Update} (submit в форме).
	*
	*   ===== MAIN.OPTIONS — редактирование одной категории =====
	*   Открывается при id>0 или al (по коду). В этом режиме PHP
	*   переопределяет $adminTitle = 'Structure: <title>' и добавляет
	*   breadcrumb. Форма без class="ajax" (обычный submit).
	*
	*     ADMIN_STRUCTURE_UPDATE_FORM_URL      — action формы
	*                                            (a=update + d);
	*     ADMIN_STRUCTURE_PATH                 — input пути;
	*     ADMIN_STRUCTURE_CODE                 — input кода;
	*     ADMIN_STRUCTURE_TITLE                — input заголовка;
	*     ADMIN_STRUCTURE_DESC                 — input описания;
	*     ADMIN_STRUCTURE_ICON                 — input иконки;
	*     ADMIN_STRUCTURE_LOCKED               — чекбокс «Заблокировать»
	*                                            (structure_locked);
	*     ADMIN_STRUCTURE_TPL                  — полный HTML radiobox
	*                                            выбора режима шаблона:
	*                                            1 — пустой (по умолчанию);
	*                                            2 — как у родителя
	*                                                (same_as_parent);
	*                                            3 — принудительно
	*                                                (selectbox кодов
	*                                                категорий);
	*                                            4 — свой код шаблона
	*                                                (input свободного
	*                                                значения).
	*     BEGIN: EXTRAFLD                      — по одному блоку на
	*                                            каждое extrafield
	*                                            (заголовок + HTML).
	*
	*   Вложенный блок CONFIG — конфигурационные параметры категории
	*   (для расширений с per-category настройками, через
	*   cot_config_list(…, categoryCode)):<br>
	*     CONFIG_HIDDEN                        — скрытое поле
	*                                            editconfig=<код_категории>;
	*     ADMIN_CONFIG_ROW                     — блок параметра:
	*       ADMIN_CONFIG_FIELDSET_BEGIN          — разделитель
	*                                             (config_type=separator);
	*         ADMIN_CONFIG_FIELDSET_TITLE        — заголовок разделителя;
	*       ADMIN_CONFIG_ROW_OPTION              — строка параметра:
	*         ADMIN_CONFIG_ROW_CONFIG_TITLE      — название параметра;
	*         ADMIN_CONFIG_ROW_CONFIG            — HTML поля (cot_config_input);
	*         ADMIN_CONFIG_ROW_CONFIG_MORE       — подсказка;
	*         ADMIN_CONFIG_ROW_CONFIG_MORE_URL   — URL сброса одного
	*                                             параметра (a=reset&v=…+x);
	*   Кнопка «Обновить» — submit btn-danger (класс из вёрстки cotcp).
	*
	*   ===== MAIN.NEWCAT — добавление категории =====
	*     ADMIN_STRUCTURE_URL_FORM_ADD         — action формы
	*                                            (a=add&d);
	*     ADMIN_STRUCTURE_PATH                 — input пути (обязательный,
	*                                            по подсказке {PHP.L.adm_required});
	*     ADMIN_STRUCTURE_CODE                 — input кода (обязательный);
	*     ADMIN_STRUCTURE_TITLE                — input заголовка
	*                                            (обязательный);
	*     ADMIN_STRUCTURE_DESC                 — input описания;
	*     ADMIN_STRUCTURE_ICON                 — input иконки;
	*     ADMIN_STRUCTURE_TPL                  — radiobox шаблона. Выводится
	*                                            только если в системе уже
	*                                            есть хотя бы одна категория
	*                                            (categoryList не пуст —
	*                                            IF в шаблоне);
	*     ADMIN_STRUCTURE_LOCKED               — чекбокс «Заблокировать»;
	*     BEGIN: EXTRAFLD                      — по блоку на каждое
	*                                            extrafield структуры.
	*   Кнопка «Добавить» — submit btn-success.
	*
	*   ===== Отладка (в конце MAIN) =====
	*     PHP|cot_debug_tpl_url()              — абсолютный путь к tpl
	*                                            (только при наличии
	*                                            функции);
	*     PHP.L.cotcp_path_current_tpl         — заголовок блока
	*                                            «Путь текущего шаблона».
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду PHP):
	*   • Обязательные поля новой/изменяемой категории: code, path, title.
	*     Отсутствие — cot_error('…_required') с якорем на конкретное поле.
	*   • Код категории 'all' зарезервирован — cot_error('…_code_reserved').
	*   • Код категории фильтруется: preg_replace('#[^\w\p{L}\-]#u','',…)
	*     — допустимы Unicode-буквы, цифры, подчёркивание, дефис.
	*   • Удаление: только если structure_count = 0 и нет дочерних
	*     категорий (cot_structure_children), плюс проверка CSRF через
	*     cot_check_xg(). Иначе cot_error и редирект обратно.
	*   • Resyncall: вызывает cot_<n>_sync(<код категории>) и обновляет
	*     structure_count по каждой категории. Если функции нет — выводит
	*     сообщение «Error: function cot_<n>_sync doesn't exist.».
	*     После успеха — очистка статического кэша для $cfg['cache_<n>'].
	*   • Расширение допускается в структуру только если оно
	*     присутствует в списке cot_getExtensionsWithStructure().
	*     Иначе — cot_die_message(404) для n, и редирект с m=structure
	*     для неактивных модулей/плагинов.
	*   • PHP автоматически устанавливает $adminHelp = $L['adm_help_structure'],
	*     если он пуст — этот блок отрисуется внизу страницы через
	*     admin.tpl (id="cotcp-help-block"). Дополнительно шаблон выводит
	*     модалку с более подробным текстом cotcp_admhelp_structure —
	*     она независима от $adminHelp.
	*   • Для extrafields с типом file форма сохранения должна
	*     отправляться с enctype="multipart/form-data" — так и сделано
	*     для форм DEFAULT, OPTIONS и NEWCAT.
	*   • Пересчёт (resyncall) и удаление (delete) выполняются по
	*     GET-запросу + CSRF-токен x, что обеспечивается cot_check_xg().
	*     Форма update — POST через submit.
	*
	* Используемые плагины (опционально):
	*   i18n_structure — через хук admin.structure.tags присваивает
	*                    ADMIN_STRUCTURE_I18N_URL — URL страницы
	*                    редактирования переводов структуры. Кнопка
	*                    в шаблоне обёрнута в IF.
	*
	* Хуки (в system/admin/admin.structure.php):
	*   admin.structure.first                — сразу после инициализации
	*                                          шаблона, до switch по режимам;
	*   admin.structure.update.first         — в обработчике a=update до
	*                                          цикла обновлений;
	*   admin.structure.update.done          — в обработчике a=update после
	*                                          записи (перед редиректом);
	*   admin.structure.add.first            — в обработчике a=add до
	*                                          cot_structure_add();
	*   admin.structure.add.done             — в обработчике a=add после
	*                                          успешного cot_structure_add();
	*   admin.structure.delete.done          — в обработчике a=delete после
	*                                          успешного удаления;
	*   admin.structure.resync.done          — в обработчике a=resyncall после
	*                                          пересчёта;
	*   admin.structure.loop                 — в цикле вывода категорий
	*                                          (Part1 : Set до цикла,
	*                                          Part2 : Include в цикле);
	*   admin.config.edit.loop               — в цикле config-параметров
	*                                          внутри OPTIONS (используется
	*                                          ядром для совместимости
	*                                          с конфигуратором);
	*   admin.config.edit.tags               — после сборки блока CONFIG
	*                                          в OPTIONS;
	*   admin.structure.tags                 — перед финальным
	*                                          $t->parse('MAIN').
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

<!-- BEGIN: LIST -->
<div class="gradient-border p-4 mb-5">
	<h2 class="fs-3 mb-3"><i class="fa-solid fa-list-ol fa-xl me-2"></i>{PHP.L.cotcp_sect_core_structure_page_title}</h2>
	<p class="mb-0">{PHP.L.cotcp_structure_list_subtitle}</p>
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

<div class="row">
	<div class="col-12">
		<div class="list-group mb-3">
			<div class="list-group-item list-group-item-dark">
				<div class="row align-items-center fw-bold">
					<div class="col-12 col-xl-3">{PHP.L.Extension}</div>
					<div class="col-12 col-xl-9">{PHP.L.Description}</div>
				</div>
			</div>
			<!-- BEGIN: ADMIN_STRUCTURE_EXT -->
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-xl-3 d-flex align-items-center gap-2">
						<figure class="mb-0 flex-shrink-0 lh-1">{ADMIN_STRUCTURE_EXT_ICON}</figure>
						<a href="{ADMIN_STRUCTURE_EXT_URL}" class="text-truncate">{ADMIN_STRUCTURE_EXT_NAME}</a>
					</div>
					<div class="col-12 col-xl-9">
						<!-- IF {ADMIN_STRUCTURE_EXT_DESC} -->
						<p class="mb-0">{ADMIN_STRUCTURE_EXT_DESC}</p>
						<!-- ENDIF -->
					</div>
				</div>
			</div>
			<!-- END: ADMIN_STRUCTURE_EXT -->
			<!-- BEGIN: ADMIN_STRUCTURE_EMPTY -->
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12">{PHP.L.adm_listisempty}</div>
				</div>
			</div>
			<!-- END: ADMIN_STRUCTURE_EMPTY -->
		</div>
	</div>
</div>
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary mt-5" role="alert">
    <div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
    <div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- END: LIST -->

<!-- BEGIN: MAIN -->
<div class="row row-cols-1 row-cols-lg-2 row-cols-xxl-3 g-2 mb-3">
	<!-- IF {PHP|cot_plugin_active('dragstructure')} -->
	<div class="col">
		<a href="{PHP|cot_url('admin', 'm=other&p=dragstructure')}" class="btn-as-mega-menu-item mb-0">
			<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-arrows-up-down-left-right"></i></span>
			<span class="btn-as-mega-menu-text">
				<strong>{PHP.L.cotcp_sect_pl_dragstructure_title}</strong>
				<small>{PHP.L.cotcp_sect_pl_dragstructure_title_hint}</small>
			</span>
		</a>
	</div>
	<!-- ENDIF -->
	<div class="col">
		<a href="{ADMIN_PAGE_STRUCTURE_RESYNCALL}" class="ajax special btn-as-mega-menu-item mb-0"
		title="{PHP.L.adm_tpl_resyncalltitle}">
			<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-arrows-rotate"></i></span>
			<span class="btn-as-mega-menu-text">
				<strong>{PHP.L.Resync}</strong>
				<small>{PHP.L.adm_tpl_resyncalltitle}</small>
			</span>
		</a>
	</div>
	<!-- IF {ADMIN_STRUCTURE_I18N_URL} -->
	<div class="col">
		<a href="{ADMIN_STRUCTURE_I18N_URL}" class="btn-as-mega-menu-item mb-0">
			<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-language"></i></span>
			<span class="btn-as-mega-menu-text">
				<strong>{PHP.L.i18n_structure}</strong>
			</span>
		</a>
	</div>
	<!-- ENDIF -->
	<div class="col">
		<a class="btn-as-mega-menu-item mb-0"
		role="button"
		data-bs-toggle="modal"
		data-bs-target="#cotcpAdmhelpStructureModal"
		aria-label="{PHP.L.cotcp_admhelp_structure_title}"
		title="{PHP.L.cotcp_admhelp_structure_title}">
			<span class="btn-as-mega-menu-icon"><i class="fa-regular fa-circle-question text-danger"></i></span>
			<span class="btn-as-mega-menu-text">
				<strong>{PHP.L.cotcp_admhelp_structure_title}</strong>
			</span>
		</a>
	</div>
	
	<div class="col">
		<a href="{ADMIN_STRUCTURE_URL_EXTRAFIELDS}" class="btn-as-mega-menu-item mb-0">
			<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-table-cells-row-unlock"></i></span>
			<span class="btn-as-mega-menu-text">
				<strong>{PHP.L.cotcp_sect_core_structure_extrafields_title}</strong>
				<small>{PHP.L.cotcp_sect_core_structure_extrafields_title_hint}</small>
			</span>
		</a>
	</div>
	
</div>


{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<!-- BEGIN: DEFAULT -->
<!-- IF {ADMIN_STRUCTURE_TOTALITEMS} > 0 -->
<div class="block py-4">
    <form name="savestructure" id="savestructure" action="{ADMIN_STRUCTURE_UPDATE_FORM_URL}" method="post" class="ajax" enctype="multipart/form-data">
        <div class="list-group mb-3">
            <div class="list-group-item list-group-item-dark">
                <div class="row align-items-center fw-bold">
                    <div class="col-12 col-xl-3">{PHP.L.Path}</div>
                    <div class="col-12 col-xl-2">{PHP.L.Code}</div>
                    <div class="col-12 col-xl-3">{PHP.L.Title}</div>
                    <div class="col-12 col-xl-1">{PHP.L.TPL}</div>
                    <div class="col-12 col-xl-1">{PHP.L.Pages}</div>
                    <div class="col-12 col-xl-2">{PHP.L.Action}</div>
				</div>
			</div>
            <!-- BEGIN: ROW -->
            <div class="list-group-item {ADMIN_STRUCTURE_ODDEVEN}">
                <div class="row align-items-center">
					<div class="col-12 col-xl-3 d-flex align-items-center gap-1">
						<!-- IF {ADMIN_STRUCTURE_SPACEIMG} AND {ADMIN_STRUCTURE_PATHFIELDIMG} -->
						<div class="text-bg-warning px-3 rounded-start-3">
							<!-- IF {ADMIN_STRUCTURE_PATHFIELDIMG} -->
							<span class="flex-shrink-0 me-2"><i class="fa-solid fa-turn-down"></i></span>
							<!-- ENDIF -->
							<span class="text-muted flex-shrink-0">{ADMIN_STRUCTURE_SPACEIMG}</span>
						</div>
						<!-- ENDIF -->
						<span class="flex-grow-1 min-w-0">{ADMIN_STRUCTURE_PATH}</span>
					</div>
                    <div class="col-12 col-xl-2">{ADMIN_STRUCTURE_CODE}</div>
                    <div class="col-12 col-xl-3">{ADMIN_STRUCTURE_TITLE}</div>
                    <div class="col-12 col-xl-1">{ADMIN_STRUCTURE_TPL_CODE}</div>
                    <div class="col-12 col-xl-1 text-center">{ADMIN_STRUCTURE_COUNT}</div>
                    <div class="col-12 col-xl-2 d-flex flex-wrap gap-2">
                        <a href="{ADMIN_STRUCTURE_OPTIONS_URL}" class="ajax btn btn-outline-secondary btn-sm" title="{PHP.L.Options}">{PHP.L.Config}</a>
                        <!-- IF {ADMIN_STRUCTURE_RIGHTS_URL} -->
                        <a href="{ADMIN_STRUCTURE_RIGHTS_URL}" class="btn btn-outline-secondary btn-sm">{PHP.L.Rights}</a>
                        <!-- ENDIF -->
                        <!-- IF {ADMIN_STRUCTURE_CAN_DELETE} -->
                        <a href="{ADMIN_STRUCTURE_DELETE_CONFIRM_URL}" class="confirmLink btn btn-danger btn-sm">{PHP.L.Delete}</a>
                        <!-- ENDIF -->
                        <a href="{ADMIN_STRUCTURE_JUMPTO_URL}" class="special btn btn-outline-secondary btn-sm" title="{PHP.L.Pages}">{PHP.L.Open}</a>
					</div>
				</div>
			</div>
            <!-- END: ROW -->
            <div class="list-group-item">
                <div class="row">
                    <div class="col-12">
                        <input type="submit" class="submit btn btn-lg btn-danger" value="{PHP.L.Update}" />
					</div>
				</div>
			</div>
		</div>
	</form>
    <!-- IF {ADMIN_STRUCTURE_TOTALITEMS} -->
	<div class="col-12">
		<nav aria-label="Page Pagination" class="mt-3">
			<div class="text-center mb-2">{PHP.L.Total}: {ADMIN_STRUCTURE_TOTALITEMS}, {PHP.L.Onpage}: {ADMIN_STRUCTURE_COUNTER_ROW}</div>
			<ul class="pagination justify-content-center">
				{ADMIN_STRUCTURE_PAGINATION_PREV}{ADMIN_STRUCTURE_PAGNAV}{ADMIN_STRUCTURE_PAGINATION_NEXT}
			</ul>
		</nav>
	</div>
    <!-- ENDIF -->
</div>
<!-- ENDIF -->
<!-- END: DEFAULT -->

<!-- BEGIN: OPTIONS -->
<form name="savestructure" id="savestructure" action="{ADMIN_STRUCTURE_UPDATE_FORM_URL}" method="post" enctype="multipart/form-data">
    <div class="block py-4">
        <h2 class="mb-3">{PHP.L.Configuration}</h2>
        <div class="wrapper">
            <div class="list-group mb-3">
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Path}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_PATH}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Code}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_CODE}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Title}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_TITLE}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Description}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_DESC}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Icon}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_ICON}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Locked}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_LOCKED}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.adm_tpl_mode}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_TPL}</div>
					</div>
				</div>
                <!-- BEGIN: EXTRAFLD -->
                <div class="list-group-item {ADMIN_STRUCTURE_ODDEVEN}">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{ADMIN_STRUCTURE_EXTRAFLD_TITLE}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_EXTRAFLD}</div>
					</div>
				</div>
                <!-- END: EXTRAFLD -->
			</div>
		</div>
	</div>
	
    <!-- BEGIN: CONFIG -->
    <div class="block py-4">
        <h2 class="mb-3">{PHP.L.Options}</h2>
		<p class="mb-3">{PHP.L.cotcp_structure_edit_additional_options}</p>
		<!-- 
			CONFIG_HIDDEN - это поле вида input class="form-control" type="hidden" name="editconfig" value="aliascodecats"
		-->
        {CONFIG_HIDDEN}
		
        <div class="wrapper">
            <div class="list-group mb-3">
                <div class="list-group-item list-group-item-dark">
                    <div class="row align-items-center fw-bold">
                        <div class="col-12 col-xl-4">{PHP.L.Parameter}</div>
                        <div class="col-12 col-xl-7">{PHP.L.Value}</div>
                        <div class="col-12 col-xl-1">{PHP.L.Reset}</div>
					</div>
				</div>
                <!-- BEGIN: ADMIN_CONFIG_ROW -->
                <!-- BEGIN: ADMIN_CONFIG_FIELDSET_BEGIN -->
                <div class="list-group-item group_begin">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <h4>{ADMIN_CONFIG_FIELDSET_TITLE}</h4>
						</div>
					</div>
				</div>
                <!-- END: ADMIN_CONFIG_FIELDSET_BEGIN -->
                <!-- BEGIN: ADMIN_CONFIG_ROW_OPTION -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-4">{ADMIN_CONFIG_ROW_CONFIG_TITLE}:</div>
                        <div class="col-12 col-xl-7">
                            {ADMIN_CONFIG_ROW_CONFIG}
                            <div class="adminconfigmore">{ADMIN_CONFIG_ROW_CONFIG_MORE}</div>
						</div>
                        <div class="col-12 col-xl-1 text-center">
                            <a href="{ADMIN_CONFIG_ROW_CONFIG_MORE_URL}" class="ajax btn btn-outline-secondary btn-sm">{PHP.L.Reset}</a>
						</div>
					</div>
				</div>
                <!-- END: ADMIN_CONFIG_ROW_OPTION -->
                <!-- END: ADMIN_CONFIG_ROW -->
			</div>
		</div>
	</div>
    <!-- END: CONFIG -->
	
    <div class="d-flex justify-content-end">
        <input type="submit" class="submit btn btn-danger" value="{PHP.L.Update}" />
	</div>
</form>
<!-- END: OPTIONS -->

<!-- BEGIN: NEWCAT -->
<div class="block py-4">
    <h2 class="mb-3">{PHP.L.cotcp_structure_add_new}:</h2>
    <div class="wrapper">
        <form name="addstructure" id="addstructure" action="{ADMIN_STRUCTURE_URL_FORM_ADD}" method="post" class="ajax" enctype="multipart/form-data">
            <div class="list-group mb-3">
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Path}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_PATH} {PHP.L.adm_required}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Code}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_CODE} {PHP.L.adm_required}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Title}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_TITLE} {PHP.L.adm_required}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Description}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_DESC}</div>
					</div>
				</div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Icon}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_ICON}</div>
					</div>
				</div>
                <!-- IF {ADMIN_STRUCTURE_TPL} -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.adm_tpl_mode}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_TPL}</div>
					</div>
				</div>
                <!-- ENDIF -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{PHP.L.Locked}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_LOCKED}</div>
					</div>
				</div>
                <!-- BEGIN: EXTRAFLD -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-xl-3">{ADMIN_STRUCTURE_EXTRAFLD_TITLE}:</div>
                        <div class="col-12 col-xl-9">{ADMIN_STRUCTURE_EXTRAFLD}</div>
					</div>
				</div>
                <!-- END: EXTRAFLD -->
                <div class="list-group-item">
                    <div class="row">
                        <div class="col-12">
                            <input type="submit" class="submit btn btn-success" value="{PHP.L.Add}" />
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- END: NEWCAT -->


<!-- Памятка: структура категорий -->
<div class="modal fade" id="cotcpAdmhelpStructureModal" tabindex="-1"
aria-labelledby="cotcpAdmhelpStructureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cotcpAdmhelpStructureModalLabel">{PHP.L.cotcp_admhelp_structure_title}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
				aria-label="{PHP.L.cotcp_admhelp_close}"></button>
			</div>
            <div class="modal-body">
                {PHP.L.cotcp_admhelp_structure}
			</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{PHP.L.cotcp_admhelp_close}</button>
			</div>
		</div>
	</div>
</div>

<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary mt-5" role="alert">
    <div class="fw-semibold mb-2 small">{PHP.L.cotcp_path_current_tpl}</div>
    <div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- END: MAIN -->