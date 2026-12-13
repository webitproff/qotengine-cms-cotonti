<?php
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.ru.lang.php
 *
 * Path:     plugins/pageimages/lang/pageimages.ru.lang.php
 * Purpose:  Russian language file (plugin info, settings, admin panel, widget, error messages, JS strings)
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Dec 2, 2026
 *
 * @package pageimages
 * @version 1.2.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

$L['info_name'] = 'Картинки страниц (шапка, плитка, слайдер)';
$L['info_desc'] = 'Изображения для страниц модуля page: шапка, плитка фотографий и слайдер с лайтбоксом. Кадрирование в браузере, конвертация в WebP, собственные таблицы';
$L['pageimages_title'] = 'Картинки страниц';
$L['pageimages_help'] = 'Типы изображений, статистика, возможности сервера, модерация и обслуживание.';
$L['cfg_uploads_per_hour'] = 'Максимум загрузок в час на пользователя (0 = без ограничения)';
$L['cfg_upload_dir'] = 'Каталог загрузок (от корня сайта); файлы кладутся в <каталог>/<ID страницы>/';
$L['cfg_load_css_hint'] = 'Нужны для обложки, галерей и формы загрузки';
$L['cfg_gallery_tags'] = 'Собирать HTML-метки галерей (GALLERY, GALLERY_TILES ...): только на самой странице / во всех наборах меток страницы (в т.ч. в списках) / никогда';
$L['cfg_gallery_tags_hint'] = 'Режим «detail» нужен для страницы статьи; в списках лучше вызывать функции или метки _THUMB_SRC. «never» — если вы пользуетесь только функциями';
$L['cfg_fancybox'] = 'Привязывать лайтбокс Fancybox к изображениям галереи';
$L['cfg_fancybox_hint'] = 'Fancybox должна подключать тема. Выключите, если тема уже биндит [data-fancybox], иначе клик откроет два лайтбокса';
$L['pageimages_stat_pages'] = 'Страниц с изображениями';
$L['pageimages_stat_drafts'] = 'черновиков';
$L['pageimages_formats_hint'] = 'Списки — переменные $whitelist и $blacklist в inc/pageimages.image.php. Каждое изображение конвертируется в WebP, оригинал не сохраняется.';
$L['pageimages_types_hint'] = 'Макс. шт. = 1: новая загрузка заменяет старую (шапка). Больше 1: набор с главным изображением. Вид — шаблон галереи по умолчанию. Метки: {PAGE_IMAGES_КОД}, _SRC, _THUMB_SRC, _HAS, _COUNT, _GALLERY.';
$L['pageimages_view'] = 'Вид';
$L['pageimages_view_tiles'] = 'Плитки';
$L['pageimages_view_carousel'] = 'Карусель';
$L['pageimages_view_amazon'] = 'Карточка товара';
$L['pageimages_drafts'] = 'Черновики';
$L['pageimages_drafts_hint'] = 'Картинки, загруженные в форму новой страницы, которая так и не была сохранена (старше часа). Автоматически чистятся через сутки.';
$L['pageimages_drafts_run'] = 'Удалить черновики';
$L['pageimages_cleanup'] = 'Очистка «осиротевших»';
$L['pageimages_cleanup_hint'] = 'Удаляет изображения страниц, которых уже нет в базе.';
$L['pageimages_filter_pid'] = 'ID страницы';
$L['pageimages_draft'] = 'Черновик (страница не сохранена)';
$L['pageimages_type_cover'] = 'Шапка (cover)';
$L['pageimages_type_photo'] = 'Плитка фотографий';
$L['pageimages_type_slider'] = 'Слайдер';
$L['pageimages_gallery_hint'] = 'Наведите для увеличения, нажмите для просмотра';
$L['cfg_max_upload_mb'] = 'Максимальный размер файла (МБ)';
$L['cfg_webp_quality'] = 'Качество WebP (стартовое, 60-95)';
$L['cfg_max_output_kb'] = 'Целевой максимальный размер сохранённого изображения (КБ)';
$L['cfg_max_output_kb_hint'] = 'Качество автоматически снижается, пока изображение не уложится';
$L['cfg_max_megapixels'] = 'Максимальное разрешение исходника (мегапиксели)';
$L['cfg_max_megapixels_hint'] = 'Защита от «бомб декомпрессии»';
$L['cfg_thumb_size'] = 'Размер миниатюры, длинная сторона (px), 0 = без миниатюр';
$L['cfg_use_imagick'] = 'Использовать Imagick для HEIC/HEIF, AVIF, TIFF, если GD их не читает';
$L['cfg_load_css'] = 'Подключать CSS плагина на всех страницах';
$L['pageimages_err_unknown'] = 'Что-то пошло не так. Попробуйте ещё раз.';
$L['pageimages_err_auth'] = 'Войдите в аккаунт.';
$L['pageimages_err_forbidden'] = 'У вас нет прав на это действие.';
$L['pageimages_err_token'] = 'Токен безопасности устарел. Обновите страницу и повторите.';
$L['pageimages_err_method'] = 'Некорректный запрос.';
$L['pageimages_err_too_large_php'] = 'Файл больше, чем разрешает сервер (upload_max_filesize / post_max_size).';
$L['pageimages_err_too_large_cfg'] = 'Файл слишком большой (максимум %d МБ).';
$L['pageimages_err_partial'] = 'Загрузка прервана. Попробуйте ещё раз.';
$L['pageimages_err_no_file'] = 'Файл не получен.';
$L['pageimages_err_bad_name'] = 'Недопустимое имя файла.';
$L['pageimages_err_blacklisted'] = 'Этот тип файла запрещён.';
$L['pageimages_err_bad_format'] = 'Неподдерживаемый формат изображения.';
$L['pageimages_err_corrupt'] = 'Изображение повреждено или не читается.';
$L['pageimages_err_too_many_pixels'] = 'Разрешение изображения слишком большое (максимум %d Мп).';
$L['pageimages_err_too_small'] = 'Изображение слишком маленькое (минимум %d px по длинной стороне).';
$L['pageimages_err_heic_unsupported'] = 'HEIC/HEIF не поддерживается этим сервером. На iPhone выберите Настройки > Камера > Форматы > Наиболее совместимые или загрузите JPG.';
$L['pageimages_err_no_webp'] = 'На сервере нет поддержки WebP (GD).';
$L['pageimages_err_quota'] = 'Лимит достигнут: максимум %d изображений этого типа.';
$L['pageimages_err_rate'] = 'Слишком много загрузок. Повторите позже.';
$L['pageimages_err_drafts'] = 'Слишком много несохранённых изображений. Сохраните форму или повторите позже.';
$L['pageimages_err_busy'] = 'Сервер занят, повторите через несколько секунд.';
$L['pageimages_err_save_failed'] = 'Не удалось сохранить изображение.';
$L['pageimages_err_internal'] = 'Внутренняя ошибка сервера при обработке запроса.';
$L['pageimages_err_bad_type'] = 'Неизвестный тип изображения.';
$L['pageimages_err_not_found'] = 'Изображение не найдено.';
$L['pageimages_err_bad_order'] = 'Некорректный порядок.';
$L['pageimages_err_type_code'] = 'Код должен начинаться с буквы и содержать только a-z, 0-9 и _ (2-32 символа).';
$L['pageimages_err_type_ratio'] = 'Недопустимое соотношение сторон.';
$L['pageimages_err_type_exists'] = 'Тип с таким кодом уже существует.';
$L['pageimages_saved'] = 'Сохранено';
$L['pageimages_removed_n'] = 'Удалено изображений: %d';
$L['pageimages_stat_images'] = 'Изображений';
$L['pageimages_stat_images_short'] = 'шт.';
$L['pageimages_stat_disk'] = 'Место на диске';
$L['pageimages_stat_saved'] = 'Экономия к оригиналам';
$L['pageimages_caps'] = 'Возможности сервера';
$L['pageimages_cap_fail'] = 'Проблема';
$L['pageimages_cap_none'] = 'Недоступно';
$L['pageimages_max_upload'] = 'Максимальный размер файла';
$L['pageimages_formats'] = 'Допустимые форматы';
$L['pageimages_whitelist'] = 'Белый список (расширения)';
$L['pageimages_blacklist'] = 'Чёрный список (всегда отклоняются)';
$L['pageimages_types'] = 'Типы изображений';
$L['pageimages_code'] = 'Код';
$L['pageimages_name'] = 'Название';
$L['pageimages_width'] = 'Макс. ширина';
$L['pageimages_height'] = 'Макс. высота';
$L['pageimages_ratio'] = 'Соотношение';
$L['pageimages_max_items'] = 'Макс. шт.';
$L['pageimages_minpx'] = 'Мин. размер';
$L['pageimages_shape'] = 'Форма';
$L['pageimages_sort'] = 'Порядок';
$L['pageimages_on'] = 'Вкл';
$L['pageimages_confirm_type_remove'] = 'Удалить этот тип вместе со ВСЕМИ его изображениями?';
$L['pageimages_recent'] = 'Последние загрузки';
$L['pageimages_original'] = 'размер и формат оригинала';
$L['pageimages_confirm_delete'] = 'Удалить это изображение?';
$L['pageimages_shape_circle'] = 'Круг';
$L['pageimages_shape_rounded'] = 'Скруглённая';
$L['pageimages_shape_rect'] = 'Прямоугольник';
$L['pageimages_ratio_free'] = 'Свободное';
$L['pageimages_drop_title'] = 'Перетащите изображение сюда, вставьте из буфера или';
$L['pageimages_choose'] = 'Выбрать файл';
$L['pageimages_camera'] = 'Сделать фото';
$L['pageimages_up_to'] = 'до';
$L['pageimages_js_view'] = 'Открыть';
$L['pageimages_js_primary'] = 'Главное';
$L['pageimages_js_left'] = 'Влево';
$L['pageimages_js_right'] = 'Вправо';
$L['pageimages_js_setprimary'] = 'Сделать главным';
$L['pageimages_js_caption'] = 'Изменить подпись';
$L['pageimages_js_captionph'] = 'Подпись';
$L['pageimages_js_delete'] = 'Удалить';
$L['pageimages_js_cancel'] = 'Отмена';
$L['pageimages_js_apply'] = 'Применить';
$L['pageimages_js_croptitle'] = 'Настройте изображение';
$L['pageimages_js_rotl'] = 'Повернуть влево';
$L['pageimages_js_rotr'] = 'Повернуть вправо';
$L['pageimages_js_zoom'] = 'Масштаб';
$L['pageimages_js_crophint'] = 'Перетаскивайте, масштабируйте колесом или щипком';
$L['pageimages_js_toolarge'] = 'Файл слишком большой (максимум {max} МБ)';
$L['pageimages_js_notimage'] = 'Это не изображение';
$L['pageimages_js_optimizing'] = 'Оптимизация...';
$L['pageimages_js_uploading'] = 'Загрузка...';
$L['pageimages_js_server'] = 'Конвертирует сервер';
$L['pageimages_js_saved'] = 'Сохранено';
$L['pageimages_js_dup'] = 'Это изображение уже загружено';
$L['pageimages_js_confirm'] = 'Удалить это изображение?';
$L['pageimages_js_quota'] = 'Лимит достигнут: максимум {max} изображений';
$L['pageimages_js_counter'] = '{n} / {max}';
$L['pageimages_js_network'] = 'Ошибка сети. Проверьте соединение.';
$L['pageimages_js_deleted'] = 'Удалено';
$L['pageimages_gallery_prev'] = 'Предыдущее фото';
$L['pageimages_gallery_next'] = 'Следующее фото';
$L['pageimages_cleanup_run'] = 'Очистить';

