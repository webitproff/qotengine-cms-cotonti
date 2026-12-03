<!--
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ footer.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/footer.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/footer.php
	* Назначение:
	*   Закрывающая часть документа админ-панели Cotonti для темы cotcp.
	*   Парный шаблон к header.tpl: header.tpl открывает
	*   <!DOCTYPE>/<html>/<body>/<header>/<div class="layout">/<main class="main-content">,
	*   footer.tpl закрывает <main>, отрисовывает <aside class="sidebar">,
	*   <footer class="footer">, offcanvas-панели профиля и корзины,
	*   модалку-заглушку, кнопку «наверх», выводит {FOOTER_RC}
	*   и инлайн-скрипты темы, после чего закрывает </body></html>.
	*   Открывается в system/footer.php через
	*       $mtpl_type = (defined('COT_ADMIN') || …) ? 'core' : 'module';
	*       $mtpl_base = 'footer';   (при $cfg['enablecustomhf'] = false)
	*       $t = new XTemplate(cot_tplfile($mtpl_base, $mtpl_type));
	*   и является частью общего документа: главный блок шаблона —
	*   !-- BEGIN: FOOTER --.
	*
	*   ПРИМЕРЫ:
	*     https://abuyfile.com/ru/admin
	*     https://abuyfile.com/ru/admin/config
	*     https://abuyfile.com/ru/admin/market
	*     https://abuyfile.com/ru/admin/extrafields?n=cot_market
	*
	* Область применения:
	*   Шаблон используется ТОЛЬКО в админке — при COT_ADMIN = true
	*   ($mtpl_type = 'core'). На фронтенде подключается
	*   themes/{theme}/footer.tpl, не этот файл.
	*
	* Основные параметры URL:
	*   footer.tpl не читает GET/POST напрямую. Все условные проверки
	*   и активные состояния строятся на:
	*     {PHP.env.ext}   — расширение на текущей странице;
	*     {PHP.env.location} — локация (для активной кнопки Market, Payorders и т.п.);
	*     {PHP.m}         — модуль;
	*     {PHP.n}         — подраздел;
	*     {PHP.a}         — действие;
	*     {PHP.p}         — расширение внутри «Прочее»;
	*     {PHP.tab}       — вкладка поиска (например, 'pag'/'frm').
	*
	* Основные теги шаблона:
	*
	*   ===== Разметка документа =====
	*     </main>                      — закрывает <main class="main-content">,
	*                                    открытый в header.tpl.
	*     </div>                       — закрывает <div class="layout">,
	*                                    открытый в header.tpl (после </aside>
	*                                    идёт комментарий «/layout»).
	*     <body>…</body> </html>       — закрывают документ.
	*
	*   ===== Блок FOOTER (корневой блок шаблона) =====
	*     !-- BEGIN: FOOTER -- … !-- END: FOOTER --
	*
	*   ===== Сайдбар (<aside class="sidebar" id="sidebar">) =====
	*
	*   Верхний селектор панелей .sidebar-selector:
	*     #sidebarSelectorToggle     — кнопка-триггер, type="button",
	*                                  aria-haspopup="listbox", aria-expanded="false";
	*                                  показывает текущую панель .sidebar-selector-label;
	*                                  иконка .fa-pen-nib статична;
	*     #sidebarSelectorMenu       — выпадающее меню (role="listbox").
	*
	*   Пункты селектора .sidebar-selector-item:
	*     У каждого пункта есть data-tab (код панели) и,
	*     для переходных пунктов, data-url (куда перейти).
	*     Класс active у пункта — статически проставлен только
	*     для первого пункта data-tab="admin", в разметке нет
	*     условий — переключение делает JS темы.
	*
	*     Пункты:
	*       data-tab="admin"      — {PHP.L.Home},   data-url = cot_url('admin');
	*       data-tab="market"     — {PHP.L.market_title_general}, data-url = admin?m=market;
	*                               выводится ТОЛЬКО при cot_module_active('market');
	*       data-tab="pages"      — {PHP.L.cotcp_tabPages}, data-url = admin?m=page;
	*       data-tab="forums"     — {PHP.L.Forums}, data-url = admin?m=forums;
	*                               выводится ТОЛЬКО при cot_module_active('forums');
	*       data-tab="users"      — {PHP.L.Users},  data-url = admin?m=users;
	*                               выводится ТОЛЬКО при cot_module_active('users');
	*       data-tab="extrafields"— {PHP.L.Extrafields}, data-url = admin?m=extrafields;
	*                               (без проверки активности модуля);
	*       data-tab="plugins"    — {PHP.L.cotcp_tabPlgTolls};
	*                               БЕЗ data-url — только переключение панели;
	*       data-tab="elements"   — литеральная строка «Alter»;
	*                               БЕЗ data-url — только переключение панели.
	*
	*   Контейнер панелей .expanded-panels, внутри — восемь .panel-content:
	*     #panel-admin               — открыта по умолчанию (не .d-none);
	*     #panel-market              — .d-none, только при cot_module_active('market');
	*     #panel-pages               — .d-none;
	*     #panel-forums              — .d-none, только при cot_module_active('forums');
	*     #panel-users               — .d-none, только при cot_module_active('users');
	*     #panel-plugins             — .d-none;
	*     #panel-elements            — .d-none;
	*     #panel-extrafields         — .d-none.
	*   Переключение .d-none → видимая делает JS темы (в этом шаблоне
	*   только разметка и data-атрибуты; обработчики — в JS-файлах,
	*   подключённых через {HEADER_HEAD} из header.tpl).
	*
	*   ===== Панель #panel-admin =====
	*   Пять пунктов верхнего <ul class="nav flex-column">:
	*     • Конфигурация — admin?m=config;
	*         активен при {PHP.env.ext}=='admin' && {PHP.m}=='config';
	*     • Структура     — admin?m=structure;
	*         активен при {PHP.env.ext}=='admin' && {PHP.m}=='structure';
	*     • Расширения    — admin?m=extensions;
	*         активен при {PHP.env.ext}=='admin' && {PHP.m}=='extensions';
	*     • Пользователи  — admin?m=users;
	*         активен при {PHP.env.ext}=='admin' && {PHP.m}=='users';
	*     • Прочее        — admin?m=other;
	*         активный класс НЕ проставляется.
	*
	*   Ниже — блок «инфо на главной админки»:
	*     !-- IF {PHP.env.ext}=='admin' && !{PHP.m} --
	*     !-- IF cot_plugin_active('cotcp') && {COTCP_FOOTER_SIDEPANEL_HOME_INFO} --
	*       {COTCP_FOOTER_SIDEPANEL_HOME_INFO}
	*     !-- ENDIF --
	*     !-- ENDIF --
	*   Тег {COTCP_FOOTER_SIDEPANEL_HOME_INFO} присваивается
	*   плагином cotcp через хук cotcp.footer.tags.php
	*   (см. комментарий в шаблоне: «SEE: cotcp.footer.tags.php»).
	*
	*   ===== Панель #panel-market (только при cot_module_active('market')) =====
	*   Содержит:
	*     • .oc-menu (набор ссылок с иконками и описаниями):
	*         – admin?m=market — {PHP.L.adm_market_admin_title};
	*         – admin?m=config&n=edit&o=module&p=market — конфигурация;
	*         – admin?m=structure&n=market — структура;
	*         – admin?m=extrafields&n={PHP.db_market} — extrafields
	*           (в IF {PHP.db_market});
	*         – cot_url('market','m=add') — добавить товар, target="_blank";
	*         – admin?m=other&p=marketmassedit — только при
	*           cot_plugin_active('marketmassedit');
	*         – .oc-menu-collapse (Bootstrap collapse #collapse-front-market):
	*             · cot_url('market','m=vendors') — {PHP.L.market_seller_vendors_title};
	*             · cot_url('marketreviews','m=list') — {PHP.L.marketreviews_title},
	*               только при cot_plugin_active('marketreviews').
	*     • Нижний <ul class="nav flex-column"> — ссылка на публичную
	*       страницу Market (cot_url('market')), target="_blank".
	*
	*   Активные состояния в этой панели определяются по
	*   {PHP.env.location} == 'market' и {PHP.m} == 'market',
	*   для массового редактирования — {PHP.env.location}=='administration' && {PHP.p}=='marketmassedit'.
	*
	*   ===== Панель #panel-pages =====
	*     • Поиск по статьям: cot_url('search','tab=pag');
	*         активен при {PHP.env.ext}=='search' && {PHP.tab}=='pag'.
	*     • Если НЕ активен treecatspage И у пользователя есть право W на page
	*         И в структуре отсутствует page.unvalidated —
	*         ссылка на cot_url('page','c=unvalidated') с бейджем
	*         {PHP.sys.pagesqueued} (число страниц на модерации).
	*     • Если у пользователя есть право A на page — Bootstrap collapse
	*       #collapse-sitePages с четырьмя пунктами:
	*         – admin?m=page&filter=all — модерация;
	*         – admin?m=config&n=edit&o=module&p=page — конфигурация;
	*         – admin?m=structure&n=page — структура;
	*         – admin?m=extrafields&n={PHP.db_pages} — extrafields
	*           (в IF {PHP.db_pages}).
	*
	*   ===== Панель #panel-forums (только при cot_module_active('forums')) =====
	*     • Публичная страница форумов (cot_url('forums')).
	*     • Поиск по форуму: cot_url('search','tab=frm');
	*         активен при {PHP.env.ext}=='search' && {PHP.tab}=='frm'.
	*     • Статистика (только при cot_plugin_active('forumstats')) —
	*         cot_url('plug','e=forumstats').
	*     • Если у пользователя есть право A на forums — collapse
	*       #collapse-siteForums с пунктами:
	*         – admin?m=forums — последние топики;
	*         – admin?m=config&n=edit&o=module&p=forums — конфигурация;
	*         – admin?m=structure&n=forums — структура;
	*         – admin?m=extrafields&n={PHP.db_forum_topics} — extrafields топиков;
	*         – admin?m=extrafields&n={PHP.db_forum_posts} — extrafields постов.
	*
	*   ===== Панель #panel-users (только при cot_module_active('users')) =====
	*     • Публичный список пользователей cot_url('users').
	*     • Публичная страница группы 4 (Участники) —
	*       {PHP.cot_groups.4.alias|cot_url('users','group=$this')}
	*       (фильтр cot_url применяется к алиасу группы).
	*     • Если существует группа 7 — {PHP.cot_groups.7.name}
	*       через тот же фильтр cot_url.
	*     • Если у пользователя есть право A на users — collapse
	*       #collapse-siteUsers с пунктами:
	*         – admin?m=users — группы и права;
	*         – admin?m=config&n=edit&o=module&p=users — конфигурация;
	*         – admin?m=extrafields&n={PHP.db_users} — extrafields (в IF {PHP.db_users}).
	*
	*   ===== Панель #panel-plugins =====
	*     Пять ссылок с проверками активности:
	*       • whosonline — cot_url('whosonline');
	*       • statistics — cot_url('statistics');
	*       • contact    — cot_url('contact');
	*       • polls      — cot_url('polls') — при cot_module_active('polls').
	*
	*   ===== Панель #panel-elements =====
	*     Заглушка: заголовок «Alter», шесть ссылок href="#",
	*     иконка-разделитель, блок {PHP.L.cotcp_blank_temporary_example_desc}.
	*     Содержимое — из lang-файла темы; реальных URL нет.
	*
	*   ===== Панель #panel-extrafields =====
	*     Верхний пункт — admin?m=extrafields;
	*       активен при {PHP.env.ext}=='admin' && {PHP.m}=='extrafields'.
	*     Далее — ссылки по таблицам extrafields (каждая — с IF на
	*     существование {PHP.db_*}):
	*       • {PHP.db_structure}      — Categories/Structure;
	*       • {PHP.db_pages}          — Pages;
	*       • {PHP.db_com}            — Comments;
	*       • {PHP.db_users}          — Users;
	*       • {PHP.db_forum_topics}   — Forum topics;
	*       • {PHP.db_forum_posts}    — Forum posts;
	*       • {PHP.db_market}         — Market;
	*       • {PHP.db_xtradbrowmarket} — только при cot_plugin_active('xtradbrowmarket')
	*         и наличии {PHP.db_xtradbrowmarket}; collapse с тремя пунктами:
	*           – admin?m=extrafields&n={PHP.db_xtradbrowmarket} — поля;
	*           – admin?m=other&p=xtradbrowmarket — данные в полях;
	*           – admin?m=config&n=edit&o=plug&p=xtradbrowmarket — настройки плагина;
	*       • {PHP.db_xtradbrowpage} — аналогично для cot_plugin_active('xtradbrowpage'),
	*         collapse #collapse-xtradbrowpage;
	*       • {PHP.db_xtradbrowusers} — аналогично для cot_plugin_active('xtradbrowusers'),
	*         collapse #collapse-xtradbrowusers.
	*     Активное состояние пункта extrafields определяется по
	*     {PHP.m}=='extrafields' && {PHP.n}=='<db_table>'; для
	*     xtradbrow*-данных — {PHP.p}=='xtradbrow*' && {PHP.m}=='other'.
	*     В конце — заглушка {PHP.L.cotcp_blank_temporary_example_desc}
	*     (общая с panel-elements).
	*
	*   ===== Кнопка закрытия сайдбара на мобильных =====
	*     .sidebar-close-mobile#sidebarCloseBtn — <i class="fas fa-times">
	*     и подпись {PHP.L.Close}. Обработчик — JS темы.
	*
	*   ===== Футер (<footer class="footer">) =====
	*   Три колонки (Bootstrap grid):
	*     • Копирайт: литеральный «© 2012 - {PHP.sys.now|cot_date('d.m.Y', $this)}».
	*       Фильтр cot_date получает от предыдущего тега метку времени
	*       и второй аргумент $this — подстановку значения цепочки
	*       (см. Cotpl_var::processCallbackArgument()). Далее:
	*         – {PHP.cfg.maintitle}, если задан;
	*         – иначе {PHP.cfg.market.marketlist_default_title}.
	*     • Ссылка на репозиторий Cotonti (https://github.com/Cotonti/Cotonti,
	*       target="_blank"), title и data-bs-title берутся из
	*       {PHP.L.cotcp_footer_cotonti_tooltip}; выводится иконка
	*       /favicon-32x32.png и «{PHP.L.cotcp_footer_cotonti} v.{PHP.cfg.version}».
	*     • Ссылка на репозиторий Index36
	*       (https://github.com/webitproff/index36-cotonti-theme/tree/main,
	*       target="_blank"), title = {PHP.L.cotcp_footer_download_index36_title},
	*       текст = {PHP.L.cotcp_footer_download_index36}.
	*   Ключи {PHP.L.cotcp_footer_*} — из lang-файла темы cotcp.
	*
	*   ===== Offcanvas #profileRightOffcanvas =====
	*   Цель кнопки профиля из header.tpl (data-bs-target="#profileRightOffcanvas").
	*   Заголовок:
	*     • при наличии {PHP.usr.profile.user_firstname} —
	*       «{PHP.usr.profile.user_firstname} {PHP.usr.profile.user_lastname}»;
	*     • иначе — {PHP.usr.profile.user_name}.
	*   Тело — .oc-menu с пунктами (внутри !-- IF {PHP.usr.id} != 0 --):
	*     • admin-панель — {PHP.L.Adminpanel}, ссылка cot_url('admin');
	*       выводится ТОЛЬКО при {PHP.usr.maingrp} == 5;
	*     • «{PHP.L.users_myProfile}» — публичный профиль через
	*       {PHP.usr.name|cot_url('users','m=details&u=$this')};
	*     • «{PHP.L.users_profileSettings}» — cot_url('users','m=profile');
	*     • ПМ — cot_url('pm'), при cot_module_active('pm');
	*     • Корзина — открывает #cartRightOffcanvas (data-bs-toggle="offcanvas",
	*       data-bs-target="#cartRightOffcanvas"), при cot_plugin_active('payordersmarket');
	*       внутри — бейдж #cart-counter.
	*     • PFS — cot_url('pfs'), при cot_module_active('pfs');
	*       подпись — {PHP.L.cotcp_PFS_myFiles_Title};
	*     • Уведомления — Bootstrap collapse #collapse-notices,
	*       выводится ТОЛЬКО при непустом {PHP.out.notices}
	*       (значение формируется в system/header.php);
	*       внутри — {PHP.out.notices}.
	*     • Разделитель .oc-menu-divider.
	*     • Выход — {PHP.out.loginout_url}, подпись {PHP.L.Logout}.
	*   При {PHP.usr.id} == 0 (гость) весь блок ссылок скрыт —
	*   внутренняя часть offcanvas остаётся пустой, только заголовок и крестик.
	*
	*   ===== Модалка #blank_temporary_example_BodyModalFooter =====
	*   Заглушка (не вызывается ни одной кнопкой в этом шаблоне).
	*   Title  — {PHP.L.cotcp_blank_temporary_example_title};
	*   Body   — {PHP.L.cotcp_blank_temporary_example_desc};
	*   Close  — стандартная кнопка .btn-close и <button> с {PHP.L.Close}.
	*
	*   ===== Offcanvas #cartRightOffcanvas =====
	*   Открывается из кнопки «Корзина» в #profileRightOffcanvas.
	*   Содержит:
	*     • «{PHP.L.payordersmarket_header_cart_title}» — cot_url('plug','e=payordersmarket&m=cart'),
	*       бейдж #cart-counter-offcanvas;
	*     • «{PHP.L.invoice_payments_title_nav_desc}» — cot_url('plug','e=invoice'),
	*       только при cot_plugin_active('invoice') И cot_auth('plug','invoice','W');
	*       бейдж {HEADER_USER_INVOICE_COUNT};
	*     • Селектор валюты #currency-select (только при
	*       cot_plugin_active('marketcurrencyswitcher')):
	*         – базовая валюта из
	*           {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_base_currency};
	*         – до трёх дополнительных валют:
	*           {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01},
	*           _02, _03 (каждая в IF).
	*
	*   ВАЖНО: в шаблоне после </div> offcanvas cartRightOffcanvas
	*   присутствует одиночный комментарий !-- ENDIF --, которому
	*   не соответствует открывающий !-- IF -- выше по тексту.
	*   На рендеринг это влияет только как HTML-комментарий — XTemplate
	*   парсит IF/ENDIF парами, а одиночный ENDIF в исходнике
	*   остаётся текстовым фрагментом. При правках шаблона стоит
	*   учитывать этот артефакт.
	*
	*   ===== Кнопка «наверх» =====
	*   #btn-back-to-top — position-fixed bottom-0 end-0 m-3,
	*   z-index 7999; aria-label = {PHP.L.cotcp_BackToTop};
	*   иконка .fa-square-caret-up; title/data-bs-title="back to top".
	*   Обработчик — JS, приведённый ниже в этом же шаблоне.
	*
	*   ===== {FOOTER_RC} =====
	*   Выводит всё, что накоплено в Cot::$out['footer_rc']
	*   в system/footer.php:
	*     • Resources::embedFooter('cot.init(<json>);', 'js', 30)
	*       — конфиг фронтенд-скриптов;
	*     • Resources::renderFooter() — отложенные <script>.
	*   Ставится ДО тегов скриптов темы (см. ниже), чтобы отложенные
	*   скрипты ядра выполнились раньше инлайн-скриптов cotcp.
	*
	*   ===== Инлайн-скрипты шаблона =====
	*   1. Скрипт восстановления состояния collapse-меню сайдбара:
	*      • работает по всем .collapse[id] на странице;
	*      • ключ localStorage — 'cotcp-collapse-' + id;
	*      • если внутри есть .active — раскрывает, ставит '1';
	*      • если .active есть, но не внутри этого collapse — закрывает;
	*      • если активных на странице нет — восстанавливает по
	*        сохранённому значению;
	*      • слушает shown.bs.collapse / hidden.bs.collapse
	*        (события Bootstrap).
	*   2. Кнопка #btn-back-to-top:
	*      • если есть — по клику window.scrollTo({top:0, behavior:"smooth"}).
	*   3. Fancybox:
	*      • Fancybox.bind('[data-fancybox="video"]', {Toolbar: {display: ["close"]},
	*        iframe: {preload: false}}).
	*      • Требует, чтобы библиотека Fancybox была подключена
	*        (обычно через {HEADER_HEAD} из ресурсов темы или плагина).
	*
	* ===== Теги, присваиваемые в system/footer.php =====
	* Присваиваются, но в этом шаблоне НЕ ВЫВОДЯТСЯ:
	*   FOOTER_COPYRIGHT, FOOTER_LOGSTATUS, FOOTER_PMREMINDER,
	*   FOOTER_ADMINPANEL — assigns из system/footer.php, тегов
	*   {…} в шаблоне нет. Копирайт и статус вывода реализованы
	*   в теме статически, независимо от этих assigns.
	* Присваиваются при определённых условиях и тоже НЕ ВЫВОДЯТСЯ:
	*   FOOTER_BOTTOMLINE, FOOTER_CREATIONTIME, FOOTER_SQLSTATISTICS,
	*   FOOTER_DEVMODE — assigns есть в system/footer.php (нижняя
	*   строка, время генерации, статистика SQL, dev-панель),
	*   но тегов {FOOTER_*} для них в шаблоне нет.
	*   FOOTER_HOOKS — присваивается ТОЛЬКО при $cfg['debug_mode']
	*   (список сработавших хуков), но и его вывода в шаблоне нет.
	* Присваивается и выводится:
	*     FOOTER_RC — тег {FOOTER_RC} в конце шаблона (перед скриптами темы).
	*
	* ===== Отладка (footer.tpl) =====
	*   В шаблоне НЕТ блока вывода пути к текущему tpl
	*   (нет cot_debug_tpl_url / cot_tpl_url / {PHP.L.cotcp_path_current_tpl}).
	*   При $cfg['debug_mode'] = true путь к footer.tpl не печатается.
	*
	* ===== Особенности разметки =====
	*   • В шаблоне используются собственные классы cotcp
	*     (.btn-icon, .oc-menu, .oc-menu-item, .sidebar-selector,
	*      .mega-menu-aside, .border-tree, .btn-as-mega-menu-item
	*      и т. п.) — стили задаются CSS-файлами темы через
	*      {HEADER_HEAD} из header.tpl.
	*   • {PHP.sys.now|cot_date('d.m.Y', $this)} — цепочка: значение
	*     {PHP.sys.now} подставляется в первый аргумент cot_date(),
	*     а $this заменяется предыдущим значением цепочки. Так
	*     формируется год в копирайте без дополнительного assign
	*     из PHP.
	*   • Триггеры сайдбара (#hamburgerBtn, #sidebarSelectorToggle,
	*     #sidebarCloseBtn, .sidebar-overlay#sidebarOverlay)
	*     объявлены в разметке, но обработчики — в JS-файлах темы,
	*     не в этом шаблоне.
	*   • Все переключатели collapse в сайдбаре используют
	*     стандартные атрибуты Bootstrap data-bs-toggle="collapse"
	*     и href/aria-expanded — это штатная механика BS, без
	*     кастомного JS.
	*
	* Хуки (в system/footer.php) — срабатывают независимо от того,
	* какой footer.tpl темы используется:
	*   footer.first    — в самом начале, до любых assigns;
	*   footer.main     — после создания $t и $frontConfig,
	*                     до assign FOOTER_COPYRIGHT/LOGSTATUS/…;
	*   footer.tags     — перед подключением редакторов, до
	*                     Resources::renderFooter();
	*   footer.last     — после $t->out('FOOTER'), перед выходом.
	*   Через них расширения могут:
	*     • добавить свои теги в $t;
	*     • добавить/изменить $out['footer_rc'] до того, как его
	*       подхватит {FOOTER_RC}.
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


<!-- BEGIN: FOOTER -->
</main>
<!-- Сайдбар -->
<aside class="sidebar" id="sidebar">
	<div class="ps-container">
		<!-- Кастомный селектор панелей сайдбара -->
		<div class="sidebar-selector" id="sidebarSelector">
			<!-- Триггер: показывает иконку и название текущей панели -->
			<button class="sidebar-selector-toggle" id="sidebarSelectorToggle" type="button" aria-haspopup="listbox" aria-expanded="false">
				<span class="sidebar-selector-current">
					<i class="fa-solid fa-pen-nib"></i>
					<span class="sidebar-selector-label">{PHP.L.cotcp_tabPages}</span>
				</span>
				<i class="fa-solid fa-chevron-down sidebar-selector-arrow"></i>
			</button>
			<!-- Выпадающее меню: список доступных панелей -->
			<ul class="sidebar-selector-menu" id="sidebarSelectorMenu" role="listbox">
				
				<li class="sidebar-selector-item active" data-tab="admin" data-url="{PHP|cot_url('admin')}" role="option">
					<i class="fa-solid fa-house-lock"></i>
					<span>{PHP.L.Home}</span>
				</li>
				
				<!-- IF {PHP|cot_module_active('market')} -->
				<li class="sidebar-selector-item" data-tab="market" data-url="{PHP|cot_url('admin', 'm=market')}" role="option">
					<i class="fa-solid fa-store"></i>
					<span>{PHP.L.market_title_general}</span>
				</li>
				<!-- ENDIF -->
				<li class="sidebar-selector-item" data-tab="pages" data-url="{PHP|cot_url('admin', 'm=page')}" role="option">
					<i class="fa-solid fa-pen-nib"></i>
					<span>{PHP.L.cotcp_tabPages}</span>
				</li>
				<!-- IF {PHP|cot_module_active('forums')} -->
				<li class="sidebar-selector-item" data-tab="forums" data-url="{PHP|cot_url('admin', 'm=forums')}" role="option">
					<i class="fa-solid fa-comments"></i>
					<span>{PHP.L.Forums}</span>
				</li>
				<!-- ENDIF -->
				<!-- IF {PHP|cot_module_active('users')} -->
				<li class="sidebar-selector-item" data-tab="users" data-url="{PHP|cot_url('admin', 'm=users')}" role="option">
					<i class="fa-solid fa-users-gear"></i>
					<span>{PHP.L.Users}</span>
				</li>
				<!-- ENDIF -->
				
				<li class="sidebar-selector-item" data-tab="extrafields" data-url="{PHP|cot_url('admin', 'm=extrafields')}" role="option">
					<i class="fa-solid fa-users-gear"></i>
					<span>{PHP.L.Extrafields}</span>
				</li>
				
				<li class="sidebar-selector-item" data-tab="plugins" role="option">
					<i class="fa fa-puzzle-piece"></i>
					<span>{PHP.L.cotcp_tabPlgTolls}</span>
				</li>
				<li class="sidebar-selector-item" data-tab="elements" role="option">
					<i class="fa fa-shapes"></i>
					<span>Alter</span>
				</li>
			</ul>
		</div>
		
		<!-- Контейнер панелей -->
		<div class="expanded-panels">
			
			<div id="panel-admin" class="panel-content">
				<div class="flex-grow-1 py-2 px-0">
					<ul class="nav flex-column">
						
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'config' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=config')}" title="{PHP.L.Settings} {PHP.L.Core} {PHP.L.Modules} {PHP.L.Plugins}">
								<i class="fa-solid fa-gear me-2"></i>
								<span>{PHP.L.Configuration}</span>
							</a>
						</li>
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'structure' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=structure')}" title="{PHP.L.cotcp_sect_core_structure_panel_item_subtitle}">
								<i class="fa-solid fa-list-ol me-2"></i>
								<span>{PHP.L.Structure}</span>
							</a>
						</li>
						
						<!-- Расширения: активен либо extensionfilter, либо extensions -->
						<!-- IF {PHP|cot_plugin_active('extensionfilter')} -->
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'extensionfilter' AND {PHP.tab} == 'module' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=other&p=extensionfilter&tab=module')}" title="{PHP.L.cotcp_sect_pl_extensionfilter_modules_title}">
								<i class="fa-solid fa-cube me-2"></i>
								<span>{PHP.L.cotcp_sect_pl_extensionfilter_modules_title}</span>
							</a>
						</li>
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'extensionfilter' AND {PHP.tab} == 'plug' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=other&p=extensionfilter&tab=plug')}" title="{PHP.L.cotcp_sect_pl_extensionfilter_plugins_title}">
								<i class="fa-solid fa-plug me-2"></i>
								<span>{PHP.L.cotcp_sect_pl_extensionfilter_plugins_title}</span>
							</a>
						</li>
						<!-- ELSE -->
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'extensions' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extensions')}" title="{PHP.L.Extensions}">
								<i class="fa-solid fa-puzzle-piece me-2"></i>
								<span>{PHP.L.Extensions}</span>
							</a>
						</li>
						<!-- ENDIF -->
						
						<li>
							<a class="nav-link" href="{PHP|cot_url('admin', 'm=extrafields')}" title="{PHP.L.cotcp_sect_core_extrafields_panel_item_subtitle}">
								<i class="fa-solid fa-table-cells-row-unlock me-2"></i>
								<span>{PHP.L.Extrafields}</span>
							</a>
						</li>
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'users' OR {PHP.m} == 'rights' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=users')}" title="{PHP.L.Users}">
								<i class="fa-solid fa-users me-2"></i>
								<span>{PHP.L.Users}</span>
							</a>
						</li>
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'other' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=other')}" title="{PHP.L.Other}">
								<i class="fa-solid fa-ellipsis me-2"></i>
								<span>{PHP.L.Other}</span>
							</a>
						</li>
					</ul>
				</div>
				
				
				<!-- IF {PHP.env.ext} == 'admin' AND !{PHP.m} -->
				<!-- IF {PHP|cot_plugin_active('cotcp')} AND {COTCP_FOOTER_SIDEPANEL_HOME_INFO} -->
				<!-- SEE: cotcp.footer.tags.php -->
				<hr class="my-3">
				{COTCP_FOOTER_SIDEPANEL_HOME_INFO}
				<!-- ENDIF -->
				<!-- ENDIF -->
				
			</div>
			
			
			<!-- IF {PHP|cot_module_active('market')} -->
			<div id="panel-market" class="panel-content d-none">
				<div class="oc-menu py-3">
					<a class="oc-menu-item <!-- IF {PHP.env.location} == 'market' AND {PHP.m} == 'market' --> active<!-- ENDIF -->" 
					href="{PHP|cot_url('admin', 'm=market')}"
					title="{PHP.L.adm_market_admin_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-user-shield"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.adm_market_admin_title}</strong>
						</span>
					</a>
					
					<a class="oc-menu-item" href="{PHP|cot_url('admin','m=config&n=edit&o=module&p=market')}" 
					title="{PHP.L.adm_market_configuration_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-gear"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.adm_market_configuration} </strong>
							<small>{PHP.L.adm_market_configuration_title_hint}</small>
						</span>
					</a>
					
					<a class="oc-menu-item" href="{PHP|cot_url('admin', 'm=structure&n=market')}" 
					title="{PHP.L.adm_market_categories_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-list-ol"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.adm_market_categories} </strong>
							<small>{PHP.L.adm_market_categories_title_hint}</small>
						</span>
					</a>
					<!-- IF {PHP.db_market} -->
					<a class="oc-menu-item" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_market}')}" 
					title="{PHP.L.adm_market_extrafields_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-table-cells-row-unlock"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.adm_market_extrafields}</strong>
							<small>{PHP.L.adm_market_extrafields_title_hint}</small>
						</span>
					</a>
					<!-- ENDIF -->
					<hr class="oc-menu-divider">
					<a class="oc-menu-item" href="{PHP|cot_url('market', 'm=add')}" 
					target="_blank"
					title="{PHP.L.market_goto_add_new_item_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-plus"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.market_goto_add_new_item_title} </strong>
							<small></small>
						</span>
					</a>
					<!-- IF {PHP|cot_plugin_active('marketmassedit')} -->
					<hr class="oc-menu-divider">
					<a class="oc-menu-item <!-- IF {PHP.env.location} == 'administration' AND {PHP.p} == 'marketmassedit' --> active<!-- ENDIF -->" 
					href="{PHP|cot_url('admin','m=other&p=marketmassedit')}" 
					title="{PHP.L.cotcp_marketmassedit_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-arrows-turn-to-dots"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_marketmassedit_title}</strong>
							<small></small>
						</span>
					</a>
					<!-- ELSE -->
					<hr class="oc-menu-divider">
					<a class="oc-menu-item" 
					href="https://github.com/webitproff/marketmassedit-cotonti"
					target="blank"
					title="{PHP.L.cotcp_sect_pl_plugin_not_installed_hint}" data-bs-toggle="tooltip">
						<span class="oc-menu-icon"><i class="fa-solid fa-arrows-turn-to-dots"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_marketmassedit_title}</strong>
							<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
						</span>
					</a>
					<!-- ENDIF -->
					<hr class="oc-menu-divider">
					<a class="oc-menu-item oc-menu-collapse" href="#collapse-front-market"
					data-bs-toggle="collapse" role="button" aria-expanded="false">
						<span class="oc-menu-icon"><i class="fa-solid fa-bell"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_nav_more_btn}</strong>
						</span>
						<i class="fa fa-angle-down ms-auto"></i>
					</a>
					<div class="collapse oc-menu-sub flex-grow-1 py-2 px-0" id="collapse-front-market">
						<ul class="nav flex-column">
							<li>
								<a class="" href="{PHP|cot_url('market' 'm=vendors')}" title="{PHP.L.market_seller_vendors_title}">
									<span class="me-2">
										<i class="fa-solid fa-shop"></i>
									</span>{PHP.L.market_seller_vendors_title} 
								</a>
							</li>
							<!-- IF {PHP|cot_plugin_active('marketreviews')} -->
							<li>
								<a href="{PHP|cot_url('marketreviews' 'm=list')}" title="{PHP.L.cotcp_sect_pl_marketreviewst_title_hint}">
									<span class="me-2">
										<i class="fa-solid fa-star-half-stroke"></i>
									</span>{PHP.L.cotcp_sect_pl_marketreviews_title} 
								</a>
							</li>
							<!-- ELSE -->
							<li>
								<a href="https://abuyfile.com/ru/market/cotonti/plugs/marketreviews" 
								target="blank"
								title="{PHP.L.cotcp_sect_pl_plugin_not_installed_hint}" data-bs-toggle="tooltip">
									<i class="fa-solid fa-star-half-stroke me-2"></i>
									<strong>{PHP.L.cotcp_sect_pl_marketreviews_title}</strong>
									<small class="text-danger fw-bold">{PHP.L.cotcp_sect_pl_plugin_not_installed}</small>
								</a>
							</li>
							<!-- ENDIF -->
						</ul>
					</div>
				</div>
				
				<hr class="my-1">
				<div class="flex-grow-1 py-2 px-0">
					<ul class="nav flex-column">
						<li>
							<a class="nav-link <!-- IF {PHP.env.location} == 'market' AND {PHP.m} == 'market' --> active<!-- ENDIF -->" 
							href="{PHP|cot_url('market')}" 
							target="_blank"
							title="{PHP.L.market_title_general}">
								<i class="fa-solid fa-store me-2"></i>
								<span>{PHP.L.market_title_general}</span>
							</a>
						</li>
					</ul>
				</div>
				<hr class="my-1">				
				<div class="flex-grow-1 py-1 px-0">
					
				</div>
			</div>
			<!-- ENDIF -->
			
			<div id="panel-pages" class="panel-content d-none">
				<div class="oc-menu py-3">
					<a class="oc-menu-item <!-- IF {PHP.env.location} == 'page' AND {PHP.m} == 'page' --> active<!-- ENDIF -->" 
					href="{PHP|cot_url('admin', 'm=page&filter=all')}"
					title="{PHP.L.cotcp_pageModerate}">
						<span class="oc-menu-icon"><i class="fa-solid fa-user-shield"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_pageModerate}</strong>
						</span>
					</a>
					
					
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin','m=config&n=edit&o=module&p=page')}"
					title="{PHP.L.adm_market_admin_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-user-shield"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_pageConfigModule}</strong>
						</span>
					</a>
					
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin', 'm=structure&n=page')}"
					title="{PHP.L.adm_market_admin_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-list-ol"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_pageStructureCats}</strong>
						</span>
					</a>					

					<!-- IF {PHP.db_pages} -->
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_pages}')}"
					title="{PHP.L.adm_market_admin_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-list-ol"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_pageExtrafields}</strong>
						</span>
					</a>
					<!-- ENDIF -->
					
					<!-- IF {PHP|cot_plugin_active('pagemassedit')} -->
					<hr class="oc-menu-divider">
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin','m=other&p=pagemassedit')}" 
					title="{PHP.L.cotcp_sect_pl_pagemassedit_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-arrows-turn-to-dots"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_sect_pl_pagemassedit_title}</strong>
							<small></small>
						</span>
					</a>
					<!-- ENDIF -->
					<!-- IF {PHP|cot_plugin_active('aliaspagepro')} -->
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin','m=other&p=aliaspagepro')}" 
					title="{PHP.L.cotcp_sect_pl_aliaspagepro_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-arrows-turn-to-dots"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_sect_pl_aliaspagepro_title}</strong>
							<small></small>
						</span>
					</a>
					<!-- ENDIF -->
					
					<!-- IF {PHP|cot_plugin_active('pageimportcvsexcel')} -->
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin','m=other&p=pageimportcvsexcel')}" 
					title="{PHP.L.cotcp_sect_pl_pageimportcvsexcel_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-arrows-turn-to-dots"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_sect_pl_pageimportcvsexcel_title}</strong>
							<small></small>
						</span>
					</a>
					<!-- ENDIF -->
					
					<!-- IF {PHP|cot_plugin_active('aliaspagepro')} -->
					<a class="oc-menu-item" 
					href="{PHP|cot_url('admin','m=other&p=aliaspagepro')}" 
					title="{PHP.L.cotcp_sect_pl_aliaspagepro_title_hint}">
						<span class="oc-menu-icon"><i class="fa-solid fa-arrows-turn-to-dots"></i></span>
						<span class="oc-menu-text">
							<strong>{PHP.L.cotcp_sect_pl_aliaspagepro_title}</strong>
							<small></small>
						</span>
					</a>
					<!-- ENDIF -->
					
					
				</div>
			</div>
			
			<!-- IF {PHP|cot_module_active('forums')} -->
			<div id="panel-forums" class="panel-content d-none">
				<div class="flex-grow-1 py-2 px-0 border-bottom">
					<ul class="nav flex-column small">
						
						<li>
							<a class="nav-link <!-- IF {PHP.env.location} == 'forums' AND !{PHP.m} == '' --> active<!-- ENDIF -->" href="{PHP|cot_url('forums')}" title="{PHP.L.Forums}">
								<i class="fa-solid fa-store me-2"></i>
								<span>{PHP.L.Forums}</span>
							</a>
						</li>
						
					</ul>
				</div>
				
				<div class="flex-grow-1">
					<ul class="nav flex-column">
						<li>
							<a class="nav-link mt-2 <!-- IF {PHP.env.ext} == 'search' AND {PHP.tab} == 'frm' --> active<!-- ENDIF -->" href="{PHP|cot_url('search','tab=frm')}">
								<i class="fa-solid fa-magnifying-glass me-2"></i>{PHP.L.cotcp_forumSearch}
							</a>
						</li>
						<!-- IF {PHP|cot_plugin_active('forumstats')} -->
						<li>
							<a href="{PHP|cot_url('plug','e=forumstats')}" class="nav-link">
								<i class="fa-solid fa-chart-simple me-2"></i>{PHP.L.Statistics}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP.usr.id} AND {PHP.usr.id|cot_auth('forums', 'a', 'A')} -->
						<li>
							<a class="nav-link d-flex align-items-center" data-bs-toggle="collapse" href="#collapse-siteForums" role="button" aria-expanded="false">
								<i class="fa-solid fa-screwdriver-wrench me-2"></i>
								<span>{PHP.L.cotcp_forumAdminModule}</span>
								<i class="fa fa-angle-down ms-auto"></i>
							</a>
							<div class="collapse" id="collapse-siteForums">
								<ul class="nav flex-column ps-3">
									<li><a class="nav-link" href="{PHP|cot_url('admin', 'm=forums')}"><i class="fa fa-cog me-2"></i>{PHP.L.cotcp_forumLastTopics}</a></li>
									<li><a class="nav-link" href="{PHP|cot_url('admin','m=config&n=edit&o=module&p=forums')}"><i class="fa fa-cog me-2"></i>{PHP.L.cotcp_forumConfigModule}</a></li>
									<li><a class="nav-link" href="{PHP|cot_url('admin', 'm=structure&n=forums')}"><i class="fa fa-list me-2"></i>{PHP.L.cotcp_forumStructureCats}</a></li>
									<!-- IF {PHP.db_forum_topics} -->
									<li><a class="nav-link" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_forum_topics}')}"><i class="fa fa-magic me-2"></i>{PHP.L.cotcp_forumTopicExtrafields}</a></li>
									<!-- ENDIF -->
									<!-- IF {PHP.db_forum_posts} -->
									<li><a class="nav-link" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_forum_posts}')}"><i class="fa fa-magic me-2"></i>{PHP.L.cotcp_forumPostExtrafields}</a></li>
									<!-- ENDIF -->
								</ul>
							</div>
						</li>
						<!-- ENDIF -->
					</ul>
				</div>
			</div>
			<!-- ENDIF -->
			
			<!-- IF {PHP|cot_module_active('users')} -->
			<div id="panel-users" class="panel-content d-none">
				<div class="flex-grow-1 py-2 px-0 border-bottom">
					<ul class="nav flex-column">
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'users' AND !{PHP.n} --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=users')}" title="{PHP.L.Users}">
								<i class="fa-solid fa-users-gear me-2"></i>
								<span>{PHP.L.Users}</span>
							</a>
						</li>
					</ul>
				</div>
				
				<div class="flex-grow-1">
					<ul class="nav flex-column">
						
						<li>
							<a class="nav-link mt-2  <!-- IF {PHP.m} == 'users' AND {PHP.n} == 'edit' AND {PHP.g} == '4' --> active<!-- ENDIF -->" 
							href="{PHP.cot_groups.4.id|cot_url('admin', 'm=users&n=edit&g=$this')}">
								<i class="fa-solid fa-user-group me-2"></i>{PHP.cot_groups.4.name}
							</a>
						</li>
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'rights' AND {PHP.g} == '4' --> active<!-- ENDIF -->" 
							href="{PHP.cot_groups.4.id|cot_url('admin', 'm=rights&g=$this')}">
								<i class="fa-solid fa-key me-2"></i>{PHP.L.cotcp_users_rights_group} <strong>"{PHP.cot_groups.4.name}"</strong>
							</a>
						</li>
						<li><hr class="my-2 opacity-25"></li>
						
						<!-- IF {PHP.usr.id} AND {PHP.usr.id|cot_auth('users', 'a', 'A')} -->
						<li>
							<a class="nav-link d-flex align-items-center" data-bs-toggle="collapse" href="#collapse-siteUsers" role="button" aria-expanded="false">
								<i class="fa-solid fa-screwdriver-wrench me-2"></i>
								<span>{PHP.L.cotcp_userAdminModule}</span>
								<i class="fa fa-angle-down ms-auto"></i>
							</a>
							<div class="collapse" id="collapse-siteUsers">
								<ul class="nav flex-column ps-3">
									<li><a class="nav-link" href="{PHP|cot_url('admin', 'm=users')}"><i class="fa fa-cog me-2"></i>{PHP.L.cotcp_userGrpRights}</a></li>
									<li><a class="nav-link" href="{PHP|cot_url('admin','m=config&n=edit&o=module&p=users')}"><i class="fa fa-cog me-2"></i>{PHP.L.cotcp_userConfigModule}</a></li>
									<!-- IF {PHP.db_users} -->
									<li><a class="nav-link" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_users}')}"><i class="fa fa-magic me-2"></i>{PHP.L.cotcp_userExtrafields}</a></li>
									<!-- ENDIF -->
								</ul>
							</div>
						</li>
						<!-- ENDIF -->
					</ul>
				</div>
			</div>
			<!-- ENDIF -->
			
			<div id="panel-plugins" class="panel-content d-none">
				<div class="mt-2 p-2 border-bottom">
					<h6 class="mb-0">{PHP.L.cotcp_tabPlgTolls}</h6>
				</div>
				<div class="flex-grow-1">
					<ul class="nav flex-column small">
						<!-- IF {PHP|cot_plugin_active('whosonline')} -->
						<li class="mt-2">
							<a href="{PHP|cot_url('whosonline')}" class="nav-link">
								<i class="fa-solid fa-users-rectangle me-2"></i>{PHP.L.WhosOnline}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP|cot_plugin_active('statistics')} -->
						<li>
							<a href="{PHP|cot_url('statistics')}" class="nav-link">
								<i class="fa-solid fa-chart-bar me-2"></i>{PHP.L.Statistics}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP|cot_plugin_active('contact')} -->
						<li>
							<a class="nav-link" href="{PHP|cot_url('contact')}">
								<i class="fa-solid fa-house-flag me-2"></i>{PHP.L.contact_contactUs}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP|cot_module_active('polls')} -->
						<li>
							<a href="{PHP|cot_url('polls')}" class="nav-link">
								<i class="fa-solid fa-list-check me-2"></i>{PHP.L.Polls}
							</a>
						</li>
						<!-- ENDIF -->
					</ul>
				</div>
			</div>
			
			<div id="panel-elements" class="panel-content d-none">
				<div class="p-2 border-bottom"><h6 class="mb-0">Alter</h6></div>
				<div class="flex-grow-1 p-2">
					<ul class="nav flex-column small">
						<li><a class="nav-link" href="#">Alter</a></li>
						<li><a class="nav-link" href="#">Alter</a></li>
						<li><a class="nav-link" href="#">Alter</a></li>
						<li><a class="nav-link" href="#">Alter</a></li>
						<li><a class="nav-link" href="#">Alter</a></li>
						<li><a class="nav-link" href="#">Alter</a></li>
					</ul>
				</div>
				<div class="d-flex align-items-center my-2 px-2">
					<hr class="flex-grow-1">
					<span class="px-2"><i class="fa-solid fa-info-circle fa-2xl text-info"></i></span>
					<hr class="flex-grow-1">
				</div>
				<div class="p-2">
					<small>{PHP.L.cotcp_blank_temporary_example_desc}</small>
				</div>
			</div>
			
			<div id="panel-extrafields" class="panel-content d-none">
				<div class="flex-grow-1 py-2 px-0 border-bottom">
					<ul class="nav flex-column">
						<li>
							<a class="nav-link <!-- IF {PHP.env.ext} == 'admin' AND {PHP.m} == 'extrafields' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields')}" title="{PHP.L.cotcp_extrafields_panel_title_hint}">
								<i class="fa-solid fa-table-cells-row-unlock fa-xl me-2"></i>
								<span>{PHP.L.cotcp_extrafields_panel_title}</span>
							</a>
						</li>
					</ul>
				</div>
				<div class="flex-grow-1 px-0">
					<ul class="nav flex-column">
						<!-- IF {PHP.db_structure} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_structure}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_structure}')}" title="{PHP.L.cotcp_extrafields_db_structure_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-list-ol fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_structure_title}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP.db_pages} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_pages}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_pages}')}" title="{PHP.L.cotcp_extrafields_db_pages_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-pen-nib fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_pages_title}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP.db_com} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_com}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_com}')}" title="{PHP.L.cotcp_extrafields_db_com_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-star-half-stroke fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_com_title}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP.db_users} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_users}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_users}')}" title="{PHP.L.cotcp_extrafields_db_users_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-users-gear fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_users_title}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP.db_forum_topics} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_forum_topics}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_forum_topics}')}" title="{PHP.L.cotcp_extrafields_db_forum_topics_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-people-arrows fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_forum_topics_title}
							</a>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP.db_forum_posts} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_forum_posts}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_forum_posts}')}" title="{PHP.L.cotcp_extrafields_db_forum_posts_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-comments fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_forum_posts_title}
							</a>
						</li>
						<!-- ENDIF -->
						
						<!-- IF {PHP.db_market} -->
						<li>
							<a class="nav-link <!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_market}' --> active<!-- ENDIF -->" href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_market}')}" title="{PHP.L.cotcp_extrafields_db_market_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-store fa-xl"></i>
								</span>{PHP.L.cotcp_extrafields_db_market_title}
							</a>
						</li>
						<!-- ENDIF -->
						
						<!-- IF {PHP|cot_plugin_active('xtradbrowmarket')} AND {PHP.db_xtradbrowmarket} -->
						<li>
							<a class="nav-link d-flex align-items-center" data-bs-toggle="collapse" href="#collapse-xtradbrowmarket" role="button" aria-expanded="false" title="{PHP.L.cotcp_extrafields_db_xtradbrowmarket_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-shop fa-xl"></i>
								</span>
								<span>{PHP.L.cotcp_extrafields_db_xtradbrowmarket_title}</span>
								<i class="fa fa-angle-down ms-auto"></i>
							</a>
							<div class="collapse" id="collapse-xtradbrowmarket">
								<ul class="nav flex-column border-tree">
									<!-- IF {PHP.db_xtradbrowmarket} -->
									<li>
										<a class="nav-link 
										<!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_xtradbrowmarket}' --> active<!-- ENDIF -->"
										href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_xtradbrowmarket}')}" 
										title="{PHP.L.cotcp_fields_title_hint}"
										>
											<i class="fa-solid fa-wand-magic-sparkles"></i>
											{PHP.L.cotcp_fields_title}
										</a>
									</li>
									<!-- ENDIF -->
									<li>
										<a class="nav-link
										<!-- IF {PHP.p} == 'xtradbrowmarket' AND {PHP.m} == 'other' --> active<!-- ENDIF -->" 
										href="{PHP|cot_url('admin','m=other&p=xtradbrowmarket')}"
										title="{PHP.L.cotcp_extrafields_db_xtradbrowmarket_admin_edit_title_hint}"
										>
											<i class="fa-regular fa-pen-to-square fa-lg me-1"></i>
											{PHP.L.cotcp_extrafields_db_xtradbrowmarket_admin_edit_title}
										</a>
									</li>
									<li>
										<a class="nav-link" 
										href="{PHP|cot_url('admin','m=config&n=edit&o=plug&p=xtradbrowmarket')}"
										title="{PHP.L.cotcp_extrafields_db_xtradbrowmarket_config_edit_title_hint}"
										>
											<i class="fa-solid fa-sliders fa-lg me-1"></i>
											{PHP.L.cotcp_extrafields_db_xtradbrowmarket_config_edit_title}
										</a>
									</li>
								</ul>
							</div>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP|cot_plugin_active('xtradbrowpage')} AND {PHP.db_xtradbrowpage} -->
						<li>
							<a class="nav-link d-flex align-items-center" data-bs-toggle="collapse" href="#collapse-xtradbrowpage" role="button" aria-expanded="false" title="{PHP.L.cotcp_extrafields_db_xtradbrowpage_title_hint}">
								<span class="me-2">
									<i class="fa-solid fa-newspaper fa-xl"></i>
								</span>
								<span>{PHP.L.cotcp_extrafields_db_xtradbrowpage_title}</span>
								<i class="fa fa-angle-down ms-auto"></i>
							</a>
							<div class="collapse" id="collapse-xtradbrowpage">
								<ul class="nav flex-column border-tree">
									<!-- IF {PHP.db_xtradbrowpage} -->
									<li>
										<a class="nav-link 
										<!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_xtradbrowpage}' --> active<!-- ENDIF -->"
										href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_xtradbrowpage}')}" 
										title="{PHP.L.cotcp_fields_title_hint}"
										>
											<i class="fa-solid fa-wand-magic-sparkles"></i>
											{PHP.L.cotcp_fields_title}
										</a>
									</li>
									<!-- ENDIF -->
									<li>
										<a class="nav-link
										<!-- IF {PHP.p} == 'xtradbrowpage' AND {PHP.m} == 'other' --> active<!-- ENDIF -->" 
										href="{PHP|cot_url('admin','m=other&p=xtradbrowpage')}"
										title="{PHP.L.cotcp_extrafields_db_xtradbrowpage_admin_edit_title_hint}"
										>
											<i class="fa-regular fa-pen-to-square fa-lg me-1"></i>
											{PHP.L.cotcp_extrafields_db_xtradbrowpage_admin_edit_title}
										</a>
									</li>
									<li>
										<a class="nav-link" 
										href="{PHP|cot_url('admin','m=config&n=edit&o=plug&p=xtradbrowpage')}"
										title="{PHP.L.cotcp_extrafields_db_xtradbrowpage_config_edit_title_hint}"
										>
											<i class="fa-solid fa-sliders fa-lg me-1"></i>
											{PHP.L.cotcp_extrafields_db_xtradbrowpage_config_edit_title}
										</a>
									</li>
								</ul>
							</div>
						</li>
						<!-- ENDIF -->
						<!-- IF {PHP|cot_plugin_active('xtradbrowusers')} AND {PHP.db_xtradbrowusers} -->
						<li>
							<a class="nav-link d-flex align-items-center" data-bs-toggle="collapse" href="#collapse-xtradbrowusers" role="button" aria-expanded="false" title="{PHP.L.cotcp_extrafields_db_xtradbrowusers_title_hint}">
								<span class="me-2">
									<i class="fa-regular fa-id-card fa-xl"></i>
								</span>
								<span>{PHP.L.cotcp_extrafields_db_xtradbrowusers_title}</span>
								<i class="fa fa-angle-down ms-auto"></i>
							</a>
							<div class="collapse" id="collapse-xtradbrowusers">
								<ul class="nav flex-column border-tree">
									<!-- IF {PHP.db_xtradbrowusers} -->
									<li>
										<a class="nav-link 
										<!-- IF {PHP.m} == 'extrafields' AND {PHP.n} == '{PHP.db_xtradbrowusers}' --> active<!-- ENDIF -->"
										href="{PHP|cot_url('admin', 'm=extrafields&n={PHP.db_xtradbrowusers}')}" 
										title="{PHP.L.cotcp_fields_title_hint}"
										>
											<i class="fa-solid fa-wand-magic-sparkles"></i>
											{PHP.L.cotcp_fields_title}
										</a>
									</li>
									<!-- ENDIF -->
									<li>
										<a class="nav-link
										<!-- IF {PHP.p} == 'xtradbrowusers' AND {PHP.m} == 'other' --> active<!-- ENDIF -->" 
										href="{PHP|cot_url('admin','m=other&p=xtradbrowusers')}"
										title="{PHP.L.cotcp_extrafields_db_xtradbrowusers_admin_edit_title_hint}"
										>
											<i class="fa-regular fa-pen-to-square fa-lg me-1"></i>
											{PHP.L.cotcp_extrafields_db_xtradbrowusers_admin_edit_title}
										</a>
									</li>
									<li>
										<a class="nav-link" 
										href="{PHP|cot_url('admin','m=config&n=edit&o=plug&p=xtradbrowusers')}"
										title="{PHP.L.cotcp_extrafields_db_xtradbrowusers_config_edit_title_hint}"
										>
											<i class="fa-solid fa-sliders fa-lg me-1"></i>
											{PHP.L.cotcp_extrafields_db_xtradbrowusers_config_edit_title}
										</a>
									</li>
								</ul>
							</div>
						</li>
						<!-- ENDIF -->
					</ul>
				</div>
				<div class="d-flex align-items-center my-2 px-2">
					<hr class="flex-grow-1">
					<span class="px-2"><i class="fa-solid fa-info-circle fa-2xl text-info"></i></span>
					<hr class="flex-grow-1">
				</div>
				<div class="p-2">
					<small>{PHP.L.cotcp_blank_temporary_example_desc}</small>
				</div>
			</div>
		</div>
		
		
	</div>
	<!-- Кнопка закрытия сайдбара (только на мобильных) -->
	<button class="sidebar-close-mobile" id="sidebarCloseBtn">
		<i class="fas fa-times"></i> {PHP.L.Close}
	</button>
