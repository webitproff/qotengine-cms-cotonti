<?php
/* ====================
 * usradmintools.create.php - Создание нового пользователя (админ-панель)
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright (c) webitproff 2026
 * @license BSD
 * ==================== */

defined('COT_CODE') or die('Wrong URL');

// -----------------------------------------------------------------------------
// Получаем Права доступа
// -----------------------------------------------------------------------------
list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'usradmintools');

/*
 * Функция cot_auth('plug', 'usradmintools') проверяет права текущего пользователя на плагин 'usradmintools'. 
 * https://github.com/Cotonti/Cotonti/blob/e3238e64545a68c9e5d804e5cca9ad88c954267a/system/functions.php#L1709
 * function cot_auth($area, $option = null, $mask = 'RWA')
 * Второй (третий) параметр 'a' означает действие admin (полный доступ). 
 * Возвращает массив из трёх элементов: разрешение на чтение (read), запись (write) и флаг администратора (admin). 
 * Результат помещается в элементы массива $usr['auth_read'], $usr['auth_write'] и $usr['isadmin']. 
 * Эти переменные позже используются для проверки доступа и для блокировки полей формы (если не админ). 
 * Такой механизм встроен в ядро Cotonti и опирается на настройки групп пользователей в админке.
 */

// -----------------------------------------------------------------------------
// Устанавливаем блокировку доступа
// -----------------------------------------------------------------------------
cot_block($usr['auth_read']);
/*
 * cot_block($usr['auth_read']) – это вспомогательная функция, 
 * которая прерывает выполнение скрипта и выводит сообщение "Access denied",
 * если переданное значение ложно (false). 
 * Здесь передаётся $usr['auth_read'], то есть если пользователь не имеет права на чтение плагина (например, недостаточный уровень доступа), 
 * то скрипт сразу завершится с ошибкой доступа. 
 * Это обеспечивает безопасность: никто, кроме авторизованных администраторов 
 * или пользователей с нужными правами, не сможет даже открыть страницу создания пользователя.
 */


// -----------------------------------------------------------------------------
// Подключение необходимых файлов ядра, модулей и плагина
// -----------------------------------------------------------------------------

// файл функций /modules/users/inc/users.functions.php
require_once cot_incfile('users', 'module');

// языковые строки /modules/users/lang/users.XX.lang.php
require_once cot_langfile('users', 'module'); 

// языковые строки
require_once cot_langfile('usradmintools', 'plug');               

// файл функций /plugins/usradmintools/inc/usradmintools.functions.php
require_once cot_incfile('usradmintools', 'plug');   

// строки ресурсов с html, js и т.д. /plugins/usradmintools/inc/usradmintools.resources.php
require_once cot_incfile('usradmintools', 'plug', 'resources');   

// -----------------------------------------------------------------------------
//  Создаём объект шаблона "тело страницы создания пользователя" для шаблонизатора XTemplate для нашего плагина 
// -----------------------------------------------------------------------------
/*
 * Функция function cot_tplfile($base, $type = 'module', $admin = null)
 * возвращает путь к файлу шаблона плагина usradmintools.create.tpl (лежит в /plugins/usradmintools/tpl/). 
 * XTemplate – это легковесный шаблонизатор Cotonti, который позволяет разделить PHP-логику и HTML-представление. 
 * Он работает с блоками BEGIN/END и тегами вида {TAG}. Весь вывод будет формироваться через этот объект.
 */
// присваиваем шаблону имя части и/или локации расширения
$tpl_ExtCode          = 'usradmintools';       // код плагина
$tpl_PartExt          = 'create';              // область редактирования
$tpl_PartExtSecond    = false;                // что именно если есть иначе false
$tpl_PartCostumTpl    = false;                 // true, false, $template подставляем свой шаблон, если он есть и если нужно

// Загружаем шаблон 
$extTplFile = cot_tplfile(
		[
		$tpl_ExtCode, 
		$tpl_PartExt, 
		$tpl_PartExtSecond,
		$tpl_PartCostumTpl
		], 
		'plug', 
		true
	);
$t = new XTemplate($extTplFile);
	

