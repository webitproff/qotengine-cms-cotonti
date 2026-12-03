<!--
	* Page XTools — stats widget for the admin home mainpanel
	*
	* Filename: _ _ _ _ _ _ _ pagextools.admin.home.tpl
	* Base path:_ _ _ _ _ _ _ plugins/pagextools/tpl/pagextools.admin.home.tpl
	* Recommended: _ _ _ _ _  themes/admin/{admintheme}/plugins/pagextools/pagextools.admin.home.tpl
	* Business logic: _ _ _ _ _ _ _ plugins/pagextools/pagextools.admin.home.php
	* Hook:  admin.home.mainpanel  (Order=10)
	*
	* Назначение:
	*   Виджет статистики модуля Pages для главной страницы админ-панели.
	*   Встраивается в блок MAINPANEL шаблона admin.home.tpl через хук
	*   admin.home.mainpanel (файл плагина pagextools.admin.home.php
	*   возвращает готовый HTML в переменную $line, ядро подставляет её
	*   в тег <открывающая фигурная скобка>ADMIN_HOME_MAINPANEL<закрывающая фигурная>).
	*   Показывает: счётчики по статусам, активность за сегодня/неделю/месяц,
	*   суммарные просмотры, топ категорий, топ авторов, последние
	*   5 публикаций, топ-10 по просмотрам. Содержит ссылки на настройки
	*   модуля, структуру категорий, extrafields и добавление страницы.
	*   Виджет выводится только администраторам модуля page.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin   (главная админки)
	*
	* Основные параметры URL:
	*   Параметров у самого шаблона нет. Значения приходят из PHP-контроллера
	*   плагина (pagextools.admin.home.php), который вызывается на главной
	*   админки. Отдельного URL у виджета не существует.
	*
	* Доступ:
	*   cot_auth('page', 'any') — если $isadmin = false, плагин
	*   делает return и виджет не выводится вовсе.
	*
	* Основные теги шаблона:
	*
	*   ===== Шапка карточки =====
	*     ADMIN_HOME_URL                — URL раздела страниц в админке
	*                                     (m=page);
	*     PHP.L.Pages                   — заголовок карточки.
	*
	*   ===== Верхний блок «ожидают утверждения» =====
	*   Выводится только при IF ADMIN_HOME_HAS_PENDING (true, если есть
	*   страницы со state = STATE_PENDING):
	*     ADMIN_HOME_QUEUE_URL          — URL очереди на утверждение
	*                                     (m=page&filter=valqueue);
	*     ADMIN_HOME_PENDING            — количество страниц в очереди;
	*     PHP.L.page_status_pending     — подпись статуса.
	*
	*   ===== Пустое состояние =====
	*   Выводится при IF ADMIN_HOME_IS_EMPTY (total = 0):
	*     PHP.L.pagextools_stats_no_pages — «страниц нет».
	*
	*   ===== Общий счётчик =====
	*   Выводится при IF ADMIN_HOME_HAS_ITEMS (total > 0):
	*     ADMIN_HOME_TOTAL              — общее число страниц в БД;
	*     PHP.L.Total                   — подпись.
	*
	*   ===== Сетка из 4 счётчиков по статусам =====
	*     ADMIN_HOME_PUBLISHED          — опубликованные (STATE_PUBLISHED);
	*     ADMIN_HOME_PENDING            — на модерации (STATE_PENDING);
	*     ADMIN_HOME_DRAFTS             — черновики (STATE_DRAFT);
	*     ADMIN_HOME_TOTAL              — всего;
	*     PHP.L.page_status_published, PHP.L.page_status_pending,
	*     PHP.L.page_status_draft, PHP.L.Total — подписи.
	*
	*   ===== Прогресс-бар опубликованного =====
	*     ADMIN_HOME_PUBLISHED_PCT      — процент опубликованных
	*                                     (round(published / total * 100, 1)),
	*                                     0 если total = 0.
	*
	*   ===== Топ категорий (BEGIN: TOP_CATS) =====
	*   Список формируется запросом GROUP BY page_cat ORDER BY cnt DESC
	*   LIMIT 5. Строка — BEGIN: TOP_CAT_ROW:
	*     TOP_CAT_URL                   — URL раздела с фильтром по категории
	*                                     (m=page&c=<код>);
	*     TOP_CAT_TITLE                 — заголовок категории
	*                                     (structure['page'][code]['title'],
	*                                     htmlspecialchars);
	*     TOP_CAT_COUNT                 — число страниц в категории.
	*   Пустое состояние — BEGIN: TOP_CATS_EMPTY:
	*     PHP.L.None                    — «нет данных».
	*   Заголовок блока: PHP.L.pagextools_stats_top_cats.
	*
	*   ===== Активность =====
	*     ADMIN_HOME_TODAY              — страниц с page_date >=
	*                                     «сегодня 00:00»;
	*     ADMIN_HOME_WEEK               — page_date >= now − 7*86400;
	*     ADMIN_HOME_MONTH              — page_date >= now − 30*86400;
	*     ADMIN_HOME_VIEWS              — SUM(page_count) по всем страницам
	*                                     (number_format с пробелом);
	*     PHP.L.pagextools_stats_activity, PHP.L.pagextools_stats_today,
	*     PHP.L.pagextools_stats_week, PHP.L.pagextools_stats_month,
	*     PHP.L.Hits — подписи.
	*
	*   ===== Последние публикации (BEGIN: RECENT_ITEMS) =====
	*   5 последних по page_date DESC (LIMIT 5). Строка — BEGIN: RECENT_ROW:
	*     RECENT_ITEM_URL               — публичный URL страницы
	*                                     (cot_page_url);
	*     RECENT_ITEM_STATE_CLASS       — CSS-суффикс статуса:
	*                                     success / warning / secondary;
	*     RECENT_ITEM_ID                — page_id;
	*     RECENT_ITEM_TITLE             — заголовок (htmlspecialchars);
	*     RECENT_ITEM_CAT               — название категории
	*                                     (htmlspecialchars);
	*     RECENT_ITEM_DATE              — cot_date('datetime_short').
	*   Пустое состояние — BEGIN: RECENT_EMPTY: PHP.L.None.
	*   Заголовок блока: PHP.L.pagextools_stats_latest.
	*   В PHP дополнительно assign-ятся, но в этом шаблоне НЕ выводятся:
	*     RECENT_ITEM_STATE_LANG        — локализованный статус;
	*     RECENT_ITEM_OWNER             — имя владельца.
	*
	*   ===== Топ просмотров (BEGIN: TOP_VIEWED) =====
	*   Выбираются ТОЛЬКО опубликованные (STATE_PUBLISHED), сортировка
	*   page_count DESC, LIMIT 10 (не 5). Строка — BEGIN: TOP_VIEWED_ROW:
	*     TOP_VIEWED_URL                — публичный URL страницы;
	*     TOP_VIEWED_ID                 — page_id;
	*     TOP_VIEWED_TITLE              — заголовок (htmlspecialchars);
	*     TOP_VIEWED_CAT                — название категории;
	*     TOP_VIEWED_COUNT              — page_count, number_format с пробелом.
	*   Пустое состояние — BEGIN: TOP_VIEWED_EMPTY: PHP.L.None.
	*   Заголовок блока: PHP.L.pagextools_stats_top_viewed.
	*
	*   ===== Топ авторов (BEGIN: TOP_AUTHORS) =====
	*   GROUP BY page_ownerid WHERE page_ownerid > 0 ORDER BY cnt DESC
	*   LIMIT 5. Строка — BEGIN: TOP_AUTHOR_ROW:
	*     TOP_AUTHOR_URL                — профиль пользователя
	*                                     (users?m=details&id=<id>);
	*     TOP_AUTHOR_NAME               — имя (htmlspecialchars), при пустом
	*                                     значении подставляется «#<id>»;
	*     TOP_AUTHOR_COUNT              — число страниц автора.
	*   Пустое состояние — BEGIN: TOP_AUTHORS_EMPTY: PHP.L.None.
	*   Заголовок блока: PHP.L.pagextools_stats_top_authors.
	*   В PHP дополнительно assign-ится, но в шаблоне НЕ выводится:
	*     TOP_AUTHOR_ID.
	*
	*   ===== Нижняя панель ссылок =====
	*     ADMIN_HOME_URL                — кнопка «Администрирование»
	*                                     (m=page);
	*     ADMIN_HOME_CONFIG_URL         — настройки модуля
	*                                     (m=config&n=edit&o=module&p=page);
	*     ADMIN_HOME_STRUCTURE_URL      — структура категорий
	*                                     (m=structure&n=page);
	*     ADMIN_HOME_EXTRAFIELDS_URL    — extrafields модуля
	*                                     (m=extrafields&n=<db_pages>);
	*     ADMIN_HOME_ADD_URL            — добавление страницы
	*                                     (page?m=add), открывается
	*                                     в новой вкладке.
	*   Подписи: PHP.L.Administration, PHP.L.pagextools_admin_config,
	*   PHP.L.pagextools_admin_structure, PHP.L.pagextools_admin_extrafields,
	*   PHP.L.pagextools_admin_add_page.
	*
	*   ===== Отладка =====
	*     TPL_PATH                      — абсолютный URL текущего tpl.
	*                                     Выводится в конце блока MAIN
	*                                     в alert, если не пуст.
	*
	* Ассигновано в PHP, но не используется в шаблоне:
	*   ADMIN_HOME_PENDING_PCT, ADMIN_HOME_DRAFTS_PCT — проценты для
	*   статусов, не выводятся.
	*
	* Используемые плагины и модули:
	*   page — источник данных (страницы, структура категорий);
	*   users — JOIN для имён владельцев.
	*
	* Хуки (в pagextools.admin.home.php):
	*   admin.home.mainpanel     — точка входа самого виджета в главной
	*                              админке (Order=10);
	*   pagextools.admin.home.tags — внутренний хук плагина перед
	*                              финальным $tt->parse('MAIN');
	*                              позволяет другим плагинам добавить
	*                              собственные теги в объект $tt.
	*
	*   • Не содержит собственных обёрток BEGIN: MAIN, потому что
	*     вставляется в admin.home.tpl как строка ($line).
	*
	* Source and updates   https://github.com/webitproff/pagextools-cotonti
	* Page in Marketplace: https://abuyfile.com/ru/market/cotonti/plugs/pagextools
	* Support:             https://abuyfile.com/ru/forums/cotonti/custom/plugs
	*
	* Date: Oct 31, 2026
	*
	* @package pagextools
	* @version 1.0.0
	* @author webitproff
	* @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
	* @license BSD-3-Clause
