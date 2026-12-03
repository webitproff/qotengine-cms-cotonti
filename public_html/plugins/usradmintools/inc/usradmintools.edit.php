<?php
/* ====================
 * usradmintools.edit.php - Редактирование пользователя в админке
 * ==================== */

/**
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// -----------------------------------------------------------------------------
// Секция 1: Инициализация и проверка прав
// -----------------------------------------------------------------------------

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'usradmintools');
cot_block($usr['auth_read']);

$id = (int) cot_import('id', 'G', 'INT');

// Подключаем необходимые файлы
require_once cot_incfile('users', 'module');
require_once cot_incfile('pm', 'module');
require_once cot_langfile('users', 'module');       // для $L['Yes'], $L['No'] и т.д.
require_once cot_langfile('usradmintools', 'plug');
require_once cot_incfile('usradmintools', 'plug');
require_once cot_incfile('usradmintools', 'plug', 'resources');

if (cot_plugin_active('paypro')) {
    require_once cot_incfile('paypro', 'plug');
}

// -----------------------------------------------------------------------------
// Секция 2: Получение данных пользователя и проверка существования
// -----------------------------------------------------------------------------

$sql = $db->query("SELECT * FROM $db_users WHERE user_id = $id LIMIT 1");
if ($sql->rowCount() == 0) {
    cot_die_message(404);
}
$urr = $sql->fetch();

// Проверка, является ли редактируемый пользователь суперадмином
$sql1 = $db->query("SELECT gru_groupid FROM $db_groups_users WHERE gru_userid = $id AND gru_groupid = " . COT_GROUP_SUPERADMINS);
$sys['edited_istopadmin'] = ($sql1->rowCount() > 0);
$sys['user_istopadmin'] = cot_auth('admin', 'a', 'A');
$sys['protecttopadmin'] = $sys['edited_istopadmin'] && !$sys['user_istopadmin'];

// -----------------------------------------------------------------------------
// Секция 3: Обработка сохранения формы (update)
// -----------------------------------------------------------------------------

$update = cot_import('update', 'G', 'TXT', 8);
if ($update === 'true') {
    cot_check_xg();

    $userdelete = cot_import('um_edit_userdelete', 'P', 'BOL');

    // Удаление пользователя
    if ($userdelete && $id != 1) {
        $name = $urr['user_name'];

        $db->delete($db_users, "user_id = $id");
        $db->delete($db_groups_users, "gru_userid = $id");

        foreach (Cot::$extrafields[$db_users] as $exfld) {
            cot_extrafield_unlinkfiles($urr['user_' . $exfld['field_name']], $exfld);
        }

        if (cot_module_active('pfs') && cot_import('um_edit_userdelpfs', 'P', 'BOL')) {
            require_once cot_incfile('pfs', 'module');
            cot_pfs_deleteall($id);
        }

        cot_log("Deleted user #$id", 'adm');
        cot_message(
            ($L['usradmintools_user'] ?? 'User: ') . $name . ($L['usradmintools_deleted'] ?? ' deleted.'),
            'warning'
        );
        cot_redirect(cot_url('admin', 'm=other&p=usradmintools', '', true));
    } elseif ($userdelete && $id == 1) {
        cot_error($L['usradmintools_deldenied'] ?? 'Cannot delete superadmin');
    }

    // Подготовка данных пользователя
    $euser = [];
    $euser['user_name']      = cot_import('um_edit_username', 'P', 'TXT');
    $euser['user_maingrp']   = cot_import('um_usermaingrp', 'P', 'INT');
    $euser['user_banexpire'] = cot_import('um_edit_userbanexpire', 'P', 'INT');
    $euser['user_country']   = cot_import('um_edit_usercountry', 'P', 'ALP');
    $euser['user_text']      = cot_import('um_edit_sign', 'P', 'HTM');
    $euser['user_email']     = cot_import('um_edit_useremail', 'P', 'TXT');
    $euser['user_hideemail'] = cot_import('um_edit_userhideemail', 'P', 'INT');
    $euser['user_theme']     = cot_import('um_edit_usertheme', 'P', 'TXT');
    $euser['user_lang']      = cot_import('um_edit_userlang', 'P', 'ALP');
    $euser['user_gender']    = cot_import('um_edit_usergender', 'P', 'TXT');
    $euser['user_regdate']   = (int) cot_import_date('ruserregdate');
    $euser['user_lastlog']   = (int) cot_import_date('ruserlastlog');
    $euser['user_logcount']  = cot_import('ruserlogcount', 'P', 'INT');

    if (cot_plugin_active('paypro')) {
        $euser['user_pro'] = (int) cot_import_date('ruserpaypro');
    }

    if (cot_module_active('pm')) {
        $euser['user_pmnotify'] = (int) cot_import('um_userpmnotify', 'P', 'BOL');
    }

    $birthdateTimestamp = cot_import_date('um_edit_userbirthdate', false);
    if ($birthdateTimestamp) {
        if ($birthdateTimestamp > Cot::$sys['now']) {
            cot_error('pro_invalidbirthdate', 'um_edit_userbirthdate');
        } else {
            $euser['user_birthdate'] = date('Y-m-d', $birthdateTimestamp);
        }
    } else {
        $euser['user_birthdate'] = null;
    }

    $euser['user_timezone'] = cot_import('um_edit_usertimezone', 'P', 'TXT');
    $eusernewpass = cot_import('um_edit_usernewpass', 'P', 'HTM', 32);

    // Импорт дополнительных полей
    foreach (Cot::$extrafields[$db_users] as $exfld) {
        $euser['user_' . $exfld['field_name']] = cot_import_extrafields(
            'ruser' . $exfld['field_name'],
            $exfld,
            'P',
            $urr['user_' . $exfld['field_name']]
        );
    }

    $eusergroupsms = cot_import('um_usergroupsms', 'P', 'ARR');

    // Валидация
    if (mb_strlen($euser['user_name']) < 2 || mb_strpos($euser['user_name'], ',') !== false || mb_strpos($euser['user_name'], "'") !== false) {
        cot_error('aut_usernametooshort', 'um_edit_username');
    }
    if ($euser['user_name'] != $urr['user_name'] && $db->query("SELECT COUNT(*) FROM $db_users WHERE user_name = ?", [$euser['user_name']])->fetchColumn() > 0) {
        cot_error('aut_usernamealreadyindb', 'um_edit_username');
    }
    if (!cot_check_email($euser['user_email'])) {
        cot_error('aut_emailtooshort', 'um_edit_useremail');
    }
    if ($euser['user_email'] != $urr['user_email'] && $db->query("SELECT COUNT(*) FROM $db_users WHERE user_email = ?", [$euser['user_email']])->fetchColumn() > 0) {
        cot_error('aut_emailalreadyindb', 'um_edit_useremail');
    }
    if (!empty($eusernewpass) && mb_strlen($eusernewpass) < 4) {
        cot_error('aut_passwordtooshort', 'um_edit_usernewpass');
    }

    if (!cot_error_found()) {
        // Обновление пароля, если задан
        if (!empty($eusernewpass)) {
            $euser['user_passsalt'] = cot_unique(16);
            $euser['user_passfunc'] = empty(Cot::$cfg['hashfunc']) ? 'sha256' : Cot::$cfg['hashfunc'];
            $euser['user_password'] = cot_hash($eusernewpass, $euser['user_passsalt'], $euser['user_passfunc']);
        }

        $euser['user_name'] = $euser['user_name'] ?: $urr['user_name'];

        // Обновление имени в связанных таблицах
        if ($euser['user_name'] != $urr['user_name']) {
            $newname = $euser['user_name'];
            $oldname = $urr['user_name'];
            if (cot_module_active('forums')) {
                require_once cot_incfile('forums', 'module');
                $db->update($db_forum_topics, ['ft_lastpostername' => $newname], 'ft_lastpostername = ?', [$oldname]);
                $db->update($db_forum_topics, ['ft_firstpostername' => $newname], 'ft_firstpostername = ?', [$oldname]);
                $db->update($db_forum_posts, ['fp_postername' => $newname], 'fp_postername = ?', [$oldname]);
                $db->update($db_forum_stats, ['fs_lt_postername' => $newname], 'fs_lt_postername = ?', [$oldname]);
            }
            if (cot_module_active('page')) {
                require_once cot_incfile('page', 'module');
                $db->update($db_pages, ['page_author' => $newname], 'page_author = ?', [$oldname]);
            }
            if (cot_plugin_active('comments')) {
                require_once cot_incfile('comments', 'plug');
                $db->update($db_com, ['com_author' => $newname], 'com_author = ?', [$oldname]);
            }
            if (cot_module_active('pm')) {
                require_once cot_incfile('pm', 'module');
                $db->update($db_pm, ['pm_fromuser' => $newname], 'pm_fromuser = ?', [$oldname]);
            }
            if (cot_plugin_active('whosonline')) {
                $db->update($db_online, ['online_name' => $newname], 'online_name = ?', [$oldname]);
            }
        }

        $euser['user_auth'] = '';
        $db->update($db_users, $euser, 'user_id = ' . $id);
        cot_extrafield_movefiles();

        // Защита от понижения суперадмина
        $euser['user_maingrp'] = ($euser['user_maingrp'] < COT_GROUP_MEMBERS && $id == 1) ? COT_GROUP_SUPERADMINS : $euser['user_maingrp'];

        if (empty($eusergroupsms[$euser['user_maingrp']])) {
            $eusergroupsms[$euser['user_maingrp']] = 1;
        }
        $db->update($db_users, ['user_maingrp' => $euser['user_maingrp']], 'user_id = ' . $id);

        // Обновление групп пользователя
        foreach ($cot_groups as $k => $i) {
            if (isset($eusergroupsms[$k])) {
                $exists = $db->query("SELECT gru_userid FROM $db_groups_users WHERE gru_userid = $id AND gru_groupid = $k")->rowCount();
                if ($exists == 0 && !($id == 1 && in_array($k, [COT_GROUP_BANNED, COT_GROUP_INACTIVE]))) {
                    $db->insert($db_groups_users, ['gru_userid' => (int) $id, 'gru_groupid' => (int) $k]);
                }
            } else {
                $db->delete($db_groups_users, "gru_userid = $id AND gru_groupid = $k");
            }
        }

        // Уведомление при активации пользователя
        if ($euser['user_maingrp'] == COT_GROUP_MEMBERS && $urr['user_maingrp'] == COT_GROUP_INACTIVE) {
            $rsubject = $L['useed_accountactivated'];
            $rbody = $L['Hi'] . " " . $urr['user_name'] . ",\n\n";
            $rbody .= $L['useed_email'];
            $rbody .= $L['auth_contactadmin'];
            cot_mail($urr['user_email'], $rsubject, $rbody);
        }

        // Сброс кеша авторизации
        cot_auth_clear($id);
        cot_log("Edited user #$id", 'adm');
        cot_message($L['usradmintools_success_updprof'] ?? 'Profile updated', 'ok');

        cot_redirect(cot_url('admin', 'm=other&p=usradmintools&a=edit&id=' . $id, '', true));
    } else {
        cot_redirect(cot_url('admin', 'm=other&p=usradmintools&a=edit&id=' . $id, '', true));
    }
}

// Создаём новый экземпляр класса XTemplate — это шаблонизатор, используемый в Cotonti для отделения
// HTML-вёрстки от PHP-логики. В конструктор передаётся путь к файлу шаблона, полученный через функцию
// cot_tplfile(). Функция cot_tplfile('usradmintools.edit', 'plug') возвращает полный путь к файлу
// шаблона плагина с именем 'usradmintools.edit.tpl', который находится в директории темы оформления
// (если переопределён) или в стандартной папке плагина. Этот объект будет использоваться для присвоения
// переменных шаблона и последующего вывода готовой HTML-страницы.
$t = new XTemplate(cot_tplfile('usradmintools.edit', 'plug'));

// Проверяем наличие специального GET-параметра 'created' в URL, чтобы определить, был ли выполнен
// переход на эту страницу сразу после успешного создания нового пользователя. Функция cot_import()
// является безопасной обёрткой для получения значений из суперглобальных массивов ($_GET, $_POST и т.д.)
// с автоматической очисткой и валидацией данных. Первый аргумент 'created' — имя параметра.
// Второй аргумент 'G' указывает, что значение нужно брать из массива $_GET.
// Третий аргумент 'INT' задаёт тип фильтрации: значение будет приведено к целому числу (integer).
// Если параметр отсутствует или не является числом, функция вернёт null или 0.
// Оператор строгого сравнения === проверяет, что полученное значение в точности равно целому числу 1.
// Это гарантирует, что сообщение о создании будет показано только при намеренной передаче флага created=1
// из скрипта создания пользователя, и исключает случайное срабатывание.
if (cot_import('created', 'G', 'INT') === 1) {

    // Если условие истинно (т.е. URL содержал &created=1), присваиваем шаблонизатору переменную
    // с именем 'CREATED_MESSAGE'. Метод assign() делает переменную доступной внутри файла шаблона .tpl,
    // где она может быть выведена с помощью конструкции типа {CREATED_MESSAGE}.
    // В качестве значения берётся языковая строка из массива $L с ключом 'usradmintools_create_done'.
    // Эта строка содержит основной текст сообщения, например "Пользователь создан".
    // Массив $L заполняется при загрузке языкового файла плагина через cot_langfile().
    // -----------------------------------------------------------------------
    // ИСПРАВЛЕНИЕ: теперь подставляем логин пользователя в сообщение
    // $urr['user_name'] уже содержит имя созданного пользователя, т.к. запрос выполнен выше
    $createdMessage = sprintf($L['usradmintools_create_done'], htmlspecialchars($urr['user_name']));
    $t->assign('CREATED_MESSAGE', $createdMessage);
    // -----------------------------------------------------------------------

    // Аналогично присваиваем переменную 'CREATED_MESSAGE_NOTE', которая содержит дополнительный
    // поясняющий текст, например "Отредактируйте поля и сохраните". Эта строка берётся из языкового
    // массива $L по ключу 'usradmintools_create_done_note'. В шаблоне эта переменная может
    // использоваться для вывода более детальной инструкции под основным сообщением.
    $t->assign('CREATED_MESSAGE_NOTE', $L['usradmintools_create_done_note']);

    // Присваиваем переменную 'CREATED_MESSAGE_TYPE' со значением 'success'. Она определяет тип
    // сообщения и обычно используется в шаблоне для назначения CSS-классов всплывающих уведомлений.
    // Например, значение 'success' может быть подставлено в класс alert-{CREATED_MESSAGE_TYPE},
    // что в итоге даст alert-success и отобразит зелёное уведомление об успешной операции.
    $t->assign('CREATED_MESSAGE_TYPE', 'success');

} // Конец условия проверки GET-параметра 'created'.

// Вызов системной функции Cotonti, предназначенной для отображения всех накопленных в текущей сессии
// сообщений (ошибок, предупреждений, уведомлений об успехе) внутри указанного шаблона.
// Функция принимает один аргумент — объект шаблонизатора XTemplate (в данном случае $t).
// В Cotonti все сообщения, добавленные через функцию cot_message(), хранятся в специальном массиве внутри сессии пользователя. При вызове cot_display_messages() система извлекает этот массив и очищает его, чтобы сообщения не выводились повторно при следующих загрузках страницы.
// Вывод сообщений об ошибках и успехе ПОСЛЕ обработки, но ДО построения формы
cot_display_messages($t);
// -----------------------------------------------------------------------------
// Секция 4: Построение формы редактирования
// -----------------------------------------------------------------------------



// Определяем защищённые поля и класс редактора
$protected = !$usr['isadmin'] ? ['disabled' => 'disabled'] : [];
$editor_class = Cot::$cfg['users']['usertextimg'] ? 'minieditor' : '';

$delete_pfs = cot_module_active('pfs') ? cot_checkbox(false, 'um_edit_userdelpfs', $L['PFS']) : '';

// Генерация тегов пользователя
$t->assign(cot_generate_usertags($urr['user_id'], 'UM_EDIT_', '', true), htmlspecialchars($urr['user_name']));

// Назначение основных переменных шаблона
$t->assign([
    'UM_EDIT_TITLE'           => $L['usradmintools_title'] ?? $L['title'] ?? 'Edit User',
    'UM_EDIT_EDITLINK'        => cot_url('admin', 'm=other&p=usradmintools&a=edit&id=' . $urr['user_id']),
    'UM_EDIT_SUBTITLE'        => $L['useed_subtitle'] ?? 'Editing user',
    'UM_EDIT_SEND'            => cot_url('admin', 'm=other&p=usradmintools&a=edit&update=true&' . cot_xg() . '&id=' . $urr['user_id']),
    'UM_EDIT_ID'              => $urr['user_id'],
    'UM_EDIT_NAME'            => cot_inputbox('text', 'um_edit_username', $urr['user_name'], ['size' => 32, 'maxlength' => 100] + $protected),
    'UM_EDIT_THEME'           => cot_selectbox_theme($urr['user_theme'], $urr['user_scheme'], 'rusertheme'),
    'UM_EDIT_LANG'            => cot_selectbox_lang($urr['user_lang'], 'ruserlang'),
    'UM_EDIT_NEWPASS'         => cot_inputbox('password', 'um_edit_usernewpass', '', ['size' => 12, 'maxlength' => 32, 'autocomplete' => 'off'] + $protected),
    'UM_EDIT_MAINGRP'         => cot_build_group($urr['user_maingrp']),
    'UM_EDIT_GROUPS'          => cot_build_um1_groupsms($urr['user_id'], $usr['isadmin'], $urr['user_maingrp']),
    'UM_EDIT_COUNTRY'         => cot_selectbox_countries($urr['user_country'], 'um_edit_usercountry'),
    'UM_EDIT_EMAIL'           => cot_inputbox('text', 'um_edit_useremail', $urr['user_email'], ['size' => 32, 'maxlength' => 64]),
    'UM_EDIT_HIDEEMAIL'       => cot_radiobox($urr['user_hideemail'], 'um_edit_userhideemail', [1, 0], [$L['Yes'], $L['No']]),
    'UM_EDIT_TEXT'            => cot_textarea('um_edit_sign', $urr['user_text'], 10, 56, ['class' => $editor_class]),
    'UM_EDIT_GENDER'          => cot_selectbox_gender($urr['user_gender'], 'um_edit_usergender'),
    'UM_EDIT_BIRTHDATE'       => cot_selectbox_date(cot_date2stamp($urr['user_birthdate']), 'short', 'um_edit_userbirthdate', date('Y', Cot::$sys['now']), date('Y', Cot::$sys['now']) - 100, false),
    'UM_EDIT_TIMEZONE'        => cot_selectbox_timezone($urr['user_timezone'], 'um_edit_usertimezone'),
    'UM_EDIT_REGDATE'         => cot_selectbox_date($urr['user_regdate'], 'long', 'ruserregdate'),
    'UM_EDIT_REGDATE_STAMP'   => $urr['user_regdate'],
    'UM_EDIT_LASTLOG'         => cot_selectbox_date($urr['user_lastlog'], 'long', 'ruserlastlog'),
    'UM_EDIT_LASTLOG_STAMP'   => $urr['user_lastlog'],
    'UM_EDIT_LOGCOUNT'        => cot_inputbox('text', 'ruserlogcount', $urr['user_logcount'], ['maxlength' => '8']),
    'UM_EDIT_LASTIP'          => cot_build_ipsearch($urr['user_lastip']),
    'UM_EDIT_DELETE'          => ($sys['user_istopadmin']) ? cot_radiobox(0, 'um_edit_userdelete', [1, 0], [$L['Yes'], $L['No']]) . $delete_pfs : $L['na'],
    'UM_EDIT_GOBACK'          => cot_url('admin', 'm=other&p=usradmintools'),
    'UM_EDIT_GOBACK_TEXT'     => $L['usradmintools_go_back'] ?? $L['GoBack'] ?? 'Go back',
    'UM_EDIT_ACCESS'          => cot_url('admin', 'm=other&p=usradmintools&a=access&id=' . $urr['user_id']),
    'UM_EDIT_ACCESS_TEXT'     => $L['usradmintools_accesstilltime_text'] ?? $L['accesstilltime_text'] ?? 'Edit temporary access',
]);

// Дополнительные поля
/* foreach (Cot::$extrafields[$db_users] as $exfld) {
    $tag = strtoupper($exfld['field_name']);
    $t->assign([
        'UM_EDIT_' . $tag => cot_build_extrafields('ruser' . $exfld['field_name'], $exfld, $urr['user_' . $exfld['field_name']]),
        'UM_EDIT_' . $tag . '_TITLE' => cot_extrafield_title($exfld, 'user_'),
    ]);
} */
// Дополнительные поля - ДИНАМИЧЕСКИЙ ВЫВОД
if (!empty(Cot::$extrafields[$db_users])) {
    foreach (Cot::$extrafields[$db_users] as $exfld) {
        $uname = strtoupper($exfld['field_name']);
        $exfld_val   = cot_build_extrafields('ruser' . $exfld['field_name'], $exfld, $urr['user_' . $exfld['field_name']]);
        $exfld_title = cot_extrafield_title($exfld, 'user_');
        
        $t->assign([
            'UM_EDIT_' . $uname             => $exfld_val,
            'UM_EDIT_' . $uname . '_TITLE'  => $exfld_title,
            'UM_EDIT_EXTRAFLD'              => $exfld_val,
            'UM_EDIT_EXTRAFLD_TITLE'        => $exfld_title,
        ]);
        $t->parse('MAIN.EXTRAFLD');
    }
}
// Модуль PM
if (cot_module_active('pm')) {
    $t->assign('UM_EDIT_PMNOTIFY', cot_radiobox($urr['user_pmnotify'], 'um_userpmnotify', [1, 0], [$L['Yes'], $L['No']]));
}

// Плагин verification
if (cot_plugin_active('verification')) {
    $t->assign('USER_EDIT_VRF_STATUS', cot_radiobox($urr['user_verification_status'] ?? 0, 'ruserverification_status', [1, 0], [$L['Yes'], $L['No']]));
}

// Плагин paypro
if (cot_plugin_active('paypro')) {
    $t->assign('UM_EDIT_PAYPRO', cot_selectbox_date($urr['user_pro'] ?? 0, 'long', 'ruserpaypro'));
}

// Вывод шаблона
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');