// Admin tabs and import from attacher (1.1.0)
$L['pageimages_tab_overview'] = 'Обзор';
$L['pageimages_tab_types'] = 'Типы изображений';
$L['pageimages_tab_formats'] = 'Форматы';
$L['pageimages_tab_import'] = 'Импорт из attacher';
$L['pageimages_tab_maint'] = 'Обслуживание';
$L['pageimages_tab_recent'] = 'Последние загрузки';
$L['pageimages_err_file_missing'] = 'Исходный файл не найден на диске.';
$L['pageimages_err_bad_path'] = 'Недопустимый путь к файлу.';
$L['pageimages_err_attacher_missing'] = 'Таблица плагина attacher не найдена.';
$L['pageimages_imp_title'] = 'Импорт изображений из плагина attacher';
$L['pageimages_imp_intro'] = 'Переносятся изображения страниц (att_area = page, att_img = 1) в выбранный тип. Каждое изображение проходит обычную обработку: конвертация в WebP, уменьшение, миниатюра, проверка минимального размера и лимита типа.';
$L['pageimages_imp_safe'] = 'Файлы и записи attacher только читаются: они не изменяются и не удаляются. Импорт можно прерывать и запускать повторно: уже перенесённые изображения распознаются и пропускаются.';
$L['pageimages_imp_images'] = 'Изображений к импорту';
$L['pageimages_imp_pages'] = 'Страниц';
$L['pageimages_imp_already'] = 'Уже импортировано';
$L['pageimages_imp_orphans'] = 'Без существующей страницы';
$L['pageimages_imp_skipped'] = 'Пропущено как не изображения';
$L['pageimages_imp_type'] = 'Тип назначения';
$L['pageimages_imp_start'] = 'Начать импорт';
$L['pageimages_imp_stop'] = 'Пауза';
$L['pageimages_imp_reset'] = 'Сбросить прогресс';
$L['pageimages_imp_rescan'] = 'Пересчитать';
$L['pageimages_imp_c_imported'] = 'Импортировано';
$L['pageimages_imp_c_exists'] = 'Уже было';
$L['pageimages_imp_c_quota'] = 'Лимит типа';
$L['pageimages_imp_c_missing'] = 'Нет файла';
$L['pageimages_imp_c_small'] = 'Мал размер';
$L['pageimages_imp_c_failed'] = 'Ошибки';
$L['pageimages_imp_howto'] = 'Для одиночного типа (например, обложка) берётся первое изображение страницы по порядку attacher, остальные считаются как «Лимит типа». Чтобы перенести остальные фото, запустите импорт ещё раз в другой тип (например, photo).';
$L['pageimages_imp_problems'] = 'Проблемные файлы';
$L['pageimages_imp_page'] = 'Страница';
$L['pageimages_imp_file'] = 'Файл';
$L['pageimages_imp_reason'] = 'Причина';
$L['pageimages_imp_missing'] = 'Таблица плагина attacher не найдена: импортировать нечего.';
$L['pageimages_imp_js_start'] = 'Начать импорт';
$L['pageimages_imp_js_resume'] = 'Продолжить';
$L['pageimages_imp_js_running'] = 'Идёт импорт…';
$L['pageimages_imp_js_paused'] = 'Приостановлено';
$L['pageimages_imp_js_finished'] = 'Импорт завершён';
$L['pageimages_imp_js_scanned'] = 'Найдено изображений';
$L['pageimages_imp_js_error'] = 'Ошибка';
$L['pageimages_imp_js_more'] = 'Ещё проблемных файлов (не показаны)';
$L['pageimages_imp_js_no_type'] = 'Выберите тип назначения';
$L['pageimages_imp_js_confirm_reset'] = 'Сбросить прогресс? Уже импортированные изображения останутся, повторный запуск пропустит их.';
$L['pageimages_imp_js_resume_hint'] = 'Предыдущий импорт можно продолжить.';
$L['pageimages_imp_js_paused_hint'] = 'Нажмите «Продолжить», чтобы повторить шаг.';

