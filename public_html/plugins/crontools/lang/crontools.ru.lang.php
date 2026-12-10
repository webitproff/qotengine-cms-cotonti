<?php
/**
 * File: crontools.ru.lang.php
 * Path: plugins/crontools/lang/crontools.ru.lang.php
 *
 * Cron Tools - русский языковой файл.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

$L['info_name'] = 'Cron Tools';
$L['info_desc'] = 'Планировщик задач: cron-выражения и интервалы, пассивный и внешний запуск, журнал, API и хуки для расширений';

$L['cfg_mode'] = ['Режим запуска', 'both: визиты + внешний cron; passive: только визиты; external: только index.php?r=crontools'];
$L['cfg_tick_seconds'] = ['Период пассивной проверки, с', 'Как часто визит может запускать проверку задач'];
$L['cfg_max_per_run'] = ['Задач за запуск', 'Максимум задач, запускаемых одним триггером'];
$L['cfg_default_timeout'] = ['Таймаут по умолчанию, с', 'Если у задачи не указан свой'];
$L['cfg_max_fail'] = ['Отключать после сбоев', 'Сбоев подряд до выключения задачи (0 = не отключать)'];
$L['cfg_log_days'] = ['Хранить журнал, дней', 'Более старые записи удаляются'];
$L['cfg_log_output'] = ['Сохранять вывод задач', 'Писать в журнал текст, выведенный задачей'];
$L['cfg_timezone'] = ['Часовой пояс', 'Имя PHP, например UTC или America/New_York. Пусто = часовой пояс сайта'];
$L['cfg_allow_ips'] = ['Разрешённые адреса', 'Необязательно: список IP или CIDR для внешнего запуска через запятую'];

$L['crontools_title'] = 'Cron Tools';
$L['crontools_tab_tasks'] = 'Задачи';
$L['crontools_tab_log'] = 'Журнал';
$L['crontools_tab_connect'] = 'Внешний cron';
$L['crontools_tab_help'] = 'Справка';
$L['crontools_add_task'] = 'Добавить задачу';
$L['crontools_edit_task'] = 'Редактирование задачи';
$L['crontools_no_tasks'] = 'Задач пока нет.';

$L['crontools_f_code'] = 'Код';
$L['crontools_f_code_h'] = 'Латиница, цифры, . _ - ; позже изменить нельзя';
$L['crontools_f_title'] = 'Название';
$L['crontools_f_type'] = 'Тип';
$L['crontools_type_script'] = 'PHP-скрипт';
$L['crontools_type_handler'] = 'Зарегистрированный обработчик';
$L['crontools_f_target'] = 'Путь к скрипту или код обработчика';
$L['crontools_f_target_h'] = 'Скрипт: путь от корня сайта внутри plugins/, только .php. Обработчик: код из списка.';
$L['crontools_f_sched_type'] = 'Расписание';
$L['crontools_st_cron'] = 'Cron-выражение';
$L['crontools_st_interval'] = 'Интервал (секунды)';
$L['crontools_f_sched'] = 'Выражение или секунды';
$L['crontools_f_sched_h'] = 'Cron: 5 полей или @daily. Интервал: 60 .. 31536000';
$L['crontools_f_mode'] = 'Режим интервала';
$L['crontools_mode_normal'] = 'Обычный (от последнего запуска)';
$L['crontools_mode_strict'] = 'Строгий (фиксированная сетка)';
$L['crontools_f_mode_h'] = 'Только для интервалов';
$L['crontools_f_timeout'] = 'Таймаут, с';
$L['crontools_f_first'] = 'Первый запуск';
$L['crontools_f_first_h'] = 'Необязательно, часовой пояс сайта';
$L['crontools_f_args'] = 'Аргументы (JSON)';
$L['crontools_f_args_h'] = 'Необязательный JSON-объект, передаётся задаче';
$L['crontools_f_enabled'] = 'Включена';
$L['crontools_preview'] = 'Ближайшие запуски:';
$L['crontools_save'] = 'Сохранить';
$L['crontools_cancel'] = 'Отмена';

$L['crontools_col_task'] = 'Задача';
$L['crontools_col_sched'] = 'Расписание';
$L['crontools_col_next'] = 'Следующий запуск';
$L['crontools_col_last'] = 'Последний запуск';
$L['crontools_col_state'] = 'Состояние';
$L['crontools_col_actions'] = 'Действия';
$L['crontools_col_started'] = 'Начало';
$L['crontools_col_trigger'] = 'Источник';
$L['crontools_col_duration'] = 'Длительность';
$L['crontools_col_message'] = 'Результат';
$L['crontools_on'] = 'вкл';
$L['crontools_off'] = 'выкл';
$L['crontools_runs'] = 'запусков';
$L['crontools_fails'] = 'сбоев';
$L['crontools_every_n'] = 'каждые %s с';
$L['crontools_run_now'] = 'Запустить';
$L['crontools_toggle'] = 'Вкл/выкл';
$L['crontools_edit'] = 'Изменить';
$L['crontools_delete'] = 'Удалить';
$L['crontools_managed_h'] = 'Задача расширения: нельзя удалить, пока существует её обработчик';
$L['crontools_confirm_delete'] = 'Удалить задачу?';
$L['crontools_confirm_clear'] = 'Очистить журнал?';
$L['crontools_confirm_token'] = 'Старый токен перестанет работать. Продолжить?';
$L['crontools_clear_log'] = 'Очистить журнал';
$L['crontools_total'] = 'Всего';
$L['crontools_output'] = 'Вывод';

$L['crontools_saved'] = 'Сохранено';
$L['crontools_deleted'] = 'Задача удалена';
$L['crontools_run_ok'] = 'Задача %s выполнена за %d мс';
$L['crontools_log_cleared'] = 'Журнал очищен';
$L['crontools_token_issued'] = 'Создан новый токен';
$L['crontools_token_revoked'] = 'Токен отозван, внешний запуск закрыт';

$L['crontools_err_code'] = 'Неверный код (a-z, 0-9, . _ -, от 2 до 64 символов)';
$L['crontools_err_code_taken'] = 'Задача с таким кодом уже есть';
$L['crontools_err_title'] = 'Название слишком короткое';
$L['crontools_err_type'] = 'Неверный тип задачи';
$L['crontools_err_handler'] = 'Обработчик не зарегистрирован';
$L['crontools_err_script'] = 'Скрипт не найден или не разрешён (только .php внутри plugins/)';
$L['crontools_err_args'] = 'Аргументы должны быть JSON-объектом до 2000 символов';
$L['crontools_err_interval'] = 'Интервал должен быть от 60 до 31536000 секунд';
$L['crontools_err_cron'] = 'Неверное cron-выражение';
$L['crontools_err_sched_type'] = 'Неверный тип расписания';
$L['crontools_err_timeout'] = 'Таймаут должен быть от 5 до 3600 секунд';
$L['crontools_err_cron_never'] = 'Выражение никогда не срабатывает';
$L['crontools_err_missing'] = 'Задача не найдена';
$L['crontools_err_managed'] = 'Задача принадлежит расширению и не может быть удалена';
$L['crontools_err_running'] = 'Задача выполняется сейчас';

$L['crontools_ext_title'] = 'Настоящий системный cron';
$L['crontools_ext_desc'] = 'Вызов из системного cron точнее, чем визиты. Создайте токен и добавьте строку ниже в crontab (каждую минуту).';
$L['crontools_token_once'] = 'Скопируйте токен сейчас, он показывается один раз:';
$L['crontools_endpoint'] = 'Адрес';
$L['crontools_crontab'] = 'Строка crontab';
$L['crontools_token_set'] = 'Токен задан';
$L['crontools_token_unset'] = 'Токена нет';
$L['crontools_token_new'] = 'Новый токен';
$L['crontools_token_make'] = 'Создать токен';
$L['crontools_token_revoke'] = 'Отозвать';
$L['crontools_status'] = 'Состояние';
$L['crontools_mode'] = 'Режим';
$L['crontools_tz'] = 'Часовой пояс';
$L['crontools_now'] = 'Сейчас';
$L['crontools_last_tick'] = 'Последняя пассивная проверка';
$L['crontools_last_ext'] = 'Последний внешний вызов';

$L['crontools_help_title'] = 'Cron-выражения';
$L['crontools_help_expr'] = 'Пять полей через пробел; поддерживаются * , - / списки, диапазоны, шаги, имена месяцев и дней, макросы.';
$L['crontools_help_dow'] = 'день недели 0-7 или sun..sat';
$L['crontools_help_month'] = 'месяц 1-12 или jan..dec';
$L['crontools_help_dom'] = 'день месяца 1-31';
$L['crontools_help_hour'] = 'час 0-23';
$L['crontools_help_min'] = 'минута 0-59';
$L['crontools_help_ex1'] = 'каждые 15 минут';
$L['crontools_help_ex2'] = 'в 03:00 по будням';
$L['crontools_help_script'] = 'Скрипт получает $args и $ctx, может вернуть строку или массив и не должен вызывать exit().';

$L['cfg_notify_mode'] = ['Письма о сбоях', 'off / fail (сбой задачи) / fail_recover (и когда снова заработала)'];
$L['cfg_notify_email'] = ['Получатели писем', 'Через запятую. Пусто = e-mail администратора сайта'];
$L['cfg_notify_after'] = ['Письмо после сбоев подряд', 'Сколько неудачных запусков (после всех повторов) вызывают письмо'];
$L['cfg_notify_gap'] = ['Пауза между письмами, с', 'Минимальное время между двумя письмами об одной задаче'];

$L['crontools_tab_dash'] = 'Панель';
$L['crontools_tab_transfer'] = 'Экспорт / импорт';
$L['crontools_sec_reliability'] = 'Надёжность';
$L['crontools_f_retry_max'] = 'Повторов';
$L['crontools_f_retry_base'] = 'Первая пауза, с';
$L['crontools_f_misfire'] = 'Пропущенные запуски';
$L['crontools_mf_once'] = 'Выполнить один раз и идти дальше';
$L['crontools_mf_skip'] = 'Пропустить, если слишком поздно';
$L['crontools_mf_all'] = 'Догнать все (до 10)';
$L['crontools_f_grace'] = 'Допустимая задержка, с';
$L['crontools_f_retry_h'] = 'После сбоя задача повторяется до «Повторов» раз; пауза удваивается (первая x 2, x 4 ...) с небольшой случайной добавкой. «Допустимая задержка» нужна политике «Пропустить, если слишком поздно».';
$L['crontools_f_depends'] = 'Запускать после задач';
$L['crontools_f_depends_h'] = 'Коды задач через запятую. Задача стартует, только если последний запуск каждой из них был успешным.';
$L['crontools_f_notify'] = 'Письма о сбоях';
$L['crontools_after'] = 'после';
$L['crontools_retry'] = 'повтор';
$L['crontools_missed'] = 'пропущено';
$L['crontools_late'] = 'опоздание';

$L['crontools_s_rate'] = 'Успешность за 24 ч';
$L['crontools_s_runs24'] = 'Запусков за 24 ч';
$L['crontools_s_legend'] = 'успешно / сбоев / пропущено';
$L['crontools_s_avg'] = 'Средняя длительность';
$L['crontools_s_tasks'] = 'Активных задач';
$L['crontools_s_chart'] = 'Запуски по дням, 14 дней';
$L['crontools_s_failed'] = 'сбои';
$L['crontools_s_skipped'] = 'пропущено';
$L['crontools_s_failing'] = 'Задачи с проблемами';
$L['crontools_s_slow'] = 'Самые медленные, 7 дней';
$L['crontools_warn_overdue'] = 'Задач с опозданием больше 5 минут: %d. Проверьте запуск (визиты, настоящий cron).';
$L['crontools_warn_no_tick'] = 'Пассивная проверка не срабатывала час: на сайте нет визитов или неверный режим.';
$L['crontools_warn_no_external'] = 'Режим «external», но внешний запуск не вызывался 10 минут.';

$L['crontools_export'] = 'Экспорт';
$L['crontools_export_h'] = 'Только описания задач (расписание, настройки, зависимости); состояние задач не выгружается.';
$L['crontools_import'] = 'Импорт';
$L['crontools_import_file'] = 'Файл (JSON или CSV)';
$L['crontools_import_h'] = 'Формат такой же, как у экспорта. Максимальный размер';
$L['crontools_import_text'] = 'Или вставьте текст';
$L['crontools_import_mode'] = 'Если задача с таким кодом уже есть';
$L['crontools_import_skip'] = 'Пропустить';
$L['crontools_import_update'] = 'Обновить';
$L['crontools_import_do'] = 'Импортировать';
$L['crontools_import_done'] = 'Импорт: создано %d, обновлено %d, пропущено %d, ошибок %d';

$L['crontools_mail_title'] = 'Письма о сбоях';
$L['crontools_mail_to'] = 'Получатели';
$L['crontools_mail_test'] = 'Отправить тестовое письмо';
$L['crontools_mail_test_ok'] = 'Тестовое письмо отправлено на адресов: %d';
$L['crontools_cli_title'] = 'Командная строка';
$L['crontools_cli_desc'] = 'Другой способ запускать планировщик из системного cron без HTTP (токен не нужен):';
$L['crontools_last_cli'] = 'Последний запуск из командной строки';

$L['crontools_help_retry'] = 'Повторы: после сбоя задача запускается снова через base x 2^n секунд (не больше суток). Счётчик сбоев и письмо срабатывают после последнего повтора.';
$L['crontools_help_misfire'] = 'Пропуски случаются, когда на сайт никто не заходит или cron остановлен: «один раз» выполняет задачу один раз и идёт дальше, «пропустить» игнорирует запуски позже допустимой задержки, «догнать» выполняет каждый пропущенный слот (до 10).';

$L['crontools_err_retry_max'] = 'Повторов должно быть от 0 до 10';
$L['crontools_err_retry_base'] = 'Первая пауза должна быть от 10 до 86400 секунд';
$L['crontools_err_misfire'] = 'Неверная политика пропущенных запусков';
$L['crontools_err_misfire_grace'] = 'Допустимая задержка должна быть от 0 до 604800 секунд';
$L['crontools_err_depends'] = 'Неверный список зависимостей (коды, не больше 10, не сама задача)';
$L['crontools_err_depends_missing'] = 'Задачи из зависимостей не существует';
$L['crontools_err_depends_cycle'] = 'Зависимости образуют цикл';
$L['crontools_err_import_size'] = 'Файл слишком большой';
$L['crontools_err_import_format'] = 'Данные не похожи ни на JSON, ни на CSV со строкой заголовка';
$L['crontools_err_import_many'] = 'Слишком много задач в одном файле';
$L['crontools_err_import_empty'] = 'Нет ни файла, ни текста';
$L['crontools_err_mail'] = 'Нет верного получателя или письмо не отправлено';

$L['crontools_mail_subject_failed'] = '[%s] Cron Tools: сбой задачи - %s';
$L['crontools_mail_subject_disabled'] = '[%s] Cron Tools: задача ОТКЛЮЧЕНА - %s';
$L['crontools_mail_subject_recovered'] = '[%s] Cron Tools: задача снова работает - %s';
$L['crontools_mail_kind_failed'] = 'сбой';
$L['crontools_mail_kind_disabled'] = 'отключена после повторных сбоев';
$L['crontools_mail_kind_recovered'] = 'снова работает';
$L['crontools_mail_body'] = "Задача: %s\nКод: %s\nСостояние: %s\nВремя: %s\nСбоев подряд: %d\n\nСообщение:\n%s\n\nЖурнал: %s";
