<?php



defined('COT_CODE') or die('Wrong URL');

// Подключаем, если есть файл  в подкаталоге плагина с функциями вынесеными в отдельный файл functions.имяплагина.php
//require_once cot_incfile('userseditor', 'plug');

//global $db, $db_config, $db_userseditor;

//$u_list = $db->query("SELECT * FROM $db_userseditor ")->fetchAll();

//foreach ($u_list as $u_data ){
// Устанавливаем пользователям уровень по умолчанию для этого пользователя в основных базах групп.
//   um_gropus_idu($u_data['user_id'], um_string_to_massive($u_data['groups_default']));
//}

//$db->query("DROP TABLE IF EXISTS `cot_userseditor`");
//cot::$db->query('DROP TABLE IF EXISTS ' . cot::$db->quoteTableName(cot::$db->userseditor));
