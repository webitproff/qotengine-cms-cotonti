<?php
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.ru.lang.php
 *
 * Path:     plugins/marketimages/lang/marketimages.ru.lang.php
 * Purpose:  Russian language file (plugin info, settings, admin panel, widget, error messages, JS strings)
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

$L['info_name'] = 'Картинки товаров (шапка, плитка, слайдер)';
$L['info_desc'] = 'Изображения для товаров модуля market: шапка, плитка фотографий и слайдер с лайтбоксом. Кадрирование в браузере, конвертация в WebP, собственные таблицы';
$L['marketimages_title'] = 'Картинки товаров';
$L['marketimages_help'] = 'Типы изображений, статистика, возможности сервера, модерация и обслуживание.';
$L['cfg_uploads_per_hour'] = 'Максимум загрузок в час на пользователя (0 = без ограничения)';
$L['cfg_upload_dir'] = 'Каталог загрузок (от корня сайта); файлы кладутся в <каталог>/<ID товара>/';
$L['cfg_load_css_hint'] = 'Нужны для обложки, галерей и формы загрузки';
$L['cfg_gallery_tags'] = 'Собирать HTML-метки галерей (GALLERY, GALLERY_TILES ...): только на карточке товара / во всех наборах меток (в т.ч. в списках) / никогда';
$L['cfg_gallery_tags_hint'] = 'Режим «detail» нужен для карточки товара; в списках лучше вызывать функции или метки _THUMB_SRC. «never» — если вы пользуетесь только функциями';
$L['cfg_fancybox'] = 'Привязывать лайтбокс Fancybox к изображениям галереи';
$L['cfg_fancybox_hint'] = 'Fancybox должна подключать тема. Выключите, если тема уже биндит [data-fancybox], иначе клик откроет два лайтбокса';
$L['marketimages_stat_items'] = 'Страниц с изображениями';
$L['marketimages_stat_drafts'] = 'черновиков';
$L['marketimages_formats_hint'] = 'Списки — переменные $whitelist и $blacklist в inc/marketimages.image.php. Каждое изображение конвертируется в WebP, оригинал не сохраняется.';
$L['marketimages_types_hint'] = 'Макс. шт. = 1: новая загрузка заменяет старую (шапка). Больше 1: набор с главным изображением. Вид — шаблон галереи по умолчанию. Метки: {LIST_ROW_IMAGES_КОД}, {MARKET_IMAGES_КОД}, _SRC, _THUMB_SRC, _HAS, _COUNT, _GALLERY.';
$L['marketimages_view'] = 'Вид';
$L['marketimages_view_tiles'] = 'Плитки';
$L['marketimages_view_carousel'] = 'Карусель';
$L['marketimages_view_amazon'] = 'Карточка товара';
$L['marketimages_drafts'] = 'Черновики';
$L['marketimages_drafts_hint'] = 'Картинки, загруженные в форму нового товара, который так и не был сохранён (старше часа). Автоматически чистятся через сутки.';
$L['marketimages_drafts_run'] = 'Удалить черновики';
$L['marketimages_cleanup'] = 'Очистка «осиротевших»';
$L['marketimages_cleanup_hint'] = 'Удаляет изображения товаров, которых уже нет в базе.';
$L['marketimages_filter_iid'] = 'ID товара';
$L['marketimages_draft'] = 'Черновик (товар не сохранён)';
$L['marketimages_type_cover'] = 'Шапка (cover)';
$L['marketimages_type_photo'] = 'Плитка фотографий';
$L['marketimages_type_slider'] = 'Слайдер';
$L['marketimages_gallery_hint'] = 'Наведите для увеличения, нажмите для просмотра';
$L['cfg_max_upload_mb'] = 'Максимальный размер файла (МБ)';
$L['cfg_webp_quality'] = 'Качество WebP (стартовое, 60-95)';
$L['cfg_max_output_kb'] = 'Целевой максимальный размер сохранённого изображения (КБ)';
$L['cfg_max_output_kb_hint'] = 'Качество автоматически снижается, пока изображение не уложится';
$L['cfg_max_megapixels'] = 'Максимальное разрешение исходника (мегапиксели)';
$L['cfg_max_megapixels_hint'] = 'Защита от «бомб декомпрессии»';
$L['cfg_thumb_size'] = 'Размер миниатюры, длинная сторона (px), 0 = без миниатюр';
$L['cfg_use_imagick'] = 'Использовать Imagick для HEIC/HEIF, AVIF, TIFF, если GD их не читает';
$L['cfg_load_css'] = 'Подключать CSS плагина на всех страницах';
$L['marketimages_err_unknown'] = 'Что-то пошло не так. Попробуйте ещё раз.';
$L['marketimages_err_auth'] = 'Войдите в аккаунт.';
$L['marketimages_err_forbidden'] = 'У вас нет прав на это действие.';
$L['marketimages_err_token'] = 'Токен безопасности устарел. Обновите страницу и повторите.';
$L['marketimages_err_method'] = 'Некорректный запрос.';
$L['marketimages_err_too_large_php'] = 'Файл больше, чем разрешает сервер (upload_max_filesize / post_max_size).';
$L['marketimages_err_too_large_cfg'] = 'Файл слишком большой (максимум %d МБ).';
$L['marketimages_err_partial'] = 'Загрузка прервана. Попробуйте ещё раз.';
$L['marketimages_err_no_file'] = 'Файл не получен.';
$L['marketimages_err_bad_name'] = 'Недопустимое имя файла.';
$L['marketimages_err_blacklisted'] = 'Этот тип файла запрещён.';
$L['marketimages_err_bad_format'] = 'Неподдерживаемый формат изображения.';
$L['marketimages_err_corrupt'] = 'Изображение повреждено или не читается.';
$L['marketimages_err_too_many_pixels'] = 'Разрешение изображения слишком большое (максимум %d Мп).';
$L['marketimages_err_too_small'] = 'Изображение слишком маленькое (минимум %d px по длинной стороне).';
$L['marketimages_err_heic_unsupported'] = 'HEIC/HEIF не поддерживается этим сервером. На iPhone выберите Настройки > Камера > Форматы > Наиболее совместимые или загрузите JPG.';
$L['marketimages_err_no_webp'] = 'На сервере нет поддержки WebP (GD).';
$L['marketimages_err_quota'] = 'Лимит достигнут: максимум %d изображений этого типа.';
$L['marketimages_err_rate'] = 'Слишком много загрузок. Повторите позже.';
$L['marketimages_err_drafts'] = 'Слишком много несохранённых изображений. Сохраните форму или повторите позже.';
$L['marketimages_err_busy'] = 'Сервер занят, повторите через несколько секунд.';
$L['marketimages_err_save_failed'] = 'Не удалось сохранить изображение.';
$L['marketimages_err_internal'] = 'Внутренняя ошибка сервера при обработке запроса.';
$L['marketimages_err_bad_type'] = 'Неизвестный тип изображения.';
$L['marketimages_err_not_found'] = 'Изображение не найдено.';
$L['marketimages_err_bad_order'] = 'Некорректный порядок.';
$L['marketimages_err_type_code'] = 'Код должен начинаться с буквы и содержать только a-z, 0-9 и _ (2-32 символа).';
$L['marketimages_err_type_ratio'] = 'Недопустимое соотношение сторон.';
$L['marketimages_err_type_exists'] = 'Тип с таким кодом уже существует.';
$L['marketimages_saved'] = 'Сохранено';
$L['marketimages_removed_n'] = 'Удалено изображений: %d';
$L['marketimages_stat_images'] = 'Изображений';
$L['marketimages_stat_images_short'] = 'шт.';
$L['marketimages_caps'] = 'Возможности сервера';
$L['marketimages_cap_fail'] = 'Проблема';
$L['marketimages_cap_none'] = 'Недоступно';
$L['marketimages_max_upload'] = 'Максимальный размер файла';
$L['marketimages_formats'] = 'Допустимые форматы';
$L['marketimages_whitelist'] = 'Белый список (расширения)';
$L['marketimages_blacklist'] = 'Чёрный список (всегда отклоняются)';
$L['marketimages_types'] = 'Типы изображений';
$L['marketimages_code'] = 'Код';
$L['marketimages_name'] = 'Название';
$L['marketimages_width'] = 'Макс. ширина';
$L['marketimages_height'] = 'Макс. высота';
$L['marketimages_ratio'] = 'Соотношение';
$L['marketimages_max_items'] = 'Макс. шт.';
$L['marketimages_minpx'] = 'Мин. размер';
$L['marketimages_shape'] = 'Форма';
$L['marketimages_sort'] = 'Порядок';
$L['marketimages_on'] = 'Вкл';
$L['marketimages_confirm_type_remove'] = 'Удалить этот тип вместе со ВСЕМИ его изображениями?';
$L['marketimages_recent'] = 'Последние загрузки';
$L['marketimages_confirm_delete'] = 'Удалить это изображение?';
$L['marketimages_shape_circle'] = 'Круг';
$L['marketimages_shape_rounded'] = 'Скруглённая';
$L['marketimages_shape_rect'] = 'Прямоугольник';
$L['marketimages_ratio_free'] = 'Свободное';
$L['marketimages_drop_title'] = 'Перетащите изображение сюда, вставьте из буфера или';
$L['marketimages_choose'] = 'Выбрать файл';
$L['marketimages_camera'] = 'Сделать фото';
$L['marketimages_up_to'] = 'до';
$L['marketimages_js_view'] = 'Открыть';
$L['marketimages_js_primary'] = 'Главное';
$L['marketimages_js_left'] = 'Влево';
$L['marketimages_js_right'] = 'Вправо';
$L['marketimages_js_setprimary'] = 'Сделать главным';
$L['marketimages_js_caption'] = 'Изменить подпись';
$L['marketimages_js_captionph'] = 'Подпись';
$L['marketimages_js_delete'] = 'Удалить';
$L['marketimages_js_cancel'] = 'Отмена';
$L['marketimages_js_apply'] = 'Применить';
$L['marketimages_js_croptitle'] = 'Настройте изображение';
$L['marketimages_js_rotl'] = 'Повернуть влево';
$L['marketimages_js_rotr'] = 'Повернуть вправо';
$L['marketimages_js_zoom'] = 'Масштаб';
$L['marketimages_js_crophint'] = 'Перетаскивайте, масштабируйте колесом или щипком';
$L['marketimages_js_toolarge'] = 'Файл слишком большой (максимум {max} МБ)';
$L['marketimages_js_notimage'] = 'Это не изображение';
$L['marketimages_js_optimizing'] = 'Оптимизация...';
$L['marketimages_js_uploading'] = 'Загрузка...';
$L['marketimages_js_server'] = 'Конвертирует сервер';
$L['marketimages_js_saved'] = 'Сохранено';
$L['marketimages_js_dup'] = 'Это изображение уже загружено';
$L['marketimages_js_confirm'] = 'Удалить это изображение?';
$L['marketimages_js_quota'] = 'Лимит достигнут: максимум {max} изображений';
$L['marketimages_js_counter'] = '{n} / {max}';
$L['marketimages_js_network'] = 'Ошибка сети. Проверьте соединение.';
$L['marketimages_js_deleted'] = 'Удалено';
$L['marketimages_gallery_prev'] = 'Предыдущее фото';
$L['marketimages_gallery_next'] = 'Следующее фото';
$L['marketimages_cleanup_run'] = 'Очистить';