// -----------------------------------------------------------------------------
// Обработка POST-запроса (создание пользователя)
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (cot_import('x', 'P', 'ALP') != Cot::$sys['xk']) cot_die_message(950, true);

    // Импорт данных
    $umuser = [];
    $umuser['user_name']     = cot_import('um_username', 'P', 'TXT', 100, true);
    $umuser['user_email']    = cot_import('um_useremail', 'P', 'TXT', 64, true);
    $rpassword1              = cot_import('um_password1', 'P', 'HTM', 32);
    $rpassword2              = cot_import('um_password2', 'P', 'HTM', 32);
    $umuser['user_country']  = cot_import('um_country', 'P', 'ALP', 2);
    $umuser['user_timezone'] = cot_import('um_timezone', 'P', 'TXT');
    $umuser['user_text']     = cot_import('um_sign', 'P', 'HTM');
    $umuser['user_maingrp']  = (int) cot_import('um_usermaingrp', 'P', 'INT');
    $umuser['user_logcount'] = (int) cot_import('um_userlogcount', 'P', 'INT');
    $umuser['user_gender']   = 'U'; // U = Unknown
    // Дополнительные поля
    if (!empty(Cot::$extrafields[$db_users])) {
        foreach (Cot::$extrafields[$db_users] as $exfld) {
            $umuser['user_' . $exfld['field_name']] = cot_import_extrafields($exfld['field_name'], $exfld, 'P');
        }
    }

    $umuser['user_email'] = mb_strtolower($umuser['user_email']);
    $umuser['user_text']  = $umuser['user_text'] ?? '';
    $umuser['user_regdate'] = Cot::$sys['now'];
    $umuser['user_lastlog'] = 0;

    // Проверка уникальности
    $user_exists  = $db->query("SELECT user_id FROM $db_users WHERE user_name = ?", [$umuser['user_name']])->fetchColumn();
    $email_exists = $db->query("SELECT user_id FROM $db_users WHERE user_email = ?", [$umuser['user_email']])->fetchColumn();

    // Валидация
    if (preg_match('/[<>#\'"\/\\\\]/', $umuser['user_name'])) cot_error('aut_invalidloginchars', 'um_username');
    if (mb_strlen($umuser['user_name']) < 2) cot_error('aut_usernametooshort', 'um_username');
    if (mb_strlen($rpassword1) < 4) cot_error('aut_passwordtooshort', 'um_password1');
    if (!cot_check_email($umuser['user_email'])) cot_error('aut_emailtooshort', 'um_useremail');
    if ($user_exists) cot_error('aut_usernamealreadyindb', 'um_username');
    if ($email_exists && !Cot::$cfg['useremailduplicate']) cot_error('aut_emailalreadyindb', 'um_useremail');
    if ($rpassword1 !== $rpassword2) cot_error('aut_passwordmismatch', 'um_password2');

    if (!cot_error_found()) {
        // Хеширование пароля
        $umuser['user_passsalt'] = cot_unique(16);
        $umuser['user_passfunc'] = empty(Cot::$cfg['hashfunc']) ? 'sha256' : Cot::$cfg['hashfunc'];
        $umuser['user_password'] = cot_hash($rpassword1, $umuser['user_passsalt'], $umuser['user_passfunc']);

        // Создание пользователя через API
        $userid = cot_add_user($umuser, $umuser['user_email'], $umuser['user_name'], $rpassword1, $umuser['user_maingrp'], false);
        if ($userid) {
            // Обновляем остальные поля (cot_add_user сохраняет не все)
            unset($umuser['user_password'], $umuser['user_passsalt'], $umuser['user_passfunc']);
            $db->update($db_users, $umuser, "user_id = $userid");
            cot_extrafield_movefiles();

// -----------------------------------------------------------------------------
// Формируем строку URL для перенаправления на страницу редактирования только что созданного пользователя.
// -----------------------------------------------------------------------------

// Используем прямой вызов файла admin.php с GET-параметрами, минуя функцию cot_url(),
// чтобы избежать автоматического преобразования символов & в HTML-сущности &amp;,
// которое мешало корректному распознаванию параметров на принимающей стороне.
            $editUrl = 'admin.php?m=other&p=usradmintools&a=edit&id=' . $userid . '&created=1';
// Разбор составных частей URL:
// 'admin.php'          - главный скрипт административной панели Cotonti.
// '?'                  - начало строки GET-параметров.
// 'm=other'            - параметр модуля, указывает на раздел «Прочее» в админке.
// '&p=usradmintools'   - параметр плагина, говорит системе загрузить плагин «usradmintools».
// '&a=edit'            - параметр действия, внутри плагина вызывает страницу редактирования пользователя.
// '&id=' . $userid     - идентификатор созданного пользователя, подставляется из переменной $userid.
// '&created=1'         - специальный флаг-индикатор, который сообщает странице редактирования,
//                        что переход произошёл после успешного создания, и нужно показать сообщение об успехе.


// -----------------------------------------------------------------------------
// Выполняем редирект браузера на сформированный URL с помощью штатной функции Cotonti.
// -----------------------------------------------------------------------------

// Это гарантирует корректное завершение сессии, сохранение всех системных данных
// и отправку заголовка Location, после чего скрипт будет остановлен.
            cot_redirect($editUrl, '', 302, false);
// Параметры функции cot_redirect:
// 1. $editUrl - целевой URL (обязательный).
// 2. ''       - пустая строка означает, что мы не передаём дополнительный якорь (#anchor).
// 3. 302      - HTTP-код состояния «302 Found» (временное перенаправление).
// 4. false    - отключает применение htmlspecialchars() к URL, благодаря чему символы & остаются как &,
//               а не превращаются в &amp;. Это критически важно для правильной передачи GET-параметров.			


        } else {
            cot_error('usradmintools_creation_error', 'rmsgtext');
        }
    }
}

