<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.home.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.home.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.home.php
	* Назначение:
	*   Главная страница админ-панели Cotonti («Панель управления»).
	*   Показывает:
	*     • при наличии новой версии ядра — блок уведомления об
	*       обновлении (см. UPDATE ниже);
	*     • сводную таблицу параметров ядра и БД (версии Cotonti
	*       и схемы БД, строки БД, размеры данных/индексов/общий,
	*       число уникальных плагинов и число хуков);
	*     • опциональные блоки MAINPANEL и SIDEPANEL, которые
	*       наполняются расширениями через соответствующие хуки.
	*   Самостоятельных действий и форм не имеет — только
	*   информационные блоки. Ссылки на действия в другие разделы
	*   приходят из {ADMIN_HOME_MAINPANEL} и {ADMIN_HOME_SIDEPANEL},
	*   которые формируют плагины/модули через хуки.
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin
	*
	* Основные параметры URL:
	*   m отсутствует или m=home (роутер admin.main.php решает) —
	*   контроллер admin.home.php. Больше admin.home.php GET/POST
	*   не обрабатывает. Параметры m/n/a/o/p/s/d, характерные для
	*   других админ-разделов, на этой странице не используются.
	*
	* Основные теги шаблона:
	*
	*   ===== Шапка =====
	*     FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"
	*                                   — подключаемый блок предупреждений
	*                                     и сообщений (cot_display_messages($t)).
	*                                     Через него же на этой странице
	*                                     выводится cot_error('home_remove_install'),
	*                                     если install.php существует
	*                                     и datas/config.php доступен для записи
	*                                     при выключенном $cfg['debug_mode'].
	*
	*   ===== BEGIN: UPDATE — уведомление об обновлении =====
	*   Выводится только при выполнении условия в admin.home.php:
	*     $cfg['check_updates'] = true, ответ cotonti.com получен,
	*     $updateInfo['update_ver'] > $cfg['version'] по version_compare.
	*   Теги:
	*     ADMIN_HOME_UPDATE_REVISION      — строка, сформированная через
	*                                       sprintf(Cot::$L['home_update_revision'],
	*                                       текущая версия,
	*                                       htmlspecialchars(update_ver));
	*     ADMIN_HOME_UPDATE_MESSAGE       — текст обновления, обработанный
	*                                       cot_parse(); берётся из
	*                                       update_message_lng[cot_usr_lang],
	*                                       иначе update_message_lng[defaultlang],
	*                                       иначе update_message_lng['en'],
	*                                       иначе update_message (legacy).
	*   В шаблоне блок обёрнут в <div class="alert alert-info done">
	*   с подписью {PHP.L.home_update_notice}.
	*
	*   ===== Сводная таблица (всегда) =====
	*   Теги поступают из cot_generate_infotags('ADMIN_HOME_')
	*   (см. system/admin/admin.functions.php → cot_generate_infotags):
	*     ADMIN_HOME_VERSION              — $cfg['version'] (версия Cotonti);
	*     ADMIN_HOME_DB_VERSION           — upd_value из $db_updates для
	*                                       upd_param='revision'
	*                                       (htmlspecialchars);
	*     ADMIN_HOME_DB_TOTAL_ROWS        — сумма Rows по всем таблицам
	*                                       (SHOW TABLE STATUS; оценка
	*                                       MySQL/MariaDB);
	*     ADMIN_HOME_DB_DATASSIZE         — сумма Data_length / 1024,
	*                                       number_format с 1 знаком после
	*                                       точки, разделитель — пробел;
	*     ADMIN_HOME_DB_INDEXSIZE         — сумма Index_length / 1024,
	*                                       тот же формат;
	*     ADMIN_HOME_DB_TOTALSIZE         — сумма Index_length + Data_length,
	*                                       тот же формат;
	*     ADMIN_HOME_TOTALPLUGINS         — количество УНИКАЛЬНЫХ pl_code
	*                                       в $db_plugins;
	*     ADMIN_HOME_TOTALHOOKS           — COUNT(*) из $db_plugins
	*                                       (число зарегистрированных хуков).
	*   В шаблоне рядом с размерами ставится литеральный суффикс « KB»,
	*   строки подписаны ключами {PHP.L.cotcp_home_*} (из lang-файла
	*   темы cotcp).
	*
	*   ===== BEGIN: MAINPANEL — основная панель =====
	*   Выводится, если хук admin.home.mainpanel установил непустой $line.
	*   Внутри — только {ADMIN_HOME_MAINPANEL} (HTML, сформированный
	*   плагином/модулем). Пустой — блок не парсится.
	*
	*   ===== BEGIN: SIDEPANEL — боковые панели =====
	*   Выводится, если хук admin.home.sidepanel установил непустой $line.
	*   Содержимое {ADMIN_HOME_SIDEPANEL} повторяется в сетке
	*   row-cols-1 / md:2 / lg:3 — по одной карточке на каждый
	*   непустой $line, полученный в цикле хука. То есть несколько
	*   плагинов на этом хуке дадут несколько карточек.
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.home.php):
	*   • Отдельной проверки cot_auth() в admin.home.php НЕТ. Права
	*     приходят из admin.main.php (cot_auth('admin','any') →
	*     cot_block(auth_read)). То есть страница доступна любому,
	*     у кого есть право чтения админки.
	*   • Проверка обновлений (check_updates = true):
	*       — выполняется запрос к https://www.cotonti.com/index.php?r=updatecheck
	*         через file_get_contents (если allow_url_fopen = On),
	*         иначе через curl (если доступен curl_init);
	*       — User-Agent = 'Cotonti v.' . $cfg['version'];
	*       — ответ json_decode, при пустом результате $updateInfo = 'a'
	*         и cot_log('Error getting update info from cotonti.com',
	*         'adm','update','error');
	*       — результат кэшируется в $cache->db на 86400 секунд под
	*         ключом update_info (realm = COT_DEFAULT_REALM), в том
	*         числе и «неудачный» результат 'a' — чтобы не дёргать
	*         cotonti.com каждый запрос;
	*       — блок BEGIN: UPDATE парсится только если $updateInfo —
	*         массив (не 'a'), и version_compare(update_ver, version, '>')
	*         истинно. Дополнительно пишется запись в лог
	*         ('Getting update info - can get new version from cotonti.com',
	*         'adm','update','info').
	*   • Проверка install.php + datas/config.php:
	*       — выполняется только при $cfg['debug_mode'] = false;
	*       — если install.php существует И datas/config.php доступен
	*         для записи — cot_error('home_remove_install').
	*     На практике это означает «не забыть удалить install.php
	*     и закрыть конфиг на запись на живом сайте».
	*   • Хук admin.home.mainpanel / admin.home.sidepanel:
	*       — в PHP перед include переменная $line сбрасывается в '';
	*       — после include проверяется !empty($line) → assign и parse
	*         соответствующего блока. Если $line пуст — блок не парсится;
	*       — для sidepanel: каждый непустой $line создаёт отдельный
	*         <div class="card h-100"><div class="card-body">…</div></div>
	*         внутри общей сетки (см. обёртку <div class="row row-cols-…">
	*         в шаблоне). Т.е. каждый плагин на этом хуке — одна карточка.
	*   • cot_display_messages($t) вызывается ДО $t->parse('MAIN').
	*     Сообщения выводятся через {FILE …/warnings.tpl} в начале
	*     шаблона.
	*
	* Хуки (в system/admin/admin.home.php):
	*   admin.home.mainpanel         — наполняет {ADMIN_HOME_MAINPANEL}.
	*                                  Непустой $line → блок MAINPANEL
	*                                  парсится. Пустой → MAINPANEL
	*                                  в вывод не попадает;
	*   admin.home.sidepanel         — наполняет {ADMIN_HOME_SIDEPANEL}.
	*                                  Каждый непустой $line в цикле хука
	*                                  даёт отдельную карточку внутри
	*                                  общей сетки SIDEPANEL;
	*   admin.home                   — срабатывает после MAINPANEL и
	*                                  SIDEPANEL, до cot_display_messages
	*                                  и до $t->parse('MAIN'). Позволяет
	*                                  добавить/переопределить теги
	*                                  в текущем объекте $t.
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
<!-- BEGIN: UPDATE -->
<div class="alert alert-info done">
	<h4>{PHP.L.home_update_notice} </h4>
	<p>{ADMIN_HOME_UPDATE_REVISION}. {ADMIN_HOME_UPDATE_MESSAGE}</p>
