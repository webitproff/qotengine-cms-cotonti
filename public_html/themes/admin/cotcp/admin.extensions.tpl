<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.extensions.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.extensions.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.extensions.php
	* Назначение:
	*   Шаблон раздела «Расширения» админ-панели Cotonti. Управляет
	*   модулями и плагинами: показывает список установленных и найденных
	*   в файловой системе расширений, карточку отдельного расширения
	*   (детальная информация, зависимости, права, установка/обновление/
	*   удаление, пауза/запуск, части и хуки), а также полный список
	*   зарегистрированных хуков. Работает в трёх режимах (BEGIN-блоки):
	*     DEFAULT  — список модулей и плагинов, фильтры, сортировка;
	*     DETAILS  — карточка конкретного расширения;
	*     HOOKS    — таблица всех хуков из cot_plugins.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/extensions
	*   ПРИМЕР https://abuyfile.com/ru/admin/extensions?a=details&mod=page
	*   ПРИМЕР https://abuyfile.com/ru/admin/extensions?a=hooks
	*
	* Основные параметры URL:
	*   m=extensions        — раздел «Расширения»;
	*   a=details           — карточка расширения;
	*   a=hooks             — список хуков;
	*   mod=<код>           — код модуля (для a=details);
	*   pl=<код>            — код плагина (для a=details);
	*   b=install           — установить расширение;
	*   b=update            — обновить конфигурацию и данные;
	*   b=uninstall         — удалить расширение (без файлов);
	*   b=pause             — приостановить все компоненты;
	*   b=unpause           — возобновить все компоненты;
	*   b=pausepart         — приостановить одну часть;
	*   b=unpausepart       — возобновить одну часть;
	*   part=<имя>          — часть расширения (для b=pausepart/unpausepart);
	*   sort=cat            — сортировка по категории (только плагины);
	*   inst=0|1            — показать все / только установленные
	*                         (по умолчанию см. $cfg['default_show_installed']).
	*
	* Основные теги шаблона:
	*
	*   ===== ОБЩИЕ (видны во всех трёх режимах) =====
	*     FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"
	*                              — подключаемый блок предупреждений;
	*     {PHP.L.cotcp_path_current_tpl} — заголовок блока «Путь к шаблону»
	*                              (показывается только при debug_mode);
	*     {PHP|cot_debug_tpl_url()}      — абсолютный путь к текущему tpl.
	*
	*   ===== DEFAULT — список расширений =====
	*   Верхние кнопки-переключатели:
	*     ADMIN_EXTENSIONS_SORT_ALP_URL       — URL сортировки по алфавиту;
	*     ADMIN_EXTENSIONS_SORT_ALP_SEL       — флаг: активна сортировка по алфавиту;
	*     ADMIN_EXTENSIONS_SORT_CAT_URL       — URL сортировки по категории;
	*     ADMIN_EXTENSIONS_SORT_CAT_SEL       — флаг: активна сортировка по категории;
	*     ADMIN_EXTENSIONS_ONLY_INSTALLED_URL — URL переключения фильтра;
	*     ADMIN_EXTENSIONS_ONLY_INSTALLED_SEL — флаг: показаны только установленные;
	*     ADMIN_EXTENSIONS_HOOKS_URL          — URL перехода к списку хуков.
	*
	*   Опционально (плагин extensionfilter):
	*     ADMIN_EXTENSIONFILTER_SEARCH_URL    — URL поиска расширений;
	*     ADMIN_EXTENSIONFILTER_SEARCH_TITLE  — заголовок кнопки «Поиск»;
	*     ADMIN_EXTENSIONFILTER_MODULES_URL   — URL фильтра «только модули»;
	*     ADMIN_EXTENSIONFILTER_MODULES_TITLE — заголовок этой кнопки;
	*     ADMIN_EXTENSIONFILTER_PLUGINS_URL   — URL фильтра «только плагины»;
	*     ADMIN_EXTENSIONFILTER_PLUGINS_TITLE — заголовок этой кнопки.
	*
	*   Заголовок секции (BEGIN: SECTION):
	*     ADMIN_EXTENSIONS_SECTION_TITLE      — «Модули» или «Плагины»;
	*     ADMIN_EXTENSIONS_CNT_EXTP           — число расширений в секции.
	*
	*   Строка категории (BEGIN: ROW_CAT, только для sort=cat):
	*     ADMIN_EXTENSIONS_CAT_TITLE          — название категории
	*                                           (локализованное $L['ext_cat_*']).
	*
	*   Строка ошибки (BEGIN: ROW_ERROR_EXT):
	*     ADMIN_EXTENSIONS_X_ERR              — код проблемного расширения;
	*     ADMIN_EXTENSIONS_ERROR_MSG          — текст ошибки из setup-файла.
	*
	*   Строка расширения (BEGIN: ROW):
	*     ADMIN_EXTENSIONS_ICON               — HTML-иконка расширения;
	*     ADMIN_EXTENSIONS_DETAILS_URL        — URL карточки (a=details&…);
	*     ADMIN_EXTENSIONS_NAME               — название (экранировано);
	*     ADMIN_EXTENSIONS_TYPE               — «Модуль» / «Плагин»;
	*     ADMIN_EXTENSIONS_DESCRIPTION        — краткое описание из setup;
	*     ADMIN_EXTENSIONS_NOTES              — заметки автора (warning-цвет);
	*     ADMIN_EXTENSIONS_CODE_X             — код расширения;
	*     ADMIN_EXTENSIONS_VERSION            — версия из setup-файла;
	*     ADMIN_EXTENSIONS_VERSION_INSTALLED  — установленная версия (БД);
	*     ADMIN_EXTENSIONS_VERSION_COMPARE    — результат version_compare
	*                                           (используется в IF > 0);
	*     ADMIN_EXTENSIONS_PARTSCOUNT         — число зарегистрированных частей;
	*     ADMIN_EXTENSIONS_STATUS             — статус (paused/running/partrunning/
	*                                           notinstalled/missing);
	*     ADMIN_EXTENSIONS_EDIT_URL           — URL настроек (config);
	*     ADMIN_EXTENSIONS_TOTALCONFIG        — число редактируемых параметров;
	*     ADMIN_EXTENSIONS_STRUCTURE_URL      — URL структуры (если есть);
	*     ADMIN_EXTENSIONS_RIGHTS_URL         — URL прав (admin?m=rights&…);
	*     ADMIN_EXTENSIONS_ADMIN_URL          — URL админ-страницы расширения;
	*     ADMIN_EXTENSIONS_JUMPTO_URL         — URL публичной страницы;
	*     PHP.part_status                     — служебный код статуса
	*                                           (0=paused, 1=running,
	*                                            2=partrunning, 3=notinstalled,
	*                                            4=missing).
	*
	*   ===== DETAILS — карточка расширения =====
	*   Верхние кнопки (при isInstalled && exists):
	*     ADMIN_EXTENSIONS_JUMPTO_URL         — «Открыть» на сайте;
	*     ADMIN_EXTENSIONS_ADMIN_URL          — «Администрирование»;
	*     ADMIN_EXTENSIONS_CONFIG_URL         — «Настройки (N)»
	*                                           (N = ADMIN_EXTENSIONS_TOTALCONFIG);
	*     ADMIN_EXTENSIONS_RIGHTS_URL         — «Права»;
	*     ADMIN_EXTENSIONS_STRUCTURE_URL      — «Структура» (если есть).
	*
	*   Блок основной информации:
	*     ADMIN_EXTENSIONS_ICON               — иконка;
	*     ADMIN_EXTENSIONS_TYPE               — тип («Модуль»/«Плагин»);
	*     ADMIN_EXTENSIONS_NAME               — название;
	*     ADMIN_EXTENSIONS_CODE               — код;
	*     ADMIN_EXTENSIONS_DESCRIPTION        — описание;
	*     ADMIN_EXTENSIONS_VERSION            — версия из setup;
	*     ADMIN_EXTENSIONS_VERSION_INSTALLED  — установленная версия;
	*     ADMIN_EXTENSIONS_VERSION_COMPARE    — сравнение версий;
	*     ADMIN_EXTENSIONS_DATE               — дата из setup;
	*     ADMIN_EXTENSIONS_CATEGORY           — код категории;
	*     ADMIN_EXTENSIONS_CATEGORY_TITLE     — локализованное название категории;
	*     ADMIN_EXTENSIONS_AUTHOR             — автор;
	*     ADMIN_EXTENSIONS_COPYRIGHT          — копирайт;
	*     ADMIN_EXTENSIONS_NOTES              — заметки автора.
	*
	*   Права доступа:
	*     ADMIN_EXTENSIONS_AUTH_GUESTS             — маска Auth гостей (число);
	*     ADMIN_EXTENSIONS_LOCK_GUESTS             — маска Lock гостей (число);
	*     ADMIN_EXTENSIONS_ADMRIGHTS_AUTH_GUESTS   — Auth в символьном виде;
	*     ADMIN_EXTENSIONS_ADMRIGHTS_LOCK_GUESTS   — Lock в символьном виде;
	*     ADMIN_EXTENSIONS_AUTH_MEMBERS            — маска Auth участников;
	*     ADMIN_EXTENSIONS_LOCK_MEMBERS            — маска Lock участников;
	*     ADMIN_EXTENSIONS_ADMRIGHTS_AUTH_MEMBERS  — Auth в символьном виде;
	*     ADMIN_EXTENSIONS_ADMRIGHTS_LOCK_MEMBERS  — Lock в символьном виде.
	*   Пояснения к маскам — в модалках:
	*     #cotcpExtAuthGuestsModal  — окно «Права доступа: Гости»;
	*     #cotcpExtAuthMembersModal — окно «Права доступа: Участники».
	*     Тексты модалок: {PHP.L.cotcp_extentions_details_guests_hint_html},
	*                     {PHP.L.cotcp_extentions_details_members_hint_html}.
	*
	*   Зависимости (BEGIN: DEPENDENCIES):
	*     ADMIN_EXTENSIONS_DEPENDENCIES_TITLE — заголовок группы
	*                                           (Requires/Recommends + modules/plugins);
	*     DEPENDENCIES_ROW:
	*       ADMIN_EXTENSIONS_DEPENDENCIES_ROW_CODE  — код зависимости;
	*       ADMIN_EXTENSIONS_DEPENDENCIES_ROW_NAME  — название;
	*       ADMIN_EXTENSIONS_DEPENDENCIES_ROW_URL   — URL карточки (если каталог найден);
	*       ADMIN_EXTENSIONS_DEPENDENCIES_ROW_TYPE  — «Модуль»/«Плагин»;
	*       ADMIN_EXTENSIONS_DEPENDENCIES_ROW_CLASS — CSS-класс выделения
	*                                                 (highlight_green/highlight_red).
	*
	*   Действия (условно по состоянию):
	*     ADMIN_EXTENSIONS_INSTALL_URL            — установить (если не установлено);
	*     ADMIN_EXTENSIONS_UPDATE_URL             — обновить (если установлено+существует);
	*     ADMIN_EXTENSIONS_UNINSTALL_URL          — удалить (без подтверждения);
	*     ADMIN_EXTENSIONS_UNINSTALL_CONFIRM_URL  — удалить с подтверждением
	*                                               (кнопка .ajax);
	*     ADMIN_EXTENSIONS_PAUSE_URL              — приостановить все части;
	*     ADMIN_EXTENSIONS_UNPAUSE_URL            — возобновить все части.
	*   Служебные PHP.*:
	*     PHP.isInstalled              — установлено ли расширение;
	*     PHP.exists                   — есть ли setup-файл;
	*     PHP.dependencies_satisfied   — все ли обязательные зависимости установлены.
	*
	*   Части расширения (BEGIN: ROW_PART / ROW_ERROR_PART):
	*     ADMIN_EXTENSIONS_DETAILS_ROW_I_1             — номер строки;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_PART            — имя части (main,
	*                                                    header.first и т.д.);
	*     ADMIN_EXTENSIONS_DETAILS_ROW_FILE            — файл части;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_HOOKS           — хуки из файла;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_HOOKS_INSTALLED — хуки из БД;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_ORDER           — порядок из файла;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_ORDER_INSTALLED — порядок из БД;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_STATUS          — статус части;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_ERROR           — текст ошибки (ROW_ERROR_PART);
	*     ADMIN_EXTENSIONS_DETAILS_ROW_PAUSEPART_URL   — URL «Приостановить» (часть);
	*     ADMIN_EXTENSIONS_DETAILS_ROW_UNPAUSEPART_URL — URL «Возобновить» (часть).
	*   Подблоки статуса: ROW_PART_NOTINSTALLED (прочерк),
	*                     ROW_PART_PAUSE, ROW_PART_UNPAUSE.
	*
	*   Теги расширения (BEGIN: ROW_TAGS / ROW_ERROR_TAGS):
	*     ADMIN_EXTENSIONS_DETAILS_ROW_I_1    — номер строки;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_PART   — имя части;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_FILE   — файл шаблона;
	*     ADMIN_EXTENSIONS_DETAILS_ROW_LISTTAGS — список тегов с отметкой
	*                                             «найден / отсутствует» в tpl.
	*
	*   ===== HOOKS — список хуков =====
	*     ADMIN_EXTENSIONS_CNT_HOOK           — общее число зарегистрированных хуков;
	*     HOOKS_ROW:
	*       ADMIN_EXTENSIONS_HOOK             — имя хука;
	*       ADMIN_EXTENSIONS_CODE             — код расширения;
	*       ADMIN_EXTENSIONS_ORDER            — порядок выполнения;
	*       ADMIN_EXTENSIONS_ACTIVE           — «Да»/«Нет» (активен ли плагин).
	*
	* Используемые плагины (опционально):
	*   extensionfilter — блок кнопок поиска/фильтра модулей и плагинов
	*                     в шапке списка (ADMIN_EXTENSIONFILTER_*).
	*
	* Хуки (в admin.extensions.php):
	*   admin.extensions.first                  — в начале страницы;
	*   admin.extensions.uninstall.first        — перед удалением расширения;
	*   admin.extensions.details.part.loop      — в цикле частей карточки;
	*   admin.extensions.details                — в карточке расширения;
	*   admin.extensions.module.list.loop       — в цикле списка модулей;
	*   admin.extensions.plug.list.loop         — в цикле списка плагинов;
	*   admin.extensions.tags                   — перед финальным парсингом.
	*
	* Source and updates   https://github.com/webitproff/cotcp/
	* Page in Marketplace: https://abuyfile.com/en/market/cotonti/themes/cotcp
	* Help and support:    https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
	*
	* Date: Nov 21, 2026
	*
	* @package cotcp
	* @version 3.3.27
	* @author webitproff
	* @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
	* @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)
