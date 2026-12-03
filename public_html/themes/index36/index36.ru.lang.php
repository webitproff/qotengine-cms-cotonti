<?php
/** 
 * Index36 - Theme for Cotonti
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4 
 * File: index36.ru.lang.php 
 * Placement: /themes/index36/index36.ru.lang.php 
 * Description: Languages Skin Strings - Пользовательский файл локализации темы для интерфейса на русском языке 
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
 * переопределяем сетап конфигурации того, что у нас в админке
 * Управление сайтом / Конфигурация / Заголовки и мета-теги 
*/
// global $cfg;
$useCfgFromLang = true; // использовать значения конфигурации из файла локализации // Use configuration values from the localization file
if ($useCfgFromLang === true) {
    // Заголовок (Название сайта)
    Cot::$cfg['maintitle'] = 'Заголовок сайта index36.ru.lang.php';
    // Подзаголовок (Описание сайта)
    Cot::$cfg['subtitle'] = 'Описание сайта из index36.ru.lang.php';
	// $cfg['market']['title'] = '';
	// $cfg['market']['description'] = '';
}


// USERS groups localization title
if (isset($cot_groups['7']['name']) && is_array($cot_groups)) {
	$cot_groups['7']['name'] = 'Заказчики и участники';
}

if (isset($cot_groups['4']['name']) && is_array($cot_groups)) {
	$cot_groups['4']['name'] = 'Специалисты';
}
// PAGE structure localization title
if (isset($structure['page']['news']) && is_array($structure['page']['news'])) {
    $structure['page']['news']['title'] = 'Новости проекта';
    $structure['page']['news']['desc'] = 'Это описание категории новостей для русской локализации сайта в файле темы';
}
if (isset($structure['page']['articles']) && is_array($structure['page']['articles'])) {
    $structure['page']['articles']['title'] = 'Статьи проекта';
    $structure['page']['articles']['desc'] = 'Это описание категории статей для русской локализации сайта в файле темы';
}

