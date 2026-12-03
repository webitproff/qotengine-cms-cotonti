<?php
/** 
 * Index36 - Theme for Cotonti
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4 
 * File: index36.ua.lang.php 
 * Placement: /themes/index36/index36.ua.lang.php 
 * Description: Languages Skin Strings - Користувацький файл локалізації теми для інтерфейсу українською мовою 
 * Created: 01 Feb 2026  
 * Updated: 30 Nov 2026 
 * Source code: https://github.com/webitproff/index36-cotonti-theme
 * Support & Help: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
 * 
 * @package index36 
 * @version 2.2.1  
 * @author webitproff 
 * @copyright (c) 2026 webitproff | https://github.com/webitproff 
 * @license BSD (Free using and distribution with saving copyrights)   
 */ 


defined('COT_CODE') or die('Wrong URL.');

/**
 * перевизначаємо сетап конфігурації того, що у нас в адмінці
 * Керування сайтом / Конфігурація / Заголовки та мета-теги 
*/
// global $cfg;
$useCfgFromLang = true; // використовувати значення конфігурації з файлу локалізації
if ($useCfgFromLang === true) {
    // Заголовок (Назва сайту)
    Cot::$cfg['maintitle'] = 'Заголовок сайту index36.uk.lang.php';
    // Підзаголовок (Опис сайту)
    Cot::$cfg['subtitle'] = 'Опис сайту з index36.uk.lang.php';
	// $cfg['market']['title'] = '';
	// $cfg['market']['description'] = '';
}


// USERS groups localization title
if (isset($cot_groups['7']['name']) && is_array($cot_groups)) {
	$cot_groups['7']['name'] = 'Замовники та учасники';
}

if (isset($cot_groups['4']['name']) && is_array($cot_groups)) {
	$cot_groups['4']['name'] = 'Фахівці';
}
// PAGE structure localization title
if (isset($structure['page']['news']) && is_array($structure['page']['news'])) {
    $structure['page']['news']['title'] = 'Новини проєкту';
    $structure['page']['news']['desc'] = 'Це опис категорії новин для української локалізації сайту у файлі теми';
}
if (isset($structure['page']['articles']) && is_array($structure['page']['articles'])) {
    $structure['page']['articles']['title'] = 'Статті проєкту';
    $structure['page']['articles']['desc'] = 'Це опис категорії статей для української локалізації сайту у файлі теми';
}

