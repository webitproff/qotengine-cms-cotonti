<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=market.tags
 * Tags=market.tpl:{MARKET_REVIEWS_COUNT},{MARKET_REVIEWS_URL},{MARKET_REVIEWS}
 * [END_COT_EXT]
 */
 
/**
 * page tags for market.tpl
 * Filename: marketreviews.market.tags.php
 * @package marketreviews
 * @version 1.0.0
 * @author webitprof
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 
defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('marketreviews', 'plug');

$fieldmrkt_id = (int)$item['fieldmrkt_id'];
$page_reviews = cot_marketreviews_list($fieldmrkt_id, $cfg['plugin']['marketreviews']['pageall']);
$page_reviews_count = cot::$db->query("SELECT COUNT(*) FROM $db_marketreviews WHERE item_pageid = ?", [$fieldmrkt_id])->fetchColumn();
$page_reviews_url = empty($item['fieldmrkt_alias'])
    ? cot_url('market', ['c' => $item['fieldmrkt_cat'], 'id' => $fieldmrkt_id], '', true)
    : cot_url('market', ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']], '', true);

$t->assign([
    'MARKET_REVIEWS' => $page_reviews,
    'MARKET_REVIEWS_COUNT' => $page_reviews_count,
    'MARKET_REVIEWS_URL' => $page_reviews_url,
]);


// в образовательных целях
// Рейтинги для карточки товара (префикс MARKET_ как в tpl)
/* $scores = cot_get_marketreview_scores($fieldmrkt_id);

$avg = ($scores['total']['count'] > 0)
    ? round($scores['stars']['summ'] / $scores['total']['count'], 1)
    : 0;

$t->assign([
    'MARKET_REVIEWS_STARS_SUMM'     => $scores['stars']['summ'],
    'MARKET_REVIEWS_TOTAL_COUNT'    => $scores['total']['count'],
    'MARKET_REVIEWS_AVG_STARS'      => $avg,
    'MARKET_REVIEWS_AVG_STARS_HTML' => cot_generate_stars_market((int) floor($avg)),
]);
 */