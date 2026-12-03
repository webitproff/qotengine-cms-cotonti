<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.config.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.config.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.config.php
	* Назначение:
	*   Шаблон раздела «Конфигурация» админ-панели Cotonti. Работает
	*   в двух режимах (BEGIN-блоки):
	*     EDIT    — форма редактирования параметров одного раздела
	*               (конфигурация core-раздела, модуля или плагина);
	*     DEFAULT — список всех разделов по трём группам (Core / Modules /
	*               Plugins) в виде Bootstrap-табов. Табы строятся JS
	*               из содержимого #config-tabs-content (см. ниже).
	*   Позволяет просматривать и редактировать параметры конфигурации,
	*   сбрасывать отдельные параметры, переходить к настройкам любого
	*   установленного расширения и любого core-раздела.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/config
	*   ПРИМЕР https://abuyfile.com/ru/admin/config?n=edit&o=core&p=security
	*   ПРИМЕР https://abuyfile.com/ru/admin/config?n=edit&o=module&p=page
	*
	* Основные параметры URL:
	*   m=config                  — раздел «Конфигурация»;
	*   n=edit                    — режим редактирования (EDIT);
	*   o=core|module|plug        — владелец настроек, по умолчанию core;
	*   p=<категория>             — код раздела (core) или расширения;
	*                               по умолчанию global;
	*   a=update                  — сохранить форму EDIT (POST);
	*   a=reset&v=<имя_параметра> — сбросить один параметр (GET).
	*
	* Основные теги шаблона:
	*
	*   ===== EDIT — форма редактирования раздела =====
	*     ADMIN_CONFIG_FORM_URL                    — action формы
	*                                                (m=config&n=edit&o=…&p=…&a=update);
	*     ADMIN_CONFIG_ROW                         — блок строки-параметра;
	*       ADMIN_CONFIG_FIELDSET_BEGIN            — вложенный блок-разделитель;
	*         ADMIN_CONFIG_FIELDSET_TITLE          — заголовок разделителя
	*                                                (для config_type=separator
	*                                                или для первой группы
	*                                                с config_subcat='__default');
	*       ADMIN_CONFIG_ROW_OPTION                — вложенный блок параметра;
	*         ADMIN_CONFIG_ROW_CONFIG_TITLE        — название параметра
	*                                                (из cot_config_titles());
	*         ADMIN_CONFIG_ROW_CONFIG              — HTML поля ввода
	*                                                (из cot_config_input());
	*         ADMIN_CONFIG_ROW_CONFIG_MORE         — подсказка к параметру;
	*         ADMIN_CONFIG_ROW_CONFIG_MORE_URL     — URL сброса одного параметра
	*                                                (a=reset&v=<имя>).
	*   Локализация: {PHP.L.Parameter}, {PHP.L.Value}, {PHP.L.Reset},
	*                {PHP.L.Update} — стандартные ключи ядра.
	*
	*   ===== DEFAULT — список разделов по группам =====
	*   Внешний контейнер вкладок (строится JS):
	*     #config-tabs-nav                         — <ul class="nav nav-pills">,
	*                                                наполняется JS-ом из
	*                                                #config-tabs-content;
	*     #config-tabs-content                     — контейнер .tab-pane.
	*
	*   Один блок ADMIN_CONFIG_COL = одна группа (Core / Modules / Plugins):
	*     ADMIN_CONFIG_COL_CAPTION                 — подпись группы: «Ядро»,
	*                                                «Модули», «Плагины»
	*                                                (из $L['Core'|'Modules'|'Plugins'],
	*                                                assign в PHP). Используется
	*                                                как data-caption панели —
	*                                                из него JS строит кнопку вкладки.
	*
	*   Внутри ADMIN_CONFIG_COL (выводится только если активен плагин cotcp):
	*     ADMIN_CONFIG_COL_TITLE                   — заголовок вкладки.
	*                                                Присваивается подклассом
	*                                                CotcpAdminConfigXTemplate
	*                                                через хук admin.config.first
	*                                                (плагин cotcp). Ключ
	*                                                локализации по итерации:
	*                                                #1 cotcp_plug_config_core_intab_title,
	*                                                #2 cotcp_plug_config_module_intab_title,
	*                                                #3 cotcp_plug_config_plug_intab_title;
	*     ADMIN_CONFIG_COL_TITLE_HINT              — краткая подсказка под
	*                                                заголовком (ключи
	*                                                cotcp_plug_config_*_intab_title_hint);
	*     ADMIN_CONFIG_COL_EXTENDED_INFO           — расширенный блок справки
	*                                                (ключи
	*                                                cotcp_plug_config_*_intab_extended_info).
	*
	*   Строка списка разделов (BEGIN: ADMIN_CONFIG_ROW):
	*     ADMIN_CONFIG_ROW_NUM                     — порядковый номер;
	*     ADMIN_CONFIG_ROW_ODDEVEN                 — атрибут data-oddeven.
	*                                                В admin.config.php
	*                                                assign этого тега
	*                                                закомментирован — на
	*                                                странице значение
	*                                                остаётся пустым;
	*     ADMIN_CONFIG_ROW_URL                     — URL перехода к
	*                                                редактированию раздела
	*                                                (class="ajax" → загрузка
	*                                                в #ajaxBlock);
	*     ADMIN_CONFIG_ROW_ICON                    — HTML-иконка раздела
	*                                                (или расширения);
	*     ADMIN_CONFIG_ROW_NAME                    — название: для core —
	*                                                $L['core_<p>'] или код;
	*                                                для module/plug —
	*                                                имя расширения;
	*     ADMIN_CONFIG_ROW_DESC                    — описание: для core —
	*                                                $L['core_<p>_desc'] или
	*                                                пусто; для module/plug —
	*                                                desc расширения;
	*     ADMIN_CONFIG_ROW_ICO                     — иконка legacy-режима
	*                                                (выводится только если
	*                                                $cfg['legacyMode'] = true).
	*
	*   ===== FOOTNOTE (вне BEGIN-блоков, перед закрытием MAIN) =====
	*     COTCP_ADMIN_CONFIG_FOOTNOTE              — примечание/предупреждение
	*                                                под формой. Присваивается
	*                                                хуком admin.config.tags
	*                                                файла
	*                                                plugins/cotcp/cotcp.admin.config.tags.php
	*                                                из ключа локализации
	*                                                cotcp_plug_admin_config_footnote.
	*                                                Выводится только если
	*                                                активен плагин cotcp.
	*
	*   ===== Отладка (в конце шаблона) =====
	*     PHP.cfg.debug_mode                       — флаг отладочного режима;
	*     PHP.usr.isadmin                          — флаг администратора;
	*     PHP|cot_debug_tpl_url()                  — абсолютный путь
	*                                                к текущему tpl;
	*     PHP.L.cotcp_path_current_tpl             — заголовок
	*                                                «Путь текущего шаблона»
	*                                                (ключ из lang cotcp).
	*
	*   JS-поведение (внутри блока DEFAULT):
	*     • #config-tabs-nav   — контейнер под кнопки вкладок; JS удаляет
	*                            старое содержимое и создаёт <li><button>
	*                            для каждого .tab-pane из #config-tabs-content.
	*                            Подпись кнопки берётся из
	*                            data-caption="{ADMIN_CONFIG_COL_CAPTION}".
	*     • #config-tabs-content — контейнер с панелями .tab-pane. Каждая
	*                            панель получает id="config-tab-pane-N",
	*                            aria-labelledby="config-tab-btn-N",
	*                            класс show active — для первой панели.
	*     • History: history.scrollRestoration = 'manual' — отключение
	*       авто-восстановления скролла при back/forward/reload.
	*     • pageshow (e.persisted) — при возврате из bfcache кнопки
	*       вкладок очищаются, после чего buildTabs() пересобирает их.
	*     • MutationObserver на document.body — реагирует на AJAX-подмену
	*       контента #ajaxBlock и пересобирает вкладки. Первый переход
	*       из EDIT в DEFAULT вызывает scrollTo(0,0).
	*     • window.scrollTo(0, 0) после сборки вкладок — компенсирует
	*       автофокус Bootstrap на активной кнопке.
	*     • CSS-фолбэк (в <style> в конце блока DEFAULT):
	*         #config-tabs-nav:empty ~ #config-tabs-content
	*             > .tab-pane:first-of-type { display: block; opacity: 1; }
	*       — если JS не сработал и nav пуст, показывается первая вкладка.
	*
	* Используемые плагины (опционально):
	*   cotcp — через хук admin.config.first подменяет $t на подкласс
	*           CotcpAdminConfigXTemplate (см.
	*           plugins/cotcp/cotcp.admin.config.first.php), который
	*           считает вызовы $t->parse('MAIN.DEFAULT.ADMIN_CONFIG_COL')
	*           и на итерациях 1/2/3 (Core/Modules/Plugins) подставляет
	*           теги ADMIN_CONFIG_COL_TITLE, ADMIN_CONFIG_COL_TITLE_HINT,
	*           ADMIN_CONFIG_COL_EXTENDED_INFO из соответствующих ключей
	*           локализации. Без активного cotcp эти три тега остаются
	*           пустыми, соответствующие блоки в шаблоне не выводятся.
	*           Через хук admin.config.tags файл
	*           plugins/cotcp/cotcp.admin.config.tags.php присваивает
	*           COTCP_ADMIN_CONFIG_FOOTNOTE.
	*
	* Хуки (в system/admin/admin.config.php):
	*   admin.config.first                    — сразу после создания $t,
	*                                           до switch ($n);
	*   admin.config.edit.first               — в ветке EDIT, до обработки
	*                                           a=update / a=reset;
	*   admin.config.edit.update.done         — в EDIT после сохранения
	*                                           (перед очисткой кэша);
	*   admin.config.edit.reset.done          — в EDIT после сброса одного
	*                                           параметра;
	*   admin.config.edit.main                — в EDIT после сборки
	*                                           breadcrumb;
	*   admin.config.edit.loop                — в EDIT в цикле параметров
	*                                           (Part1 : Set до цикла,
	*                                           Part2 : Include в цикле);
	*   admin.config.edit.tags                — в EDIT перед $t->parse('MAIN.EDIT');
	*   admin.config.default.tags             — в DEFAULT перед
	*                                           $t->parse('MAIN.DEFAULT');
	*   admin.config.tags                     — в конце, перед финальным
	*                                           $t->parse('MAIN').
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

<div class="mb-3">
	<div class="row g-2">
		<!-- IF {COTCP_ADMIN_CONFIG_EXTENSIONS_DETAILS_URL} --> 
		<div class="col-12 col-lg-3">
			<a class="btn-as-mega-menu-item" href="{COTCP_ADMIN_CONFIG_EXTENSIONS_DETAILS_URL}" title="{PHP.L.cotcp_plug_config_adminconfig_extensions_details_title_hint}">
				<span class="btn-as-mega-menu-icon"><i class="fa-solid fa-gear"></i></span>
				<span class="btn-as-mega-menu-text">
					<strong>{PHP.L.cotcp_plug_config_adminconfig_extensions_details_title} </strong>
					<small>{PHP.L.cotcp_plug_config_adminconfig_extensions_details_title_hint}</small>
				</span>
			</a>
		</div>
		<!-- ENDIF -->
		
<!-- IF {COTCP_ADMIN_CONFIG_EXTENSIONS_ADMIN_URL} --> 
<div class="col-12 col-lg-3">
    <a class="btn-as-mega-menu-item" href="{COTCP_ADMIN_CONFIG_EXTENSIONS_ADMIN_URL}" title="{PHP.L.cotcp_plug_config_adminconfig_extensions_admin_title_hint}">
        <span class="btn-as-mega-menu-icon"><i class="fa-solid fa-sliders"></i></span>
        <span class="btn-as-mega-menu-text">
            <strong>{PHP.L.cotcp_plug_config_adminconfig_extensions_admin_title}</strong>
            <small>{PHP.L.cotcp_plug_config_adminconfig_extensions_admin_title_hint}</small>
        </span>
    </a>
</div>
<!-- ENDIF -->
		
	</div>
</div> 

{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<!-- BEGIN: EDIT -->






<div class="row mb-5">
	<div class="col-12">
		<form name="saveconfig" id="saveconfig" action="{ADMIN_CONFIG_FORM_URL}" method="post" class="ajax">
			<div class="list-group list-group-striped mb-3">
				<div class="list-group-item py-3" style="background-color: var(--sidebar-bg)">
					<div class="row align-items-center fw-bold">
						<div class="col-12 col-md-5">
							<span class="fs-5 font-monospace text-uppercase">{PHP.L.Parameter}</span>
						</div>
						<div class="col-12 col-md-6">
							<span class="fs-5 font-monospace text-uppercase">{PHP.L.Value}</span>
						</div>
						<div class="col-12 col-md-1">{PHP.L.Reset}</div>
					</div>
				</div>
				
				<!-- BEGIN: ADMIN_CONFIG_ROW -->
				
				<!-- BEGIN: ADMIN_CONFIG_FIELDSET_BEGIN -->
				<div class="list-group-item list-group-item-secondary">
					<div class="row">
						<div class="col-12">
							<h4>{ADMIN_CONFIG_FIELDSET_TITLE}</h4>
						</div>
					</div>
				</div>
				<!-- END: ADMIN_CONFIG_FIELDSET_BEGIN -->
				
				<!-- BEGIN: ADMIN_CONFIG_ROW_OPTION -->
				<div class="list-group-item py-3">
					<div class="row align-items-center">
						<div class="col-12 col-md-5">
							{ADMIN_CONFIG_ROW_CONFIG_TITLE}:
						</div>
						<div class="col-12 col-md-6">
							{ADMIN_CONFIG_ROW_CONFIG}
							<!-- IF {ADMIN_CONFIG_ROW_CONFIG_MORE} -->
							<div class="adminconfigmore">{ADMIN_CONFIG_ROW_CONFIG_MORE}</div>
							<!-- ENDIF -->
						</div>
						<div class="col-12 col-md-1 text-center">
							<a href="{ADMIN_CONFIG_ROW_CONFIG_MORE_URL}" class="button">{PHP.L.Reset}</a>
						</div>
					</div>
				</div>
				<!-- END: ADMIN_CONFIG_ROW_OPTION -->
				
				<!-- END: ADMIN_CONFIG_ROW -->
			</div>
			<div class="text-end">
				<input type="submit" class="btn btn-primary" value="{PHP.L.Update}" />
			</div>
		</form>
	</div>
</div>

<!-- END: EDIT -->

<!-- BEGIN: DEFAULT -->

<div class="row">
	<div class="col-12">
		
		<ul class="nav nav-pills flex-column flex-sm-row mb-4 gap-2" id="config-tabs-nav" role="tablist"></ul>
		
		<div class="tab-content mb-5" id="config-tabs-content">
			
			<!-- BEGIN: ADMIN_CONFIG_COL -->
			<div class="tab-pane fade" role="tabpanel" data-caption="{ADMIN_CONFIG_COL_CAPTION}">
				
				<!-- IF {PHP|cot_plugin_active('cotcp')} -->
				
				<!-- Заголовок вкладки -->
				<h2>{ADMIN_CONFIG_COL_TITLE}</h2>
				
				<!-- Краткая подсказка -->
				<!-- IF {ADMIN_CONFIG_COL_TITLE_HINT} -->
				<p>{ADMIN_CONFIG_COL_TITLE_HINT}</p>
				<!-- ENDIF -->
				
				<!-- Расширенная справка -->
				<!-- IF {ADMIN_CONFIG_COL_EXTENDED_INFO} -->
				<div class="alert alert-info" role="alert">{ADMIN_CONFIG_COL_EXTENDED_INFO}</div>
				<!-- ENDIF -->
				
				<!-- ENDIF -->
				
				<ul class="cfg list-group">
					<!-- BEGIN: ADMIN_CONFIG_ROW -->
					<li class="list-group-item"
					data-num="{ADMIN_CONFIG_ROW_NUM}"
					data-oddeven="{ADMIN_CONFIG_ROW_ODDEVEN}">
						<a href="{ADMIN_CONFIG_ROW_URL}" class="ajax">
							{ADMIN_CONFIG_ROW_ICON}
							{ADMIN_CONFIG_ROW_NAME}
						</a>
						<!-- IF {ADMIN_CONFIG_ROW_DESC} -->
						<div class="adminconfigdesc small text-muted">{ADMIN_CONFIG_ROW_DESC}</div>
						<!-- ENDIF -->
						<!-- IF {ADMIN_CONFIG_ROW_ICO} -->
						<span class="adminconfiglegacyico">{ADMIN_CONFIG_ROW_ICO}</span>
						<!-- ENDIF -->
					</li>
					<!-- END: ADMIN_CONFIG_ROW -->
				</ul>
			</div>
			<!-- END: ADMIN_CONFIG_COL -->
			
		</div>
		
	</div>
</div>

<script>
	(function () {
		// Отключаем авто-восстановление скролла браузером (bfcache, back/forward, reload)
		if ('scrollRestoration' in history) {
			history.scrollRestoration = 'manual';
		}
		
		function buildTabs() {
			var nav = document.getElementById('config-tabs-nav');
			var content = document.getElementById('config-tabs-content');
			if (!nav || !content) return;
			
			var panes = content.querySelectorAll(':scope > .tab-pane');
			
			if (!panes.length) {
				nav.innerHTML = '';
				return;
			}
			if (nav.children.length === panes.length) return;
			
			nav.innerHTML = '';
			
			panes.forEach(function (pane, i) {
				if (!pane.id) pane.id = 'config-tab-pane-' + i;
				var btnId = 'config-tab-btn-' + i;
				var li = document.createElement('li');
				li.className = 'nav-item';
				li.setAttribute('role', 'presentation');
				
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'nav-link' + (i === 0 ? ' active' : '');
				btn.id = btnId;
				btn.setAttribute('data-bs-toggle', 'pill');
				btn.setAttribute('data-bs-target', '#' + pane.id);
				btn.setAttribute('role', 'tab');
				btn.setAttribute('aria-controls', pane.id);
				btn.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
				btn.textContent = pane.dataset.caption || ('Tab ' + (i + 1));
				
				li.appendChild(btn);
				nav.appendChild(li);
				
				pane.setAttribute('aria-labelledby', btnId);
				if (i === 0) pane.classList.add('show', 'active');
			});
			
			// Bootstrap Tab фокусирует активную кнопку → браузер скроллит к ней на 100-150px
			if (document.activeElement && document.activeElement.blur) {
				document.activeElement.blur();
			}
			window.scrollTo(0, 0);
		}
		
		document.addEventListener('DOMContentLoaded', buildTabs);
		
		// Back/forward из bfcache: DOM восстановлен как был, вкладки могут быть не собраны
		window.addEventListener('pageshow', function (e) {
			if (e.persisted) {
				var nav = document.getElementById('config-tabs-nav');
				if (nav) nav.innerHTML = '';
				var content = document.getElementById('config-tabs-content');
				if (content) {
					content.querySelectorAll(':scope > .tab-pane').forEach(function (p) {
						p.classList.remove('show', 'active');
					});
				}
			}
			buildTabs();
		});
		
		// AJAX-подмена контента: пересобрать вкладки после загрузки
		if (window.MutationObserver) {
			var pending = null;
			var wasEdit = null;
			new MutationObserver(function () {
				if (pending) return;
				pending = requestAnimationFrame(function () {
					pending = null;
					buildTabs();
					var isEdit = !!document.getElementById('saveconfig');
					if (isEdit !== wasEdit) {
						wasEdit = isEdit;
						if (isEdit) {
							window.scrollTo(0, 0);
						}
					}
				});
			}).observe(document.body, { childList: true, subtree: true });
		}
	})();
</script>
<style>
	/* Фолбэк: если JS не сработал и nav пуст — показать первую вкладку */
	#config-tabs-nav:empty ~ #config-tabs-content > .tab-pane:first-of-type {
    display: block !important;
    opacity: 1 !important;
	}
</style>

<!-- END: DEFAULT -->

<!-- IF {PHP|cot_plugin_active('cotcp')} -->
<!-- IF {COTCP_ADMIN_CONFIG_FOOTNOTE} -->
<div class="mb-3">
	<div class="alert alert-warning" role="alert">
		<div class="text-danger fw-semibold">{COTCP_ADMIN_CONFIG_FOOTNOTE}</div>
	</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- IF {PHP|cot_plugin_active('cotcp')} AND {PHP.cfg.plugin.cotcp.tplpathenableview} == '1' -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->