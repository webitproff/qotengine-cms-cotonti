<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=market.delete.done
 * [END_COT_EXT]
 */
/**
 * featuredtopicsmarket.market.delete.done.php - Delete links on product delete
 *
 * featuredtopicsmarket plugin for Cotonti v.1, PHP 8.5+
 * Filename: featuredtopicsmarket.market.delete.done.php
 *
 * Date: Oct 13Th, 2026
 * @package featuredtopicsmarket
 * @version 2.7.9
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 

defined('COT_CODE') or die('Wrong URL');
// ну и лох. это твоя болезнь, вечно забываешь!
require_once cot_incfile('featuredtopicsmarket', 'plug');
/*
 * $id — параметр метода MarketControlService::delete(), доступен как
 * локальная переменная, потому что этот файл инклюдится внутри метода.
 * global $id использовать НЕЛЬЗЯ — перезапишет параметр глобальным.
 */

$productId = (int)$id;

if ($productId > 0) {
    Cot::$db->delete(
        Cot::$db->featured_topics_market,
        'rtm_from_id = ? OR rtm_to_id = ?',
        [$productId, $productId]
    );
}






/* 
todo
Найти и удалить строки:
php

$table_topics = $db_x . 'featured_topics_market';
$table_recommended = $db_x . 'featured_topics_market';
$db_featured_topics_market = $db_x . 'featured_topics_market';

В SQL-запросах заменить $table_topics / $table_recommended / $db_featured_topics_market на:
php

Cot::$db->featured_topics_market */