</aside>

</div><!-- /layout -->

<!-- Футер -->
<footer class="footer">
	<div class="row">
		<div class="col-12 col-lg-4 mb-2">
			<small>
				<span class="fw-semibold" style="color: var(--accent);"> © 2012 - {PHP.sys.now|cot_date('d.m.Y', $this)} <!-- IF {PHP.cfg.maintitle} -->{PHP.cfg.maintitle}<!-- ELSE -->{PHP.cfg.market.marketlist_default_title}<!-- ENDIF --></span>
			</small>
		</div>
		<div class="col-12 col-lg-4">
			<small>
				<a href="https://github.com/Cotonti/Cotonti" target="_blank" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-title="{PHP.L.cotcp_footer_cotonti_tooltip}" title="{PHP.L.cotcp_footer_cotonti_tooltip}">
					<span class="me-1">{PHP.L.cotcp_footer_engine}</span>
					<img src="{PHP.cfg.mainurl}/favicon-32x32.png" width="27" height="27" alt="Cotonti CMF">
					<span class="ms-1">{PHP.L.cotcp_footer_cotonti} v.{PHP.cfg.version}</span>
				</a>
			</small>
		</div>
		<div class="col-12 col-lg-4">
			<small>
				<a href="https://github.com/webitproff/index36-cotonti-theme/tree/main" target="_blank" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-title="{PHP.L.cotcp_footer_download_index36_title}" title="{PHP.L.cotcp_footer_download_index36_title}">
					<span>{PHP.L.cotcp_footer_download_index36} </span>
				</a>
			</small>
		</div>
	</div>		
