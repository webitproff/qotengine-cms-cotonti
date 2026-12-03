<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.log.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.log.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.log.php
	* Назначение:
	*   Шаблон страницы «Логирование» админ-панели Cotonti. Показывает
	*   журнал активности из таблицы $db_logger с фильтром по группе
	*   событий (all / def / adm / for / sec / usr / plg), сортировкой
	*   по log_id DESC (новые сверху) и пагинацией. Позволяет очистить
	*   журнал полностью (Purge all) — только для пользователей с
	*   флагом $usr['isadmin'] и с проверкой CSRF-токена.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/log
	*   ПРИМЕР https://abuyfile.com/ru/admin/log?n=sec
	*   ПРИМЕР https://abuyfile.com/ru/admin/log?n=adm&d=15
	*
	* Основные параметры URL:
	*   m=log                — раздел «Логирование»;
	*   n=<группа>           — фильтр по группе логов: all (по умолчанию),
	*                          def, adm, for, sec, usr, plg;
	*   d=<смещение>         — страница пагинации (по $cfg['maxrowsperpage'],
	*                          fallback 15);
	*   a=purge&x=<token>    — полная очистка таблицы $db_logger
	*                          (TRUNCATE); требует $usr['isadmin'] и
	*                          cot_check_xg().
	*
	* Основные теги шаблона:
	*
	*   Шапка страницы (выводятся в вёрстке cotcp):
	*     ADMIN_LOG_TOTALDBLOG             — общее число строк в таблице
	*                                        $db_logger (без учёта фильтра,
	*                                        $db->countRows);
	*     ADMIN_LOG_URL_PRUNE              — URL очистки журнала
	*                                        (a=purge + CSRF-токен x).
	*                                        В шаблоне кнопка выводится
	*                                        всегда; фактическая очистка
	*                                        выполняется в PHP только
	*                                        при $usr['isadmin'] (см. ниже).
	*
	*   Фильтр по группе (BEGIN: GROUP_SELECT_OPTION):
	*     ADMIN_LOG_OPTION_VALUE_URL       — URL перехода к группе
	*                                        (m=log&n=<группа>);
	*     ADMIN_LOG_OPTION_GRP_NAME        — локализованное название
	*                                        группы ($L['All'], $L['Default'],
	*                                        $L['Administration'], $L['Forums'],
	*                                        $L['Security'], $L['Users'],
	*                                        $L['Plugins']);
	*     ADMIN_LOG_OPTION_SELECTED        — строка selected="selected"
	*                                        для текущей группы, иначе
	*                                        пусто.
	*   В шаблоне опции обёрнуты в <select onchange="redirect(this)">.
	*   Функция redirect() определена вне этого шаблона (в общем
	*   окружении админки, подключаемом через warnings.tpl или admin.tpl).
	*
	*   Строка журнала (BEGIN: LOG_ROW):
	*     ADMIN_LOG_ROW_LOG_ID             — log_id;
	*     ADMIN_LOG_ROW_DATE               — log_date через
	*                                        cot_date('datetime_medium', …);
	*     ADMIN_LOG_ROW_DATE_STAMP         — raw log_date (timestamp).
	*                                        В PHP assign есть, в вёрстке
	*                                        cotcp НЕ выводится;
	*     ADMIN_LOG_ROW_URL_IP_SEARCH      — URL поиска по IP
	*                                        (m=other&p=ipsearch&a=search
	*                                        + id=<ip> + CSRF-токен). Строится
	*                                        только если активен плагин
	*                                        ipsearch; иначе пустая строка;
	*     ADMIN_LOG_ROW_LOG_IP             — log_ip;
	*     ADMIN_LOG_ROW_LOG_NAME           — log_name (имя пользователя
	*                                        или иной идентификатор из
	*                                        таблицы $db_logger);
	*     ADMIN_LOG_ROW_URL_LOG_GROUP      — URL перехода к группе
	*                                        (m=log&n=<log_group>);
	*     ADMIN_LOG_ROW_LOG_GROUP          — локализованное название
	*                                        группы, если оно есть в
	*                                        $log_groups, иначе значение
	*                                        log_group как есть;
	*     ADMIN_LOG_ROW_LOG_TEXT           — htmlspecialchars(log_text).
	*
	*   Пагинация и сводка (вне LOG_ROW):
	*     ADMIN_LOG_PAGINATION_PREV        — HTML ссылки «назад»;
	*     ADMIN_LOG_PAGINATION_NEXT        — HTML ссылки «вперёд»;
	*     ADMIN_LOG_PAGNAV                 — HTML номеров страниц;
	*     ADMIN_LOG_TOTALITEMS             — всего записей по текущему
	*                                        фильтру ($n);
	*     ADMIN_LOG_ON_PAGE                — выведено строк на странице
	*                                        (значение $ii после цикла).
	*   В вёрстке cotcp блок пагинации обёрнут в IF {ADMIN_LOG_PAGNAV}.
	*
	*   Отладка (в конце MAIN):
	*     В шаблоне проверяется наличие функции cot_tpl_url (НЕ
	*     cot_debug_tpl_url — отличие от многих других шаблонов cotcp).
	*     При её наличии выводится:
	*       {PHP.L.cotcp_path_current_tpl}  — заголовок «Путь к шаблону»;
	*       {PHP|cot_tpl_url('admin.log', 'core', true)} — абсолютный
	*                                       путь к tpl.
	*
	* Локализация (используется в шаблоне):
	*   PHP.L.adm_log               — заголовок страницы;
	*   PHP.L.adm_log_desc          — описание страницы (см. также
	*                                 $adminHelp в PHP — этот же текст
	*                                 выводится в блоке справки admin.tpl);
	*   PHP.L.adm_purgeall          — подпись кнопки Purge all;
	*   PHP.L.Group                 — заголовок select-фильтра групп;
	*   PHP.L.Date, PHP.L.Ip, PHP.L.User, PHP.L.Log — заголовки колонок;
	*   PHP.L.Total, PHP.L.Onpage   — подписи под пагинацией.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.log.php):
	*   • Доступ к странице: cot_auth('admin','a','R'); при отсутствии —
	*     cot_block. Обратите внимание: это право на ЧТЕНИЕ, не на
	*     администрирование.
	*   • Очистка журнала (a=purge) выполняется в PHP только при
	*     $usr['isadmin'] = true. Пользователи с правом R, но без
	*     isadmin, видят кнопку Purge all в шаблоне, однако при клике
	*     очистки не произойдёт (условие a=='purge' && $usr['isadmin']
	*     ложно). Никакой ошибки не выводится.
	*   • Перед очисткой проверяется cot_check_xg() — CSRF-токен
	*     должен быть в GET (формируется через cot_xg() в URL кнопки).
	*   • Очистка выполняется SQL-запросом TRUNCATE к таблице $db_logger.
	*     Это удаляет все записи независимо от текущего фильтра $n
	*     и не влияет на другие таблицы.
	*   • После очистки выводится cot_message('adm_ref_prune') или
	*     cot_message('Error') — в зависимости от результата TRUNCATE.
	*   • Значение $n по умолчанию — 'all' (если GET-параметр пуст).
	*     Допустимые значения $n определяются массивами $log_groups
	*     в PHP. Значения вне массива не отфильтровываются специально —
	*     они попадают в WHERE log_group='<значение>', что может
	*     дать пустой результат.
	*   • Сортировка журнала: ORDER BY log_id DESC — новые записи
	*     сверху, старые снизу.
	*   • Размер страницы — $cfg['maxrowsperpage'] (fallback 15),
	*     одинаковый для ADMIN_LOG_TOTALITEMS и пагинации.
	*   • $adminHelp задаётся в PHP как Cot::$L['adm_log_desc'] и
	*     выводится в блоке справки admin.tpl (id="cotcp-help-block").
	*     В вёрстке cotcp тот же текст дополнительно выводится в шапке
	*     страницы через {PHP.L.adm_log_desc}.
	*   • ADMIN_LOG_ROW_URL_IP_SEARCH формируется только при активном
	*     плагине ipsearch. При отсутствии плагина тег остаётся пустой
	*     строкой, а в шаблоне вокруг IP стоит <a href=""> — ссылка
	*     ведёт на текущую страницу.
	*
	* Хуки (в system/admin/admin.log.php):
	*   admin.log.first              — после создания $t, до обработки
	*                                  a=purge и до пагинации;
	*   admin.log.purge              — в обработчике a=purge перед
	*                                  TRUNCATE $db_logger;
	*   admin.log.loop               — в цикле вывода записей журнала
	*                                  (Part1 : Set до цикла,
	*                                  Part2 : Include в цикле);
	*   admin.log.tags               — перед финальным $t->parse('MAIN').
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
<div class="row align-items-center mb-3">
	
	<div class="col-12 col-lg-9">
		<div class="gradient-border p-4">
			<h2><i class="fa-solid fa-align-left me-3"></i>{PHP.L.adm_log} </h2>
			<p>{PHP.L.adm_log_desc}</p>
		</div>
	</div>
	
	<div class="col-12 col-lg-3 mt-3 mt-md-0">
		<h2 class="fw-semibold text-danger"><i class="fa-solid fa-database"></i> {ADMIN_LOG_TOTALDBLOG}</h2>
		<p>{PHP.L.adm_log_db_rows}</p>
		<a title="{PHP.L.adm_purgeall}" href="{ADMIN_LOG_URL_PRUNE}" class="ajax btn btn-danger w-100">{PHP.L.adm_purgeall}</a>
	</div>