// 1.1.0: limits in the settings
$L['cfg_max_tiles'] = 'Максимум картинок для плиток фото';
$L['cfg_max_tiles_hint'] = 'Для типов с видом «плитка» или «карточка товара» и более чем одной картинкой. 0 = брать число из самого типа (вкладка «Типы изображений»). Импорт из attacher этот предел не учитывает';
$L['cfg_max_slider'] = 'Максимум картинок для слайдера';
$L['cfg_max_slider_hint'] = 'Для типов с видом «слайдер» и более чем одной картинкой. 0 = брать число из самого типа. Импорт из attacher этот предел не учитывает';
$L['pageimages_types_cfg_note'] = 'Для типов с несколькими картинками число картинок берётся из настроек плагина (плитки и слайдер), если там указано больше 0. У обложки всегда одна картинка. Импорт из attacher предел не учитывает.';

// 1.2.0: upload by URL (edit form only)
$L['pageimages_url_label'] = 'Ссылка на изображение';
$L['pageimages_url_placeholder'] = 'или вставьте ссылку на картинку: https://…';
$L['pageimages_url_button'] = 'Загрузить по ссылке';
$L['pageimages_js_urlbad'] = 'Введите корректную ссылку (https://…)';
$L['pageimages_js_fetching'] = 'Скачиваем…';
$L['pageimages_err_url_bad'] = 'Некорректная ссылка. Нужен адрес вида https://example.com/image.jpg без логина и пароля.';
$L['pageimages_err_url_http'] = 'Разрешены только ссылки https://.';
$L['pageimages_err_url_port'] = 'Разрешены только стандартные порты (80 и 443).';
$L['pageimages_err_url_private'] = 'Не удалось получить изображение по этой ссылке.';
$L['pageimages_err_url_dns'] = 'Не удалось получить изображение по этой ссылке.';
$L['pageimages_err_url_fetch'] = 'Не удалось получить изображение по этой ссылке.';
$L['pageimages_err_url_redirect'] = 'Не удалось получить изображение по этой ссылке.';
$L['pageimages_err_url_timeout'] = 'Сервер изображения отвечает слишком долго.';
$L['pageimages_err_url_http_code'] = 'Сервер изображения ответил с ошибкой (HTTP %d).';
$L['pageimages_err_url_nocurl'] = 'На сервере нет расширения cURL.';
$L['pageimages_err_url_disabled'] = 'Загрузка по ссылке отключена.';
$L['pageimages_err_url_edit_only'] = 'Загрузка по ссылке доступна только при редактировании сохранённой страницы.';
$L['cfg_url_upload'] = 'Загрузка картинки по ссылке (только форма редактирования)';
$L['cfg_url_upload_hint'] = 'Сервер скачивает картинку сам: только публичные адреса, привязка IP, лимит размера, повторная проверка редиректов. В форме добавления страницы недоступно.';
$L['cfg_url_http'] = 'Разрешить и http:// ссылки';
$L['cfg_url_http_hint'] = 'По умолчанию только https://.';
$L['cfg_url_per_hour'] = 'Загрузок по ссылке на пользователя в час';
$L['cfg_url_per_hour_hint'] = '0 = без ограничения.';