-->

<!-- BEGIN: MAIN -->
{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<!-- BEGIN: DEFAULT -->
<div class="row">
    <div class="col-12 pb-4">
		
		<!-- IF {PHP|cot_plugin_active('extensionfilter')} -->
		<div class="row row-cols-1 row-cols-lg-3 g-2 mb-4">
			<div class="col">
				<a href="{ADMIN_EXTENSIONFILTER_SEARCH_URL}" class="btn-as-mega-menu-item mb-0"
				title="{ADMIN_EXTENSIONFILTER_SEARCH_TITLE}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{PHP.L.cotcp_sect_pl_extensionfilter_title}</strong>
						<small>{PHP.L.cotcp_sect_pl_extensionfilter_title_hint}</small>
					</span>
				</a>
			</div>
			<div class="col">
				<a href="{ADMIN_EXTENSIONFILTER_MODULES_URL}" class="btn-as-mega-menu-item mb-0"
				title="{ADMIN_EXTENSIONFILTER_MODULES_TITLE}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-cubes"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{ADMIN_EXTENSIONFILTER_MODULES_TITLE}</strong>
					</span>
				</a>
			</div>
			<div class="col">
				<a href="{ADMIN_EXTENSIONFILTER_PLUGINS_URL}" class="btn-as-mega-menu-item mb-0"
				title="{ADMIN_EXTENSIONFILTER_PLUGINS_TITLE}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-puzzle-piece"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{ADMIN_EXTENSIONFILTER_PLUGINS_TITLE}</strong>
					</span>
				</a>
			</div>
		</div>
		<!-- ENDIF -->
		
        <div class="row g-2">
            <div class="col-12 col-lg-3">
                <a class="btn w-100 rounded-0 border <!-- IF {ADMIN_EXTENSIONS_SORT_ALP_SEL} -->btn-success<!-- ELSE -->btn-accent border-secondary<!-- ENDIF -->"
				href="{ADMIN_EXTENSIONS_SORT_ALP_URL}">{PHP.L.adm_sort_alphabet}</a>
			</div>
            <div class="col-12 col-lg-3">
                <a class="btn w-100 rounded-0 border <!-- IF {ADMIN_EXTENSIONS_SORT_CAT_SEL} -->btn-success<!-- ELSE -->btn-accent border-secondary<!-- ENDIF -->"
				href="{ADMIN_EXTENSIONS_SORT_CAT_URL}">{PHP.L.adm_sort_category}</a>
			</div>
            <div class="col-12 col-lg-3">
                <a class="btn w-100 rounded-0 border <!-- IF {ADMIN_EXTENSIONS_ONLY_INSTALLED_SEL} -->btn-success<!-- ELSE -->btn-accent border-secondary<!-- ENDIF -->"
				href="{ADMIN_EXTENSIONS_ONLY_INSTALLED_URL}">{PHP.L.adm_only_installed}</a>
			</div>
            <div class="col-12 col-lg-3">
                <a href="{ADMIN_EXTENSIONS_HOOKS_URL}" class="btn w-100 rounded-0 border btn-accent border-secondary">{PHP.L.Hooks}</a>
			</div>
		</div>
		
		
		
		<!-- BEGIN: SECTION -->
		
		
		<div class="ext-list">
			<h2 class="h5 fw-semibold mb-3 d-flex align-items-center gap-2">
				{ADMIN_EXTENSIONS_SECTION_TITLE}
				<span class="badge rounded-pill text-bg-light border">{ADMIN_EXTENSIONS_CNT_EXTP}</span>
			</h2>
			
			<div class="ext-list-head d-none d-lg-grid">
				<div></div>
				<div>{PHP.L.Name}</div>
				<div>{PHP.L.Code}</div>
				<div>{PHP.L.Version}</div>
				<div>{PHP.L.Parts}</div>
				<div>{PHP.L.Status}</div>
				<div class="text-end">{PHP.L.Action}</div>
			</div>
			
			<!-- BEGIN: ROW -->
			
			<!-- BEGIN: ROW_CAT -->
			<div class="ext-cat"><i class="fa-solid fa-folder-tree"></i>{ADMIN_EXTENSIONS_CAT_TITLE}</div>
			<!-- END: ROW_CAT -->
			
			<!-- BEGIN: ROW_ERROR_EXT -->
			<div class="ext-err"><i class="fa-solid fa-triangle-exclamation me-2"></i><strong>{ADMIN_EXTENSIONS_X_ERR}</strong> — {ADMIN_EXTENSIONS_ERROR_MSG}</div>
			<!-- END: ROW_ERROR_EXT -->
			
			<div class="ext-row">
				
				<div class="ext-icon">{ADMIN_EXTENSIONS_ICON}</div>
				<a href="{ADMIN_EXTENSIONS_DETAILS_URL}">	
					<div class="ext-name-cell">
						<div class="ext-name">{ADMIN_EXTENSIONS_NAME}</div>
						<!-- IF {ADMIN_EXTENSIONS_DESCRIPTION} -->
						<div class="ext-desc">{ADMIN_EXTENSIONS_DESCRIPTION}</div>
						<!-- ENDIF -->
					</div>
				</a>
				<div class="ext-code-cell">
					<div class="ext-mobile-label">{PHP.L.Code}</div>
					<code class="ext-code">{ADMIN_EXTENSIONS_CODE_X}</code>
				</div>
				
				<div class="ext-ver-cell ext-ver text-nowrap">
					<div class="ext-mobile-label">{PHP.L.Version}</div>
					<!-- IF {PHP.part_status} != 3 AND {ADMIN_EXTENSIONS_VERSION_COMPARE} > 0 -->
					<span class="text-danger">{ADMIN_EXTENSIONS_VERSION_INSTALLED}</span>
					<i class="fa-solid fa-arrow-right mx-1 small opacity-50"></i>
					<span class="text-success fw-semibold">{ADMIN_EXTENSIONS_VERSION}</span>
					<!-- ELSE -->
					{ADMIN_EXTENSIONS_VERSION}
					<!-- ENDIF -->
				</div>
				<!-- IF {ADMIN_EXTENSIONS_PARTSCOUNT} != ? -->
				<div class="ext-parts-cell ext-parts">
					<div class="ext-mobile-label">{PHP.L.Parts}</div>
					<span class="ext-parts-num">{ADMIN_EXTENSIONS_PARTSCOUNT}</span>
				</div>
				<!-- ENDIF -->
				
				<div class="ext-status-cell ext-status">
					<div class="ext-mobile-label">{PHP.L.Status}</div>
					{ADMIN_EXTENSIONS_STATUS}
				</div>
				
				
				<div class="ext-actions">
					<!-- IF {ADMIN_EXTENSIONS_TOTALCONFIG} -->
					<a title="{PHP.L.Configuration}" href="{ADMIN_EXTENSIONS_EDIT_URL}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-sliders"></i></a>
					<!-- ENDIF -->
					<!-- IF {ADMIN_EXTENSIONS_STRUCTURE_URL} -->
					<a title="{PHP.L.Structure}" href="{ADMIN_EXTENSIONS_STRUCTURE_URL}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-sitemap"></i></a>
					<!-- ENDIF -->
					<!-- IF {ADMIN_EXTENSIONS_RIGHTS_URL} -->
					<a title="{PHP.L.Rights}" href="{ADMIN_EXTENSIONS_RIGHTS_URL}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-user-shield"></i></a>
					<!-- ENDIF -->
					<!-- IF {ADMIN_EXTENSIONS_ADMIN_URL} -->
					<a title="{PHP.L.Administration}" href="{ADMIN_EXTENSIONS_ADMIN_URL}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-gauge-high"></i></a>
					<!-- ENDIF -->
					<!-- IF {ADMIN_EXTENSIONS_JUMPTO_URL} -->
					<a title="{PHP.L.Open}" href="{ADMIN_EXTENSIONS_JUMPTO_URL}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					<!-- ENDIF -->
				</div>
			</div>
			
			<!-- END: ROW -->
			
			<!-- BEGIN: ROW_ERROR -->
			<div class="ext-err"><i class="fa-solid fa-circle-exclamation me-2"></i><strong>{ADMIN_EXTENSIONS_X}</strong> — {PHP.L.adm_opt_setup_missing}</div>
			<!-- END: ROW_ERROR -->
			
		</div>
		<!-- END: SECTION -->
	</div>
</div>
<!-- END: DEFAULT -->

<!-- BEGIN: DETAILS -->


<div class="row align-items-center mb-5">
	
	<div class="col-12 col-lg-9">
		<div class="gradient-border p-4">
			<h1 class="h3 mb-3">{ADMIN_EXTENSIONS_ICON}  {ADMIN_EXTENSIONS_NAME}</h1>
			<!-- IF {ADMIN_EXTENSIONS_DESCRIPTION} -->
			<p class="fs-5 fw-light">{ADMIN_EXTENSIONS_DESCRIPTION}</p>
			<!-- ENDIF -->
		</div>
	</div>
	
	<div class="col-12 col-lg-3 mt-3 mt-md-0">
		<div class="d-flex flex-column align-items-center align-items-lg-end">
			<div class="mb-3">
				{ADMIN_EXTENSIONS_TYPE}
			</div>
			<div class="mb-3">
				{PHP.L.Status}: {COTCP_EXT_STATUS}
			</div>
		</div>
		<!-- IF {PHP|cot_plugin_active('readme_viewer')} -->
		<!-- IF {ADMIN_EXTENSIONS_HAS_DOC} -->
		<a href="{ADMIN_EXTENSIONS_DOC_URL}" class="btn-as-mega-menu-item mb-0"
		title="{ADMIN_EXTENSIONS_DOC_TITLE}"
		target="_blank"
		rel="noopener noreferrer">
			<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-gauge-high"></i></span>
			<span class="btn-as-mega-menu-text">
				<strong>{ADMIN_EXTENSIONS_DOC_LABEL}</strong>
				<small>{ADMIN_EXTENSIONS_DOC_TITLE}</small>
			</span>
		</a>
		<!-- ENDIF -->
		<!-- ENDIF -->
	</div>
</div>
<div class="row">
	<div class="col-12">
		
		<!-- IF {PHP.isInstalled} AND {PHP.exists} -->
		<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-5 g-3 mb-4">
			
			<!-- IF {ADMIN_EXTENSIONS_JUMPTO_URL} -->
			<div class="col">
				<a href="{ADMIN_EXTENSIONS_JUMPTO_URL}" class="btn-as-mega-menu-item mb-0"
				title="{PHP.L.cotcp_extentions_details_open_hint}" 
				target="_blank" 
				rel="noopener noreferrer">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{PHP.L.Open}</strong>
						<small>{PHP.L.cotcp_extentions_details_open_hint}</small>
					</span>
				</a>
			</div>
			<!-- ENDIF -->
			
			<!-- IF {ADMIN_EXTENSIONS_ADMIN_URL} -->
			<div class="col">
				<a href="{ADMIN_EXTENSIONS_ADMIN_URL}" class="btn-as-mega-menu-item mb-0"
				title="{PHP.L.cotcp_extentions_details_admin_hint}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-gauge-high"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{PHP.L.Administration}</strong>
						<small>{PHP.L.cotcp_extentions_details_admin_hint}</small>
					</span>
				</a>
			</div>
			<!-- ENDIF -->
			
			<!-- IF {ADMIN_EXTENSIONS_TOTALCONFIG} > 0 -->
			<div class="col">
				<a href="{ADMIN_EXTENSIONS_CONFIG_URL}" class="btn-as-mega-menu-item mb-0"
				title="{PHP.L.cotcp_extentions_details_config_hint}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-sliders"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{PHP.L.Configuration} ({ADMIN_EXTENSIONS_TOTALCONFIG})</strong>
						<small>{PHP.L.cotcp_extentions_details_config_hint}</small>
					</span>
				</a>
			</div>
			<!-- ENDIF -->
			
			<!-- IF {ADMIN_EXTENSIONS_RIGHTS_URL} -->
			<div class="col">
				<a href="{ADMIN_EXTENSIONS_RIGHTS_URL}" class="btn-as-mega-menu-item mb-0"
				title="{PHP.L.cotcp_extentions_details_rights_hint}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-user-shield"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{PHP.L.Rights}</strong>
						<small>{PHP.L.cotcp_extentions_details_rights_hint}</small>
					</span>
				</a>
			</div>
			<!-- ENDIF -->
			
			<!-- IF {ADMIN_EXTENSIONS_STRUCTURE_URL} -->
			<div class="col">
				<a href="{ADMIN_EXTENSIONS_STRUCTURE_URL}" class="btn-as-mega-menu-item mb-0"
				title="{PHP.L.cotcp_extentions_details_structure_hint}">
					<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-sitemap"></i></span>
					<span class="btn-as-mega-menu-text">
						<strong>{PHP.L.Structure}</strong>
						<small>{PHP.L.cotcp_extentions_details_structure_hint}</small>
					</span>
				</a>
			</div>
			<!-- ENDIF -->
			
		</div>
		<!-- ENDIF -->
		<div class="list-group list-group-striped mb-3">
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_code_hint}">{PHP.L.Code}:</div>
					<div class="col-12 col-lg-9"><code>{ADMIN_EXTENSIONS_CODE}</code></div>
				</div>
			</div>
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_description_hint}">{PHP.L.Description}:</div>
					<div class="col-12 col-lg-9">{ADMIN_EXTENSIONS_DESCRIPTION}</div>
				</div>
			</div>
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_version_hint}">{PHP.L.Version}:</div>
					<div class="col-12 col-lg-9">
						<!-- IF {PHP.isInstalled} AND {ADMIN_EXTENSIONS_VERSION_COMPARE} > 0 -->
						<span class="text-danger">{ADMIN_EXTENSIONS_VERSION_INSTALLED}</span> /
						<span class="text-success">{ADMIN_EXTENSIONS_VERSION}</span>
						<!-- ELSE -->
						{ADMIN_EXTENSIONS_VERSION}
						<!-- ENDIF -->
					</div>
				</div>
			</div>
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_date_hint}">{PHP.L.Date}:</div>
					<div class="col-12 col-lg-9">{ADMIN_EXTENSIONS_DATE}</div>
				</div>
			</div>
			<!-- IF {ADMIN_EXTENSIONS_CATEGORY_TITLE} AND {ADMIN_EXTENSIONS_CATEGORY} != 'misc-ext' -->
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_category_hint}">{PHP.L.Category}:</div>
					<div class="col-12 col-lg-9" data-category="{ADMIN_EXTENSIONS_CATEGORY}">{ADMIN_EXTENSIONS_CATEGORY_TITLE}</div>
				</div>
			</div>
			<!-- ENDIF -->
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_author_hint}">{PHP.L.Author}:</div>
					<div class="col-12 col-lg-9">{ADMIN_EXTENSIONS_AUTHOR}</div>
				</div>
			</div>
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_copyright_hint}">{PHP.L.Copyright}:</div>
					<div class="col-12 col-lg-9">{ADMIN_EXTENSIONS_COPYRIGHT}</div>
				</div>
			</div>
			<div class="list-group-item list-group-item-warning">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_notes_hint}">{PHP.L.Notes}:</div>
					<div class="col-12 col-lg-9">{ADMIN_EXTENSIONS_NOTES}</div>
				</div>
			</div>
			
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3">
						{PHP.L.Guests}:
						<button type="button"
						class="btn btn-sm btn-link p-0 ms-1 align-middle"
						data-bs-toggle="modal"
						data-bs-target="#cotcpExtAuthGuestsModal"
						aria-label="{PHP.L.cotcp_extentions_details_guests_modal_title}">
							<i class="fa-regular fa-circle-question"></i>
						</button>
					</div>
					<div class="col-12 col-lg-9">
						<span class="badge text-bg-secondary me-1">Auth: {ADMIN_EXTENSIONS_AUTH_GUESTS}</span>
						<span class="badge text-bg-warning me-1">Lock: {ADMIN_EXTENSIONS_LOCK_GUESTS}</span>
						<code class="small">A: {ADMIN_EXTENSIONS_ADMRIGHTS_AUTH_GUESTS} / L: {ADMIN_EXTENSIONS_ADMRIGHTS_LOCK_GUESTS}</code>
					</div>
				</div>
			</div>
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3">
						{PHP.L.Members}:
						<button type="button"
						class="btn btn-sm btn-link p-0 ms-1 align-middle"
						data-bs-toggle="modal"
						data-bs-target="#cotcpExtAuthMembersModal"
						aria-label="{PHP.L.cotcp_extentions_details_members_modal_title}">
							<i class="fa-regular fa-circle-question"></i>
						</button>
					</div>
					<div class="col-12 col-lg-9">
						<span class="badge text-bg-secondary me-1">Auth: {ADMIN_EXTENSIONS_AUTH_MEMBERS}</span>
						<span class="badge text-bg-warning me-1">Lock: {ADMIN_EXTENSIONS_LOCK_MEMBERS}</span>
						<code class="small">A: {ADMIN_EXTENSIONS_ADMRIGHTS_AUTH_MEMBERS} / L: {ADMIN_EXTENSIONS_ADMRIGHTS_LOCK_MEMBERS}</code>
					</div>
				</div>
			</div>
			
			<!-- BEGIN: DEPENDENCIES -->
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_dependencies_hint}">{ADMIN_EXTENSIONS_DEPENDENCIES_TITLE}:</div>
					<div class="col-12 col-lg-9">
						<div class="row row-cols-auto">
							<!-- BEGIN: DEPENDENCIES_ROW -->
							<div class="col" title="{PHP.L.cotcp_extentions_details_dep_row_hint}">
								<span class="badge text-bg-light border me-1">{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_TYPE}</span>
								<!-- IF {ADMIN_EXTENSIONS_DEPENDENCIES_ROW_URL} != '' -->
								<a href="{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_URL}" class="{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_CLASS}">
									<code>{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_CODE}</code> {ADMIN_EXTENSIONS_DEPENDENCIES_ROW_NAME}
								</a>
								<!-- ELSE -->
								<code>{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_CODE}</code>
								<span class="{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_CLASS}">{ADMIN_EXTENSIONS_DEPENDENCIES_ROW_NAME}</span>
								<!-- ENDIF -->
							</div>
							<!-- END: DEPENDENCIES_ROW -->
						</div>
					</div>
				</div>
			</div>
			<!-- END: DEPENDENCIES -->
			
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12">
						<!-- IF !{PHP.isInstalled} AND {PHP.dependencies_satisfied} -->
						<a title="{PHP.L.cotcp_extentions_details_install_hint}" href="{ADMIN_EXTENSIONS_INSTALL_URL}" class="btn btn-outline-primary btn-special m-1">{PHP.L.adm_opt_install}</a>
						<!-- ENDIF -->
						<!-- IF {PHP.isInstalled} -->
						<!-- IF {PHP.exists} -->
						<a title="{PHP.L.cotcp_extentions_details_update_hint}" href="{ADMIN_EXTENSIONS_UPDATE_URL}" class="btn btn-outline-success btn-special m-1">{PHP.L.adm_opt_update}</a>
						<!-- ENDIF -->
						<!-- IF {COTCP_ADMIN_EXTENSIONS_UNINSTALL_CONFIRM_YN} -->
						<a title="{PHP.L.cotcp_extentions_details_uninstall_hint}" href="{COTCP_ADMIN_EXTENSIONS_UNINSTALL_CONFIRM_YN}" class="confirmLink btn btn-danger m-1">{PHP.L.adm_opt_uninstall}</a>
						<!-- ELSE -->
						<a title="{PHP.L.cotcp_extentions_details_uninstall_hint}" href="{ADMIN_EXTENSIONS_UNINSTALL_CONFIRM_URL}" class="ajax btn btn-outline-danger m-1">{PHP.L.adm_opt_uninstall}</a>
						<!-- ENDIF -->
						<a title="{PHP.L.cotcp_extentions_details_pauseall_hint}" href="{ADMIN_EXTENSIONS_PAUSE_URL}" class="btn btn-outline-warning m-1">{PHP.L.adm_opt_pauseall}</a>
						<!-- IF {PHP.exists} -->
						<a title="{PHP.L.cotcp_extentions_details_unpauseall_hint}" href="{ADMIN_EXTENSIONS_UNPAUSE_URL}" class="btn btn-outline-info m-1">{PHP.L.adm_opt_unpauseall}</a>
						<!-- ENDIF -->
						<!-- ENDIF -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="mt-5 mb-5 text-center">
	<a class=""
	type="button"
	data-bs-toggle="collapse"
	data-bs-target="#cotcpExtDevBlock"
	aria-expanded="false"
	aria-controls="cotcpExtDevBlock"
	title="{PHP.L.cotcp_extentions_details_developers_title}">
		<span class="text-warning">
			<i class="fa-solid fa-laptop-code fa-2xl"></i>
		</span>
	</a>