</footer>


<!-- Offcanvas: профиль пользователя -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="profileRightOffcanvas" aria-labelledby="profileRightOffcanvasLabel">
	<div class="offcanvas-header">
		<h5 class="offcanvas-title" id="rightOffcanvasLabel">
			<!-- IF {PHP.usr.profile.user_firstname} -->
			<span class="h6 mt-2 mb-1 ms-2">{PHP.usr.profile.user_firstname} {PHP.usr.profile.user_lastname}</span>
			<!-- ELSE -->
			<span class="mb-1 ms-2">{PHP.usr.profile.user_name}</span>
			<!-- ENDIF -->
		</h5>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body">
		<div class="oc-menu">
			
			<!-- IF {PHP.usr.id} != 0 -->
			
			<!-- IF {PHP.usr.maingrp} == 5 -->
			<a class="oc-menu-item" href="{PHP|cot_url('admin')}">
				<span class="oc-menu-icon"><i class="fa-solid fa-user-shield"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.Adminpanel}</strong>
				</span>
			</a>
			<!-- ENDIF -->
			
			<a class="oc-menu-item" href="{PHP.usr.name|cot_url('users', 'm=details&u=$this')}">
				<span class="oc-menu-icon"><i class="fa-solid fa-universal-access"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.users_myProfile}</strong>
					<small>{PHP.L.users_myProfile}</small>
					
				</span>
			</a>
			
			<a class="oc-menu-item" href="{PHP|cot_url('users','m=profile')}">
				<span class="oc-menu-icon"><i class="fa-solid fa-sliders"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.users_profileSettings}</strong>
				</span>
			</a>
			
			<!-- IF {PHP|cot_module_active('pm')} -->
			<a class="oc-menu-item" href="{PHP|cot_url('pm')}">
				<span class="oc-menu-icon"><i class="fa-brands fa-kakao-talk"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.Private_Messages}</strong>
				</span>
			</a>
			<!-- ENDIF -->
			
			<!-- IF {PHP|cot_plugin_active('payordersmarket')} -->
			<a class="oc-menu-item"
			href="#cartRightOffcanvas"
			data-bs-toggle="offcanvas"
			data-bs-target="#cartRightOffcanvas"
			aria-controls="cartRightOffcanvas"
			title="{PHP.L.payordersmarket_header_cart_title}">
				<span class="oc-menu-icon"><i class="fa-solid fa-basket-shopping"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.payordersmarket_header_cart_title}</strong>
					<small>
						<span class="badge rounded-pill bg-danger" id="cart-counter" style="display:none;">0</span>
					</small>
				</span>
			</a>
			<!-- ENDIF -->
			
			<!-- IF {PHP|cot_module_active('pfs')} -->
			<a class="oc-menu-item" href="{PHP|cot_url('pfs')}">
				<span class="oc-menu-icon"><i class="fa-solid fa-photo-film"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.cotcp_PFS_myFiles_Title}</strong>
				</span>
			</a>
			<!-- ENDIF -->
			
			<!-- IF {PHP.out.notices} -->
			<a class="oc-menu-item oc-menu-collapse" href="#collapse-notices"
			data-bs-toggle="collapse" role="button" aria-expanded="false">
				<span class="oc-menu-icon"><i class="fa-solid fa-bell"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.cotcp_noticesLinkTitle}</strong>
				</span>
				<i class="fa fa-angle-down ms-auto"></i>
			</a>
			<div class="collapse oc-menu-sub" id="collapse-notices">
				{PHP.out.notices}
			</div>
			<!-- ENDIF -->
			
			<hr class="oc-menu-divider">
			
			<a class="oc-menu-item" href="{PHP.out.loginout_url}">
				<span class="oc-menu-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
				<span class="oc-menu-text">
					<strong>{PHP.L.Logout}</strong>
				</span>
			</a>
			
			<!-- ENDIF -->
			
		</div>
	</div>
