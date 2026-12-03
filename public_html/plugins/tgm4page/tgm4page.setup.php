<?php
/**
 * [BEGIN_COT_EXT]
 * Code=tgm4page
 * Name=tgm4page
 * Description=Пост в Telegram-канал при добавлении/редактировании страниц, официальный виджет обсуждения
 * Version=4.1.3
 * Date=2026-06-02
 * Author=webitproff
 * Copyright=&copy; webitproff 2026 https://github.com/webitproff
 * Notes=Требуется PHP cURL. Настройте параметры в админке: admin.php?m=other&p=tgm4page
 * Auth_guests=R
 * Lock_guests=W12345A
 * Auth_members=RW
 * Lock_members=
 * [END_COT_EXT]
 */

defined('COT_CODE') or die('Wrong URL');

/**
 * tgm4page.setup.php - Register data in $db_core and $db_config. Setup & Config File for the Plugin tgm4page
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.setup.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/
 *
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
/**
Разбор полей:

    Code: Уникальный код плагина, в данном случае featuredproducts.
    Name: Название плагина, например, Featured Products in Market.
    Category: Категория, к которой относится плагин.
    Description: Описание плагина, например, 
    Version: Версия плагина, например, 1.0.0.
    Date: Дата выпуска текущей версии плагина, например, 2025-02-27.
    Author: Автор плагина. Здесь можно указать ваше имя или компанию.
    Copyright: Авторские права, например, ваше имя или название вашей компании.
    Notes: Лицензия плагина. В данном случае BSD License.
    SQL: Если плагин использует SQL-таблицы, то укажите путь к SQL-скрипту. Если нет, оставьте пустым.
    Auth_guests: (Auth_guests=R) Права доступа для гостей, например, R — доступ только для чтения.
    Lock_guests: (Lock_guests=WA) Лок (лок - даже админ не поправит в админке) для гостей, например, 12345A — защищает от несанкционированного доступа.
    Auth_members: (Auth_members=RW) Права доступа для зарегистрированных пользователей, например, RW — чтение и запись.
    Lock_members: (Lock_members=A )Лок для зарегистрированных пользователей, например, 12345A.
    Recommends_modules: Модули, которые рекомендуется использовать с плагином (если применимо).
    Recommends_plugins: Плагины, которые рекомендуется использовать с плагином (если применимо).
    Requires_modules: Модули, которые необходимы для работы плагина. В данном случае, page, так как плагин работает со статьями.
    Requires_plugins: Плагины, которые необходимы для работы плагина (если применимо). Если нет, оставьте пустым.

 */ 
/* 
**Структура файлов плагина (текущая версия):**
```
tgm4page/
├── tgm4page.setup.php          // Заголовок плагина и регистрация
├── tgm4page.admin.php          // Контроллер страницы настроек
├── tgm4page.admin.tpl          // Шаблон формы настроек
├── tgm4page.global.php         // Файл глобального хука (подключает язык)
├── tgm4page.page.add.add.done.php   // Обработчик завершения добавления статьи
├── tgm4page.page.add.tags.php       // Хук тегов: добавляет радиокнопки в форму добавления
├── tgm4page.page.edit.update.done.php // Обработчик завершения обновления статьи
├── tgm4page.page.edit.delete.done.php // Обработчик удаления статьи
├── tgm4page.page.edit.tags.php      // Хук тегов: добавляет радиокнопки в форму редактирования
├── tgm4page.page.tags.php           // Хук тегов: генерирует виджет обсуждения на странице статьи
├── inc/
│   └── tgm4page.functions.php         // Основные функции: отправка/редактирование сообщений, получение конфигурации
├── lang/
│   ├── tgm4page.ru.lang.php           // Русский языковой файл
│   └── tgm4page.en.lang.php           // Английский языковой файл
└── setup/
    ├── tgm4page.install.sql           // SQL-запросы при установке
    └── tgm4page.uninstall.sql         // SQL-запросы при удалении
```
 */
 