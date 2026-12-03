<?php
/** 
 *  Filename: checkers.en.lang.php
 *  PATH: plugins/checkers/lang/checkers.en.lang.php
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
// PLUGIN INFO (ADMIN)
// ========================
$L['info_name']  = 'Classic Russian Checkers';
$L['info_desc']  = 'Play against the computer or PvP between registered users, with sound';
$L['info_notes'] = 'Latest version <a target="_blank" href="https://github.com/webitproff/checkers-cotonti"><strong>available on GitHub</strong></a>';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['checkers_title'] = $L['info_name'];
$L['checkers_desc']  = $L['info_desc'];
$L['checkers_name']  = $L['info_name'];
$L['checkers_subtitle'] = 'Classic Russian Checkers — versus the computer or another player';

// ========================
// Plugin config
// ========================
$L['cfg_max_active_games']      = 'Maximum active games per user';
$L['cfg_max_active_games_hint'] = 'Added to avoid piling up junk in the database.';

$L['checkers_btn_ai'] = 'Vs Computer';
$L['checkers_btn_pvp'] = 'Create PvP';
$L['checkers_btn_list'] = 'Open Games';
$L['checkers_btn_stats'] = 'Statistics';
$L['checkers_btn_my'] = 'My Games';
$L['checkers_btn_new_game'] = 'New Game';
$L['checkers_btn_continue'] = 'Continue';
$L['checkers_btn_abandon'] = 'Cancel';
$L['checkers_btn_surrender'] = 'Resign';
$L['checkers_btn_sound_on'] = 'Sound on';
$L['checkers_btn_sound_off'] = 'Sound off';

$L['checkers_status_choose'] = 'Choose a mode';
$L['checkers_status_waiting'] = 'Waiting for opponent';
$L['checkers_status_active'] = 'In progress';
$L['checkers_status_finished'] = 'Finished';
$L['checkers_status_your_turn'] = 'Your turn';
$L['checkers_status_enemy_turn'] = 'Opponent\'s turn';
$L['checkers_status_win'] = 'Victory!';
$L['checkers_status_lose'] = 'Defeat';
$L['checkers_status_not_your_turn'] = 'It\'s not your turn';
$L['checkers_status_must_capture'] = 'You must continue capturing with this piece';

$L['checkers_err_auth'] = 'Authorization required';
$L['checkers_err_limit'] = 'Active games limit reached';
$L['checkers_err_limit_hint'] = 'Active games limit reached. Open "My Games" and cancel the ones you no longer need.';
$L['checkers_err_no_game'] = 'Game not found';
$L['checkers_err_own_game'] = 'You cannot join your own game';
$L['checkers_err_access'] = 'Access denied';
$L['checkers_err_illegal'] = 'Illegal move';
$L['checkers_err_unknown'] = 'Error';
$L['checkers_err_csrf'] = 'Security error. Please refresh the page.';
$L['checkers_err_not_ai_turn'] = 'It is not the computer\'s turn';

$L['checkers_my_title'] = 'My Games';
$L['checkers_my_empty'] = 'No games yet';
$L['checkers_my_hint'] = 'Cancelling a game in "Waiting" status has no rating impact. Cancelling an active game counts as a loss.';
$L['checkers_abandoned'] = 'Game cancelled';
$L['checkers_active_slots'] = 'Active slots';
$L['checkers_col_mode'] = 'Mode';
$L['checkers_col_status'] = 'Status';
$L['checkers_col_updated'] = 'Updated';
$L['checkers_confirm_abandon'] = 'Cancel this game?';
$L['checkers_confirm_surrender'] = 'Resign?';

$L['checkers_legend_white'] = 'White (you vs AI)';
$L['checkers_legend_black'] = 'Black';
$L['checkers_legend_king'] = 'King';
$L['checkers_hint'] = 'Click your piece, then click the destination square. Capturing is mandatory.';
$L['checkers_open_hint'] = 'List of open PvP games';
$L['checkers_stats_hint'] = 'Your statistics';

$L['checkers_admin_title'] = 'Checkers — Admin';
$L['checkers_admin_deleted'] = 'Game deleted.';
$L['checkers_admin_purged'] = 'Finished games removed:';
$L['checkers_admin_purge'] = 'Purge finished games';
$L['checkers_admin_purge_confirm'] = 'Delete all finished games?';
$L['checkers_admin_winner'] = 'Winner';
$L['checkers_admin_top'] = 'Top by rating';
$L['checkers_stats_rating'] = 'Rating';