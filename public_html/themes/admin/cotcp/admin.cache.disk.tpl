<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.cache.disk.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.cache.disk.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.cache.disk.php
	* Назначение:
	*   Шаблон страницы «Дисковый кэш» админ-панели Cotonti. Показывает
	*   содержимое каталога $cfg['cache_dir'] по подкаталогам: количество
	*   файлов и суммарный размер по каждому. Позволяет:
	*     • обновить страницу (Refresh) — просто перечитать состояние;
	*     • удалить весь кэш (Purge all) — очищает $cfg['cache_dir']
	*       полностью, включая подкаталоги;
	*     • удалить один элемент (Delete) — конкретный подкаталог или
	*       только «корневые» файлы кэша (маркер *files*).
	*   Оба действия удаления (purge и delete) — с проверкой CSRF-токена.
	*   Служебные файлы cache_dir/index.html и cache_dir/.htaccess
	*   не удаляются.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/cache?m=cache&s=disk
	*
	* Основные параметры URL:
	*   m=cache              — раздел «Кэш»;
	*   s=disk               — подраздел «Дисковый кэш» (только файлы);
	*   a=purge&x=<token>    — удалить весь дисковый кэш (POST не требуется,
	*                          проверяется cot_check_xg());
	*   a=delete&id=<item>&x=<token>
	*                        — удалить один элемент кэша.
	*                          <item> — имя подкаталога относительно
	*                          $cfg['cache_dir'] (например, static,
	*                          templates, sql) ИЛИ специальный маркер
	*                          *files* (константа
	*                          COT_DISKCACHE_ONLYFILES) — удаляет
	*                          только файлы в корне cache_dir, не трогая
	*                          подкаталоги.
	*
	* Основные теги шаблона:
	*
	*   Верхняя панель:
	*     ADMIN_DISKCACHE_URL_REFRESH        — URL обновления страницы
	*                                          (m=cache&s=disk), кнопка
	*                                          class="ajax" — грузится в
	*                                          #ajaxBlock;
	*     ADMIN_DISKCACHE_URL_PURGE          — URL полной очистки
	*                                          (a=purge + CSRF-токен),
	*                                          кнопка class="ajax".
	*
	*   Таблица элементов кэша (BEGIN: ADMIN_DISKCACHE_ROW):
	*     ADMIN_DISKCACHE_ITEM_NAME          — имя элемента: либо
	*                                          «*files*» — файлы в корне
	*                                          cache_dir, либо имя
	*                                          подкаталога (без пути);
	*     ADMIN_DISKCACHE_FILES              — количество файлов в
	*                                          элементе (для подкаталога —
	*                                          вместе с вложенными файлами
	*                                          + сами вложенные каталоги,
	*                                          см. cot_diskcache_calc());
	*     ADMIN_DISKCACHE_SIZE               — суммарный размер файлов
	*                                          в байтах;
	*     ADMIN_DISKCACHE_ITEM_DEL_URL       — URL удаления элемента
	*                                          (a=delete + id + CSRF-токен),
	*                                          кнопка class="ajax";
	*     ADMIN_DISKCACHE_ROW_ODDEVEN        — odd/even класс (в PHP
	*                                          assign есть, в вёрстке
	*                                          cotcp тег не выводится).
	*
	*   Итоговая строка:
	*     ADMIN_DISKCACHE_CACHEFILES         — суммарное количество
	*                                          файлов по всем элементам;
	*     ADMIN_DISKCACHE_CACHESIZE          — суммарный размер в байтах
	*                                          по всем элементам.
	*
	*   Отладка (в конце MAIN):
	*     PHP|cot_debug_tpl_url()            — абсолютный путь к tpl
	*                                          (только если функция
	*                                          существует);
	*     PHP.L.cotcp_path_current_tpl       — заголовок блока
	*                                          «Путь текущего шаблона».
	*
	* Локализация (используется в шаблоне):
	*   PHP.L.adm_diskcache        — заголовок страницы;
	*   PHP.L.adm_diskcache_desc   — описание страницы;
	*   PHP.L.Refresh              — подпись кнопки Refresh;
	*   PHP.L.adm_purgeall         — подпись кнопки Purge all;
	*   PHP.L.Item                 — заголовок колонки «Элемент»;
	*   PHP.L.Files                — заголовок колонки «Файлы»;
	*   PHP.L.Size                 — заголовок колонки «Размер»;
	*   PHP.L.Delete               — подпись кнопки/колонки «Удалить»;
	*   PHP.L.Total                — заголовок итоговой строки.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.cache.disk.php):
	*   • Доступ: cot_auth('admin','a','R'); при отсутствии — cot_block.
	*   • Константа COT_DISKCACHE_ONLYFILES = '*files*' — спец-маркер
	*     для корневых файлов кэша. Используется и в URL (id=*files*),
	*     и при формировании списка cot_diskcache_list().
	*   • cot_diskcache_list() возвращает только НЕПУСТЫЕ элементы:
	*     подкаталог или *files* попадают в список только если в них
	*     есть хотя бы один файл.
	*   • Purge (a=purge):
	*       — требует cot_check_xg() — CSRF-токен в GET;
	*       — вызывает cot_diskcache_clearall(): очищает корень
	*         cache_dir (без подкаталогов) и каждый подкаталог
	*         рекурсивно, затем удаляет сами подкаталоги (rm_dir=true);
	*       — после успешной очистки дополнительно удаляет из БД
	*         запись cot_rc_html в таблице cot_cache
	*         (сброс кэша консолидации ресурсов);
	*       — файлы cache_dir/index.html и cache_dir/.htaccess
	*         НЕ удаляются.
	*   • Delete (a=delete):
	*       — требует cot_check_xg() — CSRF-токен в GET;
	*       — $id не должен содержать слэшей ('/' и '\'), не должен
	*         быть '.' или '..' (защита от path traversal);
	*       — если $id = '*files*' → удаляются файлы в корне cache_dir
	*         без рекурсии, подкаталоги не трогаются;
	*       — если $id = имя подкаталога → каталог рекурсивно очищается
	*         и затем сам удаляется;
	*       — если $id = 'static' или $id = '*files*' → дополнительно
	*         удаляется запись cot_rc_html из cot_cache (сброс
	*         консолидации ресурсов);
	*       — файлы cache_dir/index.html и cache_dir/.htaccess
	*         НЕ удаляются.
	*   • cot_diskcache_calc($dir, $do_subdirs):
	*       — для корня cache_dir ($do_subdirs = false) считает только
	*         файлы, не считая подкаталоги;
	*       — для подкаталогов ($do_subdirs = true) рекурсивно
	*         считает файлы и добавляет по +1 к счётчику за каждый
	*         вложенный каталог. Значение ADMIN_DISKCACHE_FILES для
	*         подкаталога = файлы + вложенные каталоги;
	*       — размер ADMIN_DISKCACHE_SIZE считается только по файлам,
	*         без учёта метаданных каталогов.
	*
	* Хуки (в system/admin/admin.cache.disk.php):
	*   admin.cache.disk.first           — после создания $t, до обработки a=purge/a=delete;
	*   admin.cache.disk.loop            — в цикле вывода элементов кэша
	*                                      (Part1 : Set до цикла,
	*                                      Part2 : Include в цикле);
	*   admin.cache.disk.tags            — перед финальным $t->parse('MAIN').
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
			<h2><i class="fa-solid fa-compact-disc fa-xl me-2"></i>{PHP.L.adm_diskcache} </h2>
			<p>{PHP.L.adm_diskcache_desc}</p>
		</div>
	</div>
	
	<div class="col-12 col-lg-3 mt-3 mt-md-0">
		<div class="row mb-3 gy-3">
			<div class="col-12">
				<a href="{ADMIN_DISKCACHE_URL_REFRESH}" class="ajax btn btn-primary w-100">{PHP.L.Refresh}</a>
			</div>
			<div class="col-12">
				<a href="{ADMIN_DISKCACHE_URL_PURGE}" class="ajax btn btn-danger w-100">{PHP.L.adm_purgeall}</a>
			</div>
		</div>
	</div>
	
</div>

<div class="row py-5">
	<div class="col-12">
		<div class="list-group mb-3">
			<div class="list-group-item list-group-item-dark">
				<div class="row align-items-center fw-bold">
					<div class="col-12 col-md-3">{PHP.L.Item}</div>
					<div class="col-12 col-md-3">{PHP.L.Files}</div>
					<div class="col-12 col-md-3">{PHP.L.Size}</div>
					<div class="col-12 col-md-3">{PHP.L.Delete}</div>
				</div>
			</div>
			
			<!-- BEGIN: ADMIN_DISKCACHE_ROW -->
			<div class="list-group-item">
				<div class="row align-items-center">
					<div class="col-12 col-md-3">{ADMIN_DISKCACHE_ITEM_NAME}</div>
					<div class="col-12 col-md-3">{ADMIN_DISKCACHE_FILES}</div>
					<div class="col-12 col-md-3">{ADMIN_DISKCACHE_SIZE}</div>
					<div class="col-12 col-md-3">
						<a title="{PHP.L.Delete}" href="{ADMIN_DISKCACHE_ITEM_DEL_URL}" class="ajax btn btn-danger">{PHP.L.Delete}</a>
					</div>
				</div>
			</div>
			<!-- END: ADMIN_DISKCACHE_ROW -->
			
			<div class="list-group-item list-group-item-secondary">
				<div class="row align-items-center fw-bold">
					<div class="col-12 col-md-3">{PHP.L.Total}:</div>
					<div class="col-12 col-md-3">{ADMIN_DISKCACHE_CACHEFILES}</div>
					<div class="col-12 col-md-3">{ADMIN_DISKCACHE_CACHESIZE}</div>
					<div class="col-12 col-md-3"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- IF {PHP|cot_plugin_active('cotcp')} AND {PHP.cfg.plugin.cotcp.tplpathenableview} == '1' -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->