</div>

<!-- Модальное окно-заглушка -->
<div class="modal fade" id="blank_temporary_example_BodyModalFooter" tabindex="-1" aria-labelledby="blank_temporary_exampleLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="blank_temporary_exampleLabel">{PHP.L.cotcp_blank_temporary_example_title}</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				{PHP.L.cotcp_blank_temporary_example_desc}
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{PHP.L.Close}</button>
			</div>
		</div>
	</div>
</div>


<!-- Offcanvas: корзина, счета, валюта -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartRightOffcanvas" aria-labelledby="cartRightOffcanvasLabel">
	<div class="offcanvas-header border-bottom">
		<h5 class="offcanvas-title" id="cartRightOffcanvasLabel">{PHP.L.payordersmarket_header_cart_title}</h5>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body">
		<ul class="nav flex-column">
			<li class="nav-item">
				<a class="nav-link d-flex align-items-center" href="{PHP|cot_url('plug', 'e=payordersmarket&m=cart')}" title="{PHP.L.payordersmarket_header_cart_title}">
					<i class="fa-solid fa-basket-shopping me-2"></i>
					<span>{PHP.L.payordersmarket_header_cart_title}</span>
					<span class="ms-auto">
						<span class="badge rounded-pill bg-danger" id="cart-counter-offcanvas" style="display:none;">0</span>
					</span>
				</a>
			</li>
			<!-- IF {PHP|cot_plugin_active('invoice')} AND {PHP|cot_auth('plug', 'invoice', 'W')} -->
			<li class="nav-item">
				<a class="nav-link d-flex align-items-center" href="{PHP|cot_url('plug', 'e=invoice')}" title="{PHP.L.invoice_payments_title_nav_desc}">
					<i class="fa-solid fa-money-bill-1-wave me-2"></i>
					<span>{PHP.L.invoice_payments_title_nav_desc}</span>
					<span class="ms-auto">
						<span class="badge rounded-pill bg-success">{HEADER_USER_INVOICE_COUNT}</span>
					</span>
				</a>
			</li>
			<!-- ENDIF -->
			<!-- IF {PHP|cot_plugin_active('marketcurrencyswitcher')} -->
			<li class="nav-item mt-3">
				<div><span>{PHP.L.marketcurrencyswitcher_title}</span></div>
				<div class="currency-switcher">
					<select id="currency-select" class="form-select form-select-sm">
						<option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_base_currency}" style="color: #dc3545;">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_base_currency}</option>
						<!-- IF {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01} -->
						<option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01}">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_01}</option>
						<!-- ENDIF -->
						<!-- IF {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_02} -->
						<option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_02}">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_02}</option>
						<!-- ENDIF -->
						<!-- IF {PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_03} -->
						<option value="{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_03}">{PHP.cfg.plugin.marketcurrencyswitcher.marketcurrencyswitcher_currency_03}</option>
						<!-- ENDIF -->
					</select>
				</div>
			</li>
			<!-- ENDIF -->
		</ul>
	</div>