-->
<!-- BEGIN: MAIN -->
<div class="card border-0 shadow-sm mb-3 pagextools-admin-home">
    <div class="card-header bg-primary bg-gradient text-white d-flex align-items-center justify-content-between py-2">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-file-lines me-2"></i>
            <strong>{PHP.L.Pages}</strong>
		</div>
        <a href="{ADMIN_HOME_URL}" class="btn btn-sm btn-light py-0 px-2" title="{PHP.L.Administration}">
            <i class="fa-solid fa-arrow-right"></i>
		</a>
	</div>
	
    <div class="card-body py-3">
		
        <!-- IF {ADMIN_HOME_HAS_PENDING} -->
        <a href="{ADMIN_HOME_QUEUE_URL}"
		class="alert alert-warning d-flex align-items-center text-decoration-none mb-3 py-2 px-2 small">
            <i class="fa-solid fa-clock-rotate-left me-2"></i>
            <span class="flex-grow-1">{PHP.L.page_status_pending}</span>
            <span class="badge bg-warning text-dark">{ADMIN_HOME_PENDING}</span>
		</a>
        <!-- ENDIF -->
		
        <!-- IF {ADMIN_HOME_IS_EMPTY} -->
        <div class="text-center text-muted small py-3">
            <i class="fa-solid fa-file-circle-xmark fa-2x mb-2 d-block opacity-50"></i>
            {PHP.L.pagextools_stats_no_pages}
		</div>
        <!-- ENDIF -->
		
        <!-- IF {ADMIN_HOME_HAS_ITEMS} -->
        <div class="alert alert-warning mb-3" role="alert">
            <div class="text-muted small fst-italic">{PHP.L.Total} {ADMIN_HOME_TOTAL}</div>
		</div>
        <!-- ENDIF -->
		
        <div class="row g-2 mb-3">
            <div class="col-6">
                <div class="border rounded p-2 text-center h-100 bg-success bg-opacity-10">
                    <div class="text-success fw-bold fs-5 lh-1">{ADMIN_HOME_PUBLISHED}</div>
                    <div class="mt-1">{PHP.L.page_status_published}</div>
				</div>
			</div>
            <div class="col-6">
                <div class="border rounded p-2 text-center h-100 bg-warning bg-opacity-10">
                    <div class="text-warning fw-bold fs-5 lh-1">{ADMIN_HOME_PENDING}</div>
                    <div class="mt-1">{PHP.L.page_status_pending}</div>
				</div>
			</div>
            <div class="col-6">
                <div class="border rounded p-2 text-center h-100 bg-secondary bg-opacity-10">
                    <div class="text-secondary fw-bold fs-5 lh-1">{ADMIN_HOME_DRAFTS}</div>
                    <div class="mt-1">{PHP.L.page_status_draft}</div>
				</div>
			</div>
            <div class="col-6">
                <div class="border rounded p-2 text-center h-100 bg-primary bg-opacity-10">
                    <div class="text-primary fw-bold fs-5 lh-1">{ADMIN_HOME_TOTAL}</div>
                    <div class="mt-1">{PHP.L.Total}</div>
				</div>
			</div>
		</div>
		
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
                <span><i class="fa-solid fa-circle-check text-success me-1"></i>{PHP.L.page_status_published}</span>
                <span class="fw-semibold">{ADMIN_HOME_PUBLISHED_PCT}%</span>
			</div>
            <div class="progress" style="height:6px;">
                <div class="progress-bar bg-success" style="width:{ADMIN_HOME_PUBLISHED_PCT}%"></div>
			</div>
		</div>
		
	</div>
