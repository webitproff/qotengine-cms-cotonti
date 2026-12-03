<?php
/** 
 *  Filename: checkers.ru.lang.php
 *  PATH: plugins/checkers/lang/checkers.ru.lang.php
 *  
 *  Web Application (Plugin) for CMF Cotonti v.1.0 compatible with PHP 8.5+, MySQL 8.4+
 *
 *  Description=checkers: vs computer and PvP with clocks, sounds
 *  Version=1.0.1
 *  Date=2026-Nov-17
 *  Author=webitproff
 *  Copyright=webitproff https://github.com/webitproff/checkers-cotonti
 *  License: BSD
 */
 
defined('COT_CODE') or die('Wrong URL.');


// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Классические русские шашки';
$L['info_desc']  = 'Можно играть ротив компьютера и PvP между авторизованными пользователями, с озвучкой';
$L['info_notes'] = 'Актуальная версия <a target="_blank" href="https://github.com/webitproff/checkers-cotonti"><strong>по ссылке на GitHub</strong></a>';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['checkers_title'] = $L['info_name'];
$L['checkers_desc']  = $L['info_desc'];
$L['checkers_name']  = $L['info_name'];
$L['checkers_subtitle'] = 'Классические русские шашки — против компьютера или игрока';

// ========================
// Plugin config
// ========================
$L['cfg_max_active_games']      = 'Максимум активных игр у пользователя';
$L['cfg_max_active_games_hint'] = 'Сделано, что бы не собирать мусор в БД.';

$L['checkers_btn_ai'] = 'Против компьютера';
$L['checkers_btn_pvp'] = 'Создать PvP';
$L['checkers_btn_list'] = 'Открытые партии';
$L['checkers_btn_stats'] = 'Статистика';
$L['checkers_btn_my'] = 'Мои партии';
$L['checkers_btn_new_game'] = 'Новая игра';
$L['checkers_btn_continue'] = 'Продолжить';
$L['checkers_btn_abandon'] = 'Отменить';
$L['checkers_btn_surrender'] = 'Сдаться';
$L['checkers_btn_sound_on'] = 'Звук вкл';
$L['checkers_btn_sound_off'] = 'Звук выкл';

$L['checkers_status_choose'] = 'Выберите режим';
$L['checkers_status_waiting'] = 'Ожидание соперника';
$L['checkers_status_active'] = 'Идёт';
$L['checkers_status_finished'] = 'Завершена';
$L['checkers_status_your_turn'] = 'Ваш ход';
$L['checkers_status_enemy_turn'] = 'Ход соперника';
$L['checkers_status_win'] = 'Победа!';
$L['checkers_status_lose'] = 'Поражение';
$L['checkers_status_not_your_turn'] = 'Сейчас не ваш ход';
$L['checkers_status_must_capture'] = 'Нужно бить дальше этой шашкой';

$L['checkers_err_auth'] = 'Требуется авторизация';
$L['checkers_err_limit'] = 'Лимит активных игр';
$L['checkers_err_limit_hint'] = 'Лимит активных игр. Откройте «Мои партии» и отмените ненужные.';
$L['checkers_err_no_game'] = 'Игра не найдена';
$L['checkers_err_own_game'] = 'Нельзя войти в свою игру';
$L['checkers_err_access'] = 'Нет доступа';
$L['checkers_err_illegal'] = 'Недопустимый ход';
$L['checkers_err_unknown'] = 'Ошибка';
$L['checkers_err_csrf'] = 'Ошибка безопасности. Обновите страницу.';
$L['checkers_err_not_ai_turn'] = 'Сейчас не ход компьютера';

$L['checkers_my_title'] = 'Мои партии';
$L['checkers_my_empty'] = 'Партий пока нет';
$L['checkers_my_hint'] = 'Отмена в «Ожидании» без рейтинга. В активной — поражение.';
$L['checkers_abandoned'] = 'Партия отменена';
$L['checkers_active_slots'] = 'Активных слотов';
$L['checkers_col_mode'] = 'Режим';
$L['checkers_col_status'] = 'Статус';
$L['checkers_col_updated'] = 'Обновлено';
$L['checkers_confirm_abandon'] = 'Отменить партию?';
$L['checkers_confirm_surrender'] = 'Сдаться?';

$L['checkers_legend_white'] = 'Белые (вы в AI)';
$L['checkers_legend_black'] = 'Чёрные';
$L['checkers_legend_king'] = 'Дамка';
$L['checkers_hint'] = 'Клик по своей шашке, затем по клетке хода. Взятие обязательно.';
$L['checkers_open_hint'] = 'Список открытых PvP-партий';
$L['checkers_stats_hint'] = 'Ваша статистика';

$L['checkers_admin_title'] = 'Шашки — админка';
$L['checkers_admin_deleted'] = 'Игра удалена.';
$L['checkers_admin_purged'] = 'Удалено завершённых';
$L['checkers_admin_purge'] = 'Очистить завершённые';
$L['checkers_admin_purge_confirm'] = 'Удалить все завершённые партии?';
$L['checkers_admin_winner'] = 'Победитель';
$L['checkers_admin_top'] = 'Топ по рейтингу';
$L['checkers_stats_rating'] = 'Рейтинг';