</div>
<!-- ENDIF -->
<!-- Кнопка «наверх» -->

<button type="button"
data-bs-toggle="tooltip"
data-bs-title="back to top"
class="btn btn-outline position-fixed bottom-0 end-0 m-3"
id="btn-back-to-top"
style="z-index: 7999;"
aria-label="{PHP.L.cotcp_BackToTop}">
	<i class="fa-solid fa-square-caret-up fa-lg" aria-hidden="true"></i>
</button>
{FOOTER_RC}
<!-- Скрипты темы -->

<script>
	(function () {
		'use strict';
		
		document.addEventListener('DOMContentLoaded', function () {
			
			var collapses = document.querySelectorAll('.collapse[id]');
			
			// Есть ли на странице активный nav-link вообще
			var anyActive = document.querySelector('.nav-link.active') !== null;
			
			collapses.forEach(function (el) {
				var id = el.id;
				if (!id) return;
				
				var hasActive = el.querySelector('.active') !== null;
				var storageKey = 'cotcp-collapse-' + id;
				
				// 1. Если внутри есть активный элемент — раскрываем и запоминаем
				if (hasActive) {
					el.classList.add('show');
					localStorage.setItem(storageKey, '1');
					return;
				}
				
				// 2. Активный элемент есть, но он не внутри этого collapse —
				//    значит пользователь ушёл на другую страницу, закрываем
				if (anyActive) {
					el.classList.remove('show');
					localStorage.setItem(storageKey, '0');
					return;
				}
				
				// 3. Активного элемента на странице нет — восстанавливаем
				//    последнее состояние пользователя
				var saved = localStorage.getItem(storageKey);
				if (saved === '1') {
					el.classList.add('show');
				}
				
				// 4. Запоминаем ручные действия пользователя
				el.addEventListener('shown.bs.collapse', function () {
					localStorage.setItem(storageKey, '1');
				});
				el.addEventListener('hidden.bs.collapse', function () {
					localStorage.setItem(storageKey, '0');
				});
			});
		});
	})();
</script>
<script>
	// Кнопка «наверх»
	var backToTopButton = document.getElementById("btn-back-to-top");
	if (backToTopButton) {
		backToTopButton.addEventListener("click", function () {
			window.scrollTo({ top: 0, behavior: "smooth" });
		});
	}
</script>
<script>
	Fancybox.bind('[data-fancybox="video"]', {
		Toolbar: {
			display: ["close"]
		},
		iframe: {
			preload: false
		}
	});
</script>

</body>
</html>
<!-- END: FOOTER -->