</div>

<div class="row g-2 mb-3">
    <div class="col-6">
        <div class="card border-0 shadow-sm mb-3 pagextools-admin-home">
            <div class="card-body py-3">
                <div class="d-flex align-items-center my-4">
                    <hr class="flex-grow-1">
                    <div class="fw-semibold text-muted text-uppercase mx-2">
                        <i class="fa-solid fa-layer-group me-1"></i>{PHP.L.pagextools_stats_top_cats}
					</div>
                    <hr class="flex-grow-1">
				</div>
                <!-- BEGIN: TOP_CATS -->
                <div class="mb-3">
                    <!-- BEGIN: TOP_CAT_ROW -->
                    <a href="{TOP_CAT_URL}"
					class="d-flex justify-content-between align-items-center text-decoration-none text-body py-1 top-cat-row">
                        <span class="text-truncate me-2">
                            <i class="fa-solid fa-folder text-muted me-1"></i>{TOP_CAT_TITLE}
						</span>
                        <span class="badge bg-secondary bg-opacity-25 text-secondary">{TOP_CAT_COUNT}</span>
					</a>
                    <!-- END: TOP_CAT_ROW -->
                    <!-- BEGIN: TOP_CATS_EMPTY -->
                    <div class="text-muted small fst-italic">{PHP.L.None}</div>
                    <!-- END: TOP_CATS_EMPTY -->
				</div>
                <!-- END: TOP_CATS -->
			</div>
		</div>
	</div>
	
    <div class="col-6">
        <div class="card border-0 shadow-sm mb-3 pagextools-admin-home">
            <div class="card-body py-3">
                <div class="d-flex align-items-center my-4">
                    <hr class="flex-grow-1">
                    <div class="fw-semibold text-muted text-uppercase mx-2">
                        <i class="fa-solid fa-chart-line me-1"></i>{PHP.L.pagextools_stats_activity}
					</div>
                    <hr class="flex-grow-1">
				</div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fa-solid fa-calendar-day me-1 text-muted"></i>{PHP.L.pagextools_stats_today}</span>
                        <strong>{ADMIN_HOME_TODAY}</strong>
					</div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fa-solid fa-calendar-week me-1 text-muted"></i>{PHP.L.pagextools_stats_week}</span>
                        <strong>{ADMIN_HOME_WEEK}</strong>
					</div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fa-solid fa-calendar me-1 text-muted"></i>{PHP.L.pagextools_stats_month}</span>
                        <strong>{ADMIN_HOME_MONTH}</strong>
					</div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fa-solid fa-eye me-1 text-muted"></i>{PHP.L.Hits}</span>
                        <strong>{ADMIN_HOME_VIEWS}</strong>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card border-0 shadow-sm mb-3 pagextools-admin-home">
    <div class="card-body py-3">
        <div class="d-flex align-items-center my-4">
            <hr class="flex-grow-1">
            <div class="fw-semibold text-muted text-uppercase mx-2">
                <i class="fa-solid fa-clock-rotate-left me-1"></i>{PHP.L.pagextools_stats_latest}
			</div>
            <hr class="flex-grow-1">
		</div>
        <div class="mb-3">
            <!-- BEGIN: RECENT_ITEMS -->
            <!-- BEGIN: RECENT_ROW -->
            <a href="{RECENT_ITEM_URL}"
			class="d-flex align-items-start text-decoration-none text-body py-1 border-bottom border-light-subtle recent-row">
                <span class="badge bg-{RECENT_ITEM_STATE_CLASS} bg-opacity-25 text-{RECENT_ITEM_STATE_CLASS} me-2 flex-shrink-0">
                    #{RECENT_ITEM_ID}
				</span>
                <span class="flex-grow-1 text-truncate">
                    <span class="d-block text-truncate fw-medium">{RECENT_ITEM_TITLE}</span>
                    <span class="d-block text-muted">
                        <i class="fa-regular fa-folder me-1"></i>{RECENT_ITEM_CAT}
                        · {RECENT_ITEM_DATE}
					</span>
				</span>
			</a>
            <!-- END: RECENT_ROW -->
            <!-- BEGIN: RECENT_EMPTY -->
            <div class="text-muted small fst-italic">{PHP.L.None}</div>
            <!-- END: RECENT_EMPTY -->
            <!-- END: RECENT_ITEMS -->
		</div>
	</div>
