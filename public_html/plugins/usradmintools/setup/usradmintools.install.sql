-- ======================================================================
-- usradmintools.install.sql
-- Таблица для плагина usradmintools (Cotonti Siena 0.9.26)
-- Адаптировано под MySQL 8.0+, InnoDB, utf8mb4_unicode_ci
-- ======================================================================

-- Удаляем таблицу, если она существует (для возможности переустановки)
DROP TABLE IF EXISTS `cot_usradmintools`;

-- Создаём таблицу с современными настройками
CREATE TABLE `cot_usradmintools` (
    `user_id`         INT UNSIGNED NOT NULL COMMENT 'ID пользователя (внешний ключ к cot_users)',
    `start_date`      DATETIME DEFAULT NULL COMMENT 'Дата и время начала временного доступа',
    `stop_date`       DATETIME DEFAULT NULL COMMENT 'Дата и время окончания временного доступа',
    `groups_access`   VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Группы, назначаемые на период временного доступа (через разделитель)',
    `start_reason`    VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Причина выдачи временного доступа',
    `stop_reason`     VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Причина досрочного прекращения доступа',
    `groups_default`  VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Группы пользователя по умолчанию (сохраняются перед выдачей временных)',
    `active`          TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Флаг активности временного доступа (1 - активен, 0 - неактивен)',
    PRIMARY KEY (`user_id`),
    CONSTRAINT `fk_usradmintools_user` FOREIGN KEY (`user_id`) 
        REFERENCES `cot_users` (`user_id`) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Данные временного доступа пользователей (плагин usradmintools)';

-- При необходимости можно добавить индексы (первичный ключ уже индексирован)
-- CREATE INDEX `idx_active` ON `cot_usradmintools` (`active`);