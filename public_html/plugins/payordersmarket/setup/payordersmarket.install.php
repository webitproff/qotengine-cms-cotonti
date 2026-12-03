<?php
/**
 * payordersmarket.install.php File for the Plugin Pay Orders in Market
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.install.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 
 
defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('market', 'module');
require_once cot_incfile('payordersmarket', 'plug');

global $db_market, $cfg;

// ====================================================================
// Поле для платного файла (загрузка/замена/удаление)
// ====================================================================
cot_extrafield_add(
    $db_market,                          // 1. Таблица (куда добавляем поле)
    'paidfile',                          // 2. Имя поля в БД (fieldmrkt_paidfile)
    'file',                              // 3. Тип extrafield (file — для загрузки файлов)
    '<div class="list-group mb-3">
      <!-- Информация о текущем файле -->
      <div class="list-group-item list-group-item-success">
        <span class="badge bg-success rounded-pill">{$value}</span>
        Файл <strong class="text-warning">{$value}</strong> на сервере !!!
      </div>
      <!-- Загрузка нового файла с красивой кнопкой -->
      <div class="list-group-item">
        <label class="form-label mb-2">Заменить файл</label>
        <div class="input-group">
          <input type="file" class="form-control" name="{$name}" id="{$name}" {$attrs}>
          <label class="btn btn-outline-warning input-group-text" for="{$name}">
            <i class="bi bi-upload"></i> Выбрать файл
          </label>
        </div>
      </div>
      <!-- Удаление текущего файла -->
      <div class="list-group-item list-group-item-danger">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="{$delname}" value="1" id="delete_{$name}">
          <label class="form-check-label text-danger fw-medium" for="delete_{$name}">
            Удалить текущий файл (поставьте галочку и примените изменения)
          </label>
        </div>
      </div>
    </div>',                             // 4. HTML-код формы редактирования (можно кастомный)
    'zip,rar',                           // 5. Разрешённые расширения (через запятую)
    '',                                  // 6. Варианты (не используется для file)
    '',                                  // 7. Значение по умолчанию (пусто)
    '',                                  // 8. Парсер (не нужен)
    '',                                  // 9. Описание поля (в админке)
    'datas/marketfiles'                  // 10. Папка для загрузки файлов
);

// ====================================================================
// Поле-счётчик скачиваний (только для чтения)
// ====================================================================
cot_extrafield_add(
    $db_market,                          // 1. Таблица
    'download_count',                    // 2. Имя поля (fieldmrkt_download_count)
    'inputint',                          // 3. Тип — целое число
    '<input type="hidden" name="{$name}" value="{$value}">
     <div class="form-control bg-light" style="cursor: default;">{$value}</div>', // 4. Кастомный HTML: hidden + отображение только для чтения
    '',                                  // 5. Варианты (не нужно)
    '0',                                 // 6. Значение по умолчанию
    false,                               // 7. Обязательное поле? — нет
    '',                                  // 8. Парсер
    'Счётчик скачиваний (увеличивается автоматически после каждой загрузки файла покупателем)', // 9. Описание в админке
    '',                                  // 10. Параметры (не нужно)
    1,                                   // 11. Включено (1 = да)
    false,                               // 12. Пропустить ALTER TABLE (false = выполнить, если нужно)
    'INT UNSIGNED NOT NULL DEFAULT 0'    // 13. Кастомный SQL-тип поля в БД
);

// ====================================================================
// Создание защищённой папки для файлов
// ====================================================================
if (!is_dir('datas/marketfiles')) {
    mkdir('datas/marketfiles', 0777, true); // Создаём папку рекурсивно с правами 0777

    // Защищаем от прямого доступа через браузер
    file_put_contents('datas/marketfiles/.htaccess', "Order deny,allow\nDeny from all");
}