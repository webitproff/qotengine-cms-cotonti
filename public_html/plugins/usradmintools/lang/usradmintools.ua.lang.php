<?php
/**
 * Ukrainian Language File for User Administration Tools plugin
 *
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// ========================================
// Опис плагіна для адмін-панелі
// ========================================
$L['info_title'] = 'User Administration Tools';
$L['info_desc']  = 'Розширене керування користувачами: перегляд, пошук, створення, видалення, тимчасовий доступ до груп';
$L['info_note']  = 'Для роботи потрібен Cotonti Siena 0.9.26+ та PHP 8.4+';

// ========================================
// Налаштування плагіна
// ========================================
$L['cfg_usradmintools_options']          = 'Основні налаштування';
$L['cfg_usradmintools_defaultlevel']     = 'Група за замовчуванням для нових користувачів';
$L['cfg_usradmintools_defaultemail']     = 'E-mail за замовчуванням (при створенні)';
$L['cfg_usradmintools_defaultlogcount']  = 'Усього авторизацій (при створенні)';
$L['cfg_usradmintools_defaultname']      = 'Ім’я користувача за замовчуванням';
$L['cfg_usradmintools_defaultpass']      = 'Пароль за замовчуванням';
$L['cfg_usradmintools_defaultsign']      = 'Підпис за замовчуванням';
$L['cfg_usradmintools_defaultsigntext']  = "З повагою,\r\n Адміністрація сайту";
$L['cfg_usradmintools_pass']             = '1111';

// Налаштування тимчасового доступу
$L['cfg_usradmintools_tilltimeoptions']          = 'Налаштування тимчасового доступу';
$L['cfg_usradmintools_tilltime_defaultlgroup']   = 'Група за замовчуванням для тимчасового доступу';
$L['cfg_usradmintools_tilltime_accessgroup']     = 'Групи, доступні для тимчасового призначення';

// ========================================
// Основні рядки інтерфейсу
// ========================================
$L['usradmintools_title']            = 'Редактор користувачів';
$L['usradmintools_subtitle']         = 'Керування обліковими записами сайту';
$L['usradmintools_home']             = 'Головна сторінка редактора користувачів';
$L['usradmintools_user_config']      = 'Основні налаштування модуля користувачів';
$L['usradmintools_user_rights']      = 'Права користувачів за групами';
$L['usradmintools_extra_fields']     = 'Додаткові поля користувачів';
$L['usradmintools_create_user']      = 'Створити користувача';
$L['usradmintools_absent']           = 'відсутні';
$L['usradmintools_req_extra']        = 'Обов’язкові додаткові поля';
$L['usradmintools_delete_sel']       = 'Видалити вибраних (без підтвердження!)';
$L['usradmintools_createuser']       = 'Створити користувача';
$L['usradmintools_defaultpass_hint'] = '(пароль за замовчуванням: ';
$L['usradmintools_users_list']       = 'Список користувачів';
$L['usradmintools_delete']           = 'Видалити користувача';
$L['usradmintools_deldenied']        = 'Ви не можете видалити головного Адміністратора';
$L['usradmintools_go_back']          = 'Вернутися до списку';           // ← залишено останнє значення
$L['usradmintools_go_back_edit']     = 'Вернутися до профілю користувача';
$L['usradmintools_yourprofile']      = 'Перейти у ваш профіль';
$L['usradmintools_user']             = 'Користувач: ';
$L['usradmintools_success_creation'] = ' успішно створений.';
$L['usradmintools_deleted']          = ' видалений.';
$L['usradmintools_success_updprof']  = 'Профіль успішно оновлено';
$L['usradmintools_access_user_edit'] = 'Для зміни груп доступу користувачу: ';
$L['usradmintools_access_go_to']     = ' , перейдіть до редактора тимчасового доступу до груп → ';
$L['usradmintools_occupation']       = 'Рід занять';
$L['usradmintools_posts']            = 'Повідомлень';
$L['usradmintools_site_config']      = 'Конфігурація сайту';
$L['usradmintools_create_title']     = 'Створення нового користувача';
$L['usradmintools_create_subtitle']  = 'Заповніть форму для додавання користувача';

$L['usradmintools_create_done']      = 'Користувач %s успішно створений';
$L['usradmintools_create_done_note'] = 'Користувач вже у базі даних! Відредагуйте поля нового користувача та збережіть';

// ========================================
// Тимчасовий доступ до груп (TGA)
// ========================================
$L['usradmintools_accesstilltime_text']      = 'Змінити тимчасовий доступ до груп';
$L['usradmintools_accesstilltime_title']     = 'Керування тимчасовим доступом користувача до груп';
$L['usradmintools_access_start']             = 'Дата початку доступу';
$L['usradmintools_access_stop']              = 'Дата закінчення доступу';
$L['usradmintools_access_groups']            = 'Доступ до наступних груп:';
$L['usradmintools_access_default']           = 'Доступ за замовчуванням:';
$L['usradmintools_active']                   = 'Профіль активний';
$L['usradmintools_access_start_reason_text'] = 'Причина встановлення доступу до груп';
$L['usradmintools_access_stop_reason_text']  = 'Причина зняття доступу до груп';
$L['usradmintools_user_access']              = 'Тимчасовий доступ до додаткових груп для користувача: ';
$L['usradmintools_access_set_success']       = ' встановлений.';
$L['usradmintools_access_updated']           = ' оновлений.';
$L['usradmintools_access_set']               = 'Редагувати тимчасовий доступ користувача до груп';
$L['usradmintools_access_title']             = 'TGA'; // Temporary Group Access

// ========================================
// Довідкові тексти (help)
// ========================================
$L['usradmintools_help_main'] = 'Для редагування профілю користувача натисніть на його ім’я у списку.<br><br>
Для пошуку користувача за E-mail введіть E-mail у поле <b>фільтра</b>.<br><br>
<b>TGA</b> — Тимчасовий доступ до груп<br><br>

Якщо поле <b>TGA</b> порожнє — тимчасовий доступ користувачу не встановлений і запису в базі даних немає.<br>
Якщо в полі є іконка <img class="icon" src="plugins/usradmintools/img/access.png" alt="запис активний" title="запис активний"> — запис існує і активний.<br>
Якщо в полі є іконка <img class="icon" src="plugins/usradmintools/img/access_off.png" alt="запис вимкнений" title="запис вимкнений"> — запис існує, але вимкнений.<br><br>

Для редагування доступу користувача до додаткових груп натисніть на іконку в полі <b>TGA</b>.<br><br>
Для створення тимчасового доступу зайдіть у профіль користувача (клікнувши по його імені у списку) і натисніть кнопку «Змінити тимчасовий доступ до груп».';

$L['usradmintools_help_access'] = 'Тимчасовий доступ до груп зручний, коли на сайті організовано платний доступ до деяких розділів і ви відкриваєте доступ користувачам на обмежений час після оплати.<br>
Ви можете встановити тимчасовий доступ відразу до кількох груп. Позначте прапорцями групи, до яких хочете розширити доступ користувачу. Основні групи на цій сторінці змінювати не можна.<br>
<br><b>Приклад:</b> Користувач перебуває в групі «members», а ви хочете дати йому тимчасовий доступ до групи «moderators». Поставте галочку навпроти <b>moderators</b>, вкажіть дату закінчення доступу і за бажанням напишіть причину (це нотатка для адміністратора).<br><br>

Для активації профілю тимчасового доступу увімкніть прапорець <b><i>Профіль активний</i></b>.<br>
<br>Щоб повністю видалити профіль тимчасового доступу — зніміть усі галочки з груп і натисніть «Оновити». Користувачу буде повернено його звичайні права, а дані тимчасового доступу будуть видалені з бази.<br>
(Плагін зберігає групи користувача за замовчуванням і відновлює їх після видалення тимчасового доступу).<br>
<br>Якщо ви хочете лише вимкнути доступ, але не видаляти запис з бази — просто зніміть прапорець <b><i>Профіль активний</i></b>.<br><br>

Якщо доступ був автоматично вимкнений плагіном після закінчення терміну, запис залишається в базі, але переводиться в неактивний стан (<b><i>Профіль активний</i></b> = <b><i>НІ</i></b>).<br><br>

<b>Увага!</b><br>
Якщо тимчасовий доступ активний (<img class="icon" src="plugins/usradmintools/img/access.png" alt="запис активний" title="запис активний">), редагувати його можна тільки з цієї сторінки. З інших сторінок змінити доступ буде неможливо.<br>
Якщо профіль неактивний (<img class="icon" src="plugins/usradmintools/img/access_off.png" alt="запис вимкнений" title="запис вимкнений">) або відсутній у базі, ви можете змінювати права доступу до груп з будь-якої сторінки сайту, де це передбачено.';