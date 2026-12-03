<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=forums.topic.delete.done
 * [END_COT_EXT]
 */
/**
 * featuredproductstopic.forums.topic.delete.done.php - Registration of hooks in the system core to connect the logic of our file to the declared hook or hooks. File for the Plugin Featured Products from Market PRO in Topic of Forums Module
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductstopic.forums.topic.delete.done.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

global $db, $db_featured_prds_topic, $id;

if ($id > 0)
{
    $db->delete($db_featured_prds_topic, "fpft_from_id = ? OR fpft_to_id = ?", [$id, $id]);
}