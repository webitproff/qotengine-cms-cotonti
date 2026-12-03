<?php
/**
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4
 *
 * File: plugins/device_gdtt/lang/device_gdtt.ru.lang.php
 * Русская локализация плагина Device Detection.
 *
 * @package device_gdtt
 * @version 1.0.0
 * @author webitproff
 * @copyright (c) 2026 webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

$L['device_gdtt'] = 'Определение устройства';
$L['device_gdtt_desc'] = 'Определяет тип устройства посетителя и предоставляет флаги для шаблонов';
$L['device_gdtt_mobile'] = 'Мобильный телефон';
$L['device_gdtt_tablet'] = 'Планшет';
$L['device_gdtt_desktop_small'] = 'Ноутбук (малый экран)';
$L['device_gdtt_desktop_medium'] = 'Ноутбук / монитор (средний)';
$L['device_gdtt_desktop_large'] = 'Монитор (большой)';
$L['device_gdtt_desktop_xlarge'] = 'Монитор (очень большой)';

// ---- Демо-режим (standalone) ----
$L['device_gdtt_demo_title']           = 'Демонстрация Device Detection (GDTT)';
$L['device_gdtt_demo_intro']           = 'Страница показывает, какие данные о посетителе определяет плагин. Переключите селектор ниже, чтобы имитировать разные типы устройств.';
$L['device_gdtt_selector_label']       = 'Демо-режим устройства';
$L['device_gdtt_opt_auto']             = '— Авто (реальное определение) —';
$L['device_gdtt_opt_mobile']           = 'Mobile (смартфон)';
$L['device_gdtt_opt_tablet']           = 'Tablet (планшет)';
$L['device_gdtt_opt_desktop_small']    = 'Desktop Small (≤ desktop_small_max_width)';
$L['device_gdtt_opt_desktop_medium']   = 'Desktop Medium (диапазон или fallback)';
$L['device_gdtt_opt_desktop_large']    = 'Desktop Large';
$L['device_gdtt_opt_desktop_xlarge']   = 'Desktop XLarge';

$L['device_gdtt_section_result']       = 'Результат определения';
$L['device_gdtt_section_flags']        = 'Булевы флаги';
$L['device_gdtt_section_ua']           = 'Информация из User-Agent';
$L['device_gdtt_section_client']       = 'Информация от клиента';
$L['device_gdtt_section_thresholds']   = 'Пороги из настроек плагина';
$L['device_gdtt_section_reclass']      = 'Реклассификация только по ширине';

$L['device_gdtt_field_type']           = 'Тип устройства';
$L['device_gdtt_field_width']          = 'Ширина viewport (px)';
$L['device_gdtt_field_reason']         = 'Причина выбора';
$L['device_gdtt_field_ua']             = 'User-Agent';
$L['device_gdtt_field_browser']        = 'Браузер';
$L['device_gdtt_field_os']             = 'Операционная система';
$L['device_gdtt_field_model']          = 'Модель устройства';

$L['device_gdtt_demo_active_note']     = 'Активен режим имитации.';
$L['device_gdtt_real_type']            = 'Реально определённый тип';
$L['device_gdtt_reclass_note']         = 'Если бы классифицировали только по ширине (без UA), получилось бы:';

$L['device_gdtt_reason_mobile']        = 'MobileDetect::isMobile() вернул true по User-Agent';
$L['device_gdtt_reason_tablet']        = 'MobileDetect::isTablet() вернул true по User-Agent';
$L['device_gdtt_reason_fallback']      = 'Ширина viewport неизвестна — использован fallback desktop_medium (первый визит, JS выключен либо HTTP-сайт)';

// ---- Шаблоны cot_rc() для строк причин ----


$L['device_gdtt_field_real_width']   = 'Реальная ширина окна (JS)';
$L['device_gdtt_field_plugin_width'] = 'Ширина, использованная плагином';
$L['device_gdtt_section_server']     = 'Данные от HTTP-запроса (сервер)';
$L['device_gdtt_section_js']         = 'Данные от клиента (JavaScript)';

$L['device_gdtt_reason_range']  = 'Ширина %s px ≤ desktop_small_max_width (%s px)';
$L['device_gdtt_reason_range2'] = 'Ширина %s px в диапазоне (%s, %s] px';
$L['device_gdtt_reason_gt']     = 'Ширина %s px > desktop_large_max_width (%s px)';

$L['device_gdtt_section_examples']                 = 'Примеры работы флагов в шаблонах';
$L['device_gdtt_example_demo_you_selected']        = 'В демонстрационном режиме вы выбрали';
$L['device_gdtt_example_switch_note']              = 'При смене режима через селектор выше текущий блок полностью исчезнет из HTML и станет недоступен даже при просмотре исходного кода страницы в браузере (Ctrl+U).';
$L['device_gdtt_example_real_note']                = 'В реальной работе сайта этот блок увидят посетители, у которых:';

$L['device_gdtt_example_threshold_mobile']         = 'Текущая ширина в настройках плагина для смартфонов';
$L['device_gdtt_example_threshold_tablet']         = 'Текущая ширина в настройках плагина для планшетов';
$L['device_gdtt_example_threshold_desktop_small']  = 'Текущая ширина в настройках плагина для Desktop Small';
$L['device_gdtt_example_threshold_desktop_medium'] = 'Текущая ширина в настройках плагина для Desktop Medium';
$L['device_gdtt_example_threshold_desktop_large']  = 'Текущая ширина в настройках плагина для Desktop Large';
$L['device_gdtt_example_threshold_desktop_xlarge'] = 'Текущая ширина в настройках плагина для Desktop XLarge';

$L['device_gdtt_example_field_current_width']      = 'Ширина экрана текущая (px)';

$L['device_gdtt_example_mobile_text']              = 'Демонстрационный блок режима «Mobile». Если вставить эту разметку в шаблон темы, при заходе со смартфона посетителю будет показана облегчённая мобильная вёрстка: мелкие изображения, крупные кнопки, скрытые боковые колонки.';
$L['device_gdtt_example_mobile_real']              = 'User-Agent распознан MobileDetect как смартфон. Ширина экрана при этом не учитывается.';

$L['device_gdtt_example_tablet_text']              = 'Демонстрационный блок режима «Tablet». Если вставить эту разметку в шаблон темы, планшетники получат промежуточную вёрстку: две колонки, средние изображения, тач-ориентированные контролы.';
$L['device_gdtt_example_tablet_real']              = 'User-Agent распознан MobileDetect как планшет. Ширина экрана при этом не учитывается.';

$L['device_gdtt_example_desktop_small_text']       = 'Демонстрационный блок режима «Desktop Small». Если вставить эту разметку в шаблон темы, посетители с узкими мониторами и ноутбуками увидят компактную десктопную вёрстку — без крупных hero-баннеров и с меньшими отступами.';
$L['device_gdtt_example_desktop_small_real']       = 'Тип устройства — desktop, ширина viewport меньше или равна desktop_small_max_width.';

$L['device_gdtt_example_desktop_medium_text']      = 'Демонстрационный блок режима «Desktop Medium». Если вставить эту разметку в шаблон темы, посетители со средней шириной экрана увидят полную десктопную вёрстку. Этот же блок срабатывает как fallback — когда ширина viewport неизвестна (первый визит, выключен JS, HTTP-сайт).';
$L['device_gdtt_example_desktop_medium_real']      = 'Тип устройства — desktop, ширина viewport в диапазоне (desktop_small_max_width, desktop_medium_max_width], либо ширина вообще неизвестна (fallback).';

$L['device_gdtt_example_desktop_large_text']       = 'Демонстрационный блок режима «Desktop Large». Если вставить эту разметку в шаблон темы, посетители с большими мониторами получат увеличенные отступы, более крупные изображения и расширенные сетки.';
$L['device_gdtt_example_desktop_large_real']       = 'Тип устройства — desktop, ширина viewport в диапазоне (desktop_medium_max_width, desktop_large_max_width].';

$L['device_gdtt_example_desktop_xlarge_text']      = 'Демонстрационный блок режима «Desktop XLarge». Если вставить эту разметку в шаблон темы, посетители с очень большими мониторами увидят максимальную ширину контента, крупные баннеры и широкие сетки.';
$L['device_gdtt_example_desktop_xlarge_real']      = 'Тип устройства — desktop, ширина viewport больше desktop_large_max_width (верхняя граница открытая).';