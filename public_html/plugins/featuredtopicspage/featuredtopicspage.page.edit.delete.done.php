<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.delete.done
 * [END_COT_EXT]
 */
/**
 * featuredtopicspage.page.edit.delete.done.php - Delete links on article delete
 *
 * featuredtopicspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredtopicspage/featuredtopicspage.page.edit.delete.done.php
 *
 * Date: Jan 25Th, 2026
 * @package featuredtopicspage
 * @version 2.7.8
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

global $db, $db_x, $id;

$article_id = (int)$id;
if ($article_id > 0) {
    // Явно собираем имя таблицы: в момент удаления статьи переменная
    // $db_featured_topics_page из других хуков недоступна, поэтому
    // формируем её здесь заново.
    $db_featured_topics_page = $db_x . 'featured_topics_page';

    $db->delete(
        $db_featured_topics_page,
        "fftp_from_id = ? OR fftp_to_id = ?",
        [$article_id, $article_id]
    );
}