// -----------------------------------------------------------------------------
// Отображение ошибок/сообщений в шаблоне
// -----------------------------------------------------------------------------
cot_display_messages($t);

// -----------------------------------------------------------------------------
// Настройки формы (значения по умолчанию из конфига плагина)
// -----------------------------------------------------------------------------
$um_maingrp    = (int) Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultlevel'];
$um_defaultgrp = [['gru_groupid' => $um_maingrp]];
$protected     = !$usr['isadmin'] ? ['disabled' => 'disabled'] : [];
$editor_class  = Cot::$cfg['users']['usertextimg'] ? 'minieditor' : '';

$default_name      = Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultname'] ?? '';
$default_email     = Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultemail'] ?? '';
$default_pass      = Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultpass'] ?? '';
$default_logcount  = Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultlogcount'] ?? 0;
$default_sign      = Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultsign'] ?? '';

$t->assign([
    'UM_TITLE'                      => $L['usradmintools_title'] ?? $L['title'] ?? 'Создание пользователя',
    'UM_SUBTITLE'                   => $L['usradmintools_subtitle'] ?? $L['subtitle'] ?? 'Заполните форму',
    'UM_CREATE_USER_CREATE'         => cot_url('admin', 'm=other&p=usradmintools&a=create'),
    'UM_CREATE_USER_NAME'           => cot_inputbox('text', 'um_username', $default_name, ['size' => 32, 'maxlength' => 100] + $protected),
    'UM_CREATE_USER_EMAIL'          => cot_inputbox('email', 'um_useremail', $default_email, ['size' => 32, 'maxlength' => 64]),
    'UM_CREATE_USER_LOGCOUNT'       => cot_inputbox('number', 'um_userlogcount', $default_logcount, ['size' => 32, 'maxlength' => 64]),
    'UM_CREATE_USER_DEFAULT_PASS'   => cot_inputbox('password', 'um_password1', $default_pass, ['size' => 12, 'maxlength' => 32, 'autocomplete' => 'off'] + $protected),
    'UM_CREATE_USER_PASSWORDREPEAT' => cot_inputbox('password', 'um_password2', $default_pass, ['size' => 12, 'maxlength' => 32]),
    'UM_CREATE_USER_MAINGRP'        => cot_build_group($um_maingrp),
    'UM_CREATE_USER_GROUPS'         => cot_build_um_groupsms($um_defaultgrp, $usr['isadmin'], $um_maingrp),
    'UM_CREATE_USER_TEXT'           => cot_textarea('um_sign', $default_sign, 1, 2, ['class' => $editor_class]),
    'UM_CREATE_USER'                => $L['usradmintools_createuser'] ?? $L['um_createuser'] ?? 'Создать',
    'UM_CREATE_USER_HELPPASS'       => ($default_pass !== '') ? ($L['usradmintools_defaultpass_hint'] ?? $L['um_defaultpass'] ?? 'Пароль по умолчанию: ') . $default_pass . ' )' : '',
    'UM_CREATE_USER_COUNTRY'        => cot_selectbox_countries('00', 'um_country'),
    'UM_CREATE_USER_TIMEZONE'       => cot_selectbox_timezone('GMT', 'um_timezone'),
]);

// -----------------------------------------------------------------------------
// Вывод ВСЕХ дополнительных полей (экстраполей)
// -----------------------------------------------------------------------------
if (!empty(Cot::$extrafields[$db_users])) {
    foreach (Cot::$extrafields[$db_users] as $exfld) {
        $exfld_val   = cot_build_extrafields($exfld['field_name'], $exfld, '');
        $exfld_title = cot_extrafield_title($exfld, 'user_');
        $t->assign([
            'UM_EXTRAFLD_NAME'  => $exfld['field_name'],
            'UM_EXTRAFLD_TITLE' => $exfld_title,
            'UM_EXTRAFLD_HTML'  => $exfld_val,
        ]);
        $t->parse('MAIN.EXTRAFLD_ROW');
    }
}

$t->parse('MAIN');
$pluginBody = $t->text('MAIN');