</div>

<div class="card border-0 shadow-sm mb-3 pagextools-admin-home">
    <div class="card-body py-3">
        <div class="d-flex align-items-center my-4">
            <hr class="flex-grow-1">
            <div class="fw-semibold text-muted text-uppercase mx-2">
                <i class="fa-solid fa-fire text-danger me-1"></i>{PHP.L.pagextools_stats_top_viewed}
			</div>
            <hr class="flex-grow-1">
		</div>
        <!-- BEGIN: TOP_VIEWED -->
        <div class="mb-3">
            <!-- BEGIN: TOP_VIEWED_ROW -->
            <a href="{TOP_VIEWED_URL}"
			class="d-flex justify-content-between align-items-center text-decoration-none text-body py-1 top-viewed-row">
                <span class="text-truncate me-2">
                    <span class="badge bg-danger bg-opacity-25 text-danger me-1">#{TOP_VIEWED_ID}</span>
                    {TOP_VIEWED_TITLE}
                    <span class="text-muted">· {TOP_VIEWED_CAT}</span>
				</span>
                <span class="badge bg-danger bg-opacity-25 text-danger-emphasis flex-shrink-0">
                    <i class="fa-solid fa-eye me-1"></i>{TOP_VIEWED_COUNT}
				</span>
			</a>
            <!-- END: TOP_VIEWED_ROW -->
            <!-- BEGIN: TOP_VIEWED_EMPTY -->
            <div class="text-muted small fst-italic">{PHP.L.None}</div>
            <!-- END: TOP_VIEWED_EMPTY -->
		</div>
        <!-- END: TOP_VIEWED -->
	</div>
