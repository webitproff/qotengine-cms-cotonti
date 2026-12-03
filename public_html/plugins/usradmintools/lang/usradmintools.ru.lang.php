<?php
/**
 * Russian Language File for User Administration Tools plugin
 *
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// ========================================
// Описание плагина для админ-панели
// ========================================
$L['info_title'] = 'User Administration Tools';
$L['info_desc']  = 'Расширенное управление пользователями: просмотр, поиск, создание, удаление, временный доступ к группам';
$L['info_note']  = 'Для работы требуется Cotonti Siena 0.9.26+ и PHP 8.4+';

// ========================================
// Конфигурация плагина (префикс cfg_usradmintools_)
// ========================================
$L['cfg_usradmintools_options']          = 'Основные настройки';
$L['cfg_usradmintools_defaultlevel']     = 'Группа по умолчанию для новых пользователей';
$L['cfg_usradmintools_defaultemail']     = 'E-mail по умолчанию (при создании)';
$L['cfg_usradmintools_defaultlogcount']  = 'Авторизаций всего (при создании)';
$L['cfg_usradmintools_defaultname']      = 'Имя пользователя по умолчанию';
$L['cfg_usradmintools_defaultpass']      = 'Пароль по умолчанию';
$L['cfg_usradmintools_defaultsign']      = 'Подпись по умолчанию';
$L['cfg_usradmintools_defaultsigntext']  = "С уважением,\r\n Администрация сайта";
$L['cfg_usradmintools_pass']             = '1111';

// Настройки временного доступа
$L['cfg_usradmintools_tilltimeoptions']      = 'Настройки временного доступа';
$L['cfg_usradmintools_tilltime_defaultlgroup'] = 'Группа по умолчанию для временного доступа';
$L['cfg_usradmintools_tilltime_accessgroup']   = 'Группы, доступные для временного назначения';

// ========================================
// Основные строки интерфейса
// ========================================
$L['usradmintools_title']               = 'Редактор пользователей';
$L['usradmintools_subtitle']            = 'Управление учётными записями сайта';
$L['usradmintools_home']                = 'Главная страница редактора пользователей';
$L['usradmintools_user_config']         = 'Основные настройки модуля пользователей';
$L['usradmintools_user_rights']         = 'Права пользователей по группам';
$L['usradmintools_extra_fields']        = 'Дополнительные поля пользователей';
$L['usradmintools_create_user']         = 'Создать пользователя';
$L['usradmintools_absent']              = 'отсутствуют';
$L['usradmintools_req_extra']           = 'Обязательные дополнительные поля';
$L['usradmintools_delete_sel']          = 'Удалить выбранных (без подтверждения!)';
$L['usradmintools_createuser']          = 'Создать пользователя';
$L['usradmintools_defaultpass_hint']    = '(пароль по умолчанию: ';
$L['usradmintools_users_list']          = 'Список пользователей';
$L['usradmintools_delete']              = 'Удалить пользователя';
$L['usradmintools_deldenied']           = 'Вы не можете удалить главного Администратора';
$L['usradmintools_go_back']             = 'Вернуться к списку';
$L['usradmintools_go_back_edit']        = 'Вернуться к профилю пользователя';
$L['usradmintools_yourprofile']         = 'Перейти в ваш профиль';
$L['usradmintools_user']                = 'Пользователь: ';
$L['usradmintools_success_creation']    = ' успешно создан.';
$L['usradmintools_deleted']             = ' удалён.';
$L['usradmintools_creation_error']    = 'Ошибка при создании пользователя';
$L['usradmintools_success_updprof']     = 'Профиль успешно обновлён';
$L['usradmintools_access_user_edit']    = 'Для изменения групп доступа пользователю: ';
$L['usradmintools_access_go_to']        = ' , перейдите в редактор временного доступа к группам → ';
$L['usradmintools_occupation']          = 'Род занятий';
$L['usradmintools_posts']               = 'Сообщений';
$L['usradmintools_site_config']         = 'Конфигурация сайта';
$L['usradmintools_create_title']        = 'Создание нового пользователя';
$L['usradmintools_create_subtitle']     = 'Заполните форму для добавления пользователя';


$L['usradmintools_create_done'] = 'Пользователь %s успешно создан';
$L['usradmintools_create_done_note'] = 'Пользователь уже в базе данных! Отредактируйте поля нового созданного пользователя и сохраните';

// ========================================
// Временный доступ к группам (TGA)
// ========================================
$L['usradmintools_accesstilltime_text']      = 'Изменить временный доступ к группам';
$L['usradmintools_accesstilltime_title']     = 'Управление временным доступом пользователя к группам';
$L['usradmintools_access_start']             = 'Дата начала доступа';
$L['usradmintools_access_stop']              = 'Дата окончания доступа';
$L['usradmintools_access_groups']            = 'Доступ в следующие группы:';
$L['usradmintools_access_default']           = 'Доступ по умолчанию:';
$L['usradmintools_active']                   = 'Профиль активен';
$L['usradmintools_access_start_reason_text'] = 'Причина установки доступа к группам';
$L['usradmintools_access_stop_reason_text']  = 'Причина снятия доступа к группам';
$L['usradmintools_user_access']              = 'Временный доступ к дополнительным группам для пользователя: ';
$L['usradmintools_access_set_success']       = ' установлен.';
$L['usradmintools_access_updated']           = ' обновлён.';
$L['usradmintools_access_set']               = 'Редактировать временный доступ пользователя к группам';
$L['usradmintools_access_title']             = 'TGA'; // Temporary Group Access





// ========================================
// Справочные тексты (help)
// ========================================
$L['usradmintools_help_main'] = 'Для редактирования профиля пользователя нажмите на его имя в списке.<br><br>
Для поиска пользователя по E-mail введите E-mail в поле <b>фильтра</b>.<br><br>
<b>TGA</b> — Временный доступ к группам<br><br>

Если поле <b>TGA</b> пустое — временный доступ пользователю не установлен и записи в базе данных нет.<br>
Если в поле есть иконка <img class="icon" src="plugins/usradmintools/img/access.png" alt="запись активна" title="запись активна"> — запись существует и активна.<br>
Если в поле есть иконка <img class="icon" src="plugins/usradmintools/img/access_off.png" alt="запись отключена" title="запись отключена"> — запись существует, но отключена.<br><br>

Для редактирования доступа пользователя к дополнительным группам нажмите на иконку в поле <b>TGA</b>.<br><br>
Для создания временного доступа зайдите в профиль пользователя (кликнув по его имени в списке) и нажмите кнопку «Изменить временный доступ к группам».';

$L['usradmintools_help_access'] = 'Временный доступ к группам удобен, когда на сайте организован платный доступ к некоторым разделам и вы открываете доступ пользователям на ограниченное время после оплаты.<br>
Вы можете установить временный доступ сразу к нескольким группам. Отметьте чекбоксами группы, к которым хотите расширить доступ пользователю. Основные группы на этой странице изменять нельзя.<br>
<br><b>Пример:</b> Пользователь состоит в группе «members», а вы хотите дать ему временный доступ в группу «moderators». Поставьте галочку напротив <b>moderators</b>, укажите дату окончания доступа и при желании напишите причину (это заметка для администратора).<br><br>

Для активации профиля временного доступа включите чекбокс <b><i>Профиль активен</i></b>.<br>
<br>Чтобы полностью удалить профиль временного доступа — снимите все галочки с групп и нажмите «Обновить». Пользователю будут возвращены его обычные права, а данные временного доступа будут удалены из базы.<br>
(Плагин сохраняет группы пользователя по умолчанию и восстанавливает их после удаления временного доступа).<br>
<br>Если вы хотите только отключить доступ, но не удалять запись из базы — просто снимите галочку <b><i>Профиль активен</i></b>.<br><br>

Если доступ был автоматически отключён плагином по истечении срока, запись остаётся в базе, но переводится в неактивное состояние (<b><i>Профиль активен</i></b> = <b><i>НЕТ</i></b>).<br><br>

<b>Внимание!</b><br>
Если временный доступ активен (<img class="icon" src="plugins/usradmintools/img/access.png" alt="запись активна" title="запись активна">), редактировать его можно только с этой страницы. Из других страниц изменить доступ будет невозможно.<br>
Если профиль неактивен (<img class="icon" src="plugins/usradmintools/img/access_off.png" alt="запись отключена" title="запись отключена">) или отсутствует в базе, вы можете изменять права доступа к группам с любой страницы сайта, где это предусмотрено.'; 

