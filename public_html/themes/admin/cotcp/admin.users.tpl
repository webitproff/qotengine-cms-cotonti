<!-- 
	* CotCP Admin Theme for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
	*
	* Filename: _ _ _ _ _ _ _ _ _ _ _ _ _ _ admin.users.tpl
	* Base path to the file: _ _ _ _ _ themes/admin/{admintheme}/admin.users.tpl
	* Main business logic:_ _ _ _ _ _ _ _ _ system/admin/admin.users.php
	* Назначение:
	*   Шаблон раздела «Пользователи» админ-панели Cotonti. Управляет
	*   ГРУППАМИ пользователей (не индивидуальными аккаунтами —
	*   аккаунты редактируются в модуле users отдельно). Работает
	*   в двух верхнеуровневых режимах (BEGIN-блоки):
	*     ADMIN_USERS_DEFAULT — список всех групп + форма создания
	*                           новой группы;
	*     ADMIN_USERS_EDIT    — форма редактирования одной группы
	*                           (по параметру g).
	*
	*   ПРИМЕР https://abuyfile.com/ru/admin/users
	*   ПРИМЕР https://abuyfile.com/ru/admin/users?n=edit&g=4
	*
	* Основные параметры URL:
	*   m=users             — раздел «Пользователи»;
	*   n=add               — обработка POST-формы создания новой группы
	*                         (если POST пуст — просто показывается
	*                         список с формой добавления);
	*   n=edit&g=<id>       — форма редактирования группы с id = g;
	*   n=edit&a=update     — обработка POST-формы сохранения (g в GET);
	*   n=edit&a=delete&g=<id>&x=<token>
	*                       — удаление группы (только при g > 5,
	*                         требуется CSRF-токен x; кнопка
	*                         с подтверждением .confirmLink);
	*   g=<id>              — идентификатор группы.
	*
	* Основные теги шаблона:
	*
	*   ===== Общие (обе ветки) =====
	*     ADMIN_USERS_URL                     — URL конфигурации модуля
	*                                           users
	*                                           (m=config&n=edit&o=module&p=users);
	*     ADMIN_USERS_EXTRAFIELDS_URL         — URL extrafields таблицы users
	*                                           (m=extrafields&n=<db_users>);
	*     {PHP.L.cotcp_path_current_tpl}      — заголовок блока
	*                                           «Путь к шаблону»
	*                                           (отладочный, cotcp);
	*     {PHP|cot_debug_tpl_url()}           — абсолютный путь к tpl
	*                                           (только при наличии функции,
	*                                           в блоке debug_mode +
	*                                           PHP.usr.isadmin).
	*
	*   ===== ADMIN_USERS_DEFAULT — список групп + форма добавления =====
	*
	*   Строка группы (BEGIN: USERS_ROW):
	*     ADMIN_USERS_ROW_GRP_TITLE_URL       — URL перехода к
	*                                           редактированию группы
	*                                           (m=users&n=edit&g=…);
	*                                           в вёрстке — class="ajax";
	*     ADMIN_USERS_ROW_GRP_NAME            — имя группы
	*                                           (htmlspecialchars);
	*     ADMIN_USERS_ROW_GRP_TITLE           — заголовок группы
	*                                           (из $L['users_grp_<id>_title']
	*                                           или htmlspecialchars(grp_title));
	*     ADMIN_USERS_ROW_GRP_DESC            — описание группы
	*                                           (из $L['users_grp_<id>_desc']
	*                                           или htmlspecialchars(grp_desc));
	*     ADMIN_USERS_ROW_GRP_ID              — id группы;
	*     ADMIN_USERS_ROW_GRP_COUNT_MEMBERS   — число участников
	*                                           (из cot_groups_users, 0 если
	*                                           нет записей);
	*     ADMIN_USERS_ROW_GRP_DISABLED        — значение ИНВЕРТИРОВАНО
	*                                           относительно grp_disabled:
	*                                           $cot_yesno[!grp_disabled];
	*                                           т.е. «Yes», если группа
	*                                           включена (grp_disabled=0),
	*                                           «No», если отключена.
	*                                           В шаблоне выводится в
	*                                           колонке {PHP.L.Enabled};
	*     ADMIN_USERS_ROW_GRP_SKIPRIGHTS      — значение grp_skiprights
	*                                           (0/1, как есть).
	*                                           В шаблоне — флаг для
	*                                           IF: если 1, кнопка
	*                                           «Права» не выводится;
	*     ADMIN_USERS_ROW_GRP_RIGHTS_URL      — URL прав группы
	*                                           (m=rights&g=…);
	*     ADMIN_USERS_ROW_GRP_JUMPTO_URL      — публичный URL страницы
	*                                           группы (users?g=…);
	*     Иконка в строке — статическая:
	*       {PHP.R.admin_icon_usergroup0}     — для отключённой группы,
	*       {PHP.R.admin_icon_usergroup1}     — для включённой,
	*       выбор по {PHP.row.grp_disabled}   — значение поля текущей
	*                                          строки выборки (доступно
	*                                          в глобальном $row в момент
	*                                          $t->parse('…USERS_ROW')).
	*
	*   Форма создания новой группы (POST, action=ADMIN_USERS_FORM_URL):
	*     ADMIN_USERS_FORM_URL                — action формы
	*                                           (m=users&n=add);
	*     ADMIN_USERS_NGRP_NAME               — input имени новой группы
	*                                           (name="rname", size=40,
	*                                           maxlength=64);
	*     ADMIN_USERS_NGRP_TITLE              — input заголовка
	*                                           (name="rtitle", size=40,
	*                                           maxlength=64);
	*     ADMIN_USERS_NGRP_DESC               — input описания
	*                                           (name="rdesc", size=40,
	*                                           maxlength=64);
	*     ADMIN_USERS_NGRP_ICON               — input иконки
	*                                           (name="ricon", size=40,
	*                                           maxlength=128);
	*     ADMIN_USERS_NGRP_ALIAS              — input алиаса
	*                                           (name="ralias", size=40,
	*                                           maxlength=24);
	*     ADMIN_USERS_NGRP_DISABLED           — radiobox «Отключена»,
	*                                           name="rdisabled", по
	*                                           умолчанию 0;
	*     ADMIN_USERS_NGRP_MAINTENANCE        — radiobox «Доступ в
	*                                           режиме обслуживания»,
	*                                           name="rmtmode", по
	*                                           умолчанию 0;
	*     ADMIN_USERS_NGRP_SKIPRIGHTS         — radiobox «Пропускать
	*                                           права», name="rskiprights",
	*                                           по умолчанию 0;
	*     ADMIN_USERS_NGRP_RLEVEL             — selectbox «Уровень»,
	*                                           name="rlevel", 0..99,
	*                                           по умолчанию 50
	*                                           (соответствует уровню
	*                                           COT_GROUP_MEMBERS = 4);
	*     ADMIN_USERS_FORM_SELECTBOX_GROUPS   — selectbox группы-донора
	*                                           прав, name="rcopyrightsfrom",
	*                                           по умолчанию 4 (Участники),
	*                                           группа 5 (Администраторы)
	*                                           исключена из выбора
	*                                           (cot_selectbox_groups(4,
	*                                           'rcopyrightsfrom', ['5'])).
	*
	*   ===== ADMIN_USERS_EDIT — редактирование одной группы =====
	*   Форма открывается по n=edit&g=<id>. При g ≤ 5 (системные группы
	*   1–5) поле «Отключена» выводится статически как $L['No']
	*   (редактировать нельзя); кнопка «Удалить» при g ≤ 5 не
	*   выводится (в шаблоне IF {PHP.g} > 5).
	*
	*     ADMIN_USERS_EDITFORM_URL            — action формы
	*                                           (m=users&n=edit&a=update&g=…);
	*     ADMIN_USERS_EDITFORM_GRP_NAME       — input имени группы
	*                                           (name="rname");
	*     ADMIN_USERS_EDITFORM_GRP_TITLE      — input заголовка
	*                                           (name="rtitle");
	*     ADMIN_USERS_EDITFORM_GRP_DESC       — input описания
	*                                           (name="rdesc");
	*     ADMIN_USERS_EDITFORM_GRP_ICON       — input иконки
	*                                           (name="ricon");
	*     ADMIN_USERS_EDITFORM_GRP_ALIAS      — input алиаса
	*                                           (name="ralias");
	*     ADMIN_USERS_EDITFORM_GRP_DISABLED   — либо строка $L['No']
	*                                           (при g ≤ 5), либо
	*                                           radiobox (name="rdisabled")
	*                                           при g > 5;
	*     ADMIN_USERS_EDITFORM_GRP_MAINTENANCE
	*                                         — radiobox «Доступ в режиме
	*                                           обслуживания» (name="rmtmode");
	*     ADMIN_USERS_EDITFORM_GRP_SKIPRIGHTS — radiobox «Пропускать
	*                                           права» (name="rskiprights");
	*     ADMIN_USERS_EDITFORM_GRP_RLEVEL     — selectbox «Уровень»
	*                                           (name="rlevel", 0..99);
	*     ADMIN_USERS_EDITFORM_GRP_MEMBERSCOUNT
	*                                         — число участников в группе;
	*     ADMIN_USERS_EDITFORM_GRP_MEMBERSCOUNT_URL
	*                                         — URL публичного списка
	*                                           группы (users?g=…);
	*     ADMIN_USERS_EDITFORM_SKIPRIGHTS     — значение grp_skiprights
	*                                           (0/1, как есть).
	*                                           В шаблоне — флаг для IF:
	*                                           при 1 кнопка «Права»
	*                                           не выводится;
	*     ADMIN_USERS_EDITFORM_RIGHT_URL      — URL прав группы
	*                                           (m=rights&g=…);
	*     ADMIN_USERS_EDITFORM_DEL_URL        — URL удаления без
	*                                           подтверждения (assign есть;
	*                                           в вёрстке cotcp НЕ
	*                                           используется);
	*     ADMIN_USERS_EDITFORM_DEL_CONFIRM_URL
	*                                         — URL удаления с
	*                                           подтверждением
	*                                           (cot_confirm_url), используется
	*                                           в шаблоне (кнопка .confirmLink).
	*
	*   Ассigned, но в стандартной вёрстке cotcp не используются
	*   (могут использоваться плагинами через хуки admin.users.edit.tags):
	*     ADMIN_USERS_GRP_NAME                — htmlspecialchars(grp_name);
	*     ADMIN_USERS_GRP_TITLE               — htmlspecialchars(grp_title);
	*
	*   ===== Теги, используемые в шаблоне, но НЕ присваиваемые
	*          в system/admin/admin.users.php =====
	*   Устанавливаются внешним кодом (плагином/хуком). В исходнике
	*   admin.users.php их assign отсутствует:
	*
	*     {PHP.pfs_is_active}                 — флаг, используется для
	*                                           IF-обёртки вокруг полей
	*                                           PFS (см. ниже). Источник —
	*                                           внешний код, не
	*                                           admin.users.php;
	*     ADMIN_USERS_NGRP_PFS_MAXFILE        — поле «Макс. размер одного
	*                                           файла» в форме создания;
	*                                           assign в admin.users.php
	*                                           отсутствует;
	*     ADMIN_USERS_NGRP_PFS_MAXTOTAL       — поле «Макс. размер всех
	*                                           файлов PFS» в форме
	*                                           создания; assign отсутствует;
	*     ADMIN_USERS_EDITFORM_GRP_PFS_MAXFILE
	*                                         — то же для формы
	*                                           редактирования; assign
	*                                           отсутствует;
	*     ADMIN_USERS_EDITFORM_GRP_PFS_MAXTOTAL
	*                                         — то же; assign отсутствует;
	*     {PHP.hidden_groups}                 — флаг, IF-обёртка поля
	*                                           «Скрытая»;
	*     ADMIN_USERS_NGRP_HIDDEN             — поле «Скрытая» в форме
	*                                           создания; assign отсутствует;
	*     ADMIN_USERS_EDITFORM_GRP_HIDDEN     — то же в форме
	*                                           редактирования; assign
	*                                           отсутствует.
	*
	*   ===== Вёрстка и поведение =====
	*     • Обе формы (addlevel и editlevel) отправляются с class="ajax"
	*       — Cotonti обрабатывает POST без полной перезагрузки
	*       (подменяет содержимое #ajaxBlock).
	*     • Кнопка «Удалить» в EDIT использует class="confirmLink" и
	*       href={ADMIN_USERS_EDITFORM_DEL_CONFIRM_URL} — подтверждение
	*       через cot_confirm_url (стандартный механизм ядра).
	*     • Кнопка «Права» в обеих ветках скрыта, если у группы
	*       grp_skiprights = 1 (в шаблоне — через IF по тегу
	*       ADMIN_USERS_ROW_GRP_SKIPRIGHTS /
	*       ADMIN_USERS_EDITFORM_SKIPRIGHTS).
	*     • Кнопка «Права» доступна всегда для g > 5; для системных
	*       групп 1–5 в EDIT — то же, но с учётом skiprights.
	*     • В строке USERS_ROW иконка группы (usergroup0/usergroup1)
	*       выбирается по {PHP.row.grp_disabled} — полю текущей
	*       строки выборки (глобальная $row в момент парсинга блока
	*       в admin.users.php).
	*
	* ПРАВИЛА И ОГРАНИЧЕНИЯ (по коду admin.users.php):
	*   • Обязательные поля формы создания группы — grp_name и grp_title
	*     (cot_check(empty(...)) с якорями 'rname'/'rtitle').
	*     Отсутствие — cot_error и редирект обратно.
	*   • При создании без grp_skiprights — права новой группы
	*     копируются из группы-донора
	*     (cot_auth_add_group($grp_id, $rcopyrightsfrom)).
	*     При grp_skiprights = 1 права не копируются.
	*   • При редактировании переключение «Пропускать права» с 1 → 0
	*     добавляет права из COT_GROUP_MEMBERS (согласно коду
	*     используется именно эта константа, не выбранная в форме);
	*     переключение 0 → 1 удаляет все детальные права группы
	*     (cot_auth_remove_group).
	*   • Удаление доступно только для групп с id > 5 (системные
	*     группы 1–5 защищены). Удаление чистит записи из таблиц
	*     групп и связки групп-пользователей, сбрасывает права
	*     (cot_auth_remove_group), очищает кэш групп.
	*   • Кэш cot_groups сбрасывается ($cache->db->remove) после
	*     добавления, изменения и удаления группы.
	*   • Доступ к разделу: cot_auth('users','a','R'); для суперадминов
	*     (CO::GROUP_SUPERADMINS = 5) права принудительно повышаются
	*     до isadmin = true.
	*
	* Хуки (в system/admin/admin.users.php):
	*   admin.users.first            — в начале страницы, после создания $t;
	*   admin.users.add.first        — в POST-обработчике n=add, до
	*                                  cot_check;
	*   admin.users.add              — в POST-обработчике n=add, после
	*                                  $db->insert, до копирования прав;
	*   admin.users.update           — в POST-обработчике n=edit&a=update,
	*                                  до cot_check;
	*   admin.users.delete           — в обработчике n=edit&a=delete, после
	*                                  удаления записей групп;
	*   admin.users.edit.tags        — в блоке отображения формы
	*                                  редактирования, после общего assign
	*                                  (перед $t->parse('MAIN.ADMIN_USERS_EDIT'));
	*   admin.users.row.tags         — в цикле вывода строк USERS_ROW
	*                                  (Part1 : Set до цикла,
	*                                  Part2 : Include в цикле);
	*   admin.users.add.tags         — в блоке DEFAULT, после общего assign
	*                                  формы создания (перед
	*                                  $t->parse('MAIN.ADMIN_USERS_DEFAULT'));
	*   admin.users.tags             — перед финальным $t->parse('MAIN').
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
<div class="block button-toolbar py-3">
    <a title="{PHP.L.Configuration}" href="{ADMIN_USERS_URL}" class="btn btn-outline-secondary">{PHP.L.Configuration}</a>
    <a href="{ADMIN_USERS_EXTRAFIELDS_URL}" class="btn btn-outline-secondary">{PHP.L.adm_extrafields}</a>
</div>

<!-- BEGIN: ADMIN_USERS_DEFAULT -->
<div class="py-4">
	<div class="ps-3">
		<h2 class="mb-3">{PHP.L.Users}</h2>
	</div>
    <div class="wrapper">
        <div class="list-group mb-3">
            <div class="list-group-item list-group-item-dark">
                <div class="row align-items-center fw-bold">
                    <div class="col-12 col-md-4">{PHP.L.Groups}</div>
                    <div class="col-12 col-md-2 text-center">{PHP.L.Members}</div>
                    <div class="col-12 col-md-2 text-center">{PHP.L.Enabled}</div>
                    <div class="col-12 col-md-4">{PHP.L.Action}</div>
                </div>
            </div>
            <!-- BEGIN: USERS_ROW -->
            <div class="list-group-item">
                <div class="row align-items-center">
                    <div class="col-12 col-md-4 d-flex align-items-center">
                        <figure class="me-2">
                            <!-- IF {PHP.row.grp_disabled} -->
                            {PHP.R.admin_icon_usergroup0}
                            <!-- ELSE -->
                            {PHP.R.admin_icon_usergroup1}
                            <!-- ENDIF -->
                        </figure>
                        <div>
                            <a href="{ADMIN_USERS_ROW_GRP_TITLE_URL}" class="ajax" title="{PHP.L.Edit}">{ADMIN_USERS_ROW_GRP_NAME} (#{ADMIN_USERS_ROW_GRP_ID})</a>
                            <p class="mb-0">{ADMIN_USERS_ROW_GRP_DESC}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-2 text-center">{ADMIN_USERS_ROW_GRP_COUNT_MEMBERS}</div>
                    <div class="col-12 col-md-2 text-center">{ADMIN_USERS_ROW_GRP_DISABLED}</div>
                    <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                        <!-- IF !{ADMIN_USERS_ROW_GRP_SKIPRIGHTS} -->
                        <a title="{PHP.L.Rights}" href="{ADMIN_USERS_ROW_GRP_RIGHTS_URL}" class="btn btn-outline-primary btn-sm">{PHP.L.Rights}</a>
                        <!-- ENDIF -->
                        <a title="{PHP.L.Open}" href="{ADMIN_USERS_ROW_GRP_JUMPTO_URL}" class="special btn btn-outline-secondary btn-sm">{PHP.L.Open}</a>
                    </div>
                </div>
            </div>
            <!-- END: USERS_ROW -->
        </div>
    </div>
</div>

<div class="block py-4">
    <h2 class="mb-3">{PHP.L.Add}:</h2>
    <div class="wrapper">
        <form name="addlevel" id="addlevel" action="{ADMIN_USERS_FORM_URL}" method="post" class="ajax">
            <div class="list-group mb-3">
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Name}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_NAME} {PHP.L.adm_required}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Title}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_TITLE} {PHP.L.adm_required}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Description}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_DESC}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Icon}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_ICON}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Alias}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_ALIAS}</div>
                    </div>
                </div>
                <!-- IF {PHP.pfs_is_active} -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_maxsizesingle}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_PFS_MAXFILE}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_maxsizeallpfs}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_PFS_MAXTOTAL}</div>
                    </div>
                </div>
                <!-- ENDIF -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_copyrightsfrom}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_FORM_SELECTBOX_GROUPS} {PHP.L.adm_required}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_skiprights}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_SKIPRIGHTS}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-夷3">{PHP.L.Level}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_RLEVEL}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Disabled}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_DISABLED}</div>
                    </div>
                </div>
                <!-- IF {PHP.hidden_groups} -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Hidden}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_HIDDEN}</div>
                    </div>
                </div>
                <!-- ENDIF -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_rights_maintenance}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_NGRP_MAINTENANCE}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row">
                        <div class="col-12">
                            <input type="submit" class="submit btn btn-primary" value="{PHP.L.Add}" />
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- END: ADMIN_USERS_DEFAULT -->