</div>

<div class="card border-0 shadow-sm mb-3 pagextools-admin-home">
    <div class="card-body py-3">
        <div class="d-flex align-items-center my-4">
            <hr class="flex-grow-1">
            <div class="fw-semibold text-muted text-uppercase mx-2">
                <i class="fa-solid fa-user-tie me-1"></i>{PHP.L.pagextools_stats_top_authors}
			</div>
            <hr class="flex-grow-1">
		</div>
        <!-- BEGIN: TOP_AUTHORS -->
        <div class="mb-3">
            <!-- BEGIN: TOP_AUTHOR_ROW -->
            <a href="{TOP_AUTHOR_URL}"
			class="d-flex justify-content-between align-items-center text-decoration-none text-body py-1 top-author-row">
                <span class="fs-5"><i class="fa-solid fa-user me-2"></i>{TOP_AUTHOR_NAME}</span>
                <span class="badge bg-info bg-opacity-25 text-info-emphasis">{TOP_AUTHOR_COUNT}</span>
			</a>
            <!-- END: TOP_AUTHOR_ROW -->
            <!-- BEGIN: TOP_AUTHORS_EMPTY -->
            <div class="text-muted small fst-italic">{PHP.L.None}</div>
            <!-- END: TOP_AUTHORS_EMPTY -->
		</div>
        <!-- END: TOP_AUTHORS -->
	</div>