// Admin tabs and import from attacher (1.1.0)
$L['marketimages_tab_overview'] = 'Обзор';
$L['marketimages_tab_types'] = 'Типы изображений';
$L['marketimages_tab_formats'] = 'Форматы';
$L['marketimages_tab_import'] = 'Импорт из attacher';
$L['marketimages_tab_maint'] = 'Обслуживание';
$L['marketimages_tab_recent'] = 'Последние загрузки';
$L['marketimages_err_file_missing'] = 'Исходный файл не найден на диске.';
$L['marketimages_err_bad_path'] = 'Недопустимый путь к файлу.';
$L['marketimages_err_attacher_missing'] = 'Таблица плагина attacher не найдена.';
$L['marketimages_imp_title'] = 'Импорт изображений из плагина attacher';
$L['marketimages_imp_intro'] = 'Переносятся изображения товаров (att_area = market, att_img = 1) в выбранный тип. Каждое изображение проходит обычную обработку: конвертация в WebP, уменьшение, миниатюра, проверка минимального размера и лимита типа.';
$L['marketimages_imp_safe'] = 'Файлы и записи attacher только читаются: они не изменяются и не удаляются. Импорт можно прерывать и запускать повторно: уже перенесённые изображения распознаются и пропускаются.';
$L['marketimages_imp_images'] = 'Изображений к импорту';
$L['marketimages_imp_items'] = 'Товаров';
$L['marketimages_imp_already'] = 'Уже импортировано';
$L['marketimages_imp_orphans'] = 'Без существующего товара';
$L['marketimages_imp_skipped'] = 'Пропущено как не изображения';
$L['marketimages_imp_type'] = 'Тип назначения';
$L['marketimages_imp_start'] = 'Начать импорт';
$L['marketimages_imp_stop'] = 'Пауза';
$L['marketimages_imp_reset'] = 'Сбросить прогресс';
$L['marketimages_imp_rescan'] = 'Пересчитать';
$L['marketimages_imp_c_imported'] = 'Импортировано';
$L['marketimages_imp_c_exists'] = 'Уже было';
$L['marketimages_imp_c_quota'] = 'Лимит типа';
$L['marketimages_imp_c_missing'] = 'Нет файла';
$L['marketimages_imp_c_small'] = 'Мал размер';
$L['marketimages_imp_c_failed'] = 'Ошибки';
$L['marketimages_imp_howto'] = 'Для одиночного типа (например, обложка) берётся первое изображение товара по порядку attacher, остальные считаются как «Лимит типа». Чтобы перенести остальные фото, запустите импорт ещё раз в другой тип (например, photo).';
$L['marketimages_imp_problems'] = 'Проблемные файлы';
$L['marketimages_imp_item'] = 'Товар';
$L['marketimages_imp_file'] = 'Файл';
$L['marketimages_imp_reason'] = 'Причина';
$L['marketimages_imp_missing'] = 'Таблица плагина attacher не найдена: импортировать нечего.';
$L['marketimages_imp_js_start'] = 'Начать импорт';
$L['marketimages_imp_js_resume'] = 'Продолжить';
$L['marketimages_imp_js_running'] = 'Идёт импорт…';
$L['marketimages_imp_js_paused'] = 'Приостановлено';
$L['marketimages_imp_js_finished'] = 'Импорт завершён';
$L['marketimages_imp_js_scanned'] = 'Найдено изображений';
$L['marketimages_imp_js_error'] = 'Ошибка';
$L['marketimages_imp_js_more'] = 'Ещё проблемных файлов (не показаны)';
$L['marketimages_imp_js_no_type'] = 'Выберите тип назначения';
$L['marketimages_imp_js_confirm_reset'] = 'Сбросить прогресс? Уже импортированные изображения останутся, повторный запуск пропустит их.';
$L['marketimages_imp_js_resume_hint'] = 'Предыдущий импорт можно продолжить.';
$L['marketimages_imp_js_paused_hint'] = 'Нажмите «Продолжить», чтобы повторить шаг.';