<!-- BEGIN: ADMIN_USERS_EDIT -->
<div class="block py-4">
    <h2 class="mb-3">{PHP.L.Edit}</h2>
    <div class="wrapper">
        <form name="editlevel" id="editlevel" action="{ADMIN_USERS_EDITFORM_URL}" method="post" class="ajax">
            <div class="list-group mb-3">
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Name}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_NAME} {PHP.L.adm_required}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Title}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_TITLE} {PHP.L.adm_required}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Description}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_DESC}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Icon}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_ICON}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Alias}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_ALIAS}</div>
                    </div>
                </div>
                <!-- IF {PHP.pfs_is_active} -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_maxsizesingle}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_PFS_MAXFILE}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_maxsizeallpfs}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_PFS_MAXTOTAL}</div>
                    </div>
                </div>
                <!-- ENDIF -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Disabled}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_DISABLED}</div>
                    </div>
                </div>
                <!-- IF {PHP.hidden_groups} -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Hidden}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_HIDDEN}</div>
                    </div>
                </div>
                <!-- ENDIF -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Level}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_RLEVEL}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Members}:</div>
                        <div class="col-12 col-md-9"><a href="{ADMIN_USERS_EDITFORM_GRP_MEMBERSCOUNT_URL}">{ADMIN_USERS_EDITFORM_GRP_MEMBERSCOUNT}</a></div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_rights_maintenance}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_MAINTENANCE}</div>
                    </div>
                </div>
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.adm_skiprights}:</div>
                        <div class="col-12 col-md-9">{ADMIN_USERS_EDITFORM_GRP_SKIPRIGHTS}</div>
                    </div>
                </div>
                <!-- IF !{ADMIN_USERS_EDITFORM_SKIPRIGHTS} -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Rights}:</div>
                        <div class="col-12 col-md-9"><a href="{ADMIN_USERS_EDITFORM_RIGHT_URL}" class="btn btn-outline-primary btn-sm">{PHP.L.Rights}</a></div>
                    </div>
                </div>
                <!-- ENDIF -->
                <!-- IF {PHP.g} > 5 -->
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3">{PHP.L.Delete}:</div>
                        <div class="col-12 col-md-9"><a href="{ADMIN_USERS_EDITFORM_DEL_CONFIRM_URL}" class="confirmLink">{PHP.R.admin_icon_delete} {PHP.L.Delete}</a></div>
                    </div>
                </div>
                <!-- ENDIF -->
                <div class="list-group-item">
                    <div class="row">
                        <div class="col-12">
                            <input type="submit" class="submit btn btn-outline-success" value="{PHP.L.Update}" />
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- END: ADMIN_USERS_EDIT -->

<!-- IF {PHP.cfg.debug_mode} AND {PHP.usr.isadmin} -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->