</div>

<form action="" class="mb-5">
	<div class="row">
		<div class="col-12 col-md-4">
			<label class="form-label">{PHP.L.Group}:</label>
			<select name="groups" class="form-select" onchange="redirect(this)">
				<!-- BEGIN: GROUP_SELECT_OPTION -->
				<option value="{ADMIN_LOG_OPTION_VALUE_URL}"{ADMIN_LOG_OPTION_SELECTED}>{ADMIN_LOG_OPTION_GRP_NAME}</option>
				<!-- END: GROUP_SELECT_OPTION -->
			</select>
		</div>
	</div>
</form>

<div class="list-group mb-5">
	<div class="list-group-item list-group-item-dark">
		<div class="row align-items-center fw-bold">
			<div class="col-12 col-md-1">#</div>
			<div class="col-12 col-md-2">{PHP.L.Date} (GMT)</div>
			<div class="col-12 col-md-2">{PHP.L.Ip}</div>
			<div class="col-12 col-md-2">{PHP.L.User}</div>
			<div class="col-12 col-md-2">{PHP.L.Group}</div>
			<div class="col-12 col-md-3">{PHP.L.Log}</div>
		</div>
	</div>
	<!-- BEGIN: LOG_ROW -->
	<div class="list-group-item">
		<div class="row align-items-center">
			<div class="col-12 col-md-1 text-center">{ADMIN_LOG_ROW_LOG_ID}</div>
			<div class="col-12 col-md-2 text-center">{ADMIN_LOG_ROW_DATE}</div>
			<div class="col-12 col-md-2 text-center"><a href="{ADMIN_LOG_ROW_URL_IP_SEARCH}">{ADMIN_LOG_ROW_LOG_IP}</a></div>
			<div class="col-12 col-md-2 text-center">{ADMIN_LOG_ROW_LOG_NAME}</div>
			<div class="col-12 col-md-2 text-center"><a href="{ADMIN_LOG_ROW_URL_LOG_GROUP}" class="ajax">{ADMIN_LOG_ROW_LOG_GROUP}</a></div>
			<div class="col-12 col-md-3">{ADMIN_LOG_ROW_LOG_TEXT}</div>
		</div>
	</div>
	<!-- END: LOG_ROW -->
</div>

<!-- IF {ADMIN_LOG_PAGNAV} -->
<div class="mb-5">
	<nav aria-label="Pagination" class="mb-3">
		<ul class="pagination justify-content-center">
			{ADMIN_LOG_PAGINATION_PREV}
			{ADMIN_LOG_PAGNAV}
			{ADMIN_LOG_PAGINATION_NEXT}
		</ul>
	</nav>
	<div class="text-center mb-2">{PHP.L.Total}: {ADMIN_LOG_TOTALITEMS}, {PHP.L.Onpage}: {ADMIN_LOG_ON_PAGE}</div>
</div>
<!-- ENDIF -->


<!-- IF {PHP|function_exists('cot_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_tpl_url('admin.log', 'core', true)}</div>
</div>
<!-- ENDIF -->

<!-- END: MAIN -->