</div>

<div class="d-flex align-items-center my-4">
    <hr class="flex-grow-1">
    <div class="small fw-semibold text-muted text-uppercase mx-2">
        <a href="{ADMIN_HOME_URL}" class="btn btn-sm btn-outline-danger">
            <i class="fa-solid fa-screwdriver-wrench me-2"></i>{PHP.L.Administration}
		</a>
	</div>
    <hr class="flex-grow-1">
</div>

<div class="row gy-3 mb-5">
    <div class="col-12 col-lg-3">
        <a href="{ADMIN_HOME_CONFIG_URL}" class="btn btn-outline-secondary w-100">
            <i class="fa-solid fa-gear me-1"></i>{PHP.L.pagextools_admin_config}
		</a>
	</div>
    <div class="col-12 col-lg-3">
        <a href="{ADMIN_HOME_STRUCTURE_URL}" class="btn btn-outline-secondary w-100">
            <i class="fa-solid fa-list-ul me-1"></i>{PHP.L.pagextools_admin_structure}
		</a>
	</div>
    <div class="col-12 col-lg-3">
        <a href="{ADMIN_HOME_EXTRAFIELDS_URL}" class="btn btn-outline-secondary w-100">
            <i class="fa-solid fa-table-columns me-1"></i>{PHP.L.pagextools_admin_extrafields}
		</a>
	</div>
    <div class="col-12 col-lg-3">
        <a href="{ADMIN_HOME_ADD_URL}" class="btn btn-outline-primary w-100" target="_blank">
            <i class="fa-solid fa-plus me-1"></i>{PHP.L.pagextools_admin_add_page}
		</a>
	</div>
</div>

<style>
    .pagextools-admin-home .recent-row:hover,
    .pagextools-admin-home .top-cat-row:hover,
    .pagextools-admin-home .top-author-row:hover,
    .pagextools-admin-home .top-viewed-row:hover {
	background: var(--bs-tertiary-bg);
	border-radius: .25rem;
	padding-left: .25rem;
	padding-right: .25rem;
    }
    .pagextools-admin-home .recent-row:last-child,
    .pagextools-admin-home .top-cat-row:last-child,
    .pagextools-admin-home .top-author-row:last-child,
    .pagextools-admin-home .top-viewed-row:last-child {
	border-bottom: 0 !important;
    }
</style>

<!-- IF {TPL_PATH} -->
<div class="container px-3 px-lg-5 py-5">
    <div class="alert alert-info" role="alert">{TPL_PATH}</div>
</div>

<!-- ENDIF -->

<!-- END: MAIN -->