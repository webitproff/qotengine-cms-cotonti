<!--
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ header.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/header.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/header.php
	* Назначение:
	*   Глобальная шапка (header) страниц админ-панели Cotonti для
	*   темы cotcp. Открывается в system/header.php через
	*       $mtpl_type = (defined('COT_ADMIN') || …) ? 'core' : 'module';
	*       $mtpl_base = 'header';  (при $cfg['enablecustomhf'] = false)
	*       $t = new XTemplate(cot_tplfile($mtpl_base, $mtpl_type));
	*   и является частью общего документа: этот файл формирует
	*   <!DOCTYPE>, <html>, <head>, <body>, шапку интерфейса,
	*   мега-меню, панель действий и открывает <main class="main-content">.
	*   Закрытие <main>, </div>, </body>, </html> находится в
	*   footer.tpl — header.tpl и footer.tpl всегда парсятся парой
	*   (system/header.php → system/footer.php).
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin
	*   ПРИМЕР https://abuyfile.com/ru/admin/config?n=edit&o=core&p=security
	*   ПРИМЕР https://abuyfile.com/ru/admin/extensions?a=details&mod=page
	*
	* Область применения:
	*   Шаблон используется ТОЛЬКО в админке — при COT_ADMIN = true
	*   ($mtpl_type = 'core'). На фронтенде подключается
	*   themes/{theme}/header.tpl, не этот файл. В файле нет
	*   фронтенд-элементов (главное меню сайта, логотип фронтенда),
	*   и нет вывода пользовательских блоков авторизации.
	*
	* Основные параметры URL:
	*   header.tpl не читает GET/POST напрямую. Все данные приходят
	*   через Cot::$out[…], Cot::$usr, Cot::$cfg, Cot::$env, Cot::$sys,
	*   которые заполняет system/header.php перед созданием $t.
	*   В разметке напрямую используются:
	*     {PHP.env.ext}    — текущее расширение (для data-ext на <body>);
	*     {PHP.m}          — текущий модуль (для data-m и активных пунктов меню);
	*     {PHP.s}          — подраздел (для активных пунктов);
	*     {PHP.a}          — действие (для активных пунктов);
	*     {PHP.usr.lang}   — язык пользователя (fallback для <html lang>).
	*
	* Основные теги шаблона:
	*
	*   ===== Документ =====
	*     HTML_LANG                    — атрибут lang для <html>. В system/header.php
	*                                    тег НЕ присваивается. Формируется расширениями
	*                                    (например, плагином мультиязычности). Если пуст —
	*                                    используется {PHP.usr.lang}.
	*     PHP.usr.lang                 — язык пользователя, значение $usr['lang'] из
	*                                    system/common.php.
	*     HEADER_TITLE                 — содержимое <title>. Присваивается в
	*                                    system/header.php:
	*                                        $out['fulltitle'] = cot_title('title_header' |
	*                                        'title_header_index', …);
	*                                    Ветка title_header_index используется на главной,
	*                                    title_header — на всех остальных страницах.
	*     HEADER_HEAD                  — все <link>/<script>/<style> от системы ресурсов,
	*                                    собранные в system/header.php через Resources::render().
	*                                    Присваивается всегда (может быть пустым, если нет
	*                                    подключённых CSS/JS).
	*     HEADER_BASEHREF              — тег <base href="…"> (строка целиком).
	*                                    Присваивается = $R['code_basehref'].
	*     HEADER_CANONICAL_URL         — URL для <link rel="canonical">. Присваивается
	*                                    только если $out['canonical_uri'] не пуст и приведён
	*                                    к абсолютному виду. В админке обычно пусто.
	*     ALTERNATE_TAGS               — дополнительные <link rel="alternate">.
	*                                    В system/header.php тег НЕ присваивается.
	*                                    Может формироваться расширениями (мультиязычность).
	*     PHP.out.meta                 — дополнительные <meta>-теги. В system/header.php
	*                                    $out['meta'] не инициализируется и не заполняется —
	*                                    тег может заполняться расширениями через хуки.
	*     HEADER_COMPOPUP              — содержимое для компактных всплывающих окон
	*                                    (popup), $out['compopup']. Обычно пусто.
	*     HEADER_COLOR_SCHEME          — присваивается = cot_schemeFile(), в этом
	*                                    шаблоне тег {HEADER_COLOR_SCHEME} НЕ выводится.
	*
	*   ===== Атрибуты <html> / <body> =====
	*     data-bs-theme="dark"         — стартовое значение темы оформления Bootstrap.
	*                                    В синхронном JS в <head> может быть переопределено
	*                                    до отрисовки body (см. ниже).
	*     data-ext="{PHP.env.ext}"     — расширение на текущей странице.
	*     data-m="{PHP.m}"             — модуль на текущей странице.
	*
	*   ===== Синхронный inline-JS в <head> (до отрисовки body) =====
	*   Выполняется ДО первого рендера body, чтобы не было мерцания
	*   темы и сайдбара:
	*
	*     • Тема оформления:
	*         – localStorage ключ 'index-mono-theme' ∈ {'light','dark'} →
	*           document.documentElement[data-bs-theme] = значение;
	*         – иначе если prefers-color-scheme: light → 'light';
	*         – иначе → 'dark'.
	*
	*     • Сайдбар:
	*         – порог gdttSidebarThreshold = 1351 (px);
	*         – если innerWidth <= 1351 → на <html> ставится
	*           data-sidebar-hidden (пустой атрибут);
	*         – иначе смотрится localStorage ключ 'sidebar-hidden':
	*             'true'  → data-sidebar-hidden ставится;
	*             'false' → не ставится;
	*             null    → не ставится.
	*         Комментарий в самом шаблоне указывает, что 1351 должно
	*         совпадать со значением в js/sidebar.js.
	*
	*   ===== Шапка (<header class="header">) =====
	*     Кнопки и ссылки:
	*       #hamburgerBtn               — переключатель сайдбара.
	*                                     title = {PHP.L.Menu};
	*                                     иконка .cotcp-bi-layout-sidebar-inset-icon.
	*       #navMoreBtn                 — открывает мега-меню #megaMenu.
	*                                     title = {PHP.L.cotcp_nav_more_btn};
	*                                     aria-expanded="false", aria-controls="megaMenu";
	*                                     иконка .cotcp-bi-grid-3x3-icon.
	*       .logo                       — ссылка на cot_url('admin').
	*                                     title = «{PHP.L.cotcp_maincontrol_title} - {PHP.cfg.maintitle}».
	*                                     Внутри: <img src="{PHP.R.app-logo}"> и текст
	*                                     {PHP.L.Adminpanel} + {PHP.sys.domain}.
	*       #themeToggle                — кнопка смены темы, title="Alter"
	*                                     (статический текст, не из $L).
	*       Ссылка в фронтенд           — href = {PHP.cfg.mainurl}, target="_blank",
	*                                     title = {PHP.L.cotcp_go_to_frontend};
	*                                     иконка .cotcp-bi-window-fullscreen-icon.
	*       Кнопка профиля              — data-bs-toggle="offcanvas",
	*                                     data-bs-target="#profileRightOffcanvas",
	*                                     title = {PHP.L.Account}. Аватар:
	*                                     {PHP.usr.profile.user_avatar} — если
	*                                     активен плагин userimages и поле не пусто,
	*                                     иначе {PHP.R.userimg_default_avatar}.
	*
	*   ===== Мега-меню #megaMenu =====
	*   Внутри .mega-menu-inner четыре колонки:
	*
	*   Колонка 1 — {PHP.L.cotcp_mega_col_frequent_title}:
	*     • Расширения (активен либо extensionfilter, либо extensions):
	*         если cot_plugin_active('extensionfilter') — ссылка на
	*         admin?m=other&p=extensionfilter; активный пункт определяется
	*         по {PHP.m}=='other' && {PHP.p}=='extensionfilter'.
	*         иначе — обычная ссылка admin?m=extensions;
	*         активный пункт — {PHP.m}=='extensions' && !{PHP.a}.
	*     • Кэш (дисковый): admin?m=cache&s=disk; активный — {PHP.m}=='cache' && {PHP.s}=='disk'.
	*     • Логирование: admin?m=log; активный — {PHP.m}=='log'.
	*     • Экстраполя: admin?m=extrafields; активный — {PHP.env.ext}=='admin' && {PHP.m}=='extrafields'.
	*     • Структура: admin?m=structure; активный — {PHP.env.ext}=='admin' && {PHP.m}=='structure'.
	*     • Конфигурация: admin?m=config; активный — {PHP.env.ext}=='admin' && {PHP.m}=='config'.
	*
	*   Колонка 2 — {PHP.L.cotcp_mega_col_content_title}:
	*     • Market PRO: только если cot_module_active('market');
	*         ссылка admin?m=market; активный — {PHP.env.ext}=='market' && {PHP.m}=='market'.
	*     • Pages: admin?m=page; активный — {PHP.env.ext}=='page' && {PHP.m}=='page'.
	*     • Комментарии: только если cot_plugin_active('comments');
	*         ссылка admin?m=comments; активный — {PHP.env.ext}=='comments' && {PHP.m}=='comments'.
	*     • Форумы: только если cot_module_active('forums');
	*         ссылка admin?m=forums; активный — {PHP.env.ext}=='forums' && {PHP.m}=='forums'.
	*
	*   Колонка 3 — {PHP.L.cotcp_mega_col_tools_title}:
	*     • Личные сообщения: только если cot_module_active('pm');
	*         ссылка cot_url('pm'). Если {PHP.usr.messages} > 0 —
	*         вместо подсказки выводится badge .bg-danger с числом.
	*     • Обратная связь: только если cot_plugin_active('contact');
	*         ссылка admin?m=other&p=contact.
	*         Если {PHP.notify_contact.1} непусто — иконка меняется
	*         на .fa-envelope-circle-check с .text-warning, а вместо
	*         подсказки выводится {PHP.notify_contact.1}.
	*         Значение формируется расширением (плагином contact),
	*         в шаблоне не рассчитывается.
	*
	*   Колонка 4 — акцентный блок .mega-menu-aside:
	*     • {PHP.L.cotcp_aside_badge}, {PHP.L.cotcp_aside_title},
	*       {PHP.L.cotcp_aside_text}, {PHP.L.cotcp_aside_btn}.
	*     • Кнопка ведёт на href="#" — конечная цель задаётся
	*       в CSS/JS темы, в разметке конкретный URL отсутствует.
	*
	*   Теги ключей локализации, используемых в мега-меню:
	*     PHP.L.cotcp_mega_extensions_link / _hint,
	*     PHP.L.cotcp_mega_cache_link / _hint,
	*     PHP.L.cotcp_mega_log_link / _hint,
	*     PHP.L.cotcp_mega_extrafields_link / _hint,
	*     PHP.L.cotcp_mega_structure_link / _hint,
	*     PHP.L.cotcp_mega_config_link / _hint,
	*     PHP.L.cotcp_mega_market_link / _hint,
	*     PHP.L.cotcp_mega_pages_link / _hint,
	*     PHP.L.cotcp_mega_comments_link / _hint,
	*     PHP.L.cotcp_mega_forums_link / _hint,
	*     PHP.L.cotcp_mega_pm_link / _hint,
	*     PHP.L.cotcp_mega_contact_link / _hint.
	*
	*   ===== Блок I18N_LANG (BEGIN: I18N_LANG) =====
	*   Выводится только если расширение мультиязычности присвоило
	*   теги I18N_LANG_ROW_URL / I18N_LANG_ROW_TITLE через хук
	*   внутри страницы (типичная точка — header.tags или header.body).
	*   В system/header.php и в этом шаблоне эти теги не формируются.
	*   Структура блока:
	*     I18N_LANG                        — контейнер (dropdown);
	*     I18N_LANG_ROW                    — одна опция;
	*     I18N_LANG_ROW.I18N_LANG_ROW_URL  — URL переключения языка;
	*     I18N_LANG_ROW.I18N_LANG_ROW_TITLE— название языка.
	*   В кнопке выводится {PHP.i18n_locale} для ru/en/ua (RU/EN/UA);
	*   сам ключ формируется расширением.
	*
	*   ===== Раскладка =====
	*     .sidebar-overlay#sidebarOverlay — тёмный фон под мобильным сайдбаром.
	*     .layout                         — обёртка сетки (сайдбар + контент).
	*     main.main-content               — ОТКРЫВАЕТСЯ здесь, ЗАКРЫВАЕТСЯ в footer.tpl.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду system/header.php и разметке):
	*
	*   • Присваиваются в system/header.php, но в этом шаблоне
	*     НЕ ВЫВОДЯТСЯ (тегов {…} в шаблоне нет):
	*       HEADER_LOGSTATUS, HEADER_TOPLINE, HEADER_BANNER,
	*       HEADER_GMTTIME, HEADER_USERLIST,
	*       HEADER_NOTICES, HEADER_NOTICES_ARRAY,
	*       HEADER_META_CONTENTTYPE, HEADER_META_CHARSET,
	*       HEADER_META_DESCRIPTION, HEADER_META_KEYWORDS,
	*       HEADER_META_LASTMODIFIED,
	*       HEADER_PREV_URL, HEADER_NEXT_URL, HEADER_COLOR_SCHEME,
	*       HEADER_USER_*, HEADER_GUEST_*.
	*     Это не ошибка — тема cotcp намеренно использует минимальный
	*     набор тегов для админ-шапки.
	*
	*   • В system/header.php парсинг блоков HEADER.USER /
	*     HEADER.GUEST идёт через
	*         $t->parse('HEADER.USER')   — если $usr['id'] > 0
	*         $t->parse('HEADER.GUEST')  — если гость
	*     В admin.header.tpl (этом файле) таких блоков нет,
	*     поэтому парсинг молча ничего не делает, а вывод
	*     профиля в шапке реализован статическим набором тегов
	*     {PHP.usr.*} и {PHP.R.userimg_default_avatar}.
	*
	*   • Синхронный JS в <head> выставляет:
	*       – document.documentElement[data-bs-theme]
	*         из localStorage 'index-mono-theme' или prefers-color-scheme;
	*       – document.documentElement[data-sidebar-hidden]
	*         по порогу 1351px и localStorage 'sidebar-hidden'.
	*     Соответствующие действия по клику (#themeToggle, #hamburgerBtn)
	*     реализуются JS-файлами темы (подключаются через {HEADER_HEAD}
	*     из ресурсов темы). В этом шаблоне их кода нет.
	*
	*   • Никакие GET/POST-параметры в шапке не обрабатываются.
	*     Активность пунктов мега-меню определяется по
	*     {PHP.env.ext}, {PHP.m}, {PHP.s}, {PHP.a} — они
	*     вычисляются в common.php / router до вызова header.tpl.
	*
	*   • Тег {ALTERNATE_TAGS} и {PHP.out.meta} не присваиваются в
	*     system/header.php. Их содержимое может быть подставлено
	*     расширениями через хуки header.main / header.body /
	*     header.tags. При отсутствии соответствующего плагина теги
	*     остаются пустыми.
	*
	*   • #profileRightOffcanvas — цель кнопки профиля.
	*     Открытие выполняется стандартным механизмом Bootstrap
	*     (data-bs-toggle="offcanvas", data-bs-target="#profileRightOffcanvas").
	*     Содержимое offcanvas объявляется вне этого файла —
	*     обычно в footer.tpl или отдельным подшаблоном темы.
	*
	*   • Пропорции и поведение мега-меню (открытие/закрытие,
	*     анимация, фокус-ловушки) реализованы в CSS (.mega-menu*)
	*     и JS темы. В этом шаблоне только разметка и атрибуты
	*     доступности (aria-expanded, aria-controls).
	*
	*   • Классы .cotcp-bi-* (layout-sidebar-inset, grid-3x3,
	*     window-fullscreen) — кастомные иконки Bootstrap Icons,
	*     определённые в ресурсах темы cotcp. Имена классов
	*     контрактны: при их удалении иконки в шапке исчезнут.
	*
	* Хуки (в system/header.php) — срабатывают независимо от того,
	* какой именно header.tpl темы используется:
	*   header.first      — в самом начале, до любых ассайнов;
	*   header.main       — после создания $t, до assign notices;
	*   header.body       — после основных тегов шапки;
	*   header.user.tags  — внутри блока HEADER.USER (в этом шаблоне
	*                       блок не парсится — см. выше);
	*   header.guest.tags — внутри блока HEADER.GUEST (не парсится);
	*   header.tags       — перед $t->parse('HEADER');
	*   header.last       — после $t->out('HEADER').
	*   Через эти хуки расширения могут добавлять в $t свои теги
	*   или полностью переопределять переменные $out / $usr.
	*
	* Source and updates   https://github.com/webitproff/cotcp/
	* Page in Marketplace: https://abuyfile.com/en/market/cotonti/themes/cotcp
	* Help and support:    https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
	*
	* Date: Nov 30, 2026
	*
	* @package cotcp
	* @version 3.3.27
	* @author webitproff
	* @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
	* @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)
