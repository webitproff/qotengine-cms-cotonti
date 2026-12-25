-- Таблица способов пополнения (управляется администратором)
CREATE TABLE `cot_invoices_ways` (
  `way_id`        int UNSIGNED NOT NULL AUTO_INCREMENT,
  `way_name`      varchar(255) NOT NULL DEFAULT '',
  `way_currency`  varchar(50)  NOT NULL DEFAULT '',
  `way_wallet`    varchar(512) NOT NULL DEFAULT '',
  `way_network`   varchar(100) DEFAULT NULL,
  `way_url`       varchar(512) DEFAULT NULL,
  `way_note`      text         DEFAULT NULL,
  `way_active`    tinyint(1) UNSIGNED NOT NULL DEFAULT 1,
  `way_order`     int UNSIGNED NOT NULL DEFAULT 0,
  `way_rate`      DECIMAL(20,9) NOT NULL DEFAULT 1.000000000,  -- Курс обмена с точностью 9 знаков после запятой
  PRIMARY KEY (`way_id`),
  KEY `way_active` (`way_active`),
  KEY `way_order`  (`way_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Основная таблица заявок
CREATE TABLE `cot_invoices` (
  `inv_id`         int NOT NULL AUTO_INCREMENT,
  `inv_pid`        int(11)      DEFAULT '0',
  `inv_userid`     int(11)      DEFAULT '0',
  `inv_cost`       float(16,2)  DEFAULT '0',
  `inv_nomer`      int          NOT NULL DEFAULT '0',
  `inv_date`       int          NOT NULL DEFAULT '0',
  `inv_pdate`      int          NOT NULL DEFAULT '0',
  `inv_way_id`     int UNSIGNED NOT NULL DEFAULT '0',
  `inv_wallet`     varchar(255) DEFAULT '',
  `inv_currency`   varchar(255) DEFAULT '',
  `inv_comment`    text,
  `inv_adm_comment` text,       -- Комментарий администратора (редактируется, если статус != 'paid')
  `inv_status`     varchar(50)  DEFAULT 'new',
  PRIMARY KEY (`inv_id`),
  KEY `inv_userid`  (`inv_userid`),
  KEY `inv_way_id`  (`inv_way_id`),
  KEY `inv_status`  (`inv_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;