// Подгружать строки ТОЛЬКО на главной странице (index)
// Главная страница определяется как: ?e=index  ИЛИ отсутствие параметра e
// $ext = $_GET['e'] ?? 'index'; или $ext = Cot::$env['ext'] ?? 'index';
$ext = Cot::$env['ext'] ?? 'index';
if ($ext === 'index') {
    $L['Index36_indexWeCanHelp'] = 'Кам мы можем вам помочь?';
    $L['Index36_indexPopularSearched'] = 'Популярное в поиске';
	
    /* Популярные запросы для селектора области поиска.
       По 5 штук на каждую область: market / page / forums / comments. */

    // Маркет
    $L['Index36_indexPopularMarketRQ1']   = 'Freelance';
    $L['Index36_indexPopularMarketRQ2']   = 'HybridAuth';
    $L['Index36_indexPopularMarketRQ3']   = 'Filter';
    $L['Index36_indexPopularMarketRQ4']   = 'Тема';
    $L['Index36_indexPopularMarketRQ5']   = 'услуги';

    // Статьи и страницы
    $L['Index36_indexPopularPageRQ1']     = 'Руководство';
    $L['Index36_indexPopularPageRQ2']     = 'Hook';
    $L['Index36_indexPopularPageRQ3']     = 'TPL';
    $L['Index36_indexPopularPageRQ4']     = 'Cotonti';
    $L['Index36_indexPopularPageRQ5']     = 'Шаблоны';

    // Форумы
    $L['Index36_indexPopularForumsRQ1']   = 'Cotonti';
    $L['Index36_indexPopularForumsRQ2']   = 'PHP 8.5';
    $L['Index36_indexPopularForumsRQ3']   = 'Теги';
    $L['Index36_indexPopularForumsRQ4']   = 'Нужна помощь';
    $L['Index36_indexPopularForumsRQ5']   = 'Ошибка';

    // Комментарии
    $L['Index36_indexPopularCommentsRQ1'] = 'Спасибо';
    $L['Index36_indexPopularCommentsRQ2'] = 'Вопрос';
    $L['Index36_indexPopularCommentsRQ3'] = 'Баг';
    $L['Index36_indexPopularCommentsRQ4'] = 'Решение';
    $L['Index36_indexPopularCommentsRQ5'] = 'Подскажите';
	
    // Отзывы к товарам
    $L['Index36_indexPopularReviewsRQ1'] = 'Спасибо';
    $L['Index36_indexPopularReviewsRQ2'] = 'Рекомендую';
    $L['Index36_indexPopularReviewsRQ3'] = 'Обман';
    $L['Index36_indexPopularReviewsRQ4'] = 'Не работает';
    $L['Index36_indexPopularReviewsRQ5'] = 'Брак';
	
    $L['Index36_indexGetStart'] = 'Первое знакомство с Cotonti';
    $L['Index36_indexGtStQ1'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Что такое Cotonti?';
    $L['Index36_indexGtStA1'] = 'Это основа, на чем, разработчик может строить разные CMS, от сайта визитки до социальной сети';
    $L['Index36_indexGtStQ2'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Что может Cotonti?';
    $L['Index36_indexGtStA2'] = '<p>Если наглядно, - представьте из гаража выезжяет тюнингованная прокачанная тачка после реконструкции и модернизации, и это ваше авто.</p>
    <p>А пару месяцев назад, вы пригнали машину сразу с конвейера или вообще металлолом. </p>';
    $L['Index36_indexGtStQ3'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Для кого Cotonti?';
    $L['Index36_indexGtStA3'] = '<p>Если смотреть на этапе разработки - то прежде всего для разработчиков сайтов на PHP. </p><p>Если смотреть на этапе администрирования, как на готовый сайт - разберется любой, кто может освоить смартфон.</p>';
    $L['Index36_indexGtStQ4'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  А если я новичек?';
    $L['Index36_indexGtStA4'] = '<p>Порог вхождения присутствует, хотя бы в виде способности читать простейший код в несколько строк.</p><p>Можно научиться достаточно быстро и самостоятельно, используя документацию и задавая вопросы на форуме.</p>';

    $L['Index36_indexDownApp'] = 'Cotonti - скачать приложения';
    $L['Index36_indexDwnApQ1'] = '<i class="fa-solid fa-compact-disc fa-xl me-3"></i> Установочный пакет на GitHub';
    $L['Index36_indexDwnApA1'] = '<p>Актуальный исходный код Cotonti всегда <a href="https://github.com/Cotonti/Cotonti" target="_blank" class="badge rounded border bg-warning border-dark fw-bold text-dark link-light" title="Скачать установочный архив Cotonti CMS/CMF">доступен по ссылке</a></p>';
    $L['Index36_indexDwnApQ2'] = '<i class="fa-solid fa-puzzle-piece fa-xl me-3"></i> Модули и плагины скачать';
    $L['Index36_indexDwnApA2'] = '<p>Посетите <a href="https://abuyfile.com/ru/market" target="_blank" class="fw-bold" title="маркетплейс расширений и шаблонов тем для Cotonti CMS/CMF">маркетплейс расширений и шаблонов тем</a> сайта для CMF Cotonti.</p>
    <p>Вы сможете ознакомиться с каждым, скачать бесплатно или заказать платную переработку приложения именно под ваши нужды.</p>';
    $L['Index36_indexDwnApQ3'] = '<i class="fa-solid fa-battery-three-quarters fa-xl me-3"></i> Хранилище бесплатных разработок';
    $L['Index36_indexDwnApA3'] = 'Плагины и модули, шаблоны сайтов и их актуальный исходный код собраны в репозиториях на <a href="https://github.com/webitproff?tab=repositories" target="_blank" class="fw-bold" title="Скачать плагины и модули, шаблоны и скрипты для Cotonti CMF">GitHub</a></p>';
    $L['Index36_indexDwnApQ4'] = '<i class="fa-solid fa-headset fa-xl me-3"></i> Поддержка пользователей Cotonti';
    $L['Index36_indexDwnApA4'] = '<p>Вам обязательно помогут и бесплатно. Нужно лишь потрудиться составить предметный и обстоятельный вопрос, чтобы задать его  <a href="https://abuyfile.com/ru/forums/cotonti" target="_blank" class="fw-bold" title="форум поддержки пользователей и помощь по Cotonti">на форуме сообщества на нашем сайте!</a></p>';
    $L['Index36_indexDwnApQ5'] = '<i class="fa-solid fa-book-atlas fa-xl me-3"></i> Руководство пользователя и документация по Cotonti CMF';
    $L['Index36_indexDwnApA5'] = '<p><i class="fa-solid fa-building-circle-arrow-right fa-xl me-3 text-success"></i>Пользовательская обновляемая документация <a href="https://abuyfile.com/ru/cotonti" target="_blank" class="fw-bold" title="Документация Cotonti"> на сайте частных разработчиков и энтузиастов, активно поддерживающих Котонти!</a></p><hr><i class="fa-solid fa-building-flag fa-xl me-3"></i><p>Официальная документация <a href="https://www.cotonti.com/docs/" target="_blank" class="fw-bold" title="форум и документация официального Cotonti"> на официальном сайте от первых разработчиков</a>, которые никак не связаны с текущей командой!</p>';
}
$L['Index36_BackToTop'] = 'Вернуться наверх';
/* Mega menu in header.tpl */

$L['Index36_nav_more_btn'] = '«Ещё»';

$L['Index36_mega_col_tools_title']    = 'Быстрый доступ';
$L['Index36_item_search_title']       = 'Поиск';
$L['Index36_item_search_desc']        = 'Искать по ключевым словам в разделах сайта';
$L['Index36_item_market_title']       = 'Рынок';
$L['Index36_item_market_desc']        = 'Товары, витрины, продавцы';
$L['Index36_item_market_title']       = 'Рынок';
$L['Index36_item_market_desc']        = 'Товары, витрины, продавцы';
$L['Index36_item_forums_title']       = 'Форумы';
$L['Index36_item_forums_desc']        = 'Популярные и актуальные темы обсуждения';


$L['Index36_title_buyers'] = '«Покупателям»';
$L['Index36_item_discounts_title'] = 'Скидки и акции';
$L['Index36_item_discounts_desc'] = 'Специальные предложения';
$L['Index36_item_delivery_title'] = 'Доставка и оплата';
$L['Index36_item_delivery_desc'] = 'Способы и сроки';
$L['Index36_item_guarantees_title'] = 'Гарантии';
$L['Index36_item_guarantees_desc'] = 'Возврат и качество';

$L['Index36_title_company'] = '«Компания»';
$L['Index36_item_about_title'] = 'О нас';
$L['Index36_item_about_desc'] = 'Наша история';
$L['Index36_item_blog_title'] = 'Блог';
$L['Index36_item_blog_desc'] = 'Новости и статьи';
$L['Index36_item_partners_title'] = 'Партнёрам';
$L['Index36_item_partners_desc'] = 'Сотрудничество';

$L['Index36_aside_badge'] = '«Рекомендуем» — плашка';
$L['Index36_aside_title'] = '«Популярное прямо сейчас»';
$L['Index36_aside_text'] = 'Короткий текст-приглашение — 1–2 строки про раздел, на который ведёт кнопка ниже.';
$L['Index36_aside_btn'] = 'Открыть';

$L['Index36_Username'] = 'Никнейм пользователя';  
$L['Index36_Account'] = 'Аккаунт';
$L['Index36_passkey'] = 'Пароль пользователя';
$L['Index36_passCurrent'] = 'Пароль текущий';
$L['Index36_passNew'] = 'Пароль новый';
$L['Index36_passNewRepeat'] = 'Пароль новый повторно';
$L['Index36_emailCurrentOnly'] = 'Email (для подтверждения)';
$L['Index36_emailCurrentRecover'] = 'Email (только действующий)';
$L['Index36_captchaVerify'] = 'Арифметика для не ботов';
$L['Index36_captchaAnswer'] = 'Введите результат';
$L['Index36_public_profile_page'] = 'Публичный профиль на сайте';
$L['Index36_public_profile_set_data'] = 'Настройки профиля и данные';
$L['Index36_noticesLinkTitle'] = 'Уведомления системы';

$L['Index36_footer_php_version'] = 'Версия PHP';
$L['Index36_footer_legacy_mode'] = 'Режим совместимости "legacyMode"';
$L['Index36_footer_legacy_mode_on'] = '<span class="text-bg-danger fw-semibold"> Включён. Могут быть проблемы </span>';
$L['Index36_footer_legacy_mode_off'] = '<span class="text-bg-success fw-semibold"> Выключен! Это хорошо! </span>';
$L['Index36_footer_engine'] = 'Движок сайта';
$L['Index36_footer_cotonti'] = 'Cotonti';
$L['Index36_footer_cotonti_tooltip'] = 'Cotonti - это современный PHP Фреймворк для веб-разработки гибких CMS, от визиток до порталов.';
$L['Index36_footer_core_version'] = 'Версия ядра';
$L['Index36_footer_db_version'] = 'Версия БД';
$L['Index36_footer_creation_time'] = 'Время генерации';
$L['Index36_footer_hooks_fired'] = 'Запущено хуков';
$L['Index36_footer_sql_statistics'] = 'Статистика SQL';
$L['Index36_footer_download_index36'] = 'Шаблон сайта <strong>«Index36»</strong> скачать бесплатно';
$L['Index36_footer_download_index36_title'] = 'Шаблон сайта «Index36» скачать бесплатно';


$L['Index36_pageInformation'] = 'Информация о странице';
$L['Index36_pageDateCreated'] = 'Cтраница создана';
$L['Index36_pageDescriptionShort'] = 'Краткое описание';
$L['Index36_pageDescriptionFullContent'] = 'Полное описание содержимого';

$L['Index36_page_owner_profile_page'] = 'Публичный профиль';
$L['Index36_page_owner_profile_page_hint'] = 'Открыть публичную страницу пользователя, который являтся автором этого материала';

$L['Index36_pageFormNoticeTitle'] = 'Форма редактирования статьи';
$L['Index36_pageFormNoticeContent'] = 'Отредактируйте и заполните поля формы с данными страницы. После этого вы можете опубликовать материал, отправить на модерацию или сохранить в черновиках.';
$L['Index36_PFS_hint'] = 'для вставки в текст (полного описания статьи)';
$L['Index36_PFS_myFiles_Title'] = 'Менеджер моих файлов';
$L['Index36_pageFiles'] = 'Файлы. Прикрепление, вставка.';
$L['Index36_pageSeoMeta'] = 'SEO, Meta';
$L['Index36_pageLocalFileByURL'] = 'Прикрепить локальный файл по ссылке';
$L['Index36_pageDateTerms'] = 'Даты и сроки';
$L['Index36_pageAnotherData'] = 'Другие данные';
$L['Index36_pageKeyControlPoints'] = 'Ключевые точки управления';

$L['Index36_pageSearch'] = 'Поиск по статьям';
$L['Index36_pageStructureCats'] = 'Категории и рубрики';
$L['Index36_pageStructureCatsAdmin'] = 'Категории и рубрики редактировать';
$L['Index36_pageConfigModule'] = 'Конфигурация модуля Pages';
$L['Index36_pageConfigModuleAdmin'] = 'Конфигурация модуля Pages редактировать';
$L['Index36_pageExtrafields'] = 'Экстраполя модуля Pages';
$L['Index36_pageExtrafieldsAdmin'] = 'Редактировать Экстраполя модуля Pages';
$L['Index36_pageAdminModule'] = 'Админ-ние модуля';
$L['Index36_pageModerate'] = 'Модерация страниц';

$L['Index36_forumSearch'] = 'Поиск по форумам';
$L['Index36_forumStructureCats'] = 'Структура разделов';
$L['Index36_forumStructureCatsAdmin'] = 'Редактировать категории и рубрики форумов';
$L['Index36_forumConfigModule'] = 'Конфигурация модуля Forums';
$L['Index36_forumConfigModuleAdmin'] = 'Конфигурация модуля Forums редактировать';
$L['Index36_forumTopicExtrafields'] = 'Экстраполя топиков';
$L['Index36_forumTopicExtrafieldsAdmin'] = 'Редактировать Экстраполя топиков модуля Forums';
$L['Index36_forumPostExtrafields'] = 'Экстраполя постов';
$L['Index36_forumPostExtrafieldsAdmin'] = 'Редактировать Экстраполя постов модуля Forums';
$L['Index36_forumAdminModule'] = 'Админ-ние модуля';
$L['Index36_forumLastTopics'] = 'Последние топики';

$L['Index36_userConfigModule'] = 'Конфигурация модуля Users';
$L['Index36_userConfigModuleAdmin'] = 'Конфигурация модуля Users редактировать';
$L['Index36_userExtrafields'] = 'Экстраполя модуля Users';
$L['Index36_userExtrafieldsAdmin'] = 'Редактировать Экстраполя модуля Users';
$L['Index36_userGrpRights'] = 'Конфигурация групп и прав';
$L['Index36_userAdminModule'] = 'Админ-ние модуля';
$L['Index36_usersProfile'] = 'Профиль';
$L['Index36_usersSendPM'] = 'Сообщение';
$L['Index36_usersPostCount'] = 'Постов на форумах';
$L['Index36_usersLogCount'] = 'Авторизаций на сайте';
$L['Index36_usersProfileBG'] = 'Background Profile';
$L['Index36_usersJoined'] = 'С нами с';


$L['Index36_pageListIconHelp'] = 'Помощь и справка';
$L['Index36_pageListIconHelpContent'] = 'Текст вашей справки пользователям. Отредактируейте строку с ключем <code>pageListIconHelpContent</code> в файле локализации темы <strong>"Index36"</strong>';

$L['Index36_mainContent'] = 'Основное содержимое';
$L['Index36_basicInfo'] = 'Основная информация';
$L['Index36_pageContent'] = 'Содержимое страницы';
$L['Index36_parametersPageSyst'] = 'SEO-параметры страницы и системные настройки';
$L['Index36_publMangmt'] = 'Публикация и управление';
$L['Index36_pageByEachContent'] = 'Постраничное содержимое статьи';

$L['Index36_page_moderator'] = 'Модератор раздела';


$L['Index36_period']       = 'Период';
$L['Index36_periodStart']  = 'Начиная с';
$L['Index36_periodEnd']    = 'Включительно до';
$L['Index36_searchFilters'] = 'Фильтры';
$L['Index36_searchReserFilter'] = 'Сброс фильтра';
$L['Index36_searchStartSearch'] = 'Начать поиск';



// SIDEBAR TABS
$L['Index36_tabPages'] = 'Страницы, статьи и новости';
$L['Index36_tabPlgTolls'] = 'Инструменты и плагины';

$L['Index36_blank_temporary_example_title'] = '<i class="fa-regular fa-star fa-lg me-2"></i>Заготовка заголовок';
$L['Index36_blank_temporary_example_desc'] = ''
    . '<i class="fa-solid fa-info-circle fa-xl me-3"></i>'
    . 'Описание в качестве <span class="text-danger fw-semibold">примера заполнения</span>. '
    . '<span class="text-primary fw-semibold">Пример</span> текстового содержимого '
    . '<span class="text-success fw-semibold">для дальнейшей </span> '
    . '<span class="text-warning fw-semibold">настройки</span> шаблона '
    . '<a href="https://github.com/webitproff/index36-cotonti-theme" target="_blank" '
    . 'title="Скачать шаблон для Cotonti CMF бесплатно"><strong>"Index36"</strong></a>.'
    . '<hr class="my-2"> '
    . '<p><i class="fa-solid fa-edit fa-xl me-3"></i> '
    . 'Вы можете редактировать шаблон по своему усмотрению и так, как вам нравится. '
    . 'Если у вас нет на это времени или необходимых знаний — '
    . 'вы всегда можете заказать адаптацию шаблона сайта, '
    . 'написав мне через контакты на '
    . '<a href="https://github.com/webitproff" target="_blank" class="fw-bold" '
    . 'title="Контакты разработчика на GitHub">GitHub</a> или '
    . '<a href="https://abuyfile.com/ru/users/webitproff" class="fw-bold link-success" '
    . 'title="Контакты разработчика">личным сообщением на публичной странице</a> '
    . 'сайта маркетплейса цифровых товаров</p>';

$L['msg404_title'] = 'Упс. Страница не найдена. (404)';
$L['msg404_body'] = 'Страница, которую вы ищете, вероятно устарела и более недоступна. Пожалуйста, вернитесь на главную или воспользуйтесь поиском';
$L['Index36_BackToHome'] = 'На Главную';


$L['Index36_debug_tpl_note_1'] = 'Функция из файла';
$L['Index36_debug_tpl_note_2'] = 'выводит абсолютный адрес шаблона и показывает это сообщение <strong>только супер администраторам.</strong>';
$L['Index36_debug_tpl_note_3'] = 'Это позволяет избежать путаницы при правках шаблонов.';
$L['Index36_path_current_tpl'] = 'Путь текущего шаблона (tpl-файла)';
$L['cotcp_path_current_tpl']   = $L['Index36_path_current_tpl'];
// ====================================================
// если плагин не имеет файла вида plugincode.global.php
// что бы не вешать на глобал хук файлы/строки локализации 
// самого плагина - пишем их здесь, 
// что бы показать, например в ссылках меню 
// ----------------------------------------------------
$L['Index36_games'] = 'Играть онлайн';

$L['battleship_title'] = 'Морской бой';
$L['battleship_subtitle'] = 'Против компьютера и PvP между авторизованными пользователями. Расставьте флот, найдите корабли соперника и потопите их первыми';

$L['chess_title'] = 'Шахматы';
$L['chess_subtitle'] = 'Шахматы, - игра с компьютером или между зарегистрированными игроками, часы, чат, звуки, справка и правила';

$L['checkers_title']    = 'Русские шашки';
$L['checkers_subtitle'] = 'Классические русские шашки — против компьютера или зарегистрированного игрока';
