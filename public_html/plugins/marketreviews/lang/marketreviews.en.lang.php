<?php
/**
 * Market PRO Reviews plugin - English Language file
 *
 * Filename: marketreviews.en.lang.php
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4 
 *
 * Placement: plugins/marketreviews/lang/marketreviews.en.lang.php
 * Description: Languages Skin Strings - Custom theme localization file for the English interface 
 * Created: 01 Feb 2026  
 * Updated: 08 Oct 2026 
 *
 * @package marketreviews
 * @version 1.0.1
 * @author webitprof
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL.');


// ========================
// MODULE INFORMATION (ADMIN)
// ========================
$L['info_name']  = 'Product Reviews for Market PRO module';
$L['info_desc']  = 'Plugin for adding reviews to products of the Market PRO module';
$L['info_notes'] = 'More about the plugin: <a href="https://abuyfile.com/ru/market/cotonti/plugs/marketreviews" target="_blank">Market Reviews</a>.';

$L['marketreviews_title'] = 'Product Reviews';
$L['marketreviews_desc'] = 'Ratings, reviews and impressions from users and buyers on marketplace products of <span class="fw-bold">"' . Cot::$cfg['maintitle'] . '"</span>, which community members used after purchase.';

$L['marketreviews_all_reviews_page_metadescrtext'] = 'Ratings, reviews and impressions from users and buyers on marketplace products of "' . Cot::$cfg['maintitle'] . '", which community members used after purchase.';



/**
 * Module Configuration
 */
$L['cfg_pageall'] = 'Display all reviews on the product card page';
$L['cfg_reviews_per_page'] = 'Number of reviews per list page';


/**
 * Interface Labels
 */
$L['marketreviews_pageRatingValue'] = 'Rating based on reviews';
$L['marketreviews_pageCountReviewsTotalValue'] = 'Total reviews';
$L['marketreviews_pageCountStarsTotalValue'] = 'Stars received';
$L['marketreviews_pageAverageRatingValue'] = 'Average rating';
$L['marketreviews_text'] = 'Review text';
$L['marketreviews_score'] = 'Rating';
$L['marketreviews_review'] = 'Review';
$L['marketreviews_review_to_product_item'] = 'Product review';

$L['marketreviews_no_reviews'] = 'No reviews yet';
$L['marketreviews_add_review'] = 'Add a product review';
$L['marketreviews_edit_review'] = 'Edit review';
$L['marketreviews_user'] = 'User';
$L['marketreviews_maintitle'] = 'Product review title';
$L['marketreviews_all_reviews'] = 'All product reviews';
$L['marketreviews_all_reviews_fieldmrkt_title'] = 'All Product Reviews';
$L['marketreviews_all_reviews_page_desc'] = 'All user ratings and reviews for products on <span class="fw-bold">"' . Cot::$cfg['maintitle'] . '"</span> that were posted by community members';

$L['marketreviews_all_users'] = 'All users';
$L['marketreviews_all_categories'] = 'All categories';
$L['marketreviews_date'] = 'Post date';
$L['marketreviews_author'] = 'Review author';
$L['marketreviews_author unknown'] = 'Unknown';
$L['marketreviews_page'] = 'Product';
$L['marketreviews_categories'] = 'Categories';
$L['marketreviews_category'] = 'Category';
$L['marketreviews_search'] = 'Search';
$L['marketreviews_search_reviews'] = 'Search reviews';
$L['marketreviews_search_user'] = 'Search by user';
$L['marketreviews_sort'] = 'Sorting';
$L['marketreviews_mostrecent'] = 'Most recent';
$L['marketreviews_dateasc'] = 'By date (ascending)';
$L['marketreviews_datedesc'] = 'By date (descending)';
$L['marketreviews_scoreasc'] = 'By rating (ascending)';
$L['marketreviews_scoredesc'] = 'By rating (descending)';
$L['marketreviews_last_index'] = 'Latest product reviews';
$L['marketreviews_view_all'] = 'View all reviews';

/**
 * Complaints Interface
 */
$L['marketreviews_submit_complaint'] = 'Report';
$L['marketreviews_complaints'] = 'Review complaints';
$L['marketreviews_complaint_already_submitted'] = 'You have already submitted a complaint about this review. The administrator has been notified and will make a decision on the complaint.';
$L['marketreviews_no_complaints'] = 'No complaints';
$L['marketreviews_complaint_id'] = 'Complaint ID';
$L['marketreviews_complaint_text'] = 'Complaint text';
$L['marketreviews_complaint_user'] = 'Reported by';
$L['marketreviews_complaint_author'] = 'Complaint author';
$L['marketreviews_complaint_date'] = 'Complaint date';
$L['marketreviews_complaint_reason'] = 'Complaint reason';
$L['marketreviews_file_complaint'] = 'Report a review';
$L['marketreviews_complaint_approve_url'] = 'Link to approve complaint';
$L['marketreviews_complaint_reject_url'] = 'Link to reject complaint';
$L['marketreviews_complaint_direct_url'] = 'View complaint';
$L['marketreviews_complaint_view_url'] = 'Complaint link';