// Підвантажувати рядки ТІЛЬКИ на головній сторінці (index)
// Головна сторінка визначається як: ?e=index  АБО відсутність параметра e
// $ext = $_GET['e'] ?? 'index'; або $ext = Cot::$env['ext'] ?? 'index';
$ext = Cot::$env['ext'] ?? 'index';
if ($ext === 'index') {
    $L['Index36_indexWeCanHelp'] = 'Чим ми можемо вам допомогти?';
    $L['Index36_indexPopularSearched'] = 'Популярне в пошуку';
	
    /* Популярні запити для селектора області пошуку.
       По 5 штук на кожну область: market / page / forums / comments. */

    // Маркет
    $L['Index36_indexPopularMarketRQ1']   = 'Freelance';
    $L['Index36_indexPopularMarketRQ2']   = 'HybridAuth';
    $L['Index36_indexPopularMarketRQ3']   = 'Filter';
    $L['Index36_indexPopularMarketRQ4']   = 'Тема';
    $L['Index36_indexPopularMarketRQ5']   = 'послуги';

    // Статті та сторінки
    $L['Index36_indexPopularPageRQ1']     = 'Керівництво';
    $L['Index36_indexPopularPageRQ2']     = 'Hook';
    $L['Index36_indexPopularPageRQ3']     = 'TPL';
    $L['Index36_indexPopularPageRQ4']     = 'Cotonti';
    $L['Index36_indexPopularPageRQ5']     = 'Шаблони';

    // Форуми
    $L['Index36_indexPopularForumsRQ1']   = 'Cotonti';
    $L['Index36_indexPopularForumsRQ2']   = 'PHP 8.5';
    $L['Index36_indexPopularForumsRQ3']   = 'Теги';
    $L['Index36_indexPopularForumsRQ4']   = 'Потрібна допомога';
    $L['Index36_indexPopularForumsRQ5']   = 'Помилка';

    // Коментарі
    $L['Index36_indexPopularCommentsRQ1'] = 'Дякую';
    $L['Index36_indexPopularCommentsRQ2'] = 'Питання';
    $L['Index36_indexPopularCommentsRQ3'] = 'Баг';
    $L['Index36_indexPopularCommentsRQ4'] = 'Рішення';
    $L['Index36_indexPopularCommentsRQ5'] = 'Підкажіть';
	
    // Відгуки до товарів
    $L['Index36_indexPopularReviewsRQ1'] = 'Дякую';
    $L['Index36_indexPopularReviewsRQ2'] = 'Рекомендую';
    $L['Index36_indexPopularReviewsRQ3'] = 'Обман';
    $L['Index36_indexPopularReviewsRQ4'] = 'Не працює';
    $L['Index36_indexPopularReviewsRQ5'] = 'Брак';
	
    $L['Index36_indexGetStart'] = 'Перше знайомство з Cotonti';
    $L['Index36_indexGtStQ1'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Що таке Cotonti?';
    $L['Index36_indexGtStA1'] = 'Це основа, на якій розробник може будувати різні CMS, від сайту-візитки до соціальної мережі';
    $L['Index36_indexGtStQ2'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Що може Cotonti?';
    $L['Index36_indexGtStA2'] = '<p>Якщо наочно — уявіть, що з гаража виїжджає тюнінгована прокачана тачка після реконструкції та модернізації, і це ваше авто.</p>
    <p>А пару місяців тому ви пригнали машину одразу з конвеєра або взагалі металобрухт. </p>';
    $L['Index36_indexGtStQ3'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Для кого Cotonti?';
    $L['Index36_indexGtStA3'] = '<p>Якщо дивитися на етапі розробки — то насамперед для розробників сайтів на PHP. </p><p>Якщо дивитися на етапі адміністрування, як на готовий сайт — розбереться будь-хто, хто може опанувати смартфон.</p>';
    $L['Index36_indexGtStQ4'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  А якщо я новачок?';
    $L['Index36_indexGtStA4'] = '<p>Поріг входження присутній, хоча б у вигляді здатності читати найпростіший код у кілька рядків.</p><p>Можна навчитися достатньо швидко й самостійно, використовуючи документацію та задаючи питання на форумі.</p>';

    $L['Index36_indexDownApp'] = 'Cotonti - завантажити застосунки';
    $L['Index36_indexDwnApQ1'] = '<i class="fa-solid fa-compact-disc fa-xl me-3"></i> Установчий пакет на GitHub';
    $L['Index36_indexDwnApA1'] = '<p>Актуальний вихідний код Cotonti завжди <a href="https://github.com/Cotonti/Cotonti" target="_blank" class="badge rounded border bg-warning border-dark fw-bold text-dark link-light" title="Завантажити установчий архів Cotonti CMS/CMF">доступний за посиланням</a></p>';
    $L['Index36_indexDwnApQ2'] = '<i class="fa-solid fa-puzzle-piece fa-xl me-3"></i> Модулі та плагіни завантажити';
    $L['Index36_indexDwnApA2'] = '<p>Відвідайте <a href="https://abuyfile.com/ru/market" target="_blank" class="fw-bold" title="маркетплейс розширень і шаблонів тем для Cotonti CMS/CMF">маркетплейс розширень і шаблонів тем</a> сайту для CMF Cotonti.</p>
    <p>Ви зможете ознайомитися з кожним, завантажити безкоштовно або замовити платну переробку застосунку саме під ваші потреби.</p>';
    $L['Index36_indexDwnApQ3'] = '<i class="fa-solid fa-battery-three-quarters fa-xl me-3"></i> Сховище безкоштовних розробок';
    $L['Index36_indexDwnApA3'] = 'Плагіни та модулі, шаблони сайтів і їх актуальний вихідний код зібрані в репозиторіях на <a href="https://github.com/webitproff?tab=repositories" target="_blank" class="fw-bold" title="Завантажити плагіни та модулі, шаблони й скрипти для Cotonti CMF">GitHub</a></p>';
    $L['Index36_indexDwnApQ4'] = '<i class="fa-solid fa-headset fa-xl me-3"></i> Підтримка користувачів Cotonti';
    $L['Index36_indexDwnApA4'] = '<p>Вам обов\'язково допоможуть і безкоштовно. Потрібно лише докласти зусиль, щоб скласти предметне й ґрунтовне питання, аби поставити його  <a href="https://abuyfile.com/ru/forums/cotonti" target="_blank" class="fw-bold" title="форум підтримки користувачів і допомога з Cotonti">на форумі спільноти на нашому сайті!</a></p>';
    $L['Index36_indexDwnApQ5'] = '<i class="fa-solid fa-book-atlas fa-xl me-3"></i> Керівництво користувача та документація з Cotonti CMF';
    $L['Index36_indexDwnApA5'] = '<p><i class="fa-solid fa-building-circle-arrow-right fa-xl me-3 text-success"></i>Користувацька оновлювана документація <a href="https://abuyfile.com/ru/cotonti" target="_blank" class="fw-bold" title="Документація Cotonti"> на сайті приватних розробників і ентузіастів, які активно підтримують Cotonti!</a></p><hr><i class="fa-solid fa-building-flag fa-xl me-3"></i><p>Офіційна документація <a href="https://www.cotonti.com/docs/" target="_blank" class="fw-bold" title="форум і документація офіційного Cotonti"> на офіційному сайті від перших розробників</a>, які жодним чином не пов\'язані з поточною командою!</p>';
}
$L['Index36_BackToTop'] = 'Повернутися нагору';
/* Mega menu in header.tpl */

$L['Index36_nav_more_btn'] = '«Ще»';

$L['Index36_mega_col_tools_title']    = 'Швидкий доступ';
$L['Index36_item_search_title']       = 'Пошук';
$L['Index36_item_search_desc']        = 'Шукати за ключовими словами в розділах сайту';
$L['Index36_item_market_title']       = 'Ринок';
$L['Index36_item_market_desc']        = 'Товари, вітрини, продавці';
$L['Index36_item_market_title']       = 'Ринок';
$L['Index36_item_market_desc']        = 'Товари, вітрини, продавці';
$L['Index36_item_forums_title']       = 'Форуми';
$L['Index36_item_forums_desc']        = 'Популярні та актуальні теми обговорення';


$L['Index36_title_buyers'] = '«Покупцям»';
$L['Index36_item_discounts_title'] = 'Знижки та акції';
$L['Index36_item_discounts_desc'] = 'Спеціальні пропозиції';
$L['Index36_item_delivery_title'] = 'Доставка та оплата';
$L['Index36_item_delivery_desc'] = 'Способи та терміни';
$L['Index36_item_guarantees_title'] = 'Гарантії';
$L['Index36_item_guarantees_desc'] = 'Повернення та якість';

$L['Index36_title_company'] = '«Компанія»';
$L['Index36_item_about_title'] = 'Про нас';
$L['Index36_item_about_desc'] = 'Наша історія';
$L['Index36_item_blog_title'] = 'Блог';
$L['Index36_item_blog_desc'] = 'Новини та статті';
$L['Index36_item_partners_title'] = 'Партнерам';
$L['Index36_item_partners_desc'] = 'Співпраця';

$L['Index36_aside_badge'] = '«Рекомендуємо» — плашка';
$L['Index36_aside_title'] = '«Популярне прямо зараз»';
$L['Index36_aside_text'] = 'Короткий текст-запрошення — 1–2 рядки про розділ, на який веде кнопка нижче.';
$L['Index36_aside_btn'] = 'Відкрити';

$L['Index36_Username'] = 'Нікнейм користувача';  
$L['Index36_Account'] = 'Акаунт';
$L['Index36_passkey'] = 'Пароль користувача';
$L['Index36_passCurrent'] = 'Пароль поточний';
$L['Index36_passNew'] = 'Пароль новий';
$L['Index36_passNewRepeat'] = 'Пароль новий повторно';
$L['Index36_emailCurrentOnly'] = 'Email (для підтвердження)';
$L['Index36_emailCurrentRecover'] = 'Email (тільки чинний)';
$L['Index36_captchaVerify'] = 'Арифметика для не-ботів';
$L['Index36_captchaAnswer'] = 'Введіть результат';
$L['Index36_public_profile_page'] = 'Публічний профіль на сайті';
$L['Index36_public_profile_set_data'] = 'Налаштування профілю та дані';
$L['Index36_noticesLinkTitle'] = 'Повідомлення системи';

$L['Index36_footer_php_version'] = 'Версія PHP';
$L['Index36_footer_legacy_mode'] = 'Режим сумісності "legacyMode"';
$L['Index36_footer_legacy_mode_on'] = '<span class="text-bg-danger fw-semibold"> Увімкнено. Можливі проблеми </span>';
$L['Index36_footer_legacy_mode_off'] = '<span class="text-bg-success fw-semibold"> Вимкнено! Це добре! </span>';
$L['Index36_footer_engine'] = 'Рушій сайту';
$L['Index36_footer_cotonti'] = 'Cotonti';
$L['Index36_footer_cotonti_tooltip'] = 'Cotonti — це сучасний PHP-фреймворк для веброзробки гнучких CMS, від візиток до порталів.';
$L['Index36_footer_core_version'] = 'Версія ядра';
$L['Index36_footer_db_version'] = 'Версія БД';
$L['Index36_footer_creation_time'] = 'Час генерації';
$L['Index36_footer_hooks_fired'] = 'Запущено хуків';
$L['Index36_footer_sql_statistics'] = 'Статистика SQL';
$L['Index36_footer_download_index36'] = 'Шаблон сайту <strong>«Index36»</strong> завантажити безкоштовно';
$L['Index36_footer_download_index36_title'] = 'Шаблон сайту «Index36» завантажити безкоштовно';


$L['Index36_pageInformation'] = 'Інформація про сторінку';
$L['Index36_pageDateCreated'] = 'Сторінку створено';
$L['Index36_pageDescriptionShort'] = 'Короткий опис';
$L['Index36_pageDescriptionFullContent'] = 'Повний опис вмісту';

$L['Index36_page_owner_profile_page'] = 'Публічний профіль';
$L['Index36_page_owner_profile_page_hint'] = 'Відкрити публічну сторінку користувача, який є автором цього матеріалу';

$L['Index36_pageFormNoticeTitle'] = 'Форма редагування статті';
$L['Index36_pageFormNoticeContent'] = 'Відредагуйте та заповніть поля форми з даними сторінки. Після цього ви можете опублікувати матеріал, надіслати на модерацію або зберегти в чернетках.';
$L['Index36_PFS_hint'] = 'для вставки в текст (повного опису статті)';
$L['Index36_PFS_myFiles_Title'] = 'Менеджер моїх файлів';
$L['Index36_pageFiles'] = 'Файли. Прикріплення, вставка.';
$L['Index36_pageSeoMeta'] = 'SEO, Meta';
$L['Index36_pageLocalFileByURL'] = 'Прикріпити локальний файл за посиланням';
$L['Index36_pageDateTerms'] = 'Дати та терміни';
$L['Index36_pageAnotherData'] = 'Інші дані';
$L['Index36_pageKeyControlPoints'] = 'Ключові точки керування';

$L['Index36_pageSearch'] = 'Пошук за статтями';
$L['Index36_pageStructureCats'] = 'Категорії та рубрики';
$L['Index36_pageStructureCatsAdmin'] = 'Редагувати категорії та рубрики';
$L['Index36_pageConfigModule'] = 'Конфігурація модуля Pages';
$L['Index36_pageConfigModuleAdmin'] = 'Редагувати конфігурацію модуля Pages';
$L['Index36_pageExtrafields'] = 'Екстраполя модуля Pages';
$L['Index36_pageExtrafieldsAdmin'] = 'Редагувати екстраполя модуля Pages';
$L['Index36_pageAdminModule'] = 'Адміністрування модуля';
$L['Index36_pageModerate'] = 'Модерація сторінок';

$L['Index36_forumSearch'] = 'Пошук за форумами';
$L['Index36_forumStructureCats'] = 'Структура розділів';
$L['Index36_forumStructureCatsAdmin'] = 'Редагувати категорії та рубрики форумів';
$L['Index36_forumConfigModule'] = 'Конфігурація модуля Forums';
$L['Index36_forumConfigModuleAdmin'] = 'Редагувати конфігурацію модуля Forums';
$L['Index36_forumTopicExtrafields'] = 'Екстраполя топіків';
$L['Index36_forumTopicExtrafieldsAdmin'] = 'Редагувати екстраполя топіків модуля Forums';
$L['Index36_forumPostExtrafields'] = 'Екстраполя постів';
$L['Index36_forumPostExtrafieldsAdmin'] = 'Редагувати екстраполя постів модуля Forums';
$L['Index36_forumAdminModule'] = 'Адміністрування модуля';
$L['Index36_forumLastTopics'] = 'Останні топіки';

$L['Index36_userConfigModule'] = 'Конфігурація модуля Users';
$L['Index36_userConfigModuleAdmin'] = 'Редагувати конфігурацію модуля Users';
$L['Index36_userExtrafields'] = 'Екстраполя модуля Users';
$L['Index36_userExtrafieldsAdmin'] = 'Редагувати екстраполя модуля Users';
$L['Index36_userGrpRights'] = 'Конфігурація груп і прав';
$L['Index36_userAdminModule'] = 'Адміністрування модуля';
$L['Index36_usersProfile'] = 'Профіль';
$L['Index36_usersSendPM'] = 'Повідомлення';
$L['Index36_usersPostCount'] = 'Постів на форумах';
$L['Index36_usersLogCount'] = 'Авторизацій на сайті';
$L['Index36_usersProfileBG'] = 'Background Profile';
$L['Index36_usersJoined'] = 'З нами з';


$L['Index36_pageListIconHelp'] = 'Допомога та довідка';
$L['Index36_pageListIconHelpContent'] = 'Текст вашої довідки для користувачів. Відредагуйте рядок із ключем <code>pageListIconHelpContent</code> у файлі локалізації теми <strong>"Index36"</strong>';

$L['Index36_mainContent'] = 'Основний вміст';
$L['Index36_basicInfo'] = 'Основна інформація';
$L['Index36_pageContent'] = 'Вміст сторінки';
$L['Index36_parametersPageSyst'] = 'SEO-параметри сторінки та системні налаштування';
$L['Index36_publMangmt'] = 'Публікація та керування';
$L['Index36_pageByEachContent'] = 'Посторінковий вміст статті';

$L['Index36_page_moderator'] = 'Модератор розділу';


$L['Index36_period']       = 'Період';
$L['Index36_periodStart']  = 'Починаючи з';
$L['Index36_periodEnd']    = 'Включно до';
$L['Index36_searchFilters'] = 'Фільтри';
$L['Index36_searchReserFilter'] = 'Скинути фільтр';
$L['Index36_searchStartSearch'] = 'Почати пошук';



// SIDEBAR TABS
$L['Index36_tabPages'] = 'Сторінки, статті та новини';
$L['Index36_tabPlgTolls'] = 'Інструменти та плагіни';

$L['Index36_blank_temporary_example_title'] = '<i class="fa-regular fa-star fa-lg me-2"></i>Заголовок-заготовка';
$L['Index36_blank_temporary_example_desc'] = ''
    . '<i class="fa-solid fa-info-circle fa-xl me-3"></i>'
    . 'Опис як <span class="text-danger fw-semibold">приклад заповнення</span>. '
    . '<span class="text-primary fw-semibold">Приклад</span> текстового вмісту '
    . '<span class="text-success fw-semibold">для подальшого </span> '
    . '<span class="text-warning fw-semibold">налаштування</span> шаблону '
    . '<a href="https://github.com/webitproff/index36-cotonti-theme" target="_blank" '
    . 'title="Завантажити шаблон для Cotonti CMF безкоштовно"><strong>"Index36"</strong></a>.'
    . '<hr class="my-2"> '
    . '<p><i class="fa-solid fa-edit fa-xl me-3"></i> '
    . 'Ви можете редагувати шаблон на власний розсуд і так, як вам подобається. '
    . 'Якщо у вас немає на це часу або потрібних знань — '
    . 'ви завжди можете замовити адаптацію шаблону сайту, '
    . 'написавши мені через контакти на '
    . '<a href="https://github.com/webitproff" target="_blank" class="fw-bold" '
    . 'title="Контакти розробника на GitHub">GitHub</a> або '
    . '<a href="https://abuyfile.com/ru/users/webitproff" class="fw-bold link-success" '
    . 'title="Контакти розробника">особистим повідомленням на публічній сторінці</a> '
    . 'сайту маркетплейсу цифрових товарів</p>';

$L['msg404_title'] = 'Ой. Сторінку не знайдено. (404)';
$L['msg404_body'] = 'Сторінка, яку ви шукаєте, ймовірно застаріла й більше недоступна. Будь ласка, поверніться на головну або скористайтеся пошуком';
$L['Index36_BackToHome'] = 'На Головну';


$L['Index36_debug_tpl_note_1'] = 'Функція з файлу';
$L['Index36_debug_tpl_note_2'] = 'виводить абсолютну адресу шаблону та показує це повідомлення <strong>тільки супер-адміністраторам.</strong>';
$L['Index36_debug_tpl_note_3'] = 'Це дозволяє уникнути плутанини під час редагування шаблонів.';
$L['Index36_path_current_tpl'] = 'Шлях поточного шаблону (tpl-файлу)';
$L['cotcp_path_current_tpl']   = $L['Index36_path_current_tpl'];

// ====================================================
// якщо плагін не має файлу виду plugincode.global.php
// щоб не чіпляти на глобальний хук файли/рядки локалізації
// самого плагіна — пишемо їх тут,
// щоб показати, наприклад, у посиланнях меню
// ----------------------------------------------------
$L['Index36_games'] = 'Грати онлайн';

$L['battleship_title'] = 'Морський бій';
$L['battleship_subtitle'] = 'Проти комп\'ютера та PvP між авторизованими користувачами. Розставте флот, знайдіть кораблі суперника й потопіть їх першими';

$L['chess_title'] = 'Шахи';
$L['chess_subtitle'] = 'Шахи — гра з комп\'ютером або між зареєстрованими гравцями, годинники, чат, звуки, довідка та правила';

$L['checkers_title']    = 'Руські шашки';
$L['checkers_subtitle'] = 'Класичні руські шашки — проти комп\'ютера або зареєстрованого гравця';