</div>
<!-- END: UPDATE -->


<div class="mb-5">
	<!-- system/admin/admin.functions.php -->
	<div class="table-responsive">
		<table class="table table-sm table-border align-middle">
			<tbody class="py-3">
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_cotonti_version}</td>
					<td><code>{ADMIN_HOME_VERSION}</code></td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_db_version}</td>
					<td><code>{ADMIN_HOME_DB_VERSION}</code></td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_db_total_rows}</td>
					<td>{ADMIN_HOME_DB_TOTAL_ROWS}</td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_db_datassize}</td>
					<td>{ADMIN_HOME_DB_DATASSIZE} KB</td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_db_indexsize}</td>
					<td>{ADMIN_HOME_DB_INDEXSIZE} KB</td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_db_totalsize}</td>
					<td><strong>{ADMIN_HOME_DB_TOTALSIZE} KB</strong></td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_totalplugins}</td>
					<td>{ADMIN_HOME_TOTALPLUGINS}</td>
				</tr>
				<tr>
					<td class="text-muted">{PHP.L.cotcp_home_totalhooks}</td>
					<td>{ADMIN_HOME_TOTALHOOKS}</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
<!-- BEGIN: MAINPANEL -->
{ADMIN_HOME_MAINPANEL}
<!-- END: MAINPANEL -->
<hr/>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
	<!-- BEGIN: SIDEPANEL -->
	
    <div>
        <div class="card h-100">
            <div class="card-body rounded">
                {ADMIN_HOME_SIDEPANEL}
			</div>
		</div>
	</div>
	
	<!-- END: SIDEPANEL -->
</div>
<!-- END: MAIN -->