-->

<!-- BEGIN: HEADER -->
<!DOCTYPE html>
<!-- IF {HTML_LANG} -->
<html lang="{HTML_LANG}" data-bs-theme="dark">
	<!-- ELSE -->
	<html lang="{PHP.usr.lang}" data-bs-theme="dark">
		<!-- ENDIF -->
		<head>
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">
			<title>{HEADER_TITLE}</title>
			<!-- IF {HEADER_BASEHREF} -->{HEADER_BASEHREF}<!-- ENDIF -->
			<!-- IF {HEADER_CANONICAL_URL} -->
			<link rel="canonical" href="{HEADER_CANONICAL_URL}" />
			<!-- ENDIF -->
			<!-- IF {ALTERNATE_TAGS} -->{ALTERNATE_TAGS}<!-- ENDIF -->
			<link rel="icon" href="favicon.webp" type="image/svg+xml">
			<link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
			<link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
			<link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
			<link rel="shortcut icon" href="favicon.ico" />
			<link rel="manifest" href="site.webmanifest">
			<!-- IF {PHP.out.meta} -->{PHP.out.meta}<!-- ENDIF -->
			
			<!-- Синхронный скрипт против мерцания темы и сайдбара -->
			<script>
				(function () {
					// =============================================================
					// ТЕМА ОФОРМЛЕНИЯ (светлая / тёмная)
					// 1) Если пользователь ранее выбирал тему — берём её из localStorage.
					// 2) Иначе — если система предпочитает светлую — ставим светлую.
					// 3) Иначе — тёмная (по умолчанию).
					// =============================================================
					var saved = localStorage.getItem('index-mono-theme');
					if (saved === 'light' || saved === 'dark') {
						document.documentElement.setAttribute('data-bs-theme', saved);
						} else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
						document.documentElement.setAttribute('data-bs-theme', 'light');
						} else {
						document.documentElement.setAttribute('data-bs-theme', 'dark');
					}
					
					// =============================================================
					// САЙДБАР: начальное состояние (до отрисовки body)
					// Скрипт выполняется синхронно в <head>, поэтому атрибут
					// data-sidebar-hidden выставляется ДО первого рендера.
					// Это предотвращает «мерцание» сайдбара (когда он сначала
					// раскрыт, а потом схлопывается через JS в футере).
					//
					// Правило:
					//   • ширина окна <= 1351 px  → сайдбар СКРЫТ всегда,
					//     независимо от localStorage;
					//   • ширина окна > 1351 px   → смотрим localStorage:
					//       – 'true'  → пользователь скрыл сайдбар, скрыт;
					//       – 'false' → пользователь раскрыл сайдбар;
					//       – null    → выбор не сделан, сайдбар раскрыт.
					//
					// Порог 1351 должен совпадать со значением константы
					// SIDEBAR_EXPANDED_THRESHOLD в js/sidebar.js.
					// =============================================================
					var gdttSidebarThreshold = 1351;
					if (
					window.innerWidth <= gdttSidebarThreshold
					|| localStorage.getItem('sidebar-hidden') === 'true'
					) {
						document.documentElement.setAttribute('data-sidebar-hidden', '');
					}
				})();
			</script>
			{HEADER_HEAD}
			{HEADER_COMPOPUP}
		</head>
		<body data-ext="{PHP.env.ext}" data-m="{PHP.m}">
			<!-- Шапка -->
			<header class="header">
				<div class="header-left">
					<button type="button" class="nav-more-btn" id="hamburgerBtn" title="{PHP.L.Menu}">
						<span class="mega-menu-icon">
							<i class="cotcp-bi-layout-sidebar-inset-icon fs-4"></i>
						</span>
					</button>
					<button type="button"
					class="nav-more-btn"
					title="{PHP.L.cotcp_nav_more_btn}"
					id="navMoreBtn"
					aria-expanded="false"
					aria-controls="megaMenu">
						<span class="mega-menu-icon">
							<i class="cotcp-bi-grid-3x3-icon fs-4"></i>
						</span> 
					</button>
					<a class="logo" href="{PHP|cot_url('admin')}" title="{PHP.L.cotcp_maincontrol_title} - {PHP.cfg.maintitle}">
						<img src="{PHP.R.app-logo}" alt="alt" style="max-height:32px;">
						<span class="d-none d-lg-block"><i class="fa-solid fa-house-lock me-1"></i> {PHP.L.Adminpanel} <!-- IF {PHP.sys.domain} -->{PHP.sys.domain}<!-- ENDIF --></span>
					</a> 
				</div>
				<div class="mega-menu" id="megaMenu">
					<div class="mega-menu-inner">
						<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4 g-3 g-lg-4">
							
							<!-- Колонка 1: Часто используемое -->
							<div class="col">
								<div class="mega-menu-title">{PHP.L.cotcp_mega_col_frequent_title}</div>
								
								<!-- Расширения: активен либо extensionfilter, либо extensions -->
								<!-- IF {PHP|cot_plugin_active('extensionfilter')} -->
								<a class="mega-menu-item<!-- IF {PHP.m} == 'other' AND {PHP.p} == 'extensionfilter' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=other&p=extensionfilter')}"
								title="{PHP.L.cotcp_mega_extensions_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-puzzle-piece"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_extensions_link}</strong>
										<small>{PHP.L.cotcp_mega_extensions_hint}</small>
									</span>
								</a>
								<!-- ELSE -->
								<a class="mega-menu-item"
								href="{PHP|cot_url('admin', 'm=extensions&a=details&pl=extensionfilter')}"
								target="blank"
								title="{PHP.L.cotcp_sect_pl_plugin_not_installed_hint}">
									<span class="mega-menu-icon"><i class="fa-solid fa-puzzle-piece"></i></span>
									<span class="mega-menu-text">
										<code>'extensionfilter'</code><strong>{PHP.L.cotcp_mega_extensions_link}</strong>
										<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
									</span>
								</a>
								<!-- ENDIF -->
								
								<!-- Кэш (дисковый) -->
								<a class="mega-menu-item<!-- IF {PHP.m} == 'cache' AND {PHP.s} == 'disk' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=cache&s=disk')}"
								title="{PHP.L.cotcp_mega_cache_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-compact-disc"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_cache_link}</strong>
										<small>{PHP.L.cotcp_mega_cache_hint}</small>
									</span>
								</a>
								
								<!-- Логирование -->
								<a class="mega-menu-item<!-- IF {PHP.m} == 'log' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=log')}"
								title="{PHP.L.cotcp_mega_log_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-align-left"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_log_link}</strong>
										<small>{PHP.L.cotcp_mega_log_hint}</small>
									</span>
								</a>
								
								<!-- Экстраполя -->
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'extrafields' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=extrafields')}"
								title="{PHP.L.cotcp_mega_extrafields_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-table-cells-row-unlock"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_extrafields_link}</strong>
										<small>{PHP.L.cotcp_mega_extrafields_hint}</small>
									</span>
								</a>
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'structure' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=structure')}"
								title="{PHP.L.cotcp_mega_structure_hint}">
									<span class="mega-menu-icon"><i class="fa-solid fa-list-ol"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_structure_link}</strong>
										<small>{PHP.L.cotcp_mega_structure_hint}</small>
									</span>
								</a>
								<!-- Конфигурация -->
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'config' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=config')}"
								title="{PHP.L.cotcp_mega_config_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-gear"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_config_link}</strong>
										<small>{PHP.L.cotcp_mega_config_hint}</small>
									</span>
								</a>
							</div>
							
							<!-- Колонка 2: Управление контентом -->
							<div class="col">
								<div class="mega-menu-title">{PHP.L.cotcp_mega_col_content_title}</div>
								
								<!-- IF {PHP|cot_module_active('market')} -->
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'market' AND {PHP.m} == 'market' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=market')}"
								title="{PHP.L.cotcp_mega_market_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-store"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_market_link}</strong>
										<small>{PHP.L.cotcp_mega_market_hint}</small>
									</span>
								</a>
								<!-- ENDIF -->
								
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'page' AND {PHP.m} == 'page' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=page')}"
								title="{PHP.L.cotcp_mega_pages_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-newspaper"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_pages_link}</strong>
										<small>{PHP.L.cotcp_mega_pages_hint}</small>
									</span>
								</a>
								
								<!-- IF {PHP|cot_plugin_active('comments')} -->
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'comments' AND {PHP.m} == 'comments' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin','m=comments')}"
								title="{PHP.L.cotcp_mega_comments_link}">
									<span class="mega-menu-icon"><i class="fa-regular fa-comment-dots"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_comments_link}</strong>
										<small>{PHP.L.cotcp_mega_comments_hint}</small>
									</span>
								</a>
								<!-- ELSE -->
								<a class="mega-menu-item"
								href="{PHP|cot_url('admin', 'm=extensions&a=details&pl=comments')}"
								title="{PHP.L.cotcp_sect_pl_plugin_boxed_not_installed_hint}">
									<span class="mega-menu-icon"><i class="fa-regular fa-comment-dots"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_comments_link}</strong>
										<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
									</span>
								</a>
								<!-- ENDIF -->
								
								<!-- IF {PHP|cot_module_active('forums')} -->
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'forums' AND {PHP.m} == 'forums' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('admin', 'm=forums')}"
								title="{PHP.L.cotcp_mega_forums_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-comments"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_forums_link}</strong>
										<small>{PHP.L.cotcp_mega_forums_hint}</small>
									</span>
								</a>
								<!-- ENDIF -->
							</div>
							
							<!-- Колонка 3: Дополнительные инструменты -->
							<div class="col">
								<div class="mega-menu-title">{PHP.L.cotcp_mega_col_tools_title}</div>
								
								<!-- IF {PHP|cot_module_active('pm')} -->
								<a class="mega-menu-item" href="{PHP|cot_url('pm')}" title="{PHP.L.cotcp_mega_pm_link}">
									<span class="mega-menu-icon"><i class="fa-solid fa-comment-sms"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_pm_link}</strong>
										<!-- IF {PHP.usr.messages} > 0 -->
										<small>
											<span class="badge rounded-pill bg-danger">{PHP.usr.messages}</span>
										</small>
										<!-- ELSE -->
										<small>{PHP.L.cotcp_mega_pm_hint}</small>
										<!-- ENDIF -->
									</span>
								</a>
								<!-- ENDIF -->
								
								<!-- IF {PHP|cot_plugin_active('contact')} -->
								<a class="mega-menu-item"
								href="{PHP|cot_url('admin','m=other&p=contact')}"
								title="{PHP.L.cotcp_mega_contact_link}">
									<span class="mega-menu-icon">
										<!-- IF {PHP.notify_contact.1} -->
										<i class="fa-solid fa-envelope-circle-check text-warning"></i>
										<!-- ELSE -->
										<i class="fa-regular fa-envelope"></i>
										<!-- ENDIF -->
									</span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_contact_link}</strong>
										<!-- IF {PHP.notify_contact.1} -->
										<small>{PHP.notify_contact.1}</small>
										<!-- ELSE -->
										<small>{PHP.L.cotcp_mega_contact_hint}</small>
										<!-- ENDIF -->
									</span>
								</a>
								<!-- ELSE -->

								<a class="mega-menu-item"
								href="{PHP|cot_url('admin', 'm=extensions&a=details&pl=contact')}"
								title="{PHP.L.cotcp_sect_pl_plugin_boxed_not_installed_hint}">
									<span class="mega-menu-icon"><i class="fa-regular fa-envelope"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.cotcp_mega_contact_link}</strong>
										<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
									</span>
								</a>
								<!-- ENDIF -->
							</div>
							
							<!-- Акцентный блок -->
							<div class="col">
								<div class="mega-menu-aside">
									<div class="mega-menu-aside-badge">{PHP.L.cotcp_aside_badge}</div>
									<h3 class="mega-menu-aside-title">{PHP.L.cotcp_aside_title}</h3>
									<p class="mega-menu-aside-text">{PHP.L.cotcp_aside_text}</p>
									<a href="#" class="mega-menu-aside-btn">
										{PHP.L.cotcp_aside_btn} <i class="fas fa-arrow-right ms-1"></i>
									</a>
								</div>
							</div>
							
						</div>
					</div>
				</div>
				
				<div class="header-actions">
					
					<!-- BEGIN: I18N_LANG -->
					<div class="dropdown">
						<a class="btn-icon dropdown-toggle" data-bs-toggle="dropdown" style="cursor:pointer;" title="{PHP.i18n_locale}">
							<i class="fa-solid fa-language"></i>
							<small>
								<!-- IF {PHP.i18n_locale} == 'ru' -->RU<!-- ENDIF -->
								<!-- IF {PHP.i18n_locale} == 'en' -->EN<!-- ENDIF -->
								<!-- IF {PHP.i18n_locale} == 'ua' -->UA<!-- ENDIF -->
							</small>
						</a>
						<ul class="dropdown-menu dropdown-menu-end border shadow-sm p-3">
							<!-- BEGIN: I18N_LANG_ROW -->
							<li>
								<a class="dropdown-item" href="{I18N_LANG_ROW_URL}" title="{I18N_LANG_ROW_TITLE}">
									{I18N_LANG_ROW_TITLE}
								</a>
							</li>
							<!-- END: I18N_LANG_ROW -->
						</ul>
					</div>
					<!-- END: I18N_LANG -->
					
					<button class="btn-icon theme-toggle" id="themeToggle" title="Alter">
						<i class="fas fa-moon"></i>
					</button>
					
					<a class="btn-icon" href="{PHP.cfg.mainurl}" 
					target="_blank" 
					title="{PHP.L.cotcp_go_to_frontend}"
					role="button">
						<i class="cotcp-bi-window-fullscreen-icon"></i>
					</a>
					
					
					<button class="btn-icon p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#profileRightOffcanvas" aria-controls="profileRightOffcanvas" title="{PHP.L.Account}">
						<!-- IF {PHP|cot_plugin_active('usersavatarment')} -->
						<!-- IF {PHP.usr.id|cot_usersavatarment_src($this, 'avatar', 1)} -->
						<img class="rounded-circle" src="{PHP.usr.id|cot_usersavatarment_src($this, 'avatar', 1)}" alt="{PHP.usr.name}" width="36" height="36" style="object-fit:cover;">
						<!-- ELSE -->
						<img class="rounded-circle" src="{PHP.R.userimg_default_avatar}" alt="{PHP.usr.name}" width="36" height="36" style="object-fit:cover;">
						<!-- ENDIF -->
						<!-- ELSE -->
						<img class="rounded-circle" src="{PHP.R.userimg_default_avatar}" alt="{PHP.usr.name}" width="36" height="36" style="object-fit:cover;">
						<!-- ENDIF -->
					</button>
					
				</div>
			</header>
			
			<!-- Затемнение фона при открытом мобильном сайдбаре -->
			<div class="sidebar-overlay" id="sidebarOverlay"></div>
			
			<!-- Основной макет: сайдбар + контент -->
			<div class="layout">
				
				<!-- Основной контент -->
				<main class="main-content"> 
					
				<!-- END: HEADER -->																																																