</div>

<div class="collapse" id="cotcpExtDevBlock">
	<div class="d-flex align-items-center mt-5">
		<hr class="flex-grow-1">
		<div class="fw-semibold text-muted text-uppercase mx-2">
			<i class="fa-solid fa-layer-group me-1"></i>{PHP.L.cotcp_extentions_details_developers_title}
		</div>
		<hr class="flex-grow-1">
	</div>
	<h2 title="{PHP.L.cotcp_extentions_details_parts_hint}">{PHP.L.Parts}:</h2>
	<div class="list-group list-group-striped mb-3">
		<div class="list-group-item list-group-item-dark">
			<div class="row align-items-center fw-bold">
				<div class="col-12 col-lg-2" title="{PHP.L.cotcp_extentions_details_parts_col_part_hint}">{PHP.L.Part}</div>
				<div class="col-12 col-lg-4" title="{PHP.L.cotcp_extentions_details_parts_col_file_hint}">{PHP.L.File}</div>
				<div class="col-12 col-lg-2" title="{PHP.L.cotcp_extentions_details_parts_col_hooks_hint}">{PHP.L.Hooks}</div>
				<div class="col-12 col-lg-1" title="{PHP.L.cotcp_extentions_details_parts_col_order_hint}">{PHP.L.Order}</div>
				<div class="col-12 col-lg-1" title="{PHP.L.cotcp_extentions_details_parts_col_status_hint}">{PHP.L.Status}</div>
				<div class="col-12 col-lg-2" title="{PHP.L.cotcp_extentions_details_parts_col_action_hint}">{PHP.L.Action}</div>
			</div>
		</div>
		<!-- BEGIN: ROW_ERROR_PART -->
		<div class="list-group-item">
			<div class="row align-items-center">
				<div class="col-12 col-lg-1">{ADMIN_EXTENSIONS_DETAILS_ROW_I_1}</div>
				<div class="col-12 col-lg-1">{ADMIN_EXTENSIONS_DETAILS_ROW_PART}</div>
				<div class="col-12 col-lg-2">{ADMIN_EXTENSIONS_DETAILS_ROW_FILE}</div>
				<div class="col-12 col-lg-2">{ADMIN_EXTENSIONS_DETAILS_ROW_HOOKS}</div>
				<div class="col-12 col-lg-5">{ADMIN_EXTENSIONS_DETAILS_ROW_ERROR}</div>
			</div>
		</div>
		<!-- END: ROW_ERROR_PART -->
		<!-- BEGIN: ROW_PART -->
		<div class="list-group-item">
			<div class="row align-items-center">
				
				<div class="col-12 col-lg-2 text-wrap">#{ADMIN_EXTENSIONS_DETAILS_ROW_I_1} {ADMIN_EXTENSIONS_DETAILS_ROW_PART}</div>
				<div class="col-12 col-lg-4 text-wrap">{ADMIN_EXTENSIONS_DETAILS_ROW_FILE}</div>
				<div class="col-12 col-lg-2 text-wrap" title="{PHP.L.cotcp_extentions_details_parts_col_hooks_hint}">
					<div class="small text-muted">{PHP.L.adm_hooks_in_file}:</div>
					{ADMIN_EXTENSIONS_DETAILS_ROW_HOOKS}
					<!-- IF {ADMIN_EXTENSIONS_DETAILS_ROW_HOOKS_INSTALLED} -->
					<div class="small text-muted mt-1">{PHP.L.adm_hooks_installed}:</div>
					{ADMIN_EXTENSIONS_DETAILS_ROW_HOOKS_INSTALLED}
					<!-- ENDIF -->
				</div>
				<div class="col-12 col-lg-1 text-wrap" title="{PHP.L.cotcp_extentions_details_parts_col_order_hint}">
					<!-- IF {ADMIN_EXTENSIONS_DETAILS_ROW_ORDER_INSTALLED} != '' AND {ADMIN_EXTENSIONS_DETAILS_ROW_ORDER_INSTALLED} != {ADMIN_EXTENSIONS_DETAILS_ROW_ORDER} -->
					<span class="text-danger">{ADMIN_EXTENSIONS_DETAILS_ROW_ORDER_INSTALLED}</span> /
					<span class="text-success">{ADMIN_EXTENSIONS_DETAILS_ROW_ORDER}</span>
					<!-- ELSE -->
					{ADMIN_EXTENSIONS_DETAILS_ROW_ORDER}
					<!-- ENDIF -->
				</div>
				<div class="col-12 col-lg-1" title="{PHP.L.cotcp_extentions_details_parts_col_status_hint}">{ADMIN_EXTENSIONS_DETAILS_ROW_STATUS}</div>
				<div class="col-12 col-lg-2" title="{PHP.L.cotcp_extentions_details_parts_col_action_hint}">
					<!-- BEGIN: ROW_PART_NOTINSTALLED -->
					–
					<!-- END: ROW_PART_NOTINSTALLED -->
					<!-- BEGIN: ROW_PART_PAUSE -->
					<a href="{ADMIN_EXTENSIONS_DETAILS_ROW_PAUSEPART_URL}" class="ajax btn btn-outline-secondary">{PHP.L.adm_opt_pause}</a>
					<!-- END: ROW_PART_PAUSE -->
					<!-- BEGIN: ROW_PART_UNPAUSE -->
					<a href="{ADMIN_EXTENSIONS_DETAILS_ROW_UNPAUSEPART_URL}" class="ajax btn btn-outline-info">{PHP.L.adm_opt_unpause}</a>
					<!-- END: ROW_PART_UNPAUSE -->
				</div>
			</div>
		</div>
		<!-- END: ROW_PART -->
	</div>
	
	<h2 title="{PHP.L.cotcp_extentions_details_tags_hint}">{PHP.L.Tags}:</h2>
	<div class="list-group list-group-striped mb-3">
		<div class="list-group-item list-group-item-dark">
			<div class="row align-items-center fw-bold">
				<div class="col-12 col-lg-1">#</div>
				<div class="col-12 col-lg-3" title="{PHP.L.cotcp_extentions_details_tags_col_part_hint}">{PHP.L.Part}</div>
				<div class="col-12 col-lg-8" title="{PHP.L.cotcp_extentions_details_tags_col_files_tags_hint}">{PHP.L.Files} / {PHP.L.Tags}</div>
			</div>
		</div>
		<!-- BEGIN: ROW_ERROR_TAGS -->
		<div class="list-group-item">
			<div class="row align-items-center">
				<div class="col-12 col-lg-1">{ADMIN_EXTENSIONS_DETAILS_ROW_I_1}</div>
				<div class="col-12 col-lg-3">{ADMIN_EXTENSIONS_DETAILS_ROW_PART}</div>
				<div class="col-12 col-lg-8">{PHP.L.None}</div>
			</div>
		</div>
		<!-- END: ROW_ERROR_TAGS -->
		<!-- BEGIN: ROW_TAGS -->
		<div class="list-group-item">
			<div class="row align-items-center">
				<div class="col-12 col-lg-1">{ADMIN_EXTENSIONS_DETAILS_ROW_I_1}</div>
				<div class="col-12 col-lg-3">{ADMIN_EXTENSIONS_DETAILS_ROW_PART}</div>
				<div class="col-12 col-lg-8">
					<div class="mb-1"><code>{ADMIN_EXTENSIONS_DETAILS_ROW_FILE}</code></div>
					{ADMIN_EXTENSIONS_DETAILS_ROW_LISTTAGS}
				</div>
			</div>
		</div>
		<!-- END: ROW_TAGS -->
	</div>
	