// 1.1.0: limits in the settings
$L['cfg_max_tiles'] = 'Максимум картинок для плиток фото';
$L['cfg_max_tiles_hint'] = 'Для типов с видом «плитка» или «карточка товара» и более чем одной картинкой. 0 = брать число из самого типа (вкладка «Типы изображений»). Импорт из attacher этот предел не учитывает';
$L['cfg_max_slider'] = 'Максимум картинок для слайдера';
$L['cfg_max_slider_hint'] = 'Для типов с видом «слайдер» и более чем одной картинкой. 0 = брать число из самого типа. Импорт из attacher этот предел не учитывает';
$L['marketimages_types_cfg_note'] = 'Для типов с несколькими картинками число картинок берётся из настроек плагина (плитки и слайдер), если там указано больше 0. У обложки всегда одна картинка. Импорт из attacher предел не учитывает.';

// 1.2.0: upload by URL (edit form only)
$L['marketimages_url_label'] = 'Ссылка на изображение';
$L['marketimages_url_placeholder'] = 'или вставьте ссылку на картинку: https://…';
$L['marketimages_url_button'] = 'Загрузить по ссылке';
$L['marketimages_js_urlbad'] = 'Введите корректную ссылку (https://…)';
$L['marketimages_js_fetching'] = 'Скачиваем…';
$L['marketimages_err_url_bad'] = 'Некорректная ссылка. Нужен адрес вида https://example.com/image.jpg без логина и пароля.';
$L['marketimages_err_url_http'] = 'Разрешены только ссылки https://.';
$L['marketimages_err_url_port'] = 'Разрешены только стандартные порты (80 и 443).';
$L['marketimages_err_url_private'] = 'Не удалось получить изображение по этой ссылке.';
$L['marketimages_err_url_dns'] = 'Не удалось получить изображение по этой ссылке.';
$L['marketimages_err_url_fetch'] = 'Не удалось получить изображение по этой ссылке.';
$L['marketimages_err_url_redirect'] = 'Не удалось получить изображение по этой ссылке.';
$L['marketimages_err_url_timeout'] = 'Сервер изображения отвечает слишком долго.';
$L['marketimages_err_url_http_code'] = 'Сервер изображения ответил с ошибкой (HTTP %d).';
$L['marketimages_err_url_nocurl'] = 'На сервере нет расширения cURL.';
$L['marketimages_err_url_disabled'] = 'Загрузка по ссылке отключена.';
$L['marketimages_err_url_edit_only'] = 'Загрузка по ссылке доступна только при редактировании сохранённого товара.';
$L['cfg_url_upload'] = 'Загрузка картинки по ссылке (только форма редактирования)';
$L['cfg_url_upload_hint'] = 'Сервер скачивает картинку сам: только публичные адреса, привязка IP, лимит размера, повторная проверка редиректов. В форме добавления товара недоступно.';
$L['cfg_url_http'] = 'Разрешить и http:// ссылки';
$L['cfg_url_http_hint'] = 'По умолчанию только https://.';
$L['cfg_url_per_hour'] = 'Загрузок по ссылке на пользователя в час';
$L['cfg_url_per_hour_hint'] = '0 = без ограничения.';

// 1.1.1: size of the final image next to the thumbnail
$L['marketimages_js_metatitle'] = 'Размер итоговой картинки (миниатюра меньше)';