/**
 * Actions and Buttons
 */
$L['marketreviews_actions'] = 'Actions';
$L['marketreviews_approve'] = 'Approve';
$L['marketreviews_reject'] = 'Reject';
$L['marketreviews_submit'] = 'Submit';
$L['Add'] = 'Add';
$L['Edit'] = 'Edit';
$L['Delete'] = 'Delete';
$L['Close'] = 'Close';
$L['Cancel'] = 'Cancel';
$L['marketreviews_Editing'] = 'Editing review';
$L['marketreviews_Editing_Save'] = 'Save changes';
$L['marketreviews_delete_confirm'] = 'Delete confirmation';
$L['marketreviews_delete_confirm_message'] = 'Are you sure you want to delete this review?';

/**
 * Notifications
 */
$L['marketreviews_new_review'] = 'New review';
$L['marketreviews_new_review_body'] = 'A new review has been added';
$L['marketreviews_updated_review'] = 'Review updated';
$L['marketreviews_updated_review_body'] = 'The review has been updated';
$L['marketreviews_deleted_review'] = 'Review deleted';
$L['marketreviews_deleted_review_body'] = 'The review has been deleted';
$L['marketreviews_new_complaint'] = 'New complaint';
$L['marketreviews_new_complaint_body'] = 'A new complaint about a review has been received';
$L['marketreviews_complaint_admin_url'] = 'Complaints list';
$L['marketreviews_review_url'] = 'Review link';
/**
 * Success Messages
 */
$L['marketreviews_success_added'] = 'Review successfully added';
$L['marketreviews_success_updated'] = 'Review successfully edited';
$L['marketreviews_success_deleted'] = 'Review successfully deleted';
$L['marketreviews_complaint_submitted'] = 'Complaint successfully submitted';
$L['marketreviews_complaint_processed'] = 'Complaint processed';

/**
 * Error Messages
 */
$L['marketreviews_error_invalidpage'] = 'The specified page is invalid';
$L['marketreviews_error_invaliduser'] = 'The selected user is invalid';
$L['marketreviews_error_nouserselected'] = 'No user selected';
$L['marketreviews_error_exists'] = 'Review already exists';
$L['marketreviews_error_emptytext'] = 'Review cannot be empty';
$L['marketreviews_error_emptyscore'] = 'Please specify a rating';
$L['marketreviews_error_invalidreview'] = 'Invalid review';
$L['marketreviews_err_title'] = 'Title is required';
$L['marketreviews_error_no_access'] = 'Access denied';
$L['marketreviews_no_access_category'] = 'No access to this category';
$L['marketreviews_error_empty_complaint_text'] = 'Complaint text cannot be empty';
$L['marketreviews_error_complaint_exists'] = 'You have already submitted a complaint about this review';

/**
 * Score Values and Titles
 */
$L['marketreviews_score_values'] = [1, 2, 3, 4, 5];
$L['marketreviews_score_titles'] = [
    '1 star (Extremely negative)',
    '2 stars (Poor)',
    '3 stars (Neutral)',
    '4 stars (Good)',
    '5 stars (Excellent)'
];


$L['marketreviews_add_answer'] = 'Add answer';
$L['marketreviews_editing_answer'] = 'Editing answer';
$L['marketreviews_update_answer'] = 'Save';
$L['marketreviews_submit_answer'] = 'Submit answer';
$L['marketreviews_answers'] = 'Answers to review';
$L['marketreviews_owner_answer'] = 'Answered to review';
$L['marketreviews_new_answer'] = 'New answer to review';
$L['marketreviews_your_answers_review'] = 'You can write an answer to the review';
$L['marketreviews_editing_your_answer'] = 'Editing the text of your answer to the review';
$L['marketreviews_text_answers'] = 'Text of your answer to the review';
$L['marketreviews_new_answer_body'] = 'A new answer to the review has been added:';
$L['marketreviews_error_answer_already_exists'] = 'You have already left an answer to this review';
$L['marketreviews_error_invalidanswer'] = 'Invalid answer ID';
$L['marketreviews_success_answer_added'] = 'Answer successfully added';
$L['marketreviews_success_answer_updated'] = 'Answer successfully updated';
$L['marketreviews_success_answer_deleted'] = 'Answer successfully deleted';
$L['marketreviews_delete_answer_confirm'] = 'Delete answer confirmation';
$L['marketreviews_delete_answer_confirm_message'] = 'Are you sure you want to delete this answer?';

$L['marketreviews_add_question'] = 'Add question';
$L['marketreviews_submit_question'] = 'Submit question';

$L['marketreviews_searchResetFilter'] = 'Reset filter';
$L['marketreviews_searchStartSearch'] = 'Start search';