</div>



<div class="modal fade" id="cotcpExtAuthGuestsModal" tabindex="-1" aria-labelledby="cotcpExtAuthGuestsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cotcpExtAuthGuestsModalLabel">{PHP.L.cotcp_extentions_details_guests_modal_title}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{PHP.L.cotcp_extentions_details_rights_modal_close}"></button>
			</div>
            <div class="modal-body">
                {PHP.L.cotcp_extentions_details_guests_hint_html}
			</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{PHP.L.cotcp_extentions_details_rights_modal_close}</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="cotcpExtAuthMembersModal" tabindex="-1" aria-labelledby="cotcpExtAuthMembersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cotcpExtAuthMembersModalLabel">{PHP.L.cotcp_extentions_details_members_modal_title}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{PHP.L.cotcp_extentions_details_rights_modal_close}"></button>
			</div>
            <div class="modal-body">
                {PHP.L.cotcp_extentions_details_members_hint_html}
			</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{PHP.L.cotcp_extentions_details_rights_modal_close}</button>
			</div>
		</div>
	</div>
</div>
<!-- END: DETAILS -->

<!-- BEGIN: HOOKS -->
<div class="py-4">
    <div class="row">
        <div class="col-12">
            <h2>{PHP.L.Hooks} ({ADMIN_EXTENSIONS_CNT_HOOK}):</h2>
            <div class="list-group list-group-striped mb-3">
                <div class="list-group-item list-group-item-dark">
                    <div class="row align-items-center fw-bold">
                        <div class="col-12 col-lg-4">{PHP.L.Hooks}</div>
                        <div class="col-12 col-lg-3">{PHP.L.Plugin}</div>
                        <div class="col-12 col-lg-2">{PHP.L.Order}</div>
                        <div class="col-12 col-lg-3">{PHP.L.Active}</div>
					</div>
				</div>
                <!-- BEGIN: HOOKS_ROW -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-4">{ADMIN_EXTENSIONS_HOOK}</div>
                        <div class="col-12 col-lg-3"><code>{ADMIN_EXTENSIONS_CODE}</code></div>
                        <div class="col-12 col-lg-2 text-center">{ADMIN_EXTENSIONS_ORDER}</div>
                        <div class="col-12 col-lg-3 text-center">{ADMIN_EXTENSIONS_ACTIVE}</div>
					</div>
				</div>
                <!-- END: HOOKS_ROW -->
			</div>
		</div>
	</div>
</div>
<!-- END: HOOKS -->


<!-- IF {PHP|cot_plugin_active('cotcp')} AND {PHP.cfg.plugin.cotcp.tplpathenableview} == '1' -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->